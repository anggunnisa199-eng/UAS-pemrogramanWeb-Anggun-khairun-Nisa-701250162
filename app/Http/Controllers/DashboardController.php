<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalHariIni = Kendaraan::whereDate('waktu_masuk', today())->count();
        $sedangParkir = Kendaraan::where('status', 'parkir')->count();
        $keluarHariIni = Kendaraan::whereDate('waktu_keluar', today())->count();
        $pendapatanHariIni = Kendaraan::whereDate('waktu_keluar', today())->sum('biaya_parkir');
        $terbaru = Kendaraan::latest()->take(8)->get();

        return view('dashboard', compact(
            'totalHariIni', 'sedangParkir', 'keluarHariIni',
            'pendapatanHariIni', 'terbaru'
        ));
    }
}
