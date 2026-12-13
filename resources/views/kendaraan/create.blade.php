@extends('layouts.app')
@section('title','Parkir Masuk')
@section('heading','Catat Parkir Masuk')
@section('content')
<div class="panel p-4" style="max-width:760px"><form method="POST" action="{{ route('kendaraan.store') }}">@csrf
<div class="mb-3"><label class="form-label fw-semibold">Nomor Polisi</label><input name="nomor_polisi" class="form-control" placeholder="Contoh: BH 1234 AB" value="{{ old('nomor_polisi') }}" required></div>
<div class="mb-3"><label class="form-label fw-semibold">Nama Pemilik / Pengemudi</label><input name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik') }}" required></div>
<div class="mb-4"><label class="form-label fw-semibold">Jenis Kendaraan</label><select name="jenis_kendaraan" class="form-select" required><option value="">Pilih jenis kendaraan</option><option>Mobil pribadi</option><option>Mobil pickup</option><option>Lainnya</option></select></div>
<div class="d-flex gap-2"><button class="btn btn-primary">Simpan Kendaraan</button><a href="{{ route('kendaraan.index') }}" class="btn btn-light">Batal</a></div>
</form></div>
@endsection
