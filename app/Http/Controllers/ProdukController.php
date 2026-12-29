<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $kategori = $request->input('kategori');
        $urut = $request->input('urut', 'terbaru');

        $query = Produk::query()
            ->when($cari, function ($q, $cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('nama_produk', 'like', "%{$cari}%")
                        ->orWhere('bahan', 'like', "%{$cari}%");
                });
            })
            ->when($kategori, fn ($q, $k) => $q->where('kategori', $k));

        match ($urut) {
            'stok_terendah' => $query->orderBy('stok'),
            'termurah' => $query->orderBy('harga_per_meter'),
            'termahal' => $query->orderByDesc('harga_per_meter'),
            default => $query->latest(),
        };

        $daftarProduk = $query->paginate(8)->withQueryString();

        return view('admin.produk.index', compact('daftarProduk', 'cari', 'kategori', 'urut'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:ready_stock,custom'],
            'bahan' => ['required', 'string', 'max:100'],
            'harga_per_meter' => ['required', 'numeric', 'min:100000'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_produk.required' => 'Nama furnitur wajib diisi.',
            'harga_per_meter.min' => 'Harga minimal Rp100.000.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'gambar.image' => 'File gambar harus berupa JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:ready_stock,custom'],
            'bahan' => ['required', 'string', 'max:100'],
            'harga_per_meter' => ['required', 'numeric', 'min:100000'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_produk.required' => 'Nama furnitur wajib diisi.',
            'harga_per_meter.min' => 'Harga minimal Rp100.000.',
            'stok.min' => 'Stok tidak boleh negatif.',
        ]);

        if ($request->hasFile('gambar')) {
            // Jangan hapus foto bawaan yang berada di public/images/
            if ($produk->gambar && !str_starts_with($produk->gambar, 'images/')) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Endpoint khusus untuk update stok cepat (dapat diakses oleh Staf & Admin).
     */
    public function updateStok(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'stok' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $produk->update(['stok' => $data['stok']]);

        return back()->with('success', "Stok {$produk->nama_produk} berhasil diperbarui menjadi {$data['stok']} unit.");
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar && !str_starts_with($produk->gambar, 'images/')) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus dari katalog.');
    }
}
