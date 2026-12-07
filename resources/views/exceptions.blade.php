@extends('layouts.app') {{-- Sesuaikan dengan layout utama project Anda --}}

@section('content')
<div class="container-fluid px-4">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800 font-weight-bold">Penanganan Kendala (Exceptions)</h1>
    </div>

    <!-- Tabel Daftar Kendala Pengiriman -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-warning">Daftar Shipment Exception / Masalah</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>No Resi / Shipment</th>
                            <th>Keterangan Kendala</th>
                            <th>Dilaporkan Oleh</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Contoh baris data (nanti bisa diganti dengan perulangan @foreach dari database) -->
                        <tr>
                            <td>1</td>
                            <td>TRX-2026-1113-001</td>
                            <td>Alamat penerima tidak ditemukan / kurir salah jalur.</td>
                            <td>Operator Budi</td>
                            <td>
                                <span class="badge badge-warning text-dark">Pending</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-success">
                                    <i class="fas fa-check"></i> Selesaikan (Resolve)
                                </button>
                            </td>
                        </tr>
                        <!-- Jika data kosong -->
                        <!--
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data exception atau kendala saat ini.</td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection