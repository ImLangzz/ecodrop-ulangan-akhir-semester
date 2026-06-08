<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{SetoranSampah, Nasabah};

class AdminSetoranController extends Controller
{
    public function index()
    {
        // Hanya menampilkan setoran yang berstatus 'pending'
        $setoran = SetoranSampah::with(['nasabah.user', 'kategoriSampah'])
            ->where('status', 'pending')
            ->latest()
            ->get();
            
        return view('admin.validasi_setoran', compact('setoran'));
    }

    public function konfirmasi($id)
    {
        $setoran = SetoranSampah::findOrFail($id);
        
        // 1. Ubah status setoran menjadi disetujui
        $setoran->update([
            'status' => 'disetujui'
        ]);

        // 2. Ambil data dompet nasabah terkait, lalu tambahkan saldonya sekarang!
        $nasabah = Nasabah::find($setoran->nasabah_id);
        $nasabah->increment('saldo_sekarang', $setoran->total_harga);
        
        $namaNasabah = $setoran->nasabah->user->name ?? 'Anonim';
        
        return redirect()->route('admin.setoran.index')->with('status', 'Setoran milik ' . $namaNasabah . ' berhasil disetujui! Saldo nasabah telah bertambah.');
    }
}