@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $heroBlock = $hero ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-home')->where('section_key', 'hero')->first()?->content ?? []));
    $homeHeroImg = $heroBlock['images'][0]['url'] ?? $heroBlock['image'] ?? 'home_hero.webp';
    $cleanHomeHeroImg = ltrim($homeHeroImg, '/');
    $heroSubtitle = $heroBlock['subtitle'] ?? 'ADVISORY FIRST. ALWAYS.';
    $rawHeroTitle = $heroBlock['heading'] ?? $heroBlock['title'] ?? 'BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.';
    $cleanHeroTitle = trim(strip_tags($rawHeroTitle));
    $titleLines = preg_split('/(?<=[.!?])\s+|\r\n|\n/', $cleanHeroTitle);
    $titleLines = array_values(array_filter(array_map('trim', $titleLines), 'strlen'));
    $heroBody = $heroBlock['body'] ?? 'Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.';
    $btnText = $heroBlock['buttonText'] ?? 'BOOK CONSULTATION';
    $secBtnText = $heroBlock['secondaryButtonText'] ?? 'EXPLORE OPPORTUNITIES';
@endphp

<section id="home-hero-global" class="relative w-full min-h-[90vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <!-- Background / Right Image Container -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img src="{{ str_starts_with($homeHeroImg, 'http') ? $homeHeroImg : asset($cleanHomeHeroImg) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($homeHeroImg, 'http') ? $homeHeroImg : asset($cleanHomeHeroImg)) }}"
            class="w-full h-full object-cover object-center" width="1600" height="900">
    </div>

    <!-- Content Container -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
            <div class="space-y-4">
                <span class="inline-block font-inter text-xs sm:text-sm lg:text-base font-normal tracking-[0.2em] leading-tight text-[#171717] uppercase">
                    {{ $heroSubtitle }}
                </span>

                <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.18] tracking-tight">
                    @if(count($titleLines) >= 3)
                        <span class="block font-normal">{{ $titleLines[0] }}</span>
                        <span class="block text-[#B89562] font-normal my-1">{{ $titleLines[1] }}</span>
                        <span class="block font-normal">{{ implode(' ', array_slice($titleLines, 2)) }}</span>
                    @elseif(count($titleLines) === 2)
                        <span class="block font-normal">{{ $titleLines[0] }}</span>
                        <span class="block text-[#B89562] font-normal my-1">{{ $titleLines[1] }}</span>
                    @else
                        <span class="block font-normal">{{ $cleanHeroTitle }}</span>
                    @endif
                </h1>
            </div>

            <div class="w-full max-w-md h-[1px] bg-[#E2DBD0] my-6"></div>

            <p class="font-poppins text-sm sm:text-base lg:text-[16px] font-light text-[#666461] leading-[1.65] max-w-xl tracking-[0.02em]">
                {{ $heroBody }}
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
                <button type="button" onclick="window.openBookingModal()"
                    class="px-8 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-[13px] tracking-wider uppercase shadow-md transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer">
                    {{ $btnText }}
                </button>

                <a href="{{ route('opportunities') }}"
                    class="px-8 py-3.5 rounded-md border border-[#BFA16A] text-[#1C1B1A] hover:bg-[#BFA16A] hover:text-white font-poppins font-medium text-[13px] tracking-wider uppercase transition-all duration-300">
                    {{ $secBtnText }}
                </a>
            </div>
        </div>
    </div>
</section>
