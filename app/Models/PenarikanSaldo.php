<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenarikanSaldo extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit agar Laravel tidak kebingungan dengan bahasa Indonesia
    protected $table = 'penarikan_saldos';

    // Kolom yang diizinkan untuk diisi data
    protected $fillable = [
        'nasabah_id',
        'nominal',
        'status',
    ];

    /**
     * Relasi ke model Nasabah (Setiap penarikan dimiliki oleh satu nasabah)
     */
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'nasabah_id');
    }
}