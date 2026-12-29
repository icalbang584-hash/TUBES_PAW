<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'jenis_pembayaran',
        'jumlah_bayar',
        'metode_pembayaran',
        'midtrans_order_id',
        'snap_token',
        'midtrans_status',
        'tipe_bayar_midtrans',
        'bukti_bayar',
        'tanggal_bayar',
        'status',
        'catatan_admin',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function labelJenis(): string
    {
        return $this->jenis_pembayaran === 'dp_50' ? 'DP 50% (Awal)' : 'Pelunasan 50% (Akhir)';
    }
}
