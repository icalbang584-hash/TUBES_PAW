<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Aneka Furniture')</title>
    <link rel="icon" href="{{ asset('images/logo-aneka.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/aneka-admin.css') }}" rel="stylesheet">
</head>
<body class="adm-body">

<div class="adm-backdrop" id="admBackdrop" onclick="toggleSidebar()"></div>

<aside class="adm-sidebar no-print" id="admSidebar">
    <a href="{{ route('admin.dashboard') }}" class="adm-brand">
        <img src="{{ asset('images/logo-aneka.png') }}" alt="Logo">
        <div>
            <strong>Aneka Furniture</strong>
            <small>Panel Admin</small>
        </div>
    </a>

    <ul class="adm-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <div class="menu-label">Operasional</div>
        <li>
            <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i> Kelola Pesanan
            </a>
        </li>
        <li>
            <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Produk &amp; Stok
            </a>
        </li>
        <li>
            <a href="{{ route('admin.finishing.index') }}" class="{{ request()->routeIs('admin.finishing.*') ? 'active' : '' }}">
                <i class="bi bi-palette2"></i> Pilihan Finishing
            </a>
        </li>
        <li>
            <a href="{{ route('admin.ulasan.index') }}" class="{{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                <i class="bi bi-star"></i> Ulasan Pembeli
            </a>
        </li>

        <div class="menu-label">Keuangan &amp; Akun</div>
        <li>
            <a href="{{ route('admin.pengeluaran.index') }}" class="{{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> Pengeluaran
            </a>
        </li>
        <li>
            <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Laporan Keuangan
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Kelola Pengguna
            </a>
        </li>

        <div class="menu-label">Halaman Depan</div>
        <li>
            <a href="{{ route('home') }}">
                <i class="bi bi-shop"></i> Lihat Katalog
            </a>
        </li>
    </ul>

    <div class="adm-logout-wrap">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-bold">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<div class="adm-main">
    <header class="adm-topbar no-print">
        <div class="adm-title-wrap">
            <button type="button" class="adm-burger" onclick="toggleSidebar()" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <h1>@yield('page_title', 'Dashboard')</h1>
        </div>

        <form action="{{ route('admin.pesanan.index') }}" method="GET" class="adm-search">
            <i class="bi bi-search text-muted"></i>
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode, pelanggan...">
        </form>

        <div class="adm-user">
            <div class="adm-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="d-none d-sm-block">
                <div class="adm-user-name">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 20) }}</div>
                <div class="adm-user-role">Admin</div>
            </div>
        </div>
    </header>

    <main class="adm-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm no-print" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm no-print" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('admSidebar').classList.toggle('show');
    document.getElementById('admBackdrop').classList.toggle('show');
}
</script>
@stack('scripts')
</body>
</html>
