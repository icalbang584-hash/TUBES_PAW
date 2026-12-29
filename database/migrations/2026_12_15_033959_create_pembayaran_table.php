<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->enum('jenis_pembayaran', ['dp_50', 'pelunasan_50']);
            $table->bigInteger('jumlah_bayar');
            $table->enum('metode_pembayaran', ['midtrans', 'transfer'])->default('midtrans');
            $table->string('midtrans_order_id', 100)->nullable()->unique();
            $table->string('snap_token', 255)->nullable();
            $table->string('midtrans_status', 50)->nullable();
            $table->string('tipe_bayar_midtrans', 50)->nullable();
            $table->string('bukti_bayar')->nullable();
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'ditolak', 'lunas'])->default('belum_bayar');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};