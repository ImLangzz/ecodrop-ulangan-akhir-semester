<x-app-layout>
    <div class="py-12 bg-emerald-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                        🏷️
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Daftar Kategori Sampah</h2>
                        <p class="text-sm text-gray-500">Kelola harga per kilogram sampah bank digital.</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-xl text-sm font-semibold transition">Kembali</a>
                    <a href="{{ route('admin.kategori.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-md transition">+ Tambah Kategori</a>
                </div>
            </div>

            @if(session('status'))
                <div class="mb-4 p-4 bg-emerald-500 text-white rounded-xl shadow font-semibold">{{ session('status') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-emerald-100">
                <div class="p-6 overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm text-gray-500">
                        <thead class="bg-emerald-600 text-white">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-bold rounded-tl-xl">Nama Kategori</th>
                                <th scope="col" class="px-6 py-4 font-bold">Harga per Kg</th>
                                <th scope="col" class="px-6 py-4 font-bold">Deskripsi</th>
                                <th scope="col" class="px-6 py-4 font-bold rounded-tr-xl text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                            @forelse($kategori as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $item->nama_kategori }}</td>
                                    <td class="px-6 py-4 text-emerald-600 font-bold">Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }} /kg</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $item->deskripsi ?? '-' }}</td>
                                    <td class="px-6 py-4 flex justify-center space-x-2">
                                        <a href="{{ route('admin.kategori.edit', $item->id) }}" class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg font-bold text-xs shadow-sm transition">Edit</a>
                                        <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg font-bold text-xs shadow-sm transition">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 font-medium bg-gray-50">Belum ada kategori sampah dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>