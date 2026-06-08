<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSampah extends Model
{
    use HasFactory;

    // Mengunci nama tabel database agar sinkron
    protected $table = 'kategori_sampah';

    // Kolom wajib yang diizinkan untuk diisi data baru
    protected $fillable = [
        'nama_kategori',
        'harga_per_kg',
        'deskripsi'
    ];
}