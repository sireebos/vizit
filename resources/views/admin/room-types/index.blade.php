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
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Inventory & Hospitality</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Room Types & Suites</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Configure luxury suites, pricing, room occupancy, and live guest room amenities</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('rooms') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Live Suites Page</span>
                </a>
                <a href="{{ route('admin.room-types.create') }}" 
                   class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Add Room Type</span>
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-emerald-500"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-rose-500"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Room Types Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($roomTypes as $roomType)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col justify-between hover:shadow-md hover:border-slate-300 transition-all duration-200 group">
                    <div>
                        <!-- Suite Media Preview -->
                        <div class="h-52 bg-slate-100 relative overflow-hidden">
                            @if(!empty($roomType->images) && count($roomType->images) > 0)
                                @php
                                    $firstImage = $roomType->images[0];
                                    $imageUrl = str_starts_with($firstImage, 'http') || str_starts_with($firstImage, '/assets') ? $firstImage : url('/storage/' . $firstImage);
                                @endphp
                                <img src="{{ $imageUrl }}"
                                     alt="{{ $roomType->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 bg-slate-50">
                                    <i class="fas fa-bed text-4xl mb-2"></i>
                                    <span class="text-xs font-semibold text-slate-400">No Suite Photo</span>
                                </div>
                            @endif
                            
                            <!-- Badges Overlay -->
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider backdrop-blur-md {{ $roomType->is_active ? 'bg-emerald-500/90 text-white' : 'bg-slate-800/80 text-slate-200' }}">
                                    {{ $roomType->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if($roomType->stars)
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-bold bg-black/60 text-amber-300 backdrop-blur-md flex items-center gap-1">
                                        ★ {{ $roomType->stars }}.0
                                    </span>
                                @endif
                            </div>

                            <div class="absolute bottom-3 right-3 px-3 py-1.5 rounded-xl bg-amber-500 text-slate-950 font-black text-xs shadow-md">
                                {{ $siteSettings ? $siteSettings->formatPrice($roomType->base_price, 0) : '₦' . number_format($roomType->base_price, 0) }}
                                <span class="text-[10px] font-bold opacity-80">/ night</span>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="p-5 space-y-3">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition-colors">
                                    {{ $roomType->name }}
                                </h3>
                                @if($roomType->subtitle)
                                    <p class="text-xs font-semibold text-amber-600 mt-0.5">{{ $roomType->subtitle }}</p>
                                @endif
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $roomType->description ?: 'No detailed suite description configured yet.' }}
                                </p>
                            </div>

                            <!-- Meta Specifications -->
                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                                <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                                    <span class="text-slate-400">👥</span>
                                    <span>{{ $roomType->max_occupancy }} Guests Max</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                                    <span class="text-slate-400">🚪</span>
                                    <span>{{ $roomType->rooms->count() }} Configured</span>
                                </div>
                                @if($roomType->size_sqft)
                                    <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                                        <span class="text-slate-400">📐</span>
                                        <span>{{ $roomType->size_sqft }} sq ft</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Amenities Snippet -->
                            @if(!empty($roomType->amenities) && count($roomType->amenities) > 0)
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach(array_slice($roomType->amenities, 0, 3) as $amenity)
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                            {{ $amenity }}
                                        </span>
                                    @endforeach
                                    @if(count($roomType->amenities) > 3)
                                        <span class="px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-400 text-[10px] font-bold">
                                            +{{ count($roomType->amenities) - 3 }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions Footer -->
                    <div class="p-4 pt-0 border-t border-slate-100 grid grid-cols-3 gap-2 mt-2">
                        <a href="{{ route('admin.room-types.show', $roomType) }}" 
                           class="py-2 px-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1">
                            <i class="fas fa-eye text-slate-400 text-xs"></i>
                            <span>View</span>
                        </a>
                        <a href="{{ route('admin.room-types.edit', $roomType) }}" 
                           class="py-2 px-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1">
                            <i class="fas fa-edit text-amber-600 text-xs"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('admin.room-types.destroy', $roomType) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete {{ addslashes($roomType->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full py-2 px-2.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 hover:border-rose-300 text-xs font-bold text-center transition-colors flex items-center justify-center gap-1">
                                <i class="fas fa-trash text-xs"></i>
                                <span>Del</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center space-y-4 bg-white rounded-3xl border border-slate-200/90 p-8">
                    <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 border border-amber-200 flex items-center justify-center text-2xl mx-auto">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">No Room Types Configured</h3>
                        <p class="text-xs text-slate-500 mt-1">Get started by creating your hotel's first room type or luxury suite.</p>
                    </div>
                    <a href="{{ route('admin.room-types.create') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black shadow-sm transition-all">
                        <i class="fas fa-plus"></i>
                        <span>Add Room Type</span>
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
