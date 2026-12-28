@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['InsightsHeroSection'] ?? $blocks['ins-hero'] ?? [];
        $cards = $blocks['InsightsCardsSection'] ?? $blocks['ins-cards'] ?? [];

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
        if (isset($dynamicArticles) && $dynamicArticles->count() > 0) {
            foreach ($dynamicArticles as $art) {
                $artHero = $art->blocks->firstWhere('type', 'InsightHeroSection')
                    ?? $art->blocks->firstWhere('section_key', 'ins-hero')
                    ?? $art->blocks->first();
                $heroData = $artHero ? ($artHero->content ?? []) : [];
                $img = $heroData['image'] ?? ($heroData['images'][0]['url'] ?? 'outlook.webp');
                $cat = $heroData['subtitle'] ?? ($heroData['category'] ?? 'MARKET OUTLOOK');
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

                $articles[] = [
                    'image' => ltrim($img, '/'),
                    'category' => strtoupper($cat),
                    'line1' => strtoupper($l1),
                    'line2' => strtoupper($l2),
                    'link' => url('/insights/' . $art->slug),
                ];
            }
        } elseif (!empty($cards['items']) && is_array($cards['items'])) {
            foreach ($cards['items'] as $idx => $it) {
                $cat = !empty($it['category']) ? $it['category'] : (!empty($it['badge']) ? $it['badge'] : (!empty($it['label']) ? $it['label'] : ($defaultArticles[$idx]['category'] ?? 'MARKET INSIGHT')));
                $val = !empty($it['value']) ? $it['value'] : '';
                $l1 = !empty($it['line1']) ? $it['line1'] : ($it['title'] ?? '');
                $l2 = !empty($it['line2']) ? $it['line2'] : ($it['text'] ?? '');
                if (!$l1 && !$l2 && $val) {
                    $parts = explode(':', $val);
                    if (count($parts) > 1) {
                        $l1 = $parts[0] . ':';
                        $l2 = trim(implode(':', array_slice($parts, 1)));
                    } else {
                        $words = explode(' ', $val);
                        $mid = ceil(count($words) / 2);
                        $l1 = implode(' ', array_slice($words, 0, $mid));
                        $l2 = implode(' ', array_slice($words, $mid));
                    }
                }
                $articles[] = [
                    'image' => !empty($it['image']) ? ltrim($it['image'], '/') : ($defaultArticles[$idx]['image'] ?? 'outlook.webp'),
                    'category' => strtoupper($cat),
                    'line1' => strtoupper($l1 ?: ($defaultArticles[$idx]['line1'] ?? '')),
                    'line2' => strtoupper($l2 ?: ($defaultArticles[$idx]['line2'] ?? '')),
                    'link' => !empty($it['link']) ? $it['link'] : ($defaultArticles[$idx]['link'] ?? route('insights')),
                ];
            }
        } else {
            $articles = $defaultArticles;
        }
    @endphp

    <!-- 1. INSIGHTS HERO (IMAGE 2 DESIGN) -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div
                class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2">
            </div>
            @php
                $insightsHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'insight_hero.webp';
                $cleanInsightsHeroImg = ltrim($insightsHeroImg, '/');
            @endphp
            <img src="{{ str_starts_with($insightsHeroImg, 'http') ? $insightsHeroImg : asset($cleanInsightsHeroImg) }}"
                alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($insightsHeroImg, 'http') ? $insightsHeroImg : asset($cleanInsightsHeroImg)) }}" class="w-full h-full object-cover object-center" width="1600" height="900">
            <!-- Right Arrow - Icon only with drop-shadow -->
            <div
                class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </div>
        </div>

        <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
            <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
                <!-- Subtitle -->
                <span
                    class="inline-block font-inter text-xs sm:text-[13px] font-normal tracking-[0.2em] leading-tight text-[#88857F] uppercase">
                    {{ $hero['subtitle'] ?? 'MARKET INSIGHTS' }}
                </span>

                <!-- Headline -->
                <h1
                    class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal leading-[1.18] tracking-normal uppercase">
                    <span class="block">
                        <span class="text-[#C5A47E] font-normal">INTELLIGENCE</span>
                        <span class="text-[#1C1B1A] font-normal"> THAT DRIVES</span>
                    </span>
                    <span class="block text-[#1C1B1A] font-normal mt-1">BETTER DECISIONS.</span>
                </h1>

                <!-- Description Paragraph -->
                <p
                    class="font-poppins text-xs sm:text-sm lg:text-[14.5px] text-[#666461] font-light leading-relaxed max-w-xl">
                    {{ $hero['body'] ?? 'Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.' }}
                </p>

                <!-- Action Button -->
                <div class="pt-4 lg:pt-6">
                    <button type="button"
                        onclick="document.getElementById('insights-grid')?.scrollIntoView({behavior: 'smooth'}) || window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                        {{ $hero['buttonText'] ?? 'EXPLORE ALL INSIGHTS' }}
                    </button>
                </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- INSIGHTS GRID SECTION (IMAGE 2 DESIGN) -->
    <section id="insights-grid" class="w-full bg-white py-14 lg:py-20 border-y border-[#E8E3DA] overflow-hidden">
        <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <!-- 4 Cards Grid - Evenly distributed -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 justify-items-center">
                @foreach ($articles as $item)
                    <a href="{{ $item['link'] ?? route('insights') }}"
                        class="w-full max-w-[360px] bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer">
                        <!-- Image Container - Aspect fit -->
                        <div class="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                            <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image'])) }}"
                                class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-[1.03]" width="800" height="600" loading="lazy">
                        </div>

                        <!-- Text Card Area -->
                        <div class="w-full p-5 sm:p-6 flex flex-col justify-start space-y-2.5 bg-white flex-1">
                            <!-- Card Category - Poppins, #171717, Regular -->
                            <span
                                class="font-poppins font-normal text-xs sm:text-[12.5px] tracking-[0.14em] text-[#171717] uppercase block">
                                {{ $item['category'] }}
                            </span>

                            <!-- Title - Cinzel, #171717, Regular, Exactly 2 lines -->
                            <h3
                                class="font-cinzel font-normal text-xs sm:text-[13.5px] lg:text-[14.5px] xl:text-[15.5px] text-[#171717] leading-[22px] sm:leading-[24px] lg:leading-[26px] uppercase tracking-normal group-hover:text-[#BFA16A] transition-colors">
                                <span class="block whitespace-nowrap">{{ $item['line1'] }}</span>
                                <span class="block whitespace-nowrap">{{ $item['line2'] }}</span>
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- In-Depth Full Content Section (CMS) -->
    @include('partials.full_content')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- Frequently Asked Questions (CMS) -->
    @include('partials.page_faqs')

    <!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection