<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Details - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3478f6',
                        secondary: '#7650f5',
                        page: '#f7f9fc'
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: Inter, Arial, sans-serif;
            background: #f7f9fc;
        }

        .active-menu {
            background: linear-gradient(135deg, #3478f6, #7650f5);
            color: white;
            box-shadow: 0 4px 12px rgba(52, 120, 246, 0.18);
        }

        .menu-link {
            transition: all .2s ease;
        }

        .menu-link:hover {
            background: #eef3ff;
            color: #3478f6;
        }

        #map {
            width: 100%;
            height: 420px;
            border-radius: 14px;
            z-index: 1;
        }
    </style>
</head>

<body class="min-h-screen flex text-slate-800">

@php
    $user = auth()->user();

    $isAdmin = $user && $user->role === 'admin';
    $isOperator = $user && $user->role === 'operator';
    $isCustomer = $user && $user->role === 'customer';

    $canManageIssues = $isAdmin || $isOperator;

    $status = $shipment->current_status;

    $statusClass = match ($status) {
        'DELIVERED' => 'bg-emerald-100 text-emerald-700',
        'IN_TRANSIT' => 'bg-blue-100 text-blue-700',
        'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
        'BOOKED' => 'bg-violet-100 text-violet-700',
        'CREATED' => 'bg-slate-100 text-slate-700',
        default => 'bg-slate-100 text-slate-700',
    };

    $statusLabels = [
        'CREATED' => 'Created',
        'BOOKED' => 'Booked',
        'PICKED_UP' => 'Picked Up',
        'IN_TRANSIT' => 'In Transit',
        'DELIVERED' => 'Delivered',
    ];

    $statusLabel = $statusLabels[$status] ?? $status;

    $trackingStatusColors = [
        'CREATED' => 'bg-slate-100 text-slate-700',
        'BOOKED' => 'bg-violet-100 text-violet-700',
        'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
        'IN_TRANSIT' => 'bg-blue-100 text-blue-700',
        'DELIVERED' => 'bg-emerald-100 text-emerald-700',
    ];

    $typeLabels = [
        'CUSTOMS_HOLD' => 'Customs Hold',
        'WEATHER_DELAY' => 'Weather Delay',
        'PORT_CONGESTION' => 'Port Congestion',
        'DAMAGED' => 'Damaged Goods',
        'MISROUTED' => 'Misrouted',
        'DOCUMENTATION_ISSUE' => 'Documentation Issue',
    ];

    $severityLabels = [
        'LOW' => 'Low',
        'MEDIUM' => 'Medium',
        'HIGH' => 'High',
    ];

    $severityColors = [
        'LOW' => 'bg-blue-100 text-blue-700',
        'MEDIUM' => 'bg-amber-100 text-amber-700',
        'HIGH' => 'bg-red-100 text-red-700',
    ];

    $exceptionStatusLabels = [
        'OPEN' => 'Open',
        'INVESTIGATING' => 'Investigating',
        'RESOLVED' => 'Resolved',
    ];

    $exceptionStatusColors = [
        'OPEN' => 'bg-amber-100 text-amber-700',
        'INVESTIGATING' => 'bg-blue-100 text-blue-700',
        'RESOLVED' => 'bg-emerald-100 text-emerald-700',
    ];

    /*
     * Data ETA dari ShipmentLifecycleController.
     */
    $delay = $delay ?? [];

    $delaySeverity = $delay['severity'] ?? 'NONE';

    $isDelayed = $delay['is_delayed'] ?? false;

    $delaySeverityColors = [
        'LOW' => 'bg-blue-100 text-blue-700',
        'MEDIUM' => 'bg-amber-100 text-amber-700',
        'HIGH' => 'bg-red-100 text-red-700',
        'NONE' => 'bg-emerald-100 text-emerald-700',
    ];

    /*
     * Menyiapkan koordinat tracking untuk peta.
     */
    $trackingMapPoints = $shipment->trackingEvents
        ->map(function ($event) use ($statusLabels) {

            $latitude = $event->latitude
                ?? optional($event->location)->latitude;

            $longitude = $event->longitude
                ?? optional($event->location)->longitude;

            if (
                !is_numeric($latitude) ||
                !is_numeric($longitude)
            ) {
                return null;
            }

            $latitude = (float) $latitude;
            $longitude = (float) $longitude;

            if (
                $latitude < -90 ||
                $latitude > 90 ||
                $longitude < -180 ||
                $longitude > 180
            ) {
                return null;
            }

            return [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'status' => $statusLabels[$event->status] ?? $event->status,
                'location' => optional($event->location)->name
                    ?? 'Tracking Location',
                'description' => $event->description ?? '-',
                'timestamp' => $event->event_timestamp
                    ? $event->event_timestamp->format('d-m-Y H:i')
                    : '-',
            ];
        })
        ->filter()
        ->values();
@endphp


<!-- SIDEBAR -->
<aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between hidden md:flex shrink-0">

    <div>
        <div class="h-20 px-6 flex items-center gap-3 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xl font-bold shadow"
                 style="background:linear-gradient(135deg,#3478f6,#7650f5)">
                📦
            </div>

            <span class="text-lg font-bold text-slate-800">
                CargoTrace
            </span>
        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-slate-700">
                <span>📊</span>
                Dashboard
            </a>

            <a href="{{ route('shipments.index') }}"
               class="active-menu flex items-center gap-3 px-4 py-3 rounded-xl font-semibold">
                <span>📦</span>
                Shipments
            </a>

            <a href="{{ route('tracking.index') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-slate-700">
                <span>📍</span>
                Tracking
            </a>

            <a href="{{ route('exceptions.index') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-slate-700">
                <span>⚠️</span>
                Shipment Issues
            </a>

            @if($isAdmin)
                <a href="{{ route('carriers.index') }}"
                   class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-slate-700">
                    <span>🚚</span>
                    Couriers
                </a>

                <a href="{{ route('reports.index') }}"
                   class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-slate-700">
                    <span>📈</span>
                    Reports
                </a>
            @endif

        </nav>
    </div>

    <div class="p-4 border-t border-slate-100">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="menu-link flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-600 font-medium">
                <span>🚪</span>
                Logout
            </button>
        </form>
    </div>
</aside>


<!-- MAIN CONTENT -->
<div class="flex-1 min-w-0 flex flex-col">

    <!-- HEADER -->
    <header class="h-16 px-6 md:px-8 bg-white border-b border-slate-200 flex items-center justify-between">

        <a href="{{ route('shipments.index') }}"
           class="text-sm font-semibold text-primary hover:text-secondary transition">
            ← Back to Shipments
        </a>

        <div class="flex items-center gap-3">

            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold"
                 style="background:linear-gradient(135deg,#3478f6,#7650f5)">
                {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
            </div>

            <div>
                <span class="text-sm font-semibold text-slate-700 hidden sm:inline">
                    {{ $user->name ?? 'System Admin' }}
                </span>

                <p class="text-xs text-slate-400 text-right">
                    {{ ucfirst($user->role ?? '') }}
                </p>
            </div>

        </div>
    </header>


    <!-- PAGE CONTENT -->
    <main class="p-5 md:p-8 space-y-6 overflow-y-auto">

        <!-- NOTIFICATIONS -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
                <p class="font-bold mb-2">
                    There are errors in the submitted data:
                </p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- SHIPMENT DETAILS -->
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-100 pb-5 mb-5">

                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">
                        Shipment Details
                    </span>

                    <h2 class="text-2xl font-bold text-slate-800 mt-1">
                        {{ $shipment->shipment_number }}
                    </h2>
                </div>

                <span class="px-4 py-2 rounded-full text-xs font-bold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-6 text-sm">

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Customer
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ optional($shipment->customer)->name ?? '-' }}
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Courier
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ optional($shipment->carrier)->name ?? '-' }}
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Cargo Type
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ $shipment->cargo_type ?? '-' }}
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Origin Location
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ optional($shipment->origin)->name
                            ?? optional($shipment->origin)->city
                            ?? '-' }}
                    </span>

                    @if(optional($shipment->origin)->country)
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $shipment->origin->country }}
                        </p>
                    @endif
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Destination Location
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ optional($shipment->destination)->name
                            ?? optional($shipment->destination)->city
                            ?? '-' }}
                    </span>

                    @if(optional($shipment->destination)->country)
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $shipment->destination->country }}
                        </p>
                    @endif
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Weight and Volume
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ number_format((float) $shipment->weight, 2) }} kg /
                        {{ number_format((float) $shipment->volume, 2) }} m³
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Expected Departure
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ $shipment->expected_departure
                            ? $shipment->expected_departure->format('d-m-Y H:i')
                            : '-' }}
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Expected Arrival
                    </span>

                    <span class="font-semibold text-slate-800">
                        {{ $shipment->expected_arrival
                            ? $shipment->expected_arrival->format('d-m-Y H:i')
                            : '-' }}
                    </span>
                </div>

                <div>
                    <span class="block text-xs font-bold text-slate-400 uppercase mb-2">
                        Current Status
                    </span>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

            </div>
        </section>


        <!-- ETA AND DELAY INFORMATION -->
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="mb-5">
                <h3 class="text-lg font-bold text-slate-800">
                    ⏱️ ETA & Delay Information
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Estimated arrival and shipment delay analysis.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <!-- EXPECTED ARRIVAL -->
                <div class="bg-slate-50 rounded-xl p-5">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">
                        Jadwal Kedatangan (Expected Arrival)
                    </p>

                    <p class="text-base font-bold text-slate-800">
                        {{ $shipment->expected_arrival
                            ? $shipment->expected_arrival->format('d-m-Y H:i')
                            : '-' }}
                    </p>

                    <p class="text-xs text-slate-500 mt-2">
                        Jadwal kedatangan yang direncanakan.
                    </p>
                </div>

                <!-- ESTIMATED ARRIVAL -->
                <div class="bg-slate-50 rounded-xl p-5">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">
                        Perkiraan Tiba Terbaru (Estimated Arrival)
                    </p>

                    <p class="text-base font-bold text-slate-800">
                        {{ $shipment->estimated_arrival
                            ? $shipment->estimated_arrival->format('d-m-Y H:i')
                            : '-' }}
                    </p>

                    <p class="text-xs text-slate-500 mt-2">
                        Perkiraan waktu kedatangan berdasarkan pembaruan terakhir.
                    </p>
                </div>

                <!-- DELAY STATUS -->
                <div class="bg-slate-50 rounded-xl p-5">
                    <p class="text-xs font-bold text-slate-400 uppercase mb-2">
                        Delay Status
                    </p>

                    @if($isDelayed)
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                            Delayed
                        </span>
                    @elseif(!$shipment->expected_arrival || !$shipment->estimated_arrival)
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                            ETA Not Available
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                            On Time
                        </span>
                    @endif
                </div>

            </div>

            <div class="mt-5 border border-slate-200 rounded-xl p-5">

                <div class="flex flex-col sm:flex-row justify-between gap-3 mb-4">

                    <div>
                        <p class="text-sm font-bold text-slate-700">
                            Delay Analysis
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            Comparison between Estimated Arrival and Expected Arrival.
                        </p>
                    </div>

                    <span class="self-start px-3 py-1 rounded-full text-xs font-bold {{ $delaySeverityColors[$delaySeverity] ?? 'bg-slate-100 text-slate-600' }}">
                        Severity: {{ $delaySeverity }}
                    </span>

                </div>

                @if($isDelayed)

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                        <div>
                            <p class="text-xs text-slate-400 font-semibold uppercase">
                                Delay Hours
                            </p>

                            <p class="text-2xl font-bold text-red-600 mt-1">
                                {{ number_format((float) ($delay['delay_hours'] ?? 0), 2) }}
                                <span class="text-sm font-medium">hours</span>
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400 font-semibold uppercase">
                                Delay Days
                            </p>

                            <p class="text-2xl font-bold text-slate-800 mt-1">
                                {{ number_format((float) ($delay['delay_days'] ?? 0), 2) }}
                                <span class="text-sm font-medium">days</span>
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400 font-semibold uppercase">
                                Delay Category
                            </p>

                            <p class="text-xl font-bold mt-1 {{ $delaySeverity === 'HIGH' ? 'text-red-600' : ($delaySeverity === 'MEDIUM' ? 'text-amber-600' : 'text-blue-600') }}">
                                {{ $severityLabels[$delaySeverity] ?? $delaySeverity }}
                            </p>
                        </div>

                    </div>

                @elseif(!$shipment->expected_arrival || !$shipment->estimated_arrival)

                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                        <p class="text-sm font-semibold text-amber-700">
                            ETA analysis is not available because Expected Arrival or Estimated Arrival has not been configured.
                        </p>
                    </div>

                @else

                    <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-4">
                        <p class="text-sm font-semibold text-emerald-700">
                            {{ $delay['message'] ?? 'Shipment is currently on schedule.' }}
                        </p>
                    </div>

                @endif

                <p class="text-xs text-slate-500 mt-4">
                    {{ $delay['threshold'] ?? 'ETA atau Expected Arrival belum tersedia.' }}
                </p>

            </div>
        </section>


        <!-- TRACKING HISTORY -->
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="mb-5">
                <h3 class="text-lg font-bold text-slate-800">
                    📍 Tracking History
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    History of shipment status and location updates.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500">
                            <th class="py-3 px-4 font-semibold">No.</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold">Location</th>
                            <th class="py-3 px-4 font-semibold">Description</th>
                            <th class="py-3 px-4 font-semibold">Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($shipment->trackingEvents->sortByDesc('event_timestamp') as $index => $event)

                            @php
                                $eventStatus = $event->status ?? '';
                                $eventStatusLabel = $statusLabels[$eventStatus] ?? $eventStatus;
                                $eventLocation = $event->location;
                            @endphp

                            <tr class="border-b border-slate-100 hover:bg-slate-50">

                                <td class="py-4 px-4 text-slate-600">
                                    {{ $index + 1 }}
                                </td>

                                <td class="py-4 px-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $trackingStatusColors[$eventStatus] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $eventStatusLabel ?: '-' }}
                                    </span>
                                </td>

                                <td class="py-4 px-4 text-slate-700">
                                    @if($eventLocation)
                                        <span class="font-semibold">
                                            {{ $eventLocation->name ?? '-' }}
                                        </span>

                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $eventLocation->city ?? '' }}

                                            @if($eventLocation->country)
                                                , {{ $eventLocation->country }}
                                            @endif
                                        </p>
                                    @else
                                        <span class="text-slate-400">
                                            Location unavailable
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-slate-600">
                                    {{ $event->description ?? '-' }}
                                </td>

                                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $event->event_timestamp
                                        ? $event->event_timestamp->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    No tracking history available for this shipment.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>


        <!-- ADD SHIPMENT ISSUE -->
        @if($canManageIssues)

            <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-lg font-bold text-slate-800">
                        ⚠️ Report Shipment Issue
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Submit a report if there is a problem with this shipment.
                    </p>
                </div>

                @if($shipment->current_status !== 'DELIVERED')

                    <form
                        action="{{ route('exceptions.store', $shipment->id) }}"
                        method="POST"
                        class="space-y-5"
                    >
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Issue Type
                                </label>

                                <select
                                    name="exception_type"
                                    required
                                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                >
                                    <option value="">Select issue type</option>

                                    @foreach($typeLabels as $value => $label)
                                        <option value="{{ $value }}" @selected(old('exception_type') == $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Issue Severity
                                </label>

                                <select
                                    name="severity"
                                    required
                                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                >
                                    <option value="">Select severity</option>

                                    @foreach($severityLabels as $value => $label)
                                        <option value="{{ $value }}" @selected(old('severity') == $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Issue Date and Time
                                </label>

                                <input
                                    type="datetime-local"
                                    name="detected_at"
                                    value="{{ old('detected_at', now()->format('Y-m-d\TH:i')) }}"
                                    required
                                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                >
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Issue Description
                                </label>

                                <textarea
                                    name="description"
                                    rows="4"
                                    minlength="5"
                                    maxlength="2000"
                                    required
                                    placeholder="Describe the issue with this shipment..."
                                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                >{{ old('description') }}</textarea>
                            </div>

                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="px-6 py-3 rounded-xl text-white font-semibold shadow-sm hover:opacity-90 transition"
                                style="background:linear-gradient(135deg,#3478f6,#7650f5)"
                            >
                                + Save Issue
                            </button>
                        </div>

                    </form>

                @else

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm text-slate-500">
                        This shipment has been delivered. Adding new issues is disabled.
                    </div>

                @endif

            </section>

        @endif


        <!-- SHIPMENT ISSUE HISTORY -->
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="mb-5">
                <h3 class="text-lg font-bold text-slate-800">
                    Shipment Issue History
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    List of all issues reported for this shipment.
                </p>
            </div>

            <div class="space-y-4">

                @forelse($shipment->exceptions->sortByDesc('detected_at') as $exception)

                    <div class="border border-slate-200 rounded-xl p-5">

                        <div class="flex flex-col md:flex-row justify-between gap-3">

                            <div>
                                <h4 class="font-bold text-slate-800">
                                    {{ $typeLabels[$exception->exception_type] ?? $exception->exception_type }}
                                </h4>

                                <p class="text-xs text-slate-500 mt-2">
                                    Date:
                                    {{ $exception->detected_at
                                        ? $exception->detected_at->format('d-m-Y H:i')
                                        : '-' }}
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-2">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $severityColors[$exception->severity] ?? 'bg-slate-100 text-slate-600' }}">
                                    Severity:
                                    {{ $severityLabels[$exception->severity] ?? $exception->severity }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $exceptionStatusColors[$exception->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $exceptionStatusLabels[$exception->status] ?? $exception->status }}
                                </span>

                            </div>

                        </div>

                        <div class="bg-slate-50 rounded-lg p-4 mt-4 text-sm text-slate-700">
                            {{ $exception->notes ?? 'No description available.' }}
                        </div>

                        @if($exception->resolved_at)
                            <p class="text-xs text-emerald-700 mt-3">
                                Resolved at:
                                {{ $exception->resolved_at->format('d-m-Y H:i') }}
                            </p>
                        @endif

                    </div>

                @empty

                    <div class="text-center py-8 text-slate-400">
                        No shipment issues have been reported.
                    </div>

                @endforelse

            </div>

        </section>


        <!-- SHIPMENT MAP -->
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="mb-5">
                <h3 class="text-lg font-bold text-slate-800">
                    🗺️ Shipment Map
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Origin, destination, and recorded tracking locations.
                </p>
            </div>

            <div id="map" class="border border-slate-200"></div>

            <div class="flex flex-wrap gap-5 mt-4 text-xs text-slate-500">

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                    Origin
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-violet-500"></span>
                    Destination
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    Tracking Event
                </div>

            </div>

            <p class="text-xs text-slate-400 mt-3">
                Map data © OpenStreetMap contributors.
            </p>

        </section>

    </main>
</div>


<!-- LEAFLET MAP -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const mapElement = document.getElementById('map');

    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    const origin = {
        latitude: @json(optional($shipment->origin)->latitude),
        longitude: @json(optional($shipment->origin)->longitude),
        name: @json(
            optional($shipment->origin)->name
            ?? optional($shipment->origin)->city
            ?? 'Origin Location'
        )
    };

    const destination = {
        latitude: @json(optional($shipment->destination)->latitude),
        longitude: @json(optional($shipment->destination)->longitude),
        name: @json(
            optional($shipment->destination)->name
            ?? optional($shipment->destination)->city
            ?? 'Destination Location'
        )
    };

    const shipmentNumber = @json($shipment->shipment_number);

    const trackingPoints = @json($trackingMapPoints);

    function validCoordinates(latitude, longitude) {

        if (
            latitude === null ||
            longitude === null ||
            latitude === '' ||
            longitude === ''
        ) {
            return false;
        }

        const lat = Number(latitude);
        const lng = Number(longitude);

        return Number.isFinite(lat) &&
            Number.isFinite(lng) &&
            lat >= -90 &&
            lat <= 90 &&
            lng >= -180 &&
            lng <= 180;
    }

    const mapPoints = [];

    if (validCoordinates(origin.latitude, origin.longitude)) {
        mapPoints.push({
            type: 'origin',
            latitude: Number(origin.latitude),
            longitude: Number(origin.longitude),
            name: origin.name
        });
    }

    if (validCoordinates(destination.latitude, destination.longitude)) {
        mapPoints.push({
            type: 'destination',
            latitude: Number(destination.latitude),
            longitude: Number(destination.longitude),
            name: destination.name
        });
    }

    trackingPoints.forEach(function (point) {

        if (!validCoordinates(point.latitude, point.longitude)) {
            return;
        }

        mapPoints.push({
            type: 'tracking',
            latitude: Number(point.latitude),
            longitude: Number(point.longitude),
            status: point.status,
            name: point.location,
            description: point.description,
            timestamp: point.timestamp
        });

    });

    /*
     * Jangan menampilkan lokasi default jika koordinat tidak tersedia.
     */
    if (mapPoints.length === 0) {

        mapElement.innerHTML = '';

        const message = document.createElement('div');

        message.className =
            'h-full flex items-center justify-center text-center text-sm text-slate-500 p-6';

        message.textContent =
            'Map coordinates are not available for this shipment yet.';

        mapElement.appendChild(message);

        return;
    }

    const firstPoint = mapPoints[0];

    const map = L.map('map').setView(
        [firstPoint.latitude, firstPoint.longitude],
        6
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const bounds = [];

    function createPopup(title, details) {

        const container = document.createElement('div');

        const heading = document.createElement('strong');
        heading.textContent = title;

        container.appendChild(heading);

        details.forEach(function (detail) {

            const paragraph = document.createElement('p');

            paragraph.textContent = detail;

            container.appendChild(paragraph);

        });

        return container;
    }

    /*
     * Origin marker.
     */
    const originPoint = mapPoints.find(function (point) {
        return point.type === 'origin';
    });

    if (originPoint) {

        const coordinates = [
            originPoint.latitude,
            originPoint.longitude
        ];

        L.circleMarker(coordinates, {
            radius: 9,
            color: '#2563eb',
            fillColor: '#3b82f6',
            fillOpacity: 1,
            weight: 2
        })
        .addTo(map)
        .bindPopup(createPopup('Origin', [
            originPoint.name,
            'Shipment: ' + shipmentNumber
        ]));

        bounds.push(coordinates);
    }

    /*
     * Destination marker.
     */
    const destinationPoint = mapPoints.find(function (point) {
        return point.type === 'destination';
    });

    if (destinationPoint) {

        const coordinates = [
            destinationPoint.latitude,
            destinationPoint.longitude
        ];

        L.circleMarker(coordinates, {
            radius: 9,
            color: '#7c3aed',
            fillColor: '#8b5cf6',
            fillOpacity: 1,
            weight: 2
        })
        .addTo(map)
        .bindPopup(createPopup('Destination', [
            destinationPoint.name,
            'Shipment: ' + shipmentNumber
        ]));

        bounds.push(coordinates);
    }

    /*
     * Tracking event markers.
     */
    const trackingCoordinates = [];

    mapPoints
        .filter(function (point) {
            return point.type === 'tracking';
        })
        .forEach(function (point) {

            const coordinates = [
                point.latitude,
                point.longitude
            ];

            L.circleMarker(coordinates, {
                radius: 7,
                color: '#059669',
                fillColor: '#10b981',
                fillOpacity: 1,
                weight: 2
            })
            .addTo(map)
            .bindPopup(createPopup('Tracking Event', [
                'Status: ' + (point.status || '-'),
                'Location: ' + (point.name || '-'),
                'Description: ' + (point.description || '-'),
                'Time: ' + (point.timestamp || '-')
            ]));

            trackingCoordinates.push(coordinates);
            bounds.push(coordinates);

        });

    /*
     * Garis rute origin ke destination.
     */
    if (originPoint && destinationPoint) {

        const routeCoordinates = [
            [originPoint.latitude, originPoint.longitude],
            ...trackingCoordinates,
            [destinationPoint.latitude, destinationPoint.longitude]
        ];

        L.polyline(routeCoordinates, {
            color: '#3478f6',
            weight: 4,
            opacity: 0.8,
            dashArray: '8, 8'
        }).addTo(map);
    }

    /*
     * Sesuaikan tampilan peta dengan seluruh marker.
     */
    if (bounds.length > 1) {

        map.fitBounds(bounds, {
            padding: [40, 40],
            maxZoom: 12
        });

    } else {

        map.setView(bounds[0], 8);

    }

    setTimeout(function () {
        map.invalidateSize();
    }, 300);

});
</script>

</body>
</html>