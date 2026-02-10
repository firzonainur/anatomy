<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Human Anatomy Atlas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($systems as $system)
                    <div class="bg-slate-800 overflow-hidden shadow-lg sm:rounded-xl border border-white/5 hover:border-cyan-500/50 transition-all duration-300 group">
                        <!-- Card Header -->
                        <div class="p-6 border-b border-white/5 relative overflow-hidden">
                            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                                <i data-lucide="{{ $system->icon ?? 'layers' }}" class="w-24 h-24 text-cyan-400"></i>
                            </div>
                            <div class="flex items-center gap-3 mb-2 relative z-10">
                                <div class="p-2 bg-cyan-900/30 rounded-lg text-cyan-400">
                                    <i data-lucide="{{ $system->icon ?? 'activity' }}" class="w-6 h-6"></i>
                                </div>
                                <h3 class="text-xl font-bold text-white">{{ $system->name }}</h3>
                            </div>
                            <p class="text-slate-400 text-sm relative z-10 min-h-[40px]">{{ Str::limit($system->description, 100) }}</p>
                        </div>

                        <!-- Organ List -->
                        <div class="p-4 bg-slate-900/30">
                            <div class="space-y-2">
                                @forelse($system->organs->take(5) as $organ)
                                    <a href="{{ route('atlas.show', ['system' => $system->slug, 'organ' => $organ->slug]) }}" class="flex items-center justify-between p-2 rounded-lg hover:bg-white/5 transition-colors group/organ">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded bg-slate-800 flex items-center justify-center text-slate-500 group-hover/organ:text-cyan-400 transition-colors">
                                                <i data-lucide="box" class="w-4 h-4"></i>
                                            </div>
                                            <span class="text-slate-300 group-hover/organ:text-white font-medium text-sm">{{ $organ->name }}</span>
                                        </div>
                                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-600 group-hover/organ:text-cyan-500 transition-colors"></i>
                                    </a>
                                @empty
                                    <div class="text-center py-4 text-slate-500 text-sm italic">
                                        No organs added yet.
                                    </div>
                                @endforelse
                                
                                @if($system->organs->count() > 5)
                                    <div class="text-center pt-2">
                                        <span class="text-xs text-slate-500">+ {{ $system->organs->count() - 5 }} more organs</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Footer -->
                        <div class="px-6 py-4 bg-slate-900/50 border-t border-white/5 flex justify-between items-center">
                            <span class="text-xs text-slate-500 uppercase tracking-wider font-bold">{{ $system->organs->count() }} ORGANS</span>
                            <a href="{{ route('atlas.show', ['system' => $system->slug, 'organ' => $system->organs->first()->slug ?? '#']) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-bold flex items-center gap-1 transition-colors">
                                Explore <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($systems->isEmpty())
                <div class="text-center py-20">
                    <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="layers" class="w-10 h-10 text-slate-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">No Content Available</h3>
                    <p class="text-slate-500">The anatomy atlas is currently empty. Please check back later or add content via the admin panel.</p>
                </div>
            @endif

        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</x-app-layout>
