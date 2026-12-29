<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('produk_id')->nullable()->constrained('produk')->onDelete('set null');
            $table->enum('jenis_pesanan', ['ready_stock', 'custom'])->default('custom');
            $table->decimal('panjang_meter', 8, 2)->default(1.00);
            $table->string('dimensi', 150);
            $table->string('gambar_desain')->nullable();
            $table->text('catatan')->nullable();
            $table->bigInteger('total_harga')->default(0);
            $table->enum('status', [
                'menunggu_harga',
                'menunggu_dp',
                'proses_produksi',
                'finishing',
                'siap_kirim',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_harga');
            $table->date('tanggal_kirim')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};