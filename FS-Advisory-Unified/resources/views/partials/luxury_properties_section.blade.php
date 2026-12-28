@php
    $luxContent = $luxuryBlock ?? [];
    $luxSubtitle = trim(strip_tags($luxContent['subtitle'] ?? ''));
    $luxHeading = trim(strip_tags($luxContent['heading'] ?? $luxContent['title'] ?? 'Luxury properties'));
    $luxShowAllText = trim(strip_tags($luxContent['buttonText'] ?? 'Show All'));
    $luxShowAllUrl = !empty($luxContent['buttonUrl']) ? url($luxContent['buttonUrl']) : route('opportunities');

    $defaultFilters = ['Penthouses', 'Apartments', 'Townhouses', 'Villas'];
    $luxFilters = !empty($luxContent['filters']) && is_array($luxContent['filters'])
        ? array_values(array_filter(array_map('trim', $luxContent['filters'])))
        : $defaultFilters;

    $defaultLuxItems = [
        [
            'title' => 'Artesia D',
            'location' => 'Artesia',
            'badge' => 'Apartments',
            'subtitle' => 'Apartment',
            'beds' => '2',
            'baths' => '3',
            'area' => '1368 sq.ft',
            'price' => 'AED 1,510,000',
            'image' => 'the vally.webp',
            'link' => '/opportunities',
        ],
        [
            'title' => 'Apartment Building 3',
            'location' => 'Bluewaters Residences',
            'badge' => 'Apartments',
            'subtitle' => 'Apartment',
            'beds' => '1',
            'baths' => '2',
            'area' => '1133 sq.ft',
            'price' => 'AED 6,500,000',
            'image' => 'grndpolo.webp',
            'link' => '/opportunities',
        ],
        [
            'title' => 'Regalia by Deyaar',
            'location' => 'Business Bay',
            'badge' => 'Apartments',
            'subtitle' => 'Apartment',
            'beds' => '1',
            'baths' => '2',
            'area' => '818 sq.ft',
            'price' => 'AED 1,400,000',
            'image' => 'dubaihill.webp',
            'link' => '/opportunities',
        ],
        [
            'title' => 'Palm Couture Penthouse',
            'location' => 'Palm Jumeirah',
            'badge' => 'Penthouses',
            'subtitle' => 'Penthouse',
            'beds' => '4',
            'baths' => '5',
            'area' => '5420 sq.ft',
            'price' => 'AED 24,500,000',
            'image' => 'luxury.webp',
            'link' => '/opportunities',
        ],
        [
            'title' => 'Elva Townhouse',
            'location' => 'The Valley',
            'badge' => 'Townhouses',
            'subtitle' => 'Townhouse',
            'beds' => '3',
            'baths' => '4',
            'area' => '2450 sq.ft',
            'price' => 'AED 2,890,000',
            'image' => 'fam_livin.webp',
            'link' => '/opportunities',
        ],
        [
            'title' => 'Dubai Hills Grove Villa',
            'location' => 'Dubai Hills Estate',
            'badge' => 'Villas',
            'subtitle' => 'Villa',
            'beds' => '6',
            'baths' => '7',
            'area' => '9800 sq.ft',
            'price' => 'AED 38,000,000',
            'image' => 'investment.webp',
            'link' => '/opportunities',
        ],
    ];

    $rawLuxItems = !empty($luxContent['items']) && is_array($luxContent['items']) ? $luxContent['items'] : $defaultLuxItems;
    $luxCards = [];
    foreach ($rawLuxItems as $idx => $it) {
        $def = $defaultLuxItems[$idx % count($defaultLuxItems)];
        $img = ltrim((string) ($it['image'] ?? $def['image']), '/');
        $link = trim((string) ($it['link'] ?? $def['link']));
        $luxCards[] = [
            'title' => $it['title'] ?? $it['label'] ?? $def['title'],
            'location' => $it['location'] ?? $def['location'],
            'filter' => $it['badge'] ?? $it['category'] ?? ($luxFilters[0] ?? 'Apartments'),
            'type' => $it['subtitle'] ?? $def['subtitle'],
            'beds' => $it['beds'] ?? $def['beds'],
            'baths' => $it['baths'] ?? $def['baths'],
            'area' => $it['area'] ?? $def['area'],
            'price' => $it['price'] ?? $def['price'],
            'image_url' => str_starts_with($img, 'http') ? $img : asset($img),
            'link' => str_starts_with($link, 'http') ? $link : url($link ?: '/opportunities'),
        ];
    }

    // Default active filter: first filter that has at least 1 card, else first filter
    $initialFilter = $luxFilters[0] ?? '';
    foreach ($luxFilters as $f) {
        foreach ($luxCards as $c) {
            if (strcasecmp(trim($c['filter']), trim($f)) === 0) {
                $initialFilter = $f;
                break 2;
            }
        }
    }
@endphp

<section id="luxury-properties" class="w-full bg-[#FAF8F5] py-16 lg:py-24 border-t border-[#E8E3DA] overflow-hidden">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <!-- Centered Header -->
        <div class="text-center max-w-2xl mx-auto mb-6 space-y-2">
            @if(!empty($luxSubtitle))
                <span class="font-inter text-xs sm:text-sm font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                    {{ $luxSubtitle }}
                </span>
            @endif
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium text-[#1C1B1A] leading-tight">
                {{ $luxHeading }}
            </h2>
        </div>

        <!-- Centered Filter Tabs -->
        @if(count($luxFilters) > 0)
            <div class="flex flex-wrap items-center justify-center gap-5 sm:gap-8 mb-10 lg:mb-12" data-lux-filters>
                @foreach($luxFilters as $fIdx => $filterName)
                    @php $isActiveFilter = (strcasecmp(trim($filterName), trim($initialFilter)) === 0); @endphp
                    <button type="button"
                        data-lux-filter="{{ strtolower(trim($filterName)) }}"
                        class="lux-filter-btn pb-1.5 font-inter text-xs sm:text-sm tracking-wide transition-all duration-200 cursor-pointer border-b-2 {{ $isActiveFilter ? 'border-[#C5A47E] text-[#1C1B1A] font-medium' : 'border-transparent text-[#8C877F] hover:text-[#1C1B1A]' }}">
                        {{ $filterName }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Property Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7" data-lux-grid>
            @foreach($luxCards as $cIdx => $card)
                <div class="lux-property-card bg-white rounded-[6px] border border-[#E8E3DA] hover:border-[#C5A47E] shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group"
                    data-lux-card-filter="{{ strtolower(trim($card['filter'])) }}">
                    <!-- Top Property Image -->
                    <a href="{{ $card['link'] }}" class="relative block w-full h-[230px] overflow-hidden bg-[#F0EDE8]">
                        <img src="{{ $card['image_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($card['image_url']) }}"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700" width="800" height="600" loading="lazy">
                    </a>

                    <!-- Card Details -->
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2.5">
                            <a href="{{ $card['link'] }}" class="block font-playfair text-lg sm:text-xl font-medium text-[#1C1B1A] group-hover:text-[#B89562] transition-colors leading-snug">
                                {{ $card['title'] }}
                            </a>

                            @if(!empty($card['location']))
                                <div class="flex items-center gap-1.5 text-xs text-[#666461] font-inter">
                                    <svg class="w-3.5 h-3.5 text-[#C5A47E] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $card['location'] }}</span>
                                </div>
                            @endif

                            @if(!empty($card['type']))
                                <span class="block font-inter text-[11px] font-semibold tracking-wider uppercase text-[#C5A47E]">
                                    {{ $card['type'] }}
                                </span>
                            @endif

                            <!-- Specs Row: Beds, Baths, Area -->
                            <div class="flex flex-wrap items-center gap-4 pt-1 text-xs text-[#4B4845] font-inter">
                                @if($card['beds'] !== '')
                                    <span class="inline-flex items-center gap-1.5" title="Bedrooms">
                                        <svg class="w-3.5 h-3.5 text-[#8C877F]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
                                        <span>{{ $card['beds'] }}</span>
                                    </span>
                                @endif
                                @if($card['baths'] !== '')
                                    <span class="inline-flex items-center gap-1.5" title="Bathrooms">
                                        <svg class="w-3.5 h-3.5 text-[#8C877F]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16M4 12a2 2 0 01-2-2V7a2 2 0 012-2h3m13 7v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5"/></svg>
                                        <span>{{ $card['baths'] }}</span>
                                    </span>
                                @endif
                                @if(!empty($card['area']))
                                    <span class="inline-flex items-center gap-1.5" title="Area">
                                        <svg class="w-3.5 h-3.5 text-[#8C877F]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                        <span>{{ $card['area'] }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#E8E3DA] flex items-center justify-between">
                            <span class="font-poppins text-base font-semibold text-[#1C1B1A]">
                                {{ $card['price'] }}
                            </span>
                            <a href="{{ $card['link'] }}" class="text-[11px] font-inter font-semibold uppercase tracking-wider text-[#C5A47E] hover:text-[#1C1B1A] transition-colors">
                                View &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Bottom 3-Button Contact Bar (Phone, Email/Booking, WhatsApp) -->
                    <div class="grid grid-cols-3 border-t border-[#E8E3DA] divide-x divide-[#E8E3DA] bg-[#FAF8F5]/60">
                        <a href="tel:+971524474422" title="Call Advisory"
                            class="py-3 flex items-center justify-center text-[#666461] hover:text-[#1C1B1A] hover:bg-[#FAF5EC] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </a>
                        <button type="button" onclick="window.openBookingModal()" title="Inquire via Email"
                            class="py-3 flex items-center justify-center text-[#666461] hover:text-[#1C1B1A] hover:bg-[#FAF5EC] transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </button>
                        <a href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer" title="WhatsApp Advisory"
                            class="py-3 flex items-center justify-center text-[#666461] hover:text-[#1C1B1A] hover:bg-[#FAF5EC] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Bottom PREV / Show All / NEXT Bar -->
        <div class="mt-10 lg:mt-12 flex items-center justify-between gap-4 border-t border-[#E8E3DA] pt-6">
            <button type="button" id="luxPrevBtn"
                class="font-inter text-xs font-medium tracking-[0.2em] uppercase text-[#8C877F] hover:text-[#1C1B1A] transition-colors cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed">
                PREV
            </button>

            <a href="{{ $luxShowAllUrl }}"
                class="font-inter text-xs sm:text-sm font-semibold tracking-[0.18em] uppercase text-[#C5A47E] hover:text-[#1C1B1A] transition-colors">
                {{ $luxShowAllText }}
            </a>

            <button type="button" id="luxNextBtn"
                class="font-inter text-xs font-medium tracking-[0.2em] uppercase text-[#8C877F] hover:text-[#1C1B1A] transition-colors cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed">
                NEXT
            </button>
        </div>
    </div>
</section>

<script>
    (function () {
        const section = document.getElementById('luxury-properties');
        if (!section) return;

        const filterBtns = Array.from(section.querySelectorAll('.lux-filter-btn'));
        const allCards = Array.from(section.querySelectorAll('.lux-property-card'));
        const prevBtn = document.getElementById('luxPrevBtn');
        const nextBtn = document.getElementById('luxNextBtn');
        const pageSize = 3;

        let activeFilter = @json(strtolower(trim($initialFilter)));
        let currentPage = 0;

        function getMatchingCards() {
            if (!activeFilter) return allCards;
            const matched = allCards.filter(c => c.getAttribute('data-lux-card-filter') === activeFilter);
            return matched;
        }

        function renderCards() {
            const matched = getMatchingCards();
            const totalPages = Math.max(1, Math.ceil(matched.length / pageSize));
            if (currentPage >= totalPages) currentPage = totalPages - 1;
            if (currentPage < 0) currentPage = 0;

            const start = currentPage * pageSize;
            const end = start + pageSize;
            const visibleSet = new Set(matched.slice(start, end));

            allCards.forEach(card => {
                card.classList.toggle('hidden', !visibleSet.has(card));
            });

            if (prevBtn) prevBtn.disabled = (currentPage === 0);
            if (nextBtn) nextBtn.disabled = (currentPage >= totalPages - 1);
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeFilter = btn.getAttribute('data-lux-filter') || '';
                currentPage = 0;
                filterBtns.forEach(b => {
                    const isSel = b === btn;
                    b.classList.toggle('border-[#C5A47E]', isSel);
                    b.classList.toggle('text-[#1C1B1A]', isSel);
                    b.classList.toggle('font-medium', isSel);
                    b.classList.toggle('border-transparent', !isSel);
                    b.classList.toggle('text-[#8C877F]', !isSel);
                });
                renderCards();
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (currentPage > 0) {
                    currentPage--;
                    renderCards();
                }
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                const totalPages = Math.max(1, Math.ceil(getMatchingCards().length / pageSize));
                if (currentPage < totalPages - 1) {
                    currentPage++;
                    renderCards();
                }
            });
        }

        renderCards();
    })();
</script>
