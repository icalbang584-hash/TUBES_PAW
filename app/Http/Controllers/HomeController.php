<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $kategori = $request->input('kategori');
        $hargaMin = $request->input('harga_min');
        $hargaMaks = $request->input('harga_maks');
        $urut = $request->input('urut', 'terbaru');

        $query = Produk::query()
            ->when($cari, function ($q, $cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nama_produk', 'like', "%{$cari}%")
                        ->orWhere('bahan', 'like', "%{$cari}%");
                });
            })
            ->when($kategori, fn ($q, $kategori) => $q->where('kategori', $kategori))
            ->when($hargaMin, fn ($q, $v) => $q->where('harga_per_meter', '>=', (int) $v))
            ->when($hargaMaks, fn ($q, $v) => $q->where('harga_per_meter', '<=', (int) $v));

        match ($urut) {
            'termurah' => $query->orderBy('harga_per_meter'),
            'termahal' => $query->orderByDesc('harga_per_meter'),
            'nama' => $query->orderBy('nama_produk'),
            default => $query->latest(),
        };

        $daftarProduk = $query->paginate(9)->withQueryString();

        $jumlah = [
            'semua' => Produk::count(),
            'custom' => Produk::where('kategori', 'custom')->count(),
            'ready_stock' => Produk::where('kategori', 'ready_stock')->count(),
        ];

        $ulasanTerbaru = Ulasan::with(['user', 'produk'])->latest()->take(6)->get();

        return view('home', compact(
            'daftarProduk', 'cari', 'kategori', 'hargaMin', 'hargaMaks', 'urut', 'jumlah', 'ulasanTerbaru'
        ));
    }

    public function show(Produk $produk)
    {
        $produk->load(['ulasan.user']);
        $rataRating = $produk->ulasan->avg('rating');
        $produkLain = Produk::where('id', '!=', $produk->id)->inRandomOrder()->take(4)->get();

        return view('home_show', compact('produk', 'produkLain', 'rataRating'));
    }
}
