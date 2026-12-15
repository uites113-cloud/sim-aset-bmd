<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · SIM Aset BPPD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6f9; }
        .sidebar { width:250px; min-height:100vh; background:#13294b; position:sticky; top:0; align-self:flex-start; height:100vh; overflow-y:auto; }
        .sidebar .brand { color:#fff; padding:1.1rem 1.2rem; border-bottom:1px solid rgba(255,255,255,.1); line-height:1.25; }
        .sidebar a.nav-link { color:#b9c6dd; padding:.6rem 1.2rem; border-left:3px solid transparent; }
        .sidebar a.nav-link:hover { color:#fff; background:rgba(255,255,255,.06); }
        .sidebar a.nav-link.active { color:#fff; background:rgba(255,255,255,.1); border-left-color:#4da3ff; }
        .sidebar .nav-label { color:#6f84a8; font-size:.68rem; letter-spacing:.08em; padding:1rem 1.2rem .3rem; text-transform:uppercase; }
        .card { border:0; box-shadow:0 1px 3px rgba(16,24,40,.08); }
        .stat-num { font-size:1.6rem; font-weight:700; }
        .table thead th { font-size:.78rem; text-transform:uppercase; letter-spacing:.03em; color:#5b6678; white-space:nowrap; }
        .table td { vertical-align:middle; }
        .kode { font-family:ui-monospace,Consolas,monospace; font-size:.82rem; }
        @media print {
            .no-print, .sidebar { display:none !important; }
            body { background:#fff; }
            main { padding:0 !important; }
            .card { box-shadow:none; border:0; }
        }
    </style>
    @stack('head')
</head>
<body>
@php($u = auth()->user())
<div class="d-flex">
    <nav class="sidebar no-print">
        <div class="brand">
            <div class="fw-bold"><i class="bi bi-boxes me-1"></i> SIM Aset BMD</div>
            <small class="text-white-50">{{ config('bmd.instansi') }}</small>
        </div>
        <div class="nav flex-column pb-3">
            <div class="nav-label">Utama</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}"><i class="bi bi-box-seam me-2"></i>Data Barang</a>
            <a class="nav-link {{ request()->routeIs('ruang.*') ? 'active' : '' }}" href="{{ route('ruang.index') }}"><i class="bi bi-door-open me-2"></i>Ruangan & KIR</a>
            <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}" href="{{ route('kendaraan.index') }}"><i class="bi bi-truck me-2"></i>Kendaraan Dinas</a>
            <div class="nav-label">Transaksi</div>
            <a class="nav-link {{ request()->routeIs('mutasi.*') ? 'active' : '' }}" href="{{ route('mutasi.index') }}"><i class="bi bi-arrow-left-right me-2"></i>Mutasi Lokasi</a>
            <a class="nav-link {{ request()->routeIs('inventarisasi.*') ? 'active' : '' }}" href="{{ route('inventarisasi.index') }}"><i class="bi bi-clipboard-check me-2"></i>Cek Fisik / Sensus</a>
            <div class="nav-label">Referensi & Laporan</div>
            <a class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}" href="{{ route('pegawai.index') }}"><i class="bi bi-people me-2"></i>Pegawai</a>
            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}"><i class="bi bi-bar-chart-line me-2"></i>Laporan Rekap</a>
            @if($u->isAdmin())
                <div class="nav-label">Administrasi</div>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-shield-lock me-2"></i>Pengguna Aplikasi</a>
            @endif
        </div>
    </nav>

    <main class="flex-grow-1 p-4" style="min-width:0">
        <div class="d-flex justify-content-end align-items-center mb-3 no-print">
            <span class="text-muted small me-3"><i class="bi bi-person-circle"></i> {{ $u->name }} <span class="badge text-bg-secondary">{{ $u->role }}</span></span>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-right"></i> Keluar</button></form>
        </div>

        @if(session('ok'))<div class="alert alert-success alert-dismissible fade show no-print">{{ session('ok') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
        @if(session('err'))<div class="alert alert-danger alert-dismissible fade show no-print">{{ session('err') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
