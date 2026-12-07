<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@php
    $theme = \App\Models\ThemeSettings::instance();
    $modalRawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $modalCleanPhone = '+' . preg_replace('/\D+/', '', $modalRawPhone);
    $modalWaPhone = preg_replace('/\D+/', '', $modalRawPhone);
    $modalEmail = $siteSettings->footer_email ?? $settings->email ?? 'reservations@Vizithotelandsuites.com';
    $modalAddress = $siteSettings->footer_address ?? '2 Namuna street off godwin abbe way, Benin City, Edo, Nigeria';
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($settings->site_name ?? config('app.name', 'Laravel')))</title>
    <meta name="description" content="@yield('meta_description', ($settings->meta_description ?? ''))">

    <!-- Zero-FOWT Instant Theme Initialization -->
    <script>
        (function() {
            try {
                const storedTheme = localStorage.getItem('vizit_theme');
                if (storedTheme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Favicon -->
    @php
        $faviconPath = $siteSettings->site_favicon ?? $siteSettings->site_logo ?? null;
        $faviconMime = 'image/x-icon';
        if ($faviconPath) {
            $ext = strtolower(pathinfo($faviconPath, PATHINFO_EXTENSION));
            $faviconMime = match($ext) {
                'png' => 'image/png',
                'jpg', 'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml',
                'webp' => 'image/webp',
                default => 'image/x-icon',
            };
        }
    @endphp
    @if($faviconPath)
    <link rel="icon" type="{{ $faviconMime }}" href="@imgUrl($faviconPath)">
    <link rel="shortcut icon" href="@imgUrl($faviconPath)">
    <link rel="apple-touch-icon" href="@imgUrl($faviconPath)">
    @else
    <link rel="icon" type="image/x-icon" href="{{ url('/favicon.ico') }}">
    @endif

    <!-- Google Fonts: Inter & Plus Jakarta Sans for Million-Dollar Cloud/SaaS Aesthetic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS with SaaS Pitch-Black & High-Contrast Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    screens: {
                        'xs': '420px',
                    },
                    colors: {
                        pitch: '#000000',
                        surface: {
                            light: '#ffffff',
                            subtle: '#fafafa',
                            cardLight: '#ffffff',
                            dark: '#050505',
                            cardDark: '#0c0c0e',
                            borderLight: '#e4e4e7',
                            borderDark: '#222226',
                        },
                        amber: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow-amber': '0 0 35px -5px rgba(245, 158, 11, 0.25)',
                        'glow-white': '0 0 30px -5px rgba(255, 255, 255, 0.15)',
                        'subtle-light': '0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05)',
                        'card-hover': '0 20px 30px -10px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                    }
                }
            }
        };
    </script>

    <!-- Legacy Asset Styles -->
    <link rel="stylesheet" href="{{ url('/assets/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ url('/assets/css/font-awesome.min.css') }}">

    <style>
        /* Modern CSS Baseline & High-Contrast Scrollbars */
        html {
            scroll-behavior: smooth;
        }
        ::selection {
            background-color: #f59e0b;
            color: #000000;
        }
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #27272a;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .dark ::-webkit-scrollbar-thumb:hover {
            background: #3f3f46;
        }

        /* Glassmorphism & Micro-Border Accents */
        .glass-panel-light {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(228, 228, 231, 0.8);
        }
        .dark .glass-panel-dark {
            background: rgba(8, 8, 10, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(39, 39, 42, 0.8);
        }

        /* Clean SaaS Grid Pattern */
        .bg-grid-pattern {
            background-size: 32px 32px;
            background-image: linear-gradient(to right, rgba(0, 0, 0, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(0, 0, 0, 0.04) 1px, transparent 1px);
        }
        .dark .bg-grid-pattern {
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
        }

        /* Dynamic Theme Variables from Database */
        :root {
            {!! $theme->getCssVariables() !!}
        }

        /* Loader & Visual Transition Effects */
        #site-page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999999;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: {{ $theme->loader_bg_color ?? '#ffffff' }};
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        #site-page-loader.loader-fade-out {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        @keyframes siteLoaderAnim {
            0% { width: 0%; left: 0; }
            50% { width: 70%; left: 20%; }
            100% { width: 100%; left: 0; }
        }
        .site-loader-bar {
            animation: siteLoaderAnim 1.2s infinite ease-in-out;
        }
        .block-revealer__element {
            background: var(--reveal-color, {{ $theme->reveal_color ?? '#e0b300' }}) !important;
        }

        {!! $theme->custom_css ?? '' !!}
    </style>

    {{-- Custom Header Code from Database --}}
    @if(!empty($siteSettings->custom_header_code))
    {!! $siteSettings->custom_header_code !!}
    @endif

    @stack('styles')
</head>
<body class="bg-white dark:bg-pitch text-zinc-900 dark:text-zinc-100 transition-colors duration-200 antialiased font-sans">
    
    <!-- ========================================================================= -->
    <!-- Loader & Visual Transition Effects (Configured via Admin Theme Settings)  -->
    <!-- ========================================================================= -->
    <div id="site-page-loader" class="site-page-loader loader">
        <div class="loader-content flex flex-col items-center justify-center p-6 text-center transform transition-all duration-500">
            @if(!empty($theme->loader_image))
                <!-- Custom Uploaded Loader Image from Theme Settings -->
                <div class="site-loader-image-wrap relative max-w-[220px] max-h-[160px] sm:max-w-[280px] sm:max-h-[200px] flex items-center justify-center mb-5">
                    <img src="@imgUrl($theme->loader_image)" 
                         alt="{{ $settings->site_name ?? 'Vizit Hotel & Suites' }}" 
                         class="max-w-full max-h-full object-contain animate-pulse rounded-2xl shadow-xs">
                </div>
            @else
                <!-- Default Luxury Monogram Animated Spinner -->
                <div class="loader__figure relative w-16 h-16 sm:w-20 sm:h-20 mb-5">
                    <div class="absolute inset-0 rounded-full border-4" style="border-color: {{ ($theme->reveal_color ?? $theme->primary_color) }}33;"></div>
                    <div class="absolute inset-0 rounded-full border-4 border-transparent animate-spin" style="border-top-color: {{ $theme->reveal_color ?? $theme->primary_color }};"></div>
                    <div class="absolute inset-2 rounded-full border-2 border-transparent animate-spin" style="border-bottom-color: {{ $theme->primary_color ?? '#d4af37' }}; animation-direction: reverse; animation-duration: 1.5s;"></div>
                    <div class="absolute inset-0 flex items-center justify-center font-serif font-black text-xl" style="color: {{ $theme->reveal_color ?? $theme->primary_color }};">
                        V
                    </div>
                </div>
            @endif

            <!-- Elegant Smooth Progress Bar in Accent / Reveal Color -->
            <div class="w-36 sm:w-44 h-1 rounded-full overflow-hidden relative shadow-2xs" style="background-color: {{ ($theme->reveal_color ?? '#e0b300') }}25;">
                <div class="site-loader-bar absolute top-0 bottom-0 left-0 rounded-full" 
                     style="background: linear-gradient(90deg, {{ $theme->primary_color ?? '#d4af37' }}, {{ $theme->reveal_color ?? '#e0b300' }});"></div>
            </div>
            
            <span class="mt-3 text-[11px] font-bold uppercase tracking-widest" style="color: {{ $theme->text_color ?? '#64748b' }};">
                {{ $settings->site_name ?? 'Vizit Hotel & Suites' }}
            </span>
        </div>
    </div>
    
    <!-- Million-Dollar Cloud/SaaS Header (hidden on catalog pages or when explicitly requested) -->
    @if(!($hideHeader ?? false) && !request()->is('catalog*'))
        @include('partials.site-header', ['theme' => $theme])
    @endif

    <!-- Main Content Area -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Million-Dollar Cloud/SaaS Footer -->
    @if(!($hideFooter ?? false) && (!request()->is('catalog*') || ($catalogSettings->show_footer ?? true)))
        @include('partials.site-footer')
    @endif

    <!-- ========================================================================= -->
    <!-- VIP Concierge Phone & WhatsApp Interactive Modal                          -->
    <!-- ========================================================================= -->
    <div id="concierge-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 bg-black/75 backdrop-blur-md transition-opacity">
        <div class="relative w-full max-w-md max-h-[92vh] overflow-y-auto rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-5 sm:p-8 shadow-2xl space-y-5 sm:space-y-6">
            <!-- Close Button -->
            <button type="button" 
                    onclick="window.closeConciergeModal()" 
                    class="absolute top-4 right-4 p-2 rounded-full text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition-colors"
                    aria-label="Close modal">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>VIP Vizit Hotline Active 24/7</span>
                </div>
                <h3 class="text-2xl font-extrabold text-zinc-950 dark:text-white" id="concierge-modal-title">
                    VIP Vizit Hotline
                </h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed" id="concierge-modal-desc">
                    Connect directly with our 24/7 hospitality desk in Benin City for immediate rates, custom requests, and reservations.
                </p>
            </div>

            <!-- Phone Number Display Card with 1-Click Copy -->
            <div class="p-4 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 flex items-center justify-between">
                <div class="space-y-0.5">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Direct Hotline</div>
                    <div class="text-lg font-black text-zinc-950 dark:text-white select-all" id="concierge-phone-display">
                        {{ $modalRawPhone }}
                    </div>
                </div>
                <button type="button" 
                        onclick="window.copyPhoneNumber()" 
                        id="copy-phone-btn"
                        class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-zinc-200 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 hover:bg-amber-500 hover:text-black transition-colors">
                    Copy
                </button>
            </div>

            <!-- Direct Action Channels -->
            <div class="space-y-2.5">
                <!-- Direct Dial Link -->
                <a href="tel:{{ $modalCleanPhone }}" 
                   class="w-full py-3.5 px-4 rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 font-bold text-xs flex items-center justify-center gap-2 shadow-md transition-all">
                    <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>Call Phone: {{ $modalRawPhone }}</span>
                </a>

                <!-- WhatsApp Link -->
                <a href="https://wa.me/{{ $modalWaPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to make an inquiry.') }}" 
                   id="concierge-wa-link"
                   target="_blank" 
                   class="w-full py-3.5 px-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 font-bold text-xs flex items-center justify-center gap-2 transition-all">
                    <span>💬 Chat on WhatsApp (Instant Reply)</span>
                </a>

                <!-- Email Link -->
                <a href="mailto:{{ $modalEmail }}?subject=VIP%20Reservation%20Inquiry%20-%20Vizit%20Hotel" 
                   class="w-full py-3 px-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-amber-500 text-zinc-700 dark:text-zinc-300 font-semibold text-xs flex items-center justify-center gap-2 transition-all">
                    <span>✉ Email: {{ $modalEmail }}</span>
                </a>
            </div>

            <div class="text-[11px] text-center text-zinc-500 dark:text-zinc-400">
                {{ $modalAddress }}
            </div>
        </div>
    </div>

    <!-- Global Theme Switcher & Concierge Scripts -->
    <script>
        // Theme Switcher
        window.toggleTheme = function() {
            const html = document.documentElement;
            const willBeDark = !html.classList.contains('dark');
            
            if (willBeDark) {
                html.classList.add('dark');
                try { localStorage.setItem('vizit_theme', 'dark'); } catch(e) {}
            } else {
                html.classList.remove('dark');
                try { localStorage.setItem('vizit_theme', 'light'); } catch(e) {}
            }

            document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
                const sunIcon = btn.querySelector('.icon-sun');
                const moonIcon = btn.querySelector('.icon-moon');
                if (sunIcon && moonIcon) {
                    if (willBeDark) {
                        sunIcon.classList.remove('hidden');
                        moonIcon.classList.add('hidden');
                    } else {
                        sunIcon.classList.add('hidden');
                        moonIcon.classList.remove('hidden');
                    }
                }
            });

            window.dispatchEvent(new CustomEvent('themeChanged', { detail: { isDark: willBeDark } }));
        };

        // Concierge Modal Controls
        window.openConciergeModal = function(title, customDesc) {
            const modal = document.getElementById('concierge-modal');
            if (!modal) return;
            if (title) {
                const titleEl = document.getElementById('concierge-modal-title');
                if (titleEl) titleEl.textContent = title;
                const waLink = document.getElementById('concierge-wa-link');
                if (waLink) {
                    waLink.href = 'https://wa.me/{{ $modalWaPhone }}?text=' + encodeURIComponent('Hello Vizit Hotel VIP Desk, I would like to inquire about: ' + title);
                }
            }
            if (customDesc) {
                const descEl = document.getElementById('concierge-modal-desc');
                if (descEl) descEl.textContent = customDesc;
            }
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        window.closeConciergeModal = function() {
            const modal = document.getElementById('concierge-modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        };

        window.copyPhoneNumber = function() {
            const phone = '{{ $modalRawPhone }}';
            navigator.clipboard.writeText(phone).then(() => {
                const btn = document.getElementById('copy-phone-btn');
                if (btn) {
                    const originalText = btn.textContent;
                    btn.textContent = '✓ Copied!';
                    btn.classList.add('bg-emerald-500', 'text-white');
                    setTimeout(() => {
                        btn.textContent = originalText;
                        btn.classList.remove('bg-emerald-500', 'text-white');
                    }, 2000);
                }
            }).catch(() => {
                prompt('Copy phone number:', phone);
            });
        };

        // Close on backdrop click & Escape key
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('concierge-modal');
            if (modal && e.target === modal) {
                window.closeConciergeModal();
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.closeConciergeModal();
            }
        });

        // Global intercept for all tel: links so desktop browsers trigger the luxury modal instead of dead clicks!
        document.addEventListener('click', function(e) {
            const telLink = e.target.closest('a[href^="tel:"], button[data-concierge], .concierge-trigger');
            if (telLink) {
                const isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
                // On desktop computers (or whenever requested), open the VIP modal!
                if (!isMobileDevice || telLink.hasAttribute('data-open-modal') || telLink.classList.contains('concierge-trigger')) {
                    e.preventDefault();
                    const subject = telLink.getAttribute('data-suite-title') || telLink.getAttribute('title') || 'VIP Vizit Hotline';
                    window.openConciergeModal(subject);
                }
            }
        });

        // Initialize toggle button icons on load
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
                const sunIcon = btn.querySelector('.icon-sun');
                const moonIcon = btn.querySelector('.icon-moon');
                if (sunIcon && moonIcon) {
                    if (isDark) {
                        sunIcon.classList.remove('hidden');
                        moonIcon.classList.add('hidden');
                    } else {
                        sunIcon.classList.add('hidden');
                        moonIcon.classList.remove('hidden');
                    }
                }
            });
        });

        // Smooth scroll helper
        window.scrollToElement = function(id) {
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        };

        // =========================================================================
        // Loader & Visual Transition Effects Handling
        // =========================================================================
        window.REVEAL_COLOR = "{{ $theme->reveal_color ?? '#e0b300' }}";

        function dismissSiteLoader() {
            const loader = document.getElementById('site-page-loader');
            if (loader && !loader.classList.contains('loader-fade-out')) {
                loader.classList.add('loader-fade-out');
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 520);
            }
        }

        // Dismiss when window load finishes
        if (document.readyState === 'complete') {
            setTimeout(dismissSiteLoader, 400);
        } else {
            window.addEventListener('load', function() {
                setTimeout(dismissSiteLoader, 450);
            });
        }

        // Failsafe timeout so slow connections or blocked assets never freeze the page
        setTimeout(dismissSiteLoader, 2500);
    </script>

    @stack('scripts')

    {{-- Custom Footer Code from Database --}}
    @if(!empty($siteSettings->custom_footer_code))
    {!! $siteSettings->custom_footer_code !!}
    @endif
</body>
</html>
