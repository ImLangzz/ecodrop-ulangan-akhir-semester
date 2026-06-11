<x-guest-layout>
    <div class="min-h-screen bg-cover bg-center flex items-center justify-center p-4" style="background-image: url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=1200&auto=format&fit=crop');">
        
        <div class="bg-[#F4FBF7]/95 p-8 rounded-3xl shadow-xl border border-white max-w-md w-full text-center">
            
            <div class="flex justify-center mb-4">
                <div class="text-4xl bg-emerald-100 p-3 rounded-full">🌱</div>
            </div>

            <h2 class="text-3xl font-bold text-gray-800 mb-1">Daftar Akun Baru</h2>
            <p class="text-emerald-700 text-xs font-semibold mb-6">Mulai langkah nyata pilah sampah raih berkah finansial</p>

            <form method="POST" action="{{ route('register') }}" class="text-left">
                @csrf

                <div class="mb-3">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Lengkap Sesuai KTP</label>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700 shadow-sm">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Alamat Surat Elektronik (Email)</label>
                    <input id="email" type="email" name="email" :value="old('email')" required class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700 shadow-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="mb-3">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" required class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700 shadow-sm">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Ulangi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full bg-white border border-emerald-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 text-gray-700 shadow-sm">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <div class="space-y-4">
                    <button type="submit" class="w-full bg-[#00A884] hover:bg-[#008F6F] text-white font-bold py-3 px-4 rounded-xl shadow-md transition transform hover:-translate-y-0.5 text-center">
                        Selesaikan Registrasi 🎉
                    </button>
                    
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-xs font-bold text-emerald-600 hover:underline">&larr; Sudah terdaftar? Masuk di sini</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>