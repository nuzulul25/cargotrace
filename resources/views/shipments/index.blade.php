<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipments - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, Arial, sans-serif;
            background: #f7f9fc;
        }

        .primary-button {
            background: linear-gradient(135deg, #3478f6, #7650f5);
        }

        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 13px;
            background: white;
            outline: none;
        }

        .form-control:focus {
            border-color: #3478f6;
            box-shadow: 0 0 0 3px rgba(52,120,246,.10);
        }
    </style>
</head>

<body class="min-h-screen flex text-slate-800">

    @include('layouts.sidebar')

    <div class="flex-1 min-w-0">

        <header class="h-16 px-6 md:px-8 bg-white border-b border-slate-200 flex items-center justify-between">

            <span class="font-semibold text-slate-700">
                Shipments
            </span>

            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold"
                     style="background:linear-gradient(135deg,#3478f6,#7650f5)">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <span class="text-sm font-semibold text-slate-700 hidden sm:inline">
                    {{ auth()->user()->name ?? 'Admin Sistem' }}
                </span>
            </div>

        </header>

        <main class="p-5 md:p-8">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">

                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
                        Shipment Data
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Kelola dan pantau seluruh data pengiriman barang.
                    </p>
                </div>

                <a href="{{ route('shipments.create') }}"
                   class="primary-button inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-white text-sm font-semibold shadow-sm">
                    <span class="text-lg">＋</span>
                    Add Shipment
                </a>

            </div>

            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100">

                    <h2 class="text-lg font-bold text-slate-800">
                        All Shipments
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Informasi pengiriman yang telah terdaftar dalam sistem CargoTrace.
                    </p>

                    <form action="{{ route('shipments.index') }}"
                          method="GET"
                          class="mt-5 flex flex-col md:flex-row gap-3">

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nomor, jenis kargo, kota, atau negara..."
                               class="form-control flex-1">

                        <select name="status" class="form-control md:w-52">
                            <option value="">All Status</option>
                            <option value="CREATED" @selected(request('status') === 'CREATED')>Created</option>
                            <option value="BOOKED" @selected(request('status') === 'BOOKED')>Booked</option>
                            <option value="PICKED_UP" @selected(request('status') === 'PICKED_UP')>Picked Up</option>
                            <option value="IN_TRANSIT" @selected(request('status') === 'IN_TRANSIT')>In Transit</option>
                            <option value="DELIVERED" @selected(request('status') === 'DELIVERED')>Delivered</option>
                        </select>

                        <button type="submit"
                                class="primary-button px-5 py-3 rounded-xl text-white text-sm font-semibold">
                            Search
                        </button>

                        <a href="{{ route('shipments.index') }}"
                           class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold text-center hover:bg-slate-50">
                            Reset
                        </a>

                    </form>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-4">No.</th>
                                <th class="px-5 py-4">Shipment Number</th>
                                <th class="px-5 py-4">Customer</th>
                                <th class="px-5 py-4">Origin</th>
                                <th class="px-5 py-4">Destination</th>
                                <th class="px-5 py-4">Cargo Type</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Actions</th>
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

                                    $statusColors = [
                                        'CREATED' => 'bg-slate-100 text-slate-700',
                                        'BOOKED' => 'bg-violet-100 text-violet-700',
                                        'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
                                        'IN_TRANSIT' => 'bg-blue-100 text-blue-700',
                                        'DELIVERED' => 'bg-emerald-100 text-emerald-700',
                                    ];

                                    $currentStatus = $shipment->current_status;
                                @endphp

                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-5 py-4 text-slate-500">
                                        {{ $shipments->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                        {{ $shipment->shipment_number }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ optional($shipment->customer)->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ optional($shipment->origin)->city ?? optional($shipment->origin)->name ?? '-' }},
                                        {{ optional($shipment->origin)->country ?? '' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ optional($shipment->destination)->city ?? optional($shipment->destination)->name ?? '-' }},
                                        {{ optional($shipment->destination)->country ?? '' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $shipment->cargo_type ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$currentStatus] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $statusLabels[$currentStatus] ?? $currentStatus }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3 whitespace-nowrap">

                                            <a href="{{ route('shipments.show', $shipment->id) }}"
                                               class="text-blue-600 hover:text-blue-800 font-semibold">
                                                Detail
                                            </a>

                                            <a href="{{ route('shipments.edit', $shipment->id) }}"
                                               class="text-violet-600 hover:text-violet-800 font-semibold">
                                                Edit
                                            </a>

                                            <form action="{{ route('shipments.destroy', $shipment->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus data pengiriman ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-800 font-semibold">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                        No shipment data available.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                @if($shipments->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $shipments->links() }}
                    </div>
                @endif

            </section>

        </main>
    </div>

</body>
</html>