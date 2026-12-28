@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['AboutHeroSection'] ?? $blocks['about-hero'] ?? [];
        $stats = $blocks['StatsSection'] ?? $blocks['about-stats'] ?? [];
        $values = $blocks['AboutSection'] ?? $blocks['AboutValuesSection'] ?? $blocks['about-values'] ?? [];
        $markets = $blocks['AboutMarketsSection'] ?? $blocks['about-markets'] ?? [];
    @endphp

    <!-- ABOUT HERO -->
    <section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
        <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
            <div
                class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2">
            </div>
            @php
                $aboutHeroImg = $hero['images'][0]['url'] ?? $hero['image'] ?? 'about_hero.webp';
                $cleanAboutHeroImg = ltrim($aboutHeroImg, '/');
            @endphp
            <img src="{{ str_starts_with($aboutHeroImg, 'http') ? $aboutHeroImg : asset($cleanAboutHeroImg) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(str_starts_with($aboutHeroImg, 'http') ? $aboutHeroImg : asset($cleanAboutHeroImg)) }}"
                class="w-full h-full object-cover object-center" width="1600" height="900">
            <!-- Right Arrow - Icon only, no white circle -->
            <div
                class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </div>
        </div>

        <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
            <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
                <span
                    class="inline-block font-inter text-xs sm:text-sm lg:text-base font-normal tracking-[0.2em] leading-tight text-[#BFA16A] uppercase">
                    {{ $hero['subtitle'] ?? 'ABOUT FS ADVISORY' }}
                </span>

                @php
                    $rawAboutTitle = $hero['heading'] ?? $hero['title'] ?? $hero['page_name'] ?? 'WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS.';
                    $cleanAboutTitle = trim(strip_tags($rawAboutTitle));
                    $aboutLines = preg_split('/\r\n|\r|\n/', $cleanAboutTitle);
                    $aboutLines = array_values(array_filter(array_map('trim', $aboutLines), 'strlen'));

                    if (count($aboutLines) < 2) {
                        if (str_contains($cleanAboutTitle, ',')) {
                            $parts = array_map('trim', explode(',', $cleanAboutTitle));
                            if (count($parts) >= 2) {
                                $line1 = $parts[0] . ',';
                                $rest = trim(implode(', ', array_slice($parts, 1)));
                                if (stripos($rest, 'REAL ESTATE') !== false) {
                                    $pos = stripos($rest, 'REAL ESTATE');
                                    $line2 = trim(substr($rest, 0, $pos));
                                    $line3 = trim(substr($rest, $pos));
                                    $aboutLines = [$line1, $line2, $line3];
                                } else {
                                    $words = explode(' ', $rest);
                                    if (count($words) >= 4) {
                                        $splitIdx = (int) floor(count($words) / 2);
                                        $line2 = implode(' ', array_slice($words, 0, $splitIdx));
                                        $line3 = implode(' ', array_slice($words, $splitIdx));
                                        $aboutLines = [$line1, $line2, $line3];
                                    } else {
                                        $aboutLines = [$line1, $rest];
                                    }
                                }
                            }
                        } elseif (count(explode(' ', $cleanAboutTitle)) >= 6) {
                            $words = explode(' ', $cleanAboutTitle);
                            $chunkSize = (int) ceil(count($words) / 3);
                            $chunks = array_chunk($words, $chunkSize);
                            $aboutLines = array_map(function($c) { return implode(' ', $c); }, $chunks);
                        } else {
                            $aboutLines = [$cleanAboutTitle];
                        }
                    }
                @endphp
                <h1
                    class="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.25] tracking-tight uppercase">
                    @if(count($aboutLines) >= 3)
                        <span class="block text-[#1C1B1A]">{{ $aboutLines[0] }}</span>
                        <span class="block text-[#1C1B1A] my-1">{{ $aboutLines[1] }}</span>
                        <span class="block text-[#C5A47E]">{{ implode(' ', array_slice($aboutLines, 2)) }}</span>
                    @elseif(count($aboutLines) === 2)
                        <span class="block text-[#1C1B1A]">{{ $aboutLines[0] }}</span>
                        <span class="block text-[#C5A47E] my-1">{{ $aboutLines[1] }}</span>
                    @else
                        <span class="block text-[#1C1B1A]">{{ $cleanAboutTitle }}</span>
                    @endif
                </h1>

                <div class="w-full max-w-xl h-[1px] bg-[#9C9993]/40 my-6"></div>

                @php
                    $aboutHeroBody = $hero['body'] ?? 'FS Advisory was founded on a simple belief — that real estate decisions are too important to be based on sales pressure or incomplete information. We are here to guide families and investors to build wealth and a better life through property.';
                @endphp
                @if(!empty(trim(strip_tags($aboutHeroBody))))
                    <div class="font-poppins text-xs sm:text-sm lg:text-[14.5px] font-light text-[#666461] leading-[1.65] max-w-xl tracking-[0.015em] [&_p]:leading-[1.65] [&_p]:mb-2 [&_p:last-child]:mb-0">
                        {!! str_contains($aboutHeroBody, '<') ? $aboutHeroBody : '<p>' . e($aboutHeroBody) . '</p>' !!}
                    </div>
                @endif

                @if(!empty($hero['buttonText']))
                <div class="pt-4 lg:pt-6">
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-8 py-3.5 rounded-[6px] bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-medium text-[13px] tracking-wider uppercase shadow-md transition-all duration-300 cursor-pointer">
                        {{ $hero['buttonText'] }}
                    </button>
                </div>
                @endif
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <!-- ABOUT STATS BAR -->
    @php
        $statsItems = $stats['items'] ?? [
            ['label' => '10+', 'value' => 'Client First'],
            ['label' => '500+', 'value' => 'Families Advised'],
            ['label' => 'AED 1.2B+', 'value' => 'Transaction Value'],
            ['label' => '3', 'value' => 'Markets'],
        ];
    @endphp
    <section class="w-full bg-white py-8 lg:py-12">
        <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E8E3DA]">
                @foreach($statsItems as $index => $item)
                    <div
                        class="flex flex-col items-center justify-center text-center py-6 sm:py-8 md:py-4 px-4 sm:px-6 group cursor-pointer">
                        <span
                            class="font-poppins text-3xl sm:text-4xl lg:text-[34px] font-bold text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors duration-300 mb-1">
                            {{ $item['label'] ?? '' }}
                        </span>
                        <span
                            class="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-[#666461] transition-colors duration-300 whitespace-nowrap">
                            {{ $item['value'] ?? '' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VALUES SECTION (IMAGE 2 DESIGN) -->
    <section class="w-full bg-white py-16 lg:py-24">
        <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-10 sm:space-y-12">
            <!-- Left-Aligned Header -->
            <div class="space-y-3">
                <h2
                    class="font-cinzel text-3xl sm:text-4xl lg:text-[40px] font-normal text-[#1C1B1A] uppercase tracking-wider">
                    {{ $values['heading'] ?? $values['title'] ?? 'OUR VALUES' }}
                </h2>
                <p
                    class="font-poppins text-xs sm:text-sm lg:text-[14px] font-light text-[#666461] max-w-2xl leading-relaxed">
                    {{ $values['body'] ?? 'Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.' }}
                </p>
            </div>

            <!-- 4 White Cards with Icon Box & Gold Titles -->
            @php
                $defaultValueItems = [
                    ['title' => 'CLIENT FIRST', 'label' => 'CLIENT FIRST', 'text' => 'Your goals come before everything else.', 'value' => 'Your goals come before everything else.', 'icon' => 'client.png'],
                    ['title' => 'INTEGRITY', 'label' => 'INTEGRITY', 'text' => 'Independent advice you can trust.', 'value' => 'Independent advice you can trust.', 'icon' => 'integrity.png'],
                    ['title' => 'EXCELLENCE', 'label' => 'EXCELLENCE', 'text' => 'We set high standards in everything we do.', 'value' => 'We set high standards in everything we do.', 'icon' => 'excellence.png'],
                    ['title' => 'LONG-TERM THINKING', 'label' => 'LONG-TERM THINKING', 'text' => 'We build relationships that last.', 'value' => 'We build relationships that last.', 'icon' => 'long term.png'],
                ];
                $valueCards = !empty($values['items']) && is_array($values['items']) ? $values['items'] : $defaultValueItems;
                $fallbackValueIcons = ['client.png', 'integrity.png', 'excellence.png', 'long term.png'];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                @foreach($valueCards as $vIdx => $vItem)
                    @php
                        $vTitle = trim(strip_tags($vItem['title'] ?? $vItem['label'] ?? ''));
                        $vText = trim(strip_tags($vItem['text'] ?? $vItem['description'] ?? $vItem['value'] ?? ''));
                        $vIcon = ltrim($vItem['icon'] ?? ($fallbackValueIcons[$vIdx] ?? 'client.png'), '/');
                    @endphp
                    <div
                        class="bg-white hover:bg-[#F9F7F2] transition-colors duration-300 border border-[#E8E3DA] p-6 sm:p-7 lg:p-8 rounded-[8px] cursor-pointer flex flex-col justify-start h-full group shadow-[0_2px_15px_rgba(0,0,0,0.02)]">
                        <div class="w-14 h-14 rounded-[8px] bg-[#F5F1E8] flex items-center justify-center mb-6 shrink-0">
                            <img src="{{ asset($vIcon) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($vIcon)) }}" class="w-7 h-7 object-contain" width="64" height="64" loading="lazy">
                        </div>
                        <h3
                            class="font-cinzel text-lg sm:text-xl lg:text-[20px] font-normal text-[#BFA16A] mb-2.5 leading-tight uppercase">
                            {{ $vTitle }}
                        </h3>
                        <p class="font-poppins text-xs sm:text-[13.5px] text-[#666461] font-light leading-relaxed">
                            {{ $vText }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- MARKETS SECTION (IMAGE 2 DESIGN) -->
    @php
        $defaultMarketCards = [
            ['title' => 'Dubai, UAE', 'label' => 'Dubai, UAE', 'image' => 'dubai.webp'],
            ['title' => 'Karachi, Pakistan', 'label' => 'Karachi, Pakistan', 'image' => 'karachi.webp'],
            ['title' => 'Miami, USA', 'label' => 'Miami, USA', 'image' => 'miami.webp'],
        ];
        $marketCards = !empty($markets['items']) && is_array($markets['items']) ? $markets['items'] : $defaultMarketCards;
        $marketHeading = trim(strip_tags($markets['heading'] ?? $markets['title'] ?? 'OUR MARKETS'));
    @endphp
    <section class="w-full bg-white py-14 lg:py-20">
        <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-8 lg:space-y-10">
            <!-- Left-Aligned Header -->
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-[40px] font-normal text-[#1C1B1A] uppercase tracking-wider">
                {{ $marketHeading }}
            </h2>

            <!-- 3 Clean Market Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                @foreach($marketCards as $mIdx => $mItem)
                    @php
                        $mTitle = trim(strip_tags($mItem['title'] ?? $mItem['label'] ?? ''));
                        $mRawImage = ltrim($mItem['image'] ?? (['dubai.webp', 'karachi.webp', 'miami.webp'][$mIdx] ?? 'dubai.webp'), '/');
                    @endphp
                    <div class="group cursor-pointer">
                        <div
                            class="w-full h-[240px] sm:h-[270px] lg:h-[300px] rounded-[8px] overflow-hidden mb-4 shadow-sm border border-[#E8E3DA]/60 bg-[#F9F7F2]">
                            <img src="{{ asset($mRawImage) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($mRawImage)) }}"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" width="800" height="600" loading="lazy">
                        </div>
                        <div>
                            <h3 class="font-poppins text-base sm:text-lg font-medium text-[#1C1B1A]">
                                {{ $mTitle }}
                            </h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- In-Depth Full Content Section (CMS) -->
    @include('partials.full_content')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- Frequently Asked Questions (CMS) -->
    @include('partials.page_faqs')

    <!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection