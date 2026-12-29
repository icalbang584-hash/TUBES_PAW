<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finishing extends Model
{
    use HasFactory;

    protected $table = 'finishing';

    protected $fillable = [
        'nama_finishing',
        'deskripsi',
        'biaya_tambahan',
        'warna_hex',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'finishing_id');
    }
}
