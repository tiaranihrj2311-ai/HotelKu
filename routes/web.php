<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\KamarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AdminKamarController;
use App\Http\Middleware\IsAdmin; // PENTING: Panggil satpam admin di sini!

// ==========================================
// 1. HALAMAN AWAL (WELCOME) - Tampil pertama kali
// ==========================================
Route::get('/', function () {
    // Ambil data kamar (urutkan atau filter sesuai keinginan, misalnya yang statusnya tersedia)
    $kamars = \App\Models\Kamar::all(); 
    
    // Ambil data layanan
    $layanans = \App\Models\Layanan::all();

    // Kirim kedua data tersebut ke halaman welcome
    return view('welcome', compact('kamars', 'layanans'));
});

// ==========================================
// 2. AREA AUTENTIKASI (LOGIN & LOGOUT)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'prosesRegister']);

// ==========================================
// 3. AREA FRONTEND (PENGUNJUNG UMUM) - Boleh lihat tanpa login
// ==========================================
Route::get('/kamar', [FrontEndController::class, 'index']);

// ==========================================
// 4. AREA WAJIB LOGIN (KHUSUS TAMU)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // --- TAMU: PROSES RESERVASI ---
    Route::get('/reservasi/{id_kamar}', [FrontEndController::class, 'showPesanForm']);
    Route::post('/reservasi/{id_kamar}', [FrontEndController::class, 'prosesPesan']);

    // --- TAMU: RIWAYAT PESANAN (Sekarang aman di sini) ---
    Route::get('/riwayat', [FrontEndController::class, 'riwayat']);

});

// ==========================================
// 5. AREA KHUSUS ADMIN (WAJIB LOGIN & HARUS ADMIN)
// ==========================================
Route::middleware(['auth', IsAdmin::class])->group(function () {

    // --- ADMIN: DASHBOARD ---
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // --- ADMIN: MANAJEMEN RESERVASI ---
    Route::get('/admin/reservasi', [ReservasiController::class, 'index']);
    Route::post('/admin/reservasi/{id}/konfirmasi', [ReservasiController::class, 'konfirmasi']);
    Route::get('/admin/reservasi/{id}', [ReservasiController::class, 'show']);
    Route::post('/admin/reservasi/{id}/layanan', [ReservasiController::class, 'tambahLayanan']);
    Route::post('/admin/reservasi/{id}/bayar', [ReservasiController::class, 'prosesBayar']);
    Route::post('/admin/reservasi/{id}/checkout', [ReservasiController::class, 'checkout']);
    Route::get('/admin/reservasi/{id}/cetak', [ReservasiController::class, 'cetakInvoice']);
    
    // --- ADMIN: MANAJEMEN DATA KAMAR ---
    Route::get('/admin/kamar', [AdminKamarController::class, 'index']);
    Route::post('/admin/kamar', [AdminKamarController::class, 'store']);
    Route::post('/admin/kamar/{id}/status', [AdminKamarController::class, 'updateStatus']);
    Route::delete('/admin/kamar/{id}', [AdminKamarController::class, 'destroy']);

    // --- ADMIN: MANAJEMEN LAYANAN ---
    Route::get('/admin/layanan', [LayananController::class, 'index']);
    Route::post('/admin/layanan', [LayananController::class, 'store']);
    Route::post('/admin/layanan/{id}/toggle', [LayananController::class, 'toggle']);
    Route::delete('/admin/layanan/{id}', [LayananController::class, 'destroy']);

});