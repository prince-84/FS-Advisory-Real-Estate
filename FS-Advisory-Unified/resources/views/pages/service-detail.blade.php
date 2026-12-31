@extends('layouts.app')

@section('content')

@php
    $heroBlockModel = $page->blocks->firstWhere('type', 'ServiceHeroSection')
        ?? $page->blocks->firstWhere('section_key', 'serv-hero')
        ?? $page->blocks->first();
    $contentBlockModel = $page->blocks->firstWhere('type', 'ServiceContentSection')
        ?? $page->blocks->firstWhere('section_key', 'serv-content')
        ?? $page->blocks->skip(1)->first();

    $heroContent = $hero['content'] ?? $hero ?? [];
    $contentData = $contentBlock['content'] ?? $contentBlock ?? [];
    $sections = is_array($contentData['sections'] ?? null) ? $contentData['sections'] : [];

    $isOverseasPage = ($page->template === 'Overseas' || str_starts_with((string) $page->id, 'overseas-'));
    $isToolPage = ($page->template === 'Tool' || $isOverseasPage || str_starts_with((string) $page->id, 'tool-'));
    $showHero = !$heroBlockModel || $heroBlockModel->is_visible !== false;
    $showContent = (!$contentBlockModel || $contentBlockModel->is_visible !== false) && (!$isToolPage || !empty(trim(strip_tags((string) ($contentData['body'] ?? '')))));
    $showProcess = ($sections['process']['is_visible'] ?? true) && (!$isToolPage || !empty(trim((string) ($sections['process']['heading'] ?? ''))));
    $showCoverage = ($sections['coverage']['is_visible'] ?? true) && (!$isToolPage || !empty(trim((string) ($sections['coverage']['heading'] ?? ''))));
    $showTrust = ($sections['trust']['is_visible'] ?? true) && (!$isToolPage || !empty(trim((string) ($sections['trust']['heading'] ?? ''))));
    $showPillarsStrip = ($sections['pillars']['is_visible'] ?? true) && (!$isToolPage || !empty(trim((string) ($sections['pillars']['items'][0]['title'] ?? ''))));
    $showBanner = ($sections['pillars']['is_visible'] ?? true) && (!$isToolPage || !empty(trim((string) ($sections['banner']['heading'] ?? ''))));

    $rawHeroImg = trim((string) ($heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? '')));
    $heroImgSrc = $rawHeroImg !== '' ? (str_starts_with($rawHeroImg, 'http') ? $rawHeroImg : asset(ltrim($rawHeroImg, '/'))) : '';

    $pageTitle = $page->page_name ?: $page->title;
    $heroTitle = $heroContent['title'] ?? ($heroContent['heading'] ?? $pageTitle);
    $heroSubtitle = $heroContent['subtitle'] ?? ($isToolPage ? '' : 'PREMIER ADVISORY DISCIPLINE');
    $heroBody = $heroContent['body'] ?? '';
    $primaryBtnText = $heroContent['buttonText'] ?? ($isToolPage ? '' : 'BOOK CONSULTATION');
    $primaryBtnUrl = $heroContent['buttonUrl'] ?? '#booking-modal';
    $secondaryBtnText = $heroContent['secondaryButtonText'] ?? ($isToolPage ? '' : 'VIEW OPPORTUNITIES');
    $secondaryBtnUrl = $heroContent['secondaryButtonUrl'] ?? '/opportunities';

    // Section 2: Process (4 steps)
    $processSec = $sections['process'] ?? [];
    $processEyebrow = $processSec['eyebrow'] ?? 'How We Help';
    $processHeading = $processSec['heading'] ?? ('Our ' . $pageTitle . ' Process');
    $processSubtitle = $processSec['subtitle'] ?? 'A clear, structured path from your first enquiry to keys in hand and beyond.';
    $processSteps = !empty($processSec['items']) && is_array($processSec['items']) ? $processSec['items'] : [
        ['step' => '01', 'title' => 'Consultation', 'text' => 'We understand your budget, purpose and preferred locations.'],
        ['step' => '02', 'title' => 'Strategy & Search', 'text' => 'We shortlist verified options that match your criteria.', 'featured' => true],
        ['step' => '03', 'title' => 'Due Diligence', 'text' => 'We check title, developer track record and true market value.'],
        ['step' => '04', 'title' => 'Execution & Handover', 'text' => 'We coordinate documentation, terms and ongoing support.'],
    ];

    // Section 3: What We Cover (4 cards)
    $coverageSec = $sections['coverage'] ?? [];
    $coverageEyebrow = $coverageSec['eyebrow'] ?? 'What We Cover';
    $coverageHeading = $coverageSec['heading'] ?? ('Our ' . $pageTitle . ' Services');
    $coverageSubtitle = $coverageSec['subtitle'] ?? 'Independent advice and structured execution at every stage.';
    $coverageItems = !empty($coverageSec['items']) && is_array($coverageSec['items']) ? $coverageSec['items'] : [
        ['title' => 'Strategic Advisory', 'text' => 'Finding and securing the right solution at the right terms.'],
        ['title' => 'Documentation & Filing', 'text' => 'Preparing and verifying every legal and regulatory paper.'],
        ['title' => 'Coordination & Liaison', 'text' => 'Direct representation with authorities, developers and banks.'],
        ['title' => 'Due Diligence', 'text' => 'Verifying title, ownership and compliance before you commit.'],
    ];

    // Section 4: Why Owners Trust Us (Split Stats + Image)
    $trustSec = $sections['trust'] ?? [];
    $trustEyebrow = $trustSec['eyebrow'] ?? 'Why Property Owners Trust Us';
    $trustHeading = $trustSec['heading'] ?? 'Every recommendation is independent, never commission driven.';
    $trustBody = $trustSec['body'] ?? 'We don’t work for a developer or a listing — we work for you. Every option we bring you has been checked against the market, not just the brochure.';
    $trustBtnText = $trustSec['buttonText'] ?? 'Book Strategy Session';
    $rawTrustImg = trim((string) ($trustSec['image'] ?? ''));
    $trustImgSrc = $rawTrustImg !== '' ? (str_starts_with($rawTrustImg, 'http') ? $rawTrustImg : asset(ltrim($rawTrustImg, '/'))) : '';
    $trustStats = !empty($trustSec['stats']) && is_array($trustSec['stats']) ? $trustSec['stats'] : [
        ['figure' => '250+', 'label' => 'Properties Advised'],
        ['figure' => '98%', 'label' => 'Client Satisfaction'],
        ['figure' => '12+', 'label' => 'Combined Experience'],
    ];

    // Section 5: 3 Trust Pillars Strip
    $pillarsSec = $sections['pillars'] ?? [];
    $defaultPillars = [
        ['title' => 'No Sales Pressure', 'text' => 'We advise, we don’t push'],
        ['title' => 'Verified Options Only', 'text' => 'Every detail is checked'],
        ['title' => 'Ongoing Support', 'text' => 'We stay with you post-completion'],
    ];
    $rawPillars = !empty($pillarsSec['items']) && is_array($pillarsSec['items']) ? array_values($pillarsSec['items']) : [];
    $pillarItems = [];
    for ($pi = 0; $pi < 3; $pi++) {
        $item = $rawPillars[$pi] ?? [];
        $hasContent = !empty(trim((string) ($item['title'] ?? ''))) || !empty(trim((string) ($item['text'] ?? '')));
        $pillarItems[] = $hasContent ? $item : $defaultPillars[$pi];
    }

    // Section 6: Gold Consultation Banner
    $bannerSec = $sections['banner'] ?? [];
    $bannerHeading = $bannerSec['heading'] ?? 'Ready to make your next property move?';
    $bannerSubtitle = $bannerSec['subtitle'] ?? 'Book a one-on-one strategy session with our advisory team.';
    $bannerBtnText = $bannerSec['buttonText'] ?? 'Book Strategy Session';
    $rawBannerImg = trim((string) ($bannerSec['image'] ?? ''));
    $bannerImgSrc = $rawBannerImg !== '' ? (str_starts_with($rawBannerImg, 'http') ? $rawBannerImg : asset(ltrim($rawBannerImg, '/'))) : '';

    // Section 7: Long-Form Rich Content
    $contentHeading = $contentData['title'] ?? ($contentData['heading'] ?? ('A Complete ' . $pageTitle . ' Service in the UAE'));
    $contentSubtitle = $contentData['subtitle'] ?? '';
    $contentHtml = $contentData['body'] ?? '';
@endphp

<!-- 1. LUXURY HERO SHOWCASE SECTION -->
@if($showHero)
<section class="relative w-full min-h-[82vh] flex items-center overflow-hidden bg-[#F9F7F2] border-b border-[#E8E3DA]">
    <!-- Right Image Container (Empty neutral frame if no image uploaded yet) -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-[54%] xl:w-[58%] z-0 h-full bg-[#EFECE5]">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/75 to-transparent w-full lg:w-3/5"></div>
        @if($heroImgSrc !== '')
            <img src="{{ $heroImgSrc }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($heroImgSrc) }}" class="w-full h-full object-cover object-center" width="1600" height="900">
        @endif
    </div>

    <!-- Content Container -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs font-inter tracking-wider uppercase text-[#858585]">
                <a href="{{ route('home') }}" class="hover:text-[#BFA16A] transition-colors">Home</a>
                <span>/</span>
                @if($isOverseasPage)
                    <a href="{{ route('overseas') }}" class="hover:text-[#BFA16A] transition-colors">Overseas</a>
                @elseif($isToolPage)
                    <a href="{{ route('tools') }}" class="hover:text-[#BFA16A] transition-colors">Tools</a>
                @else
                    <a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Services</a>
                @endif
                <span>/</span>
                <span class="text-[#BFA16A] font-semibold truncate">{{ $pageTitle }}</span>
            </nav>

            <div class="space-y-3">
                @if(!empty($heroSubtitle))
                    <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase">
                        {{ $heroSubtitle }}
                    </p>
                @endif

                <h1 class="font-cinzel font-normal text-3xl sm:text-4xl lg:text-[44px] leading-[1.18] text-[#1C1B1A] uppercase">
                    {{ $heroTitle }}
                </h1>
            </div>

            @if(!empty(trim(strip_tags($heroBody))))
                <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed max-w-xl [&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0">
                    {!! str_contains($heroBody, '<') ? $heroBody : '<p>' . e($heroBody) . '</p>' !!}
                </div>
            @endif

            @if(!empty(trim($primaryBtnText)) || !empty(trim($secondaryBtnText)))
            <div class="flex flex-wrap items-center gap-4 pt-2">
                @if(!empty(trim($primaryBtnText)))
                    @if($primaryBtnUrl === '#booking-modal' || str_contains($primaryBtnUrl, 'modal'))
                        <button type="button" onclick="window.openBookingModal()"
                            class="px-7 py-3.5 rounded-[4px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                            {{ $primaryBtnText }}
                        </button>
                    @else
                        <a href="{{ $primaryBtnUrl }}"
                            class="px-7 py-3.5 rounded-[4px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-sm transition-all duration-300">
                            {{ $primaryBtnText }}
                        </a>
                    @endif
                @endif

                @if(!empty(trim($secondaryBtnText)))
                    <a href="{{ $secondaryBtnUrl }}"
                        class="px-7 py-3.5 rounded-[4px] bg-white border border-[#E8E3DA] hover:border-[#BFA16A] text-[#1C1B1A] hover:text-[#BFA16A] font-poppins font-medium text-xs tracking-wider uppercase transition-all duration-300">
                        {{ $secondaryBtnText }}
                    </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</section>
@endif

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:serv-hero'])

<!-- 2. OUR PROCESS (4 NUMBERED STEP CARDS) -->
@if($showProcess)
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
        <div class="max-w-2xl space-y-2.5">
            <span class="font-inter text-xs sm:text-sm font-medium tracking-[0.15em] text-[#88857F] block">
                {{ $processEyebrow }}
            </span>
            @php
                $procWords = preg_split('/\s+/', trim(strip_tags($processHeading)), -1, PREG_SPLIT_NO_EMPTY);
                $procWordCount = count($procWords);
            @endphp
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
                    $stepNum = $step['step'] ?? sprintf('%02d', $sIdx + 1);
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
                            {{ $step['text'] ?? '' }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 3. WHAT WE COVER (4 SERVICE SCOPE CARDS) -->
@if($showCoverage)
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
                        {{ $cov['text'] ?? '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 4. WHY PROPERTY OWNERS TRUST US (SPLIT STATS + IMAGE PLACEHOLDER) -->
@if($showTrust)
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Left Copy & Stats -->
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-3">
                    <span class="font-inter text-xs font-medium tracking-[0.15em] text-[#88857F] block">
                        {{ $trustEyebrow }}
                    </span>
                    @php
                        $trustWords = preg_split('/\s+/', trim(strip_tags($trustHeading)), -1, PREG_SPLIT_NO_EMPTY);
                    @endphp
                    <h2 id="service-trust-heading" class="font-playfair text-3xl sm:text-4xl font-normal text-[#1C1B1A] leading-tight">
                        @foreach($trustWords as $tw)<span class="trust-word">{{ $tw }}</span>@if(!$loop->last) @endif @endforeach
                    </h2>
                    <script>
                        (function () {
                            const h2 = document.getElementById('service-trust-heading');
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
                                    if (lineIndex >= 1) {
                                        w.style.color = '#B89562';
                                    }
                                });
                            }
                            colorTrustLines();
                            if (document.fonts && document.fonts.ready) {
                                document.fonts.ready.then(colorTrustLines);
                            }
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
                                {{ $st['figure'] ?? '' }}
                            </div>
                            <div class="font-inter text-[11px] text-[#88857F] mt-1">
                                {{ $st['label'] ?? '' }}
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

            <!-- Right Image Box (Empty Cream Frame when no image uploaded yet) -->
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

<!-- 5. THREE TRUST PILLARS STRIP -->
@if($showPillarsStrip)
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
                        {{ $pil['text'] ?? '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 6. GOLD CONSULTATION BANNER (WITH BACKGROUND IMAGE & GOLD TINT) -->
@if($showBanner)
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

<!-- 7. LONG-FORM RICH CONTENT & STICKY SIDEBAR (MATCHING INSIGHTS DETAIL) -->
@if($showContent)
<section class="w-full bg-white py-16 sm:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="service-detail-container">

            <!-- Left / Main Content Column -->
            <div class="service-detail-main-col space-y-8">
                <div class="border-b border-[#EAE6DF] pb-6">
                    @if(!empty($contentSubtitle))
                        <span class="font-inter font-semibold text-xs tracking-[0.2em] text-[#C5A47E] uppercase block mb-2">
                            {{ $contentSubtitle }}
                        </span>
                    @endif
                    <h2 class="font-playfair text-2xl sm:text-3xl lg:text-4xl font-normal text-[#B89562] leading-tight">
                        {{ $contentHeading }}
                    </h2>
                </div>

                @if(!empty(trim(strip_tags($contentHtml))))
                    <div class="rich-text-content service-rich-content font-inter text-[#4A4843] text-base leading-relaxed space-y-5">
                        {!! $contentHtml !!}
                    </div>
                @else
                    <div class="rich-text-content space-y-5 font-inter text-[#4A4843] leading-relaxed text-base">
                        <p>
                            FS Real Estate Advisory provides bespoke <strong>{{ $pageTitle }}</strong> solutions designed specifically for high-net-worth individuals, institutional investors, and international families acquiring and managing prime property in the UAE.
                        </p>
                        <p>
                            Our advisory-first methodology ensures that every acquisition, structuring decision, and ongoing management workflow is executed with utmost discretion, legal precision, and alignment with your long-term wealth preservation goals.
                        </p>
                    </div>
                @endif

                <!-- Bottom Consultation Banner Block -->
                <div class="pt-8 border-t border-[#EAE6DF] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="font-playfair text-xl text-[#1C1B1A]">Need tailored guidance on {{ $pageTitle }}?</h4>
                        <p class="text-xs text-[#858585] mt-1 font-inter">Book a private, 30-minute consultation with our senior real estate advisory team.</p>
                    </div>
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[6px] bg-[#BFA16A] hover:bg-[#a88d58] text-white text-xs font-inter tracking-[0.15em] font-medium uppercase transition-all duration-300 shrink-0 cursor-pointer shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        BOOK CONSULTATION
                    </button>
                </div>
            </div>

            <!-- Right Column / Sticky Sidebar with Consultation Form & Links -->
            <div class="service-detail-sidebar-col space-y-6">

                <!-- Fixed Sticky Consultation Form Card -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 space-y-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)]">
                    <div class="space-y-2 border-b border-[#EAE6DF] pb-5">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] uppercase inline-block">
                            Confidential Inquiry
                        </span>
                        <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-[#1C1B1A] leading-snug">
                            Consult On {{ $pageTitle }}
                        </h3>
                        <p class="text-xs text-[#6F6B64] font-inter leading-relaxed">
                            Speak directly with senior FS advisors regarding {{ $pageTitle }} and tailored UAE advisory solutions.
                        </p>
                    </div>

                    <form id="serviceDetailSidebarForm" class="space-y-5">
                        @csrf
                        <input type="hidden" name="source" value="Service Page: {{ $pageTitle }}">

                        <div id="serviceSidebarFormFields" class="space-y-5">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Full Name <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    required
                                    placeholder="e.g. Alexander Wright"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Email Address <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    required
                                    placeholder="alexander@domain.com"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Phone Number <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input
                                    type="tel"
                                    name="phone"
                                    required
                                    placeholder="52 447 4422"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Service Focus
                                </label>
                                <select
                                    name="interest"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] transition-colors cursor-pointer shadow-2xs"
                                >
                                    <option value="{{ $pageTitle }}" selected>{{ $pageTitle }}</option>
                                    <option value="Property Advisory">Property Advisory</option>
                                    <option value="Golden Visa Advisory">UAE Golden Visa Advisory</option>
                                    <option value="Power of Attorney">Power of Attorney</option>
                                    <option value="Portfolio Management">Portfolio &amp; Asset Management</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Questions or Requirements (Optional)
                                </label>
                                <textarea
                                    name="message"
                                    rows="3"
                                    placeholder="Share your requirements, timeline, or specific questions..."
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors resize-none shadow-2xs"
                                ></textarea>
                            </div>

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    id="serviceSidebarFormSubmitBtn"
                                    class="w-full py-3.5 rounded-[6px] text-white text-xs font-poppins font-medium uppercase tracking-wider shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer flex items-center justify-center gap-2"
                                    style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Request Service Consultation</span>
                                </button>
                            </div>
                        </div>

                        <!-- Form Success Feedback Message -->
                        <div id="serviceSidebarFormSuccess" class="hidden p-4 rounded-[6px] bg-[#E8F5E9] border border-[#C8E6C9] text-[#2E7D32] text-xs font-inter text-center space-y-1">
                            <div class="flex items-center justify-center gap-1.5 font-semibold">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Inquiry Received</span>
                            </div>
                            <p>Our senior real estate advisory desk will contact you within 24 hours.</p>
                        </div>
                    </form>
                </div>

                <!-- Other Advisory Services Links Card -->
                @if(isset($otherServices) && $otherServices->count() > 0)
                    @php
                        $sidePrefix = $detailPrefix ?? '/services';
                        $sideHeading = $otherHeading ?? 'Other Advisory Services';
                    @endphp
                    <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-sm">
                        <div class="border-b border-[#EAE6DF] pb-3 flex items-center justify-between">
                            <h4 class="font-playfair text-lg text-[#1C1B1A]">{{ $sideHeading }}</h4>
                            @if($sidePrefix === '/services')
                                <a href="{{ route('services') }}" class="text-[11px] font-inter font-medium text-[#BFA16A] hover:underline uppercase tracking-wider">
                                    View All
                                </a>
                            @endif
                        </div>
                        <ul class="space-y-3">
                            @foreach($otherServices as $otherSvc)
                                @php
                                    $otherCleanSlug = preg_replace('#^(services|tools)/#', '', ltrim($otherSvc->slug, '/'));
                                @endphp
                                <li>
                                    <a href="{{ url($sidePrefix . '/' . $otherCleanSlug) }}" class="group flex items-start gap-3 text-xs font-inter text-[#4A4843] hover:text-[#BFA16A] transition-colors">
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
                    <a
                        href="https://wa.me/971524474422?text={{ urlencode('Hello FS Advisory, I am inquiring regarding your service: ' . $pageTitle) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-[6px] bg-[#25D366] hover:bg-[#20BD5A] text-white text-xs font-inter font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition-all duration-300"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>Direct WhatsApp</span>
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>
@endif

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

<!-- 8. FREQUENTLY ASKED QUESTIONS (ALWAYS ABOVE FOOTER) -->
@include('partials.page_faqs')

<style>
    /* Bulletproof Sticky Two-Column Flexbox Layout for Service Detail */
    .service-detail-container {
        display: flex;
        flex-direction: row;
        gap: 48px;
        align-items: flex-start;
        width: 100%;
    }
    .service-detail-main-col {
        flex: 1 1 0%;
        min-width: 0;
        width: 100%;
    }
    .service-detail-sidebar-col {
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
        .service-detail-container {
            flex-direction: column;
            gap: 40px;
        }
        .service-detail-sidebar-col {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            position: static !important;
        }
    }

    .service-rich-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 500;
        color: #1C1B1A;
        margin-top: 2rem;
        margin-bottom: 1rem;
        line-height: 1.25;
    }
    .service-rich-content h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem;
        font-weight: 500;
        color: #9E7B3B;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }
    .service-rich-content h4 {
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        color: #1C1B1A;
        margin-top: 1.25rem;
        margin-bottom: 0.5rem;
    }
    .service-rich-content p {
        margin-bottom: 1.25rem;
        line-height: 1.75;
    }
    .service-rich-content ul, .service-rich-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .service-rich-content ul {
        list-style-type: disc;
    }
    .service-rich-content ol {
        list-style-type: decimal;
    }
    .service-rich-content li {
        margin-bottom: 0.5rem;
    }
    .service-rich-content blockquote {
        border-left: 3px solid #C5A47E;
        background-color: #FAF8F5;
        padding: 1rem 1.5rem;
        font-style: italic;
        margin: 1.5rem 0;
        border-radius: 0 8px 8px 0;
    }
    .service-rich-content img {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        margin: 1.5rem 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarForm = document.getElementById('serviceDetailSidebarForm');
        if (!sidebarForm) return;

        sidebarForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const btn = document.getElementById('serviceSidebarFormSubmitBtn');
            const phoneInput = sidebarForm.querySelector('input[type="tel"]');

            if (phoneInput && phoneInput._itiValidate && phoneInput.value.trim() !== '') {
                if (!phoneInput._itiValidate()) {
                    phoneInput.focus();
                    return;
                }
            }

            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Submitting...</span>`;

            const formData = new FormData(sidebarForm);
            let finalPhone = formData.get('phone');
            if (phoneInput && phoneInput._iti) {
                finalPhone = phoneInput._iti.getNumber();
            }

            const payload = {
                name: formData.get('name'),
                email: formData.get('email'),
                phone: finalPhone,
                interest: formData.get('interest') || 'Service Inquiry',
                message: formData.get('message') || ('Inquiry from Service Page: ' + (formData.get('source') || '')),
                source: 'Website',
                sub_source: 'FS Real Estate Advisory AE',
                campaign_url: window.location.href,
                utm_campaign: new URLSearchParams(window.location.search).get('utm_campaign') || ''
            };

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

                window.location.href = "{{ route('thank-you') }}";
            } catch (err) {
                console.error('Submission error:', err);
                window.location.href = "{{ route('thank-you') }}";
            }
        });
    });
</script>

@if(($page->slug ?? '') === 'property-advisory')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://fsadvisory.ae/services/property-advisory#service",
  "name": "Property Advisory in Dubai",
  "serviceType": "Property investment advisory",
  "description": "Independent property advisory in Dubai for buyers, sellers and landlords: property shortlisting, price checks against Dubai Land Department transaction data, developer and escrow checks, negotiation, and closing and handover support.",
  "url": "https://fsadvisory.ae/services/property-advisory",
  "provider": { "@id": "https://fsadvisory.ae/#localbusiness" },
  "areaServed": [
    { "@type": "City", "name": "Dubai" },
    { "@type": "Country", "name": "United Arab Emirates" }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Property buyers, sellers, landlords and investors"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://fsadvisory.ae/services/property-advisory"
  }
}
</script>
@endverbatim
@elseif(($page->slug ?? '') === 'property-management')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://fsadvisory.ae/services/property-management#service",
  "name": "Property Management in Dubai",
  "serviceType": "Property management",
  "description": "Property management in Dubai for landlords: tenant sourcing, Ejari registration, rent collection, maintenance coordination, renewals and net yield reporting.",
  "url": "https://fsadvisory.ae/services/property-management",
  "provider": { "@id": "https://fsadvisory.ae/#localbusiness" },
  "areaServed": [
    { "@type": "City", "name": "Dubai" },
    { "@type": "Country", "name": "United Arab Emirates" }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Property landlords and investors"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://fsadvisory.ae/services/property-management"
  }
}
</script>
@endverbatim
@elseif(($page->slug ?? '') === 'golden-visa-assistance')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://fsadvisory.ae/services/golden-visa-assistance#service",
  "name": "Golden Visa Assistance in Dubai",
  "serviceType": "Golden Visa assistance",
  "description": "Golden Visa assistance in Dubai through property investment of AED 2 million or more: eligibility checks, property and Oqood checks, document preparation and application support.",
  "url": "https://fsadvisory.ae/services/golden-visa-assistance",
  "provider": { "@id": "https://fsadvisory.ae/#localbusiness" },
  "areaServed": [
    { "@type": "City", "name": "Dubai" },
    { "@type": "Country", "name": "United Arab Emirates" }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Property investors and their families"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://fsadvisory.ae/services/golden-visa-assistance"
  }
}
</script>
@endverbatim
@elseif(($page->slug ?? '') === 'investor-visa-assistance')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://fsadvisory.ae/services/investor-visa-assistance#service",
  "name": "Investor Visa Assistance in Dubai",
  "serviceType": "Property investor visa assistance",
  "description": "Two-year Dubai property investor visa assistance for property owners: eligibility checks, title deed checks, document preparation and application support.",
  "url": "https://fsadvisory.ae/services/investor-visa-assistance",
  "provider": { "@id": "https://fsadvisory.ae/#localbusiness" },
  "areaServed": [
    { "@type": "City", "name": "Dubai" },
    { "@type": "Country", "name": "United Arab Emirates" }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Dubai property owners and investors"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://fsadvisory.ae/services/investor-visa-assistance"
  }
}
</script>
@endverbatim
@elseif(($page->slug ?? '') === 'power-of-attorney')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://fsadvisory.ae/services/power-of-attorney#service",
  "name": "Power of Attorney in Dubai",
  "serviceType": "Power of Attorney services",
  "description": "Power of Attorney services in Dubai for buying, selling or taking handover of property from overseas: drafting, notarisation, attestation guidance and transfer support.",
  "url": "https://fsadvisory.ae/services/power-of-attorney",
  "provider": { "@id": "https://fsadvisory.ae/#localbusiness" },
  "areaServed": [
    { "@type": "City", "name": "Dubai" },
    { "@type": "Country", "name": "United Arab Emirates" }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Overseas property buyers, sellers and owners"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://fsadvisory.ae/services/power-of-attorney"
  }
}
</script>
@endverbatim
@elseif(($page->slug ?? '') === 'estate-succession-planning')
@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://fsadvisory.ae/services/estate-succession-planning#service",
  "name": "Estate and Succession Planning in Dubai",
  "serviceType": "Estate and succession planning",
  "description": "Estate and succession planning in Dubai for property owners: UAE wills, DIFC wills guidance, inheritance planning and property transfer support for families.",
  "url": "https://fsadvisory.ae/services/estate-succession-planning",
  "provider": { "@id": "https://fsadvisory.ae/#localbusiness" },
  "areaServed": [
    { "@type": "City", "name": "Dubai" },
    { "@type": "Country", "name": "United Arab Emirates" }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Dubai property owners and their families"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://fsadvisory.ae/services/estate-succession-planning"
  }
}
</script>
@endverbatim
@endif

@endsection
