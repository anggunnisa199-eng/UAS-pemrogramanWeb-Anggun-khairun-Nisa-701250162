<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ParkirKu') - Sistem Parkir Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body{background:#f4f7fb;color:#243247;font-family:system-ui,-apple-system,"Segoe UI",sans-serif}
        .sidebar{width:250px;min-height:100vh;background:#142b4a;position:fixed;left:0;top:0;padding:25px 16px;color:white}
        .brand{font-size:21px;font-weight:800;letter-spacing:.3px;padding:8px 12px 28px}
        .nav-link{color:#c8d5e5;border-radius:10px;padding:12px 14px;margin:4px 0}
        .nav-link:hover,.nav-link.active{background:#24466f;color:white}
        .main{margin-left:250px;padding:30px;max-width:1600px}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
        .panel,.stat{background:white;border:0;border-radius:16px;box-shadow:0 5px 22px rgba(24,47,78,.06)}
        .stat{padding:22px;height:100%}.stat-icon{width:46px;height:46px;border-radius:13px;display:grid;place-items:center;font-size:21px}
        .muted{color:#8290a3}.table thead th{color:#718096;font-size:12px;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e9eef5}
        .table td{vertical-align:middle;padding-top:14px;padding-bottom:14px}
        .btn-primary{background:#2563eb;border-color:#2563eb}.form-control,.form-select{padding:11px;border-color:#dce4ef;border-radius:9px}
        @media(max-width:800px){.sidebar{position:static;width:100%;min-height:auto}.main{margin-left:0;padding:18px}.brand{padding-bottom:10px}.sidebar .nav{display:flex;flex-wrap:wrap}}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><i class="bi bi-p-square-fill me-2"></i>ParkirKu</div>
    <div class="small text-uppercase opacity-50 px-3 mb-2">Menu utama</div>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
        <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}" href="{{ route('kendaraan.index') }}"><i class="bi bi-car-front me-2"></i>Kendaraan Parkir</a>
        <a class="nav-link {{ request()->routeIs('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}"><i class="bi bi-clock-history me-2"></i>Riwayat Parkir</a>
        <a class="nav-link {{ request()->routeIs('tarif.*') ? 'active' : '' }}" href="{{ route('tarif.index') }}"><i class="bi bi-cash-coin me-2"></i>Pengaturan Tarif</a>
    </nav>
    <div class="small opacity-50 px-3 mt-5">Sistem Pengelolaan Parkir v1.0</div>
</aside>
<main class="main">
    <div class="topbar">
        <div><div class="muted small">SISTEM PENGELOLAAN PARKIR</div><h4 class="fw-bold mb-0">@yield('heading','Dashboard')</h4></div>
        <div class="bg-white rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-person-circle me-2"></i>Administrator</div>
    </div>
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
    <div class="text-center muted small mt-5">© {{ date('Y') }} ParkirKu · Sistem Pengelolaan Parkir Mobil</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
