<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnatomyX | Eksplorasi Medis Generasi Baru</title>
    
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
                        lumiver: '#06b6d4', // Cyan 500
                        accent: '#8b5cf6', // Violet 500
                        dark: '#020617', // Slate 950
                        bone: '#e2e8f0', // Slate 200
                        muscle: '#f43f5e', // Rose 500
                        nerve: '#fbbf24', // Amber 400
                    },
                    animation: {
                        'scan': 'scan 4s ease-in-out infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        scan: {
                            '0%, 100%': { top: '0%', opacity: 0 },
                            '10%, 90%': { opacity: 1 },
                            '50%': { top: '100%', opacity: 1 },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #020617;
            background-image: 
                radial-gradient(at 0% 0%, rgba(6, 182, 212, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(139, 92, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
        }

        .glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-panel {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .neon-glow {
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.5);
        }

        .accent-glow {
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.4);
        }

        .grid-bg {
            background-size: 50px 50px;
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a; 
        }
        ::-webkit-scrollbar-thumb {
            background: #334155; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569; 
        }

        .hologram-line {
            height: 2px;
            background: linear-gradient(90deg, transparent, #06b6d4, transparent);
            box-shadow: 0 0 10px #06b6d4;
        }

        .anatomy-label {
            position: absolute;
            padding: 4px 12px;
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.3);
            color: #22d3ee;
            font-size: 0.75rem;
            border-radius: 4px;
            pointer-events: none;
        }

        .anatomy-label::before {
            content: '';
            position: absolute;
            width: 8px;
            height: 8px;
            background: #06b6d4;
            border-radius: 50%;
        }
    </style>
</head>
<body class="text-slate-300 antialiased selection:bg-cyan-500/30 selection:text-cyan-200">

    @include('partials.header')

    <!-- Hero Section (Anatomy Scanner Concept) -->
    <section class="relative min-h-screen pt-20 flex items-center overflow-hidden">
        <!-- Background Grid -->
        <div class="absolute inset-0 grid-bg opacity-30 z-0"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div class="space-y-8 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-xs font-semibold tracking-wider uppercase">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    Platform Edukasi Medis v2.4
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold tracking-tight text-white leading-tight">
                    Dekode <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-violet-500">Arsitektur Manusia</span>
                </h1>
                
                <p class="text-lg text-slate-400 max-w-xl leading-relaxed">
                    Platform pembelajaran anatomi imersif dengan presisi medis tinggi. Visualisasikan struktur tubuh kompleks melalui pemindaian holografik interaktif dan modul simulasi klinis tingkat lanjut.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button class="px-8 py-4 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg font-semibold shadow-lg shadow-cyan-500/25 transition-all transform hover:scale-105 flex items-center justify-center gap-2 group">
                        <i data-lucide="search" class="w-5 h-5"></i>
                        Cari Organ
                    </button>
                    <button class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-lg font-semibold backdrop-blur-sm transition-all flex items-center justify-center gap-2 group">
                        <i data-lucide="layers" class="w-5 h-5 text-violet-400 group-hover:text-violet-300"></i>
                        Pilih Sistem
                    </button>
                </div>

                <!-- Stats / Trust Indicators -->
                <div class="flex items-center gap-8 pt-8 border-t border-white/10">
                    <div>
                        <div class="text-2xl font-bold text-white">5,000+</div>
                        <div class="text-xs text-slate-500 uppercase tracking-wide">Model Anatomi</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">45+</div>
                        <div class="text-xs text-slate-500 uppercase tracking-wide">Fakultas Mitra</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">Accurate</div>
                        <div class="text-xs text-slate-500 uppercase tracking-wide">Sertifikasi Medis</div>
                    </div>
                </div>
            </div>

            <!-- Right Content: Scanner Animation -->
            <div class="relative h-[600px] flex items-center justify-center perspective-1000 hidden lg:flex">
                <!-- Scanner Frame -->
                <div id="human-silhouette" class="relative w-[300px] h-[550px] border-x border-cyan-500/20 bg-gradient-to-b from-transparent via-cyan-500/5 to-transparent rounded-3xl transition-transform duration-100 ease-out preserve-3d">
                    
                    <!-- Virtual Human Silhouette (simplified) -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-60">
                        <svg viewBox="0 0 200 500" class="h-full w-full stroke-cyan-500/30 fill-none" stroke-width="1">
                            <path d="M100,50 C120,50 135,65 135,90 C135,110 125,125 100,130 C75,125 65,110 65,90 C65,65 80,50 100,50 Z" /> <!-- Head -->
                            <path d="M100,130 L100,200 M65,140 Q100,150 135,140" stroke-dasharray="4 4" /> <!-- Neck/Shoulders -->
                            <rect x="70" y="160" width="60" height="180" rx="10" /> <!-- Torso -->
                            <path d="M70,160 L50,300 M130,160 L150,300" /> <!-- Arms -->
                            <path d="M85,340 L80,480 M115,340 L120,480" /> <!-- Legs -->
                        </svg>
                    </div>

                    <!-- Internal Organs Icons (Floating) -->
                    <div class="absolute top-[18%] left-[45%] text-rose-500/80 animate-float" style="transform: translateZ(20px);">
                        <i data-lucide="heart" class="w-12 h-12 stroke-1"></i>
                    </div>
                    <div class="absolute top-[12%] left-[42%] text-violet-400/80 animate-float-delayed" style="transform: translateZ(20px);">
                        <i data-lucide="brain" class="w-14 h-14 stroke-1"></i>
                    </div>

                    <!-- Scanning Line -->
                    <div class="absolute w-full h-1 bg-cyan-400/50 shadow-[0_0_20px_rgba(34,211,238,0.8)] animate-scan z-20"></div>

                    <!-- Labels connecting to body parts -->
                    <div class="absolute top-[12%] -left-16 anatomy-label" style="top: 15%; --dot-x: 100%; --dot-y: 50%;">
                        <span class="font-mono text-cyan-300 tracking-wider">CEREBRUM</span>
                        <div class="absolute right-[-24px] top-1/2 w-6 h-[1px] bg-cyan-500/30"></div>
                    </div>

                    <div class="absolute top-[20%] -right-16 anatomy-label flex flex-col items-end" style="top: 22%;">
                        <span class="font-mono text-cyan-300 tracking-wider">KARDIOVASKULAR</span>
                         <span id="live-heart-rate" class="text-[10px] text-slate-400 transition-colors duration-200">Detak: 72 bpm</span>
                        <div class="absolute left-[-24px] top-1/2 w-6 h-[1px] bg-cyan-500/30"></div>
                    </div>

                     <div class="absolute bottom-[25%] -left-12 anatomy-label" style="top: 70%;">
                        <span class="font-mono text-cyan-300 tracking-wider">FEMUR</span>
                        <div class="absolute right-[-24px] top-1/2 w-6 h-[1px] bg-cyan-500/30"></div>
                    </div>

                    <!-- Data Widgets -->
                    <div class="absolute bottom-4 left-4 p-3 glass-panel rounded-lg border border-cyan-500/20 w-40">
                        <div class="text-[10px] text-slate-400 uppercase tracking-widest mb-1">Status Sistem</div>
                        <div class="flex items-center gap-2">
                             <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                             <span class="text-xs text-white font-mono">OPTIMAL</span>
                        </div>
                        <div class="h-1 w-full bg-slate-700 mt-2 rounded-full overflow-hidden">
                            <div class="h-full bg-cyan-500 w-[85%]"></div>
                        </div>
                    </div>

                     <div class="absolute top-4 right-4 p-3 glass-panel rounded-lg border border-violet-500/20 w-32">
                        <div class="text-[10px] text-slate-400 uppercase tracking-widest mb-1">Mode</div>
                        <div class="text-xs text-violet-300 font-mono">X-RAY LAYER</div>
                    </div>

                </div>

                <!-- Background glow behind scanner -->
                <div class="absolute inset-0 bg-cyan-500/5 blur-3xl -z-10 rounded-full"></div>
            </div>
        </div>
    </section>

    <!-- Anatomical Systems Strip -->
    <div id="systems" class="w-full bg-slate-900/60 backdrop-blur-md border-y border-white/5 py-6">
        <div class="max-w-7xl mx-auto px-4 overflow-x-auto no-scrollbar">
            <div class="flex space-x-6 md:justify-center min-w-max">
                <!-- System Item -->
                <a href="#" class="group flex items-center space-x-3 px-6 py-3 rounded-full border border-white/5 bg-white/5 hover:border-cyan-500/50 hover:bg-cyan-500/10 transition-all duration-300">
                    <i data-lucide="skull" class="w-5 h-5 text-slate-400 group-hover:text-cyan-400 transition-colors"></i>
                    <span class="text-sm font-medium text-slate-300 group-hover:text-white">Rangka</span>
                </a>
                
                <a href="#" class="group flex items-center space-x-3 px-6 py-3 rounded-full border border-white/5 bg-white/5 hover:border-rose-500/50 hover:bg-rose-500/10 transition-all duration-300">
                    <i data-lucide="biceps-flexed" class="w-5 h-5 text-slate-400 group-hover:text-rose-400 transition-colors"></i>
                    <span class="text-sm font-medium text-slate-300 group-hover:text-white">Otot</span>
                </a>

                <a href="#" class="group flex items-center space-x-3 px-6 py-3 rounded-full border border-white/5 bg-white/5 hover:border-amber-500/50 hover:bg-amber-500/10 transition-all duration-300">
                    <i data-lucide="activity" class="w-5 h-5 text-slate-400 group-hover:text-amber-400 transition-colors"></i>
                    <span class="text-sm font-medium text-slate-300 group-hover:text-white">Saraf</span>
                </a>

                <a href="#" class="group flex items-center space-x-3 px-6 py-3 rounded-full border border-white/5 bg-white/5 hover:border-red-500/50 hover:bg-red-500/10 transition-all duration-300">
                    <i data-lucide="heart-pulse" class="w-5 h-5 text-slate-400 group-hover:text-red-400 transition-colors"></i>
                    <span class="text-sm font-medium text-slate-300 group-hover:text-white">Kardiovaskular</span>
                </a>

                 <a href="#" class="group flex items-center space-x-3 px-6 py-3 rounded-full border border-white/5 bg-white/5 hover:border-blue-500/50 hover:bg-blue-500/10 transition-all duration-300">
                    <i data-lucide="wind" class="w-5 h-5 text-slate-400 group-hover:text-blue-400 transition-colors"></i>
                    <span class="text-sm font-medium text-slate-300 group-hover:text-white">Respirasi</span>
                </a>

                 <a href="#" class="group flex items-center space-x-3 px-6 py-3 rounded-full border border-white/5 bg-white/5 hover:border-green-500/50 hover:bg-green-500/10 transition-all duration-300">
                    <i data-lucide="utensils" class="w-5 h-5 text-slate-400 group-hover:text-green-400 transition-colors"></i>
                    <span class="text-sm font-medium text-slate-300 group-hover:text-white">Pencernaan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Features Grid (Medical-Grade) -->
    <section id="features" class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-cyan-900/5 to-transparent pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Fitur Klinis Tingkat Lanjut</h2>
                <p class="text-slate-400 max-w-2xl mx-auto">Perangkat visualisasi komprehensif yang dirancang untuk kebutuhan kurikulum medis modern dan referensi klinis.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-panel p-8 rounded-2xl group hover:border-cyan-500/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-cyan-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyan-500/20 transition-colors">
                        <i data-lucide="scissors" class="w-6 h-6 text-cyan-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Bedah Virtual (Virtual Dissection)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Simulasi pembedahan lapisan demi lapisan dengan akurasi topografis tinggi. Memungkinkan eksplorasi relasi spasial antar organ tanpa merusak spesimen kadaver.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-panel p-8 rounded-2xl group hover:border-violet-500/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-violet-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-violet-500/20 transition-colors">
                        <i data-lucide="microscope" class="w-6 h-6 text-violet-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Tampilan Histologi</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Integrasi makro ke mikro. Zoom hingga level seluler untuk melihat struktur jaringan patologis dan normal dengan pewarnaan H&E digital.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-panel p-8 rounded-2xl group hover:border-rose-500/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-rose-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-rose-500/20 transition-colors">
                        <i data-lucide="activity" class="w-6 h-6 text-rose-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Fisiologi Dinamis</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Bukan sekadar model statis. Amati mekanisme pompa jantung, kontraksi otot, dan aliran impuls saraf dalam animasi real-time berbasis fisika.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="glass-panel p-8 rounded-2xl group hover:border-amber-500/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-amber-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-amber-500/20 transition-colors">
                        <i data-lucide="alert-circle" class="w-6 h-6 text-amber-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Pustaka Patologi</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Perbandingan side-by-side antara organ sehat dan kondisi patologis umum (tumor, fraktur, infeksi) untuk diagnosis visual.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="glass-panel p-8 rounded-2xl group hover:border-slate-500/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-slate-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-slate-500/20 transition-colors">
                        <i data-lucide="file-image" class="w-6 h-6 text-slate-300"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Radiology Overlay</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Korelasikan anatomi 3D dengan hasil pencitraan medis nyata (CT Scan, MRI, X-Ray) untuk meningkatkan kemampuan interpretasi radiologis.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="glass-panel p-8 rounded-2xl group hover:border-green-500/30 transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-green-500/20 transition-colors">
                        <i data-lucide="layers-3" class="w-6 h-6 text-green-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-3">Penampang Melintang (Cross-Sections)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Lihat potongan aksial, koronal, dan sagital dari tubuh manusia di titik mana pun untuk pemahaman spasial yang mendalam.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing / Solution Tabs -->
    <section id="pricing" class="py-24 relative bg-dark">
        <div class="absolute inset-0 grid-bg opacity-20"></div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white">Solusi Berjenjang</h2>
                <p class="text-slate-400 mt-2">Pilih akses sesuai kebutuhan akademik atau profesional Anda.</p>
            </div>

            <!-- Tab Navigation -->
            <div class="flex justify-center mb-12">
                <div class="glass p-1 rounded-xl inline-flex space-x-1">
                    <button onclick="switchTab('student')" id="tab-student" class="tab-btn px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-300 bg-white/10 text-white shadow">
                        Mahasiswa
                    </button>
                    <button onclick="switchTab('professional')" id="tab-professional" class="tab-btn px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-300 text-slate-400 hover:text-white hover:bg-white/5">
                        Profesional
                    </button>
                    <button onclick="switchTab('institution')" id="tab-institution" class="tab-btn px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-300 text-slate-400 hover:text-white hover:bg-white/5">
                        Institusi
                    </button>
                </div>
            </div>

            <!-- Tab Content -->
            <div id="content-student" class="tab-content block animate-fade-in-up">
                <div class="glass-panel rounded-3xl p-8 md:p-12 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <i data-lucide="graduation-cap" class="w-64 h-64 text-cyan-500"></i>
                    </div>
                    <div class="relative z-10 grid md:grid-cols-2 gap-12 items-center">
                        <div>
                            <div class="inline-block p-3 rounded-lg bg-cyan-500/20 mb-6">
                                <i data-lucide="graduation-cap" class="w-8 h-8 text-cyan-400"></i>
                            </div>
                            <h3 class="text-3xl font-bold text-white mb-4">Paket Mahasiswa Medis</h3>
                            <p class="text-slate-300 mb-8 leading-relaxed">
                                Ideal untuk mahasiswa kedokteran preklinik. Akses tak terbatas ke atlas 3D dasar, kuis anatomi, dan materi persiapan ujian anatomi.
                            </p>
                            <ul class="space-y-4 mb-8">
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-cyan-500 mr-3 mt-0.5"></i>
                                    <span>Akses Full Atlas 3D Pria & Wanita</span>
                                </li>
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-cyan-500 mr-3 mt-0.5"></i>
                                    <span>Mode Kuis & Flashcards Cerdas</span>
                                </li>
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-cyan-500 mr-3 mt-0.5"></i>
                                    <span>Akses Mobile & Tablet</span>
                                </li>
                            </ul>
                            <button class="bg-cyan-600 hover:bg-cyan-500 text-white px-8 py-3 rounded-lg font-semibold transition-colors w-full md:w-auto">
                                Mulai Trial 14 Hari
                            </button>
                        </div>
                        <div class="hidden md:block">
                             <!-- Abstract generated graphic for student tier -->
                             <div class="w-full h-64 rounded-xl bg-gradient-to-br from-cyan-500/10 to-blue-600/10 border border-cyan-500/20 flex items-center justify-center relative backdrop-blur-sm">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-32 h-32 rounded-full border-2 border-cyan-500/30 animate-pulse-slow"></div>
                                    <div class="w-24 h-24 rounded-full border border-cyan-400/50 absolute"></div>
                                </div>
                                <span class="font-mono text-cyan-400 text-lg">STUDENT_ACCESS_LEVEL_1</span>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="content-professional" class="tab-content hidden animate-fade-in-up">
                <div class="glass-panel rounded-3xl p-8 md:p-12 relative overflow-hidden border-violet-500/30">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <i data-lucide="stethoscope" class="w-64 h-64 text-violet-500"></i>
                    </div>
                    <div class="relative z-10 grid md:grid-cols-2 gap-12 items-center">
                        <div>
                            <div class="inline-block p-3 rounded-lg bg-violet-500/20 mb-6">
                                <i data-lucide="stethoscope" class="w-8 h-8 text-violet-400"></i>
                            </div>
                            <h3 class="text-3xl font-bold text-white mb-4">Lisensi Profesional</h3>
                            <p class="text-slate-300 mb-8 leading-relaxed">
                                Untuk dokter praktik dan spesialis. Fitur edukasi pasien, simulasi bedah lanjutan, dan integrasi data radiologi untuk penjelasan kasus.
                            </p>
                            <ul class="space-y-4 mb-8">
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-violet-500 mr-3 mt-0.5"></i>
                                    <span>Semua fitur Mahasiswa + Fitur Edukasi Pasien</span>
                                </li>
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-violet-500 mr-3 mt-0.5"></i>
                                    <span>Hologram Augmented Reality (AR) Mode</span>
                                </li>
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-violet-500 mr-3 mt-0.5"></i>
                                    <span>Ekspor Gambar High-Res untuk Presentasi</span>
                                </li>
                            </ul>
                            <button class="bg-violet-600 hover:bg-violet-500 text-white px-8 py-3 rounded-lg font-semibold transition-colors w-full md:w-auto">
                                Beli Lisensi
                            </button>
                        </div>
                        <div class="hidden md:block">
                             <div class="w-full h-64 rounded-xl bg-gradient-to-br from-violet-500/10 to-purple-600/10 border border-violet-500/20 flex items-center justify-center relative backdrop-blur-sm">
                                <span class="font-mono text-violet-400 text-lg">PRO_CLINICIAN_MODE</span>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="content-institution" class="tab-content hidden animate-fade-in-up">
                <div class="glass-panel rounded-3xl p-8 md:p-12 relative overflow-hidden border-slate-500/30">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <i data-lucide="building-2" class="w-64 h-64 text-slate-300"></i>
                    </div>
                    <div class="relative z-10 grid md:grid-cols-2 gap-12 items-center">
                        <div>
                            <div class="inline-block p-3 rounded-lg bg-slate-700/50 mb-6">
                                <i data-lucide="building-2" class="w-8 h-8 text-white"></i>
                            </div>
                            <h3 class="text-3xl font-bold text-white mb-4">Solusi Institusi & Fakultas</h3>
                            <p class="text-slate-300 mb-8 leading-relaxed">
                                LMS terintegrasi untuk fakultas kedokteran. Manajemen kurikulum, Virtual Dissection Lab, dan analitik performa mahasiswa.
                            </p>
                            <ul class="space-y-4 mb-8">
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-slate-300 mr-3 mt-0.5"></i>
                                    <span>Integrasi LMS (Moodle, Blackboard, Canvas)</span>
                                </li>
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-slate-300 mr-3 mt-0.5"></i>
                                    <span>Virtual Dissection Table compatibility</span>
                                </li>
                                <li class="flex items-start text-slate-400">
                                    <i data-lucide="check-circle-2" class="w-5 h-5 text-slate-300 mr-3 mt-0.5"></i>
                                    <span>Dashboard Dosen & Manajemen Kelas</span>
                                </li>
                            </ul>
                            <button class="bg-slate-700 hover:bg-slate-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors w-full md:w-auto">
                                Hubungi Sales
                            </button>
                        </div>
                        <div class="hidden md:block">
                             <div class="w-full h-64 rounded-xl bg-gradient-to-br from-slate-700/30 to-slate-800/30 border border-slate-600/30 flex items-center justify-center relative backdrop-blur-sm">
                                <span class="font-mono text-white text-lg">INSTITUTION_HUB_V1</span>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('partials.footer')

    <!-- Scripts -->
    <script>
        // Init Icons
        lucide.createIcons();

        // Navbar Scroll Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('bg-slate-900/80', 'backdrop-blur-xl', 'shadow-lg');
            } else {
                navbar.classList.remove('bg-slate-900/80', 'backdrop-blur-xl', 'shadow-lg');
            }
        });

        // Tab Switching Logic
        function switchTab(tabName) {
            // Update Buttons
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => {
                if(btn.id === `tab-${tabName}`) {
                    btn.classList.add('bg-white/10', 'text-white', 'shadow');
                    btn.classList.remove('text-slate-400', 'hover:text-white', 'hover:bg-white/5');
                } else {
                    btn.classList.remove('bg-white/10', 'text-white', 'shadow');
                    btn.classList.add('text-slate-400', 'hover:text-white', 'hover:bg-white/5');
                }
            });

            // Update Content
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => {
                if(content.id === `content-${tabName}`) {
                    content.classList.remove('hidden');
                    // simple fade ripple
                    content.classList.remove('opacity-0');
                    content.classList.add('opacity-100');
                } else {
                    content.classList.add('hidden');
                    content.classList.remove('opacity-100');
                    content.classList.add('opacity-0');
                }
            });
        }

        // --- Interactive Scanner Logic ---
        document.addEventListener('DOMContentLoaded', () => {
            const scannerContainer = document.querySelector('.perspective-1000');
            const humanSil = document.getElementById('human-silhouette');
            const heartRateEl = document.getElementById('live-heart-rate');
            
            // 1. Parallax Effect on Mouse Move
            if(scannerContainer && humanSil) {
                scannerContainer.addEventListener('mousemove', (e) => {
                    const rect = scannerContainer.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    // Calculate rotation based on mouse position
                    const xRotation = (y - rect.height / 2) / 20; // Rotate X axis based on Y position
                    const yRotation = (x - rect.width / 2) / -20; // Rotate Y axis based on X position
                    
                    humanSil.style.transform = `rotateX(${xRotation}deg) rotateY(${yRotation}deg) scale(1.05)`;
                });
                
                scannerContainer.addEventListener('mouseleave', () => {
                    humanSil.style.transform = `rotateX(0deg) rotateY(0deg) scale(1)`;
                });
            }

            // 2. Live Heart Rate Simulator
            if(heartRateEl) {
                setInterval(() => {
                    // Randomize between 68 and 78
                    const bpm = Math.floor(Math.random() * (78 - 68 + 1) + 68);
                    heartRateEl.innerText = `Detak: ${bpm} bpm`;
                    
                    // Add a tiny 'beat' effect
                    heartRateEl.style.color = '#fb7185'; // rose-400
                    setTimeout(() => {
                        heartRateEl.style.color = '#94a3b8'; // slate-400
                    }, 200);
                }, 2000);
            }
        });
    </script>
</body>
</html>
