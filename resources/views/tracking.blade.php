@extends('layouts.app') {{-- Sesuaikan dengan nama layout utama aplikasi Anda (misal: layouts.admin atau app) --}}

@section('content')
<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800 font-weight-bold">Tracking Pengiriman</h1>
    </div>

    <!-- Form Pencarian Resi / Tracking -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="#" method="GET">
                <div class="input-group">
                    <input type="text" name="resi" class="form-control" placeholder="Masukkan nomor resi atau ID shipment..." required>
                    <div class="input-group-append">
                        <button class="btn btn-success" type="submit">
                            <i class="fas fa-search"></i> Lacak
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel / Riwayat Tracking (Opsional) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Daftar Aktivitas Tracking Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No Resi</th>
                            <th>Status Terakhir</th>
                            <th>Lokasi</th>
                            <th>Waktu Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Contoh baris data kosong / placeholder -->
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data tracking yang ditampilkan. Silakan cari nomor resi.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection