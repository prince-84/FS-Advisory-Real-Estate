@php
    $defaultArticles = [
        [
            'image' => 'outlook.webp',
            'category' => 'MARKET OUTLOOK',
            'line1' => 'DUBAI REAL ESTATE',
            'line2' => 'MARKET OUTLOOK 2024',
            'link' => url('/insights/dubai-real-estate-market-outlook-2024'),
        ],
        [
            'image' => 'invest.webp',
            'category' => 'INVESTMENT GUIDE',
            'line1' => 'VILLA VS APARTMENT:',
            'line2' => 'WHICH IS RIGHT FOR YOU?',
            'link' => url('/insights/villa-vs-apartment-which-is-right-for-you'),
        ],
        [
            'image' => 'buyer.webp',
            'category' => 'BUYER GUIDE',
            'line1' => 'UNDERSTANDING PAYMENT',
            'line2' => 'PLANS IN DUBAI',
            'link' => url('/insights/understanding-payment-plans-in-dubai'),
        ],
        [
            'image' => 'spotlight.webp',
            'category' => 'COMMUNITY SPOTLIGHT',
            'line1' => 'WHY FAMILY LIVING',
            'line2' => 'COMMUNITIES ARE IN DEMAND',
            'link' => url('/insights/why-family-living-communities-are-in-demand'),
        ],
    ];

    $articles = [];
    $customItems = !empty($globalSection?->content['items']) && is_array($globalSection->content['items']) ? $globalSection->content['items'] : [];

    if (!empty($customItems)) {
        foreach ($customItems as $idx => $ci) {
            $defFallback = $defaultArticles[$idx % 4] ?? $defaultArticles[0];
            $rawTitle = $ci['title'] ?? $ci['label'] ?? ($defFallback['line1'] ?? '');
            $rawText = $ci['text'] ?? $ci['description'] ?? ($defFallback['line2'] ?? '');
            $img = !empty($ci['image']) ? $ci['image'] : ($defFallback['image'] ?? 'outlook.webp');
            $cat = $ci['subtitle'] ?? $ci['badge'] ?? $ci['category'] ?? ($defFallback['category'] ?? 'MARKET INSIGHT');
            
            $l1 = $rawTitle;
            $l2 = $rawText;

            // If rawTitle contains colon or both lines are in rawTitle:
            if (empty($rawText) || $rawText === $rawTitle) {
                $parts = explode(':', $rawTitle);
                if (count($parts) > 1) {
                    $l1 = $parts[0] . ':';
                    $l2 = trim(implode(':', array_slice($parts, 1)));
                } else {
                    $words = explode(' ', $rawTitle);
                    $mid = ceil(count($words) / 2);
                    $l1 = implode(' ', array_slice($words, 0, $mid));
                    $l2 = implode(' ', array_slice($words, $mid));
                }
            }

            $imgSrc = str_starts_with($img, 'http') ? $img : asset(ltrim($img, '/'));
            $artLink = !empty($ci['link']) ? (str_starts_with($ci['link'], 'http') ? $ci['link'] : url($ci['link'])) : ($defFallback['link'] ?? url('/insights'));

            $articles[] = [
                'image_url' => $imgSrc,
                'category' => strtoupper($cat),
                'line1' => strtoupper($l1),
                'line2' => strtoupper($l2),
                'link' => $artLink,
            ];
        }
    } else {
        $dynArticles = \App\Models\Page::where('slug', 'like', 'insights/%')
            ->orWhere('id', 'like', 'insight-%')
            ->take(4)->get();

        if ($dynArticles->count() > 0) {
            foreach ($dynArticles as $idx => $art) {
                $defFallback = $defaultArticles[$idx % 4] ?? $defaultArticles[0];
                $artHero = $art->blocks->firstWhere('type', 'InsightHeroSection') ?? $art->blocks->first();
                $heroData = $artHero ? ($artHero->content ?? []) : [];
                $img = $heroData['image'] ?? ($heroData['images'][0]['url'] ?? $defFallback['image']);
                $cat = $heroData['subtitle'] ?? ($heroData['category'] ?? $defFallback['category']);
                $title = $art->page_name ?: $art->title;

                $parts = explode(':', $title);
                if (count($parts) > 1) {
                    $l1 = $parts[0] . ':';
                    $l2 = trim(implode(':', array_slice($parts, 1)));
                } else {
                    $words = explode(' ', $title);
                    $mid = ceil(count($words) / 2);
                    $l1 = implode(' ', array_slice($words, 0, $mid));
                    $l2 = implode(' ', array_slice($words, $mid));
                }

                $imgSrc = str_starts_with($img, 'http') ? $img : asset(ltrim($img, '/'));

                $articles[] = [
                    'image_url' => $imgSrc,
                    'category' => strtoupper($cat),
                    'line1' => strtoupper($l1),
                    'line2' => strtoupper($l2),
                    'link' => url('/insights/' . $art->slug),
                ];
            }
        } else {
            foreach ($defaultArticles as $da) {
                $articles[] = [
                    'image_url' => asset($da['image']),
                    'category' => $da['category'],
                    'line1' => $da['line1'],
                    'line2' => $da['line2'],
                    'link' => $da['link'],
                ];
            }
        }
    }
@endphp

<section id="insights-grid-global" class="w-full bg-[#FAF8F5] py-14 sm:py-20 lg:py-24 border-y border-[#E8E3DA] overflow-hidden">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-10 sm:space-y-12">
        <!-- Section Header -->
        <div class="text-center space-y-2">
            <span class="font-inter text-xs sm:text-[13px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                {{ $globalSection?->content['subtitle'] ?? 'RESEARCH & ANALYSIS' }}
            </span>
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.2] text-[#1C1B1A]">
                {{ $globalSection?->content['heading'] ?? $globalSection?->content['title'] ?? 'Latest Market Reports & Perspectives' }}
            </h2>
        </div>

        <!-- 4 Cards Grid - Matches Insights Page & Visual Thumbnail Standard -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 justify-items-center">
            @foreach($articles as $art)
                <a href="{{ $art['link'] }}" class="w-full max-w-[360px] bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-xs hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer h-full">
                    <!-- Image Container -->
                    <div class="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                        <img src="{{ $art['image_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($art['image_url']) }}"
                            class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-[1.03]" width="800" height="600" loading="lazy">
                    </div>

                    <!-- Text Card Area -->
                    <div class="w-full p-5 sm:p-6 flex flex-col justify-between flex-1 bg-white space-y-3">
                        <div class="space-y-2.5">
                            <!-- Category Pill / Label -->
                            <span class="font-poppins font-normal text-xs sm:text-[12.5px] tracking-[0.14em] text-[#171717] group-hover:text-[#BFA16A] uppercase block transition-colors">
                                {{ $art['category'] }}
                            </span>

                            <!-- Title - Cinzel, Exactly 2 lines, #171717 -->
                            <h3 class="font-cinzel font-normal text-xs sm:text-[13.5px] lg:text-[14.5px] xl:text-[15.5px] text-[#171717] leading-[22px] sm:leading-[24px] lg:leading-[26px] uppercase tracking-normal group-hover:text-[#BFA16A] transition-colors">
                                <span class="block">{{ $art['line1'] }}</span>
                                <span class="block text-[#171717] group-hover:text-[#BFA16A] transition-colors">{{ $art['line2'] }}</span>
                            </h3>
                        </div>

                        <!-- Read Full Report / Arrow Footer -->
                        <div class="pt-3 border-t border-[#F2EFE9] flex items-center justify-between text-[11px] sm:text-xs font-inter font-medium text-[#BFA16A] group-hover:text-[#9E7B3B] transition-colors">
                            <span>Read Full Report</span>
                            <span class="transform group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
