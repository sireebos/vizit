@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ring-4 ring-amber-500/20"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Visual Media & Showcase</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Photo Gallery Management</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Curate high-resolution hotel photography, suite views, restaurant dining, and guest amenities</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('gallery') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Gallery</span>
                </a>
                <a href="{{ route('admin.gallery-images.create') }}" 
                   class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Upload New Photo</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Hero Section Settings Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                        <i class="fas fa-image"></i>
                    </span>
                    <span>Gallery Page Hero Banner</span>
                </h2>
                <button type="button" 
                        onclick="if(confirm('Reset gallery hero banner to default?')) { document.getElementById('reset-hero-form').submit(); }"
                        class="text-xs font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1">
                    <i class="fas fa-undo"></i>
                    <span>Reset Hero</span>
                </button>
            </div>
            
            <form action="{{ route('admin.gallery-images.page-settings') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        @include('admin.partials.image-upload-field', [
                            'name' => 'hero_image',
                            'label' => 'Hero Banner Image',
                            'value' => $pageSettings->hero_image ?? '/assets/img/gallery/3.jpg'
                        ])
                        <p class="text-[11px] text-slate-400 mt-2">Recommended resolution: 1920×1080px or higher for crisp desktop display.</p>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hero Title</label>
                            <input type="text" name="hero_title" 
                                   value="{{ old('hero_title', $pageSettings->hero_title ?? 'Photo Gallery') }}" 
                                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" 
                                   placeholder="Photo Gallery" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hero Subtitle</label>
                            <input type="text" name="hero_subtitle" 
                                   value="{{ old('hero_subtitle', $pageSettings->hero_subtitle ?? 'our moments') }}" 
                                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" 
                                   placeholder="our moments" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Gallery Section Heading</label>
                            <input type="text" name="content[gallery_title]" 
                                   value="{{ old('content.gallery_title', $pageSettings->content['gallery_title'] ?? 'Explore Our Beautiful Spaces') }}" 
                                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 bg-white" 
                                   placeholder="Explore Our Beautiful Spaces" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs flex items-center gap-2">
                        <i class="fas fa-save text-amber-400"></i>
                        <span>Save Hero Banner</span>
                    </button>
                </div>
            </form>
            
            <form id="reset-hero-form" action="{{ route('admin.gallery-images.page-settings.reset') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

        {{-- Gallery Images Table Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                        <i class="fas fa-images"></i>
                    </span>
                    <span>All Published Images ({{ $images->count() }})</span>
                </h2>
                <a href="{{ route('admin.gallery-images.create') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700">
                    + Quick Add
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50/60 font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Preview</th>
                            <th class="px-6 py-3.5">Caption & Category</th>
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-6 py-3.5">Visibility</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($images as $img)
                            @php
                                $imgUrl = $img->image_url;
                                if (!str_starts_with($imgUrl, 'http') && !str_starts_with($imgUrl, '/assets')) {
                                    $imgUrl = url('/storage/' . $imgUrl);
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-3.5">
                                    <img src="{{ $imgUrl }}" alt="" class="h-14 w-20 object-cover rounded-xl border border-slate-200 shadow-2xs">
                                </td>
                                <td class="px-6 py-3.5">
                                    <div class="font-bold text-slate-900 text-sm">{{ $img->caption ?: 'Untitled Image' }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $img->category ?? 'General Showcase' }}</div>
                                </td>
                                <td class="px-6 py-3.5 font-mono text-slate-600">
                                    {{ $img->sort_order }}
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg border {{ $img->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $img->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.gallery-images.edit', $img) }}" 
                                           class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-600 hover:text-amber-800 flex items-center justify-center transition-colors" title="Edit">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <form action="{{ route('admin.gallery-images.destroy', $img) }}" method="POST" class="inline" onsubmit="return confirm('Delete this image?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" 
                                                    class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-rose-100 text-slate-600 hover:text-rose-700 flex items-center justify-center transition-colors" title="Delete">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    No gallery images uploaded yet. Click "+ Upload New Photo" to begin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@include('admin.partials.image-upload-script')
@endsection
