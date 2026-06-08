<x-app-layout>
    <div class="py-12 bg-emerald-50 min-h-screen">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-emerald-100">
                <h2 class="text-2xl font-black text-gray-800 mb-6">Ubah Kategori Sampah</h2>
                
                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori Sampah</label>
                        <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" class="w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Harga Beli per Kg (Rp)</label>
                        <input type="number" name="harga_per_kg" value="{{ $kategori->harga_per_kg }}" class="w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi / Catatan Tambahan</label>
                        <textarea name="deskripsi" rows="3" class="w-full border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">{{ $kategori->deskripsi }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.kategori.index') }}" class="text-gray-500 hover:text-gray-800 font-semibold transition">Batal</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-6 rounded-xl shadow-md transition">Perbarui Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>