<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\KategoriSampahController;
use App\Http\Controllers\VerifikasiSetoranController;

// Halaman Depan Sebelum Login
Route::get('/', function () {
    return view('welcome');
});

// Sistem Autentikasi Terpusat EcoDrop (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute Tampilan Dashboard Utama
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // [CUSTOMER] Fitur Setor Sampah
    Route::get('/setoran/buat', [SetoranController::class, 'create'])->name('setoran.create');
    Route::post('/setoran/simpan', [SetoranController::class, 'store'])->name('setoran.store');

    // [CUSTOMER] Fitur Penarikan Saldo 
    Route::get('/penarikan/buat', [PenarikanController::class, 'create'])->name('penarikan.create');
    Route::post('/penarikan/simpan', [PenarikanController::class, 'store'])->name('penarikan.store');

    // [ADMIN] Fitur Kelola Kategori Barang Sampah Komoditas (Lengkap dengan Edit & Delete)
    Route::get('/admin/kategori', [KategoriSampahController::class, 'index'])->name('kategori.index');
    Route::get('/admin/kategori/buat', [KategoriSampahController::class, 'create'])->name('admin.kategori.create');
    Route::post('/admin/kategori/simpan', [KategoriSampahController::class, 'store'])->name('admin.kategori.store');
    Route::get('/admin/kategori/{id}/edit', [KategoriSampahController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('/admin/kategori/{id}', [KategoriSampahController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriSampahController::class, 'destroy'])->name('admin.kategori.destroy');

    // [ADMIN] Fitur Validasi / Verifikasi Timbangan Kiriman Warga
    Route::get('/admin/verifikasi-setoran', [VerifikasiSetoranController::class, 'index'])->name('admin.setoran.index');
    Route::post('/admin/verifikasi-setoran/{id}/setujui', [VerifikasiSetoranController::class, 'approve'])->name('admin.setoran.approve');

    // Pengaturan Profil Akun Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';