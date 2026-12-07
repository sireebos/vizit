@extends('layouts.site')

@section('title', 'About Our Heritage - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
    $siteName = $siteSettings->site_name ?? $settings->site_name ?? 'Vizit Hotel & Suites';
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO HEADER: About Vizit Hotel & Suites                                -->
<!-- ========================================================================= -->
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105" 
         style="background-image: url('{{ url('/uploads/home/hero_slide_1_1768613295.jpg') }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-black/70 to-black"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <!-- Eyebrow Pill -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-400 text-xs font-semibold uppercase tracking-wider shadow-sm">
            <span>✦ The Vizit Legacy</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
            Redefining Luxury in Benin City
        </h1>

        <p class="text-sm sm:text-base text-zinc-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Founded with an uncompromising commitment to refined hospitality, {{ $siteName }} blends architectural elegance with the warm, regal heritage of Edo State.
        </p>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. STORY & PHILOSOPHY BENTO                                               -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-500 text-xs font-bold uppercase tracking-wider">
                    Our Origin & Vision
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-950 dark:text-white leading-tight">
                    A Sanctuary for Discerning Travelers & Corporate Dignitaries
                </h2>

                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed font-normal">
                    Located on Namuna Street off Godwin Abbe Way, near Sapele Road in Benin City, {{ $siteName }} was conceived to fill a vital void: providing a world-class hospitality address that combines executive security, quiet tranquility, and gastronomic excellence.
                </p>

                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed font-normal">
                    Whether hosting government leaders, business delegations, or couples celebrating intimate milestones, our hospitality ethos centers on discretion, impeccable cleanliness, and proactive VIP care.
                </p>

                <div class="pt-2 flex items-center gap-4 text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                    <span class="flex items-center gap-1.5">
                        <span class="text-amber-500">✦</span> 24/7 Industrial Power
                    </span>
                    <span>•</span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-emerald-500">✦</span> Gated Security Shield
                    </span>
                    <span>•</span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-blue-500">✦</span> Rooftop Poolside
                    </span>
                </div>
            </div>

            <div class="lg:col-span-6 relative">
                <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-900 overflow-hidden shadow-2xl aspect-[16/10] relative">
                    <img src="{{ url('/storage/uploads/1768686180_collage2.png') }}" 
                         alt="Vizit Hotel Ambience" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    
                    <div class="absolute bottom-6 left-6 right-6 p-4 rounded-2xl backdrop-blur-md bg-black/60 border border-white/10 text-white">
                        <div class="text-xs font-semibold text-amber-400 uppercase tracking-widest">Premier Hospitality Destination</div>
                        <div class="text-sm font-bold mt-0.5">Benin City, Edo State, Nigeria</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- 4 Core Pillars Matrix -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-3">
                <div class="text-2xl text-amber-500 font-bold">01</div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Restorative Comfort</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Custom memory foam bedding, Egyptian cotton linens, and sound-insulated architecture engineered for deep, undisturbed sleep.
                </p>
            </div>

            <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-3">
                <div class="text-2xl text-amber-500 font-bold">02</div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Gastronomic Mastery</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Over 80 Nigerian and international dishes prepared fresh by seasoned chefs, paired with 71+ premium rooftop spirits and vintage wines.
                </p>
            </div>

            <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-3">
                <div class="text-2xl text-amber-500 font-bold">03</div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Total Discretion & Safety</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    24/7 dedicated executive security personnel, high-definition perimeter surveillance, and private parking protection.
                </p>
            </div>

            <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-3">
                <div class="text-2xl text-amber-500 font-bold">04</div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white">Bespoke Concierge</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Round-the-clock VIP Vizit Hotline assistance for immediate bookings, in-room deliveries, and chauffeured airport pickups.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. HOTEL FAST FACTS BY THE NUMBERS                                        -->
<!-- ========================================================================= -->
<section class="py-16 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-1">
                <div class="text-3xl sm:text-4xl font-black text-amber-500">5</div>
                <div class="text-xs font-bold text-zinc-950 dark:text-white">Curated Room Tiers</div>
                <p class="text-[11px] text-zinc-500">Pearl to The Monarch</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-1">
                <div class="text-3xl sm:text-4xl font-black text-amber-500">80+</div>
                <div class="text-xs font-bold text-zinc-950 dark:text-white">Gourmet Menu Dishes</div>
                <p class="text-[11px] text-zinc-500">Nigerian & Continental</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-1">
                <div class="text-3xl sm:text-4xl font-black text-amber-500">71+</div>
                <div class="text-xs font-bold text-zinc-950 dark:text-white">Bar Cocktails & Spirits</div>
                <p class="text-[11px] text-zinc-500">Rooftop Sunset Lounge</p>
            </div>

            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-1">
                <div class="text-3xl sm:text-4xl font-black text-amber-500">100%</div>
                <div class="text-xs font-bold text-zinc-950 dark:text-white">Uninterrupted Power</div>
                <p class="text-[11px] text-zinc-500">Dual Heavy Industrial Gens</p>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. CALL TO ACTION                                                         -->
<!-- ========================================================================= -->
<section class="py-16 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-gradient-to-br from-zinc-950 via-zinc-900 to-black p-8 sm:p-12 text-center text-white shadow-2xl space-y-6">
            <h3 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                Plan Your Stay With Us
            </h3>
            <p class="text-xs sm:text-base text-zinc-300 max-w-xl mx-auto">
                Discover why executives, dignitaries, and families choose {{ $siteName }} as their preferred home in Benin City.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <a href="{{ route('rooms') }}" class="w-full sm:w-auto px-7 py-3.5 text-xs font-bold rounded-full bg-white text-zinc-950 hover:bg-zinc-100 transition-all shadow-lg">
                    Explore Suites & Rooms →
                </a>
                <a href="{{ route('contact') }}" class="w-full sm:w-auto px-6 py-3.5 text-xs font-semibold rounded-full border border-white/20 bg-white/10 text-white hover:bg-white/20 transition-all">
                    Contact Front Desk
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
