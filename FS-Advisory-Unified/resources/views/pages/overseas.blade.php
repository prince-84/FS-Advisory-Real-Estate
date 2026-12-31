@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['OverseasHeroSection'] ?? $blocks['overseas-hero'] ?? [];
        $disciplines = $blocks['OverseasDisciplinesSection'] ?? $blocks['overseas-disciplines'] ?? [];
        $stepsBlock = $blocks['ServicesStepsSection'] ?? $blocks['OverseasStepsSection'] ?? $blocks['overseas-steps'] ?? [];
        $stepsBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesStepsSection') ?? $page?->blocks->firstWhere('section_key', 'OverseasStepsSection') ?? $page?->blocks->firstWhere('id', 'overseas-steps');
        $showStepsBlock = !$stepsBlockModel || $stepsBlockModel->is_visible !== false;

        $diffBlock = $blocks['ServicesDifferenceSection'] ?? $blocks['OverseasDifferenceSection'] ?? $blocks['overseas-difference'] ?? [];
        $diffBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesDifferenceSection') ?? $page?->blocks->firstWhere('section_key', 'OverseasDifferenceSection') ?? $page?->blocks->firstWhere('id', 'overseas-difference');
        $showDiffBlock = !$diffBlockModel || $diffBlockModel->is_visible !== false;

        $coverItems = $disciplines['items'] ?? [];
    @endphp

    <!-- 1. OVERSEAS HERO (Exact same structure as Tools/Services Hero) -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2"></div>
            @php
                $ovHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'servicehero.png';
                $cleanOvHeroImg = ltrim($ovHeroImg, '/');
                $heroAlt = $hero['imageAlt'] ?? \App\Providers\AppServiceProvider::imgAlt(str_starts_with($ovHeroImg, 'http') ? $ovHeroImg : asset($cleanOvHeroImg));
            @endphp
            <img src="{{ str_starts_with($ovHeroImg, 'http') ? $ovHeroImg : asset($cleanOvHeroImg) }}"
                alt="{{ $heroAlt }}"
                class="w-full h-full object-cover object-center" width="1600" height="900">
        </div>

        <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
            <div class="fs-hero-split">
                <div class="fs-hero-split-left space-y-6 lg:space-y-7">
                    @if(!empty($hero['subtitle']))
                        <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase">
                            {{ $hero['subtitle'] }}
                        </p>
                    @endif

                    <div>
                        <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.18] tracking-tight uppercase text-[#1C1B1A]">
                            {{ trim(strip_tags($hero['title'] ?? ($hero['heading'] ?? 'Buy, Sell & Manage Dubai Property From Abroad'))) }}
                        </h1>
                    </div>

                    <div class="w-full max-w-[480px] h-[1px] my-5" style="background-color: #E2DBD0;"></div>

                    @php
                        $ovHeroBody = $hero['body'] ?? 'Clear, independent guidance for non-resident buyers, overseas sellers, and international landlords investing in Dubai without travelling.';
                    @endphp
                    @if(!empty(trim(strip_tags($ovHeroBody))))
                        <div class="font-poppins text-xs sm:text-[13px] lg:text-[14px] font-light leading-[1.7] max-w-[560px] tracking-[0.01em] [&_p]:leading-[1.7] [&_p]:mb-2 [&_p:last-child]:mb-0" style="color: #6F6B64;">
                            {!! str_contains($ovHeroBody, '<') ? $ovHeroBody : '<p>' . e($ovHeroBody) . '</p>' !!}
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-6 pt-2 lg:pt-4">
                        @php $btn1Url = $hero['buttonUrl'] ?? '#booking-modal'; @endphp
                        @if($btn1Url === '#booking-modal')
                            <button type="button" onclick="window.openBookingModal()"
                                class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center cursor-pointer"
                                style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                {{ $hero['buttonText'] ?? 'Book a Consultation' }}
                            </button>
                        @else
                            <a href="{{ $btn1Url }}"
                                class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center"
                                style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                {{ $hero['buttonText'] ?? 'Book a Consultation' }}
                            </a>
                        @endif

                        @php $btn2Url = $hero['secondaryButtonUrl'] ?? '#overseas-coverage'; @endphp
                        @if($btn2Url === '#booking-modal')
                            <button type="button" onclick="window.openBookingModal()"
                                class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase hover:text-[#1C1B1A] transition-colors cursor-pointer"
                                style="color: #88857F;">
                                {{ $hero['secondaryButtonText'] ?? 'Explore Overseas Guides' }}
                            </button>
                        @else
                            <a href="{{ $btn2Url }}"
                                class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase hover:text-[#1C1B1A] transition-colors"
                                style="color: #88857F;">
                                {{ $hero['secondaryButtonText'] ?? 'Explore Overseas Guides' }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="fs-hero-split-right">
                    @include('partials.hero_lead_form', ['formId' => 'overseasHeroLeadForm', 'interestLabel' => 'Overseas Dubai Property Advisory'])
                </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- 2. PROCESS STEPS SECTION -->
    @if($showStepsBlock)
        @include('partials.services_steps_section', ['stepsBlock' => $stepsBlock])
    @endif

    <!-- 3. DYNAMIC PUBLISHED OVERSEAS PAGES GRID (Auto-shown when Overseas pages are published in CMS -> Overseas) -->
    @php
        $defaultIcon = '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />';
        $overseasList = [];
        if (isset($overseasPages) && $overseasPages->count() > 0) {
            foreach ($overseasPages as $idx => $op) {
                $oHero = $op->blocks->firstWhere('type', 'ServiceHeroSection')
                    ?? $op->blocks->firstWhere('section_key', 'serv-hero')
                    ?? $op->blocks->first();
                $oHeroContent = $oHero ? ($oHero->content ?? []) : [];
                $cleanOvSlug = preg_replace('#^overseas/#', '', ltrim($op->slug, '/'));
                $rawDesc = trim(strip_tags($oHeroContent['body'] ?? ($op->meta_description ?? '')));
                $overseasList[] = [
                    'number' => sprintf('%02d', $idx + 1),
                    'title' => $op->page_name ?: $op->title,
                    'description' => \Illuminate\Support\Str::limit($rawDesc ?: 'Overseas Dubai property advisory guide.', 140),
                    'link' => '/overseas/' . $cleanOvSlug,
                    'icon' => $defaultIcon,
                ];
            }
        }
    @endphp
    @if(count($overseasList) > 0)
    <section id="overseas-list" class="w-full bg-[#F9F7F2] py-16 sm:py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="mb-12 lg:mb-16">
                <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase mb-3">
                    WHAT WE COVER
                </p>
                <h2 class="font-playfair font-normal text-3xl sm:text-4xl lg:text-[42px] leading-[1.2] text-[#1C1B1A]">
                    Overseas Dubai Property Guides
                </h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="gap: 24px;" id="overseasListGrid">
                @foreach($overseasList as $oIdx => $ov)
                    <div class="overseas-auto-card {{ $oIdx >= 9 ? 'hidden' : '' }} bg-white border border-gray-300 rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group">
                        <div>
                            <div class="font-cinzel font-bold text-base text-[#BFA16A] mb-8">{{ $ov['number'] }}</div>
                            <div class="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $ov['icon'] !!}</svg>
                            </div>
                            <h3 class="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">{{ $ov['title'] }}</h3>
                            <p class="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">{{ $ov['description'] }}</p>
                        </div>
                        <div class="pt-8 mt-auto">
                            <a href="{{ url($ov['link']) }}" class="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn">
                                <span>Open Overseas</span>
                                <span class="transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            @if(count($overseasList) > 9)
                <div class="mt-10 text-center" id="overseasShowMoreWrap">
                    <button type="button" onclick="(function(){ const hidden = document.querySelectorAll('#overseasListGrid .overseas-auto-card.hidden'); hidden.forEach((el, i) => { if (i < 9) el.classList.remove('hidden'); }); if (document.querySelectorAll('#overseasListGrid .overseas-auto-card.hidden').length === 0) { document.getElementById('overseasShowMoreWrap').classList.add('hidden'); } })()"
                        class="px-8 py-3.5 rounded-[6px] text-white font-poppins font-medium text-xs tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 cursor-pointer"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        Show More
                    </button>
                </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 4. WHAT WE COVER -->
    @if(!empty($coverItems))
    <section id="overseas-coverage" class="w-full bg-[#F9F7F2] py-16 sm:py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 lg:mb-16">
                <div>
                    <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase mb-3">
                        {{ $disciplines['subtitle'] ?? 'WHAT WE COVER' }}
                    </p>
                    <h2 class="font-playfair font-normal text-3xl sm:text-4xl lg:text-[42px] leading-[1.2] text-[#1C1B1A]">
                        {{ $disciplines['heading'] ?? 'Every Key Overseas Dubai Property Path' }}
                    </h2>
                    @if(!empty($disciplines['body']))
                        <p class="font-inter font-light text-sm sm:text-base text-[#858585] mt-4 max-w-2xl">
                            {{ $disciplines['body'] }}
                        </p>
                    @endif
                </div>
                @if(count($overseasList) > 0)
                    <a href="#overseas-list" class="font-inter text-xs sm:text-sm font-medium text-[#9E7B3B] hover:text-[#1C1B1A] transition-colors shrink-0">
                        View All Guides &rarr;
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="gap: 24px;">
                @foreach($coverItems as $cIdx => $cItem)
                    <div class="bg-white border border-gray-300 rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group">
                        <div>
                            <div class="font-cinzel font-bold text-base text-[#BFA16A] mb-8">{{ $cItem['badge'] ?? $cItem['number'] ?? sprintf('%02d', $cIdx + 1) }}</div>
                            <div class="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $defaultIcon !!}</svg>
                            </div>
                            <h3 class="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">{{ $cItem['title'] ?? '' }}</h3>
                            <p class="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">{{ $cItem['text'] ?? $cItem['description'] ?? '' }}</p>
                        </div>
                        @if(!empty($cItem['link']))
                            <div class="pt-8 mt-auto">
                                <a href="{{ $cItem['link'] }}" class="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn">
                                    <span>Open Overseas</span>
                                    <span class="transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 5. THE DIFFERENCE SECTION -->
    @if($showDiffBlock)
        @include('partials.services_difference_section', ['diffBlock' => $diffBlock])
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- 6. IN-DEPTH FULL CONTENT SECTION -->
    @include('partials.full_content')

    <!-- 7. TAILORED CONSULTATION BANNER ABOVE FAQS -->
    @php
        $bannerBlock = $blocks['OverseasBannerSection'] ?? $blocks['overseas-banner'] ?? [];
        $bannerBlockModel = $page?->blocks->firstWhere('section_key', 'OverseasBannerSection') ?? $page?->blocks->firstWhere('id', 'overseas-banner');
        $showBannerBlock = !$bannerBlockModel || $bannerBlockModel->is_visible !== false;
        $bannerHeadingText = trim(strip_tags($bannerBlock['heading'] ?? $bannerBlock['title'] ?? 'Need Advice Tailored To Your Country & Goals?'));
        $bannerBodyText = trim(strip_tags($bannerBlock['body'] ?? 'Book a 30-minute consultation with our Dubai advisory team. No obligation.'));
        $bannerBtnText = $bannerBlock['buttonText'] ?? 'Book a Consultation';
        $bannerBtnUrl = $bannerBlock['buttonUrl'] ?? '#booking-modal';
    @endphp
    @if($showBannerBlock)
    <section class="w-full bg-white py-16 sm:py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="bg-[#F9F7F2] border border-gray-300 rounded-[8px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    @php
                        $bannerWords = preg_split('/\s+/', $bannerHeadingText, -1, PREG_SPLIT_NO_EMPTY);
                        $bannerLastWord = count($bannerWords) > 1 ? array_pop($bannerWords) : '';
                        $bannerFirstPart = implode(' ', $bannerWords);
                    @endphp
                    <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-normal leading-[1.2] text-[#1C1B1A]">
                        @if($bannerLastWord !== '')
                            <span>{{ $bannerFirstPart }}</span>
                            <span class="text-[#C5A47E]" style="color: #C5A47E;">{{ $bannerLastWord }}</span>
                        @else
                            {{ $bannerHeadingText }}
                        @endif
                    </h2>
                    <p class="font-inter font-light text-xs sm:text-sm text-[#858585] mt-4 sm:mt-5 max-w-xl leading-relaxed">
                        {{ $bannerBodyText }}
                    </p>
                </div>

                <div class="flex-shrink-0">
                    @if($bannerBtnUrl === '#booking-modal')
                        <button type="button" onclick="window.openBookingModal()"
                            class="px-8 py-3.5 sm:px-9 sm:py-4 rounded-[6px] text-white font-inter font-medium text-sm sm:text-[14.5px] transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 shadow-md hover:shadow-lg cursor-pointer whitespace-nowrap"
                            style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                            {{ $bannerBtnText }}
                        </button>
                    @else
                        <a href="{{ $bannerBtnUrl }}"
                            class="inline-block px-8 py-3.5 sm:px-9 sm:py-4 rounded-[6px] text-white font-inter font-medium text-sm sm:text-[14.5px] transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 shadow-md hover:shadow-lg whitespace-nowrap"
                            style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                            {{ $bannerBtnText }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- 8. FREQUENTLY ASKED QUESTIONS -->
    @include('partials.page_faqs')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection

