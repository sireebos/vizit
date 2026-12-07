@extends('layouts.site')

@section('title', $page->seo_title ?? ($siteSettings->site_name ?? 'Suites & Rooms Gallery - Vizit Hotel'))

@section('content')
@php
    $heroImage = $page->content('hero_image', 'uploads/1769021790_2025-10-1371.jpg');
    $heroImageUrl = \App\Helpers\ImageHelper::url($heroImage);
    $heroTitle = $page->content('hero_title', 'Suites & Rooms Showcase');

    // Default room specs mapping
    $suiteSpecs = [
        'the-monarch' => ['size' => '72 m²', 'bed' => 'Super King Bespoke Bed', 'occupancy' => '2 Adults', 'view' => 'Panoramic City & Rooftop'],
        'rosewood-suite' => ['size' => '54 m²', 'bed' => 'California King Bed', 'occupancy' => '2 Adults', 'view' => 'City View & Terrace'],
        'royal-crest-room' => ['size' => '42 m²', 'bed' => 'King Orthopedic Bed', 'occupancy' => '2 Adults', 'view' => 'Courtyard View'],
        'crest-room' => ['size' => '36 m²', 'bed' => 'Executive Queen Bed', 'occupancy' => '2 Adults', 'view' => 'City View'],
        'pearl-room' => ['size' => '30 m²', 'bed' => 'Comfort Queen Bed', 'occupancy' => '2 Adults', 'view' => 'Garden View'],
    ];
@endphp

<!-- Hero Section -->
<section class="relative pt-32 pb-16 md:pt-40 md:pb-24 overflow-hidden border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-15 dark:opacity-20 pointer-events-none">
        <img src="{{ $heroImageUrl }}" alt="Rooms Gallery Cover" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-6">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Private Residences & Suites
        </div>
        
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-4">
            {{ $heroTitle }}
        </h1>
        
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-zinc-600 dark:text-zinc-400">
            Explore every detail of our 5 signature suites: high-thread Italian linens, acoustic soundproofing, artisan marble baths, and tailored concierge service.
        </p>

        <!-- Suite Selector Pills -->
        <div class="mt-10 flex flex-wrap items-center justify-center gap-2 max-w-4xl mx-auto">
            @foreach($roomTypes as $idx => $room)
            <a href="#suite-{{ $room->slug }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500 hover:text-amber-600 dark:hover:text-amber-400 shadow-sm flex items-center gap-2">
                @if($room->slug === 'the-monarch')
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                @endif
                {{ $room->name }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Suites Showcase Section -->
<section class="py-16 md:py-24 bg-white dark:bg-pitch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
        
        @foreach($roomTypes as $index => $room)
        @php
            $specs = $suiteSpecs[$room->slug] ?? ['size' => '35 m²', 'bed' => 'Luxury King Bed', 'occupancy' => '2 Adults', 'view' => 'City View'];
            $roomImage = (!empty($room->images) && is_array($room->images) && count($room->images) > 0) ? \App\Helpers\ImageHelper::url($room->images[0]) : $room->main_image;
            $allPhotos = (!empty($room->images) && is_array($room->images) && count($room->images) > 0) ? array_map(fn($img) => \App\Helpers\ImageHelper::url($img), $room->images) : [$roomImage];
            $isReverse = ($index % 2 !== 0);
        @endphp

        <div id="suite-{{ $room->slug }}" class="scroll-mt-32 rounded-3xl p-6 sm:p-8 lg:p-10 bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800/80 shadow-sm transition-all duration-300">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center {{ $isReverse ? 'lg:flex-row-reverse' : '' }}">
                
                <!-- Suite Photography Showcase (Col 7) -->
                <div class="lg:col-span-7 space-y-4 {{ $isReverse ? 'lg:order-2' : 'lg:order-1' }}">
                    <div class="relative rounded-2xl overflow-hidden aspect-[16/10] bg-zinc-200 dark:bg-zinc-800 group cursor-pointer shadow-lg"
                         onclick="openModalImage('{{ $roomImage }}', '{{ $room->name }}')">
                        <img id="main-image-{{ $room->id }}" 
                             src="{{ $roomImage }}" 
                             alt="{{ $room->name }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                        
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex items-center gap-2">
                            @if($room->slug === 'the-monarch')
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500 text-zinc-950 shadow-md">
                                ★ Presidential Flagship
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-black/60 backdrop-blur-md text-white border border-white/20">
                                Signature Suite
                            </span>
                            @endif
                        </div>

                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white text-xs">
                            <span class="font-semibold bg-black/50 backdrop-blur-md px-3 py-1 rounded-full">
                                Click to view high-res photo
                            </span>
                            <span class="bg-amber-500/90 text-zinc-950 font-bold px-2.5 py-1 rounded-full">
                                4K Gallery
                            </span>
                        </div>
                    </div>

                    <!-- Additional Photo Thumbnails if available -->
                    @if(count($allPhotos) > 1)
                    <div class="flex items-center gap-3 overflow-x-auto pb-2">
                        @foreach(array_slice($allPhotos, 0, 4) as $photoIndex => $p)
                        @php $photoUrl = \App\Helpers\ImageHelper::url($p); @endphp
                        <button type="button" 
                                onclick="switchSuitePhoto('{{ $room->id }}', '{{ $photoUrl }}')"
                                class="w-20 h-14 rounded-xl overflow-hidden border-2 border-transparent hover:border-amber-500 focus:border-amber-500 transition-all flex-shrink-0">
                            <img src="{{ $photoUrl }}" alt="Photo {{ $photoIndex + 1 }}" class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Suite Specifications & Action Dock (Col 5) -->
                <div class="lg:col-span-5 space-y-6 {{ $isReverse ? 'lg:order-1' : 'lg:order-2' }}">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-1">
                            Suite Specifications
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                            {{ $room->name }}
                        </h2>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                            {{ $room->description ?: 'Engineered for uninterrupted comfort with executive acoustic engineering, fast fiber connectivity, and bespoke room service.' }}
                        </p>
                    </div>

                    <!-- Price Card -->
                    <div class="p-4 rounded-2xl bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 flex items-baseline justify-between shadow-sm">
                        <div>
                            <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 block">Direct Rate / Night</span>
                            <span class="text-2xl sm:text-3xl font-black text-zinc-950 dark:text-white tracking-tight">
                                ₦{{ number_format($room->base_price) }}
                            </span>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                            ✓ Breakfast & Pool Included
                        </span>
                    </div>

                    <!-- Spec Matrix Grid -->
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-white dark:bg-zinc-950 border border-zinc-200/80 dark:border-zinc-800">
                            <span class="text-zinc-400 block text-[10px] uppercase font-bold">Suite Size</span>
                            <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ $specs['size'] }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-white dark:bg-zinc-950 border border-zinc-200/80 dark:border-zinc-800">
                            <span class="text-zinc-400 block text-[10px] uppercase font-bold">Bed Type</span>
                            <span class="font-bold text-zinc-900 dark:text-zinc-100 truncate block">{{ $specs['bed'] }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-white dark:bg-zinc-950 border border-zinc-200/80 dark:border-zinc-800">
                            <span class="text-zinc-400 block text-[10px] uppercase font-bold">Capacity</span>
                            <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ $specs['occupancy'] }}</span>
                        </div>
                        <div class="p-3 rounded-xl bg-white dark:bg-zinc-950 border border-zinc-200/80 dark:border-zinc-800">
                            <span class="text-zinc-400 block text-[10px] uppercase font-bold">Outlook</span>
                            <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ $specs['view'] }}</span>
                        </div>
                    </div>

                    <!-- Amenities Checklist -->
                    <div class="grid grid-cols-2 gap-2 text-xs text-zinc-600 dark:text-zinc-400 pt-1">
                        <div class="flex items-center gap-2">
                            <span class="text-amber-500">✓</span> Free High-Speed Wi-Fi
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-amber-500">✓</span> Daily Maid Service
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-amber-500">✓</span> Rooftop Pool Access
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-amber-500">✓</span> 24/7 Room Dining
                        </div>
                    </div>

                    <!-- 2-Tier Responsive CTA Block (Full Width Primary + 50/50 Split Secondary) -->
                    <div class="space-y-2.5 pt-2">
                        <!-- Primary CTA: Full Width -->
                        <a href="{{ route('room.detail', $room->slug) }}" 
                           class="w-full flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-zinc-950 hover:bg-zinc-800 dark:bg-white dark:hover:bg-zinc-100 text-white dark:text-zinc-950 font-bold text-sm transition-all duration-200 shadow-md">
                            <span>Reserve {{ $room->name }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>

                        <!-- Secondary Actions: 50/50 Balanced Grid -->
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" 
                                    onclick="window.openHotlineModal()" 
                                    class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 hover:border-zinc-400 dark:hover:border-zinc-600 font-semibold text-xs transition-colors whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>Inquire Phone</span>
                            </button>

                            <a href="https://wa.me/2348163259205?text={{ urlencode('Hello Vizit Hotel, I would like to inquire about reserving ' . $room->name . '.') }}" 
                               target="_blank" 
                               rel="noopener"
                               class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-emerald-500/30 bg-emerald-50/50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-100/50 dark:hover:bg-emerald-950/40 font-semibold text-xs transition-colors whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                                </svg>
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
        @endforeach

    </div>
</section>

<!-- Universal Full Photo Lightbox Modal -->
<div id="universal-lightbox" class="fixed inset-0 z-50 bg-black/95 backdrop-blur-xl hidden flex items-center justify-center p-4 transition-opacity duration-300 opacity-0" onclick="closeModalImage()">
    <div class="relative max-w-5xl max-h-[85vh] w-full flex flex-col items-center justify-center" onclick="event.stopPropagation()">
        <button type="button" 
                onclick="closeModalImage()" 
                class="absolute -top-12 right-0 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center backdrop-blur-md transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <img id="universal-modal-img" src="" alt="Suite Full Photo" class="max-w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl">
        <p id="universal-modal-caption" class="text-sm font-semibold text-white mt-3 text-center"></p>
    </div>
</div>

@push('scripts')
<script>
    function switchSuitePhoto(roomId, newUrl) {
        const img = document.getElementById('main-image-' + roomId);
        if (img) {
            img.style.opacity = '0.5';
            setTimeout(() => {
                img.src = newUrl;
                img.style.opacity = '1';
            }, 150);
        }
    }

    function openModalImage(url, caption) {
        const modal = document.getElementById('universal-lightbox');
        const img = document.getElementById('universal-modal-img');
        const cap = document.getElementById('universal-modal-caption');

        img.src = url;
        cap.textContent = caption;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeModalImage() {
        const modal = document.getElementById('universal-lightbox');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }
</script>
@endpush
@endsection
