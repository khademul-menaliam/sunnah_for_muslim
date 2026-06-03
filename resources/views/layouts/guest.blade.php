<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sunnah of Life') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-50 dark:bg-slate-950">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            
            <!-- Soft Ambient Background Gradients -->
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-emerald-500/10 dark:bg-emerald-600/10 blur-[100px] pointer-events-none z-0"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-teal-500/10 dark:bg-teal-600/10 blur-[100px] pointer-events-none z-0"></div>
            
            <div class="relative z-10 flex flex-col items-center mb-6 mt-8 sm:mt-0">
                <!-- Bismillah Calligraphy SVG or Text -->
                <div class="text-emerald-700 dark:text-emerald-400 font-arabic text-3xl mb-4 opacity-80" dir="rtl">
                    بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم
                </div>

                <a href="/" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center text-3xl shadow-lg shadow-emerald-500/30 group-hover:scale-105 transition-transform">
                        ✨
                    </div>
                    <span class="text-3xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Sunnah of Life</span>
                </a>
            </div>

            <!-- Enhanced Auth Card -->
            <div class="w-full sm:max-w-md px-8 py-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border border-slate-100 dark:border-slate-800 shadow-2xl overflow-hidden sm:rounded-[2rem] relative z-10">
                {{ $slot }}
            </div>
            
            <div class="mt-10 text-center relative z-10">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
                    "And My mercy encompasses all things."
                </p>
                <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-500 mt-1">
                    — Surah Al-A'raf 7:156
                </p>
            </div>
        </div>
    </body>
</html>
