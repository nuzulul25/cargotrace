@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 font-weight-bold" style="color: #4A5D4E;">Laporan Pengiriman (Reports)</h1>
        <button onclick="window.print()" class="btn text-white" style="background-color: #556B2F;">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
    </div>

    <div class="card shadow-sm mb-4 border-0" style="background-color: #F4F1EA;">
        <div class="card-body">
            <form action="{{ route('reports') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label font-weight-bold" style="color: #4A5D4E;">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label font-weight-bold" style="color: #4A5D4E;">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn text-white w-100" style="background-color: #556B2F;">Filter Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold" style="color: #556B2F;">Ringkasan Data Pengiriman</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead style="background-color: #F4F1EA; color: #4A5D4E;">
                        <tr>
                            <th>No</th>
                            <th>No Resi</th>
                            <th>Tanggal</th>
                            <th>Kurir</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>TRX-2026-1113-001</td>
                            <td>13 Nov 2026</td>
                            <td>JNE Express</td>
                            <td><span class="badge bg-success" style="background-color: #556B2F !important;">Selesai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection