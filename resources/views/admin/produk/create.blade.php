@extends('layouts.admin')
@section('title', 'Tambah Produk — Aneka Furniture')
@section('page_title', 'Tambah Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="adm-panel p-4">
            <h5 class="fw-bold mb-3">Tambah Produk Baru ke Katalog</h5>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Furnitur</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
                    @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="custom" {{ old('kategori') === 'custom' ? 'selected' : '' }}>Custom (Per Meter)</option>
                            <option value="ready_stock" {{ old('kategori') === 'ready_stock' ? 'selected' : '' }}>Ready Stock</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Bahan Utama</label>
                        <input type="text" name="bahan" value="{{ old('bahan', 'Kayu Jati Belanda / Palet') }}" class="form-control @error('bahan') is-invalid @enderror" required>
                        @error('bahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Per Meter / Unit (Rp)</label>
                        <input type="number" name="harga_per_meter" value="{{ old('harga_per_meter', 1500000) }}" class="form-control @error('harga_per_meter') is-invalid @enderror" required>
                        @error('harga_per_meter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok / Kapasitas Slot</label>
                        <input type="number" name="stok" value="{{ old('stok', 10) }}" class="form-control @error('stok') is-invalid @enderror" required>
                        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Produk (Opsional, Maks. 2MB)</label>
                    <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="btn-adm">Simpan Produk</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
