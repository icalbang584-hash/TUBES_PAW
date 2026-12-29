<?php

namespace App\Http\Controllers;

use App\Models\Finishing;
use Illuminate\Http\Request;

class FinishingController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $daftarFinishing = Finishing::when($cari, fn ($q, $c) => $q->where('nama_finishing', 'like', "%{$c}%"))
            ->orderBy('biaya_tambahan')
            ->get();

        return view('admin.finishing.index', compact('daftarFinishing', 'cari'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_finishing' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:200'],
            'biaya_tambahan' => ['required', 'numeric', 'min:0'],
            'warna_hex' => ['required', 'string', 'max:20'],
        ], [
            'nama_finishing.required' => 'Nama finishing wajib diisi.',
            'biaya_tambahan.min' => 'Biaya tambahan tidak boleh negatif.',
        ]);

        $data['aktif'] = $request->boolean('aktif', true);

        Finishing::create($data);

        return back()->with('success', 'Pilihan finishing baru berhasil ditambahkan.');
    }

    public function update(Request $request, Finishing $finishing)
    {
        $data = $request->validate([
            'nama_finishing' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:200'],
            'biaya_tambahan' => ['required', 'numeric', 'min:0'],
            'warna_hex' => ['required', 'string', 'max:20'],
        ]);

        $data['aktif'] = $request->boolean('aktif');

        $finishing->update($data);

        return back()->with('success', 'Data finishing berhasil diperbarui.');
    }

    public function destroy(Finishing $finishing)
    {
        $finishing->delete();

        return back()->with('success', 'Data finishing berhasil dihapus.');
    }
}
