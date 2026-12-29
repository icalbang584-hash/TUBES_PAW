<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk', 150);
            $table->enum('kategori', ['ready_stock', 'custom'])->default('ready_stock');
            $table->string('bahan', 100)->default('Kayu Jati Belanda / Palet');
            $table->bigInteger('harga_per_meter')->default(1500000);
            $table->integer('stok')->default(0);
            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};