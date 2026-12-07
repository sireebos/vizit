@extends('layouts.site')

@section('title', 'Amenities & VIP Services - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO HEADER: Amenities & Services Overview                             -->
<!-- ========================================================================= -->
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105" 
         style="background-image: url('{{ url('/uploads/home/hero_slide_0_1768613295.jpg') }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-black/70 to-black"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <!-- Eyebrow Pill -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-400 text-xs font-semibold uppercase tracking-wider shadow-sm">
            <span>✦ Bespoke VIP Hospitality Standards</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
            {{ $page->content('services_title', 'Curated Amenities & Services') }}
        </h1>

        <p class="text-sm sm:text-base text-zinc-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Every amenity at Vizit Hotel & Suites is purposefully engineered to grant you absolute peace of mind, rejuvenating rest, and seamless luxury throughout your time in Benin City.
        </p>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. SIGNATURE 6-PILLAR AMENITIES BENTO GRID                                 -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Pillar 1: Airport VIP Pickup -->
            <div class="p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-sm hover:shadow-xl transition-all duration-300 space-y-4 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl font-bold">
                        ✈
                    </div>
                    <h3 class="text-xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                        Airport VIP Transfer
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Arrive with ease. We offer private airport pickup and drop-off services directly between Benin City Airport and our hotel with trained professional chauffeurs.
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900">
                    <button type="button" 
                            onclick="openConciergeModal('Inquire: Airport VIP Transfer')"
                            class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline">
                        Arrange Transfer →
                    </button>
                </div>
            </div>

            <!-- Pillar 2: Rooftop Swimming Pool Sanctuary -->
            <div class="p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-sm hover:shadow-xl transition-all duration-300 space-y-4 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl font-bold">
                        🏊
                    </div>
                    <h3 class="text-xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                        Rooftop Pool Sanctuary
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Unwind on comfortable sun loungers overlooking the skyline. Enjoy poolside cocktail service, fresh towel service, and crystal-clear swimming day and night.
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900">
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">Complimentary for All In-House Guests</span>
                </div>
            </div>

            <!-- Pillar 3: Gourmet Dining & 24/7 Room Delivery -->
            <div class="p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-sm hover:shadow-xl transition-all duration-300 space-y-4 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl font-bold">
                        🍽️
                    </div>
                    <h3 class="text-xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                        24/7 Gourmet Dining
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Over 80 Nigerian delicacies and continental classics prepared fresh to order. Enjoy dining in our contemporary restaurant or private delivery directly to your suite.
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900">
                    <a href="{{ route('restaurant') }}" class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline">
                        Explore Restaurant Menu →
                    </a>
                </div>
            </div>

            <!-- Pillar 4: Rooftop Sit-Out & Bar -->
            <div class="p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-sm hover:shadow-xl transition-all duration-300 space-y-4 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl font-bold">
                        🍸
                    </div>
                    <h3 class="text-xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                        Rooftop Sit-Out & Bar
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Handcrafted signature cocktails, vintage wines, premium cognacs, and spirits served in an ambient rooftop terrace with open-air city views.
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900">
                    <button type="button" 
                            onclick="openConciergeModal('Reserve Table: Rooftop Bar')"
                            class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline">
                        Reserve a Table →
                    </button>
                </div>
            </div>

            <!-- Pillar 5: 24/7 Security Shield & Surveillance -->
            <div class="p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-sm hover:shadow-xl transition-all duration-300 space-y-4 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl font-bold">
                        🛡
                    </div>
                    <h3 class="text-xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                        24/7 Executive Security
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Round-the-clock trained security personnel, secure access gates, comprehensive perimeter monitoring, and secure on-site parking for complete peace of mind.
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900">
                    <span class="text-xs font-semibold text-zinc-500">24/7 Active Surveillance</span>
                </div>
            </div>

            <!-- Pillar 6: High-Speed Fiber Internet -->
            <div class="p-8 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 shadow-sm hover:shadow-xl transition-all duration-300 space-y-4 flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl font-bold">
                        ⚡
                    </div>
                    <h3 class="text-xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                        High-Speed Fiber Wi-Fi
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Dedicated business-grade fiber optic Wi-Fi accessible in every suite, lounge, and pool deck, ensuring flawless remote work and video conferencing.
                    </p>
                </div>
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900">
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">Unlimited Gigabit Access</span>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. COMPREHENSIVE HOSPITALITY INCLUSIONS MATRIX                             -->
<!-- ========================================================================= -->
<section class="py-16 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 dark:text-white">
                Everything Included in Your Stay
            </h2>
            <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400">
                Transparent hospitality without hidden resort fees.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $includedList = [
                    ['title' => '24/7 Steady Power', 'desc' => 'Dual heavy industrial backup generators ensuring uninterrupted air conditioning.'],
                    ['title' => 'Daily Housekeeping', 'desc' => 'Fresh towels, premium linens, and meticulous sanitization every day.'],
                    ['title' => 'Smart Entertainment', 'desc' => 'Curated digital satellite channels and smart TV streaming in every suite.'],
                    ['title' => 'Laundry & Pressing', 'desc' => 'Fast turnaround professional valet pressing and dry-cleaning services.'],
                    ['title' => 'Private Parking', 'desc' => 'Gated, monitored, and fully paved on-site vehicle parking with security.'],
                    ['title' => 'VIP Front Desk', 'desc' => 'Concierge assistance for local tours, reservations, and custom itinerary planning.'],
                    ['title' => 'Welcome Refreshments', 'desc' => 'Complimentary cold beverages served immediately upon your arrival.'],
                    ['title' => 'Express Check-In/Out', 'desc' => 'Swift private registration without waiting in long queues.']
                ];
            @endphp

            @foreach($includedList as $inc)
            <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-1.5">
                <div class="text-emerald-500 font-bold text-xs flex items-center gap-1.5">
                    <span>✓</span>
                    <span>{{ $inc['title'] }}</span>
                </div>
                <p class="text-[11px] text-zinc-500 leading-relaxed">{{ $inc['desc'] }}</p>
            </div>
            @endforeach
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. BOOKING CTA BANNER                                                     -->
<!-- ========================================================================= -->
<section class="py-16 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-gradient-to-br from-zinc-950 via-zinc-900 to-black p-8 sm:p-12 text-center text-white shadow-2xl space-y-6">
            <h3 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                Experience the Difference Firsthand
            </h3>
            <p class="text-xs sm:text-base text-zinc-300 max-w-xl mx-auto">
                Reserve your executive suite directly today to enjoy full access to all hotel amenities, guaranteed best rates, and personalized VIP service.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <a href="{{ route('rooms') }}" class="w-full sm:w-auto px-7 py-3.5 text-xs font-bold rounded-full bg-white text-zinc-950 hover:bg-zinc-100 transition-all shadow-lg">
                    Browse All Suites →
                </a>
                <button type="button" 
                        onclick="openConciergeModal('VIP Amenities Inquiry')"
                        class="w-full sm:w-auto px-6 py-3.5 text-xs font-semibold rounded-full border border-white/20 bg-white/10 text-white hover:bg-white/20 transition-all">
                    VIP Vizit Hotline: {{ $rawPhone }}
                </button>
            </div>
        </div>
    </div>
</section>

@endsection
