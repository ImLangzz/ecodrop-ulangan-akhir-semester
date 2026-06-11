<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetoranSampah extends Model
{
    use HasFactory;

    protected $table = 'setoran_sampah';

    protected $fillable = [
        'nasabah_id',
        'kategori_sampah_id',
        'berat_kg', 
        'total_harga',
        'status',
        'tanggal_setor', // <--- Wajib ditambahkan di sini
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriSampah::class, 'kategori_sampah_id');
    }
}