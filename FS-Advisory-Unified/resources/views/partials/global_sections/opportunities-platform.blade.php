@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $platformBlock = $platform ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-opportunities')->where('section_key', 'platform')->first()?->content ?? []));
    $subtitle = trim(strip_tags($platformBlock['subtitle'] ?? 'OPPORTUNITIES'));
    $rawHeading = trim(strip_tags($platformBlock['heading'] ?? $platformBlock['title'] ?? 'EXPLORE ALL OPPORTUNITIES'));
    $rawBody = trim(strip_tags($platformBlock['body'] ?? 'ON OUR DEDICATED PLATFORM.'));
    $btnText = $platformBlock['buttonText'] ?? 'visit properties.fsadvisory.ae';
    $btnUrl = $platformBlock['buttonUrl'] ?? 'https://properties.fsadvisory.ae';
    $platformScreenshot = $platformBlock['images'][0]['url'] ?? $platformBlock['image'] ?? 'laptop_Ss.webp';
    $cleanPlatformSs = ltrim($platformScreenshot, '/');
@endphp

<section id="opportunities-platform-global" class="w-full bg-white py-16 sm:py-20 lg:py-24 overflow-hidden border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">
        <div class="relative w-full bg-[#FAF8F5] rounded-[8px] border border-[#E8E3DA] overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.03)] flex flex-col lg:flex-row items-center justify-between min-h-[400px] lg:h-[440px]">
            <div class="absolute right-0 top-0 bottom-0 w-full lg:w-[35%] xl:w-[33%] bg-[#C5A47E] hidden lg:block rounded-r-[8px] z-0 pointer-events-none"></div>

            <div class="relative z-10 w-full lg:w-[58%] p-8 sm:p-12 lg:p-14 xl:p-16 space-y-5 lg:space-y-6">
                @if(!empty($subtitle))
                <span class="inline-block font-inter text-xs sm:text-[13px] tracking-[0.2em] text-[#88857F] uppercase font-normal">
                    {{ $subtitle }}
                </span>
                @endif
                
                <h2 class="font-cinzel text-2xl sm:text-3xl lg:text-[38px] xl:text-[42px] font-normal leading-[1.18] tracking-normal uppercase">
                    <span class="block text-[#1C1B1A]">{!! nl2br(e($rawHeading)) !!}</span>
                    @if(!empty($rawBody))
                        <span class="block text-[#C5A47E] mt-1">{!! nl2br(e($rawBody)) !!}</span>
                    @endif
                </h2>

                @if(!empty($btnText))
                <div class="pt-2">
                    <a href="{{ $btnUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-block px-7 py-3.5 rounded-[6px] bg-[#BFA16A] hover:bg-[#A58852] text-white font-poppins font-normal text-xs sm:text-sm leading-[100%] tracking-normal shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                        {{ $btnText }}
                    </a>
                </div>
                @endif
            </div>

            <div class="relative z-10 w-full lg:w-[46%] flex justify-center lg:justify-end px-6 sm:px-10 lg:px-0 lg:pr-8 xl:pr-12 pb-8 lg:pb-0">
                <div class="relative w-full max-w-[500px] xl:max-w-[540px] aspect-[1.66/1]">
                    <div class="absolute top-[11.8%] left-[12.2%] right-[12.2%] bottom-[13.6%] overflow-hidden bg-white">
                        <img src="{{ str_starts_with($platformScreenshot, 'http') ? $platformScreenshot : asset($cleanPlatformSs) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($platformScreenshot, 'http') ? $platformScreenshot : asset($cleanPlatformSs)) }}" class="w-full h-full object-cover object-top" width="800" height="600" loading="lazy">
                    </div>
                    <img src="{{ asset('laptopimg.png') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('laptopimg.png')) }}" class="relative z-10 w-full h-full object-contain pointer-events-none drop-shadow-2xl" width="800" height="600" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
