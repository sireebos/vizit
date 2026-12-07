@extends('layouts.site')

@section('title', $page->seo_title ?? ('Executive Suites & Rooms - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites')))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO HEADER: Million-Dollar SaaS Minimalist Title & Subtitle           -->
<!-- ========================================================================= -->
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105" 
         style="background-image: url('{{ !empty($page->content('hero_image')) ? \App\Helpers\ImageHelper::url($page->content('hero_image')) : url('/uploads/home/hero_slide_1_1768613295.jpg') }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/60 to-black"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <!-- Eyebrow Pill -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-400 text-xs font-semibold uppercase tracking-wider shadow-sm">
            <span>✦ Bespoke Executive Accommodation</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
            {{ $page->content('hero_title', 'Our Luxury Suites & Rooms') }}
        </h1>

        <p class="text-sm sm:text-base text-zinc-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Engineered for restorative sleep and executive productivity. Every suite features high-thread Egyptian linens, memory foam mattresses, high-speed fiber Wi-Fi, and 24/7 dedicated room service in Benin City.
        </p>

        <!-- Trust Badges -->
        <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 pt-4 text-xs text-zinc-400">
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Best Rates Guaranteed Direct</span>
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span>5 Curated Room Tiers</span>
            </span>
            <span>•</span>
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <span>24/7 VIP Concierge</span>
            </span>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. SEARCH & FILTER DOCK                                                   -->
<!-- ========================================================================= -->
<section class="relative z-30 -mt-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-zinc-200/90 dark:border-zinc-800 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-2xl shadow-xl p-4 sm:p-5 transition-colors">
        <form action="{{ route('rooms') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 items-end">
            
            <!-- Check-In -->
            <div class="space-y-1">
                <label for="check_in" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Check-In Date
                </label>
                <input type="date" 
                       id="check_in" 
                       name="check_in" 
                       value="{{ request('check_in', date('Y-m-d')) }}"
                       min="{{ date('Y-m-d') }}"
                       class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
            </div>

            <!-- Check-Out -->
            <div class="space-y-1">
                <label for="check_out" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Check-Out Date
                </label>
                <input type="date" 
                       id="check_out" 
                       name="check_out" 
                       value="{{ request('check_out', date('Y-m-d', strtotime('+1 day'))) }}"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
            </div>

            <!-- Guests -->
            <div class="space-y-1">
                <label for="guests" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Guests
                </label>
                <select id="guests" 
                        name="guests" 
                        class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                    <option value="1" {{ request('guests') == 1 ? 'selected' : '' }}>1 Guest</option>
                    <option value="2" {{ request('guests', 2) == 2 ? 'selected' : '' }}>2 Guests</option>
                    <option value="3" {{ request('guests') == 3 ? 'selected' : '' }}>3 Guests</option>
                    <option value="4" {{ request('guests') == 4 ? 'selected' : '' }}>4+ Guests / Family</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <button type="submit" 
                        class="flex-1 py-2.5 px-4 text-xs font-bold rounded-lg bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all shadow-md flex items-center justify-center gap-2">
                    <span>Search</span>
                    <span>→</span>
                </button>
                @if(request()->hasAny(['check_in', 'check_out', 'guests']))
                <a href="{{ route('rooms') }}" 
                   class="py-2.5 px-3 text-xs font-medium rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-red-500 transition-colors"
                   title="Reset filters">
                    Reset
                </a>
                @endif
            </div>

        </form>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. ACTIVE SEARCH RESULTS STATUS (If filtered)                             -->
<!-- ========================================================================= -->
@if(isset($searchInfo) && $searchInfo['has_search'])
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <div class="p-4 rounded-xl border border-amber-500/30 bg-amber-500/10 dark:bg-amber-500/5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-2 text-zinc-800 dark:text-zinc-200">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            <span>
                Filtered by: 
                @if(!empty($searchInfo['check_in'])) Check-in: <strong>{{ $searchInfo['check_in'] }}</strong> @endif
                @if(!empty($searchInfo['check_out'])) • Check-out: <strong>{{ $searchInfo['check_out'] }}</strong> @endif
                • Guests: <strong>{{ $searchInfo['guests'] }}</strong>
            </span>
        </div>
        <a href="{{ route('rooms') }}" class="font-bold text-amber-600 dark:text-amber-400 hover:underline">
            Show All 5 Suites ✕
        </a>
    </div>
</div>
@endif

<!-- ========================================================================= -->
<!-- 4. SUITES CATALOG GRID: World-Class Bento Layout                           -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($roomTypes as $room)
            @php
                $isMonarch = str_contains(strtolower($room->name), 'monarch');
                $price = $room->base_price ?? 0;
            @endphp
            <div class="group rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 flex flex-col justify-between {{ $isMonarch ? 'md:col-span-2 lg:col-span-3 border-amber-500/30 dark:border-amber-500/30' : '' }}">
                
                <div>
                    <!-- Room Media Header -->
                    <div class="relative overflow-hidden bg-zinc-100 dark:bg-zinc-900 {{ $isMonarch ? 'aspect-[21/9] sm:aspect-[21/9] min-h-[260px]' : 'aspect-[16/10]' }}">
                        <img src="@imgUrl($room->main_image ?? $room->featured_image, '/storage/uploads/1769329243_WhatsAppImage2026-01-24at11.41.42AM.jpeg')" 
                             alt="{{ $room->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        
                        <!-- Top Tag -->
                        <div class="absolute top-3.5 left-3.5 z-10 flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/75 backdrop-blur-md border border-white/20 text-white text-[11px] font-semibold">
                            @if($isMonarch)
                                <span class="text-amber-400">👑 Flagship Suite</span>
                            @else
                                <span>{{ $room->subtitle ?? 'Executive Suite' }}</span>
                            @endif
                        </div>

                        <!-- Price Pill -->
                        <div class="absolute bottom-3.5 left-3.5 z-10 px-3.5 py-1.5 rounded-xl bg-amber-500 text-black shadow-lg">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-black/80">Rate / Night</div>
                            <div class="text-lg sm:text-xl font-black">
                                ₦{{ number_format($price) }}
                            </div>
                        </div>

                        @if($room->stars)
                        <div class="absolute top-3.5 right-3.5 z-10 px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-md text-amber-400 text-xs font-bold flex items-center gap-1">
                            <span>★</span>
                            <span>{{ $room->stars }}.0</span>
                        </div>
                        @endif
                    </div>

                    <!-- Room Content -->
                    <div class="p-6 sm:p-7 space-y-4">
                        <div class="space-y-1.5">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                                {{ $room->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-3">
                                {{ $room->description ?? 'Experience tranquility and modern sophistication with premium Egyptian cotton bedding, designer lighting, and executive work space.' }}
                            </p>
                        </div>

                        <!-- Key Specs Pills -->
                        <div class="flex flex-wrap gap-2 pt-1 text-xs">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-900/50">
                                <span>👥</span> Up to {{ $room->max_occupancy ?? 2 }} Guests
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-900/50">
                                <span>⚡</span> High-Speed Wi-Fi
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-900/50">
                                <span>📺</span> Smart TV
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-900/50">
                                <span>🍳</span> Breakfast Opt
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="p-6 sm:p-7 pt-0 space-y-2.5 border-t border-zinc-100 dark:border-zinc-900 mt-2">
                    <a href="{{ route('search', ['room' => $room->slug]) }}" 
                       class="w-full py-3 px-4 text-center text-xs font-bold rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all shadow-md block">
                        Reserve {{ $room->name }} →
                    </a>

                    <div class="grid {{ $isMonarch ? 'grid-cols-1 sm:grid-cols-3' : 'grid-cols-2' }} gap-2">
                        <a href="{{ route('room.detail', $room->slug) }}" 
                           class="py-2.5 px-3 text-center text-xs font-semibold rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 hover:border-zinc-400 dark:hover:border-zinc-700 transition-colors block">
                            Full Details
                        </a>
                        <button type="button" 
                                onclick="openConciergeModal('{{ $room->name }}')"
                                class="py-2.5 px-3 text-center text-xs font-semibold rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 hover:text-amber-600 transition-colors flex items-center justify-center gap-1">
                            <span class="text-emerald-500">📞</span>
                            <span>Inquire</span>
                        </button>
                        @if($isMonarch)
                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to inquire about ' . $room->name) }}" 
                           target="_blank"
                           class="py-2.5 px-3 text-center text-xs font-semibold rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/20 transition-all flex items-center justify-center gap-1">
                            <span>💬</span>
                            <span>WhatsApp VIP</span>
                        </a>
                        @endif
                    </div>
                </div>

            </div>
            @empty
            <div class="col-span-full py-16 text-center space-y-4">
                <div class="text-4xl">🏨</div>
                <h3 class="text-xl font-bold text-zinc-950 dark:text-white">No Suites Found</h3>
                <p class="text-sm text-zinc-500">Please adjust your dates or guest count to check other options.</p>
                <a href="{{ route('rooms') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-zinc-950 text-white dark:bg-white dark:text-zinc-950 text-xs font-bold">
                    View All Suites
                </a>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. INCLUDED LUXURY EXPERIENCE BANNER                                      -->
<!-- ========================================================================= -->
<section class="py-16 border-t border-zinc-200 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center sm:text-left">
            
            <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-2xl text-amber-500">⚡</div>
                <h4 class="text-sm font-bold text-zinc-950 dark:text-white">Express VIP Check-in</h4>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">Zero wait times with personalized private suite registration.</p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-2xl text-amber-500">🏊</div>
                <h4 class="text-sm font-bold text-zinc-950 dark:text-white">Rooftop Pool Access</h4>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">Complimentary access to our panoramic rooftop pool sanctuary.</p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-2xl text-amber-500">✈</div>
                <h4 class="text-sm font-bold text-zinc-950 dark:text-white">Airport Pickup Available</h4>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">Chauffeured airport transfer upon request for your peace of mind.</p>
            </div>

            <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-2xl text-amber-500">🛡</div>
                <h4 class="text-sm font-bold text-zinc-950 dark:text-white">24/7 Shield Protection</h4>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">Executive security personnel and smart access control round-the-clock.</p>
            </div>

        </div>
    </div>
</section>

@endsection
