<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Progress Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Overall Progress Card -->
                <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-6 md:col-span-2">
                    <h3 class="text-lg font-medium text-white mb-4">Overall Progress</h3>
                    <div class="flex items-center gap-4 mb-2">
                        <div class="flex-1 h-4 bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-cyan-500 rounded-full transition-all duration-1000 ease-out" style="width: {{ $overallProgress }}%"></div>
                        </div>
                        <span class="text-2xl font-bold text-cyan-400">{{ $overallProgress }}%</span>
                    </div>
                    <p class="text-slate-400 text-sm">You have explored {{ $completedOrgans }} out of {{ $totalOrgans }} organs in the atlas.</p>
                </div>

                <!-- Quick Stats -->
                <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-6 flex flex-col justify-center items-center text-center">
                    <div class="w-12 h-12 rounded-full bg-cyan-500/20 flex items-center justify-center mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                    </div>
                    <h4 class="text-3xl font-bold text-white">{{ $completedOrgans }}</h4>
                    <p class="text-slate-400 text-sm uppercase tracking-wider font-semibold">Organs Mastered</p>
                </div>
            </div>

            <!-- Progress by System Chart -->
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5 p-6">
                <h3 class="text-lg font-medium text-white mb-6">Progress by Anatomy System</h3>
                <div class="relative h-64 w-full">
                    <canvas id="systemChart"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg border border-white/5">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-white mb-6">Recent Activity</h3>
                    
                    @if($recentProgress->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentProgress as $progress)
                                <div class="flex items-center justify-between p-4 bg-slate-900/50 rounded-lg border border-white/5 hover:border-cyan-500/30 transition-colors group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center border border-white/5 group-hover:border-cyan-500/50 transition-colors">
                                            @if($progress->completed)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-white font-medium">{{ $progress->organ->name }}</h4>
                                            <p class="text-xs text-slate-500">{{ $progress->organ->system->name }} • Last viewed {{ $progress->last_viewed_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('atlas.show', ['system' => $progress->organ->system->slug, 'organ' => $progress->organ->slug]) }}" class="px-4 py-2 bg-white/5 hover:bg-cyan-600 hover:text-white text-slate-300 rounded-lg text-sm font-medium transition-all">
                                        Continue
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10">
                            <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 14.14 14.14"/></svg>
                            </div>
                            <h3 class="text-slate-400 font-medium mb-1">No Activity Yet</h3>
                            <p class="text-slate-500 text-sm mb-6">Start exploring the Anatomy Atlas to track your progress.</p>
                            <a href="{{ route('atlas.index') }}" class="px-6 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg font-medium transition-colors">
                                Explore Atlas
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('systemChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($systemLabels) !!},
                    datasets: [{
                        label: 'Completion %',
                        data: {!! json_encode($systemData) !!},
                        backgroundColor: 'rgba(6, 182, 212, 0.5)', // Cyan-500
                        borderColor: 'rgba(6, 182, 212, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: '#94a3b8' // Slate-400
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    });
</script>
