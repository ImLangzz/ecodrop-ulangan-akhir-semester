<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/90 backdrop-blur-xl p-8 md:p-10 rounded-3xl shadow-2xl border border-white/50 space-y-6">
                
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 pb-6">
                    <div>
                        <h4 class="text-2xl font-black text-gray-800 tracking-tight">📋 Antrean Validasi Setoran Sampah</h4>
                        <p class="text-gray-500 text-sm font-medium mt-0.5">Periksa timbangan sampah masuk nasabah untuk pengiriman saldo digital otomatis.</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-center border border-gray-200/50">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>

                @if (session('status'))
                    <div class="bg-emerald-50 border-2 border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-bold shadow-sm">
                        🎉 {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border-2 border-red-200 text-red-800 p-4 rounded-2xl text-sm font-bold shadow-sm">
                        ⚠️ {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto rounded-2xl border border-gray-100 shadow-sm bg-white/50">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-900 font-black text-xs uppercase tracking-wider">
                                <th class="p-4 rounded-tl-2xl">Tanggal Masuk</th>
                                <th class="p-4">Nama / ID Nasabah</th>
                                <th class="p-4">Kategori Sampah</th>
                                <th class="p-4 text-center">Berat Bersih</th>
                                <th class="p-4 text-right">Nilai Rupiah</th>
                                <th class="p-4 text-center rounded-tr-2xl">Tindakan Otorisasi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-100">
                            @forelse($setorans as $setoran)
                                <tr class="hover:bg-white/80 transition-colors">
                                    <td class="p-4 text-gray-500">{{ $setoran->created_at->format('d M Y H:i') }} WIB</td>
                                    <td class="p-4">
                                        <span class="font-black text-gray-900 block">Nasabah #{{ $setoran->nasabah_id }}</span>
                                        <span class="text-xs text-gray-400 font-medium">User Terkait</span>
                                    </td>
                                    <td class="p-4">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-bold rounded-md">
                                            {{ $setoran->kategoriSampah->nama_kategori ?? 'Jenis Sampah' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center font-black text-gray-800 text-base">{{ $setoran->berat_kg }} Kg</td>
                                    <td class="p-4 text-right font-black text-emerald-600 text-base">Rp {{ number_format($setoran->total_harga, 0, ',', '.') }}</td>
                                    <td class="p-4 text-center">
                                        <form method="POST" action="{{ route('admin.setoran.approve', $setoran->id) }}" onsubmit="return confirm('Apakah Anda yakin data timbangan ini sudah benar? Saldo akan langsung ditransfer otomatis.')">
                                            @csrf
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-black px-5 py-2.5 rounded-xl shadow-md transition-all cursor-pointer transform hover:-translate-y-0.5">
                                                ✔️ Setujui & Cairkan Saldo
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-16 text-center text-gray-400 font-bold">
                                        <span class="text-5xl block mb-2">🎉</span>
                                        <span class="text-gray-800 text-lg block font-black">Antrean Bersih Sempurna!</span>
                                        Tidak ada berkas kiriman timbangan warga yang tertinggal saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>