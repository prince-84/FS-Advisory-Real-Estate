@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $heroBlock = $hero ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-services')->where('section_key', 'hero')->first()?->content ?? []));
    $servicesHeroImg = $heroBlock['images'][0]['url'] ?? $heroBlock['image'] ?? 'servicehero.webp';
    $cleanServicesHeroImg = ltrim($servicesHeroImg, '/');
    $titleText = $heroBlock['title'] ?? 'COMPREHENSIVE SERVICES, BEYOND REAL ESTATE';
    $cleanTitle = trim(strip_tags($titleText));
    $body = $heroBlock['body'] ?? 'From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.';
    $btnText = $heroBlock['buttonText'] ?? 'BOOK STRATEGY SESSION';
    $secBtnText = $heroBlock['secondaryButtonText'] ?? 'VIEW OUR SERVICES';
@endphp

<section id="services-hero-global" class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2"></div>
        <img src="{{ str_starts_with($servicesHeroImg, 'http') ? $servicesHeroImg : asset($cleanServicesHeroImg) }}"
            alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($servicesHeroImg, 'http') ? $servicesHeroImg : asset($cleanServicesHeroImg)) }}" class="w-full h-full object-cover object-center" width="1600" height="900">
    </div>

    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-2xl lg:max-w-[720px] xl:max-w-[760px] space-y-6 lg:space-y-7">
            <div>
                <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.18] tracking-tight uppercase">
                    <span class="block text-[#1C1B1A]">COMPREHENSIVE</span>
                    <span class="block my-1">
                        <span class="text-[#1C1B1A]">SERVICES, </span><span class="text-[#C5A47E]">BEYOND</span>
                    </span>
                    <span class="block text-[#1C1B1A]">REAL ESTATE</span>
                </h1>
            </div>

            <div class="w-full max-w-[480px] h-[1px] my-5 bg-[#E2DBD0]"></div>

            <p class="font-poppins text-xs sm:text-[13px] lg:text-[14px] font-light leading-[1.7] max-w-[560px] tracking-[0.01em] text-[#6F6B64]">
                {{ $body }}
            </p>

            <div class="flex flex-wrap items-center gap-6 pt-2 lg:pt-4">
                <button type="button" onclick="window.openBookingModal()"
                    class="px-7 py-3.5 rounded-[4px] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-sm hover:shadow-md transition-all duration-300 text-center cursor-pointer"
                    style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                    {{ $btnText }}
                </button>

                <a href="#services-list"
                    class="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase text-[#88857F] hover:text-[#1C1B1A] transition-colors">
                    {{ $secBtnText }}
                </a>
            </div>
        </div>
    </div>
</section>
