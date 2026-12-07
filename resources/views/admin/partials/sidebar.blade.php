<style>
    /* Responsive margin override: resets ml-64/ml-72 on tablet and mobile so content is full-width */
    @media (max-width: 1023px) {
        .ml-64, .ml-72, .lg\:ml-64, .lg\:ml-72 {
            margin-left: 0 !important;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        body {
            padding-top: 3.5rem !important;
        }
    }
</style>

<!-- Mobile & Tablet Fixed Header Bar (<1024px, Pure White Alone) -->
<div class="lg:hidden fixed top-0 left-0 right-0 h-14 bg-white/95 backdrop-blur-md border-b border-slate-200 z-40 flex items-center justify-between px-4 text-slate-900 shadow-xs">
    <div class="flex items-center gap-3">
        <button type="button" 
                onclick="toggleAdminSidebar()" 
                class="p-2 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 hover:text-slate-950 hover:bg-slate-200 transition-colors"
                aria-label="Toggle Admin Navigation">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <span class="font-black text-sm tracking-tight text-slate-900 flex items-center gap-1.5">
            VIZIT
            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 border border-amber-200">ADMIN</span>
        </span>
    </div>
    <div class="flex items-center gap-2 text-xs">
        <a href="{{ url('/catalog') }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-bold hover:text-amber-600 transition-colors">
            Catalog ↗
        </a>
        <a href="{{ url('/') }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-amber-500 text-slate-950 font-bold hover:bg-amber-400 transition-colors">
            Site ↗
        </a>
    </div>
</div>

<!-- Mobile Backdrop Overlay -->
<div id="admin-sidebar-backdrop" 
     onclick="closeAdminSidebar()" 
     class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"></div>

<!-- Main Admin Sidebar (Pure White Alone Theme) -->
<aside id="admin-sidebar" 
       class="fixed left-0 top-0 bottom-0 w-64 bg-white text-slate-800 border-r border-slate-200 shadow-sm z-50 flex flex-col transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 font-sans">
    
    <!-- Sidebar Header: Brand & Environment -->
    <div class="p-5 border-b border-slate-100 flex items-center justify-between flex-shrink-0 bg-white">
        <a href="{{ route('admin.index') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-slate-950 shadow-sm flex items-center justify-center font-black text-lg">
                V
            </div>
            <div class="flex flex-col">
                <span class="font-black text-base tracking-tight text-slate-900 flex items-center gap-1.5">
                    VIZIT
                    <span class="text-[10px] font-extrabold px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">
                        ADMIN
                    </span>
                </span>
                <span class="text-[10px] tracking-widest text-slate-400 uppercase font-bold">Management Console</span>
            </div>
        </a>

        <!-- Mobile Close Button -->
        <button type="button" 
                onclick="closeAdminSidebar()" 
                class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-900 hover:bg-slate-100 transition-colors"
                aria-label="Close Sidebar">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Quick Navigation Search Filter -->
    <div class="p-3 border-b border-slate-100 flex-shrink-0 bg-slate-50/60">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" 
                   id="admin-nav-search" 
                   oninput="filterAdminNav()"
                   placeholder="Quick jump (e.g. food, rooms, seo)..." 
                   class="w-full pl-9 pr-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 shadow-xs">
        </div>
    </div>

    <!-- Scrollable Navigation Area (White Theme) -->
    <nav id="admin-nav-menu" class="flex-1 overflow-y-auto p-3 space-y-5 custom-scrollbar text-xs">
        
        <!-- SECTION 1: OVERVIEW -->
        <div class="nav-group space-y-1">
            <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Overview</span>
            
            <a href="{{ route('admin.index') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('admin.index') ? 'bg-amber-500 text-slate-950 shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">📊</span>
                <span>Dashboard & Metrics</span>
            </a>
        </div>

        <!-- SECTION 2: HOTEL CATALOG & INVENTORY -->
        <div class="nav-group space-y-1">
            <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Hotel Catalog</span>

            <a href="{{ route('admin.room-types.index') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.room-types.*') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">🛏️</span>
                <span>Room Types (Suites)</span>
            </a>

            <a href="{{ route('admin.food-menu.index') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.food-menu.*') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">🍽️</span>
                <span>Food Menu (Dishes)</span>
            </a>

            <a href="{{ route('admin.bar-menu.index') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.bar-menu.*') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">🍸</span>
                <span>Bar Menu (Drinks)</span>
            </a>

            <a href="{{ route('admin.catalog-settings.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.catalog-settings.edit') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">📑</span>
                <span>Catalog Settings</span>
            </a>
        </div>

        <!-- SECTION 3: WEBSITE PAGE EDITORS -->
        <div class="nav-group space-y-1">
            <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Page Content Editors</span>

            <a href="{{ route('admin.home-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.home-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">🏠</span>
                <span>Home Page</span>
            </a>

            <a href="{{ route('admin.about-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.about-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">📖</span>
                <span>About Us Page</span>
            </a>

            <a href="{{ route('admin.rooms-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.rooms-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">🚪</span>
                <span>Rooms Page</span>
            </a>

            <a href="{{ route('admin.rooms-gallery-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.rooms-gallery-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">📸</span>
                <span>Rooms Gallery Page</span>
            </a>

            <a href="{{ route('admin.restaurant-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.restaurant-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">🍲</span>
                <span>Restaurant Page</span>
            </a>

            <a href="{{ route('admin.services-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.services-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">🏊</span>
                <span>Services Page</span>
            </a>

            <a href="{{ route('admin.contact-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.contact-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">📍</span>
                <span>Contact Page</span>
            </a>

            <a href="{{ route('admin.explore-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.explore-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">🧭</span>
                <span>Explore Benin Page</span>
            </a>

            <a href="{{ route('admin.tandc-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.tandc-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">📜</span>
                <span>Terms & Policies</span>
            </a>

            <a href="{{ route('admin.search-page.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-1.5 rounded-xl font-medium transition-all duration-150 {{ request()->routeIs('admin.search-page.edit') ? 'bg-amber-500/15 text-amber-800 font-extrabold border-l-3 border-amber-500' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-4 text-center">🔍</span>
                <span>Search Engine Page</span>
            </a>
        </div>

        <!-- SECTION 4: MEDIA & AUDIENCE -->
        <div class="nav-group space-y-1">
            <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Media & Audience</span>

            <a href="{{ route('admin.gallery-images.index') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.gallery-images.*') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">🖼️</span>
                <span>Media Gallery</span>
            </a>

            <a href="{{ route('admin.subscribers.index') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.subscribers.*') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">✉️</span>
                <span>Subscribers & Guests</span>
            </a>
        </div>

        <!-- SECTION 5: CONFIGURATION -->
        <div class="nav-group space-y-1">
            <span class="px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Configuration</span>

            <a href="{{ route('admin.site-settings.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.site-settings.edit') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">⚙️</span>
                <span>Site Identity & SEO</span>
            </a>

            <a href="{{ route('admin.theme-settings.edit') }}" 
               class="admin-nav-item flex items-center gap-3 px-3 py-2 rounded-xl font-semibold transition-all duration-150 {{ request()->routeIs('admin.theme-settings.edit') ? 'bg-amber-500 text-slate-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                <span class="w-5 text-center text-sm">🎨</span>
                <span>Theme & Color Styles</span>
            </a>
        </div>

    </nav>

    <!-- Sidebar Footer: Profile & External Link (White Theme) -->
    <div class="p-3.5 border-t border-slate-100 bg-slate-50/80 space-y-2.5 flex-shrink-0">
        
        <div class="grid grid-cols-2 gap-2">
            <a href="{{ url('/catalog') }}" target="_blank" class="flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 text-[11px] font-bold transition-colors border border-slate-200 shadow-2xs">
                <span>Catalog</span>
                <span>↗</span>
            </a>
            <a href="{{ url('/') }}" target="_blank" class="flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 text-[11px] font-bold transition-colors border border-slate-200 shadow-2xs">
                <span>Live Site</span>
                <span>↗</span>
            </a>
        </div>

        <div class="flex items-center justify-between pt-1">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-bold text-xs flex items-center justify-center border border-amber-300">
                    AD
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-bold text-slate-900 truncate">Admin User</span>
                    <span class="text-[10px] text-slate-500 truncate">admin@vizithotel.com</span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" 
                        class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" 
                        title="Sign Out">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>

    </div>

</aside>

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        if (sidebar && backdrop) {
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    }

    function closeAdminSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        if (sidebar) sidebar.classList.add('-translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
    }

    function filterAdminNav() {
        const query = (document.getElementById('admin-nav-search')?.value || '').toLowerCase().trim();
        const items = document.querySelectorAll('.admin-nav-item');
        const groups = document.querySelectorAll('.nav-group');

        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (query === '' || text.includes(query)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });

        // Hide empty groups when searching
        if (query !== '') {
            groups.forEach(group => {
                const visibleInGroup = group.querySelectorAll('.admin-nav-item:not([style*="display: none"])');
                if (visibleInGroup.length === 0) {
                    group.style.display = 'none';
                } else {
                    group.style.display = 'block';
                }
            });
        } else {
            groups.forEach(group => group.style.display = 'block');
        }
    }
</script>
