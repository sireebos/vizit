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
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Visual Experience</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Explore Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Customize hotel highlights, video backdrop, curated suites, and experiential amenities</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('explore') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Live Explore Page</span>
                </a>
                <button type="submit" form="explore-page-form" 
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
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.explore-page.reset')])

        <form id="explore-page-form" action="{{ route('admin.explore-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $page])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $page])

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="explore-seo-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>SEO & Metadata</span>
                    </h2>
                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                        <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                    </span>
                </button>
                <div id="explore-seo-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Meta Page Title</label>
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
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="explore-hero-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-video"></i>
                        </span>
                        <span>Hero & Video Backdrop</span>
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
                <div id="explore-hero-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hero Title</label>
                        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content('hero_title', 'Explore')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[hero_image]', 'label' => 'Poster / Video Fallback Image', 'value' => $page->content('hero_image', url('/assets/img/7.jpg'))])
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Background Video URL (MP4)</label>
                        <input type="text" name="content[hero_video]" value="{{ old('content.hero_video', $page->content('hero_video', '')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" placeholder="Leave empty to use hotel default cinematic reel" />
                        <p class="text-[11px] text-slate-400 mt-1">Direct HTTPS URL to high-definition MP4 asset.</p>
                    </div>
                </div>
            </div>

            {{-- Intro Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="explore-intro-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-quote-left"></i>
                        </span>
                        <span>Introduction & Philosophy</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[intro][visible]" value="0">
                            <input type="checkbox" name="sections[intro][visible]" value="1" {{ $page->visible('intro') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Intro</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="explore-intro-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subtitle</label>
                            <input type="text" name="content[intro_subtitle]" value="{{ old('content.intro_subtitle', $page->content('intro_subtitle', 'elegant suites')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Headline</label>
                            <input type="text" name="content[intro_title]" value="{{ old('content.intro_title', $page->content('intro_title', 'Unpretentious luxury')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Narrative Body</label>
                        <textarea name="content[intro_text]" rows="3" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white leading-relaxed">{{ old('content.intro_text', $page->content('intro_text', '')) }}</textarea>
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[intro_image]', 'label' => 'Intro Showcase Image', 'value' => $page->content('intro_image', url('/assets/img/rooms/room1.jpg'))])
                </div>
            </div>

            {{-- Features Section (Gallery Images) --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="explore-features-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-th-large"></i>
                        </span>
                        <span>Features Photo Mosaic</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[features][visible]" value="0">
                            <input type="checkbox" name="sections[features][visible]" value="1" {{ $page->visible('features') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Mosaic</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="explore-features-section" class="section-content p-6 space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Feature 1 (Left Block)</h4>
                            @include('admin.partials.image-upload-field', ['name' => 'content[feature_1_image]', 'label' => 'Image', 'value' => $page->content('feature_1_image', '/assets/img/explore2.jpg')])
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Caption</label>
                                <input type="text" name="content[feature_1_caption]" value="{{ old('content.feature_1_caption', $page->content('feature_1_caption', 'night life')) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs bg-white" />
                            </div>
                        </div>

                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Feature 2 (Right Block)</h4>
                            @include('admin.partials.image-upload-field', ['name' => 'content[feature_2_image]', 'label' => 'Image', 'value' => $page->content('feature_2_image', '/assets/img/explore4.jpg')])
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Caption</label>
                                <input type="text" name="content[feature_2_caption]" value="{{ old('content.feature_2_caption', $page->content('feature_2_caption', 'night life')) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs bg-white" />
                            </div>
                        </div>

                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3 md:col-span-2">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Feature 3 (Cinematic Panorama)</h4>
                            @include('admin.partials.image-upload-field', ['name' => 'content[feature_3_image]', 'label' => 'Image', 'value' => $page->content('feature_3_image', '/assets/img/explore3.jpg')])
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Caption</label>
                                <input type="text" name="content[feature_3_caption]" value="{{ old('content.feature_3_caption', $page->content('feature_3_caption', 'city view')) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs bg-white" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rooms Showcase --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="explore-rooms-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-bed"></i>
                        </span>
                        <span>Accommodations Section</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[rooms][visible]" value="0">
                            <input type="checkbox" name="sections[rooms][visible]" value="1" {{ $page->visible('rooms') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Rooms</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="explore-rooms-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subtitle</label>
                            <input type="text" name="content[rooms_subtitle]" value="{{ old('content.rooms_subtitle', $page->content('rooms_subtitle', 'luxury')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Title</label>
                            <input type="text" name="content[rooms_title]" value="{{ old('content.rooms_title', $page->content('rooms_title', 'Our rooms')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                        </div>
                    </div>
                    
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 text-xs flex items-center justify-between">
                        <div>
                            <strong class="text-slate-800">Dynamic Suite Binding:</strong>
                            <span class="text-slate-500 ml-1">Pulls live rates, amenities & photography directly from Room Types.</span>
                        </div>
                        <a href="{{ route('admin.room-types.index') }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:text-slate-900 font-bold transition shadow-2xs">
                            Manage Suites →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Services Banner Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="explore-services-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-concierge-bell"></i>
                        </span>
                        <span>Services & Experiences Banner</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[services_banner][visible]" value="0">
                            <input type="checkbox" name="sections[services_banner][visible]" value="1" {{ $page->visible('services_banner') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Services</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="explore-services-section" class="section-content p-6 space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @for($i = 1; $i <= 4; $i++)
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Service Card {{ $i }}</h4>
                            @include('admin.partials.image-upload-field', ['name' => 'content[service_'.$i.'_image]', 'label' => 'Image', 'value' => $page->content('service_'.$i.'_image', '/assets/img/ser-'.$i.'.jpg')])
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Title</label>
                                    <input type="text" name="content[service_{{ $i }}_title]" value="{{ old('content.service_'.$i.'_title', $page->content('service_'.$i.'_title', $i == 1 ? 'spa salon' : ($i == 2 ? 'restaurant' : ($i == 3 ? 'pool' : 'activities')))) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs bg-white font-semibold" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">URL</label>
                                    <input type="text" name="content[service_{{ $i }}_url]" value="{{ old('content.service_'.$i.'_url', $page->content('service_'.$i.'_url', '')) }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs bg-white" placeholder="/services" />
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Bottom Solid Action Bar -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs flex items-center justify-between">
                <span class="text-xs text-slate-500 font-medium">Remember to save after editing any sections.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Explore Page</span>
                </button>
            </div>
        </form>

        <!-- Floating Quick-Save Pill -->
        <div class="fixed bottom-6 right-6 z-50">
            <button type="submit" form="explore-page-form" 
                    class="flex items-center gap-2.5 px-5 py-3 rounded-full bg-slate-950 text-amber-400 hover:bg-slate-900 border border-amber-500/40 text-xs font-black shadow-xl hover:shadow-2xl transition-all duration-200 hover:-translate-y-0.5">
                <i class="fas fa-save text-sm"></i>
                <span class="text-white">Save Changes</span>
            </button>
        </div>

    </div>
</div>

@include('admin.partials.image-upload-script')
@include('admin.partials.admin-collapsible', ['pageKey' => 'explore_page'])
@endsection
