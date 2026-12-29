<?php

namespace Database\Seeders;

use App\Models\Finishing;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (Pemilik Aneka Furniture)
        User::create([
            'name' => 'Ibu Omairi',
            'email' => 'admin@anekafurniture.com',
            'password' => Hash::make('Admin123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Laksamana Malahayati No.18, Pd. Bambu, Duren Sawit, Jakarta Timur',
        ]);

        // 2. Akun Pelanggan Contoh
        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('Budi1234'),
            'role' => 'pelanggan',
            'no_hp' => '082198765432',
            'alamat' => 'Jl. Merdeka No. 45, Bandung',
        ]);

        $siti = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('Siti1234'),
            'role' => 'pelanggan',
            'no_hp' => '085712349876',
            'alamat' => 'Perumahan Griya Asri Blok C2, Jakarta Timur',
        ]);

        $raka = User::create([
            'name' => 'Raka Wijaya',
            'email' => 'raka@gmail.com',
            'password' => Hash::make('Raka1234'),
            'role' => 'pelanggan',
            'no_hp' => '087811223344',
            'alamat' => 'Jl. Cempaka Putih Tengah No. 12, Jakarta Pusat',
        ]);

        // 3. Data Master Finishing Kayu
        $fClear = Finishing::create([
            'nama_finishing' => 'Natural Clear (Matte)',
            'deskripsi' => 'Menonjolkan serat alami kayu jati Belanda dengan lapisan pelindung standar.',
            'biaya_tambahan' => 0,
            'warna_hex' => '#d6b084',
            'aktif' => true,
        ]);

        $fGloss = Finishing::create([
            'nama_finishing' => 'Natural Gloss Anti Air',
            'deskripsi' => 'Mengkilap halus dan lebih tahan percikan air, cocok untuk dapur & meja makan.',
            'biaya_tambahan' => 150000,
            'warna_hex' => '#b98249',
            'aktif' => true,
        ]);

        $fWalnut = Finishing::create([
            'nama_finishing' => 'Walnut Cokelat Tua',
            'deskripsi' => 'Nuansa kayu gelap hangat yang rapi dan mudah dipadukan.',
            'biaya_tambahan' => 200000,
            'warna_hex' => '#6b4226',
            'aktif' => true,
        ]);

        $fDuco = Finishing::create([
            'nama_finishing' => 'Cat Duco Putih Minimalis',
            'deskripsi' => 'Cat semprot halus warna putih bersih.',
            'biaya_tambahan' => 350000,
            'warna_hex' => '#f1f0ec',
            'aktif' => true,
        ]);

        // 4. Data Master Produk Katalog
        $produk1 = Produk::create([
            'nama_produk' => 'Kitchen Set Duco Putih Full Set',
            'kategori' => 'custom',
            'bahan' => 'Kayu Jati Belanda (Palet Pilihan) + Finishing Duco Putih',
            'harga_per_meter' => 1500000,
            'stok' => 10,
            'gambar' => 'images/produk/kitchen-set.jpg',
            'deskripsi' => 'Kitchen set custom menyesuaikan ukuran dapur Anda, lengkap dengan kabinet atas, kabinet bawah, dan laci. Harga mulai Rp1.500.000/m dengan pembayaran DP 50% dan pelunasan 50%.',
        ]);

        $produk2 = Produk::create([
            'nama_produk' => 'Lemari Besar 2 Pintu',
            'kategori' => 'custom',
            'bahan' => 'Kayu Jati Belanda Solid + Finishing Natural Gloss',
            'harga_per_meter' => 1500000,
            'stok' => 8,
            'gambar' => 'images/produk/lemari-besar.jpg',
            'deskripsi' => 'Lemari pakaian besar dengan cermin dan laci di bagian tengah. Ukuran dapat disesuaikan dengan ruangan kamar Anda.',
        ]);

        $produk3 = Produk::create([
            'nama_produk' => 'Meja Makan 1 Set (4 Kursi)',
            'kategori' => 'ready_stock',
            'bahan' => 'Kayu Jati Belanda Oven + Pernis Clear',
            'harga_per_meter' => 1850000,
            'stok' => 5,
            'gambar' => 'images/produk/meja-makan.jpg',
            'deskripsi' => 'Set meja makan siap kirim ukuran 120cm x 80cm x 75cm beserta 4 kursi kayu minimalis.',
        ]);

        $produk4 = Produk::create([
            'nama_produk' => 'Tempat Tidur 2 Tingkat',
            'kategori' => 'ready_stock',
            'bahan' => 'Kayu Jati Belanda + Finishing Natural',
            'harga_per_meter' => 2200000,
            'stok' => 2,
            'gambar' => 'images/produk/tempat-tidur.jpg',
            'deskripsi' => 'Tempat tidur dengan ranjang tarik di bagian bawah, cocok untuk kamar anak atau tamu menginap.',
        ]);

        Produk::create([
            'nama_produk' => 'Meja Laci 2',
            'kategori' => 'ready_stock',
            'bahan' => 'Kayu Jati Belanda + Pernis Clear',
            'harga_per_meter' => 950000,
            'stok' => 6,
            'gambar' => 'images/produk/meja-laci.jpg',
            'deskripsi' => 'Meja serbaguna dengan 2 laci, bisa untuk meja kerja, meja belajar, atau meja rias.',
        ]);

        Produk::create([
            'nama_produk' => 'Buffet Laci 5',
            'kategori' => 'ready_stock',
            'bahan' => 'Kayu Jati Belanda + Pernis Clear',
            'harga_per_meter' => 1750000,
            'stok' => 5,
            'gambar' => 'images/produk/buffet-laci.jpg',
            'deskripsi' => 'Buffet dengan 5 laci luas untuk menyimpan pakaian, perlengkapan makan, dan barang rumah tangga.',
        ]);

        // 5. Contoh Transaksi 1: Selesai & Lunas 100% + Ulasan
        $pesanan1 = Pesanan::create([
            'kode_pesanan' => 'AF-' . date('ym') . '-0001',
            'user_id' => $siti->id,
            'produk_id' => $produk3->id,
            'finishing_id' => $fClear->id,
            'jenis_pesanan' => 'ready_stock',
            'jumlah' => 1,
            'panjang_meter' => 1.20,
            'jumlah_laci' => 0,
            'dimensi' => '120cm x 80cm x 75cm',
            'catatan' => 'Warna natural serat kayu terlihat jelas.',
            'area_kirim' => 'dalam_kota',
            'biaya_kustomisasi' => 0,
            'ongkos_kirim' => 150000,
            'total_harga' => 2000000,
            'status' => 'selesai',
            'tanggal_kirim' => now()->subDays(3),
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan1->id,
            'jenis_pembayaran' => 'dp_50',
            'jumlah_bayar' => 1000000,
            'metode_pembayaran' => 'midtrans',
            'midtrans_status' => 'settlement',
            'tipe_bayar_midtrans' => 'bank_transfer',
            'tanggal_bayar' => now()->subDays(10),
            'status' => 'lunas',
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan1->id,
            'jenis_pembayaran' => 'pelunasan_50',
            'jumlah_bayar' => 1000000,
            'metode_pembayaran' => 'midtrans',
            'midtrans_status' => 'settlement',
            'tipe_bayar_midtrans' => 'qris',
            'tanggal_bayar' => now()->subDays(3),
            'status' => 'lunas',
        ]);

        Ulasan::create([
            'user_id' => $siti->id,
            'pesanan_id' => $pesanan1->id,
            'produk_id' => $produk3->id,
            'rating' => 5,
            'komentar' => 'Meja makannya kokoh, serat kayunya rapi sekali dan pengirimannya tepat waktu. Terima kasih Aneka Furniture!',
        ]);

        // 6. Contoh Transaksi 2: Custom Kitchen Set (Sudah DP 50%, Proses Produksi)
        $pesanan2 = Pesanan::create([
            'kode_pesanan' => 'AF-' . date('ym') . '-0002',
            'user_id' => $budi->id,
            'produk_id' => $produk1->id,
            'finishing_id' => $fDuco->id,
            'jenis_pesanan' => 'custom',
            'jumlah' => 1,
            'panjang_meter' => 3.00,
            'jumlah_laci' => 2,
            'dimensi' => 'Panjang 300cm x Lebar 60cm x Tinggi 85cm',
            'catatan' => 'Bentuk letter L, lubang kompor tanam di sebelah kanan.',
            'area_kirim' => 'luar_kota',
            'biaya_kustomisasi' => 1350000,
            'ongkos_kirim' => 350000,
            'total_harga' => 6200000,
            'status' => 'proses_produksi',
            'tanggal_kirim' => now()->addDays(7),
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan2->id,
            'jenis_pembayaran' => 'dp_50',
            'jumlah_bayar' => 3100000,
            'metode_pembayaran' => 'midtrans',
            'midtrans_status' => 'settlement',
            'tipe_bayar_midtrans' => 'bank_transfer',
            'tanggal_bayar' => now()->subDays(2),
            'status' => 'lunas',
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan2->id,
            'jenis_pembayaran' => 'pelunasan_50',
            'jumlah_bayar' => 3100000,
            'metode_pembayaran' => 'midtrans',
            'status' => 'belum_bayar',
        ]);

        // 7. Contoh Transaksi 3: Pesanan Custom Baru (Menunggu Penetapan Harga Admin)
        Pesanan::create([
            'kode_pesanan' => 'AF-' . date('ym') . '-0003',
            'user_id' => $budi->id,
            'produk_id' => $produk2->id,
            'finishing_id' => $fWalnut->id,
            'jenis_pesanan' => 'custom',
            'jumlah' => 1,
            'panjang_meter' => 2.50,
            'jumlah_laci' => 1,
            'dimensi' => 'Panjang 250cm x Tinggi Maksimal 210cm x Dalam 60cm',
            'catatan' => 'Mohon estimasi harga final untuk lemari bawah tangga model pintu dorong.',
            'area_kirim' => 'luar_kota',
            'biaya_kustomisasi' => 650000,
            'ongkos_kirim' => 350000,
            'total_harga' => 4750000,
            'status' => 'menunggu_harga',
        ]);

        // 8. Contoh Transaksi 4: Ready Stock Raka (Finishing, Sudah DP)
        $pesanan4 = Pesanan::create([
            'kode_pesanan' => 'AF-' . date('ym') . '-0004',
            'user_id' => $raka->id,
            'produk_id' => $produk4->id,
            'finishing_id' => $fGloss->id,
            'jenis_pesanan' => 'ready_stock',
            'jumlah' => 1,
            'panjang_meter' => 2.00,
            'jumlah_laci' => 0,
            'dimensi' => 'Standar 200cm x 120cm',
            'catatan' => 'Tambahan pagar pengaman untuk anak di ranjang atas.',
            'area_kirim' => 'dalam_kota',
            'biaya_kustomisasi' => 150000,
            'ongkos_kirim' => 150000,
            'total_harga' => 2500000,
            'status' => 'finishing',
            'tanggal_kirim' => now()->addDays(2),
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan4->id,
            'jenis_pembayaran' => 'dp_50',
            'jumlah_bayar' => 1250000,
            'metode_pembayaran' => 'midtrans',
            'midtrans_status' => 'settlement',
            'tipe_bayar_midtrans' => 'bank_transfer',
            'tanggal_bayar' => now()->subDays(4),
            'status' => 'lunas',
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan4->id,
            'jenis_pembayaran' => 'pelunasan_50',
            'jumlah_bayar' => 1250000,
            'metode_pembayaran' => 'midtrans',
            'status' => 'belum_bayar',
        ]);

        // --- CASE DEMO TAMBAHAN DI 1 AKUN (BUDI) ---

// Case A: Pesanan SUDAH SELESAI & LUNAS, tapi BELUM DIULAS (siap demo Tulis Ulasan + Foto)
$pesananSelesaiBudi = Pesanan::create([
    'kode_pesanan' => 'AF-' . date('ym') . '-0010',
    'user_id' => $budi->id,
    'produk_id' => $produk3->id,
    'finishing_id' => $fClear->id,
    'jenis_pesanan' => 'ready_stock',
    'jumlah' => 1,
    'panjang_meter' => 1.20,
    'jumlah_laci' => 0,
    'dimensi' => '120cm x 80cm x 75cm',
    'catatan' => 'Kirim sore hari.',
    'area_kirim' => 'dalam_kota',
    'biaya_kustomisasi' => 0,
    'ongkos_kirim' => 150000,
    'total_harga' => 2000000,
    'status' => 'selesai',
    'tanggal_kirim' => now()->subDays(2),
]);

Pembayaran::create([
    'pesanan_id' => $pesananSelesaiBudi->id,
    'jenis_pembayaran' => 'dp_50',
    'jumlah_bayar' => 1000000,
    'metode_pembayaran' => 'midtrans',
    'midtrans_status' => 'settlement',
    'tipe_bayar_midtrans' => 'bank_transfer',
    'tanggal_bayar' => now()->subDays(8),
    'status' => 'lunas',
]);

Pembayaran::create([
    'pesanan_id' => $pesananSelesaiBudi->id,
    'jenis_pembayaran' => 'pelunasan_50',
    'jumlah_bayar' => 1000000,
    'metode_pembayaran' => 'midtrans',
    'midtrans_status' => 'settlement',
    'tipe_bayar_midtrans' => 'qris',
    'tanggal_bayar' => now()->subDays(2),
    'status' => 'lunas',
]);

// Case B: MENUNGGU DP 50% (harga sudah dikunci admin, siap demo Bayar DP Midtrans)
$pesananDpBudi = Pesanan::create([
    'kode_pesanan' => 'AF-' . date('ym') . '-0011',
    'user_id' => $budi->id,
    'produk_id' => $produk2->id,
    'finishing_id' => $fGloss->id,
    'jenis_pesanan' => 'custom',
    'jumlah' => 1,
    'panjang_meter' => 2.00,
    'jumlah_laci' => 1,
    'dimensi' => '200cm x 60cm x 210cm',
    'catatan' => 'Tambah cermin di pintu kanan.',
    'area_kirim' => 'dalam_kota',
    'biaya_kustomisasi' => 450000,
    'ongkos_kirim' => 150000,
    'total_harga' => 3600000,
    'status' => 'menunggu_dp',
    'tanggal_kirim' => now()->addDays(10),
]);

Pembayaran::create([
    'pesanan_id' => $pesananDpBudi->id,
    'jenis_pembayaran' => 'dp_50',
    'jumlah_bayar' => 1800000,
    'metode_pembayaran' => 'midtrans',
    'status' => 'belum_bayar',
]);

Pembayaran::create([
    'pesanan_id' => $pesananDpBudi->id,
    'jenis_pembayaran' => 'pelunasan_50',
    'jumlah_bayar' => 1800000,
    'metode_pembayaran' => 'midtrans',
    'status' => 'belum_bayar',
]);

// Case C: SIAP KIRIM (DP 50% sudah lunas, tinggal demo Bayar Pelunasan 50%)
$pesananKirimBudi = Pesanan::create([
    'kode_pesanan' => 'AF-' . date('ym') . '-0012',
    'user_id' => $budi->id,
    'produk_id' => $produk4->id,
    'finishing_id' => $fWalnut->id,
    'jenis_pesanan' => 'ready_stock',
    'jumlah' => 1,
    'panjang_meter' => 2.00,
    'jumlah_laci' => 0,
    'dimensi' => '200cm x 120cm',
    'catatan' => 'Pastikan tangga terpasang kuat.',
    'area_kirim' => 'dalam_kota',
    'biaya_kustomisasi' => 200000,
    'ongkos_kirim' => 150000,
    'total_harga' => 2550000,
    'status' => 'siap_kirim',
    'tanggal_kirim' => now()->addDay(),
]);

Pembayaran::create([
    'pesanan_id' => $pesananKirimBudi->id,
    'jenis_pembayaran' => 'dp_50',
    'jumlah_bayar' => 1275000,
    'metode_pembayaran' => 'midtrans',
    'midtrans_status' => 'settlement',
    'tipe_bayar_midtrans' => 'bank_transfer',
    'tanggal_bayar' => now()->subDays(5),
    'status' => 'lunas',
]);

Pembayaran::create([
    'pesanan_id' => $pesananKirimBudi->id,
    'jenis_pembayaran' => 'pelunasan_50',
    'jumlah_bayar' => 1275000,
    'metode_pembayaran' => 'midtrans',
    'status' => 'belum_bayar',
]);

        // 9. Contoh Data Pengeluaran Usaha (untuk perhitungan Laba Bersih)
        Pengeluaran::create([
            'tanggal' => now()->subDays(9)->toDateString(),
            'kategori' => 'Bahan Kayu & Material',
            'keterangan' => 'Pembelian papan kayu jati Belanda & triplek',
            'jumlah' => 1800000,
        ]);

        Pengeluaran::create([
            'tanggal' => now()->subDays(6)->toDateString(),
            'kategori' => 'Cat, Pernis & Finishing',
            'keterangan' => 'Cat duco putih, thinner, dan amplas halus',
            'jumlah' => 650000,
        ]);

        Pengeluaran::create([
            'tanggal' => now()->subDays(3)->toDateString(),
            'kategori' => 'Upah Tukang / Produksi',
            'keterangan' => 'Upah pengerjaan meja makan & kitchen set',
            'jumlah' => 1200000,
        ]);

        Pengeluaran::create([
            'tanggal' => now()->subDays(1)->toDateString(),
            'kategori' => 'Pengiriman & Kemasan',
            'keterangan' => 'Sewa mobil pickup & bubble wrap pengiriman',
            'jumlah' => 300000,
        ]);
    }
}
