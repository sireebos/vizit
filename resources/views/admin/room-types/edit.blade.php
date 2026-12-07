@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.room-types.index') }}" 
                   class="w-10 h-10 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center transition-colors shadow-2xs">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Edit Inventory</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $roomType->name }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.room-types.index') }}" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-all shadow-2xs">
                    Cancel
                </a>
                <button type="submit" form="room-type-edit-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Suite Changes</span>
                </button>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden p-6 sm:p-8">
            <form id="room-type-edit-form" action="{{ route('admin.room-types.update', $roomType) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <meta name="csrf-token" content="{{ csrf_token() }}">

                <!-- Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Room Type Name *</label>
                        <input type="text" name="name" id="name" required
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold"
                               value="{{ old('name', $roomType->name) }}">
                    </div>
                    <div>
                        <label for="subtitle" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Subtitle / Badge</label>
                        <input type="text" name="subtitle" id="subtitle"
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm"
                               value="{{ old('subtitle', $roomType->subtitle) }}"
                               placeholder="e.g., Flagship Penthouse, Executive Suite">
                    </div>
                </div>

                <!-- Price & Rating -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="base_price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Base Price per Night (₦) *</label>
                        <input type="number" name="base_price" id="base_price" step="1" min="0" required
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-bold"
                               value="{{ old('base_price', $roomType->base_price) }}">
                    </div>
                    <div>
                        <label for="stars" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Star Rating</label>
                        <select name="stars" id="stars" class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold">
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('stars', $roomType->stars ?? 5) == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Suite Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full p-3.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm leading-relaxed"
                              placeholder="Describe the luxury experience, bed type, view, and unique comfort elements...">{{ old('description', $roomType->description) }}</textarea>
                </div>

                <!-- Occupancy & Dimensions -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-slate-100">
                    <div>
                        <label for="max_occupancy" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Total Guests *</label>
                        <select name="max_occupancy" id="max_occupancy" required class="w-full p-2.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold">
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('max_occupancy', $roomType->max_occupancy) == $i ? 'selected' : '' }}>{{ $i }} Guest{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="max_adults" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Max Adults *</label>
                        <input type="number" name="max_adults" id="max_adults" min="1" required
                               class="w-full p-2.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm"
                               value="{{ old('max_adults', $roomType->max_adults) }}">
                    </div>
                    <div>
                        <label for="max_children" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Max Children *</label>
                        <input type="number" name="max_children" id="max_children" min="0" required
                               class="w-full p-2.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm"
                               value="{{ old('max_children', $roomType->max_children) }}">
                    </div>
                    <div>
                        <label for="size_sqft" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Size (sq ft)</label>
                        <input type="number" name="size_sqft" id="size_sqft" step="0.01" min="0"
                               class="w-full p-2.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm"
                               value="{{ old('size_sqft', $roomType->size_sqft) }}">
                    </div>
                </div>

                <!-- Amenities -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Suite Amenities</label>
                    <div id="amenities-container" class="space-y-2">
                        @forelse($roomType->amenities ?? [] as $amenity)
                            <div class="flex items-center space-x-2">
                                <input type="text" name="amenities[]" class="flex-1 p-2.5 border border-slate-300 rounded-xl text-sm" value="{{ $amenity }}">
                                <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        @empty
                            <div class="flex items-center space-x-2">
                                <input type="text" name="amenities[]" class="flex-1 p-2.5 border border-slate-300 rounded-xl text-sm" placeholder="e.g., Free High-Speed WiFi">
                                <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" onclick="addAmenity()" class="mt-3 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold flex items-center gap-1.5 transition-colors">
                        <i class="fas fa-plus text-amber-600"></i>
                        <span>Add Another Amenity</span>
                    </button>
                </div>

                <!-- Images -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Suite Photography</label>
                    <div id="images-container" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($roomType->images ?? [] as $image)
                            <div class="relative group rounded-xl overflow-hidden border border-slate-200 shadow-2xs">
                                <input type="hidden" name="images[]" value="{{ $image }}">
                                <img src="{{ str_starts_with($image, 'http') ? $image : url('/storage/' . $image) }}" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                                <button type="button" onclick="this.parentElement.remove()"
                                        class="absolute top-2 right-2 bg-rose-600 hover:bg-rose-700 text-white w-7 h-7 rounded-full flex items-center justify-center shadow-md transition-opacity">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <input type="file" id="image-upload" accept="image/*" class="hidden" multiple>
                    <div class="flex items-center gap-3 mt-4">
                        <button type="button" onclick="document.getElementById('image-upload').click()" 
                                class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors">
                            <i class="fas fa-cloud-upload-alt text-amber-400"></i>
                            <span>Upload Photos</span>
                        </button>
                        <span class="text-xs text-slate-400">PNG, JPG, WebP up to 5MB each. Multiple files supported.</span>
                    </div>
                </div>

                <!-- Visibility & Ordering -->
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $roomType->is_active) ? 'checked' : '' }} class="mr-2.5 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                        <span class="text-slate-800">Suite Active & Visible to Guests</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <label for="sort_order" class="text-xs font-bold text-slate-700 uppercase tracking-wider">Display Order:</label>
                        <input type="number" name="sort_order" id="sort_order" min="0" class="w-20 p-2 border border-slate-300 rounded-xl text-xs font-bold text-center" value="{{ old('sort_order', $roomType->sort_order) }}">
                    </div>
                </div>

                <!-- Footer Save Bar -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('admin.room-types.index') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all flex items-center gap-2">
                        <i class="fas fa-check"></i>
                        <span>Update Room Type</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    function addAmenity() {
        const container = document.getElementById('amenities-container');
        const div = document.createElement('div');
        div.className = 'flex items-center space-x-2';
        div.innerHTML = `<input type="text" name="amenities[]" class="flex-1 p-2.5 border border-slate-300 rounded-xl text-sm" placeholder="e.g., Egyptian Cotton Linens">
            <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors"><i class="fas fa-trash text-xs"></i></button>`;
        container.appendChild(div);
    }

    // Image upload handling
    document.getElementById('image-upload').addEventListener('change', function(e) {
        const files = e.target.files;
        if (!files.length) return;

        Array.from(files).forEach(file => {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            fetch('/admin/upload-image', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    addImagePreview(data.path, data.url);
                } else {
                    alert('Upload failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Upload failed. Please try again.');
            });
        });

        e.target.value = '';
    });

    function addImagePreview(path, url) {
        const container = document.getElementById('images-container');
        const div = document.createElement('div');
        div.className = 'relative group rounded-xl overflow-hidden border border-slate-200 shadow-2xs';
        div.innerHTML = `
            <input type="hidden" name="images[]" value="${path}">
            <img src="${url}" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
            <button type="button" onclick="this.parentElement.remove()"
                    class="absolute top-2 right-2 bg-rose-600 hover:bg-rose-700 text-white w-7 h-7 rounded-full flex items-center justify-center shadow-md transition-opacity">
                <i class="fas fa-times text-xs"></i>
            </button>
        `;
        container.appendChild(div);
    }
</script>
@endsection
