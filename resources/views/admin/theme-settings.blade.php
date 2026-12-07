@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Top Command Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ring-4 ring-amber-500/20"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Global Website Styling</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Public Theme & Brand Settings</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Configure front-end color palettes, typography, button aesthetics, loader animations, and custom CSS</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <form action="{{ route('admin.theme-settings.reset') }}" method="POST" onsubmit="return confirm('Reset all theme settings to default?')" class="inline">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold transition shadow-2xs flex items-center gap-1.5">
                        <i class="fas fa-undo text-xs"></i>
                        <span>Reset Defaults</span>
                    </button>
                </form>
                <a href="{{ url('/') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Preview Site</span>
                </a>
                <button type="submit" form="theme-settings-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Theme Settings</span>
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form id="theme-settings-form" action="{{ route('admin.theme-settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Colors Section -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-eye-dropper"></i>
                        </span>
                        <span>Front-End Brand Colors</span>
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Primary Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Primary Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->primary_color }}"></div>
                                    <input type="color" name="primary_color" value="{{ $theme->primary_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->primary_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" 
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Secondary Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Secondary Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->secondary_color }}"></div>
                                    <input type="color" name="secondary_color" value="{{ $theme->secondary_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->secondary_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Accent Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Accent Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->accent_color }}"></div>
                                    <input type="color" name="accent_color" value="{{ $theme->accent_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->accent_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Text Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Body Text Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->text_color }}"></div>
                                    <input type="color" name="text_color" value="{{ $theme->text_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->text_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Heading Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Heading Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->heading_color }}"></div>
                                    <input type="color" name="heading_color" value="{{ $theme->heading_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->heading_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Link Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hyperlink Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->link_color }}"></div>
                                    <input type="color" name="link_color" value="{{ $theme->link_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->link_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Button & Footer Colors -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-square"></i>
                        </span>
                        <span>Buttons & Footer Styling</span>
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Button Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Primary Button Background</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->button_color }}"></div>
                                    <input type="color" name="button_color" value="{{ $theme->button_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->button_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Button Hover Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Button Hover State</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->button_hover_color }}"></div>
                                    <input type="color" name="button_hover_color" value="{{ $theme->button_hover_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->button_hover_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Footer Background -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Footer Background</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->footer_bg_color }}"></div>
                                    <input type="color" name="footer_bg_color" value="{{ $theme->footer_bg_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->footer_bg_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>

                        <!-- Footer Text Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Footer Text Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->footer_text_color }}"></div>
                                    <input type="color" name="footer_text_color" value="{{ $theme->footer_text_color }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->footer_text_color }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loader & Reveal Effects Section -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-spinner"></i>
                        </span>
                        <span>Loader & Visual Transition Effects</span>
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Reveal Effect Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Reveal Effect Color</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->reveal_color ?? '#1a2a3a' }}"></div>
                                    <input type="color" name="reveal_color" value="{{ $theme->reveal_color ?? '#1a2a3a' }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->reveal_color ?? '#1a2a3a' }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Color shown during public image reveal curtain sweeps</p>
                        </div>

                        <!-- Loader Background Color -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Loader Background</label>
                            <div class="flex items-center gap-2">
                                <div class="relative w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shadow-2xs shrink-0 cursor-pointer">
                                    <div class="color-preview w-full h-full" style="background-color: {{ $theme->loader_bg_color ?? '#ffffff' }}"></div>
                                    <input type="color" name="loader_bg_color" value="{{ $theme->loader_bg_color ?? '#ffffff' }}" 
                                           class="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                           onchange="this.previousElementSibling.style.backgroundColor = this.value; this.closest('.flex').querySelector('.color-hex').value = this.value">
                                </div>
                                <input type="text" value="{{ $theme->loader_bg_color ?? '#ffffff' }}" 
                                       class="color-hex w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500"
                                       oninput="if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { this.closest('.flex').querySelector('.color-preview').style.backgroundColor = this.value; this.closest('.flex').querySelector('input[type=color]').value = this.value; }">
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Background tint of initial page preloader</p>
                        </div>

                        <!-- Loader Image -->
                        <div class="sm:col-span-2 pt-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Custom Loader Graphic (Optional)</label>
                            <div class="flex items-start gap-4">
                                <div class="w-20 h-20 border border-slate-200 rounded-2xl flex items-center justify-center bg-slate-50 overflow-hidden shrink-0">
                                    @if($theme->loader_image)
                                        <img src="@imgUrl($theme->loader_image)" alt="Loader" class="max-w-full max-h-full object-contain">
                                    @else
                                        <i class="fas fa-image text-2xl text-slate-400"></i>
                                    @endif
                                </div>
                                <div class="flex-1 space-y-2">
                                    <input type="file" name="loader_image" accept="image/*" 
                                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                                    <p class="text-[11px] text-slate-500">Upload GIF or SVG spinner graphic. Leave blank for animated geometric spinner.</p>
                                    @if($theme->loader_image)
                                        <label class="inline-flex items-center text-xs font-semibold text-rose-600 cursor-pointer gap-1.5">
                                            <input type="checkbox" name="remove_loader_image" value="1" class="rounded border-rose-300 text-rose-600 focus:ring-rose-500">
                                            <span>Remove current custom loader graphic</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Typography & Layout Section -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-font"></i>
                        </span>
                        <span>Typography & Layout Mode</span>
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Heading Typography Font</label>
                                <select name="heading_font" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                    @foreach($fonts as $value => $label)
                                        <option value="{{ $value }}" {{ $theme->heading_font == $value ? 'selected' : '' }} style="font-family: '{{ $value }}'">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Body Typography Font</label>
                                <select name="body_font" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                    @foreach($fonts as $value => $label)
                                        <option value="{{ $value }}" {{ $theme->body_font == $value ? 'selected' : '' }} style="font-family: '{{ $value }}'">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Header Bar Style</label>
                                <select name="header_style" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                    <option value="dark" {{ $theme->header_style == 'dark' ? 'selected' : '' }}>Dark</option>
                                    <option value="light" {{ $theme->header_style == 'light' ? 'selected' : '' }}>Light</option>
                                    <option value="transparent" {{ $theme->header_style == 'transparent' ? 'selected' : '' }}>Transparent</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Button Radius Style</label>
                                <select name="button_style" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                    <option value="rounded" {{ $theme->button_style == 'rounded' ? 'selected' : '' }}>Rounded (Modern)</option>
                                    <option value="square" {{ $theme->button_style == 'square' ? 'selected' : '' }}>Square (Classic)</option>
                                    <option value="pill" {{ $theme->button_style == 'pill' ? 'selected' : '' }}>Pill (Rounded-Full)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Page Container Layout</label>
                                <select name="layout_style" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                    <option value="wide" {{ $theme->layout_style == 'wide' ? 'selected' : '' }}>Wide (Full Width)</option>
                                    <option value="boxed" {{ $theme->layout_style == 'boxed' ? 'selected' : '' }}>Boxed Container</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center gap-6 pt-2 border-t border-slate-100 flex-wrap">
                            <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                                <input type="hidden" name="sticky_header" value="0">
                                <input type="checkbox" name="sticky_header" value="1" {{ $theme->sticky_header ? 'checked' : '' }} 
                                       class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                <span class="text-xs font-bold text-slate-700">Enable Sticky Header on Scroll</span>
                            </label>

                            <label class="inline-flex items-center gap-2 cursor-pointer bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                                <input type="hidden" name="show_top_bar" value="0">
                                <input type="checkbox" name="show_top_bar" value="1" {{ $theme->show_top_bar ? 'checked' : '' }} 
                                       class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                <span class="text-xs font-bold text-slate-700">Show Top Bar (Phone & Social links)</span>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Custom CSS Section -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-code"></i>
                        </span>
                        <span>Custom CSS Overrides</span>
                    </h2>
                    <span class="text-[11px] font-mono text-slate-400">&lt;style&gt; injection</span>
                </div>
                <p class="text-xs text-slate-500">Add custom CSS rules to fine-tune front-end presentation. This is automatically compiled into the site head.</p>
                <textarea name="custom_css" rows="6" 
                          class="w-full rounded-xl border border-slate-200 p-4 font-mono text-xs text-slate-800 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 leading-relaxed" 
                          placeholder="/* Add your custom CSS here */&#10;.custom-element {&#10;    color: #e5a639;&#10;}">{{ $theme->custom_css }}</textarea>
            </div>

            <!-- Bottom Sticky / Action Bar -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-200/80">
                <a href="{{ url('/') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Preview Public Website</span>
                </a>
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Theme Settings</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Floating Action Button for Instant Save -->
<div class="fixed bottom-6 right-6 z-40">
    <button type="submit" form="theme-settings-form" 
            class="px-5 py-3 rounded-2xl bg-slate-900/95 hover:bg-slate-900 text-amber-400 hover:text-amber-300 font-bold text-xs tracking-wide shadow-xl backdrop-blur-sm border border-slate-800 flex items-center gap-2.5 transition-all hover:scale-105 active:scale-95">
        <i class="fas fa-save text-sm"></i>
        <span>Save Theme Settings</span>
    </button>
</div>

@include('admin.partials.admin-collapsible', ['pageKey' => 'theme_settings'])
@endsection
