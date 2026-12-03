@extends('layouts.app')

@section('content')

@php
    $heroContent = $hero['content'] ?? $hero ?? [];
    $contentData = $contentBlock['content'] ?? $contentBlock ?? [];
    $sections = is_array($contentData['sections'] ?? null) ? $contentData['sections'] : [];

    $rawHeroImg = trim((string) ($heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? '')));
    $heroImgSrc = $rawHeroImg !== '' ? (str_starts_with($rawHeroImg, 'http') ? $rawHeroImg : asset(ltrim($rawHeroImg, '/'))) : '';

    $pageTitle = $page->page_name ?: $page->title;
    $heroTitle = $heroContent['title'] ?? ($heroContent['heading'] ?? $pageTitle);
    $heroSubtitle = $heroContent['subtitle'] ?? 'PREMIER ADVISORY DISCIPLINE';
    $heroBody = $heroContent['body'] ?? '';
    $primaryBtnText = $heroContent['buttonText'] ?? 'BOOK CONSULTATION';
    $primaryBtnUrl = $heroContent['buttonUrl'] ?? '#booking-modal';
    $secondaryBtnText = $heroContent['secondaryButtonText'] ?? 'VIEW OPPORTUNITIES';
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
    $pillarItems = !empty($pillarsSec['items']) && is_array($pillarsSec['items']) ? $pillarsSec['items'] : [
        ['title' => 'No Sales Pressure', 'text' => 'We advise, we don’t push'],
        ['title' => 'Verified Options Only', 'text' => 'Every detail is checked'],
        ['title' => 'Ongoing Support', 'text' => 'We stay with you post-completion'],
    ];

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
<section class="relative w-full min-h-[82vh] flex items-center overflow-hidden bg-[#F9F7F2] border-b border-[#E8E3DA]">
    <!-- Right Image Container (Empty neutral frame if no image uploaded yet) -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-[54%] xl:w-[58%] z-0 h-full bg-[#EFECE5]">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/75 to-transparent w-full lg:w-3/5"></div>
        @if($heroImgSrc !== '')
            <img src="{{ $heroImgSrc }}" alt="{{ $pageTitle }}" class="w-full h-full object-cover object-center">
        @endif
    </div>

    <!-- Content Container -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs font-inter tracking-wider uppercase text-[#858585]">
                <a href="{{ route('home') }}" class="hover:text-[#BFA16A] transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Services</a>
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

            <div class="flex flex-wrap items-center gap-4 pt-2">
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

                <a href="{{ $secondaryBtnUrl }}"
                    class="px-7 py-3.5 rounded-[4px] bg-white border border-[#E8E3DA] hover:border-[#BFA16A] text-[#1C1B1A] hover:text-[#BFA16A] font-poppins font-medium text-xs tracking-wider uppercase transition-all duration-300">
                    {{ $secondaryBtnText }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. OUR PROCESS (4 NUMBERED STEP CARDS) -->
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

<!-- 3. WHAT WE COVER (4 SERVICE SCOPE CARDS) -->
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

<!-- 4. WHY PROPERTY OWNERS TRUST US (SPLIT STATS + IMAGE PLACEHOLDER) -->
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
                        <img src="{{ $trustImgSrc }}" alt="{{ $pageTitle }}" class="w-full h-full object-cover object-center">
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. THREE TRUST PILLARS STRIP -->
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

<!-- 6. GOLD CONSULTATION BANNER (WITH BACKGROUND IMAGE & GOLD TINT) -->
<section class="relative w-full py-16 sm:py-20 bg-[#9E8250] text-white overflow-hidden">
    @if($bannerImgSrc !== '')
        <img src="{{ $bannerImgSrc }}" alt="{{ $bannerHeading }}" class="absolute inset-0 w-full h-full object-cover object-center">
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

<!-- 7. LONG-FORM RICH CONTENT (CMS WYSIWYG) -->
<section class="w-full bg-white py-16 sm:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[960px] mx-auto px-6 sm:px-10 space-y-8">
        <div class="text-center space-y-2 pb-4 border-b border-[#EAE6DF]">
            @if(!empty($contentSubtitle))
                <span class="font-inter font-semibold text-xs tracking-[0.2em] text-[#C5A47E] uppercase block">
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
    </div>
</section>

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

<!-- 8. FREQUENTLY ASKED QUESTIONS (ALWAYS ABOVE FOOTER) -->
@include('partials.page_faqs')

<style>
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

@endsection
