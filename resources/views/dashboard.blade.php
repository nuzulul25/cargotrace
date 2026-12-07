
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f7f9fc;
        }

        .menu-active {
            background: linear-gradient(110deg, #3478f6, #7650f5);
            color: white;
            box-shadow: 0 5px 14px rgba(83, 99, 245, .22);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 21px;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #edf0f6;
            border-radius: 18px;
            box-shadow: 0 3px 14px rgba(15, 23, 42, .035);
        }

        #tracking-map {
            height: 430px;
            width: 100%;
            border-radius: 13px;
            z-index: 1;
        }

        .vehicle-marker {
            background: transparent;
            border: none;
        }

        .vehicle-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 3px solid #3478f6;
            border-radius: 50%;
            font-size: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,.25);
        }

        .map-legend {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: #64748b;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            transition: all .25s ease;
        }

        .menu-link:not(.menu-active):hover {
            background: linear-gradient(110deg, #eff6ff, #f5f3ff);
            color: #3478f6;
            transform: translateX(3px);
        }

        .menu-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 17px;
            transition: all .25s ease;
        }

        .menu-active .menu-icon {
            background: rgba(255,255,255,.20);
            box-shadow: 0 2px 7px rgba(255,255,255,.12);
        }

        .menu-icon-blue { background: #eff6ff; }
        .menu-icon-violet { background: #f3e8ff; }
        .menu-icon-cyan { background: #ecfeff; }
        .menu-icon-orange { background: #fff7ed; }
        .menu-icon-green { background: #ecfdf5; }
        .menu-icon-red { background: #fff1f2; }

        .menu-link:not(.menu-active):hover .menu-icon {
            transform: scale(1.08);
        }

        .welcome-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #edf5ff 0%, #f2efff 100%);
            border: 1px solid #dce7ff;
            border-radius: 20px;
            padding: 22px;
        }

        .welcome-panel::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -65px;
            top: -85px;
            border-radius: 50%;
            background: rgba(118, 80, 245, .09);
            pointer-events: none;
        }

        .welcome-title {
            color: #1e3a8a;
        }

        .welcome-name {
            background: linear-gradient(110deg, #3478f6, #7650f5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 999px;
            background: white;
            color: #6850dc;
            border: 1px solid #e4ddff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .07em;
        }

        @media (max-width: 768px) {
            #tracking-map {
                height: 320px;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

@php
    /*
    |--------------------------------------------------------------------------
    | DATA PENGGUNA
    |--------------------------------------------------------------------------
    */

    $currentUser = auth()->user();
    $currentRole = $currentUser->role ?? 'customer';
    $isAdmin = $currentUser->hasRole('admin');
    $isOperator = $currentUser->hasRole('operator');
    $canManageShipments = $isAdmin || $isOperator;

    $search = $search ?? request('search', '');

    /*
    |--------------------------------------------------------------------------
    | LABEL STATUS PENGIRIMAN
    |--------------------------------------------------------------------------
    */

    $statusLabels = [
        'CREATED' => 'Created',
        'BOOKED' => 'Booked',
        'PICKED_UP' => 'Picked Up',
        'IN_TRANSIT' => 'In Transit',
        'DELIVERED' => 'Delivered',
    ];

    /*
    |--------------------------------------------------------------------------
    | DATA PETA
    |--------------------------------------------------------------------------
    | Customer hanya dapat melihat peta pengiriman miliknya.
    */

    $mapQuery = \App\Models\Shipment::with([
        'origin',
        'destination',
        'trackingEvents'
    ]);

    if ($currentUser->hasRole('customer')) {
        $mapQuery->where('customer_id', $currentUser->id);
    }

    $mapShipments = $mapQuery->get();

    $routeData = $mapShipments->map(function ($shipment) {

        $events = $shipment->trackingEvents
            ->filter(function ($event) {
                return $event->latitude !== null
                    && $event->longitude !== null;
            })
            ->sortBy('event_timestamp')
            ->map(function ($event) {
                return [
                    'lat' => (float) $event->latitude,
                    'lng' => (float) $event->longitude,
                    'status' => $event->status ?? '',
                    'time' => $event->event_timestamp,
                    'location' => $event->description ?? '',
                ];
            })
            ->values();

        $origin = $shipment->origin;
        $destination = $shipment->destination;

        if (
            !$origin ||
            !$destination ||
            $origin->latitude === null ||
            $origin->longitude === null ||
            $destination->latitude === null ||
            $destination->longitude === null
        ) {
            return null;
        }

        return [
            'id' => $shipment->id,
            'number' => $shipment->shipment_number,
            'status' => $shipment->current_status,

            'origin' => [
                'name' => $origin->name,
                'city' => $origin->city,
                'country' => $origin->country,
                'lat' => (float) $origin->latitude,
                'lng' => (float) $origin->longitude,
            ],

            'destination' => [
                'name' => $destination->name,
                'city' => $destination->city,
                'country' => $destination->country,
                'lat' => (float) $destination->latitude,
                'lng' => (float) $destination->longitude,
            ],

            'events' => $events,
        ];
    })->filter()->values();

    /*
    |--------------------------------------------------------------------------
    | NILAI DEFAULT DATA DASHBOARD
    |--------------------------------------------------------------------------
    */

    $totalShipments = $totalShipments ?? 0;
    $inTransitCount = $inTransitCount ?? 0;
    $deliveredCount = $deliveredCount ?? 0;
    $openExceptions = $openExceptions ?? 0;
    $totalExceptions = $totalExceptions ?? 0;

    $statusValues = $statusValues ?? [0, 0, 0, 0, 0];
    $dailyShipmentLabels = $dailyShipmentLabels ?? [];
    $dailyShipmentValues = $dailyShipmentValues ?? [];

    $topLocations = $topLocations ?? collect();
    $shipments = $shipments ?? collect();

    $unreadNotifications = $currentUser
        ->cargoNotifications()
        ->whereNull('read_at')
        ->count();
@endphp

<div class="min-h-screen md:flex">

    {{-- SIDEBAR --}}
    <aside class="w-full md:w-64 bg-white border-r border-slate-100 md:min-h-screen md:fixed md:left-0 md:top-0 flex flex-col justify-between">

        <div>
            {{-- LOGO --}}
            <div class="px-6 py-7 flex items-center gap-3 border-b border-slate-100">
                <div class="w-11 h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-blue-200">
                    📦
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-tight">
                        Cargo<span class="text-blue-600">Trace</span>
                    </h1>

                    <p class="text-[10px] text-slate-400 tracking-widest uppercase">
                        Sistem Manajemen Logistik
                    </p>
                </div>
            </div>

            {{-- MENU NAVIGASI --}}
            <nav class="p-4 space-y-2">

                {{-- DASHBOARD --}}
                <a href="{{ route('dashboard') }}"
                   class="menu-link {{ request()->routeIs('dashboard') ? 'menu-active' : 'text-slate-600' }} text-sm font-semibold">

                    <span class="menu-icon menu-icon-blue">🏠</span>
                    <span>Dashboard</span>
                </a>

                {{-- SHIPMENTS --}}
                <a href="{{ route('shipments.index') }}"
                   class="menu-link {{ request()->routeIs('shipments.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                    <span class="menu-icon menu-icon-blue">📦</span>
                    <span>Shipments</span>
                </a>

                {{-- TRACKING --}}
                <a href="{{ route('tracking.index') }}"
                   class="menu-link {{ request()->routeIs('tracking.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                    <span class="menu-icon menu-icon-cyan">📍</span>
                    <span>Tracking</span>
                </a>

                {{-- NOTIFICATIONS --}}
                <a href="{{ url('/notifications') }}"
                   class="menu-link {{ request()->is('notifications*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                    <span class="menu-icon menu-icon-red">🔔</span>
                    <span>Notifications</span>

                    @if($unreadNotifications > 0)
                        <span class="ml-auto rounded-full bg-red-500 px-2 py-1 text-xs font-bold text-white">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </a>

                {{-- SHIPMENT ISSUES --}}
                <a href="{{ route('exceptions.index') }}"
                   class="menu-link {{ request()->routeIs('exceptions.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                    <span class="menu-icon menu-icon-orange">⚠️</span>
                    <span>Shipment Issues</span>
                </a>

                {{-- COURIERS --}}
                @if($isAdmin)
                    <a href="{{ route('carriers.index') }}"
                       class="menu-link {{ request()->routeIs('carriers.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                        <span class="menu-icon menu-icon-green">🚚</span>
                        <span>Couriers</span>
                    </a>
                @endif

                {{-- REPORTS --}}
                @if($isAdmin)
                    <a href="{{ route('reports.index') }}"
                       class="menu-link {{ request()->routeIs('reports.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                        <span class="menu-icon menu-icon-violet">📊</span>
                        <span>Reports</span>
                    </a>
                @endif

                {{-- AUDIT LOGS KHUSUS ADMIN --}}
                @if($isAdmin)
                    <a href="{{ route('audit-logs.index') }}"
                       class="menu-link {{ request()->routeIs('audit-logs.*') ? 'menu-active' : 'text-slate-600' }} text-sm font-medium">

                        <span class="menu-icon menu-icon-violet">📋</span>
                        <span>Audit Logs</span>
                    </a>
                @endif

            </nav>
        </div>

        {{-- PROFIL PENGGUNA DAN LOGOUT --}}
        <div class="p-4 border-t border-slate-100">

            <div class="flex items-center gap-3 px-2 py-3 mb-2">

                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-violet-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-100">
                    {{ strtoupper(substr($currentUser->name ?? 'U', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-slate-800 truncate">
                        {{ $currentUser->name ?? 'Pengguna' }}
                    </p>

                    <p class="text-xs text-violet-500 font-semibold">
                        {{ ucfirst($currentRole) }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition">
                    🚪 <span>Logout</span>
                </button>
            </form>

        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 min-w-0 md:ml-64 p-4 md:p-8">

        {{-- HEADER SELAMAT DATANG --}}
        <header class="welcome-panel flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-7">

            <div class="relative z-10">

                <span class="admin-badge mb-3">
                    ✨ {{ strtoupper($currentRole) }}
                </span>

                <h2 class="welcome-title text-2xl font-extrabold">
                    Selamat datang kembali,
                    <span class="welcome-name">
                        {{ $currentUser->name ?? 'Pengguna' }}
                    </span>
                    👋
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Berikut ringkasan aktivitas pengiriman CargoTrace hari ini.
                </p>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row gap-3">

                <form action="{{ route('dashboard') }}" method="GET" class="relative">

                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nomor resi atau jenis kargo..."
                           class="w-full sm:w-64 bg-white border border-blue-100 rounded-xl pl-4 pr-10 py-3 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <button type="submit"
                            class="absolute right-3 top-1/2 -translate-y-1/2">
                        🔍
                    </button>
                </form>

                @if($canManageShipments)
                    <a href="{{ route('shipments.create') }}"
                       class="bg-gradient-to-r from-blue-600 to-violet-600 hover:from-blue-700 hover:to-violet-700 text-white rounded-xl px-5 py-3 text-sm font-semibold shadow-lg shadow-blue-100 transition text-center">
                        + Tambah Pengiriman
                    </a>
                @endif

            </div>
        </header>

        {{-- STATISTIK --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            <div class="dashboard-card p-5 flex items-center gap-4">
                <div class="stat-icon bg-blue-100 text-blue-600">📦</div>

                <div>
                    <p class="text-xs text-slate-500 font-medium">Total Pengiriman</p>

                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                        {{ number_format($totalShipments) }}
                    </h3>

                    <p class="text-[11px] text-slate-400 mt-1">
                        Seluruh data pengiriman
                    </p>
                </div>
            </div>

            <div class="dashboard-card p-5 flex items-center gap-4">
                <div class="stat-icon bg-violet-100 text-violet-600">🚚</div>

                <div>
                    <p class="text-xs text-slate-500 font-medium">Dalam Perjalanan</p>

                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                        {{ number_format($inTransitCount) }}
                    </h3>

                    <p class="text-[11px] text-emerald-600 mt-1">
                        Sedang dikirim
                    </p>
                </div>
            </div>

            <div class="dashboard-card p-5 flex items-center gap-4">
                <div class="stat-icon bg-cyan-100 text-cyan-600">✅</div>

                <div>
                    <p class="text-xs text-slate-500 font-medium">Sudah Terkirim</p>

                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                        {{ number_format($deliveredCount) }}
                    </h3>

                    <p class="text-[11px] text-emerald-600 mt-1">
                        Berhasil sampai tujuan
                    </p>
                </div>
            </div>

            <div class="dashboard-card p-5 flex items-center gap-4">
                <div class="stat-icon bg-pink-100 text-pink-600">⚠️</div>

                <div>
                    <p class="text-xs text-slate-500 font-medium">Kendala Terbuka</p>

                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                        {{ number_format($openExceptions) }}
                    </h3>

                    <p class="text-[11px] text-rose-500 mt-1">
                        Dari {{ number_format($totalExceptions) }} total kendala
                    </p>
                </div>
            </div>

        </section>

        {{-- PETA DAN GRAFIK STATUS --}}
        <section class="grid grid-cols-1 xl:grid-cols-5 gap-5 mb-6">

            {{-- PETA --}}
            <div class="dashboard-card p-5 xl:col-span-3">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Pelacakan Pengiriman
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Peta rute asal, tujuan, dan posisi berdasarkan riwayat pelacakan
                        </p>
                    </div>

                    <span class="text-xs px-3 py-1.5 rounded-full bg-blue-50 text-blue-600 font-semibold">
                        🌍 Peta Global
                    </span>

                </div>

                <div id="tracking-map"></div>

                <div class="flex flex-wrap gap-4 mt-4">

                    <div class="map-legend">
                        <span class="legend-dot bg-emerald-500"></span>
                        Lokasi asal
                    </div>

                    <div class="map-legend">
                        <span class="legend-dot bg-red-500"></span>
                        Lokasi tujuan
                    </div>

                    <div class="map-legend">
                        <span class="legend-dot bg-blue-500"></span>
                        Posisi terakhir
                    </div>

                    <div class="map-legend">
                        <span class="legend-dot bg-violet-500"></span>
                        Rute pengiriman
                    </div>

                </div>

                <p id="map-message" class="text-xs text-slate-400 mt-3">
                    Memuat rute pengiriman...
                </p>

                <div class="mt-4">

                    <label for="route-filter"
                           class="block text-xs font-semibold text-slate-600 mb-2">
                        Pilih pengiriman untuk melihat rute
                    </label>

                    <select id="route-filter"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500">

                        <option value="all">
                            Tampilkan semua pengiriman
                        </option>

                        @foreach($routeData as $route)
                            <option value="{{ $route['id'] }}">
                                {{ $route['number'] }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            {{-- GRAFIK DONAT --}}
            <div class="dashboard-card p-5 xl:col-span-2">

                <div class="mb-4">
                    <h3 class="font-bold text-slate-800">
                        Ringkasan Pengiriman
                    </h3>

                    <p class="text-xs text-slate-400 mt-1">
                        Jumlah berdasarkan status
                    </p>
                </div>

                <div class="h-64 flex items-center justify-center">
                    <canvas id="statusChart"></canvas>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-3 text-xs">

                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                        <span class="text-slate-500">Created</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span>
                        <span class="text-slate-500">Booked</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-500"></span>
                        <span class="text-slate-500">Picked Up</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                        <span class="text-slate-500">In Transit</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-slate-500">Delivered</span>
                    </div>

                </div>
            </div>

        </section>

        {{-- GRAFIK DAN LOKASI --}}
        <section class="grid grid-cols-1 xl:grid-cols-5 gap-5 mb-6">

            {{-- GRAFIK AKTIVITAS --}}
            <div class="dashboard-card p-5 xl:col-span-3">

                <div class="mb-4">
                    <h3 class="font-bold text-slate-800">
                        Statistik Pengiriman
                    </h3>

                    <p class="text-xs text-slate-400 mt-1">
                        Aktivitas pengiriman selama tujuh hari terakhir
                    </p>
                </div>

                <div class="h-64">
                    <canvas id="dailyChart"></canvas>
                </div>

            </div>

            {{-- LOKASI TUJUAN --}}
            <div class="dashboard-card p-5 xl:col-span-2">

                <h3 class="font-bold text-slate-800">
                    Lokasi Tujuan Terbanyak
                </h3>

                <p class="text-xs text-slate-400 mt-1 mb-6">
                    Berdasarkan jumlah pengiriman
                </p>

                @php
                    $maxLocation = max((int) $topLocations->max('total'), 1);
                @endphp

                @forelse($topLocations as $location)

                    <div class="mb-5">

                        <div class="flex justify-between text-xs mb-2">

                            <span class="font-medium text-slate-700">
                                {{ $location->destination->name ?? 'Lokasi tidak diketahui' }}
                            </span>

                            <span class="font-bold text-slate-700">
                                {{ $location->total }}
                            </span>

                        </div>

                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">

                            <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-violet-500"
                                 style="width: {{ min(($location->total / $maxLocation) * 100, 100) }}%">
                            </div>

                        </div>

                        <p class="text-[10px] text-slate-400 mt-1">
                            {{ $location->destination->city ?? '' }}
                        </p>

                    </div>

                @empty

                    <div class="text-center py-10 text-sm text-slate-400">
                        Belum ada data lokasi tujuan.
                    </div>

                @endforelse

            </div>

        </section>

        {{-- TABEL PENGIRIMAN TERBARU --}}
        <section class="dashboard-card overflow-hidden">

            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-3">

                <div>
                    <h3 class="font-bold text-slate-800">
                        Pengiriman Terbaru
                    </h3>

                    <p class="text-xs text-slate-400 mt-1">
                        Daftar pengiriman yang terakhir tercatat
                    </p>
                </div>

                <a href="{{ route('shipments.index') }}"
                   class="text-xs font-bold text-blue-600 hover:text-violet-600">
                    Lihat Semua →
                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-slate-500 text-xs">

                        <tr>
                            <th class="px-5 py-4 font-semibold">Nomor Resi</th>
                            <th class="px-5 py-4 font-semibold">Pelanggan</th>
                            <th class="px-5 py-4 font-semibold">Rute Pengiriman</th>
                            <th class="px-5 py-4 font-semibold">Jenis Kargo</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Aksi</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($shipments as $shipment)

                            @php
                                $statusClasses = [
                                    'CREATED' => 'bg-slate-100 text-slate-600',
                                    'BOOKED' => 'bg-violet-100 text-violet-700',
                                    'PICKED_UP' => 'bg-cyan-100 text-cyan-700',
                                    'IN_TRANSIT' => 'bg-blue-100 text-blue-700',
                                    'DELIVERED' => 'bg-emerald-100 text-emerald-700',
                                ];

                                $currentStatus = $shipment->current_status;
                            @endphp

                            <tr class="hover:bg-blue-50/40 transition">

                                <td class="px-5 py-4">
                                    <span class="font-bold text-blue-700">
                                        {{ $shipment->shipment_number }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $shipment->customer->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4">

                                    <div class="text-xs font-semibold text-slate-700">
                                        {{ $shipment->origin->name ?? '-' }}
                                    </div>

                                    <div class="text-xs text-slate-400 mt-1">
                                        → {{ $shipment->destination->name ?? '-' }}
                                    </div>

                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $shipment->cargo_type }}
                                </td>

                                <td class="px-5 py-4">

                                    <span class="px-3 py-1.5 rounded-full text-[11px] font-bold {{ $statusClasses[$currentStatus] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $statusLabels[$currentStatus] ?? $currentStatus }}
                                    </span>

                                </td>

                                <td class="px-5 py-4">

                                    <a href="{{ route('shipments.show', $shipment->id) }}"
                                       class="text-xs font-bold text-blue-600 hover:text-violet-600">
                                        Lihat Detail
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-10 text-sm text-slate-400">
                                    Belum ada data pengiriman.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="text-center text-xs text-slate-400 mt-7 pb-3">
            © {{ date('Y') }} CargoTrace. Sistem Manajemen Pengiriman Logistik.
        </footer>

    </main>
</div>

{{-- LEAFLET --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DATA DARI LARAVEL
    |--------------------------------------------------------------------------
    */

    const routes = {{ Illuminate\Support\Js::from($routeData) }};

    const statusLabels = {{ Illuminate\Support\Js::from(array_values($statusLabels)) }};

    const statusValues = {{ Illuminate\Support\Js::from($statusValues) }};

    const dailyLabels = {{ Illuminate\Support\Js::from($dailyShipmentLabels) }};

    const dailyValues = {{ Illuminate\Support\Js::from($dailyShipmentValues) }};

    /*
    |--------------------------------------------------------------------------
    | FUNGSI KEAMANAN POPUP
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {
        const entities = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };

        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return entities[character];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL STATUS
    |--------------------------------------------------------------------------
    */

    function statusText(status) {
        const labels = {
            CREATED: 'Created',
            BOOKED: 'Booked',
            PICKED_UP: 'Picked Up',
            IN_TRANSIT: 'In Transit',
            DELIVERED: 'Delivered'
        };

        return labels[status] || status || '-';
    }

    /*
    |--------------------------------------------------------------------------
    | INISIALISASI PETA
    |--------------------------------------------------------------------------
    */

    const mapElement = document.getElementById('tracking-map');
    const mapMessage = document.getElementById('map-message');
    const routeFilter = document.getElementById('route-filter');

    if (mapElement && typeof L !== 'undefined') {

        const map = L.map(mapElement, {
            zoomControl: true,
            scrollWheelZoom: true
        }).setView([20, 0], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const shipmentLayers = [];
        const allBounds = [];

        const routeColors = [
            '#3478f6',
            '#7650f5',
            '#06b6d4',
            '#f97316',
            '#10b981',
            '#e11d48',
            '#8b5cf6',
            '#0891b2'
        ];

        /*
        |--------------------------------------------------------------------------
        | ICON KENDARAAN
        |--------------------------------------------------------------------------
        */

        function vehicleIcon() {
            return L.divIcon({
                className: 'vehicle-marker',
                html: '<div class="vehicle-icon">🚚</div>',
                iconSize: [35, 35],
                iconAnchor: [17, 17]
            });
        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT RUTE DAN MARKER
        |--------------------------------------------------------------------------
        */

        routes.forEach(function (shipment, index) {

            if (
                !shipment.origin ||
                !shipment.destination ||
                !Number.isFinite(Number(shipment.origin.lat)) ||
                !Number.isFinite(Number(shipment.origin.lng)) ||
                !Number.isFinite(Number(shipment.destination.lat)) ||
                !Number.isFinite(Number(shipment.destination.lng))
            ) {
                return;
            }

            const color = routeColors[index % routeColors.length];

            const origin = [
                Number(shipment.origin.lat),
                Number(shipment.origin.lng)
            ];

            const destination = [
                Number(shipment.destination.lat),
                Number(shipment.destination.lng)
            ];

            const events = Array.isArray(shipment.events)
                ? shipment.events
                : [];

            const eventCoordinates = events
                .filter(function (event) {
                    return Number.isFinite(Number(event.lat))
                        && Number.isFinite(Number(event.lng));
                })
                .map(function (event) {
                    return [
                        Number(event.lat),
                        Number(event.lng)
                    ];
                });

            let path = [origin, ...eventCoordinates];

            const lastPoint = path[path.length - 1];

            if (
                lastPoint[0] !== destination[0] ||
                lastPoint[1] !== destination[1]
            ) {
                path.push(destination);
            }

            /*
            |--------------------------------------------------------------------------
            | LAYER GROUP
            |--------------------------------------------------------------------------
            | Semua marker dan garis berada dalam satu grup.
            | Filter akan menyembunyikan seluruh elemen rute.
            */

            const layerGroup = L.layerGroup();

            /*
            |--------------------------------------------------------------------------
            | GARIS RUTE
            |--------------------------------------------------------------------------
            */

            const routeLine = L.polyline(path, {
                color: color,
                weight: 4,
                opacity: 0.8,
                lineCap: 'round',
                lineJoin: 'round'
            });

            routeLine.bindPopup(`
                <div style="min-width:190px">
                    <strong>${escapeHtml(shipment.number)}</strong>
                    <hr>
                    <div>Origin: ${escapeHtml(shipment.origin.city)}, ${escapeHtml(shipment.origin.country)}</div>
                    <div>Destination: ${escapeHtml(shipment.destination.city)}, ${escapeHtml(shipment.destination.country)}</div>
                    <div>Status: ${escapeHtml(statusText(shipment.status))}</div>
                </div>
            `);

            routeLine.addTo(layerGroup);

            /*
            |--------------------------------------------------------------------------
            | MARKER ASAL
            |--------------------------------------------------------------------------
            */

            const originMarker = L.circleMarker(origin, {
                radius: 7,
                color: '#059669',
                fillColor: '#10b981',
                fillOpacity: 1,
                weight: 2
            });

            originMarker.bindPopup(`
                <strong>Origin</strong><br>
                ${escapeHtml(shipment.origin.name)}<br>
                ${escapeHtml(shipment.origin.city)}, ${escapeHtml(shipment.origin.country)}<br>
                Shipment: ${escapeHtml(shipment.number)}
            `);

            originMarker.addTo(layerGroup);

            /*
            |--------------------------------------------------------------------------
            | MARKER TUJUAN
            |--------------------------------------------------------------------------
            */

            const destinationMarker = L.circleMarker(destination, {
                radius: 7,
                color: '#dc2626',
                fillColor: '#ef4444',
                fillOpacity: 1,
                weight: 2
            });

            destinationMarker.bindPopup(`
                <strong>Destination</strong><br>
                ${escapeHtml(shipment.destination.name)}<br>
                ${escapeHtml(shipment.destination.city)}, ${escapeHtml(shipment.destination.country)}<br>
                Shipment: ${escapeHtml(shipment.number)}
            `);

            destinationMarker.addTo(layerGroup);

            /*
            |--------------------------------------------------------------------------
            | MARKER POSISI TERAKHIR
            |--------------------------------------------------------------------------
            | Posisi diambil dari tracking event terakhir yang memiliki koordinat.
            */

            if (events.length > 0) {

                const latestEvent = events[events.length - 1];

                const latestLat = Number(latestEvent.lat);
                const latestLng = Number(latestEvent.lng);

                if (
                    Number.isFinite(latestLat) &&
                    Number.isFinite(latestLng)
                ) {

                    const vehicleMarker = L.marker(
                        [latestLat, latestLng],
                        { icon: vehicleIcon() }
                    );

                    vehicleMarker.bindPopup(`
                        <strong>${escapeHtml(shipment.number)}</strong><br>
                        Status: ${escapeHtml(statusText(shipment.status))}<br>
                        Last location: ${escapeHtml(latestEvent.location || '-')}
                    `);

                    vehicleMarker.addTo(layerGroup);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | TAMBAHKAN LAYER KE PETA
            |--------------------------------------------------------------------------
            */

            layerGroup.addTo(map);

            shipmentLayers.push({
                id: String(shipment.id),
                layer: layerGroup,
                line: routeLine
            });

            allBounds.push(...path);

        });

        /*
        |--------------------------------------------------------------------------
        | ZOOM OTOMATIS
        |--------------------------------------------------------------------------
        */

        if (allBounds.length > 0) {

            map.fitBounds(
                L.latLngBounds(allBounds).pad(0.15)
            );

            mapMessage.textContent =
                'Menampilkan ' + shipmentLayers.length +
                ' rute pengiriman dengan koordinat asal dan tujuan.';

        } else {

            mapMessage.textContent =
                'Belum ada pengiriman dengan koordinat asal dan tujuan yang lengkap.';

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER RUTE
        |--------------------------------------------------------------------------
        */

        if (routeFilter) {

            routeFilter.addEventListener('change', function () {

                const selected = this.value;

                shipmentLayers.forEach(function (item) {

                    const visible =
                        selected === 'all' ||
                        item.id === selected;

                    if (visible) {
                        item.layer.addTo(map);
                    } else {
                        map.removeLayer(item.layer);
                    }

                });

                if (selected !== 'all') {

                    const selectedRoute = shipmentLayers.find(function (item) {
                        return item.id === selected;
                    });

                    if (selectedRoute) {

                        map.fitBounds(
                            selectedRoute.line.getBounds().pad(0.3)
                        );

                        selectedRoute.line.openPopup();
                    }

                } else if (allBounds.length > 0) {

                    map.fitBounds(
                        L.latLngBounds(allBounds).pad(0.15)
                    );

                }

            });
        }

        /*
        |--------------------------------------------------------------------------
        | PERBAIKAN UKURAN PETA
        |--------------------------------------------------------------------------
        */

        setTimeout(function () {
            map.invalidateSize();
        }, 300);

    } else if (mapMessage) {

        mapMessage.textContent =
            'Peta tidak dapat dimuat. Periksa koneksi internet atau pustaka Leaflet.';

    }

    /*
    |--------------------------------------------------------------------------
    | GRAFIK DONAT STATUS
    |--------------------------------------------------------------------------
    */

    const statusCanvas = document.getElementById('statusChart');

    if (statusCanvas && typeof Chart !== 'undefined') {

        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: statusLabels,

                datasets: [{
                    data: statusValues,

                    backgroundColor: [
                        '#94A3B8',
                        '#8B5CF6',
                        '#06B6D4',
                        '#3478F6',
                        '#10B981'
                    ],

                    borderWidth: 0,
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',

                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | GRAFIK AKTIVITAS TUJUH HARI
    |--------------------------------------------------------------------------
    */

    const dailyCanvas = document.getElementById('dailyChart');

    if (dailyCanvas && typeof Chart !== 'undefined') {

        new Chart(dailyCanvas, {
            type: 'line',

            data: {
                labels: dailyLabels,

                datasets: [{
                    label: 'Jumlah Pengiriman',
                    data: dailyValues,

                    borderColor: '#3478F6',
                    backgroundColor: 'rgba(52, 120, 246, 0.12)',

                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#3478F6'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        },

                        grid: {
                            color: '#F1F5F9'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

});
</script>

</body>
</html>
