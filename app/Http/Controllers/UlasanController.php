<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UlasanController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $pesananSelesai = Pesanan::with(['produk', 'ulasan'])
            ->where('user_id', $userId)
            ->where('status', 'selesai')
            ->latest()
            ->get();

        $ulasanSaya = Ulasan::with(['produk', 'pesanan'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('ulasan.index', compact('pesananSelesai', 'ulasanSaya'));
    }

    public function store(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($pesanan->status !== 'selesai') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah pesanan selesai.');
        }

        if ($pesanan->ulasan) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:5', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang 1 sampai 5.',
            'komentar.required' => 'Tuliskan ulasan singkat mengenai furnitur yang Anda terima.',
            'komentar.min' => 'Ulasan minimal 5 karakter.',
            'foto.image' => 'Foto ulasan harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto.max' => 'Ukuran foto ulasan maksimal 2MB.',
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto')) {
            $pathFoto = $request->file('foto')->store('ulasan', 'public');
        }

        Ulasan::create([
            'user_id' => Auth::id(),
            'pesanan_id' => $pesanan->id,
            'produk_id' => $pesanan->produk_id,
            'rating' => $data['rating'],
            'komentar' => trim($data['komentar']),
            'foto' => $pathFoto,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }

    public function adminIndex()
    {
        $daftarUlasan = Ulasan::with(['user', 'produk', 'pesanan'])->latest()->paginate(10);

        return view('admin.ulasan.index', compact('daftarUlasan'));
    }

    public function destroy(Ulasan $ulasan)
    {
        if ($ulasan->foto) {
            Storage::disk('public')->delete($ulasan->foto);
        }

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
