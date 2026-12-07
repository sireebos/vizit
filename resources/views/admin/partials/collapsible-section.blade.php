{{--
    Collapsible Section Partial
    
    Usage:
    @include('admin.partials.collapsible-section', [
        'id' => 'section-id',
        'title' => 'Section Title',
        'icon' => 'fas fa-cog',
        'iconColor' => 'text-blue-600',
        'show' => true,          // optional: visibility checkbox
        'showName' => 'sections[hero][visible]',  // optional: name for checkbox
        'showValue' => true,     // optional: current value
        'collapsed' => false,    // optional: start collapsed
    ])
    
    Section content goes in the slot
--}}

@php
    $sectionId = $id ?? 'section-' . Str::random(8);
    $collapsed = $collapsed ?? false;
    $pageKey = $pageKey ?? 'admin_sections';
@endphp

<div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs mb-6 overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
    <button type="button" 
            class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" 
            data-target="{{ $sectionId }}">
        <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center">
            @if(isset($icon))
                <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center mr-3 text-sm">
                    <i class="{{ $icon }}"></i>
                </span>
            @endif
            <span>{{ $title }}</span>
        </h2>
        <div class="flex items-center gap-4">
            @if(isset($show) && $show && isset($showName))
                <label class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg border border-slate-200 bg-white cursor-pointer select-none" onclick="event.stopPropagation();">
                    <input type="hidden" name="{{ $showName }}" value="0">
                    <input type="checkbox" name="{{ $showName }}" value="1" {{ ($showValue ?? true) ? 'checked' : '' }} class="mr-2 rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                    <span class="text-slate-700">Display Section</span>
                </label>
            @endif
            <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                <i class="fas fa-chevron-down toggle-icon transition-transform duration-300 {{ $collapsed ? 'rotate-180' : '' }}"></i>
            </span>
        </div>
    </button>
    <div id="{{ $sectionId }}" class="section-content p-6 {{ $collapsed ? 'collapsed' : '' }}">
        {{ $slot }}
    </div>
</div>
