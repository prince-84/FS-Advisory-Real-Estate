@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $heroBlock = $hero ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-about')->where('section_key', 'hero')->first()?->content ?? []));
    $aboutHeroImg = $heroBlock['images'][0]['url'] ?? $heroBlock['image'] ?? 'about_hero.webp';
    $cleanAboutHeroImg = ltrim($aboutHeroImg, '/');
    $subtitle = $heroBlock['subtitle'] ?? 'ABOUT FS ADVISORY';
    $rawAboutTitle = $heroBlock['heading'] ?? $heroBlock['title'] ?? $heroBlock['page_name'] ?? 'WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS.';
    $cleanAboutTitle = trim(strip_tags($rawAboutTitle));
    $aboutBody = $heroBlock['body'] ?? 'FS Advisory was founded on a simple belief — that real estate decisions are too important to be based on sales pressure or incomplete information. We are here to guide families and investors to build wealth and a better life through property.';
    $btnText = $heroBlock['buttonText'] ?? '';
@endphp

<section id="about-hero-global" class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img src="{{ str_starts_with($aboutHeroImg, 'http') ? $aboutHeroImg : asset($cleanAboutHeroImg) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($aboutHeroImg, 'http') ? $aboutHeroImg : asset($cleanAboutHeroImg)) }}"
            class="w-full h-full object-cover object-center" width="1600" height="900">
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
            <span class="inline-block font-inter text-xs sm:text-sm lg:text-base font-normal tracking-[0.2em] leading-tight text-[#BFA16A] uppercase">
                {{ $subtitle }}
            </span>

            <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.25] tracking-tight uppercase text-[#1C1B1A]">
                {{ $cleanAboutTitle }}
            </h1>

            <div class="w-full max-w-xl h-[1px] bg-[#9C9993]/40 my-6"></div>

            <p class="font-poppins text-xs sm:text-sm lg:text-[14.5px] font-light text-[#666461] leading-[1.65] max-w-xl tracking-[0.015em]">
                {{ $aboutBody }}
            </p>

            @if(!empty($btnText))
            <div class="pt-4 lg:pt-6">
                <button type="button" onclick="window.openBookingModal()"
                    class="px-8 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-medium text-[13px] tracking-wider uppercase shadow-md transition-all duration-300 cursor-pointer">
                    {{ $btnText }}
                </button>
            </div>
            @endif
        </div>
    </div>
</section>
