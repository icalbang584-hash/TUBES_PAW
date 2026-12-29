<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aneka Furniture — Kayu Jati Belanda & Custom')</title>
    <link rel="icon" href="{{ asset('images/logo-aneka.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/aneka.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

{{-- Header utama: bersih tanpa strip berlebihan di atasnya --}}
<header class="site-header py-3 no-print">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-6 col-lg-3">
                <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo-aneka.png') }}" alt="Aneka Furniture"></a>
            </div>

            <div class="col-12 col-lg-5 order-3 order-lg-2">
                <form action="{{ route('home') }}" method="GET" class="search-box">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari lemari, meja, tempat tidur, kitchen set...">
                    <button type="submit"><i class="bi bi-search me-1"></i> Cari</button>
                </form>
            </div>

            <div class="col-6 col-lg-4 order-2 order-lg-3 d-flex justify-content-end align-items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-masuk btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-daftar btn-sm d-none d-sm-inline-block">Daftar</a>
                @else
                    <div class="dropdown">
                        <a class="head-action dropdown-toggle" href="#" data-bs-toggle="dropdown" style="text-decoration:none">
                            <i class="bi bi-person-circle"></i>
                            <span class="d-none d-sm-block text-start">
                                {{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}
                                <small>{{ auth()->user()->labelRole() }}</small>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Panel Admin</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('pesanan.index') }}"><i class="bi bi-bag-check me-2"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('ulasan.index') }}"><i class="bi bi-star me-2"></i>Ulasan Saya</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</header>

{{-- Navigasi dengan jarak nyaman & warna hangat --}}
<nav class="navbar navbar-expand-lg main-nav no-print py-0">
    <div class="container">
        <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#katalog">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#cara-pesan">Cara Pesan</a>
                </li>

                @auth
                    @if(auth()->user()->isPelanggan())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pesanan.index') ? 'active' : '' }}" href="{{ route('pesanan.index') }}">Pesanan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}" href="{{ route('ulasan.index') }}">Ulasan</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                        </li>
                    @endif
                @endauth

                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
            </ul>

            @if((!auth()->check() || auth()->user()->isPelanggan()) && !request()->routeIs('pesanan.create'))
                <a class="nav-link hot"
                   href="{{ auth()->check() ? route('pesanan.create') : route('login') }}">
                    <i class="bi bi-rulers me-1"></i> Pesan Custom
                </a>
            @endif
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

{{-- Footer sederhana, bersih & sewajarnya --}}
<footer class="site-footer no-print" id="kontak">
    <div class="container pt-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-5">
                <img src="{{ asset('images/logo-aneka.png') }}" alt="Aneka Furniture" style="height:42px;" class="mb-2 d-block">
                <p class="small text-muted mb-0">
                    Menyediakan furnitur kayu jati Belanda siap pakai dan pesanan custom sesuai kebutuhan ruangan Anda.
                </p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-2">Lokasi Toko</h6>
                <p class="small text-muted mb-0">
                    <i class="bi bi-geo-alt me-1"></i>
                    Jl. Laksamana Malahayati No.18, RT.18/RW.3, Pd. Bambu, Kec. Duren Sawit, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13430
                </p>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold mb-2">Hubungi &amp; Ikuti Kami</h6>
                <div class="mb-2">
                    <a href="https://www.instagram.com/anekashop91/" target="_blank" rel="noopener" class="d-inline-flex align-items-center gap-2 small">
                        <i class="bi bi-instagram fs-5"></i> @anekashop91
                    </a>
                </div>
                <div class="small text-muted">
                    Ada keluhan? Chat WA:<br>
                    <a href="https://wa.me/6285286272354" target="_blank" rel="noopener" class="d-inline-flex align-items-center gap-1 small mt-1">
                        <i class="bi bi-whatsapp fs-5"></i> 085286272354
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="copy">
        <div class="container text-center">&copy; {{ date('Y') }} Aneka Furniture.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
