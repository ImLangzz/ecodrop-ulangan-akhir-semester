<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabah';

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Daftarkan no_hp di sini agar tidak terkena Mass Assignment Error
    protected $fillable = [
        'user_id',
        'saldo_sekarang',
        'alamat',
        'no_hp', // <--- Wajib ada di sini
    ];
}