@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $heroBlock = $hero ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-insights')->where('section_key', 'hero')->first()?->content ?? []));
    $insightsHeroImg = $heroBlock['images'][0]['url'] ?? $heroBlock['image'] ?? 'insight_hero.webp';
    $cleanInsightsHeroImg = ltrim($insightsHeroImg, '/');
    $subtitle = $heroBlock['subtitle'] ?? 'MARKET INSIGHTS';
@endphp

<section id="insights-hero-global" class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img src="{{ str_starts_with($insightsHeroImg, 'http') ? $insightsHeroImg : asset($cleanInsightsHeroImg) }}"
            alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($insightsHeroImg, 'http') ? $insightsHeroImg : asset($cleanInsightsHeroImg)) }}" class="w-full h-full object-cover object-center" width="1600" height="900">
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
            <span class="inline-block font-inter text-xs sm:text-[13px] font-normal tracking-[0.2em] leading-tight text-[#88857F] uppercase">
                {{ $subtitle }}
            </span>

            <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal leading-[1.18] tracking-normal uppercase">
                <span class="block">
                    <span class="text-[#C5A47E] font-normal">INTELLIGENCE</span>
                    <span class="text-[#1C1B1A] font-normal"> THAT DRIVES</span>
                </span>
                <span class="block text-[#1C1B1A] font-normal mt-1">BETTER DECISIONS.</span>
            </h1>

            <p class="font-poppins text-xs sm:text-sm lg:text-[14.5px] text-[#666461] font-light leading-relaxed max-w-xl">
                Independent analysis, data-driven market reports, and strategic guidance for families and investors navigating Dubai's evolving real estate landscape.
            </p>

            <div class="pt-4 lg:pt-6">
                <button type="button" onclick="document.getElementById('insights-grid')?.scrollIntoView({behavior: 'smooth'}) || window.openBookingModal()"
                    class="px-7 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                    EXPLORE RESEARCH &amp; REPORTS
                </button>
            </div>
        </div>
    </div>
</section>
