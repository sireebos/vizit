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
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Dining & Culinary</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Restaurant Food Menu</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage curated appetizers, gourmet main courses, breakfast options, and room service menus</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ url('/catalog/food') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-book-open text-amber-500 text-xs"></i>
                    <span>Guest Food Catalog</span>
                </a>
                <a href="{{ route('admin.food-menu.create') }}" 
                   class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Add Dish / Item</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="relative w-full sm:w-96">
                <input type="text" id="searchInput" placeholder="Search dish name, ingredients, or description..." 
                       class="w-full px-4 py-2.5 pl-10 border border-slate-300 rounded-xl bg-white text-slate-900 text-xs font-medium focus:ring-2 focus:ring-amber-500/30" 
                       onkeyup="searchMenu()">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <button type="button" onclick="clearSearch()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 hidden" id="clearBtn">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
            <div class="text-xs font-bold text-slate-500" id="searchResults">
                Total {{ $menuItems->count() }} culinary items configured
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Menu Categories Iteration -->
        @foreach($categories as $categoryKey => $categoryName)
            @php $categoryItems = $menuItems->where('category', $categoryKey); @endphp
            @if($categoryItems->count() > 0)
            <div class="space-y-3 menu-category-block" data-category="{{ $categoryKey }}">
                <div class="flex items-center justify-between pb-1 border-b border-slate-200">
                    <h2 class="text-base sm:text-lg font-black text-slate-900 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span>{{ $categoryName }}</span>
                        <span class="text-xs font-bold text-slate-400">({{ $categoryItems->count() }})</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($categoryItems as $item)
                        <div class="menu-item-card bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col justify-between hover:shadow-md hover:border-slate-300 transition-all duration-200 group">
                            <div>
                                <!-- Image Preview -->
                                <div class="h-44 bg-slate-100 relative overflow-hidden">
                                    @if($item->image)
                                        <img src="{{ str_starts_with($item->image, 'http') ? $item->image : url('/storage/' . $item->image) }}" 
                                             alt="{{ $item->name }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-amber-500/10 via-slate-50 to-amber-500/5">
                                            <div class="w-16 h-16 rounded-2xl bg-white border border-amber-500/20 shadow-xs flex items-center justify-center text-4xl mb-1.5">
                                                🍲
                                            </div>
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800/80">Culinary Dish</span>
                                        </div>
                                    @endif

                                    <!-- Badges -->
                                    <div class="absolute top-2.5 left-2.5 flex items-center gap-1">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider backdrop-blur-md {{ $item->is_available ? 'bg-emerald-500/90 text-white' : 'bg-slate-800/80 text-slate-300' }}">
                                            {{ $item->is_available ? 'Available' : 'Sold Out' }}
                                        </span>
                                        @if($item->is_featured)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-amber-500 text-slate-950 backdrop-blur-md flex items-center gap-1 shadow-xs">
                                                ★ Chef's Special
                                            </span>
                                        @endif
                                    </div>

                                    <div class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-slate-950 text-white text-xs font-black shadow-md">
                                        {{ $siteSettings ? $siteSettings->formatPrice($item->price, 0) : '₦' . number_format($item->price, 0) }}
                                    </div>
                                </div>

                                <!-- Item Details -->
                                <div class="p-4 space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-amber-600 transition-colors">
                                            {{ $item->name }}
                                        </h3>
                                        <div class="flex items-center gap-1 flex-shrink-0">
                                            @if($item->is_vegetarian)<span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">V</span>@endif
                                            @if($item->is_vegan)<span class="px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 text-[10px] font-bold border border-purple-200">VG</span>@endif
                                            @if($item->is_spicy)<span class="text-xs" title="Spicy">🌶️</span>@endif
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                        {{ $item->description ?: 'Freshly prepared daily with seasonal market ingredients by executive chef.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="p-3 pt-0 border-t border-slate-100 grid grid-cols-2 gap-2 mt-2">
                                <a href="{{ route('admin.food-menu.edit', $item) }}" 
                                   class="py-2 px-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fas fa-edit text-amber-600 text-xs"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.food-menu.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete {{ addslashes($item->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-full py-2 px-3 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1.5">
                                        <i class="fas fa-trash text-xs"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

        @if($menuItems->count() == 0)
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-200/90 p-8 space-y-4">
                <span class="text-4xl block">🍽️</span>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">No Food Menu Items Configured</h3>
                    <p class="text-xs text-slate-500 mt-1">Start curating your hotel dining menu by creating your first dish.</p>
                </div>
                <a href="{{ route('admin.food-menu.create') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all">
                    <i class="fas fa-plus"></i>
                    <span>Add Menu Item</span>
                </a>
            </div>
        @endif

    </div>
</div>

<script>
    function searchMenu() {
        const searchInput = document.getElementById('searchInput');
        const filter = searchInput.value.toLowerCase();
        const clearBtn = document.getElementById('clearBtn');
        const searchResults = document.getElementById('searchResults');
        
        clearBtn.classList.toggle('hidden', filter === '');
        
        const cards = document.querySelectorAll('.menu-item-card');
        const categories = document.querySelectorAll('.menu-category-block');
        let visibleCount = 0;
        let totalCount = cards.length;
        
        cards.forEach(card => {
            const name = card.querySelector('h3')?.textContent.toLowerCase() || '';
            const description = card.querySelector('p')?.textContent.toLowerCase() || '';
            
            if (name.includes(filter) || description.includes(filter)) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        categories.forEach(category => {
            const visibleItems = category.querySelectorAll('.menu-item-card:not([style*="display: none"])');
            category.style.display = visibleItems.length === 0 ? 'none' : '';
        });
        
        if (filter === '') {
            searchResults.textContent = `Total ${totalCount} culinary items configured`;
        } else {
            searchResults.textContent = `Showing ${visibleCount} of ${totalCount} items`;
        }
    }
    
    function clearSearch() {
        const searchInput = document.getElementById('searchInput');
        searchInput.value = '';
        searchMenu();
        searchInput.focus();
    }
</script>
@endsection
