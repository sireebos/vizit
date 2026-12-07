@extends('layouts.site')

@section('title', $page->seo_title ?? ($siteSettings->site_name ?? 'Terms & Conditions - Vizit Hotel & Suites'))

@section('content')
@php
    $heroImage = $page->content('hero_image', 'uploads/1768982830_2025-10-137.webp');
    $heroImageUrl = \App\Helpers\ImageHelper::url($heroImage);
    $heroTitle = $page->content('hero_title', 'Terms & Guest Policies');
    $faqTitle = $page->content('faq_title', 'Hotel Terms & Reservation Policies');
    $faqSubtitle = $page->content('faq_subtitle', 'Clear, transparent guest guidelines');
    
    $faqCount = (int) $page->content('faq_count', 9);
    if ($faqCount < 1) $faqCount = 9;

    $defaultFaqs = [
        1 => ['q' => 'What do room prices include?', 'a' => 'All room rates include complimentary daily breakfast for one (1) person and unlimited access to our rooftop swimming pool sanctuary.'],
        2 => ['q' => 'What are the check-in and check-out times?', 'a' => 'Official Check-in begins at 2:00 PM. Official Check-out time is 12:00 Noon on your departure date.'],
        3 => ['q' => 'Is early check-in available?', 'a' => 'Early check-in is subject to room availability upon arrival. Please contact the front desk in advance to request early placement.'],
        4 => ['q' => 'What are the late check-out charges?', 'a' => 'Late check-out attracts a surcharge as follows: Departure before 4:00 PM incurs 50% of the daily room rate; departure after 4:00 PM incurs 100% of the daily room rate.'],
        5 => ['q' => 'How do I guarantee my booking?', 'a' => 'Payment in full or a pre-authorized valid credit/debit card guarantees your reservation.'],
        6 => ['q' => 'What happens if I check out early?', 'a' => 'Early check-out is non-refundable and will be billed in full for the entire duration of the original reserved period.'],
        7 => ['q' => 'What is the no-show policy?', 'a' => 'In the event of a no-show without prior notification, a fee equivalent to 100% of the first night booked will be charged.'],
        8 => ['q' => 'What is the cancellation policy?', 'a' => 'Cancellations received less than 24 hours prior to scheduled check-in time will be charged in full.'],
        9 => ['q' => 'What is the maximum room occupancy?', 'a' => 'Maximum occupancy per suite or room is two (2) adults. Exceeding this limit is not permitted under hotel safety policies.']
    ];

    $faqs = [];
    for ($i = 1; $i <= $faqCount; $i++) {
        $q = $page->content("faq_{$i}_question", $defaultFaqs[$i]['q'] ?? '');
        $a = $page->content("faq_{$i}_answer", $defaultFaqs[$i]['a'] ?? '');
        if (!empty($q)) {
            $faqs[] = ['index' => $i, 'question' => $q, 'answer' => $a ?: ($defaultFaqs[$i]['a'] ?? 'Please contact our front desk for detailed clarification on this policy.')];
        }
    }
@endphp

<!-- Page Header / Hero -->
<section class="relative pt-32 pb-16 md:pt-40 md:pb-24 overflow-hidden border-b border-zinc-200 dark:border-zinc-800/80 bg-zinc-50 dark:bg-pitch">
    <div class="absolute inset-0 z-0 opacity-15 dark:opacity-20 pointer-events-none">
        <img src="{{ $heroImageUrl }}" alt="Policies Cover" class="w-full h-full object-cover filter blur-md scale-105">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-zinc-50/80 dark:via-pitch/80 to-zinc-50 dark:to-pitch pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold uppercase tracking-wider mb-6">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            Transparent Hospitality Standards
        </div>
        
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-zinc-950 dark:text-white tracking-tight mb-4">
            {{ $heroTitle }}
        </h1>
        
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-zinc-600 dark:text-zinc-400">
            Everything you need to know regarding check-in times, complimentary amenities, cancellation terms, and guest policies at Vizit Hotel & Suites.
        </p>
    </div>
</section>

<!-- Essential KPI Cards -->
<section class="py-12 bg-white dark:bg-pitch border-b border-zinc-200 dark:border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            
            <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 text-center">
                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider block mb-1">Check-In Time</span>
                <span class="text-2xl sm:text-3xl font-black text-zinc-950 dark:text-white">2:00 PM</span>
                <span class="text-[11px] text-zinc-400 block mt-1">Early check-in upon availability</span>
            </div>

            <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 text-center">
                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider block mb-1">Check-Out Time</span>
                <span class="text-2xl sm:text-3xl font-black text-zinc-950 dark:text-white">12:00 PM</span>
                <span class="text-[11px] text-zinc-400 block mt-1">Late check-out surcharge applies</span>
            </div>

            <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 text-center">
                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider block mb-1">Inclusions</span>
                <span class="text-2xl sm:text-3xl font-black text-amber-500">1 Guest</span>
                <span class="text-[11px] text-zinc-400 block mt-1">Daily Breakfast & Pool Access</span>
            </div>

            <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 text-center">
                <span class="text-xs font-bold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider block mb-1">Max Occupancy</span>
                <span class="text-2xl sm:text-3xl font-black text-zinc-950 dark:text-white">2 Adults</span>
                <span class="text-[11px] text-zinc-400 block mt-1">Strict room occupancy limit</span>
            </div>

        </div>
    </div>
</section>

<!-- Search & Accordion Section -->
<section class="py-16 md:py-24 bg-zinc-50 dark:bg-zinc-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Interactive Search Filter -->
        <div class="mb-10">
            <div class="relative max-w-xl mx-auto">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       id="policy-search" 
                       oninput="searchPolicies()"
                       placeholder="Search policies (e.g. breakfast, cancellation, check-out)..." 
                       class="w-full pl-11 pr-4 py-3.5 rounded-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-950 dark:text-white placeholder-zinc-400 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500/50 shadow-sm">
            </div>
        </div>

        <!-- Accordion List -->
        <div id="policy-list" class="space-y-3.5">
            @foreach($faqs as $item)
            <div class="policy-item rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden shadow-sm transition-all duration-200">
                <button type="button" 
                        onclick="toggleAccordion('policy-{{ $item['index'] }}')"
                        class="w-full px-6 py-4.5 flex items-center justify-between text-left gap-4 focus:outline-none">
                    <div class="flex items-center gap-3.5">
                        <span class="w-7 h-7 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 text-xs font-bold flex items-center justify-center flex-shrink-0">
                            0{{ $item['index'] }}
                        </span>
                        <span class="policy-question font-bold text-base text-zinc-950 dark:text-white">
                            {{ $item['question'] }}
                        </span>
                    </div>
                    <span id="policy-icon-policy-{{ $item['index'] }}" class="w-6 h-6 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500 flex items-center justify-center flex-shrink-0 transition-transform duration-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div id="policy-{{ $item['index'] }}" class="policy-answer hidden px-6 pb-5 pt-1 text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed border-t border-zinc-100 dark:border-zinc-800/50">
                    <p class="pt-2">{{ $item['answer'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Empty search results -->
        <div id="policy-empty" class="hidden text-center py-12">
            <p class="text-sm text-zinc-500 dark:text-zinc-400">No matching policies found. Have a specific question?</p>
            <button onclick="window.openHotlineModal()" class="mt-3 px-4 py-2 rounded-full bg-zinc-950 dark:bg-white text-white dark:text-zinc-950 text-xs font-bold">
                Inquire Front Desk
            </button>
        </div>

    </div>
</section>

<!-- Front Desk Assistance Callout -->
<section class="py-16 bg-white dark:bg-pitch border-t border-zinc-200 dark:border-zinc-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 sm:p-10 rounded-3xl bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-1 text-center md:text-left">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-500">24/7 Front Desk Hotline</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-zinc-950 dark:text-white">Need special assistance or group bookings?</h3>
                <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 max-w-md">
                    Our duty managers are available around the clock to assist with custom reservation terms, early check-in requests, or corporate contracts.
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <button type="button" 
                        onclick="window.openHotlineModal()" 
                        class="w-full sm:w-auto px-5 py-3 rounded-xl bg-zinc-950 hover:bg-zinc-800 dark:bg-white dark:hover:bg-zinc-100 text-white dark:text-zinc-950 font-bold text-xs transition-colors shadow-sm">
                    Call Front Desk
                </button>
                <a href="https://wa.me/2348163259205?text={{ urlencode('Hello Vizit Hotel, I have a question regarding hotel terms and reservations.') }}" 
                   target="_blank" 
                   rel="noopener"
                   class="w-full sm:w-auto px-5 py-3 rounded-xl border border-emerald-500/30 bg-emerald-50/50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 font-bold text-xs hover:bg-emerald-100/50 text-center transition-colors">
                    WhatsApp Desk
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function toggleAccordion(id) {
        const answer = document.getElementById(id);
        const icon = document.getElementById('policy-icon-' + id);
        
        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            if (icon) icon.style.transform = 'rotate(180deg)';
        } else {
            answer.classList.add('hidden');
            if (icon) icon.style.transform = 'rotate(0deg)';
        }
    }

    function searchPolicies() {
        const query = document.getElementById('policy-search').value.toLowerCase().trim();
        const items = document.querySelectorAll('.policy-item');
        let matched = 0;

        items.forEach(item => {
            const question = item.querySelector('.policy-question').textContent.toLowerCase();
            const answer = item.querySelector('.policy-answer').textContent.toLowerCase();
            
            if (question.includes(query) || answer.includes(query)) {
                item.style.display = 'block';
                matched++;
            } else {
                item.style.display = 'none';
            }
        });

        const empty = document.getElementById('policy-empty');
        if (matched === 0) {
            empty.classList.remove('hidden');
        } else {
            empty.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection
