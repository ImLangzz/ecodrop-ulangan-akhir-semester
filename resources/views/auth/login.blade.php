<x-guest-layout>
    <div class="w-full max-w-xl mx-auto px-6 py-4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
        <div class="bg-white/90 backdrop-blur-xl p-10 md:p-12 rounded-[32px] shadow-2xl border border-white/50" 
             x-show="show" 
             x-transition:enter="transition ease-out duration-500" 
             x-transition:enter-start="opacity-0 translate-y-4" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;">
            
            <div class="text-center mb-8">
                <span class="text-6xl block mb-3 animate-bounce">🍃</span>
                <h2 class="text-4xl font-black text-gray-900 tracking-tight">Selamat Datang</h2>
                <p class="text-base font-bold text-emerald-700 mt-2 max-w-sm mx-auto leading-relaxed">Masuk ke sistem pengelolaan bank sampah digital EcoDrop</p>
            </div>

            <x-auth-session-status class="mb-6 text-sm font-bold text-emerald-600" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Alamat Email Nasabah</label>
                    <input type="email" name="email" :value="old('email')" class="w-full bg-white/70 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required autofocus autocomplete="username">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm font-bold" />
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Kata Sandi / Password</label>
                    <input type="password" name="password" class="w-full bg-white/70 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required autocomplete="current-password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm font-bold" />
                </div>

                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-2 border-t border-gray-100">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="remember" class="rounded-lg border-2 border-emerald-300 text-emerald-600 focus:ring-emerald-500 w-6 h-6 transition-all">
                        <span class="ms-3 text-base text-gray-700 font-extrabold group-hover:text-gray-900">Ingat Sesi Saya</span>
                    </label>
                    <a href="{{ route('register') }}" class="text-base font-black text-emerald-600 hover:text-emerald-500 underline transition-colors">Belum punya akun? Daftar &rarr;</a>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xl py-4.5 rounded-2xl shadow-xl hover:shadow-emerald-600/30 transition-all duration-300 transform hover:-translate-y-1 cursor-pointer">
                        Masuk Sekarang 🚀
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>