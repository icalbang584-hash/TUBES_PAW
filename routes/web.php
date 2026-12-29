<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FinishingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Katalog Aneka Furniture)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{produk}', [HomeController::class, 'show'])->name('produk.show');

// Webhook Callback Midtrans (dipanggil oleh server Midtrans)
Route::post('/midtrans/callback', [MidtransController::class, 'callback'])->name('midtrans.callback');

// Autentikasi (Guest / Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout, Cetak Invoice & Cek Status Midtrans (Semua pengguna login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/pesanan/{pesanan}/invoice', [PesananController::class, 'invoice'])->name('pesanan.invoice');
    Route::get('/pembayaran/{pembayaran}/cek-status', [MidtransController::class, 'cekStatus'])->name('midtrans.cekStatus');
});

// Halaman Khusus Pelanggan (role:pelanggan)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesan', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');

    // Pembayaran Online Midtrans (DP 50% & Pelunasan 50%)
    Route::post('/pembayaran/{pembayaran}/snap-token', [MidtransController::class, 'buatSnapToken'])->name('midtrans.snapToken');

    // Ulasan Pembeli
    Route::get('/ulasan-saya', [UlasanController::class, 'index'])->name('ulasan.index');
    Route::post('/pesanan/{pesanan}/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
});

// Halaman Khusus Admin (role:admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan.index');
    Route::patch('/pesanan/{pesanan}/harga', [AdminController::class, 'tetapkanHarga'])->name('pesanan.tetapkanHarga');
    Route::patch('/pesanan/{pesanan}/status', [AdminController::class, 'ubahStatusPesanan'])->name('pesanan.ubahStatus');
    Route::patch('/pembayaran/{pembayaran}/verifikasi', [AdminController::class, 'verifikasiPembayaran'])->name('pembayaran.verifikasi');
    Route::patch('/pembayaran/{pembayaran}/tolak', [AdminController::class, 'tolakPembayaran'])->name('pembayaran.tolak');

    // Data Master #1: Produk & Stok
    Route::resource('produk', ProdukController::class)->except(['show']);
    Route::patch('/produk/{produk}/stok', [ProdukController::class, 'updateStok'])->name('produk.updateStok');

    // Data Master #2: Finishing Kayu
    Route::resource('finishing', FinishingController::class)->except(['show', 'create', 'edit']);

    // Data Master #3: Pengguna
    Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);

    // Pengeluaran Usaha (untuk hitung Laba Bersih)
    Route::resource('pengeluaran', PengeluaranController::class)->except(['show', 'create', 'edit']);

    // Ulasan Pembeli
    Route::get('/ulasan', [UlasanController::class, 'adminIndex'])->name('ulasan.index');
    Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');

    // Laporan Penjualan, Pengeluaran & Laba Bersih + Export CSV/PDF
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/export-csv', [AdminController::class, 'exportCsv'])->name('laporan.csv');
    Route::get('/laporan/export-pdf', [AdminController::class, 'exportPdf'])->name('laporan.pdf');
});
