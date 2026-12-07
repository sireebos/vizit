@extends('layouts.site')

@section('title', 'Page Not Found - Vizit Hotel & Suites')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden bg-zinc-50 dark:bg-pitch">
    
    <!-- Background Ambient Glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-2xl w-full text-center relative z-10 space-y-8">
        
        <!-- Status Pill -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-xs font-bold uppercase tracking-wider">
            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
            Error 404 • Page Not Found
        </div>

        <!-- 404 Visual -->
        <div class="relative">
            <h1 class="text-8xl sm:text-9xl font-black tracking-tighter text-zinc-950 dark:text-white select-none">
                4<span class="text-amber-500">0</span>4
            </h1>
        </div>

        <div class="space-y-3">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                This destination doesn't exist.
            </h2>
            <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 max-w-md mx-auto leading-relaxed">
                The suite, photo, or link you requested might have been relocated, or the URL address was typed incorrectly.
            </p>
        </div>

        <!-- Primary Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <a href="{{ route('home') }}" 
               class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-zinc-950 hover:bg-zinc-800 dark:bg-white dark:hover:bg-zinc-100 text-white dark:text-zinc-950 font-bold text-sm transition-all shadow-md">
                ← Return to Homepage
            </a>
            <a href="{{ route('rooms') }}" 
               class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-800 dark:text-zinc-200 hover:border-amber-500 font-bold text-sm transition-all shadow-sm">
                Browse Suites & Rooms
            </a>
            <button type="button" 
                    onclick="window.openHotlineModal()" 
                    class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400 font-bold text-sm transition-all">
                VIP Concierge Desk
            </button>
        </div>

        <!-- Directory Shortcuts Bento -->
        <div class="pt-8 border-t border-zinc-200 dark:border-zinc-800/80">
            <p class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-4">Quick Directory</p>
            <div class="flex flex-wrap items-center justify-center gap-2 text-xs">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">Home</a>
                <a href="{{ route('room.detail', 'the-monarch') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">The Monarch Suite</a>
                <a href="{{ route('room.detail', 'rosewood-suite') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">Rosewood Suite</a>
                <a href="{{ route('restaurant') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">Dining Menu</a>
                <a href="{{ route('gallery') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">Photo Gallery</a>
                <a href="{{ route('contact') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">Contact & Map</a>
            </div>
        </div>

    </div>
</div>
@endsection
