<?php

namespace App\Http\Controllers;

use App\Models\CargoNotification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class ShipmentExceptionController extends Controller
{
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
     * Membuat notifikasi untuk customer pemilik shipment.
     */
    private function notifyCustomer(
        Shipment $shipment,
        string $title,
        string $message,
        string $status,
        ?string $exceptionType = null
    ): void {
        if (!$shipment->customer_id) {
            return;
        }

        CargoNotification::create([
            'user_id' => $shipment->customer_id,
            'shipment_id' => $shipment->id,
            'title' => $title,
            'message' => $message,
            'type' => 'exception',
            'data' => [
                'shipment_id' => $shipment->id,
                'shipment_number' => $shipment->shipment_number,
                'exception_status' => $status,
                'exception_type' => $exceptionType,
            ],
        ]);
    }

    /**
     * Menyesuaikan status keterlambatan berdasarkan ETA.
     */
    private function syncDelayStatus(Shipment $shipment): void
    {
        $delay = EtaService::calculateDelay($shipment);

        $shipment->update([
            'is_delayed' => $delay['is_delayed'],
        ]);
    }

    /**
     * Menambahkan kendala pengiriman.
     */
    public function store(Request $request, Shipment $shipment)
    {
        $this->authorizeRoles('admin', 'operator');

        $validated = $request->validate([
            'exception_type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],
            'severity' => [
                'required',
                Rule::in(['LOW', 'MEDIUM', 'HIGH']),
            ],
            'description' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
            'detected_at' => [
                'required',
                'date',
            ],
        ], [
            'exception_type.required' => 'Jenis kendala wajib dipilih.',
            'severity.required' => 'Tingkat kendala wajib dipilih.',
            'description.required' => 'Keterangan kendala wajib diisi.',
            'description.min' => 'Keterangan kendala minimal 5 karakter.',
            'detected_at.required' => 'Tanggal kendala wajib diisi.',
            'detected_at.date' => 'Tanggal kendala tidak valid.',
        ]);

        try {
            DB::transaction(function () use ($shipment, $validated) {
                $lockedShipment = Shipment::query()
                    ->whereKey($shipment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedShipment->exceptions()->create([
                    'exception_type' => $validated['exception_type'],
                    'severity' => $validated['severity'],
                    'status' => 'OPEN',
                    'notes' => $validated['description'],
                    'detected_at' => $validated['detected_at'],
                ]);

                $this->syncDelayStatus($lockedShipment);

                $this->notifyCustomer(
                    $lockedShipment,
                    'Shipment Exception Reported',
                    sprintf(
                        'Pengiriman %s memiliki kendala baru: %s.',
                        $lockedShipment->shipment_number,
                        $validated['exception_type']
                    ),
                    'OPEN',
                    $validated['exception_type']
                );
            });

            return redirect()
                ->route('shipments.show', $shipment->id)
                ->with('success', 'Kendala pengiriman berhasil ditambahkan.');

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Kendala pengiriman gagal ditambahkan.');
        }
    }

    /**
     * Mengubah status kendala menjadi Investigating.
     */
    public function investigate(ShipmentException $exception)
    {
        $this->authorizeRoles('admin', 'operator');

        try {
            $updated = DB::transaction(function () use ($exception) {
                $lockedException = ShipmentException::query()
                    ->whereKey($exception->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedException->status !== 'OPEN') {
                    return false;
                }

                $lockedException->update([
                    'status' => 'INVESTIGATING',
                    'resolved_at' => null,
                ]);

                $shipment = Shipment::query()
                    ->whereKey($lockedException->shipment_id)
                    ->lockForUpdate()
                    ->first();

                if ($shipment) {
                    $this->notifyCustomer(
                        $shipment,
                        'Shipment Exception Under Investigation',
                        sprintf(
                            'Kendala pada pengiriman %s sedang dalam proses pemeriksaan.',
                            $shipment->shipment_number
                        ),
                        'INVESTIGATING',
                        $lockedException->exception_type
                    );
                }

                return true;
            });

            if (!$updated) {
                return back()->with(
                    'error',
                    'Hanya kendala berstatus Open yang dapat diproses.'
                );
            }

            return back()->with(
                'success',
                'Status kendala berhasil diubah menjadi Investigating.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Status kendala gagal diperbarui.'
            );
        }
    }

    /**
     * Menyelesaikan kendala.
     */
    public function resolve(ShipmentException $exception)
    {
        $this->authorizeRoles('admin', 'operator');

        try {
            $resolved = DB::transaction(function () use ($exception) {
                $lockedException = ShipmentException::query()
                    ->whereKey($exception->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedException->status === 'RESOLVED') {
                    return false;
                }

                $lockedException->update([
                    'status' => 'RESOLVED',
                    'resolved_at' => now(),
                ]);

                $shipment = Shipment::query()
                    ->whereKey($lockedException->shipment_id)
                    ->lockForUpdate()
                    ->first();

                if ($shipment) {
                    $this->syncDelayStatus($shipment);

                    $this->notifyCustomer(
                        $shipment,
                        'Shipment Exception Resolved',
                        sprintf(
                            'Kendala pada pengiriman %s telah diselesaikan.',
                            $shipment->shipment_number
                        ),
                        'RESOLVED',
                        $lockedException->exception_type
                    );
                }

                return true;
            });

            if (!$resolved) {
                return back()->with(
                    'error',
                    'Kendala ini sudah diselesaikan.'
                );
            }

            return back()->with(
                'success',
                'Kendala berhasil ditandai sebagai selesai.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Kendala gagal diselesaikan.'
            );
        }
    }

    /**
     * Menghapus kendala.
     * Hanya Administrator yang diperbolehkan.
     */
    public function destroy(ShipmentException $exception)
    {
        $this->authorizeRoles('admin');

        try {
            DB::transaction(function () use ($exception) {
                $lockedException = ShipmentException::query()
                    ->whereKey($exception->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $shipment = Shipment::query()
                    ->whereKey($lockedException->shipment_id)
                    ->lockForUpdate()
                    ->first();

                $lockedException->delete();

                if ($shipment) {
                    $this->syncDelayStatus($shipment);
                }
            });

            return back()->with(
                'success',
                'Data kendala berhasil dihapus.'
            );

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Data kendala gagal dihapus.'
            );
        }
    }
}
