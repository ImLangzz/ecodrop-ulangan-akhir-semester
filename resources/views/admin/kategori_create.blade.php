<x-app-layout>
    <div class="py-12">
        <div class="w-full max-w-xl mx-auto px-6">
            <div class="bg-white/90 backdrop-blur-xl p-10 md:p-12 rounded-[32px] shadow-2xl border border-white/50">
                
                <div class="text-center mb-8">
                    <span class="text-6xl block mb-3">🏷️</span>
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">Tambah Kategori</h2>
                    <p class="text-sm font-bold text-emerald-700 mt-1">Masukkan jenis komoditas sampah baru ke database</p>
                </div>

                <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Nama Kategori Barang</label>
                        <input type="text" name="nama_kategori" placeholder="Contoh: Plastik Pet / Tembaga Super" class="w-full bg-white/70 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required>
                        <x-input-error :messages="$errors->get('nama_kategori')" class="mt-2 text-sm font-bold text-red-600" />
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Harga Beli Per Kilogram (Rp)</label>
                        <input type="number" name="harga_per_kg" placeholder="Contoh: 6000" class="w-full bg-white/70 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required min="0">
                        <x-input-error :messages="$errors->get('harga_per_kg')" class="mt-2 text-sm font-bold text-red-600" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 gap-4">
                        <a href="{{ route('kategori.index') }}" class="text-base font-black text-gray-500 hover:text-gray-700 transition-colors">&larr; Kembali</a>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black text-lg py-3 px-8 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer">
                            Simpan Kategori 🚀
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>