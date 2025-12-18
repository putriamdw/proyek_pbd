<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DataMasterController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;

// ===================== AUTHENTICATION =====================
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== DASHBOARD =====================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ===================== DATA MASTER =====================
Route::prefix('datamaster')->name('datamaster.')->group(function () {

    Route::get('/', [DataMasterController::class, 'index'])->name('index');

    // ROLE
    Route::prefix('role')->name('role.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('/{id}/show', [RoleController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('/{id}', [RoleController::class, 'update'])->name('update');
        Route::delete('/{id}', [RoleController::class, 'destroy'])->name('destroy');
    });

    // USER
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{id}', [UserController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });

    // SATUAN
    Route::prefix('satuan')->name('satuan.')->group(function () {
        Route::get('/', [SatuanController::class, 'index'])->name('index');
        Route::get('/create', [SatuanController::class, 'create'])->name('create');
        Route::post('/', [SatuanController::class, 'store'])->name('store');
        Route::get('/{id}', [SatuanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SatuanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SatuanController::class, 'update'])->name('update');
        Route::delete('/{id}', [SatuanController::class, 'destroy'])->name('destroy');
    });

    // BARANG
    Route::prefix('barang')->name('barang.')->group(function () {
        Route::get('/', [BarangController::class, 'index'])->name('index');
        Route::get('/create', [BarangController::class, 'create'])->name('create');
        Route::post('/', [BarangController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [BarangController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BarangController::class, 'update'])->name('update');
        Route::delete('/{id}', [BarangController::class, 'destroy'])->name('destroy');
        
    });

    // VENDOR
    Route::prefix('vendor')->name('vendor.')->group(function () {
        Route::get('/', [VendorController::class, 'index'])->name('index');
        Route::get('/create', [VendorController::class, 'create'])->name('create');
        Route::post('/', [VendorController::class, 'store'])->name('store');
        Route::get('/{id}', [VendorController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [VendorController::class, 'edit'])->name('edit');
        Route::put('/{id}', [VendorController::class, 'update'])->name('update');
        Route::delete('/{id}', [VendorController::class, 'destroy'])->name('destroy');
    });

    // MARGIN PENJUALAN
    Route::prefix('margin')->name('margin_penjualan.')->group(function () {
        Route::get('/', [MarginPenjualanController::class, 'index'])->name('index');
        Route::get('/create', [MarginPenjualanController::class, 'create'])->name('create');
        Route::post('/', [MarginPenjualanController::class, 'store'])->name('store');
        Route::get('/{id}', [MarginPenjualanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [MarginPenjualanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MarginPenjualanController::class, 'update'])->name('update');
        Route::delete('/{id}', [MarginPenjualanController::class, 'destroy'])->name('destroy');
    });   
});

Route::prefix('transaksi')->name('transaksi.')->group(function () {

    Route::get('/', [TransaksiController::class, 'index'])->name('index');

    Route::prefix('pengadaan')->name('pengadaan.')->group(function () {
        Route::get('/', [PengadaanController::class, 'index'])->name('index');
        Route::get('/create', [PengadaanController::class, 'create'])->name('create');
        Route::post('/store', [PengadaanController::class, 'store'])->name('store');
        Route::get('/{id}', [PengadaanController::class, 'show'])->name('show');
        Route::delete('/{id}', [PengadaanController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/add_barang', [PengadaanController::class, 'showAddBarangForm'])->name('add_barang');
        Route::post('/{id}/add_barang', [PengadaanController::class, 'addDetail'])->name('store_detail');
        Route::delete('/detail/{detailId}', [PengadaanController::class, 'deleteDetail'])->name('detail.delete');
        Route::post('/{id}/complete', [PengadaanController::class, 'complete'])->name('complete');
    });

        // PENERIMAAN
    Route::prefix('penerimaan')->name('penerimaan.')->group(function () {
        Route::get('/', [PenerimaanController::class, 'index'])->name('index');
        Route::get('/create', [PenerimaanController::class, 'create'])->name('create');
        Route::post('/store', [PenerimaanController::class, 'store'])->name('store');
        Route::get('/{id}', [PenerimaanController::class, 'show'])->name('show');
        Route::delete('/{id}', [PenerimaanController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/add_barang', [PenerimaanController::class, 'addDetail'])->name('add_barang');
        Route::post('/{id}/complete', [PenerimaanController::class, 'complete'])->name('complete');
    });

        // PENJUALAN
    Route::prefix('penjualan')->name('penjualan.')->group(function () {

        // Index & create
        Route::get('/', [PenjualanController::class, 'index'])->name('index');
        Route::get('/create', [PenjualanController::class, 'create'])->name('create');

        // Store penjualan baru
        Route::post('/store', [PenjualanController::class, 'store'])->name('store');

        // Store detail penjualan (AJAX / keranjang)
        Route::post('/detail/store', [PenjualanController::class, 'storeDetail'])->name('detail.store');

        // Show detail penjualan
        Route::get('/{id}', [PenjualanController::class, 'show'])->name('show');

        // Hapus penjualan
        Route::delete('/delete/{id}', [PenjualanController::class, 'destroy'])->name('destroy');

        // Hapus detail penjualan
        Route::delete('/detail/delete/{iddetail}', [PenjualanController::class, 'destroyDetail'])->name('detail.destroy');

        // Finalisasi penjualan
        Route::post('/finalize/{idpenjualan}', [PenjualanController::class, 'finalize'])->name('finalize');
    });

});

// KARTU STOK
Route::prefix('kartu-stok')->name('kartu_stok.')->group(function () {
    Route::get('/', [KartuStokController::class, 'index'])->name('index');
    Route::get('/{idbarang}', [KartuStokController::class, 'show'])->name('show');
});