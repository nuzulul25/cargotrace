<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\CargoNotification;
use App\Services\ShipmentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use Throwable;

class TrackingEventController extends Controller
{
    /**
     * Menambahkan riwayat pelacakan pengiriman.
     * Hanya Admin dan Operator yang diperbolehkan.
     */
    public function store(
        Request $request,
        Shipment $shipment,
        ShipmentService $shipmentService
    ) {
        // 1. Memeriksa hak akses pengguna.
        abort_unless(
            Auth::check() &&
            in_array(Auth::user()->role, ['admin', 'operator'], true),
            403,
            'Anda tidak memiliki izin untuk menambahkan riwayat pelacakan.'
        );

        // 2. Validasi data tracking.
        $validated = $request->validate([
            'status' => [
                'required',
                'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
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
            ],
            'event_timestamp' => [
                'required',
                'date',
            ],
        ]);

        // 3. Memastikan waktu event lebih baru dari event terakhir.
        $latestEvent = $shipment->trackingEvents()
            ->orderByDesc('event_timestamp')
            ->orderByDesc('id')
            ->first();

        if ($latestEvent) {
            $newTimestamp = Carbon::parse(
                $validated['event_timestamp']
            );

            $latestTimestamp = Carbon::parse(
                $latestEvent->event_timestamp
            );

            if ($newTimestamp->lessThanOrEqualTo($latestTimestamp)) {
                return back()
                    ->withErrors([
                        'event_timestamp' =>
                            'Waktu tracking harus lebih baru dari event sebelumnya.',
                    ])
                    ->withInput();
            }
        }

        // 4. Menyimpan tracking event melalui ShipmentService.
        try {
            $shipmentService->addTrackingEvent(
                $shipment,
                $validated,
                (int) Auth::id()
            );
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
                    'Tracking event gagal ditambahkan. Silakan periksa kembali data.'
                );
        }

        // 5. Membuat notifikasi untuk Customer.
        try {
            // Notifikasi hanya dibuat jika shipment memiliki Customer.
            if (!empty($shipment->customer_id)) {
                $statusLabels = [
                    'CREATED' => 'Created',
                    'BOOKED' => 'Booked',
                    'PICKED_UP' => 'Picked Up',
                    'IN_TRANSIT' => 'In Transit',
                    'DELIVERED' => 'Delivered',
                ];

                $statusLabel = $statusLabels[$validated['status']]
                    ?? $validated['status'];

                CargoNotification::create([
                    'user_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                    'title' => 'Shipment Tracking Updated',
                    'message' => sprintf(
                        'Pengiriman %s memiliki pembaruan status: %s.',
                        $shipment->shipment_number,
                        $statusLabel
                    ),
                    'type' => 'tracking',
                    'data' => [
                        'shipment_id' => $shipment->id,
                        'shipment_number' => $shipment->shipment_number,
                        'status' => $validated['status'],
                        'event_timestamp' => $validated['event_timestamp'],
                    ],
                ]);
            }
        } catch (Throwable $e) {
            // Kegagalan notifikasi tidak membatalkan tracking event.
            report($e);
        }

        // 6. Mengembalikan pesan keberhasilan.
        return back()->with(
            'success',
            'Tracking event berhasil ditambahkan dan status shipment diperbarui.'
        );
    }
}
