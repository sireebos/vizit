@php
  $fieldId = str_replace(['[', ']'], '_', $name);
  // Generate proper preview URL
  if ($value) {
    if (str_starts_with($value, 'http')) {
      $previewUrl = $value;
    } elseif (str_starts_with($value, '/assets')) {
      $previewUrl = url($value);
    } elseif (str_starts_with($value, '/storage')) {
      $previewUrl = url($value);
    } elseif (str_starts_with($value, '/uploads')) {
      $previewUrl = url($value);
    } else {
      $previewUrl = url('/storage/' . $value);
    }
  } else {
    $previewUrl = '';
  }
@endphp
<div class="image-upload-group">
  <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">{{ $label }}</label>
  <input type="hidden" name="{{ $name }}" id="{{ $fieldId }}" value="{{ $value }}" />

  <div class="relative w-32 h-32 border-2 border-dashed border-slate-300 rounded-2xl overflow-hidden bg-white cursor-pointer hover:border-amber-400 hover:bg-amber-50/20 transition-all shadow-2xs group" onclick="document.getElementById('{{ $fieldId }}_file').click()">
    {{-- Preview Image --}}
    <img id="{{ $fieldId }}_preview"
         src="{{ $previewUrl }}"
         alt="Preview"
         style="display: {{ $value ? 'block' : 'none' }}; width: 100%; height: 100%; object-fit: cover;" />

    {{-- Upload Placeholder --}}
    <div id="{{ $fieldId }}_placeholder" style="display: {{ $value ? 'none' : 'flex' }}; position: absolute; inset: 0; flex-direction: column; align-items: center; justify-content: center;">
      <span class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-amber-100/60 text-slate-400 group-hover:text-amber-600 flex items-center justify-center mb-1 transition-colors text-sm">
        <i class="fas fa-cloud-upload-alt"></i>
      </span>
      <span class="text-[11px] font-semibold text-slate-500 group-hover:text-slate-800 transition-colors">Choose File</span>
    </div>
  </div>

  <input type="file" id="{{ $fieldId }}_file" class="image-file-input" data-target="{{ $fieldId }}" accept="image/*" style="display: none;" />

  <div class="mt-1.5">
    <span id="{{ $fieldId }}_name" class="text-[11px] text-slate-500 font-medium block max-w-[128px] overflow-hidden text-ellipsis whitespace-nowrap">
      @if($value)
        {{ basename($value) }}
      @else
        No file selected
      @endif
    </span>
  </div>
</div>

