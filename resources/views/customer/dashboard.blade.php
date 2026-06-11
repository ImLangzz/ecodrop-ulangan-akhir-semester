<x-app-layout>
    <div class="min-h-screen bg-cover bg-center py-12" style="background-image: url('{{ asset('images/background.jpg') }}');">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('status'))
                <div class="p-4 bg-emerald-500 text-white rounded-2xl shadow-md font-semibold text-sm">
                    🎉 {{ session('status') }}
                </div>
            @endif

            <div class="bg-[#00A884]/90 backdrop-blur-sm p-8 rounded-3xl shadow-lg text-white relative overflow-hidden border border-white/20">
                <div class="relative z-10">
                    <h2 class="text-2xl font-bold mb-1">Halo, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-emerald-100 text-xs font-medium">Selamat datang di dompet digital EcoDrop Anda.</p>
                    
                    <div class="mt-6 bg-white/20 backdrop-blur-sm p-5 rounded-2xl inline-block border border-white/20">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-100 mb-1">Total Saldo Tabungan</p>
                        <h3 class="text-3xl font-black">Rp {{ number_format($nasabah->saldo_sekarang ?? 0, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="text-2xl mb-3">♻️</div>
                        <h4 class="text-lg font-bold text-gray-800 mb-1">Mulai Menabung Sampah</h4>
                        <p class="text-gray-400 text-xs mb-6">Catat rincian jenis sampah kering yang ingin Anda setorkan ke lokasi drop poin terdekat.</p>
                    </div>
                    <a href="{{ route('customer.setor.create') }}" class="bg-[#00A884] hover:bg-[#008F6F] text-white text-center font-bold py-2.5 px-5 rounded-xl text-xs transition shadow-sm w-max">
                        Ajukan Setor Sampah &rarr;
                    </a>
                </div>
                
                <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="text-2xl mb-3">💰</div>
                        <h4 class="text-lg font-bold text-gray-800 mb-1">Pencairan Saldo Rupiah</h4>
                        <p class="text-gray-400 text-xs mb-6">Konversi akumulasi saldo tabungan Anda langsung menjadi uang tunai atau saldo e-wallet.</p>
                    </div>
                    <a href="{{ route('customer.tarik.create') }}" class="bg-[#00A884] hover:bg-[#008F6F] text-white text-center font-bold py-2.5 px-5 rounded-xl text-xs transition shadow-sm w-max">
                        Tarik Saldo Rupiah &rarr;
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>