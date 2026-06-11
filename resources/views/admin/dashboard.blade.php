<x-app-layout>
    <div class="min-h-screen bg-cover bg-center py-12" style="background-image: url('{{ asset('images/background.jpg') }}');">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-gray-100">
                <span class="bg-[#E8F5E9] text-[#2E7D32] text-xs font-bold uppercase px-3 py-1 rounded-full">Akses Admin</span>
                <h2 class="text-2xl font-bold text-gray-800 mt-3 mb-1">Selamat Datang, Admin!</h2>
                <p class="text-gray-500 text-sm">Pusat kendali operasional Bank Sampah Digital EcoDrop.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl shadow-md border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Pengguna</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ $totalWarga ?? 0 }} Orang</h3>
                </div>
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl shadow-md border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase">Antrean Validasi</p>
                    <h3 class="text-3xl font-bold text-amber-600 mt-1">{{ $antreanSetoran ?? 0 }} Berkas</h3>
                </div>
                <div class="bg-white/95 backdrop-blur-sm p-6 rounded-2xl shadow-md border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase">Jenis Kategori</p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-1">{{ $totalKategori ?? 0 }} Komoditas</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="text-2xl mb-3">🏷️</div>
                        <h4 class="text-base font-bold text-gray-800 mb-1">Kelola Kategori Sampah</h4>
                        <p class="text-gray-400 text-xs mb-4">Atur master data jenis nama sampah kering beserta harga belinya.</p>
                    </div>
                    <a href="{{ route('admin.kategori') }}" class="text-[#00BFA5] font-bold text-xs hover:underline">Buka Kategori &rarr;</a>
                </div>

                <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="text-2xl mb-3">📋</div>
                        <h4 class="text-base font-bold text-gray-800 mb-1">Validasi Setoran Sampah</h4>
                        <p class="text-gray-400 text-xs mb-4">Konfirmasi klaim timbangan masuk untuk penambahan uang digital nasabah.</p>
                    </div>
                    <a href="{{ route('admin.validasi.index') }}" class="text-[#00BFA5] font-bold text-xs hover:underline">Buka Antrean Validasi &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>