<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Aneka Furniture</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-aneka.png') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            background: #fff;
            margin: 24px;
        }
        h2, h3, p { margin: 0 0 6px; }
        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 18px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
            font-size: 11.5px;
        }
        th { background: #f2f2f2; }
        .right { text-align: right; }
        .summary td { border: 1px solid #000; padding: 5px 8px; }
        .ttd {
            margin-top: 32px;
            width: 220px;
            margin-left: auto;
            text-align: center;
        }
        .no-print {
            margin-bottom: 16px;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
    <a href="{{ route('admin.laporan.index', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}" style="margin-left: 10px;">Kembali</a>
</div>

<div class="header">
    <h2>LAPORAN PENJUALAN DAN KEUANGAN</h2>
    <h3>Aneka Furniture</h3>
    <p>Periode: {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
</div>

<h3>Ringkasan</h3>
<table class="summary" style="width: 60%;">
    <tr>
        <td>Jumlah Transaksi Aktif</td>
        <td class="right">{{ $totalTransaksi }}</td>
    </tr>
    <tr>
        <td>Total Omzet</td>
        <td class="right">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Uang Masuk (Lunas)</td>
        <td class="right">Rp{{ number_format($totalKasMasuk, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Sisa Piutang</td>
        <td class="right">Rp{{ number_format($totalPiutang, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Total Pengeluaran</td>
        <td class="right">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td><strong>Laba Bersih</strong></td>
        <td class="right"><strong>Rp{{ number_format($labaBersih, 0, ',', '.') }}</strong></td>
    </tr>
</table>

<h3>Daftar Penjualan</h3>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Produk</th>
            <th>Status</th>
            <th class="right">Total</th>
            <th class="right">Masuk</th>
            <th class="right">Piutang</th>
        </tr>
    </thead>
    <tbody>
        @forelse($daftarPesanan as $p)
            <tr>
                <td>{{ $p->kode_pesanan ?? '#' . $p->id }}</td>
                <td>{{ $p->created_at->format('d/m/Y') }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td>{{ $p->produk->nama_produk ?? 'Custom Bebas' }}</td>
                <td>{{ $p->labelStatus() }}</td>
                <td class="right">Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td class="right">Rp{{ number_format($p->totalSudahDibayar(), 0, ',', '.') }}</td>
                <td class="right">Rp{{ number_format($p->sisaTagihan(), 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align: center;">Tidak ada data penjualan.</td></tr>
        @endforelse
    </tbody>
</table>

<h3>Daftar Pengeluaran</h3>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Keterangan</th>
            <th class="right">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($daftarPengeluaran as $out)
            <tr>
                <td>{{ $out->tanggal->format('d/m/Y') }}</td>
                <td>{{ $out->kategori }}</td>
                <td>{{ $out->keterangan }}</td>
                <td class="right">Rp{{ number_format($out->jumlah, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" style="text-align: center;">Tidak ada data pengeluaran.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="ttd">
    <p>Jakarta, {{ now()->format('d/m/Y') }}</p>
    <p style="margin-top: 56px;"><strong>{{ auth()->user()->name }}</strong><br>Pemilik Aneka Furniture</p>
</div>

</body>
</html>
