@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['OpportunitiesHeroSection'] ?? $blocks['opp-hero'] ?? [];
        $categories = $blocks['OpportunitiesSection'] ?? $blocks['opp-categories'] ?? [];
        $platform = $blocks['OpportunitiesPlatformSection'] ?? $blocks['opp-platform'] ?? [];
        $pillarsBlock = $blocks['OpportunitiesPillarsSection'] ?? $blocks['opp-pillars'] ?? [];

        $defaultCategoryCards = [
            [
                'title' => 'Family Living',
                'description' => 'Communities designed for families and long-term happiness.',
                'image' => 'fam_livin.webp',
                'logo' => 'Layer_1.png',
            ],
            [
                'title' => 'Investment',
                'description' => 'High-potential opportunities focused on capital growth and rental returns.',
                'image' => 'investment.webp',
                'logo' => 'Layer_1 (1).png',
            ],
            [
                'title' => 'Luxury',
                'description' => 'Exceptional properties for those who seek the finest in lifestyle and design.',
                'image' => 'luxury.webp',
                'logo' => 'Layer_1 (2).png',
            ],
        ];

        $categoryCards = [];
        if (!empty($categories['items']) && is_array($categories['items'])) {
            foreach ($categories['items'] as $idx => $it) {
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

        $defaultFeatures = [
            [
                'icon' => 'expert_analysis.png',
                'title' => 'Expert Analysis',
                'line1' => 'Data-Driven Insight',
                'line2' => 'For Every Opportunity',
            ],
            [
                'icon' => 'transparent.png',
                'title' => 'Transparent Process',
                'line1' => 'Clear Information And',
                'line2' => 'Complete Transparency.',
            ],
            [
                'icon' => 'better_dec.png',
                'title' => 'Better Decisions',
                'line1' => 'Guidance That Helps You',
                'line2' => 'Invest With Confidence',
            ],
        ];

        $features = [];
        $rawPillars = !empty($pillarsBlock['items']) ? $pillarsBlock['items'] : (!empty($platform['items']) ? $platform['items'] : []);
        if (!empty($rawPillars) && is_array($rawPillars)) {
            foreach ($rawPillars as $idx => $it) {
                $features[] = [
                    'icon'  => !empty($it['icon']) ? ltrim($it['icon'], '/') : (!empty($it['image']) ? ltrim($it['image'], '/') : ($defaultFeatures[$idx]['icon'] ?? 'expert_analysis.png')),
                    'title' => $it['title'] ?? $it['label'] ?? ($defaultFeatures[$idx]['title'] ?? ''),
                    'line1' => $it['subtitle'] ?? $it['line1'] ?? ($defaultFeatures[$idx]['line1'] ?? ''),
                    'line2' => $it['text'] ?? $it['value'] ?? $it['line2'] ?? ($defaultFeatures[$idx]['line2'] ?? ''),
                ];
            }
        } else {
            $features = $defaultFeatures;
        }
    @endphp

    <!-- 1. OPPORTUNITIES HERO (IMAGE 2 DESIGN) -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div
                class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2">
            </div>
            @php
                $oppHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'opportunityhero.webp';
                $cleanOppHeroImg = ltrim($oppHeroImg, '/');
            @endphp
            <img src="{{ str_starts_with($oppHeroImg, 'http') ? $oppHeroImg : asset($cleanOppHeroImg) }}"
                alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($oppHeroImg, 'http') ? $oppHeroImg : asset($cleanOppHeroImg)) }}" class="w-full h-full object-cover object-center" width="1600" height="900">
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
            <div class="fs-hero-split">
            <div class="fs-hero-split-left space-y-6 lg:space-y-7">
                <!-- Headline -->
                <h1
                    class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.18] tracking-normal uppercase">
                    <span class="block font-normal">{{ $hero['title'] ?? 'CURATED REAL ESTATE' }}</span>
                    <span class="block text-[#C5A47E] font-normal mt-1">{{ $hero['subtitle'] ?? 'OPPORTUNITIES' }}</span>
                </h1>

                <!-- Description Paragraph / Rich Text Content -->
                @php
                    $oppHeroBody = $hero['body'] ?? $hero['description'] ?? 'Every opportunity is evaluated through our proprietary framework to ensure it aligns with your goals for lifestyle and value';
                    $oppBtnUrl = $hero['buttonUrl'] ?? '';
                    $oppBtnText = $hero['buttonText'] ?? 'EXPLORE OPPORTUNITIES';
                @endphp
                <div
                    class="rich-text-content font-poppins text-xs sm:text-sm lg:text-[14.5px] text-[#666461] font-light leading-relaxed max-w-xl">
                    {!! $oppHeroBody !!}
                </div>

                <!-- Action Button -->
                <div class="pt-4 lg:pt-6">
                    @if(!empty($oppBtnUrl) && !str_starts_with($oppBtnUrl, '#') && $oppBtnUrl !== '/opportunities')
                        <a href="{{ $oppBtnUrl }}"
                            class="inline-block px-7 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer text-center">
                            {{ $oppBtnText }}
                        </a>
                    @else
                        <button type="button"
                            onclick="document.getElementById('portfolio-categories')?.scrollIntoView({behavior: 'smooth'}) || window.openBookingModal()"
                            class="px-7 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                            {{ $oppBtnText }}
                        </button>
                    @endif
                </div>
            </div>

            <div class="fs-hero-split-right">
                @include('partials.hero_lead_form', ['formId' => 'opportunitiesHeroLeadForm', 'interestLabel' => 'Investment Opportunities'])
            </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- 2. EXPLORE OPPORTUNITIES BY CATEGORY (IMAGE 2 DESIGN) -->
    <section id="portfolio-categories" class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-28 border-y border-[#E8E3DA]">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20 space-y-12 lg:space-y-16">

            <!-- Section Header -->
            <div class="text-center space-y-3 max-w-2xl mx-auto">
                @if(!empty($categories['subtitle']))
                    <span class="inline-block font-inter text-xs sm:text-[13px] tracking-[0.2em] text-[#88857F] uppercase font-normal">
                        {{ $categories['subtitle'] }}
                    </span>
                @endif
                <h2
                    class="font-cinzel text-3xl sm:text-4xl lg:text-[44px] font-normal tracking-wide text-[#BFA16A] uppercase leading-tight">
                    {{ $categories['heading'] ?? $categories['title'] ?? 'EXPLORE OPPORTUNITIES BY' }}
                </h2>
                @if(!empty($categories['body']))
                <p
                    class="font-inter font-light text-sm sm:text-[15px] lg:text-[16px] text-[#7A756F] leading-relaxed max-w-xl mx-auto">
                    {!! str_contains($categories['body'], '<') ? $categories['body'] : nl2br(e($categories['body'])) !!}
                </p>
                @endif
            </div>

            <!-- 3 Category Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                @foreach($categoryCards as $card)
                    <div class="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer"
                        onclick="window.openBookingModal()">
                        <!-- Card Image Container -->
                        <div class="relative w-full h-[260px] sm:h-[280px] lg:h-[300px] overflow-hidden">
                            <img src="{{ str_starts_with($card['image'], 'http') ? $card['image'] : asset($card['image']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($card['image'], 'http') ? $card['image'] : asset($card['image'])) }}"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" width="800" height="600" loading="lazy">
                        </div>

                        <!-- Overlapping Center Icon Badge -->
                        <div class="relative z-10 flex justify-center -mt-6">
                            <div
                                class="w-12 h-12 rounded-[6px] bg-white border border-[#E8E3DA] shadow-md flex items-center justify-center p-2.5 bg-white/95 backdrop-blur-sm group-hover:border-[#BFA16A] transition-colors">
                                <img src="{{ str_starts_with($card['logo'], 'http') ? $card['logo'] : asset($card['logo']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($card['logo'], 'http') ? $card['logo'] : asset($card['logo'])) }}"
                                    class="w-6 h-6 object-contain" onerror="this.style.display='none'" width="200" height="56" loading="lazy">
                            </div>
                        </div>

                        <!-- Card Body -->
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

    <!-- 3. DEDICATED PLATFORM BANNER -->
    @php
        $platSubtitle = trim(strip_tags($platform['subtitle'] ?? 'OPPORTUNITIES'));
        $rawPlatHeading = trim(strip_tags($platform['heading'] ?? $platform['title'] ?? 'EXPLORE ALL OPPORTUNITIES'));
        $rawPlatBody = trim(strip_tags($platform['body'] ?? 'ON OUR DEDICATED PLATFORM.'));
        $platBtnUrl = $platform['buttonUrl'] ?? 'https://properties.fsadvisory.ae';
        $platBtnText = $platform['buttonText'] ?? 'visit properties.fsadvisory.ae';
        $platformScreenshot = $platform['images'][0]['url'] ?? $platform['image'] ?? 'laptop_Ss.webp';
        $cleanPlatformSs = ltrim($platformScreenshot, '/');
    @endphp
    <section class="w-full bg-white py-16 sm:py-20 lg:py-24 overflow-hidden">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">

            <!-- Platform Banner Card Container -->
            <div
                class="relative w-full bg-[#FAF8F5] rounded-[8px] border border-[#E8E3DA] overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.03)] flex flex-col lg:flex-row items-center justify-between min-h-[400px] lg:h-[440px]">

                <!-- Right Gold Accent Layer behind Laptop Mockup -->
                <div
                    class="absolute right-0 top-0 bottom-0 w-full lg:w-[35%] xl:w-[33%] bg-[#C5A47E] hidden lg:block rounded-r-[8px] z-0 pointer-events-none">
                </div>

                <!-- Left Text Content Container -->
                <div class="relative z-10 w-full lg:w-[58%] p-8 sm:p-12 lg:p-14 xl:p-16 space-y-5 lg:space-y-6">
                    @if(!empty($platSubtitle))
                    <span
                        class="inline-block font-inter text-xs sm:text-[13px] tracking-[0.2em] text-[#88857F] uppercase font-normal">
                        {{ $platSubtitle }}
                    </span>
                    @endif

                    <h2
                        class="font-cinzel text-2xl sm:text-3xl lg:text-[38px] xl:text-[42px] font-normal leading-[1.18] tracking-normal uppercase">
                        <span class="block text-[#1C1B1A]">{!! nl2br(e($rawPlatHeading)) !!}</span>
                        @if(!empty($rawPlatBody))
                            <span class="block text-[#C5A47E] mt-1">{!! nl2br(e($rawPlatBody)) !!}</span>
                        @endif
                    </h2>

                    @if(!empty($platBtnText))
                    <div class="pt-2">
                        <a href="{{ $platBtnUrl }}" target="_blank"
                            rel="noopener noreferrer"
                            class="inline-block px-7 py-3.5 rounded-[6px] bg-[#BFA16A] hover:bg-[#A58852] text-white font-poppins font-normal text-xs sm:text-sm leading-[100%] tracking-normal shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                            {{ $platBtnText }}
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Right Laptop Mockup Container -->
                <div
                    class="relative z-10 w-full lg:w-[46%] flex justify-center lg:justify-end px-6 sm:px-10 lg:px-0 lg:pr-8 xl:pr-12 pb-8 lg:pb-0">
                    <div class="relative w-full max-w-[500px] xl:max-w-[540px] aspect-[1.66/1]">
                        <!-- Screenshot inside laptop bezel -->
                        <div
                            class="absolute top-[11.8%] left-[12.2%] right-[12.2%] bottom-[13.6%] overflow-hidden bg-white">
                            <img src="{{ str_starts_with($platformScreenshot, 'http') ? $platformScreenshot : asset($cleanPlatformSs) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($platformScreenshot, 'http') ? $platformScreenshot : asset($cleanPlatformSs)) }}"
                                class="w-full h-full object-cover object-top" width="800" height="600" loading="lazy">
                        </div>

                        <!-- Laptop frame overlay -->
                        <img src="{{ asset('laptopimg.png') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('laptopimg.png')) }}"
                            class="relative z-10 w-full h-full object-contain pointer-events-none drop-shadow-2xl" width="800" height="600" loading="lazy">
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 4. OPPORTUNITIES 3 FEATURE PILLARS -->
    @if(!empty($pillarsBlock['isVisible']) || !isset($pillarsBlock['isVisible']))
    <section class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-24 border-t border-[#E8E3DA]">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                @foreach($features as $feature)
                    <div class="flex items-center gap-4 sm:gap-5 group">
                        <!-- Icon Box -->
                        <div
                            class="w-14 h-14 sm:w-16 sm:h-16 rounded-[8px] bg-white border border-[#E8E3DA] flex items-center justify-center shrink-0 p-3.5 shadow-[0_1px_4px_rgba(0,0,0,0.04)] transition-transform duration-300 group-hover:scale-105">
                            <img src="{{ asset($feature['icon']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($feature['icon'])) }}"
                                class="w-8 h-8 object-contain" onerror="this.style.display='none'" width="64" height="64" loading="lazy">
                        </div>

                        <!-- Feature Content -->
                        <div class="space-y-1">
                            <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-[#1C1B1A] leading-tight">
                                {{ $feature['title'] }}
                            </h3>
                            <p class="font-inter font-light text-xs sm:text-[14px] text-[#858585] leading-snug">
                                <span class="block">{{ $feature['line1'] }}</span>
                                <span class="block">{{ $feature['line2'] }}</span>
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- In-Depth Full Content Section (CMS) -->
    @include('partials.full_content')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- Frequently Asked Questions (CMS) -->
    @include('partials.page_faqs')

    <!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection