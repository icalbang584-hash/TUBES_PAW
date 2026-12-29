@extends('layouts.admin')
@section('title', 'Pengeluaran Usaha — Aneka Furniture')
@section('page_title', 'Pengeluaran')

@section('content')
<div class="row g-4">
    {{-- Form Tambah Pengeluaran --}}
    <div class="col-lg-4">
        <div class="adm-panel">
            <div class="adm-panel-head"><h5>Catat Pengeluaran Baru</h5></div>
            <div class="p-3">
                @if($errors->any())
                    <div class="alert alert-danger small py-2">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('admin.pengeluaran.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Pengeluaran::KATEGORI as $kat)
                                <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Keterangan</label>
                        <input type="text" name="keterangan" value="{{ old('keterangan') }}" class="form-control form-control-sm" placeholder="Contoh: Beli kayu jati Belanda 10 lembar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jumlah (Rp)</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1000" step="1000" class="form-control form-control-sm" placeholder="Contoh: 500000" required>
                    </div>
                    <button type="submit" class="btn-adm w-100 justify-content-center">+ Simpan Pengeluaran</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Daftar Pengeluaran --}}
    <div class="col-lg-8">
        <div class="adm-panel mb-3">
            <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <form action="{{ route('admin.pengeluaran.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                    <select name="kategori" class="form-select form-select-sm" style="width:190px">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Pengeluaran::KATEGORI as $kat)
                            <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm" style="width:140px">
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm" style="width:140px">
                    <button type="submit" class="btn-adm btn-sm">Filter</button>
                </form>
                <div class="small">
                    Total: <strong style="color: var(--af-terracotta);">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <div class="adm-panel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarPengeluaran as $item)
                            <tr>
                                <td class="small">{{ $item->tanggal->format('d/m/Y') }}</td>
                                <td class="small fw-semibold">{{ $item->kategori }}</td>
                                <td class="small">{{ $item->keterangan }}</td>
                                <td class="text-end fw-bold">Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editOut{{ $item->id }}">Edit</button>
                                    <form action="{{ route('admin.pengeluaran.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada catatan pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $daftarPengeluaran->links() }}</div>
        </div>
    </div>
</div>

{{-- Modal Edit Diletakkan DI LUAR <table> agar tampil rapi --}}
@foreach($daftarPengeluaran as $item)
    <div class="modal fade" id="editOut{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.pengeluaran.update', $item) }}" method="POST" class="modal-content border-0 shadow" style="border-radius: 14px;">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Pengeluaran</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label small fw-bold">Tanggal</label><input type="date" name="tanggal" value="{{ $item->tanggal->toDateString() }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm">
                            @foreach(\App\Models\Pengeluaran::KATEGORI as $kat)
                                <option value="{{ $kat }}" {{ $item->kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small fw-bold">Keterangan</label><input type="text" name="keterangan" value="{{ $item->keterangan }}" class="form-control form-control-sm" required></div>
                    <div class="mb-0"><label class="form-label small fw-bold">Jumlah (Rp)</label><input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1000" class="form-control form-control-sm" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-adm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
