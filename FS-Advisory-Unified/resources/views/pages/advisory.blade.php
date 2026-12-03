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
                $heroImgUrl = $hero['images'][0]['url'] ?? $hero['image'] ?? 'advisoryhero.png';
                $cleanHeroImg = ltrim($heroImgUrl, '/');
            @endphp
            <img
                src="{{ str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg) }}"
                alt="{{ $hero['title'] ?? 'Advisory Approach' }}"
                class="w-full h-full object-cover object-center"
            >
        <!-- Right Arrow - Icon only, drop-shadow -->
        <div class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </div>
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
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
    </div>
</section>

<!-- 2. ADVISORY FRAMEWORK SECTION -->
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
                                alt="{{ $step['title'] }}"
                                class="w-6 h-6 object-contain"
                                onerror="this.style.display='none'"
                            >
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

<!-- 3. WHO WE WORK WITH (IMAGE 2 DESIGN) -->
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
                            alt="{{ $item['title'] }}"
                            class="w-7 h-7 object-contain brightness-0 invert"
                        >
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

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

<!-- In-Depth Full Content Section (CMS) -->
@include('partials.full_content')

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

<!-- Frequently Asked Questions (CMS) -->
@include('partials.page_faqs')

<!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection

