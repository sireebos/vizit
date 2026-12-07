{{-- Section Ordering (Drag & Drop) --}}
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs mb-6 overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
    <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="sortable-sections-wrapper">
        <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center">
            <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center mr-3 text-sm">
                <i class="fas fa-sort-amount-down"></i>
            </span>
            <span>Section Display Order</span>
        </h2>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 font-medium hidden sm:inline">Drag & Drop Reorder</span>
            <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
            </span>
        </div>
    </button>
    
    <div id="sortable-sections-wrapper" class="section-content p-6">
        <div id="sortable-sections" class="space-y-2">
        @php
            $orderedSections = $pageSettings->getOrderedSections();
            $sectionLabels = $pageSettings::sectionLabels();
            $sectionsData = $pageSettings->sections ?? [];
            $defaultSections = $pageSettings::defaultSections();
        @endphp
        
        @foreach($orderedSections as $index => $sectionKey)
            <div class="sortable-item flex items-center p-3.5 bg-white rounded-xl border border-slate-200 cursor-move hover:border-amber-400 hover:bg-amber-50/20 transition-all shadow-2xs" 
                 data-section="{{ $sectionKey }}">
                <input type="hidden" name="section_order[]" value="{{ $sectionKey }}">
                <div class="flex-shrink-0 mr-3 text-slate-400 hover:text-amber-500 transition-colors">
                    <i class="fas fa-grip-vertical text-base"></i>
                </div>
                <div class="flex-grow">
                    <span class="font-bold text-xs sm:text-sm text-slate-800">{{ $sectionLabels[$sectionKey] ?? ucwords(str_replace('_', ' ', $sectionKey)) }}</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="order-number text-[11px] font-bold text-slate-400 mr-2 bg-slate-100 px-2 py-0.5 rounded-md">#{{ $index + 1 }}</span>
                    @php 
                        // Check visibility: use actual data if exists, otherwise use default (true)
                        $isVisible = isset($sectionsData[$sectionKey]['visible']) 
                            ? (bool)$sectionsData[$sectionKey]['visible'] 
                            : ($defaultSections[$sectionKey]['visible'] ?? true);
                    @endphp
                    <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg border {{ $isVisible ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                        {{ $isVisible ? 'Visible' : 'Hidden' }}
                    </span>
                </div>
            </div>
        @endforeach
        </div>
    </div>
</div>

<!-- SortableJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sortableList = document.getElementById('sortable-sections');
    if (sortableList && typeof Sortable !== 'undefined') {
        Sortable.create(sortableList, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            onEnd: function(evt) {
                // Update order numbers after drag
                const items = sortableList.querySelectorAll('.sortable-item');
                items.forEach((item, index) => {
                    const orderSpan = item.querySelector('.order-number');
                    if (orderSpan) {
                        orderSpan.textContent = '#' + (index + 1);
                    }
                });
            }
        });
    }
});
</script>

<style>
.sortable-item {
    user-select: none;
}
.sortable-ghost {
    opacity: 0.4;
    background: #dbeafe !important;
}
.sortable-chosen {
    background: #eff6ff !important;
}
.sortable-drag {
    background: white !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
}
</style>
