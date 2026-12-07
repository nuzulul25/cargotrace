@extends('layouts.app') {{-- Sesuaikan dengan layout utama project Anda --}}

@section('content')
<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800 font-weight-bold">Manajemen Kurir / Mitra Pengiriman (Carriers)</h1>
        <button class="btn btn-success" data-toggle="modal" data-target="#addCarrierModal">
            <i class="fas fa-plus"></i> Tambah Kurir Baru
        </button>
    </div>

    <!-- Tabel Daftar Carriers -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-success">Daftar Mitra Kurir</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kurir / Perusahaan</th>
                            <th>Kontak / Telepon</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Contoh baris data (nanti bisa diganti dengan perulangan @foreach dari database) -->
                        <tr>
                            <td>1</td>
                            <td>JNE Express</td>
                            <td>081234567890</td>
                            <td>support@jne.co.id</td>
                            <td>
                                <span class="badge badge-success">Aktif</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary">Edit</button>
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </td>
                        </tr>
                        <!-- Jika data kosong -->
                        <!--
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data kurir yang terdaftar.</td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection