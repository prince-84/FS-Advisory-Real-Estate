@php
    $diffContent = $diffBlock ?? [];
    $diffTagline = trim(strip_tags($diffContent['subtitle'] ?? $diffContent['eyebrow'] ?? 'THE DIFFERENCE'));
    $diffHeading = trim(strip_tags($diffContent['heading'] ?? $diffContent['title'] ?? 'Why FS Advisory'));

    $defaultDiffItems = [
        [
            'title' => 'No Sales Pressure',
            'description' => 'We are compensated when you transact, not when you agree with us. Our advice reflects what the data supports, including when that means not proceeding.',
        ],
        [
            'title' => 'On-Ground Daily',
            'description' => 'We tour communities, track DLD transactions, and review launches continuously. Recommendations come from direct market involvement, not portal browsing.',
        ],
        [
            'title' => 'Data Before Opinion',
            'description' => 'Price-per-sqft benchmarks, absorption rates, supply pipelines. Analysis precedes every recommendation. Vague optimism is not a service we offer.',
        ],
        [
            'title' => 'Long-Term Framing',
            'description' => 'We consider exit liquidity, infrastructure timelines, and demand cycles — not just today’s asking price. Our clients make decisions they are still comfortable with in five years.',
        ],
    ];

    $rawDiffItems = !empty($diffContent['items']) && is_array($diffContent['items']) ? $diffContent['items'] : $defaultDiffItems;
@endphp

<section id="services-difference" class="w-full bg-[#F9F7F2] py-16 sm:py-20 lg:py-24 border-y border-[#E8E3DA] overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <!-- Header -->
        <div class="space-y-3 mb-12 lg:mb-14">
            <div class="flex items-center gap-3">
                <span class="w-6 h-[1px] bg-[#C5A47E]"></span>
                <span class="font-inter text-[11px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase">
                    {{ $diffTagline }}
                </span>
            </div>
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-tight">
                {{ $diffHeading }}
            </h2>
        </div>

        <!-- 2-Column Numbered Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 lg:gap-x-16 gap-y-10 lg:gap-y-12">
            @foreach($rawDiffItems as $dIdx => $dItem)
                @php
                    $dTitle = $dItem['title'] ?? $dItem['label'] ?? '';
                    $dDesc = $dItem['description'] ?? $dItem['text'] ?? $dItem['value'] ?? '';
                @endphp
                <div class="border-t border-[#D8D1C5] pt-6 space-y-3">
                    <div class="flex items-baseline gap-4">
                        <span class="font-cinzel text-2xl sm:text-[28px] font-normal text-[#C5A47E] leading-none shrink-0">
                            {{ sprintf('%02d', $dIdx + 1) }}
                        </span>
                        <h3 class="font-playfair text-xl sm:text-2xl font-normal text-[#1C1B1A] leading-snug">
                            {{ $dTitle }}
                        </h3>
                    </div>
                    @if(!empty($dDesc))
                        <p class="font-inter font-light text-xs sm:text-sm text-[#666461] leading-relaxed max-w-xl">
                            {{ $dDesc }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
