@extends('layouts.app')

@section('content')

@php
    $hero = $blocks['AdvisoryHeroSection'] ?? $blocks['advisory-hero'] ?? [];
    $framework = $blocks['AdvisoryFrameworkSection'] ?? $blocks['advisory-framework'] ?? [];
    $clients = $blocks['WhoWeWorkWithSection'] ?? $blocks['advisory-clients'] ?? [];

    $defaultFrameworkSteps = [
        [
            'badge' => '01',
            'title' => 'Understand',
            'icon'  => 'understand.png',
            'desc'  => 'We learn about your goals, lifestyle and investment objectives.',
        ],
        [
            'badge' => '02',
            'title' => 'Analyses',
            'icon'  => 'analyses.png',
            'desc'  => 'We research the market and evaluate all variables.',
        ],
        [
            'badge' => '03',
            'title' => 'Curate',
            'icon'  => 'curate.png',
            'desc'  => 'We shortlist the most relevant opportunities for you.',
        ],
        [
            'badge' => '04',
            'title' => 'Advise',
            'icon'  => 'advise.png',
            'desc'  => 'We provide independent recommendations with clarity.',
        ],
        [
            'badge' => '05',
            'title' => 'Support',
            'icon'  => 'support.png',
            'desc'  => 'We stay with you beyond the purchase for the long run.',
        ],
    ];

    $frameworkSteps = [];
    if (!empty($framework['items']) && is_array($framework['items'])) {
        foreach ($framework['items'] as $idx => $it) {
            $frameworkSteps[] = [
                'badge' => $it['badge'] ?? str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
                'title' => $it['title'] ?? $it['label'] ?? ($defaultFrameworkSteps[$idx]['title'] ?? ''),
                'icon'  => !empty($it['icon']) ? ltrim($it['icon'], '/') : (!empty($it['image']) ? ltrim($it['image'], '/') : ($defaultFrameworkSteps[$idx]['icon'] ?? 'understand.png')),
                'desc'  => $it['text'] ?? $it['desc'] ?? $it['description'] ?? $it['value'] ?? ($defaultFrameworkSteps[$idx]['desc'] ?? ''),
            ];
        }
    } else {
        $frameworkSteps = $defaultFrameworkSteps;
    }

    $defaultClients = [
        [
            'title' => 'Families',
            'icon'  => 'families.png',
            'desc'  => 'Finding The Right Home In The Right Community.',
        ],
        [
            'title' => 'Investors',
            'icon'  => 'investor.png',
            'desc'  => 'Building Wealth Through Strategic Real Estate Investments.',
        ],
        [
            'title' => 'Global Clients',
            'icon'  => 'global.png',
            'desc'  => 'Cross-Border Advisory With Local Expertise You Can Trust.',
        ],
    ];

    $clientItems = [];
    if (!empty($clients['items']) && is_array($clients['items'])) {
        foreach ($clients['items'] as $idx => $it) {
            $clientItems[] = [
                'title' => $it['title'] ?? $it['label'] ?? ($defaultClients[$idx]['title'] ?? ''),
                'icon'  => !empty($it['icon']) ? ltrim($it['icon'], '/') : (!empty($it['image']) ? ltrim($it['image'], '/') : ($defaultClients[$idx]['icon'] ?? 'families.png')),
                'desc'  => $it['text'] ?? $it['desc'] ?? $it['description'] ?? $it['value'] ?? ($defaultClients[$idx]['desc'] ?? ''),
            ];
        }
    } else {
        $clientItems = $defaultClients;
    }
@endphp

<!-- 1. ADVISORY HERO (IMAGE 2 DESIGN) -->
<section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
            @php
                $heroImgUrl = $hero['images'][0]['url'] ?? $hero['image'] ?? 'advisoryhero.webp';
                $cleanHeroImg = ltrim($heroImgUrl, '/');
            @endphp
            <img
                src="{{ str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg) }}"
                alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg)) }}"
                class="w-full h-full object-cover object-center"
             width="1600" height="900">
        <!-- Right Arrow - Icon only, drop-shadow -->
        <div class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </div>
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="fs-hero-split">
        <div class="fs-hero-split-left space-y-6 lg:space-y-7">
            <!-- Headline -->
            <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.18] tracking-normal uppercase">
                <span class="block font-normal">{{ $hero['title'] ?? 'OUR ADVISORY' }}</span>
                <span class="block text-[#C5A47E] font-normal mt-1">{{ $hero['subtitle'] ?? 'APPROACH' }}</span>
            </h1>

            <!-- Description Paragraph -->
            @php
                $advisoryHeroBody = $hero['body'] ?? 'We follow a disciplined advisory framework to help you make confident real estate decisions.';
            @endphp
            @if(!empty(trim(strip_tags($advisoryHeroBody))))
                <div class="font-poppins text-xs sm:text-sm lg:text-[14.5px] text-[#666461] font-light leading-relaxed max-w-xl [&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0">
                    {!! str_contains($advisoryHeroBody, '<') ? $advisoryHeroBody : '<p>' . e($advisoryHeroBody) . '</p>' !!}
                </div>
            @endif

            <!-- 2 Action Buttons -->
            <div class="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
                <button
                    type="button"
                    onclick="window.openBookingModal()"
                    class="px-7 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer"
                >
                    {{ $hero['buttonText'] ?? 'BOOK CONSULTATION' }}
                </button>

                <a
                    href="{{ route('opportunities') }}"
                    class="px-7 py-3.5 rounded-[6px] bg-white border border-[#E8E3DA] hover:border-[#B89562] text-[#1C1B1A] hover:text-[#B89562] font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer"
                >
                    {{ $hero['secondaryButtonText'] ?? 'EXPLORE OPPORTUNITIES' }}
                </a>
            </div>
        </div>

        <div class="fs-hero-split-right">
            @include('partials.hero_lead_form', ['formId' => 'advisoryHeroLeadForm', 'interestLabel' => 'Property Advisory'])
        </div>
        </div>
    </div>
</section>

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

{{--
<!-- 2. ADVISORY FRAMEWORK SECTION (COMMENTED OUT) -->
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        <!-- Section Heading -->
        <div class="mb-12 sm:mb-16">
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[48px] font-normal text-[#C5A47E] tracking-normal">
                {{ $framework['heading'] ?? $framework['title'] ?? 'Our Advisory Framework' }}
            </h2>
        </div>

        <!-- 5 Steps Process Container -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-4 relative items-start">
            @foreach($frameworkSteps as $index => $step)
                <div class="flex flex-col items-center text-center relative group">
                    <!-- Icon Box -->
                    <div class="relative mb-4">
                        <div class="w-14 h-14 rounded-[8px] bg-[#F8F6F2] flex items-center justify-center shrink-0 shadow-[0_1px_3px_rgba(0,0,0,0.04)] transition-transform duration-300 group-hover:scale-105">
                            <img
                                src="{{ asset($step['icon']) }}"
                                alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($step['icon'])) }}"
                                class="w-6 h-6 object-contain"
                                onerror="this.style.display='none'"
                             width="64" height="64" loading="lazy">
                        </div>
                    </div>

                    <!-- Step Number -->
                    <span class="font-poppins text-xs font-semibold text-[#88857F] tracking-widest uppercase mb-1 block">
                        {{ $step['badge'] }}
                    </span>

                    <!-- Step Title -->
                    <h3 class="font-poppins font-bold text-base sm:text-[17px] text-[#1C1B1A] mb-2 leading-snug">
                        {{ $step['title'] }}
                    </h3>

                    <!-- Step Description -->
                    <p class="font-poppins font-light text-xs sm:text-[13px] text-[#7A756F] leading-relaxed max-w-[210px] mx-auto">
                        {{ $step['desc'] }}
                    </p>

                    <!-- Connecting Arrow (Visible only on desktop between cards) -->
                    @if($index < count($frameworkSteps) - 1)
                        <div class="hidden lg:flex items-center justify-center absolute -right-2 xl:-right-3 top-7 -translate-y-1/2 text-[#88857F] pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- 3. WHO WE WORK WITH (COMMENTED OUT) -->
<section class="w-full bg-[#F8F6F2] py-16 sm:py-20 lg:py-24">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-12 lg:space-y-16">
        
        <!-- Section Heading - Clean, Centered Serif without PARTNERSHIP badge -->
        <div class="text-center">
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[48px] font-normal text-[#1C1B1A] tracking-normal">
                {{ $clients['heading'] ?? $clients['title'] ?? 'Who We Work With' }}
            </h2>
        </div>

        <!-- 3 Cards Container -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($clientItems as $item)
                <div class="bg-white border border-[#E8E3DA]/80 p-8 sm:p-10 lg:p-12 rounded-[6px] flex flex-col items-center text-center h-full hover:shadow-md hover:border-[#BFA16A]/50 transition-all duration-300 group cursor-pointer">
                    <!-- Gold Badge with Inverted White Icon -->
                    <div class="w-14 h-14 rounded-[6px] bg-[#BFA16A] flex items-center justify-center mb-6 shrink-0 transition-transform duration-300 group-hover:scale-105 shadow-sm">
                        <img
                            src="{{ asset($item['icon']) }}"
                            alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($item['icon'])) }}"
                            class="w-7 h-7 object-contain brightness-0 invert"
                         width="64" height="64" loading="lazy">
                    </div>

                    <!-- Title -->
                    <h3 class="font-poppins font-bold text-lg sm:text-xl text-[#1C1B1A] mb-3">
                        {{ $item['title'] }}
                    </h3>

                    <!-- Description -->
                    <p class="font-poppins font-light text-xs sm:text-sm text-[#858585] leading-relaxed max-w-[260px] mx-auto tracking-[0.02em]">
                        {{ $item['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>
--}}

@php
    $advProcessBlk = $blocks['AdvisoryProcessSection'] ?? $blocks['advisory-process'] ?? [];
    $advProcessModel = $page?->blocks->firstWhere('section_key', 'AdvisoryProcessSection') ?? $page?->blocks->firstWhere('id', 'advisory-process');
    $showAdvProcess = !$advProcessModel || $advProcessModel->is_visible !== false;

    $advCoverageBlk = $blocks['AdvisoryCoverageSection'] ?? $blocks['advisory-coverage'] ?? [];
    $advCoverageModel = $page?->blocks->firstWhere('section_key', 'AdvisoryCoverageSection') ?? $page?->blocks->firstWhere('id', 'advisory-coverage');
    $showAdvCoverage = !$advCoverageModel || $advCoverageModel->is_visible !== false;

    $advTrustBlk = $blocks['AdvisoryTrustSection'] ?? $blocks['advisory-trust'] ?? [];
    $advTrustModel = $page?->blocks->firstWhere('section_key', 'AdvisoryTrustSection') ?? $page?->blocks->firstWhere('id', 'advisory-trust');
    $showAdvTrust = !$advTrustModel || $advTrustModel->is_visible !== false;

    $advPillarsBlk = $blocks['AdvisoryPillarsSection'] ?? $blocks['advisory-pillars'] ?? [];
    $advPillarsModel = $page?->blocks->firstWhere('section_key', 'AdvisoryPillarsSection') ?? $page?->blocks->firstWhere('id', 'advisory-pillars');
    $showAdvPillars = !$advPillarsModel || $advPillarsModel->is_visible !== false;

    $advBannerBlk = $blocks['AdvisoryBannerSection'] ?? $blocks['advisory-banner'] ?? [];
    $advBannerModel = $page?->blocks->firstWhere('section_key', 'AdvisoryBannerSection') ?? $page?->blocks->firstWhere('id', 'advisory-banner');
    $showAdvBanner = !$advBannerModel || $advBannerModel->is_visible !== false;

    // Section 2: Our Process (4 numbered cards)
    $processEyebrow = trim(strip_tags($advProcessBlk['subtitle'] ?? $advProcessBlk['eyebrow'] ?? 'How We Help'));
    $processHeading = trim(strip_tags($advProcessBlk['heading'] ?? $advProcessBlk['title'] ?? 'Our Property Advisory Process'));
    $processSubtitle = trim(strip_tags($advProcessBlk['body'] ?? 'A clear, structured path from your first enquiry to keys in hand and beyond.'));
    $processSteps = !empty($advProcessBlk['items']) && is_array($advProcessBlk['items']) ? $advProcessBlk['items'] : [
        ['badge' => '01', 'title' => 'Consultation', 'description' => 'We understand your budget, purpose and preferred locations.'],
        ['badge' => '02', 'title' => 'Property Search', 'description' => 'We shortlist verified properties that match your criteria.'],
        ['badge' => '03', 'title' => 'Due Diligence', 'description' => 'We check title, developer track record and true market value.'],
        ['badge' => '04', 'title' => 'Closing & Handover', 'description' => 'We coordinate DLD transfers, contracts and ongoing support.'],
    ];
    $procWords = preg_split('/\s+/', $processHeading, -1, PREG_SPLIT_NO_EMPTY);
    $procWordCount = count($procWords);

    // Section 3: What We Cover (4 scope cards)
    $coverageEyebrow = trim(strip_tags($advCoverageBlk['subtitle'] ?? $advCoverageBlk['eyebrow'] ?? 'What We Cover'));
    $coverageHeading = trim(strip_tags($advCoverageBlk['heading'] ?? $advCoverageBlk['title'] ?? 'Our Property Advisory Services'));
    $coverageSubtitle = trim(strip_tags($advCoverageBlk['body'] ?? 'Independent advice at every stage of buying, owning or selling a property.'));
    $coverageItems = !empty($advCoverageBlk['items']) && is_array($advCoverageBlk['items']) ? $advCoverageBlk['items'] : [
        ['title' => 'Buying Advisory', 'description' => 'Finding and securing the right property at the right price.'],
        ['title' => 'Selling Advisory', 'description' => 'Positioning and pricing your property for the best outcome.'],
        ['title' => 'Leasing Advisory', 'description' => 'Sourcing tenants or rental homes on fair, secure terms.'],
        ['title' => 'Due Diligence', 'description' => 'Verifying title, ownership and documentation before you commit.'],
    ];

    // Section 4: Why Property Owners Trust Us (Split Stats + Image Frame)
    $trustEyebrow = trim(strip_tags($advTrustBlk['subtitle'] ?? $advTrustBlk['eyebrow'] ?? 'Why Property Owners Trust Us'));
    $trustHeading = trim(strip_tags($advTrustBlk['heading'] ?? $advTrustBlk['title'] ?? 'Every recommendation is independent, never commission driven.'));
    $trustBody = trim(strip_tags($advTrustBlk['body'] ?? 'We don’t work for a developer or a listing — we work for you. Every property we bring you has been checked against the market, not just the brochure.'));
    $trustBtnText = trim(strip_tags($advTrustBlk['buttonText'] ?? 'Book Strategy Session'));
    $rawTrustImg = trim((string) ($advTrustBlk['image'] ?? ($advTrustBlk['images'][0]['url'] ?? '')));
    $trustImgSrc = $rawTrustImg !== '' ? (str_starts_with($rawTrustImg, 'http') ? $rawTrustImg : asset(ltrim($rawTrustImg, '/'))) : '';
    $trustStats = !empty($advTrustBlk['items']) && is_array($advTrustBlk['items']) ? $advTrustBlk['items'] : [
        ['title' => '250+', 'description' => 'Properties Advised'],
        ['title' => '98%', 'description' => 'Client Satisfaction'],
        ['title' => '12+', 'description' => 'Combined Experience'],
    ];
    $trustWords = preg_split('/\s+/', $trustHeading, -1, PREG_SPLIT_NO_EMPTY);

    // Section 5: 3 Trust Pillars Strip
    $pillarItems = !empty($advPillarsBlk['items']) && is_array($advPillarsBlk['items']) ? $advPillarsBlk['items'] : [
        ['title' => 'No Sales Pressure', 'description' => 'We advise, we don’t push'],
        ['title' => 'Verified Listings Only', 'description' => 'Every property is checked'],
        ['title' => 'Ongoing Support', 'description' => 'We stay with you post-purchase'],
    ];

    // Section 6: Gold Consultation Banner
    $bannerHeading = trim(strip_tags($advBannerBlk['heading'] ?? $advBannerBlk['title'] ?? 'Ready to make your next property move?'));
    $bannerSubtitle = trim(strip_tags($advBannerBlk['subtitle'] ?? $advBannerBlk['body'] ?? 'Book a one-on-one strategy session with our property advisory team.'));
    $bannerBtnText = trim(strip_tags($advBannerBlk['buttonText'] ?? 'Book Strategy Session'));
    $rawBannerImg = trim((string) ($advBannerBlk['image'] ?? ($advBannerBlk['images'][0]['url'] ?? '')));
    $bannerImgSrc = $rawBannerImg !== '' ? (str_starts_with($rawBannerImg, 'http') ? $rawBannerImg : asset(ltrim($rawBannerImg, '/'))) : '';
@endphp

@if($showAdvProcess)
<!-- 2. OUR PROCESS (4 NUMBERED STEP CARDS - PDF UI) -->
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
        <div class="max-w-2xl space-y-2.5">
            <span class="font-inter text-xs sm:text-sm font-medium tracking-[0.15em] text-[#88857F] block">
                {{ $processEyebrow }}
            </span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-normal text-[#1C1B1A] leading-tight">
                @if($procWordCount >= 3)
                    <span class="text-[#B89562]">{{ $procWords[0] }}</span>
                    <span> {{ implode(' ', array_slice($procWords, 1, -1)) }} </span>
                    <span class="text-[#B89562]">{{ $procWords[$procWordCount - 1] }}</span>
                @elseif($procWordCount === 2)
                    <span class="text-[#B89562]">{{ $procWords[0] }}</span>
                    <span> {{ $procWords[1] }}</span>
                @else
                    <span class="text-[#B89562]">{{ $processHeading }}</span>
                @endif
            </h2>
            @if(!empty($processSubtitle))
                <p class="font-inter font-light text-sm text-[#666461] leading-relaxed">
                    {{ $processSubtitle }}
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($processSteps as $sIdx => $step)
                @php
                    $stepNum = $step['badge'] ?? $step['step'] ?? sprintf('%02d', $sIdx + 1);
                @endphp
                <div class="group rounded-[6px] p-7 sm:p-8 border bg-white border-[#E8E3DA] hover:bg-[#B89562] hover:border-[#B89562] hover:shadow-md transition-all duration-300 flex flex-col justify-between min-h-[230px]">
                    <div class="space-y-5">
                        <span class="font-cinzel text-xs font-semibold tracking-widest block text-[#B89562] group-hover:text-white/90 transition-colors">
                            {{ $stepNum }}
                        </span>
                        <div class="w-10 h-10 rounded-[6px] flex items-center justify-center bg-[#FAF5EC] text-[#BFA16A] border border-[#EADBCA] group-hover:bg-white group-hover:text-[#B89562] group-hover:border-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="pt-6 space-y-2">
                        <h3 class="font-playfair text-lg font-medium text-[#B89562] group-hover:text-white transition-colors">
                            {{ $step['title'] ?? '' }}
                        </h3>
                        <p class="font-inter text-xs leading-relaxed text-[#666461] group-hover:text-white/90 transition-colors">
                            {{ $step['description'] ?? $step['text'] ?? '' }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($showAdvCoverage)
<!-- 3. WHAT WE COVER (4 SERVICE SCOPE CARDS - PDF UI) -->
<section class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <span class="font-inter text-xs sm:text-sm font-medium tracking-[0.15em] text-[#88857F] block">
                {{ $coverageEyebrow }}
            </span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-normal text-[#B89562] leading-tight">
                {{ $coverageHeading }}
            </h2>
            @if(!empty($coverageSubtitle))
                <p class="font-inter font-light text-sm text-[#666461] leading-relaxed">
                    {{ $coverageSubtitle }}
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($coverageItems as $cov)
                <div class="bg-white border border-[#E8E3DA] hover:border-[#C5A47E] rounded-[6px] p-7 space-y-4 transition-all duration-300 shadow-2xs hover:shadow-md">
                    <div class="w-10 h-10 rounded-[6px] bg-[#FAF5EC] border border-[#EADBCA] text-[#BFA16A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-lg font-medium text-[#1C1B1A]">
                        {{ $cov['title'] ?? '' }}
                    </h3>
                    <p class="font-inter text-xs text-[#666461] leading-relaxed">
                        {{ $cov['description'] ?? $cov['text'] ?? '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($showAdvTrust)
<!-- 4. WHY PROPERTY OWNERS TRUST US (SPLIT STATS + IMAGE FRAME - PDF UI) -->
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-3">
                    <span class="font-inter text-xs font-medium tracking-[0.15em] text-[#88857F] block">
                        {{ $trustEyebrow }}
                    </span>
                    <h2 id="advisory-trust-heading" class="font-playfair text-3xl sm:text-4xl font-normal text-[#1C1B1A] leading-tight">
                        @foreach($trustWords as $tw)<span class="trust-word">{{ $tw }}</span>@if(!$loop->last) @endif @endforeach
                    </h2>
                    <script>
                        (function () {
                            const h2 = document.getElementById('advisory-trust-heading');
                            if (!h2) return;
                            function colorTrustLines() {
                                const words = Array.from(h2.querySelectorAll('.trust-word'));
                                if (!words.length) return;
                                words.forEach(w => { w.style.color = ''; });
                                let lineIndex = 0;
                                let currentTop = words[0].offsetTop;
                                words.forEach(w => {
                                    if (Math.abs(w.offsetTop - currentTop) > 6) {
                                        lineIndex++;
                                        currentTop = w.offsetTop;
                                    }
                                    if (lineIndex >= 1) w.style.color = '#B89562';
                                });
                            }
                            colorTrustLines();
                            if (document.fonts && document.fonts.ready) document.fonts.ready.then(colorTrustLines);
                            window.addEventListener('resize', () => window.requestAnimationFrame(colorTrustLines));
                        })();
                    </script>
                    <p class="font-inter font-light text-sm sm:text-base text-[#666461] leading-relaxed">
                        {{ $trustBody }}
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-6 py-4 border-y border-[#E8E3DA]">
                    @foreach($trustStats as $st)
                        <div>
                            <div class="font-playfair text-2xl sm:text-3xl font-normal text-[#B89562]">
                                {{ $st['title'] ?? $st['figure'] ?? '' }}
                            </div>
                            <div class="font-inter text-[11px] text-[#88857F] mt-1">
                                {{ $st['description'] ?? $st['label'] ?? '' }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[4px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                        {{ $trustBtnText }}
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="w-full h-[340px] sm:h-[400px] lg:h-[440px] rounded-[8px] overflow-hidden border border-[#E8E3DA] bg-[#F9F7F2] flex items-center justify-center">
                    @if($trustImgSrc !== '')
                        <img src="{{ $trustImgSrc }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($trustImgSrc) }}" class="w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@if($showAdvPillars)
<!-- 5. THREE TRUST PILLARS STRIP (PDF UI) -->
<section class="w-full bg-white py-14 sm:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            @foreach($pillarItems as $pIdx => $pil)
                <div class="space-y-3 flex flex-col items-center">
                    <div class="text-[#BFA16A] flex items-center justify-center">
                        @if($pIdx === 0)
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8M14 7h7v7"/></svg>
                        @elseif($pIdx === 1)
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 6-8 12L4 9l8-6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 9h16"/></svg>
                        @endif
                    </div>
                    <h3 class="font-playfair text-xl font-medium text-[#B89562]">
                        {{ $pil['title'] ?? '' }}
                    </h3>
                    <p class="font-inter text-xs text-[#88857F]">
                        {{ $pil['description'] ?? $pil['text'] ?? '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($showAdvBanner)
<!-- 6. GOLD CONSULTATION BANNER (PDF UI) -->
<section class="relative w-full py-16 sm:py-20 bg-[#9E8250] text-white overflow-hidden">
    @if($bannerImgSrc !== '')
        <img src="{{ $bannerImgSrc }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($bannerImgSrc) }}" class="absolute inset-0 w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-[#9E8250]/90 via-[#A88C59]/80 to-[#9E8250]/75 pointer-events-none"></div>

    <div class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2.5 max-w-xl">
            <h2 class="font-playfair text-3xl sm:text-4xl font-medium text-white leading-tight">
                {{ $bannerHeading }}
            </h2>
            <p class="font-inter text-xs sm:text-sm text-white/90 font-light">
                {{ $bannerSubtitle }}
            </p>
        </div>
        <button type="button" onclick="window.openBookingModal()"
            class="px-8 py-4 rounded-[6px] bg-white text-[#B89562] hover:bg-[#FAF8F5] font-poppins font-medium text-xs sm:text-sm tracking-wide shadow-md transition-all duration-300 cursor-pointer shrink-0">
            {{ $bannerBtnText }}
        </button>
    </div>
</section>
@endif

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

<!-- 7. LONG-FORM RICH CONTENT (CMS WYSIWYG + ADVISORY DEFAULT) -->
@php
    $advFullContent = $blocks['FullContentSection'] ?? $blocks['page-fullcontent'] ?? $blocks['block-advisory-fullcontent'] ?? [];
    $advContentHeading = trim(strip_tags($advFullContent['heading'] ?? $advFullContent['title'] ?? ''));
    if ($advContentHeading === '') {
        $advContentHeading = 'A Complete Property Advisory Service in the UAE';
    }
    $advContentSubtitle = trim(strip_tags($advFullContent['subtitle'] ?? ''));
    $advContentHtml = $advFullContent['body'] ?? '';
    $advSidebarTitle = 'Property Advisory';
    $otherServices = \App\Models\Page::where('id', 'like', 'service-%')
        ->where('status', 'published')
        ->orderBy('title', 'asc')
        ->get(['id', 'slug', 'title', 'page_name']);
@endphp
<section class="w-full bg-white py-16 sm:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="advisory-detail-container">
            <!-- Left Column: Long-Form Rich Content -->
            <div class="advisory-detail-main-col space-y-8">
                <div class="space-y-2 pb-4 border-b border-[#EAE6DF]">
                    @if(!empty($advContentSubtitle))
                        <span class="font-inter font-semibold text-xs tracking-[0.2em] text-[#C5A47E] uppercase block">
                            {{ $advContentSubtitle }}
                        </span>
                    @endif
                    <h2 class="font-playfair text-2xl sm:text-3xl lg:text-4xl font-normal text-[#B89562] leading-tight">
                        {{ $advContentHeading }}
                    </h2>
                </div>

                @if(!empty(trim(strip_tags($advContentHtml))))
                    <div class="rich-text-content advisory-rich-content font-inter text-[#4A4843] text-base leading-relaxed space-y-5">
                        {!! $advContentHtml !!}
                    </div>
                @else
                    <div class="rich-text-content advisory-rich-content font-inter text-[#4A4843] text-base leading-relaxed space-y-5">
                        <p>
                            Buying, selling or leasing property in the UAE involves far more than picking a unit off a floor plan. Prices move quickly, off-plan launches are frequent, and every developer, community and building carries its own track record. Our Property Advisory service exists to sit between you and that noise — reading the market on your behalf, checking what a listing doesn’t tell you, and giving you a recommendation that has nothing to do with who is paying commission.
                        </p>
                        <h3>How we evaluate a property</h3>
                        <p>
                            Before any property reaches your shortlist, it is checked against current DLD transaction data for its building and community, the developer’s delivery history, the underlying title and any existing liabilities, and realistic resale or rental demand.
                        </p>
                        <h3>Who this service is for</h3>
                        <ul>
                            <li>Individuals and families buying a home to live in, not just to invest in.</li>
                            <li>Investors looking to build or rebalance a property portfolio across the UAE.</li>
                            <li>Overseas buyers who need a trusted, on-ground advisor they can rely on remotely.</li>
                            <li>Landlords and sellers who want a fair, data-backed valuation before listing.</li>
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Right Column: Sticky Sidebar (Same as Service Detail Pages) -->
            <div class="advisory-detail-sidebar-col space-y-6">
                <!-- Consultation Form Card -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 space-y-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)]">
                    <div class="space-y-2 border-b border-[#EAE6DF] pb-5">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] uppercase inline-block">
                            Confidential Inquiry
                        </span>
                        <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-[#1C1B1A] leading-snug">
                            Consult On {{ $advSidebarTitle }}
                        </h3>
                        <p class="text-xs text-[#6F6B64] font-inter leading-relaxed">
                            Speak directly with senior FS advisors regarding {{ $advSidebarTitle }} and tailored UAE advisory solutions.
                        </p>
                    </div>

                    <form id="advisorySidebarForm" class="space-y-5">
                        @csrf
                        <input type="hidden" name="source" value="Advisory Page">

                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Full Name <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input type="text" name="name" required placeholder="e.g. Alexander Wright"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Email Address <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input type="email" name="email" required placeholder="alexander@domain.com"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Phone Number <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input type="tel" name="phone" required placeholder="52 447 4422"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Service Focus
                                </label>
                                <select name="interest"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] transition-colors cursor-pointer shadow-2xs">
                                    <option value="Property Advisory" selected>Property Advisory</option>
                                    <option value="Golden Visa Advisory">UAE Golden Visa Advisory</option>
                                    <option value="Power of Attorney">Power of Attorney</option>
                                    <option value="Portfolio Management">Portfolio &amp; Asset Management</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Questions or Requirements (Optional)
                                </label>
                                <textarea name="message" rows="3" placeholder="Share your requirements, timeline, or specific questions..."
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors resize-none shadow-2xs"></textarea>
                            </div>

                            <div class="pt-2">
                                <button type="submit" id="advisorySidebarFormSubmitBtn"
                                    class="w-full py-3.5 rounded-[6px] text-white text-xs font-poppins font-medium uppercase tracking-wider shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer flex items-center justify-center gap-2"
                                    style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Request Service Consultation</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Other Advisory Services Links Card -->
                @if(isset($otherServices) && $otherServices->count() > 0)
                    <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-sm">
                        <div class="border-b border-[#EAE6DF] pb-3 flex items-center justify-between">
                            <h4 class="font-playfair text-lg text-[#1C1B1A]">Other Advisory Services</h4>
                            <a href="{{ route('services') }}" class="text-[11px] font-inter font-medium text-[#BFA16A] hover:underline uppercase tracking-wider">
                                View All
                            </a>
                        </div>
                        <ul class="space-y-3">
                            @foreach($otherServices as $otherSvc)
                                @php
                                    $otherCleanSlug = preg_replace('#^services/#', '', ltrim($otherSvc->slug, '/'));
                                @endphp
                                <li>
                                    <a href="{{ url('/services/' . $otherCleanSlug) }}" class="group flex items-start gap-3 text-xs font-inter text-[#4A4843] hover:text-[#BFA16A] transition-colors">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#BFA16A] mt-1.5 flex-shrink-0 group-hover:scale-125 transition-transform"></span>
                                        <span class="leading-relaxed font-medium group-hover:underline">
                                            {{ $otherSvc->page_name ?: $otherSvc->title }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Direct Private WhatsApp Advisory Card -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-6 text-center space-y-3 shadow-2xs">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-[#8C877F] block">Direct Executive Desk</span>
                    <h5 class="font-playfair text-base text-[#1C1B1A]">Prefer Immediate WhatsApp Communication?</h5>
                    <p class="text-xs text-[#6F6B64] font-inter leading-relaxed">
                        Connect with our Managing Director &amp; Senior Advisory Desk via encrypted WhatsApp.
                    </p>
                    <a href="https://wa.me/971524474422?text={{ urlencode('Hello FS Advisory, I am inquiring regarding Property Advisory.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-[6px] bg-[#25D366] hover:bg-[#20BD5A] text-white text-xs font-inter font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition-all duration-300">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>Direct WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('advisorySidebarForm');
        if (!form) return;
        const submitBtn = document.getElementById('advisorySidebarFormSubmitBtn');
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const phoneInput = form.querySelector('input[name="phone"]');
            if (phoneInput && phoneInput._itiValidate && phoneInput.value.trim() !== '' && !phoneInput._itiValidate()) {
                phoneInput.focus();
                return;
            }
            if (submitBtn) submitBtn.disabled = true;
            const formData = new FormData(form);
            const payload = {};
            formData.forEach((v, k) => { payload[k] = v; });
            if (phoneInput && phoneInput._iti) {
                payload.phone = phoneInput._iti.getNumber() || payload.phone;
            }
            payload.source = 'Website';
            payload.sub_source = 'FS Real Estate Advisory AE';
            payload.campaign_url = window.location.href;
            payload.utm_campaign = new URLSearchParams(window.location.search).get('utm_campaign') || '';
            try {
                await fetch('/api/v1/public/consultations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });
            } catch (err) {}
            window.location.href = "{{ route('thank-you') }}";
        });
    });
</script>

<style>
    .advisory-detail-container {
        display: flex;
        flex-direction: row;
        gap: 48px;
        align-items: flex-start;
        width: 100%;
    }
    .advisory-detail-main-col {
        flex: 1 1 0%;
        min-width: 0;
        width: 100%;
    }
    .advisory-detail-sidebar-col {
        width: 400px;
        min-width: 400px;
        max-width: 400px;
        flex-shrink: 0;
        position: -webkit-sticky;
        position: sticky;
        top: 96px;
        align-self: flex-start;
        z-index: 10;
    }
    @media (max-width: 1100px) {
        .advisory-detail-container {
            flex-direction: column;
            gap: 40px;
        }
        .advisory-detail-sidebar-col {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            position: static !important;
        }
    }
    .advisory-rich-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 500;
        color: #1C1B1A;
        margin-top: 2rem;
        margin-bottom: 1rem;
        line-height: 1.25;
    }
    .advisory-rich-content h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem;
        font-weight: 500;
        color: #9E7B3B;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }
    .advisory-rich-content p {
        margin-bottom: 1.25rem;
        line-height: 1.75;
    }
    .advisory-rich-content ul, .advisory-rich-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .advisory-rich-content ul { list-style-type: disc; }
    .advisory-rich-content ol { list-style-type: decimal; }
    .advisory-rich-content li { margin-bottom: 0.5rem; }
</style>

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

<!-- Frequently Asked Questions (CMS) -->
@include('partials.page_faqs')

<!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection

