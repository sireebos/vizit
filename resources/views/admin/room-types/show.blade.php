@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.room-types.index') }}" 
                   class="w-10 h-10 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center transition-colors shadow-2xs">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Room Type Overview</span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $roomType->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                            {{ $roomType->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $roomType->name }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.room-types.index') }}" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-all shadow-2xs">
                    All Room Types
                </a>
                <a href="{{ route('admin.room-types.edit', $roomType) }}" 
                   class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit Room Type</span>
                </a>
            </div>
        </div>

        <!-- Room Type Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Column (2 cols) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Photography Gallery -->
                @if(!empty($roomType->images) && count($roomType->images) > 0)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <i class="fas fa-images text-amber-500"></i>
                        <span>Suite Photography ({{ count($roomType->images) }})</span>
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($roomType->images as $image)
                            <div class="rounded-xl overflow-hidden border border-slate-200 h-36 bg-slate-100">
                                <img src="@imgUrl($image)" alt="{{ $roomType->name }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Description -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-3">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <i class="fas fa-align-left text-amber-500"></i>
                        <span>Description</span>
                    </h3>
                    <p class="text-slate-700 text-sm leading-relaxed">{{ $roomType->description ?? 'No detailed suite description available.' }}</p>
                </div>

                <!-- Amenities -->
                @if(!empty($roomType->amenities) && count($roomType->amenities) > 0)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-3">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <i class="fas fa-concierge-bell text-amber-500"></i>
                        <span>Suite Amenities</span>
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($roomType->amenities as $amenity)
                            <span class="px-3 py-1.5 rounded-xl bg-slate-50 text-slate-800 border border-slate-200 text-xs font-semibold">
                                ✓ {{ $amenity }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Side Specs Column (1 col) -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Specifications</h3>
                    <div class="divide-y divide-slate-100 text-xs">
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Base Nightly Rate:</span>
                            <span class="font-black text-slate-900 text-sm">{{ $siteSettings ? $siteSettings->formatPrice($roomType->base_price, 0) : '₦' . number_format($roomType->base_price, 0) }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Max Occupancy:</span>
                            <span class="font-bold text-slate-800">{{ $roomType->max_occupancy }} Guests</span>
                        </div>
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Adult Capacity:</span>
                            <span class="font-bold text-slate-800">{{ $roomType->max_adults }}</span>
                        </div>
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Children Capacity:</span>
                            <span class="font-bold text-slate-800">{{ $roomType->max_children }}</span>
                        </div>
                        @if($roomType->size_sqft)
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Dimensions:</span>
                            <span class="font-bold text-slate-800">{{ $roomType->size_sqft }} sq ft</span>
                        </div>
                        @endif
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Stars:</span>
                            <span class="font-bold text-amber-500">★ {{ $roomType->stars ?? 5 }}.0</span>
                        </div>
                        <div class="py-2.5 flex justify-between items-center">
                            <span class="text-slate-500">Sort Priority:</span>
                            <span class="font-mono text-slate-600">{{ $roomType->sort_order ?? 0 }}</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('admin.room-types.edit', $roomType) }}" 
                           class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold text-center block transition-colors">
                            Modify Suite Details
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
