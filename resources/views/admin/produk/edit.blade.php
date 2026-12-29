@extends('layouts.admin')
@section('title', 'Edit Produk — Aneka Furniture')
@section('page_title', 'Edit Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="adm-panel p-4">
            <h5 class="fw-bold mb-3">Edit Produk: {{ $produk->nama_produk }}</h5>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Furnitur</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
                    @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="custom" {{ old('kategori', $produk->kategori) === 'custom' ? 'selected' : '' }}>Custom (Per Meter)</option>
                            <option value="ready_stock" {{ old('kategori', $produk->kategori) === 'ready_stock' ? 'selected' : '' }}>Ready Stock</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Bahan Utama</label>
                        <input type="text" name="bahan" value="{{ old('bahan', $produk->bahan) }}" class="form-control @error('bahan') is-invalid @enderror" required>
                        @error('bahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Per Meter / Unit (Rp)</label>
                        <input type="number" name="harga_per_meter" value="{{ old('harga_per_meter', $produk->harga_per_meter) }}" class="form-control @error('harga_per_meter') is-invalid @enderror" required>
                        @error('harga_per_meter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok / Kapasitas Slot</label>
                        <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" class="form-control @error('stok') is-invalid @enderror" required>
                        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti Foto Produk (Kosongkan jika tetap)</label>
                    <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>
                <button type="submit" class="btn-adm">Update Produk</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
