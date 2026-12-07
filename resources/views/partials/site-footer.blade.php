@php
    $siteName = $siteSettings->site_name ?? $settings->site_name ?? 'Vizit Hotel & Suites';
    $rawPhone = $siteSettings->footer_phone ?? $siteSettings->header_phone ?? $settings->phone ?? '+234 810 000 0000';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $email = $siteSettings->footer_email ?? $settings->email ?? 'info@vizithotelsuites.com';
    $address = $siteSettings->footer_address ?? $settings->address ?? 'Benin City, Edo State, Nigeria';
    $checkIn = $siteSettings->check_in_time ?? $settings->check_in_time ?? '14:00 PM';
    $checkOut = $siteSettings->check_out_time ?? $settings->check_out_time ?? '11:00 AM';
@endphp

<footer class="border-t border-zinc-200 dark:border-zinc-900 bg-zinc-50/60 dark:bg-pitch text-zinc-600 dark:text-zinc-400 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-12">
            
            <!-- Col 1 & 2: Brand & Hospitality Statement -->
            <div class="lg:col-span-2 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    @if(!empty($siteSettings->site_logo))
                    <img src="@imgUrl($siteSettings->site_logo)" alt="{{ $siteName }}" class="h-10 w-auto object-contain">
                    @endif
                    <span class="font-extrabold text-xl tracking-tight text-zinc-950 dark:text-white">
                        VIZIT <span class="text-amber-500 text-xs font-semibold px-1.5 py-0.5 rounded border border-amber-500/30 bg-amber-500/10 dark:bg-amber-500/20">HOTEL & SUITES</span>
                    </span>
                </a>
                
                <p class="text-sm leading-relaxed text-zinc-600 dark:text-zinc-400 max-w-sm">
                    {{ $siteSettings->footer_about ?? 'Benin City’s premier luxury address. Delivering refined hospitality, bespoke executive suites, world-class dining, and rooftop sanctuary for discerning guests.' }}
                </p>

                <!-- Live Concierge Status Indicator -->
                <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/80 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span>Front Desk & Concierge: <strong>Active 24/7</strong></span>
                </div>

                <div class="space-y-1.5 text-xs text-zinc-500 dark:text-zinc-400 pt-2">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $address }}</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:{{ $email }}" class="hover:text-amber-500 transition-colors">{{ $email }}</a>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Check-In: <strong>{{ $checkIn }}</strong> • Check-Out: <strong>{{ $checkOut }}</strong></span>
                    </p>
                </div>
            </div>

            <!-- Col 3: Luxury Suites & Rooms -->
            <div class="space-y-4">
                <h4 class="text-xs font-bold tracking-wider uppercase text-zinc-950 dark:text-white">
                    Suites & Penthouses
                </h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('rooms') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Pearl Room</a></li>
                    <li><a href="{{ route('rooms') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Crest Room</a></li>
                    <li><a href="{{ route('rooms') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Royal Crest Room</a></li>
                    <li><a href="{{ route('rooms') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Rosewood Suite</a></li>
                    <li><a href="{{ route('rooms') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">The Monarch Suite</a></li>
                    <li><a href="{{ route('search') }}" class="text-xs font-semibold text-amber-600 dark:text-amber-400 hover:underline">View All Availability →</a></li>
                </ul>
            </div>

            <!-- Col 4: Experiences & Services -->
            <div class="space-y-4">
                <h4 class="text-xs font-bold tracking-wider uppercase text-zinc-950 dark:text-white">
                    Experiences
                </h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('restaurant') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">The Vizit Restaurant</a></li>
                    <li><a href="{{ route('restaurant') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Rooftop Sit-Out & Bar</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Swimming Pool & Deck</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Airport VIP Transfer</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Photo Showcase</a></li>
                    <li><a href="{{ route('tandc') }}" class="hover:text-amber-500 dark:hover:text-amber-400 transition-colors">Terms & Policies</a></li>
                </ul>
            </div>

            <!-- Col 5: VIP Direct Newsletter & Direct Booking -->
            <div class="space-y-4">
                <h4 class="text-xs font-bold tracking-wider uppercase text-zinc-950 dark:text-white">
                    Direct VIP Privileges
                </h4>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed">
                    Subscribe for exclusive private suite rates, seasonal culinary events, and VIP upgrades.
                </p>

                <form action="{{ route('subscribe') }}" method="POST" class="space-y-2">
                    @csrf
                    <div class="relative">
                        <input type="email" 
                               name="email" 
                               required 
                               placeholder="your.email@example.com"
                               class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                    </div>
                    <button type="submit" 
                            class="w-full py-2.5 px-4 text-xs font-semibold rounded-lg bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-200 transition-all shadow-sm">
                        Join VIP List
                    </button>
                </form>

                <div class="pt-2">
                    <a href="tel:{{ $cleanPhone }}" onclick="window.openHotlineModal(); return false;" class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-900 dark:text-white hover:text-amber-500 dark:hover:text-amber-400 transition-colors">
                        <span class="w-6 h-6 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-500">☎</span>
                        <span>VIP Vizit Hotline: {{ $rawPhone }}</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright & Social Pills -->
        <div class="mt-14 pt-8 border-t border-zinc-200/80 dark:border-zinc-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500 dark:text-zinc-500">
            <p>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>

            <div class="flex items-center gap-4">
                <a href="{{ route('tandc') }}" class="hover:text-zinc-900 dark:hover:text-white transition-colors">Privacy & Terms</a>
                <span>•</span>
                <span>Benin City, Edo State</span>
                <span>•</span>
                <button type="button" onclick="window.toggleTheme()" class="hover:text-amber-500 transition-colors flex items-center gap-1">
                    <span>Toggle Theme</span>
                </button>
            </div>
        </div>
    </div>
</footer>
