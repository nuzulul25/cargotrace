<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    /**
     * Menampilkan daftar semua shipment (Read)
     */
    public function index()
    {
        $shipments = Shipment::with(['customer', 'carrier', 'origin', 'destination'])->latest()->get();
        return view('shipments.index', compact('shipments'));
    }

    /**
     * Menampilkan form untuk menambah shipment baru (Create Form)
     */
    public function create()
    {
        return view('shipments.create');
    }

    /**
     * Menyimpan data shipment baru ke database (Store)
     */
    public function store(Request $request)
    {
        // Validasi input data dari form
        $request->validate([
            'shipment_number' => 'required|unique:shipments,shipment_number',
            'current_status' => 'required',
        ]);

        // Menyimpan data ke database menggunakan mass assignment
        Shipment::create($request->all());

        // Mengarahkan kembali ke halaman daftar shipment dengan pesan sukses
        return redirect()->route('shipments.index')->with('success', 'Shipment berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail spesifik shipment beserta peta tracking (Show)
     */
    public function show($id)
    {
        $shipment = Shipment::with(['customer', 'carrier', 'origin', 'destination'])->findOrFail($id);
        return view('shipments.show', compact('shipment'));
    }
}