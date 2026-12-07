@extends('layouts.site')

@section('title', 'Bar & Drinks Catalog - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')
@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
@endphp

<!-- Dedicated Catalog Header -->
@include('catalog.partials.catalog-header')

<!-- Page Header / Hero -->
<section class="relative pt-8 pb-10 md:pt-12 md:pb-14 overflow-hidden border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-15 dark:opacity-20 pointer-events-none">
        <img src="{{ \App\Helpers\ImageHelper::url('uploads/1769330084_WhatsAppImage2026-01-24at9.52.23AM.jpeg') }}" alt="Drinks Cover" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-4">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Cellar Wines, Spirits & Rooftop Bar
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-3">
            Bar & Beverage Catalog
        </h1>

        <p class="max-w-2xl mx-auto text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
            Handcrafted signature cocktails, vintage champagnes, blended whiskies, craft beers, and chilled refreshers.
        </p>

        <div class="mt-5 flex items-center justify-center gap-3">
            <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline flex items-center gap-1">
                <span>← Back to Master Catalog</span>
            </a>
            <span class="text-zinc-300 dark:text-zinc-700">•</span>
            <a href="{{ route('catalog.food') }}" class="text-xs font-bold text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">
                View Food Menu Catalog →
            </a>
        </div>
    </div>
</section>

<!-- Filter Toolbar -->
<section class="sticky top-[61px] z-40 bg-white/95 dark:bg-pitch/95 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-800 shadow-xs py-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('catalog.drinks') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <select name="category" onchange="this.form.submit()" class="px-4 py-2 rounded-xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-bold text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50">
                    <option value="">All Drink Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-3 text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" name="alcoholic" value="" {{ !request()->has('alcoholic') || request('alcoholic') === '' ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 focus:ring-amber-500">
                        <span>All</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" name="alcoholic" value="1" {{ request('alcoholic') === '1' ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 focus:ring-amber-500">
                        <span>🍸 Alcoholic</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" name="alcoholic" value="0" {{ request('alcoholic') === '0' ? 'checked' : '' }} onchange="this.form.submit()" class="text-amber-500 focus:ring-amber-500">
                        <span>🥤 Non-Alcoholic</span>
                    </label>
                </div>
            </div>

            <div class="text-xs text-zinc-500 font-semibold flex-shrink-0">
                Found {{ $drinks->count() }} beverages
            </div>
        </form>
    </div>
</section>

<!-- Drinks Grid Section -->
<section class="py-12 bg-white dark:bg-pitch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($drinks->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($drinks as $drink)
            @php
                $waDrinkMsg = "Hello Vizit Bar, I am in Room: [Room No] and would like to order: " . $drink->name . " (₦" . number_format($drink->price) . ").";
                $drinkNameLower = strtolower($drink->name . ' ' . ($drink->category ?? ''));
            @endphp
            <div class="group rounded-3xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-100 dark:bg-zinc-900 relative">
                        @if(!empty($drink->image))
                            <img src="{{ \App\Helpers\ImageHelper::url($drink->image) }}" alt="{{ $drink->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-500/15 via-zinc-100 to-zinc-200/70 dark:from-blue-500/15 dark:via-zinc-900 dark:to-pitch text-blue-500 p-4 transition-all duration-300 group-hover:scale-105">
                                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white dark:bg-zinc-800 border-2 border-blue-500/30 shadow-md flex items-center justify-center text-5xl sm:text-6xl group-hover:scale-110 transition-transform">
                                    @if(str_contains($drinkNameLower, 'wine') || str_contains($drinkNameLower, 'champagne'))
                                        🍷
                                    @elseif(str_contains($drinkNameLower, 'beer') || str_contains($drinkNameLower, 'stout') || str_contains($drinkNameLower, 'heineken'))
                                        🍺
                                    @elseif(str_contains($drinkNameLower, 'whiskey') || str_contains($drinkNameLower, 'cognac') || str_contains($drinkNameLower, 'spirit') || str_contains($drinkNameLower, 'vodka'))
                                        🥃
                                    @elseif(str_contains($drinkNameLower, 'cocktail') || str_contains($drinkNameLower, 'martini'))
                                        🍸
                                    @elseif(str_contains($drinkNameLower, 'juice') || str_contains($drinkNameLower, 'water') || str_contains($drinkNameLower, 'soda') || str_contains($drinkNameLower, 'malt'))
                                        🥤
                                    @else
                                        🥂
                                    @endif
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-300 mt-3 font-mono">
                                    Chilled Beverage
                                </span>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                            @if(!empty($drink->category))
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md border border-white/10">
                                {{ ucfirst(str_replace('_', ' ', $drink->category)) }}
                            </span>
                            @endif
                            @if($drink->is_alcoholic)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-zinc-950">🍸 Alcohol</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h3 class="font-extrabold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors line-clamp-1">
                            {{ $drink->name }}
                        </h3>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                            {{ $drink->description ?: 'Served chilled directly to your suite or table at the Rooftop Sit-Out Lounge.' }}
                        </p>
                        <div class="pt-2 flex items-baseline justify-between">
                            <span class="text-lg font-black text-zinc-950 dark:text-white">
                                ₦{{ number_format($drink->price) }}
                            </span>
                            <span class="text-[11px] text-zinc-400 font-medium">Chilled Service</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waDrinkMsg) }}" 
                       target="_blank" 
                       rel="noopener"
                       class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm">
                        <span>WhatsApp</span>
                    </a>
                    <a href="{{ route('catalog.drinks.show', $drink->id) }}" 
                       class="flex items-center justify-center py-2.5 px-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 hover:border-zinc-400 font-semibold text-xs transition-colors">
                        <span>Details</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-24">
            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">No beverages found</h3>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Try selecting another category or alcohol preference.</p>
            <a href="{{ route('catalog.drinks') }}" class="inline-block mt-4 px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 text-xs font-bold">
                Clear Filters
            </a>
        </div>
        @endif
    </div>
</section>
@endsection
