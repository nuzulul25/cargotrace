<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        macha: {
                            50: '#f4f7f2',
                            100: '#e5ece0',
                            200: '#cbdac3',
                            500: '#7a9a60',
                            600: '#5c7844',
                            700: '#465e33',
                        },
                        cream: {
                            50: '#fdfbf7',
                            100: '#f9f6ed',
                            200: '#f2edd9',
                            300: '#e6dcba',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream-100 text-slate-800 min-h-screen flex font-sans">

    <!-- 1. SIDEBAR DI SEBELAH KIRI (Warna Macha Soft & Krem) -->
    <aside class="w-64 bg-cream-50 border-r border-cream-300 flex flex-col justify-between hidden md:flex shadow-sm">
        <div>
            <!-- Logo CargoTrace -->
            <div class="p-6 flex items-center gap-3 border-b border-cream-200">
                <div class="bg-macha-600 p-2 rounded-xl text-white font-bold shadow-md">📦</div>
                <span class="text-lg font-bold tracking-wide text-macha-700">CargoTrace</span>
            </div>

            <!-- Menu Navigasi -->
            <nav class="p-4 space-y-1.5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-macha-600 text-white rounded-xl font-medium shadow-sm transition">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-macha-100 hover:text-macha-700 rounded-xl font-medium transition">
                    <span>📦</span> Shipments
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-macha-100 hover:text-macha-700 rounded-xl font-medium transition">
                    <span>📍</span> Tracking
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-macha-100 hover:text-macha-700 rounded-xl font-medium transition">
                    <span>⚠️</span> Exceptions
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-macha-100 hover:text-macha-700 rounded-xl font-medium transition">
                    <span>🚚</span> Carriers
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-700 hover:bg-macha-100 hover:text-macha-700 rounded-xl font-medium transition">
                    <span>📈</span> Reports
                </a>
            </nav>
        </div>

        <!-- Tombol Log Out di Bawah Sidebar -->
        <div class="p-4 border-t border-cream-200">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-red-700 hover:bg-red-50 rounded-xl font-medium transition">
                    <span>🚪</span> Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- 2. KONTEN UTAMA DI SEBELAH KANAN -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Topbar (Navbar Atas Krem) -->
        <header class="bg-cream-50 border-b border-cream-300 h-16 px-8 flex items-center justify-between shadow-xs">
            <h1 class="text-xl font-bold text-macha-700">Dashboard</h1>
            
            <div class="flex items-center gap-6">
                <!-- Kotak Pencarian -->
                <div class="relative hidden sm:block">
                    <input type="text" placeholder="Search..." class="bg-white border border-cream-300 rounded-full px-4 py-1.5 text-sm text-slate-700 focus:outline-none focus:border-macha-500 w-64 shadow-xs">
                </div>
                <!-- Profil Pengguna -->
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-macha-600 flex items-center justify-center font-bold text-white text-sm shadow-sm">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <span class="text-sm font-semibold text-slate-700 hidden sm:inline">{{ auth()->user()->name ?? 'User' }}</span>
                </div>
            </div>
        </header>

        <!-- Area Konten Dashboard -->
        <main class="p-8 overflow-y-auto space-y-6">
            
            <!-- A. Kartu Statistik Metrik Atas (Background Putih Krem dengan Aksen Macha) -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium mb-1">Total Shipments</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $totalShipments }}</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium mb-1">In Transit</p>
                    <h3 class="text-2xl font-bold text-macha-600">{{ $inTransitCount }}</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium mb-1">Delivered</p>
                    <h3 class="text-2xl font-bold text-emerald-700">{{ $deliveredCount }}</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium mb-1">Delayed</p>
                    <h3 class="text-2xl font-bold text-amber-600">0</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-cream-200 shadow-sm col-span-2 md:col-span-1">
                    <p class="text-xs text-slate-500 font-medium mb-1">Open Exceptions</p>
                    <h3 class="text-2xl font-bold text-rose-600">{{ $openExceptionsCount }}</h3>
                </div>
            </div>

            <!-- B. Panel Grafik Statistik & Peta Mini -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Shipments by Status -->
                <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Shipments by Status</h3>
                    <p class="text-xs text-slate-500 mb-4">Overview of shipments by status</p>
                    <div class="space-y-3">
                        @forelse($shipmentsByStatus as $status => $total)
                            <div class="flex justify-between items-center bg-cream-50 p-3 rounded-xl border border-cream-200 text-sm">
                                <span class="font-semibold uppercase text-slate-700">{{ $status }}</span>
                                <span class="px-2.5 py-1 bg-macha-100 text-macha-700 font-bold rounded-lg text-xs border border-macha-200">{{ $total }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada data status.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Delay Rate by Carrier -->
                <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Delay Rate by Carrier</h3>
                    <p class="text-xs text-slate-500 mb-4">Distribution of delay rate across carriers</p>
                    <div class="bg-cream-50 p-4 rounded-xl border border-cream-200 text-center flex flex-col items-center justify-center h-44">
                        <div class="text-3xl font-bold text-macha-600 mb-1">{{ $delayRate }}%</div>
                        <p class="text-xs text-slate-600">Rasio kendala / keterlambatan sistem</p>
                    </div>
                </div>

                <!-- Shipment Map Preview -->
                <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Shipment Map</h3>
                    <p class="text-xs text-slate-500 mb-4">Active shipment routes and locations</p>
                    <div class="bg-cream-50 rounded-xl border border-cream-200 h-44 flex items-center justify-center text-macha-600 font-medium text-xs">
                        <span>📍 Interactive Leaflet Map Preview</span>
                    </div>
                </div>
            </div>

            <!-- C. Tabel Recent Shipments (Tabel Data di Bawah) -->
            <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Recent Shipments</h3>
                        <p class="text-xs text-slate-500">Live overview of all shipments</p>
                    </div>
                    <a href="{{ route('shipments.index') }}" class="text-xs text-macha-600 hover:underline font-bold">Lihat Semua &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-700">
                        <thead class="bg-cream-50 text-slate-500 uppercase text-xs border-b border-cream-200">
                            <tr>
                                <th class="p-3.5">Shipment No.</th>
                                <th class="p-3.5">Customer</th>
                                <th class="p-3.5">Carrier</th>
                                <th class="p-3.5">Origin</th>
                                <th class="p-3.5">Destination</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-100">
                            @php
                                $recentShipments = \App\Models\Shipment::with(['customer', 'carrier', 'origin', 'destination'])->latest()->take(5)->get();
                            @endphp
                            
                            @forelse($recentShipments as $shipment)
                                <tr class="hover:bg-cream-50/80 transition">
                                    <td class="p-3.5 font-bold text-macha-700">{{ $shipment->shipment_number }}</td>
                                    <td class="p-3.5">{{ optional($shipment->customer)->name ?? '-' }}</td>
                                    <td class="p-3.5">{{ optional($shipment->carrier)->name ?? '-' }}</td>
                                    <td class="p-3.5 text-slate-500">{{ optional($shipment->origin)->name ?? '-' }}</td>
                                    <td class="p-3.5 text-slate-500">{{ optional($shipment->destination)->name ?? '-' }}</td>
                                    <td class="p-3.5">
                                        <span class="px-2.5 py-1 bg-macha-100 text-macha-700 rounded-lg text-xs font-bold uppercase border border-macha-200">
                                            {{ $shipment->current_status }}
                                        </span>
                                    </td>
                                    <td class="p-3.5 text-center">
                                        <a href="{{ route('shipments.show', $shipment->id) }}" class="bg-macha-600 hover:bg-macha-700 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition shadow-xs">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-slate-400 text-xs">Belum ada data shipment yang tercatat di database.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>