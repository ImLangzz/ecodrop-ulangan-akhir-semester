<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SetoranSampah;
use App\Models\KategoriSampah;
use App\Models\Nasabah;
use Illuminate\Support\Facades\Auth;

class SetoranController extends Controller
{
    public function create() 
    {
        // Mengambil semua kategori untuk ditampilkan di menu select dropdown
        $kategori = KategoriSampah::all();
        return view('customer.setoran_create', compact('kategori'));
    }

    public function store(Request $request) 
    {
        // AMAN: Validasi ketat. Menggunakan 'numeric' agar mendukung desimal (ex: 1.5 kg)
        // dan 'exists' untuk memastikan ID Kategori benar-benar ada di database
        $request->validate([
            'kategori_sampah_id' => 'required|exists:kategori_sampah,id', 
            'berat_kg'           => 'required|numeric|min:0.1'
        ], [
            // Kustom pesan error bahasa Indonesia agar user tidak bingung
            'kategori_sampah_id.exists' => 'Kategori sampah tidak valid atau tidak ditemukan!',
            'berat_kg.numeric'          => 'Berat sampah harus berupa angka / desimal!',
            'berat_kg.min'              => 'Berat sampah minimal adalah 0.1 kg!'
        ]);
        
        // Mengamankan data dompet nasabah, buat otomatis jika belum terdaftar
        $nasabah = Nasabah::firstOrCreate(
            ['user_id' => Auth::id()], 
            [
                'alamat' => '-', 
                'no_hp' => '-', 
                'saldo_sekarang' => 0
            ]
        );
        
        // Mencari kategori berdasarkan input yang sudah tervalidasi aman
        $kategoriSampah = KategoriSampah::findOrFail($request->kategori_sampah_id);
        
        // Hitung total harga berdasarkan rumus Matematika: Berat x Harga per Kg
        $totalHarga = $request->berat_kg * $kategoriSampah->harga_per_kg;

        // Menyimpan data ke database dengan status 'pending' (Menunggu approval admin)
        SetoranSampah::create([
            'nasabah_id'         => $nasabah->id,
            'kategori_sampah_id' => $request->kategori_sampah_id,
            'berat_kg'           => $request->berat_kg,
            'total_harga'        => $totalHarga,
            'status'             => 'pending',
            'tanggal_setor'      => now(),
        ]);

        // Mengarahkan kembali ke dashboard dengan alert sukses bawaan Tailwind
        return redirect()->route('dashboard')->with('status', 'Pengajuan setoran berhasil dikirim! Menunggu pihak Admin melakukan validasi timbangan.');
    }
}