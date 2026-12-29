@extends('layouts.admin')
@section('title', 'Kelola Pengguna — Aneka Furniture')
@section('page_title', 'Kelola Pengguna')

@section('content')
<div class="row g-4">
    {{-- Form Tambah Akun --}}
    <div class="col-lg-4">
        <div class="adm-panel">
            <div class="adm-panel-head"><h5>Tambah Pengguna Baru</h5></div>
            <div class="p-3">
                @if($errors->any())
                    <div class="alert alert-danger small py-2">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="mb-2"><label class="form-label small fw-bold">Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small fw-bold">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small fw-bold">No. HP / WhatsApp</label><input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Peran (Role)</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="pelanggan">Pelanggan</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small fw-bold">Alamat</label><textarea name="alamat" rows="2" class="form-control form-control-sm">{{ old('alamat') }}</textarea></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Password</label><input type="password" name="password" class="form-control form-control-sm" required></div>
                    <button type="submit" class="btn-adm w-100 justify-content-center">+ Tambah Akun</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Daftar Akun --}}
    <div class="col-lg-8">
        <div class="adm-panel">
            <div class="adm-panel-head flex-wrap">
                <h5>Daftar Pengguna ({{ $daftarUser->total() }})</h5>
                <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2 flex-wrap">
                    <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm" style="width:180px" placeholder="Nama / email / HP...">
                    <select name="role" class="form-select form-select-sm" style="width:140px" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="pelanggan" {{ $role === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-dark">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama &amp; Email</th>
                            <th>Role</th>
                            <th>No. HP</th>
                            <th>Pesanan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarUser as $u)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $u->name }}</div>
                                    <small class="text-muted">{{ $u->email }}</small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="{{ $u->role === 'admin' ? 'background: var(--af-terra-soft); color: var(--af-terracotta);' : 'background: var(--af-sage-soft); color: var(--af-sage);' }}">
                                        {{ $u->labelRole() }}
                                    </span>
                                </td>
                                <td class="small">{{ $u->no_hp ?? '-' }}</td>
                                <td class="small fw-semibold">{{ $u->pesanan_count }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}">Edit</button>
                                    @if($u->id !== auth()->id())
                                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusUser{{ $u->id }}">Hapus</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Pengguna tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $daftarUser->links() }}</div>
        </div>
    </div>
</div>

{{-- Modal Edit & Hapus Diletakkan DI LUAR <table> agar tampil rapi --}}
@foreach($daftarUser as $u)
    <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.users.update', $u) }}" method="POST" class="modal-content border-0 shadow" style="border-radius: 14px;">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Akun: {{ $u->name }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label small fw-bold">Nama</label><input type="text" name="name" value="{{ $u->name }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small fw-bold">Email</label><input type="email" name="email" value="{{ $u->email }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label small fw-bold">No. HP</label><input type="text" name="no_hp" value="{{ $u->no_hp }}" class="form-control form-control-sm" required></div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Role</label>
                        <select name="role" class="form-select form-select-sm">
                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="pelanggan" {{ $u->role === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small fw-bold">Alamat</label><textarea name="alamat" rows="2" class="form-control form-control-sm">{{ $u->alamat }}</textarea></div>
                    <div class="mb-0"><label class="form-label small fw-bold">Password Baru <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span></label><input type="password" name="password" class="form-control form-control-sm"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-adm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @if($u->id !== auth()->id())
        <div class="modal fade" id="hapusUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                    <div class="modal-body p-4 text-center">
                        <h6 class="fw-bold mb-2">Hapus Akun Ini?</h6>
                        <p class="small text-muted mb-4">Akun <strong>{{ $u->name }}</strong> ({{ $u->email }}) akan dihapus permanen.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3 fw-bold">Ya, Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
