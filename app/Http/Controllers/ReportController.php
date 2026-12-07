<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // <-- TAMBAHKAN BARIS INI

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan pengiriman (reports).
     */
    public function index(Request $request)
    {
        return view('reports');
    }
}