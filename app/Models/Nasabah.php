<?php

namespace App\Models; // KUNCI KEDUA: Pastikan folder dan baris ini sama persis huruf besar kecilnya!

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database secara manual agar aman
    protected $table = 'nasabah';

    /**
     * Kolom yang boleh diisi otomatis oleh PenarikanController
     */
    protected $fillable = [
        'user_id',
        'alamat',
        'no_hp',
        'saldo_sekarang'
    ];

    /**
     * Relasi balik ke model User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}