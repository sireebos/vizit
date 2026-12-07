<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Engine — {{ config('app.name', 'Vizit Hotel & Suites') }}</title>

    <!-- Typography: Inter + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pitch: '#000000',
                        gold: { 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706' }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Pure White Alone Admin Theme */
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Responsive margin-left override for mobile & tablet screens (<1024px) */
        @media (max-width: 1023px) {
            .ml-64, .ml-72, .lg\:ml-64, .lg\:ml-72 {
                margin-left: 0 !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
        }

        /* Modern subtle card styling */
        .card-shadow {
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.04);
            transition: all 0.2s ease;
        }
        .card-shadow:hover {
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.06), 0 2px 4px -2px rgba(15, 23, 42, 0.04);
        }

        /* Clean Light Scrollbar */
        .custom-scrollbar::-webkit-scrollbar,
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track,
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb,
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover,
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Admin Form Field Enhancements (Crisp Pure White Inputs) */
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="date"], input[type="url"], textarea, select {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-radius: 0.75rem !important;
            border: 1px solid #cbd5e1 !important;
            transition: all 0.2s ease !important;
            font-size: 0.875rem !important;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus, input[type="number"]:focus, input[type="date"]:focus, input[type="url"]:focus, textarea:focus, select:focus {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15) !important;
            outline: none !important;
        }

        /* Clean Floating Scroll Buttons (White Theme) */
        .admin-scroll-buttons {
            position: fixed;
            right: 20px;
            bottom: 24px;
            z-index: 40;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .admin-scroll-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            transition: all 0.2s ease;
        }
        .admin-scroll-btn:hover {
            background-color: #f59e0b;
            color: #000000;
            border-color: #f59e0b;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.25);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col bg-slate-50 text-slate-900">

    <div id="app" x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col">
        
        <!-- Admin Top Navigation Bar (Pure White Alone) -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-xl border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between lg:pl-72 transition-all">
            <div class="flex items-center gap-3">
                <!-- Hamburger Button (Mobile & Tablet) -->
                <button type="button" 
                        onclick="if (typeof toggleAdminSidebar === 'function') { toggleAdminSidebar(); } else { window.dispatchEvent(new CustomEvent('toggle-sidebar')); }"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 transition-colors"
                        aria-label="Toggle Navigation Sidebar">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Breadcrumb Title -->
                <div class="flex items-center gap-2 text-xs">
                    <span class="font-bold text-slate-400 uppercase tracking-wider hidden sm:inline-block">Vizit Console</span>
                    <span class="text-slate-300 hidden sm:inline-block">•</span>
                    <span class="font-extrabold text-slate-800 text-sm">
                        {{ config('app.name', 'Vizit Hotel & Suites') }}
                    </span>
                </div>
            </div>

            <!-- Top Actions -->
            <div class="flex items-center gap-2 sm:gap-4">
                
                <!-- Live Server Indicator -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>System Online</span>
                </div>

                <!-- Digital Room Service Catalog Link -->
                <a href="{{ url('/catalog') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-amber-500 bg-white text-xs font-bold text-slate-700 hover:text-amber-600 transition-all shadow-xs">
                    <span>Digital Catalog</span>
                    <span class="text-[10px]">↗</span>
                </a>

                <!-- View Website Link -->
                <a href="{{ url('/') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-amber-500 bg-white text-xs font-bold text-slate-700 hover:text-amber-600 transition-all shadow-xs">
                    <span>Live Site</span>
                    <span class="text-[10px]">↗</span>
                </a>

                <!-- User Profile Pill -->
                <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-700 font-extrabold text-xs flex items-center justify-center border border-amber-500/30">
                        AD
                    </div>
                    <span class="hidden sm:inline-block text-xs font-bold text-slate-800">
                        Admin User
                    </span>
                </div>

            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 w-full">
            @yield('content')
        </main>

    </div>

    <!-- Scroll to Top / Bottom -->
    <div class="admin-scroll-buttons">
        <button class="admin-scroll-btn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" title="Scroll to Top">
            <i class="fas fa-arrow-up"></i>
        </button>
        <button class="admin-scroll-btn" onclick="window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' })" title="Scroll to Bottom">
            <i class="fas fa-arrow-down"></i>
        </button>
    </div>

    @stack('scripts')
</body>
</html>
