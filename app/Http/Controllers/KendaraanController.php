<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Tarif;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::where('status', 'parkir')->latest()->paginate(10);
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_polisi' => 'required|string|max:20',
            'nama_pemilik' => 'required|string|max:100',
            'jenis_kendaraan' => 'required|in:Mobil pribadi,Mobil pickup,Lainnya',
        ]);

        $data['nomor_polisi'] = strtoupper($data['nomor_polisi']);
        $data['waktu_masuk'] = now();
        $data['status'] = 'parkir';

        Kendaraan::create($data);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dicatat masuk.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $request->validate([
            'nomor_polisi' => 'required|string|max:20',
            'nama_pemilik' => 'required|string|max:100',
            'jenis_kendaraan' => 'required|in:Mobil pribadi,Mobil pickup,Lainnya',
        ]);

        $data['nomor_polisi'] = strtoupper($data['nomor_polisi']);
        $kendaraan->update($data);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus.');
    }

    public function keluar(Kendaraan $kendaraan)
    {
        if ($kendaraan->status !== 'parkir') {
            return back()->with('error', 'Kendaraan ini sudah tercatat keluar.');
        }

        $waktuKeluar = now();
        $durasiJam = max(1, (int) ceil($kendaraan->waktu_masuk->diffInMinutes($waktuKeluar) / 60));
        $tarif = Tarif::first();
        $harga = $tarif?->harga_per_jam ?? 3000;

        $kendaraan->update([
            'waktu_keluar' => $waktuKeluar,
            'biaya_parkir' => $durasiJam * $harga,
            'status' => 'keluar',
        ]);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil keluar. Total biaya: Rp '.number_format($durasiJam * $harga, 0, ',', '.'));
    }

    public function riwayat()
    {
        $kendaraans = Kendaraan::where('status', 'keluar')->latest('waktu_keluar')->paginate(15);
        return view('kendaraan.riwayat', compact('kendaraans'));
    }
}
