
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 p-6">

    <div class="max-w-5xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-6">
            <a href="{{ url()->previous() }}"
               class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 mb-4">
                ← Kembali
            </a>

            <h1 class="text-2xl font-bold text-slate-800">
                Laporkan Kendala Pengiriman
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Catat masalah yang terjadi pada proses pengiriman barang.
            </p>
        </div>

        {{-- INFORMASI PENGIRIMAN --}}
        @isset($shipment)
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">

            <h2 class="text-lg font-bold text-slate-800 mb-4">
                Informasi Pengiriman
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-slate-500">Nomor Resi</p>
                    <p class="font-semibold text-slate-800">
                        {{ $shipment->shipment_number }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Status Pengiriman</p>
                    <p class="font-semibold text-slate-800">
                        {{ str_replace('_', ' ', $shipment->current_status) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Asal Pengiriman</p>
                    <p class="font-semibold text-slate-800">
                        {{ $shipment->origin->city ?? '-' }},
                        {{ $shipment->origin->country ?? '' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Tujuan Pengiriman</p>
                    <p class="font-semibold text-slate-800">
                        {{ $shipment->destination->city ?? '-' }},
                        {{ $shipment->destination->country ?? '' }}
                    </p>
                </div>

            </div>
        </section>
        @endisset

        {{-- FORM KENDALA --}}
        <section class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">

            <div class="mb-5">
                <h3 class="text-lg font-bold text-slate-800">
                    Laporkan Kendala Pengiriman
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Catat masalah yang terjadi pada pengiriman ini.
                </p>
            </div>

            {{-- PESAN BERHASIL --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl mb-5">
                    {{ session('success') }}
                </div>
            @endif

            {{-- PESAN ERROR --}}
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                    {{ session('error') }}
                </div>
            @endif

            {{-- VALIDASI --}}
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                    <p class="font-bold mb-2">
                        Periksa kembali data berikut:
                    </p>

                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(isset($shipment) && $shipment->current_status === 'DELIVERED')

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm text-slate-500">
                    Pengiriman ini sudah berstatus Terkirim.
                    Form penambahan kendala dinonaktifkan.
                </div>

            @else

                <form
                    action="{{ route('exceptions.store', $shipment->id) }}"
                    method="POST"
                    class="space-y-5"
                >
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- JENIS KENDALA --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Jenis Kendala
                            </label>

                            <select
                                name="exception_type"
                                required
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >
                                <option value="">Pilih jenis kendala</option>

                                <option value="CUSTOMS_HOLD" @selected(old('exception_type') == 'CUSTOMS_HOLD')>
                                    Tertahan Bea Cukai
                                </option>

                                <option value="WEATHER_DELAY" @selected(old('exception_type') == 'WEATHER_DELAY')>
                                    Keterlambatan Cuaca
                                </option>

                                <option value="PORT_CONGESTION" @selected(old('exception_type') == 'PORT_CONGESTION')>
                                    Kepadatan Pelabuhan
                                </option>

                                <option value="DAMAGED" @selected(old('exception_type') == 'DAMAGED')>
                                    Barang Rusak
                                </option>

                                <option value="MISROUTED" @selected(old('exception_type') == 'MISROUTED')>
                                    Salah Rute
                                </option>

                                <option value="DOCUMENTATION_ISSUE" @selected(old('exception_type') == 'DOCUMENTATION_ISSUE')>
                                    Masalah Dokumen
                                </option>
                            </select>
                        </div>

                        {{-- TINGKAT KENDALA --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Tingkat Kendala
                            </label>

                            <select
                                name="severity"
                                required
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >
                                <option value="">Pilih tingkat kendala</option>

                                <option value="LOW" @selected(old('severity') == 'LOW')>
                                    Rendah
                                </option>

                                <option value="MEDIUM" @selected(old('severity') == 'MEDIUM')>
                                    Sedang
                                </option>

                                <option value="HIGH" @selected(old('severity') == 'HIGH')>
                                    Tinggi
                                </option>
                            </select>
                        </div>

                        {{-- TANGGAL KENDALA --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Tanggal dan Waktu Kendala
                            </label>

                            <input
                                type="datetime-local"
                                name="detected_at"
                                value="{{ old('detected_at', now()->format('Y-m-d\TH:i')) }}"
                                required
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >
                        </div>

                        {{-- KETERANGAN --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Keterangan Kendala
                            </label>

                            <textarea
                                name="description"
                                rows="4"
                                required
                                minlength="5"
                                maxlength="2000"
                                placeholder="Jelaskan kendala yang terjadi pada pengiriman..."
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            >{{ old('description') }}</textarea>
                        </div>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-3">

                        <a
                            href="{{ url()->previous() }}"
                            class="px-6 py-3 rounded-xl border border-slate-300 text-slate-600 font-semibold text-center hover:bg-slate-50 transition"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="px-6 py-3 rounded-xl text-white font-semibold shadow-sm hover:opacity-90 transition"
                            style="background:linear-gradient(135deg,#3478f6,#7650f5)"
                        >
                            + Simpan Kendala
                        </button>

                    </div>

                </form>

            @endif

        </section>

    </div>
</div>
@endsection
