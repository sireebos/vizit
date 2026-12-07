@extends('layouts.site')

@section('title', $pageSettings->seo_title ?? ($siteSettings->site_name ?? 'Photo Gallery - Vizit Hotel & Suites'))

@section('content')
@php
    $heroImage = $pageSettings->hero_image ?? 'uploads/1769021790_2025-10-1371.jpg';
    $heroImageUrl = \App\Helpers\ImageHelper::url($heroImage);
    $heroTitle = $pageSettings->hero_title ?? 'Visual Chronicles of Vizit';
    $heroSubtitle = $pageSettings->hero_subtitle ?? 'Architecture, Pool Sanctuary & Suites';
    $galleryTitle = $pageSettings->content['gallery_title'] ?? 'Explore Our Spaces';

    // Curated categorization for gallery images based on caption or filename
    $categorizedImages = $images->map(function($img) {
        $caption = strtolower($img->caption ?? '');
        $url = strtolower($img->image_url ?? '');
        
        $category = 'suites';
        if (str_contains($caption, 'pool') || str_contains($url, 'pool')) {
            $category = 'pool';
        } elseif (str_contains($caption, 'bar') || str_contains($caption, 'roof') || str_contains($url, 'bar') || str_contains($url, 'roof')) {
            $category = 'rooftop';
        } elseif (str_contains($caption, 'food') || str_contains($caption, 'restaurant') || str_contains($caption, 'dining') || str_contains($url, 'rest') || str_contains($url, 'food')) {
            $category = 'dining';
        } elseif (str_contains($caption, 'night') || str_contains($url, 'night')) {
            $category = 'nightlife';
        }
        
        return [
            'id' => $img->id,
            'url' => \App\Helpers\ImageHelper::url($img->image_url),
            'caption' => $img->caption ?: 'Vizit Hotel & Suites',
            'category' => $category,
        ];
    });

    // If database has very few images, provide rich fallback gallery items from uploads
    if ($categorizedImages->isEmpty()) {
        $categorizedImages = collect([
            ['id' => 1, 'url' => \App\Helpers\ImageHelper::url('uploads/1769021790_2025-10-1371.jpg'), 'caption' => 'The Monarch Master Bedroom', 'category' => 'suites'],
            ['id' => 2, 'url' => \App\Helpers\ImageHelper::url('uploads/1768812452_2025-10-06.webp'), 'caption' => 'Rooftop Pool Sanctuary', 'category' => 'pool'],
            ['id' => 3, 'url' => \App\Helpers\ImageHelper::url('uploads/1769330084_WhatsAppImage2026-01-24at9.52.23AM.jpeg'), 'caption' => 'Panoramic Rooftop Bar & Lounge', 'category' => 'rooftop'],
            ['id' => 4, 'url' => \App\Helpers\ImageHelper::url('uploads/1768812510_Rosewoodsuite1.webp'), 'caption' => 'Rosewood Executive Suite', 'category' => 'suites'],
            ['id' => 5, 'url' => \App\Helpers\ImageHelper::url('uploads/1768812481_Pearlroom.jpg'), 'caption' => 'The Pearl Classic Room', 'category' => 'suites'],
            ['id' => 6, 'url' => \App\Helpers\ImageHelper::url('uploads/1768812520_crestroom.jpg'), 'caption' => 'Crest Luxury Suite', 'category' => 'suites'],
            ['id' => 7, 'url' => \App\Helpers\ImageHelper::url('uploads/1769329889_resturant.jpg'), 'caption' => 'Vizit Gourmet Dining Room', 'category' => 'dining'],
            ['id' => 8, 'url' => \App\Helpers\ImageHelper::url('uploads/1768981677_night.jpg'), 'caption' => 'Evening Rooftop Ambience', 'category' => 'nightlife'],
        ]);
    }
@endphp

<!-- Page Header / Hero -->
<section class="relative pt-32 pb-16 md:pt-40 md:pb-24 overflow-hidden border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-15 dark:opacity-20 pointer-events-none">
        <img src="{{ $heroImageUrl }}" alt="Gallery Cover" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <!-- Top Badge -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-6">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Curated Spaces & Ambience
        </div>
        
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-4">
            {{ $heroTitle }}
        </h1>
        
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-zinc-600 dark:text-zinc-400">
            Immerse yourself in the architectural luxury, shimmering pool sanctuary, panoramic rooftop bar, and bespoke guest suites of Vizit Hotel.
        </p>

        <!-- Category Filters -->
        <div class="mt-10 flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 max-w-3xl mx-auto">
            <button type="button" 
                    onclick="filterGallery('all')" 
                    id="filter-btn-all"
                    class="gallery-filter-btn active px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 shadow-sm">
                All Photographs ({{ count($categorizedImages) }})
            </button>
            <button type="button" 
                    onclick="filterGallery('suites')" 
                    id="filter-btn-suites"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500">
                🛏️ Suites & Rooms
            </button>
            <button type="button" 
                    onclick="filterGallery('pool')" 
                    id="filter-btn-pool"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500">
                🏊 Swimming Pool
            </button>
            <button type="button" 
                    onclick="filterGallery('rooftop')" 
                    id="filter-btn-rooftop"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500">
                🍸 Rooftop Lounge
            </button>
            <button type="button" 
                    onclick="filterGallery('dining')" 
                    id="filter-btn-dining"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500">
                🍽️ Fine Dining
            </button>
            <button type="button" 
                    onclick="filterGallery('nightlife')" 
                    id="filter-btn-nightlife"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:border-amber-500">
                ✨ Evening Ambience
            </button>
        </div>
    </div>
</section>

<!-- Gallery Grid Section -->
<section class="py-16 md:py-24 bg-white dark:bg-pitch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Bento Photo Grid -->
        <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($categorizedImages as $index => $item)
            <div class="gallery-item group relative overflow-hidden rounded-2xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl dark:hover:shadow-zinc-950/50 cursor-pointer"
                 data-category="{{ $item['category'] }}"
                 data-index="{{ $index }}"
                 onclick="openLightbox({{ $index }})">
                
                <div class="aspect-[4/3] w-full overflow-hidden bg-zinc-200 dark:bg-zinc-800 relative">
                    <img src="{{ $item['url'] }}" 
                         alt="{{ $item['caption'] }}" 
                         loading="lazy"
                         class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    
                    <!-- Dark Gradient Vignette -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-90 transition-opacity duration-300"></div>

                    <!-- Top Category Tag -->
                    <div class="absolute top-3 left-3 z-10">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/60 backdrop-blur-md text-white border border-white/10">
                            {{ ucfirst($item['category']) }}
                        </span>
                    </div>

                    <!-- Expand Icon Button -->
                    <div class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full bg-white/20 backdrop-blur-md text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 group-hover:scale-110">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                        </svg>
                    </div>

                    <!-- Bottom Caption Overlay -->
                    <div class="absolute bottom-0 inset-x-0 p-4 z-10 transform translate-y-1 group-hover:translate-y-0 transition-transform duration-200">
                        <p class="text-sm font-bold text-white tracking-tight line-clamp-1">
                            {{ $item['caption'] }}
                        </p>
                        <p class="text-[11px] text-zinc-300 font-medium flex items-center gap-1.5 mt-0.5">
                            <span>Vizit Hotel Benin City</span>
                            <span class="text-amber-400 font-bold">•</span>
                            <span class="text-amber-400">View Full Photo</span>
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- No Results Fallback -->
        <div id="gallery-empty" class="hidden text-center py-20">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 flex items-center justify-center text-2xl">
                📷
            </div>
            <h3 class="text-lg font-bold text-zinc-950 dark:text-white">No images in this category</h3>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Please select "All Photographs" to view our complete collection.</p>
            <button onclick="filterGallery('all')" class="mt-4 px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 text-xs font-bold">
                Reset Filter
            </button>
        </div>

    </div>
</section>

<!-- Bottom VIP Experience Callout -->
<section class="py-16 bg-zinc-50 dark:bg-zinc-950 border-t border-zinc-200 dark:border-zinc-800">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-zinc-950 via-zinc-900 to-black text-white border border-zinc-800 shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="space-y-3 text-center md:text-left z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 text-xs font-bold uppercase tracking-wider border border-amber-500/30">
                    Live the Experience
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Ready to experience Vizit in person?
                </h3>
                <p class="text-zinc-400 text-sm max-w-md">
                    Reserve a suite today with complimentary daily breakfast, rooftop pool access, and bespoke concierge hospitality.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto z-10">
                <a href="{{ route('rooms') }}" 
                   class="w-full sm:w-auto text-center px-6 py-3.5 rounded-full bg-white text-zinc-950 font-bold text-sm hover:bg-zinc-100 transition-colors shadow-lg">
                    Browse All Suites →
                </a>
                <button type="button" 
                        onclick="window.openHotlineModal()" 
                        class="w-full sm:w-auto text-center px-6 py-3.5 rounded-full bg-zinc-800 hover:bg-zinc-700 text-white font-bold text-sm border border-zinc-700 transition-colors">
                    VIP Hotline
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Modern Custom Lightbox Modal -->
<div id="lightbox-modal" class="fixed inset-0 z-50 bg-black/95 backdrop-blur-xl hidden flex items-center justify-center p-4 sm:p-6 transition-opacity duration-300 opacity-0" onclick="handleLightboxBackdropClick(event)">
    
    <!-- Top Action Bar -->
    <div class="absolute top-4 inset-x-4 sm:inset-x-8 flex items-center justify-between z-20">
        <div class="flex items-center gap-3">
            <span id="lightbox-counter" class="text-xs font-bold text-zinc-400 bg-white/10 px-3 py-1.5 rounded-full backdrop-blur-md">
                1 / {{ count($categorizedImages) }}
            </span>
            <span id="lightbox-caption" class="text-sm font-semibold text-white drop-shadow truncate max-w-[200px] sm:max-w-md">
                Photo
            </span>
        </div>

        <button type="button" 
                onclick="closeLightbox()" 
                class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center backdrop-blur-md transition-colors"
                aria-label="Close Lightbox">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Main Image Display -->
    <div class="relative max-w-6xl max-h-[85vh] w-full flex items-center justify-center z-10" onclick="event.stopPropagation()">
        <img id="lightbox-img" 
             src="" 
             alt="Enlarged Photo" 
             class="max-w-full max-h-[82vh] object-contain rounded-2xl shadow-2xl transition-all duration-200">
    </div>

    <!-- Navigation Arrows -->
    <button type="button" 
            onclick="prevLightbox(event)" 
            class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center backdrop-blur-md transition-all z-20 hover:scale-105"
            aria-label="Previous image">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
        </svg>
    </button>
    
    <button type="button" 
            onclick="nextLightbox(event)" 
            class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center backdrop-blur-md transition-all z-20 hover:scale-105"
            aria-label="Next image">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div>

@push('scripts')
<script>
    // Gallery dataset for the lightbox
    const galleryItems = @json($categorizedImages);
    let currentLightboxIndex = 0;
    let visibleIndices = galleryItems.map((_, i) => i);

    function filterGallery(category) {
        // Update active button state
        document.querySelectorAll('.gallery-filter-btn').forEach(btn => {
            btn.classList.remove('bg-zinc-950', 'dark:bg-white', 'text-white', 'dark:text-zinc-950', 'active');
            btn.classList.add('bg-white', 'dark:bg-zinc-900', 'border', 'border-zinc-200', 'dark:border-zinc-800', 'text-zinc-700', 'dark:text-zinc-300');
        });

        const activeBtn = document.getElementById('filter-btn-' + category);
        if (activeBtn) {
            activeBtn.classList.remove('bg-white', 'dark:bg-zinc-900', 'border', 'border-zinc-200', 'dark:border-zinc-800', 'text-zinc-700', 'dark:text-zinc-300');
            activeBtn.classList.add('bg-zinc-950', 'dark:bg-white', 'text-white', 'dark:text-zinc-950', 'active');
        }

        const items = document.querySelectorAll('.gallery-item');
        let count = 0;
        visibleIndices = [];

        items.forEach((item, index) => {
            const itemCat = item.getAttribute('data-category');
            if (category === 'all' || itemCat === category) {
                item.style.display = 'block';
                visibleIndices.push(index);
                count++;
            } else {
                item.style.display = 'none';
            }
        });

        const emptyMsg = document.getElementById('gallery-empty');
        if (count === 0) {
            emptyMsg.classList.remove('hidden');
        } else {
            emptyMsg.classList.add('hidden');
        }
    }

    function openLightbox(index) {
        currentLightboxIndex = index;
        updateLightboxContent();
        
        const modal = document.getElementById('lightbox-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
        }, 10);

        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const modal = document.getElementById('lightbox-modal');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300);
    }

    function handleLightboxBackdropClick(e) {
        if (e.target.id === 'lightbox-modal') {
            closeLightbox();
        }
    }

    function updateLightboxContent() {
        const item = galleryItems[currentLightboxIndex];
        if (!item) return;

        const img = document.getElementById('lightbox-img');
        const caption = document.getElementById('lightbox-caption');
        const counter = document.getElementById('lightbox-counter');

        img.src = item.url;
        img.alt = item.caption;
        caption.textContent = item.caption;
        
        const currentPos = visibleIndices.indexOf(currentLightboxIndex);
        counter.textContent = `${(currentPos >= 0 ? currentPos + 1 : 1)} / ${visibleIndices.length}`;
    }

    function nextLightbox(e) {
        if (e) e.stopPropagation();
        const currentPos = visibleIndices.indexOf(currentLightboxIndex);
        if (currentPos >= 0 && currentPos < visibleIndices.length - 1) {
            currentLightboxIndex = visibleIndices[currentPos + 1];
        } else {
            currentLightboxIndex = visibleIndices[0];
        }
        updateLightboxContent();
    }

    function prevLightbox(e) {
        if (e) e.stopPropagation();
        const currentPos = visibleIndices.indexOf(currentLightboxIndex);
        if (currentPos > 0) {
            currentLightboxIndex = visibleIndices[currentPos - 1];
        } else {
            currentLightboxIndex = visibleIndices[visibleIndices.length - 1];
        }
        updateLightboxContent();
    }

    // Keyboard navigation (Arrow keys and ESC)
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('lightbox-modal');
        if (!modal.classList.contains('hidden')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') nextLightbox();
            if (e.key === 'ArrowLeft') prevLightbox();
        }
    });
</script>
@endpush
@endsection
