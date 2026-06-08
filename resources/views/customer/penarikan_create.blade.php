<x-app-layout>
    <div class="py-12">
        <div class="w-full max-w-xl mx-auto px-6">
            <div class="bg-white/90 backdrop-blur-xl p-10 md:p-12 rounded-[32px] shadow-2xl border border-white/50">
                
                <div class="text-center mb-8">
                    <span class="text-6xl block mb-3">💵</span>
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">Pencairan Saldo</h2>
                    <p class="text-sm font-bold text-emerald-700 mt-1">Cairkan pundi rupiah hasil tabungan bank sampahmu</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border-2 border-red-200 text-red-800 p-4 rounded-2xl mb-6 shadow-sm">
                        <p class="font-black text-sm mb-1">⚠️ Gagal Memproses Penarikan:</p>
                        <ul class="list-disc list-inside text-xs font-bold space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-gradient-to-r from-emerald-600 to-teal-600 p-5 rounded-2xl text-white shadow-md mb-8 text-center">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Sisa Saldo Tabungan Anda</p>
                    <h4 class="text-2xl font-black mt-1">Rp {{ number_format($nasabah->saldo_sekarang ?? 0, 0, ',', '.') }}</h4>
                </div>

                <form method="POST" action="{{ route('penarikan.store') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Nominal Yang Ingin Ditarik (Rp)</label>
                        <input type="number" name="nominal" placeholder="Contoh: 50000" class="w-full bg-white/70 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required min="10000">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Metode Pencairan Uang</label>
                        <select name="metode" class="w-full bg-white/70 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm cursor-pointer" required>
                            <option value="" disabled selected>-- Pilih Metode --</option>
                            <option value="Tunai">Tunai / Cash di Lokasi</option>
                            <option value="Transfer Bank">Transfer Rekening Bank</option>
                            <option value="E-Wallet">E-Wallet (Dana/Ovo/Gopay)</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 gap-4">
                        <a href="{{ route('dashboard') }}" class="text-base font-black text-gray-500 hover:text-gray-700 transition-colors">&larr; Kembali</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-white font-black text-lg py-3 px-8 rounded-2xl shadow-xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer">
                            Konfirmasi Tarik Uang 🚀
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout> 