<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriSampah;

class AdminKategoriController extends Controller
{
    public function index()
    {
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
            'harga_per_kg' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriSampah::create($request->all());

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori sampah berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kategori = KategoriSampah::findOrFail($id);
        return view('admin.kategori_edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'harga_per_kg' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori = KategoriSampah::findOrFail($id);
        $kategori->update($request->all());

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori sampah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kategori = KategoriSampah::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori sampah berhasil dihapus!');
    }
}