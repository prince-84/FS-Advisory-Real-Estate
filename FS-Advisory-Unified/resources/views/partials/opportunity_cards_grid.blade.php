<!-- Shared Opportunities Cards Grid (Luxury Full-Bleed Overlay Design) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
    @foreach($oppCards as $cIdx => $cItem)
        @php
            $cTitle = $cItem['title'] ?? $cItem['label'] ?? ('Opportunity ' . ($cIdx + 1));
            $cSubtitle = $cItem['subtitle'] ?? $cItem['developer'] ?? '';
            $cBadge = $cItem['badge'] ?? $cItem['category'] ?? '';
            $cScore = $cItem['score'] ?? '';
            $cRawImage = ltrim($cItem['image'] ?? (['the vally.webp', 'grndpolo.webp', 'dubaihill.webp'][$cIdx % 3] ?? 'the vally.webp'), '/');
            $cImgUrl = str_starts_with($cRawImage, 'http') ? $cRawImage : asset($cRawImage);
            $cLink = !empty($cItem['link']) ? url($cItem['link']) : route('opportunities');
        @endphp
        <a href="{{ $cLink }}"
            class="relative block w-full h-[400px] sm:h-[440px] lg:h-[460px] rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-xl transition-all duration-500 group">
            <!-- Full-Bleed Property Image -->
            <img src="{{ $cImgUrl }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($cImgUrl) }}"
                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700" width="800" height="600" loading="lazy">

            <!-- Subtle Top-to-Bottom Gradient for Readability -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#1C1B1A]/75 via-transparent to-black/15 pointer-events-none"></div>

            <!-- Top-Left FS SCORE Badge (if set) -->
            @if(!empty($cScore))
                <div class="absolute top-4 left-4 z-10 bg-[#F9F7F2]/95 backdrop-blur-xs px-3 py-1.5 rounded-[6px] border border-[#E8E3DA] shadow-sm text-center flex flex-col items-center justify-center min-w-[62px]">
                    <span class="font-poppins font-bold text-xs text-[#1C1B1A] leading-none mb-0.5">
                        {{ $cScore }}
                    </span>
                    <span class="font-inter text-[8px] font-semibold text-[#88857F] tracking-wider uppercase leading-none">
                        FS SCORE
                    </span>
                </div>
            @endif

            <!-- Top-Right Category Pill (if set) -->
            @if(!empty($cBadge))
                <span class="absolute top-4 right-4 z-10 bg-[#1C1B1A]/75 backdrop-blur-xs text-[#C5A47E] text-[9px] font-semibold tracking-[0.16em] uppercase px-3 py-1.5 rounded-[4px] border border-[#C5A47E]/40">
                    {{ $cBadge }}
                </span>
            @endif

            <!-- Bottom Frosted Dark-Luxury Overlay Panel (Reference Layout + FS Theme) -->
            <div class="absolute inset-x-0 bottom-0 z-10 bg-[#1C1B1A]/80 backdrop-blur-[4px] border-t border-[#C5A47E]/30 transition-colors duration-300 group-hover:bg-[#1C1B1A]/90">
                <div class="px-6 pt-5 pb-3.5 text-center">
                    <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-white tracking-wide leading-snug group-hover:text-[#F9F7F2] transition-colors">
                        {{ $cTitle }}
                    </h3>
                    @if(!empty($cSubtitle))
                        <p class="font-inter text-[11px] font-normal tracking-[0.15em] text-[#C5A47E] uppercase mt-1">
                            {{ $cSubtitle }}
                        </p>
                    @endif
                </div>
                <div class="w-full h-[1px] bg-white/15 group-hover:bg-[#C5A47E]/45 transition-colors"></div>
                <div class="px-6 py-3.5 text-center">
                    <span class="font-inter text-[11px] font-medium tracking-[0.25em] uppercase text-[#F9F7F2] group-hover:text-[#C5A47E] transition-colors inline-flex items-center gap-2">
                        <span>EXPLORE</span>
                    </span>
                </div>
            </div>
        </a>
    @endforeach
</div>
