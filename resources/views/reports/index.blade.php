
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #f7f9fc;
        }

        .print-button {
            background: linear-gradient(110deg, #3478f6, #7650f5);
        }

        @media print {
            body {
                background: white !important;
                color: black !important;
            }

            .no-print,
            aside,
            nav,
            button,
            a {
                display: none !important;
            }

            main {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .print-area {
                display: block !important;
                width: 100% !important;
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                break-inside: avoid;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            th, td {
                border: 1px solid #ddd !important;
                padding: 8px !important;
                color: black !important;
                font-size: 10px !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }

            .report-heading {
                display: block !important;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body class="text-slate-800 min-h-screen font-sans">

<div class="flex min-h-screen">

    @include('layouts.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">

        <div class="report-heading hidden">
            <h1 class="text-2xl font-extrabold">CargoTrace Shipment Report</h1>
            <p class="text-sm mt-2">Generated: {{ now()->format('d-m-Y H:i') }}</p>
        </div>

        <header class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">
                    Shipment Reports
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan dan informasi aktivitas pengiriman CargoTrace.
                </p>
            </div>

            <button
                type="button"
                onclick="window.print()"
                class="no-print print-button text-white px-5 py-3 rounded-xl text-sm font-bold shadow-lg hover:opacity-90 transition"
            >
                🖨️ Print Report
            </button>

        </header>

        <div class="print-area">

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-sm text-slate-500">Total Shipments</p>
                    <h2 class="text-3xl font-extrabold text-blue-600 mt-3">
                        {{ $totalShipments }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-sm text-slate-500">In Transit</p>
                    <h2 class="text-3xl font-extrabold text-violet-600 mt-3">
                        {{ $inTransit }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-sm text-slate-500">Delivered</p>
                    <h2 class="text-3xl font-extrabold text-emerald-600 mt-3">
                        {{ $delivered }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-sm text-slate-500">Delayed Shipments</p>
                    <h2 class="text-3xl font-extrabold text-amber-500 mt-3">
                        {{ $delayed }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-sm text-slate-500">Total Issues</p>
                    <h2 class="text-3xl font-extrabold text-pink-600 mt-3">
                        {{ $totalExceptions }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-sm text-slate-500">Total Courier Companies</p>
                    <h2 class="text-3xl font-extrabold text-cyan-600 mt-3">
                        {{ $totalCarriers }}
                    </h2>
                </div>

            </section>

            <section class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm mt-6">

                <h2 class="text-lg font-bold text-slate-900 mb-2">
                    Shipment Activity Summary
                </h2>

                <p class="text-sm text-slate-600 leading-7">
                    Terdapat <strong>{{ $totalShipments }}</strong>
                    pengiriman dalam sistem CargoTrace.
                    Sebanyak <strong>{{ $inTransit }}</strong>
                    pengiriman sedang dalam perjalanan dan
                    <strong>{{ $delivered }}</strong> pengiriman telah sampai
                    di tujuan. Terdapat <strong>{{ $delayed }}</strong>
                    pengiriman terlambat dan
                    <strong>{{ $totalExceptions }}</strong> kendala tercatat.
                </p>

            </section>

            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mt-6">

                <div class="p-6 border-b border-slate-100">
                    <h2 class="font-bold text-lg">
                        Shipment Details
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Daftar seluruh pengiriman yang tercatat dalam sistem.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                            <tr>
                                <th class="p-4">Tracking Number</th>
                                <th class="p-4">Customer</th>
                                <th class="p-4">Courier</th>
                                <th class="p-4">Origin</th>
                                <th class="p-4">Destination</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($shipments as $shipment)

                                @php
                                    $statusLabels = [
                                        'CREATED' => 'Created',
                                        'BOOKED' => 'Booked',
                                        'PICKED_UP' => 'Picked Up',
                                        'IN_TRANSIT' => 'In Transit',
                                        'DELIVERED' => 'Delivered',
                                    ];
                                @endphp

                                <tr>
                                    <td class="p-4 font-bold text-blue-600">
                                        {{ $shipment->shipment_number }}
                                    </td>

                                    <td class="p-4">
                                        {{ $shipment->customer->name ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $shipment->carrier->name ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $shipment->origin->name ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $shipment->destination->name ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $statusLabels[$shipment->current_status] ?? $shipment->current_status }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-10 text-center text-slate-400">
                                        No shipment data available.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </section>

        </div>

        <footer class="no-print text-center text-xs text-slate-400 mt-7">
            © {{ date('Y') }} CargoTrace.
        </footer>

    </main>
</div>

</body>
</html>
