<x-app-layout>
    <div class="min-h-screen relative bg-cover bg-center bg-fixed" style="background-image: url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2560&auto=format&fit=crop');">
        <div class="absolute inset-0 bg-emerald-900/60 backdrop-blur-sm"></div>

        <div class="relative z-10 py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6" x-show="show" x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 translate-y-12" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-500 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg">📋</div>
                        <div>
                            <h2 class="text-2xl font-black text-white">Validasi Setoran Nasabah</h2>
                            <p class="text-sm font-medium text-emerald-200">Periksa dan konfirmasi kiriman sampah dari warga.</p>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="bg-white/20 hover:bg-white/30 border border-white/20 backdrop-blur text-white px-5 py-2.5 rounded-full font-bold text-sm transition-all shadow-md">&larr; Kembali</a>
                </div>

                @if(session('status'))
                    <div class="p-4 bg-emerald-500/90 backdrop-blur text-white rounded-2xl shadow-md border border-emerald-400 font-semibold">{{ session('status') }}</div>
                @endif

                <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/50 overflow-hidden">
                    <div class="p-0 overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-emerald-600 text-white">
                                <tr>
                                    <th class="px-6 py-4 font-bold rounded-tl-3xl">Nama Nasabah</th>
                                    <th class="px-6 py-4 font-bold">Jenis Sampah</th>
                                    <th class="px-6 py-4 font-bold">Berat</th>
                                    <th class="px-6 py-4 font-bold">Total Harga</th>
                                    <th class="px-6 py-4 font-bold">Tanggal Masuk</th>
                                    <th class="px-6 py-4 font-bold text-center rounded-tr-3xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($setoran as $item)
                                    <tr class="hover:bg-emerald-50/50 transition">
                                        <td class="px-6 py-5 font-bold text-gray-900">{{ $item->nasabah->user->name ?? 'Anonim' }}</td>
                                        <td class="px-6 py-5">
                                            <span class="bg-emerald-100 text-emerald-800 text-xs px-3 py-1 rounded-full font-bold">{{ $item->kategoriSampah->nama_kategori ?? '-' }}</span>
                                        </td>
                                        <td class="px-6 py-5 font-semibold text-gray-700">{{ $item->berat_kg }} kg</td>
                                        <td class="px-6 py-5 text-emerald-600 font-black text-base">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-5 text-gray-400 text-xs">{{ $item->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-5 text-center">
                                            <form action="{{ route('admin.setoran.konfirmasi', $item->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black py-2 px-5 rounded-xl shadow-md transition-all duration-200 transform hover:-translate-y-0.5 text-xs">Selesai Validasi</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 font-medium">Belum ada nasabah yang mengirimkan setoran sampah hari ini.</td>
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