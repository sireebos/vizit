@extends('layouts.site')

@section('title', $drink->name . ' - Bar Catalog - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')
@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $waPhone = '2348163259205';
    $drinkImg = $drink->image ? \App\Helpers\ImageHelper::url($drink->image) : \App\Helpers\ImageHelper::url('uploads/1769330084_WhatsAppImage2026-01-24at9.52.23AM.jpeg');
    $waOrderMsg = "Hello Vizit Bar, I am in Room: [Room No] and would like to order: " . $drink->name . " (₦" . number_format($drink->price) . "). Barcode: " . $barcode;
@endphp

<!-- Dedicated Catalog Header -->
@include('catalog.partials.catalog-header')

<section class="pt-8 pb-16 md:pt-10 md:pb-20 bg-white dark:bg-pitch border-b border-zinc-200 dark:border-zinc-800">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Breadcrumb Bar -->
        <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
            <a href="{{ route('catalog.index') }}" class="hover:text-amber-500">Catalog</a>
            <span>/</span>
            <a href="{{ route('catalog.drinks') }}" class="hover:text-amber-500">Bar & Drinks</a>
            <span>/</span>
            <span class="text-zinc-950 dark:text-white font-semibold">{{ $drink->name }}</span>
        </div>

        <!-- Product Hero Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- Left: Photo & Barcode -->
            <div class="lg:col-span-6 space-y-6">
                <div class="relative rounded-3xl overflow-hidden aspect-[4/3] bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xl group">
                    @if(!empty($drink->image))
                        <img src="{{ \App\Helpers\ImageHelper::url($drink->image) }}" alt="{{ $drink->name }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-60"></div>
                    @else
                        @php $drinkNameLower = strtolower($drink->name . ' ' . ($drink->category ?? '')); @endphp
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-500/15 via-zinc-100 to-zinc-200/70 dark:from-blue-500/15 dark:via-zinc-900 dark:to-pitch text-blue-500 p-8">
                            <div class="w-32 h-32 sm:w-36 sm:h-36 rounded-3xl bg-white dark:bg-zinc-800 border-2 border-blue-500/30 shadow-xl flex items-center justify-center text-7xl sm:text-8xl">
                                @if(str_contains($drinkNameLower, 'wine') || str_contains($drinkNameLower, 'champagne'))
                                    🍷
                                @elseif(str_contains($drinkNameLower, 'beer') || str_contains($drinkNameLower, 'stout'))
                                    🍺
                                @elseif(str_contains($drinkNameLower, 'whiskey') || str_contains($drinkNameLower, 'cognac') || str_contains($drinkNameLower, 'spirit'))
                                    🥃
                                @elseif(str_contains($drinkNameLower, 'cocktail') || str_contains($drinkNameLower, 'martini'))
                                    🍸
                                @elseif(str_contains($drinkNameLower, 'juice') || str_contains($drinkNameLower, 'water') || str_contains($drinkNameLower, 'malt'))
                                    🥤
                                @else
                                    🥂
                                @endif
                            </div>
                            <span class="text-sm font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-300 mt-4 font-mono">
                                Chilled Bar Offering
                            </span>
                        </div>
                    @endif

                    <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                        @if($drink->category)
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-md">
                            {{ ucfirst(str_replace('_', ' ', $drink->category)) }}
                        </span>
                        @endif
                        @if($drink->is_alcoholic)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500 text-zinc-950">🍸 18+ Only</span>
                        @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-500 text-white">🥤 Non-Alcoholic</span>
                        @endif
                    </div>
                </div>

                <!-- Barcode Card -->
                <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-center space-y-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 block">Digital Tracking Barcode</span>
                    <svg id="barcode" class="mx-auto max-w-full h-14"></svg>
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <span class="font-mono text-xs font-bold text-zinc-700 dark:text-zinc-300">{{ $barcode }}</span>
                        <a href="{{ route('catalog.print-barcode', ['type' => 'drink', 'id' => $drink->id]) }}" target="_blank" class="text-xs text-amber-500 font-semibold hover:underline flex items-center gap-1">
                            <span>Print Barcode</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Details & Order Dock -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 block mb-1">
                        Cellar & Rooftop Bar Service
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 dark:text-white tracking-tight">
                        {{ $drink->name }}
                    </h1>
                </div>

                <!-- Price Box -->
                <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200 dark:border-zinc-800 flex items-baseline justify-between shadow-sm">
                    <div>
                        <span class="text-xs text-zinc-500 block font-medium">Chilled Bar Rate</span>
                        <span class="text-3xl font-black text-zinc-950 dark:text-white">
                            ₦{{ number_format($drink->price) }}
                        </span>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                        ✓ In Stock & Chilled
                    </span>
                </div>

                <!-- Description -->
                <div class="space-y-2 text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    <h4 class="font-bold text-zinc-950 dark:text-white text-xs uppercase tracking-wider">Beverage Notes</h4>
                    <p>{{ $drink->description ?: 'Served chilled directly to your suite or table at the Rooftop Sit-Out Lounge.' }}</p>
                </div>

                <!-- Spec Grid -->
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800">
                        <span class="text-zinc-400 block text-[10px] uppercase font-bold">Category</span>
                        <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ ucfirst(str_replace('_', ' ', $drink->category ?? 'Beverage')) }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800">
                        <span class="text-zinc-400 block text-[10px] uppercase font-bold">Volume / Serving</span>
                        <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ $drink->volume ?: ($drink->serving_size ?: 'Standard Bottle / Glass') }}</span>
                    </div>
                </div>

                <!-- Order Action Buttons -->
                <div class="space-y-3 pt-4">
                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($waOrderMsg) }}" 
                       target="_blank" 
                       rel="noopener"
                       class="w-full flex items-center justify-center gap-2 py-4 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition-all shadow-md">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                        </svg>
                        <span>Order Chilled to Room via WhatsApp</span>
                    </a>

                    <button type="button" 
                            onclick="window.openHotlineModal()" 
                            class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 font-bold text-xs hover:border-amber-500 transition-colors">
                        <span>Call Bar Service Hotline</span>
                    </button>
                </div>

            </div>

        </div>

        <!-- Related Drinks -->
        @if(isset($relatedItems) && $relatedItems->count() > 0)
        <div class="pt-16 border-t border-zinc-200 dark:border-zinc-800 space-y-6">
            <h3 class="text-xl font-extrabold text-zinc-950 dark:text-white">More from {{ ucfirst(str_replace('_', ' ', $drink->category)) }}</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($relatedItems->take(4) as $rel)
                <a href="{{ route('catalog.drinks.show', $rel->id) }}" class="group block p-4 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 hover:border-amber-500 transition-all">
                    <h5 class="font-bold text-sm text-zinc-950 dark:text-white group-hover:text-amber-500 transition-colors line-clamp-1">{{ $rel->name }}</h5>
                    <p class="text-xs font-black text-amber-500 mt-1">₦{{ number_format($rel->price) }}</p>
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
