@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['ServicesHeroSection'] ?? $blocks['tools-hero'] ?? [];
        $disciplines = $blocks['ServicesDisciplinesSection'] ?? $blocks['tools-disciplines'] ?? [];
        $stepsBlock = $blocks['ServicesStepsSection'] ?? $blocks['tools-steps'] ?? [];
        $stepsBlockModel = $page?->blocks->firstWhere('section_key', 'ServicesStepsSection') ?? $page?->blocks->firstWhere('id', 'tools-steps');
        $showStepsBlock = !$stepsBlockModel || $stepsBlockModel->is_visible !== false;
        $trustSec = $disciplines['trust'] ?? [];
        $pillarItems = $disciplines['pillars'] ?? [];
        $coverItems = $disciplines['items'] ?? [];
    @endphp

    <!-- 1. TOOLS HERO -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2"></div>
            @php
                $toolsHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'servicehero.png';
                $cleanToolsHeroImg = ltrim($toolsHeroImg, '/');
                $heroAlt = $hero['imageAlt'] ?? \App\Providers\AppServiceProvider::imgAlt(str_starts_with($toolsHeroImg, 'http') ? $toolsHeroImg : asset($cleanToolsHeroImg));
            @endphp
            <img src="{{ str_starts_with($toolsHeroImg, 'http') ? $toolsHeroImg : asset($cleanToolsHeroImg) }}"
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
                            {{ trim(strip_tags($hero['title'] ?? ($hero['heading'] ?? 'Dubai Property Calculators and Checkers'))) }}
                        </h1>
                    </div>

                    <div class="w-full max-w-[480px] h-[1px] my-5" style="background-color: #E2DBD0;"></div>

                    @php
                        $toolsHeroBody = $hero['body'] ?? 'Free calculators and checkers for Dubai property decisions. Rent increase, buying cost, Golden Visa, net rent and escrow checks, with the real numbers before you pay.';
                    @endphp
                    @if(!empty(trim(strip_tags($toolsHeroBody))))
                        <div class="font-poppins text-xs sm:text-[13px] lg:text-[14px] font-light leading-[1.7] max-w-[560px] tracking-[0.01em] [&_p]:leading-[1.7] [&_p]:mb-2 [&_p:last-child]:mb-0" style="color: #6F6B64;">
                            {!! str_contains($toolsHeroBody, '<') ? $toolsHeroBody : '<p>' . e($toolsHeroBody) . '</p>' !!}
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-6 pt-2 lg:pt-4">
                        @php
                            $btn1Url = $hero['buttonUrl'] ?? '#tools-list';
                        @endphp
                        @if($btn1Url === '#booking-modal')
                            <button type="button" onclick="window.openBookingModal()"
                                class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center cursor-pointer"
                                style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                {{ $hero['buttonText'] ?? 'Use a Checker' }}
                            </button>
                        @else
                            <a href="{{ $btn1Url }}"
                                class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center"
                                style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                {{ $hero['buttonText'] ?? 'Use a Checker' }}
                            </a>
                        @endif

                        @php
                            $btn2Url = $hero['secondaryButtonUrl'] ?? '#booking-modal';
                        @endphp
                        @if($btn2Url === '#booking-modal')
                            <button type="button" onclick="window.openBookingModal()"
                                class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase hover:text-[#1C1B1A] transition-colors cursor-pointer"
                                style="color: #88857F;">
                                {{ $hero['secondaryButtonText'] ?? 'Book a Consultation' }}
                            </button>
                        @else
                            <a href="{{ $btn2Url }}"
                                class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase hover:text-[#1C1B1A] transition-colors"
                                style="color: #88857F;">
                                {{ $hero['secondaryButtonText'] ?? 'Book a Consultation' }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="fs-hero-split-right">
                    @include('partials.hero_lead_form', ['formId' => 'toolsHeroLeadForm', 'interestLabel' => 'Real Estate Tools & Advisory'])
                </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- 2. DYNAMIC PUBLISHED TOOLS GRID (Rendered automatically once Tool pages are published in CMS -> Tools) -->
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
    <section id="tools-list" class="w-full bg-[#F9F7F2] py-16 sm:py-20 lg:py-24 border-t border-[#E8E3DA]">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="mb-12 lg:mb-16">
                <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase mb-3">
                    INTERACTIVE ADVISORY SUITE
                </p>
                <h2 class="font-playfair font-normal text-3xl sm:text-4xl lg:text-[42px] leading-[1.2] text-[#1C1B1A]">
                    Dubai Property Calculators &amp; Checkers
                </h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="gap: 24px;">
                @foreach($toolsList as $tool)
                    <div class="bg-white border border-gray-300 rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group">
                        <div>
                            <div class="font-cinzel font-bold text-base text-[#BFA16A] mb-8">{{ $tool['number'] }}</div>
                            <div class="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!! $tool['icon'] !!}</svg>
                            </div>
                            <h3 class="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">{{ $tool['title'] }}</h3>
                            <p class="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">{{ $tool['description'] }}</p>
                        </div>
                        <div class="pt-8 mt-auto">
                            <a href="{{ url($tool['link']) }}" class="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn">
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

    <!-- 3. OUR PROCESS (4 STEPS WITH PARAGRAPHS) -->
    @if($showStepsBlock && !empty($stepsBlock['items']))
    <section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-y border-[#E8E3DA]">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
            <div class="max-w-2xl space-y-2">
                <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase">
                    {{ $stepsBlock['eyebrow'] ?? 'OUR PROCESS' }}
                </p>
                <h2 class="font-playfair font-normal text-3xl sm:text-4xl text-[#1C1B1A]">
                    {{ $stepsBlock['heading'] ?? 'How Our Checkers Work' }}
                </h2>
                @if(!empty($stepsBlock['subtitle']))
                    <p class="font-inter font-light text-sm text-[#666461] leading-relaxed">{{ $stepsBlock['subtitle'] }}</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($stepsBlock['items'] as $idx => $step)
                    <div class="p-6 sm:p-7 rounded-[6px] border {{ $idx === 1 ? 'bg-[#FAF5EC] border-[#D4BA8C]' : 'bg-[#FAF8F5] border-[#E8E3DA]' }} space-y-3">
                        <span class="font-cinzel font-bold text-lg text-[#BFA16A] block">{{ $step['step'] ?? sprintf('%02d', $idx + 1) }}</span>
                        <h3 class="font-playfair text-xl font-medium text-[#1C1B1A]">{{ $step['title'] ?? '' }}</h3>
                        <p class="font-inter text-xs font-semibold text-[#4A4843]">{{ $step['text'] ?? '' }}</p>
                        @if(!empty($step['paragraph']))
                            <p class="font-inter font-light text-xs text-[#6F6B64] leading-relaxed">{{ $step['paragraph'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 4. WHAT WE COVER (4 CARDS WITH LINKS) -->
    @if(!empty($coverItems))
    <section id="tools-coverage" class="w-full bg-[#F9F7F2] py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
            <div class="max-w-2xl space-y-2">
                <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase">
                    {{ $disciplines['subtitle'] ?? 'WHAT WE COVER' }}
                </p>
                <h2 class="font-playfair font-normal text-3xl sm:text-4xl text-[#1C1B1A]">
                    {{ $disciplines['heading'] ?? 'Every Key Dubai Property Check' }}
                </h2>
                @if(!empty($disciplines['body']))
                    <p class="font-inter font-light text-sm text-[#666461] leading-relaxed">{{ $disciplines['body'] }}</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($coverItems as $cIdx => $cItem)
                    <div class="bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-7 flex flex-col justify-between hover:border-[#D4BA8C] transition">
                        <div class="space-y-3">
                            <span class="font-cinzel font-bold text-sm text-[#BFA16A]">{{ $cItem['badge'] ?? sprintf('%02d', $cIdx + 1) }}</span>
                            <h3 class="font-playfair text-xl font-medium text-[#1C1B1A]">{{ $cItem['title'] ?? '' }}</h3>
                            <p class="font-inter font-light text-xs sm:text-sm text-[#6F6B64] leading-relaxed">{{ $cItem['text'] ?? '' }}</p>
                        </div>
                        @if(!empty($cItem['link']))
                            <div class="pt-5">
                                <a href="{{ $cItem['link'] }}" class="font-inter text-xs font-semibold text-[#9E7B3B] hover:underline inline-flex items-center gap-1.5">
                                    <span>Open Checker</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 5. WHY PROPERTY OWNERS TRUST US -->
    @if(!empty($trustSec['heading']))
    <section class="w-full bg-white py-16 sm:py-20 border-b border-[#E8E3DA]">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">
                    {{ $trustSec['eyebrow'] ?? 'WHY PROPERTY OWNERS TRUST US' }}
                </p>
                <h2 class="font-playfair font-normal text-3xl sm:text-4xl text-[#1C1B1A]">
                    {{ $trustSec['heading'] }}
                </h2>
                <p class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed">
                    {{ $trustSec['body'] ?? '' }}
                </p>

                @if(!empty($trustSec['stats']))
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-3">
                        @foreach($trustSec['stats'] as $st)
                            <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                                <p class="font-playfair text-lg font-semibold text-[#1C1B1A]">{{ $st['figure'] ?? '' }}</p>
                                <p class="font-inter text-xs text-[#6F6B64] mt-0.5">{{ $st['label'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5">
                @php
                    $tImg = $trustSec['image'] ?? '/servicehero.png';
                    $tImgSrc = str_starts_with($tImg, 'http') ? $tImg : asset(ltrim($tImg, '/'));
                @endphp
                <div class="rounded-[6px] overflow-hidden border border-[#E8E3DA] bg-[#FAF8F5]">
                    <img src="{{ $tImgSrc }}" alt="{{ $trustSec['imageAlt'] ?? 'Dubai property document and number check before buying' }}" class="w-full h-72 sm:h-80 object-cover">
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 6. TRUST PILLARS -->
    @if(!empty($pillarItems))
    <section class="w-full bg-[#1C1B1A] text-white py-12 sm:py-14">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($pillarItems as $pil)
                <div class="p-6 rounded-[6px] bg-[#242322] border border-[#3A3938] space-y-2">
                    <h3 class="font-playfair text-lg text-[#C5A47E]">{{ $pil['title'] ?? '' }}</h3>
                    <p class="font-inter font-light text-xs sm:text-sm text-[#D1D1D1] leading-relaxed">{{ $pil['text'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- LONG CONTENT (Which checker do you need, Expert Insights, How they work, When to talk to FS Advisory) -->
    @include('partials.full_content')

    <!-- GOLD CONSULTATION BANNER -->
    <section class="w-full bg-white py-16 sm:py-20">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
            <div class="bg-[#F9F7F2] border border-gray-300 rounded-[8px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-normal leading-[1.2] text-[#1C1B1A]">
                        {{ $disciplines['bannerHeading'] ?? 'Not Sure About Your Result?' }}
                    </h2>
                    <p class="font-inter font-light text-xs sm:text-sm text-[#858585] mt-4 sm:mt-5 max-w-xl leading-relaxed">
                        {{ $disciplines['bannerBody'] ?? 'Send us your checker result and documents. We will confirm the number before you sign or pay.' }}
                    </p>
                </div>

                <div class="flex-shrink-0">
                    <a href="{{ $disciplines['bannerButtonUrl'] ?? 'https://fsadvisory.ae/contact' }}"
                        class="inline-block px-8 py-3.5 sm:px-9 sm:py-4 rounded-[6px] text-white font-inter font-medium text-sm sm:text-[14.5px] transition-all duration-300 shadow-md hover:shadow-lg whitespace-nowrap"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        {{ $disciplines['bannerButtonText'] ?? 'Book a Consultation' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    @include('partials.page_faqs')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection
