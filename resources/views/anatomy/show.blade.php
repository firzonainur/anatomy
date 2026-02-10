<x-layout title="{{ $organ['name'] }} - LumiverX Anatomy">
    <div class="pt-24 pb-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Header -->
        <div class="mb-8">
            <nav class="flex mb-4 text-sm text-slate-400">
                <a href="{{ url('/') }}" class="hover:text-cyan-400 transition-colors">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ url('/dashboard-preview') }}" class="hover:text-cyan-400 transition-colors">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $organ['name'] }}</span>
            </nav>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">{{ $organ['name'] }}</h1>
                    <p class="text-slate-400 text-lg">{{ $organ['system'] }} System</p>
                </div>
                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg border border-white/10 transition-colors flex items-center gap-2">
                        <i data-lucide="share-2" class="w-4 h-4"></i> Bagikan
                    </button>
                    <button class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg font-semibold shadow-lg shadow-cyan-500/20 transition-colors flex items-center gap-2">
                        <i data-lucide="bookmark" class="w-4 h-4"></i> Simpan
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- 3D Viewer Column (Takes up 2 cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- 3D Viewer Component -->
                <x-viewer-3d 
                    id="main-viewer" 
                    modelUrl="{{ $organ['model_path'] }}" 
                    height="600px" 
                />

                <!-- Controls / Tools -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <button class="p-4 bg-slate-800/50 hover:bg-slate-800 border border-white/5 rounded-xl flex flex-col items-center justify-center gap-2 group transition-all">
                        <div class="p-3 rounded-full bg-cyan-500/10 text-cyan-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="scissors" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium text-slate-300">Dissection</span>
                    </button>
                    <button class="p-4 bg-slate-800/50 hover:bg-slate-800 border border-white/5 rounded-xl flex flex-col items-center justify-center gap-2 group transition-all">
                        <div class="p-3 rounded-full bg-violet-500/10 text-violet-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="layers" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium text-slate-300">Layers</span>
                    </button>
                    <button class="p-4 bg-slate-800/50 hover:bg-slate-800 border border-white/5 rounded-xl flex flex-col items-center justify-center gap-2 group transition-all">
                        <div class="p-3 rounded-full bg-rose-500/10 text-rose-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="activity" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium text-slate-300">Animation</span>
                    </button>
                    <button class="p-4 bg-slate-800/50 hover:bg-slate-800 border border-white/5 rounded-xl flex flex-col items-center justify-center gap-2 group transition-all">
                        <div class="p-3 rounded-full bg-amber-500/10 text-amber-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="info" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium text-slate-300">Labels</span>
                    </button>
                </div>
            </div>

            <!-- Details Column -->
            <div class="space-y-6">
                <!-- Description Card -->
                <div class="bg-slate-800/50 border border-white/5 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-4">Deskripsi Klinis</h3>
                    <div class="prose prose-invert prose-sm text-slate-400">
                        <p>
                            {{ $organ['description'] }}
                        </p>
                    </div>
                </div>

                <!-- Related Pathology -->
                <div class="bg-slate-800/50 border border-white/5 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Patologi Terkait</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 p-3 rounded-lg bg-white/5 hover:bg-white/10 transition-colors cursor-pointer">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 mt-0.5"></i>
                            <div>
                                <span class="block text-white font-medium text-sm">Fraktur Kranial</span>
                                <span class="text-xs text-slate-500">Trauma Kepala</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 p-3 rounded-lg bg-white/5 hover:bg-white/10 transition-colors cursor-pointer">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-amber-400 mt-0.5"></i>
                            <div>
                                <span class="block text-white font-medium text-sm">Osteoporosis</span>
                                <span class="text-xs text-slate-500">Degeneratif</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Quiz Widget -->
                <div class="bg-gradient-to-br from-cyan-900/40 to-slate-900 border border-cyan-500/20 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Uji Pengetahuan</h3>
                    <p class="text-sm text-slate-400 mb-4">Selesaikan kuis singkat tentang {{ $organ['name'] }}.</p>
                    <button class="w-full py-2 bg-cyan-600/20 hover:bg-cyan-600/30 text-cyan-300 border border-cyan-500/50 rounded-lg font-medium transition-colors">
                        Mulai Kuis
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layout>
