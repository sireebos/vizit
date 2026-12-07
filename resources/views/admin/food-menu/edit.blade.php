@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.food-menu.index') }}" 
                   class="w-10 h-10 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center transition-colors shadow-2xs">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Culinary Item</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $menuItem->name }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.food-menu.index') }}" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-all shadow-2xs">
                    Cancel
                </a>
                <button type="submit" form="food-menu-edit-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Dish Changes</span>
                </button>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden p-6 sm:p-8">
            <form id="food-menu-edit-form" action="{{ route('admin.food-menu.update', $menuItem) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <meta name="csrf-token" content="{{ csrf_token() }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Item Name *</label>
                        <input type="text" name="name" id="name" required class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold" value="{{ old('name', $menuItem->name) }}">
                    </div>
                    <div>
                        <label for="category" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Dining Category *</label>
                        <select name="category" id="category" required class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold">
                            @foreach($categories as $key => $name)
                                <option value="{{ $key }}" {{ old('category', $menuItem->category) == $key ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Culinary Description</label>
                    <textarea name="description" id="description" rows="3" class="w-full p-3.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm leading-relaxed" placeholder="Describe the flavors, preparation method, and presentation...">{{ old('description', $menuItem->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 border-t border-slate-100">
                    <div>
                        <label for="price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Price ({{ $siteSettings->currency_symbol ?? '₦' }}) *</label>
                        <input type="number" name="price" id="price" step="0.01" min="0" required class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-bold" value="{{ old('price', $menuItem->price) }}">
                    </div>
                    <div>
                        <label for="preparation_time" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Prep Time (mins)</label>
                        <input type="number" name="preparation_time" id="preparation_time" min="0" class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm" value="{{ old('preparation_time', $menuItem->preparation_time) }}">
                    </div>
                    <div>
                        <label for="sort_order" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sort Priority</label>
                        <input type="number" name="sort_order" id="sort_order" min="0" class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm text-center" value="{{ old('sort_order', $menuItem->sort_order) }}">
                    </div>
                </div>

                <!-- Image Upload Section -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Dish Image</label>
                    <input type="hidden" name="image" id="image-value" value="{{ old('image', $menuItem->image) }}">
                    <div class="flex items-center space-x-5">
                        <div id="image-preview" class="w-32 h-32 bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl flex items-center justify-center overflow-hidden shadow-2xs flex-shrink-0">
                            @if($menuItem->image)
                                <img src="{{ str_starts_with($menuItem->image, 'http') ? $menuItem->image : url('/storage/' . $menuItem->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center p-2">
                                    <span class="text-5xl block mb-1.5">🍲</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700/80">Default Dish</span>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-2">
                            <input type="file" id="image-upload" accept="image/*" class="hidden">
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="document.getElementById('image-upload').click()" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center gap-2 shadow-xs transition-colors">
                                    <i class="fas fa-upload text-amber-400"></i>
                                    <span>Upload Image</span>
                                </button>
                                <button type="button" id="remove-image-btn" onclick="removeImage()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold flex items-center gap-2 transition-colors {{ $menuItem->image ? '' : 'hidden' }}">
                                    <i class="fas fa-trash"></i>
                                    <span>Remove</span>
                                </button>
                            </div>
                            <p class="text-xs text-slate-400">PNG, JPG, WebP up to 3MB. If omitted, the digital catalog automatically uses the culinary dish icon.</p>
                        </div>
                    </div>
                </div>

                <!-- Ingredients -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Key Ingredients</label>
                    <div id="ingredients-container" class="space-y-2">
                        @forelse($menuItem->ingredients ?? [] as $ingredient)
                            <div class="flex items-center space-x-2">
                                <input type="text" name="ingredients[]" class="flex-1 p-2.5 border border-slate-300 rounded-xl text-sm" value="{{ $ingredient }}">
                                <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors"><i class="fas fa-trash text-xs"></i></button>
                            </div>
                        @empty
                            <div class="flex items-center space-x-2">
                                <input type="text" name="ingredients[]" class="flex-1 p-2.5 border border-slate-300 rounded-xl text-sm" placeholder="e.g., Fresh Atlantic Salmon">
                                <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors"><i class="fas fa-trash text-xs"></i></button>
                            </div>
                        @endforelse
                    </div>
                    <button type="button" onclick="addIngredient()" class="mt-3 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold flex items-center gap-1.5 transition-colors">
                        <i class="fas fa-plus text-amber-600"></i>
                        <span>Add Ingredient</span>
                    </button>
                </div>

                <!-- Dietary & Status Flags -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Dietary & Menu Flags</label>
                    <div class="flex flex-wrap gap-4">
                        <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="is_vegetarian" value="1" {{ old('is_vegetarian', $menuItem->is_vegetarian) ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Vegetarian</span>
                        </label>
                        <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="is_vegan" value="1" {{ old('is_vegan', $menuItem->is_vegan) ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                            <span>Vegan</span>
                        </label>
                        <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="is_spicy" value="1" {{ old('is_spicy', $menuItem->is_spicy) ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Spicy 🌶️</span>
                        </label>
                        <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menuItem->is_available) ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Available Now</span>
                        </label>
                        <label class="inline-flex items-center text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $menuItem->is_featured) ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                            <span>Chef's Special ★</span>
                        </label>
                    </div>
                </div>

                <!-- Footer Save Buttons -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('admin.food-menu.index') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all flex items-center gap-2">
                        <i class="fas fa-check"></i>
                        <span>Update Menu Item</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    function addIngredient() {
        const container = document.getElementById('ingredients-container');
        const div = document.createElement('div');
        div.className = 'flex items-center space-x-2';
        div.innerHTML = `<input type="text" name="ingredients[]" class="flex-1 p-2.5 border border-slate-300 rounded-xl text-sm" placeholder="e.g., Fresh Basil">
            <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-colors"><i class="fas fa-trash text-xs"></i></button>`;
        container.appendChild(div);
    }

    document.getElementById('image-upload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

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
                document.getElementById('image-value').value = data.path;
                document.getElementById('image-preview').innerHTML = `<img src="${data.url}" class="w-full h-full object-cover">`;
                document.getElementById('remove-image-btn').classList.remove('hidden');
            } else {
                alert('Upload failed: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Upload failed. Please try again.');
        });
    });

    function removeImage() {
        document.getElementById('image-value').value = '';
        document.getElementById('image-preview').innerHTML = '<div class="text-center p-2"><span class="text-3xl block mb-1">🍲</span><span class="text-[10px] font-semibold text-slate-400">Default Icon</span></div>';
        document.getElementById('remove-image-btn').classList.add('hidden');
        document.getElementById('image-upload').value = '';
    }
</script>
@endsection
