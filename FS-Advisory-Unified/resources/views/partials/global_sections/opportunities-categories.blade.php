@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $categoriesBlock = $categories ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-opportunities')->where(function ($q) {
        $q->where('id', 'opp-categories')->orWhere('section_key', 'OpportunitiesSection')->orWhere('section_key', 'categories');
    })->first()?->content ?? []));
    $defaultCategoryCards = [
        ['title' => 'Family Living', 'description' => 'Communities designed for families and long-term happiness.', 'image' => 'fam_livin.webp', 'logo' => 'Layer_1.png'],
        ['title' => 'Investment', 'description' => 'High-potential opportunities focused on capital growth and rental returns.', 'image' => 'investment.webp', 'logo' => 'Layer_1 (1).png'],
        ['title' => 'Luxury', 'description' => 'Exceptional properties for those who seek the finest in lifestyle and design.', 'image' => 'luxury.webp', 'logo' => 'Layer_1 (2).png'],
    ];

    $categoryCards = [];
    if (!empty($categoriesBlock['items']) && is_array($categoriesBlock['items'])) {
        foreach ($categoriesBlock['items'] as $idx => $it) {
            $categoryCards[] = [
                'title' => $it['label'] ?? $it['title'] ?? ($defaultCategoryCards[$idx]['title'] ?? ''),
                'description' => $it['value'] ?? $it['description'] ?? ($defaultCategoryCards[$idx]['description'] ?? ''),
                'image' => !empty($it['image']) ? ltrim($it['image'], '/') : ($defaultCategoryCards[$idx]['image'] ?? 'fam_livin.webp'),
                'logo' => !empty($it['icon']) ? ltrim($it['icon'], '/') : ($defaultCategoryCards[$idx]['logo'] ?? 'Layer_1.png'),
            ];
        }
    } else {
        $categoryCards = $defaultCategoryCards;
    }
    $sectionTitle = $categoriesBlock['title'] ?? 'EXPLORE OPPORTUNITIES BY CATEGORY';
    $sectionBody = $categoriesBlock['body'] ?? 'Discover properties and communities that match your lifestyle, your goals, and your vision for the future.';
@endphp

<section id="portfolio-categories-global" class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-28 border-y border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20 space-y-12 lg:space-y-16">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <h2
                class="font-cinzel text-3xl sm:text-4xl lg:text-[44px] font-normal tracking-wide text-[#BFA16A] uppercase leading-tight">
                {{ $sectionTitle }}
            </h2>
            <p
                class="font-inter font-light text-sm sm:text-[15px] lg:text-[16px] text-[#7A756F] leading-relaxed max-w-xl mx-auto">
                {{ $sectionBody }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($categoryCards as $card)
                <div class="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer"
                    onclick="window.openBookingModal()">
                    <div class="relative w-full h-[260px] sm:h-[280px] lg:h-[300px] overflow-hidden">
                        <img src="{{ asset($card['image']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($card['image'])) }}"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" width="800" height="600" loading="lazy">
                    </div>

                    <div class="relative z-10 flex justify-center -mt-6">
                        <div
                            class="w-12 h-12 rounded-[6px] bg-white border border-[#E8E3DA] shadow-md flex items-center justify-center p-2.5 bg-white/95 backdrop-blur-sm group-hover:border-[#BFA16A] transition-colors">
                            <img src="{{ asset($card['logo']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($card['logo'])) }}"
                                class="w-6 h-6 object-contain" onerror="this.style.display='none'" width="200" height="56" loading="lazy">
                        </div>
                    </div>

                    <div class="p-6 sm:p-8 pt-3 pb-8 text-center flex-1 flex flex-col justify-start space-y-2">
                        <h3 class="font-poppins font-bold text-lg sm:text-[20px] text-[#1C1B1A]">
                            {{ $card['title'] }}
                        </h3>
                        <p
                            class="font-inter font-light text-xs sm:text-[14px] text-[#7A756F] leading-relaxed max-w-[270px] mx-auto">
                            {{ $card['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>