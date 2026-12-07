<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\AuditLog;
use App\Services\EtaService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Throwable;

class ShipmentLifecycleController extends Controller
{
    /**
     * Memastikan pengguna memiliki role yang diizinkan.
     */
    private function authorizeRoles(string ...$roles): void
    {
        abort_unless(
            Auth::check() &&
            in_array(Auth::user()->role, $roles, true),
            403,
            'Anda tidak memiliki izin untuk melakukan tindakan ini.'
        );
    }

    /**
     * Daftar status pengiriman yang valid.
     */
    private function validStatuses(): array
    {
        return [
            'CREATED',
            'BOOKED',
            'PICKED_UP',
            'IN_TRANSIT',
            'DELIVERED',
        ];
    }

    /**
     * Menghitung dan menyimpan kondisi keterlambatan.
     */
    private function updateDelayStatus(Shipment $shipment): void
    {
        $delay = EtaService::calculateDelay($shipment);

        $shipment->update([
            'is_delayed' => $delay['is_delayed'],
        ]);
    }

    /**
     * Mencatat aktivitas pengguna ke tabel audit_logs.
     */
    private function recordAudit(
        string $action,
        Shipment $shipment,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entity_type' => 'Shipment',
            'entity_id' => $shipment->id,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Menampilkan daftar pengiriman.
     * Customer hanya dapat melihat shipment miliknya sendiri.
     */
    public function index(Request $request)
    {
        $query = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ]);

        if (Auth::user()->role === 'customer') {
            $query->where('customer_id', Auth::id());
        }

        // Search shipment number, cargo, origin, destination.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhereHas('origin', function ($location) use ($search) {
                        $location->where('name', 'like', "%{$search}%")
                            ->orWhere('city', 'like', "%{$search}%")
                            ->orWhere('country', 'like', "%{$search}%");
                    })
                    ->orWhereHas('destination', function ($location) use ($search) {
                        $location->where('name', 'like', "%{$search}%")
                            ->orWhere('city', 'like', "%{$search}%")
                            ->orWhere('country', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status.
        if (
            $request->filled('status') &&
            in_array($request->status, $this->validStatuses(), true)
        ) {
            $query->where('current_status', $request->status);
        }

        // Filter carrier.
        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }

        // Filter origin.
        if ($request->filled('origin_id')) {
            $query->where('origin_id', $request->origin_id);
        }

        // Filter destination.
        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }

        // Filter tanggal keberangkatan.
        if ($request->filled('date_from')) {
            $query->whereDate(
                'expected_departure',
                '>=',
                $request->date_from
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'expected_departure',
                '<=',
                $request->date_to
            );
        }

        // Filter delay.
        if ($request->filled('is_delayed')) {
            if (in_array($request->is_delayed, ['0', '1'], true)) {
                $query->where(
                    'is_delayed',
                    (bool) $request->is_delayed
                );
            }
        }

        // Sorting dengan kolom yang diizinkan.
        $allowedSorts = [
            'created_at',
            'shipment_number',
            'expected_departure',
            'expected_arrival',
            'current_status',
        ];

        $sortBy = $request->input('sort_by', 'created_at');

        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }

        $sortDirection = strtolower(
            $request->input('sort_direction', 'desc')
        );

        if (!in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        $shipments = $query
            ->orderBy($sortBy, $sortDirection)
            ->paginate(10)
            ->withQueryString();

        return view('shipments.index', compact('shipments'));
    }

    /**
     * Menampilkan formulir tambah pengiriman.
     */
    public function create()
    {
        $this->authorizeRoles('admin', 'operator');

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $carriers = Carrier::where('status', 'ACTIVE')
            ->orderBy('name')
            ->get();

        $locations = Location::orderBy('country')
            ->orderBy('name')
            ->get();

        return view('shipments.create', compact(
            'customers',
            'carriers',
            'locations'
        ));
    }

    /**
     * Menyimpan pengiriman baru.
     */
    public function store(
        Request $request,
        ShipmentService $shipmentService
    ) {
        $this->authorizeRoles('admin', 'operator');

        $validated = $request->validate([
            'shipment_number' => [
                'required',
                'string',
                'max:100',
                'unique:shipments,shipment_number',
            ],
            'customer_id' => [
                'required',
                'exists:users,id',
            ],
            'carrier_id' => [
                'required',
                'exists:carriers,id',
            ],
            'origin_id' => [
                'required',
                'exists:locations,id',
            ],
            'destination_id' => [
                'required',
                'exists:locations,id',
                'different:origin_id',
            ],
            'cargo_type' => [
                'required',
                'string',
                'max:150',
            ],
            'weight' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'volume' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'expected_departure' => [
                'required',
                'date',
            ],
            'expected_arrival' => [
                'required',
                'date',
                'after_or_equal:expected_departure',
            ],
            'estimated_arrival' => [
                'nullable',
                'date',
                'after_or_equal:expected_departure',
            ],
        ], [
            'origin_id.required' => 'Pelabuhan asal wajib dipilih.',
            'destination_id.required' => 'Pelabuhan tujuan wajib dipilih.',
            'destination_id.different' => 'Pelabuhan tujuan harus berbeda dari pelabuhan asal.',
            'estimated_arrival.date' => 'Format Estimated Arrival tidak valid.',
            'estimated_arrival.after_or_equal' => 'Estimated Arrival tidak boleh sebelum Expected Departure.',
        ]);

        // Pastikan customer benar-benar memiliki role customer.
        $customerExists = User::where('id', $validated['customer_id'])
            ->where('role', 'customer')
            ->exists();

        if (!$customerExists) {
            return back()
                ->withInput()
                ->with('error', 'Customer yang dipilih tidak valid.');
        }

        try {
            DB::transaction(function () use (
                $validated,
                $shipmentService
            ) {
                $shipment = Shipment::create([
                    'shipment_number' => $validated['shipment_number'],
                    'customer_id' => $validated['customer_id'],
                    'carrier_id' => $validated['carrier_id'],
                    'origin_id' => $validated['origin_id'],
                    'destination_id' => $validated['destination_id'],
                    'cargo_type' => $validated['cargo_type'],
                    'weight' => $validated['weight'],
                    'volume' => $validated['volume'],
                    'expected_departure' => $validated['expected_departure'],
                    'expected_arrival' => $validated['expected_arrival'],
                    'estimated_arrival' => $validated['estimated_arrival']
                        ?? $validated['expected_arrival'],
                    'current_status' => 'CREATED',
                    'is_delayed' => false,
                ]);

                // Hitung kondisi delay awal.
                $this->updateDelayStatus($shipment);

                // Buat tracking event pertama.
                $shipmentService->addTrackingEvent(
                    $shipment,
                    [
                        'status' => 'CREATED',
                        'event_timestamp' => now(),
                        'location_id' => $shipment->origin_id,
                        'description' => 'Shipment has been created.',
                    ],
                    (int) Auth::id()
                );

                // Catat aktivitas pembuatan shipment.
                $this->recordAudit(
                    'CREATE',
                    $shipment,
                    'Shipment baru berhasil dibuat.',
                    null,
                    $shipment->only([
                        'shipment_number',
                        'customer_id',
                        'carrier_id',
                        'origin_id',
                        'destination_id',
                        'current_status',
                        'estimated_arrival',
                    ])
                );
            });

            return redirect()
                ->route('shipments.index')
                ->with('success', 'Data pengiriman berhasil ditambahkan.');

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data pengiriman gagal disimpan. Silakan periksa kembali data yang dimasukkan.'
                );
        }
    }

    /**
     * Menampilkan detail pengiriman dan riwayat tracking.
     */
    public function show($id)
    {
        $query = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions',
        ]);

        // Customer hanya dapat membuka shipment miliknya.
        if (Auth::user()->role === 'customer') {
            $query->where('customer_id', Auth::id());
        }

        $shipment = $query->findOrFail($id);

        // Tampilkan event secara kronologis.
        $shipment->setRelation(
            'trackingEvents',
            $shipment->trackingEvents
                ->sortBy('event_timestamp')
                ->values()
        );

        $delay = EtaService::calculateDelay($shipment);

        return view('shipments.show', compact(
            'shipment',
            'delay'
        ));
    }

    /**
     * Menampilkan formulir edit pengiriman.
     */
    public function edit($id)
    {
        $this->authorizeRoles('admin', 'operator');

        $shipment = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ])->findOrFail($id);

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $carriers = Carrier::orderBy('name')->get();

        $locations = Location::orderBy('country')
            ->orderBy('name')
            ->get();

        return view('shipments.edit', compact(
            'shipment',
            'customers',
            'carriers',
            'locations'
        ));
    }

    /**
     * Memperbarui data pengiriman.
     */
    public function update(
        Request $request,
        ShipmentService $shipmentService,
        $id
    ) {
        $this->authorizeRoles('admin', 'operator');

        $validated = $request->validate([
            'shipment_number' => [
                'required',
                'string',
                'max:100',
                'unique:shipments,shipment_number,' . $id,
            ],
            'customer_id' => [
                'required',
                'exists:users,id',
            ],
            'carrier_id' => [
                'required',
                'exists:carriers,id',
            ],
            'origin_id' => [
                'required',
                'exists:locations,id',
            ],
            'destination_id' => [
                'required',
                'exists:locations,id',
                'different:origin_id',
            ],
            'cargo_type' => [
                'required',
                'string',
                'max:150',
            ],
            'weight' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'volume' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'expected_departure' => [
                'required',
                'date',
            ],
            'expected_arrival' => [
                'required',
                'date',
                'after_or_equal:expected_departure',
            ],
            'estimated_arrival' => [
                'nullable',
                'date',
                'after_or_equal:expected_departure',
            ],
            'current_status' => [
                'required',
                'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            ],
            'location_id' => [
                'nullable',
                'exists:locations,id',
            ],
        ], [
            'origin_id.required' => 'Pelabuhan asal wajib dipilih.',
            'destination_id.required' => 'Pelabuhan tujuan wajib dipilih.',
            'destination_id.different' => 'Pelabuhan tujuan harus berbeda dari pelabuhan asal.',
            'current_status.required' => 'Status pengiriman wajib dipilih.',
            'current_status.in' => 'Status pengiriman tidak valid.',
            'location_id.exists' => 'Lokasi tracking yang dipilih tidak valid.',
            'estimated_arrival.date' => 'Format Estimated Arrival tidak valid.',
            'estimated_arrival.after_or_equal' => 'Estimated Arrival tidak boleh sebelum Expected Departure.',
        ]);

        // Pastikan customer benar-benar memiliki role customer.
        $customerExists = User::where('id', $validated['customer_id'])
            ->where('role', 'customer')
            ->exists();

        if (!$customerExists) {
            return back()
                ->withInput()
                ->with('error', 'Customer yang dipilih tidak valid.');
        }

        try {
            DB::transaction(function () use (
                $id,
                $validated,
                $shipmentService
            ) {
                // Ambil data terbaru dan kunci selama transaksi.
                $shipment = Shipment::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStatus = $shipment->current_status;
                $newStatus = $validated['current_status'];

                // Simpan data lama untuk audit log.
                $oldValues = $shipment->only([
                    'shipment_number',
                    'customer_id',
                    'carrier_id',
                    'origin_id',
                    'destination_id',
                    'cargo_type',
                    'weight',
                    'volume',
                    'expected_departure',
                    'expected_arrival',
                    'estimated_arrival',
                    'current_status',
                ]);

                // Jika status berubah, lokasi tracking wajib dipilih.
                if (
                    $oldStatus !== $newStatus &&
                    empty($validated['location_id'])
                ) {
                    throw new InvalidArgumentException(
                        'Pilih lokasi tracking sebelum mengubah status pengiriman.'
                    );
                }

                // Gunakan ETA baru jika diisi.
                $estimatedArrival = $validated['estimated_arrival']
                    ?? $validated['expected_arrival'];

                // Perbarui informasi shipment tanpa mengubah status langsung.
                $shipment->update([
                    'shipment_number' => $validated['shipment_number'],
                    'customer_id' => $validated['customer_id'],
                    'carrier_id' => $validated['carrier_id'],
                    'origin_id' => $validated['origin_id'],
                    'destination_id' => $validated['destination_id'],
                    'cargo_type' => $validated['cargo_type'],
                    'weight' => $validated['weight'],
                    'volume' => $validated['volume'],
                    'expected_departure' => $validated['expected_departure'],
                    'expected_arrival' => $validated['expected_arrival'],
                    'estimated_arrival' => $estimatedArrival,
                ]);

                // Hitung ulang delay berdasarkan ETA terbaru.
                $this->updateDelayStatus($shipment);

                /*
                 * Perubahan status harus melalui ShipmentService.
                 * Validasi transisi status tetap dijalankan.
                 */
                if ($oldStatus !== $newStatus) {
                    $shipmentService->addTrackingEvent(
                        $shipment,
                        [
                            'status' => $newStatus,
                            'event_timestamp' => now(),
                            'location_id' => $validated['location_id'],
                            'description' => 'Shipment status updated from '
                                . $oldStatus . ' to ' . $newStatus . '.',
                        ],
                        (int) Auth::id()
                    );
                }

                // Ambil data terbaru setelah perubahan.
                $shipment->refresh();

                // Catat perubahan shipment.
                $this->recordAudit(
                    'UPDATE',
                    $shipment,
                    'Data shipment berhasil diperbarui.',
                    $oldValues,
                    $shipment->only([
                        'shipment_number',
                        'customer_id',
                        'carrier_id',
                        'origin_id',
                        'destination_id',
                        'cargo_type',
                        'weight',
                        'volume',
                        'expected_departure',
                        'expected_arrival',
                        'estimated_arrival',
                        'current_status',
                    ])
                );
            });

            return redirect()
                ->route('shipments.index')
                ->with('success', 'Data pengiriman berhasil diperbarui.');

        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data pengiriman gagal diperbarui. Silakan periksa kembali data yang dimasukkan.'
                );
        }
    }

    /**
     * Menghapus data pengiriman.
     * Hanya Administrator yang diperbolehkan.
     */
    public function destroy($id)
    {
        $this->authorizeRoles('admin');

        $shipment = Shipment::findOrFail($id);

        $oldValues = $shipment->only([
            'shipment_number',
            'customer_id',
            'carrier_id',
            'origin_id',
            'destination_id',
            'current_status',
        ]);

        try {
            DB::transaction(function () use (
                $shipment,
                $oldValues
            ) {
                $shipment->delete();

                // Catat penghapusan shipment.
                $this->recordAudit(
                    'DELETE',
                    $shipment,
                    'Shipment berhasil dihapus.',
                    $oldValues,
                    null
                );
            });

            return redirect()
                ->route('shipments.index')
                ->with('success', 'Data pengiriman berhasil dihapus.');

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('shipments.index')
                ->with('error', 'Data pengiriman gagal dihapus.');
        }
    }

    /**
     * Memperbarui status pengiriman secara langsung.
     */
    public function updateStatus(
        Request $request,
        Shipment $shipment,
        ShipmentService $shipmentService
    ) {
        $this->authorizeRoles('admin', 'operator');

        $validated = $request->validate([
            'current_status' => [
                'required',
                'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            ],
            'location_id' => [
                'required',
                'exists:locations,id',
            ],
        ], [
            'current_status.required' => 'Status pengiriman wajib dipilih.',
            'current_status.in' => 'Status pengiriman tidak valid.',
            'location_id.required' => 'Lokasi tracking wajib dipilih.',
            'location_id.exists' => 'Lokasi tracking tidak valid.',
        ]);

        $oldStatus = $shipment->current_status;

        if ($oldStatus === $validated['current_status']) {
            return back()->with(
                'error',
                'Status pengiriman sudah menggunakan status tersebut.'
            );
        }

        try {
            DB::transaction(function () use (
                $shipment,
                $validated,
                $shipmentService,
                $oldStatus
            ) {
                $shipmentService->addTrackingEvent(
                    $shipment,
                    [
                        'status' => $validated['current_status'],
                        'event_timestamp' => now(),
                        'location_id' => $validated['location_id'],
                        'description' => 'Shipment status updated to '
                            . $validated['current_status'] . '.',
                    ],
                    (int) Auth::id()
                );

                $shipment->refresh();

                // Catat perubahan status.
                $this->recordAudit(
                    'UPDATE_STATUS',
                    $shipment,
                    'Status shipment berubah dari '
                        . $oldStatus . ' menjadi '
                        . $validated['current_status'] . '.',
                    [
                        'current_status' => $oldStatus,
                    ],
                    [
                        'current_status' => $shipment->current_status,
                    ]
                );
            });

            return back()->with(
                'success',
                'Status pengiriman dan tracking berhasil diperbarui.'
            );

        } catch (InvalidArgumentException $e) {
            return back()->with(
                'error',
                $e->getMessage()
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Status pengiriman gagal diperbarui.'
            );
        }
    }
}
