<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KategoriSampah;
use App\Models\SetoranSampah;
use App\Models\Nasabah;

class SetoranController extends Controller
{
    public function create()
    {
        $kategori = KategoriSampah::all();
        return view('customer.setoran_create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $tableKategori = (new KategoriSampah())->getTable();

        $request->validate([
            'kategori_sampah_id' => 'required|exists:' . $tableKategori . ',id',
            'berat' => 'required|numeric|min:0.1',
        ]);

        $user = Auth::user();
        
        // 1. Cari data nasabah berdasarkan user_id yang sedang login
        $nasabah = Nasabah::where('user_id', $user->id)->first();

        // FIX FINAL: Menyisipkan nilai default '-' untuk alamat dan no_hp agar lolos dari jeratan MySQL
        if (!$nasabah) {
            $nasabah = Nasabah::create([
                'user_id' => $user->id,
                'saldo_sekarang' => 0, 
                'alamat' => '-', 
                'no_hp' => '-', // <--- Mengisi kolom no_hp dengan strip sementara
            ]);
        }

        $kategori = KategoriSampah::findOrFail($request->kategori_sampah_id);
        $totalHarga = $request->berat * $kategori->harga_per_kg;

        // 2. Menyimpan data setoran menggunakan id nasabah yang sudah terbuat
        SetoranSampah::create([
            'nasabah_id' => $nasabah->id, 
            'kategori_sampah_id' => $request->kategori_sampah_id,
            'berat_kg' => $request->berat, 
            'total_harga' => $totalHarga,
            'status' => 'pending', 
            'tanggal_setor' => now(), 
        ]);

        return redirect()->route('dashboard')->with('status', 'Setoran sampah berhasil diajukan! Menunggu konfirmasi admin.');
    }
}