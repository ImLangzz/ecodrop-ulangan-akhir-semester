<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriSampah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin
        User::create([
            'name' => 'Admin EcoDrop',
            'email' => 'admin@ecodrop.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Membuat Data Kategori Sampah
        KategoriSampah::insert([
            ['nama_kategori' => 'Plastik', 'harga_per_kg' => 2500, 'deskripsi' => 'Botol, gelas plastik, kantong kresek'],
            ['nama_kategori' => 'Kardus/Kertas', 'harga_per_kg' => 1500, 'deskripsi' => 'Kardus bekas, buku, koran'],
            ['nama_kategori' => 'Logam/Besi', 'harga_per_kg' => 3500, 'deskripsi' => 'Kaleng, besi rongsokan'],
        ]);
    }
}