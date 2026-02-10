<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $organ->name }} - AnatomyX Atlas</title>
    <meta name="description" content="{{ Str::limit($organ->description, 160) }}">
    <meta property="og:title" content="{{ $organ->name }} - AnatomyX Atlas">
    <meta property="og:description" content="{{ Str::limit($organ->description, 160) }}">
    @if($organ->thumbnail_path)
    <meta property="og:image" content="{{ asset('storage/' . $organ->thumbnail_path) }}">
    @endif
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        lumiver: '#06b6d4',
                        accent: '#8b5cf6',
                        dark: '#020617',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>

    <style>
        body { background-color: #020617; }
        .glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-panel {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        /* Hide scrollbar for sidebar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        model-viewer {
            width: 100%;
            height: 100%;
            background-color: #000;
            --poster-color: transparent;
        }
    </style>
</head>
<body class="text-slate-300 antialiased h-screen flex flex-col overflow-hidden">

    <!-- Header -->
    <header class="h-16 glass z-50 flex items-center justify-between px-6 bg-slate-900/80">
        <div class="flex items-center gap-4">
            <a href="{{ route('atlas.index') }}" class="p-2 rounded-full hover:bg-white/10 transition-colors text-slate-400 hover:text-white" title="Back to Atlas">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div class="h-6 w-px bg-white/10"></div>
            <div class="flex items-center gap-2">
                <span class="text-slate-400 text-sm uppercase tracking-wider">{{ $system->name }}</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-600"></i>
                <h1 class="font-bold text-white text-lg tracking-tight">{{ $organ->name }}</h1>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-400 hover:text-white transition-colors">Dashboard</a>
             @if (Route::has('login'))
                @auth
                    <div class="h-8 w-8 rounded-full bg-cyan-500/20 border border-cyan-500/50 flex items-center justify-center text-cyan-400 font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg text-sm font-medium transition-colors">Login</a>
                @endauth
            @endif
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden relative">
        <!-- Sidebar Navigation -->
        <aside class="w-72 glass border-r border-white/5 flex flex-col z-20 hidden md:flex">
            <div class="p-4 border-b border-white/5">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>
                    <input type="text" placeholder="Search organs..." class="w-full bg-slate-800/50 border border-white/10 rounded-lg py-2 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/50 transition-all">
                </div>
            </div>
            
            <div class="flex-1 overflow-y-auto no-scrollbar p-2 space-y-1">
                @foreach($system->organs as $org)
                    <a href="{{ route('atlas.show', ['system' => $system->slug, 'organ' => $org->slug]) }}" 
                       class="flex items-center gap-3 px-3 py-3 rounded-lg border transition-all duration-200 group {{ $org->id === $organ->id ? 'bg-cyan-500/10 border-cyan-500/30 text-white' : 'border-transparent hover:bg-white/5 text-slate-400 hover:text-slate-200' }}">
                        <div class="w-8 h-8 rounded-md flex items-center justify-center {{ $org->id === $organ->id ? 'bg-cyan-500/20 text-cyan-400' : 'bg-slate-800 text-slate-500 group-hover:bg-slate-700 group-hover:text-slate-300' }}">
                            <i data-lucide="box" class="w-4 h-4"></i>
                        </div>
                        <span class="text-sm font-medium">{{ $org->name }}</span>
                        @if($org->id === $organ->id)
                            <div class="ml-auto w-1.5 h-1.5 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.8)]"></div>
                        @endif
                    </a>
                @endforeach
            </div>
            
            <div class="p-4 border-t border-white/5 bg-slate-900/50">
                <p class="text-xs text-slate-500 text-center">Select an organ to view details</p>
            </div>
        </aside>

        <!-- Main Content (3D Viewer) -->
        <main class="flex-1 relative bg-gradient-to-b from-slate-900 to-black">
            @if($organ->model_path || optional($organ->assets->first())->file_path)
                @php
                    // Determine the correct path
                    $modelPath = $organ->model_path 
                        ? asset('storage/' . $organ->model_path) 
                        : asset('storage/' . $organ->assets->first()->file_path);
                    
                    $thumbnailPath = $organ->thumbnail_path 
                        ? asset('storage/' . $organ->thumbnail_path) 
                        : null;
                @endphp

                <model-viewer 
                    src="{{ $modelPath }}" 
                    poster="{{ $thumbnailPath }}"
                    alt="3D model of {{ $organ->name }}"
                    loading="eager"
                    camera-controls
                    auto-rotate
                    shadow-intensity="1.5"
                    shadow-softness="1"
                    exposure="1"
                    environment-image="neutral"
                    interaction-prompt="auto"
                    ar
                    ar-modes="webxr scene-viewer quick-look"
                    class="w-full h-full focus:outline-none"
                    style="background: radial-gradient(circle at center, #1e293b 0%, #020617 100%);"
                >
                    <!-- Custom Progress Bar (Optional) -->
                    <div class="progress-bar hide" slot="progress-bar">
                        <div class="update-bar"></div>
                    </div>
                    
                    <!-- AR Button -->
                    <button slot="ar-button" class="absolute top-4 right-4 bg-white text-black px-4 py-2 rounded-full font-bold text-xs tracking-wider flex items-center gap-2 shadow-lg hover:scale-105 transition-transform z-10">
                        <i data-lucide="box" class="w-4 h-4"></i>
                        VIEW AR
                    </button>
                    
                    <!-- Controls Overlay -->
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-4 bg-slate-900/80 backdrop-blur-md rounded-full px-6 py-3 border border-white/10 shadow-2xl z-10">
                         <button onclick="document.querySelector('model-viewer').zoom(-1)" class="p-2 hover:bg-white/10 rounded-full text-slate-400 hover:text-white transition-colors" title="Zoom Out">
                            <i data-lucide="minus" class="w-5 h-5"></i>
                        </button>
                        <div class="w-px h-6 bg-white/10"></div>
                        <button onclick="const mv = document.querySelector('model-viewer'); mv.cameraOrbit = '0deg 75deg 105%'; mv.jumpCameraToGoal();" class="p-2 hover:bg-white/10 rounded-full text-slate-400 hover:text-white transition-colors" title="Reset View">
                            <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                        </button>
                        <div class="w-px h-6 bg-white/10"></div>
                        <button onclick="document.querySelector('model-viewer').zoom(1)" class="p-2 hover:bg-white/10 rounded-full text-slate-400 hover:text-white transition-colors" title="Zoom In">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                        </button>
                    </div>

                </model-viewer>
            @else
                <!-- Fallback / Empty State -->
                <div class="flex items-center justify-center h-full flex-col text-slate-500">
                    <div class="w-20 h-20 rounded-full bg-slate-800 flex items-center justify-center mb-6 animate-pulse">
                        <i data-lucide="box" class="w-10 h-10 opacity-50"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">No 3D Model Available</h3>
                    <p class="max-w-md text-center">The 3D asset for this organ hasn't been uploaded yet. Please upload a .glb model in the admin panel.</p>
                    
                    <a href="{{ route('admin.dashboard') }}" class="mt-8 px-6 py-3 bg-cyan-600/20 text-cyan-400 border border-cyan-500/50 rounded-lg hover:bg-cyan-600/30 transition-all flex items-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        Upload Model
                    </a>
                </div>
            @endif

            <!-- Mobile Info Drawer / Floating Panel -->
            <div class="absolute top-6 left-6 max-w-sm w-full z-0 hidden md:block">
                 <div class="glass-panel p-6 rounded-2xl border border-white/10 shadow-xl">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest mb-1 block">Organ Detail</span>
                            <h2 class="text-2xl font-bold text-white leading-tight">{{ $organ->name }}</h2>
                        </div>
                        <div class="p-2 bg-white/5 rounded-lg">
                            <i data-lucide="info" class="w-5 h-5 text-slate-400"></i>
                        </div>
                    </div>
                    
                    <p class="text-slate-400 text-sm leading-relaxed mb-6 max-h-40 overflow-y-auto custom-scrollbar">
                        {{ $organ->description ?: 'No detailed description available for this organ.' }}
                    </p>
                    
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="bg-white/5 p-3 rounded-lg border border-white/5 hover:border-cyan-500/30 transition-colors">
                            <div class="text-[10px] text-slate-500 uppercase tracking-wider mb-1">System</div>
                            <div class="text-sm font-medium text-slate-200">{{ $system->name }}</div>
                        </div>
                         <div class="bg-white/5 p-3 rounded-lg border border-white/5 hover:border-cyan-500/30 transition-colors">
                            <div class="text-[10px] text-slate-500 uppercase tracking-wider mb-1">Status</div>
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <div class="text-sm font-medium text-slate-200">Active</div>
                            </div>
                        </div>
                    </div>

                    @if($organ->quiz)
                        <a href="{{ route('quizzes.show', $organ->slug) }}" class="block w-full py-3 bg-cyan-600 hover:bg-cyan-500 text-white text-center rounded-xl font-bold transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="brain-circuit" class="w-4 h-4"></i>
                            Start Quiz
                        </a>
                    @endif
                 </div>
            </div>
            
            <!-- Mobile Toggle for Info -->
            <div class="absolute bottom-24 right-6 md:hidden z-20">
                <button class="bg-cyan-600 p-4 rounded-full shadow-lg text-white" onclick="document.getElementById('mobile-info').classList.toggle('translate-y-full')">
                    <i data-lucide="info" class="w-6 h-6"></i>
                </button>
            </div>
            
            <!-- Mobile Info Sheet -->
            <div id="mobile-info" class="absolute bottom-0 left-0 right-0 bg-slate-900 border-t border-white/10 p-6 rounded-t-3xl shadow-2xl transform translate-y-full transition-transform duration-300 md:hidden z-30">
                <div class="w-12 h-1 bg-slate-700 rounded-full mx-auto mb-6"></div>
                <h2 class="text-2xl font-bold text-white mb-2">{{ $organ->name }}</h2>
                <p class="text-slate-400 text-sm mb-6">{{ $organ->description }}</p>
                <div class="flex gap-4">
                     <button onclick="markAsLearned()" class="flex-1 py-3 bg-slate-800 border border-white/10 text-white rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-slate-700 transition-colors">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        Mark Learned
                    </button>
                    @if($organ->quiz)
                        <a href="{{ route('quizzes.show', $organ->slug) }}" class="flex-1 py-3 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-bold flex items-center justify-center gap-2 transition-colors">
                            <i data-lucide="brain-circuit" class="w-4 h-4"></i>
                            Quiz
                        </a>
                    @endif
                </div>
            </div>

        </main>
    </div>

    <!-- Mark as Learned Button (Desktop) -->
    <div class="hidden md:block absolute top-6 right-6 z-20">
        <button onclick="markAsLearned()" class="bg-slate-900/80 backdrop-blur-md border border-white/10 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 hover:bg-cyan-600 hover:border-cyan-500 transition-all shadow-lg group">
            <i data-lucide="check-circle" class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors"></i>
            Mark as Learned
        </button>
    </div>

    <script>
        lucide.createIcons();

        function markAsLearned() {
            const organId = {{ $organ->id }};
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('{{ route('progress.update') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    organ_id: organId,
                    completed: true
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Visual feedback
                    const buttons = document.querySelectorAll('button[onclick="markAsLearned()"]');
                    buttons.forEach(btn => {
                        btn.innerHTML = '<i data-lucide="check" class="w-4 h-4"></i> Learned';
                        btn.classList.add('bg-green-600', 'border-green-500');
                        btn.classList.remove('bg-slate-900/80', 'bg-cyan-600', 'hover:bg-cyan-600');
                    });
                    lucide.createIcons(); // refresh icons
                    
                    // Show toast (simple alert for now)
                    // alert('Progress saved!');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
