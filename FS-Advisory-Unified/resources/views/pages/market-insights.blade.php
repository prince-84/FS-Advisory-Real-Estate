@extends('layouts.app')

@section('content')

@php
    $hero = $blocks['MarketInsightsHeroSection'] ?? $blocks['market-hero'] ?? [];
@endphp

<!-- 1. MARKET INSIGHTS HERO (IMAGE 2 DESIGN) -->
<section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        @php
            $marketHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'marketinsight_hero.webp';
            $cleanMarketHeroImg = ltrim($marketHeroImg, '/');
        @endphp
        <img
            src="{{ str_starts_with($marketHeroImg, 'http') ? $marketHeroImg : asset($cleanMarketHeroImg) }}"
            alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($marketHeroImg, 'http') ? $marketHeroImg : asset($cleanMarketHeroImg)) }}"
            class="w-full h-full object-cover object-center"
         width="1600" height="900">
        <!-- Right Arrow - Icon only with drop-shadow -->
        <div class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </div>
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
            <!-- Subtitle -->
            <span class="inline-block font-poppins font-normal text-xs sm:text-sm lg:text-[15px] tracking-[0.2em] leading-tight text-[#858585] uppercase">
                {{ $hero['subtitle'] ?? 'MARKET INTELLIGENCE' }}
            </span>
            
            <!-- Headline -->
            <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase">
                @php
                    $rawTitle = $hero['title'] ?? '';
                    $cleanTitle = trim(strip_tags($rawTitle));
                @endphp
                @if(empty($cleanTitle) || stripos($cleanTitle, 'INSIGHTS THAT KEEP') !== false)
                    <span class="block">
                        <span class="text-[#C5A47E]">INSIGHTS</span>
                        <span class="text-[#1C1B1A]"> THAT KEEP</span>
                    </span>
                    <span class="block text-[#1C1B1A] mt-1">YOU AHEAD</span>
                @elseif(stripos($rawTitle, 'text-[#') !== false || stripos($rawTitle, '<span') !== false)
                    {!! $rawTitle !!}
                @else
                    {!! preg_replace('/\b(INSIGHTS)\b/i', '<span class="text-[#C5A47E]">$1</span>', e($cleanTitle)) !!}
                @endif
            </h1>

            <!-- Subtle Divider Line -->
            <div class="w-full max-w-md h-[1px] bg-[#E2DBD0] my-6"></div>

            <!-- Description Paragraph -->
            <p class="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-[#858585] leading-[1.65] max-w-xl tracking-[0.02em]">
                {{ $hero['body'] ?? 'Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.' }}
            </p>
        </div>
    </div>
</section>

<!-- FILTERABLE INSIGHTS GRID (IMAGE 2 DESIGN) -->
<section id="insights-grid" class="w-full bg-white py-14 lg:py-20 border-y border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        <style>
            @media (min-width: 1024px) {
                .filter-tabs-grid {
                    display: grid !important;
                    grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
                }
            }
        </style>

        <!-- Filter Tabs Box Container (Image 2 Evenly Distributed) -->
        <div class="w-full bg-[#FAF8F5] p-3 sm:p-4 rounded-[6px] border border-[#E8E3DA] mb-10 lg:mb-12">
            <div class="filter-tabs-grid grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-3.5 lg:gap-4 w-full">
                <button
                    type="button"
                    onclick="filterCategory('all', this)"
                    class="filter-tab active w-full h-11 flex items-center justify-center text-center bg-white text-[#1C1B1A] font-poppins text-xs sm:text-[12px] font-medium tracking-[0.06em] uppercase px-2 rounded-[4px] border border-[#BFA16A] shadow-sm transition-all cursor-pointer"
                >
                    VIEW ALL INSIGHTS
                </button>
                <button
                    type="button"
                    onclick="filterCategory('market-outlook', this)"
                    class="filter-tab w-full h-11 flex items-center justify-center text-center bg-white text-[#1C1B1A] font-poppins text-xs sm:text-[12px] font-normal tracking-[0.06em] uppercase px-2 rounded-[4px] border border-[#E8E3DA] hover:border-[#BFA16A] hover:text-[#BFA16A] shadow-sm transition-all cursor-pointer"
                >
                    MARKET OUTLOOK
                </button>
                <button
                    type="button"
                    onclick="filterCategory('investment-guides', this)"
                    class="filter-tab w-full h-11 flex items-center justify-center text-center bg-white text-[#1C1B1A] font-poppins text-xs sm:text-[12px] font-normal tracking-[0.06em] uppercase px-2 rounded-[4px] border border-[#E8E3DA] hover:border-[#BFA16A] hover:text-[#BFA16A] shadow-sm transition-all cursor-pointer"
                >
                    INVESTMENT GUIDES
                </button>
                <button
                    type="button"
                    onclick="filterCategory('buyer-guides', this)"
                    class="filter-tab w-full h-11 flex items-center justify-center text-center bg-white text-[#1C1B1A] font-poppins text-xs sm:text-[12px] font-normal tracking-[0.06em] uppercase px-2 rounded-[4px] border border-[#E8E3DA] hover:border-[#BFA16A] hover:text-[#BFA16A] shadow-sm transition-all cursor-pointer"
                >
                    BUYER GUIDES
                </button>
                <button
                    type="button"
                    onclick="filterCategory('community-insights', this)"
                    class="filter-tab w-full h-11 flex items-center justify-center text-center bg-white text-[#1C1B1A] font-poppins text-xs sm:text-[12px] font-normal tracking-[0.06em] uppercase px-2 rounded-[4px] border border-[#E8E3DA] hover:border-[#BFA16A] hover:text-[#BFA16A] shadow-sm transition-all cursor-pointer"
                >
                    COMMUNITY INSIGHTS
                </button>
                <button
                    type="button"
                    onclick="filterCategory('legal-tax', this)"
                    class="filter-tab w-full h-11 flex items-center justify-center text-center bg-white text-[#1C1B1A] font-poppins text-xs sm:text-[12px] font-normal tracking-[0.06em] uppercase px-2 rounded-[4px] border border-[#E8E3DA] hover:border-[#BFA16A] hover:text-[#BFA16A] shadow-sm transition-all cursor-pointer"
                >
                    LEGAL &amp; TAX
                </button>
            </div>
        </div>

        <!-- 4 Cards Grid - Evenly distributed (Image 2) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
            <!-- Article 1: MARKET OUTLOOK -->
            <div data-category="market-outlook" class="insight-card bg-white rounded-[6px] border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                <!-- Image Container -->
                <div class="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                    <img src="{{ asset('marketoutlook2.webp') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('marketoutlook2.webp')) }}" class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105" width="800" height="600" loading="lazy">
                    <span class="absolute top-4 left-4 z-20 bg-white text-[#1C1B1A] font-poppins text-[10px] sm:text-[11px] font-semibold tracking-[0.08em] px-3 py-1.5 rounded-[4px] uppercase shadow-md border border-[#E8E3DA]/60" style="position: absolute; top: 14px; left: 14px; z-index: 20;">
                        MARKET OUTLOOK
                    </span>
                </div>

                <!-- Content Area -->
                <div class="p-6 sm:p-7 flex flex-col flex-1 justify-between bg-white space-y-5">
                    <div class="space-y-3">
                        <span class="font-poppins text-[11px] sm:text-[11.5px] font-normal text-[#88857F] tracking-[0.08em] uppercase block">JAN 10, 2026</span>
                        <h3 class="font-cinzel text-sm sm:text-[15px] lg:text-[15.5px] font-normal text-[#1C1B1A] leading-[1.38] uppercase group-hover:text-[#BFA16A] transition-colors">
                            <span class="block">DUBAI REAL ESTATE</span>
                            <span class="block">MARKET OUTLOOK 2026</span>
                        </h3>
                        <p class="font-poppins text-xs sm:text-[13px] text-[#666461] font-light leading-[1.65]">
                            Key trends, price movements and what investors should watch this year.
                        </p>
                    </div>

                    <!-- Read More Link -->
                    <div class="pt-4">
                        <a href="javascript:void(0)" onclick="window.openBookingModal()" class="inline-flex items-center font-poppins text-xs sm:text-[12.5px] font-semibold tracking-[0.1em] text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors uppercase">
                            READ MORE &gt;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Article 2: BUYER GUIDES -->
            <div data-category="buyer-guides" class="insight-card bg-white rounded-[6px] border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                <!-- Image Container -->
                <div class="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                    <img src="{{ asset('buyersguide2.webp') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('buyersguide2.webp')) }}" class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105" width="800" height="600" loading="lazy">
                    <span class="absolute top-4 left-4 z-20 bg-white text-[#1C1B1A] font-poppins text-[10px] sm:text-[11px] font-semibold tracking-[0.08em] px-3 py-1.5 rounded-[4px] uppercase shadow-md border border-[#E8E3DA]/60" style="position: absolute; top: 14px; left: 14px; z-index: 20;">
                        BUYER GUIDES
                    </span>
                </div>

                <!-- Content Area -->
                <div class="p-6 sm:p-7 flex flex-col flex-1 justify-between bg-white space-y-5">
                    <div class="space-y-3">
                        <span class="font-poppins text-[11px] sm:text-[11.5px] font-normal text-[#88857F] tracking-[0.08em] uppercase block">JAN 28, 2026</span>
                        <h3 class="font-cinzel text-sm sm:text-[15px] lg:text-[15.5px] font-normal text-[#1C1B1A] leading-[1.38] uppercase group-hover:text-[#BFA16A] transition-colors">
                            <span class="block">VILLA VS APARTMENT:</span>
                            <span class="block">WHICH IS RIGHT FOR YOU?</span>
                        </h3>
                        <p class="font-poppins text-xs sm:text-[13px] text-[#666461] font-light leading-[1.65]">
                            A complete comparison to help you make the right choice for your lifestyle.
                        </p>
                    </div>

                    <!-- Read More Link -->
                    <div class="pt-4">
                        <a href="javascript:void(0)" onclick="window.openBookingModal()" class="inline-flex items-center font-poppins text-xs sm:text-[12.5px] font-semibold tracking-[0.1em] text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors uppercase">
                            READ MORE &gt;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Article 3: INVESTMENT GUIDES -->
            <div data-category="investment-guides" class="insight-card bg-white rounded-[6px] border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                <!-- Image Container -->
                <div class="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                    <img src="{{ asset('investment guide.webp') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('investment guide.webp')) }}" class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105" width="800" height="600" loading="lazy">
                    <span class="absolute top-4 left-4 z-20 bg-white text-[#1C1B1A] font-poppins text-[10px] sm:text-[11px] font-semibold tracking-[0.08em] px-3 py-1.5 rounded-[4px] uppercase shadow-md border border-[#E8E3DA]/60" style="position: absolute; top: 14px; left: 14px; z-index: 20;">
                        INVESTMENT GUIDES
                    </span>
                </div>

                <!-- Content Area -->
                <div class="p-6 sm:p-7 flex flex-col flex-1 justify-between bg-white space-y-5">
                    <div class="space-y-3">
                        <span class="font-poppins text-[11px] sm:text-[11.5px] font-normal text-[#88857F] tracking-[0.08em] uppercase block">DEC 15, 2026</span>
                        <h3 class="font-cinzel text-sm sm:text-[15px] lg:text-[15.5px] font-normal text-[#1C1B1A] leading-[1.38] uppercase group-hover:text-[#BFA16A] transition-colors">
                            <span class="block">UNDERSTANDING</span>
                            <span class="block">PAYMENT PLANS IN DUBAI</span>
                        </h3>
                        <p class="font-poppins text-xs sm:text-[13px] text-[#666461] font-light leading-[1.65]">
                            Types of payment plans and how to choose wisely for your investment.
                        </p>
                    </div>

                    <!-- Read More Link -->
                    <div class="pt-4">
                        <a href="javascript:void(0)" onclick="window.openBookingModal()" class="inline-flex items-center font-poppins text-xs sm:text-[12.5px] font-semibold tracking-[0.1em] text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors uppercase">
                            READ MORE &gt;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Article 4: COMMUNITY INSIGHT -->
            <div data-category="community-insights" class="insight-card bg-white rounded-[6px] border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                <!-- Image Container -->
                <div class="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                    <img src="{{ asset('community spotlight.webp') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('community spotlight.webp')) }}" class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105" width="800" height="600" loading="lazy">
                    <span class="absolute top-4 left-4 z-20 bg-white text-[#1C1B1A] font-poppins text-[10px] sm:text-[11px] font-semibold tracking-[0.08em] px-3 py-1.5 rounded-[4px] uppercase shadow-md border border-[#E8E3DA]/60" style="position: absolute; top: 14px; left: 14px; z-index: 20;">
                        COMMUNITY INSIGHT
                    </span>
                </div>

                <!-- Content Area -->
                <div class="p-6 sm:p-7 flex flex-col flex-1 justify-between bg-white space-y-5">
                    <div class="space-y-3">
                        <span class="font-poppins text-[11px] sm:text-[11.5px] font-normal text-[#88857F] tracking-[0.08em] uppercase block">JAN 10, 2026</span>
                        <h3 class="font-cinzel text-sm sm:text-[15px] lg:text-[15.5px] font-normal text-[#1C1B1A] leading-[1.38] uppercase group-hover:text-[#BFA16A] transition-colors">
                            <span class="block">WHY FAMILY LIVING</span>
                            <span class="block">COMMUNITIES ARE IN</span>
                            <span class="block">DEMAND</span>
                        </h3>
                        <p class="font-poppins text-xs sm:text-[13px] text-[#666461] font-light leading-[1.65]">
                            What makes these communities ideal for the future of family life.
                        </p>
                    </div>

                    <!-- Read More Link -->
                    <div class="pt-4">
                        <a href="javascript:void(0)" onclick="window.openBookingModal()" class="inline-flex items-center font-poppins text-xs sm:text-[12.5px] font-semibold tracking-[0.1em] text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors uppercase">
                            READ MORE &gt;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function filterCategory(cat, btn) {
        document.querySelectorAll('.filter-tab').forEach(function(t) {
            t.classList.remove('border-[#BFA16A]', 'text-[#BFA16A]', 'font-medium');
            t.classList.add('font-normal', 'text-[#1C1B1A]', 'border-[#E8E3DA]');
        });
        btn.classList.add('border-[#BFA16A]', 'text-[#BFA16A]', 'font-medium');
        btn.classList.remove('font-normal', 'border-[#E8E3DA]');

        var cards = document.querySelectorAll('.insight-card');
        cards.forEach(function(card) {
            if (cat === 'all' || card.getAttribute('data-category') === cat) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>

@endsection
