@php
    // Detect FAQ Block from blocks array or page model
    $currentFaqBlock = $pageFaqBlock ?? ($blocks['FaqSection'] ?? ($blocks['home-buyerguide'] ?? ($blocks['BuyerGuideHomeSection'] ?? null)));

    if (!$currentFaqBlock && isset($page) && $page->relationLoaded('blocks')) {
        $blockModel = $page->blocks->firstWhere('type', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'FaqSection')
            ?? $page->blocks->firstWhere('section_key', 'home-buyerguide')
            ?? $page->blocks->firstWhere('section_key', 'BuyerGuideHomeSection');

        if ($blockModel) {
            if ($blockModel->is_visible === false) {
                $currentFaqBlock = null;
            } else {
                $currentFaqBlock = $blockModel->content;
            }
        }
    }

    $rawItems = $currentFaqBlock['items'] ?? ($currentFaqBlock['faq_items'] ?? []);

    // Fallback for home page if block exists without items but $faqs is present
    if (empty($rawItems) && isset($faqs) && count($faqs) > 0) {
        $rawItems = $faqs->map(function($f) {
            return [
                'question' => $f->question,
                'answer' => $f->answer,
            ];
        })->toArray();
    }

    $hasFaqs = !empty($rawItems) && is_array($rawItems);
    $sectionUid = 'faq_sec_' . substr(md5(json_encode($currentFaqBlock ?? '') . ($page->id ?? 'p')), 0, 8);
@endphp

@if($hasFaqs)
    @php
        $faqHeading = trim(strip_tags($currentFaqBlock['heading'] ?? ($currentFaqBlock['title'] ?? 'FREQUENTLY ASKED QUESTIONS')));
        $faqSubtitle = trim(strip_tags($currentFaqBlock['subtitle'] ?? ($currentFaqBlock['tagline'] ?? 'BUYER GUIDE & FAQS')));
        $faqItemsList = array_values(array_filter($rawItems, function($i) {
            return !empty(trim($i['question'] ?? $i['title'] ?? '')) || !empty(trim($i['answer'] ?? $i['text'] ?? ''));
        }));

        $totalCount = count($faqItemsList);
        $halfCount = ceil($totalCount / 2);
        $leftFaqs = array_slice($faqItemsList, 0, $halfCount);
        $rightFaqs = array_slice($faqItemsList, $halfCount);
    @endphp

    <section id="faqs" class="w-full bg-[#FAF8F5] py-16 lg:py-24 overflow-hidden border-t border-[#ECE7DF]">
        <div class="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">

            <!-- Top Tagline / Meta Label -->
            @if(!empty($faqSubtitle))
                <div class="flex items-center justify-center gap-2 mb-3 sm:mb-4">
                    <svg class="w-4 h-4 text-[#BA9B67]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-inter font-medium text-xs sm:text-[13.5px] text-[#9E9E9E] tracking-normal uppercase">
                        {{ $faqSubtitle }}
                    </span>
                </div>
            @endif

            <!-- Main Heading -->
            <h2 class="font-poppins font-bold text-3xl sm:text-4xl lg:text-[44px] text-[#333333] text-center leading-[1.2] tracking-tight uppercase max-w-[850px] mx-auto">
                {{ $faqHeading ?: 'FREQUENTLY ASKED QUESTIONS' }}
            </h2>

            <!-- Subtitle Description -->
            <p class="font-poppins font-normal text-xs sm:text-[13.5px] leading-[1.65] text-[#888888] text-center max-w-[820px] mx-auto mt-3 sm:mt-4 px-2">
                Clear, transparent answers to help guide your strategic investment decisions across the UAE real estate market.
            </p>

            <!-- Outer White Card Container -->
            <div class="mt-10 sm:mt-14 bg-white rounded-[20px] sm:rounded-[24px] border border-[#ECE7DF] p-6 sm:p-10 lg:p-12 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">

                <!-- Two-Column Accordion Grid -->
                <div class="grid grid-cols-1 {{ $totalCount > 1 ? 'lg:grid-cols-2' : '' }} gap-x-12 xl:gap-x-16">

                    <!-- Left Column -->
                    <div class="flex flex-col">
                        @foreach($leftFaqs as $idx => $f)
                            @php
                                $itemQ = trim(strip_tags($f['question'] ?? $f['title'] ?? ''));
                                $itemA = $f['answer'] ?? $f['text'] ?? $f['value'] ?? '';
                                $faqId = $sectionUid . '_l_' . $idx;
                                $isOpen = ($idx === 0);
                            @endphp
                            <div class="border-b border-[#ECE7DF] py-5 sm:py-6 transition-colors">
                                <button
                                    type="button"
                                    onclick="fsTogglePageFaq('{{ $faqId }}')"
                                    class="w-full flex items-start justify-between text-left group gap-4 cursor-pointer"
                                    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                >
                                    <span class="font-poppins font-normal text-[15px] sm:text-[16px] text-[#525252] group-hover:text-[#BA9B67] transition-colors leading-snug">
                                        {{ $itemQ }}
                                    </span>
                                    <span id="faq-icon-{{ $faqId }}" class="flex-shrink-0 text-[#6B6B6B] group-hover:text-[#BA9B67] transition-colors pt-0.5">
                                        @if($isOpen)
                                            <svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                        @endif
                                    </span>
                                </button>
                                <div id="faq-ans-{{ $faqId }}" class="mt-3.5 pr-6 sm:pr-8 {{ $isOpen ? '' : 'hidden' }}">
                                    <div class="font-poppins font-normal text-xs sm:text-[13px] leading-[1.65] text-[#888888] rich-text-content">
                                        {!! nl2br(e($itemA)) !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Right Column (if more than 1 item) -->
                    @if($totalCount > 1)
                        <div class="flex flex-col">
                            @foreach($rightFaqs as $idx => $f)
                                @php
                                    $itemQ = trim(strip_tags($f['question'] ?? $f['title'] ?? ''));
                                    $itemA = $f['answer'] ?? $f['text'] ?? $f['value'] ?? '';
                                    $faqId = $sectionUid . '_r_' . $idx;
                                @endphp
                                <div class="border-b border-[#ECE7DF] py-5 sm:py-6 transition-colors">
                                    <button
                                        type="button"
                                        onclick="fsTogglePageFaq('{{ $faqId }}')"
                                        class="w-full flex items-start justify-between text-left group gap-4 cursor-pointer"
                                        aria-expanded="false"
                                    >
                                        <span class="font-poppins font-normal text-[15px] sm:text-[16px] text-[#525252] group-hover:text-[#BA9B67] transition-colors leading-snug">
                                            {{ $itemQ }}
                                        </span>
                                        <span id="faq-icon-{{ $faqId }}" class="flex-shrink-0 text-[#6B6B6B] group-hover:text-[#BA9B67] transition-colors pt-0.5">
                                            <svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </span>
                                    </button>
                                    <div id="faq-ans-{{ $faqId }}" class="mt-3.5 pr-6 sm:pr-8 hidden">
                                        <div class="font-poppins font-normal text-xs sm:text-[13px] leading-[1.65] text-[#888888] rich-text-content">
                                            {!! nl2br(e($itemA)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>

                <!-- Bottom CTA Action Row -->
                <div class="mt-8 pt-6 sm:mt-10 sm:pt-8 flex flex-col sm:flex-row items-center justify-between gap-5 border-t border-[#ECE7DF]/60">
                    <span class="font-poppins font-normal text-xs sm:text-[14px] text-[#888888] text-center sm:text-left">
                        Still Have A Question That Isn't Covered Here?
                    </span>

                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-booking-modal', { detail: { interest: 'Frequently Asked Questions' } }))"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-[#BA9B67] hover:bg-[#a68853] text-white font-poppins font-medium text-xs sm:text-[13.5px] uppercase tracking-wider px-7 py-3 sm:py-3.5 rounded-[6px] transition-all duration-200 shadow-sm hover:shadow active:scale-[0.98] cursor-pointer"
                    >
                        <span>BOOK STRATEGY CONSULTATION</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>

            </div>

        </div>

        <script>
            if (typeof window.fsTogglePageFaq !== 'function') {
                window.fsTogglePageFaq = function(id) {
                    const ans = document.getElementById('faq-ans-' + id);
                    const icon = document.getElementById('faq-icon-' + id);
                    if (!ans || !icon) return;

                    const isHidden = ans.classList.contains('hidden');
                    if (isHidden) {
                        ans.classList.remove('hidden');
                        icon.innerHTML = '<svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>';
                    } else {
                        ans.classList.add('hidden');
                        icon.innerHTML = '<svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>';
                    }
                };
            }
        </script>
    </section>

    <!-- Schema.org FAQPage JSON-LD Structured Data -->
    @php
        $schemaEntities = array_values(array_filter(array_map(function($item) {
            $q = trim(strip_tags($item['question'] ?? $item['title'] ?? ''));
            $a = trim(strip_tags($item['answer'] ?? $item['text'] ?? $item['value'] ?? ''));
            if ($q === '' || $a === '') {
                return null;
            }
            return [
                chr(64) . 'type' => 'Question',
                'name' => $q,
                'acceptedAnswer' => [
                    chr(64) . 'type' => 'Answer',
                    'text' => $a,
                ],
            ];
        }, $faqItemsList ?? [])));
    @endphp
    @if(!empty($schemaEntities) && !in_array(trim(request()->path(), '/'), ['privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy', 'contact']))
        <script type="application/ld+json">
        {!! json_encode([
            chr(64) . 'context' => 'https://schema.org',
            chr(64) . 'type' => 'FAQPage',
            'mainEntity' => $schemaEntities,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
@endif

