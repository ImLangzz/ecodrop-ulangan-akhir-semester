<x-guest-layout>
    <div class="min-h-screen bg-cover bg-center flex items-center justify-center p-4" style="background-image: url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=1200&auto=format&fit=crop');">
        
        <div class="bg-[#F4FBF7]/95 p-8 rounded-3xl shadow-xl border border-white max-w-md w-full text-center">
            
            <div class="flex justify-center mb-4">
                <div class="text-4xl bg-emerald-100 p-3 rounded-full">🍃</div>
            </div>

            <h2 class="text-3xl font-bold text-gray-800 mb-1">Selamat Datang</h2>
            <p class="text-emerald-700 text-sm font-semibold mb-6">Masuk ke sistem pengelolaan bank sampah digital EcoDrop</p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="text-left">
                @csrf

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Alamat Email Nasabah</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700 shadow-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-2">Kata Sandi / Password</label>
                    <input id="password" type="password" name="password" required class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700 shadow-sm">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex items-center justify-between text-xs font-semibold mb-6">
                    <label class="inline-flex items-center text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 mr-2">
                        Ingat Sesi Saya
                    </label>
                    <a href="{{ route('register') }}" class="text-emerald-600 hover:underline">Belum punya akun? Daftar &rarr;</a>
                </div>

                <button type="submit" class="w-full bg-[#00A884] hover:bg-[#008F6F] text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition transform hover:-translate-y-0.5 text-center">
                    Masuk Sekarang 🚀
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>