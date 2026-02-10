<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5">
                <div class="p-6 text-slate-300">
                    <p class="mb-6 text-lg font-medium text-white">Welcome to the Admin Area.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <a href="{{ route('admin.systems.index') }}" class="block p-6 bg-slate-900 rounded-xl border border-white/5 hover:border-cyan-500/50 hover:bg-slate-800 transition-all group">
                            <div class="flex items-center gap-4 mb-2">
                                <div class="p-3 bg-cyan-900/30 rounded-lg text-cyan-400 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                                    <i data-lucide="layers" class="w-6 h-6"></i>
                                </div>
                                <h3 class="font-bold text-white text-lg">Anatomy Systems</h3>
                            </div>
                            <p class="text-sm text-slate-500 group-hover:text-slate-400">Manage bodily systems (Skeletal, Nervous, etc.)</p>
                        </a>

                        <a href="{{ route('admin.organs.index') }}" class="block p-6 bg-slate-900 rounded-xl border border-white/5 hover:border-cyan-500/50 hover:bg-slate-800 transition-all group">
                            <div class="flex items-center gap-4 mb-2">
                                <div class="p-3 bg-purple-900/30 rounded-lg text-purple-400 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                                    <i data-lucide="box" class="w-6 h-6"></i>
                                </div>
                                <h3 class="font-bold text-white text-lg">Organs</h3>
                            </div>
                            <p class="text-sm text-slate-500 group-hover:text-slate-400">Manage 3D organs and their details.</p>
                        </a>

                        <a href="{{ route('admin.quizzes.index') }}" class="block p-6 bg-slate-900 rounded-xl border border-white/5 hover:border-cyan-500/50 hover:bg-slate-800 transition-all group">
                            <div class="flex items-center gap-4 mb-2">
                                <div class="p-3 bg-green-900/30 rounded-lg text-green-400 group-hover:bg-green-600 group-hover:text-white transition-colors">
                                    <i data-lucide="help-circle" class="w-6 h-6"></i>
                                </div>
                                <h3 class="font-bold text-white text-lg">Quizzes</h3>
                            </div>
                            <p class="text-sm text-slate-500 group-hover:text-slate-400">Create quizzes and manage questions.</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</x-app-layout>
