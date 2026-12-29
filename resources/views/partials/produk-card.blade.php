@php $isCustom = $produk->kategori === 'custom'; @endphp
<div class="pcard">
    <a href="{{ route('produk.show', $produk) }}" class="pic">
        @if($produk->gambar_url)
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" loading="lazy">
        @else
            <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                <i class="bi bi-image fs-1"></i>
                <small>Foto belum tersedia</small>
            </div>
        @endif
        <span class="tag {{ $isCustom ? 'custom' : 'ready' }}">{{ $isCustom ? 'Custom' : 'Ready Stock' }}</span>
    </a>
    <div class="info">
        <h3><a href="{{ route('produk.show', $produk) }}">{{ $produk->nama_produk }}</a></h3>
        <div class="material"><i class="bi bi-tree"></i> {{ \Illuminate\Support\Str::before($produk->bahan, ' +') }}</div>
        <div class="price">
            Rp{{ number_format($produk->harga_per_meter, 0, ',', '.') }}
            <small>{{ $isCustom ? '/ meter' : '/ unit' }}</small>
        </div>
        <div class="actions">
            <a href="{{ route('produk.show', $produk) }}" class="btn-detail">Lihat Detail</a>
            @if(!auth()->check() || auth()->user()->role === 'pelanggan')
                <a href="{{ auth()->check() ? route('pesanan.create', ['produk_id' => $produk->id]) : route('login') }}" class="btn-pesan">Pesan</a>
            @endif
        </div>
    </div>
</div>
