<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// === BEGIN ABSENSI KEMENAG ROUTES ===
use App\Http\Controllers\AbsensiPublicController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminKegiatanController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminPegawaiController;

// 1. Halaman & API Publik (Form Absensi Peserta)
Route::get('/absen/{kode}', [AbsensiPublicController::class, 'showForm'])->name('absensi.form');
Route::get('/api/pegawai/lookup/{nip}', [AbsensiPublicController::class, 'lookupPegawai'])->name('absensi.lookup');
Route::post('/api/absen/{kode}', [AbsensiPublicController::class, 'store'])->name('absensi.store');

// 2. Autentikasi Admin (Login & Logout)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
});

// 3. Panel Admin & API (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin_absensi'))->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Manajemen Kegiatan
    Route::get('/api/kegiatan', [AdminKegiatanController::class, 'index']);
    Route::post('/api/kegiatan', [AdminKegiatanController::class, 'store']);
    Route::put('/api/kegiatan/{kegiatan}', [AdminKegiatanController::class, 'update']);
    Route::patch('/api/kegiatan/{kegiatan}/toggle-option', [AdminKegiatanController::class, 'toggleOption']);
    Route::patch('/api/kegiatan/{kegiatan}/toggle-status', [AdminKegiatanController::class, 'toggleStatus']);
    Route::delete('/api/kegiatan/{kegiatan}', [AdminKegiatanController::class, 'destroy']);

    // Manajemen Pegawai & Impor XLSX
    Route::get('/api/pegawai', [AdminPegawaiController::class, 'index']);
    Route::post('/api/pegawai', [AdminPegawaiController::class, 'store']);
    Route::put('/api/pegawai/{pegawai}', [AdminPegawaiController::class, 'update']);
    Route::delete('/api/pegawai/{pegawai}', [AdminPegawaiController::class, 'destroy']);
    Route::post('/api/pegawai/bulk-delete', [AdminPegawaiController::class, 'bulkDelete']);
    Route::post('/api/pegawai/import', [AdminPegawaiController::class, 'importBatch']);

    // Laporan Kehadiran
    Route::get('/api/laporan/{kegiatan}', [AdminLaporanController::class, 'show']);
});
// === END ABSENSI KEMENAG ROUTES ===
