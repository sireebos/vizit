@extends('layouts.site')

@section('title', 'Real-Time Reservation & Availability - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO BANNER: Reservation Command Engine                                -->
<!-- ========================================================================= -->
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-25 scale-105" 
         style="background-image: url('{{ url('/uploads/home/hero_slide_0_1768613295.jpg') }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-black/70 to-black"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 text-emerald-400 text-xs font-semibold uppercase tracking-wider shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Live Availability & Direct Rates</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
            Reserve Your Sanctuary
        </h1>

        <p class="text-sm sm:text-base text-zinc-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Instant online room reservations for Vizit Hotel & Suites. Book directly for guaranteed best pricing, complimentary VIP breakfast options, and zero reservation fees.
        </p>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. SEARCH & FILTER INTERACTION BAR                                        -->
<!-- ========================================================================= -->
<section class="relative z-30 -mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6 sm:p-8 shadow-2xl space-y-6 transition-colors">
        
        <form action="{{ route('search') }}" method="GET" class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Check-In -->
                <div class="space-y-1.5">
                    <label for="check_in" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                        Check-In Date
                    </label>
                    <input type="date" 
                           id="check_in" 
                           name="check_in" 
                           value="{{ request('check_in', date('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                </div>

                <!-- Check-Out -->
                <div class="space-y-1.5">
                    <label for="check_out" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                        Check-Out Date
                    </label>
                    <input type="date" 
                           id="check_out" 
                           name="check_out" 
                           value="{{ request('check_out', date('Y-m-d', strtotime('+1 day'))) }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                </div>

                <!-- Suite Filter -->
                <div class="space-y-1.5">
                    <label for="room_type" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                        Suite Type
                    </label>
                    <select id="room_type" 
                            name="room" 
                            class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        <option value="">All Suites & Rooms (5 Tiers)</option>
                        <option value="the-monarch" {{ request('room') == 'the-monarch' || request('room') == 'monarch' ? 'selected' : '' }}>The Monarch (₦128,000)</option>
                        <option value="rosewood-suite" {{ request('room') == 'rosewood-suite' || request('room') == 'rosewood' ? 'selected' : '' }}>Rosewood Suite (₦85,000)</option>
                        <option value="royal-crest-room" {{ request('room') == 'royal-crest-room' || request('room') == 'royal' ? 'selected' : '' }}>Royal Crest Room (₦65,000)</option>
                        <option value="crest-room" {{ request('room') == 'crest-room' || request('room') == 'crest' ? 'selected' : '' }}>Crest Room (₦60,000)</option>
                        <option value="pearl-room" {{ request('room') == 'pearl-room' || request('room') == 'pearl' ? 'selected' : '' }}>Pearl Room (₦43,500)</option>
                    </select>
                </div>

                <!-- Guests -->
                <div class="space-y-1.5">
                    <label for="adults" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                        Guests
                    </label>
                    <select id="adults" 
                            name="adults" 
                            class="w-full text-xs font-semibold px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        <option value="1" {{ request('adults') == '1' ? 'selected' : '' }}>1 Adult</option>
                        <option value="2" {{ request('adults', '2') == '2' ? 'selected' : '' }}>2 Adults</option>
                        <option value="3" {{ request('adults') == '3' ? 'selected' : '' }}>3 Adults</option>
                        <option value="4" {{ request('adults') == '4' ? 'selected' : '' }}>4+ Adults / Dignitaries</option>
                    </select>
                </div>

            </div>

            <!-- Submit CTA & Quick Reset Bar -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2 border-t border-zinc-100 dark:border-zinc-900">
                <div class="text-xs text-zinc-500">
                    <span class="font-semibold text-zinc-900 dark:text-zinc-100">Direct VIP Benefit:</span> Complimentary breakfast, free cancellation & high-speed fiber Wi-Fi.
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    @if(request()->hasAny(['room', 'check_in', 'check_out', 'adults', 'children', 'max_price']))
                    <a href="{{ route('search') }}" 
                       class="py-2.5 px-4 text-xs font-semibold rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white transition-colors">
                        Reset Filters
                    </a>
                    @endif
                    <button type="submit" 
                            class="flex-1 sm:flex-initial py-2.5 px-6 text-xs font-bold rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all shadow-md">
                        Update Availability →
                    </button>
                </div>
            </div>

        </form>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. AVAILABLE SUITES GRID & BOOKING ACTION                                  -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <div class="flex items-center justify-between">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                Available Suites ({{ count($roomTypes ?? []) }})
            </h2>
            <div class="text-xs text-zinc-500">
                Sorted by Executive Hierarchy
            </div>
        </div>

        <div class="space-y-6">
            @forelse($roomTypes ?? [] as $room)
            @php
                $isMonarch = str_contains(strtolower($room->name), 'monarch');
                $price = $room->base_price ?? 0;
            @endphp
            <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    
                    <!-- Suite Image (4 cols) -->
                    <div class="lg:col-span-4 relative min-h-[240px] sm:min-h-[280px] lg:min-h-full overflow-hidden bg-zinc-900">
                        <img src="@imgUrl($room->main_image ?? $room->featured_image, '/storage/uploads/1769329243_WhatsAppImage2026-01-24at11.41.42AM.jpeg')" 
                             alt="{{ $room->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        
                        <div class="absolute top-3.5 left-3.5 z-10 px-3 py-1 rounded-full bg-black/75 backdrop-blur-md border border-white/20 text-white text-[11px] font-semibold">
                            {{ $isMonarch ? '👑 Flagship Suite' : ($room->subtitle ?? 'Executive Suite') }}
                        </div>

                        <div class="absolute bottom-3.5 left-3.5 z-10 px-3.5 py-1.5 rounded-xl bg-amber-500 text-black shadow-lg">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-black/80">Direct Rate</div>
                            <div class="text-lg sm:text-xl font-black">
                                ₦{{ number_format($price) }} <span class="text-xs font-semibold opacity-90">/ night</span>
                            </div>
                        </div>
                    </div>

                    <!-- Suite Details (5 cols) -->
                    <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="text-amber-400 text-sm">★★★★★</span>
                                <span class="text-xs text-zinc-400">Verified Luxury</span>
                            </div>
                            <h3 class="text-2xl font-bold text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                                {{ $room->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-3">
                                {{ $room->description ?? 'Bespoke executive accommodation in Benin City featuring Egyptian cotton sheets, modern rain shower, smart entertainment, and 24/7 dedicated room service.' }}
                            </p>
                        </div>

                        <!-- Amenities Pills -->
                        <div class="flex flex-wrap gap-2 text-xs pt-2">
                            <span class="px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 text-zinc-600 dark:text-zinc-400">
                                👥 Up to {{ $room->max_occupancy ?? 2 }} Guests
                            </span>
                            <span class="px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 text-zinc-600 dark:text-zinc-400">
                                ⚡ High-Speed Wi-Fi
                            </span>
                            <span class="px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 text-zinc-600 dark:text-zinc-400">
                                🏊 Rooftop Pool Access
                            </span>
                            <span class="px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 text-zinc-600 dark:text-zinc-400">
                                🛡 24/7 Security Shield
                            </span>
                        </div>
                    </div>

                    <!-- Direct Booking Action Block (3 cols) -->
                    <div class="lg:col-span-3 p-6 sm:p-8 bg-zinc-50/70 dark:bg-zinc-900/40 border-t lg:border-t-0 lg:border-l border-zinc-200/80 dark:border-zinc-800 flex flex-col justify-between space-y-4">
                        
                        <div class="space-y-1">
                            <span class="text-xs text-zinc-400 uppercase tracking-wider">Estimated Total</span>
                            <div class="text-2xl font-black text-zinc-950 dark:text-white">
                                ₦{{ number_format($price) }}
                            </div>
                            <p class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">✓ Free cancellation</p>
                        </div>

                        <!-- Direct Action Buttons -->
                        <div class="space-y-2">
                            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to instantly reserve ' . $room->name . ' for ₦' . number_format($price) . ' per night.') }}" 
                               target="_blank"
                               class="w-full py-3 px-4 text-center text-xs font-bold rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all shadow-md block">
                                Book Instantly via VIP Desk →
                            </a>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('room.detail', $room->slug) }}" 
                                   class="py-2.5 px-3 text-center text-xs font-semibold rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 hover:border-zinc-400 transition-colors block">
                                    Full Specs
                                </a>
                                <button type="button" 
                                        onclick="openConciergeModal('{{ $room->name }}')"
                                        class="py-2.5 px-3 text-center text-xs font-semibold rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 hover:border-amber-500 hover:text-amber-600 transition-colors flex items-center justify-center gap-1">
                                    <span class="text-emerald-500">📞</span>
                                    <span>Call</span>
                                </button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            @empty
            <div class="p-12 rounded-3xl border border-zinc-200 dark:border-zinc-800 text-center space-y-4">
                <div class="text-4xl">🏨</div>
                <h3 class="text-xl font-bold text-zinc-950 dark:text-white">No Suites Matched Your Filter</h3>
                <p class="text-xs text-zinc-500">Try adjusting your dates or resetting the room selection to view all 5 available suites.</p>
                <a href="{{ route('search') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-zinc-950 text-white dark:bg-white dark:text-zinc-950 text-xs font-bold">
                    Reset & View All Suites
                </a>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. DIRECT VIP BOOKING PRIVILEGES STATEMENT                                -->
<!-- ========================================================================= -->
<section class="py-16 border-t border-zinc-200 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center sm:text-left">
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-amber-500 text-xl font-bold">01</div>
                <h4 class="text-base font-bold text-zinc-950 dark:text-white">Guaranteed Best Rate</h4>
                <p class="text-xs text-zinc-500 leading-relaxed">Book directly through our official portal for the lowest guaranteed pricing without intermediary commissions.</p>
            </div>
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-amber-500 text-xl font-bold">02</div>
                <h4 class="text-base font-bold text-zinc-950 dark:text-white">VIP Priority Check-In</h4>
                <p class="text-xs text-zinc-500 leading-relaxed">Direct guests receive express check-in upon arrival, welcome refreshments, and priority room selection.</p>
            </div>
            <div class="p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 space-y-2">
                <div class="text-amber-500 text-xl font-bold">03</div>
                <h4 class="text-base font-bold text-zinc-950 dark:text-white">24/7 Dedicated Concierge</h4>
                <p class="text-xs text-zinc-500 leading-relaxed">Immediate access to our front desk and VIP Vizit Hotline for customized dining, airport transfer, and stay requests.</p>
            </div>
        </div>
    </div>
</section>

@endsection
