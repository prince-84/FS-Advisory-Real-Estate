@php
    $brContent = $buyRentBlock ?? [];
    $defaultBuyRentItems = [
        ['title' => 'BUY', 'link' => '/opportunities?type=buy', 'image' => 'the vally.webp'],
        ['title' => 'RENT', 'link' => '/opportunities?type=rent', 'image' => 'grndpolo.webp'],
    ];
    $buyRentItems = !empty($brContent['items']) && is_array($brContent['items']) ? $brContent['items'] : $defaultBuyRentItems;
    $buyRentSubtitle = trim(strip_tags($brContent['subtitle'] ?? ''));
    $buyRentHeading = trim(strip_tags($brContent['title'] ?? $brContent['heading'] ?? ''));
    $buyRentBody = $brContent['body'] ?? 'With a comprehensive portfolio of properties and countless offers, we cover all your real estate needs.';
@endphp
@if(count($buyRentItems) > 0)
    <section id="buy-rent-showcase" class="w-full bg-white py-16 lg:py-24 overflow-hidden">
        <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center">
                <!-- Left Bordered Interactive Frame -->
                <div class="lg:col-span-6 border border-[#E8E3DA] bg-[#FAF8F5] rounded-[6px] p-8 sm:p-12 lg:p-14 lg:pr-24 relative z-10 space-y-6">
                    @if(!empty($buyRentSubtitle) || !empty($buyRentHeading))
                        <div class="space-y-1">
                            @if(!empty($buyRentSubtitle))
                                <span class="font-inter text-[11px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                                    {{ $buyRentSubtitle }}
                                </span>
                            @endif
                            @if(!empty($buyRentHeading))
                                <h2 class="font-playfair text-2xl sm:text-3xl font-medium text-[#1C1B1A]">
                                    {{ $buyRentHeading }}
                                </h2>
                            @endif
                        </div>
                    @endif

                    <!-- Interactive BUY / RENT Links -->
                    <div class="space-y-3" data-buy-rent-list>
                        @foreach($buyRentItems as $brIdx => $brItem)
                            @php
                                $brTitle = $brItem['title'] ?? $brItem['label'] ?? ($brIdx === 0 ? 'BUY' : 'RENT');
                                $brLink = !empty($brItem['link']) ? url($brItem['link']) : route('opportunities');
                                $isFirstBr = ($brIdx === 0);
                            @endphp
                            <a href="{{ $brLink }}"
                                data-buy-rent-trigger="{{ $brIdx }}"
                                class="group flex items-center justify-between gap-6 py-1.5 cursor-pointer transition-all duration-300 {{ $isFirstBr ? 'is-active' : '' }}">
                                <span class="buy-rent-label font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal tracking-[0.08em] uppercase transition-colors duration-300 {{ $isFirstBr ? 'text-[#1C1B1A]' : 'text-[#9E978C]' }}">
                                    {{ $brTitle }}
                                </span>
                                <span class="buy-rent-arrow flex items-center transition-all duration-300 {{ $isFirstBr ? 'w-20 sm:w-28 text-[#C5A47E]' : 'w-8 sm:w-10 text-[#C5C0B8]' }}">
                                    <span class="h-[1px] flex-1 bg-current transition-all duration-300"></span>
                                    <svg class="w-4 h-4 -ml-1.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    @if(!empty(trim(strip_tags($buyRentBody))))
                        <div class="font-poppins text-xs sm:text-sm font-light text-[#666461] leading-relaxed max-w-md pt-2 [&_p]:mb-0">
                            {!! str_contains($buyRentBody, '<') ? $buyRentBody : '<p>' . e($buyRentBody) . '</p>' !!}
                        </div>
                    @endif
                </div>

                <!-- Right Overlapping Showcase Images -->
                <div class="lg:col-span-6 lg:-ml-16 mt-6 lg:mt-0 relative z-20 h-[300px] sm:h-[380px] lg:h-[430px] rounded-[6px] overflow-hidden shadow-lg border border-[#E8E3DA] bg-[#F0EDE8]">
                    @foreach($buyRentItems as $brIdx => $brItem)
                        @php
                            $brImg = ltrim($brItem['image'] ?? ($brIdx === 0 ? 'the vally.webp' : 'grndpolo.webp'), '/');
                            $brImgUrl = str_starts_with($brImg, 'http') ? $brImg : asset($brImg);
                        @endphp
                        <img src="{{ $brImgUrl }}"
                            alt="{{ \App\Providers\AppServiceProvider::imgAlt($brImgUrl) }}"
                            data-buy-rent-image="{{ $brIdx }}"
                            class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-500 {{ $brIdx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}" width="800" height="600" loading="lazy">
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const section = document.getElementById('buy-rent-showcase');
            if (!section) return;
            const triggers = section.querySelectorAll('[data-buy-rent-trigger]');
            const images = section.querySelectorAll('[data-buy-rent-image]');

            function activateOption(targetIdx) {
                triggers.forEach((el) => {
                    const isMatch = el.getAttribute('data-buy-rent-trigger') === String(targetIdx);
                    const label = el.querySelector('.buy-rent-label');
                    const arrow = el.querySelector('.buy-rent-arrow');
                    if (label) {
                        label.classList.toggle('text-[#1C1B1A]', isMatch);
                        label.classList.toggle('text-[#9E978C]', !isMatch);
                    }
                    if (arrow) {
                        arrow.classList.toggle('w-20', isMatch);
                        arrow.classList.toggle('sm:w-28', isMatch);
                        arrow.classList.toggle('text-[#C5A47E]', isMatch);
                        arrow.classList.toggle('w-8', !isMatch);
                        arrow.classList.toggle('sm:w-10', !isMatch);
                        arrow.classList.toggle('text-[#C5C0B8]', !isMatch);
                    }
                });
                images.forEach((img) => {
                    const isMatch = img.getAttribute('data-buy-rent-image') === String(targetIdx);
                    img.classList.toggle('opacity-100', isMatch);
                    img.classList.toggle('opacity-0', !isMatch);
                });
            }

            triggers.forEach((el) => {
                const idx = el.getAttribute('data-buy-rent-trigger');
                el.addEventListener('mouseenter', () => activateOption(idx));
                el.addEventListener('focus', () => activateOption(idx));
            });
        })();
    </script>
@endif
