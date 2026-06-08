<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetoranSampah extends Model
{
    use HasFactory;

    protected $table = 'setoran_sampah';

    // AMAN: Hanya kolom-kolom ini yang boleh diisi dari input form form user.
    // Kolom 'status' sengaja tidak dimasukkan agar tidak bisa di-bypass menjadi 'approved' oleh user jail.
    protected $fillable = [
        'nasabah_id',
        'kategori_sampah_id',
        'berat_kg',
        'total_harga',
        'tanggal_setor',
    ];

    public function kategoriSampah()
    {
        return $this->belongsTo(KategoriSampah::class, 'kategori_sampah_id')->withDefault([
            'nama_kategori' => 'Tidak Diketahui',
            'harga_per_kg' => 0
        ]);
    }
}