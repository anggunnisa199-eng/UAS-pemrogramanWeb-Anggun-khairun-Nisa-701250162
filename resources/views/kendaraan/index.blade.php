@extends('layouts.app')
@section('title','Kendaraan Parkir')
@section('heading','Kendaraan Sedang Parkir')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><p class="muted mb-0">Daftar mobil yang masih berada di area parkir.</p><a href="{{ route('kendaraan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Parkir Masuk</a></div>
<div class="panel p-3 p-md-4"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nomor Polisi</th><th>Nama Pemilik</th><th>Jenis Mobil</th><th>Waktu Masuk</th><th>Aksi</th></tr></thead><tbody>
@forelse($kendaraans as $k)<tr><td class="fw-bold">{{ $k->nomor_polisi }}</td><td>{{ $k->nama_pemilik }}</td><td>{{ $k->jenis_kendaraan }}</td><td>{{ $k->waktu_masuk->format('d/m/Y H:i') }}</td><td><div class="d-flex gap-2"><a href="{{ route('kendaraan.edit',$k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('kendaraan.keluar',$k) }}" onsubmit="return confirm('Catat kendaraan ini keluar?')">@csrf<button class="btn btn-sm btn-success">Keluar</button></form><form method="POST" action="{{ route('kendaraan.destroy',$k) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="5" class="text-center muted py-4">Belum ada kendaraan yang sedang parkir.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $kendaraans->links() }}</div></div>
@endsection


