@php
    $catSettings = $catalogSettings ?? \App\Models\CatalogSettings::instance();
    $catSite = $siteSettings ?? \App\Models\SiteSettings::first();
    $catWeb = $settings ?? \App\Models\WebsiteSettings::getSettings();

    $phone = $catSite->header_phone ?? $catWeb->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $phone);
    $email = $catSite->footer_email ?? $catWeb->email ?? 'reservations@vizithotelsuites.com';
    $address = $catSite->footer_address ?? '2 Namuna Street, Off Godwin Abbe Way, Benin City, Edo, Nigeria';
    $logo = $catSite->site_logo ? \App\Helpers\ImageHelper::url($catSite->site_logo) : url('/assets/img/logo.png');
@endphp

<!-- Dynamic Custom Styles from Admin Catalog Settings -->
<style>
    :root {
        --cat-primary: {{ $catSettings->primary_color ?? '#b59f6a' }};
        --cat-price: {{ $catSettings->price_color ?? $catSettings->primary_color ?? '#b59f6a' }};
    }
    .cat-accent-text { color: var(--cat-primary) !important; }
    .cat-accent-bg { background-color: var(--cat-primary) !important; }
    .cat-accent-border { border-color: var(--cat-primary) !important; }
    .cat-price-text { color: var(--cat-price) !important; }

    @if(!empty($catSettings->custom_css))
        {!! $catSettings->custom_css !!}
    @endif
</style>

<!-- Dedicated In-Room Guest Catalog Header Strip -->
<header class="w-full sticky top-0 z-50 bg-white/95 dark:bg-pitch/95 backdrop-blur-xl border-b border-zinc-200/80 dark:border-zinc-800/80 shadow-sm transition-colors duration-200">
    
    <!-- Optional Micro Contact Bar (Configurable in Admin) -->
    @if($catSettings->show_contact_bar && ($catSettings->show_phone || $catSettings->show_email || $catSettings->show_address || $catSettings->show_website))
    <div class="border-b border-zinc-200/60 dark:border-zinc-800/60 bg-zinc-50 dark:bg-zinc-950/80 py-1.5 px-4 text-[11px] text-zinc-600 dark:text-zinc-400">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-4">
                @if($catSettings->show_phone)
                <a href="tel:+{{ $cleanPhone }}" class="inline-flex items-center gap-1.5 hover:text-amber-500 font-medium transition-colors">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ $phone }}</span>
                </a>
                @endif

                @if($catSettings->show_email)
                <a href="mailto:{{ $email }}" class="hidden sm:inline-flex items-center gap-1.5 hover:text-amber-500 font-medium transition-colors">
                    <svg class="w-3.5 h-3.5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>{{ $email }}</span>
                </a>
                @endif

                @if($catSettings->show_address)
                <span class="hidden md:inline-flex items-center gap-1.5 text-zinc-500">
                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ $address }}</span>
                </span>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>24/7 Digital Room Service</span>
                </span>
                @if($catSettings->show_website)
                <a href="{{ url('/') }}" class="text-zinc-500 dark:text-zinc-400 hover:text-amber-500 dark:hover:text-amber-400 font-bold transition-colors">
                    Hotel Portal ↗
                </a>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Main Catalog Brand Strip -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-3">
        
        <!-- Left: Hotel Logo & Catalog Identification -->
        <div class="flex items-center gap-3">
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-2.5 group">
                <img src="{{ $logo }}" 
                     alt="{{ $catSite->site_name ?? 'Vizit Hotel' }}" 
                     class="h-9 sm:h-10 w-auto object-contain rounded-lg transition-transform duration-200 group-hover:scale-105">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-base sm:text-lg tracking-tight text-zinc-950 dark:text-white">
                            {{ $catSite->site_name ?? 'VIZIT' }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                            Catalog
                        </span>
                    </div>
                    <div class="text-[10px] font-semibold text-zinc-500 dark:text-zinc-400 tracking-wider uppercase -mt-0.5">
                        In-Room Dining & Bar
                    </div>
                </div>
            </a>
        </div>

        <!-- Center: Quick Nav Pills (Desktop) -->
        <nav class="hidden md:flex items-center gap-1 p-1 rounded-full bg-zinc-100/80 dark:bg-zinc-900/80 border border-zinc-200/80 dark:border-zinc-800 text-xs font-semibold">
            <a href="{{ route('catalog.index') }}" 
               class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('catalog.index') ? 'bg-white dark:bg-zinc-800 text-zinc-950 dark:text-white shadow-xs font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white' }}">
                All Offerings
            </a>
            @if($catSettings->show_food_section)
            <a href="{{ route('catalog.food') }}" 
               class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('catalog.food*') ? 'bg-white dark:bg-zinc-800 text-zinc-950 dark:text-white shadow-xs font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white' }}">
                🍽️ Food
            </a>
            @endif
            @if($catSettings->show_drinks_section)
            <a href="{{ route('catalog.drinks') }}" 
               class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('catalog.drinks*') ? 'bg-white dark:bg-zinc-800 text-zinc-950 dark:text-white shadow-xs font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white' }}">
                🍸 Drinks
            </a>
            @endif
            @if($catSettings->show_rooms_section)
            <a href="{{ route('catalog.rooms') }}" 
               class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('catalog.rooms*') ? 'bg-white dark:bg-zinc-800 text-zinc-950 dark:text-white shadow-xs font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white' }}">
                🛏️ Suites
            </a>
            @endif
        </nav>

        <!-- Right: Actions (Back Button, Dark Toggle, Hotline, QR) -->
        <div class="flex items-center gap-2 sm:gap-2.5">
            
            <!-- Back to Hotel Website Button (Controlled by Admin Catalog Settings) -->
            @if($catSettings->show_back_button)
            <a href="{{ url('/') }}" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-full bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-900 dark:hover:bg-zinc-800 border border-zinc-200/80 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 font-bold text-xs transition-colors shadow-xs">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="hidden sm:inline">Hotel Website</span>
            </a>
            @endif

            <!-- QR Code Button (Controlled by Admin Catalog Settings) -->
            @if($catSettings->show_qrcode_tab)
            <button type="button" 
                    onclick="typeof openQrModal === 'function' ? openQrModal() : window.location.href='{{ route('catalog.qrcode') }}'"
                    class="p-2 sm:px-3 sm:py-2 rounded-full bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-900 dark:hover:bg-zinc-800 border border-zinc-200/80 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 text-xs font-bold transition-colors inline-flex items-center gap-1.5"
                    title="Room Service Desk QR Code">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                <span class="hidden md:inline">Desk QR</span>
            </button>
            @endif

            <!-- Dark / Pitch Mode Switcher -->
            <button type="button" 
                    id="catalog-theme-toggle" 
                    onclick="toggleCatalogTheme()" 
                    class="p-2 sm:p-2.5 rounded-full bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-900 dark:hover:bg-zinc-800 border border-zinc-200/80 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 transition-colors"
                    aria-label="Toggle theme">
                <svg id="catalog-theme-moon" class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <svg id="catalog-theme-sun" class="w-4 h-4 block dark:hidden text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </button>

            <!-- Room Service Hotline Interceptor -->
            <button type="button" 
                    onclick="typeof window.openHotlineModal === 'function' ? window.openHotlineModal() : window.location.href='tel:+{{ $cleanPhone }}'"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 font-bold text-xs shadow-sm hover:opacity-90 transition-opacity">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>Call Hotline</span>
            </button>
        </div>
    </div>
</header>

<script>
    function toggleCatalogTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        try {
            localStorage.setItem('vizit_theme', isDark ? 'dark' : 'light');
        } catch(e) {}
    }
</script>
