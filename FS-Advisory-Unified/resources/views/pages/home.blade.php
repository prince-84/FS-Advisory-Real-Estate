@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['HeroSection'] ?? $blocks['home-hero'] ?? [];
        $stats = $blocks['HomeStatsSection'] ?? $blocks['home-stats'] ?? [];
        $who = $blocks['WhoWeAreHomeSection'] ?? $blocks['home-whoweare'] ?? [];
        $opps = $blocks['FeaturedOpportunitiesSection'] ?? $blocks['home-opportunities'] ?? [];
        $buyRent = $blocks['BuyRentShowcaseSection'] ?? $blocks['home-buy-rent'] ?? [];
        $luxuryProps = $blocks['LuxuryPropertiesSection'] ?? $blocks['home-luxury-properties'] ?? [];
        $promptBlock = $blocks['PromptConsultationSection'] ?? $blocks['home-prompt-consultation'] ?? [];
        $visitOfficeBlock = $blocks['VisitOfficeSection'] ?? $blocks['home-visit-office'] ?? [];
        $blogCardsBlock = $blocks['BlogCardsSection'] ?? $blocks['home-blog-cards'] ?? [];
        $insights = $blocks['InsightsSection'] ?? $blocks['home-insights'] ?? [];
        $offplan = $blocks['OffPlanPropertiesSection'] ?? $blocks['home-offplan'] ?? [];
        $reviewsList = (isset($reviews) && count($reviews)) ? $reviews : ($blocks['ReviewsHomeSection'] ?? $blocks['home-reviews'] ?? []);
        $buyerGuide = $blocks['BuyerGuideHomeSection'] ?? $blocks['home-buyerguide'] ?? [];
    @endphp

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:HeroSection'])

    <!-- 1. HERO SECTION -->
    <section id="home" class="relative w-full min-h-[90vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <!-- Background / Right Image Container -->
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div
                class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2">
            </div>
            @php
                $homeHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'home_hero.png';
                $cleanHomeHeroImg = ltrim($homeHeroImg, '/');
            @endphp
            <img src="{{ str_starts_with($homeHeroImg, 'http') ? $homeHeroImg : asset($cleanHomeHeroImg) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($homeHeroImg, 'http') ? $homeHeroImg : asset($cleanHomeHeroImg)) }}"
                class="w-full h-full object-cover object-center" width="1600" height="900">
        </div>

        <!-- Content Container -->
        <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
            <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">

                <div class="space-y-4">
                    <span
                        class="inline-block font-inter text-xs sm:text-sm lg:text-base font-normal tracking-[0.2em] leading-tight text-[#171717] uppercase">
                        {{ $hero['subtitle'] ?? 'ADVISORY FIRST. ALWAYS.' }}
                    </span>

                    @php
                        $rawHeroTitle = $hero['title'] ?? 'BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.';
                        $cleanHeroTitle = trim(strip_tags($rawHeroTitle));
                        $titleLines = preg_split('/(?<=[.!?])\s+|\r\n|\n/', $cleanHeroTitle);
                        $titleLines = array_values(array_filter(array_map('trim', $titleLines), 'strlen'));
                    @endphp
                    <h1 id="home-hero-heading"
                        class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.18] tracking-tight">
                        @if(count($titleLines) >= 3)
                            <span class="block font-normal">{{ $titleLines[0] }}</span>
                            <span class="block text-[#B89562] font-normal my-1">{{ $titleLines[1] }}</span>
                            <span class="block font-normal">{{ implode(' ', array_slice($titleLines, 2)) }}</span>
                        @elseif(count($titleLines) === 2)
                            <span class="block font-normal">{{ $titleLines[0] }}</span>
                            <span class="block text-[#B89562] font-normal my-1">{{ $titleLines[1] }}</span>
                        @else
                            @php
                                $heroWords = preg_split('/\s+/', $cleanHeroTitle, -1, PREG_SPLIT_NO_EMPTY);
                            @endphp
                            <span class="block font-normal" data-hero-auto-lines="true">@foreach($heroWords as $word)<span class="hero-word">{{ $word }}</span>@if(!$loop->last) @endif @endforeach</span>
                        @endif
                    </h1>

                    @if(count($titleLines) === 1)
                        <script>
                            (function () {
                                const container = document.querySelector('#home-hero-heading [data-hero-auto-lines]');
                                if (!container) return;

                                function colorSecondLineGold() {
                                    const words = Array.from(container.querySelectorAll('.hero-word'));
                                    if (!words.length) return;

                                    // Reset colors first so line measurement is accurate
                                    words.forEach((w) => { w.style.color = ''; });

                                    let lineIndex = 0;
                                    let currentTop = words[0].offsetTop;

                                    words.forEach((word) => {
                                        if (Math.abs(word.offsetTop - currentTop) > 6) {
                                            lineIndex++;
                                            currentTop = word.offsetTop;
                                        }
                                        if (lineIndex === 1) {
                                            word.style.color = '#B89562';
                                        }
                                    });
                                }

                                colorSecondLineGold();
                                if (document.fonts && document.fonts.ready) {
                                    document.fonts.ready.then(colorSecondLineGold);
                                }
                                window.addEventListener('resize', () => {
                                    window.requestAnimationFrame(colorSecondLineGold);
                                });
                            })();
                        </script>
                    @endif
                </div>

                <div class="w-full max-w-md h-[1px] bg-[#E2DBD0] my-6"></div>

                @php
                    $homeHeroBody = $hero['body'] ?? 'Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.';
                @endphp
                @if(!empty(trim(strip_tags($homeHeroBody))))
                    <div class="font-poppins text-sm sm:text-base lg:text-[16px] font-light text-[#666461] leading-[1.65] max-w-xl tracking-[0.02em] [&_p]:leading-[1.65] [&_p]:mb-2 [&_p:last-child]:mb-0">
                        {!! str_contains($homeHeroBody, '<') ? $homeHeroBody : '<p>' . e($homeHeroBody) . '</p>' !!}
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-8 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-[13px] tracking-wider uppercase shadow-md transition-all duration-300 transform hover:-translate-y-0.5">
                        {{ $hero['buttonText'] ?? 'BOOK CONSULTATION' }}
                    </button>

                    <a href="{{ route('opportunities') }}"
                        class="px-8 py-3.5 rounded-md border border-[#BFA16A] text-[#1C1B1A] hover:bg-[#BFA16A] hover:text-white font-poppins font-medium text-[13px] tracking-wider uppercase transition-all duration-300">
                        {{ $hero['secondaryButtonText'] ?? 'EXPLORE OPPORTUNITIES' }}
                    </a>
                </div>

            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    @include('partials.watch_stories', [
        'watchBlock' => $blocks['WatchStoriesSection'] ?? ($blocks['home-watch-stories'] ?? []),
        'watchBlockModel' => $page?->blocks->firstWhere('section_key', 'WatchStoriesSection') ?? $page?->blocks->firstWhere('id', 'home-watch-stories'),
    ])

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:WhoWeAreHomeSection'])

    <!-- 3. WHO WE ARE SECTION -->
    <section class="w-full bg-white py-16 lg:py-24 overflow-hidden">
        <div class="w-full flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-8">
            <div
                class="w-full lg:w-[55%] xl:w-[52%] pl-8 sm:pl-12 lg:pl-16 xl:pl-20 2xl:pl-[max(5rem,calc((100vw-1440px)/2+5rem))] pr-6 lg:pr-8 space-y-6 sm:space-y-8">
                <span
                    class="font-inter text-base sm:text-lg lg:text-[18px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                    {{ $who['subtitle'] ?? 'WHO WE ARE' }}
                </span>

                @php
                    $whoTitle = trim(strip_tags($who['title'] ?? "We don't sell properties. We build strategies."));
                    $whoLines = preg_split('/(?<=[.!?])\s+|\r\n|\n/', $whoTitle);
                    $whoLines = array_values(array_filter(array_map('trim', $whoLines), 'strlen'));
                @endphp
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.2]">
                    @if(count($whoLines) >= 2)
                        <span class="block text-[#1C1B1A]">{{ $whoLines[0] }}</span>
                        <span class="block text-[#C5A47E] mt-1">{{ implode(' ', array_slice($whoLines, 1)) }}</span>
                    @else
                        <span class="block text-[#1C1B1A]">{{ $whoTitle }}</span>
                    @endif
                </h2>

                <p
                    class="font-poppins text-sm sm:text-base lg:text-[16px] font-light text-[#666461] leading-relaxed max-w-2xl">
                    {{ $who['body'] ?? 'Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.' }}
                </p>

                @php
                    $defaultWhoItems = [
                        ['title' => 'Goal-Focused', 'text' => 'Solutions aligned with your vision', 'icon' => 'g.png'],
                        ['title' => 'Market Insight', 'text' => 'Data-driven analysis for decisions', 'icon' => 'mar.png'],
                        ['title' => 'Independent advice', 'text' => 'Unbiased guidance protecting interests', 'icon' => 'ind.png'],
                    ];
                    $whoItems = !empty($who['items']) && is_array($who['items']) ? $who['items'] : $defaultWhoItems;
                    $fallbackIcons = ['g.png', 'mar.png', 'ind.png'];
                    $itemsCount = count($whoItems);
                    $gridCols = $itemsCount === 1 ? 'grid-cols-1' : ($itemsCount === 2 ? 'grid-cols-1 sm:grid-cols-2' : ($itemsCount === 4 ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'));
                @endphp
                <div class="grid {{ $gridCols }} gap-4 sm:gap-4 lg:gap-5 xl:gap-6 pt-2 pb-2">
                    @foreach($whoItems as $wIdx => $wItem)
                        @php
                            $wTitle = $wItem['title'] ?? $wItem['label'] ?? '';
                            $wText = $wItem['text'] ?? $wItem['value'] ?? '';
                            $wIcon = ltrim($wItem['icon'] ?? ($fallbackIcons[$wIdx % 3] ?? 'g.png'), '/');
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset($wIcon) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($wIcon)) }}" class="w-5 h-5 object-contain shrink-0" width="64" height="64" loading="lazy">
                                <h3 class="font-poppins font-semibold text-xs sm:text-sm lg:text-[15px] xl:text-[16px] text-[#1C1B1A] leading-tight">
                                    {{ $wTitle }}
                                </h3>
                            </div>
                            <p class="font-poppins text-xs text-[#88857F] leading-relaxed">{{ $wText }}</p>
                        </div>
                    @endforeach
                </div>

                @if(!empty($who['buttonText']))
                    <div class="pt-2">
                        <a href="{{ $who['buttonUrl'] ?? route('about') }}"
                            class="inline-block px-7 py-3.5 rounded-lg bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300">
                            {{ $who['buttonText'] }}
                        </a>
                    </div>
                @endif
            </div>

            <div
                class="w-full lg:w-[45%] xl:w-[48%] h-[380px] sm:h-[460px] lg:h-[520px] rounded-l-2xl overflow-hidden shadow-lg border-y border-l border-[#E8E3DA]">
                <img src="{{ asset('whoweare.png') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('whoweare.png')) }}"
                    class="w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:HomeStatsSection'])

    <!-- 2. STATS SECTION -->
    @php
        $defaultHomeStats = [
            ['figure' => '500+', 'label' => '500+', 'text' => 'Families Advised', 'value' => 'Families Advised'],
            ['figure' => 'AED 1.2B+', 'label' => 'AED 1.2B+', 'text' => 'Transaction Value', 'value' => 'Transaction Value'],
            ['figure' => '100%', 'label' => '100%', 'text' => 'Client First Approach', 'value' => 'Client First Approach'],
            ['figure' => '10+', 'label' => '10+', 'text' => 'Years of Experience', 'value' => 'Years of Experience'],
        ];
        $homeStatsList = !empty($stats['items']) && is_array($stats['items']) ? $stats['items'] : $defaultHomeStats;
    @endphp
    @if($stats['isVisible'] ?? $stats['is_visible'] ?? true)
    <section class="w-full bg-white py-12 sm:py-16 lg:py-16">
        <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E8E3DA]">
                @foreach($homeStatsList as $index => $item)
                    @php
                        $fig = $item['figure'] ?? $item['label'] ?? '';
                        $lbl = $item['text'] ?? $item['value'] ?? '';
                        $alignClass = $index === 0 ? 'text-left pl-0 pr-4 sm:pr-6' : ($index === count($homeStatsList) - 1 ? 'text-right pr-0 pl-4 sm:pl-6' : 'text-center px-4 sm:px-6');
                    @endphp
                    <div class="flex flex-col items-center justify-center {{ $alignClass }} py-6 sm:py-8 md:py-4 group">
                        <span class="font-poppins text-3xl sm:text-4xl lg:text-[32px] font-bold text-[#1C1B1A] tracking-tight mb-1.5 transition-colors duration-300">
                            {{ $fig }}
                        </span>
                        <span class="font-poppins text-xs sm:text-sm lg:text-[16px] font-light text-[#7A756F] whitespace-nowrap">
                            {{ $lbl }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FeaturedOpportunitiesSection'])

    <!-- 4. FEATURED OPPORTUNITIES SECTION -->
    @php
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

    <section id="featured-opportunities" class="w-full bg-[#FAF8F5] py-16 lg:py-24 border-t border-[#E8E3DA]">
        <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">

            <!-- Header Title Row -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 lg:mb-12 gap-6">
                <div class="space-y-2">
                    <span
                        class="font-inter text-xs sm:text-sm font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                        {{ $oppSubtitle }}
                    </span>
                    <h2
                        class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.18] tracking-normal text-[#1C1B1A]">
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

    <!-- 4.5 BUY & RENT INTERACTIVE HOVER SHOWCASE SECTION -->
    @php
        $buyRentBlockModel = $page?->blocks->firstWhere('section_key', 'BuyRentShowcaseSection') ?? $page?->blocks->firstWhere('id', 'home-buy-rent');
        $showBuyRent = !$buyRentBlockModel || $buyRentBlockModel->is_visible !== false;
    @endphp
    @if($showBuyRent)
        @include('partials.buy_rent_showcase_section', ['buyRentBlock' => $buyRent])
    @endif

    <!-- 4.55 LUXURY PROPERTIES FILTERABLE SECTION (BELOW BUY/RENT, ABOVE BLOG) -->
    @php
        $luxPropsModel = $page?->blocks->firstWhere('section_key', 'LuxuryPropertiesSection') ?? $page?->blocks->firstWhere('id', 'home-luxury-properties');
        $showLuxProps = !$luxPropsModel || $luxPropsModel->is_visible !== false;
    @endphp
    @if($showLuxProps)
        @include('partials.luxury_properties_section', ['luxuryBlock' => $luxuryProps])
    @endif

    <!-- 4.58 PROMPT CONSULTATION BANNER (BELOW LUXURY PROPERTIES, ABOVE BLOG) -->
    @php
        $promptModel = $page?->blocks->firstWhere('section_key', 'PromptConsultationSection') ?? $page?->blocks->firstWhere('id', 'home-prompt-consultation');
        $showPrompt = !$promptModel || $promptModel->is_visible !== false;
    @endphp
    @if($showPrompt)
        @include('partials.prompt_consultation_section', ['promptBlock' => $promptBlock])
    @endif

    <!-- 4.59 VISIT OUR OFFICE CAROUSEL SECTION (ABOVE BLOG) -->
    @php
        $visitOfficeModel = $page?->blocks->firstWhere('section_key', 'VisitOfficeSection') ?? $page?->blocks->firstWhere('id', 'home-visit-office');
        $showVisitOffice = !$visitOfficeModel || $visitOfficeModel->is_visible !== false;
    @endphp
    @if($showVisitOffice)
        @include('partials.visit_office_section', ['officeBlock' => $visitOfficeBlock])
    @endif

    <!-- 4.6 BLOG CARDS SECTION (CMS TAB) -->
    @php
        $blogCardsModel = $page?->blocks->firstWhere('section_key', 'BlogCardsSection') ?? $page?->blocks->firstWhere('id', 'home-blog-cards');
        $showBlogCards = !$blogCardsModel || $blogCardsModel->is_visible !== false;
    @endphp
    @if($showBlogCards)
        @include('partials.blog_cards_section', ['blogContent' => $blogCardsBlock])
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:OffPlanPropertiesSection'])

    <!-- 5. OFF-PLAN PROPERTIES IN DUBAI CONTENT SECTION -->
    <section id="off-plan-properties" class="w-full bg-white py-16 lg:py-24 overflow-hidden">
        <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <div class="space-y-10 sm:space-y-12 max-w-[1280px]">
                @if(!empty($offplan['body']))
                    <div class="rich-text-content max-w-none">
                        {!! $offplan['body'] !!}
                    </div>
                @else
                    <!-- Section 1: Overview -->
                    <div class="space-y-4">
                        <h2
                            class="font-inter font-semibold text-2xl sm:text-[28px] lg:text-[32px] text-[#1C1B1A] leading-tight tracking-tight">
                            {{ $offplan['title'] ?? 'Off-Plan Properties in Dubai' }}
                        </h2>
                        <div class="space-y-4 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            <p>
                                Off-plan property in Dubai refers to the purchase of a new home directly from the developer
                                before construction is complete, typically at a launch price and with a flexible, staged payment
                                plan. It has become the most widely used route into the Dubai real estate market, accounting for
                                roughly three-quarters of all transactions in the emirate.
                            </p>
                            <p>
                                Offplans.com lists more than 2,000 live off-plan projects from Dubai's leading developers,
                                complete with verified pricing, detailed payment plans, and floor plans, giving investors a
                                single, reliable source to research and compare opportunities across the city.
                            </p>
                            <p>
                                If you are new to off-plan investing, we recommend starting with our complete Off-Plan Dubai
                                Guide, browsing our curated list of off-plan projects in Dubai and off-plan apartments in Dubai,
                                comparing payment plans across developers, or exploring the full catalogue of live off-plan
                                projects currently on the market.
                            </p>
                        </div>
                    </div>

                    <!-- Section 2: Why Buy -->
                    <div class="space-y-4">
                        <h3 class="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                            Why Buy Off-Plan Property in Dubai?
                        </h3>
                        <p class="font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            Off-plan is the preferred entry point for most investors because it brings together several distinct
                            advantages in a single transaction:
                        </p>
                        <ul
                            class="list-disc pl-5 sm:pl-6 space-y-2.5 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            <li>
                                Lower entry price. Off-plan units are typically priced below comparable ready properties, since
                                developers offer launch-stage pricing to attract early buyers.
                            </li>
                            <li>
                                Staged payments. Rather than paying the full purchase price upfront, buyers pay in instalments
                                spread across the construction period, keeping capital available for other investments.
                            </li>
                            <li>
                                Favourable tax environment. Dubai imposes no annual property tax, no tax on rental income, and
                                no capital gains tax, allowing investors to retain a greater share of their returns.
                            </li>
                            <li>
                                Golden Visa eligibility. A property purchase of AED 2 million or more can qualify the buyer for
                                a 10-year UAE Golden Visa, offering long-term residency benefits.
                            </li>
                            <li>
                                Escrow-protected payments. Every off-plan payment is held in a government-regulated escrow
                                account and released to the developer only once construction milestones have been independently
                                certified, ensuring that funds are tied directly to verified progress on site.
                            </li>
                        </ul>
                        <p class="font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            Together, these factors make off-plan property one of the most accessible and structurally protected
                            ways to enter the Dubai real estate market, whether for personal use or investment purposes.
                        </p>
                    </div>

                    <!-- Section 3: How to Buy -->
                    <div class="space-y-4">
                        <h3 class="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                            How to Buy an Off-Plan Property in Dubai
                        </h3>
                        <p class="font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            The purchasing process is transparent and well-regulated, and it is open to international buyers
                            with no residency requirement. It generally follows five key stages:
                        </p>
                        <ol
                            class="list-decimal pl-5 sm:pl-6 space-y-2.5 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            <li>
                                Shortlist and compare. Identify suitable projects based on community, developer reputation,
                                budget, and expected handover date, and compare the available payment plans.
                            </li>
                            <li>
                                Reserve the unit. Pay a booking fee and sign the developer's reservation form to secure your
                                chosen unit.
                            </li>
                            <li>
                                Sign the Sales & Purchase Agreement (SPA). Formalise the purchase and pay the initial down
                                payment, usually between 10% and 20% of the property value.
                            </li>
                            <li>
                                Register with the Dubai Land Department. Pay the applicable registration fee and receive your
                                Oqood, the interim title document confirming your ownership during the off-plan period.
                            </li>
                            <li>
                                Complete the payment plan and take handover. Continue instalment payments through the
                                construction period, then receive the finished unit along with the full title deed upon
                                completion.
                            </li>
                        </ol>
                    </div>

                    <!-- Section 4: Off-Plan vs. Ready -->
                    <div class="space-y-4">
                        <h3 class="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                            Off-Plan vs. Ready Property in Dubai
                        </h3>
                        <div class="space-y-4 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            <p>
                                Both off-plan and ready properties have a place in a well-balanced investment strategy, and the
                                right choice depends largely on an investor's goals and timeline.
                            </p>
                            <p>
                                A ready property generates rental income immediately and allows buyers to inspect the exact unit
                                before purchase, but it typically requires a larger upfront payment and comes at a higher
                                overall price point. An off-plan property, by contrast, trades that immediate income for a lower
                                entry cost, a longer and more manageable payment schedule, and the opportunity for the
                                property's value to appreciate before the buyer even takes possession.
                            </p>
                            <p>
                                Many experienced investors in Dubai use both strategies in tandem — allocating capital to
                                off-plan projects to build a growing portfolio over time, while relying on ready units to
                                maintain steady rental cash flow. We encourage you to browse our full range of off-plan projects
                                to compare current prices, developers, and payment structures side by side.
                            </p>
                        </div>
                    </div>

                    <!-- Section 5: Popular Off-Plan Areas -->
                    <div class="space-y-4">
                        <h3 class="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                            Popular Off-Plan Areas in Dubai
                        </h3>
                        <ul
                            class="list-disc pl-5 sm:pl-6 space-y-2 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            <li>Dubai Marina</li>
                            <li>Business Bay</li>
                            <li>Downtown Dubai</li>
                            <li>Dubai Creek Harbour</li>
                            <li>Dubai Hills Estate</li>
                            <li>Jumeirah Village Circle (JVC)</li>
                            <li>Dubai South</li>
                            <li>Palm Jumeirah</li>
                        </ul>
                    </div>

                    <!-- Section 6: Leading Developers -->
                    <div class="space-y-4">
                        <h3 class="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                            Leading Off-Plan Developers in Dubai
                        </h3>
                        <ul
                            class="list-disc pl-5 sm:pl-6 space-y-2 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                            <li>Emaar</li>
                            <li>DAMAC</li>
                            <li>Sobha</li>
                            <li>Binghatti</li>
                            <li>Nakheel</li>
                            <li>Danube</li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:ReviewsHomeSection'])

    <!-- 6. VERIFIED REVIEWS SECTION (IMAGE 2 DESIGN) -->
    <section id="reviews" class="w-full bg-[#171615] py-16 lg:py-24 border-t border-[#2A2928] overflow-hidden">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-14 xl:px-16">

            <!-- Top Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 sm:mb-12 gap-5">
                <h2
                    class="font-cinzel text-3xl sm:text-4xl lg:text-[44px] font-normal tracking-wide text-[#BFA16A] leading-tight">
                    WHAT OUR CLIENTS SAY
                </h2>

                <div class="flex items-center gap-3 sm:gap-4 self-start sm:self-end pb-1">
                    <span class="font-poppins font-medium text-white text-base sm:text-lg">5.0</span>
                    <div class="flex items-center gap-1 text-[#BFA16A]">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="font-poppins font-light text-xs sm:text-[13px] text-[#939393] uppercase tracking-[0.14em]">
                        REVIEWS
                    </span>
                </div>
            </div>

            <!-- Cards Container with Navigation Arrows -->
            <div class="relative flex items-center justify-between gap-3 sm:gap-4">

                <!-- Left Arrow (Hidden on Mobile) -->
                <button type="button" onclick="fsScrollReviews(-1)" aria-label="Previous reviews"
                    class="hidden md:flex shrink-0 w-10 h-10 rounded-full bg-[#242322] hover:bg-[#32312F] text-[#939393] hover:text-white border border-[#3A3938] items-center justify-center transition-all duration-300 shadow-lg cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <!-- Cards Carousel Track -->
                <div id="reviews-track"
                    class="flex-1 w-full flex gap-4 sm:gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory py-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @forelse(($reviewsList ?? $reviews) as $item)
                        @php
                            $avatarUrl = $item->avatar;
                            if ($avatarUrl && !str_starts_with($avatarUrl, 'http') && !str_starts_with($avatarUrl, '/')) {
                                $avatarUrl = asset($avatarUrl);
                            } elseif (!$avatarUrl) {
                                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($item->client_name) . '&background=BFA16A&color=fff';
                            }
                            $rating = (int) ($item->rating ?: 5);
                        @endphp
                        <div
                            class="review-card shrink-0 snap-center w-full sm:w-[320px] lg:w-[calc(25%-15px)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between bg-[#1B1A19] border border-white hover:border-[#BFA16A] transition-all duration-300 cursor-pointer min-h-[320px] sm:min-h-[340px]">
                            <div>
                                <div class="flex items-center gap-3.5 mb-5">
                                    <img src="{{ $avatarUrl }}"
                                        alt="{{ \App\Providers\AppServiceProvider::imgAlt($avatarUrl) }}"
                                        width="44" height="44"
                                        class="w-11 h-11 rounded-full object-cover border border-[#939393]/40 shrink-0"
                                        loading="lazy" />
                                    <div class="min-w-0">
                                        <h4 class="font-poppins font-semibold text-white text-base leading-snug truncate">
                                            {{ $item->client_name }}
                                        </h4>
                                        <p class="font-poppins font-light text-xs text-[#939393] mt-0.5 truncate">
                                            {{ $item->client_role ?: 'Verified Client' }}
                                        </p>
                                    </div>
                                </div>
                                <p class="font-poppins font-light text-[13px] sm:text-sm text-[#D1D1D1] leading-[1.65]">
                                    {{ $item->review_text }}
                                </p>
                            </div>
                            <div class="pt-6 mt-auto">
                                <div class="w-full border-t border-[#3A3938]/60 mb-4"></div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1 text-[#BFA16A]">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $rating)
                                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @else
                                                <svg class="w-3.5 h-3.5 fill-[#3A3938] text-[#3A3938]" viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span
                                        class="font-poppins font-normal text-xs text-white hover:text-[#BFA16A] transition-colors">
                                        Read More
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-[#939393] w-full">
                            No reviews available at the moment.
                        </div>
                    @endforelse
                </div>

                <!-- Right Arrow (Hidden on Mobile) -->
                <button type="button" onclick="fsScrollReviews(1)" aria-label="Next reviews"
                    class="hidden md:flex shrink-0 w-10 h-10 rounded-full bg-[#242322] hover:bg-[#32312F] text-[#939393] hover:text-white border border-[#3A3938] items-center justify-center transition-all duration-300 shadow-lg cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

            </div>

            <!-- Center Bottom Action Button -->
            <div class="flex justify-center mt-12 sm:mt-14">
                <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-booking-modal', { detail: { interest: 'Client Reviews & Consultation' } }))"
                    class="font-poppins font-medium text-xs sm:text-sm uppercase tracking-wider text-white bg-[#BFA16A] hover:bg-[#a88a53] px-9 py-3.5 rounded-[6px] transition-all duration-300 shadow-md hover:shadow-lg active:scale-[0.98] cursor-pointer">
                    READ MORE REVIEWS
                </button>
            </div>

        </div>

        <script>
            function fsScrollReviews(direction) {
                const track = document.getElementById('reviews-track');
                if (!track) return;
                const card = track.querySelector('.review-card');
                const gap = window.innerWidth < 640 ? 16 : 20;
                const scrollAmount = card ? (card.offsetWidth + gap) : 320;
                if (direction > 0 && track.scrollLeft + track.clientWidth >= track.scrollWidth - 8) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
                }
            }
            (function() {
                const track = document.getElementById('reviews-track');
                if (!track) return;
                let paused = false;
                track.addEventListener('touchstart', () => paused = true, { passive: true });
                track.addEventListener('touchend', () => setTimeout(() => paused = false, 3000), { passive: true });
                track.addEventListener('mouseenter', () => paused = true);
                track.addEventListener('mouseleave', () => paused = false);
                setInterval(() => { if (!paused) fsScrollReviews(1); }, 4000);
            })();
        </script>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- 7. UAE OFF-PLAN BUYER GUIDE / FAQ SECTION -->
    @include('partials.page_faqs')

    <!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection