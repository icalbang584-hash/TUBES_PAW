@extends('layouts.app')
@section('title', 'Invoice ' . ($pesanan->kode_pesanan ?? '#' . $pesanan->id) . ' — Aneka Furniture')

@section('content')
<div class="d-flex justify-content-between mb-3 no-print">
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    <button onclick="window.print()" class="btn btn-kayu btn-sm"><i class="bi bi-printer me-1"></i> Cetak / Simpan PDF</button>
</div>

<div class="card bg-white p-4">
    <div class="d-flex justify-content-between border-bottom pb-3 mb-3 flex-wrap gap-2">
        <div>
            <img src="{{ asset('images/logo-aneka.png') }}" alt="Aneka Furniture" style="height:56px;" class="mb-1 d-block">
            <small class="text-muted">Spesialis Furnitur Kayu Jati Belanda (Palet) &amp; Custom Interior</small>
        </div>
        <div class="text-end">
            <h5 class="fw-bold mb-0">INVOICE {{ $pesanan->kode_pesanan ?? '#INV-' . str_pad($pesanan->id, 4, '0', STR_PAD_LEFT) }}</h5>
            <small class="text-muted">Tanggal: {{ $pesanan->created_at->format('d/m/Y') }}</small>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <div class="small text-muted">Ditagihkan Kepada:</div>
            <div class="fw-bold">{{ $pesanan->user->name }}</div>
            <div>{{ $pesanan->user->no_hp }}</div>
            <div class="small">{{ $pesanan->user->alamat }}</div>
        </div>
        <div class="col-6 text-end">
            <div class="small text-muted">Status Pesanan:</div>
            <span class="badge bg-dark fs-6">{{ strtoupper($pesanan->labelStatus()) }}</span>
            @if($pesanan->tanggal_kirim)
                <div class="small text-muted mt-1">Estimasi Kirim: {{ \Carbon\Carbon::parse($pesanan->tanggal_kirim)->format('d M Y') }}</div>
            @endif
        </div>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Deskripsi Item &amp; Kustomisasi</th>
                <th>Dimensi / Qty</th>
                <th class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $pesanan->produk->nama_produk ?? 'Custom Furnitur Kayu Jati Belanda' }}</strong><br>
                    <small class="text-muted">Finishing: {{ $pesanan->finishing->nama_finishing ?? 'Natural Clear' }}</small>
                    @if($pesanan->jumlah_laci > 0)
                        <br><small class="text-muted">Tambahan: +{{ $pesanan->jumlah_laci }} laci ekstra</small>
                    @endif
                    @if($pesanan->catatan)
                        <br><small class="text-muted">Catatan: {{ $pesanan->catatan }}</small>
                    @endif
                </td>
                <td>
                    {{ $pesanan->dimensi }}<br>
                    <small class="text-muted">{{ $pesanan->jenis_pesanan === 'custom' ? $pesanan->panjang_meter . ' meter' : $pesanan->jumlah . ' unit' }}</small>
                </td>
                <td class="text-end">Rp{{ number_format($pesanan->total_harga - $pesanan->biaya_kustomisasi - $pesanan->ongkos_kirim, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="2">Biaya Kustomisasi (Finishing &amp; Laci Tambahan)</td>
                <td class="text-end">Rp{{ number_format($pesanan->biaya_kustomisasi, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="2">Ongkos Kirim ({{ $pesanan->labelAreaKirim() }})</td>
                <td class="text-end">Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light fw-bold">
                <td colspan="2" class="text-end">TOTAL TAGIHAN</td>
                <td class="text-end fs-6">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h6 class="fw-bold mt-3">Riwayat Pembayaran Bertahap (50% DP &amp; 50% Pelunasan)</h6>
    <table class="table table-sm table-bordered">
        <thead>
            <tr>
                <th>Tahap Pembayaran</th>
                <th>Metode</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan->pembayaran as $bayar)
                <tr>
                    <td>{{ $bayar->jenis_pembayaran === 'dp_50' ? 'Uang Muka (DP 50%)' : 'Pelunasan (50%)' }}</td>
                    <td>{{ strtoupper($bayar->metode_pembayaran) }}</td>
                    <td>{{ $bayar->tanggal_bayar ? \Carbon\Carbon::parse($bayar->tanggal_bayar)->format('d/m/Y') : '-' }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $bayar->status)) }}</td>
                    <td class="text-end">Rp{{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Menunggu penetapan harga final.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
