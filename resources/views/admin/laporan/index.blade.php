@extends('layouts.admin')
@section('title', 'Laporan Keuangan — Aneka Furniture')
@section('page_title', 'Laporan Keuangan')

@section('content')
<div class="adm-panel mb-4">
    <div class="p-3">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold mb-1">Status Pesanan</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Pesanan::TAHAPAN as $key => $info)
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-adm w-100 justify-content-center">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

{{-- Ringkasan Pemasukan, Pengeluaran, Laba Bersih --}}
<div class="kpi-grid">
    <div class="kpi-card">
        <div>
            <h2>Rp{{ number_format($totalKasMasuk, 0, ',', '.') }}</h2>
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
            <h2 style="color: var(--af-terracotta);">Rp{{ number_format($totalPiutang, 0, ',', '.') }}</h2>
            <span>Sisa Piutang</span>
        </div>
        <i class="bi bi-hourglass-split kpi-icon"></i>
    </div>
</div>

<div class="adm-panel mb-4">
    <div class="adm-panel-head flex-wrap">
        <div>
            <h5>Data Penjualan ({{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }})</h5>
            <small class="text-muted">Total omzet: Rp{{ number_format($totalOmzet, 0, ',', '.') }} ({{ $totalTransaksi }} transaksi aktif)</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.csv', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}" class="btn btn-outline-success btn-sm fw-bold">
                Export Excel (CSV)
            </a>
            <a href="{{ route('admin.laporan.pdf', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}" target="_blank" class="btn btn-outline-dark btn-sm fw-bold">
                Export PDF
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Masuk</th>
                    <th class="text-end">Piutang</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPesanan as $p)
                    <tr>
                        <td class="small fw-bold">{{ $p->kode_pesanan ?? '#' . $p->id }}</td>
                        <td class="small">{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="small">{{ $p->user->name ?? '-' }}</td>
                        <td class="small">{{ $p->produk->nama_produk ?? 'Custom Bebas' }}</td>
                        <td class="small">{{ $p->labelStatus() }}</td>
                        <td class="text-end small fw-semibold">Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td class="text-end small" style="color: var(--af-sage);">Rp{{ number_format($p->totalSudahDibayar(), 0, ',', '.') }}</td>
                        <td class="text-end small" style="color: var(--af-terracotta);">Rp{{ number_format($p->sisaTagihan(), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <h5>Data Pengeluaran</h5>
        <a href="{{ route('admin.pengeluaran.index') }}" class="small fw-bold text-decoration-none">Kelola Pengeluaran &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPengeluaran as $out)
                    <tr>
                        <td class="small">{{ $out->tanggal->format('d/m/Y') }}</td>
                        <td class="small fw-semibold">{{ $out->kategori }}</td>
                        <td class="small">{{ $out->keterangan }}</td>
                        <td class="text-end small fw-bold">Rp{{ number_format($out->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada pengeluaran pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
