<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk';
    protected $fillable = [
        'nama_produk',
        'kategori',
        'bahan',
        'harga_per_meter',
        'stok',
        'gambar',
        'deskripsi',
    ];
    /**
     * URL gambar produk.
     * - Foto bawaan katalog disimpan di public/images/produk (path diawali "images/")
     * - Foto yang diunggah admin disimpan di storage/app/public (diakses lewat /storage)
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        return str_starts_with($this->gambar, 'images/')
            ? asset($this->gambar)
            : asset('storage/' . $this->gambar);
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'produk_id');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'produk_id');
    }
}