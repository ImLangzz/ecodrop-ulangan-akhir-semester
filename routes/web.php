<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriSampahController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValidasiSetoranController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\PenarikanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    
    // --- DASHBOARD (ADMIN & CUSTOMER) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- FITUR PROFIL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- FITUR KATEGORI SAMPAH (ADMIN) ---
    Route::get('/admin/kategori', [KategoriSampahController::class, 'index'])->name('admin.kategori');
    Route::get('/admin/kategori/create', [KategoriSampahController::class, 'create'])->name('admin.kategori.create');
    Route::post('/admin/kategori', [KategoriSampahController::class, 'store'])->name('admin.kategori.store');
    Route::get('/admin/kategori/{id}/edit', [KategoriSampahController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('/admin/kategori/{id}', [KategoriSampahController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriSampahController::class, 'destroy'])->name('admin.kategori.destroy');

    // --- FITUR VALIDASI SETORAN (ADMIN) ---
    Route::get('/admin/validasi-setoran', [ValidasiSetoranController::class, 'index'])->name('admin.validasi.index');
    Route::post('/admin/validasi-setoran/{id}/konfirmasi', [ValidasiSetoranController::class, 'konfirmasi'])->name('admin.validasi.konfirmasi');
    Route::post('/admin/validasi-setoran/{id}/tolak', [ValidasiSetoranController::class, 'tolak'])->name('admin.validasi.tolak');
    Route::delete('/admin/validasi-setoran/{id}/hapus', [ValidasiSetoranController::class, 'destroy'])->name('admin.validasi.destroy');
    Route::post('/admin/validasi-setoran/reset-total', [ValidasiSetoranController::class, 'resetId'])->name('admin.validasi.reset');

    // --- FITUR AJUKAN SETOR SAMPAH (CUSTOMER) ---
    Route::get('/customer/setor', [SetoranController::class, 'create'])->name('customer.setor.create');
    Route::post('/customer/setor', [SetoranController::class, 'store'])->name('customer.setor.store');

    // --- FITUR PENCAIRAN SALDO (CUSTOMER) ---
    Route::get('/customer/tarik', [PenarikanController::class, 'create'])->name('customer.tarik.create');
    Route::post('/customer/tarik', [PenarikanController::class, 'store'])->name('customer.tarik.store');
});

require __DIR__.'/auth.php';