<x-app-layout>
    <div class="py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8" 
             x-show="show" 
             x-transition:enter="transition ease-out duration-800" 
             x-transition:enter-start="opacity-0 translate-y-8" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;">

            @if(Auth::user()->is_admin == 1 || Auth::user()->role == 'admin')
                <div class="bg-white/90 backdrop-blur-xl overflow-hidden shadow-2xl rounded-3xl border border-white/50 p-8 md:p-10">
                    <span class="inline-block bg-emerald-100 text-emerald-800 text-xs px-4 py-1.5 rounded-full font-bold uppercase tracking-wider mb-4 shadow-sm">Akses Kendali Administrator</span>
                    <h3 class="text-3xl md:text-4xl font-black text-gray-800 tracking-tight">Selamat Datang Kembali, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-500 max-w-2xl font-medium mt-1">Gunakan panel kontrol pusat operasional bank sampah digital EcoDrop untuk validasi data warga dan manajemen harga.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-lg border border-white/40 transform hover:-translate-y-1 transition-all duration-300">
                        <p class="text-emerald-600 font-bold uppercase text-xs tracking-wider mb-1">Total Pengguna Terdaftar</p>
                        <h4 class="text-3xl font-black text-gray-800">{{ \App\Models\User::where('is_admin', 0)->count() }} Warga</h4>
                    </div>
                    <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-lg border border-white/40 transform hover:-translate-y-1 transition-all duration-300">
                        <p class="text-blue-600 font-bold uppercase text-xs tracking-wider mb-1">Antrean Validasi Setoran</p>
                        <h4 class="text-3xl font-black text-gray-800">{{ \App\Models\SetoranSampah::where('status', 'pending')->count() }} Berkas</h4>
                    </div>
                    <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-lg border border-white/40 transform hover:-translate-y-1 transition-all duration-300">
                        <p class="text-amber-600 font-bold uppercase text-xs tracking-wider mb-1">Jenis Kategori Sampah</p>
                        <h4 class="text-3xl font-black text-gray-800">{{ \App\Models\KategoriSampah::count() }} Variasi</h4>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <a href="#" class="flex flex-col justify-between p-8 bg-white/90 backdrop-blur border border-emerald-100 rounded-3xl shadow-xl hover:shadow-2xl hover:border-emerald-400 transform hover:-translate-y-2 transition-all duration-300 group text-left">
                        <div>
                            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shadow-inner">🏷️</div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-1">Kelola Kategori Sampah</h4>
                            <p class="text-gray-500 text-sm leading-relaxed">Konfigurasi database master penamaan komoditas sampah kering beserta pengaturan fluktuasi indeks harga beli harian.</p>
                        </div>
                        <span class="mt-8 text-sm font-black text-emerald-600 group-hover:text-emerald-700 flex items-center gap-2">Buka Pengaturan Parameter Kategori &rarr;</span>
                    </a>

                    <a href="#" class="flex flex-col justify-between p-8 bg-white/90 backdrop-blur border border-blue-100 rounded-3xl shadow-xl hover:shadow-2xl hover:border-blue-400 transform hover:-translate-y-2 transition-all duration-300 group text-left">
                        <div>
                            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-inner">📋</div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-1">Validasi Setoran Sampah</h4>
                            <p class="text-gray-500 text-sm leading-relaxed">Otorisasi klaim data timbangan sampah masuk dari akun nasabah untuk pencairan pengiriman saldo digital rupiah.</p>
                        </div>
                        <span class="mt-8 text-sm font-black text-blue-600 group-hover:text-blue-700 flex items-center gap-2">Buka Antrean Konfirmasi Transaksi &rarr;</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                    
                    <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/50 space-y-6 md:col-span-1">
                        <div class="text-center md:text-left">
                            <span class="text-sm font-black text-emerald-600 uppercase tracking-widest block mb-1">Akun Nasabah EcoDrop</span>
                            <h3 class="text-2xl font-black text-gray-800 tracking-tight">{{ Auth::user()->name }}</h3>
                        </div>
                        
                        <div class="bg-gradient-to-br from-emerald-600 to-teal-700 p-6 rounded-2xl text-white shadow-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Total Saldo Anda</p>
                            <h4 class="text-3xl font-black mt-1">Rp {{ number_format(Auth::user()->nasabah->saldo_sekarang ?? 0, 0, ',', '.') }}</h4>
                            <p class="text-[10px] text-emerald-100/75 mt-4 font-medium tracking-wide">Pilah sampahmu, kumpulkan pundi rupiahnya!</p>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('setoran.create') }}" class="flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black py-4 rounded-xl shadow-lg transition-all cursor-pointer">
                                ➕ Ajukan Setor Sampah
                            </a>
                        </div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/50 md:col-span-2 space-y-6">
                        <div>
                            <h4 class="text-2xl font-black text-gray-800 tracking-tight">Riwayat Setoran Buku Tabungan</h4>
                            <p class="text-gray-500 text-sm font-medium mt-0.5">Pantau status persetujuan penimbangan sampah Anda di sini.</p>
                        </div>

                        <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm">
                            <table class="w-full text-left border-collapse bg-white/50">
                                <thead>
                                    <tr class="bg-emerald-50 text-emerald-900 font-black text-xs uppercase tracking-wider">
                                        <th class="p-4">Tanggal</th>
                                        <th class="p-4">Kategori</th>
                                        <th class="p-4 text-center">Berat</th>
                                        <th class="p-4 text-right">Pendapatan</th>
                                        <th class="p-4 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-100">
                                    @php
                                        $nasabahId = Auth::user()->nasabah->id ?? 0;
                                        $setorans = \App\Models\SetoranSampah::where('nasabah_id', $nasabahId)->orderBy('created_at', 'desc')->get();
                                    @endphp
                                    @forelse($setorans as $setoran)
                                        <tr class="hover:bg-white/80 transition-colors">
                                            <td class="p-4 text-gray-500">{{ $setoran->created_at->format('d M Y') }}</td>
                                            <td class="p-4 font-bold text-gray-800">{{ $setoran->kategoriSampah->nama_kategori ?? 'Kategori' }}</td>
                                            <td class="p-4 text-center font-bold">{{ $setoran->berat_kg }} Kg</td>
                                            <td class="p-4 text-right font-black text-emerald-600">Rp {{ number_format($setoran->total_harga, 0, ',', '.') }}</td>
                                            <td class="p-4 text-center">
                                                @if($setoran->status == 'pending')
                                                    <span class="px-3 py-1 text-xs font-black uppercase rounded-full bg-amber-100 text-amber-800 shadow-sm">Pending</span>
                                                @else
                                                    <span class="px-3 py-1 text-xs font-black uppercase rounded-full bg-emerald-100 text-emerald-800 shadow-sm">Disetujui</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-8 text-center text-gray-400 font-bold">Belum ada riwayat transaksi setoran sampah.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>