<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Menghitung keterlambatan berdasarkan:
     * Estimated Arrival dibandingkan Expected Arrival.
     *
     * Threshold sesuai PPT:
     * 0-6 jam       : LOW
     * >6-24 jam     : MEDIUM
     * >24 jam       : HIGH
     */
    public static function calculateDelay(Shipment $shipment): array
    {
        if (
            !$shipment->estimated_arrival ||
            !$shipment->expected_arrival
        ) {
            return [
                'is_delayed' => false,
                'delay_seconds' => 0,
                'delay_minutes' => 0,
                'delay_hours' => 0,
                'delay_days' => 0,
                'severity' => 'NONE',
                'threshold' => 'ETA atau Expected Arrival belum tersedia.',
                'expected_arrival' => $shipment->expected_arrival,
                'estimated_arrival' => $shipment->estimated_arrival,
                'message' => 'ETA atau Expected Arrival belum diatur.',
            ];
        }

        $expected = Carbon::parse($shipment->expected_arrival);
        $estimated = Carbon::parse($shipment->estimated_arrival);

        /*
         * Hitung selisih dalam detik agar batas 6 dan 24 jam
         * tidak salah akibat pembulatan jam.
         */
        $delaySeconds = max(
            0,
            $estimated->getTimestamp() - $expected->getTimestamp()
        );

        // Tidak terlambat.
        if ($delaySeconds === 0) {
            return [
                'is_delayed' => false,
                'delay_seconds' => 0,
                'delay_minutes' => 0,
                'delay_hours' => 0,
                'delay_days' => 0,
                'severity' => 'NONE',
                'threshold' => 'Tidak melewati Expected Arrival.',
                'expected_arrival' => $expected->toDateTimeString(),
                'estimated_arrival' => $estimated->toDateTimeString(),
                'message' => 'Pengiriman tepat waktu / sesuai jadwal.',
            ];
        }

        $delayMinutes = round($delaySeconds / 60, 2);
        $delayHours = round($delaySeconds / 3600, 2);
        $delayDays = round($delaySeconds / 86400, 2);

        /*
         * Penentuan severity berdasarkan durasi sebenarnya,
         * bukan hasil pembulatan delay_hours.
         */
        if ($delaySeconds <= 6 * 60 * 60) {
            $severity = 'LOW';
            $threshold = 'Keterlambatan 0-6 jam.';
        } elseif ($delaySeconds <= 24 * 60 * 60) {
            $severity = 'MEDIUM';
            $threshold = 'Keterlambatan lebih dari 6 sampai 24 jam.';
        } else {
            $severity = 'HIGH';
            $threshold = 'Keterlambatan lebih dari 24 jam.';
        }

        return [
            'is_delayed' => true,
            'delay_seconds' => $delaySeconds,
            'delay_minutes' => $delayMinutes,
            'delay_hours' => $delayHours,
            'delay_days' => $delayDays,
            'severity' => $severity,
            'threshold' => $threshold,
            'expected_arrival' => $expected->toDateTimeString(),
            'estimated_arrival' => $estimated->toDateTimeString(),
            'message' => "Terlambat selama {$delayHours} jam (Kategori: {$severity}).",
        ];
    }
}
