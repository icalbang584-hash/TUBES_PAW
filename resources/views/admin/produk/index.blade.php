@extends('layouts.admin')
@section('title', 'Katalog & Stok — Aneka Furniture')
@section('page_title', 'Katalog & Stok')

@section('content')
<div class="adm-panel mb-4">
    <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form action="{{ route('admin.produk.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm" style="width:200px" placeholder="Cari produk atau bahan...">
            <select name="kategori" class="form-select form-select-sm" style="width:140px" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <option value="custom" {{ $kategori === 'custom' ? 'selected' : '' }}>Custom</option>
                <option value="ready_stock" {{ $kategori === 'ready_stock' ? 'selected' : '' }}>Ready Stock</option>
            </select>
            <select name="urut" class="form-select form-select-sm" style="width:160px" onchange="this.form.submit()">
                <option value="terbaru" {{ $urut === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                <option value="stok_terendah" {{ $urut === 'stok_terendah' ? 'selected' : '' }}>Stok Paling Sedikit</option>
                <option value="termurah" {{ $urut === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                <option value="termahal" {{ $urut === 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-dark">Cari</button>
        </form>

        <a href="{{ route('admin.produk.create') }}" class="btn-adm"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    </div>
</div>

<div class="adm-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th style="width: 170px;">Stok / Slot</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarProduk as $produk)
                    <tr>
                        <td>
                            @if($produk->gambar)
                                <img src="{{ $produk->gambar_url }}" width="60" height="48" style="object-fit: cover;" class="rounded">
                            @else
                                <span class="badge bg-secondary">No Foto</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $produk->nama_produk }}</div>
                            <small class="text-muted">{{ $produk->bahan }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $produk->kategori === 'custom' ? 'bg-danger' : 'bg-success' }}">
                                {{ $produk->kategori === 'custom' ? 'Custom / Meter' : 'Ready Stock' }}
                            </span>
                        </td>
                        <td class="fw-semibold">Rp{{ number_format($produk->harga_per_meter, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('admin.produk.updateStok', $produk) }}" method="POST" class="d-flex gap-1 align-items-center">
                                @csrf @method('PATCH')
                                <input type="number" name="stok" value="{{ $produk->stok }}" min="0" class="form-control form-control-sm {{ $produk->stok <= 3 ? 'border-danger text-danger fw-bold' : '' }}" style="width:72px">
                                <button type="submit" class="btn btn-outline-success btn-sm" title="Simpan Stok"><i class="bi bi-check-lg"></i></button>
                            </form>
                            @if($produk->stok <= 3)
                                <small class="text-danger fw-semibold">Stok menipis!</small>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                            <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Produk tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarProduk->links() }}</div>
@endsection
