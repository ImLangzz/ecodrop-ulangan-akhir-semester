<x-app-layout>
    <div class="min-h-screen bg-cover bg-center py-12" style="background-image: url('{{ asset('images/background.jpg') }}');">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white/95 backdrop-blur-sm p-8 rounded-3xl shadow-xl border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-1">💰 Pencairan Saldo Tabungan</h2>
                <p class="text-xs text-gray-400 mb-6">Masukkan nominal penarikan dan pilih metode pencairan saldo digital rupiah Anda.</p>
                
                <div class="mb-6 p-4 bg-[#E8F5E9] rounded-2xl border border-emerald-100">
                    <p class="text-[10px] font-bold text-[#2E7D32] uppercase tracking-wider">Saldo Dompet Anda Saat Ini</p>
                    <p class="text-xl font-black text-gray-800 mt-1">Rp {{ number_format($nasabah->saldo_sekarang ?? 0, 0, ',', '.') }}</p>
                </div>

                @if(session('error'))
                    <div class="p-4 bg-rose-50 text-rose-700 rounded-xl text-xs font-bold mb-4 border border-rose-100">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('customer.tarik.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Nominal Penarikan (Rp)</label>
                        <input type="number" name="nominal" min="1000" placeholder="Contoh: 50000" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A884] text-gray-700 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Pilih Metode Pencairan</label>
                        <select name="metode" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A884] text-gray-700 shadow-sm" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="QRIS">QRIS (E-Wallet otomatis)</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Cash">Cash / Tunai di Drop Point</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-100 mt-6">
                        <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-400 hover:text-gray-600 transition">&larr; Batal</a>
                        
                        <button type="submit" class="bg-[#00A884] hover:bg-[#008F6F] text-white font-bold py-3 px-6 rounded-xl text-xs shadow-md transition transform hover:-translate-y-0.5">
                            Cairkan Saldo Sekarang 🚀
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>s