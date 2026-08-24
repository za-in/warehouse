<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\AuthViewController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// RUTE UTAMA & GUEST
// =========================================================================
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('home.main');
});

require __DIR__ . '/auth.php';

Route::middleware('guest')->group(function () {
    // Auth Routes
    Route::get('login', [AuthViewController::class, 'showLogin'])->name('login');
    Route::get('register', [AuthViewController::class, 'showRegister'])->name('register');
    Route::get('forgot-password', [AuthViewController::class, 'showForgotPassword'])->name('password.request');
    Route::get('reset-password/{token}', [AuthViewController::class, 'showResetPassword'])->name('password.reset');

    Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');

    // Landing Page Routes
    Route::prefix('home')->name('home.')->group(function () {
        Route::get('/', function () { return view('home.main'); })->name('main');
        Route::get('/products', function () { return view('home.products'); })->name('products');
        Route::get('/divisions', function () { return view('home.divisions'); })->name('divisions');
        Route::get('/facilities', function () { return view('home.facilities'); })->name('facilities');
        Route::get('/career', function () { return view('home.career'); })->name('career');
        Route::get('/contact', function () { return view('home.contact'); })->name('contact');
        Route::get('/gallery', function () { return view('home.galleries'); })->name('gallery');
    });
});

// =========================================================================
// AUTHENTICATED ROUTES
// =========================================================================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // 1. SUPERVISOR
    Route::middleware(['role:supervisor'])->prefix('supervisor')->name('supervisor.')->group(function () {
        // Rute Multi-Page Baru
        Route::get('/dashboard', [DashboardController::class, 'supervisorDashboard'])->name('index');
        Route::get('/approval-masuk', [DashboardController::class, 'spvApprovalMasuk'])->name('approval_masuk');
        Route::get('/approval-keluar', [DashboardController::class, 'spvApprovalKeluar'])->name('approval_keluar');
        Route::get('/master-rak', [DashboardController::class, 'spvMasterRak'])->name('master_rak');
        Route::get('/monitoring-stok', [DashboardController::class, 'spvMonitoringStok'])->name('monitoring_stok');
        Route::get('/log-aktivitas', [DashboardController::class, 'spvLogAktivitas'])->name('log_aktivitas');
        
        // Persetujuan Barang Masuk & Keluar
        Route::post('/approve-masuk/{id}', [DashboardController::class, 'spvApproveMasuk'])->name('approve_masuk');
        Route::post('/reject-masuk/{id}', [DashboardController::class, 'spvRejectMasuk'])->name('reject_masuk');
        Route::post('/approve-keluar/{id}', [DashboardController::class, 'spvApproveKeluar'])->name('approve_keluar');
        Route::post('/reject-keluar/{id}', [DashboardController::class, 'spvRejectKeluar'])->name('reject_keluar');
        
        // Cetak Laporan
        Route::get('/cetak-stok-pdf', [DashboardController::class, 'spvCetakPDF'])->name('cetak_pdf');
        
        // CRUD Master Rak
        Route::post('/rak', [DashboardController::class, 'spvStoreRak'])->name('rak.store');
        Route::put('/rak/{id}', [DashboardController::class, 'spvUpdateRak'])->name('rak.update');
        Route::delete('/rak/{id}', [DashboardController::class, 'spvDeleteRak'])->name('rak.delete');
    });

    // 2. FOREMAN
    Route::middleware(['role:foreman'])->prefix('foreman')->name('foreman.')->group(function () {
        // Rute Multi-Page
        Route::get('/dashboard', [DashboardController::class, 'foremanDashboard'])->name('dashboard');
        Route::get('/input-barang', [DashboardController::class, 'foremanInputBarang'])->name('input_barang');
        Route::get('/penentuan-lokasi', [DashboardController::class, 'foremanPenentuanLokasi'])->name('penentuan_lokasi');
        Route::get('/request-keluar', [DashboardController::class, 'foremanRequestKeluar'])->name('request_keluar');
        Route::get('/master-barang', [DashboardController::class, 'foremanMasterBarang'])->name('master_barang');
        Route::get('/riwayat-barang', [DashboardController::class, 'foremanRiwayatBarang'])->name('riwayat');
        
        // Aksi Manajemen Master Barang
        Route::post('/master-barang/store', [DashboardController::class, 'storeBarangManual'])->name('master_barang.store');
        Route::put('/master-barang/update/{id}', [DashboardController::class, 'updateBarangManual'])->name('master_barang.update');
        Route::delete('/master-barang/delete/{id}', [DashboardController::class, 'deleteBarangManual'])->name('master_barang.delete');
        
        // Aksi Input Barang (Jika ada)
        Route::post('/input-barang/simpan', [DashboardController::class, 'foremanSimpanBarangMasuk'])->name('input_barang.simpan');
        
        // PERBAIKAN DI SINI: Hapus '/foreman' pada URL dan 'foreman.' pada name()
        Route::post('/revisi-masuk/{id}', [DashboardController::class, 'foremanRevisiBarangMasuk'])->name('revisi_masuk');
        Route::post('/revisi-keluar/{id}', [DashboardController::class, 'foremanRevisiBarangKeluar'])->name('revisi_keluar');
        
        // Aksi Plotting Rak
        Route::post('/penentuan-lokasi/simpan/{id}', [DashboardController::class, 'simpanPlottingRak'])->name('penataan.simpan');
        
        // Aksi Request Keluar
        Route::post('/request-keluar/kirim', [DashboardController::class, 'foremanKirimRequestKeluar'])->name('request_keluar.kirim');
    });
    // 3. OPERATOR
Route::middleware(['role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'operatorDashboard'])->name('dashboard');
    Route::get('/tugas-penempatan', [DashboardController::class, 'opTugasPenempatan'])->name('tugas_penempatan');
    Route::get('/tugas-pengeluaran', [DashboardController::class, 'opTugasPengeluaran'])->name('tugas_pengeluaran');
    Route::get('/riwayat-tugas', [DashboardController::class, 'opRiwayatTugas'])->name('riwayat_tugas');
    
    // Aksi
    Route::post('/konfirmasi-penempatan/{id}', [DashboardController::class, 'opKonfirmasiPenempatan'])->name('konfirmasi_penempatan');
    Route::post('/penempatan/rak-penuh/{id}', [DashboardController::class, 'opRakPenuh'])->name('rak_penuh');
    Route::post('/konfirmasi-pengeluaran/{id}', [DashboardController::class, 'opKonfirmasiPengeluaran'])->name('konfirmasi_pengeluaran');
});

  // 4. MANAGER PPC
    Route::middleware(['role:manager_ppc'])->prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'managerDashboard'])->name('dashboard');
        Route::get('/laporan-masuk', [DashboardController::class, 'managerLaporanMasuk'])->name('laporan_masuk');
        Route::get('/laporan-keluar', [DashboardController::class, 'managerLaporanKeluar'])->name('laporan_keluar');
        Route::get('/laporan-stok', [DashboardController::class, 'managerLaporanStok'])->name('laporan_stok');
        
        // Cetak Laporan (Aksi PDF)
        Route::get('/cetak-pdf', [DashboardController::class, 'managerCetakPDF'])->name('cetak_pdf');
    });
});