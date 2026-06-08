<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriSampah;

class KategoriSampahController extends Controller
{
    public function index()
    {
        // Mengambil semua data untuk dikirim ke kategori_index.blade.php
        $kategori = KategoriSampah::all();
        return view('admin.kategori_index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'harga_per_kg'  => 'required|numeric|min:0',
            'deskripsi'     => 'nullable|string'
        ]);

        KategoriSampah::create([
            'nama_kategori' => $request->nama_kategori,
            'harga_per_kg'  => $request->harga_per_kg,
            'deskripsi'     => $request->deskripsi
        ]);

        return redirect()->route('kategori.index')->with('status', 'Kategori barang baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = KategoriSampah::findOrFail($id);
        return view('admin.kategori_edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'harga_per_kg'  => 'required|numeric|min:0',
            'deskripsi'     => 'nullable|string'
        ]);

        $item = KategoriSampah::findOrFail($id);
        $item->update([
            'nama_kategori' => $request->nama_kategori,
            'harga_per_kg'  => $request->harga_per_kg,
            'deskripsi'     => $request->deskripsi
        ]);

        return redirect()->route('kategori.index')->with('status', 'Kategori barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = KategoriSampah::findOrFail($id);
        $item->delete();

        return redirect()->route('kategori.index')->with('status', 'Kategori barang berhasil dihapus!');
    }
}