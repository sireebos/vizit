{{-- Page Styles Section --}}
<div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs mb-6 overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
    <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="page-styles-content">
        <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center">
            <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center mr-3 text-sm">
                <i class="fas fa-palette"></i>
            </span>
            <span>Page Visual Styles</span>
        </h2>
        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 font-medium hidden sm:inline">Theme Overrides</span>
            <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-400 flex items-center justify-center text-xs">
                <i class="fas fa-chevron-down toggle-icon transition-transform duration-300"></i>
            </span>
        </div>
    </button>
    
    <div id="page-styles-content" class="section-content p-6 space-y-5">
        <p class="text-xs sm:text-sm text-slate-500">Override the global theme colors for this page only. Leave empty to use default hotel branding.</p>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Background</label>
                <div class="flex items-center space-x-2">
                    <input type="color" name="page_styles[background_color]" 
                           value="{{ $pageSettings->pageStyle('background_color', '#ffffff') }}" 
                           class="h-10 w-12 border border-slate-300 rounded-xl cursor-pointer p-0.5 bg-white">
                    <input type="text" name="page_styles[background_color]" 
                           value="{{ $pageSettings->pageStyle('background_color', '') }}" 
                           class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono text-slate-800 bg-white" placeholder="#ffffff">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Text Color</label>
                <div class="flex items-center space-x-2">
                    <input type="color" name="page_styles[text_color]" 
                           value="{{ $pageSettings->pageStyle('text_color', '#666666') }}" 
                           class="h-10 w-12 border border-slate-300 rounded-xl cursor-pointer p-0.5 bg-white">
                    <input type="text" name="page_styles[text_color]" 
                           value="{{ $pageSettings->pageStyle('text_color', '') }}" 
                           class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono text-slate-800 bg-white" placeholder="#666666">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Heading Color</label>
                <div class="flex items-center space-x-2">
                    <input type="color" name="page_styles[heading_color]" 
                           value="{{ $pageSettings->pageStyle('heading_color', '#1b1b1b') }}" 
                           class="h-10 w-12 border border-slate-300 rounded-xl cursor-pointer p-0.5 bg-white">
                    <input type="text" name="page_styles[heading_color]" 
                           value="{{ $pageSettings->pageStyle('heading_color', '') }}" 
                           class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono text-slate-800 bg-white" placeholder="#1b1b1b">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Accent Color</label>
                <div class="flex items-center space-x-2">
                    <input type="color" name="page_styles[accent_color]" 
                           value="{{ $pageSettings->pageStyle('accent_color', '#aa8453') }}" 
                           class="h-10 w-12 border border-slate-300 rounded-xl cursor-pointer p-0.5 bg-white">
                    <input type="text" name="page_styles[accent_color]" 
                           value="{{ $pageSettings->pageStyle('accent_color', '') }}" 
                           class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs font-mono text-slate-800 bg-white" placeholder="#aa8453">
                </div>
            </div>
        </div>
        
        <div class="pt-2">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Background Image URL</label>
            <input type="text" name="page_styles[background_image]" 
                   value="{{ $pageSettings->pageStyle('background_image', '') }}" 
                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 bg-white" placeholder="https://... or /uploads/...">
        </div>
        
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Page Custom CSS</label>
            <textarea name="page_styles[custom_css]" rows="3" 
                      class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 font-mono text-xs text-slate-800 bg-white" 
                      placeholder=".section { padding: 50px 0; }">{{ $pageSettings->pageStyle('custom_css', '') }}</textarea>
        </div>
    </div>
</div>

<script>
// Sync color picker with text input for page styles
document.querySelectorAll('#page-styles-content input[type="color"]').forEach(colorInput => {
    const textInput = colorInput.parentElement.querySelector('input[type="text"]');
    if (textInput) {
        colorInput.addEventListener('input', function() {
            textInput.value = this.value;
        });
        textInput.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                colorInput.value = this.value;
            }
        });
    }
});
</script>
