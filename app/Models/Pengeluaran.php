<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';

    public const KATEGORI = [
        'Bahan Kayu & Material',
        'Cat, Pernis & Finishing',
        'Upah Tukang / Produksi',
        'Listrik & Perawatan Workshop',
        'Pengiriman & Kemasan',
        'Lain-lain',
    ];

    protected $fillable = [
        'tanggal',
        'kategori',
        'keterangan',
        'jumlah',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }
}
