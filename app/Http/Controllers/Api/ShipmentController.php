<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan daftar Shipment.
     * Customer hanya dapat melihat Shipment miliknya sendiri.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ]);

        // Pembatasan data untuk Customer.
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Pencarian Shipment.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where(
                'current_status',
                $request->input('status')
            );
        }

        // Filter Carrier.
        if ($request->filled('carrier_id')) {
            $query->where(
                'carrier_id',
                $request->input('carrier_id')
            );
        }

        $shipments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Shipment berhasil diambil.',
            'data' => $shipments,
        ]);
    }

    /**
     * Membuat Shipment baru.
     * Hanya Admin dan Operator.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        $validated = $request->validate([
            'shipment_number' => [
                'required',
                'string',
                'max:255',
                'unique:shipments,shipment_number',
            ],

            'customer_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('role', 'customer'),
            ],

            'carrier_id' => [
                'required',
                'exists:carriers,id',
            ],

            'origin_id' => [
                'required',
                'exists:locations,id',
                'different:destination_id',
            ],

            'destination_id' => [
                'required',
                'exists:locations,id',
            ],

            'cargo_type' => [
                'required',
                'string',
                'max:255',
            ],

            'weight' => [
                'required',
                'numeric',
                'min:0',
            ],

            'volume' => [
                'required',
                'numeric',
                'min:0',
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
            ],
        ]);

        // Status awal ditentukan oleh server.
        // Status selanjutnya harus melalui Tracking Event.
        $validated['current_status'] = 'CREATED';
        $validated['is_delayed'] = false;

        if (empty($validated['estimated_arrival'])) {
            $validated['estimated_arrival'] =
                $validated['expected_arrival'];
        }

        $shipment = Shipment::create($validated);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shipment berhasil dibuat.',
            'data' => $shipment,
        ], 201);
    }

    /**
     * Menampilkan detail Shipment.
     */
    public function show(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'trackingEvents',
            'exceptions',
            'items',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail Shipment berhasil diambil.',
            'data' => $shipment,
        ]);
    }

    /**
     * Memperbarui informasi Shipment.
     * Status tidak boleh diubah melalui endpoint ini.
     */
    public function update(
        Request $request,
        Shipment $shipment
    ): JsonResponse {
        $this->authorize('update', $shipment);

        $validated = $request->validate([
            'shipment_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('shipments', 'shipment_number')
                    ->ignore($shipment->id),
            ],

            'customer_id' => [
                'sometimes',
                'required',
                Rule::exists('users', 'id')
                    ->where('role', 'customer'),
            ],

            'carrier_id' => [
                'sometimes',
                'required',
                'exists:carriers,id',
            ],

            'origin_id' => [
                'sometimes',
                'required',
                'exists:locations,id',
                'different:destination_id',
            ],

            'destination_id' => [
                'sometimes',
                'required',
                'exists:locations,id',
            ],

            'cargo_type' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'weight' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
            ],

            'volume' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
            ],

            'expected_departure' => [
                'sometimes',
                'required',
                'date',
            ],

            'expected_arrival' => [
                'sometimes',
                'required',
                'date',
                'after_or_equal:expected_departure',
            ],

            'estimated_arrival' => [
                'sometimes',
                'nullable',
                'date',
            ],
        ]);

        // Jangan menerima perubahan status dan is_delayed
        // secara langsung melalui endpoint update.
        $shipment->update($validated);

        $shipment->refresh()->load([
            'customer',
            'carrier',
            'origin',
            'destination',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shipment berhasil diperbarui.',
            'data' => $shipment,
        ]);
    }

    /**
     * Menghapus Shipment.
     * Hak akses ditentukan oleh ShipmentPolicy.
     */
    public function destroy(Shipment $shipment): JsonResponse
    {
        $this->authorize('delete', $shipment);

        $shipment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Shipment berhasil dihapus.',
        ]);
    }
}
