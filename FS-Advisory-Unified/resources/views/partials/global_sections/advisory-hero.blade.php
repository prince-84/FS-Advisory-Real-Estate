@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $heroBlock = $hero ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-advisory')->where('section_key', 'hero')->first()?->content ?? []));
    $heroImgUrl = $heroBlock['images'][0]['url'] ?? $heroBlock['image'] ?? 'advisoryhero.webp';
    $cleanHeroImg = ltrim($heroImgUrl, '/');
    $title = $heroBlock['title'] ?? 'OUR ADVISORY';
    $subtitle = $heroBlock['subtitle'] ?? 'APPROACH';
    $body = $heroBlock['body'] ?? 'We follow a disciplined advisory framework to help you make confident real estate decisions.';
    $btnText = $heroBlock['buttonText'] ?? 'BOOK CONSULTATION';
    $secBtnText = $heroBlock['secondaryButtonText'] ?? 'EXPLORE OPPORTUNITIES';
@endphp

<section id="advisory-hero-global" class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img src="{{ str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg) }}"
            alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg)) }}"
            class="w-full h-full object-cover object-center" width="1600" height="900">
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
            <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.18] tracking-normal uppercase">
                <span class="block font-normal">{{ $title }}</span>
                <span class="block text-[#C5A47E] font-normal mt-1">{{ $subtitle }}</span>
            </h1>

            <p class="font-poppins text-xs sm:text-sm lg:text-[14.5px] text-[#666461] font-light leading-relaxed max-w-xl">
                {{ $body }}
            </p>

            <div class="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
                <button type="button" onclick="window.openBookingModal()"
                    class="px-7 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer">
                    {{ $btnText }}
                </button>

                <a href="{{ route('opportunities') }}"
                    class="px-7 py-3.5 rounded-[6px] bg-white border border-[#E8E3DA] hover:border-[#B89562] text-[#1C1B1A] hover:text-[#B89562] font-poppins font-normal text-xs sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer">
                    {{ $secBtnText }}
                </a>
            </div>
        </div>
    </div>
</section>
