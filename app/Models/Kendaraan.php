<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $fillable = [
        'nomor_polisi', 'nama_pemilik', 'jenis_kendaraan',
        'waktu_masuk', 'waktu_keluar', 'biaya_parkir', 'status'
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
        'biaya_parkir' => 'integer',
    ];
}
