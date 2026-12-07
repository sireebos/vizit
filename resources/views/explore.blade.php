@extends('layouts.site')

@section('title', $page->seo_title ?? ($siteSettings->site_name ?? 'Explore Benin City & Vizit - Vizit Hotel & Suites'))

@section('content')
@php
    $heroImage = $page->content('hero_image', 'uploads/1768980297_2025-10-13.webp');
    $heroImageUrl = \App\Helpers\ImageHelper::url($heroImage);
    $heroTitle = $page->content('hero_title', 'Explore Benin City & Vizit');
    $introTitle = $page->content('intro_title', 'The Sovereign Crossroads of Culture & Modern Luxury');
    $introText = $page->content('intro_text', 'Nestled in the tranquil, secure enclave off Godwin Abbe Way, Vizit Hotel & Suites is your gateway to the rich heritage of the ancient Benin Kingdom, vibrant nightlife, and five-star hospitality.');
    $introImage = $page->content('intro_image', 'uploads/1768981634_maxresdefault.jpg');
    $introImageUrl = \App\Helpers\ImageHelper::url($introImage);

    // Curated local attractions & proximity
    $destinations = [
        [
            'name' => 'Benin Airport (BNI)',
            'time' => '15 min drive',
            'desc' => 'Fast, seamless executive airport pickup and drop-off organized by our VIP concierge team.',
            'category' => 'Transit'
        ],
        [
            'name' => 'Benin City National Museum & King\'s Square',
            'time' => '12 min drive',
            'desc' => 'Centuries of world-renowned Edo bronze castings, ancient regalia, and royal historical treasures.',
            'category' => 'Heritage'
        ],
        [
            'name' => 'The Royal Palace of the Oba of Benin',
            'time' => '14 min drive',
            'desc' => 'A UNESCO-recognized historical epicenter of the revered Edo monarchy and enduring regal sovereignty.',
            'category' => 'Royal Culture'
        ],
        [
            'name' => 'Benin Club Golf Course & Country Club',
            'time' => '10 min drive',
            'desc' => 'Prestigious 18-hole golf greens, recreational courts, and elite networking lounge.',
            'category' => 'Recreation'
        ],
    ];
@endphp

<!-- Page Header / Hero -->
<section class="relative pt-32 pb-16 md:pt-40 md:pb-24 overflow-hidden border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-15 dark:opacity-20 pointer-events-none">
        <img src="{{ $heroImageUrl }}" alt="Explore Cover" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <!-- Top Coordinate Badge -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-6">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            2 Namuna Street off Godwin Abbe Way, Benin City
        </div>
        
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-4">
            {{ $heroTitle }}
        </h1>
        
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-zinc-600 dark:text-zinc-400">
            A serene sanctuary in Edo State where historical grandeur meets modern executive luxury, private pool leisure, and rooftop panoramas.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="#experiences" class="px-5 py-2.5 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 font-bold text-xs sm:text-sm shadow-md hover:bg-zinc-800 transition-colors">
                Explore Experiences ↓
            </a>
            <button type="button" onclick="window.openHotlineModal()" class="px-5 py-2.5 rounded-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 font-bold text-xs sm:text-sm hover:border-amber-500 transition-colors">
                Book Chauffeur / Concierge
            </button>
        </div>
    </div>
</section>

<!-- Overview / Bento Story -->
<section class="py-16 md:py-24 bg-white dark:bg-pitch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 text-xs font-bold uppercase tracking-wider border border-zinc-200 dark:border-zinc-800">
                    Heritage & Horizon
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 dark:text-white tracking-tight leading-tight">
                    {{ $introTitle }}
                </h2>
                
                <p class="text-zinc-600 dark:text-zinc-400 text-sm sm:text-base leading-relaxed">
                    {{ $introText }}
                </p>

                <p class="text-zinc-600 dark:text-zinc-400 text-sm sm:text-base leading-relaxed">
                    Whether you are arriving for high-level business summits, government delegations, or tranquil weekend getaways, our prime location provides direct, low-traffic access to Benin City's commercial centers and historic monuments.
                </p>

                <!-- Value Highlights -->
                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                    <div>
                        <div class="text-2xl font-black text-amber-500">15 Min</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 font-medium mt-0.5">To Benin Airport (BNI)</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-amber-500">24/7</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 font-medium mt-0.5">Guarded Security & Concierge</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-zinc-200 dark:border-zinc-800 aspect-[4/3] bg-zinc-100 dark:bg-zinc-900 group">
                    <img src="{{ $introImageUrl }}" alt="Vizit Benin Experience" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    
                    <div class="absolute bottom-6 left-6 right-6 text-white">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-zinc-950 inline-block mb-2">
                            Prime Enclave
                        </span>
                        <h4 class="text-lg font-bold">Namuna Street, Benin City</h4>
                        <p class="text-xs text-zinc-300 mt-1">Quiet, serene, high-security executive residential district.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Curated Experiences Bento Grid -->
<section id="experiences" class="py-16 md:py-24 bg-zinc-50 dark:bg-zinc-950 border-t border-zinc-200 dark:border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16">
            <div class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-2">
                What Awaits You
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                Curated Moments at Vizit
            </h2>
            <p class="text-zinc-600 dark:text-zinc-400 text-sm mt-3">
                From sunset cocktails on the rooftop to refreshing morning swims, discover why our guests return time and again.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Card 1: Rooftop Lounge -->
            <div class="group relative rounded-3xl p-6 bg-white dark:bg-pitch border border-zinc-200/80 dark:border-zinc-800 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="aspect-[16/10] rounded-2xl overflow-hidden mb-5 bg-zinc-100 dark:bg-zinc-900 relative">
                    <img src="{{ \App\Helpers\ImageHelper::url('uploads/1769330084_WhatsAppImage2026-01-24at9.52.23AM.jpeg') }}" 
                         alt="Rooftop Lounge" 
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-black/60 text-white backdrop-blur-md">
                        Panoramic Views
                    </span>
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                    Rooftop Sit-Out & Bar
                </h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed">
                    Sip artisanal cocktails, vintage wines, and chilled champagne while soaking in panoramic views of the Benin City skyline at sunset.
                </p>
                <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-900 flex items-center justify-between text-xs">
                    <span class="font-semibold text-zinc-900 dark:text-zinc-200">Open 4:00 PM – Late</span>
                    <a href="{{ route('restaurant') }}" class="text-amber-500 font-bold hover:underline">Explore Menu →</a>
                </div>
            </div>

            <!-- Card 2: Pool Sanctuary -->
            <div class="group relative rounded-3xl p-6 bg-white dark:bg-pitch border border-zinc-200/80 dark:border-zinc-800 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="aspect-[16/10] rounded-2xl overflow-hidden mb-5 bg-zinc-100 dark:bg-zinc-900 relative">
                    <img src="{{ \App\Helpers\ImageHelper::url('uploads/1768812452_2025-10-06.webp') }}" 
                         alt="Pool Sanctuary" 
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-black/60 text-white backdrop-blur-md">
                        Complimentary
                    </span>
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                    Rooftop Pool Sanctuary
                </h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed">
                    Crystal clear azure waters reserved exclusively for resident hotel guests. Complete with poolside towel service and shaded sunloungers.
                </p>
                <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-900 flex items-center justify-between text-xs">
                    <span class="font-semibold text-zinc-900 dark:text-zinc-200">Daily 7:00 AM – 8:00 PM</span>
                    <span class="text-emerald-500 font-bold">Resident Access</span>
                </div>
            </div>

            <!-- Card 3: Gourmet Cuisine -->
            <div class="group relative rounded-3xl p-6 bg-white dark:bg-pitch border border-zinc-200/80 dark:border-zinc-800 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="aspect-[16/10] rounded-2xl overflow-hidden mb-5 bg-zinc-100 dark:bg-zinc-900 relative">
                    <img src="{{ \App\Helpers\ImageHelper::url('uploads/1769329889_resturant.jpg') }}" 
                         alt="Gourmet Dining" 
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-black/60 text-white backdrop-blur-md">
                        Master Chefs
                    </span>
                </div>
                <h3 class="text-lg font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                    24/7 Restaurant & In-Room Dining
                </h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed">
                    Over 80 curated items including Nigerian delicacies (Owo Soup, Pepper Soup, Egusi) and Continental favorites delivered to your door.
                </p>
                <div class="mt-4 pt-3 border-t border-zinc-100 dark:border-zinc-900 flex items-center justify-between text-xs">
                    <span class="font-semibold text-zinc-900 dark:text-zinc-200">24/7 Executive Service</span>
                    <a href="{{ route('restaurant') }}" class="text-amber-500 font-bold hover:underline">View 80+ Dishes →</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Proximity & Benin City Landmarks -->
<section class="py-16 md:py-24 bg-white dark:bg-pitch border-t border-zinc-200 dark:border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-2">
                    Prime Accessibility
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                    Proximity to Benin City Landmarks
                </h2>
            </div>
            <a href="{{ route('contact') }}" class="text-xs font-bold text-amber-500 hover:text-amber-600 flex items-center gap-1.5 self-start md:self-auto">
                <span>View Complete Location & Maps</span>
                <span>→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($destinations as $dest)
            <div class="p-6 rounded-3xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                            {{ $dest['category'] }}
                        </span>
                        <span class="text-xs font-black text-zinc-950 dark:text-white flex items-center gap-1">
                            🚗 {{ $dest['time'] }}
                        </span>
                    </div>
                    <h4 class="text-base font-extrabold text-zinc-950 dark:text-white mb-2">
                        {{ $dest['name'] }}
                    </h4>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        {{ $dest['desc'] }}
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-zinc-200/60 dark:border-zinc-800/80 flex items-center justify-between">
                    <span class="text-[11px] text-zinc-400">Escort Available</span>
                    <button type="button" onclick="window.openHotlineModal()" class="text-xs font-bold text-zinc-900 dark:text-white hover:text-amber-500 transition-colors">
                        Inquire Desk
                    </button>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

<!-- Bottom VIP CTA Dock -->
<section class="py-16 bg-zinc-50 dark:bg-zinc-950 border-t border-zinc-200 dark:border-zinc-800">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-zinc-950 via-zinc-900 to-black text-white border border-zinc-800 shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="space-y-3 text-center md:text-left z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 text-xs font-bold uppercase tracking-wider border border-amber-500/30">
                    VIP Chauffeur & Reservations
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Plan your arrival at Vizit Hotel
                </h3>
                <p class="text-zinc-400 text-sm max-w-md">
                    Contact our 24/7 concierge for executive airport pickup, personalized city itineraries, or immediate suite availability.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto z-10">
                <a href="{{ route('rooms') }}" 
                   class="w-full sm:w-auto text-center px-6 py-3.5 rounded-full bg-white text-zinc-950 font-bold text-sm hover:bg-zinc-100 transition-colors shadow-lg">
                    Reserve a Suite →
                </a>
                <button type="button" 
                        onclick="window.openHotlineModal()" 
                        class="w-full sm:w-auto text-center px-6 py-3.5 rounded-full bg-zinc-800 hover:bg-zinc-700 text-white font-bold text-sm border border-zinc-700 transition-colors">
                    VIP Vizit Hotline
                </button>
            </div>
        </div>
    </div>
</section>
@endsection
