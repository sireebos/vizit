@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.bar-menu.index') }}" 
                   class="w-10 h-10 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center transition-colors shadow-2xs">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Bar Collection Item</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $barMenu->name }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.bar-menu.index') }}" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-all shadow-2xs">
                    Cancel
                </a>
                <button type="submit" form="bar-menu-edit-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Drink Changes</span>
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden p-6 sm:p-8">
            <form id="bar-menu-edit-form" action="{{ route('admin.bar-menu.update', $barMenu) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Drink Name *</label>
                        <input type="text" name="name" id="name" required 
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" 
                               value="{{ old('name', $barMenu->name) }}">
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Beverage Category *</label>
                        <select name="category" id="category" required 
                                class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            <option value="">Select Category</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" {{ old('category', $barMenu->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Price ($) *</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-3 text-slate-400 font-bold text-sm">$</span>
                            <input type="number" name="price" id="price" value="{{ old('price', $barMenu->price) }}" step="0.01" min="0" required 
                                   class="w-full pl-8 pr-4 py-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <div>
                        <label for="serving_size" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Serving Size</label>
                        <input type="text" name="serving_size" id="serving_size" value="{{ old('serving_size', $barMenu->serving_size) }}" 
                               placeholder="e.g., 330ml, 750ml, Glass, Pitcher" 
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="alcohol_content" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alcohol Content (%)</label>
                        <input type="number" name="alcohol_content" id="alcohol_content" value="{{ old('alcohol_content', $barMenu->alcohol_content) }}" step="0.1" min="0" max="100" 
                               placeholder="e.g., 14.5" 
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="sort_order" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Display Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $barMenu->sort_order) }}" 
                               class="w-full p-3 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tasting Description</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full p-3.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('description', $barMenu->description) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="ingredients" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ingredients & Recipe Elements</label>
                        <textarea name="ingredients" id="ingredients" rows="2" 
                                  placeholder="e.g., Bourbon, Angostura bitters, Orange peel, Sugar cube" 
                                  class="w-full p-3.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('ingredients', $barMenu->ingredients) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="preparation_notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Bartender Preparation Notes</label>
                        <textarea name="preparation_notes" id="preparation_notes" rows="2" 
                                  placeholder="e.g., Shaken vigorously with ice, strained into a chilled coupe with lemon twist garnish" 
                                  class="w-full p-3.5 border border-slate-300 rounded-xl bg-white text-slate-900 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('preparation_notes', $barMenu->preparation_notes) }}</textarea>
                    </div>

                    <!-- Image Upload with Cocktails Fallback -->
                    <div class="md:col-span-2">
                        <label for="image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Bottle / Cocktail Photography</label>
                        <div class="flex items-start gap-4">
                            <div class="w-24 h-24 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center shrink-0 overflow-hidden shadow-2xs">
                                @if($barMenu->image)
                                    <img src="{{ \App\Helpers\ImageHelper::url($barMenu->image) }}" alt="{{ $barMenu->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-500/10 via-slate-50 to-blue-500/5 flex flex-col items-center justify-center">
                                        <span class="text-4xl mb-0.5">🍸</span>
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-blue-700/70">Beverage</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 space-y-2">
                                <input type="file" name="image" id="image" accept="image/*" 
                                       class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                                <p class="text-[11px] text-slate-500">Leave blank to keep existing photo or cocktail emblem fallback.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Attribute Toggles -->
                    <div class="md:col-span-2 pt-4 border-t border-slate-100 flex flex-wrap gap-4">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-4 py-2.5 rounded-xl border border-slate-200">
                            <input type="checkbox" name="is_available" value="1" {{ old('is_available', $barMenu->is_available) ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-slate-700">Available in Bar</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-4 py-2.5 rounded-xl border border-slate-200">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $barMenu->is_featured) ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-slate-700">Featured Highlight</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-amber-50/60 px-4 py-2.5 rounded-xl border border-amber-200/80">
                            <input type="checkbox" name="is_alcoholic" value="1" {{ old('is_alcoholic', $barMenu->is_alcoholic) ? 'checked' : '' }} 
                                   class="rounded border-amber-300 text-amber-600 focus:ring-amber-500">
                            <span class="text-xs font-bold text-amber-800">Contains Alcohol (21+)</span>
                        </label>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.bar-menu.index') }}" 
                       class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition shadow-2xs">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition shadow-sm flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        <span>Save Drink Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
