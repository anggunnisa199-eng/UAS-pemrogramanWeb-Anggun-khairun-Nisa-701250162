@extends('layouts.app')
@section('title','Pengaturan Tarif')
@section('heading','Pengaturan Tarif Parkir')
@section('content')
<div class="panel p-4" style="max-width:650px"><h5 class="fw-bold">Tarif Mobil</h5><p class="muted">Tarif dihitung berdasarkan jumlah jam parkir. Durasi kurang dari satu jam dihitung satu jam.</p>
<form method="POST" action="{{ route('tarif.update') }}">@csrf @method('PUT')
<label class="form-label fw-semibold">Harga per jam (Rupiah)</label><div class="input-group mb-4"><span class="input-group-text">Rp</span><input type="number" min="1" name="harga_per_jam" class="form-control" value="{{ old('harga_per_jam',$tarif?->harga_per_jam ?? 3000) }}" required></div>
<button class="btn btn-primary">Simpan Tarif</button></form></div>
@endsection
