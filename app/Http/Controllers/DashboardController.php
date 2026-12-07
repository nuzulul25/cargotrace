<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query dasar pengiriman.
        // Customer hanya dapat mengakses pengiriman miliknya.
        $shipmentBaseQuery = Shipment::query();

        if ($user->role === 'customer') {
            $shipmentBaseQuery->where('customer_id', $user->id);
        }

        // Statistik pengiriman
        $totalShipments = (clone $shipmentBaseQuery)->count();

        $inTransitCount = (clone $shipmentBaseQuery)
            ->where('current_status', 'IN_TRANSIT')
            ->count();

        $deliveredCount = (clone $shipmentBaseQuery)
            ->where('current_status', 'DELIVERED')
            ->count();

        $delayedCount = (clone $shipmentBaseQuery)
            ->where('is_delayed', true)
            ->count();

        // Query dasar kendala pengiriman
        $exceptionBaseQuery = ShipmentException::query()
            ->whereHas('shipment', function ($query) use ($user) {
                if ($user->role === 'customer') {
                    $query->where('customer_id', $user->id);
                }
            });

        // Statistik kendala
        $totalExceptions = (clone $exceptionBaseQuery)->count();

        $openExceptions = (clone $exceptionBaseQuery)
            ->where('status', 'OPEN')
            ->count();

        // Data pengiriman terbaru untuk tabel dashboard
        $search = $request->input('search');

        $shipmentQuery = (clone $shipmentBaseQuery)->with([
            'customer',
            'carrier',
            'origin',
            'destination',
        ]);

        if ($search) {
            $shipmentQuery->where(function ($query) use ($search) {
                $query->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        $shipments = $shipmentQuery
            ->latest()
            ->take(6)
            ->get();

        // Label status untuk tampilan Dashboard
        $statusLabels = [
            'CREATED' => 'Created',
            'BOOKED' => 'Booked',
            'PICKED_UP' => 'Picked Up',
            'IN_TRANSIT' => 'In Transit',
            'DELIVERED' => 'Delivered',
        ];

        // Jumlah pengiriman berdasarkan status
        $statusValues = [];

        foreach (array_keys($statusLabels) as $status) {
            $statusValues[] = (clone $shipmentBaseQuery)
                ->where('current_status', $status)
                ->count();
        }

        // Jumlah pengiriman selama 7 hari terakhir
        $dailyShipmentLabels = [];
        $dailyShipmentValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $dailyShipmentLabels[] = $date->format('d/m');

            $dailyShipmentValues[] = (clone $shipmentBaseQuery)
                ->whereDate('created_at', $date->toDateString())
                ->count();
        }

        // Lima lokasi tujuan terbanyak
        $topLocations = (clone $shipmentBaseQuery)
            ->selectRaw('destination_id, COUNT(*) as total')
            ->with('destination')
            ->groupBy('destination_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Mengambil pengiriman untuk peta
        $allShipmentsForMap = (clone $shipmentBaseQuery)
            ->with([
                'origin',
                'destination',
            ])
            ->get();

        $shipmentIds = $allShipmentsForMap->pluck('id');

        // Mengambil koordinat riwayat pelacakan
        $eventsByShipment = TrackingEvent::query()
            ->whereIn('shipment_id', $shipmentIds)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('event_timestamp')
            ->get()
            ->groupBy('shipment_id');

        // Membentuk jalur asal -> riwayat tracking -> tujuan
        $mapRoutes = $allShipmentsForMap->map(function ($shipment) use (
            $eventsByShipment,
            $statusLabels
        ) {
            $points = [];

            $addPoint = function (
                $latitude,
                $longitude,
                $label
            ) use (&$points) {

                if (
                    !is_numeric($latitude) ||
                    !is_numeric($longitude)
                ) {
                    return;
                }

                $latitude = (float) $latitude;
                $longitude = (float) $longitude;

                if (
                    $latitude < -90 || $latitude > 90 ||
                    $longitude < -180 || $longitude > 180
                ) {
                    return;
                }

                // Menghindari koordinat berulang secara berurutan
                $lastPoint = count($points)
                    ? $points[count($points) - 1]
                    : null;

                if (
                    $lastPoint &&
                    $lastPoint['latitude'] === $latitude &&
                    $lastPoint['longitude'] === $longitude
                ) {
                    return;
                }

                $points[] = [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'label' => $label,
                ];
            };

            $origin = $shipment->origin;
            $destination = $shipment->destination;

            // Titik awal pengiriman
            if ($origin) {
                $addPoint(
                    $origin->latitude,
                    $origin->longitude,
                    'Origin'
                );
            }

            // Seluruh titik tracking berdasarkan waktu
            foreach (
                $eventsByShipment->get($shipment->id, collect())
                as $event
            ) {
                $addPoint(
                    $event->latitude,
                    $event->longitude,
                    'Tracking History'
                );
            }

            // Titik akhir pengiriman
            if ($destination) {
                $addPoint(
                    $destination->latitude,
                    $destination->longitude,
                    'Destination'
                );
            }

            $originName = $origin
                ? trim(
                    ($origin->name ?? $origin->city ?? 'Origin')
                    . ', '
                    . ($origin->country ?? '')
                )
                : 'Origin unavailable';

            $destinationName = $destination
                ? trim(
                    ($destination->name ?? $destination->city ?? 'Destination')
                    . ', '
                    . ($destination->country ?? '')
                )
                : 'Destination unavailable';

            return [
                'shipment' => $shipment->shipment_number
                    ?? 'Shipment #' . $shipment->id,

                'status' => $statusLabels[$shipment->current_status]
                    ?? str_replace(
                        '_',
                        ' ',
                        $shipment->current_status ?? '-'
                    ),

                'origin' => $originName,
                'destination' => $destinationName,
                'points' => $points,
            ];
        })->filter(function ($route) {

            // Minimal dua koordinat agar rute dapat digambar
            return count($route['points']) >= 2;

        })->values();

        return view('dashboard', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'totalExceptions',
            'openExceptions',
            'shipments',
            'statusLabels',
            'statusValues',
            'dailyShipmentLabels',
            'dailyShipmentValues',
            'topLocations',
            'mapRoutes',
            'search'
        ));
    }
}
