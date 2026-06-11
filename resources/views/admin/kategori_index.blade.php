<x-app-layout>
    <div class="py-12 bg-emerald-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('status'))
                <div class="p-4 bg-emerald-500 text-white rounded-xl shadow-md font-bold">
                    🎉 {{ session('status') }}
                </div>
            @endif

            <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-emerald-100">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Kategori Sampah</h2>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-lg transition">&larr; Kembali</a>
                    <a href="{{ route('admin.kategori.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg transition">+ Tambah</a>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-emerald-50 text-emerald-800 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 font-bold">Nama Kategori</th>
                            <th class="px-6 py-4 font-bold">Harga / Kg</th>
                            <th class="px-6 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kategori as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $row->nama_kategori }}</td>
                                <td class="px-6 py-4 font-bold text-emerald-600">Rp {{ number_format($row->harga_per_kg, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.kategori.edit', $row->id) }}" class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-bold">Edit</a>
                                        <form action="{{ route('admin.kategori.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-rose-100 text-rose-700 px-3 py-1 rounded-full text-xs font-bold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">Belum ada data kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>