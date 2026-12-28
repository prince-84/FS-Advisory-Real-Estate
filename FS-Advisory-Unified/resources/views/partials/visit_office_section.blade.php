@php
    $officeContent = $officeBlock ?? [];
    $officeHeading = trim(strip_tags($officeContent['heading'] ?? $officeContent['title'] ?? 'Visit our office'));
    $rawItems = !empty($officeContent['items']) && is_array($officeContent['items']) ? $officeContent['items'] : [];

    $officeImages = [];
    foreach ($rawItems as $item) {
        $img = trim((string) (is_array($item) ? ($item['image'] ?? $item['url'] ?? '') : $item));
        if ($img !== '') {
            $officeImages[] = str_starts_with($img, 'http') ? $img : asset(ltrim($img, '/'));
        }
    }

    // Fallback placeholders when no images uploaded yet in CMS
    $hasRealImages = count($officeImages) > 0;
    if (!$hasRealImages) {
        $officeImages = ['', '', ''];
    } elseif (count($officeImages) === 1) {
        $officeImages = [$officeImages[0], $officeImages[0], $officeImages[0]];
    } elseif (count($officeImages) === 2) {
        $officeImages = [$officeImages[0], $officeImages[1], $officeImages[0]];
    }

    $uid = 'visit-office-' . uniqid();
@endphp

<section id="visit-office" class="relative w-full bg-white py-16 sm:py-20 lg:py-24 overflow-hidden border-y border-[#E8E3DA]">
    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14">
        <!-- Centered Heading -->
        <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] text-center tracking-wide mb-10 sm:mb-14">
            {{ $officeHeading }}
        </h2>

        <!-- Coverflow Carousel Stage (1 Main Center + Left/Right Peek Images Behind) -->
        <div id="{{ $uid }}" class="relative flex items-center justify-center" data-office-carousel>
            <!-- Left Scroll Button -->
            <button type="button" data-office-prev aria-label="Previous office photo"
                class="absolute left-1 sm:left-4 lg:left-6 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white border border-[#C5A47E] text-[#B89562] hover:bg-[#C5A47E] hover:text-white flex items-center justify-center shadow-md transition-all duration-200 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- 3-Panel Overlapping Stage -->
            <div class="relative w-full max-w-[1220px] h-[250px] sm:h-[360px] lg:h-[460px] flex items-center justify-center">
                <!-- Left Peek Frame -->
                <div data-office-slot="prev"
                    class="absolute left-0 sm:left-3 lg:left-4 w-[42%] sm:w-[38%] lg:w-[36%] h-[78%] z-10 rounded-[6px] overflow-hidden border border-[#E8E3DA] bg-[#F3EFE8] shadow-lg opacity-75 hover:opacity-95 transition-all duration-500 cursor-pointer flex items-center justify-center">
                    <img data-slot-img src="{{ $officeImages[count($officeImages) - 1] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($officeImages[count($officeImages) - 1]) }}"
                        class="w-full h-full object-cover object-center {{ $hasRealImages ? '' : 'hidden' }}" width="800" height="600" loading="lazy">
                    <div data-slot-placeholder class="{{ $hasRealImages ? 'hidden' : 'flex flex-col items-center gap-2 text-[#8C877F]' }}">
                        <span class="font-cinzel text-xs tracking-[0.2em] text-[#B89562]/80 uppercase">Office Gallery</span>
                    </div>
                    <div class="absolute inset-0 bg-white/15 pointer-events-none"></div>
                </div>

                <!-- Center Main Frame -->
                <div data-office-slot="active"
                    class="relative z-20 w-[76%] sm:w-[66%] lg:w-[58%] h-full rounded-[8px] overflow-hidden border border-[#C5A47E]/60 bg-[#FAF8F5] shadow-[0_20px_50px_rgba(28,27,26,0.14)] transition-all duration-500 flex items-center justify-center">
                    <img data-slot-img src="{{ $officeImages[0] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($officeImages[0]) }}"
                        class="w-full h-full object-cover object-center {{ $hasRealImages ? '' : 'hidden' }}" width="800" height="600" loading="lazy">
                    <div data-slot-placeholder class="{{ $hasRealImages ? 'hidden' : 'flex flex-col items-center gap-2 text-[#8C877F]' }}">
                        <svg class="w-10 h-10 text-[#C5A47E]" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="font-inter text-xs tracking-[0.18em] uppercase text-[#B89562]">Upload Office Images in CMS</span>
                    </div>
                </div>

                <!-- Right Peek Frame -->
                <div data-office-slot="next"
                    class="absolute right-0 sm:right-3 lg:right-4 w-[42%] sm:w-[38%] lg:w-[36%] h-[78%] z-10 rounded-[6px] overflow-hidden border border-[#E8E3DA] bg-[#F3EFE8] shadow-lg opacity-75 hover:opacity-95 transition-all duration-500 cursor-pointer flex items-center justify-center">
                    <img data-slot-img src="{{ $officeImages[1 % count($officeImages)] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($officeImages[1 % count($officeImages)]) }}"
                        class="w-full h-full object-cover object-center {{ $hasRealImages ? '' : 'hidden' }}" width="800" height="600" loading="lazy">
                    <div data-slot-placeholder class="{{ $hasRealImages ? 'hidden' : 'flex flex-col items-center gap-2 text-[#8C877F]' }}">
                        <span class="font-cinzel text-xs tracking-[0.2em] text-[#B89562]/80 uppercase">Office Gallery</span>
                    </div>
                    <div class="absolute inset-0 bg-white/15 pointer-events-none"></div>
                </div>
            </div>

            <!-- Right Scroll Button -->
            <button type="button" data-office-next aria-label="Next office photo"
                class="absolute right-1 sm:right-4 lg:right-6 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white border border-[#C5A47E] text-[#B89562] hover:bg-[#C5A47E] hover:text-white flex items-center justify-center shadow-md transition-all duration-200 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Dot Indicators -->
        @if($hasRealImages && count($officeImages) > 1)
            <div class="flex items-center justify-center gap-2 mt-7" data-office-dots>
                @foreach($officeImages as $dIdx => $imgUrl)
                    <button type="button" data-office-dot="{{ $dIdx }}" aria-label="Go to slide {{ $dIdx + 1 }}"
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $dIdx === 0 ? 'w-7 bg-[#C5A47E]' : 'w-2 bg-[#DCD6CC] hover:bg-[#C5A47E]/60' }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<script>
    (function () {
        const root = document.getElementById('{{ $uid }}');
        if (!root) return;
        const images = @json($officeImages);
        const hasReal = @json($hasRealImages);
        if (!hasReal || images.length < 2) return;

        let activeIdx = 0;
        const prevSlot = root.querySelector('[data-office-slot="prev"]');
        const activeSlot = root.querySelector('[data-office-slot="active"]');
        const nextSlot = root.querySelector('[data-office-slot="next"]');
        const prevBtn = root.querySelector('[data-office-prev]');
        const nextBtn = root.querySelector('[data-office-next]');
        const dotsWrap = root.parentElement.querySelector('[data-office-dots]');
        const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('[data-office-dot]')) : [];

        function renderSlides() {
            const total = images.length;
            const prevIdx = (activeIdx - 1 + total) % total;
            const nextIdx = (activeIdx + 1) % total;

            const prevImg = prevSlot?.querySelector('[data-slot-img]');
            const activeImg = activeSlot?.querySelector('[data-slot-img]');
            const nextImg = nextSlot?.querySelector('[data-slot-img]');

            if (prevImg) prevImg.src = images[prevIdx];
            if (activeImg) activeImg.src = images[activeIdx];
            if (nextImg) nextImg.src = images[nextIdx];

            dots.forEach((dot, i) => {
                const isActive = i === activeIdx;
                dot.classList.toggle('w-7', isActive);
                dot.classList.toggle('bg-[#C5A47E]', isActive);
                dot.classList.toggle('w-2', !isActive);
                dot.classList.toggle('bg-[#DCD6CC]', !isActive);
            });
        }

        function goPrev() {
            activeIdx = (activeIdx - 1 + images.length) % images.length;
            renderSlides();
        }

        function goNext() {
            activeIdx = (activeIdx + 1) % images.length;
            renderSlides();
        }

        if (prevBtn) prevBtn.addEventListener('click', goPrev);
        if (nextBtn) nextBtn.addEventListener('click', goNext);
        if (prevSlot) prevSlot.addEventListener('click', goPrev);
        if (nextSlot) nextSlot.addEventListener('click', goNext);
        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                activeIdx = parseInt(dot.getAttribute('data-office-dot'), 10) || 0;
                renderSlides();
            });
        });
    })();
</script>
