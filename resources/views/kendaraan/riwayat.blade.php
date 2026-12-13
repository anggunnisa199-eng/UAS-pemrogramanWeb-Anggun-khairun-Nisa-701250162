@extends('layouts.app')
@section('title','Riwayat Parkir')
@section('heading','Riwayat Parkir')
@section('content')
<p class="muted">Daftar kendaraan yang telah menyelesaikan proses parkir.</p>
<div class="panel p-3 p-md-4"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nomor Polisi</th><th>Pemilik</th><th>Masuk</th><th>Keluar</th><th>Biaya</th></tr></thead><tbody>
@forelse($kendaraans as $k)<tr><td class="fw-bold">{{ $k->nomor_polisi }}</td><td>{{ $k->nama_pemilik }}</td><td>{{ $k->waktu_masuk->format('d/m/Y H:i') }}</td><td>{{ $k->waktu_keluar?->format('d/m/Y H:i') }}</td><td class="fw-semibold">Rp {{ number_format($k->biaya_parkir,0,',','.') }}</td></tr>
@empty<tr><td colspan="5" class="text-center muted py-4">Belum ada riwayat parkir.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $kendaraans->links() }}</div></div>
@endsection
