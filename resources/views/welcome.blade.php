<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EcoDrop — Bank Sampah Digital</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-['Figtree'] overflow-x-hidden text-gray-100 bg-emerald-950">

    <div class="min-h-screen relative bg-cover bg-center bg-fixed flex flex-col" style="background-image: url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=2560&auto=format&fit=crop');">
        
        <div class="absolute inset-0 bg-emerald-950/75 backdrop-blur-sm z-0"></div>

        <nav class="relative z-50 bg-white/5 backdrop-blur-md border-b border-white/10 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center space-x-2 group cursor-pointer">
                        <span class="text-3xl mb-1 group-hover:rotate-12 transition-transform duration-300">🍃</span>
                        <span class="text-3xl font-black text-white tracking-wide">Eco<span class="text-emerald-400">Drop</span></span>
                    </div>
                    
                    <div class="flex items-center space-x-6">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-white hover:text-emerald-300 bg-white/15 hover:bg-white/25 px-6 py-2.5 rounded-full border border-white/20 backdrop-blur-md transition-all duration-300 shadow-md transform hover:-translate-y-0.5">
                                    Dashboard &rarr;
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-300 hover:text-white transition-colors duration-200">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-bold text-emerald-950 bg-emerald-400 hover:bg-emerald-300 px-6 py-2.5 rounded-full shadow-[0_0_20px_rgba(52,211,153,0.4)] hover:shadow-[0_0_30px_rgba(52,211,153,0.6)] transition-all duration-300 transform hover:-translate-y-0.5 hover:scale-105">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <main class="relative z-10 flex-grow flex flex-col justify-center items-center py-16 px-4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
            <div class="max-w-5xl mx-auto text-center space-y-16"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-800"
                 x-transition:enter-start="opacity-0 translate-y-8"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 style="display: none;">
                
                <div class="space-y-6">
                    <span class="inline-block bg-white/10 backdrop-blur-md text-emerald-300 border border-white/10 text-xs px-4 py-1.5 rounded-full font-bold uppercase tracking-widest shadow-inner">
                        SISTEM INFORMASI BANK SAMPAH DIGITAL
                    </span>
                    
                    <h1 class="text-4xl sm:text-6xl md:text-7xl font-black text-white tracking-tight leading-tight">
                        Ubah Sampah Menjadi <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-300 drop-shadow-sm">Saldo Digital</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-gray-200 max-w-3xl mx-auto leading-relaxed font-medium">
                        Bergabunglah bersama komunitas EcoDrop. Pilah limbah kering Anda di rumah, bawa ke petugas, dan kumpulkan pundi-pundi rupiah langsung ke rekening digital.
                    </p>
                    
                    <div class="pt-4">
                        <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-black text-lg py-4 px-10 rounded-full shadow-[0_10px_30px_rgba(16,185,129,0.4)] hover:shadow-[0_15px_35px_rgba(16,185,129,0.6)] transform hover:-translate-y-1 hover:scale-105 transition-all duration-300">
                            Mulai Menabung Sekarang
                        </a>
                    </div>
                </div>

                <div class="space-y-8 pt-8">
                    <div class="text-center">
                        <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight">Alur Kerja EcoDrop</h2>
                        <p class="text-sm text-emerald-300/80 font-medium mt-1">3 langkah mudah menyelamatkan bumi sekaligus mengisi dompet Anda</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/10 transform hover:-translate-y-2 hover:bg-white/15 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                            <div>
                                <div class="w-12 h-12 bg-emerald-400 text-emerald-950 font-black flex items-center justify-center rounded-xl text-lg mb-6 shadow-md group-hover:scale-110 transition-transform duration-300">1</div>
                                <h3 class="text-xl font-bold text-white mb-2">Pilah Sampah</h3>
                                <p class="text-gray-300 text-sm leading-relaxed">Pisahkan sampah kering Anda berdasarkan jenisnya seperti Plastik, Kardus, Logam, atau Kertas dari limbah organik.</p>
                            </div>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/10 transform hover:-translate-y-2 hover:bg-white/15 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                            <div>
                                <div class="w-12 h-12 bg-emerald-400 text-emerald-950 font-black flex items-center justify-center rounded-xl text-lg mb-6 shadow-md group-hover:scale-110 transition-transform duration-300">2</div>
                                <h3 class="text-xl font-bold text-white mb-2">Ajukan Setoran</h3>
                                <p class="text-gray-300 text-sm leading-relaxed">Buka aplikasi, masukkan perkiraan berat, dan bawa kiriman Anda ke lokasi drop point terdekat untuk divalidasi petugas.</p>
                            </div>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/10 transform hover:-translate-y-2 hover:bg-white/15 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                            <div>
                                <div class="w-12 h-12 bg-emerald-400 text-emerald-950 font-black flex items-center justify-center rounded-xl text-lg mb-6 shadow-md group-hover:scale-110 transition-transform duration-300">3</div>
                                <h3 class="text-xl font-bold text-white mb-2">Tarik Saldo</h3>
                                <p class="text-gray-300 text-sm leading-relaxed">Begitu transaksi disetujui Admin, konversi saldo rupiah akan otomatis masuk ke akun Anda dan siap dicairkan.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
        
        <footer class="relative z-10 py-6 border-t border-white/10 text-center bg-black/10 backdrop-blur-sm">
            <p class="text-xs font-semibold text-emerald-200/50 uppercase tracking-widest">&copy; {{ date('Y') }} EcoDrop — Mengubah Limbah Menjadi Berkah.</p>
        </footer>
    </div>

</body>
</html>