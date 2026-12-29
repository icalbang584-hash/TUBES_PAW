@extends('layouts.app')
@section('title', $produk->nama_produk . ' — Aneka Furniture')

@section('content')
@php $isCustom = $produk->kategori === 'custom'; @endphp

<div class="crumb mb-3" style="color: var(--a-muted)">
    <a href="{{ route('home') }}" style="color: var(--a-muted)">Beranda</a> &rsaquo;
    <a href="{{ route('home') }}#katalog" style="color: var(--a-muted)">Katalog</a> &rsaquo;
    <span class="text-dark">{{ $produk->nama_produk }}</span>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="detail-pic">
            @if($produk->gambar_url)
                <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
            @else
                <div class="d-flex flex-column align-items-center justify-content-center text-muted py-5" style="min-height: 380px;">
                    <i class="bi bi-image display-3"></i>
                    <p class="mt-2">Foto belum tersedia</p>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <span class="tag {{ $isCustom ? 'custom' : 'ready' }} d-inline-block text-white mb-2" style="font-size:11.5px; font-weight:800; padding:4px 11px; border-radius:4px; text-transform:uppercase;">
            {{ $isCustom ? 'Custom — dihitung per meter' : 'Ready Stock' }}
        </span>
        <h1 class="fw-bold fs-3 mb-2">{{ $produk->nama_produk }}</h1>

        <div class="price mb-3" style="font-size: 28px;">
            Rp{{ number_format($produk->harga_per_meter, 0, ',', '.') }}
            <small style="font-size: 15px;">{{ $isCustom ? '/ meter' : '/ unit' }}</small>
        </div>

        @if($produk->deskripsi)
            <p class="mb-3">{{ $produk->deskripsi }}</p>
        @endif

        <table class="spec mb-3">
            <tr><td>Bahan</td><td>{{ $produk->bahan }}</td></tr>
            <tr><td>Jenis</td><td>{{ $isCustom ? 'Custom, menyesuaikan ukuran ruangan' : 'Ready stock, siap diproses' }}</td></tr>
            @if(!$isCustom)
                <tr><td>Stok</td><td>{{ $produk->stok }} unit</td></tr>
            @endif
        </table>

        <div class="pay-flow">
            <div><b>DP 50%</b>Dibayar di awal agar produksi dimulai</div>
            <div><b>Produksi</b>Anda bisa pantau progresnya online</div>
            <div><b>Lunas 50%</b>Dibayar setelah furnitur selesai</div>
        </div>

        @auth
            @if(auth()->user()->role === 'pelanggan')
                <a href="{{ route('pesanan.create', ['produk_id' => $produk->id]) }}" class="btn btn-amber btn-lg w-100">
                    <i class="bi bi-cart-plus me-1"></i> Pesan Produk Ini
                </a>
            @else
                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-amber btn-lg w-100">Edit Produk (Admin)</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-amber btn-lg w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Memesan</a>
            <div class="text-center small text-muted mt-2">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></div>
        @endauth
    </div>
</div>

@if($produk->ulasan->isNotEmpty())
    <h4 class="fw-bold mt-5 mb-3">
        Ulasan Pembeli ({{ $produk->ulasan->count() }})
        @if($rataRating)
            <span class="fs-6 fw-semibold ms-2 star-gold"><i class="bi bi-star-fill"></i> {{ number_format($rataRating, 1) }}/5</span>
        @endif
    </h4>
    <div class="row g-3">
        @foreach($produk->ulasan as $u)
            <div class="col-md-6">
                <div class="review-card">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="small">{{ $u->user->name ?? 'Pelanggan' }}</strong>
                        <small class="text-muted">{{ $u->created_at->format('d M Y') }}</small>
                    </div>
                    <div class="star-gold small mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $u->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                    <p class="small text-muted mb-0">{{ $u->komentar }}</p>
                    @if($u->foto)
                        <a href="{{ asset('storage/' . $u->foto) }}" target="_blank" class="d-inline-block mt-2">
                            <img src="{{ asset('storage/' . $u->foto) }}" alt="Foto ulasan" class="rounded-3 border" style="width: 90px; height: 90px; object-fit: cover;">
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

@if($produkLain->isNotEmpty())
    <h4 class="fw-bold mt-5 mb-3">Produk Lainnya</h4>
    <div class="row g-4">
        @foreach($produkLain as $produk)
            <div class="col-6 col-lg-3">
                @include('partials.produk-card', ['produk' => $produk])
            </div>
        @endforeach
    </div>
@endif
@endsection
