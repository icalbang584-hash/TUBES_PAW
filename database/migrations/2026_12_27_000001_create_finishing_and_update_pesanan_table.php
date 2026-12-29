<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data Master ke-2: Pilihan Finishing Kayu
        Schema::create('finishing', function (Blueprint $table) {
            $table->id();
            $table->string('nama_finishing', 100);
            $table->string('deskripsi', 200)->nullable();
            $table->bigInteger('biaya_tambahan')->default(0);
            $table->string('warna_hex', 20)->default('#c49a6c');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Kolom kustomisasi, stok qty, dan ongkir di tabel pesanan
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kode_pesanan', 30)->nullable()->unique()->after('id');
            $table->foreignId('finishing_id')->nullable()->after('produk_id')
                ->constrained('finishing')->nullOnDelete();
            $table->integer('jumlah')->default(1)->after('jenis_pesanan');
            $table->integer('jumlah_laci')->default(0)->after('panjang_meter');
            $table->string('area_kirim', 30)->default('dalam_kota')->after('catatan');
            $table->bigInteger('biaya_kustomisasi')->default(0)->after('area_kirim');
            $table->bigInteger('ongkos_kirim')->default(0)->after('biaya_kustomisasi');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('finishing_id');
            $table->dropColumn([
                'kode_pesanan',
                'jumlah',
                'jumlah_laci',
                'area_kirim',
                'biaya_kustomisasi',
                'ongkos_kirim',
            ]);
        });

        Schema::dropIfExists('finishing');
    }
};
