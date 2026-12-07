<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class CarrierController extends Controller
{
    /**
     * Menampilkan seluruh data kurir.
     */
    public function index()
    {
        $carriers = Carrier::latest()->get();

        $totalCarriers = Carrier::count();

        $activeCarriers = Carrier::where('status', 'ACTIVE')->count();

        $inactiveCarriers = Carrier::where('status', 'INACTIVE')->count();

        return view('carriers.index', compact(
            'carriers',
            'totalCarriers',
            'activeCarriers',
            'inactiveCarriers'
        ));
    }

    /**
     * Menampilkan form tambah kurir.
     */
    public function create()
    {
        return view('carriers.create');
    }

    /**
     * Menyimpan data kurir baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:carriers,code'],
            'name' => ['required', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        Carrier::create($validated);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Courier data has been successfully added.');
    }

    /**
     * Menampilkan form edit kurir.
     */
    public function edit(Carrier $carrier)
    {
        return view('carriers.edit', compact('carrier'));
    }

    /**
     * Memperbarui data kurir.
     */
    public function update(Request $request, Carrier $carrier)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('carriers', 'code')->ignore($carrier->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        $carrier->update($validated);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Courier data has been successfully updated.');
    }

    /**
     * Menghapus data kurir.
     */
    public function destroy(Carrier $carrier)
    {
        try {
            DB::transaction(function () use ($carrier) {
                $carrier->delete();
            });

            return redirect()
                ->route('carriers.index')
                ->with('success', 'Courier data has been successfully deleted.');

        } catch (QueryException $e) {
            return redirect()
                ->route('carriers.index')
                ->with('error', 'Courier cannot be deleted because it is still used by shipment data.');
        }
    }
}
