<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ShipmentService
{
    /**
     * Daftar perpindahan status yang diperbolehkan.
     */
    private array $allowedTransitions = [
        'CREATED' => ['BOOKED'],
        'BOOKED' => ['PICKED_UP'],
        'PICKED_UP' => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED' => [],
    ];

    /**
     * Menambahkan tracking event dan memperbarui status shipment.
     */
    public function addTrackingEvent(
        Shipment $shipment,
        array $data,
        int $userId
    ): TrackingEvent {
        return DB::transaction(function () use ($shipment, $data, $userId) {

            /*
             * Ambil ulang shipment dari database dan kunci barisnya.
             * Mencegah dua request mengubah shipment yang sama
             * secara bersamaan.
             */
            $lockedShipment = Shipment::query()
                ->whereKey($shipment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $lockedShipment->current_status;
            $newStatus = $data['status'];

            // Pastikan status yang dimasukkan merupakan status resmi.
            if (!array_key_exists($newStatus, [
                'CREATED' => true,
                'BOOKED' => true,
                'PICKED_UP' => true,
                'IN_TRANSIT' => true,
                'DELIVERED' => true,
            ])) {
                throw new InvalidArgumentException(
                    'Status tracking tidak dikenal.'
                );
            }

            /*
             * Validasi State Machine.
             * Status boleh tetap sama untuk mencatat event tambahan,
             * tetapi perpindahan status harus mengikuti urutan.
             */
            if ($currentStatus !== $newStatus) {
                $validNextStatuses =
                    $this->allowedTransitions[$currentStatus] ?? [];

                if (!in_array($newStatus, $validNextStatuses, true)) {
                    throw new InvalidArgumentException(
                        "Transisi status dari {$currentStatus} ke {$newStatus} tidak valid."
                    );
                }
            }

            /*
             * Ambil event terakhir berdasarkan waktu kejadian.
             */
            $latestEvent = $lockedShipment->trackingEvents()
                ->orderByDesc('event_timestamp')
                ->orderByDesc('id')
                ->first();

            $newTimestamp = Carbon::parse(
                $data['event_timestamp']
            );

            /*
             * Waktu event baru harus lebih besar daripada
             * waktu event terakhir.
             */
            if ($latestEvent) {
                $latestTimestamp = Carbon::parse(
                    $latestEvent->event_timestamp
                );

                if ($newTimestamp->lessThanOrEqualTo($latestTimestamp)) {
                    throw new InvalidArgumentException(
                        'Waktu tracking harus lebih baru dari event sebelumnya.'
                    );
                }
            }

            /*
             * Simpan riwayat tracking.
             * Event sebelumnya tidak ditimpa atau dihapus.
             */
            $event = $lockedShipment->trackingEvents()->create([
                'status' => $newStatus,
                'event_timestamp' => $newTimestamp,
                'location_id' => $data['location_id'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'] ?? null,
                'created_by' => $userId,
            ]);

            /*
             * Perbarui status utama shipment.
             */
            if ($currentStatus !== $newStatus) {
                $lockedShipment->update([
                    'current_status' => $newStatus,
                ]);
            }

            return $event;
        }, 3);
    }
}
