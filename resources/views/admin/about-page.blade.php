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
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Page Content & Story</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">About Us Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Customize hotel story, heritage history, video presentation, quote endorsements, and service highlights</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('about') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Page</span>
                </a>
                <button type="submit" form="about-page-form" 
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
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.about-page.reset')])

        <form id="about-page-form" method="POST" action="{{ route('admin.about-page.update') }}" class="space-y-6" enctype="multipart/form-data">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $about])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $about])

            <!-- SEO -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="seo-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>SEO & Page Metadata</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[page_title][visible]" value="0">
                            <input type="checkbox" name="sections[page_title][visible]" value="1" {{ ($about->sections['page_title']['visible'] ?? true) ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-slate-700">Visible</span>
                        </label>
                        <i class="fas fa-chevron-down text-slate-400 text-xs toggle-icon transition-transform duration-200"></i>
                    </div>
                </button>
                <div id="seo-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Meta Title</label>
                            <input type="text" name="seo_title" value="{{ old('seo_title', $about->seo_title) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Meta Description</label>
                            <textarea name="seo_description" rows="2" 
                                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('seo_description', $about->seo_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            @php $sectionsData = $about->sections ?? []; @endphp

            <!-- HERO SECTION -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="hero-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-image"></i>
                        </span>
                        <span>Hero Section</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[hero][visible]" value="0">
                            <input type="checkbox" name="sections[hero][visible]" value="1" {{ ($sectionsData['hero']['visible'] ?? true) ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-slate-700">Visible</span>
                        </label>
                        <i class="fas fa-chevron-down text-slate-400 text-xs toggle-icon transition-transform duration-200"></i>
                    </div>
                </button>
                <div id="hero-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hero Title</label>
                            <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $about->content('hero_title', 'About Us')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Background Video (MP4)</label>
                            <input type="text" name="content[hero_video]" value="{{ old('content.hero_video', $about->content('hero_video', 'video/video-about.mp4')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hero Background Photography</label>
                            @if($about->content('hero_background'))
                                <div class="mb-3">
                                    <img src="{{ \App\Helpers\ImageHelper::url($about->content('hero_background')) }}" alt="Current background" class="h-32 object-cover rounded-xl border border-slate-200 shadow-2xs">
                                </div>
                            @endif
                            <input type="file" name="images[hero_background]" accept="image/*" 
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200" />
                            <p class="text-[11px] text-slate-500 mt-1">Recommended dimension: 1920x1080px. Leave empty to preserve current image.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VIDEO PRESENTATION SECTION -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="video-presentation-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-video"></i>
                        </span>
                        <span>Video Presentation Section</span>
                    </h2>
                    <div class="flex items-center gap-4">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs" onclick="event.stopPropagation();">
                            <input type="hidden" name="sections[video_presentation][visible]" value="0">
                            <input type="checkbox" name="sections[video_presentation][visible]" value="1" {{ ($sectionsData['video_presentation']['visible'] ?? true) ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-slate-700">Visible</span>
                        </label>
                        <i class="fas fa-chevron-down text-slate-400 text-xs toggle-icon transition-transform duration-200"></i>
                    </div>
                </button>
                <div id="video-presentation-section" class="section-content p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Subtitle</label>
                            <input type="text" name="content[video_subtitle]" value="{{ old('content.video_subtitle', $about->content('video_subtitle', 'A new dimension of luxury.')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Duration Badge</label>
                            <input type="text" name="content[video_duration]" value="{{ old('content.video_duration', $about->content('video_duration', 'our presentation, 0:48 min')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Video URL (Vimeo / YouTube Embed)</label>
                            <input type="text" name="content[video_link]" value="{{ old('content.video_link', $about->content('video_link', 'https://vimeo.com/54851233')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- ABOUT SERVICES SECTION -->
            @include('admin.partials.about-services', ['about' => $about, 'sectionsData' => $sectionsData])

            <!-- HISTORY SECTION -->
            @include('admin.partials.about-history', ['about' => $about, 'sectionsData' => $sectionsData])

            <!-- FEATURES PAIR SECTION -->
            @include('admin.partials.about-features-pair', ['about' => $about, 'sectionsData' => $sectionsData])

            <!-- QUOTES SECTION -->
            @include('admin.partials.about-quotes', ['about' => $about, 'sectionsData' => $sectionsData])

            <!-- SERVICES GRID SECTION -->
            @include('admin.partials.about-services-grid', ['about' => $about, 'sectionsData' => $sectionsData])

            <!-- Bottom Sticky / Action Bar -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-200/80">
                <a href="{{ route('about') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Preview About Page</span>
                </a>
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save About Settings</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Floating Action Button for Instant Save -->
<div class="fixed bottom-6 right-6 z-40">
    <button type="submit" form="about-page-form" 
            class="px-5 py-3 rounded-2xl bg-slate-900/95 hover:bg-slate-900 text-amber-400 hover:text-amber-300 font-bold text-xs tracking-wide shadow-xl backdrop-blur-sm border border-slate-800 flex items-center gap-2.5 transition-all hover:scale-105 active:scale-95">
        <i class="fas fa-save text-sm"></i>
        <span>Save About Settings</span>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.image-file-input').forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const targetId = e.target.dataset.target;
            const hiddenInput = document.getElementById(targetId);
            const nameSpan = document.getElementById(targetId + '_name');
            const previewImg = document.getElementById(targetId + '_preview');
            const placeholder = document.getElementById(targetId + '_placeholder');

            if (nameSpan) nameSpan.textContent = 'Uploading...';

            const formData = new FormData();
            formData.append('image', file);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route("admin.upload-image") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                }
                throw new Error(`Server error (${response.status}). Please try again or check file size (max 5MB).`);
            })
            .then(data => {
                if (data.success) {
                    if (hiddenInput) hiddenInput.value = data.url;
                    if (nameSpan) nameSpan.textContent = data.filename;
                    if (previewImg) {
                        previewImg.src = data.url;
                        previewImg.style.display = 'block';
                    }
                    if (placeholder) placeholder.style.display = 'none';
                } else {
                    if (nameSpan) nameSpan.textContent = 'Upload failed';
                    alert('Upload failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                if (nameSpan) nameSpan.textContent = 'Upload failed';
                alert('Upload error: ' + error.message);
            });
        });
    });
});
</script>

@include('admin.partials.collapsible-scripts', ['pageKey' => 'about_page'])
@endsection
