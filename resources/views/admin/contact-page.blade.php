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
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Guest Communication</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Contact Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Customize hotel physical address, VIP phone channels, Google Maps embed, and inquiry recipient email</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('contact') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Contact Page</span>
                </a>
                <button type="submit" form="contact-page-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>

        @if(session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- Reset to Defaults -->
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.contact-page.reset')])

        <form id="contact-page-form" action="{{ route('admin.contact-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $contact])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $contact])

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="contact-seo-section">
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
                <div id="contact-seo-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Meta Page Title</label>
                        <input type="text" name="seo_title" value="{{ old('seo_title', $contact->seo_title) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-medium" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Meta Description</label>
                        <textarea name="seo_description" rows="2" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white leading-relaxed">{{ old('seo_description', $contact->seo_description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Hero Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="contact-hero-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-image"></i>
                        </span>
                        <span>Hero Header Banner</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[hero][visible]" value="0">
                            <input type="checkbox" name="sections[hero][visible]" value="1" {{ $contact->visible('hero') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Hero</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="contact-hero-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hero Title</label>
                        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $contact->content('hero_title', 'Get in Touch')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[hero_image]', 'label' => 'Hero Background Image', 'value' => $contact->content('hero_image', url('/assets/img/gallery/10.jpg'))])
                </div>
            </div>

            {{-- Contact Info Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="contact-info-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-map-marked-alt"></i>
                        </span>
                        <span>Hotel Location & Inquiries Channels</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[contact_info][visible]" value="0">
                            <input type="checkbox" name="sections[contact_info][visible]" value="1" {{ $contact->visible('contact_info') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Info</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="contact-info-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Street Address</label>
                            <input type="text" name="content[info_address]" value="{{ old('content.info_address', $contact->content('info_address', 'Benin City, Edo State, Nigeria')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">City / State</label>
                            <input type="text" name="content[info_city]" value="{{ old('content.info_city', $contact->content('info_city', 'Benin City')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">VIP Concierge Phone</label>
                            <input type="text" name="content[info_phone]" value="{{ old('content.info_phone', $contact->content('info_phone', '+234 816 325 9205')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white font-bold" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Inquiry Email</label>
                            <input type="text" name="content[info_email]" value="{{ old('content.info_email', $contact->content('info_email', 'info@vizithotel.com')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Check-In Standard Time</label>
                            <input type="text" name="content[info_checkin]" value="{{ old('content.info_checkin', $contact->content('info_checkin', '14:00 pm')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Check-Out Standard Time</label>
                            <input type="text" name="content[info_checkout]" value="{{ old('content.info_checkout', $contact->content('info_checkout', '11:00 am')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Google Map Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="contact-map-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-map-pin"></i>
                        </span>
                        <span>Interactive Google Maps Embed</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[map][visible]" value="0">
                            <input type="checkbox" name="sections[map][visible]" value="1" {{ $contact->visible('map') ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span class="text-slate-700">Display Map</span>
                        </label>
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                            <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
                        </span>
                    </div>
                </button>
                <div id="contact-map-section" class="section-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Google Maps Embed URL</label>
                        <input type="text" name="content[map_embed_url]" value="{{ old('content.map_embed_url', $contact->content('map_embed_url', '')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" placeholder="https://www.google.com/maps/embed?pb=..." />
                        <p class="text-[11px] text-slate-400 mt-1">Obtain from Google Maps &gt; Share &gt; Embed a map &gt; copy src attribute.</p>
                    </div>
                    <div class="w-48">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Map Height (px)</label>
                        <input type="number" name="content[map_height]" value="{{ old('content.map_height', $contact->content('map_height', '450')) }}" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" />
                    </div>
                </div>
            </div>

            <!-- Bottom Solid Action Bar -->
            <div class="p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs flex items-center justify-between">
                <span class="text-xs text-slate-500 font-medium">Changes take effect immediately on public /contact.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Contact Page</span>
                </button>
            </div>
        </form>

        <!-- Floating Quick-Save Pill -->
        <div class="fixed bottom-6 right-6 z-50">
            <button type="submit" form="contact-page-form" 
                    class="flex items-center gap-2.5 px-5 py-3 rounded-full bg-slate-950 text-amber-400 hover:bg-slate-900 border border-amber-500/40 text-xs font-black shadow-xl hover:shadow-2xl transition-all duration-200 hover:-translate-y-0.5">
                <i class="fas fa-save text-sm"></i>
                <span class="text-white">Save Changes</span>
            </button>
        </div>

    </div>
</div>

@include('admin.partials.image-upload-script')
@include('admin.partials.admin-collapsible', ['pageKey' => 'contact_page'])
@endsection
