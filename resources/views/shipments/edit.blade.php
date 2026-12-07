<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Shipment - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f7f9fc;
        }

        .active-menu {
            background: linear-gradient(110deg, #3478f6, #7650f5);
            color: white;
            box-shadow: 0 5px 14px rgba(83, 99, 245, .22);
        }

        .menu-link {
            transition: .2s;
        }

        .menu-link:hover {
            background: #eef3ff;
            color: #3478f6;
        }

        .primary-button {
            background: linear-gradient(110deg, #3478f6, #7650f5);
            transition: .2s;
        }

        .primary-button:hover {
            opacity: .92;
            transform: translateY(-1px);
        }

        .form-input {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 11px 13px;
            font-size: 13px;
            background: white;
            outline: none;
            color: #334155;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #3478f6;
            box-shadow: 0 0 0 3px rgba(52,120,246,.10);
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 7px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 800;
            color: #1e293b;
        }

        .section-description {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 5px;
        }
    </style>
</head>

<body class="min-h-screen flex text-slate-800">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col shrink-0 min-h-screen">

        <!-- LOGO -->
        <div class="h-20 px-6 flex items-center gap-3 border-b border-slate-100">

            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xl"
                 style="background:linear-gradient(110deg,#3478f6,#7650f5)">
                📦
            </div>

            <div>
                <span class="text-lg font-bold">
                    CargoTrace
                </span>

                <p class="text-[9px] text-slate-400 uppercase tracking-widest">
                    Global Shipment Tracking
                </p>
            </div>

        </div>

        <!-- NAVIGATION -->
        <nav class="p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-700">
                📊 Dashboard
            </a>

            <a href="{{ route('shipments.index') }}"
               class="active-menu flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold">
                📦 Shipments
            </a>

            <a href="{{ route('tracking.index') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-700">
                📍 Tracking
            </a>

            <a href="{{ route('exceptions.index') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-700">
                ⚠️ Shipment Issues
            </a>

            <a href="{{ route('carriers.index') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-700">
                🚚 Couriers
            </a>

            <a href="{{ route('reports.index') }}"
               class="menu-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-slate-700">
                📈 Reports
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="mt-auto p-4 border-t border-slate-100">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="menu-link w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-red-600">
                    🚪 Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="h-16 bg-white border-b border-slate-200 px-6 md:px-8 flex items-center justify-between">

            <a href="{{ route('shipments.index') }}"
               class="text-sm font-semibold text-blue-600 hover:text-violet-600">
                ← Kembali ke Daftar Pengiriman
            </a>

            <span class="text-sm font-semibold text-slate-700">
                {{ auth()->user()->name ?? 'Admin Sistem' }}
            </span>

        </header>

        <!-- MAIN -->
        <main class="p-5 md:p-8">

            <div class="max-w-5xl mx-auto">

                <!-- JUDUL -->
                <div class="mb-6">

                    <p class="text-sm text-slate-400 mb-1">
                        Shipments / Edit
                    </p>

                    <h1 class="text-2xl font-extrabold text-slate-800">
                        Ubah Data Pengiriman
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Perbarui informasi pengiriman barang internasional melalui jalur laut.
                    </p>

                </div>

                <!-- CARD FORM -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8">

                    <!-- PESAN ERROR -->
                    @if(session('error'))
                        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- PESAN SUKSES -->
                    @if(session('success'))
                        <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- VALIDASI -->
                    @if($errors->any())
                        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">

                            <p class="font-semibold mb-2">
                                Periksa kembali data berikut:
                            </p>

                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                    <!-- FORM UPDATE -->
                    <form action="{{ route('shipments.update', $shipment->id) }}"
                          method="POST"
                          class="space-y-7">

                        @csrf
                        @method('PUT')

                        <!-- INFORMASI UTAMA -->
                        <div>

                            <div class="mb-5">

                                <h2 class="section-title">
                                    Informasi Pengiriman
                                </h2>

                                <p class="section-description">
                                    Perbarui identitas dan informasi dasar pengiriman.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <!-- NOMOR PENGIRIMAN -->
                                <div>

                                    <label class="form-label">
                                        Nomor Pengiriman
                                    </label>

                                    <input
                                        type="text"
                                        name="shipment_number"
                                        class="form-input"
                                        value="{{ old('shipment_number', $shipment->shipment_number) }}"
                                        placeholder="Contoh: CT-2026-0001"
                                        required>

                                    @error('shipment_number')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                <!-- PELANGGAN -->
                                <div>

                                    <label class="form-label">
                                        Pelanggan
                                    </label>

                                    <select name="customer_id" class="form-input" required>

                                        <option value="">
                                            Pilih Pelanggan
                                        </option>

                                        @foreach($customers as $customer)
                                            <option
                                                value="{{ $customer->id }}"
                                                @selected(old('customer_id', $shipment->customer_id) == $customer->id)>

                                                {{ $customer->name }}

                                            </option>
                                        @endforeach

                                    </select>

                                    @error('customer_id')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                <!-- PERUSAHAAN PELAYARAN -->
                                <div>

                                    <label class="form-label">
                                        Perusahaan Pelayaran
                                    </label>

                                    <select name="carrier_id" class="form-input" required>

                                        <option value="">
                                            Pilih Perusahaan Pelayaran
                                        </option>

                                        @foreach($carriers as $carrier)
                                            <option
                                                value="{{ $carrier->id }}"
                                                @selected(old('carrier_id', $shipment->carrier_id) == $carrier->id)>

                                                {{ $carrier->name }}

                                            </option>
                                        @endforeach

                                    </select>

                                    @if($carriers->isEmpty())
                                        <p class="text-xs text-red-500 mt-2">
                                            Belum ada perusahaan pelayaran yang terdaftar.
                                        </p>
                                    @endif

                                    @error('carrier_id')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                <!-- JENIS KARGO -->
                                <div>

                                    <label class="form-label">
                                        Jenis Kargo
                                    </label>

                                    <input
                                        type="text"
                                        name="cargo_type"
                                        class="form-input"
                                        value="{{ old('cargo_type', $shipment->cargo_type) }}"
                                        placeholder="Contoh: Electronics"
                                        required>

                                    @error('cargo_type')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                <!-- BERAT -->
                                <div>

                                    <label class="form-label">
                                        Berat Barang (kg)
                                    </label>

                                    <input
                                        type="number"
                                        name="weight"
                                        step="0.01"
                                        min="0.01"
                                        class="form-input"
                                        value="{{ old('weight', $shipment->weight) }}"
                                        placeholder="Contoh: 1500.50"
                                        required>

                                    @error('weight')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                <!-- VOLUME -->
                                <div>

                                    <label class="form-label">
                                        Volume Barang (m³)
                                    </label>

                                    <input
                                        type="number"
                                        name="volume"
                                        step="0.01"
                                        min="0.01"
                                        class="form-input"
                                        value="{{ old('volume', $shipment->volume) }}"
                                        placeholder="Contoh: 25"
                                        required>

                                    @error('volume')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        <!-- RUTE PENGIRIMAN -->
                        <div class="border-t border-slate-100 pt-7">

                            <div class="mb-5">

                                <h2 class="section-title">
                                    🌍 Rute Pengiriman Laut
                                </h2>

                                <p class="section-description">
                                    Pilih pelabuhan asal dan pelabuhan tujuan internasional.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <!-- PELABUHAN ASAL -->
                                <div>

                                    <label class="form-label">
                                        Pelabuhan Asal
                                    </label>

                                    <select name="origin_id" class="form-input" required>

                                        <option value="">
                                            Pilih Pelabuhan Asal
                                        </option>

                                        @foreach($locations as $location)
                                            <option
                                                value="{{ $location->id }}"
                                                @selected(old('origin_id', $shipment->origin_id) == $location->id)>

                                                {{ $location->name }} — {{ $location->city }}, {{ $location->country }}

                                            </option>
                                        @endforeach

                                    </select>

                                    @error('origin_id')
                                        <p class="text-xs text-red-500 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                <!-- PELABUHAN TUJUAN -->
                                <div>

                                    <label class="form-label">
                                        Pelabuhan Tujuan
                                    </label>

                                    <select name="destination_id" class="form-input" required>

                                        <option value="">
                                            Pilih Pelabuhan Tujuan
                                        </option>

                                        @foreach($locations as $location)
                                            <option
                                                value="{{ $location->id }}"
                                                @selected(old('destination_id', $shipment->destination_id) == $location->id)>

                                                {{ $location->name }} — {{ $location->city }}, {{ $location->country }}

                                            </option>
                                        @endforeach

                                    </select>

                                    @error('destination_id')
                                        <p class="text-xs text-red-500 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                            <!-- INFORMASI RUTE -->
                            <div class="mt-5 p-4 rounded-xl bg-blue-50 border border-blue-100">

                                <div class="flex items-start gap-3">

                                    <span class="text-xl">
                                        🚢
                                    </span>

                                    <div>

                                        <p class="text-sm font-bold text-blue-700">
                                            Pengiriman Internasional Jalur Laut
                                        </p>

                                        <p class="text-xs text-blue-600 mt-1 leading-relaxed">
                                            Pastikan pelabuhan asal dan tujuan berbeda. Data pelabuhan digunakan sebagai titik awal dan tujuan pengiriman pada peta CargoTrace.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- JADWAL -->
                        <div class="border-t border-slate-100 pt-7">

                            <div class="mb-5">

                                <h2 class="section-title">
                                    📅 Jadwal Pengiriman
                                </h2>

                                <p class="section-description">
                                    Perbarui jadwal keberangkatan kapal dan perkiraan kedatangan.
                                </p>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <!-- TANGGAL KEBERANGKATAN -->
                                <div>

                                    <label class="form-label">
                                        Tanggal Keberangkatan
                                    </label>

                                    <input
                                        type="datetime-local"
                                        name="expected_departure"
                                        class="form-input"
                                        value="{{ old('expected_departure', $shipment->expected_departure ? \Carbon\Carbon::parse($shipment->expected_departure)->format('Y-m-d\TH:i') : '') }}"
                                        required>

                                    @error('expected_departure')
                                        <p class="text-xs text-red-500 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                <!-- TANGGAL KEDATANGAN -->
                                <div>

                                    <label class="form-label">
                                        Estimasi Kedatangan
                                    </label>

                                    <input
                                        type="datetime-local"
                                        name="expected_arrival"
                                        class="form-input"
                                        value="{{ old('expected_arrival', $shipment->expected_arrival ? \Carbon\Carbon::parse($shipment->expected_arrival)->format('Y-m-d\TH:i') : '') }}"
                                        required>

                                    @error('expected_arrival')
                                        <p class="text-xs text-red-500 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>

                            <!-- ESTIMATED ARRIVAL -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">

                                <div>

                                    <label class="form-label">
                                        Estimated Arrival
                                    </label>

                                    <input
                                        type="datetime-local"
                                        name="estimated_arrival"
                                        class="form-input"
                                        value="{{ old('estimated_arrival', $shipment->estimated_arrival ? \Carbon\Carbon::parse($shipment->estimated_arrival)->format('Y-m-d\TH:i') : '') }}">

                                    @error('estimated_arrival')
                                        <p class="text-xs text-red-500 mt-1">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="text-xs text-slate-500 mt-2">
                                        Perkiraan waktu kedatangan terbaru. Jika dikosongkan,
                                        sistem menggunakan Expected Arrival.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- STATUS PENGIRIMAN -->
                        <div class="border-t border-slate-100 pt-7">

                            <div class="mb-5">

                                <h2 class="section-title">
                                    📦 Shipment Status
                                </h2>

                                <p class="section-description">
                                    Pilih status terbaru untuk pengiriman barang.
                                </p>

                            </div>

                            <div class="max-w-xl space-y-5">

                                <!-- PILIH STATUS -->
                                <div>

                                    <label for="current_status" class="form-label">
                                        Shipment Status
                                    </label>

                                    <select
                                        name="current_status"
                                        id="current_status"
                                        class="form-input"
                                        data-original-status="{{ $shipment->current_status }}"
                                        required>

                                        <option value="CREATED"
                                            @selected(old('current_status', $shipment->current_status) == 'CREATED')>
                                            Created
                                        </option>

                                        <option value="BOOKED"
                                            @selected(old('current_status', $shipment->current_status) == 'BOOKED')>
                                            Booked
                                        </option>

                                        <option value="PICKED_UP"
                                            @selected(old('current_status', $shipment->current_status) == 'PICKED_UP')>
                                            Picked Up
                                        </option>

                                        <option value="IN_TRANSIT"
                                            @selected(old('current_status', $shipment->current_status) == 'IN_TRANSIT')>
                                            In Transit
                                        </option>

                                        <option value="DELIVERED"
                                            @selected(old('current_status', $shipment->current_status) == 'DELIVERED')>
                                            Delivered
                                        </option>

                                    </select>

                                    @error('current_status')
                                        <p class="text-xs text-red-500 mt-2">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                <!-- LOKASI TRACKING -->
                                <div>

                                    <label for="location_id" class="form-label">
                                        📍 Tracking Location
                                        <span class="text-red-500" id="location-required-indicator" hidden>
                                            *
                                        </span>
                                    </label>

                                    <select
                                        name="location_id"
                                        id="location_id"
                                        class="form-input">

                                        <option value="">
                                            Pilih Lokasi Tracking
                                        </option>

                                        @foreach($locations as $location)
                                            <option
                                                value="{{ $location->id }}"
                                                @selected(old('location_id') == $location->id)>

                                                {{ $location->name }} — {{ $location->city }}, {{ $location->country }}

                                            </option>
                                        @endforeach

                                    </select>

                                    @error('location_id')
                                        <p class="text-xs text-red-500 mt-2">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    <p class="text-xs text-slate-500 mt-2" id="location-help">
                                        Lokasi tidak wajib dipilih jika status pengiriman tidak berubah.
                                    </p>

                                </div>

                                <!-- INFORMASI STATUS -->
                                <div class="p-4 rounded-xl bg-blue-50 border border-blue-100">

                                    <p class="text-sm font-bold text-blue-700">
                                        Shipment Status Information
                                    </p>

                                    <p class="text-xs text-blue-600 mt-1 leading-relaxed">
                                        Jika status diubah, pilih lokasi tracking sesuai posisi terbaru barang. Perubahan status akan otomatis dicatat ke Tracking History.
                                    </p>

                                    <p class="text-xs text-blue-600 mt-2 leading-relaxed">
                                        Urutan status: Created → Booked → Picked Up → In Transit → Delivered. Status Delivered merupakan status akhir.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- TOMBOL -->
                        <div class="flex flex-col sm:flex-row justify-end gap-3 border-t border-slate-100 pt-6">

                            <a href="{{ route('shipments.index') }}"
                               class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold text-center hover:bg-slate-50">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="primary-button px-6 py-3 rounded-xl text-white text-sm font-semibold shadow-lg shadow-blue-200">

                                💾 Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

    <!-- SCRIPT LOKASI TRACKING -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const statusSelect = document.getElementById('current_status');
            const locationSelect = document.getElementById('location_id');
            const locationHelp = document.getElementById('location-help');
            const requiredIndicator = document.getElementById('location-required-indicator');

            if (!statusSelect || !locationSelect) {
                return;
            }

            const originalStatus = statusSelect.dataset.originalStatus;

            function updateLocationRequirement() {

                const statusChanged = statusSelect.value !== originalStatus;

                locationSelect.required = statusChanged;
                requiredIndicator.hidden = !statusChanged;

                if (statusChanged) {
                    locationHelp.textContent =
                        'Wajib memilih lokasi tracking karena status pengiriman sedang diubah.';
                    locationHelp.classList.remove('text-slate-500');
                    locationHelp.classList.add('text-red-600');
                } else {
                    locationHelp.textContent =
                        'Lokasi tidak wajib dipilih jika status pengiriman tidak berubah.';
                    locationHelp.classList.remove('text-red-600');
                    locationHelp.classList.add('text-slate-500');
                }
            }

            statusSelect.addEventListener('change', updateLocationRequirement);

            updateLocationRequirement();
        });
    </script>

</body>
</html>