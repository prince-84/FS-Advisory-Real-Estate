@php
    $rawSelected = $selectedSections ?? [];
    if (!is_array($rawSelected)) {
        $rawSelected = json_decode($rawSelected, true) ?? [];
    }

    $targetSlot = $slot ?? 'bottom';
    $selectedKeys = [];

    foreach ($rawSelected as $item) {
        if (is_string($item) && trim($item) !== '') {
            $itemKey = trim($item);
            $itemPos = 'bottom';
        } elseif (is_array($item) && !empty($item['key'])) {
            $itemKey = trim((string) $item['key']);
            $itemPos = !empty($item['position']) ? trim((string) $item['position']) : 'bottom';
        } else {
            continue;
        }

        if ($itemPos === $targetSlot) {
            $selectedKeys[] = $itemKey;
        }
    }

    // Auto-seed calculators on first load if missing from live DB
    if (!empty($selectedKeys) && (!\App\Models\GlobalSection::where('section_key', 'ejarah-lease-to-own-dld-registration-checker')->exists() || \App\Models\GlobalSection::where('category', 'Calculator')->count() === 0) && class_exists(\Database\Seeders\CalculatorGlobalSectionsSeeder::class)) {
        (new \Database\Seeders\CalculatorGlobalSectionsSeeder())->run();
    }

    // Fetch global sections keyed by section_key
    $availableSections = !empty($selectedKeys)
        ? \App\Models\GlobalSection::whereIn('section_key', $selectedKeys)->get()->keyBy('section_key')
        : collect();
@endphp

@if(!empty($selectedKeys))
    @php $calculatorAnchorRendered = false; @endphp
    <div class="dynamic-global-sections-wrapper w-full">
        @foreach($selectedKeys as $sectionKey)
            @php
                $secModel = $availableSections->get($sectionKey);
                $customBlade = $secModel?->blade_view ?: ('partials.global_sections.' . $sectionKey);

                // Smart Component Resolver: If specified view doesn't directly exist, resolve to standard component
                if (empty($customBlade) || !view()->exists($customBlade)) {
                    $searchTarget = strtolower($sectionKey . ' ' . ($secModel->name ?? '') . ' ' . ($secModel->section_key ?? '') . ' ' . ($customBlade ?? ''));
                    if (str_contains($searchTarget, 'about') && str_contains($searchTarget, 'hero')) {
                        $customBlade = 'partials.global_sections.about-hero';
                    } elseif (str_contains($searchTarget, 'advisory') && str_contains($searchTarget, 'hero')) {
                        $customBlade = 'partials.global_sections.advisory-hero';
                    } elseif (str_contains($searchTarget, 'service') && str_contains($searchTarget, 'hero')) {
                        $customBlade = 'partials.global_sections.services-hero';
                    } elseif (str_contains($searchTarget, 'opportunit') && str_contains($searchTarget, 'hero')) {
                        $customBlade = 'partials.global_sections.opportunities-hero';
                    } elseif (str_contains($searchTarget, 'insight') && str_contains($searchTarget, 'hero')) {
                        $customBlade = 'partials.global_sections.insights-hero';
                    } elseif (str_contains($searchTarget, 'hero')) {
                        $customBlade = 'partials.global_sections.home-hero';
                    } elseif (str_contains($searchTarget, 'counter') || str_contains($searchTarget, 'stat') || str_contains($searchTarget, 'track')) {
                        $customBlade = 'partials.global_sections.home-stats';
                    } elseif (str_contains($searchTarget, 'who') || str_contains($searchTarget, 'pillar')) {
                        $customBlade = 'partials.global_sections.home-whoweare';
                    } elseif (str_contains($searchTarget, 'review') || str_contains($searchTarget, 'testimonial')) {
                        $customBlade = 'partials.global_sections.home-reviews';
                    } elseif (str_contains($searchTarget, 'faq') || str_contains($searchTarget, 'question')) {
                        $customBlade = 'partials.global_sections.home-faqs';
                    } elseif (str_contains($searchTarget, 'consultation') || str_contains($searchTarget, 'strategy') || str_contains($searchTarget, 'session') || str_contains($searchTarget, 'callout')) {
                        $customBlade = 'partials.global_sections.consultation-banner';
                    } elseif (str_contains($searchTarget, 'advisory') || str_contains($searchTarget, 'framework') || str_contains($searchTarget, 'process')) {
                        $customBlade = 'partials.global_sections.advisory-framework';
                    } elseif (str_contains($searchTarget, 'who we work') || str_contains($searchTarget, 'clients') || str_contains($searchTarget, 'family') || str_contains($searchTarget, 'investor')) {
                        $customBlade = 'partials.global_sections.advisory-whoweworkwith';
                    } elseif (str_contains($searchTarget, 'discipline') || str_contains($searchTarget, 'six') || str_contains($searchTarget, 'our service')) {
                        $customBlade = 'partials.global_sections.services-disciplines';
                    } elseif (str_contains($searchTarget, 'value') || str_contains($searchTarget, 'principle')) {
                        $customBlade = 'partials.global_sections.about-values';
                    } elseif (str_contains($searchTarget, 'market') || str_contains($searchTarget, 'city') || str_contains($searchTarget, 'cities') || str_contains($searchTarget, 'location')) {
                        $customBlade = 'partials.global_sections.about-markets';
                    } elseif (str_contains($searchTarget, 'category') || str_contains($searchTarget, 'categories') || str_contains($searchTarget, 'explore') || str_contains($searchTarget, 'family living') || str_contains($searchTarget, 'portfolio')) {
                        $customBlade = 'partials.global_sections.opportunities-categories';
                    } elseif (str_contains($searchTarget, 'platform') || str_contains($searchTarget, 'laptop')) {
                        $customBlade = 'partials.global_sections.opportunities-platform';
                    } elseif (str_contains($searchTarget, 'feature') || str_contains($searchTarget, 'expert analysis') || str_contains($searchTarget, 'transparent')) {
                        $customBlade = 'partials.global_sections.opportunities-features';
                    } elseif (str_contains($searchTarget, 'offplan') || str_contains($searchTarget, 'off-plan')) {
                        $customBlade = 'partials.global_sections.home-offplan';
                    } elseif (str_contains($searchTarget, 'buy-rent') || str_contains($searchTarget, 'buy & rent')) {
                        $customBlade = 'partials.global_sections.buy-rent-showcase';
                    } elseif (str_contains($searchTarget, 'luxury-propert') || str_contains($searchTarget, 'luxury propert')) {
                        $customBlade = 'partials.global_sections.luxury-properties';
                    } elseif (str_contains($searchTarget, 'prompt-consultation') || str_contains($searchTarget, 'prompt consultation')) {
                        $customBlade = 'partials.global_sections.prompt-consultation';
                    } elseif (str_contains($searchTarget, 'blog') || str_contains($searchTarget, 'news')) {
                        $customBlade = 'partials.global_sections.blog-news';
                    } elseif (str_contains($searchTarget, 'article') || str_contains($searchTarget, 'report') || str_contains($searchTarget, 'outlook') || str_contains($searchTarget, 'research') || str_contains($searchTarget, 'insight')) {
                        $customBlade = 'partials.global_sections.insights-cards';
                    } elseif (str_contains($searchTarget, 'featured') || str_contains($searchTarget, 'curated') || str_contains($searchTarget, 'opportunit') || str_contains($searchTarget, 'property') || str_contains($searchTarget, 'project')) {
                        $customBlade = 'partials.global_sections.home-opportunities';
                    }
                }
            @endphp

            @if(!empty($customBlade) && view()->exists($customBlade))
                @if(strtolower($secModel->category ?? '') === 'calculator' && !$calculatorAnchorRendered)
                    @php $calculatorAnchorRendered = true; @endphp
                    <div id="calculator" class="scroll-mt-24" style="scroll-margin-top: 96px;"></div>
                @endif
                {{-- 1. Real, Interactive Website Blade Component --}}
                @include($customBlade, ['globalSection' => $secModel])
            @else
                {{-- 2. Custom Live Luxury Component Section (Never Flat Screenshot Images) --}}
                <section class="global-dynamic-section w-full bg-[#1C1B1A] text-white py-16 sm:py-20 relative overflow-hidden" data-section-key="{{ $sectionKey }}">
                    <div class="absolute inset-0 opacity-15 pointer-events-none bg-[radial-gradient(#C5A47E_1px,transparent_1px)] [background-size:16px_16px]"></div>
                    <div class="relative z-10 max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 text-center space-y-6">
                        <span class="inline-block font-inter text-xs tracking-[0.25em] text-[#C5A47E] uppercase font-semibold">
                            FS REAL ESTATE ADVISORY
                        </span>
                        @if(!empty($secModel?->name))
                            <h2 class="font-cinzel text-2xl sm:text-3xl lg:text-4xl font-normal uppercase max-w-3xl mx-auto leading-snug">
                                {{ $secModel->name }}
                            </h2>
                        @endif
                        @if(!empty($secModel?->description))
                            <p class="font-poppins text-xs sm:text-sm text-[#A8A49D] max-w-xl mx-auto font-light leading-relaxed">
                                {{ $secModel->description }}
                            </p>
                        @endif
                        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                            <button
                                type="button"
                                onclick="window.openBookingModal()"
                                class="px-8 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-[13px] tracking-wider uppercase shadow-md transition-all duration-300 cursor-pointer"
                            >
                                BOOK STRATEGY SESSION
                            </button>
                            <a
                                href="https://wa.me/971524474422"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="px-7 py-3.5 rounded-[6px] bg-white/10 hover:bg-white/20 border border-white/20 text-white font-poppins font-medium text-xs sm:text-[13px] tracking-wider uppercase transition-all duration-300"
                            >
                                CONNECT VIA WHATSAPP
                            </a>
                        </div>
                    </div>
                </section>
            @endif
        @endforeach
    </div>
@endif


