<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengiriman - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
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

        .dashboard-card {
            background: white;
            border: 1px solid #edf0f6;
            border-radius: 18px;
            box-shadow: 0 3px 14px rgba(15, 23, 42, .035);
        }

        .form-input {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 11px 13px;
            font-size: 13px;
            outline: none;
            background: #fff;
            color: #334155;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #3478f6;
            box-shadow: 0 0 0 3px rgba(52, 120, 246, .10);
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

        .submit-button {
            background: linear-gradient(110deg, #3478f6, #7650f5);
            transition: .2s;
        }

        .submit-button:hover {
            opacity: .92;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            aside {
                position: relative !important;
                width: 100% !important;
                min-height: auto !important;
            }
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    <aside class="w-full md:w-64 bg-white border-r border-slate-100 md:min-h-screen md:fixed md:left-0 md:top-0 flex flex-col justify-between z-20">

        <div>

            <!-- LOGO -->
            <div class="px-6 py-7 flex items-center gap-3 border-b border-slate-100">

                <div class="w-11 h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-blue-200">
                    📦
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-tight">
                        Cargo<span class="text-blue-600">Trace</span>
                    </h1>

                    <p class="text-[10px] text-slate-400 tracking-widest uppercase">
                        Global Shipment Tracking
                    </p>
                </div>

            </div>

            <!-- NAVIGATION -->
            <nav class="p-4 space-y-2">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-600">
                    🏠 Dashboard
                </a>

                <a href="{{ route('shipments.index') }}"
                   class="menu-active flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold">
                    📦 Shipments
                </a>

                <a href="{{ route('tracking.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-600">
                    📍 Tracking
                </a>

                <a href="{{ route('exceptions.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-600">
                    ⚠️ Shipment Issues
                </a>

                <a href="{{ route('carriers.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-600">
                    🚚 Couriers
                </a>

                <a href="{{ route('reports.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-600">
                    📊 Reports
                </a>

            </nav>
        </div>

        <!-- LOGOUT -->
        <div class="p-4 border-t border-slate-100">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">
                    🚪 Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 md:ml-64 p-5 md:p-8">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">

            <div>
                <p class="text-sm text-slate-400 mb-1">
                    Shipments / Tambah
                </p>

                <h2 class="text-2xl font-extrabold text-slate-800">
                    Tambah Pengiriman Baru
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Daftarkan pengiriman barang melalui jalur laut ke berbagai negara.
                </p>
            </div>

            <a href="{{ route('shipments.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                ← Kembali
            </a>

        </div>

        <!-- ERROR SESSION -->
        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- SUCCESS SESSION -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">

                <p class="font-bold mb-2">
                    Periksa kembali data berikut:
                </p>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- FORM -->
        <form action="{{ route('shipments.store') }}" method="POST">
            @csrf

            <div class="dashboard-card p-6 md:p-8">

                <!-- INFORMASI UTAMA -->
                <div class="mb-7">

                    <h3 class="section-title">
                        Informasi Pengiriman
                    </h3>

                    <p class="section-description">
                        Masukkan identitas dan informasi dasar pengiriman barang.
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
                            value="{{ old('shipment_number') }}"
                            class="form-input"
                            placeholder="Contoh: CT-2026-0002"
                            required>
                    </div>

                    <!-- CUSTOMER -->
                    <div>
                        <label class="form-label">
                            Customer
                        </label>

                        <select name="customer_id" class="form-input" required>

                            <option value="">
                                Pilih customer
                            </option>

                            @foreach($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>

                                    {{ $customer->name }}

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- PERUSAHAAN PELAYARAN -->
                    <div>
                        <label class="form-label">
                            Perusahaan Pelayaran
                        </label>

                        <select name="carrier_id" class="form-input" required>

                            <option value="">
                                Pilih perusahaan pelayaran
                            </option>

                            @foreach($carriers as $carrier)
                                <option
                                    value="{{ $carrier->id }}"
                                    {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>

                                    {{ $carrier->name }}

                                </option>
                            @endforeach

                        </select>

                        @if($carriers->isEmpty())
                            <p class="text-xs text-red-500 mt-2">
                                Belum ada data kurir. Tambahkan data kurir terlebih dahulu.
                            </p>
                        @endif
                    </div>

                    <!-- JENIS KARGO -->
                    <div>
                        <label class="form-label">
                            Jenis Barang / Cargo
                        </label>

                        <input
                            type="text"
                            name="cargo_type"
                            value="{{ old('cargo_type') }}"
                            class="form-input"
                            placeholder="Contoh: Electronics"
                            required>
                    </div>

                    <!-- BERAT -->
                    <div>
                        <label class="form-label">
                            Berat Barang (kg)
                        </label>

                        <input
                            type="number"
                            name="weight"
                            value="{{ old('weight') }}"
                            class="form-input"
                            min="0.01"
                            step="0.01"
                            placeholder="Contoh: 1500.50"
                            required>
                    </div>

                    <!-- VOLUME -->
                    <div>
                        <label class="form-label">
                            Volume Barang (m³)
                        </label>

                        <input
                            type="number"
                            name="volume"
                            value="{{ old('volume') }}"
                            class="form-input"
                            min="0.01"
                            step="0.01"
                            placeholder="Contoh: 25"
                            required>
                    </div>

                </div>

                <div class="border-t border-slate-100 my-8"></div>

                <!-- RUTE PENGIRIMAN LAUT -->
                <div class="mb-5">

                    <h3 class="section-title">
                        🌍 Rute Pengiriman Laut
                    </h3>

                    <p class="section-description">
                        Tentukan pelabuhan keberangkatan dan pelabuhan tujuan internasional.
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
                                Pilih pelabuhan asal
                            </option>

                            @foreach($locations as $location)
                                <option
                                    value="{{ $location->id }}"
                                    {{ old('origin_id') == $location->id ? 'selected' : '' }}>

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
                                Pilih pelabuhan tujuan
                            </option>

                            @foreach($locations as $location)
                                <option
                                    value="{{ $location->id }}"
                                    {{ old('destination_id') == $location->id ? 'selected' : '' }}>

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

                <!-- INFO RUTE -->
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
                                Pilih pelabuhan asal dan tujuan yang berbeda. Data lokasi pelabuhan digunakan untuk membantu menampilkan rute pengiriman pada peta CargoTrace.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="border-t border-slate-100 my-8"></div>

                <!-- JADWAL PENGIRIMAN -->
                <div class="mb-5">

                    <h3 class="section-title">
                        📅 Jadwal Pengiriman
                    </h3>

                    <p class="section-description">
                        Tentukan jadwal keberangkatan kapal dan estimasi kedatangan di pelabuhan tujuan.
                    </p>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- KEBERANGKATAN -->
                    <div>

                        <label class="form-label">
                            Tanggal Keberangkatan
                        </label>

                        <input
                            type="datetime-local"
                            name="expected_departure"
                            value="{{ old('expected_departure') }}"
                            class="form-input"
                            required>

                        @error('expected_departure')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- KEDATANGAN -->
                    <div>

                        <label class="form-label">
                            Estimasi Kedatangan
                        </label>

                        <input
                            type="datetime-local"
                            name="expected_arrival"
                            value="{{ old('expected_arrival') }}"
                            class="form-input"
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
                            value="{{ old('estimated_arrival') }}"
                            class="form-input">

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

                <!-- STATUS -->
                <div class="mt-7 p-4 rounded-xl bg-blue-50 border border-blue-100">

                    <p class="text-sm font-semibold text-blue-700">
                        Shipment Status Information
                    </p>

                    <p class="text-xs text-blue-600 mt-1 leading-relaxed">
                        Pengiriman baru akan dibuat dengan status
                        <strong>Created</strong>.
                        Status berikutnya mengikuti proses pengiriman laut hingga barang tiba di pelabuhan tujuan.
                    </p>

                </div>

                <!-- BUTTON -->
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">

                    <a href="{{ route('shipments.index') }}"
                       class="px-6 py-3 rounded-xl text-center text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="submit-button px-6 py-3 rounded-xl text-sm font-semibold text-white shadow-lg shadow-blue-200">
                        💾 Simpan Pengiriman
                    </button>

                </div>

            </div>

        </form>

    </main>

</div>

</body>
</html>