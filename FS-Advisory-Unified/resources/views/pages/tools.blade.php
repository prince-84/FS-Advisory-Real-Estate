@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['ServicesHeroSection'] ?? $blocks['tools-hero'] ?? [];
        $disciplines = $blocks['ServicesDisciplinesSection'] ?? $blocks['tools-disciplines'] ?? [];
    @endphp

    <!-- TOOLS HERO -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2"></div>
            @php
                $toolsHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'servicehero.png';
                $cleanToolsHeroImg = ltrim($toolsHeroImg, '/');
            @endphp
            <img src="{{ str_starts_with($toolsHeroImg, 'http') ? $toolsHeroImg : asset($cleanToolsHeroImg) }}"
                alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($toolsHeroImg, 'http') ? $toolsHeroImg : asset($cleanToolsHeroImg)) }}"
                class="w-full h-full object-cover object-center" width="1600" height="900">
        </div>

        <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
            <div class="fs-hero-split">
                <div class="fs-hero-split-left space-y-6 lg:space-y-7">
                    <div>
                        <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.18] tracking-tight uppercase text-[#1C1B1A]">
                            {{ trim(strip_tags($hero['title'] ?? ($hero['heading'] ?? 'Dubai Real Estate Calculators & Checkers'))) }}
                        </h1>
                    </div>

                    <div class="w-full max-w-[480px] h-[1px] my-5" style="background-color: #E2DBD0;"></div>

                    @php
                        $toolsHeroBody = $hero['body'] ?? 'Independent, instant calculators and compliance checkers built to help Dubai buyers, sellers, and landlords verify numbers before making a commitment.';
                    @endphp
                    @if(!empty(trim(strip_tags($toolsHeroBody))))
                        <div class="font-poppins text-xs sm:text-[13px] lg:text-[14px] font-light leading-[1.7] max-w-[560px] tracking-[0.01em] [&_p]:leading-[1.7] [&_p]:mb-2 [&_p:last-child]:mb-0" style="color: #6F6B64;">
                            {!! str_contains($toolsHeroBody, '<') ? $toolsHeroBody : '<p>' . e($toolsHeroBody) . '</p>' !!}
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-6 pt-2 lg:pt-4">
                        <button type="button" onclick="window.openBookingModal()"
                            class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center cursor-pointer"
                            style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                            {{ $hero['buttonText'] ?? 'BOOK STRATEGY SESSION' }}
                        </button>

                        <a href="#tools-list"
                            class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase hover:text-[#1C1B1A] transition-colors"
                            style="color: #88857F;">
                            {{ $hero['secondaryButtonText'] ?? 'VIEW OUR TOOLS' }}
                        </a>
                    </div>
                </div>

                <div class="fs-hero-split-right">
                    @include('partials.hero_lead_form', ['formId' => 'toolsHeroLeadForm', 'interestLabel' => 'Real Estate Tools & Advisory'])
                </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- TRANSPARENT PROCESS STEPS SECTION -->
    @php
        $stepsBlock = $blocks['ServicesStepsSection'] ?? $blocks['tools-steps'] ?? [];
        $stepsBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesStepsSection') ?? $page?->blocks->firstWhere('id', 'tools-steps');
        $showStepsBlock = !$stepsBlockModel || $stepsBlockModel->is_visible !== false;
    @endphp
    @if($showStepsBlock)
        @include('partials.services_steps_section', ['stepsBlock' => $stepsBlock])
    @endif

    <!-- TOOLS GRID SECTION (Rendered automatically once Tool pages are published) -->
    @php
        $defaultIcon = '<path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2z" />';
        $toolsList = [];

        if (isset($toolPages) && $toolPages->count() > 0) {
            foreach ($toolPages as $idx => $tp) {
                $tHero = $tp->blocks->firstWhere('type', 'ServiceHeroSection')
                    ?? $tp->blocks->firstWhere('section_key', 'serv-hero')
                    ?? $tp->blocks->first();
                $tHeroContent = $tHero ? ($tHero->content ?? []) : [];
                $cleanToolSlug = preg_replace('#^tools/#', '', ltrim($tp->slug, '/'));
                $rawDesc = trim(strip_tags($tHeroContent['body'] ?? ($tp->meta_description ?? '')));
                $toolsList[] = [
                    'number' => sprintf('%02d', $idx + 1),
                    'title' => $tp->page_name ?: $tp->title,
                    'description' => \Illuminate\Support\Str::limit($rawDesc ?: 'Interactive Dubai real estate calculator & advisory checker.', 140),
                    'link' => '/tools/' . $cleanToolSlug,
                    'icon' => $defaultIcon,
                ];
            }
        }
    @endphp
    @if(count($toolsList) > 0)
    <section id="tools-list" class="w-full bg-[#F9F7F2] py-16 sm:py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="mb-12 lg:mb-16">
                <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase mb-3">
                    {{ $disciplines['subtitle'] ?? 'INTERACTIVE ADVISORY SUITE' }}
                </p>
                <h2 class="font-playfair font-normal text-3xl sm:text-4xl lg:text-[42px] leading-[1.2] text-[#1C1B1A]">
                    {{ $disciplines['heading'] ?? 'Our Dubai Property Tools & Checkers' }}
                </h2>
                <p class="font-inter font-light text-sm sm:text-base text-[#858585] mt-4 max-w-2xl">
                    {{ $disciplines['body'] ?? 'Select any tool below to run instant calculations, check RERA rules, and verify costs.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="gap: 24px;">
                @foreach($toolsList as $tool)
                    <div class="bg-white border border-gray-300 rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group">
                        <div>
                            <div class="font-cinzel font-bold text-base text-[#BFA16A] mb-8">
                                {{ $tool['number'] }}
                            </div>

                            <div class="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $tool['icon'] !!}
                                </svg>
                            </div>

                            <h3 class="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">
                                {{ $tool['title'] }}
                            </h3>

                            <p class="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">
                                {{ $tool['description'] }}
                            </p>
                        </div>

                        <div class="pt-8 mt-auto">
                            <a href="{{ str_starts_with($tool['link'], 'http') ? $tool['link'] : url($tool['link']) }}"
                                class="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn">
                                <span>Open Tool</span>
                                <span class="transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- THE DIFFERENCE SECTION -->
    @php
        $diffBlock = $blocks['ServicesDifferenceSection'] ?? $blocks['tools-difference'] ?? [];
        $diffBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesDifferenceSection') ?? $page?->blocks->firstWhere('id', 'tools-difference');
        $showDiffBlock = !$diffBlockModel || $diffBlockModel->is_visible !== false;
    @endphp
    @if($showDiffBlock)
        @include('partials.services_difference_section', ['diffBlock' => $diffBlock])
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- In-Depth Full Content Section (CMS) -->
    @include('partials.full_content')

    <!-- TAILORED ADVICE BANNER -->
    <section class="w-full bg-white py-16 sm:py-20 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="bg-[#F9F7F2] border border-gray-300 rounded-[8px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-normal leading-[1.2] text-[#1C1B1A]">
                        <span class="block">Need Advice Tailored To Your</span>
                        <span class="block text-[#C5A47E]" style="color: #C5A47E;">Numbers?</span>
                    </h2>
                    <p class="font-inter font-light text-xs sm:text-sm text-[#858585] mt-4 sm:mt-5 max-w-xl leading-relaxed">
                        {{ $disciplines['bannerBody'] ?? "Share your calculator figures with our Dubai advisory team and we'll map the exact legal, financial, and transfer steps." }}
                    </p>
                </div>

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

    @include('partials.page_faqs')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection

