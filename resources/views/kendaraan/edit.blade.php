@extends('layouts.app')
@section('title','Edit Kendaraan')
@section('heading','Edit Data Kendaraan')
@section('content')
<div class="panel p-4" style="max-width:760px"><form method="POST" action="{{ route('kendaraan.update',$kendaraan) }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label fw-semibold">Nomor Polisi</label><input name="nomor_polisi" class="form-control" value="{{ old('nomor_polisi',$kendaraan->nomor_polisi) }}" required></div>
<div class="mb-3"><label class="form-label fw-semibold">Nama Pemilik / Pengemudi</label><input name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik',$kendaraan->nama_pemilik) }}" required></div>
<div class="mb-4"><label class="form-label fw-semibold">Jenis Kendaraan</label><select name="jenis_kendaraan" class="form-select">@foreach(['Mobil pribadi','Mobil pickup','Lainnya'] as $jenis)<option value="{{ $jenis }}" @selected($kendaraan->jenis_kendaraan===$jenis)>{{ $jenis }}</option>@endforeach</select></div>
<div class="d-flex gap-2"><button class="btn btn-primary">Simpan Perubahan</button><a href="{{ route('kendaraan.index') }}" class="btn btn-light">Batal</a></div>
</form></div>
@endsection


