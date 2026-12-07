@extends('layouts.site')

@section('title', $room->name . ' - Suite Catalog - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')
@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
    $firstImg = (!empty($room->images) && is_array($room->images) && count($room->images) > 0) ? $room->images[0] : null;
    $roomImg = $firstImg ? \App\Helpers\ImageHelper::url($firstImg) : $room->main_image;
    $allPhotos = is_array($room->images) ? array_map(fn($img) => \App\Helpers\ImageHelper::url($img), $room->images) : [$roomImg];
    $waOrderMsg = "Hello Vizit Hotel, I am inquiring about reserving: " . $room->name . " (₦" . number_format($room->base_price) . "). Barcode: " . $barcode;
@endphp

<!-- Dedicated Catalog Header -->
@include('catalog.partials.catalog-header')

<section class="pt-8 pb-16 md:pt-10 md:pb-20 bg-white dark:bg-pitch border-b border-zinc-200 dark:border-zinc-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Breadcrumb Bar -->
        <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
            <a href="{{ route('catalog.index') }}" class="hover:text-amber-500">Catalog</a>
            <span>/</span>
            <a href="{{ route('catalog.rooms') }}" class="hover:text-amber-500">Suites & Rooms</a>
            <span>/</span>
            <span class="text-zinc-950 dark:text-white font-semibold">{{ $room->name }}</span>
        </div>

        <!-- Product Hero Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- Left: Photo Gallery & Barcode -->
            <div class="lg:col-span-7 space-y-6">
                <div class="relative rounded-3xl overflow-hidden aspect-[16/10] bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xl group">
                    <img id="suite-display-img" src="{{ $roomImg }}" alt="{{ $room->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-60"></div>

                    <div class="absolute top-4 left-4">
                        @if($room->slug === 'the-monarch')
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500 text-zinc-950 shadow-md">
                            ★ Presidential Flagship
                        </span>
                        @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md border border-white/10">
                            Executive Suite
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Thumbnails if available -->
                @if(count($allPhotos) > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-1">
                    @foreach(array_slice($allPhotos, 0, 4) as $idx => $p)
                    @php $pUrl = \App\Helpers\ImageHelper::url($p); @endphp
                    <button type="button" 
                            onclick="document.getElementById('suite-display-img').src='{{ $pUrl }}'"
                            class="w-20 h-14 rounded-xl overflow-hidden border-2 border-transparent hover:border-amber-500 transition-all flex-shrink-0">
                        <img src="{{ $pUrl }}" alt="Thumb {{ $idx + 1 }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif

                <!-- Barcode Card -->
                <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-center space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 block">Digital Room Barcode</span>
                    <svg id="barcode" class="mx-auto max-w-full h-14"></svg>
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <span class="font-mono text-xs font-bold text-zinc-700 dark:text-zinc-300">{{ $barcode }}</span>
                        <a href="{{ route('catalog.print-barcode', ['type' => 'room', 'id' => $room->id]) }}" target="_blank" class="text-xs text-amber-500 font-semibold hover:underline flex items-center gap-1">
                            <span>Print Barcode</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Details & Reservation Dock -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 block mb-1">
                        Private Accommodation
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                        {{ $room->name }}
                    </h1>
                </div>

                <!-- Price Box -->
                <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200 dark:border-zinc-800 flex items-baseline justify-between shadow-sm">
                    <div>
                        <span class="text-xs text-zinc-500 block font-medium">Direct Nightly Rate</span>
                        <span class="text-3xl font-black text-zinc-950 dark:text-white">
                            ₦{{ number_format($room->base_price) }}
                        </span>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                        ✓ Breakfast & Pool Incl.
                    </span>
                </div>

                <!-- Description -->
                <div class="space-y-2 text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    <h4 class="font-bold text-zinc-950 dark:text-white text-xs uppercase tracking-wider">Suite Philosophy</h4>
                    <p>{{ $room->description ?: 'Engineered for executive relaxation with acoustic noise isolation, bespoke Italian bedding, fast fiber Wi-Fi, and 24/7 room service.' }}</p>
                </div>

                <!-- Action Dock: 2-Tier Hierarchy -->
                <div class="space-y-2.5 pt-4">
                    <a href="{{ route('room.detail', $room->slug) }}" 
                       class="w-full flex items-center justify-center gap-2 py-4 px-6 rounded-2xl bg-zinc-950 hover:bg-zinc-800 dark:bg-white dark:hover:bg-zinc-100 text-white dark:text-zinc-950 font-bold text-sm transition-all shadow-md">
                        <span>Reserve {{ $room->name }}</span>
                        <span>→</span>
                    </a>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" 
                                onclick="window.openHotlineModal()" 
                                class="flex items-center justify-center gap-1.5 py-3 px-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 hover:border-zinc-400 font-semibold text-xs transition-colors whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>Inquire Phone</span>
                        </button>

                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waOrderMsg) }}" 
                           target="_blank" 
                           rel="noopener"
                           class="flex items-center justify-center gap-1.5 py-3 px-3 rounded-xl border border-emerald-500/30 bg-emerald-50/50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-100/50 font-semibold text-xs transition-colors whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

        <!-- Related Suites -->
        @if(isset($relatedRooms) && $relatedRooms->count() > 0)
        <div class="pt-16 border-t border-zinc-200 dark:border-zinc-800 space-y-6">
            <h3 class="text-xl font-extrabold text-zinc-950 dark:text-white">Other Available Suite Tiers</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($relatedRooms as $rel)
                <a href="{{ route('catalog.rooms.show', $rel->slug) }}" class="group block p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 hover:border-amber-500 transition-all">
                    <h5 class="font-bold text-base text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors">{{ $rel->name }}</h5>
                    <p class="text-xs text-zinc-400 mt-1 line-clamp-2">{{ $rel->description ?: 'Bespoke executive suite.' }}</p>
                    <p class="text-sm font-black text-amber-500 mt-3">₦{{ number_format($rel->base_price) }} / night</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        JsBarcode("#barcode", "{{ $barcode }}", {
            format: "CODE128",
            width: 1.8,
            height: 45,
            displayValue: false,
            lineColor: document.documentElement.classList.contains('dark') ? '#ffffff' : '#000000',
            background: "transparent"
        });
    });
</script>
@endpush
@endsection
