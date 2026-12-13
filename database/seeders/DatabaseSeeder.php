<?php

namespace Database\Seeders;

use App\Models\Tarif;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Tarif::firstOrCreate(
            ['id' => 1],
            ['nama_tarif' => 'Tarif Mobil', 'harga_per_jam' => 3000]
        );
    }
}
