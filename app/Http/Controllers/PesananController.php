<?php

namespace App\Http\Controllers;

use App\Models\Finishing;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $cari = $request->input('cari');
        $urut = $request->input('urut', 'terbaru');
        $userId = Auth::id();

        $semuaPesananUser = Pesanan::where('user_id', $userId);
        $ringkasan = [
            'total' => (clone $semuaPesananUser)->count(),
            'menunggu' => (clone $semuaPesananUser)->whereIn('status', ['menunggu_harga', 'menunggu_dp'])->count(),
            'produksi' => (clone $semuaPesananUser)->whereIn('status', ['proses_produksi', 'finishing', 'siap_kirim'])->count(),
            'selesai' => (clone $semuaPesananUser)->where('status', 'selesai')->count(),
            'total_belanja' => (clone $semuaPesananUser)->where('status', '!=', 'dibatalkan')->sum('total_harga'),
        ];

        $query = Pesanan::with(['produk', 'finishing', 'pembayaran', 'ulasan'])
            ->where('user_id', $userId)
            ->when($status, fn ($q, $s) => $q->where('status', $s))
            ->when($cari, function ($q, $c) {
                $q->where(function ($sub) use ($c) {
                    $sub->where('kode_pesanan', 'like', "%{$c}%")
                        ->orWhere('dimensi', 'like', "%{$c}%")
                        ->orWhereHas('produk', fn ($p) => $p->where('nama_produk', 'like', "%{$c}%"));
                });
            });

        match ($urut) {
            'terlama' => $query->oldest(),
            'termahal' => $query->orderByDesc('total_harga'),
            'termurah' => $query->orderBy('total_harga'),
            default => $query->latest(),
        };

        $daftarPesanan = $query->paginate(5)->withQueryString();

        return view('pesanan.index', compact('daftarPesanan', 'status', 'cari', 'urut', 'ringkasan'));
    }

    public function create(Request $request)
    {
        $daftarProduk = Produk::orderBy('nama_produk')->get();
        $daftarFinishing = Finishing::where('aktif', true)->orderBy('biaya_tambahan')->get();
        $produkTerpilih = $request->filled('produk_id')
            ? Produk::find($request->input('produk_id'))
            : null;

        return view('pesanan.create', compact('daftarProduk', 'daftarFinishing', 'produkTerpilih'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => ['nullable', 'exists:produk,id'],
            'finishing_id' => ['nullable', 'exists:finishing,id'],
            'jenis_pesanan' => ['required', 'in:ready_stock,custom'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:20'],
            'panjang_meter' => ['required', 'numeric', 'min:0.5', 'max:50'],
            'jumlah_laci' => ['nullable', 'integer', 'min:0', 'max:10'],
            'dimensi' => ['required', 'string', 'max:150'],
            'area_kirim' => ['required', 'in:ambil_sendiri,dalam_kota,luar_kota'],
            'gambar_desain' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'dimensi.required' => 'Detail dimensi ruangan wajib diisi agar ukuran sesuai.',
            'panjang_meter.min' => 'Panjang minimal adalah 0.5 meter.',
            'panjang_meter.max' => 'Panjang maksimal adalah 50 meter.',
            'gambar_desain.image' => 'File desain harus berupa gambar (JPG, PNG, atau WEBP).',
            'gambar_desain.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        if ($data['jenis_pesanan'] === 'custom' && !$request->hasFile('gambar_desain')) {
            return back()->withErrors([
                'gambar_desain' => 'Pesanan custom wajib mengunggah foto sudut ruangan atau sketsa desain.',
            ])->withInput();
        }

        $produk = !empty($data['produk_id']) ? Produk::find($data['produk_id']) : null;
        $finishing = !empty($data['finishing_id']) ? Finishing::find($data['finishing_id']) : null;
        $jumlah = (int) ($data['jumlah'] ?? 1);
        $jumlahLaci = (int) ($data['jumlah_laci'] ?? 0);
        $panjangMeter = (float) $data['panjang_meter'];
        $ongkosKirim = Pesanan::TARIF_ONGKIR[$data['area_kirim']]['biaya'] ?? 0;

        if ($data['jenis_pesanan'] === 'ready_stock') {
            if (!$produk) {
                return back()->withErrors([
                    'produk_id' => 'Untuk pesanan Ready Stock, silakan pilih produk dari katalog.',
                ])->withInput();
            }
            if ($produk->stok < $jumlah) {
                return back()->withErrors([
                    'jumlah' => "Maaf, stok {$produk->nama_produk} hanya tersisa {$produk->stok} unit.",
                ])->withInput();
            }
        }

        $pathDesain = null;
        if ($request->hasFile('gambar_desain')) {
            $pathDesain = $request->file('gambar_desain')->store('desain', 'public');
        }

        $tarifDasar = $produk ? (int) $produk->harga_per_meter : 1500000;
        $biayaFinishingSatuan = $finishing ? (int) $finishing->biaya_tambahan : 0;
        $biayaLaci = $jumlahLaci * Pesanan::HARGA_PER_LACI;

        if ($data['jenis_pesanan'] === 'ready_stock' && $produk) {
            $subtotalProduk = $tarifDasar * $jumlah;
            $biayaFinishing = $biayaFinishingSatuan * $jumlah;
            $statusAwal = 'menunggu_dp';
        } else {
            $jumlah = 1;
            $subtotalProduk = (int) round($tarifDasar * $panjangMeter);
            $biayaFinishing = (int) round($biayaFinishingSatuan * $panjangMeter);
            $statusAwal = 'menunggu_harga';
        }

        $biayaKustomisasi = $biayaFinishing + $biayaLaci;
        $totalHarga = $subtotalProduk + $biayaKustomisasi + $ongkosKirim;

        DB::transaction(function () use (
            $data, $produk, $finishing, $jumlah, $panjangMeter, $jumlahLaci,
            $pathDesain, $biayaKustomisasi, $ongkosKirim, $totalHarga, $statusAwal
        ) {
            $pesanan = Pesanan::create([
                'kode_pesanan' => Pesanan::buatKode(),
                'user_id' => Auth::id(),
                'produk_id' => $produk?->id,
                'finishing_id' => $finishing?->id,
                'jenis_pesanan' => $data['jenis_pesanan'],
                'jumlah' => $jumlah,
                'panjang_meter' => $panjangMeter,
                'jumlah_laci' => $jumlahLaci,
                'dimensi' => $data['dimensi'],
                'gambar_desain' => $pathDesain,
                'catatan' => $data['catatan'] ?? null,
                'area_kirim' => $data['area_kirim'],
                'biaya_kustomisasi' => $biayaKustomisasi,
                'ongkos_kirim' => $ongkosKirim,
                'total_harga' => $totalHarga,
                'status' => $statusAwal,
            ]);

            if ($data['jenis_pesanan'] === 'ready_stock' && $produk) {
                $produk->decrement('stok', $jumlah);

                $separuh = (int) round($totalHarga / 2);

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
                    'jumlah_bayar' => $totalHarga - $separuh,
                    'metode_pembayaran' => 'midtrans',
                    'status' => 'belum_bayar',
                ]);
            }
        });

        return redirect()->route('pesanan.index')
            ->with('success', $statusAwal === 'menunggu_dp'
                ? 'Pesanan berhasil dibuat! Silakan klik Bayar DP 50% melalui Midtrans.'
                : 'Pesanan Custom berhasil dikirim! Admin akan meninjau desain Anda dan mengunci harga final.'
            );
    }

    public function batal(Pesanan $pesanan)
    {
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($pesanan->status, ['menunggu_harga', 'menunggu_dp'], true)) {
            return back()->with('error', 'Pesanan yang sudah masuk tahap produksi tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($pesanan) {
            if ($pesanan->jenis_pesanan === 'ready_stock' && $pesanan->produk) {
                $pesanan->produk->increment('stok', $pesanan->jumlah);
            }

            $pesanan->update(['status' => 'dibatalkan']);
        });

        return back()->with('success', 'Pesanan ' . ($pesanan->kode_pesanan ?? '#' . $pesanan->id) . ' telah dibatalkan.');
    }

    public function invoice(Pesanan $pesanan)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $pesanan->user_id !== $user->id) {
            abort(403);
        }

        $pesanan->load(['user', 'produk', 'finishing', 'pembayaran']);

        return view('pesanan.invoice', compact('pesanan'));
    }
}
