<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\RuangDentalController;

Route::get('/', fn() => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    // Barang
    Route::get('/barang/search', [BarangController::class, 'search'])->name('barang.search');
    Route::post('/barang/{barang}/adjustment', [BarangController::class, 'adjustment'])
        ->middleware('role:super-admin,admin-gudang')
        ->name('barang.adjustment');
    Route::resource('barang', BarangController::class);

    // Stok Masuk
    Route::resource('stok-masuk', StokMasukController::class)->only(['index', 'store', 'destroy']);

    // Stok Keluar
    Route::resource('stok-keluar', StokKeluarController::class)->only(['index', 'store', 'destroy']);

    // Mutasi Stok
    Route::get('/mutasi', [MutasiStokController::class, 'index'])->name('mutasi.index');

    // Master Data
    Route::middleware('role:super-admin,admin-gudang')->group(function () {
        Route::resource('kategori', KategoriController::class)->except(['show', 'create', 'edit']);
        Route::resource('satuan', SatuanController::class)->except(['show', 'create', 'edit']);
        Route::resource('supplier', SupplierController::class)->except(['show', 'create', 'edit']);
        Route::resource('cabang', CabangController::class)->except(['show', 'create', 'edit']);
        Route::resource('ruang-dental', RuangDentalController::class)->except(['show', 'create', 'edit']);
    });

    // Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/stok', [LaporanController::class, 'stok'])->name('stok');
        Route::get('/masuk', [LaporanController::class, 'masuk'])->name('masuk');
        Route::get('/keluar', [LaporanController::class, 'keluar'])->name('keluar');
        Route::get('/export/stok/pdf', [LaporanController::class, 'exportStokPdf'])->name('export-stok-pdf');
        Route::get('/export/masuk/pdf', [LaporanController::class, 'exportMasukPdf'])->name('export-masuk-pdf');
        Route::get('/export/keluar/pdf', [LaporanController::class, 'exportKeluarPdf'])->name('export-keluar-pdf');
        Route::get('/export/stok/excel', [LaporanController::class, 'exportStokExcel'])->name('export-stok-excel');
        Route::get('/export/masuk/excel', [LaporanController::class, 'exportMasukExcel'])->name('export-masuk-excel');
        Route::get('/export/keluar/excel', [LaporanController::class, 'exportKeluarExcel'])->name('export-keluar-excel');
    });

    // Administrasi (Super Admin Only)
    Route::middleware('role:super-admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);
        Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
    });
});
