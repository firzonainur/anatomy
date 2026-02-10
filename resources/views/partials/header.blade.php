<nav class="fixed w-full z-50 glass border-b border-white/5 transition-all duration-300" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer group">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="LumiverX" class="h-10 w-auto rounded-lg border border-white/10 group-hover:neon-glow transition-all duration-300">
                    <span class="text-xl font-bold tracking-tight text-white">
                        Anatomy<span class="text-cyan-400">X</span>
                    </span>
                </a>
            </div>

            <!-- Desktop Menu & Auth Buttons Container -->
            <div class="hidden md:flex md:flex-1 md:items-center md:justify-between md:ml-10">
                <!-- Navigation Links -->
                <div class="flex items-baseline space-x-4 lg:space-x-6">
                    <a href="{{ route('anatomy.simulation') }}" class="text-slate-300 hover:text-white hover:bg-white/5 px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Anatomy Simulation</a>
                    <a href="#" class="text-slate-300 hover:text-white hover:bg-white/5 px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Atlas 3D</a>
                    <a href="#systems" class="text-slate-300 hover:text-white hover:bg-white/5 px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Sistem Tubuh</a>
                    <a href="#features" class="text-slate-300 hover:text-white hover:bg-white/5 px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Bedah Virtual</a>
                    <a href="#pricing" class="text-slate-300 hover:text-white hover:bg-white/5 px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Paket & Solusi</a>
                </div>

                <!-- Meta Store Download & Auth Buttons -->
                @if (Route::has('login'))
                    <div class="flex items-center space-x-3 lg:space-x-4">
                        <!-- Meta Store Download Button -->
                        <a href="https://www.meta.com/experiences/" target="_blank" rel="noopener noreferrer" class="relative bg-gradient-to-r from-violet-600 to-violet-500 hover:from-violet-500 hover:to-violet-400 text-white px-4 lg:px-5 py-2 rounded-full text-sm font-semibold transition-all duration-300 shadow-lg shadow-violet-500/25 overflow-hidden group whitespace-nowrap">
                            <span class="relative z-10 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                Meta Store
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                        </a>

                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-slate-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors whitespace-nowrap">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="relative bg-lumiver/10 hover:bg-lumiver/20 text-cyan-300 border border-lumiver/50 px-4 lg:px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 hover:neon-glow overflow-hidden group whitespace-nowrap">
                                    <span class="relative z-10 flex items-center gap-2">
                                        Register <i data-lucide="arrow-right" class="w-4 h-4 text-cyan-400 group-hover:translate-x-1 transition-transform"></i>
                                    </span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-cyan-400/10 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                </a>
                            @endif
                        @endauth
                    </div>
                @else
                    <!-- Fallback if auth is not ready -->
                    <div class="flex items-center space-x-3">
                        <!-- Meta Store Download Button -->
                        <a href="https://www.meta.com/experiences/" target="_blank" rel="noopener noreferrer" class="relative bg-gradient-to-r from-violet-600 to-violet-500 hover:from-violet-500 hover:to-violet-400 text-white px-4 lg:px-5 py-2 rounded-full text-sm font-semibold transition-all duration-300 shadow-lg shadow-violet-500/25 overflow-hidden group whitespace-nowrap">
                            <span class="relative z-10 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                Meta Store
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                        </a>

                        <a href="{{ route('login') }}" class="relative bg-lumiver/10 hover:bg-lumiver/20 text-cyan-300 border border-lumiver/50 px-4 lg:px-6 py-2 rounded-full text-sm font-medium transition-all duration-300 hover:neon-glow overflow-hidden group whitespace-nowrap">
                            <span class="relative z-10 flex items-center gap-2">
                                Log in <i data-lucide="log-in" class="w-4 h-4 text-cyan-400"></i>
                            </span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Mobile menu button -->
            <div class="-mr-2 flex md:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-white/10 focus:outline-none" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="hidden md:hidden glass border-b border-white/5" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <!-- Meta Store Download Button - Mobile -->
            <a href="https://www.meta.com/experiences/" target="_blank" rel="noopener noreferrer" class="bg-gradient-to-r from-violet-600 to-violet-500 hover:from-violet-500 hover:to-violet-400 text-white text-center px-3 py-3 rounded-lg text-base font-semibold shadow-lg shadow-violet-500/25 transition-all flex items-center justify-center gap-2 mb-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                Download on Meta Store
            </a>

            <a href="{{ route('anatomy.simulation') }}" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Anatomy Simulation</a>
            <a href="#" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Atlas 3D</a>
            <a href="#systems" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Sistem Tubuh</a>
            <a href="#features" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Bedah Virtual</a>
            <a href="#pricing" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Paket</a>
            @if (Route::has('login'))
                <div class="border-t border-gray-700 pt-4 pb-1">
                     @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-gray-300 hover:bg-white/5 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>
</nav>
