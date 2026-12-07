
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tracking - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen font-sans">

<div class="flex min-h-screen">

    @include('layouts.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">

        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-2xl font-extrabold text-slate-900">
                Shipment Tracking
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Pantau riwayat perjalanan dan perkembangan pengiriman.
            </p>
        </header>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-100 border border-emerald-200 p-4 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="mb-5 rounded-xl bg-red-100 border border-red-200 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tracking Statistics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

            <!-- Total Tracking History -->
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">

                <p class="text-sm text-slate-500">
                    Total Tracking History
                </p>

                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">
                    {{ $totalTrackingHistory }}
                </h2>

                <p class="text-xs text-slate-400 mt-1">
                    Total recorded tracking events
                </p>

            </div>

            <!-- Tracked Shipments -->
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">

                <p class="text-sm text-slate-500">
                    Tracked Shipments
                </p>

                <h2 class="text-3xl font-extrabold text-violet-600 mt-2">
                    {{ $trackedShipments }}
                </h2>

                <p class="text-xs text-slate-400 mt-1">
                    Total unique shipments tracked
                </p>

            </div>

        </section>

        <!-- Tracking History Table -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

            <!-- Table Header -->
            <div class="p-6 border-b border-slate-100">

                <h2 class="font-bold text-lg">
                    Tracking History
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Catatan lokasi dan status perjalanan pengiriman.
                </p>

            </div>

            <!-- Responsive Table -->
            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">

                        <tr>
                            <th class="p-4 whitespace-nowrap">
                                Tracking Number
                            </th>

                            <th class="p-4">
                                Status
                            </th>

                            <th class="p-4">
                                Location
                            </th>

                            <th class="p-4">
                                Description
                            </th>

                            <th class="p-4 whitespace-nowrap">
                                Time
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($trackingEvents as $event)

                            @php
                                $trackingLabels = [
                                    'CREATED' => 'Created',
                                    'BOOKED' => 'Booked',
                                    'PICKED_UP' => 'Picked Up',
                                    'IN_TRANSIT' => 'In Transit',
                                    'DELIVERED' => 'Delivered',
                                ];

                                $trackingColors = [
                                    'CREATED' => 'bg-slate-100 text-slate-600',
                                    'BOOKED' => 'bg-violet-100 text-violet-700',
                                    'PICKED_UP' => 'bg-cyan-100 text-cyan-700',
                                    'IN_TRANSIT' => 'bg-blue-100 text-blue-700',
                                    'DELIVERED' => 'bg-emerald-100 text-emerald-700',
                                ];

                                $status = $event->status;

                                $namaLokasi = $event->location?->name ?? '-';

                                $nomorResi = $event->shipment?->shipment_number ?? '-';
                            @endphp

                            <tr class="hover:bg-blue-50/40 transition">

                                <!-- Tracking Number -->
                                <td class="p-4 font-bold text-blue-600 whitespace-nowrap">
                                    {{ $nomorResi }}
                                </td>

                                <!-- Status -->
                                <td class="p-4">

                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap
                                        {{ $trackingColors[$status] ?? 'bg-slate-100 text-slate-600' }}">

                                        {{ $trackingLabels[$status] ?? $status ?? 'Unknown' }}

                                    </span>

                                </td>

                                <!-- Location -->
                                <td class="p-4 text-slate-600">
                                    {{ $namaLokasi }}
                                </td>

                                <!-- Description -->
                                <td class="p-4 text-slate-600 min-w-[180px]">
                                    {{ $event->description ?? '-' }}
                                </td>

                                <!-- Event Time -->
                                <td class="p-4 text-slate-500 whitespace-nowrap">

                                    {{ $event->event_timestamp
                                        ? $event->event_timestamp->format('d-m-Y H:i:s')
                                        : '-' }}

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="p-10 text-center text-slate-400">

                                    <div class="flex flex-col items-center gap-2">

                                        <span class="text-3xl">📦</span>

                                        <p class="font-semibold">
                                            No tracking history available.
                                        </p>

                                        <p class="text-xs">
                                            Tracking records will appear here when available.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            @if($trackingEvents->hasPages())

                <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">

                    <p class="text-sm text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-700">
                            {{ $trackingEvents->firstItem() ?? 0 }}
                        </span>
                        to
                        <span class="font-semibold text-slate-700">
                            {{ $trackingEvents->lastItem() ?? 0 }}
                        </span>
                        of
                        <span class="font-semibold text-slate-700">
                            {{ $trackingEvents->total() }}
                        </span>
                        tracking records
                    </p>

                    <div>
                        {{ $trackingEvents->links() }}
                    </div>

                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
