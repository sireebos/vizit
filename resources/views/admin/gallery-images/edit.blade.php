@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-3xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.gallery-images.index') }}" 
                   class="w-10 h-10 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center transition-colors shadow-2xs">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Visual Media</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Edit Gallery Photo</h1>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.gallery-images.index') }}" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-all shadow-2xs">
                    Cancel
                </a>
                <button type="submit" form="gallery-image-edit-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 sm:p-8">
            <form id="gallery-image-edit-form" action="{{ route('admin.gallery-images.update', $image) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                @include('admin.partials.image-upload-field', ['name' => 'image_url', 'label' => 'Photo Upload', 'value' => $image->image_url, 'required' => true])

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Caption (Optional)</label>
                    <input type="text" name="caption" value="{{ old('caption', $image->caption) }}" class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm" placeholder="Describe this photo">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 items-center">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Display Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $image->sort_order) }}" class="w-full p-2.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm text-center">
                    </div>
                    <div class="pt-6">
                        <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="mr-2.5 rounded border-slate-300 text-amber-500 focus:ring-amber-400" {{ $image->is_active ? 'checked' : '' }}>
                            <span class="text-slate-800">Active (visible on gallery page)</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('admin.gallery-images.index') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all flex items-center gap-2">
                        <i class="fas fa-check"></i>
                        <span>Update Photo</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@include('admin.partials.image-upload-script')
@endsection
