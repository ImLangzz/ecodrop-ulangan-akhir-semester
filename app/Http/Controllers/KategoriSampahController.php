<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriSampah;

class KategoriSampahController extends Controller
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
        ]);

        KategoriSampah::create($request->all());
        return redirect()->route('admin.kategori')->with('status', 'Kategori berhasil ditambahkan!');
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
        ]);

        $kategori = KategoriSampah::findOrFail($id);
        $kategori->update($request->all());

        return redirect()->route('admin.kategori')->with('status', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        KategoriSampah::findOrFail($id)->delete();
        return redirect()->route('admin.kategori')->with('status', 'Kategori berhasil dihapus!');
    }
}