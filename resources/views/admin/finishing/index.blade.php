@extends('layouts.admin')
@section('title', 'Pilihan Finishing — Aneka Furniture')
@section('page_title', 'Pilihan Finishing')

@section('content')
<div class="row g-4">
    {{-- Form Tambah Finishing --}}
    <div class="col-lg-4">
        <div class="adm-panel">
            <div class="adm-panel-head"><h5>Tambah Finishing Baru</h5></div>
            <div class="p-3">
                @if($errors->any())
                    <div class="alert alert-danger small py-2">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('admin.finishing.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nama Finishing</label>
                        <input type="text" name="nama_finishing" value="{{ old('nama_finishing') }}" class="form-control form-control-sm" placeholder="Contoh: Duco Abu-Abu" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Biaya Tambahan / meter atau unit (Rp)</label>
                        <input type="number" name="biaya_tambahan" value="{{ old('biaya_tambahan', 0) }}" min="0" step="25000" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Warna Preview (Swatch)</label>
                        <input type="color" name="warna_hex" value="{{ old('warna_hex', '#c49a6c') }}" class="form-control form-control-color form-control-sm w-100">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="2" class="form-control form-control-sm" placeholder="Cocok untuk dapur / ruang tamu...">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktifBaru" checked>
                        <label class="form-check-label small" for="aktifBaru">Tampilkan di form pemesanan pelanggan</label>
                    </div>
                    <button type="submit" class="btn-adm w-100 justify-content-center">+ Simpan Finishing</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Finishing --}}
    <div class="col-lg-8">
        <div class="adm-panel">
            <div class="adm-panel-head flex-wrap">
                <h5>Daftar Pilihan Finishing ({{ $daftarFinishing->count() }})</h5>
                <form action="{{ route('admin.finishing.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari finishing...">
                    <button type="submit" class="btn btn-sm btn-outline-dark">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Warna</th>
                            <th>Nama &amp; Deskripsi</th>
                            <th>Biaya Tambahan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarFinishing as $f)
                            <tr>
                                <td><span class="d-inline-block rounded-circle border" style="width:28px;height:28px;background:{{ $f->warna_hex }};"></span></td>
                                <td>
                                    <div class="fw-bold">{{ $f->nama_finishing }}</div>
                                    <small class="text-muted">{{ $f->deskripsi ?? '-' }}</small>
                                </td>
                                <td class="fw-bold">+Rp{{ number_format($f->biaya_tambahan, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill" style="{{ $f->aktif ? 'background: var(--af-sage-soft); color: var(--af-sage);' : 'background: var(--af-soft); color: var(--af-muted);' }}">{{ $f->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editFinishing{{ $f->id }}">Edit</button>
                                    <form action="{{ route('admin.finishing.destroy', $f) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data finishing.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Diletakkan DI LUAR <table> agar tampil rapi --}}
@foreach($daftarFinishing as $f)
    <div class="modal fade" id="editFinishing{{ $f->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.finishing.update', $f) }}" method="POST" class="modal-content border-0 shadow" style="border-radius: 14px;">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Finishing: {{ $f->nama_finishing }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label small fw-bold">Nama</label><input type="text" name="nama_finishing" value="{{ $f->nama_finishing }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small fw-bold">Biaya Tambahan (Rp)</label><input type="number" name="biaya_tambahan" value="{{ $f->biaya_tambahan }}" min="0" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small fw-bold">Warna Preview</label><input type="color" name="warna_hex" value="{{ $f->warna_hex }}" class="form-control form-control-color w-100"></div>
                    <div class="mb-2"><label class="form-label small fw-bold">Deskripsi</label><textarea name="deskripsi" rows="2" class="form-control form-control-sm">{{ $f->deskripsi }}</textarea></div>
                    <div class="form-check"><input type="checkbox" name="aktif" value="1" class="form-check-input" id="aktifEdit{{ $f->id }}" {{ $f->aktif ? 'checked' : '' }}><label class="form-check-label small" for="aktifEdit{{ $f->id }}">Aktif</label></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-adm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
