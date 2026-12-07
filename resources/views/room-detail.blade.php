@extends('layouts.site')

@section('title', $roomType->name . ' - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
    $isMonarch = str_contains(strtolower($roomType->name), 'monarch');
    $price = $roomType->base_price ?? 0;
    $mainImg = !empty($roomType->main_image) ? \App\Helpers\ImageHelper::url($roomType->main_image) : (!empty($roomType->featured_image) ? \App\Helpers\ImageHelper::url($roomType->featured_image) : url('/uploads/home/hero_slide_1_1768613295.jpg'));
@endphp

<!-- ========================================================================= -->
<!-- 1. BREADCRUMBS & SUITE TITLE BANNER                                       -->
<!-- ========================================================================= -->
<section class="pt-24 pb-8 lg:pt-28 lg:pb-10 border-b border-zinc-200/80 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-zinc-900 dark:hover:text-white transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('rooms') }}" class="hover:text-zinc-900 dark:hover:text-white transition-colors">Suites & Rooms</a>
            <span>/</span>
            <span class="text-zinc-900 dark:text-white font-semibold">{{ $roomType->name }}</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-500 text-xs font-bold uppercase tracking-wider">
                    @if($isMonarch)
                        👑 Flagship Presidential Residence
                    @else
                        ★ {{ $roomType->subtitle ?? 'Executive Suite' }}
                    @endif
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-zinc-950 dark:text-white">
                    {{ $roomType->name }}
                </h1>
                
                <div class="flex flex-wrap items-center gap-4 text-xs text-zinc-600 dark:text-zinc-400">
                    <span class="flex items-center gap-1 text-amber-400 font-bold">
                        <span>★</span>
                        <span>{{ $roomType->stars ?? 5 }}.0 Executive Rating</span>
                    </span>
                    <span>•</span>
                    <span>Up to {{ $roomType->max_occupancy ?? 2 }} Guests</span>
                    <span>•</span>
                    <span>{{ $roomType->size_sqft ? $roomType->size_sqft . ' sq ft' : 'Spacious Layout' }}</span>
                    <span>•</span>
                    <span class="text-emerald-500 font-semibold">✓ Available for Direct Booking</span>
                </div>
            </div>

            <!-- Rate Display -->
            <div class="flex flex-col sm:items-end">
                <span class="text-xs uppercase tracking-wider text-zinc-400">Direct Nightly Rate</span>
                <div class="text-3xl sm:text-4xl font-black text-zinc-950 dark:text-white">
                    ₦{{ number_format($price) }}
                    <span class="text-xs font-normal text-zinc-500 dark:text-zinc-400">/ night</span>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. MAIN SUITE DETAIL LAYOUT (Split 8 / 4 Grid)                            -->
<!-- ========================================================================= -->
<section class="py-12 lg:py-16 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- LEFT COLUMN (8 cols): Media, Features & Specifications -->
            <div class="lg:col-span-8 space-y-10">
                
                <!-- Main Cinematic Image Showcase -->
                <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-900 overflow-hidden shadow-xl aspect-[16/10] relative group">
                    <img id="main-suite-image" 
                         src="{{ $mainImg }}" 
                         alt="{{ $roomType->name }}" 
                         class="w-full h-full object-cover transition-all duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                    
                    <div class="absolute bottom-4 left-4 z-10 px-3.5 py-1.5 rounded-full bg-black/70 backdrop-blur-md border border-white/20 text-white text-xs font-medium">
                        ✦ Vizit Hotel & Suites Sanctuary
                    </div>
                </div>

                <!-- Gallery Thumbnails (if multiple images exist) -->
                @if(!empty($roomType->images) && is_array($roomType->images) && count($roomType->images) > 1)
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-3">
                    @foreach($roomType->images as $thumb)
                    @php $thumbUrl = \App\Helpers\ImageHelper::url($thumb); @endphp
                    <button type="button" 
                            onclick="document.getElementById('main-suite-image').src = '{{ $thumbUrl }}'"
                            class="relative rounded-xl overflow-hidden aspect-video border border-zinc-200 dark:border-zinc-800 hover:border-amber-500 transition-all focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <img src="{{ $thumbUrl }}" alt="Suite Thumbnail" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif

                <!-- Suite Overview & Philosophy -->
                <div class="space-y-4">
                    <h2 class="text-2xl font-bold text-zinc-950 dark:text-white">
                        Suite Overview & Heritage
                    </h2>
                    <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed font-normal">
                        {{ $roomType->description ?? 'Indulge in sophisticated comfort at Vizit Hotel & Suites. Designed with high-thread Egyptian linens, memory foam mattresses, ergonomic work areas, and ambient lighting, this suite offers the perfect equilibrium between productivity and tranquil rest.' }}
                    </p>
                </div>

                <!-- Key Amenities Bento Matrix -->
                <div class="space-y-4 pt-4 border-t border-zinc-200/80 dark:border-zinc-900">
                    <h3 class="text-lg font-bold text-zinc-950 dark:text-white">
                        Included Suite Amenities
                    </h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                        @php
                            $amenitiesList = $roomType->amenities ?? ['King Bed', 'High-Speed Wi-Fi', 'Smart TV', 'Luxury Bath & Rain Shower', '24/7 Room Service', 'Air Conditioning', 'In-Room Safe', 'Daily Housekeeping'];
                        @endphp
                        @foreach($amenitiesList as $amenity)
                        <div class="p-3.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-950 flex items-center gap-2.5 text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                            <span class="w-5 h-5 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center text-xs flex-shrink-0">✓</span>
                            <span>{{ is_string($amenity) ? $amenity : ($amenity['name'] ?? 'Luxury Amenity') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Detailed Specifications Matrix -->
                <div class="space-y-4 pt-4 border-t border-zinc-200/80 dark:border-zinc-900">
                    <h3 class="text-lg font-bold text-zinc-950 dark:text-white">
                        Suite Specifications
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-1">
                            <div class="text-xs text-zinc-500 uppercase tracking-wider">Maximum Occupancy</div>
                            <div class="text-sm font-bold text-zinc-950 dark:text-white">Up to {{ $roomType->max_occupancy ?? 2 }} Guests (Adults: {{ $roomType->max_adults ?? 2 }}, Children: {{ $roomType->max_children ?? 1 }})</div>
                        </div>

                        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-1">
                            <div class="text-xs text-zinc-500 uppercase tracking-wider">Bed & Linen Type</div>
                            <div class="text-sm font-bold text-zinc-950 dark:text-white">Master Bed with Egyptian Cotton Sheets</div>
                        </div>

                        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-1">
                            <div class="text-xs text-zinc-500 uppercase tracking-wider">Bathroom Experience</div>
                            <div class="text-sm font-bold text-zinc-950 dark:text-white">Designer Rain Shower, Luxury Robes & Toiletries</div>
                        </div>

                        <div class="p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950 space-y-1">
                            <div class="text-xs text-zinc-500 uppercase tracking-wider">Check-in & Checkout</div>
                            <div class="text-sm font-bold text-zinc-950 dark:text-white">Check-in from 14:00 PM • Checkout by 11:00 AM</div>
                        </div>
                    </div>
                </div>

                <!-- Gourmet In-Room Dining Showcase -->
                @if(isset($menuItems) && $menuItems->count() > 0)
                <div class="space-y-4 pt-6 border-t border-zinc-200/80 dark:border-zinc-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">
                                24/7 In-Room Dining Menu
                            </h3>
                            <p class="text-xs text-zinc-500">Curated dishes freshly delivered directly to your suite.</p>
                        </div>
                        <a href="{{ route('restaurant') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">
                            Full Menu (80+ items) →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($menuItems->take(4) as $item)
                        <div class="p-3.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/40 dark:bg-zinc-950 flex items-center justify-between gap-3">
                            <div class="space-y-0.5">
                                <div class="text-xs font-bold text-zinc-950 dark:text-white">{{ $item->name }}</div>
                                <div class="text-[11px] text-zinc-500 line-clamp-1">{{ $item->description }}</div>
                            </div>
                            <div class="text-xs font-extrabold text-amber-600 dark:text-amber-400 whitespace-nowrap">
                                ₦{{ number_format($item->price) }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            <!-- RIGHT COLUMN (4 cols): Sticky SaaS Reservation Command Card -->
            <div class="lg:col-span-4 sticky top-28 space-y-5">
                
                <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6 sm:p-7 shadow-xl space-y-6">
                    
                    <div class="space-y-1">
                        <div class="text-xs font-bold text-amber-500 uppercase tracking-wider">Instant Suite Reservation</div>
                        <div class="text-2xl font-black text-zinc-950 dark:text-white">
                            ₦{{ number_format($price) }}
                            <span class="text-xs font-normal text-zinc-500">/ night</span>
                        </div>
                        <p class="text-xs text-zinc-500">Taxes, luxury breakfast options & high-speed Wi-Fi included.</p>
                    </div>

                    <!-- Booking Form -->
                    <form action="{{ route('search') }}" method="GET" class="space-y-4">
                        <input type="hidden" name="room" value="{{ $roomType->slug }}">
                        
                        <div class="space-y-1">
                            <label for="detail_check_in" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Check-In Date
                            </label>
                            <input type="date" 
                                   id="detail_check_in" 
                                   name="check_in" 
                                   value="{{ date('Y-m-d') }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        </div>

                        <div class="space-y-1">
                            <label for="detail_check_out" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Check-Out Date
                            </label>
                            <input type="date" 
                                   id="detail_check_out" 
                                   name="check_out" 
                                   value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        </div>

                        <div class="space-y-1">
                            <label for="detail_guests" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Guests
                            </label>
                            <select id="detail_guests" 
                                    name="guests" 
                                    class="w-full text-xs font-semibold px-3 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                                @for($i = 1; $i <= ($roomType->max_occupancy ?? 4); $i++)
                                <option value="{{ $i }}" {{ $i == 2 ? 'selected' : '' }}>{{ $i }} Guest{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>

                        <!-- Primary Reserve Button -->
                        <button type="submit" 
                                class="w-full py-3.5 px-4 text-xs font-bold rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <span>Reserve {{ $roomType->name }}</span>
                            <span>→</span>
                        </button>
                    </form>

                    <!-- Direct VIP Concierge Channels -->
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-900 space-y-2">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 text-center">
                            Or Inquire Directly
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" 
                                    onclick="openConciergeModal('{{ $roomType->name }}')"
                                    class="py-2.5 px-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 hover:border-amber-500 hover:text-amber-600 transition-all text-xs font-semibold flex items-center justify-center gap-1.5 shadow-sm">
                                <span class="text-emerald-500">📞</span>
                                <span>Phone</span>
                            </button>

                            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to inquire about reserving: ' . $roomType->name) }}" 
                               target="_blank"
                               class="py-2.5 px-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/20 transition-all text-xs font-semibold flex items-center justify-center gap-1.5"
                               title="Chat on WhatsApp">
                                <span>💬</span>
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Direct Guarantee Badges -->
                    <div class="pt-2 border-t border-zinc-100 dark:border-zinc-900 space-y-1.5 text-[11px] text-zinc-500 dark:text-zinc-400">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-500">✓</span>
                            <span>Best Direct Booking Rates Guaranteed</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-500">✓</span>
                            <span>24/7 Security Shield & VIP Front Desk</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-500">✓</span>
                            <span>Free Cancellation up to 24 Hours Prior</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. RELATED SUITES & SANCTUARIES                                           -->
<!-- ========================================================================= -->
@if(isset($relatedRooms) && $relatedRooms->count() > 0)
<section class="py-16 border-t border-zinc-200/80 dark:border-zinc-900 bg-zinc-50/50 dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <div class="flex items-center justify-between">
            <h3 class="text-xl sm:text-2xl font-bold text-zinc-950 dark:text-white">
                Other Luxury Suites You May Prefer
            </h3>
            <a href="{{ route('rooms') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">
                View All Suites →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedRooms as $related)
            <div class="group rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 overflow-hidden shadow-sm hover:shadow-xl transition-all flex flex-col justify-between">
                <div>
                    <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100 dark:bg-zinc-900">
                        <img src="@imgUrl($related->main_image ?? $related->featured_image, '/assets/img/room3.jpg')" 
                             alt="{{ $related->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-2.5 left-2.5 px-3 py-1 rounded-lg bg-amber-500 text-black text-xs font-extrabold shadow">
                            ₦{{ number_format($related->base_price) }} <span class="text-[9px] font-normal opacity-90">/ night</span>
                        </div>
                    </div>

                    <div class="p-5 space-y-2">
                        <h4 class="font-bold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">
                            {{ $related->name }}
                        </h4>
                        <p class="text-xs text-zinc-500 line-clamp-2">
                            {{ $related->description ?? 'Experience luxury and tranquility in this curated executive room.' }}
                        </p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a href="{{ route('room.detail', $related->slug) }}" 
                       class="w-full py-2.5 px-3 text-center text-xs font-bold rounded-lg bg-zinc-950 text-white dark:bg-white dark:text-zinc-950 block">
                        View {{ $related->name }} →
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
@endif

@endsection
