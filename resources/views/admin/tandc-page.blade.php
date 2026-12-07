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
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-600">Page Content & Layout</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Terms & FAQ Page Editor</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage policy documentation, hotel guest guidelines, and interactive FAQ accordions</p>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('tandc') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 hover:text-slate-900 border border-slate-200 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>View Public Page</span>
                </a>
                <button type="submit" form="tandc-page-form" 
                        class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition-all shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-2xs">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Reset to Defaults -->
        @include('admin.partials.reset-button', ['resetRoute' => route('admin.tandc-page.reset')])

        <form id="tandc-page-form" action="{{ route('admin.tandc-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Page Styles Section -->
            @include('admin.partials.page-styles-section', ['pageSettings' => $page])

            <!-- Section Order (Drag & Drop) -->
            @include('admin.partials.section-order', ['pageSettings' => $page])

            {{-- SEO Settings --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <button type="button" class="section-toggle w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 hover:bg-slate-100/90 border-b border-slate-100 transition" data-target="tandc-seo-section">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-search"></i>
                        </span>
                        <span>SEO & Page Metadata</span>
                    </h2>
                    <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                </button>
                <div id="tandc-seo-section" class="collapsible-content p-6 space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Page Title</label>
                            <input type="text" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Meta Description</label>
                            <textarea name="seo_description" rows="2" 
                                      class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('seo_description', $page->seo_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hero Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="tandc-hero-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-image"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Hero Section</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[hero][visible]" value="0">
                        <input type="checkbox" name="sections[hero][visible]" value="1" {{ $page->visible('hero') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="tandc-hero-section" class="collapsible-content p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hero Title</label>
                        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content('hero_title', 'Terms & Conditions')) }}" 
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                    </div>
                    @include('admin.partials.image-upload-field', ['name' => 'content[hero_image]', 'label' => 'Hero Background Image', 'value' => $page->content('hero_image', url('/assets/img/8.jpg'))])
                </div>
            </div>

            {{-- FAQ Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden collapsible-wrapper transition-all duration-200 hover:border-slate-300">
                <div class="w-full px-6 py-4 flex justify-between items-center bg-slate-50/80 border-b border-slate-100">
                    <button type="button" class="section-toggle flex items-center gap-2.5 text-left" data-target="tandc-faq-section">
                        <span class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-question-circle"></i>
                        </span>
                        <span class="text-base sm:text-lg font-bold text-slate-900">Frequently Asked Questions (FAQ)</span>
                        <i class="fas fa-chevron-down text-slate-400 text-xs ml-2 transition-transform duration-200"></i>
                    </button>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-2xs">
                        <input type="hidden" name="sections[faq][visible]" value="0">
                        <input type="checkbox" name="sections[faq][visible]" value="1" {{ $page->visible('faq') ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs font-bold text-slate-700">Visible</span>
                    </label>
                </div>
                <div id="tandc-faq-section" class="collapsible-content p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Section Subtitle</label>
                            <input type="text" name="content[faq_subtitle]" value="{{ old('content.faq_subtitle', $page->content('faq_subtitle', 'frequently asked questions')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Section Title</label>
                            <input type="text" name="content[faq_title]" value="{{ old('content.faq_title', $page->content('faq_title', 'General queries')) }}" 
                                   class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                        </div>
                    </div>

                    {{-- Dynamic FAQ Items --}}
                    @php $faqCount = (int) $page->content('faq_count', 5); @endphp
                    <input type="hidden" name="content[faq_count]" id="faq-count" value="{{ $faqCount }}">

                    <div id="faq-items-container" class="space-y-4">
                        @for($i = 1; $i <= $faqCount; $i++)
                        <div class="faq-item bg-slate-50/70 border border-slate-200 rounded-2xl p-5 transition-all hover:bg-white hover:shadow-xs" data-index="{{ $i }}">
                            <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-200/80">
                                <h3 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>FAQ Query <span class="faq-number">{{ $i }}</span></span>
                                </h3>
                                <button type="button" class="remove-faq-btn w-7 h-7 rounded-lg text-rose-500 hover:text-white hover:bg-rose-600 flex items-center justify-center transition" title="Remove FAQ Item">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Question</label>
                                    <input type="text" name="content[faq_{{ $i }}_question]" value="{{ old('content.faq_'.$i.'_question', $page->content('faq_'.$i.'_question', '')) }}" 
                                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 faq-question" />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Answer</label>
                                    <textarea name="content[faq_{{ $i }}_answer]" rows="3" 
                                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 faq-answer">{{ old('content.faq_'.$i.'_answer', $page->content('faq_'.$i.'_answer', '')) }}</textarea>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <button type="button" id="add-faq-btn" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus text-amber-400"></i>
                        <span>Add New FAQ Query</span>
                    </button>

                    {{-- FAQ Template --}}
                    <template id="faq-template">
                        <div class="faq-item bg-slate-50/70 border border-slate-200 rounded-2xl p-5 transition-all hover:bg-white hover:shadow-xs" data-index="__INDEX__">
                            <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-200/80">
                                <h3 class="font-bold text-xs uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>FAQ Query <span class="faq-number">__INDEX__</span></span>
                                </h3>
                                <button type="button" class="remove-faq-btn w-7 h-7 rounded-lg text-rose-500 hover:text-white hover:bg-rose-600 flex items-center justify-center transition" title="Remove FAQ Item">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Question</label>
                                    <input type="text" name="content[faq___INDEX___question]" value="" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 faq-question" placeholder="Enter guest question..." />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Answer</label>
                                    <textarea name="content[faq___INDEX___answer]" rows="3" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 faq-answer" placeholder="Enter official answer..."></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Bottom Sticky / Action Bar -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-200/80">
                <a href="{{ route('tandc') }}" target="_blank" 
                   class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-external-link-alt text-slate-400 text-xs"></i>
                    <span>Preview Public Page</span>
                </a>
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black transition shadow-sm flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    <span>Save Terms Settings</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Floating Action Button for Instant Save -->
<div class="fixed bottom-6 right-6 z-40">
    <button type="submit" form="tandc-page-form" 
            class="px-5 py-3 rounded-2xl bg-slate-900/95 hover:bg-slate-900 text-amber-400 hover:text-amber-300 font-bold text-xs tracking-wide shadow-xl backdrop-blur-sm border border-slate-800 flex items-center gap-2.5 transition-all hover:scale-105 active:scale-95">
        <i class="fas fa-save text-sm"></i>
        <span>Save Terms Settings</span>
    </button>
</div>

@include('admin.partials.image-upload-script')
@include('admin.partials.admin-collapsible', ['pageKey' => 'tandc_page'])

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('faq-items-container');
    const addBtn = document.getElementById('add-faq-btn');
    const template = document.getElementById('faq-template');
    const countInput = document.getElementById('faq-count');

    function updateFaqNumbers() {
        const items = container.querySelectorAll('.faq-item');
        items.forEach((item, idx) => {
            const newIndex = idx + 1;
            item.dataset.index = newIndex;
            item.querySelector('.faq-number').textContent = newIndex;
            
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            if (question) question.name = `content[faq_${newIndex}_question]`;
            if (answer) answer.name = `content[faq_${newIndex}_answer]`;
        });
        countInput.value = items.length;
    }

    function addRemoveListener(btn) {
        btn.addEventListener('click', function() {
            const items = container.querySelectorAll('.faq-item');
            if (items.length <= 1) {
                alert('You must have at least one FAQ item.');
                return;
            }
            btn.closest('.faq-item').remove();
            updateFaqNumbers();
        });
    }

    container.querySelectorAll('.remove-faq-btn').forEach(addRemoveListener);

    if (addBtn) {
        addBtn.addEventListener('click', function() {
            const currentCount = container.querySelectorAll('.faq-item').length;
            const newIndex = currentCount + 1;
            const html = template.innerHTML.replace(/__INDEX__/g, newIndex);
            container.insertAdjacentHTML('beforeend', html);
            
            const newItem = container.querySelector('.faq-item:last-child');
            addRemoveListener(newItem.querySelector('.remove-faq-btn'));
            countInput.value = newIndex;
        });
    }
});
</script>
@endsection
