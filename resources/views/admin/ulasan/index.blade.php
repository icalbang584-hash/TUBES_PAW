@extends('layouts.admin')
@section('title', 'Ulasan Pembeli — Aneka Furniture')
@section('page_title', 'Ulasan Pembeli')

@section('content')
<div class="adm-panel">
    <div class="adm-panel-head">
        <h5>Daftar Ulasan Pelanggan ({{ $daftarUlasan->total() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Foto</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarUlasan as $u)
                    <tr>
                        <td class="small">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="small fw-bold">{{ $u->user->name ?? '-' }}</td>
                        <td class="small">{{ $u->produk->nama_produk ?? 'Custom' }}</td>
                        <td class="star-gold small text-nowrap">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $u->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </td>
                        <td class="small">{{ $u->komentar }}</td>
                        <td>
                            @if($u->foto)
                                <a href="{{ asset('storage/' . $u->foto) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $u->foto) }}" alt="Foto ulasan" class="rounded border" style="width: 52px; height: 52px; object-fit: cover;">
                                </a>
                            @else
                                <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.ulasan.destroy', $u) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada ulasan dari pembeli.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $daftarUlasan->links() }}</div>
</div>
@endsection
