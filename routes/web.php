<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TarifController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('kendaraan', KendaraanController::class)->except(['show']);
Route::post('/kendaraan/{kendaraan}/keluar', [KendaraanController::class, 'keluar'])
    ->name('kendaraan.keluar');

Route::get('/riwayat', [KendaraanController::class, 'riwayat'])->name('riwayat');

Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
Route::put('/tarif', [TarifController::class, 'update'])->name('tarif.update');
