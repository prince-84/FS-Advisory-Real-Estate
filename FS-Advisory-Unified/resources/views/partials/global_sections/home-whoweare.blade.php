<!-- GLOBAL SECTION: WHO WE ARE (EXACT 1:1 MATCH TO HOME PAGE) -->
@php
    $defaultWhoItems = [
        ['title' => 'Goal-Focused', 'text' => 'Solutions aligned with your vision', 'icon' => 'g.png'],
        ['title' => 'Market Insight', 'text' => 'Data-driven analysis for decisions', 'icon' => 'mar.png'],
        ['title' => 'Independent advice', 'text' => 'Unbiased guidance protecting interests', 'icon' => 'ind.png'],
    ];
    $whoItems = !empty($globalSection?->content['items']) && is_array($globalSection->content['items'])
        ? $globalSection->content['items']
        : $defaultWhoItems;
    $fallbackIcons = ['g.png', 'mar.png', 'ind.png'];

    $whoTitle = trim(strip_tags($globalSection?->content['title'] ?? "We don't sell properties. We build strategies."));
    $whoLines = preg_split('/(?<=[.!?])\s+|\r\n|\n/', $whoTitle);
    $whoLines = array_values(array_filter(array_map('trim', $whoLines), 'strlen'));
@endphp

<section class="w-full bg-white py-16 lg:py-24 overflow-hidden border-b border-[#E8E3DA]">
    <div class="w-full flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-8">
        <div
            class="w-full lg:w-[55%] xl:w-[52%] pl-8 sm:pl-12 lg:pl-16 xl:pl-20 2xl:pl-[max(5rem,calc((100vw-1440px)/2+5rem))] pr-6 lg:pr-8 space-y-6 sm:space-y-8">
            <span
                class="font-inter text-base sm:text-lg lg:text-[18px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                {{ $globalSection?->content['subtitle'] ?? 'WHO WE ARE' }}
            </span>

            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.2]">
                @if(count($whoLines) >= 2)
                    <span class="block text-[#1C1B1A]">{{ $whoLines[0] }}</span>
                    <span class="block text-[#C5A47E] mt-1">{{ implode(' ', array_slice($whoLines, 1)) }}</span>
                @else
                    <span class="block text-[#1C1B1A]">{{ $whoTitle }}</span>
                @endif
            </h2>

            <p
                class="font-poppins text-sm sm:text-base lg:text-[16px] font-light text-[#666461] leading-relaxed max-w-2xl">
                {{ $globalSection?->content['body'] ?? 'Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.' }}
            </p>

            @php
                $itemsCount = count($whoItems);
                $gridCols = $itemsCount === 1 ? 'grid-cols-1' : ($itemsCount === 2 ? 'grid-cols-1 sm:grid-cols-2' : ($itemsCount === 4 ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'));
            @endphp
            <div class="grid {{ $gridCols }} gap-4 sm:gap-4 lg:gap-5 xl:gap-6 pt-2 pb-2">
                @foreach($whoItems as $wIdx => $wItem)
                    @php
                        $wTitle = $wItem['title'] ?? $wItem['label'] ?? '';
                        $wText = $wItem['text'] ?? $wItem['value'] ?? '';
                        $wIcon = ltrim($wItem['icon'] ?? ($fallbackIcons[$wIdx % 3] ?? 'g.png'), '/');
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset($wIcon) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($wIcon)) }}" class="w-5 h-5 object-contain shrink-0" width="64" height="64" loading="lazy">
                            <h3 class="font-poppins font-semibold text-xs sm:text-sm lg:text-[15px] xl:text-[16px] text-[#1C1B1A] leading-tight">
                                {{ $wTitle }}
                            </h3>
                        </div>
                        <p class="font-poppins text-xs text-[#88857F] leading-relaxed">{{ $wText }}</p>
                    </div>
                @endforeach
            </div>

            <div class="pt-2">
                <button type="button" onclick="window.openBookingModal()"
                    class="inline-block px-7 py-3.5 rounded-lg bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                    {{ $globalSection?->content['buttonText'] ?? 'BOOK STRATEGY CALL' }}
                </button>
            </div>
        </div>

        @php
            $whoImg = !empty($globalSection?->content['image']) ? $globalSection->content['image'] : 'whoweare.png';
            $whoImgUrl = str_starts_with($whoImg, 'http') ? $whoImg : asset(ltrim($whoImg, '/'));
        @endphp
        <div
            class="w-full lg:w-[45%] xl:w-[48%] h-[380px] sm:h-[460px] lg:h-[520px] rounded-l-2xl overflow-hidden shadow-lg border-y border-l border-[#E8E3DA]">
            <img src="{{ $whoImgUrl }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($whoImgUrl) }}"
                class="w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
        </div>
    </div>
</section>
