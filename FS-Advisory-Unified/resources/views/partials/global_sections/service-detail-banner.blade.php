@php
    $content = $globalSection?->content ?? [];
    $bannerHeading = $content['heading'] ?? $content['title'] ?? 'Ready to make your next property move?';
    $bannerSubtitle = $content['body'] ?? $content['subtitle'] ?? 'Book a one-on-one strategy session with our advisory team.';
    $bannerBtnText = $content['buttonText'] ?? 'Book Strategy Session';
    $rawBannerImg = trim((string) ($content['image'] ?? ''));
    $bannerImgSrc = $rawBannerImg !== '' ? (str_starts_with($rawBannerImg, 'http') ? $rawBannerImg : asset(ltrim($rawBannerImg, '/'))) : '';
@endphp
<section class="relative w-full py-16 sm:py-20 bg-[#9E8250] text-white overflow-hidden">
    @if($bannerImgSrc !== '')
        <img src="{{ $bannerImgSrc }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($bannerImgSrc) }}" class="absolute inset-0 w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-[#9E8250]/90 via-[#A88C59]/80 to-[#9E8250]/75 pointer-events-none"></div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2.5 max-w-xl">
            <h2 class="font-playfair text-3xl sm:text-4xl font-medium text-white leading-tight">{{ $bannerHeading }}</h2>
            <p class="font-inter text-xs sm:text-sm text-white/90 font-light">{{ $bannerSubtitle }}</p>
        </div>
        <button type="button" onclick="window.openBookingModal()"
            class="px-8 py-4 rounded-[6px] bg-white text-[#B89562] hover:bg-[#FAF8F5] font-poppins font-medium text-xs sm:text-sm tracking-wide shadow-md transition-all duration-300 cursor-pointer shrink-0">
            {{ $bannerBtnText }}
        </button>
    </div>
</section>
