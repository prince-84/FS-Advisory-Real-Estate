@php
    $secContent = $blogContent ?? [];
    $newsSubtitle = trim(strip_tags($secContent['subtitle'] ?? 'LATEST NEWS & BLOG'));
    $newsTitle = trim(strip_tags($secContent['heading'] ?? $secContent['title'] ?? 'News & Perspectives'));
    $newsBody = trim(strip_tags($secContent['body'] ?? 'Our team constantly shares the latest news about life, the real estate market and important events.'));

    $defaultBlogCards = [
        [
            'title' => 'START OF SALES: HILLSEDGE',
            'badge' => 'LAUNCHES',
            'image' => 'the vally.png',
            'link' => '/insights',
        ],
        [
            'title' => 'PRELAUNCH: LIV MARITIME',
            'badge' => 'WATERFRONT',
            'image' => 'grndpolo.png',
            'link' => '/insights',
        ],
        [
            'title' => 'DUBAI REAL ESTATE PROPERTY MARKET IN 2024',
            'badge' => 'MARKET REPORT',
            'image' => 'dubaihill.png',
            'link' => '/insights',
        ],
    ];

    $latestInsights = collect();
    try {
        $latestInsights = \App\Models\Page::with([
            'blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }
        ])
            ->where(function ($q) {
                $q->where('template', 'Insight')
                    ->orWhere('id', 'like', 'insight-%')
                    ->orWhere('id', 'like', 'ins-art-%');
            })
            ->where('id', '!=', 'core-insights')
            ->whereRaw("LOWER(status) = 'published'")
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
    } catch (\Throwable $e) {
        $latestInsights = collect();
    }

    $blogCards = [];
    if ($latestInsights->count() > 0) {
        foreach ($latestInsights as $art) {
            $artHero = $art->blocks->firstWhere('type', 'InsightHeroSection')
                ?? $art->blocks->firstWhere('section_key', 'ins-hero')
                ?? $art->blocks->first();
            $heroData = $artHero ? ($artHero->content ?? []) : [];
            $img = trim((string) ($heroData['image'] ?? ($heroData['images'][0]['url'] ?? 'outlook.png')));
            $badge = trim((string) ($heroData['subtitle'] ?? ($heroData['category'] ?? 'MARKET OUTLOOK')));
            $cleanSlug = preg_replace('#^insights/#', '', ltrim((string) $art->slug, '/'));

            $blogCards[] = [
                'title' => trim((string) ($art->page_name ?: $art->title)),
                'badge' => strtoupper($badge),
                'image_url' => str_starts_with($img, 'http') ? $img : asset(ltrim($img ?: 'outlook.png', '/')),
                'link' => url('/insights/' . $cleanSlug),
            ];
        }
    } else {
        $rawItems = !empty($secContent['items']) && is_array($secContent['items']) ? $secContent['items'] : $defaultBlogCards;
        foreach ($rawItems as $idx => $it) {
            $def = $defaultBlogCards[$idx % 3] ?? $defaultBlogCards[0];
            $title = trim((string) ($it['title'] ?? $it['label'] ?? $def['title']));
            $badge = trim((string) ($it['badge'] ?? $it['subtitle'] ?? $def['badge']));
            $img = trim((string) ($it['image'] ?? $def['image']));
            $link = trim((string) ($it['link'] ?? $it['url'] ?? $def['link']));
            $blogCards[] = [
                'title' => $title,
                'badge' => $badge,
                'image_url' => str_starts_with($img, 'http') ? $img : asset(ltrim($img, '/')),
                'link' => str_starts_with($link, 'http') ? $link : url($link ?: '/insights'),
            ];
        }
    }

    $featuredCard = $blogCards[0] ?? null;
    $sideCards = array_slice($blogCards, 1, 2);
    $extraCards = array_slice($blogCards, 3);
@endphp

<section id="blog-news" class="w-full bg-[#FAF8F5] py-16 lg:py-24 border-y border-[#E8E3DA] overflow-hidden">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <!-- Centered Header -->
        <div class="text-center max-w-2xl mx-auto mb-12 lg:mb-14 space-y-3">
            @if(!empty($newsSubtitle))
                <span class="font-inter text-xs sm:text-sm font-semibold tracking-[0.22em] text-[#C5A47E] uppercase block">
                    {{ $newsSubtitle }}
                </span>
            @endif
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium text-[#1C1B1A] leading-tight">
                {{ $newsTitle }}
            </h2>
            @if(!empty($newsBody))
                <p class="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-[#666461] leading-relaxed">
                    {{ $newsBody }}
                </p>
            @endif
        </div>

        <!-- Asymmetric Bento Grid (1 Large Left + 2 Stacked Horizontal Right) -->
        @if($featuredCard)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-stretch">
                <!-- Left Featured Card -->
                <a href="{{ $featuredCard['link'] }}"
                    class="lg:col-span-6 bg-white rounded-[6px] border border-[#E8E3DA] hover:border-[#C5A47E] shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group">
                    <div class="relative w-full h-[260px] sm:h-[320px] lg:h-[340px] overflow-hidden bg-[#F0EDE8]">
                        <img src="{{ $featuredCard['image_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($featuredCard['image_url']) }}"
                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700" width="800" height="600" loading="lazy">
                    </div>
                    <div class="relative flex-1 px-6 sm:px-8 py-7 sm:py-8 flex flex-col items-center justify-center text-center bg-white">
                        @if(!empty($featuredCard['badge']))
                            <span class="font-inter text-[10px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase mb-2">
                                {{ $featuredCard['badge'] }}
                            </span>
                        @endif
                        <h3 class="font-cinzel text-base sm:text-lg lg:text-xl font-normal text-[#1C1B1A] tracking-wide uppercase leading-snug max-w-md group-hover:text-[#B89562] transition-colors">
                            {{ $featuredCard['title'] }}
                        </h3>
                        <span class="absolute bottom-4 right-5 text-[#C5A47E] group-hover:text-[#1C1B1A] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9" />
                            </svg>
                        </span>
                    </div>
                </a>

                <!-- Right Column: 2 Stacked Horizontal Cards -->
                @if(count($sideCards) > 0)
                    <div class="lg:col-span-6 flex flex-col gap-6 lg:gap-7">
                        @foreach($sideCards as $sCard)
                            <a href="{{ $sCard['link'] }}"
                                class="flex-1 bg-white rounded-[6px] border border-[#E8E3DA] hover:border-[#C5A47E] shadow-sm hover:shadow-lg transition-all duration-300 grid grid-cols-1 sm:grid-cols-12 overflow-hidden group min-h-[210px]">
                                <div class="sm:col-span-5 relative h-[200px] sm:h-full overflow-hidden bg-[#F0EDE8]">
                                    <img src="{{ $sCard['image_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($sCard['image_url']) }}"
                                        class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700" width="800" height="600" loading="lazy">
                                </div>
                                <div class="sm:col-span-7 relative p-6 sm:p-7 flex flex-col items-center justify-center text-center bg-white">
                                    @if(!empty($sCard['badge']))
                                        <span class="font-inter text-[10px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase mb-2">
                                            {{ $sCard['badge'] }}
                                        </span>
                                    @endif
                                    <h3 class="font-cinzel text-sm sm:text-base lg:text-[17px] font-normal text-[#1C1B1A] tracking-wide uppercase leading-relaxed max-w-xs group-hover:text-[#B89562] transition-colors">
                                        {{ $sCard['title'] }}
                                    </h3>
                                    <span class="absolute bottom-4 right-5 text-[#C5A47E] group-hover:text-[#1C1B1A] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all" aria-hidden="true">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9" />
                                        </svg>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Any Additional Blog Cards (4+) -->
        @if(count($extraCards) > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-7 mt-6 lg:mt-7">
                @foreach($extraCards as $eCard)
                    <a href="{{ $eCard['link'] }}"
                        class="bg-white rounded-[6px] border border-[#E8E3DA] hover:border-[#C5A47E] shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col overflow-hidden group">
                        <div class="relative w-full h-[210px] overflow-hidden bg-[#F0EDE8]">
                            <img src="{{ $eCard['image_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($eCard['image_url']) }}"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700" width="800" height="600" loading="lazy">
                        </div>
                        <div class="relative flex-1 p-6 flex flex-col items-center justify-center text-center bg-white">
                            @if(!empty($eCard['badge']))
                                <span class="font-inter text-[10px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase mb-1.5">
                                    {{ $eCard['badge'] }}
                                </span>
                            @endif
                            <h3 class="font-cinzel text-sm sm:text-base font-normal text-[#1C1B1A] tracking-wide uppercase leading-snug group-hover:text-[#B89562] transition-colors">
                                {{ $eCard['title'] }}
                            </h3>
                            <span class="mt-3 text-[#C5A47E] group-hover:text-[#1C1B1A] transition-colors" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
