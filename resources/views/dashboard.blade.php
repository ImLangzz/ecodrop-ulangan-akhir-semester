<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(Auth::user()->is_admin == 1 || Auth::user()->role == 'admin')
                <div class="bg-white/90 backdrop-blur-xl overflow-hidden shadow-2xl rounded-3xl border border-white/50 p-8 md:p-10">
                    <span class="inline-block bg-emerald-100 text-emerald-800 text-xs px-4 py-1.5 rounded-full font-bold uppercase tracking-wider mb-4 shadow-sm">Akses Kendali Administrator</span>
                    <h3 class="text-3xl md:text-4xl font-black text-gray-800 tracking-tight">Selamat Datang Kembali, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-500 max-w-2xl font-medium mt-1">Gunakan panel kontrol pusat operasional bank sampah digital EcoDrop untuk manajemen kategori barang dan verifikasi tabungan warga.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col justify-between p-8 bg-white/90 backdrop-blur border border-emerald-100 rounded-3xl shadow-xl text-left">
                        <div>
                            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-inner">🏷️</div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-1">Kelola & Tambah Kategori Barang</h4>
                            <p class="text-gray-500 text-sm leading-relaxed mb-6">Tambahkan komoditas jenis sampah baru yang bisa dijual/diterima warga beserta parameter harga belinya.</p>
                        </div>
                        <a href="{{ route('kategori.index') }}" class="inline-flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black py-3.5 rounded-xl shadow-md transition-all text-center">
                            🛠️ Buka & Tambah Kategori Barang
                        </a>
                    </div>

                    <div class="flex flex-col justify-between p-8 bg-white/90 backdrop-blur border border-blue-100 rounded-3xl shadow-xl text-left">
                        <div>
                            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-inner">📋</div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-1">Verifikasi Setoran & Nasabah</h4>
                            <p class="text-gray-500 text-sm leading-relaxed mb-6">Periksa kiriman timbangan sampah kering milik warga, setujui data, dan cairkan saldo otomatis ke akun mereka.</p>
                        </div>
                        <a href="{{ route('admin.setoran.index') }}" class="inline-flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-500 text-white font-black py-3.5 rounded-xl shadow-md transition-all text-center">
                            🔍 Buka Antrean Verifikasi Warga
                        </a>
                    </div>
                </div>

            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                    
                    <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/50 space-y-6 md:col-span-1">
                        <div>
                            <span class="text-sm font-black text-emerald-600 uppercase tracking-widest block mb-1">Akun Nasabah EcoDrop</span>
                            <h3 class="text-2xl font-black text-gray-800 tracking-tight">{{ Auth::user()->name }}</h3>
                        </div>
                        
                        <div class="bg-gradient-to-br from-emerald-600 to-teal-700 p-6 rounded-2xl text-white shadow-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Total Saldo Tabungan</p>
                            <h4 class="text-3xl font-black mt-1">Rp {{ number_format(Auth::user()->nasabah->saldo_sekarang ?? 0, 0, ',', '.') }}</h4>
                        </div>

                        <div class="space-y-3 pt-2">
                            <a href="{{ route('setoran.create') }}" class="flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black py-3.5 rounded-xl shadow-lg transition-all text-center">
                                ➕ Ajukan Setor Sampah
                            </a>
                            <a href="{{ route('penarikan.create') }}" class="flex items-center justify-center gap-2 w-full bg-amber-500 hover:bg-amber-400 text-white font-black py-3.5 rounded-xl shadow-lg transition-all text-center">
                                💵 Tarik Saldo / Pencairan Uang
                            </a>
                        </div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/50 md:col-span-2 space-y-6">
                        <div>
                            <h4 class="text-2xl font-black text-gray-800 tracking-tight">Riwayat Transaksi Buku Tabungan</h4>
                            <p class="text-gray-500 text-sm font-medium mt-0.5">Pantau status konfirmasi penimbangan sampah kering Anda.</p>
                        </div>

                        <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm">
                            <table class="w-full text-left border-collapse bg-white/50">
                                <thead>
                                    <tr class="bg-emerald-50 text-emerald-900 font-black text-xs uppercase tracking-wider">
                                        <th class="p-4">Tanggal</th>
                                        <th class="p-4">Kategori Barang</th>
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
                                            <td colspan="5" class="p-8 text-center text-gray-400 font-bold">Belum ada catatan transaksi masuk.</td>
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