@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $platformBlock = $platform ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-opportunities')->where('section_key', 'platform')->first()?->content ?? []));
    $defaultFeatures = [
        ['icon' => 'expert_analysis.png', 'title' => 'Expert Analysis', 'line1' => 'Data-Driven Insight', 'line2' => 'For Every Opportunity'],
        ['icon' => 'transparent.png', 'title' => 'Transparent Process', 'line1' => 'Clear Information And', 'line2' => 'Complete Transparency.'],
        ['icon' => 'better_dec.png', 'title' => 'Better Decisions', 'line1' => 'Guidance That Helps You', 'line2' => 'Invest With Confidence'],
    ];
    $features = [];
    if (!empty($platformBlock['items']) && is_array($platformBlock['items'])) {
        foreach ($platformBlock['items'] as $idx => $it) {
            $features[] = [
                'icon'  => !empty($it['icon']) ? ltrim($it['icon'], '/') : ($defaultFeatures[$idx]['icon'] ?? 'expert_analysis.png'),
                'title' => $it['label'] ?? $it['title'] ?? ($defaultFeatures[$idx]['title'] ?? ''),
                'line1' => $it['subtitle'] ?? $it['value'] ?? ($defaultFeatures[$idx]['line1'] ?? ''),
                'line2' => !empty($it['subtitle']) ? ($it['value'] ?? '') : ($defaultFeatures[$idx]['line2'] ?? ''),
            ];
        }
    } else {
        $features = $defaultFeatures;
    }
@endphp

<section id="opportunities-features-global" class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-24 border-t border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            @foreach($features as $feature)
                <div class="flex items-center gap-4 sm:gap-5 group">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-[8px] bg-white border border-[#E8E3DA] flex items-center justify-center shrink-0 p-3.5 shadow-[0_1px_4px_rgba(0,0,0,0.04)] transition-transform duration-300 group-hover:scale-105">
                        <img src="{{ asset($feature['icon']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($feature['icon'])) }}" class="w-8 h-8 object-contain" onerror="this.style.display='none'" width="64" height="64" loading="lazy">
                    </div>

                    <div class="space-y-1">
                        <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-[#1C1B1A] leading-tight">
                            {{ $feature['title'] }}
                        </h3>
                        <p class="font-inter font-light text-xs sm:text-[14px] text-[#858585] leading-snug">
                            <span class="block">{{ $feature['line1'] }}</span>
                            <span class="block">{{ $feature['line2'] }}</span>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
