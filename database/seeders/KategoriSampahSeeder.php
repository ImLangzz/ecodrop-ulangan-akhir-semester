<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriSampah;

class KategoriSampahSeeder extends Seeder
{
    public function run()
    {
        // Mengisi data default agar aplikasi tidak kosong dan langsung bisa ditesting
        KategoriSampah::create([
            'nama_kategori' => 'Botol Plastik/PET',
            'harga_per_kg' => 3000
        ]);

        KategoriSampah::create([
            'nama_kategori' => 'Kardus & Kertas Bekas',
            'harga_per_kg' => 2000
        ]);

        KategoriSampah::create([
            'nama_kategori' => 'Kaleng / Logam',
            'harga_per_kg' => 5000
        ]);
    }
}