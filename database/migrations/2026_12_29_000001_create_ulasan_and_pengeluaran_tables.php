<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Ulasan Pembeli (Rating 1-5 & komentar)
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('produk_id')->nullable()->constrained('produk')->onDelete('set null');
            $table->tinyInteger('rating'); // 1 sampai 5
            $table->text('komentar');
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        // Tabel Pengeluaran Usaha (untuk hitung Laba Bersih di Laporan Keuangan)
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori', 80);
            $table->string('keterangan', 200);
            $table->bigInteger('jumlah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
        Schema::dropIfExists('ulasan');
    }
};
