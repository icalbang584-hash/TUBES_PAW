@extends('layouts.app')
@section('title', 'Ulasan Saya — Aneka Furniture')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Ulasan Saya</h3>
    <p class="text-muted small mb-0">Berikan penilaian untuk pesanan yang telah selesai. Anda juga bisa menambahkan foto produk (opsional).</p>
</div>

<div class="row g-4">
    {{-- Pesanan Selesai yang Belum Diulas --}}
    <div class="col-lg-7">
        <h6 class="fw-bold mb-3">Pesanan Selesai</h6>
        @forelse($pesananSelesai as $pesanan)
            <div class="card bg-white mb-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                        <div>
                            <div class="fw-bold">{{ $pesanan->produk->nama_produk ?? 'Custom Furnitur Kayu' }}</div>
                            <small class="text-muted">{{ $pesanan->kode_pesanan ?? '#' . $pesanan->id }} &middot; {{ $pesanan->created_at->format('d M Y') }}</small>
                        </div>
                        <span class="badge rounded-pill" style="background: var(--af-sage-soft); color: var(--af-sage);">Selesai</span>
                    </div>

                    @if($pesanan->ulasan)
                        <div class="p-3 rounded-3 mt-2" style="background: var(--af-bg); border: 1px solid var(--af-border);">
                            <div class="star-gold mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $pesanan->ulasan->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                                <span class="text-muted small ms-1">({{ $pesanan->ulasan->rating }}/5)</span>
                            </div>
                            <p class="mb-0 small">{{ $pesanan->ulasan->komentar }}</p>
                            @if($pesanan->ulasan->foto)
                                <a href="{{ asset('storage/' . $pesanan->ulasan->foto) }}" target="_blank" class="d-inline-block mt-2">
                                    <img src="{{ asset('storage/' . $pesanan->ulasan->foto) }}" alt="Foto ulasan" class="rounded-3 border" style="width: 110px; height: 110px; object-fit: cover;">
                                </a>
                            @endif
                        </div>
                    @else
                        <form action="{{ route('ulasan.store', $pesanan) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small mb-1">Pilih Rating</label>
                                <select name="rating" class="form-select form-select-sm" style="max-width: 220px;" required>
                                    <option value="5">★★★★★ (5 - Sangat Puas)</option>
                                    <option value="4">★★★★☆ (4 - Puas)</option>
                                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                    <option value="1">★☆☆☆☆ (1 - Tidak Puas)</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">Komentar / Ulasan</label>
                                <textarea name="komentar" rows="3" class="form-control form-control-sm @error('komentar') is-invalid @enderror" placeholder="Ceritakan kualitas kayu, kerapian finishing, dan pengiriman..." required>{{ old('komentar') }}</textarea>
                                @error('komentar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label small mb-1">Kirim Foto Produk <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="file" name="foto" accept="image/*" class="form-control form-control-sm @error('foto') is-invalid @enderror">
                                <div class="form-text">Format JPG, PNG, atau WEBP (Maks. 2MB).</div>
                                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-kayu btn-sm">Kirim Ulasan</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="card bg-white p-4 text-center text-muted">
                <i class="bi bi-chat-square-text fs-2 mb-2 d-block"></i>
                Belum ada pesanan yang berstatus <strong>Selesai</strong> untuk diulas.
            </div>
        @endforelse
    </div>

    {{-- Riwayat Ulasan --}}
    <div class="col-lg-5">
        <h6 class="fw-bold mb-3">Riwayat Ulasan Anda ({{ $ulasanSaya->count() }})</h6>
        @forelse($ulasanSaya as $u)
            <div class="review-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="small">{{ $u->produk->nama_produk ?? 'Custom Furnitur' }}</strong>
                    <small class="text-muted">{{ $u->created_at->format('d M Y') }}</small>
                </div>
                <div class="star-gold small mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= $u->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
                <p class="small text-muted mb-2">{{ $u->komentar }}</p>
                @if($u->foto)
                    <a href="{{ asset('storage/' . $u->foto) }}" target="_blank">
                        <img src="{{ asset('storage/' . $u->foto) }}" alt="Foto ulasan" class="rounded-3 border" style="width: 90px; height: 90px; object-fit: cover;">
                    </a>
                @endif
            </div>
        @empty
            <div class="card bg-white p-4 text-center small text-muted">
                Anda belum menulis ulasan.
            </div>
        @endforelse
    </div>
</div>
@endsection
