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
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Services Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage services presentation, amenities catalog, feature boxes, and hotel offerings</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('services') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Page</span>
                </a>
                <button type="submit" form="services-page-form" 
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
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.services-page.reset')])

        <form id="services-page-form" action="{{ route('admin.services-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $page])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $page])

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="services-seo-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>SEO & Page Metadata</span>
                    </h2>
                    <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                </button>
                <div id="services-seo-section" class="collapsible-content p-6 space-y-4">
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
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="services-hero-section">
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
                <div id="services-hero-section" class="collapsible-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hero Title</label>
                        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content('hero_title', 'Services')) }}" 
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[hero_image]', 'label' => 'Hero Background Image', 'value' => $page->content('hero_image', url('/assets/img/3.jpg'))])
                </div>
            </div>

            {{-- Video Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="services-video-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-play"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Video Presentation Section</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[video][visible]" value="0">
                        <input type="checkbox" name="sections[video][visible]" value="1" {{ $page->visible('video') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="services-video-section" class="collapsible-content p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tagline</label>
                            <input type="text" name="content[video_tagline]" value="{{ old('content.video_tagline', $page->content('video_tagline', 'A new dimension of luxury.')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Video Label</label>
                            <input type="text" name="content[video_label]" value="{{ old('content.video_label', $page->content('video_label', 'our presentation, 0:48 min')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Video URL (Vimeo / YouTube embed URL)</label>
                            <input type="text" name="content[video_url]" value="{{ old('content.video_url', $page->content('video_url', 'https://vimeo.com/54851233')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Services Grid Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="services-boxes-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-th-large"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Services Grid Boxes</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[services_boxes][visible]" value="0">
                        <input type="checkbox" name="sections[services_boxes][visible]" value="1" {{ $page->visible('services_boxes') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="services-boxes-section" class="collapsible-content p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Section Subtitle</label>
                            <input type="text" name="content[services_subtitle]" value="{{ old('content.services_subtitle', $page->content('services_subtitle', 'elegant suites')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Section Title</label>
                            <input type="text" name="content[services_title]" value="{{ old('content.services_title', $page->content('services_title', 'Unpretentious luxury')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                    </div>

                    {{-- Dynamic Service Boxes --}}
                    @php $boxesCount = (int) $page->content('boxes_count', 6); @endphp
                    <input type="hidden" name="content[boxes_count]" id="boxes-count" value="{{ $boxesCount }}">

                    <div id="boxes-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @for($i = 1; $i <= $boxesCount; $i++)
                        <div class="box-item bg-slate-50/70 border border-slate-200 rounded-2xl p-4 transition-all hover:bg-white hover:shadow-xs" data-index="{{ $i }}">
                            <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-200/80">
                                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>Box <span class="box-number">{{ $i }}</span></span>
                                </h4>
                                <button type="button" class="remove-box-btn w-7 h-7 rounded-lg text-rose-500 hover:text-white hover:bg-rose-600 flex items-center justify-center transition" title="Remove Box">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Title</label>
                                    <input type="text" name="content[box{{ $i }}_title]" value="{{ old('content.box'.$i.'_title', $page->content('box'.$i.'_title', '')) }}" 
                                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-title" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Description</label>
                                    <textarea name="content[box{{ $i }}_description]" rows="2" 
                                              class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-description">{{ old('content.box'.$i.'_description', $page->content('box'.$i.'_description', '')) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Button Text</label>
                                    <input type="text" name="content[box{{ $i }}_button]" value="{{ old('content.box'.$i.'_button', $page->content('box'.$i.'_button', 'read more')) }}" 
                                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-button" />
                                </div>
                                @include('admin.partials.image-upload-field', ['name' => 'content[box'.$i.'_icon]', 'label' => 'Icon (SVG/Image)', 'value' => $page->content('box'.$i.'_icon', '')])
                            </div>
                        </div>
                        @endfor
                    </div>

                    <button type="button" id="add-box-btn" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus text-amber-400"></i>
                        <span>Add New Service Box</span>
                    </button>

                    {{-- Box Template --}}
                    <template id="box-template">
                        <div class="box-item bg-slate-50/70 border border-slate-200 rounded-2xl p-4 transition-all hover:bg-white hover:shadow-xs" data-index="__INDEX__">
                            <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-200/80">
                                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>Box <span class="box-number">__INDEX__</span></span>
                                </h4>
                                <button type="button" class="remove-box-btn w-7 h-7 rounded-lg text-rose-500 hover:text-white hover:bg-rose-600 flex items-center justify-center transition" title="Remove Box">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Title</label>
                                    <input type="text" name="content[box__INDEX___title]" value="" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-title" placeholder="Box title" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Description</label>
                                    <textarea name="content[box__INDEX___description]" rows="2" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-description" placeholder="Box description"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Button Text</label>
                                    <input type="text" name="content[box__INDEX___button]" value="read more" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-button" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Icon URL / SVG</label>
                                    <input type="text" name="content[box__INDEX___icon]" value="" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 box-icon" placeholder="/assets/img/icons/1.svg" />
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Amenities Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="services-amenities-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-concierge-bell"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Amenities Showcase</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[amenities][visible]" value="0">
                        <input type="checkbox" name="sections[amenities][visible]" value="1" {{ $page->visible('amenities') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>

                <div id="services-amenities-section" class="collapsible-content p-6">
                    @php
                      $amenityDefaults = [
                        ['icon' => '/assets/img/icons/1.svg', 'label' => 'no smoking'],
                        ['icon' => '/assets/img/icons/2.svg', 'label' => 'big beds'],
                        ['icon' => '/assets/img/icons/3.svg', 'label' => 'yacht riding'],
                        ['icon' => '/assets/img/icons/4.svg', 'label' => 'free drinks'],
                        ['icon' => '/assets/img/icons/5.svg', 'label' => 'swimming pool'],
                        ['icon' => '/assets/img/icons/6.svg', 'label' => 'room breakfast'],
                      ];
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                        @for($i = 1; $i <= 6; $i++)
                        <div class="bg-slate-50/70 border border-slate-200 rounded-2xl p-3.5 text-center transition-all hover:bg-white hover:shadow-xs">
                            <h4 class="font-bold text-slate-800 mb-2 text-xs uppercase tracking-wider">Amenity {{ $i }}</h4>
                            <div class="space-y-2 text-left">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Label</label>
                                    <input type="text" name="content[amenity{{ $i }}_label]" value="{{ old('content.amenity'.$i.'_label', $page->content('amenity'.$i.'_label', $amenityDefaults[$i-1]['label'])) }}" 
                                           class="w-full rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                                </div>
                                @include('admin.partials.image-upload-field', ['name' => 'content[amenity'.$i.'_icon]', 'label' => 'Icon', 'value' => $page->content('amenity'.$i.'_icon', $amenityDefaults[$i-1]['icon'])])
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Offers Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="services-offers-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-tags"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Featured Offers & Experiences</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[offers][visible]" value="0">
                        <input type="checkbox" name="sections[offers][visible]" value="1" {{ $page->visible('offers') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="services-offers-section" class="collapsible-content p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Subtitle</label>
                            <input type="text" name="content[offers_subtitle]" value="{{ old('content.offers_subtitle', $page->content('offers_subtitle', 'Excellent services')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Title</label>
                            <input type="text" name="content[offers_title]" value="{{ old('content.offers_title', $page->content('offers_title', 'what we offer')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                    </div>

                    {{-- Dynamic Service Offers --}}
                    @php $offersCount = (int) $page->content('offers_count', 4); @endphp
                    <input type="hidden" name="content[offers_count]" id="offers-count" value="{{ $offersCount }}">

                    <div id="offers-container" class="space-y-4">
                        @for($i = 1; $i <= $offersCount; $i++)
                        <div class="offer-item bg-slate-50/70 border border-slate-200 rounded-2xl p-5 transition-all hover:bg-white hover:shadow-xs" data-index="{{ $i }}">
                            <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200/80">
                                <h3 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>Service Offer <span class="offer-number">{{ $i }}</span></span>
                                </h3>
                                <button type="button" class="remove-offer-btn w-7 h-7 rounded-lg text-rose-500 hover:text-white hover:bg-rose-600 flex items-center justify-center transition" title="Remove Service">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Title</label>
                                    <input type="text" name="content[service{{ $i }}_title]" value="{{ old('content.service'.$i.'_title', $page->content('service'.$i.'_title', '')) }}" 
                                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-title" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Button Text</label>
                                    <input type="text" name="content[service{{ $i }}_button]" value="{{ old('content.service'.$i.'_button', $page->content('service'.$i.'_button', 'explore')) }}" 
                                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-button" />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Description</label>
                                    <textarea name="content[service{{ $i }}_description]" rows="2" 
                                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-description">{{ old('content.service'.$i.'_description', $page->content('service'.$i.'_description', '')) }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    @include('admin.partials.image-upload-field', ['name' => 'content[service'.$i.'_image]', 'label' => 'Service Photography', 'value' => $page->content('service'.$i.'_image', '')])
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <button type="button" id="add-offer-btn" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus text-amber-400"></i>
                        <span>Add New Service Offer</span>
                    </button>

                    {{-- Offer Template --}}
                    <template id="offer-template">
                        <div class="offer-item bg-slate-50/70 border border-slate-200 rounded-2xl p-5 transition-all hover:bg-white hover:shadow-xs" data-index="__INDEX__">
                            <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200/80">
                                <h3 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>Service Offer <span class="offer-number">__INDEX__</span></span>
                                </h3>
                                <button type="button" class="remove-offer-btn w-7 h-7 rounded-lg text-rose-500 hover:text-white hover:bg-rose-600 flex items-center justify-center transition" title="Remove Service">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Title</label>
                                    <input type="text" name="content[service__INDEX___title]" value="" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-title" placeholder="Service title" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Button Text</label>
                                    <input type="text" name="content[service__INDEX___button]" value="explore" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-button" />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Description</label>
                                    <textarea name="content[service__INDEX___description]" rows="2" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-description" placeholder="Service description"></textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Image URL</label>
                                    <input type="text" name="content[service__INDEX___image]" value="" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 offer-image" placeholder="/assets/img/services/1.jpg" />
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Bottom Sticky / Action Bar -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-200/80">
                <a href="{{ route('services') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Preview Services Page</span>
                </a>
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Services Settings</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Floating Action Button for Instant Save -->
<div class="fixed bottom-6 right-6 z-40">
    <button type="submit" form="services-page-form" 
            class="px-5 py-3 rounded-2xl bg-slate-900/95 hover:bg-slate-900 text-amber-400 hover:text-amber-300 font-bold text-xs tracking-wide shadow-xl backdrop-blur-sm border border-slate-800 flex items-center gap-2.5 transition-all hover:scale-105 active:scale-95">
        <i class="fas fa-save text-sm"></i>
        <span>Save Services Settings</span>
    </button>
</div>

@include('admin.partials.image-upload-script')
@include('admin.partials.admin-collapsible', ['pageKey' => 'services_page'])

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Boxes dynamic functionality
    const boxesContainer = document.getElementById('boxes-container');
    const addBoxBtn = document.getElementById('add-box-btn');
    const boxTemplate = document.getElementById('box-template');
    const boxesCountInput = document.getElementById('boxes-count');

    function updateBoxNumbers() {
        const items = boxesContainer.querySelectorAll('.box-item');
        items.forEach((item, idx) => {
            const newIndex = idx + 1;
            item.dataset.index = newIndex;
            item.querySelector('.box-number').textContent = newIndex;
            item.querySelector('.box-title').name = `content[box${newIndex}_title]`;
            item.querySelector('.box-description').name = `content[box${newIndex}_description]`;
            item.querySelector('.box-button').name = `content[box${newIndex}_button]`;
            const iconField = item.querySelector('[name*="_icon"]');
            if (iconField) iconField.name = `content[box${newIndex}_icon]`;
        });
        boxesCountInput.value = items.length;
    }

    function addBoxRemoveListener(btn) {
        btn.addEventListener('click', function() {
            const items = boxesContainer.querySelectorAll('.box-item');
            if (items.length <= 1) {
                alert('You must have at least one box.');
                return;
            }
            btn.closest('.box-item').remove();
            updateBoxNumbers();
        });
    }

    boxesContainer.querySelectorAll('.remove-box-btn').forEach(addBoxRemoveListener);

    if (addBoxBtn) {
        addBoxBtn.addEventListener('click', function() {
            const currentCount = boxesContainer.querySelectorAll('.box-item').length;
            const newIndex = currentCount + 1;
            const html = boxTemplate.innerHTML.replace(/__INDEX__/g, newIndex);
            boxesContainer.insertAdjacentHTML('beforeend', html);
            const newItem = boxesContainer.querySelector('.box-item:last-child');
            addBoxRemoveListener(newItem.querySelector('.remove-box-btn'));
            boxesCountInput.value = newIndex;
        });
    }

    // Offers dynamic functionality
    const offersContainer = document.getElementById('offers-container');
    const addOfferBtn = document.getElementById('add-offer-btn');
    const offerTemplate = document.getElementById('offer-template');
    const offersCountInput = document.getElementById('offers-count');

    function updateOfferNumbers() {
        const items = offersContainer.querySelectorAll('.offer-item');
        items.forEach((item, idx) => {
            const newIndex = idx + 1;
            item.dataset.index = newIndex;
            item.querySelector('.offer-number').textContent = newIndex;
            item.querySelector('.offer-title').name = `content[service${newIndex}_title]`;
            item.querySelector('.offer-button').name = `content[service${newIndex}_button]`;
            item.querySelector('.offer-description').name = `content[service${newIndex}_description]`;
            const imgField = item.querySelector('[name*="_image"]');
            if (imgField) imgField.name = `content[service${newIndex}_image]`;
        });
        offersCountInput.value = items.length;
    }

    function addOfferRemoveListener(btn) {
        btn.addEventListener('click', function() {
            const items = offersContainer.querySelectorAll('.offer-item');
            if (items.length <= 1) {
                alert('You must have at least one service.');
                return;
            }
            btn.closest('.offer-item').remove();
            updateOfferNumbers();
        });
    }

    offersContainer.querySelectorAll('.remove-offer-btn').forEach(addOfferRemoveListener);

    if (addOfferBtn) {
        addOfferBtn.addEventListener('click', function() {
            const currentCount = offersContainer.querySelectorAll('.offer-item').length;
            const newIndex = currentCount + 1;
            const html = offerTemplate.innerHTML.replace(/__INDEX__/g, newIndex);
            offersContainer.insertAdjacentHTML('beforeend', html);
            const newItem = offersContainer.querySelector('.offer-item:last-child');
            addOfferRemoveListener(newItem.querySelector('.remove-offer-btn'));
            offersCountInput.value = newIndex;
        });
    }
});
</script>
@endsection
