<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Illuminate\Support\Facades\Auth;

class NavigationController extends Controller
{
    /**
     * Halaman Pelacakan.
     */
    public function tracking()
    {
        $query = TrackingEvent::with([
            'shipment',
            'location',
        ]);

        // Customer hanya melihat tracking pengiriman miliknya.
        if (Auth::user()->role === 'customer') {
            $query->whereHas('shipment', function ($shipmentQuery) {
                $shipmentQuery->where('customer_id', Auth::id());
            });
        }

        // Statistik seluruh data yang boleh dilihat pengguna.
        $totalTrackingHistory = (clone $query)->count();

        $trackedShipments = (clone $query)
            ->distinct()
            ->count('shipment_id');

        // Menampilkan riwayat terbaru terlebih dahulu.
        $trackingEvents = (clone $query)
            ->orderByDesc('event_timestamp')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('tracking.index', compact(
            'trackingEvents',
            'totalTrackingHistory',
            'trackedShipments'
        ));
    }

    /**
     * Halaman Kendala Pengiriman.
     */
    public function exceptions()
    {
        $query = ShipmentException::with([
            'shipment.customer',
        ]);

        // Customer hanya melihat kendala pengiriman miliknya.
        if (Auth::user()->role === 'customer') {
            $query->whereHas('shipment', function ($shipmentQuery) {
                $shipmentQuery->where('customer_id', Auth::id());
            });
        }

        // Statistik kendala berdasarkan data yang boleh dilihat.
        $totalExceptions = (clone $query)->count();

        $openExceptions = (clone $query)
            ->where('status', 'OPEN')
            ->count();

        $investigatingExceptions = (clone $query)
            ->where('status', 'INVESTIGATING')
            ->count();

        $resolvedExceptions = (clone $query)
            ->where('status', 'RESOLVED')
            ->count();

        // Mengurutkan kendala berdasarkan waktu terdeteksi.
        $exceptions = (clone $query)
            ->orderByDesc('detected_at')
            ->orderByDesc('id')
            ->get();

        return view('exceptions.index', compact(
            'exceptions',
            'totalExceptions',
            'openExceptions',
            'investigatingExceptions',
            'resolvedExceptions'
        ));
    }

    /**
     * Halaman Laporan.
     * Hanya Administrator yang boleh mengakses.
     */
    public function reports()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Anda tidak memiliki izin untuk mengakses halaman ini.'
        );

        // Total pengiriman.
        $totalShipments = Shipment::count();

        // Pengiriman dalam perjalanan.
        $inTransit = Shipment::where(
            'current_status',
            'IN_TRANSIT'
        )->count();

        // Pengiriman selesai.
        $delivered = Shipment::where(
            'current_status',
            'DELIVERED'
        )->count();

        // Pengiriman terlambat.
        $delayed = Shipment::where('is_delayed', true)
            ->count();

        // Total kendala.
        $totalExceptions = ShipmentException::count();

        // Total perusahaan ekspedisi.
        $totalCarriers = Carrier::count();

        // Data pengiriman untuk tabel laporan.
        $shipments = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ])
            ->latest()
            ->get();

        return view('reports.index', compact(
            'totalShipments',
            'inTransit',
            'delivered',
            'delayed',
            'totalExceptions',
            'totalCarriers',
            'shipments'
        ));
    }
}
