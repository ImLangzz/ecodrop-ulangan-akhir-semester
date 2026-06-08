<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SetoranSampah;
use App\Models\Nasabah;
use App\Models\User;

class VerifikasiSetoranController extends Controller
{
    public function index()
    {
        // Mengambil semua setoran yang statusnya masih 'pending'
        $setorans = SetoranSampah::where('status', 'pending')->orderBy('created_at', 'asc')->get();
        
        // Memanggil file view di dalam folder admin bernama verifikasi_index
        return view('admin.verifikasi_index', compact('setorans'));
    }

    public function approve($id)
    {
        $setoran = SetoranSampah::findOrFail($id);

        if ($setoran->status == 'pending') {
            
            // Cari data dompet nasabah dengan sistem pengaman ganda
            $nasabah = Nasabah::where('id', $setoran->nasabah_id)
                              ->orWhere('user_id', $setoran->nasabah_id)
                              ->first();

            if (!$nasabah) {
                return redirect()->back()->with('error', 'Gagal memverifikasi! Data profil dompet nasabah tidak ditemukan.');
            }

            // Update status setoran
            $setoran->status = 'approved';
            $setoran->save();

            // Tambahkan nominal ke saldo nasabah
            $nasabah->saldo_sekarang += $setoran->total_harga;
            $nasabah->save();

            return redirect()->back()->with('status', 'Setoran berhasil disetujui! Saldo sebesar Rp ' . number_format($setoran->total_harga, 0, ',', '.') . ' telah dikirim.');
        }

        return redirect()->back()->with('error', 'Berkas setoran ini sudah pernah diproses.');
    }
}