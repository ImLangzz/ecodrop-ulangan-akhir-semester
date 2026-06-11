<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SetoranSampah;
use App\Models\Nasabah;
use Illuminate\Support\Facades\DB;

class ValidasiSetoranController extends Controller
{
    public function index()
    {
        // KUNCI: Kita hapus try-catch-nya agar kalau ada ketidakcocokan kolom di database,
        // Laravel akan langsung memunculkan layar merah eror yang jujur.
        $setoran = SetoranSampah::orderBy('created_at', 'desc')->get();
        
        return view('admin.verifikasi_index', compact('setoran'));
    }

    public function konfirmasi($id)
    {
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
    }

    public function tolak($id)
    {
        $setoran = SetoranSampah::findOrFail($id);
        if ($setoran->status == 'pending') {
            $setoran->status = 'ditolak';
            $setoran->save();
        }
        return redirect()->back()->with('status', 'Setoran ditolak.');
    }

    public function destroy($id)
    {
        $setoran = SetoranSampah::findOrFail($id);
        $setoran->delete();
        
        return redirect()->back()->with('status', 'Data antrean setoran berhasil dihapus!');
    }

    public function resetId()
    {
        DB::table('setoran_sampah')->delete();
        DB::statement('ALTER TABLE setoran_sampah AUTO_INCREMENT = 1');
        
        return redirect()->back()->with('status', 'Semua data antrean dibersihkan. ID TRX berhasil di-reset ke angka 1!');
    }
}