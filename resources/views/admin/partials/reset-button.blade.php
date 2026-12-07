{{-- Reset to Default Button --}}
<div class="bg-white rounded-2xl border border-rose-200/80 p-5 mb-6 shadow-2xs">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <span class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center flex-shrink-0 text-sm">
                <i class="fas fa-undo-alt"></i>
            </span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Reset Page Settings</h3>
                <p class="text-xs text-slate-500 mt-0.5">Restore default section order, page styles, and layout visibility</p>
            </div>
        </div>
        <button type="button" onclick="resetToDefaults()" 
                class="px-4 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-2 hover:border-rose-300">
            <i class="fas fa-undo"></i>
            <span>Reset to Defaults</span>
        </button>
    </div>
</div>

<script>
function resetToDefaults() {
    if (confirm('Are you sure you want to reset this page to defaults? This will reset section order, page styles, and visibility settings.')) {
        // Create a temporary form dynamically to avoid nested forms issue
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ $resetRoute }}';
        form.style.display = 'none';
        
        var csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
