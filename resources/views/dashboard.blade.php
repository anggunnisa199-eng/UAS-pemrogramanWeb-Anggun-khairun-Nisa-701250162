@extends('layouts.app')
@section('title','Dashboard')
@section('heading','Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Total kendaraan hari ini',$totalHariIni,'bi-car-front','eef4ff','2563eb'],
        ['Sedang parkir',$sedangParkir,'bi-p-square','e9f9f1','15945b'],
        ['Sudah keluar',$keluarHariIni,'bi-box-arrow-right','fff5e8','d97706'],
        ['Pendapatan hari ini','Rp '.number_format($pendapatanHariIni,0,',','.'),'bi-wallet2','f3edff','7c3aed']
    ] as $item)
    <div class="col-12 col-sm-6 col-xl-3"><div class="stat"><div class="d-flex justify-content-between align-items-center"><span class="muted">{{ $item[0] }}</span><span class="stat-icon" style="background:#{{ $item[3] }};color:#{{ $item[4] }}"><i class="bi {{ $item[2] }}"></i></span></div><h3 class="fw-bold mt-3 mb-0">{{ $item[1] }}</h3></div></div>
    @endforeach
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><div><h5 class="fw-bold mb-1">Aktivitas terbaru</h5><div class="muted small">Data kendaraan yang baru dicatat</div></div><a href="{{ route('kendaraan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Parkir Masuk</a></div>
<div class="panel p-3 p-md-4"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nomor Polisi</th><th>Pemilik</th><th>Jenis</th><th>Waktu Masuk</th><th>Status</th></tr></thead><tbody>
@forelse($terbaru as $k)<tr><td class="fw-semibold">{{ $k->nomor_polisi }}</td><td>{{ $k->nama_pemilik }}</td><td>{{ $k->jenis_kendaraan }}</td><td>{{ $k->waktu_masuk->format('d/m/Y H:i') }}</td><td><span class="badge rounded-pill {{ $k->status==='parkir'?'text-bg-success':'text-bg-secondary' }}">{{ ucfirst($k->status) }}</span></td></tr>
@empty<tr><td colspan="5" class="text-center muted py-4">Belum ada data kendaraan.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
