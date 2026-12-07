@extends('layouts.site')

@section('title', 'Digital Guest Catalog & Room Service - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')
@php
    $catSettings = $catalogSettings ?? \App\Models\CatalogSettings::instance();
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';

    // Unique categories
    $foodCategories = $foods->pluck('category')->filter()->unique()->values();
    $drinkCategories = $drinks->pluck('category')->filter()->unique()->values();

    // Settings config
    $displayMode = $catSettings->display_mode ?? 'grid';
    $itemsPerRow = (int) ($catSettings->items_per_row ?? 3);
    $defaultTab = $catSettings->default_tab ?? 'drinks';

    // Ensure default tab is valid among enabled sections
    if ($defaultTab === 'drinks' && !$catSettings->show_drinks_section) {
        $defaultTab = $catSettings->show_food_section ? 'food' : ($catSettings->show_rooms_section ? 'rooms' : 'all');
    } elseif ($defaultTab === 'food' && !$catSettings->show_food_section) {
        $defaultTab = $catSettings->show_drinks_section ? 'drinks' : ($catSettings->show_rooms_section ? 'rooms' : 'all');
    } elseif ($defaultTab === 'rooms' && !$catSettings->show_rooms_section) {
        $defaultTab = $catSettings->show_drinks_section ? 'drinks' : ($catSettings->show_food_section ? 'food' : 'all');
    }

    // Grid layout class based on items_per_row
    $gridColsClass = match($itemsPerRow) {
        2 => 'grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6',
        4 => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-6',
        5 => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 lg:gap-4',
        default => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6',
    };
@endphp

<!-- Dedicated In-Room Guest Catalog Header Strip (Header removed from main site layout) -->
@include('catalog.partials.catalog-header')

<!-- Page Hero / Tagline (Controlled by Admin Catalog Settings) -->
<section class="relative pt-8 pb-10 md:pt-12 md:pb-14 overflow-hidden border-b border-zinc-200/80 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-10 dark:opacity-15 pointer-events-none">
        <img src="{{ \App\Helpers\ImageHelper::url('uploads/1769329889_resturant.jpg') }}" alt="Catalog Background" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/90 dark:via-pitch/90 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <!-- Live Status Badge -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            24/7 Digital In-Room Dining & Bar Catalog
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-zinc-950 dark:text-white tracking-tight mb-3">
            Digital Guest Catalog
        </h1>

        <!-- Dynamic Tagline from Admin Catalog Settings -->
        <p class="max-w-3xl mx-auto text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed">
            {{ $catSettings->tagline ?: 'Enjoy exceptional dining at Vizit Hotel & Suites. Our restaurants serve authentic Nigerian cuisine and international dishes prepared by expert chefs.' }}
        </p>

        <!-- Quick Action Bar -->
        <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
            @if($catSettings->show_qrcode_tab)
            <button type="button" 
                    onclick="openQrModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 font-bold text-xs shadow-md hover:bg-zinc-800 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                <span>Room Desk QR Plaque</span>
            </button>
            @endif

            <button type="button" 
                    onclick="window.openHotlineModal()" 
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-800 dark:text-zinc-200 font-bold text-xs hover:border-amber-500 transition-colors shadow-xs">
                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>Call Hotline</span>
            </button>

            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Room Service, I am in Room: ____ and would like to place an order.') }}" 
               target="_blank" 
               rel="noopener"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 dark:text-emerald-400 font-bold text-xs hover:bg-emerald-500/20 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                </svg>
                <span>WhatsApp Order Desk</span>
            </a>
        </div>
    </div>
</section>

<!-- Interactive Search & Tab Dock -->
<section class="sticky top-[61px] z-40 bg-white/95 dark:bg-pitch/95 backdrop-blur-xl border-b border-zinc-200 dark:border-zinc-800 shadow-xs py-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        
        <!-- Live Instant Search Bar -->
        <div class="relative max-w-xl mx-auto">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" 
                   id="catalog-search" 
                   oninput="filterCatalogItems()"
                   placeholder="Search dishes, drinks, cocktails, or suites..." 
                   class="w-full pl-10 pr-10 py-2.5 rounded-full bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-950 dark:text-white placeholder-zinc-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-500/50">
            <button type="button" 
                    id="clear-search-btn"
                    onclick="clearSearch()" 
                    class="hidden absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Master Section Tabs (Visibility & Counts Controlled by Admin Catalog Settings) -->
        <div class="flex items-center justify-center gap-2 overflow-x-auto pb-1">
            <button type="button" 
                    onclick="switchSection('all')" 
                    id="tab-btn-all"
                    class="catalog-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 flex items-center gap-1.5 flex-shrink-0">
                <span>All Offerings</span>
                @if($catSettings->show_item_count)
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 font-bold">
                    {{ $foodCount + $drinksCount + $roomsCount }}
                </span>
                @endif
            </button>

            @if($catSettings->show_food_section)
            <button type="button" 
                    onclick="switchSection('food')" 
                    id="tab-btn-food"
                    class="catalog-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 flex items-center gap-1.5 flex-shrink-0">
                <span>🍽️ Food Menu</span>
                @if($catSettings->show_item_count)
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 font-bold">
                    {{ $foodCount }}
                </span>
                @endif
            </button>
            @endif

            @if($catSettings->show_drinks_section)
            <button type="button" 
                    onclick="switchSection('drinks')" 
                    id="tab-btn-drinks"
                    class="catalog-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 flex items-center gap-1.5 flex-shrink-0">
                <span>🍸 Bar & Drinks</span>
                @if($catSettings->show_item_count)
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 font-bold">
                    {{ $drinksCount }}
                </span>
                @endif
            </button>
            @endif

            @if($catSettings->show_rooms_section)
            <button type="button" 
                    onclick="switchSection('rooms')" 
                    id="tab-btn-rooms"
                    class="catalog-tab-btn px-4 py-1.5 rounded-full text-xs font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 flex items-center gap-1.5 flex-shrink-0">
                <span>🛏️ Suites & Rooms</span>
                @if($catSettings->show_item_count)
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-zinc-100 dark:bg-zinc-800 font-bold">
                    {{ $roomsCount }}
                </span>
                @endif
            </button>
            @endif
        </div>

    </div>
</section>

<!-- Main Catalog Content Container -->
<section class="py-10 bg-white dark:bg-pitch transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        
        <!-- ================= FOOD MENU SECTION ================= -->
        @if($catSettings->show_food_section)
        <div id="section-food-wrap" class="catalog-section-wrap space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-zinc-200 dark:border-zinc-800 pb-3">
                <div>
                    <h2 class="text-2xl font-extrabold text-zinc-950 dark:text-white tracking-tight flex items-center gap-2">
                        <span>🍽️</span> Gourmet Food Menu
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                        Authentic Edo specialties, Nigerian delicacies, and Continental executive plates.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if($catSettings->show_item_count)
                    <span class="px-3 py-1 rounded-full bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 font-semibold">
                        {{ $foodCount }} Dishes
                    </span>
                    @endif
                    <a href="{{ route('catalog.food') }}" class="cat-accent-text font-bold hover:underline">Dedicated Food Page →</a>
                </div>
            </div>

            <!-- Items Rendering (Grid, List, or Compact) -->
            @if($displayMode === 'list')
            <div class="space-y-4">
                @foreach($foods as $food)
                @php
                    $waOrderMsg = "Hello Vizit Room Service, I am in Room: [Room No] and would like to order: " . $food->name . " (₦" . number_format($food->price) . ").";
                    $foodNameLower = strtolower($food->name . ' ' . ($food->category ?? ''));
                @endphp
                <div class="catalog-card food-item group rounded-2xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs hover:border-amber-500/50 transition-all"
                     data-title="{{ strtolower($food->name) }}"
                     data-category="{{ strtolower($food->category ?? '') }}"
                     data-desc="{{ strtolower($food->description ?? '') }}"
                     data-type="food">
                    
                    <div class="flex items-start sm:items-center gap-4 flex-1 min-w-0">
                        @if($catSettings->show_images)
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-zinc-200 dark:bg-zinc-800 flex-shrink-0 relative shadow-2xs">
                            @if(!empty($food->image))
                                <img src="{{ \App\Helpers\ImageHelper::url($food->image) }}" alt="{{ $food->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-4xl sm:text-5xl bg-gradient-to-br from-amber-500/20 to-amber-500/5 text-amber-500 font-bold">
                                    🍽️
                                </div>
                            @endif
                        </div>
                        @endif

                        <div class="space-y-1 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                                    {{ $food->name }}
                                </h3>
                                @if(!empty($food->category))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-zinc-200 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                                    {{ $food->category }}
                                </span>
                                @endif
                                @if($catSettings->show_featured_badge && ($food->is_featured ?? false))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-black">
                                    ★ Featured
                                </span>
                                @endif
                            </div>
                            @if($catSettings->show_descriptions && !empty($food->description))
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2">
                                {{ $food->description }}
                            </p>
                            @endif
                            @if($food->preparation_time)
                            <div class="text-[10px] font-semibold text-zinc-400">
                                ⏱️ {{ $food->preparation_time }} mins prep time
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-3 border-t sm:border-t-0 pt-3 sm:pt-0 border-zinc-200 dark:border-zinc-800 flex-shrink-0">
                        @if($catSettings->show_prices)
                        <div class="text-left sm:text-right">
                            <span class="text-[10px] text-zinc-400 block font-semibold">Room Service</span>
                            <span class="cat-price-text font-black text-lg text-zinc-950 dark:text-white">
                                ₦{{ number_format($food->price) }}
                            </span>
                        </div>
                        @endif
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waOrderMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors">
                            <span>Order</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @elseif($displayMode === 'compact')
            <div class="space-y-2">
                @foreach($foods as $food)
                @php
                    $waOrderMsg = "Hello Vizit Room Service, I am in Room: [Room No] and would like to order: " . $food->name . " (₦" . number_format($food->price) . ").";
                @endphp
                <div class="catalog-card food-item group rounded-xl bg-zinc-50 dark:bg-zinc-900/40 border border-zinc-200/60 dark:border-zinc-800/60 px-4 py-2.5 flex items-center justify-between gap-3 hover:border-amber-500/50 transition-colors"
                     data-title="{{ strtolower($food->name) }}"
                     data-category="{{ strtolower($food->category ?? '') }}"
                     data-desc="{{ strtolower($food->description ?? '') }}"
                     data-type="food">
                    
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        @if($catSettings->show_images)
                        <div class="w-11 h-11 rounded-xl overflow-hidden bg-zinc-200 dark:bg-zinc-800 flex-shrink-0 flex items-center justify-center text-xl shadow-2xs">
                            @if(!empty($food->image))
                                <img src="{{ \App\Helpers\ImageHelper::url($food->image) }}" alt="{{ $food->name }}" class="w-full h-full object-cover">
                            @else
                                🍽️
                            @endif
                        </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-xs sm:text-sm text-zinc-950 dark:text-white truncate">
                                    {{ $food->name }}
                                </h3>
                                @if(!empty($food->category))
                                <span class="hidden sm:inline text-[10px] text-zinc-400">({{ $food->category }})</span>
                                @endif
                            </div>
                            @if($catSettings->show_descriptions && !empty($food->description))
                            <p class="text-[11px] text-zinc-400 truncate">{{ $food->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        @if($catSettings->show_prices)
                        <span class="cat-price-text font-black text-xs sm:text-sm text-zinc-950 dark:text-white">
                            ₦{{ number_format($food->price) }}
                        </span>
                        @endif
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waOrderMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="py-1 px-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition-colors">
                            Order
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @else
            <!-- Standard Grid Layout -->
            <div id="food-items-grid" class="{{ $gridColsClass }}">
                @foreach($foods as $food)
                @php
                    $waOrderMsg = "Hello Vizit Room Service, I am in Room: [Room No] and would like to order: " . $food->name . " (₦" . number_format($food->price) . ").";
                    $foodNameLower = strtolower($food->name . ' ' . ($food->category ?? ''));
                @endphp
                <div class="catalog-card food-item group rounded-3xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between"
                     data-title="{{ strtolower($food->name) }}"
                     data-category="{{ strtolower($food->category ?? '') }}"
                     data-desc="{{ strtolower($food->description ?? '') }}"
                     data-type="food">
                    
                    <div>
                        @if($catSettings->show_images)
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-100 dark:bg-zinc-900 relative">
                            @if(!empty($food->image))
                                <img src="{{ \App\Helpers\ImageHelper::url($food->image) }}" 
                                     alt="{{ $food->name }}" 
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-amber-500/15 via-zinc-100 to-zinc-200/70 dark:from-amber-500/15 dark:via-zinc-900 dark:to-pitch text-amber-500 p-4 transition-all duration-300 group-hover:scale-105">
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white dark:bg-zinc-800 border-2 border-amber-500/30 shadow-md flex items-center justify-center text-5xl sm:text-6xl group-hover:scale-110 transition-transform">
                                        @if(str_contains($foodNameLower, 'rice') || str_contains($foodNameLower, 'jollof')) 🍚
                                        @elseif(str_contains($foodNameLower, 'soup') || str_contains($foodNameLower, 'swallow') || str_contains($foodNameLower, 'egusi') || str_contains($foodNameLower, 'ogbono')) 🍲
                                        @elseif(str_contains($foodNameLower, 'fish') || str_contains($foodNameLower, 'seafood') || str_contains($foodNameLower, 'prawn')) 🐟
                                        @elseif(str_contains($foodNameLower, 'meat') || str_contains($foodNameLower, 'beef') || str_contains($foodNameLower, 'chicken') || str_contains($foodNameLower, 'turkey') || str_contains($foodNameLower, 'goat') || str_contains($foodNameLower, 'suya') || str_contains($foodNameLower, 'grill')) 🍗
                                        @elseif(str_contains($foodNameLower, 'breakfast') || str_contains($foodNameLower, 'egg') || str_contains($foodNameLower, 'omelette') || str_contains($foodNameLower, 'bread')) 🍳
                                        @elseif(str_contains($foodNameLower, 'salad') || str_contains($foodNameLower, 'veg')) 🥗
                                        @elseif(str_contains($foodNameLower, 'plantain') || str_contains($foodNameLower, 'yam') || str_contains($foodNameLower, 'potato') || str_contains($foodNameLower, 'chip')) 🥔
                                        @elseif(str_contains($foodNameLower, 'dessert') || str_contains($foodNameLower, 'cake') || str_contains($foodNameLower, 'ice cream')) 🍰
                                        @else 🍽️ @endif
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
                                @if($catSettings->show_featured_badge && ($food->is_featured ?? false))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-black">
                                    ★ Featured
                                </span>
                                @endif
                            </div>

                            @if($food->preparation_time)
                            <div class="absolute bottom-3 right-3 z-10 text-[10px] font-semibold px-2 py-1 rounded-full bg-black/60 text-zinc-300 backdrop-blur-md">
                                ⏱️ {{ $food->preparation_time }} mins
                            </div>
                            @endif
                        </div>
                        @endif

                        <div class="p-5 space-y-2">
                            <h3 class="font-extrabold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors line-clamp-1">
                                {{ $food->name }}
                            </h3>
                            
                            @if($catSettings->show_descriptions && !empty($food->description))
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                                {{ $food->description }}
                            </p>
                            @endif

                            @if($catSettings->show_prices)
                            <div class="pt-2 flex items-baseline justify-between border-t border-zinc-200/60 dark:border-zinc-800/60">
                                <span class="text-[11px] font-semibold text-zinc-400">Direct Room Rate</span>
                                <span class="cat-price-text text-lg font-black text-zinc-950 dark:text-white">
                                    ₦{{ number_format($food->price) }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waOrderMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-xs">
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
            @endif
        </div>
        @endif

        <!-- ================= DRINKS & BAR SECTION ================= -->
        @if($catSettings->show_drinks_section)
        <div id="section-drinks-wrap" class="catalog-section-wrap space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-zinc-200 dark:border-zinc-800 pb-3">
                <div>
                    <h2 class="text-2xl font-extrabold text-zinc-950 dark:text-white tracking-tight flex items-center gap-2">
                        <span>🍸</span> Bar, Cellar & Cocktails
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                        Cellar vintage wines, single malt whiskies, craft beers, cocktails, and chilled non-alcoholic beverages.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if($catSettings->show_item_count)
                    <span class="px-3 py-1 rounded-full bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 font-semibold">
                        {{ $drinksCount }} Beverages
                    </span>
                    @endif
                    <a href="{{ route('catalog.drinks') }}" class="cat-accent-text font-bold hover:underline">Dedicated Bar Page →</a>
                </div>
            </div>

            @if($displayMode === 'list')
            <div class="space-y-4">
                @foreach($drinks as $drink)
                @php
                    $waDrinkMsg = "Hello Vizit Bar, I am in Room: [Room No] and would like to order: " . $drink->name . " (₦" . number_format($drink->price) . ").";
                @endphp
                <div class="catalog-card drink-item group rounded-2xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs hover:border-amber-500/50 transition-all"
                     data-title="{{ strtolower($drink->name) }}"
                     data-category="{{ strtolower($drink->category ?? '') }}"
                     data-desc="{{ strtolower($drink->description ?? '') }}"
                     data-type="drinks">
                    
                    <div class="flex items-start sm:items-center gap-4 flex-1 min-w-0">
                        @if($catSettings->show_images)
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-zinc-200 dark:bg-zinc-800 flex-shrink-0 relative shadow-2xs">
                            @if(!empty($drink->image))
                                <img src="{{ \App\Helpers\ImageHelper::url($drink->image) }}" alt="{{ $drink->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-4xl sm:text-5xl bg-gradient-to-br from-blue-500/20 to-blue-500/5 text-blue-500 font-bold">
                                    🍸
                                </div>
                            @endif
                        </div>
                        @endif

                        <div class="space-y-1 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                                    {{ $drink->name }}
                                </h3>
                                @if(!empty($drink->category))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-zinc-200 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                                    {{ $drink->category }}
                                </span>
                                @endif
                                @if($catSettings->show_featured_badge && ($drink->is_featured ?? false))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-black">
                                    ★ Featured
                                </span>
                                @endif
                            </div>
                            @if($catSettings->show_descriptions && !empty($drink->description))
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2">
                                {{ $drink->description }}
                            </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-3 border-t sm:border-t-0 pt-3 sm:pt-0 border-zinc-200 dark:border-zinc-800 flex-shrink-0">
                        @if($catSettings->show_prices)
                        <div class="text-left sm:text-right">
                            <span class="text-[10px] text-zinc-400 block font-semibold">Chilled Rate</span>
                            <span class="cat-price-text font-black text-lg text-zinc-950 dark:text-white">
                                ₦{{ number_format($drink->price) }}
                            </span>
                        </div>
                        @endif
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waDrinkMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="inline-flex items-center gap-1.5 py-2 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors">
                            <span>Order</span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @elseif($displayMode === 'compact')
            <div class="space-y-2">
                @foreach($drinks as $drink)
                @php
                    $waDrinkMsg = "Hello Vizit Bar, I am in Room: [Room No] and would like to order: " . $drink->name . " (₦" . number_format($drink->price) . ").";
                @endphp
                <div class="catalog-card drink-item group rounded-xl bg-zinc-50 dark:bg-zinc-900/40 border border-zinc-200/60 dark:border-zinc-800/60 px-4 py-2.5 flex items-center justify-between gap-3 hover:border-amber-500/50 transition-colors"
                     data-title="{{ strtolower($drink->name) }}"
                     data-category="{{ strtolower($drink->category ?? '') }}"
                     data-desc="{{ strtolower($drink->description ?? '') }}"
                     data-type="drinks">
                    
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        @if($catSettings->show_images)
                        <div class="w-11 h-11 rounded-xl overflow-hidden bg-zinc-200 dark:bg-zinc-800 flex-shrink-0 flex items-center justify-center text-xl shadow-2xs">
                            @if(!empty($drink->image))
                                <img src="{{ \App\Helpers\ImageHelper::url($drink->image) }}" alt="{{ $drink->name }}" class="w-full h-full object-cover">
                            @else
                                🍸
                            @endif
                        </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-xs sm:text-sm text-zinc-950 dark:text-white truncate">
                                    {{ $drink->name }}
                                </h3>
                                @if(!empty($drink->category))
                                <span class="hidden sm:inline text-[10px] text-zinc-400">({{ $drink->category }})</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 flex-shrink-0">
                        @if($catSettings->show_prices)
                        <span class="cat-price-text font-black text-xs sm:text-sm text-zinc-950 dark:text-white">
                            ₦{{ number_format($drink->price) }}
                        </span>
                        @endif
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waDrinkMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="py-1 px-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition-colors">
                            Order
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @else
            <!-- Standard Grid Layout -->
            <div id="drinks-items-grid" class="{{ $gridColsClass }}">
                @foreach($drinks as $drink)
                @php
                    $waDrinkMsg = "Hello Vizit Bar, I am in Room: [Room No] and would like to order: " . $drink->name . " (₦" . number_format($drink->price) . ").";
                    $drinkNameLower = strtolower($drink->name . ' ' . ($drink->category ?? ''));
                @endphp
                <div class="catalog-card drink-item group rounded-3xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between"
                     data-title="{{ strtolower($drink->name) }}"
                     data-category="{{ strtolower($drink->category ?? '') }}"
                     data-desc="{{ strtolower($drink->description ?? '') }}"
                     data-type="drinks">
                    
                    <div>
                        @if($catSettings->show_images)
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-100 dark:bg-zinc-900 relative">
                            @if(!empty($drink->image))
                                <img src="{{ \App\Helpers\ImageHelper::url($drink->image) }}" 
                                     alt="{{ $drink->name }}" 
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-500/15 via-zinc-100 to-zinc-200/70 dark:from-blue-500/15 dark:via-zinc-900 dark:to-pitch text-blue-500 p-4 transition-all duration-300 group-hover:scale-105">
                                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white dark:bg-zinc-800 border-2 border-blue-500/30 shadow-md flex items-center justify-center text-5xl sm:text-6xl group-hover:scale-110 transition-transform">
                                        @if(str_contains($drinkNameLower, 'wine') || str_contains($drinkNameLower, 'champagne') || str_contains($drinkNameLower, 'cabernet') || str_contains($drinkNameLower, 'merlot')) 🍷
                                        @elseif(str_contains($drinkNameLower, 'beer') || str_contains($drinkNameLower, 'heineken') || str_contains($drinkNameLower, 'stout') || str_contains($drinkNameLower, 'guinness') || str_contains($drinkNameLower, 'budweiser') || str_contains($drinkNameLower, 'lager')) 🍺
                                        @elseif(str_contains($drinkNameLower, 'whiskey') || str_contains($drinkNameLower, 'whisky') || str_contains($drinkNameLower, 'cognac') || str_contains($drinkNameLower, 'vodka') || str_contains($drinkNameLower, 'hennessy') || str_contains($drinkNameLower, 'tequila') || str_contains($drinkNameLower, 'rum') || str_contains($drinkNameLower, 'gin') || str_contains($drinkNameLower, 'spirit')) 🥃
                                        @elseif(str_contains($drinkNameLower, 'cocktail') || str_contains($drinkNameLower, 'martini') || str_contains($drinkNameLower, 'mojito') || str_contains($drinkNameLower, 'margarita')) 🍸
                                        @elseif(str_contains($drinkNameLower, 'juice') || str_contains($drinkNameLower, 'exotic') || str_contains($drinkNameLower, 'smoothie')) 🧃
                                        @elseif(str_contains($drinkNameLower, 'water') || str_contains($drinkNameLower, 'eva') || str_contains($drinkNameLower, 'aquafina')) 💧
                                        @elseif(str_contains($drinkNameLower, 'malt') || str_contains($drinkNameLower, 'amstel') || str_contains($drinkNameLower, 'soda') || str_contains($drinkNameLower, 'coke') || str_contains($drinkNameLower, 'fanta') || str_contains($drinkNameLower, 'sprite') || str_contains($drinkNameLower, 'energy')) 🥤
                                        @else 🥂 @endif
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-300 mt-3 font-mono">
                                        Chilled Beverage
                                    </span>
                                </div>
                            @endif
                            
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 z-10">
                                @if(!empty($drink->category))
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md border border-white/10">
                                    {{ $drink->category }}
                                </span>
                                @endif
                                @if($catSettings->show_featured_badge && ($drink->is_featured ?? false))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-black">
                                    ★ Featured
                                </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="p-5 space-y-2">
                            <h3 class="font-extrabold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors line-clamp-1">
                                {{ $drink->name }}
                            </h3>

                            @if($catSettings->show_descriptions && !empty($drink->description))
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                                {{ $drink->description }}
                            </p>
                            @endif

                            @if($catSettings->show_prices)
                            <div class="pt-2 flex items-baseline justify-between border-t border-zinc-200/60 dark:border-zinc-800/60">
                                <span class="text-[11px] font-semibold text-zinc-400">Bottle / Serving</span>
                                <span class="cat-price-text text-lg font-black text-zinc-950 dark:text-white">
                                    ₦{{ number_format($drink->price) }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waDrinkMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-xs">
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
            @endif
        </div>
        @endif

        <!-- ================= SUITES & ROOMS SECTION ================= -->
        @if($catSettings->show_rooms_section)
        <div id="section-rooms-wrap" class="catalog-section-wrap space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-zinc-200 dark:border-zinc-800 pb-3">
                <div>
                    <h2 class="text-2xl font-extrabold text-zinc-950 dark:text-white tracking-tight flex items-center gap-2">
                        <span>🛏️</span> Hotel Suites & Accommodations
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                        Executive rooms, signature suites, and the Presidential Monarch Suite for your stay.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    @if($catSettings->show_item_count)
                    <span class="px-3 py-1 rounded-full bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 font-semibold">
                        {{ $roomsCount }} Suites Available
                    </span>
                    @endif
                    <a href="{{ route('catalog.rooms') }}" class="cat-accent-text font-bold hover:underline">Dedicated Suites Page →</a>
                </div>
            </div>

            <!-- Suites Grid -->
            <div id="rooms-items-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($rooms as $room)
                @php
                    $waRoomMsg = "Hello Vizit Reservations, I would like to inquire about reserving the " . $room->name . " (₦" . number_format($room->base_price) . "/night).";
                    $firstImg = (!empty($room->images) && is_array($room->images) && count($room->images) > 0) ? $room->images[0] : null;
                    $roomImg = $firstImg ? \App\Helpers\ImageHelper::url($firstImg) : $room->main_image;
                @endphp
                <div class="catalog-card room-item group rounded-3xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between"
                     data-title="{{ strtolower($room->name) }}"
                     data-category="suite accommodations"
                     data-desc="{{ strtolower($room->description ?? '') }}"
                     data-type="rooms">
                    
                    <div>
                        @if($catSettings->show_images)
                        <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-100 dark:bg-zinc-900 relative">
                            <img src="{{ $roomImg }}" 
                                 alt="{{ $room->name }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60"></div>
                            
                            <div class="absolute top-3 left-3 flex items-center gap-2 z-10">
                                @if($room->slug === 'the-monarch')
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-zinc-950 shadow-md">
                                    ★ Presidential Flagship
                                </span>
                                @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md border border-white/20">
                                    Signature Suite
                                </span>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="p-5 space-y-2">
                            <h3 class="font-extrabold text-lg text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                                {{ $room->name }}
                            </h3>

                            @if($catSettings->show_descriptions)
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                                {{ $room->description ?: 'Bespoke executive accommodation designed for sound sleep and maximum comfort.' }}
                            </p>
                            @endif

                            @if($catSettings->show_prices)
                            <div class="pt-3 flex items-baseline justify-between border-t border-zinc-200/60 dark:border-zinc-800/60">
                                <span class="text-[11px] font-semibold text-zinc-400">Nightly Rate</span>
                                <span class="cat-price-text text-xl font-black text-zinc-950 dark:text-white">
                                    ₦{{ number_format($room->base_price) }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 pt-0 grid grid-cols-2 gap-2">
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waRoomMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-xs">
                            <span>Inquire</span>
                        </a>
                        <a href="{{ route('catalog.rooms.show', $room->slug) }}" 
                           class="flex items-center justify-center py-2.5 px-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 hover:border-zinc-400 font-semibold text-xs transition-colors">
                            <span>Suite Specs</span>
                        </a>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- No Results Fallback Indicator -->
        <div id="catalog-no-results" class="hidden text-center py-16">
            <div class="w-16 h-16 rounded-full bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 flex items-center justify-center text-3xl mx-auto mb-4">
                🔍
            </div>
            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">No items found</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 max-w-sm mx-auto">
                No matching dishes, drinks, or suites match your query. Try a different search term or reset filters.
            </p>
            <button type="button" 
                    onclick="clearSearch()" 
                    class="mt-4 px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 text-xs font-bold">
                Reset Search
            </button>
        </div>

    </div>
</section>

<!-- QR Code Modal Plaque -->
<div id="qr-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/75 backdrop-blur-md transition-opacity duration-300 opacity-0">
    <div class="relative w-full max-w-sm rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6 sm:p-8 text-center space-y-5 shadow-2xl">
        <button type="button" 
                onclick="closeQrModal()" 
                class="absolute top-4 right-4 p-2 rounded-full text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center mx-auto text-amber-500">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
            </svg>
        </div>

        <div>
            <h3 class="text-xl font-extrabold text-zinc-950 dark:text-white">In-Room QR Plaque</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Scan from your mobile phone camera to open the instant digital room service menu.</p>
        </div>

        <div class="p-4 bg-white rounded-2xl border border-zinc-200 inline-block shadow-inner mx-auto">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode(url('/catalog')) }}&margin=10" 
                 alt="Catalog QR Code" 
                 class="w-44 h-44 mx-auto rounded-lg">
        </div>

        <div class="flex items-center justify-center gap-2 pt-2">
            <a href="{{ route('catalog.qrcode') }}" 
               class="px-4 py-2 rounded-full bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-900 dark:hover:bg-zinc-800 text-zinc-800 dark:text-zinc-200 font-bold text-xs transition-colors">
                Print Desk Plaque 🖨️
            </a>
            <button type="button" 
                    onclick="closeQrModal()" 
                    class="px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 font-bold text-xs transition-colors">
                Done
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initial active section set from Admin Default Tab
    let activeSection = '{{ $defaultTab }}';

    document.addEventListener('DOMContentLoaded', function() {
        switchSection(activeSection);
    });

    function switchSection(section) {
        activeSection = section;

        document.querySelectorAll('.catalog-tab-btn').forEach(btn => {
            btn.classList.remove('bg-zinc-950', 'dark:bg-white', 'text-white', 'dark:text-zinc-950', 'shadow-xs', 'font-bold');
            btn.classList.add('bg-white', 'dark:bg-zinc-900', 'text-zinc-700', 'dark:text-zinc-300');
        });

        const activeBtn = document.getElementById('tab-btn-' + section);
        if (activeBtn) {
            activeBtn.classList.add('bg-zinc-950', 'dark:bg-white', 'text-white', 'dark:text-zinc-950', 'shadow-xs', 'font-bold');
            activeBtn.classList.remove('bg-white', 'dark:bg-zinc-900', 'text-zinc-700', 'dark:text-zinc-300');
        }

        const foodWrap = document.getElementById('section-food-wrap');
        const drinksWrap = document.getElementById('section-drinks-wrap');
        const roomsWrap = document.getElementById('section-rooms-wrap');

        if (section === 'all') {
            if (foodWrap) foodWrap.style.display = 'block';
            if (drinksWrap) drinksWrap.style.display = 'block';
            if (roomsWrap) roomsWrap.style.display = 'block';
        } else if (section === 'food') {
            if (foodWrap) foodWrap.style.display = 'block';
            if (drinksWrap) drinksWrap.style.display = 'none';
            if (roomsWrap) roomsWrap.style.display = 'none';
        } else if (section === 'drinks') {
            if (foodWrap) foodWrap.style.display = 'none';
            if (drinksWrap) drinksWrap.style.display = 'block';
            if (roomsWrap) roomsWrap.style.display = 'none';
        } else if (section === 'rooms') {
            if (foodWrap) foodWrap.style.display = 'none';
            if (drinksWrap) drinksWrap.style.display = 'none';
            if (roomsWrap) roomsWrap.style.display = 'block';
        }

        filterCatalogItems();
    }

    function filterCatalogItems() {
        const query = (document.getElementById('catalog-search')?.value || '').toLowerCase().trim();
        const clearBtn = document.getElementById('clear-search-btn');

        if (clearBtn) {
            if (query.length > 0) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }
        }

        const cards = document.querySelectorAll('.catalog-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const type = card.getAttribute('data-type');
            const title = card.getAttribute('data-title') || '';
            const category = card.getAttribute('data-category') || '';
            const desc = card.getAttribute('data-desc') || '';

            const matchesSection = (activeSection === 'all' || activeSection === type);
            const matchesQuery = (query === '' || title.includes(query) || category.includes(query) || desc.includes(query));

            if (matchesSection && matchesQuery) {
                card.style.display = (card.classList.contains('flex') || card.classList.contains('food-item') || card.classList.contains('drink-item') || card.classList.contains('room-item')) ? 'flex' : 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const noResults = document.getElementById('catalog-no-results');
        if (noResults) {
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }
    }

    function clearSearch() {
        const searchInput = document.getElementById('catalog-search');
        if (searchInput) {
            searchInput.value = '';
            filterCatalogItems();
        }
    }

    function openQrModal() {
        const modal = document.getElementById('qr-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => { modal.classList.remove('opacity-0'); }, 10);
            document.body.style.overflow = 'hidden';
        }
    }

    function closeQrModal() {
        const modal = document.getElementById('qr-modal');
        if (modal) {
            modal.classList.add('opacity-0');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }
    }
</script>
@endpush
@endsection
