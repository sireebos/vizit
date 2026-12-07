@extends('layouts.site')

@section('title', 'The Vizit Restaurant & Rooftop Lounge - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO HEADER: Culinary Sanctuary & Rooftop Lounge                       -->
<!-- ========================================================================= -->
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105" 
         style="background-image: url('{{ url('/uploads/home/hero_slide_2_1768613295.jpg') }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-black/70 to-black"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <!-- Eyebrow Pill -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-400 text-xs font-semibold uppercase tracking-wider shadow-sm">
            <span>🍽️ Artisanal Gastronomy & Rooftop Lounge</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
            {{ $page->content('hero_title', 'The Vizit Restaurant & Rooftop Lounge') }}
        </h1>

        <p class="text-sm sm:text-base text-zinc-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Where authentic Nigerian flavors unite with international culinary finesse. Savor over 80 curated dishes prepared with farm-fresh ingredients, accompanied by handcrafted cocktails at our panoramic rooftop lounge in Benin City.
        </p>

        <!-- Metrics & Trust Tags -->
        <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 pt-4 text-xs text-zinc-400">
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>80+ Curated Dishes</span>
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span>Rooftop Sunset Lounge & Bar</span>
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <span>24/7 In-Suite Room Delivery</span>
            </span>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. SEARCH & CATEGORY FILTER DOCK                                          -->
<!-- ========================================================================= -->
<section class="relative z-30 -mt-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-2xl shadow-xl p-4 sm:p-6 transition-colors space-y-4">
        
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            
            <!-- Category Pills -->
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto" id="categoryFilterGroup">
                <button type="button" 
                        onclick="filterMenuCategory('all')" 
                        class="menu-cat-btn active px-4 py-2 rounded-xl text-xs font-bold transition-all bg-zinc-950 text-white dark:bg-white dark:text-zinc-950 shadow-sm"
                        data-category="all">
                    All Dishes ({{ count($menuItems ?? []) }})
                </button>
                <button type="button" 
                        onclick="filterMenuCategory('main_course')" 
                        class="menu-cat-btn px-4 py-2 rounded-xl text-xs font-semibold transition-all border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white"
                        data-category="main_course">
                    Main Courses
                </button>
                <button type="button" 
                        onclick="filterMenuCategory('appetizer')" 
                        class="menu-cat-btn px-4 py-2 rounded-xl text-xs font-semibold transition-all border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white"
                        data-category="appetizer">
                    Appetizers & Starters
                </button>
                <button type="button" 
                        onclick="filterMenuCategory('breakfast')" 
                        class="menu-cat-btn px-4 py-2 rounded-xl text-xs font-semibold transition-all border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white"
                        data-category="breakfast">
                    Breakfast
                </button>
            </div>

            <!-- Instant Search Bar -->
            <div class="relative w-full md:w-72">
                <input type="text" 
                       id="menuSearchInput" 
                       oninput="searchMenuItems()" 
                       placeholder="Search dishes, ingredients..." 
                       class="w-full text-xs font-medium pl-9 pr-4 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

        </div>

        <div id="searchMatchCount" class="text-xs text-zinc-500 hidden pt-1"></div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. CURATED DISHES GRID                                                    -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8" id="menuItemsGrid">
            @forelse($menuItems ?? [] as $item)
            @php
                $itemCat = $item->category ?? 'main_course';
                $price = $item->price ?? 0;
                $hasImg = !empty($item->image);
            @endphp
            <div class="menu-item-card group rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between"
                 data-category="{{ $itemCat }}"
                 data-name="{{ strtolower($item->name) }}"
                 data-desc="{{ strtolower($item->description ?? '') }}">
                
                <div>
                    <!-- Dish Image or Luxury Culinary Icon -->
                    <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100 dark:bg-zinc-900">
                        @if($hasImg)
                        <img src="@imgUrl($item->image)" 
                             alt="{{ $item->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                        <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-zinc-100 to-zinc-200 dark:from-zinc-900 dark:to-zinc-950">
                            <span class="text-3xl text-amber-500/80 mb-2">🍽️</span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Vizit Culinary Selection</span>
                        </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>

                        <!-- Category Badge -->
                        <div class="absolute top-3 left-3 z-10 px-2.5 py-0.5 rounded-full bg-black/70 backdrop-blur-md border border-white/20 text-white text-[10px] font-semibold uppercase tracking-wider">
                            {{ ucfirst(str_replace('_', ' ', $itemCat)) }}
                        </div>

                        <!-- Price Tag -->
                        <div class="absolute bottom-3 left-3 z-10 px-3 py-1 rounded-lg bg-amber-500 text-black text-xs font-black shadow">
                            ₦{{ number_format($price) }}
                        </div>
                    </div>

                    <!-- Dish Info -->
                    <div class="p-5 sm:p-6 space-y-2">
                        <h3 class="text-base sm:text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            {{ $item->name }}
                        </h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-2">
                            {{ $item->description ?? 'Prepared with fresh ingredients and authentic seasonings by our executive hospitality chefs.' }}
                        </p>
                    </div>
                </div>

                <!-- Action Row -->
                <div class="p-5 sm:p-6 pt-0 border-t border-zinc-100 dark:border-zinc-900 mt-2">
                    <div class="pt-3 flex items-center justify-between gap-2">
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Restaurant, I would like to order: ' . $item->name . ' (₦' . number_format($price) . ')') }}" 
                           target="_blank"
                           class="flex-1 py-2 px-3 text-center text-xs font-bold rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors">
                            Order to Room / Table →
                        </a>
                        <button type="button" 
                                onclick="openConciergeModal('Order: {{ $item->name }}')" 
                                class="p-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 transition-colors"
                                title="Order via Phone">
                            <span class="text-xs">📞</span>
                        </button>
                    </div>
                </div>

            </div>
            @empty
            <div class="col-span-full py-16 text-center space-y-4">
                <div class="text-4xl">🍽️</div>
                <h3 class="text-xl font-bold text-zinc-950 dark:text-white">Menu Updating</h3>
                <p class="text-xs text-zinc-500">Our chefs are refreshing the seasonal selections. Please contact the front desk for immediate orders.</p>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. ROOFTOP LOUNGE & COCKTAIL SANCTUARY                                    -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-500 text-xs font-bold uppercase tracking-wider">
                    🍸 Rooftop Sit-Out & Bar
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                    Sunset Cocktails & Skyline Panoramas
                </h2>

                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed font-normal">
                    Elevate your evening at the Vizit Rooftop Lounge. Overlooking the vibrant skyline of Benin City, our open-air terrace serves artisan mixology cocktails, vintage champagnes, cognac, and chilled lagers accompanied by smooth ambient sounds.
                </p>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="p-3.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-0.5">
                        <div class="text-xs text-amber-500 font-bold">Cocktail Hour</div>
                        <div class="text-sm font-extrabold text-zinc-950 dark:text-white">4:00 PM – Late</div>
                    </div>
                    <div class="p-3.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-0.5">
                        <div class="text-xs text-amber-500 font-bold">Bar Selection</div>
                        <div class="text-sm font-extrabold text-zinc-950 dark:text-white">71+ Premium Drinks</div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="button" 
                            onclick="openConciergeModal('Rooftop Lounge Table Reservation')"
                            class="inline-flex items-center gap-2 py-3 px-6 rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 font-bold text-xs shadow-md transition-all">
                        <span>Reserve Rooftop VIP Table</span>
                        <span>→</span>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6 relative">
                <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-900 overflow-hidden shadow-2xl aspect-[16/10]">
                    <img src="@imgUrl($siteSettings->restaurant_image ?? 'https://vizithotelsuites.com/storage/uploads/1769329200_WhatsAppImage2026-01-24at9.52.23AM.jpeg')" 
                         alt="Rooftop Sit-Out & Bar" 
                         class="w-full h-full object-cover">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Fast Client-Side Search & Filter Script -->
<script>
    let activeCategory = 'all';

    function filterMenuCategory(cat) {
        activeCategory = cat;
        document.querySelectorAll('.menu-cat-btn').forEach(btn => {
            if (btn.getAttribute('data-category') === cat) {
                btn.classList.add('bg-zinc-950', 'text-white', 'dark:bg-white', 'dark:text-zinc-950', 'shadow-sm');
                btn.classList.remove('border', 'border-zinc-200', 'dark:border-zinc-800', 'text-zinc-600', 'dark:text-zinc-400');
            } else {
                btn.classList.remove('bg-zinc-950', 'text-white', 'dark:bg-white', 'dark:text-zinc-950', 'shadow-sm');
                btn.classList.add('border', 'border-zinc-200', 'dark:border-zinc-800', 'text-zinc-600', 'dark:text-zinc-400');
            }
        });
        searchMenuItems();
    }

    function searchMenuItems() {
        const query = (document.getElementById('menuSearchInput').value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.menu-item-card');
        let matchCount = 0;

        cards.forEach(card => {
            const cat = card.getAttribute('data-category');
            const name = card.getAttribute('data-name');
            const desc = card.getAttribute('data-desc');

            const matchesCategory = (activeCategory === 'all' || cat === activeCategory);
            const matchesQuery = (!query || name.includes(query) || desc.includes(query));

            if (matchesCategory && matchesQuery) {
                card.style.display = '';
                matchCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const countEl = document.getElementById('searchMatchCount');
        if (query.length > 0) {
            countEl.textContent = `Showing ${matchCount} match${matchCount === 1 ? '' : 'es'} for "${query}"`;
            countEl.classList.remove('hidden');
        } else {
            countEl.classList.add('hidden');
        }
    }
</script>

@endsection
