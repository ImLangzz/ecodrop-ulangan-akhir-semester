<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Nasabah; // KUNCI UTAMA: Wajib tertulis persis seperti ini!

class PenarikanController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        
        // Mengambil atau otomatis membuat dompet nasabah jika belum ada di database
        $nasabah = Nasabah::firstOrCreate(
            ['user_id' => $user->id],
            ['alamat' => '-', 'no_hp' => '-', 'saldo_sekarang' => 0]
        );

        return view('customer.penarikan_create', compact('nasabah'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Ambil data dompet nasabah secara aman
        $nasabah = Nasabah::firstOrCreate(
            ['user_id' => $user->id],
            ['alamat' => '-', 'no_hp' => '-', 'saldo_sekarang' => 0]
        );
        
        $saldoSekarang = $nasabah->saldo_sekarang;

        // Validasi batasan saldo penarikan nasabah
        $request->validate([
            'nominal' => 'required|numeric|min:10000|max:' . $saldoSekarang,
            'metode'  => 'required|in:Tunai,Transfer Bank,E-Wallet'
        ], [
            'nominal.required' => 'Nominal penarikan uang wajib diisi!',
            'nominal.numeric'  => 'Nominal penarikan harus berupa angka!',
            'nominal.min'      => 'Minimal penarikan saldo adalah Rp 10.000!',
            'nominal.max'      => 'Saldo tabungan Anda tidak mencukupi untuk melakukan penarikan ini!'
        ]);

        // Eksekusi pengurangan nominal saldo nasabah
        $nasabah->saldo_sekarang -= $request->nominal;
        $nasabah->save();

        // Kembali ke dashboard utama dengan pesan sukses
        return redirect()->route('dashboard')->with('status', 'Penarikan uang sebesar Rp ' . number_format($request->nominal, 0, ',', '.') . ' via ' . $request->metode . ' berhasil diproses!');
    }
}