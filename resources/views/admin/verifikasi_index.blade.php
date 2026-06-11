<x-app-layout>
    <div class="min-h-screen bg-[#F4FBF7] py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('status'))
                <div class="p-4 bg-emerald-600 text-white rounded-xl shadow-sm font-semibold text-sm">
                    🎉 {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-600 text-white rounded-xl shadow-sm font-semibold text-sm">
                    ❌ {{ session('error') }}
                </div>
            @endif

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">📋 Antrean Validasi Setoran Sampah</h2>
                    <p class="text-xs text-gray-400 mt-1">Periksa timbangan sampah masuk nasabah untuk konfirmasi pengiriman saldo digital.</p>
                </div>
                
                <div class="flex items-center gap-3">
                    <form action="{{ route('admin.validasi.reset') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh isi tabel dan mereset ulang ID TRX kembali ke angka 1?')">
                        @csrf
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-xl text-xs transition shadow-sm">
                            🔄 Reset ID TRX & Data
                        </button>
                    </form>

                    <a href="{{ route('dashboard') }}" class="bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-2 px-4 rounded-xl text-xs border border-gray-200 transition">
                        &larr; Kembali
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-gray-400 uppercase text-xs border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 font-bold">ID TRX</th>
                                <th class="px-6 py-4 font-bold">Berat Bersih</th>
                                <th class="px-6 py-4 font-bold">Nilai Rupiah</th>
                                <th class="px-6 py-4 font-bold">Status</th>
                                <th class="px-6 py-4 font-bold text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($setoran ?? [] as $row)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 font-semibold text-gray-900">#{{ $row->id }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-700">{{ $row->berat_kg }} Kg</td>
                                    <td class="px-6 py-4 font-bold text-emerald-600">
                                        Rp {{ number_format($row->total_harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($row->status == 'pending')
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full uppercase">Pending</span>
                                        @elseif($row->status == 'disetujui')
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full uppercase">Disetujui</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-rose-50 text-rose-700 rounded-full uppercase">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            @if($row->status == 'pending')
                                                <form action="{{ route('admin.validasi.konfirmasi', $row->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-lg font-bold transition shadow-sm">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.validasi.tolak', $row->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-gray-100 text-gray-600 hover:bg-rose-50 hover:text-rose-600 text-xs px-3 py-1.5 rounded-lg font-bold transition">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400 font-medium italic mr-2">Selesai</span>
                                            @endif

                                            <form action="{{ route('admin.validasi.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data antrean ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs px-3 py-1.5 rounded-lg font-bold transition shadow-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                        <div class="text-3xl mb-2">📋</div>
                                        <p class="font-bold text-gray-500 text-sm">Antrean Kosong</p>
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