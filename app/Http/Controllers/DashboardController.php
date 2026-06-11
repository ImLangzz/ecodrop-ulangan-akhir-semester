<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KategoriSampah;
use App\Models\SetoranSampah;
use App\Models\Nasabah;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Jika yang login adalah Admin
        if ($user->role === 'admin') {
            try {
                $totalWarga = User::where('role', '!=', 'admin')->count();
                $antreanSetoran = SetoranSampah::where('status', 'pending')->count();
                $totalKategori = KategoriSampah::count();
            } catch (\Exception $e) {
                $totalWarga = 0;
                $antreanSetoran = 0;
                $totalKategori = 0;
            }

            return view('admin.dashboard', compact('totalWarga', 'antreanSetoran', 'totalKategori'));
        }

        // 2. Jika yang login adalah Customer / Nasabah (Sesuai Gambar 3)
        try {
            $nasabah = Nasabah::where('user_id', $user->id)->first();
        } catch (\Exception $e) {
            $nasabah = null;
        }

        return view('customer.dashboard', compact('nasabah'));
    }
}