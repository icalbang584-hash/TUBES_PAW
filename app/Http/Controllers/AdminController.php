<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalPesanan = Pesanan::where('status', '!=', 'dibatalkan')->count();
        $pendapatanMasuk = Pembayaran::where('status', 'lunas')->sum('jumlah_bayar');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $labaBersih = $pendapatanMasuk - $totalPengeluaran;
        $piutangTertunda = Pembayaran::where('status', '!=', 'lunas')
            ->whereHas('pesanan', fn ($q) => $q->where('status', '!=', 'dibatalkan'))
            ->sum('jumlah_bayar');
        $butuhPenawaran = Pesanan::where('status', 'menunggu_harga')->count();
        $produksiAktif = Pesanan::whereIn('status', ['proses_produksi', 'finishing', 'siap_kirim'])->count();
        $stokMenipis = Produk::where('kategori', 'ready_stock')->where('stok', '<=', 3)->orderBy('stok')->get();
        $totalUlasan = Ulasan::count();

        $pesananTerbaru = Pesanan::with(['user', 'produk', 'finishing', 'pembayaran'])
            ->latest()
            ->take(6)
            ->get();

        $pelangganTerbaru = User::where('role', 'pelanggan')
            ->withCount('pesanan')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalPesanan',
            'pendapatanMasuk',
            'totalPengeluaran',
            'labaBersih',
            'piutangTertunda',
            'butuhPenawaran',
            'produksiAktif',
            'stokMenipis',
            'totalUlasan',
            'pesananTerbaru',
            'pelangganTerbaru'
        ));
    }

    public function pesanan(Request $request)
    {
        $cari = $request->input('cari');
        $status = $request->input('status');
        $urut = $request->input('urut', 'terbaru');

        $query = Pesanan::with(['user', 'produk', 'finishing', 'pembayaran'])
            ->when($cari, function ($q, $cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('kode_pesanan', 'like', "%{$cari}%")
                        ->orWhere('dimensi', 'like', "%{$cari}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"));
                });
            })
            ->when($status, fn ($q, $st) => $q->where('status', $st));

        match ($urut) {
            'terlama' => $query->oldest(),
            'termahal' => $query->orderByDesc('total_harga'),
            'termurah' => $query->orderBy('total_harga'),
            default => $query->latest(),
        };

        $daftarPesanan = $query->paginate(8)->withQueryString();

        return view('admin.pesanan.index', compact('daftarPesanan', 'cari', 'status', 'urut'));
    }

    public function tetapkanHarga(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'total_harga' => ['required', 'numeric', 'min:100000'],
            'tanggal_kirim' => ['nullable', 'date'],
        ], [
            'total_harga.required' => 'Harga final wajib diisi.',
            'total_harga.min' => 'Harga final minimal Rp100.000.',
        ]);

        $total = (int) $data['total_harga'];
        $separuh = (int) round($total / 2);

        $pesanan->update([
            'total_harga' => $total,
            'tanggal_kirim' => $data['tanggal_kirim'],
            'status' => 'menunggu_dp',
        ]);

        if ($pesanan->pembayaran()->count() === 0) {
            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'jenis_pembayaran' => 'dp_50',
                'jumlah_bayar' => $separuh,
                'metode_pembayaran' => 'midtrans',
                'status' => 'belum_bayar',
            ]);

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'jenis_pembayaran' => 'pelunasan_50',
                'jumlah_bayar' => $total - $separuh,
                'metode_pembayaran' => 'midtrans',
                'status' => 'belum_bayar',
            ]);
        }

        return back()->with('success', 'Harga final ditetapkan! Tagihan DP 50% & Pelunasan 50% sudah siap dibayar via Midtrans.');
    }

    public function verifikasiPembayaran(Pembayaran $pembayaran)
    {
        $pembayaran->update([
            'status' => 'lunas',
            'tanggal_bayar' => $pembayaran->tanggal_bayar ?? now(),
            'catatan_admin' => null,
        ]);

        $pesanan = $pembayaran->pesanan;
        if ($pembayaran->jenis_pembayaran === 'dp_50' && $pesanan->status === 'menunggu_dp') {
            $pesanan->update(['status' => 'proses_produksi']);
        }

        return back()->with('success', 'Pembayaran (' . $pembayaran->labelJenis() . ') ditandai LUNAS.');
    }

    public function tolakPembayaran(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:300'],
        ], [
            'catatan_admin.required' => 'Tuliskan alasan penolakan.',
        ]);

        $pembayaran->update([
            'status' => 'ditolak',
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return back()->with('success', 'Pembayaran ditolak dan catatan telah dikirim ke pelanggan.');
    }

    public function ubahStatusPesanan(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', 'in:menunggu_harga,menunggu_dp,proses_produksi,finishing,siap_kirim,selesai,dibatalkan'],
            'tanggal_kirim' => ['nullable', 'date'],
        ]);

        if ($data['status'] === 'selesai' && !$pesanan->sudahLunasSemua()) {
            return back()->with('error', 'Pesanan tidak dapat diselesaikan sebelum DP 50% dan Pelunasan 50% berstatus LUNAS.');
        }

        DB::transaction(function () use ($pesanan, $data) {
            $statusLama = $pesanan->status;

            if ($data['status'] === 'dibatalkan' && $statusLama !== 'dibatalkan' && $pesanan->jenis_pesanan === 'ready_stock' && $pesanan->produk) {
                $pesanan->produk->increment('stok', $pesanan->jumlah);
            }

            $pesanan->update([
                'status' => $data['status'],
                'tanggal_kirim' => $data['tanggal_kirim'] ?? $pesanan->tanggal_kirim,
            ]);
        });

        return back()->with('success', 'Progres produksi pesanan berhasil diperbarui.');
    }

    private function ambilDataLaporan(Request $request): array
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());
        $status = $request->input('status');

        $daftarPesanan = Pesanan::with(['user', 'produk', 'finishing', 'pembayaran'])
            ->whereDate('created_at', '>=', $dari)
            ->whereDate('created_at', '<=', $sampai)
            ->when($status, fn ($q, $st) => $q->where('status', $st))
            ->latest()
            ->get();

        $daftarPengeluaran = Pengeluaran::whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderByDesc('tanggal')
            ->get();

        $pesananAktif = $daftarPesanan->where('status', '!=', 'dibatalkan');
        $totalOmzet = (int) $pesananAktif->sum('total_harga');
        $totalKasMasuk = (int) $pesananAktif->sum(fn ($p) => $p->totalSudahDibayar());
        $totalPiutang = max(0, $totalOmzet - $totalKasMasuk);
        $totalPengeluaran = (int) $daftarPengeluaran->sum('jumlah');
        $labaBersih = $totalKasMasuk - $totalPengeluaran;
        $totalTransaksi = $pesananAktif->count();

        return compact(
            'dari',
            'sampai',
            'status',
            'daftarPesanan',
            'daftarPengeluaran',
            'totalOmzet',
            'totalKasMasuk',
            'totalPiutang',
            'totalPengeluaran',
            'labaBersih',
            'totalTransaksi'
        );
    }

    public function laporan(Request $request)
    {
        return view('admin.laporan.index', $this->ambilDataLaporan($request));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->ambilDataLaporan($request);
        $namaFile = 'laporan-keuangan-' . $data['dari'] . '-sd-' . $data['sampai'] . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, ['LAPORAN PENJUALAN DAN KEUANGAN - ANEKA FURNITURE']);
            fputcsv($out, ['Periode', $data['dari'] . ' s/d ' . $data['sampai']]);
            fputcsv($out, ['Jumlah Transaksi Aktif', $data['totalTransaksi']]);
            fputcsv($out, ['Total Omzet (Rp)', $data['totalOmzet']]);
            fputcsv($out, ['Uang Masuk / Lunas (Rp)', $data['totalKasMasuk']]);
            fputcsv($out, ['Sisa Piutang (Rp)', $data['totalPiutang']]);
            fputcsv($out, ['Total Pengeluaran (Rp)', $data['totalPengeluaran']]);
            fputcsv($out, ['Laba Bersih (Rp)', $data['labaBersih']]);
            fputcsv($out, []);

            fputcsv($out, ['DATA PENJUALAN']);
            fputcsv($out, [
                'Kode',
                'Tanggal',
                'Pelanggan',
                'Produk',
                'Status',
                'Total Harga (Rp)',
                'Sudah Masuk (Rp)',
                'Piutang (Rp)',
            ]);

            foreach ($data['daftarPesanan'] as $p) {
                fputcsv($out, [
                    $p->kode_pesanan ?? '#' . $p->id,
                    $p->created_at->format('Y-m-d'),
                    $p->user->name ?? '-',
                    $p->produk->nama_produk ?? 'Custom Bebas',
                    $p->labelStatus(),
                    $p->total_harga,
                    $p->totalSudahDibayar(),
                    $p->sisaTagihan(),
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['DATA PENGELUARAN']);
            fputcsv($out, ['Tanggal', 'Kategori', 'Keterangan', 'Jumlah (Rp)']);

            foreach ($data['daftarPengeluaran'] as $outRow) {
                fputcsv($out, [
                    $outRow->tanggal->format('Y-m-d'),
                    $outRow->kategori,
                    $outRow->keterangan,
                    $outRow->jumlah,
                ]);
            }

            fclose($out);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        return view('admin.laporan.pdf', $this->ambilDataLaporan($request));
    }
}
