<nav x-data="{ open: false }" class="bg-emerald-950/30 backdrop-blur-md border-b border-white/10 relative z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 group">
                        <span class="text-3xl group-hover:rotate-12 transition-transform duration-300">🍃</span>
                        <span class="text-2xl font-black text-white tracking-wide">Eco<span class="text-emerald-400">Drop</span></span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-emerald-300 font-black text-sm tracking-wider uppercase transition-colors duration-200">
                        Dashboard
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 relative" x-data="{ dropdownOpen: false }">
                <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="inline-flex items-center px-5 py-2.5 border border-white/20 text-sm font-black rounded-full text-white bg-white/10 hover:bg-white/20 focus:outline-none transition-all duration-200 backdrop-blur-md shadow-md transform hover:-translate-y-0.5 cursor-pointer">
                    <span class="mr-2">👤</span>
                    <div>{{ Auth::user()->name }}</div>
                    <div class="ms-2">
                        <svg class="fill-current h-4 w-4 text-white transition-transform duration-200" :class="{'rotate-180': dropdownOpen}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1.414 1.414 0 012.142 0L10 10.586l3.293-3.293a1.414 1.414 0 112 2 2 2 0 01-2 2H7a2 2 0 01-2-2z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </button>

                <div x-show="dropdownOpen" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 top-14 w-48 bg-white/95 backdrop-blur-md rounded-2xl overflow-hidden shadow-xl border border-gray-100 z-50"
                     style="display: none;">
                    
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm font-bold text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                        ⚙️ Edit Profile
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                    <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block w-full text-left px-4 py-3 text-sm leading-5 text-red-600 hover:bg-red-50 font-black transition-colors border-t border-gray-100 cursor-pointer">
                        🚪 Keluar / Log Out
                    </button>
                </div>
            </div>

        </div>
    </div>
</nav>