<!-- GLOBAL SECTION: OUR MARKETS (EXACT 1:1 MATCH TO ABOUT PAGE) -->
@php
    $defaultMarketCards = [
        ['title' => 'Dubai, UAE', 'label' => 'Dubai, UAE', 'image' => 'dubai.webp'],
        ['title' => 'Karachi, Pakistan', 'label' => 'Karachi, Pakistan', 'image' => 'karachi.webp'],
        ['title' => 'Miami, USA', 'label' => 'Miami, USA', 'image' => 'miami.webp'],
    ];
    $marketCards = !empty($globalSection?->content['items']) && is_array($globalSection->content['items'])
        ? $globalSection->content['items']
        : $defaultMarketCards;
    $marketHeading = trim(strip_tags($globalSection?->content['heading'] ?? $globalSection?->content['title'] ?? 'OUR MARKETS'));
@endphp
<section class="w-full bg-white py-14 lg:py-20 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-8 lg:space-y-10">
        <!-- Left-Aligned Header -->
        <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-[40px] font-normal text-[#1C1B1A] uppercase tracking-wider">
            {{ $marketHeading }}
        </h2>

        <!-- 3 Clean Market Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($marketCards as $mIdx => $mItem)
                @php
                    $mTitle = trim(strip_tags($mItem['title'] ?? $mItem['label'] ?? ''));
                    $mRawImage = ltrim($mItem['image'] ?? (['dubai.webp', 'karachi.webp', 'miami.webp'][$mIdx] ?? 'dubai.webp'), '/');
                @endphp
                <div class="group cursor-pointer">
                    <div
                        class="w-full h-[240px] sm:h-[270px] lg:h-[300px] rounded-[8px] overflow-hidden mb-4 shadow-sm border border-[#E8E3DA]/60 bg-[#F9F7F2]">
                        <img src="{{ asset($mRawImage) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($mRawImage)) }}"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" width="800" height="600" loading="lazy">
                    </div>
                    <div>
                        <h3 class="font-poppins text-base sm:text-lg font-medium text-[#1C1B1A]">
                            {{ $mTitle }}
                        </h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
