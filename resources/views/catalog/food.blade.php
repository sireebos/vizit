@extends('layouts.site')

@section('title', 'Food Menu Catalog - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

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
        <img src="{{ \App\Helpers\ImageHelper::url('uploads/1769329889_resturant.jpg') }}" alt="Food Menu" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-4">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Gourmet Room Service & In-Room Dining
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-3">
            Food Menu Catalog
        </h1>

        <p class="max-w-2xl mx-auto text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
            From royal Edo delicacies and traditional pepper soups to Continental breakfasts and executive grill platters.
        </p>

        <div class="mt-5 flex items-center justify-center gap-3">
            <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline flex items-center gap-1">
                <span>← Back to Master Catalog</span>
            </a>
            <span class="text-zinc-300 dark:text-zinc-700">•</span>
            <a href="{{ route('catalog.drinks') }}" class="text-xs font-bold text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white">
                View Bar & Drinks Menu →
            </a>
        </div>
    </div>
</section>

<!-- Filter Toolbar -->
<section class="sticky top-[61px] z-40 bg-white/95 dark:bg-pitch/95 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-800 shadow-xs py-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('catalog.food') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <select name="category" onchange="this.form.submit()" class="px-4 py-2 rounded-xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-bold text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50">
                    <option value="">All Food Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-700 dark:text-zinc-300 cursor-pointer">
                    <input type="checkbox" name="vegetarian" value="1" {{ request('vegetarian') ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-zinc-300 text-amber-500 focus:ring-amber-500">
                    <span>🌱 Vegetarian Only</span>
                </label>

                <label class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-700 dark:text-zinc-300 cursor-pointer">
                    <input type="checkbox" name="vegan" value="1" {{ request('vegan') ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-zinc-300 text-amber-500 focus:ring-amber-500">
                    <span>Vegan Only</span>
                </label>
            </div>

            <div class="text-xs text-zinc-500 font-semibold flex-shrink-0">
                Found {{ $foods->count() }} delicious items
            </div>
        </form>
    </div>
</section>

<!-- Food Grid Section -->
<section class="py-12 bg-white dark:bg-pitch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($foods->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($foods as $food)
            @php
                $waOrderMsg = "Hello Vizit Room Service, I am in Room: [Room No] and would like to order: " . $food->name . " (₦" . number_format($food->price) . ").";
                $foodNameLower = strtolower($food->name . ' ' . ($food->category ?? ''));
            @endphp
            <div class="group rounded-3xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-100 dark:bg-zinc-900 relative">
                        @if(!empty($food->image))
                            <img src="{{ \App\Helpers\ImageHelper::url($food->image) }}" alt="{{ $food->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-amber-500/15 via-zinc-100 to-zinc-200/70 dark:from-amber-500/15 dark:via-zinc-900 dark:to-pitch text-amber-500 p-4 transition-all duration-300 group-hover:scale-105">
                                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white dark:bg-zinc-800 border-2 border-amber-500/30 shadow-md flex items-center justify-center text-5xl sm:text-6xl group-hover:scale-110 transition-transform">
                                    @if(str_contains($foodNameLower, 'rice') || str_contains($foodNameLower, 'jollof'))
                                        🍚
                                    @elseif(str_contains($foodNameLower, 'soup') || str_contains($foodNameLower, 'swallow') || str_contains($foodNameLower, 'egusi'))
                                        🍲
                                    @elseif(str_contains($foodNameLower, 'fish') || str_contains($foodNameLower, 'seafood'))
                                        🐟
                                    @elseif(str_contains($foodNameLower, 'meat') || str_contains($foodNameLower, 'chicken') || str_contains($foodNameLower, 'beef') || str_contains($foodNameLower, 'suya'))
                                        🍗
                                    @elseif(str_contains($foodNameLower, 'breakfast') || str_contains($foodNameLower, 'egg'))
                                        🍳
                                    @else
                                        🍽️
                                    @endif
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-300 mt-3 font-mono">
                                    Gourmet Selection
                                </span>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                            @if(!empty($food->category))
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md border border-white/10">
                                {{ $food->category }}
                            </span>
                            @endif
                            @if($food->is_vegetarian)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500 text-white">🌱 Veg</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h3 class="font-extrabold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors line-clamp-1">
                            {{ $food->name }}
                        </h3>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                            {{ $food->description ?: 'Chef-curated gourmet dish freshly cooked and delivered directly to your room.' }}
                        </p>
                        <div class="pt-2 flex items-baseline justify-between">
                            <span class="text-lg font-black text-zinc-950 dark:text-white">
                                ₦{{ number_format($food->price) }}
                            </span>
                            <span class="text-[11px] text-zinc-400 font-medium">Room Delivery</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waOrderMsg) }}" 
                       target="_blank" 
                       rel="noopener"
                       class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm">
                        <span>WhatsApp</span>
                    </a>
                    <a href="{{ route('catalog.food.show', $food->id) }}" 
                       class="flex items-center justify-center py-2.5 px-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 hover:border-zinc-400 font-semibold text-xs transition-colors">
                        <span>Details</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-24">
            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">No items found</h3>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Try resetting your category or dietary filters.</p>
            <a href="{{ route('catalog.food') }}" class="inline-block mt-4 px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 text-xs font-bold">
                Clear Filters
            </a>
        </div>
        @endif
    </div>
</section>
@endsection
