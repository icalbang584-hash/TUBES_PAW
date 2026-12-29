<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    // Daftar biaya ongkos kirim & laci tambahan (terpusat agar konsisten di semua halaman)
    public const HARGA_PER_LACI = 150000;

    public const TARIF_ONGKIR = [
        'ambil_sendiri' => ['label' => 'Ambil Sendiri di Workshop', 'biaya' => 0],
        'dalam_kota' => ['label' => 'Antar Dalam Kota', 'biaya' => 150000],
        'luar_kota' => ['label' => 'Pengiriman Luar Kota', 'biaya' => 350000],
    ];

    public const TAHAPAN = [
        'menunggu_harga' => ['label' => 'Menunggu Penawaran', 'persen' => 15, 'dot' => 'warning'],
        'menunggu_dp' => ['label' => 'Menunggu DP 50%', 'persen' => 30, 'dot' => 'danger'],
        'proses_produksi' => ['label' => 'Proses Produksi', 'persen' => 55, 'dot' => 'primary'],
        'finishing' => ['label' => 'Finishing Kayu', 'persen' => 75, 'dot' => 'info'],
        'siap_kirim' => ['label' => 'Siap Kirim / Pelunasan', 'persen' => 90, 'dot' => 'purple'],
        'selesai' => ['label' => 'Selesai & Diterima', 'persen' => 100, 'dot' => 'success'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'persen' => 0, 'dot' => 'secondary'],
    ];

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'produk_id',
        'finishing_id',
        'jenis_pesanan',
        'jumlah',
        'panjang_meter',
        'jumlah_laci',
        'dimensi',
        'gambar_desain',
        'catatan',
        'area_kirim',
        'biaya_kustomisasi',
        'ongkos_kirim',
        'total_harga',
        'status',
        'tanggal_kirim',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function finishing()
    {
        return $this->belongsTo(Finishing::class, 'finishing_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'pesanan_id');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'pesanan_id');
    }

    public function pembayaranDp()
    {
        return $this->pembayaran->where('jenis_pembayaran', 'dp_50')->first();
    }

    public function pembayaranPelunasan()
    {
        return $this->pembayaran->where('jenis_pembayaran', 'pelunasan_50')->first();
    }

    public function sudahLunasSemua(): bool
    {
        $dp = $this->pembayaranDp();
        $pelunasan = $this->pembayaranPelunasan();
        return $dp && $dp->status === 'lunas' && $pelunasan && $pelunasan->status === 'lunas';
    }

    public function totalSudahDibayar(): int
    {
        return (int) $this->pembayaran->where('status', 'lunas')->sum('jumlah_bayar');
    }

    public function sisaTagihan(): int
    {
        if ($this->status === 'dibatalkan') {
            return 0;
        }
        return max(0, (int) $this->total_harga - $this->totalSudahDibayar());
    }

    public function labelStatus(): string
    {
        return self::TAHAPAN[$this->status]['label'] ?? strtoupper(str_replace('_', ' ', $this->status));
    }

    public function persenProgres(): int
    {
        return self::TAHAPAN[$this->status]['persen'] ?? 0;
    }

    public function warnaDot(): string
    {
        return self::TAHAPAN[$this->status]['dot'] ?? 'secondary';
    }

    public function labelAreaKirim(): string
    {
        return self::TARIF_ONGKIR[$this->area_kirim]['label'] ?? 'Antar Dalam Kota';
    }

    public static function buatKode(): string
    {
        $prefix = 'AF-' . date('ym') . '-';
        $terakhir = self::where('kode_pesanan', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('kode_pesanan');

        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
