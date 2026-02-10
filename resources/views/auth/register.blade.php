<x-guest-layout>
    <!-- Page Title -->
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-2">Bergabung dengan Kami</h2>
        <p class="text-slate-400 text-sm">Mulai eksplorasi anatomi dengan AnatomyX</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-slate-300 font-medium mb-2" />
            <x-text-input id="name" 
                class="block mt-1 w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-slate-500 focus:border-cyan-500 focus:ring focus:ring-cyan-500/50 transition-all" 
                type="text" 
                name="name" 
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name"
                placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-400" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-300 font-medium mb-2" />
            <x-text-input id="email" 
                class="block mt-1 w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-slate-500 focus:border-cyan-500 focus:ring focus:ring-cyan-500/50 transition-all" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autocomplete="username"
                placeholder="nama@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-slate-300 font-medium mb-2" />
            <x-text-input id="password" 
                class="block mt-1 w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-slate-500 focus:border-cyan-500 focus:ring focus:ring-cyan-500/50 transition-all"
                type="password"
                name="password"
                required 
                autocomplete="new-password"
                placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-400" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-slate-300 font-medium mb-2" />
            <x-text-input id="password_confirmation" 
                class="block mt-1 w-full px-4 py-3 bg-white/5 border border-white/10 rounded-lg text-white placeholder-slate-500 focus:border-cyan-500 focus:ring focus:ring-cyan-500/50 transition-all"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
                placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-400" />
        </div>

        <!-- Register Button -->
        <div class="pt-2">
            <button type="submit" class="w-full px-8 py-4 bg-gradient-to-r from-violet-600 to-violet-500 hover:from-violet-500 hover:to-violet-400 text-white rounded-lg font-semibold shadow-lg shadow-violet-500/25 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                {{ __('Daftar') }}
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center pt-4 border-t border-white/10">
            <p class="text-slate-400 text-sm">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold transition-colors">
                    Masuk sekarang
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
