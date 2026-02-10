<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AnatomyX') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background-color: #020617;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(6, 182, 212, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(139, 92, 246, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.1) 0px, transparent 50%);
                background-attachment: fixed;
                font-family: 'Outfit', sans-serif;
            }

            .glass {
                background: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .grid-bg {
                background-size: 50px 50px;
                background-image: linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                                  linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            }
        </style>
    </head>
    <body class="antialiased selection:bg-cyan-500/30 selection:text-cyan-200">
        <!-- Background Grid -->
        <div class="fixed inset-0 grid-bg opacity-30 z-0"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10">
            <!-- Logo -->
            <div class="mb-8">
                <a href="/" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="AnatomyX Logo" class="w-16 h-16 transition-transform group-hover:scale-110" />
                    <div class="text-left">
                        <h1 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-violet-500">AnatomyX</h1>
                        <p class="text-xs text-slate-400 tracking-wider">EKSPLORASI MEDIS</p>
                    </div>
                </a>
            </div>

            <!-- Login Form Card -->
            <div class="w-full sm:max-w-md px-8 py-10 glass overflow-hidden sm:rounded-2xl shadow-2xl shadow-cyan-500/10">
                {{ $slot }}
            </div>

            <!-- Back to Home Link -->
            <div class="mt-6">
                <a href="/" class="text-sm text-slate-400 hover:text-cyan-400 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </body>
</html>
