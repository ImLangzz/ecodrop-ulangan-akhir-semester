<x-app-layout>
    <div class="min-h-screen bg-cover bg-center py-12" style="background-image: url('{{ asset('images/background.jpg') }}');">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white/95 backdrop-blur-sm p-8 rounded-3xl shadow-xl border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">♻️ Ajukan Setoran Sampah</h2>
                <p class="text-xs text-gray-400 mb-6">Silakan pilih kategori komoditas sampah dan masukkan perkiraan berat timbangan Anda.</p>
                
                <form action="{{ route('customer.setor.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Pilih Kategori Sampah</label>
                        <select name="kategori_sampah_id" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A884] text-gray-700 shadow-sm" required>
                            <option value="">-- Pilih Jenis Sampah Kering --</option>
                            @foreach($kategori as $row)
                                <option value="{{ $row->id }}">{{ $row->nama_kategori }} (Rp {{ number_format($row->harga_per_kg, 0, ',', '.') }}/Kg)</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Berat Sampah (Kg)</label>
                        <input type="number" name="berat" step="0.01" min="0.1" placeholder="Contoh: 2.5" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A884] text-gray-700 shadow-sm" required>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-100 mt-6">
                        <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-400 hover:text-gray-600 transition">&larr; Batal</a>
                        
                        <button type="submit" class="bg-[#00A884] hover:bg-[#008F6F] text-white font-bold py-3 px-6 rounded-xl text-xs shadow-md transition transform hover:-translate-y-0.5">
                            Kirim Ajuan Setoran 🚀
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>