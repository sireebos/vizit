@extends('layouts.app')

@section('content')
@include('admin.partials.sidebar')

<div class="lg:ml-64 min-h-screen bg-slate-50 text-slate-900 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto space-y-8">
        
        <!-- Command Header (White Theme) -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-200">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Digital Guest Catalog Configuration</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Digital Catalog Settings
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Control display modes, section visibility, header tagline, branding colors, and in-room contact channels.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ url('/catalog') }}" 
                   target="_blank" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold text-xs shadow-xs transition-colors">
                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>View Public Catalog ↗</span>
                </a>

                <form action="{{ route('admin.catalog-settings.reset') }}" 
                      method="POST" 
                      onsubmit="return confirm('Reset all catalog settings to default values?')">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 hover:text-slate-900 font-bold text-xs shadow-xs transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Reset Defaults</span>
                    </button>
                </form>

                <!-- Top Primary Save Button (White Theme: Amber Pill) -->
                <button type="submit" 
                        form="catalog-settings-form"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs shadow-md transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Save Settings</span>
                </button>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Validation Errors -->
        @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-xs">
            <div class="font-bold mb-1 flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Master Settings Form (Bound to DB) -->
        <form id="catalog-settings-form" action="{{ route('admin.catalog-settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Display & Grid Layout Settings -->
            <div class="rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button type="button" 
                        class="section-toggle w-full px-6 py-5 flex items-center justify-between bg-slate-50/60 hover:bg-slate-100/80 transition-colors" 
                        data-target="display-section">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-lg font-bold text-slate-900">Display & Grid Layout</h2>
                            <p class="text-xs text-slate-500">Card display format, columns per row, and item toggles</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 toggle-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="display-section" class="section-content p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <!-- Display Mode -->
                        <div>
                            <label for="display_mode" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                Display Mode
                            </label>
                            <select name="display_mode" 
                                    id="display_mode" 
                                    class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:border-amber-500 focus:outline-none shadow-2xs">
                                @foreach($displayModes as $value => $label)
                                    <option value="{{ $value }}" {{ $catalog->display_mode == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-slate-500 mt-1">Grid (bento cards), List (rows with photo), Compact (streamlined)</p>
                        </div>

                        <!-- Items Per Row -->
                        <div>
                            <label for="items_per_row" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                Items Per Row (Grid Mode)
                            </label>
                            <select name="items_per_row" 
                                    id="items_per_row" 
                                    class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:border-amber-500 focus:outline-none shadow-2xs">
                                @foreach($itemsPerRowOptions as $value => $label)
                                    <option value="{{ $value }}" {{ $catalog->items_per_row == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-slate-500 mt-1">Applies on wide laptop & desktop screens</p>
                        </div>

                        <!-- Default Tab -->
                        <div>
                            <label for="default_tab" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                Default Active Tab
                            </label>
                            <select name="default_tab" 
                                    id="default_tab" 
                                    class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-900 text-sm focus:border-amber-500 focus:outline-none shadow-2xs">
                                @foreach($defaultTabOptions as $value => $label)
                                    <option value="{{ $value }}" {{ $catalog->default_tab == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-slate-500 mt-1">Initial section loaded when guests open `/catalog`</p>
                        </div>

                    </div>

                    <!-- Granular Item Element Toggles -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-4">
                            Catalog Item Elements
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50/70 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                                <input type="checkbox" name="show_images" value="1" {{ $catalog->show_images ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                                <span class="text-xs font-semibold text-slate-800">Show Images</span>
                            </label>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50/70 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                                <input type="checkbox" name="show_descriptions" value="1" {{ $catalog->show_descriptions ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                                <span class="text-xs font-semibold text-slate-800">Descriptions</span>
                            </label>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50/70 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                                <input type="checkbox" name="show_prices" value="1" {{ $catalog->show_prices ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                                <span class="text-xs font-semibold text-slate-800">Show Prices</span>
                            </label>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50/70 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                                <input type="checkbox" name="show_featured_badge" value="1" {{ $catalog->show_featured_badge ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                                <span class="text-xs font-semibold text-slate-800">Featured Badge</span>
                            </label>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-50/70 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                                <input type="checkbox" name="show_item_count" value="1" {{ $catalog->show_item_count ? 'checked' : '' }} class="w-4 h-4 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                                <span class="text-xs font-semibold text-slate-800">Item Count</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Section Visibility -->
            <div class="rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button type="button" 
                        class="section-toggle w-full px-6 py-5 flex items-center justify-between bg-slate-50/60 hover:bg-slate-100/80 transition-colors" 
                        data-target="visibility-section">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-lg font-bold text-slate-900">Section Visibility</h2>
                            <p class="text-xs text-slate-500">Enable or disable major catalog offerings</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 toggle-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="visibility-section" class="section-content p-6 sm:p-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <label class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🍸</span>
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Drinks & Bar</div>
                                    <div class="text-[10px] text-slate-500">Cellar wines, cocktails & beers</div>
                                </div>
                            </div>
                            <input type="checkbox" name="show_drinks_section" value="1" {{ $catalog->show_drinks_section ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                        </label>

                        <label class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🍽️</span>
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Food Menu</div>
                                    <div class="text-[10px] text-slate-500">Room service gourmet dining</div>
                                </div>
                            </div>
                            <input type="checkbox" name="show_food_section" value="1" {{ $catalog->show_food_section ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                        </label>

                        <label class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">🛏️</span>
                                <div>
                                    <div class="font-bold text-sm text-slate-900">Suites & Rooms</div>
                                    <div class="text-[10px] text-slate-500">Luxury room rates & specs</div>
                                </div>
                            </div>
                            <input type="checkbox" name="show_rooms_section" value="1" {{ $catalog->show_rooms_section ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                        </label>

                        <label class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">📱</span>
                                <div>
                                    <div class="font-bold text-sm text-slate-900">QR Code Plaque</div>
                                    <div class="text-[10px] text-slate-500">Desk modal & print sheet</div>
                                </div>
                            </div>
                            <input type="checkbox" name="show_qrcode_tab" value="1" {{ $catalog->show_qrcode_tab ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                        </label>
                    </div>
                </div>
            </div>

            <!-- 3. Header Tagline & Top Contact Bar -->
            <div class="rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button type="button" 
                        class="section-toggle w-full px-6 py-5 flex items-center justify-between bg-slate-50/60 hover:bg-slate-100/80 transition-colors" 
                        data-target="header-section">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 border border-purple-200 text-purple-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-lg font-bold text-slate-900">Tagline & Top Contact Bar</h2>
                            <p class="text-xs text-slate-500">Catalog welcome message and top contact bar channels</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 toggle-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="header-section" class="section-content p-6 sm:p-8 space-y-6">
                    <div>
                        <label for="tagline" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Catalog Welcome Tagline
                        </label>
                        <textarea name="tagline" 
                                  id="tagline" 
                                  rows="3" 
                                  class="w-full px-4 py-3 rounded-2xl bg-white border border-slate-300 text-slate-900 text-sm focus:border-amber-500 focus:outline-none leading-relaxed shadow-2xs">{{ $catalog->tagline }}</textarea>
                        <p class="text-[11px] text-slate-500 mt-1">Displayed prominently at the top of the guest catalog page under the title.</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-4">
                        <label class="flex items-center gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer hover:bg-white hover:border-amber-400 transition-all">
                            <input type="checkbox" name="show_contact_bar" value="1" {{ $catalog->show_contact_bar ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                            <div>
                                <span class="text-sm font-bold text-slate-900">Enable Top Contact Strip</span>
                                <span class="text-xs text-slate-500 block">Displays phone, email, and address info at the very top of the catalog</span>
                            </div>
                        </label>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pl-4">
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="show_phone" value="1" {{ $catalog->show_phone ? 'checked' : '' }} class="rounded text-amber-500 border-slate-300">
                                <span>📞 Show Phone</span>
                            </label>
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="show_email" value="1" {{ $catalog->show_email ? 'checked' : '' }} class="rounded text-amber-500 border-slate-300">
                                <span>✉️ Show Email</span>
                            </label>
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="show_address" value="1" {{ $catalog->show_address ? 'checked' : '' }} class="rounded text-amber-500 border-slate-300">
                                <span>📍 Show Address</span>
                            </label>
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="show_website" value="1" {{ $catalog->show_website ? 'checked' : '' }} class="rounded text-amber-500 border-slate-300">
                                <span>🌐 Hotel Link</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Color Palette & Theme -->
            <div class="rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button type="button" 
                        class="section-toggle w-full px-6 py-5 flex items-center justify-between bg-slate-50/60 hover:bg-slate-100/80 transition-colors" 
                        data-target="color-section">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-pink-50 border border-pink-200 text-pink-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 5 5 0 012.828-4.472M7 21h10a4 4 0 004-4 5 5 0 00-2.828-4.472M7 21v-2a4 4 0 014-4h2a4 4 0 014 4v2m-6-10a4 4 0 100-8 4 4 0 000 8z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-lg font-bold text-slate-900">Color Palette & Theme</h2>
                            <p class="text-xs text-slate-500">Custom hex colors for badges, prices, and catalog cards</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 toggle-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="color-section" class="section-content p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        
                        <div>
                            <label for="primary_color" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Primary / Accent</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="primary_color" id="primary_color" value="{{ $catalog->primary_color }}" class="h-10 w-14 rounded-lg bg-transparent cursor-pointer border border-slate-300">
                                <input type="text" value="{{ $catalog->primary_color }}" class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-mono text-slate-900" id="primary_color_text" onchange="document.getElementById('primary_color').value = this.value; updatePreview();">
                            </div>
                        </div>

                        <div>
                            <label for="price_color" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Price Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="price_color" id="price_color" value="{{ $catalog->price_color ?? $catalog->primary_color }}" class="h-10 w-14 rounded-lg bg-transparent cursor-pointer border border-slate-300">
                                <input type="text" value="{{ $catalog->price_color }}" placeholder="Use primary" class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-mono text-slate-900" id="price_color_text" onchange="document.getElementById('price_color').value = this.value; updatePreview();">
                            </div>
                        </div>

                        <div>
                            <label for="background_color" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Background Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="background_color" id="background_color" value="{{ $catalog->background_color }}" class="h-10 w-14 rounded-lg bg-transparent cursor-pointer border border-slate-300">
                                <input type="text" value="{{ $catalog->background_color }}" class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-mono text-slate-900" id="background_color_text" onchange="document.getElementById('background_color').value = this.value; updatePreview();">
                            </div>
                        </div>

                        <div>
                            <label for="card_bg_color" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Card Background</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="card_bg_color" id="card_bg_color" value="{{ $catalog->card_bg_color }}" class="h-10 w-14 rounded-lg bg-transparent cursor-pointer border border-slate-300">
                                <input type="text" value="{{ $catalog->card_bg_color }}" class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-mono text-slate-900" id="card_bg_color_text" onchange="document.getElementById('card_bg_color').value = this.value; updatePreview();">
                            </div>
                        </div>

                        <div>
                            <label for="text_color" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Text Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="text_color" id="text_color" value="{{ $catalog->text_color }}" class="h-10 w-14 rounded-lg bg-transparent cursor-pointer border border-slate-300">
                                <input type="text" value="{{ $catalog->text_color }}" class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-mono text-slate-900" id="text_color_text" onchange="document.getElementById('text_color').value = this.value; updatePreview();">
                            </div>
                        </div>

                        <div>
                            <label for="muted_text_color" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Muted Text Color</label>
                            <div class="flex items-center gap-2">
                                <input type="color" name="muted_text_color" id="muted_text_color" value="{{ $catalog->muted_text_color }}" class="h-10 w-14 rounded-lg bg-transparent cursor-pointer border border-slate-300">
                                <input type="text" value="{{ $catalog->muted_text_color }}" class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-mono text-slate-900" id="muted_text_color_text" onchange="document.getElementById('muted_text_color').value = this.value; updatePreview();">
                            </div>
                        </div>

                    </div>

                    <!-- Live Interactive Card Preview -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-3">
                            Live Color Preview
                        </label>
                        <div class="p-6 rounded-2xl border border-slate-200" id="color-preview" style="background: {{ $catalog->background_color }};">
                            <div class="max-w-sm p-5 rounded-xl border border-black/10 shadow-lg space-y-3" id="preview-card" style="background: {{ $catalog->card_bg_color }};">
                                <div class="flex items-center justify-between">
                                    <h3 id="preview-title" class="font-extrabold text-base" style="color: {{ $catalog->text_color }};">
                                        Special Seafood Okro & Goat Meat
                                    </h3>
                                    <span id="preview-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold text-black" style="background: {{ $catalog->primary_color }};">
                                        Featured
                                    </span>
                                </div>
                                <p id="preview-muted" class="text-xs leading-relaxed" style="color: {{ $catalog->muted_text_color }};">
                                    Fresh catch prawns, dried catfish, and tender goat meat served with hot pounded yam.
                                </p>
                                <div class="pt-2 flex items-baseline justify-between border-t border-black/10">
                                    <span class="text-[10px]" style="color: {{ $catalog->muted_text_color }};">Direct Rate</span>
                                    <span id="preview-price" class="font-black text-lg" style="color: {{ $catalog->price_color ?? $catalog->primary_color }};">
                                        ₦8,500
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Footer & Navigation Settings -->
            <div class="rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button type="button" 
                        class="section-toggle w-full px-6 py-5 flex items-center justify-between bg-slate-50/60 hover:bg-slate-100/80 transition-colors" 
                        data-target="footer-section">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-lg font-bold text-slate-900">Footer & Back Navigation</h2>
                            <p class="text-xs text-slate-500">Return links and bottom footer options</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 toggle-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="footer-section" class="section-content p-6 sm:p-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                            <input type="checkbox" name="show_back_button" value="1" {{ $catalog->show_back_button ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                            <div>
                                <span class="text-sm font-bold text-slate-900">Show "Back to Hotel Website" Button</span>
                                <span class="text-xs text-slate-500 block">Adds a prominent return button in the catalog top bar</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-amber-500 hover:bg-white transition-all shadow-2xs">
                            <input type="checkbox" name="show_footer" value="1" {{ $catalog->show_footer ? 'checked' : '' }} class="w-5 h-5 rounded text-amber-500 border-slate-300 focus:ring-amber-500">
                            <div>
                                <span class="text-sm font-bold text-slate-900">Show Bottom Footer</span>
                                <span class="text-xs text-slate-500 block">Render hotel footer at the base of catalog pages</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- 6. Custom CSS Code Editor -->
            <div class="rounded-3xl bg-white border border-slate-200 overflow-hidden shadow-xs">
                <button type="button" 
                        class="section-toggle w-full px-6 py-5 flex items-center justify-between bg-slate-50/60 hover:bg-slate-100/80 transition-colors" 
                        data-target="css-section">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-yellow-50 border border-yellow-200 text-yellow-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <h2 class="text-lg font-bold text-slate-900">Custom CSS Styles</h2>
                            <p class="text-xs text-slate-500">Inject bespoke styling into all catalog pages</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 toggle-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="css-section" class="section-content p-6 sm:p-8 space-y-2">
                    <label for="custom_css" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                        CSS Rules
                    </label>
                    <textarea name="custom_css" 
                              id="custom_css" 
                              rows="6" 
                              placeholder="/* e.g., .catalog-card { border-radius: 12px; } */" 
                              class="w-full px-4 py-3 rounded-2xl bg-white border border-slate-300 text-slate-900 font-mono text-xs focus:border-amber-500 focus:outline-none leading-relaxed shadow-2xs">{{ $catalog->custom_css }}</textarea>
                    <p class="text-[11px] text-slate-500">Injected directly into `<style>` block on `/catalog` and all sub-catalog pages.</p>
                </div>
            </div>

            <!-- Solid Bottom Save Action Bar (White Theme) -->
            <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
                <div class="text-center sm:text-left">
                    <div class="text-sm font-bold text-slate-900 flex items-center gap-2 justify-center sm:justify-start">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Publish Catalog Changes</span>
                    </div>
                    <div class="text-xs text-slate-500 mt-0.5">All updates apply instantly to the live public digital room service catalog.</div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    <a href="{{ url('/catalog') }}" 
                       target="_blank" 
                       class="px-4 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors shadow-2xs">
                        Preview Catalog ↗
                    </a>
                    <button type="submit" 
                            class="px-7 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-sm shadow-md transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Save Catalog Settings</span>
                    </button>
                </div>
            </div>

        </form>

        <!-- Floating Quick Save Pill (Always Visible on Screen, White Theme) -->
        <div class="fixed bottom-6 right-6 z-50">
            <button type="submit" 
                    form="catalog-settings-form"
                    class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-sm shadow-2xl transition-all transform hover:scale-105 cursor-pointer border-2 border-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
                <span>Save Settings</span>
            </button>
        </div>
    </div>
</div>

<style>
    .section-content {
        transition: max-height 0.3s ease-out, opacity 0.25s ease-out;
        overflow: hidden;
    }
    .section-content.collapsed {
        max-height: 0 !important;
        opacity: 0;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }
    .toggle-icon.rotated {
        transform: rotate(180deg);
    }
</style>

<script>
// Section Collapsibility with local persistence
document.querySelectorAll('.section-toggle').forEach(toggle => {
    toggle.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const content = document.getElementById(targetId);
        const icon = this.querySelector('.toggle-icon');
        
        if (content.classList.contains('collapsed')) {
            content.classList.remove('collapsed');
            content.style.maxHeight = content.scrollHeight + 'px';
            if (icon) icon.classList.remove('rotated');
            localStorage.setItem('admin_catalog_' + targetId, 'open');
        } else {
            content.classList.add('collapsed');
            content.style.maxHeight = '0px';
            if (icon) icon.classList.add('rotated');
            localStorage.setItem('admin_catalog_' + targetId, 'closed');
        }
    });
});

// Restore saved collapse states
document.querySelectorAll('.section-content').forEach(section => {
    const saved = localStorage.getItem('admin_catalog_' + section.id);
    if (saved === 'closed') {
        section.classList.add('collapsed');
        section.style.maxHeight = '0px';
        const toggle = document.querySelector(`[data-target="${section.id}"]`);
        if (toggle) {
            const icon = toggle.querySelector('.toggle-icon');
            if (icon) icon.classList.add('rotated');
        }
    } else {
        section.style.maxHeight = section.scrollHeight + 'px';
    }
});

// Sync Color inputs
document.querySelectorAll('input[type="color"]').forEach(colorInput => {
    const textInput = document.getElementById(colorInput.id + '_text');
    if (textInput) {
        colorInput.addEventListener('input', function() {
            textInput.value = this.value;
            updatePreview();
        });
    }
});

function updatePreview() {
    const preview = document.getElementById('color-preview');
    const card = document.getElementById('preview-card');
    const title = document.getElementById('preview-title');
    const muted = document.getElementById('preview-muted');
    const price = document.getElementById('preview-price');
    const badge = document.getElementById('preview-badge');
    
    if (preview) preview.style.background = document.getElementById('background_color').value;
    if (card) card.style.background = document.getElementById('card_bg_color').value;
    if (title) title.style.color = document.getElementById('text_color').value;
    if (muted) muted.style.color = document.getElementById('muted_text_color').value;
    
    const priceColor = document.getElementById('price_color').value || document.getElementById('primary_color').value;
    if (price) price.style.color = priceColor;
    if (badge) badge.style.background = document.getElementById('primary_color').value;
}
</script>
@endsection
