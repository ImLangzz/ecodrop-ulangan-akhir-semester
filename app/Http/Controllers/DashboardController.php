<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\SetoranSampah;
use App\Models\KategoriSampah;
use App\Models\Nasabah;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data user yang sedang login saat ini
        $user = Auth::user();

        // 1. JIKA USER ADALAH ADMIN
        // Sesuaikan dengan nama kolom role Anda di tabel users (misal: is_admin == 1, atau role == 'admin')
        if ($user->is_admin == 1 || $user->role == 'admin') {
            
            // Ambil hitungan data untuk komponen counter statistik admin
            $totalWarga = User::where('is_admin', 0)->count();
            $antreanSetoran = SetoranSampah::where('status', 'pending')->count();
            $totalKategori = KategoriSampah::count();

            // Mengarahkan ke file view admin Anda
            return view('admin.dashboard', compact('totalWarga', 'antreanSetoran', 'totalKategori'));
        }

        // 2. JIKA USER ADALAH CUSTOMER / NASABAH
        // Ambil atau buat otomatis data dompet nasabah agar tidak error null
        $nasabah = Nasabah::firstOrCreate(
            ['user_id' => $user->id],
            ['alamat' => '-', 'no_hp' => '-', 'saldo_sekarang' => 0]
        );

        // Ambil riwayat setoran milik nasabah ini saja untuk ditampilkan di tabelnya
        $riwayatSetoran = SetoranSampah::where('nasabah_id', $nasabah->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Mengarahkan ke file view customer/nasabah Anda
        return view('dashboard', compact('nasabah', 'riwayatSetoran'));
    }
}