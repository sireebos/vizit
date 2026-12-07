@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ring-4 ring-amber-500/20"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Page Content & Layout</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Rooms Gallery Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Customize suite showcase layout, room detail banners, and photography exhibits</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('rooms.gallery') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Page</span>
                </a>
                <button type="submit" form="rooms-gallery-page-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Reset to Defaults -->
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.rooms-gallery-page.reset')])

        <form id="rooms-gallery-page-form" action="{{ route('admin.rooms-gallery-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $page])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $page])

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="rooms-gal-seo-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>SEO & Page Metadata</span>
                    </h2>
                    <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                </button>
                <div id="rooms-gal-seo-section" class="collapsible-content p-6 space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Page Title</label>
                            <input type="text" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Meta Description</label>
                            <textarea name="seo_description" rows="2" 
                                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('seo_description', $page->seo_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hero Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="rooms-gal-hero-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-image"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Hero Section</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[hero][visible]" value="0">
                        <input type="checkbox" name="sections[hero][visible]" value="1" {{ $page->visible('hero') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="rooms-gal-hero-section" class="collapsible-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hero Title</label>
                        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content('hero_title', 'Room Gallery')) }}" 
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[hero_image]', 'label' => 'Hero Background Image', 'value' => $page->content('hero_image', url('/assets/img/4.jpg'))])
                </div>
            </div>

            {{-- Gallery Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="rooms-gal-main-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-camera"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Featured Gallery Header</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[gallery][visible]" value="0">
                        <input type="checkbox" name="sections[gallery][visible]" value="1" {{ $page->visible('gallery') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="rooms-gal-main-section" class="collapsible-content p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Subtitle</label>
                            <input type="text" name="content[gallery_subtitle]" value="{{ old('content.gallery_subtitle', $page->content('gallery_subtitle', 'elegant suites')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Title</label>
                            <input type="text" name="content[gallery_title]" value="{{ old('content.gallery_title', $page->content('gallery_title', 'The Deluxe Room')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Amenities Section Toggle --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-concierge-bell"></i>
                        </span>
                        <span>Amenities Strip Section</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Controls display of hotel amenities icons on the room gallery detail page</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                    <input type="hidden" name="sections[amenities][visible]" value="0">
                    <input type="checkbox" name="sections[amenities][visible]" value="1" {{ $page->visible('amenities') ? 'checked' : '' }} 
                           class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <span class="text-xs font-bold text-slate-700">Visible</span>
                </label>
            </div>

            {{-- Room Details Section Toggle --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-bed"></i>
                        </span>
                        <span>Room Details & Pricing Specifications</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Shows suite parameters, rates per night, occupancy capacity, and booking action</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                    <input type="hidden" name="sections[room_details][visible]" value="0">
                    <input type="checkbox" name="sections[room_details][visible]" value="1" {{ $page->visible('room_details') ? 'checked' : '' }} 
                           class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <span class="text-xs font-bold text-slate-700">Visible</span>
                </label>
            </div>

            {{-- More Rooms Section Toggle --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-door-open"></i>
                        </span>
                        <span>More Suites Recommendations</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Recommends complementary accommodations from your hotel room types catalog</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                    <input type="hidden" name="sections[more_rooms][visible]" value="0">
                    <input type="checkbox" name="sections[more_rooms][visible]" value="1" {{ $page->visible('more_rooms') ? 'checked' : '' }} 
                           class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                    <span class="text-xs font-bold text-slate-700">Visible</span>
                </label>
            </div>

            <!-- Bottom Sticky / Action Bar -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-200/80">
                <a href="{{ route('rooms.gallery') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Preview Gallery Page</span>
                </a>
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Gallery Settings</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Floating Action Button for Instant Save -->
<div class="fixed bottom-6 right-6 z-40">
    <button type="submit" form="rooms-gallery-page-form" 
            class="px-5 py-3 rounded-2xl bg-slate-900/95 hover:bg-slate-900 text-amber-400 hover:text-amber-300 font-bold text-xs tracking-wide shadow-xl backdrop-blur-sm border border-slate-800 flex items-center gap-2.5 transition-all hover:scale-105 active:scale-95">
        <i class="fas fa-save text-sm"></i>
        <span>Save Gallery Settings</span>
    </button>
</div>

@include('admin.partials.image-upload-script')
@include('admin.partials.admin-collapsible', ['pageKey' => 'rooms_gallery_page'])
@endsection
