<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SetoranSampah;
use App\Models\Nasabah;

class ValidasiSetoranController extends Controller
{
    public function index()
    {
        try {
            $setoran = SetoranSampah::orderBy('created_at', 'desc')->get();
        } catch (\Exception $e) {
            $setoran = collect([]);
        }
        
        return view('admin.verifikasi_index', compact('setoran'));
    }

    public function konfirmasi($id)
    {
        try {
            $setoran = SetoranSampah::findOrFail($id);
            
            if ($setoran->status == 'pending') {
                $setoran->status = 'disetujui';
                $setoran->save();

                $nasabah = Nasabah::where('id', $setoran->nasabah_id)->first();
                if ($nasabah) {
                    $nasabah->saldo_sekarang += $setoran->total_harga;
                    $nasabah->save();
                }
            }
            return redirect()->back()->with('status', 'Setoran berhasil disetujui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses data.');
        }
    }

    public function tolak($id)
    {
        try {
            $setoran = SetoranSampah::findOrFail($id);

            if ($setoran->status == 'pending') {
                $setoran->status = 'ditolak';
                $setoran->save();
            }
            return redirect()->back()->with('status', 'Setoran berhasil ditolak!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses data.');
        }
    }
}