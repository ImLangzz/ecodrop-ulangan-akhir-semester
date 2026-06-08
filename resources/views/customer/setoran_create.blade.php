<x-app-layout>
    <div class="min-h-screen relative bg-cover bg-center bg-fixed" style="background-image: url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2560&auto=format&fit=crop');">
        
        <div class="absolute inset-0 bg-emerald-900/60 backdrop-blur-sm"></div>

        <div class="relative z-10 py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8"
                 x-show="show" 
                 x-transition:enter="transition ease-out duration-1000" 
                 x-transition:enter-start="opacity-0 translate-y-12" 
                 x-transition:enter-end="opacity-100 translate-y-0"
                 style="display: none;">
                
                <div class="bg-white/90 backdrop-blur-xl p-8 sm:p-12 rounded-3xl shadow-2xl border border-white/50 relative overflow-hidden">
                    
                    <div class="absolute -top-6 -right-6 text-7xl opacity-10 transform rotate-12">🍃</div>

                    <div class="flex items-center mb-8 space-x-4 relative z-10">
                        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                            🍃
                        </div>
                        <div>
                            <h2 class="text-3xl font-black text-gray-800 tracking-tight">Setor Sampah</h2>
                            <p class="text-sm font-medium text-emerald-600">Pilih kategori dan masukkan berat timbangan.</p>
                        </div>
                    </div>

                    <form action="{{ route('setoran.store') }}" method="POST" class="relative z-10">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Jenis Sampah Kering</label>
                            <select name="kategori_sampah_id" class="w-full bg-white/50 border border-emerald-200 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-colors duration-200 py-3" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }} (Rp {{ number_format($kat->harga_per_kg, 0, ',', '.') }}/kg)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-10">
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wider">Perkiraan Berat (Kilogram)</label>
                            <div class="relative">
                                <input type="number" step="0.1" name="berat_kg" class="w-full bg-white/50 border border-emerald-200 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-colors duration-200 py-3 pl-4 pr-12" placeholder="Contoh: 1.5" required>
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 font-bold text-gray-400">KG</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-emerald-100/50">
                            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-800 font-bold transition-colors">
                                &larr; Batal
                            </a>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3.5 px-8 rounded-xl shadow-[0_4px_15px_rgba(16,185,129,0.4)] hover:shadow-[0_6px_20px_rgba(16,185,129,0.6)] transform hover:-translate-y-1 transition-all duration-300">
                                Kirim Pengajuan Setoran
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>