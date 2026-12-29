@extends('layouts.app')
@section('title', 'Pesanan Saya — Aneka Furniture')

@section('content')
{{-- Header Sapaan Lembut --}}
<div class="card mb-4" style="background: linear-gradient(120deg, #f3ebe0 0%, #e9dfd1 100%);">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}</h3>
            <p class="mb-0 small text-muted">Pantau tahapan pesanan Anda, lakukan pembayaran DP/pelunasan secara online, atau berikan ulasan setelah barang diterima.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('ulasan.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-star me-1"></i> Ulasan Saya</a>
            <a href="{{ route('pesanan.create') }}" class="btn btn-kayu btn-sm"><i class="bi bi-plus-lg me-1"></i> Buat Pesanan</a>
        </div>
    </div>
</div>

{{-- 4 Ringkasan Status --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card bg-white h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Total Pesanan</div>
                <div class="fs-4 fw-bold">{{ $ringkasan['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card bg-white h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Menunggu Harga / DP</div>
                <div class="fs-4 fw-bold" style="color: #b57b25;">{{ $ringkasan['menunggu'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card bg-white h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Sedang Dikerjakan</div>
                <div class="fs-4 fw-bold text-kayu">{{ $ringkasan['produksi'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card bg-white h-100" style="background: var(--af-sage-soft) !important;">
            <div class="card-body py-3">
                <div class="small fw-semibold" style="color: var(--af-sage);">Selesai</div>
                <div class="fs-4 fw-bold" style="color: var(--af-sage);">{{ $ringkasan['selesai'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter, Pencarian & Urutan --}}
<div class="card bg-white mb-4">
    <div class="card-body py-3">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('pesanan.index') }}" class="btn btn-sm {{ !$status ? 'btn-kayu' : 'btn-soft' }}">Semua</a>
            <a href="{{ route('pesanan.index', ['status' => 'menunggu_harga']) }}" class="btn btn-sm {{ $status === 'menunggu_harga' ? 'btn-kayu' : 'btn-soft' }}">Menunggu Harga</a>
            <a href="{{ route('pesanan.index', ['status' => 'menunggu_dp']) }}" class="btn btn-sm {{ $status === 'menunggu_dp' ? 'btn-kayu' : 'btn-soft' }}">Menunggu DP</a>
            <a href="{{ route('pesanan.index', ['status' => 'proses_produksi']) }}" class="btn btn-sm {{ $status === 'proses_produksi' ? 'btn-kayu' : 'btn-soft' }}">Produksi</a>
            <a href="{{ route('pesanan.index', ['status' => 'finishing']) }}" class="btn btn-sm {{ $status === 'finishing' ? 'btn-kayu' : 'btn-soft' }}">Finishing</a>
            <a href="{{ route('pesanan.index', ['status' => 'selesai']) }}" class="btn btn-sm {{ $status === 'selesai' ? 'btn-kayu' : 'btn-soft' }}">Selesai</a>
        </div>
        <form action="{{ route('pesanan.index') }}" method="GET" class="row g-2">
            @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <div class="col-md-6">
                <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm" placeholder="Cari kode AF-, nama produk, atau dimensi...">
            </div>
            <div class="col-md-3">
                <select name="urut" class="form-select form-select-sm">
                    <option value="terbaru" {{ $urut === 'terbaru' ? 'selected' : '' }}>Urut: Terbaru</option>
                    <option value="terlama" {{ $urut === 'terlama' ? 'selected' : '' }}>Urut: Terlama</option>
                    <option value="termahal" {{ $urut === 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="termurah" {{ $urut === 'termurah' ? 'selected' : '' }}>Harga Terendah</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-kayu btn-sm w-100">Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>

@php
    $urutanStatus = [
        'menunggu_harga' => ['label' => 'Penawaran', 'icon' => 'bi-chat-dots'],
        'menunggu_dp' => ['label' => 'Bayar DP 50%', 'icon' => 'bi-wallet2'],
        'proses_produksi' => ['label' => 'Produksi', 'icon' => 'bi-hammer'],
        'finishing' => ['label' => 'Finishing', 'icon' => 'bi-brush'],
        'siap_kirim' => ['label' => 'Siap Kirim', 'icon' => 'bi-truck'],
        'selesai' => ['label' => 'Selesai', 'icon' => 'bi-check-lg'],
    ];
    $keysStatus = array_keys($urutanStatus);
@endphp

{{-- Kartu Pesanan --}}
@forelse($daftarPesanan as $pesanan)
    @php
        $indexAktif = array_search($pesanan->status, $keysStatus, true);
    @endphp
    <div class="card bg-white mb-4 overflow-hidden">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="fw-bold">{{ $pesanan->kode_pesanan ?? 'Pesanan #' . $pesanan->id }}</span>
                <span class="badge rounded-pill {{ $pesanan->jenis_pesanan === 'custom' ? '' : '' }}"
                      style="{{ $pesanan->jenis_pesanan === 'custom' ? 'background: var(--af-terra-soft); color: var(--af-terracotta);' : 'background: var(--af-sage-soft); color: var(--af-sage);' }}">
                    {{ $pesanan->jenis_pesanan === 'custom' ? 'Custom' : 'Ready Stock' }}
                </span>
                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $pesanan->created_at->format('d M Y') }}</small>
            </div>
            <div class="d-flex gap-2">
                @if(in_array($pesanan->status, ['menunggu_harga', 'menunggu_dp']))
                    <button type="button" class="btn btn-outline-danger btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#batalModal{{ $pesanan->id }}">
                        Batalkan
                    </button>
                @endif
                <a href="{{ route('pesanan.invoice', $pesanan) }}" class="btn btn-soft btn-sm">
                    <i class="bi bi-printer me-1"></i> Invoice
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            {{-- Stepper Visual Progres (Ramah & Jelas) --}}
            @if($pesanan->status !== 'dibatalkan')
                <div class="p-3 rounded-3 mb-4" style="background: var(--af-bg); border: 1px solid var(--af-border);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-muted">Tahap Pesanan Saat Ini</span>
                        <span class="badge rounded-pill px-3 py-1" style="background: var(--af-primary);">{{ $pesanan->labelStatus() }}</span>
                    </div>
                    <div class="track-stepper">
                        @foreach($urutanStatus as $stKey => $stInfo)
                            @php
                                $pos = array_search($stKey, $keysStatus, true);
                                $cls = $indexAktif !== false
                                    ? ($pos < $indexAktif ? 'done' : ($pos === $indexAktif ? 'current' : ''))
                                    : '';
                            @endphp
                            <div class="track-step {{ $cls }}">
                                <div class="track-circle">
                                    <i class="bi {{ $pos < $indexAktif ? 'bi-check-lg' : $stInfo['icon'] }}"></i>
                                </div>
                                <span class="track-label">{{ $stInfo['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="alert alert-secondary py-2 small rounded-3 mb-3">
                    <i class="bi bi-x-circle me-1"></i> Pesanan ini telah dibatalkan.
                </div>
            @endif

            <div class="row g-4">
                {{-- Kiri: Detail Furnitur --}}
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2">Detail Furnitur</h6>
                    <div class="p-3 rounded-3" style="background: var(--af-bg); border: 1px solid var(--af-border);">
                        <div class="fw-bold mb-2">{{ $pesanan->produk->nama_produk ?? 'Custom Furnitur Kayu Jati Belanda' }}</div>
                        <div class="small mb-1"><span class="text-muted">Dimensi:</span> {{ $pesanan->dimensi }}</div>
                        <div class="small mb-1">
                            <span class="text-muted">Ukuran / Jumlah:</span>
                            {{ $pesanan->jenis_pesanan === 'custom' ? $pesanan->panjang_meter . ' meter' : $pesanan->jumlah . ' unit' }}
                        </div>
                        <div class="small mb-1"><span class="text-muted">Finishing:</span> {{ $pesanan->finishing->nama_finishing ?? 'Natural Clear' }}</div>
                        @if($pesanan->jumlah_laci > 0)
                            <div class="small mb-1"><span class="text-muted">Laci Tambahan:</span> +{{ $pesanan->jumlah_laci }} laci</div>
                        @endif
                        <div class="small mb-1"><span class="text-muted">Pengiriman:</span> {{ $pesanan->labelAreaKirim() }} (Rp{{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }})</div>
                        @if($pesanan->tanggal_kirim)
                            <div class="small mb-1"><span class="text-muted">Estimasi Kirim:</span> <strong>{{ \Carbon\Carbon::parse($pesanan->tanggal_kirim)->format('d M Y') }}</strong></div>
                        @endif
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold">Total Harga</span>
                            <span class="fs-5 fw-bold" style="color: var(--af-terracotta);">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                        </div>
                        @if($pesanan->gambar_desain)
                            <a href="{{ asset('storage/' . $pesanan->gambar_desain) }}" target="_blank" class="btn btn-link btn-sm px-0 mt-1">
                                <i class="bi bi-image me-1"></i>Lihat Foto Desain Saya
                            </a>
                        @endif
                    </div>

                    {{-- Ajakan Ulasan jika pesanan selesai --}}
                    @if($pesanan->status === 'selesai')
                        <div class="mt-3 p-3 rounded-3 d-flex justify-content-between align-items-center flex-wrap gap-2"
                             style="background: var(--af-sage-soft); border: 1px solid #c9d8cb;">
                            @if($pesanan->ulasan)
                                <div class="small">
                                    <span class="fw-bold" style="color: var(--af-sage);"><i class="bi bi-check-circle me-1"></i>Sudah diulas</span>
                                    <div class="star-gold">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $pesanan->ulasan->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <a href="{{ route('ulasan.index') }}" class="btn btn-sm btn-soft">Lihat Ulasan</a>
                            @else
                                <div class="small">
                                    <strong style="color: var(--af-sage);">Pesanan telah selesai!</strong><br>
                                    Bagikan pengalaman Anda untuk membantu pembeli lain.
                                </div>
                                <a href="{{ route('ulasan.index') }}" class="btn btn-sm btn-sage">
                                    <i class="bi bi-star me-1"></i> Tulis Ulasan
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Kanan: Pembayaran Online Midtrans (Tanpa Cash) --}}
                <div class="col-md-6">
                    <h6 class="fw-bold mb-2">Pembayaran Online (Midtrans)</h6>
                    @if($pesanan->pembayaran->isEmpty())
                        <div class="p-3 rounded-3 small" style="background: var(--af-soft); border: 1px solid var(--af-border);">
                            <i class="bi bi-clock-history me-1 text-kayu"></i>
                            Estimasi awal Anda sudah kami terima. Admin sedang meninjau foto ruangan &amp; ukuran untuk menetapkan harga final. Setelah itu tombol <strong>Bayar DP 50%</strong> akan otomatis muncul di sini.
                        </div>
                    @else
                        @foreach($pesanan->pembayaran as $bayar)
                            <div class="border rounded-3 p-3 mb-3 bg-white">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="small text-muted fw-semibold">{{ $bayar->labelJenis() }}</div>
                                        <div class="fs-5 fw-bold" style="color: var(--af-text);">
                                            Rp{{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}
                                        </div>
                                        @if($bayar->tipe_bayar_midtrans)
                                            <small class="text-muted">Metode: {{ strtoupper(str_replace('_', ' ', $bayar->tipe_bayar_midtrans)) }}</small>
                                        @endif
                                    </div>
                                    <span class="badge rounded-pill px-3 py-1"
                                          style="{{ $bayar->status === 'lunas' ? 'background: var(--af-sage-soft); color: var(--af-sage);' : ($bayar->status === 'menunggu_verifikasi' ? 'background: #fdf2dc; color: #9c6b1c;' : 'background: var(--af-terra-soft); color: var(--af-terracotta);') }}">
                                        {{ $bayar->status === 'lunas' ? 'Lunas' : ($bayar->status === 'menunggu_verifikasi' ? 'Menunggu Pembayaran' : 'Belum Dibayar') }}
                                    </span>
                                </div>

                                @if($bayar->catatan_admin)
                                    <div class="small text-danger mt-2">{{ $bayar->catatan_admin }}</div>
                                @endif

                                @if($bayar->status !== 'lunas' && $pesanan->status !== 'dibatalkan')
                                    <div class="d-flex flex-wrap gap-2 mt-3">
                                        <button type="button"
                                                class="btn btn-kayu btn-sm flex-grow-1"
                                                onclick="bayarMidtrans({{ $bayar->id }}, this)">
                                            <i class="bi bi-credit-card me-1"></i>
                                            Bayar {{ $bayar->jenis_pembayaran === 'dp_50' ? 'DP 50%' : 'Pelunasan' }}
                                            (Rp{{ number_format($bayar->jumlah_bayar, 0, ',', '.') }})
                                        </button>
                                        @if($bayar->midtrans_order_id)
                                            <a href="{{ route('midtrans.cekStatus', $bayar) }}" class="btn btn-soft btn-sm">
                                                <i class="bi bi-arrow-clockwise"></i> Cek Status
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        <div class="small text-muted">
                            <i class="bi bi-shield-check me-1"></i> Pembayaran diproses secara online melalui Midtrans (QRIS, Virtual Account Bank, GoPay, ShopeePay). Tidak menerima pembayaran tunai.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Pembatalan Pesanan (Di Tengah Layar, Bukan alert browser!) --}}
    @if(in_array($pesanan->status, ['menunggu_harga', 'menunggu_dp']))
        <div class="modal fade" id="batalModal{{ $pesanan->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                    <div class="modal-body p-4 text-center">
                        <div class="mx-auto mb-3 d-grid place-items-center rounded-circle"
                             style="width: 58px; height: 58px; background: var(--af-terra-soft); color: var(--af-terracotta); font-size: 26px;">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Batalkan Pesanan Ini?</h5>
                        <p class="text-muted small mb-4">
                            Pesanan <strong>{{ $pesanan->kode_pesanan ?? '#' . $pesanan->id }}</strong>
                            ({{ $pesanan->produk->nama_produk ?? 'Custom Furnitur' }}) akan dibatalkan dan tidak dapat dikembalikan.
                        </p>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-soft px-4" data-bs-dismiss="modal">Kembali</button>
                            <form action="{{ route('pesanan.batal', $pesanan) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-danger px-4 fw-bold">Ya, Batalkan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@empty
    <div class="card bg-white text-center py-5">
        <div class="card-body">
            <i class="bi bi-box2 fs-1 text-muted"></i>
            <h5 class="fw-bold mt-2">Belum ada pesanan</h5>
            <p class="text-muted small mb-3">Silakan pilih furnitur dari katalog atau buat pesanan custom sesuai ruangan Anda.</p>
            <a href="{{ route('pesanan.create') }}" class="btn btn-kayu">Buat Pesanan Pertama</a>
        </div>
    </div>
@endforelse

<div class="mt-3">{{ $daftarPesanan->links() }}</div>

{{-- Modal Notifikasi Status Midtrans (tengah layar) --}}
<div class="modal fade" id="midtransInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-body p-4 text-center">
                <h5 class="fw-bold mb-2" id="midtransModalTitle">Informasi Pembayaran</h5>
                <p class="text-muted small mb-4" id="midtransModalBody"></p>
                <button type="button" class="btn btn-kayu px-4" data-bs-dismiss="modal" onclick="window.location.reload()">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Midtrans Snap JS (Sandbox / Production otomatis mengikuti .env) --}}
<script src="{{ config('midtrans.snap_js_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
function tampilkanInfoMidtrans(judul, pesan) {
    document.getElementById('midtransModalTitle').innerText = judul;
    document.getElementById('midtransModalBody').innerText = pesan;
    new bootstrap.Modal(document.getElementById('midtransInfoModal')).show();
}

async function bayarMidtrans(pembayaranId, btn) {
    const teksAsli = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyiapkan...';

    try {
        const res = await fetch('/pembayaran/' + pembayaranId + '/snap-token', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        });
        const data = await res.json();

        if (!res.ok || !data.snap_token) {
            tampilkanInfoMidtrans('Pembayaran Belum Bisa Dibuka', data.message || 'Terjadi kesalahan saat menghubungi Midtrans.');
            btn.disabled = false;
            btn.innerHTML = teksAsli;
            return;
        }

        window.snap.pay(data.snap_token, {
            onSuccess: function () {
                window.location.href = '/pembayaran/' + pembayaranId + '/cek-status';
            },
            onPending: function () {
                tampilkanInfoMidtrans('Menunggu Pembayaran', 'Instruksi pembayaran telah dibuat. Setelah Anda menyelesaikan pembayaran, klik tombol "Cek Status".');
            },
            onError: function () {
                tampilkanInfoMidtrans('Pembayaran Gagal', 'Transaksi gagal diproses. Silakan coba kembali.');
            },
            onClose: function () {
                btn.disabled = false;
                btn.innerHTML = teksAsli;
            }
        });
    } catch (err) {
        tampilkanInfoMidtrans('Koneksi Bermasalah', 'Tidak dapat terhubung ke server pembayaran. Coba beberapa saat lagi.');
        btn.disabled = false;
        btn.innerHTML = teksAsli;
    }
}
</script>
@endpush
