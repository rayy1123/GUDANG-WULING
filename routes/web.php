<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PermintaanBarangController;
use App\Http\Controllers\NotifikasiController;


// ========================================
// HALAMAN WELCOME
// ========================================

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// ========================================
// LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');


    // ========================================
    // REGISTER
    // ========================================

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


// ========================================
// LOGOUT
// ========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// ROUTE KHUSUS ADMIN
// ========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ========================================
        // DASHBOARD ADMIN
        // ========================================

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');


        // ========================================
        // DATA BARANG
        // ========================================

        Route::resource('barang', BarangController::class)
            ->names('barang');


        // ========================================
        // BARANG MASUK
        // ========================================

        Route::get('/barang-masuk', [TransaksiController::class, 'masuk'])
            ->name('barang-masuk');

        Route::post('/barang-masuk', [TransaksiController::class, 'storeMasuk'])
            ->name('barang-masuk.store');


        // ========================================
        // BARANG KELUAR
        // ========================================

        Route::get('/barang-keluar', [TransaksiController::class, 'keluar'])
            ->name('barang-keluar');

        Route::post('/barang-keluar', [TransaksiController::class, 'storeKeluar'])
            ->name('barang-keluar.store');


        // ========================================
        // DATA CUSTOMER
        // ========================================

        Route::get('/customer', [AdminCustomerController::class, 'index'])
            ->name('customer.index');

        Route::get('/customer/{customer}', [AdminCustomerController::class, 'show'])
            ->name('customer.show');

        Route::get('/customer/{customer}/edit', [AdminCustomerController::class, 'edit'])
            ->name('customer.edit');

        Route::put('/customer/{customer}', [AdminCustomerController::class, 'update'])
            ->name('customer.update');

        Route::delete('/customer/{customer}', [AdminCustomerController::class, 'destroy'])
            ->name('customer.destroy');


        // ========================================
        // LAPORAN GUDANG
        // ========================================

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.pdf');

        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])
            ->name('laporan.excel');


        // ========================================
        // PERMINTAAN BARANG CUSTOMER
        // ========================================

        Route::get('/permintaan', [PermintaanBarangController::class, 'adminIndex'])
            ->name('permintaan.index');

        Route::put('/permintaan/{permintaan}/status', [PermintaanBarangController::class, 'updateStatus'])
            ->name('permintaan.status');


        // ========================================
        // NOTIFIKASI ADMIN
        // ========================================

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
            ->name('notifikasi.baca-semua');

        Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])
            ->name('notifikasi.baca');

    });


// ========================================
// ROUTE KHUSUS CUSTOMER
// ========================================

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // ========================================
        // DASHBOARD CUSTOMER
        // ========================================

        Route::get('/dashboard', [CustomerController::class, 'index'])
            ->name('dashboard');


        // ========================================
        // PROFIL CUSTOMER
        // ========================================

        Route::get('/profile', [CustomerController::class, 'profile'])
            ->name('profile');

        Route::put('/profile', [CustomerController::class, 'updateProfile'])
            ->name('profile.update');


        // ========================================
        // RIWAYAT PERMINTAAN CUSTOMER
        // ========================================

        Route::get('/riwayat', [CustomerController::class, 'riwayat'])
            ->name('riwayat');


        // ========================================
        // PERMINTAAN BARANG CUSTOMER
        // ========================================

        Route::get('/permintaan', [PermintaanBarangController::class, 'index'])
            ->name('permintaan.index');

        Route::get('/permintaan/create', [PermintaanBarangController::class, 'create'])
            ->name('permintaan.create');

        Route::post('/permintaan', [PermintaanBarangController::class, 'store'])
            ->name('permintaan.store');


        // ========================================
        // NOTIFIKASI CUSTOMER
        // ========================================

        Route::get('/notifikasi', [NotifikasiController::class, 'customerIndex'])
            ->name('notifikasi.index');

        Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
            ->name('notifikasi.baca-semua');

        Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])
            ->name('notifikasi.baca');

    });
