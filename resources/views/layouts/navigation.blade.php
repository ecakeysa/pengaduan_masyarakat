<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center group transition-all duration-300">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:rotate-6 transition-transform">
                            <span class="text-white font-bold text-lg">P</span>
                        </div>
                        <div class="ml-3 hidden md:block">
                            <span class="block text-sm font-bold text-gray-900 leading-none">LAPOR!</span>
                            <span class="text-[10px] text-gray-500 uppercase tracking-tighter">Pengaduan Masyarakat</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="px-4 py-2 rounded-xl transition-all duration-200 hover:bg-gray-50 border-none active:text-indigo-600">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->level !== 'masyarakat')
                        <x-nav-link :href="route('tanggapan.index')" :active="request()->routeIs('tanggapan.*')"
                            class="px-4 py-2 rounded-xl transition-all duration-200 hover:bg-gray-50 border-none">
                            {{ __('Verifikasi Laporan') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <div class="flex items-center bg-gray-50 px-4 py-1.5 rounded-2xl border border-gray-100">
                    <div class="flex flex-col text-right pr-3 border-r border-gray-200 mr-3">
                        <span class="text-xs font-bold text-gray-800 leading-none">{{ Auth::user()->name }}</span>
                        <span class="text-[9px] uppercase tracking-widest text-indigo-500 font-black mt-1">
                            {{ Auth::user()->level }}
                        </span>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-white hover:shadow-sm rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Yakin ingin keluar?')"
                            class="inline-flex items-center px-4 py-2 bg-white border border-red-100 text-xs font-bold rounded-xl text-red-500 hover:bg-red-500 hover:text-white hover:shadow-lg hover:shadow-red-100 focus:outline-none transition-all duration-200">
                        {{ __('LOGOUT') }}
                    </button>
                </form>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-100 animate-fade-in-down">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(Auth::user()->level !== 'masyarakat')
                <x-responsive-nav-link :href="route('tanggapan.index')" :active="request()->routeIs('tanggapan.*')" class="rounded-xl">
                    {{ __('Verifikasi Laporan') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-100 bg-gray-50/50">
            <div class="px-4 flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold uppercase">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="font-bold text-sm text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] text-indigo-600 font-black uppercase tracking-widest">{{ Auth::user()->level }}</div>
                </div>
            </div>

            <div class="space-y-1 px-2 pb-3">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl">
                    {{ __('Pengaturan Profil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm font-bold text-red-600 bg-red-50 rounded-xl hover:bg-red-100 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        {{ __('KELUAR (LOGOUT)') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>