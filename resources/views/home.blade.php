@extends('layouts.app')
@section('title', 'Katalog — Aneka Furniture')

@section('content')

{{-- Banner utama --}}
<section class="hero">
    <div class="inner">
        <span class="kicker">Kayu Jati Belanda</span>
        <h1>Furnitur kayu berkualitas, dibuat sesuai ruangan Anda</h1>
        <p>Pilih dari katalog atau pesan custom sesuai ukuran. Bayar ringan: <strong>DP 50%</strong> di awal, sisanya setelah barang jadi.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="#katalog" class="btn btn-amber"><i class="bi bi-grid"></i> Lihat Katalog</a>
            @if(!auth()->check() || auth()->user()->role === 'pelanggan')
                <a href="{{ auth()->check() ? route('pesanan.create') : route('login') }}" class="btn btn-ghost"><i class="bi bi-rulers"></i> Pesan Custom</a>
            @endif
        </div>
    </div>
    <div class="collage d-none d-md-grid">
        <img src="{{ asset('images/produk/lemari-besar.jpg') }}" alt="Lemari kayu jati Belanda">
        <img src="{{ asset('images/produk/meja-makan.jpg') }}" alt="Meja makan kayu">
        <img src="{{ asset('images/produk/tempat-tidur.jpg') }}" alt="Tempat tidur kayu">
    </div>
</section>

{{-- Cara pesan --}}
<section id="cara-pesan">
    <div class="steps">
        <div class="step">
            <div class="no">1</div>
            <div><h6>Pilih Produk</h6><p>Lihat katalog, atau pilih "Pesan Custom" untuk desain sendiri.</p></div>
        </div>
        <div class="step">
            <div class="no">2</div>
            <div><h6>Isi Ukuran</h6><p>Masukkan ukuran ruangan dan unggah foto sudut ruangan.</p></div>
        </div>
        <div class="step">
            <div class="no">3</div>
            <div><h6>Bayar DP 50%</h6><p>Setelah harga final disepakati, bayar DP agar produksi dimulai.</p></div>
        </div>
        <div class="step">
            <div class="no">4</div>
            <div><h6>Terima &amp; Lunasi</h6><p>Pantau progres di "Pesanan Saya", lunasi sisanya saat barang jadi.</p></div>
        </div>
    </div>
</section>

{{-- Katalog --}}
<section id="katalog">
    <div class="row g-4">

        {{-- Sidebar --}}
        <aside class="col-lg-3 order-2 order-lg-1">
            <div class="side-box">
                <div class="head">Kategori</div>
                <div class="body">
                    @php $q = array_filter(['cari' => $cari, 'harga_min' => $hargaMin, 'harga_maks' => $hargaMaks, 'urut' => $urut !== 'terbaru' ? $urut : null]); @endphp
                    <a class="filter-link {{ !$kategori ? 'active' : '' }}" href="{{ route('home', $q) }}#katalog">Semua Produk <small>{{ $jumlah['semua'] }}</small></a>
                    <a class="filter-link {{ $kategori === 'custom' ? 'active' : '' }}" href="{{ route('home', $q + ['kategori' => 'custom']) }}#katalog">Custom (per meter) <small>{{ $jumlah['custom'] }}</small></a>
                    <a class="filter-link {{ $kategori === 'ready_stock' ? 'active' : '' }}" href="{{ route('home', $q + ['kategori' => 'ready_stock']) }}#katalog">Ready Stock <small>{{ $jumlah['ready_stock'] }}</small></a>
                </div>
            </div>

            <div class="side-box">
                <div class="head">Rentang Harga</div>
                <div class="body">
                    <form action="{{ route('home') }}#katalog" method="GET">
                        @if($cari)<input type="hidden" name="cari" value="{{ $cari }}">@endif
                        @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
                        @if($urut !== 'terbaru')<input type="hidden" name="urut" value="{{ $urut }}">@endif
                        <div class="d-flex gap-2 mb-2">
                            <input type="number" name="harga_min" value="{{ $hargaMin }}" class="form-control form-control-sm" placeholder="Rp min" min="0" step="50000">
                            <input type="number" name="harga_maks" value="{{ $hargaMaks }}" class="form-control form-control-sm" placeholder="Rp maks" min="0" step="50000">
                        </div>
                        <button type="submit" class="btn btn-kayu btn-sm w-100">Terapkan</button>
                    </form>
                </div>
            </div>

            <div class="side-box">
                <div class="head">Cara Pembayaran</div>
                <div class="body">
                    <div class="pay-line"><b>50%</b><span>DP di awal, sebelum produksi dimulai</span></div>
                    <div class="pay-line"><b>50%</b><span>Pelunasan setelah furnitur selesai dikerjakan</span></div>
                </div>
            </div>
        </aside>

        {{-- Daftar produk --}}
        <div class="col-lg-9 order-1 order-lg-2">
            {{-- Pilihan kategori cepat (khusus layar kecil) --}}
            <div class="d-flex gap-2 mb-3 d-lg-none" style="overflow-x:auto;">
                <a class="btn btn-sm {{ !$kategori ? 'btn-amber' : 'btn-outline-dark' }}" href="{{ route('home', $q) }}#katalog">Semua</a>
                <a class="btn btn-sm {{ $kategori === 'custom' ? 'btn-amber' : 'btn-outline-dark' }}" href="{{ route('home', $q + ['kategori' => 'custom']) }}#katalog">Custom</a>
                <a class="btn btn-sm {{ $kategori === 'ready_stock' ? 'btn-amber' : 'btn-outline-dark' }}" href="{{ route('home', $q + ['kategori' => 'ready_stock']) }}#katalog">Ready Stock</a>
            </div>

            <div class="toolbar">
                <div>
                    @if($cari)
                        Hasil untuk <strong>"{{ $cari }}"</strong> &middot;
                    @endif
                    <strong>{{ $daftarProduk->total() }}</strong> produk ditemukan
                    @if($cari || $kategori || $hargaMin || $hargaMaks)
                        &middot; <a href="{{ route('home') }}#katalog">Hapus semua filter</a>
                    @endif
                </div>
                <form action="{{ route('home') }}#katalog" method="GET" class="d-flex align-items-center gap-2">
                    @foreach(['cari' => $cari, 'kategori' => $kategori, 'harga_min' => $hargaMin, 'harga_maks' => $hargaMaks] as $k => $v)
                        @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <label for="urut" class="mb-0 text-muted">Urutkan:</label>
                    <select name="urut" id="urut" onchange="this.form.submit()">
                        <option value="terbaru" {{ $urut === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ $urut === 'termurah' ? 'selected' : '' }}>Harga termurah</option>
                        <option value="termahal" {{ $urut === 'termahal' ? 'selected' : '' }}>Harga termahal</option>
                        <option value="nama" {{ $urut === 'nama' ? 'selected' : '' }}>Nama A-Z</option>
                    </select>
                </form>
            </div>

            <div class="row g-4">
                @forelse($daftarProduk as $produk)
                    <div class="col-sm-6 col-xl-4">
                        @include('partials.produk-card', ['produk' => $produk])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-white border rounded-3">
                            <i class="bi bi-search fs-1 text-muted"></i>
                            <h5 class="mt-2">Produk tidak ditemukan</h5>
                            <p class="text-muted mb-3">Coba kata kunci lain, atau hapus filter yang sedang dipakai.</p>
                            <a href="{{ route('home') }}#katalog" class="btn btn-kayu">Tampilkan semua produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $daftarProduk->fragment('katalog')->links() }}
            </div>
        </div>
    </div>
</section>

{{-- Ulasan Pelanggan --}}
@if(isset($ulasanTerbaru) && $ulasanTerbaru->isNotEmpty())
<section class="mt-5">
    <h4 class="fw-bold mb-3">Ulasan Pelanggan</h4>
    <div class="row g-3">
        @foreach($ulasanTerbaru as $u)
            <div class="col-md-4">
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
                    <p class="small text-muted mb-2">{{ $u->komentar }}</p>
                    @if($u->foto)
                        <a href="{{ asset('storage/' . $u->foto) }}" target="_blank" class="d-inline-block mb-2">
                            <img src="{{ asset('storage/' . $u->foto) }}" alt="Foto ulasan" class="rounded-3 border" style="width: 84px; height: 84px; object-fit: cover;">
                        </a>
                    @endif
                    <div><small class="fw-semibold text-kayu">{{ $u->produk->nama_produk ?? 'Pesanan Custom' }}</small></div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
