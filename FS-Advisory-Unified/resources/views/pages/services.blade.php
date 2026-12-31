@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['ServicesHeroSection'] ?? $blocks['serv-hero'] ?? [];
        $disciplines = $blocks['ServicesDisciplinesSection'] ?? $blocks['serv-disciplines'] ?? [];
    @endphp

    <!-- SERVICES HERO (IMAGE 2 DESIGN) -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <!-- Background / Right Image Container - Full top to bottom height and flush right edge -->
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <!-- Left smooth gradient blend matching reference design -->
            <div
                class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2">
            </div>

            <!-- Hero Image -->
            @php
                $servicesHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'servicehero.webp';
                $cleanServicesHeroImg = ltrim($servicesHeroImg, '/');
            @endphp
            <img src="{{ str_starts_with($servicesHeroImg, 'http') ? $servicesHeroImg : asset($cleanServicesHeroImg) }}"
                alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($servicesHeroImg, 'http') ? $servicesHeroImg : asset($cleanServicesHeroImg)) }}" class="w-full h-full object-cover object-center" width="1600" height="900">

            <!-- Right Arrow -->
            <div
                class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </div>
        </div>

        <!-- Content Container -->
        <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
            <div class="fs-hero-split">
            <div class="fs-hero-split-left space-y-6 lg:space-y-7">

                <!-- Main Headline - Cinzel Regular -->
                <div>
                    <h1
                        class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.18] tracking-tight uppercase">
                        @php
                            $titleText = $hero['title'] ?? '';
                            $cleanTitle = trim(strip_tags($titleText));
                        @endphp
                        @if(empty($cleanTitle) || (stripos($cleanTitle, 'COMPREHENSIVE') !== false && stripos($cleanTitle, 'BEYOND') !== false))
                            <span class="block text-[#1C1B1A]">COMPREHENSIVE</span>
                            <span class="block my-1">
                                <span class="text-[#1C1B1A]">SERVICES, </span><span class="text-[#C5A47E]"
                                    style="color: #C5A47E;">BEYOND</span>
                            </span>
                            <span class="block text-[#1C1B1A]">REAL ESTATE</span>
                        @elseif(stripos($titleText, '<span') !== false || stripos($titleText, 'text-[#') !== false)
                            {!! $titleText !!}
                        @elseif(stripos($cleanTitle, 'BEYOND') !== false)
                            {!! preg_replace('/\b(BEYOND)\b/i', '<span class="text-[#C5A47E]" style="color: #C5A47E;">$1</span>', e($cleanTitle)) !!}
                        @else
                            {{ $cleanTitle }}
                        @endif
                    </h1>
                </div>

                <!-- Subtle Divider Line -->
                <div class="w-full max-w-[480px] h-[1px] my-5" style="background-color: #E2DBD0;"></div>

                <!-- Paragraph / Body Text -->
                @php
                    $servicesHeroBody = $hero['body'] ?? 'From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.';
                @endphp
                @if(!empty(trim(strip_tags($servicesHeroBody))))
                    <div class="font-poppins text-xs sm:text-[13px] lg:text-[14px] font-light leading-[1.7] max-w-[560px] tracking-[0.01em] [&_p]:leading-[1.7] [&_p]:mb-2 [&_p:last-child]:mb-0"
                        style="color: #6F6B64;">
                        {!! str_contains($servicesHeroBody, '<') ? $servicesHeroBody : '<p>' . e($servicesHeroBody) . '</p>' !!}
                    </div>
                @endif

                <!-- Action Buttons - Poppins Regular -->
                <div class="flex flex-wrap items-center gap-6 pt-2 lg:pt-4">
                    <!-- Left Gold CTA Button -->
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center cursor-pointer"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        {{ $hero['buttonText'] ?? 'BOOK STRATEGY SESSION' }}
                    </button>

                    <!-- Right Text Link -->
                    <a href="#services-list"
                        class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase hover:text-[#1C1B1A] transition-colors"
                        style="color: #88857F;">
                        {{ $hero['secondaryButtonText'] ?? 'VIEW OUR SERVICES' }}
                    </a>
                </div>

            </div>

            <div class="fs-hero-split-right">
                @include('partials.hero_lead_form', ['formId' => 'servicesHeroLeadForm', 'interestLabel' => 'Real Estate Services'])
            </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- 1.5 TRANSPARENT PROCESS STEPS SECTION (BELOW HERO) -->
    @php
        $stepsBlock = $blocks['ServicesStepsSection'] ?? $blocks['services-steps'] ?? [];
        $stepsBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesStepsSection') ?? $page?->blocks->firstWhere('id', 'services-steps');
        $showStepsBlock = !$stepsBlockModel || $stepsBlockModel->is_visible !== false;
    @endphp
    @if($showStepsBlock)
        @include('partials.services_steps_section', ['stepsBlock' => $stepsBlock])
    @endif

    <!-- 6 DISCIPLINES GRID (MATCHING IMAGE 2) -->
    <section id="services-list" class="w-full bg-white py-14 sm:py-20 lg:py-28 ">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <!-- Main Heading: Playfair light, font size 42px -->
            <h2 class="font-playfair font-light text-3xl sm:text-4xl lg:text-[42px] leading-tight sm:leading-[1.25] text-[#1C1B1A] max-w-5xl">
                {{ $disciplines['title'] ?? 'Every service your investment in the UAE will ever need, under one advisory' }}
            </h2>

            <!-- Subtitle and View All Services Inline Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-4 mb-8 lg:mb-12">
                <p class="font-inter font-light text-base sm:text-[18px] text-[#858585]">
                    {{ $disciplines['subtitle'] ?? 'Six disciplines, one point of contact nothing gets missed.' }}
                </p>

                <!-- View all services: Inter bold BFA16A -->
                <div class="flex-shrink-0">
                    <button type="button" onclick="window.openBookingModal()"
                        class="font-inter font-bold text-sm sm:text-base text-[#BFA16A] hover:opacity-80 transition-opacity inline-flex items-center gap-2 group cursor-pointer whitespace-nowrap">
                        <span>{{ $disciplines['buttonText'] ?? 'View All Services' }}</span>
                        <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                    </button>
                </div>
            </div>

            @php
                $defaultServices = [
                    [
                        'number' => '01',
                        'title' => 'Property Advisory',
                        'description' => 'Independent advisory for buying, investing and building a resilient property portfolio.',
                        'icon' => '<circle cx="11" cy="11" r="7" /><line x1="21" y1="21" x2="16.65" y2="16.65" /><line x1="11" y1="8" x2="11" y2="14" /><line x1="8" y1="11" x2="14" y2="11" />',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Property Management',
                        'description' => 'End-to-end management for residential and investment properties, handled with care.',
                        'icon' => '<path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-9.5z" /><path d="M9 21V12h6v9" />',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Golden Visa Assistance',
                        'description' => 'We help you secure your UAE Golden Visa through qualifying property investment.',
                        'icon' => '<circle cx="12" cy="8" r="5" /><path d="M12 13v8" /><path d="M9 18h6" /><circle cx="12" cy="8" r="2" />',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Investor Visa Assistance',
                        'description' => 'Guidance and support for investor visa pathways and long-term residency in the UAE.',
                        'icon' => '<rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" />',
                    ],
                    [
                        'number' => '05',
                        'title' => 'Power of Attorney',
                        'description' => 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.',
                        'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><polyline points="14 2 14 8 20 8" /><line x1="16" y1="13" x2="8" y2="13" /><line x1="16" y1="17" x2="8" y2="17" /><line x1="10" y1="9" x2="8" y2="9" />',
                    ],
                    [
                        'number' => '06',
                        'title' => 'Estate & Succession Planning',
                        'description' => 'Wills, asset protection and succession planning built around peace of mind.',
                        'icon' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" /><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />',
                    ],
                ];

                $servicesList = [];
                if (!empty($disciplines['items']) && is_array($disciplines['items'])) {
                    foreach ($disciplines['items'] as $idx => $item) {
                        $fallbackSvc = $defaultServices[$idx % count($defaultServices)] ?? $defaultServices[0];
                        $servicesList[] = [
                            'number' => $item['badge'] ?? sprintf('%02d', $idx + 1),
                            'title' => $item['title'] ?? $item['label'] ?? ($fallbackSvc['title'] ?? ''),
                            'description' => $item['text'] ?? $item['value'] ?? $item['description'] ?? ($fallbackSvc['description'] ?? ''),
                            'link' => $item['link'] ?? '/services',
                            'icon' => $fallbackSvc['icon'],
                        ];
                    }
                } else {
                    $servicesList = $defaultServices;
                }

                if (isset($servicePages) && $servicePages->count() > 0) {
                    $existingSlugs = [];
                    foreach ($servicesList as $existing) {
                        $existingLink = trim((string) ($existing['link'] ?? ''), '/');
                        $existingSlug = $existingLink && $existingLink !== 'services'
                            ? preg_replace('#^services/#', '', $existingLink)
                            : \Illuminate\Support\Str::slug($existing['title'] ?? '');
                        if ($existingSlug) {
                            $existingSlugs[] = $existingSlug;
                        }
                    }

                    foreach ($servicePages as $sp) {
                        $cleanSvcSlug = preg_replace('#^services/#', '', ltrim((string) $sp->slug, '/'));
                        if (in_array($cleanSvcSlug, $existingSlugs, true)) {
                            continue;
                        }
                        $existingSlugs[] = $cleanSvcSlug;
                        $sHero = $sp->blocks->firstWhere('type', 'ServiceHeroSection')
                            ?? $sp->blocks->firstWhere('section_key', 'serv-hero')
                            ?? $sp->blocks->first();
                        $sHeroContent = $sHero ? ($sHero->content ?? []) : [];
                        $rawDesc = trim(strip_tags($sHeroContent['body'] ?? ($sp->meta_description ?? '')));
                        $nextIdx = count($servicesList);
                        $fallbackSvc = $defaultServices[$nextIdx % count($defaultServices)] ?? $defaultServices[0];
                        $servicesList[] = [
                            'number' => sprintf('%02d', $nextIdx + 1),
                            'title' => $sp->page_name ?: $sp->title,
                            'description' => \Illuminate\Support\Str::limit($rawDesc ?: 'Comprehensive Dubai real estate advisory service.', 140),
                            'link' => '/services/' . $cleanSvcSlug,
                            'icon' => $fallbackSvc['icon'],
                        ];
                    }
                }
            @endphp

            <!-- Six Containers Grid with 24px spacing and #E7E7E7 border stroke -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="gap: 24px;">
                @foreach($servicesList as $service)
                    <div
                        class="bg-white border border-gray-300 rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group">
                        <div>
                            <!-- Numbers: Cinzel bold BFA16A -->
                            <div class="font-cinzel font-bold text-base text-[#BFA16A] mb-8">
                                {{ $service['number'] }}
                            </div>

                            <!-- Logo Box: F5F1E8 colour inside the logo box, rounded-[6px] -->
                            <div class="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $service['icon'] !!}
                                </svg>
                            </div>

                            <!-- Heading in the box: Playfair medium BFA16A -->
                            <h3 class="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">
                                {{ $service['title'] }}
                            </h3>

                            <!-- Content: Inter 858585 -->
                            <p class="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">
                                {{ $service['description'] }}
                            </p>
                        </div>

                        <!-- Learn more: Inter 171717 -->
                        @php
                            $serviceSlug = \Illuminate\Support\Str::slug($service['title'] ?? '');
                            $targetUrl = !empty($service['link']) && $service['link'] !== '/services'
                                ? (str_starts_with($service['link'], 'http') ? $service['link'] : url($service['link']))
                                : url('/services/' . $serviceSlug);
                        @endphp
                        <div class="pt-8 mt-auto">
                            <a href="{{ $targetUrl }}"
                                class="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn">
                                <span>Learn More</span>
                                <span class="transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 2.5 THE DIFFERENCE SECTION (BELOW CARDS) -->
    @php
        $diffBlock = $blocks['ServicesDifferenceSection'] ?? $blocks['services-difference'] ?? [];
        $diffBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesDifferenceSection') ?? $page?->blocks->firstWhere('id', 'services-difference');
        $showDiffBlock = !$diffBlockModel || $diffBlockModel->is_visible !== false;
    @endphp
    @if($showDiffBlock)
        @include('partials.services_difference_section', ['diffBlock' => $diffBlock])
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- In-Depth Full Content Section (CMS) -->
    @include('partials.full_content')

    <!-- SECTION 3: NEED A SERVICE TAILORED BANNER (MATCHING REFERENCE IMAGE) -->
    <section class="w-full bg-white py-16 sm:py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div
                class="bg-[#F9F7F2] border border-gray-300 rounded-[8px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <!-- Left Text Content -->
                <div class="max-w-2xl">
                    <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-normal leading-[1.2] text-[#1C1B1A]">
                        <span class="block">Need A Service Tailored To Your</span>
                        <span class="block text-[#C5A47E]" style="color: #C5A47E;">Needs?</span>
                    </h2>
                    <p
                        class="font-inter font-light text-xs sm:text-sm text-[#858585] mt-4 sm:mt-5 max-w-xl leading-relaxed">
                        {{ $disciplines['bannerBody'] ?? "Tell us where you're starting from we'll map the advisory, legal and visa steps that apply to you." }}
                    </p>
                </div>

                <!-- Right Action Button -->
                <div class="flex-shrink-0">
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-8 py-3.5 sm:px-9 sm:py-4 rounded-[6px] text-white font-inter font-medium text-sm sm:text-[14.5px] transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 shadow-md hover:shadow-lg cursor-pointer whitespace-nowrap"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        {{ $disciplines['bannerButtonText'] ?? 'Book Strategy Session' }}
                    </button>
                </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- Frequently Asked Questions (CMS) -->
    @include('partials.page_faqs')

    <!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection