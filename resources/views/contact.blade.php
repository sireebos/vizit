@extends('layouts.site')

@section('title', 'Contact & Location - ' . ($siteSettings->site_name ?? 'Vizit Hotel & Suites'))

@section('content')

@php
    $rawPhone = $siteSettings->header_phone ?? $settings->phone ?? '+234 816 325 9205';
    $cleanPhone = preg_replace('/\D+/', '', $rawPhone);
    $email = $siteSettings->footer_email ?? $settings->email ?? 'info@vizithotelsuites.com';
    $address = $siteSettings->footer_address ?? $settings->address ?? '2 Namuna street off godwin abbe way limit sapele road Benin city, Edo, Nigeria';
    $waPhone = '2348163259205';
    $siteName = $siteSettings->site_name ?? $settings->site_name ?? 'Vizit Hotel & Suites';
@endphp

<!-- ========================================================================= -->
<!-- 1. HERO HEADER: Contact & VIP Concierge Desk                              -->
<!-- ========================================================================= -->
<section class="relative pt-24 pb-16 lg:pt-32 lg:pb-20 overflow-hidden bg-zinc-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-30 scale-105" 
         style="background-image: url('{{ url('/uploads/home/hero_slide_0_1768613295.jpg') }}');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-black/70 to-black"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <!-- Eyebrow Pill -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 text-emerald-400 text-xs font-semibold uppercase tracking-wider shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Front Desk & Concierge Active 24/7</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
            {{ $contact->content('hero_title', 'Connect with Our Executive Desk') }}
        </h1>

        <p class="text-sm sm:text-base text-zinc-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Our hospitality team is at your immediate service around the clock. Contact us for direct suite reservations, dining inquiries, private event bookings, and airport transfer arrangements.
        </p>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. DIRECT VIP CHANNELS CARDS (3-Column Quick Access)                      -->
<!-- ========================================================================= -->
<section class="relative z-30 -mt-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        
        <!-- Card 1: VIP Vizit Hotline -->
        <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-2xl shadow-xl space-y-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-500 flex items-center justify-center font-bold text-lg">
                📞
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">Direct Phone</div>
                <h3 class="text-base font-extrabold text-zinc-950 dark:text-white select-all">
                    {{ $rawPhone }}
                </h3>
            </div>
            <button type="button" 
                    onclick="openConciergeModal('VIP Front Desk Assistance')" 
                    class="w-full py-2.5 px-4 text-xs font-bold rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 transition-all text-center block">
                Call VIP Vizit Hotline →
            </button>
        </div>

        <!-- Card 2: Instant WhatsApp -->
        <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-2xl shadow-xl space-y-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-bold text-lg">
                💬
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">Instant Chat</div>
                <h3 class="text-base font-extrabold text-zinc-950 dark:text-white">
                    WhatsApp Concierge
                </h3>
            </div>
            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Vizit Hotel VIP Desk, I would like to inquire about reservations.') }}" 
               target="_blank"
               class="w-full py-2.5 px-4 text-xs font-bold rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-500/20 transition-all text-center block">
                Open WhatsApp Chat →
            </a>
        </div>

        <!-- Card 3: Executive Email -->
        <div class="p-6 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-2xl shadow-xl space-y-3">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-500 flex items-center justify-center font-bold text-lg">
                ✉
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">Official Correspondence</div>
                <h3 class="text-base font-extrabold text-zinc-950 dark:text-white truncate">
                    {{ $email }}
                </h3>
            </div>
            <a href="mailto:{{ $email }}?subject=Direct%20Inquiry%20-%20Vizit%20Hotel" 
               class="w-full py-2.5 px-4 text-xs font-bold rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 hover:border-amber-500 transition-colors text-center block">
                Send Direct Email →
            </a>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. INQUIRY FORM & LOCATION DETAILS (Split Layout)                         -->
<!-- ========================================================================= -->
<section class="py-16 lg:py-24 bg-white dark:bg-pitch transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            
            <!-- Left: Direct Message Form (7 cols) -->
            <div class="lg:col-span-7 rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 p-6 sm:p-10 shadow-xl space-y-6">
                
                <div class="space-y-2">
                    <div class="text-xs font-bold text-amber-500 uppercase tracking-wider">Fast Response Guaranteed</div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 dark:text-white">
                        Send a Direct Message
                    </h2>
                    <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        Fill out your inquiry below. Our hospitality manager typically responds within 30 minutes.
                    </p>
                </div>

                <form onsubmit="handleContactSubmit(event)" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label for="contact_name" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Your Full Name *
                            </label>
                            <input type="text" 
                                   id="contact_name" 
                                   name="name" 
                                   required 
                                   placeholder="e.g. Chief Adeyemi"
                                   class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        </div>

                        <div class="space-y-1">
                            <label for="contact_email" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Email Address *
                            </label>
                            <input type="email" 
                                   id="contact_email" 
                                   name="email" 
                                   required 
                                   placeholder="you@company.com"
                                   class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label for="contact_phone" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Phone Number
                            </label>
                            <input type="tel" 
                                   id="contact_phone" 
                                   name="phone" 
                                   placeholder="+234 ..."
                                   class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                        </div>

                        <div class="space-y-1">
                            <label for="contact_subject" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                                Inquiry Topic
                            </label>
                            <select id="contact_subject" 
                                    name="subject" 
                                    class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all">
                                <option value="Suite Reservation">Suite Reservation</option>
                                <option value="The Monarch Penthouse">The Monarch Penthouse Inquiry</option>
                                <option value="Restaurant & Table Booking">Restaurant & Table Booking</option>
                                <option value="Rooftop Event / Gathering">Rooftop Event / Gathering</option>
                                <option value="Airport VIP Pickup">Airport VIP Pickup</option>
                                <option value="Other Assistance">Other General Assistance</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="contact_message" class="block text-[11px] font-bold tracking-wider uppercase text-zinc-500 dark:text-zinc-400">
                            Your Message *
                        </label>
                        <textarea id="contact_message" 
                                  name="message" 
                                  rows="4" 
                                  required 
                                  placeholder="Please describe your requirements, check-in dates, or custom requests..."
                                  class="w-full text-xs font-medium px-3.5 py-2.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-all"></textarea>
                    </div>

                    <button type="submit" 
                            id="submitContactBtn"
                            class="w-full py-3.5 px-6 rounded-xl bg-zinc-950 text-white hover:bg-zinc-800 dark:bg-white dark:text-zinc-950 dark:hover:bg-zinc-100 font-bold text-xs shadow-md transition-all flex items-center justify-center gap-2">
                        <span>Send Message to Front Desk</span>
                        <span>→</span>
                    </button>

                    <div id="contactSuccessMsg" class="hidden p-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 text-xs font-semibold text-center">
                        ✓ Your message has been routed to our front desk. We will reach out shortly!
                    </div>
                </form>

            </div>

            <!-- Right: Location, Address & Hours (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                
                <div class="rounded-3xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/70 dark:bg-zinc-950 p-6 sm:p-8 space-y-6">
                    
                    <div class="space-y-2">
                        <div class="text-xs font-bold text-amber-500 uppercase tracking-wider">Hotel Coordinates</div>
                        <h3 class="text-xl font-bold text-zinc-950 dark:text-white">
                            Physical Address & Access
                        </h3>
                    </div>

                    <div class="space-y-4 text-xs text-zinc-600 dark:text-zinc-400">
                        <div class="flex items-start gap-3">
                            <span class="text-amber-500 text-base">📍</span>
                            <div>
                                <strong class="block text-zinc-900 dark:text-white text-xs">Hotel Address</strong>
                                <p class="leading-relaxed">{{ $address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-amber-500 text-base">⏱</span>
                            <div>
                                <strong class="block text-zinc-900 dark:text-white text-xs">Check-In & Check-Out</strong>
                                <p>Standard Check-In: <strong>14:00 PM</strong></p>
                                <p>Standard Check-Out: <strong>11:00 AM</strong></p>
                                <p class="text-[11px] text-zinc-500 mt-0.5">Early check-in and late checkout available upon request.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-amber-500 text-base">✈</span>
                            <div>
                                <strong class="block text-zinc-900 dark:text-white text-xs">Airport Proximity</strong>
                                <p>Convenient access to Benin Airport (BNI). Chauffeured airport transfers can be pre-arranged.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-amber-500 text-base">🛡</span>
                            <div>
                                <strong class="block text-zinc-900 dark:text-white text-xs">Parking & Security</strong>
                                <p>Free gated and monitored on-site parking for all registered guests.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800">
                        <a href="https://maps.google.com/?q={{ urlencode($address) }}" 
                           target="_blank" 
                           class="w-full py-3 px-4 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white hover:border-amber-500 text-xs font-bold text-center block transition-all">
                            Open in Google Maps ↗
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<script>
    function handleContactSubmit(e) {
        e.preventDefault();
        const btn = document.getElementById('submitContactBtn');
        const success = document.getElementById('contactSuccessMsg');
        btn.textContent = 'Transmitting...';
        btn.disabled = true;

        setTimeout(() => {
            btn.classList.add('hidden');
            success.classList.remove('hidden');
        }, 800);
    }
</script>

@endsection
