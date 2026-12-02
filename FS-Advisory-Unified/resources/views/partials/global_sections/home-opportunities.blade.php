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
            'image' => 'the vally.png',
            'link' => route('opportunities')
        ],
        [
            'title' => 'Grand Polo Club & Resort',
            'label' => 'Grand Polo Club & Resort',
            'subtitle' => 'By Emaar',
            'badge' => 'LIFESTYLE',
            'score' => '89',
            'description' => 'Inspired by equestrian living and crafted for exceptional lifestyles.',
            'image' => 'grndpolo.png',
            'link' => route('opportunities')
        ],
        [
            'title' => 'Dubai Hills Estate',
            'label' => 'Dubai Hills Estate',
            'subtitle' => 'By Emaar',
            'badge' => 'FAMILY LIVING',
            'score' => '87',
            'description' => 'Green spaces, great schools and connected living.',
            'image' => 'dubaihill.png',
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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @foreach($oppCards as $cIdx => $cItem)
                @php
                    $cTitle = $cItem['title'] ?? $cItem['label'] ?? ('Opportunity ' . ($cIdx + 1));
                    $cSubtitle = $cItem['subtitle'] ?? $cItem['developer'] ?? '';
                    $cBadge = $cItem['badge'] ?? $cItem['category'] ?? 'FEATURED';
                    $cScore = $cItem['score'] ?? (90 - ($cIdx * 2));
                    $cText = $cItem['description'] ?? $cItem['value'] ?? $cItem['text'] ?? '';
                    $cRawImage = ltrim($cItem['image'] ?? (['the vally.png', 'grndpolo.png', 'dubaihill.png'][$cIdx] ?? 'the vally.png'), '/');
                @endphp
                <div
                    class="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group">
                    <!-- Card Image Container -->
                    <div class="relative w-full h-[220px] sm:h-[240px] overflow-hidden">
                        <img src="{{ asset($cRawImage) }}" alt="{{ $cTitle }}"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">

                        <!-- Top-Left FS SCORE Overlay Badge -->
                        @if(!empty($cScore))
                            <div class="absolute top-4 left-4 bg-white px-3 py-1.5 rounded-[6px] border border-[#E8E3DA] shadow-sm text-center flex flex-col items-center justify-center min-w-[65px]">
                                <span class="font-poppins font-bold text-xs text-[#1C1B1A] leading-none mb-0.5">
                                    {{ $cScore }}
                                </span>
                                <span class="font-inter text-[8px] font-semibold text-[#88857F] tracking-wider uppercase leading-none">
                                    FS SCORE
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Content Area -->
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <!-- Title & Badge Row -->
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-poppins font-bold text-base sm:text-lg text-[#1C1B1A] leading-tight">
                                        {{ $cTitle }}
                                    </h3>
                                    @if(!empty($cSubtitle))
                                        <p class="font-poppins text-xs text-[#88857F] font-light mt-0.5">
                                            {{ $cSubtitle }}
                                        </p>
                                    @endif
                                </div>

                                @if(!empty($cBadge))
                                    <span class="bg-[#F7F4EE] text-[#BFA16A] text-[9px] font-semibold tracking-wider uppercase px-2.5 py-1 rounded-md border border-[#E8E3DA]/60 shrink-0">
                                        {{ $cBadge }}
                                    </span>
                                @endif
                            </div>

                            <!-- Description -->
                            @if(!empty($cText))
                                <p class="font-poppins text-xs sm:text-sm font-light text-[#666461] leading-relaxed">
                                    {{ $cText }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
