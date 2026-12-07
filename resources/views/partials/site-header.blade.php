@php
    $themeSettings = $theme ?? \App\Models\ThemeSettings::instance();
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 810 000 0000';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $siteName = $siteSettings->site_name ?? $settings->site_name ?? 'Vizit Hotel & Suites';

    // Parse dynamic header menu from Site Settings
    $rawHeaderMenu = !empty($siteSettings->header_menu) ? json_decode($siteSettings->header_menu, true) : null;
    if (empty($rawHeaderMenu) || !is_array($rawHeaderMenu)) {
        $rawHeaderMenu = [
            ['label' => 'Home', 'url' => '/', 'submenu' => []],
            ['label' => 'About Us', 'url' => '/about', 'submenu' => []],
            ['label' => 'Rooms', 'url' => '/rooms', 'submenu' => [
                ['label' => 'Our Rooms', 'url' => '/rooms'],
                ['label' => 'Our Gallery', 'url' => '/gallery'],
            ]],
            ['label' => 'Our Services', 'url' => '#', 'submenu' => [
                ['label' => 'Explore Gallery', 'url' => '/explore'],
                ['label' => 'Search Availability', 'url' => '/search'],
                ['label' => 'Terms & Conditions', 'url' => '/terms-conditions'],
                ['label' => 'Hotel Services', 'url' => '/services'],
                ['label' => 'Restaurant & Lounge', 'url' => '/restaurant'],
            ]],
            ['label' => 'Contact', 'url' => '/contact', 'submenu' => []],
            ['label' => 'Book Now', 'url' => '/search', 'highlight' => '1', 'submenu' => []],
        ];
    }

    // Active link matcher helper
    $isUrlActive = function($url) {
        if (empty($url) || $url === '#') return false;
        $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
        if ($path === '') {
            return request()->is('/') || request()->routeIs('home');
        }
        return request()->is($path) || request()->is($path . '/*');
    };

    // Separate highlight CTA item from standard menu
    $ctaItem = collect($rawHeaderMenu)->first(function($item) {
        return !empty($item['highlight']);
    });
    $ctaLabel = $ctaItem['label'] ?? 'Reserve a Suite';
    $ctaUrl = $ctaItem['url'] ?? route('search');

    $navItems = collect($rawHeaderMenu)->reject(function($item) {
        return !empty($item['highlight']);
    })->values()->all();
@endphp

<!-- Top Micro-Ribbon -->
<div class="border-b border-zinc-200/70 dark:border-zinc-800/80 bg-zinc-50/90 dark:bg-[#090a0b] text-xs font-medium text-zinc-600 dark:text-zinc-400 py-2 px-4 sm:px-6 lg:px-8 transition-colors">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-4 flex-shrink-0">
            <a href="tel:{{ $cleanPhone }}" onclick="window.openHotlineModal(); return false;" class="flex items-center gap-2 hover:text-amber-600 dark:hover:text-amber-400 transition-colors whitespace-nowrap cursor-pointer group" title="Open VIP Vizit Hotline">
                <span class="w-5 h-5 rounded-full bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </span>
                <span class="font-medium tracking-tight">{{ $rawPhone }}</span>
            </a>
            <span class="hidden sm:inline-block text-zinc-300 dark:text-zinc-700">/</span>
            <span class="hidden sm:flex items-center gap-2 text-zinc-500 dark:text-zinc-400 whitespace-nowrap text-[11px] tracking-wide">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span>Benin City, Edo State, Nigeria</span>
            </span>
        </div>

        <div class="flex items-center gap-4 flex-shrink-0">
            <span class="hidden md:inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-600 dark:text-amber-400 tracking-wider uppercase whitespace-nowrap">
                <span>✦</span> Best Rates Guaranteed Direct
            </span>
            <div class="hidden sm:flex items-center gap-3 border-l border-zinc-200 dark:border-zinc-800 pl-3">
                @if($siteSettings->social_booking ?? null)
                <a href="{{ $siteSettings->social_booking }}" target="_blank" class="hover:text-amber-500 transition-colors text-[11px] font-medium whitespace-nowrap">Booking.com</a>
                @endif
                @if($siteSettings->social_instagram ?? $settings->instagram_url ?? null)
                <a href="{{ $siteSettings->social_instagram ?? $settings->instagram_url }}" target="_blank" class="hover:text-amber-500 transition-colors text-[11px] font-medium whitespace-nowrap">Instagram</a>
                @endif
                @if($siteSettings->social_tiktok ?? null)
                <a href="{{ $siteSettings->social_tiktok }}" target="_blank" class="hover:text-amber-500 transition-colors text-[11px] font-medium whitespace-nowrap">TikTok</a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Main Classic 5-Star Luxury Sticky Navigation Header -->
<header class="sticky top-0 z-50 w-full backdrop-blur-xl bg-white/95 dark:bg-[#0c0d0f]/95 border-b border-zinc-200/80 dark:border-zinc-800/80 shadow-xs transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 lg:h-22">
            
            <!-- Brand Logo & Haute Typography -->
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 group flex-shrink-0">
                @if(!empty($siteSettings->site_logo))
                <div class="relative flex-shrink-0">
                    <img src="@imgUrl($siteSettings->site_logo)" alt="{{ $siteName }}" class="h-11 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </div>
                @endif
                <div class="flex flex-col flex-shrink-0">
                    <span class="font-extrabold text-xl tracking-tight text-zinc-950 dark:text-white flex items-center gap-2 whitespace-nowrap">
                        <span>VIZIT</span>
                        <span class="text-[10px] font-bold tracking-widest text-amber-600 dark:text-amber-400 px-2 py-0.5 rounded border border-amber-500/30 bg-amber-500/10 dark:bg-amber-500/20">HOTEL</span>
                    </span>
                    <span class="text-[9.5px] sm:text-[10px] tracking-[0.26em] font-semibold text-zinc-500 dark:text-zinc-400 uppercase whitespace-nowrap">
                        & Suites • Benin City
                    </span>
                </div>
            </a>

            <!-- Dynamic Settings Navigation Links with Luxury Submenus (lg:flex 1024px+) -->
            <nav class="hidden lg:flex items-center gap-6 xl:gap-8 flex-shrink-0">
                @foreach($navItems as $item)
                    @php
                        $hasSubmenu = !empty($item['submenu']) && is_array($item['submenu']) && count($item['submenu']) > 0;
                        $itemUrl = $item['url'] ?? '#';
                        $isActive = $isUrlActive($itemUrl);

                        if (!$isActive && $hasSubmenu) {
                            foreach ($item['submenu'] as $sub) {
                                if ($isUrlActive($sub['url'] ?? '')) {
                                    $isActive = true;
                                    break;
                                }
                            }
                        }
                    @endphp

                    @if($hasSubmenu)
                    <!-- Dropdown Menu Item -->
                    <div class="relative group/nav py-7 flex items-center">
                        <a href="{{ $itemUrl !== '#' ? $itemUrl : 'javascript:void(0)' }}" 
                           class="relative py-1 flex items-center gap-1.5 text-[13px] font-semibold uppercase tracking-wider transition-colors duration-200 whitespace-nowrap cursor-pointer group {{ $isActive ? 'text-amber-600 dark:text-amber-400 font-bold' : 'text-zinc-700 dark:text-zinc-300 hover:text-amber-600 dark:hover:text-amber-400' }}">
                            <span>{{ $item['label'] }}</span>
                            <!-- Animated Chevron -->
                            <svg class="w-3.5 h-3.5 text-zinc-400 group-hover/nav:text-amber-500 transition-transform duration-200 group-hover/nav:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                            @if($isActive)
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] bg-gradient-to-r from-amber-500 to-amber-600 rounded-full shadow-[0_0_8px_rgba(245,158,11,0.5)]"></span>
                            @else
                            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-amber-500 rounded-full group-hover:w-full transition-all duration-300"></span>
                            @endif
                        </a>

                        <!-- Luxury Submenu Dropdown Popover -->
                        <div class="invisible opacity-0 group-hover/nav:visible group-hover/nav:opacity-100 transition-all duration-200 ease-out transform translate-y-2 group-hover/nav:translate-y-0 absolute top-full left-0 min-w-[230px] z-50 pointer-events-none group-hover/nav:pointer-events-auto">
                            <div class="rounded-2xl border border-zinc-200/90 dark:border-zinc-800 bg-white/95 dark:bg-[#111215]/95 backdrop-blur-2xl shadow-xl shadow-black/10 dark:shadow-black/50 p-2 space-y-1">
                                @foreach($item['submenu'] as $subItem)
                                    @php
                                        $subUrl = $subItem['url'] ?? '#';
                                        $isSubActive = $isUrlActive($subUrl);
                                    @endphp
                                    <a href="{{ $subUrl }}" 
                                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold tracking-wide transition-all group/sub {{ $isSubActive ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800/80 hover:text-amber-600 dark:hover:text-amber-400' }}">
                                        <span>{{ $subItem['label'] }}</span>
                                        @if($isSubActive)
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        @else
                                        <span class="text-zinc-400 group-hover/sub:text-amber-500 text-[10px] transition-colors">→</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Standard Direct Menu Item -->
                    <div class="relative py-7 flex items-center">
                        <a href="{{ $itemUrl }}" 
                           class="relative py-1 text-[13px] font-semibold uppercase tracking-wider transition-colors duration-200 whitespace-nowrap group {{ $isActive ? 'text-amber-600 dark:text-amber-400 font-bold' : 'text-zinc-700 dark:text-zinc-300 hover:text-amber-600 dark:hover:text-amber-400' }}">
                            <span>{{ $item['label'] }}</span>
                            @if($isActive)
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] bg-gradient-to-r from-amber-500 to-amber-600 rounded-full shadow-[0_0_8px_rgba(245,158,11,0.5)]"></span>
                            @else
                            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-amber-500 rounded-full group-hover:w-full transition-all duration-300"></span>
                            @endif
                        </a>
                    </div>
                    @endif
                @endforeach
            </nav>

            <!-- Action Area: Theme Switcher, Concierge Hotline & Reserve Button -->
            <div class="flex items-center gap-2.5 sm:gap-3.5 flex-shrink-0">
                
                <!-- Instant Theme Toggle Button (Light <-> Pitch-Black Dark) -->
                <button type="button" 
                        onclick="window.toggleTheme()" 
                        class="theme-toggle-btn relative w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/90 text-zinc-700 dark:text-zinc-200 hover:border-amber-500/50 hover:text-amber-500 hover:bg-white dark:hover:bg-zinc-800 transition-all duration-200 shadow-2xs group flex items-center justify-center flex-shrink-0"
                        title="Toggle Light / Pitch-Black Dark Mode"
                        aria-label="Toggle theme">
                    <!-- Sun Icon (visible in dark mode) -->
                    <svg class="icon-sun w-4 h-4 text-amber-400 transition-transform duration-300 group-hover:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <!-- Moon Icon (visible in light mode) -->
                    <svg class="icon-moon w-4 h-4 text-zinc-700 transition-transform duration-300 group-hover:-rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- VIP Vizit Hotline Pill (Extra wide 2xl screens) -->
                <a href="tel:{{ $cleanPhone }}" onclick="window.openHotlineModal(); return false;" title="VIP Vizit Hotline" class="hidden 2xl:flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:text-amber-600 dark:hover:text-amber-400 rounded-full border border-zinc-200/80 dark:border-zinc-800 hover:border-amber-500/40 bg-zinc-50/60 dark:bg-zinc-900/60 transition-all flex-shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span class="tracking-wide">VIP Concierge</span>
                </a>

                <!-- VIP Vizit Hotline Icon Button (Tablet / Smaller Desktop sm:flex 2xl:hidden) -->
                <a href="tel:{{ $cleanPhone }}" onclick="window.openHotlineModal(); return false;" title="VIP Vizit Hotline: {{ $rawPhone }}" class="hidden sm:flex 2xl:hidden w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/90 text-amber-500 hover:border-amber-500 hover:bg-amber-500/10 transition-all duration-200 shadow-2xs items-center justify-center flex-shrink-0 cursor-pointer" aria-label="VIP Vizit Hotline">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </a>

                <!-- Haute 5-Star Gold Reserve CTA Button (from Header Menu settings) -->
                <a href="{{ $ctaUrl }}" 
                   class="relative group inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 text-xs font-bold uppercase tracking-wider rounded-full bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 hover:from-amber-600 hover:to-amber-800 text-white shadow-[0_4px_14px_0_rgba(217,119,6,0.35)] hover:shadow-[0_6px_20px_rgba(217,119,6,0.45)] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex-shrink-0">
                    <span class="hidden xs:inline">{{ ucwords($ctaLabel) }}</span>
                    <span class="xs:hidden">Book</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>

                <!-- Mobile & Tablet Menu Button (lg:hidden) -->
                <button type="button" 
                        onclick="window.toggleMobileDrawer()"
                        class="lg:hidden w-10 h-10 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 hover:text-amber-600 dark:hover:text-amber-400 hover:border-amber-500/40 bg-zinc-50 dark:bg-zinc-900 transition-colors flex items-center justify-center flex-shrink-0"
                        aria-label="Toggle navigation menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile & Tablet Luxury Navigation Drawer (lg:hidden) -->
    <div id="mobile-drawer" class="hidden lg:hidden border-t border-zinc-200 dark:border-zinc-800 bg-white/95 dark:bg-[#0c0d0f]/95 backdrop-blur-2xl px-4 sm:px-6 pt-4 pb-8 space-y-3 transition-all duration-300 shadow-2xl">
        <div class="space-y-1.5">
            @foreach($navItems as $mobileIndex => $item)
                @php
                    $hasSubmenu = !empty($item['submenu']) && is_array($item['submenu']) && count($item['submenu']) > 0;
                    $itemUrl = $item['url'] ?? '#';
                    $isActive = $isUrlActive($itemUrl);

                    if (!$isActive && $hasSubmenu) {
                        foreach ($item['submenu'] as $sub) {
                            if ($isUrlActive($sub['url'] ?? '')) {
                                $isActive = true;
                                break;
                            }
                        }
                    }
                @endphp

                @if($hasSubmenu)
                <!-- Mobile Accordion Menu Item -->
                <div class="rounded-xl border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden bg-zinc-50/50 dark:bg-zinc-900/40">
                    <button type="button" 
                            onclick="window.toggleMobileSubmenu('mob-sub-{{ $mobileIndex }}', this)" 
                            class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold transition-colors {{ $isActive ? 'text-amber-600 dark:text-amber-400' : 'text-zinc-700 dark:text-zinc-300' }}">
                        <span>{{ $item['label'] }}</span>
                        <svg class="mob-chevron w-4 h-4 text-zinc-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="mob-sub-{{ $mobileIndex }}" class="hidden px-3 pb-3 pt-1 space-y-1 border-t border-zinc-200/60 dark:border-zinc-800/60 bg-white/60 dark:bg-zinc-900/60">
                        @if($itemUrl !== '#' && !empty($itemUrl))
                        <a href="{{ $itemUrl }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-semibold text-zinc-600 dark:text-zinc-400 hover:text-amber-500">
                            <span>Overview ({{ $item['label'] }})</span>
                            <span class="text-xs text-zinc-400">→</span>
                        </a>
                        @endif
                        @foreach($item['submenu'] as $subItem)
                            @php
                                $subUrl = $subItem['url'] ?? '#';
                                $isSubActive = $isUrlActive($subUrl);
                            @endphp
                            <a href="{{ $subUrl }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-semibold transition-colors {{ $isSubActive ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'text-zinc-600 dark:text-zinc-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/50' }}">
                                <span>{{ $subItem['label'] }}</span>
                                <span class="text-xs text-zinc-400">→</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @else
                <!-- Mobile Single Link Item -->
                <a href="{{ $itemUrl }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ $isActive ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20' : 'text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-900 border border-transparent' }}">
                    <span>{{ $item['label'] }}</span>
                    <span class="text-xs text-zinc-400">→</span>
                </a>
                @endif
            @endforeach
        </div>

        <!-- Quick VIP Action Bar in Drawer -->
        <div class="pt-3 border-t border-zinc-200 dark:border-zinc-800 space-y-2">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <a href="tel:{{ $cleanPhone }}" onclick="window.openHotlineModal(); return false;" title="VIP Vizit Hotline" class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 hover:bg-amber-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>VIP Hotline: {{ $rawPhone }}</span>
                </a>
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to inquire about reservations.') }}" 
                   target="_blank"
                   class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20 transition-all">
                    <span>💬 WhatsApp Concierge</span>
                </a>
            </div>

            <a href="{{ $ctaUrl }}" 
               class="w-full py-3.5 px-4 rounded-xl text-xs font-bold uppercase tracking-wider bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 text-white text-center block shadow-lg shadow-amber-500/20">
                {{ $ctaLabel }} →
            </a>
        </div>
    </div>
</header>

<script>
    window.toggleMobileDrawer = function() {
        const drawer = document.getElementById('mobile-drawer');
        if (drawer) {
            drawer.classList.toggle('hidden');
        }
    };

    window.toggleMobileSubmenu = function(subId, btn) {
        const sub = document.getElementById(subId);
        if (sub) {
            sub.classList.toggle('hidden');
            const chevron = btn.querySelector('.mob-chevron');
            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        }
    };
</script>
