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
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Rooms Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Customize public accommodations banner, hero photography, booking strip, and room detail CTA</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('rooms') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Rooms</span>
                </a>
                <button type="submit" form="rooms-page-form" 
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
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.rooms-page.reset')])

        <form id="rooms-page-form" action="{{ route('admin.rooms-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $page])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $page])

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="rooms-seo-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>SEO & Page Metadata</span>
                    </h2>
                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                        <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                    </span>
                </button>
                <div id="rooms-seo-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Page Meta Title</label>
                        <input type="text" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-medium" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Meta Description</label>
                        <textarea name="seo_description" rows="2" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white leading-relaxed">{{ old('seo_description', $page->seo_description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Hero Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="rooms-hero-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-image"></i>
                        </span>
                        <span>Hero Header Banner</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[hero][visible]" value="0">
                            <input type="checkbox" name="sections[hero][visible]" value="1" {{ $page->visible('hero') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Hero</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="rooms-hero-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hero Title</label>
                        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content('hero_title', 'Our Rooms')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[hero_image]', 'label' => 'Hero Background Image', 'value' => $page->content('hero_image', url('/assets/img/6.jpg'))])
                </div>
            </div>

            {{-- Rooms List Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="rooms-list-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-bed"></i>
                        </span>
                        <span>Suites Showcase Header</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[rooms_list][visible]" value="0">
                            <input type="checkbox" name="sections[rooms_list][visible]" value="1" {{ $page->visible('rooms_list') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Grid</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="rooms-list-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subtitle</label>
                            <input type="text" name="content[rooms_subtitle]" value="{{ old('content.rooms_subtitle', $page->content('rooms_subtitle', 'elegant suites')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Section Title</label>
                            <input type="text" name="content[rooms_title]" value="{{ old('content.rooms_title', $page->content('rooms_title', 'Our rooms')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Room Detail Page Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="rooms-detail-settings-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-door-open"></i>
                        </span>
                        <span>Single Room Detail CTA Button</span>
                    </h2>
                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                        <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                    </span>
                </button>
                <div id="rooms-detail-settings-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Book Button Text</label>
                            <input type="text" name="content[book_button_text]" value="{{ old('content.book_button_text', $page->content('book_button_text', 'book now')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-semibold" placeholder="book now" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Custom Booking URL (Optional)</label>
                            <input type="text" name="content[book_button_url]" value="{{ old('content.book_button_url', $page->content('book_button_url', '')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" placeholder="Leave empty for direct site reservation search" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Solid Action Bar -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs flex items-center justify-between">
                <span class="text-xs text-slate-500 font-medium">Changes take effect immediately on public /rooms page.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Rooms Page</span>
                </button>
            </div>
        </form>

        <!-- Floating Quick-Save Pill -->
        <div class="fixed bottom-6 right-6 z-50">
            <button type="submit" form="rooms-page-form" 
                    class="flex items-center gap-2.5 px-5 py-3 rounded-full bg-slate-950 text-amber-400 hover:bg-slate-900 border border-amber-500/40 text-xs font-black shadow-xl hover:shadow-2xl transition-all duration-200 hover:-translate-y-0.5">
                <i class="fas fa-save text-sm"></i>
                <span class="text-white">Save Changes</span>
            </button>
        </div>

    </div>
</div>

@include('admin.partials.image-upload-script')
@include('admin.partials.admin-collapsible', ['pageKey' => 'rooms_page'])
@endsection
