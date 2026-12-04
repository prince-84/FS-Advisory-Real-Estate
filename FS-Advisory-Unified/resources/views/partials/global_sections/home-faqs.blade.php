<!-- GLOBAL SECTION: BUYER FAQS ACCORDION (EXACT 1:1 MATCH TO HOME PAGE) -->
@php
    $faqHeading = $globalSection?->content['heading'] ?? $globalSection?->content['title'] ?? 'FREQUENTLY ASKED QUESTIONS';
    $customFaqItems = !empty($globalSection?->content['items']) && is_array($globalSection->content['items']) ? $globalSection->content['items'] : [];
    if (!empty($customFaqItems)) {
        $globalFaqs = collect($customFaqItems)->map(function($fi, $idx) {
            return (object)[
                'id' => 200 + $idx,
                'question' => $fi['title'] ?? $fi['label'] ?? ($fi['question'] ?? ''),
                'answer' => $fi['text'] ?? $fi['description'] ?? ($fi['answer'] ?? ''),
            ];
        });
    } else {
        $globalFaqs = \App\Models\Faq::where('is_active', true)->orderBy('order', 'asc')->get();
    }
    if ($globalFaqs->isEmpty()) {
        $globalFaqs = collect([
            (object)[
                'id' => 101,
                'question' => 'Can foreign nationals purchase freehold property in Dubai?',
                'answer' => '<p>Yes. Foreign buyers of all nationalities can own 100% freehold property across designated freehold zones throughout Dubai including Downtown Dubai, Palm Jumeirah, Dubai Hills Estate, and Dubai Marina.</p>',
            ],
            (object)[
                'id' => 102,
                'question' => 'What are the criteria for the UAE 10-Year Golden Visa?',
                'answer' => '<p>Investors purchasing qualifying real estate valued at AED 2,000,000 or above qualify for a 10-Year renewable UAE Golden Visa for themselves, spouses, and dependent children without requiring a local corporate sponsor.</p>',
            ],
            (object)[
                'id' => 103,
                'question' => 'How are buyer payments protected in off-plan developments?',
                'answer' => '<p>All off-plan buyer funds must be deposited directly into government-regulated RERA project escrow accounts. Developers can only withdraw construction capital against certified engineering build milestones.</p>',
            ],
            (object)[
                'id' => 104,
                'question' => 'What fees are involved in a Dubai property transaction?',
                'answer' => '<p>The primary official cost is the Dubai Land Department (DLD) transfer fee of 4% of the property value, plus nominal title deed issuance and trustee registration charges.</p>',
            ],
            (object)[
                'id' => 105,
                'question' => 'Can I obtain financing or a mortgage as an overseas investor?',
                'answer' => '<p>Yes. UAE retail and private banks provide mortgages to non-resident international investors, typically funding up to 50% to 60% of the property value subject to standard underwriting checks.</p>',
            ],
            (object)[
                'id' => 106,
                'question' => 'What rental returns (ROI) can investors expect across prime Dubai districts?',
                'answer' => '<p>Gross rental yields across prime and emerging Dubai districts generally range between 6% to 9% for long-term tenancies, with short-term luxury holiday lets yielding higher net cash flows in waterfront hubs.</p>',
            ],
        ]);
    }
    $halfCount = ceil($globalFaqs->count() / 2);
    $leftFaqs = $globalFaqs->take($halfCount);
    $rightFaqs = $globalFaqs->slice($halfCount);
@endphp

<section class="w-full bg-white py-16 lg:py-24 border-t border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">

        <!-- Top Header Row -->
        <div class="mb-10 sm:mb-14">
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-[44px] font-normal tracking-wide text-[#1C1B1A] leading-tight">
                {{ $faqHeading }}
            </h2>
        </div>

        <!-- 2 Columns Container -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 xl:gap-x-16">

            <!-- Left Column -->
            <div class="flex flex-col">
                @foreach($leftFaqs as $idx => $f)
                    @php
                        $faqId = 'global-faq-l-' . $f->id;
                        $isOpen = ($idx === 0);
                    @endphp
                    <div class="border-b border-[#ECE7DF] py-5 sm:py-6 transition-colors">
                        <button type="button" onclick="fsToggleGlobalFaq('{{ $faqId }}')"
                            class="w-full flex items-start justify-between text-left group gap-4 cursor-pointer"
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                            <span class="font-poppins font-normal text-[15px] sm:text-[16px] text-[#525252] group-hover:text-[#BA9B67] transition-colors leading-snug">
                                {{ $f->question }}
                            </span>
                            <span id="faq-icon-{{ $faqId }}" class="flex-shrink-0 text-[#6B6B6B] group-hover:text-[#BA9B67] transition-colors pt-0.5">
                                @if($isOpen)
                                    <svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                                @else
                                    <svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                @endif
                            </span>
                        </button>
                        <div id="faq-ans-{{ $faqId }}" class="mt-3.5 pr-6 sm:pr-8 {{ $isOpen ? '' : 'hidden' }}">
                            <div class="font-poppins font-normal text-xs sm:text-[13px] leading-[1.65] text-[#888888]">
                                {!! $f->answer !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Column -->
            <div class="flex flex-col">
                @foreach($rightFaqs as $f)
                    @php
                        $faqId = 'global-faq-r-' . $f->id;
                    @endphp
                    <div class="border-b border-[#ECE7DF] py-5 sm:py-6 transition-colors">
                        <button type="button" onclick="fsToggleGlobalFaq('{{ $faqId }}')"
                            class="w-full flex items-start justify-between text-left group gap-4 cursor-pointer"
                            aria-expanded="false">
                            <span class="font-poppins font-normal text-[15px] sm:text-[16px] text-[#525252] group-hover:text-[#BA9B67] transition-colors leading-snug">
                                {{ $f->question }}
                            </span>
                            <span id="faq-icon-{{ $faqId }}" class="flex-shrink-0 text-[#6B6B6B] group-hover:text-[#BA9B67] transition-colors pt-0.5">
                                <svg class="w-4 h-4 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            </span>
                        </button>
                        <div id="faq-ans-{{ $faqId }}" class="mt-3.5 pr-6 sm:pr-8 hidden">
                            <div class="font-poppins font-normal text-xs sm:text-[13px] leading-[1.65] text-[#888888]">
                                {!! $f->answer !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- Bottom Action Footer Row -->
        <div class="mt-8 pt-6 sm:mt-10 sm:pt-8 flex flex-col sm:flex-row items-center justify-between gap-5 border-t border-[#ECE7DF]/60">
            <span class="font-poppins font-normal text-xs sm:text-[14px] text-[#888888] text-center sm:text-left">
                Still Have A Question That Isn't Covered Here?
            </span>

            <button type="button"
                onclick="window.openBookingModal()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-[#BA9B67] hover:bg-[#a68853] text-white font-poppins font-medium text-xs sm:text-[13.5px] uppercase tracking-wider px-7 py-3 sm:py-3.5 rounded-[6px] transition-all duration-200 shadow-sm hover:shadow active:scale-[0.98] cursor-pointer">
                <span>DOWNLOAD BUYER GUIDE</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>

    </div>

    <script>
        function fsToggleGlobalFaq(id) {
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
        }
    </script>

    @php
        $globalFaqEntities = $globalFaqs->map(function($f) {
            $q = trim(strip_tags($f->question ?? ''));
            $a = trim(strip_tags($f->answer ?? ''));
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
        })->filter()->values()->all();
    @endphp
    @if(!empty($globalFaqEntities))
        <script type="application/ld+json">
        {!! json_encode([
            chr(64) . 'context' => 'https://schema.org',
            chr(64) . 'type' => 'FAQPage',
            'mainEntity' => $globalFaqEntities,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
</section>
