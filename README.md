# Sistem Pengelolaan Parkir Mobil - Laravel 11

Aplikasi dasar pengelolaan parkir mobil dengan dashboard, pencatatan kendaraan masuk/keluar, perhitungan biaya otomatis, riwayat, dan pengaturan tarif.

## Persyaratan
- PHP 8.2 atau lebih baru
- Composer
- MySQL / MariaDB
- Ekstensi PHP Laravel yang umum (OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo)

## Cara instalasi
1. Ekstrak ZIP.
2. Buka folder proyek melalui VS Code.
3. Buka terminal pada folder tersebut.
4. Jalankan:
   ```bash
   composer install
   ```
5. Salin `.env.example` menjadi `.env`.
   Windows CMD:
   ```cmd
   copy .env.example .env
   ```
   PowerShell:
   ```powershell
   Copy-Item .env.example .env
   ```
6. Buat database MySQL bernama `parkir_mobil` melalui phpMyAdmin.
7. Pastikan pengaturan DB di file `.env` sesuai dengan MySQL lokal.
8. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
9. Buka `http://127.0.0.1:8000`.

## Fitur
- Dashboard statistik kendaraan dan pendapatan harian.
- Pencatatan parkir masuk.
- Daftar kendaraan yang sedang parkir.
- Edit dan hapus data kendaraan.
- Pencatatan parkir keluar dan perhitungan biaya otomatis.
- Riwayat kendaraan keluar.
- Pengaturan tarif per jam.

## Catatan
- Tarif awal adalah Rp3.000 per jam dan dapat diubah pada menu Pengaturan Tarif.
- Perhitungan biaya menggunakan pembulatan ke atas per jam, dengan minimum satu jam.
- Aplikasi ini merupakan starter project untuk pembelajaran. Belum dilengkapi autentikasi/otorisasi admin, integrasi palang parkir, atau pencetakan struk.
- Folder `vendor` tidak disertakan dalam ZIP. Folder tersebut dibuat oleh `composer install`.
