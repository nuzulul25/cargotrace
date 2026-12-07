<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\CargoNotification;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Throwable;

class TrackingEventController extends Controller
{
    use AuthorizesRequests;

    protected ShipmentService $shipmentService;

    public function __construct(ShipmentService $shipmentService)
    {
        $this->shipmentService = $shipmentService;
    }

    /**
     * Menampilkan riwayat Tracking Event suatu Shipment.
     */
    public function index(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        $events = $shipment->trackingEvents()
            ->with(['location', 'createdBy'])
            ->orderBy('event_timestamp')
            ->orderBy('id')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat tracking berhasil diambil.',
            'data' => $events,
        ]);
    }

    /**
     * Menambahkan Tracking Event baru.
     */
    public function store(
        Request $request,
        Shipment $shipment
    ): JsonResponse {
        $this->authorize('update', $shipment);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            ],

            'event_timestamp' => [
                'required',
                'date',
            ],

            'location_id' => [
                'nullable',
                'exists:locations,id',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        try {
            $event = $this->shipmentService->addTrackingEvent(
                $shipment,
                $validated,
                (int) $request->user()->id
            );

            /*
             * Kirim notifikasi kepada Customer setelah
             * Tracking Event berhasil disimpan.
             */
            CargoNotification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Shipment Tracking Updated',
                'message' => 'Tracking Shipment '
                    . $shipment->shipment_number
                    . ' telah diperbarui menjadi '
                    . $event->status . '.',
                'type' => 'tracking',
                'data' => [
                    'shipment_id' => $shipment->id,
                    'shipment_number' => $shipment->shipment_number,
                    'status' => $event->status,
                    'event_timestamp' => $event->event_timestamp,
                ],
            ]);

            $event->load([
                'location',
                'createdBy',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tracking Event berhasil ditambahkan.',
                'data' => $event,
            ], 201);

        } catch (InvalidArgumentException $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan Tracking Event.',
            ], 500);
        }
    }
}
