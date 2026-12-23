@php
    $opps = [];
    if (!empty($globalSection?->content) && is_array($globalSection->content)) {
        $opps = $globalSection->content;
    } elseif (!empty($opportunities) && is_array($opportunities)) {
        $opps = $opportunities;
    } elseif (!empty($globalSection?->effective_content) && is_array($globalSection->effective_content)) {
        $opps = $globalSection->effective_content;
    } else {
        try {
            $oppsBlock = \App\Models\PageBlock::where('page_id', 'core-home')->where('section_key', 'opportunities')->first();
            if ($oppsBlock && is_array($oppsBlock->content)) {
                $opps = $oppsBlock->content;
            }
        } catch (\Throwable $e) {
            $opps = [];
        }
    }

    $defaultOppCards = [
        [
            'title' => 'The Valley',
            'label' => 'The Valley',
            'subtitle' => 'By Emaar',
            'badge' => 'FAMILY LIVING',
            'score' => '92',
            'description' => 'A master-planned community designed for modern families.',
            'image' => 'the vally.webp',
            'link' => route('opportunities')
        ],
        [
            'title' => 'Grand Polo Club & Resort',
            'label' => 'Grand Polo Club & Resort',
            'subtitle' => 'By Emaar',
            'badge' => 'LIFESTYLE',
            'score' => '89',
            'description' => 'Inspired by equestrian living and crafted for exceptional lifestyles.',
            'image' => 'grndpolo.webp',
            'link' => route('opportunities')
        ],
        [
            'title' => 'Dubai Hills Estate',
            'label' => 'Dubai Hills Estate',
            'subtitle' => 'By Emaar',
            'badge' => 'FAMILY LIVING',
            'score' => '87',
            'description' => 'Green spaces, great schools and connected living.',
            'image' => 'dubaihill.webp',
            'link' => route('opportunities')
        ]
    ];
    $oppCards = !empty($opps['items']) && is_array($opps['items']) ? $opps['items'] : $defaultOppCards;
    $oppButtonText = $opps['buttonText'] ?? '';
    $oppButtonUrl = !empty($opps['buttonUrl']) ? url($opps['buttonUrl']) : '';
    $oppSubtitle = $opps['subtitle'] ?? 'FEATURED OPPORTUNITIES';
    $oppTitle = trim(strip_tags($opps['title'] ?? 'Curated opportunities for your goals.'));
@endphp

<section id="featured-opportunities-global" class="w-full bg-[#FAF8F5] py-16 lg:py-24 border-t border-[#E8E3DA]">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">

        <!-- Header Title Row -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 lg:mb-12 gap-6">
            <div class="space-y-2">
                <span class="font-inter text-xs sm:text-sm font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                    {{ $oppSubtitle }}
                </span>
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.18] tracking-normal text-[#1C1B1A]">
                    {{ $oppTitle }}
                </h2>
            </div>

            @if(!empty($oppButtonText))
                <a href="{{ $oppButtonUrl }}"
                    class="font-poppins font-medium text-sm sm:text-base text-[#C5A47E] hover:text-[#B89562] inline-flex items-center gap-2 transition-colors group mb-1">
                    <span>{{ $oppButtonText }}</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            @endif
        </div>

        <!-- Opportunities Grid Cards -->
        @include('partials.opportunity_cards_grid', ['oppCards' => $oppCards])

    </div>
</section>
