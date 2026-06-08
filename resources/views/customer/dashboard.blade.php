<x-app-layout>
    <div class="min-h-screen relative bg-cover bg-center bg-fixed" style="background-image: url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2560&auto=format&fit=crop');">
        
        <div class="absolute inset-0 bg-emerald-900/60 backdrop-blur-sm"></div>

        <div class="relative z-10 py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8" 
                 x-show="show" 
                 x-transition:enter="transition ease-out duration-1000" 
                 x-transition:enter-start="opacity-0 translate-y-12" 
                 x-transition:enter-end="opacity-100 translate-y-0"
                 style="display: none;">
                
                @if(session('status'))
                    <div class="p-4 bg-emerald-500/90 backdrop-blur-md text-white rounded-2xl shadow-lg border border-emerald-400 font-semibold animate-pulse">
                        <span class="mr-2">🎉</span> {{ session('status') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-4 bg-red-500/90 backdrop-blur-md text-white rounded-2xl shadow-lg border border-red-400 font-semibold">
                        <span class="mr-2">⚠️</span> {{ session('error') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/90 backdrop-blur-md p-6 rounded-3xl shadow-xl border border-white/50 transform hover:-translate-y-2 hover:shadow-2xl transition-all duration-300">
                        <p class="text-emerald-600 font-bold uppercase text-xs tracking-wider mb-1">Total Saldo Dompet</p>
                        <h3 class="text-4xl font-black text-gray-800">Rp {{ number_format(Auth::user()->nasabah->saldo_sekarang ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 p-6 rounded-3xl shadow-xl transform hover:-translate-y-2 hover:shadow-2xl hover:scale-105 transition-all duration-300 text-white flex flex-col justify-center relative overflow-hidden group">
                        <div class="absolute -right-4 -bottom-4 text-7xl opacity-20 group-hover:rotate-12 transition-transform duration-500">🍃</div>
                        <p class="font-bold uppercase text-xs tracking-wider opacity-80 mb-1">Status Lingkungan</p>
                        <h3 class="text-3xl font-black tracking-tight">Pahlawan Hijau</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white/90 backdrop-blur-md p-8 rounded-3xl shadow-xl border border-white/50 group hover:bg-white transition-all duration-300">
                        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 text-3xl group-hover:scale-110 transition-transform duration-300 shadow-inner">
                            🍃
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2">Setor Sampah</h4>
                        <p class="text-gray-500 mb-8 text-sm">Ajukan timbangan sampah kering Anda untuk divalidasi admin dan ubah menjadi saldo.</p>
                        <a href="{{ route('setoran.create') }}" class="block w-full text-center bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-emerald-500/50 transform hover:-translate-y-1 transition-all duration-300">
                            Mulai Setor Sekarang &rarr;
                        </a>
                    </div>

                    <div class="bg-white/90 backdrop-blur-md p-8 rounded-3xl shadow-xl border border-white/50 group hover:bg-white transition-all duration-300">
                        <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center mb-6 text-3xl group-hover:scale-110 transition-transform duration-300 shadow-inner">
                            💰
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2">Tarik Tunai</h4>
                        <p class="text-gray-500 mb-8 text-sm">Cairkan saldo hasil menabung sampah Anda ke rekening pribadi kapan saja.</p>
                        <a href="{{ route('penarikan.create') }}" class="block w-full text-center bg-gray-800 hover:bg-gray-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-gray-800/50 transform hover:-translate-y-1 transition-all duration-300">
                            Cairkan Saldo &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-xl border border-white/50 overflow-hidden">
                    <div class="p-6 bg-emerald-50/50 border-b border-emerald-100 flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-emerald-900">Riwayat Setoran Anda</h3>
                            <p class="text-sm text-emerald-600/70">Pantau status peninjauan sampah Anda oleh petugas.</p>
                        </div>
                        <div class="text-3xl opacity-50">♻️</div>
                    </div>
                    <div class="p-0 overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-emerald-600/5 text-emerald-800 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-4 font-bold">Tanggal</th>
                                    <th class="px-6 py-4 font-bold">Jenis Sampah</th>
                                    <th class="px-6 py-4 font-bold">Berat</th>
                                    <th class="px-6 py-4 font-bold">Total Rupiah</th>
                                    <th class="px-6 py-4 font-bold text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $riwayat = \App\Models\SetoranSampah::where('nasabah_id', Auth::user()->nasabah->id ?? 0)->latest()->get();
                                @endphp
                                @forelse($riwayat as $row)
                                    <tr class="hover:bg-emerald-50 transition-colors duration-200 cursor-default">
                                        <td class="px-6 py-5">{{ $row->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-5 font-bold text-gray-900">{{ $row->kategoriSampah->nama_kategori ?? '-' }}</td>
                                        <td class="px-6 py-5">
                                            <span class="bg-gray-100 px-2 py-1 rounded font-semibold">{{ $row->berat_kg }} kg</span>
                                        </td>
                                        <td class="px-6 py-5 font-black text-emerald-600 text-base">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-5 text-center">
                                            @if($row->status == 'pending')
                                                <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs px-3 py-1.5 rounded-full font-bold uppercase shadow-sm">
                                                    <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                    Menunggu
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-700 text-xs px-3 py-1.5 rounded-full font-bold uppercase shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Disetujui
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center opacity-50">
                                                <div class="text-4xl mb-3">📭</div>
                                                <p class="font-bold text-gray-500">Belum ada riwayat transaksi</p>
                                                <p class="text-xs">Mulai kumpulkan sampahmu dan raih saldo pertamamu!</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>