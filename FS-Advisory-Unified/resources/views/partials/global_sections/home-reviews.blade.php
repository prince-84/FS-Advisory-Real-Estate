<!-- GLOBAL SECTION: CLIENT REVIEWS CAROUSEL (EXACT 1:1 MATCH TO HOME PAGE) -->
@php
    $reviewsHeading = $globalSection?->content['heading'] ?? $globalSection?->content['title'] ?? 'WHAT OUR CLIENTS SAY';
    $customItems = !empty($globalSection?->content['items']) && is_array($globalSection->content['items']) ? $globalSection->content['items'] : [];
    if (!empty($customItems)) {
        $globalReviews = collect($customItems)->map(function($ci) {
            return (object)[
                'client_name' => $ci['title'] ?? $ci['label'] ?? 'Client',
                'client_role' => $ci['subtitle'] ?? $ci['badge'] ?? 'Investor',
                'rating' => (int) ($ci['score'] ?? 5) ?: 5,
                'testimonial' => $ci['text'] ?? $ci['description'] ?? $ci['value'] ?? '',
                'avatar' => !empty($ci['image']) ? $ci['image'] : null,
            ];
        });
    } else {
        $globalReviews = \App\Models\Review::where('is_active', true)->orderBy('order', 'asc')->get();
    }
    if ($globalReviews->isEmpty()) {
        $globalReviews = collect([
            (object)[
                'client_name' => 'Alexander & Victoria M.',
                'client_role' => 'Private Investors (Zurich & Dubai)',
                'rating' => 5,
                'testimonial' => 'FS Advisory guided our family through two luxury villa acquisitions in Dubai Hills and Palm Jumeirah. Their independent analysis and complete legal oversight saved us significant time and protected our capital.',
                'avatar' => null,
            ],
            (object)[
                'client_name' => 'Tariq Al-Mansoor',
                'client_role' => 'Family Office Principal',
                'rating' => 5,
                'testimonial' => 'Objective, professional, and completely transparent. The advisory desk provided off-market allocations that perfectly matched our commercial yield targets.',
                'avatar' => null,
            ],
            (object)[
                'client_name' => 'Elena Rostova',
                'client_role' => 'Relocating Tech Founder',
                'rating' => 5,
                'testimonial' => 'Securing our Golden Visa alongside our waterfront penthouse acquisition was seamless. The level of personal attention and market mastery exceeded all expectations.',
                'avatar' => null,
            ],
            (object)[
                'client_name' => 'Marcus Vance',
                'client_role' => 'Capital Allocator (London)',
                'rating' => 5,
                'testimonial' => 'The data transparency provided by FS Advisory is unmatched. Their escrow audits and developer benchmarking prevented a costly acquisition mistake.',
                'avatar' => null,
            ],
        ]);
    }
@endphp

<section id="global-reviews" class="w-full bg-[#171615] py-16 lg:py-24 border-t border-[#2A2928] overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-14 xl:px-16">

        <!-- Top Header Row -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 sm:mb-12 gap-5">
            <h2
                class="font-cinzel text-3xl sm:text-4xl lg:text-[44px] font-normal tracking-wide text-[#BFA16A] leading-tight">
                {{ $reviewsHeading }}
            </h2>

            <div class="flex items-center gap-3 sm:gap-4 self-start sm:self-end pb-1">
                <span class="font-poppins font-medium text-white text-base sm:text-lg">5.0</span>
                <div class="flex items-center gap-1 text-[#BFA16A]">
                    @for($s = 0; $s < 5; $s++)
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    @endfor
                </div>
                <span class="font-poppins font-light text-xs sm:text-[13px] text-[#939393] uppercase tracking-[0.14em]">
                    REVIEWS
                </span>
            </div>
        </div>

        <!-- Cards Container with Navigation Arrows -->
        <div class="relative flex items-center justify-between gap-3 sm:gap-4">

            <!-- Left Arrow (Hidden on Mobile) -->
            <button type="button" onclick="fsScrollGlobalReviews(-1)" aria-label="Previous reviews"
                class="hidden md:flex shrink-0 w-10 h-10 rounded-full bg-[#242322] hover:bg-[#32312F] text-[#939393] hover:text-white border border-[#3A3938] items-center justify-center transition-all duration-300 shadow-lg cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Cards Carousel Track -->
            <div id="global-reviews-track"
                class="flex-1 w-full flex gap-4 sm:gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory py-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach($globalReviews as $item)
                    @php
                        $avatarUrl = $item->avatar;
                        if ($avatarUrl && !str_starts_with($avatarUrl, 'http') && !str_starts_with($avatarUrl, '/')) {
                            $avatarUrl = asset($avatarUrl);
                        } elseif (!$avatarUrl) {
                            $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($item->client_name) . '&background=BFA16A&color=fff';
                        }
                        $rating = (int) ($item->rating ?: 5);
                    @endphp
                    <div
                        class="review-card shrink-0 snap-center w-full sm:w-[320px] lg:w-[calc(25%-15px)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between bg-[#1B1A19] border border-white hover:border-[#BFA16A] transition-all duration-300 cursor-pointer min-h-[320px] sm:min-h-[340px]">
                        <div>
                            <div class="flex items-center gap-3.5 mb-5">
                                <img src="{{ $avatarUrl }}"
                                    alt="{{ \App\Providers\AppServiceProvider::imgAlt($avatarUrl) }}"
                                    width="44" height="44"
                                    class="w-11 h-11 rounded-full object-cover border border-[#939393]/40 shrink-0"
                                    loading="lazy" />
                                <div class="min-w-0">
                                    <h4 class="font-poppins font-semibold text-white text-base leading-snug truncate">
                                        {{ $item->client_name }}
                                    </h4>
                                    <p class="font-poppins text-xs text-[#939393] truncate">
                                        {{ $item->client_role ?? 'Verified Investor' }}
                                    </p>
                                </div>
                            </div>

                            <p class="font-poppins font-light text-xs sm:text-[13.5px] leading-[1.7] text-[#D1D1D1]">
                                "{{ $item->testimonial }}"
                            </p>
                        </div>

                        <div class="pt-5 border-t border-[#2C2A29] flex items-center justify-between">
                            <div class="flex items-center gap-1 text-[#BFA16A]">
                                @for($i = 0; $i < $rating; $i++)
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-[11px] font-mono text-[#939393]">Verified Review</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Arrow (Hidden on Mobile) -->
            <button type="button" onclick="fsScrollGlobalReviews(1)" aria-label="Next reviews"
                class="hidden md:flex shrink-0 w-10 h-10 rounded-full bg-[#242322] hover:bg-[#32312F] text-[#939393] hover:text-white border border-[#3A3938] items-center justify-center transition-all duration-300 shadow-lg cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

        </div>

    </div>

    <script>
        function fsScrollGlobalReviews(direction) {
            const track = document.getElementById('global-reviews-track');
            if (!track) return;
            const card = track.querySelector('.review-card');
            const gap = window.innerWidth < 640 ? 16 : 20;
            const scrollAmount = card ? (card.offsetWidth + gap) : (track.clientWidth * 0.75);
            if (direction > 0 && track.scrollLeft + track.clientWidth >= track.scrollWidth - 8) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
            }
        }
        (function() {
            const track = document.getElementById('global-reviews-track');
            if (!track) return;
            let paused = false;
            track.addEventListener('touchstart', () => paused = true, { passive: true });
            track.addEventListener('touchend', () => setTimeout(() => paused = false, 3000), { passive: true });
            track.addEventListener('mouseenter', () => paused = true);
            track.addEventListener('mouseleave', () => paused = false);
            setInterval(() => { if (!paused) fsScrollGlobalReviews(1); }, 4000);
        })();
    </script>
</section>
