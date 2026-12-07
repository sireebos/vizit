@extends('layouts.site')

@section('title', $home->seo_title ?? ($settings->site_name ?? 'Vizit Hotel & Suites - Luxury Accommodation in Benin City'))
@section('meta_description', $home->seo_description ?? 'Experience luxury accommodation, fine dining, and rooftop sanctuary at Vizit Hotel & Suites in Benin City, Edo State.')

@section('content')
@php
    $c = $home->content ?? [];
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = '+' . preg_replace('/\D+/', '', $rawPhone);
    $waPhone = preg_replace('/\D+/', '', $rawPhone);
    
    // Hero Slides from Database
    $heroSlides = $c['hero_slides'] ?? [
        ['image' => '/uploads/home/hero_slide_0_1768613295.webp'],
        ['image' => '/uploads/home/hero_slide_1_1768613295.jpg'],
        ['image' => '/uploads/home/hero_slide_2_1768686025.jpg'],
    ];
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO SECTION: Cinematic Million-Dollar SaaS Slider                     -->
<!-- ========================================================================= -->
<section id="hero-slider-section" class="relative min-h-[82vh] lg:min-h-[88vh] flex items-center justify-center overflow-hidden bg-zinc-950 text-white">
    
    <!-- Slides Container -->
    <div class="absolute inset-0 z-0">
        @php
            $slidesData = [
                [
                    'image' => $c['hero_slides'][0]['image'] ?? '/uploads/home/hero_slide_0_1768613295.webp',
                    'eyebrow' => '★ 5-STAR LUXURY HOSPITALITY • BENIN CITY',
                    'title' => 'Vizit Hotel & Suites',
                    'highlight' => 'Experience True Luxury',
                    'subtitle' => 'Sophisticated accommodation, world-class culinary fusion, and rooftop pool sanctuary crafted for discerning executives and travelers.',
                    'badge' => '✓ Guaranteed Best Direct Rates',
                    'link' => '#suites',
                    'btn_text' => 'Explore Suites & Rates',
                ],
                [
                    'image' => $c['hero_slides'][1]['image'] ?? '/uploads/home/hero_slide_1_1768613295.jpg',
                    'eyebrow' => '✦ BESPOKE SUITES & PENTHOUSES',
                    'title' => 'Unrivaled Comfort',
                    'highlight' => 'Handcrafted Executive Suites',
                    'subtitle' => 'Egyptian cotton linens, memory foam mattresses, private meeting lounges, and 24/7 dedicated VIP concierge service.',
                    'badge' => '★ 5 Signature Room Tiers',
                    'link' => '#suites',
                    'btn_text' => 'View Our Suites',
                ],
                [
                    'image' => $c['hero_slides'][2]['image'] ?? '/uploads/home/hero_slide_2_1768686025.jpg',
                    'eyebrow' => '🍸 SKYLINE OASIS & FINE DINING',
                    'title' => 'Rooftop Pool & Bar',
                    'highlight' => 'Panoramic Skyline Sanctuary',
                    'subtitle' => 'Savor artisan signature cocktails, aged single malts, and authentic Nigerian fusion against the sunset views of Benin City.',
                    'badge' => '🏊 Rooftop Deck Open Daily',
                    'link' => '#dining',
                    'btn_text' => 'Explore Rooftop Lounge',
                ],
            ];
        @endphp

        @foreach($slidesData as $idx => $slide)
        <div class="hero-slide-wrapper absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}" 
             data-slide-index="{{ $idx }}">
            
            <!-- High-Res Background Image with Ken Burns Subtle Zoom Animation -->
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[6000ms] ease-out transform scale-100"
                 style="background-image: url('{{ \App\Helpers\ImageHelper::url($slide['image'], '/assets/img/move-img.jpg') }}');">
            </div>

            <!-- Cinematic High-Contrast Multi-Stop Gradient Overlays -->
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/55 to-black/70"></div>
            <div class="absolute inset-0 bg-grid-pattern opacity-25"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_0%,rgba(0,0,0,0.6)_100%)]"></div>

            <!-- Slide Content Overlay -->
            <div class="relative z-20 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center text-center pt-12 pb-24 sm:pt-16 sm:pb-28">
                
                <div class="max-w-4xl mx-auto space-y-4 sm:space-y-6">
                    
                    <!-- Top Eyebrow Badge Pill -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full border border-white/20 bg-black/50 backdrop-blur-md shadow-lg">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-semibold tracking-widest uppercase text-amber-300">
                            {{ $slide['eyebrow'] }}
                        </span>
                    </div>

                    <!-- Slide Main Headline -->
                    <h1 class="text-3xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight text-white leading-[1.15] sm:leading-[1.1] drop-shadow-md">
                        {{ $slide['title'] }} <br class="hidden sm:inline">
                        <span class="bg-gradient-to-r from-amber-400 via-amber-300 to-amber-500 bg-clip-text text-transparent">
                            {{ $slide['highlight'] }}
                        </span>
                    </h1>

                    <!-- Slide Subtitle -->
                    <p class="text-xs sm:text-base lg:text-lg text-zinc-300 max-w-xl lg:max-w-2xl mx-auto font-normal leading-relaxed drop-shadow px-2">
                        {{ $slide['subtitle'] }}
                    </p>

                    <!-- Slide CTAs (Stacked on Mobile, Side-by-Side on Tablet/Desktop) -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-2.5 sm:gap-4 pt-2 sm:pt-3 max-w-sm sm:max-w-none mx-auto w-full sm:w-auto">
                        <a href="{{ $slide['link'] }}" 
                           class="w-full sm:w-auto inline-flex items-center justify-center px-6 sm:px-7 py-3 sm:py-3.5 text-xs sm:text-sm font-extrabold rounded-full bg-white text-zinc-950 hover:bg-zinc-100 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-200 transition-all duration-200 shadow-xl hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0">
                            <span>{{ $slide['btn_text'] }}</span>
                            <svg class="w-4 h-4 ml-2 text-zinc-950" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        
                        <a href="tel:{{ $cleanPhone }}" 
                           title="VIP Vizit Hotline"
                           class="w-full sm:w-auto inline-flex items-center justify-center px-5 sm:px-6 py-3 sm:py-3.5 text-xs sm:text-sm font-semibold rounded-full border border-white/30 bg-black/40 backdrop-blur-md text-white hover:bg-white/20 hover:border-white/50 transition-all duration-200 shadow-md">
                            <svg class="w-4 h-4 mr-2 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>VIP Vizit Hotline: {{ $rawPhone }}</span>
                        </a>
                    </div>

                    <!-- Floating Feature Pill -->
                    <div class="pt-1 sm:pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] sm:text-xs font-medium text-zinc-200">
                            {{ $slide['badge'] }}
                        </span>
                    </div>

                </div>

            </div>

        </div>
        @endforeach
    </div>

    <!-- Navigation Chevrons (Prev / Next) -->
    <button type="button" 
            onclick="prevHeroSlide()" 
            class="absolute left-2 sm:left-6 lg:left-8 top-1/2 -translate-y-1/2 z-30 p-2 sm:p-3 rounded-full bg-black/40 hover:bg-white hover:text-black text-white backdrop-blur-md border border-white/20 transition-all duration-200 hover:scale-110 shadow-lg"
            aria-label="Previous Slide">
        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <button type="button" 
            onclick="nextHeroSlide()" 
            class="absolute right-2 sm:right-6 lg:right-8 top-1/2 -translate-y-1/2 z-30 p-2 sm:p-3 rounded-full bg-black/40 hover:bg-white hover:text-black text-white backdrop-blur-md border border-white/20 transition-all duration-200 hover:scale-110 shadow-lg"
            aria-label="Next Slide">
        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <!-- Bottom SaaS Timeline Segment Bar & Indicators -->
    <div class="absolute bottom-12 sm:bottom-16 lg:bottom-20 left-1/2 -translate-x-1/2 z-30 w-full max-w-xl px-4">
        <div class="grid grid-cols-3 gap-2 sm:gap-3 p-1.5 sm:p-2 rounded-2xl bg-black/60 backdrop-blur-xl border border-white/15 shadow-2xl">
            @php
                $slideLabels = ['01 • True Luxury', '02 • Suites & Penthouses', '03 • Rooftop Lounge'];
                $shortLabels = ['01 • Luxury', '02 • Suites', '03 • Lounge'];
            @endphp
            @foreach($slideLabels as $idx => $label)
            <button type="button" 
                    onclick="goToHeroSlide({{ $idx }})" 
                    class="timeline-segment text-left p-1.5 sm:p-2 rounded-xl transition-all duration-300 group"
                    data-segment-index="{{ $idx }}">
                <!-- Segment Progress Bar Line -->
                <div class="w-full h-1 bg-white/20 rounded-full overflow-hidden mb-1 sm:mb-1.5">
                    <div class="timeline-bar h-full bg-amber-400 transition-all duration-[5500ms] ease-linear {{ $idx === 0 ? 'w-full' : 'w-0' }}"></div>
                </div>
                <div class="text-[10px] sm:text-[11px] font-bold text-zinc-300 group-hover:text-white truncate transition-colors text-center sm:text-left">
                    <span class="sm:hidden">{{ $shortLabels[$idx] }}</span>
                    <span class="hidden sm:inline">{{ $label }}</span>
                </div>
            </button>
            @endforeach
        </div>
    </div>

</section>

<!-- ========================================================================= -->
<!-- 2. COMMAND CENTER BOOKING BAR: Floating SaaS Engine -->
<!-- ========================================================================= -->
<section class="relative z-30 -mt-10 sm:-mt-14 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-2xl border border-zinc-200/90 dark:border-zinc-800 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-2xl shadow-2xl p-4 sm:p-6 transition-colors">
        <form action="{{ route('search') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            
            <!-- Check-in Date -->
            <div class="space-y-1.5">
                <label for="check_in" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Check-In
                </label>
                <div class="relative">
                    <input type="date" 
                           id="check_in" 
                           name="check_in" 
                           value="{{ date('Y-m-d') }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                </div>
            </div>

            <!-- Check-out Date -->
            <div class="space-y-1.5">
                <label for="check_out" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Check-Out
                </label>
                <div class="relative">
                    <input type="date" 
                           id="check_out" 
                           name="check_out" 
                           value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                </div>
            </div>

            <!-- Guests -->
            <div class="space-y-1.5">
                <label for="guests" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Guests
                </label>
                <select id="guests" 
                        name="guests" 
                        class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                    <option value="1">1 Guest</option>
                    <option value="2" selected>2 Guests</option>
                    <option value="3">3 Guests</option>
                    <option value="4">4+ Family / Group</option>
                </select>
            </div>

            <!-- Suite Selection -->
            <div class="space-y-1.5">
                <label for="room_type" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                    Suite Type
                </label>
                <select id="room_type" 
                        name="room_type" 
                        class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                    <option value="">All Suites & Rooms</option>
                    @if(isset($roomTypes) && count($roomTypes) > 0)
                        @foreach($roomTypes as $type)
                        <option value="{{ $type->slug ?? $type->id }}">{{ $type->name }} (₦{{ number_format($type->base_price) }})</option>
                        @endforeach
                    @else
                        <option value="pearl">Pearl Room (₦43,500)</option>
                        <option value="crest">Crest Room (₦60,000)</option>
                        <option value="royal">Royal Crest Room (₦65,000)</option>
                        <option value="rosewood">Rosewood Suite (₦85,000)</option>
                        <option value="monarch">The Monarch Suite (₦128,000)</option>
                    @endif
                </select>
            </div>

            <!-- Submit CTA (Spans 2 columns on Tablet for balanced layout) -->
            <div class="sm:col-span-2 lg:col-span-1">
                <button type="submit" 
                        class="w-full py-3 px-4 text-xs font-bold rounded-lg bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center gap-2 group">
                    <span>Check Availability</span>
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>

        </form>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. BRAND PHILOSOPHY & WELCOME BENTO -->
<!-- ========================================================================= -->
<section id="about" class="py-20 lg:py-28 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Left Text Content -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider">
                    {{ $c['intro_subtitle'] ?? 'Vizit Hotel & Suites' }}
                </div>
                
                <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-zinc-950 dark:text-white leading-tight">
                    {{ $c['intro_title'] ?? 'Welcome to a World of Elegance' }}
                </h2>

                <p class="text-base text-zinc-600 dark:text-zinc-400 leading-relaxed font-normal">
                    {{ $c['intro_text'] ?? 'Nestled in the vibrant heart of Benin City, Edo State, Vizit Hotel & Suites redefines luxury hospitality in Nigeria. Our establishment blends sophisticated accommodation with exceptional dining and entertainment, creating an unforgettable experience for business and leisure travelers alike.' }}
                </p>

                <!-- Value Pillars Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                    <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-900/40 space-y-1">
                        <div class="text-amber-500 font-bold text-sm flex items-center gap-2">
                            <span>⚡</span> Express VIP Check-In
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Zero wait times with personalized private registration.</p>
                    </div>

                    <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-900/40 space-y-1">
                        <div class="text-amber-500 font-bold text-sm flex items-center gap-2">
                            <span>🏊</span> Rooftop Pool Sanctuary
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Panoramic city views and sun-drenched poolside service.</p>
                    </div>

                    <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-900/40 space-y-1">
                        <div class="text-amber-500 font-bold text-sm flex items-center gap-2">
                            <span>🍽️</span> Gourmet Culinary Fusion
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Local delicacies prepared alongside international classics.</p>
                    </div>

                    <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-900/40 space-y-1">
                        <div class="text-amber-500 font-bold text-sm flex items-center gap-2">
                            <span>🛡️</span> 24/7 Security Shield
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Executive security protocols for complete peace of mind.</p>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors">
                        <span>Read Our Full Story</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            <!-- Right Visual Card (Cinematic on Tablet & Mobile, Square on Desktop) -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden border border-zinc-200 dark:border-zinc-800 shadow-xl bg-zinc-100 dark:bg-zinc-900 aspect-[16/10] sm:aspect-[21/9] lg:aspect-square">
                    <img src="@imgUrl($c['intro_image'] ?? 'https://vizithotelsuites.com/storage/uploads/1768686180_collage2.png')" 
                         alt="Vizit Hotel & Suites Ambience"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    
                    <div class="absolute bottom-5 left-5 right-5 p-4 rounded-xl backdrop-blur-md bg-black/60 border border-white/10 text-white">
                        <div class="text-xs font-semibold text-amber-400 uppercase tracking-widest">Premier Destination</div>
                        <div class="text-sm font-bold mt-0.5">Benin City, Edo State, Nigeria</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. CURATED SUITES BENTO SHOWCASE: All 5 Rooms with The Monarch Flagship   -->
<!-- ========================================================================= -->
<section id="suites" class="py-20 lg:py-28 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/40 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 lg:mb-16 gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider">
                    ★ 5 Signature Room Tiers
                </div>
                <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                    {{ $c['rooms_title'] ?? 'Our Premium Rooms' }}
                </h2>
                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
                    From executive comfort to our flagship Presidential penthouse, discover five distinct sanctuaries engineered with memory foam bedding, Egyptian cotton linens, and bespoke VIP service.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('rooms') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-xs font-semibold text-zinc-900 dark:text-white hover:border-amber-500 transition-colors shadow-sm">
                    <span>Full Accommodation Guide</span>
                    <span>→</span>
                </a>
            </div>
        </div>

        <!-- FLAGSHIP SHOWCASE: The Monarch Suite (Presidential Family Suite - ₦128,000) -->
        <div class="mb-10 rounded-3xl border border-zinc-200/90 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 group">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                
                <!-- Left: Cinematic Image Container -->
                <div class="lg:col-span-7 relative min-h-[260px] sm:min-h-[380px] lg:min-h-full overflow-hidden bg-zinc-900">
                    <img src="@imgUrl($c['room5_image'] ?? 'https://vizithotelsuites.com/storage/uploads/1769329243_WhatsAppImage2026-01-24at11.41.42AM.jpeg')" 
                         alt="The Monarch Suite" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent lg:bg-gradient-to-r lg:from-transparent lg:via-black/20 lg:to-black/80"></div>
                    
                    <!-- Top Crown Badge -->
                    <div class="absolute top-3 left-3 sm:top-4 sm:left-4 z-10 flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-black/75 backdrop-blur-md border border-amber-400/40 text-amber-300 text-[10px] sm:text-xs font-bold tracking-wider uppercase shadow">
                        <span>👑 CROWN JEWEL • PRESIDENTIAL SUITE</span>
                    </div>

                    <!-- Bottom Price Tag on Image -->
                    <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 z-10 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-amber-500 text-black shadow-lg">
                        <div class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-black/80">Presidential Rate</div>
                        <div class="text-lg sm:text-2xl font-black">₦128,000 <span class="text-xs font-semibold opacity-90">/ night</span></div>
                    </div>
                </div>

                <!-- Right: Monarch Details & Value Highlights -->
                <div class="lg:col-span-5 p-5 sm:p-8 lg:p-10 flex flex-col justify-between space-y-5 sm:space-y-6">
                    <div class="space-y-3 sm:space-y-4">
                        <div class="inline-flex items-center gap-2 text-[10px] sm:text-xs font-bold tracking-widest text-amber-500 uppercase">
                            FLAGSHIP RESIDENCE • TOP TIER LUXURY
                        </div>

                        <h3 class="text-2xl sm:text-4xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                            {{ $c['room5_name'] ?? 'The Monarch Suite' }}
                        </h3>

                        <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed font-normal">
                            {{ $c['room5_text'] ?? 'The perfect luxury sanctuary for family getaways, corporate dignitaries, and celebratory occasions. Featuring an expansive double master bedroom layout, private dining/living lounge, and panoramic skyline views across Benin City.' }}
                        </p>

                        <!-- Feature Highlights -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3 pt-2">
                            <div class="flex items-center gap-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                                <span>Double Master King Bed</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                                <span>Panoramic City Skyline</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                                <span>Private Dining & Lounge</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                                <span>24/7 Dedicated Concierge</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                                <span>Luxury Rain Shower & Bath</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                                <span>Complimentary Breakfast</span>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Action Channels (2-Tier Clean Hierarchy: Primary Full-Width CTA + 50/50 Inquiries) -->
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900 space-y-2.5">
                        <!-- Primary Booking CTA (Full Width, Single Line, High Contrast) -->
                        <a href="{{ route('search', ['room' => 'monarch']) }}" 
                           class="w-full py-3.5 px-6 text-center text-xs sm:text-sm font-bold whitespace-nowrap rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <span>Reserve The Monarch Suite</span>
                            <span>→</span>
                        </a>

                        <!-- Secondary Inquiries Grid (Equal 50/50 Split for Phone & WhatsApp) -->
                        <div class="grid grid-cols-2 gap-2.5 w-full">
                            <button type="button" 
                                    onclick="openConciergeModal('The Monarch Suite')"
                                    class="w-full py-3 px-3 text-center text-xs font-semibold whitespace-nowrap rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 hover:border-amber-500 hover:text-amber-600 dark:hover:text-amber-400 transition-all flex items-center justify-center gap-1.5 shadow-sm">
                                <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="truncate">Inquire by Phone</span>
                            </button>
                            
                            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to inquire about The Monarch Suite.') }}" 
                               target="_blank"
                               class="w-full py-3 px-3 text-center text-xs font-semibold whitespace-nowrap rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/20 transition-all flex items-center justify-center gap-1.5"
                               title="Chat on WhatsApp">
                                <span>💬</span>
                                <span class="truncate">WhatsApp VIP</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 4 EXECUTIVE SUITES BALANCED GRID (Pearl, Crest, Royal Crest, Rosewood) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Room 1: Pearl Room -->
            <div class="group rounded-2xl border border-zinc-200 dark:border-zinc-800/90 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col hover:-translate-y-1">
                <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100 dark:bg-zinc-900">
                    <img src="@imgUrl($c['room1_image'] ?? '/storage/uploads/1768615780_Pearlroom.jpg')" 
                         alt="Pearl Room" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-black/70 backdrop-blur-md border border-white/20 text-white text-[10px] font-semibold">
                        Standard Room
                    </div>
                    <div class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-amber-500 text-black text-[11px] font-extrabold shadow">
                        ₦43,500 <span class="text-[9px] font-medium opacity-90">/ night</span>
                    </div>
                </div>
                
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            {{ $c['room1_name'] ?? 'Pearl Room' }}
                        </h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2">
                            {{ $c['room1_text'] ?? 'Comfortable and well-equipped room offering excellent value with essential modern amenities.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-1 pt-1">
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Queen Bed</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Wi-Fi</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Smart TV</span>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 dark:border-zinc-900">
                        <a href="{{ route('search', ['room' => 'pearl']) }}" 
                           class="w-full py-2 px-3 text-center text-xs font-bold rounded-lg bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors block">
                            Book Pearl →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Room 2: Crest Room -->
            <div class="group rounded-2xl border border-zinc-200 dark:border-zinc-800/90 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col hover:-translate-y-1">
                <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100 dark:bg-zinc-900">
                    <img src="@imgUrl($c['room2_image'] ?? '/storage/uploads/1768615785_crestroom.jpg')" 
                         alt="Crest Room" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-black/70 backdrop-blur-md border border-white/20 text-white text-[10px] font-semibold">
                        Deluxe Room
                    </div>
                    <div class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-amber-500 text-black text-[11px] font-extrabold shadow">
                        ₦60,000 <span class="text-[9px] font-medium opacity-90">/ night</span>
                    </div>
                </div>
                
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            {{ $c['room2_name'] ?? 'Crest Room' }}
                        </h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2">
                            {{ $c['room2_text'] ?? 'The perfect balance of comfort and style. Modern amenities, plush furnishings, and thoughtful touches.' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-1 pt-1">
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">King Bed</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Workstation</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">City View</span>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 dark:border-zinc-900">
                        <a href="{{ route('search', ['room' => 'crest']) }}" 
                           class="w-full py-2 px-3 text-center text-xs font-bold rounded-lg bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors block">
                            Book Crest →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Room 3: Royal Crest Room -->
            <div class="group rounded-2xl border border-zinc-200 dark:border-zinc-800/90 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col hover:-translate-y-1">
                <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100 dark:bg-zinc-900">
                    <img src="@imgUrl($c['room3_image'] ?? 'https://vizithotelsuites.com/storage/uploads/1769329263_crestroom1.webp')" 
                         alt="Royal Crest Room" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-black/70 backdrop-blur-md border border-white/20 text-white text-[10px] font-semibold">
                        Premium Room
                    </div>
                    <div class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-amber-500 text-black text-[11px] font-extrabold shadow">
                        ₦65,000 <span class="text-[9px] font-medium opacity-90">/ night</span>
                    </div>
                </div>
                
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            {{ $c['room3_name'] ?? 'Royal Crest Room' }}
                        </h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2">
                            Rest peacefully on premium king-sized beds featuring Egyptian cotton linens, memory foam mattresses, and luxury pillows.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-1 pt-1">
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Egyptian Linens</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Breakfast Opt</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Rain Shower</span>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 dark:border-zinc-900">
                        <a href="{{ route('search', ['room' => 'royal-crest']) }}" 
                           class="w-full py-2 px-3 text-center text-xs font-bold rounded-lg bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors block">
                            Book Royal Crest →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Room 4: Rosewood Suite -->
            <div class="group rounded-2xl border border-zinc-200 dark:border-zinc-800/90 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col hover:-translate-y-1">
                <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100 dark:bg-zinc-900">
                    <img src="@imgUrl($c['room4_image'] ?? 'https://vizithotelsuites.com/storage/uploads/1768811517_Rosewoodsuite.jpg')" 
                         alt="Rosewood Suite" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-black/70 backdrop-blur-md border border-white/20 text-white text-[10px] font-semibold">
                        Executive Suite
                    </div>
                    <div class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-amber-500 text-black text-[11px] font-extrabold shadow">
                        ₦85,000 <span class="text-[9px] font-medium opacity-90">/ night</span>
                    </div>
                </div>
                
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            Rosewood Suite
                        </h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2">
                            The pinnacle of luxury featuring a dedicated private living & meeting area, premium bedding, and stunning city views.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-1 pt-1">
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Separate Lounge</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">Meeting Space</span>
                        <span class="text-[9px] px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400">VIP Amenities</span>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 dark:border-zinc-900">
                        <a href="{{ route('search', ['room' => 'rosewood']) }}" 
                           class="w-full py-2 px-3 text-center text-xs font-bold rounded-lg bg-zinc-900 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors block">
                            Book Rosewood →
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. SIGNATURE AMENITIES BENTO GRID: SaaS Feature Matrix -->
<!-- ========================================================================= -->
<section id="amenities" class="py-20 lg:py-28 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-3xl mx-auto text-center space-y-3 mb-16">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider">
                {{ $c['features_grid_subtitle'] ?? 'Luxury Amenities' }}
            </div>
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                {{ $c['features_grid_title'] ?? 'Luxury at Every Turn' }}
            </h2>
            <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
                Crafted for comfort, security, and elevated leisure throughout your stay in Benin City.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Amenity 1: Airport VIP Transfer -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 hover:border-amber-500/50 transition-all duration-200 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-lg">
                    ✈
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Airport Transfer</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    {{ $c['amenity1_text'] ?? 'Complimentary airport pickup and drop-off services for guests. Professional drivers ensuring a smooth, secure journey.' }}
                </p>
            </div>

            <!-- Amenity 2: Welcome Experience -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 hover:border-amber-500/50 transition-all duration-200 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-lg">
                    🍸
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Welcome Drinks</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    {{ $c['amenity2_text'] ?? 'Begin your stay with a refreshing complimentary welcome drink served upon arrival from our artisan cocktail collection.' }}
                </p>
            </div>

            <!-- Amenity 3: Rooftop Swimming Pool -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 hover:border-amber-500/50 transition-all duration-200 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-lg">
                    🏊
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Swimming Pool Sanctuary</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    {{ $c['amenity3_text'] ?? 'Dive into relaxation at our stunning swimming pool. Enjoy panoramic city views, comfortable loungers, and poolside refreshments.' }}
                </p>
            </div>

            <!-- Amenity 4: Gourmet Breakfast Included -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 hover:border-amber-500/50 transition-all duration-200 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-lg">
                    🍳
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Gourmet Breakfast</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    {{ $c['amenity4_text'] ?? 'Wake up to a complimentary breakfast featuring Nigerian and continental selections, freshly baked pastries, and artisan coffee.' }}
                </p>
            </div>

            <!-- Amenity 5: 24/7 Concierge & Security -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 hover:border-amber-500/50 transition-all duration-200 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-lg">
                    🛡
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">24/7 Security & Protection</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Round-the-clock trained security personnel, secure access doors, monitored surveillance, and dedicated parking protection.
                </p>
            </div>

            <!-- Amenity 6: High-Speed Fiber Internet -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 hover:border-amber-500/50 transition-all duration-200 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-lg">
                    ⚡
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">High-Speed Fiber Wi-Fi</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Enterprise-grade fiber internet across all guest suites, lounges, and restaurant spaces, keeping you seamlessly connected.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 6. CULINARY & ROOFTOP LOUNGE SHOWCASE -->
<!-- ========================================================================= -->
<section id="dining" class="py-20 lg:py-28 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/40 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-3xl mb-12 lg:mb-16 space-y-3">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider">
                {{ $c['restaurants_subtitle'] ?? 'Fine Dining & Cocktails' }}
            </div>
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                {{ $c['restaurants_title'] ?? 'Culinary Excellence' }}
            </h2>
            <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
                Experience artistic dining and handcrafted cocktails prepared by our award-winning hospitality team.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Card 1: The Vizit Restaurant -->
            <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden">
                    <img src="@imgUrl($c['restaurant1_image'] ?? 'https://vizithotelsuites.com/storage/uploads/1769329220_WhatsAppImage2026-01-24at10.11.14AM2.jpeg')" 
                         alt="The Vizit Restaurant" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <span class="text-xs font-semibold text-amber-400 uppercase tracking-widest">Fine Dining</span>
                        <h3 class="text-2xl font-bold mt-1">The Vizit Restaurant</h3>
                    </div>
                </div>
                
                <div class="p-6 sm:p-8 space-y-4">
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        {{ $c['restaurant1_text'] ?? 'Experience culinary artistry at The Vizit Restaurant. Our expert chefs blend Nigerian flavors with international techniques to create unforgettable dishes using fresh local ingredients.' }}
                    </p>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <a href="{{ route('restaurant') }}" 
                           class="w-full sm:w-auto text-center inline-flex items-center justify-center gap-2 text-xs font-bold px-4 py-2.5 rounded-lg bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors">
                            <span>Explore Restaurant Menu</span>
                            <span>→</span>
                        </a>
                        <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium text-center sm:text-right">80+ Curated Dishes</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Rooftop Sit-out & Bar -->
            <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                <div class="relative aspect-[16/10] overflow-hidden">
                    <img src="@imgUrl($c['restaurant2_image'] ?? 'https://vizithotelsuites.com/storage/uploads/1769329200_WhatsAppImage2026-01-24at9.52.23AM.jpeg')" 
                         alt="Rooftop Sit-Out & Bar" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <span class="text-xs font-semibold text-amber-400 uppercase tracking-widest">Cocktail Lounge</span>
                        <h3 class="text-2xl font-bold mt-1">Rooftop Sit-Out & Bar</h3>
                    </div>
                </div>
                
                <div class="p-6 sm:p-8 space-y-4">
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        {{ $c['restaurant2_text'] ?? 'Unwind at our Rooftop Sit-Out with stunning views of the Benin City skyline. Handcrafted signature cocktails, vintage wines, and fine spirits in an ambiance of pure luxury.' }}
                    </p>

                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <a href="{{ route('restaurant') }}" 
                           class="w-full sm:w-auto text-center inline-flex items-center justify-center gap-2 text-xs font-bold px-4 py-2.5 rounded-lg bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-colors">
                            <span>Explore Drinks & Spirits</span>
                            <span>→</span>
                        </a>
                        <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium text-center sm:text-right">71+ Premium Drinks</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 7. VERIFIED TESTIMONIALS (Social Proof) -->
<!-- ========================================================================= -->
<section id="reviews" class="py-20 lg:py-28 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-3xl mx-auto text-center space-y-3 mb-16">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider">
                Guest Reviews
            </div>
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                What Discerning Guests Say
            </h2>
            <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
                Read authentic feedback from executives, travelers, and VIPs who experienced our hospitality.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Testimonial 1 -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-950 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="text-amber-400 text-sm tracking-widest font-bold">★★★★★</div>
                    <p class="text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed italic">
                        "{{ $c['quote1_text'] ?? 'Vizit Hotel & Suites represents the absolute pinnacle of Nigerian hospitality. The staff attention to detail and genuine warmth made my business trip feel like a vacation.' }}"
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-200/60 dark:border-zinc-900 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-zinc-950 dark:text-white">{{ $c['quote1_author'] ?? 'Chief Emeka Okonkwo, Lagos' }}</div>
                        <div class="text-[10px] text-zinc-500">Verified Executive Guest</div>
                    </div>
                    <span class="text-emerald-500 text-xs font-bold">✓ Verified</span>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-950 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="text-amber-400 text-sm tracking-widest font-bold">★★★★★</div>
                    <p class="text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed italic">
                        "{{ $c['quote2_text'] ?? 'As a frequent business traveler, I have stayed at many hotels in Benin city. Vizit stands out for its immaculate suites, excellent restaurant, and professional team.' }}"
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-200/60 dark:border-zinc-900 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-zinc-950 dark:text-white">{{ $c['quote2_author'] ?? 'Dr. Amina Ibrahim, Abuja' }}</div>
                        <div class="text-[10px] text-zinc-500">Frequent Business Traveler</div>
                    </div>
                    <span class="text-emerald-500 text-xs font-bold">✓ Verified</span>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-950 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="text-amber-400 text-sm tracking-widest font-bold">★★★★★</div>
                    <p class="text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed italic">
                        "{{ $c['quote3_text'] ?? 'We celebrated our anniversary at Vizit Hotel & Suites and it was magical. The room was beautiful, the food was exceptional, and the rooftop pool at sunset was unforgettable.' }}"
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-200/60 dark:border-zinc-900 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-zinc-950 dark:text-white">{{ $c['quote3_author'] ?? 'Mr. & Mrs. Adeyemi, Port Harcourt' }}</div>
                        <div class="text-[10px] text-zinc-500">Leisure Stay</div>
                    </div>
                    <span class="text-emerald-500 text-xs font-bold">✓ Verified</span>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 8. HIGH-IMPACT CALL TO ACTION BANNER -->
<!-- ========================================================================= -->
<section class="py-20 lg:py-24 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-gradient-to-br from-zinc-950 via-zinc-900 to-black p-6 sm:p-10 lg:p-14 text-center text-white shadow-2xl">
            <!-- Subtle Grid Overlay -->
            <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

            <div class="relative max-w-3xl mx-auto space-y-4 sm:space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-400/30 bg-amber-400/10 text-amber-400 text-[10px] sm:text-xs font-semibold uppercase tracking-wider">
                    Instant Online Reservation
                </div>

                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Ready to Experience World-Class Hospitality?
                </h2>

                <p class="text-xs sm:text-base text-zinc-400 max-w-xl mx-auto font-normal">
                    Reserve your private suite directly for guaranteed best rates, complimentary airport transfer, and welcome privileges.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-3 max-w-sm sm:max-w-none mx-auto w-full sm:w-auto">
                    <a href="{{ route('search') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 text-xs font-extrabold rounded-full bg-white text-zinc-950 hover:bg-zinc-100 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0">
                        <span>Book Your Suite Today →</span>
                    </a>
                    
                    <a href="tel:{{ $cleanPhone }}" 
                       title="VIP Vizit Hotline"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 text-xs font-semibold rounded-full border border-white/20 bg-white/10 text-white hover:bg-white/20 transition-all backdrop-blur-md">
                        <span>VIP Vizit Hotline: {{ $rawPhone }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Million-Dollar SaaS Cinematic Hero Slider Controller
    (function() {
        let currentSlide = 0;
        const totalSlides = 3;
        const slideDuration = 5500; // 5.5 seconds per slide
        let slideTimer = null;
        let isPaused = false;

        const slides = document.querySelectorAll('.hero-slide-wrapper');
        const segments = document.querySelectorAll('.timeline-segment');
        const sliderContainer = document.getElementById('hero-slider-section');

        function updateSliderUI(targetIndex) {
            currentSlide = (targetIndex + totalSlides) % totalSlides;

            // 1. Update Slides Opacity & Scale
            slides.forEach((slide, idx) => {
                const bg = slide.querySelector('.bg-cover');
                if (idx === currentSlide) {
                    slide.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                    slide.classList.add('opacity-100', 'z-10');
                    if (bg) {
                        bg.classList.remove('scale-100');
                        bg.classList.add('scale-105');
                    }
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'z-0', 'pointer-events-none');
                    if (bg) {
                        bg.classList.remove('scale-105');
                        bg.classList.add('scale-100');
                    }
                }
            });

            // 2. Update Timeline Segments & Progress Bars
            segments.forEach((seg, idx) => {
                const bar = seg.querySelector('.timeline-bar');
                const label = seg.querySelector('div:last-child');
                
                if (idx === currentSlide) {
                    seg.classList.add('bg-white/10');
                    if (label) {
                        label.classList.remove('text-zinc-400');
                        label.classList.add('text-amber-300');
                    }
                    if (bar) {
                        bar.style.transition = 'none';
                        bar.style.width = '0%';
                        // Trigger reflow to restart CSS transition smoothly
                        void bar.offsetWidth;
                        bar.style.transition = `width ${slideDuration}ms linear`;
                        bar.style.width = '100%';
                    }
                } else {
                    seg.classList.remove('bg-white/10');
                    if (label) {
                        label.classList.remove('text-amber-300');
                        label.classList.add('text-zinc-400');
                    }
                    if (bar) {
                        bar.style.transition = 'none';
                        bar.style.width = idx < currentSlide ? '100%' : '0%';
                    }
                }
            });
        }

        function startAutoPlay() {
            clearTimeout(slideTimer);
            slideTimer = setTimeout(() => {
                if (!isPaused) {
                    nextHeroSlide();
                } else {
                    startAutoPlay();
                }
            }, slideDuration);
        }

        window.goToHeroSlide = function(idx) {
            updateSliderUI(idx);
            startAutoPlay();
        };

        window.nextHeroSlide = function() {
            window.goToHeroSlide(currentSlide + 1);
        };

        window.prevHeroSlide = function() {
            window.goToHeroSlide(currentSlide - 1);
        };

        // Pause on mouse hover (desktop)
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => { isPaused = true; });
            sliderContainer.addEventListener('mouseleave', () => { 
                isPaused = false; 
                startAutoPlay();
            });

            // Touch Swipe Support for Mobile
            let touchStartX = 0;
            sliderContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            sliderContainer.addEventListener('touchend', (e) => {
                const touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;
                if (Math.abs(diff) > 45) {
                    if (diff > 0) {
                        window.nextHeroSlide();
                    } else {
                        window.prevHeroSlide();
                    }
                }
            }, { passive: true });
        }

        // Keyboard Arrow Controls
        document.addEventListener('keydown', function(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') return;
            if (e.key === 'ArrowRight') {
                window.nextHeroSlide();
            } else if (e.key === 'ArrowLeft') {
                window.prevHeroSlide();
            }
        });

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            updateSliderUI(0);
            startAutoPlay();
        });
    })();
</script>
@endpush
@endsection
