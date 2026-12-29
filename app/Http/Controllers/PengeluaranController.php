<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->input('kategori');
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        $query = Pengeluaran::query()
            ->when($kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->when($dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($sampai, fn ($q, $s) => $q->whereDate('tanggal', '<=', $s));

        $totalPengeluaran = (clone $query)->sum('jumlah');
        $daftarPengeluaran = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.pengeluaran.index', compact('daftarPengeluaran', 'totalPengeluaran', 'kategori', 'dari', 'sampai'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:80'],
            'keterangan' => ['required', 'string', 'max:200'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
        ], [
            'tanggal.required' => 'Tanggal pengeluaran wajib diisi.',
            'keterangan.required' => 'Keterangan pengeluaran wajib diisi.',
            'jumlah.min' => 'Nominal pengeluaran minimal Rp1.000.',
        ]);

        Pengeluaran::create($data);

        return back()->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:80'],
            'keterangan' => ['required', 'string', 'max:200'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
        ]);

        $pengeluaran->update($data);

        return back()->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
