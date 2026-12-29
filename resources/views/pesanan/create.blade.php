@extends('layouts.app')
@section('title', 'Formulir Pemesanan & Kustomisasi — Aneka Furniture')

@section('content')
<div class="mb-3">
    <a href="{{ route('pesanan.index') }}" class="text-decoration-none small fw-semibold">&larr; Kembali ke Dashboard Saya</a>
</div>

<div class="row g-4">
    {{-- KIRI: Form Kustomisasi --}}
    <div class="col-lg-7">
        <div class="card bg-white">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Pesan &amp; Kustomisasi Furnitur</h4>
                <p class="text-muted small mb-4">Sesuaikan ukuran, jenis finishing kayu, tambahan laci, dan pengiriman. Harga di samping akan terhitung otomatis secara transparan.</p>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Periksa kembali isian Anda:</div>
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('pesanan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- 1. Produk --}}
                    <div class="mb-3">
                        <label class="form-label" for="produk_id">1. Pilih Referensi Produk</label>
                        <select name="produk_id" id="produk_id" class="form-select" onchange="sinkronProduk()">
                            <option value="" data-tarif="1500000" data-kategori="custom" data-stok="99">-- Custom Bebas (Tarif dasar Rp1.500.000 / meter) --</option>
                            @foreach($daftarProduk as $item)
                                <option value="{{ $item->id }}"
                                    data-tarif="{{ $item->harga_per_meter }}"
                                    data-kategori="{{ $item->kategori }}"
                                    data-stok="{{ $item->stok }}"
                                    {{ ($produkTerpilih && $produkTerpilih->id === $item->id) || old('produk_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_produk }} — Rp{{ number_format($item->harga_per_meter, 0, ',', '.') }}{{ $item->kategori === 'custom' ? '/m' : '/unit' }}
                                    @if($item->kategori === 'ready_stock') (Stok: {{ $item->stok }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. Jenis + Qty/Panjang --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="jenis_pesanan">2. Jenis Pesanan</label>
                            <select name="jenis_pesanan" id="jenis_pesanan" class="form-select" onchange="hitungEstimasi()">
                                <option value="custom" {{ ($produkTerpilih && $produkTerpilih->kategori === 'custom') || old('jenis_pesanan') === 'custom' ? 'selected' : '' }}>Custom Sesuai Ukuran</option>
                                <option value="ready_stock" {{ ($produkTerpilih && $produkTerpilih->kategori === 'ready_stock') || old('jenis_pesanan') === 'ready_stock' ? 'selected' : '' }}>Ready Stock</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3" id="wrapMeter">
                            <label class="form-label" for="panjang_meter">Panjang Ruangan (Meter)</label>
                            <input type="number" step="0.1" min="0.5" max="50" name="panjang_meter" id="panjang_meter" value="{{ old('panjang_meter', 2.0) }}" class="form-control @error('panjang_meter') is-invalid @enderror" oninput="hitungEstimasi()" required>
                            @error('panjang_meter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3 d-none" id="wrapJumlah">
                            <label class="form-label" for="jumlah">Jumlah Unit</label>
                            <input type="number" min="1" max="20" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}" class="form-control @error('jumlah') is-invalid @enderror" oninput="hitungEstimasi()">
                            <div class="form-text" id="infoStok"></div>
                            @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- 3. Pilihan Finishing Kayu (Terhubung ke Data Master Finishing!) --}}
                    <div class="mb-3">
                        <label class="form-label">3. Pilihan Warna &amp; Finishing Kayu</label>
                        <div class="row g-2">
                            @foreach($daftarFinishing as $idx => $f)
                                <div class="col-sm-6">
                                    <label class="border rounded-3 p-2 d-flex align-items-center gap-2 w-100" style="cursor:pointer; background:#faf7ef;">
                                        <input type="radio" name="finishing_id" value="{{ $f->id }}"
                                            class="form-check-input mt-0 finishing-radio"
                                            data-biaya="{{ $f->biaya_tambahan }}"
                                            data-nama="{{ $f->nama_finishing }}"
                                            onchange="hitungEstimasi()"
                                            {{ old('finishing_id') == $f->id || (!old('finishing_id') && $idx === 0) ? 'checked' : '' }}>
                                        <span class="rounded-circle border flex-shrink-0" style="width:24px;height:24px;background:{{ $f->warna_hex }};"></span>
                                        <span class="small lh-sm">
                                            <strong class="d-block">{{ $f->nama_finishing }}</strong>
                                            <span class="text-muted">{{ $f->biaya_tambahan > 0 ? '+Rp' . number_format($f->biaya_tambahan, 0, ',', '.') . '/m·unit' : 'Termasuk (Gratis)' }}</span>
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. Laci Tambahan & Area Pengiriman --}}
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label class="form-label" for="jumlah_laci">4. Tambah Laci Ekstra</label>
                            <input type="number" min="0" max="10" name="jumlah_laci" id="jumlah_laci" value="{{ old('jumlah_laci', 0) }}" class="form-control" oninput="hitungEstimasi()">
                            <div class="form-text">+Rp150.000 per laci tambahan</div>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="form-label" for="area_kirim">5. Metode &amp; Area Pengiriman</label>
                            <select name="area_kirim" id="area_kirim" class="form-select" onchange="hitungEstimasi()">
                                @foreach(\App\Models\Pesanan::TARIF_ONGKIR as $kode => $info)
                                    <option value="{{ $kode }}" data-ongkir="{{ $info['biaya'] }}" {{ old('area_kirim', 'dalam_kota') === $kode ? 'selected' : '' }}>
                                        {{ $info['label'] }} ({{ $info['biaya'] > 0 ? '+Rp' . number_format($info['biaya'], 0, ',', '.') : 'Gratis' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- 5. Dimensi & Foto --}}
                    <div class="mb-3">
                        <label class="form-label" for="dimensi">6. Detail Dimensi (Panjang x Lebar x Tinggi) *</label>
                        <input type="text" id="dimensi" name="dimensi" value="{{ old('dimensi') }}" placeholder="Contoh: Panjang 250cm x Lebar 60cm x Tinggi 85cm" class="form-control @error('dimensi') is-invalid @enderror" required>
                        @error('dimensi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3" id="wrapFoto">
                        <label class="form-label" for="gambar_desain">7. Foto Sudut Ruangan / Sketsa Desain <span id="badgeFoto" class="badge bg-danger ms-1">Wajib untuk Custom</span></label>
                        <input type="file" id="gambar_desain" name="gambar_desain" accept="image/*" class="form-control @error('gambar_desain') is-invalid @enderror">
                        @error('gambar_desain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Format: JPG, PNG, WEBP (Maks. 2MB).</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="catatan">8. Catatan Khusus</label>
                        <textarea id="catatan" name="catatan" rows="2" class="form-control" placeholder="Contoh: Letak kompor tanam sebelah kanan, handle hitam doff...">{{ old('catatan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-amber btn-lg w-100 fw-bold">
                        <i class="bi bi-send-check me-1"></i> Kirim Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- KANAN: Kalkulator Estimasi Real-time --}}
    <div class="col-lg-5">
        <div class="card bg-white position-sticky" style="top: 20px;">
            <div class="card-header bg-warning fw-bold py-3">
                <i class="bi bi-calculator me-1"></i> Rincian Estimasi Harga Real-Time
            </div>
            <div class="card-body p-4">
                <table class="table table-sm mb-3">
                    <tr>
                        <td class="text-muted">Harga Produk Dasar</td>
                        <td class="text-end fw-semibold" id="tampilDasar">Rp3.000.000</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ukuran / Jumlah</td>
                        <td class="text-end small fw-semibold" id="tampilQty">2.0 meter</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Upgrade Finishing</td>
                        <td class="text-end fw-semibold" id="tampilFinishing">Rp0</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Laci Tambahan (<span id="tampilJmlLaci">0</span>x)</td>
                        <td class="text-end fw-semibold" id="tampilLaci">Rp0</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ongkos Kirim</td>
                        <td class="text-end fw-semibold" id="tampilOngkir">Rp150.000</td>
                    </tr>
                    <tr class="table-light">
                        <td class="fw-bold fs-6">Total Estimasi</td>
                        <td class="text-end fw-bold fs-5" style="color: var(--a-coral);" id="tampilTotal">Rp3.150.000</td>
                    </tr>
                </table>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-2 rounded-3 text-center" style="background:#fff8e8; border:1px solid #f3dfae;">
                            <small class="text-muted d-block">DP 50% (Awal)</small>
                            <strong id="tampilDp" style="color: var(--a-wood);">Rp1.575.000</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-3 text-center" style="background:#f8fafc; border:1px solid #e2e8f0;">
                            <small class="text-muted d-block">Pelunasan 50%</small>
                            <strong id="tampilPelunasan">Rp1.575.000</strong>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info small mb-0" id="infoAlur">
                    Untuk pesanan <strong>Custom</strong>, Pemilik akan meninjau foto ruangan &amp; ukuran Anda sebelum mengunci harga final dan menerbitkan tagihan DP 50%.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const HARGA_LACI = 150000;

function formatRupiah(angka) {
    return 'Rp' + Math.round(angka).toLocaleString('id-ID');
}

function sinkronProduk() {
    const sel = document.getElementById('produk_id');
    const opt = sel.options[sel.selectedIndex];
    const kategori = opt.getAttribute('data-kategori') || 'custom';
    document.getElementById('jenis_pesanan').value = kategori;
    hitungEstimasi();
}

function hitungEstimasi() {
    const selProduk = document.getElementById('produk_id');
    const optProduk = selProduk.options[selProduk.selectedIndex];
    const tarif = parseFloat(optProduk.getAttribute('data-tarif')) || 1500000;
    const stok = parseInt(optProduk.getAttribute('data-stok') || '0', 10);
    const jenis = document.getElementById('jenis_pesanan').value;
    const isReady = jenis === 'ready_stock' && selProduk.value !== '';

    // Toggle input Panjang vs Jumlah Unit
    document.getElementById('wrapMeter').classList.toggle('d-none', isReady);
    document.getElementById('wrapJumlah').classList.toggle('d-none', !isReady);
    document.getElementById('badgeFoto').innerText = isReady ? 'Opsional' : 'Wajib untuk Custom';
    document.getElementById('badgeFoto').className = isReady ? 'badge bg-secondary ms-1' : 'badge bg-danger ms-1';
    document.getElementById('infoStok').innerText = isReady ? 'Stok tersedia: ' + stok + ' unit' : '';

    const meter = Math.max(0.5, parseFloat(document.getElementById('panjang_meter').value) || 1);
    const jumlah = Math.max(1, parseInt(document.getElementById('jumlah').value || '1', 10));
    const faktor = isReady ? jumlah : meter;

    const finishingDipilih = document.querySelector('.finishing-radio:checked');
    const biayaFinishSatuan = finishingDipilih ? parseFloat(finishingDipilih.getAttribute('data-biaya')) : 0;

    const jmlLaci = Math.max(0, parseInt(document.getElementById('jumlah_laci').value || '0', 10));
    const selOngkir = document.getElementById('area_kirim');
    const ongkir = parseFloat(selOngkir.options[selOngkir.selectedIndex].getAttribute('data-ongkir')) || 0;

    const dasar = tarif * faktor;
    const finishing = biayaFinishSatuan * faktor;
    const laci = jmlLaci * HARGA_LACI;
    const total = dasar + finishing + laci + ongkir;
    const dp = Math.round(total / 2);

    document.getElementById('tampilDasar').innerText = formatRupiah(dasar);
    document.getElementById('tampilQty').innerText = isReady ? jumlah + ' unit' : meter + ' meter';
    document.getElementById('tampilFinishing').innerText = formatRupiah(finishing);
    document.getElementById('tampilJmlLaci').innerText = jmlLaci;
    document.getElementById('tampilLaci').innerText = formatRupiah(laci);
    document.getElementById('tampilOngkir').innerText = formatRupiah(ongkir);
    document.getElementById('tampilTotal').innerText = formatRupiah(total);
    document.getElementById('tampilDp').innerText = formatRupiah(dp);
    document.getElementById('tampilPelunasan').innerText = formatRupiah(total - dp);

    document.getElementById('infoAlur').innerHTML = isReady
        ? 'Pesanan <strong>Ready Stock</strong> langsung mengunci stok &amp; menerbitkan tagihan DP 50% agar bisa langsung dibayar.'
        : 'Untuk pesanan <strong>Custom</strong>, Pemilik akan meninjau foto ruangan &amp; ukuran Anda sebelum mengunci harga final dan menerbitkan tagihan DP 50%.';
}

document.addEventListener('DOMContentLoaded', hitungEstimasi);
</script>
@endpush
