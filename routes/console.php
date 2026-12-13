<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('parkir:info', function () {
    $this->comment('Sistem Pengelolaan Parkir Mobil aktif.');
})->purpose('Menampilkan informasi aplikasi parkir');
