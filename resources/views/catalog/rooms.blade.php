@extends('layouts.site')

@section('title', 'Suites & Rooms Catalog - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')
@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
@endphp

<!-- Dedicated Catalog Header -->
@include('catalog.partials.catalog-header')

<!-- Hero Section -->
<section class="relative pt-8 pb-10 md:pt-12 md:pb-14 overflow-hidden border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-15 dark:opacity-20 pointer-events-none">
        <img src="{{ \App\Helpers\ImageHelper::url('uploads/1769021790_2025-10-1371.jpg') }}" alt="Rooms Cover" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-4">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Private Residences & Executive Suites
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-3">
            Suites & Accommodations
        </h1>

        <p class="max-w-2xl mx-auto text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
            Acoustic soundproofing, Italian thread linens, artisan marble bathrooms, and complimentary rooftop pool & daily breakfast.
        </p>

        <div class="mt-5 flex items-center justify-center gap-3">
            <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline flex items-center gap-1">
                <span>← Back to Master Catalog</span>
            </a>
            <span class="text-zinc-300 dark:text-zinc-700">•</span>
            <a href="{{ route('rooms') }}" class="text-xs font-bold text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">
                Main Suites Overview →
            </a>
        </div>
    </div>
</section>

<!-- Filter Toolbar -->
<section class="sticky top-[61px] z-40 bg-white/95 dark:bg-pitch/95 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-800 shadow-xs py-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('catalog.rooms') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <input type="number" 
                       name="min_price" 
                       value="{{ request('min_price') }}" 
                       placeholder="Min Price (₦)" 
                       class="w-32 px-3 py-2 rounded-xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50">

                <input type="number" 
                       name="max_price" 
                       value="{{ request('max_price') }}" 
                       placeholder="Max Price (₦)" 
                       class="w-32 px-3 py-2 rounded-xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50">

                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 text-xs font-bold shadow-sm">
                    Filter Suites
                </button>
                @if(request()->hasAny(['min_price', 'max_price', 'guests']))
                <a href="{{ route('catalog.rooms') }}" class="text-xs text-zinc-500 hover:text-zinc-900 dark:hover:text-white">Reset</a>
                @endif
            </div>

            <div class="text-xs text-zinc-500 font-semibold flex-shrink-0">
                Found {{ $rooms->count() }} suite tiers
            </div>
        </form>
    </div>
</section>

<!-- Rooms Grid Section -->
<section class="py-12 bg-white dark:bg-pitch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($rooms as $room)
            @php
                $firstImg = (!empty($room->images) && is_array($room->images) && count($room->images) > 0) ? $room->images[0] : null;
                $roomImg = $firstImg ? \App\Helpers\ImageHelper::url($firstImg) : $room->main_image;
            @endphp
            <div class="group rounded-3xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-200 dark:bg-zinc-800 relative">
                        <img src="{{ $roomImg }}" alt="{{ $room->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>
                        <div class="absolute top-3 left-3 z-10">
                            @if($room->slug === 'the-monarch')
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500 text-zinc-950 shadow-md">
                                ★ Presidential Flagship
                            </span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md border border-white/10">
                                Signature Suite
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 space-y-3">
                        <h3 class="font-extrabold text-xl text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            {{ $room->name }}
                        </h3>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-3 leading-relaxed">
                            {{ $room->description ?: 'Engineered for executive relaxation with acoustic noise isolation, bespoke Italian bedding, fast fiber Wi-Fi, and 24/7 room service.' }}
                        </p>
                        <div class="pt-3 border-t border-zinc-200/80 dark:border-zinc-800 flex items-baseline justify-between">
                            <div>
                                <span class="text-xs text-zinc-400 block font-medium">Direct Rate / Night</span>
                                <span class="text-2xl font-black text-zinc-950 dark:text-white">
                                    ₦{{ number_format($room->base_price) }}
                                </span>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                Breakfast & Pool Incl.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0 space-y-2">
                    <a href="{{ route('room.detail', $room->slug) }}" 
                       class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-zinc-950 hover:bg-zinc-800 dark:bg-white dark:hover:bg-zinc-100 text-white dark:text-zinc-950 font-bold text-xs transition-colors shadow-sm">
                        <span>Reserve {{ $room->name }}</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('catalog.rooms.show', $room->slug) }}" 
                       class="w-full flex items-center justify-center py-2 px-3 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 font-semibold text-xs hover:border-zinc-400 transition-colors text-center">
                        <span>Catalog Specs & Barcode</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
