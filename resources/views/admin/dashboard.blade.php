@extends('layouts.admin')
@section('title', 'Dashboard — Aneka Furniture')
@section('page_title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="fw-bold">Halo, {{ auth()->user()->name }}</div>
        <small class="text-muted">Ringkasan pesanan, kas masuk, pengeluaran, dan laba bersih Aneka Furniture.</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.laporan.csv') }}" class="btn btn-outline-success btn-sm fw-bold">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel (CSV)
        </a>
        <a href="{{ route('admin.laporan.pdf') }}" target="_blank" class="btn btn-outline-dark btn-sm fw-bold">
            <i class="bi bi-printer me-1"></i> Export PDF
        </a>
        <a href="{{ route('admin.pengeluaran.index') }}" class="btn-adm">
            <i class="bi bi-plus-lg"></i> Catat Pengeluaran
        </a>
    </div>
</div>

{{-- Peringatan singkat --}}
@if($butuhPenawaran > 0 || $stokMenipis->isNotEmpty())
    <div class="row g-2 mb-4">
        @if($butuhPenawaran > 0)
            <div class="col-md-6">
                <a href="{{ route('admin.pesanan.index', ['status' => 'menunggu_harga']) }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: #fdf2dc; color: #8c621c; border: 1px solid #f0dfb5;">
                        <small class="fw-bold"><i class="bi bi-tag me-1"></i> {{ $butuhPenawaran }} pesanan custom menunggu penetapan harga</small>
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </a>
            </div>
        @endif
        @if($stokMenipis->isNotEmpty())
            <div class="col-md-6">
                <a href="{{ route('admin.produk.index', ['urut' => 'stok_terendah']) }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: var(--af-terra-soft); color: var(--af-terracotta); border: 1px solid #eccbc0;">
                        <small class="fw-bold"><i class="bi bi-exclamation-circle me-1"></i> {{ $stokMenipis->count() }} produk stok menipis (&le; 3 unit)</small>
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </a>
            </div>
        @endif
    </div>
@endif

{{-- 4 KPI Card Keuangan & Operasional --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div>
            <h2>Rp{{ number_format($pendapatanMasuk, 0, ',', '.') }}</h2>
            <span>Uang Masuk (Lunas)</span>
        </div>
        <i class="bi bi-cash-coin kpi-icon"></i>
    </div>
    <div class="kpi-card">
        <div>
            <h2>Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
            <span>Total Pengeluaran</span>
        </div>
        <i class="bi bi-wallet2 kpi-icon"></i>
    </div>
    <div class="kpi-card highlight">
        <div>
            <h2>Rp{{ number_format($labaBersih, 0, ',', '.') }}</h2>
            <span>Laba Bersih</span>
        </div>
        <i class="bi bi-graph-up-arrow kpi-icon"></i>
    </div>
    <div class="kpi-card">
        <div>
            <h2>{{ $totalPesanan }}</h2>
            <span>Total Pesanan Aktif</span>
        </div>
        <i class="bi bi-bag-check kpi-icon"></i>
    </div>
</div>

{{-- Grid 2 Kolom --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="adm-panel">
            <div class="adm-panel-head">
                <h5>Pesanan Terbaru</h5>
                <a href="{{ route('admin.pesanan.index') }}" class="btn-adm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode &amp; Produk</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesananTerbaru as $pesanan)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $pesanan->produk->nama_produk ?? 'Custom Bebas' }}</div>
                                    <small class="text-muted">{{ $pesanan->kode_pesanan ?? '#' . $pesanan->id }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $pesanan->user->name ?? '-' }}</div>
                                    <small class="text-muted">{{ $pesanan->created_at->format('d M Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</div>
                                    @if($pesanan->sudahLunasSemua())
                                        <small style="color: var(--af-sage);" class="fw-semibold">Lunas 100%</small>
                                    @elseif($pesanan->pembayaranDp() && $pesanan->pembayaranDp()->status === 'lunas')
                                        <small style="color: #9c6b1c;" class="fw-semibold">DP 50% Lunas</small>
                                    @else
                                        <small style="color: var(--af-terracotta);" class="fw-semibold">Belum DP</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="small fw-semibold">
                                        <span class="status-dot dot-{{ $pesanan->warnaDot() }}"></span>
                                        {{ $pesanan->labelStatus() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="adm-panel mb-4">
            <div class="adm-panel-head">
                <h5>Ringkasan Singkat</h5>
                <a href="{{ route('admin.laporan.index') }}" class="small fw-bold text-decoration-none">Laporan &rarr;</a>
            </div>
            <div class="p-3 small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Pelanggan Terdaftar</span>
                    <strong>{{ $totalPelanggan }} orang</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Sisa Piutang (Belum Lunas)</span>
                    <strong style="color: var(--af-terracotta);">Rp{{ number_format($piutangTertunda, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Pesanan Sedang Dikerjakan</span>
                    <strong>{{ $produksiAktif }} pesanan</strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Total Ulasan Pembeli</span>
                    <strong>{{ $totalUlasan }} ulasan</strong>
                </div>
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-head">
                <h5>Pelanggan Terbaru</h5>
            </div>
            <div>
                @forelse($pelangganTerbaru as $cust)
                    <div class="cust-item">
                        <div class="cust-info">
                            <div class="cust-avatar">{{ strtoupper(substr($cust->name, 0, 1)) }}</div>
                            <div>
                                <div class="fw-bold small">{{ $cust->name }}</div>
                                <small class="text-muted">{{ $cust->pesanan_count }} pesanan</small>
                            </div>
                        </div>
                        <a href="{{ route('admin.pesanan.index', ['cari' => $cust->name]) }}" class="small text-decoration-none fw-semibold">Lihat</a>
                    </div>
                @empty
                    <div class="p-3 text-center text-muted small">Belum ada pelanggan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
