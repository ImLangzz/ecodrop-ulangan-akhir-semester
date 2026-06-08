<x-guest-layout>
    <div class="w-full max-w-xl mx-auto px-6 py-4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
        <div class="bg-white/90 backdrop-blur-xl p-10 md:p-12 rounded-[32px] shadow-2xl border border-white/50" 
             x-show="show" 
             x-transition:enter="transition ease-out duration-500" 
             x-transition:enter-start="opacity-0 translate-y-4" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;">
            
            <div class="text-center mb-8">
                <span class="text-6xl block mb-3 animate-pulse">🌱</span>
                <h2 class="text-4xl font-black text-gray-800 tracking-tight">Daftar Akun Baru</h2>
                <p class="text-base font-bold text-emerald-600 mt-2 max-w-sm mx-auto leading-relaxed">Mulai langkah nyata pilah sampah raih berkah finansial</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Nama Lengkap Sesuai KTP</label>
                    <input type="text" name="name" :value="old('name')" class="w-full bg-white/60 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required autofocus autocomplete="name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm font-bold" />
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Alamat Surat Elektronik (Email)</label>
                    <input type="email" name="email" :value="old('email')" class="w-full bg-white/60 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required autocomplete="username">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm font-bold" />
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Kata Sandi Baru</label>
                    <input type="password" name="password" class="w-full bg-white/60 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required autocomplete="new-password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm font-bold" />
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-widest mb-2">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" class="w-full bg-white/60 border-2 border-emerald-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-600 py-3.5 px-5 text-lg font-bold text-gray-900 transition-all shadow-sm" required autocomplete="new-password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm font-bold" />
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                    <a href="{{ route('login') }}" class="text-base font-black text-emerald-600 hover:text-emerald-500 underline transition-colors">&larr; Sudah terdaftar? Masuk di sini</a>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xl py-4.5 rounded-2xl shadow-xl hover:shadow-emerald-600/30 transition-all duration-300 transform hover:-translate-y-1.5 cursor-pointer">
                        Selesaikan Registrasi 🎉
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>