<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JastipController;

// 1. Halaman utama (Katalog)
Route::get('/', [JastipController::class, 'index']);

// 2. Aksi tambah ke keranjang
Route::get('/tambah-keranjang/{id}', [JastipController::class, 'tambahKeranjang']);

// 3. Halaman melihat isi keranjang & form checkout
Route::get('/keranjang', [JastipController::class, 'keranjang']);

// 4. Aksi hapus item dari keranjang
Route::get('/hapus-keranjang/{id}', [JastipController::class, 'hapusKeranjang']);

// 5. Mengubah jumlah item di keranjang
Route::post('/update-keranjang/{id}', [JastipController::class, 'updateKeranjang']);

// 6. Proses checkout (simpan dari session ke database)
Route::post('/checkout', [JastipController::class, 'prosesCheckout']);

// 7. Halaman pembayaran
Route::get('/pembayaran/{id}', [JastipController::class, 'pembayaran']);

// --- AREA PELANGGAN (Sistem Session) ---
Route::get('/login', [JastipController::class, 'formLogin']);
Route::post('/login', [JastipController::class, 'prosesLogin']);
Route::get('/logout', [JastipController::class, 'logout']);
// Halaman riwayat dan pelacakan pesanan
Route::get('/pesanan-saya', [JastipController::class, 'pesananSaya']);

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController; // Wajib dipanggil

// --- AREA ADMIN ---
// 1. Rute untuk Login & Logout (Tanpa Middleware)
Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::get('/admin/logout', [AuthController::class, 'logout']);

// 2. Rute Dashboard Admin (Dikunci dengan Middleware 'auth')
Route::prefix('admin')->middleware('auth')->group(function () {
    // Rute Pesanan
    Route::get('/pesanan', [AdminController::class, 'pesanan']);
    Route::post('/pesanan/{id}/status', [AdminController::class, 'updateStatus']);
    
    // Rute Produk (GET untuk menampilkan halaman, POST untuk menyimpan data baru)
    Route::get('/produk', [AdminController::class, 'produk']);
    Route::post('/produk', [AdminController::class, 'tambahProduk']); // <--- Ini yang tadi hilang
    
    // Rute Hapus Produk
    Route::delete('/produk/{id}', [AdminController::class, 'hapusProduk']);
});