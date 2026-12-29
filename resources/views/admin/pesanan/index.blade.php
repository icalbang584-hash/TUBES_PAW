@extends('layouts.admin')
@section('title', 'Kelola Pesanan — Aneka Furniture')
@section('page_title', 'Kelola Pesanan')

@section('content')
<div class="adm-panel mb-4">
    <div class="p-3">
        <form action="{{ route('admin.pesanan.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari Pesanan</label>
                <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Kode AF-, nama pelanggan, dimensi...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Status Produksi</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Pesanan::TAHAPAN as $st => $info)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $info['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Urutkan</label>
                <select name="urut" class="form-select form-select-sm">
                    <option value="terbaru" {{ $urut === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terlama" {{ $urut === 'terlama' ? 'selected' : '' }}>Terlama</option>
                    <option value="termahal" {{ $urut === 'termahal' ? 'selected' : '' }}>Nilai Tertinggi</option>
                    <option value="termurah" {{ $urut === 'termurah' ? 'selected' : '' }}>Nilai Terendah</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-adm w-100 justify-content-center">Terapkan</button>
            </div>
        </form>
    </div>
</div>

@forelse($daftarPesanan as $pesanan)
    <div class="adm-panel mb-3">
        <div class="adm-panel-head flex-wrap">
            <div>
                <span class="fw-bold">{{ $pesanan->kode_pesanan ?? 'Pesanan #' . $pesanan->id }}</span>
                <span class="badge bg-light text-dark border ms-1">{{ $pesanan->jenis_pesanan === 'custom' ? 'CUSTOM' : 'READY STOCK' }}</span>
                <span class="mx-2 text-muted">&middot;</span>
                <strong>{{ $pesanan->user->name }}</strong>
                <small class="text-muted">({{ $pesanan->user->no_hp }})</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="small fw-bold"><span class="status-dot dot-{{ $pesanan->warnaDot() }}"></span>{{ $pesanan->labelStatus() }}</span>
                <a href="{{ route('pesanan.invoice', $pesanan) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer"></i> Invoice</a>
            </div>
        </div>
        <div class="p-3">
            <div class="row g-3">
                {{-- Kolom 1: Detail Produk & Kustomisasi --}}
                <div class="col-lg-4">
                    <div class="fw-bold">{{ $pesanan->produk->nama_produk ?? 'Custom Furnitur Kayu Palet' }}</div>
                    <div class="small mt-1"><strong>Dimensi:</strong> {{ $pesanan->dimensi }}</div>
                    <div class="small">
                        <strong>Qty / Ukuran:</strong>
                        {{ $pesanan->jenis_pesanan === 'custom' ? $pesanan->panjang_meter . ' meter' : $pesanan->jumlah . ' unit' }}
                    </div>
                    <div class="small"><strong>Finishing:</strong> {{ $pesanan->finishing->nama_finishing ?? 'Natural Clear' }}</div>
                    @if($pesanan->jumlah_laci > 0)
                        <div class="small"><strong>Laci Tambahan:</strong> +{{ $pesanan->jumlah_laci }} laci</div>
                    @endif
                    <div class="small"><strong>Pengiriman:</strong> {{ $pesanan->labelAreaKirim() }} (Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }})</div>
                    <div class="small text-muted mt-1"><strong>Catatan:</strong> {{ $pesanan->catatan ?? '-' }}</div>
                    @if($pesanan->gambar_desain)
                        <a href="{{ asset('storage/' . $pesanan->gambar_desain) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="bi bi-image"></i> Lihat Foto Ruangan/Desain
                        </a>
                    @endif
                </div>

                {{-- Kolom 2: Penetapan Harga & Verifikasi Pembayaran --}}
                <div class="col-lg-5">
                    @if($pesanan->status === 'menunggu_harga')
                        <form action="{{ route('admin.pesanan.tetapkanHarga', $pesanan) }}" method="POST" class="border rounded-3 p-3" style="background: #fdf2dc; border-color: #f0dfb5 !important;">
                            @csrf @method('PATCH')
                            <label class="small fw-bold mb-1">Tetapkan Harga Final Custom (Rp):</label>
                            <input type="number" name="total_harga" value="{{ $pesanan->total_harga }}" min="100000" class="form-control form-control-sm mb-2" required>
                            <label class="small fw-semibold mb-1">Target Tanggal Kirim:</label>
                            <input type="date" name="tanggal_kirim" class="form-control form-control-sm mb-2">
                            <button type="submit" class="btn-adm w-100 justify-content-center">Kunci Harga &amp; Terbitkan DP 50%</button>
                        </form>
                    @else
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Total Kesepakatan</span>
                            <strong class="fs-6" style="color: var(--af-terracotta);">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
                        </div>
                        @foreach($pesanan->pembayaran as $bayar)
                            <div class="border rounded-3 p-2 mb-2 small bg-light">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                                    <div>
                                        <strong>{{ $bayar->labelJenis() }}</strong>:
                                        Rp{{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}
                                        @if($bayar->midtrans_order_id)
                                            <br><small class="text-muted">Midtrans: {{ $bayar->midtrans_order_id }}</small>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-1 align-items-center">
                                        @if($bayar->status === 'lunas')
                                            <span class="badge" style="background: var(--af-sage-soft); color: var(--af-sage);">LUNAS</span>
                                        @else
                                            @if($bayar->midtrans_order_id)
                                                <a href="{{ route('midtrans.cekStatus', $bayar) }}" class="btn btn-outline-secondary btn-sm">Cek</a>
                                            @endif
                                            <form action="{{ route('admin.pembayaran.verifikasi', $bayar) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm">Lunas</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- Kolom 3: Update Status Produksi --}}
                <div class="col-lg-3">
                    <form action="{{ route('admin.pesanan.ubahStatus', $pesanan) }}" method="POST" class="border rounded-3 p-2">
                        @csrf @method('PATCH')
                        <label class="small fw-bold mb-1">Update Status Produksi:</label>
                        <select name="status" class="form-select form-select-sm mb-2">
                            @foreach(\App\Models\Pesanan::TAHAPAN as $st => $info)
                                <option value="{{ $st }}" {{ $pesanan->status === $st ? 'selected' : '' }}>{{ $info['label'] }}</option>
                            @endforeach
                        </select>
                        <label class="small mb-1">Jadwal Pengiriman:</label>
                        <input type="date" name="tanggal_kirim" value="{{ $pesanan->tanggal_kirim }}" class="form-control form-control-sm mb-2">
                        <button type="submit" class="btn-adm w-100 justify-content-center">Simpan Progres</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="adm-panel p-5 text-center text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        Tidak ada pesanan yang cocok dengan filter.
    </div>
@endforelse

<div class="mt-3">{{ $daftarPesanan->links() }}</div>
@endsection
