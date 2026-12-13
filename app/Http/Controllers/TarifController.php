<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarif = Tarif::first();
        return view('tarif.index', compact('tarif'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'harga_per_jam' => 'required|integer|min:1',
        ]);

        Tarif::updateOrCreate(['id' => 1], [
            'nama_tarif' => 'Tarif Mobil',
            'harga_per_jam' => $data['harga_per_jam'],
        ]);

        return back()->with('success', 'Tarif parkir berhasil disimpan.');
    }
}
