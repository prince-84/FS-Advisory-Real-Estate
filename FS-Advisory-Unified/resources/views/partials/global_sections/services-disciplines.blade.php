@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $disciplinesBlock = $disciplines ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-services')->where('section_key', 'disciplines')->first()?->content ?? []));
    $defaultServices = [
        [
            'number' => '01',
            'title' => 'Property Advisory',
            'description' => 'Independent advisory for buying, investing and building a resilient property portfolio.',
            'icon' => '<circle cx="11" cy="11" r="7" /><line x1="21" y1="21" x2="16.65" y2="16.65" /><line x1="11" y1="8" x2="11" y2="14" /><line x1="8" y1="11" x2="14" y2="11" />',
        ],
        [
            'number' => '02',
            'title' => 'Property Management',
            'description' => 'End-to-end management for residential and investment properties, handled with care.',
            'icon' => '<path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-9.5z" /><path d="M9 21V12h6v9" />',
        ],
        [
            'number' => '03',
            'title' => 'Golden Visa Assistance',
            'description' => 'We help you secure your UAE Golden Visa through qualifying property investment.',
            'icon' => '<circle cx="12" cy="8" r="5" /><path d="M12 13v8" /><path d="M9 18h6" /><circle cx="12" cy="8" r="2" />',
        ],
        [
            'number' => '04',
            'title' => 'Investor Visa Assistance',
            'description' => 'Guidance and support for investor visa pathways and long-term residency in the UAE.',
            'icon' => '<rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" />',
        ],
        [
            'number' => '05',
            'title' => 'Power of Attorney',
            'description' => 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.',
            'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><polyline points="14 2 14 8 20 8" /><line x1="16" y1="13" x2="8" y2="13" /><line x1="16" y1="17" x2="8" y2="17" /><line x1="10" y1="9" x2="8" y2="9" />',
        ],
        [
            'number' => '06',
            'title' => 'Estate & Succession Planning',
            'description' => 'Wills, asset protection and succession planning built around peace of mind.',
            'icon' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" /><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />',
        ],
    ];

    $servicesList = [];
    if (!empty($disciplinesBlock['items']) && is_array($disciplinesBlock['items'])) {
        foreach ($disciplinesBlock['items'] as $idx => $item) {
            $servicesList[] = [
                'number' => $item['badge'] ?? sprintf('%02d', $idx + 1),
                'title' => $item['title'] ?? $item['label'] ?? ($defaultServices[$idx]['title'] ?? ''),
                'description' => $item['text'] ?? $item['description'] ?? $item['value'] ?? ($defaultServices[$idx]['description'] ?? ''),
                'icon' => $defaultServices[$idx % count($defaultServices)]['icon'],
            ];
        }
    } else {
        $servicesList = $defaultServices;
    }
    $heading = $disciplinesBlock['title'] ?? 'Every service your investment in the UAE will ever need, under one advisory';
    $subtitle = $disciplinesBlock['subtitle'] ?? 'Six disciplines, one point of contact nothing gets missed.';
    $btnText = $disciplinesBlock['buttonText'] ?? 'View All Services';
@endphp

<section id="services-list-global" class="w-full bg-white py-14 sm:py-20 lg:py-28 border-t border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <h2 class="font-playfair font-light text-3xl sm:text-4xl lg:text-[42px] leading-tight sm:leading-[1.25] text-[#1C1B1A] max-w-5xl">
            {{ $heading }}
        </h2>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-4 mb-8 lg:mb-12">
            <p class="font-inter font-light text-base sm:text-[18px] text-[#858585]">
                {{ $subtitle }}
            </p>

            <div class="flex-shrink-0">
                <button type="button" onclick="window.openBookingModal()"
                    class="font-inter font-bold text-sm sm:text-base text-[#BFA16A] hover:opacity-80 transition-opacity inline-flex items-center gap-2 group cursor-pointer whitespace-nowrap">
                    <span>{{ $btnText }}</span>
                    <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="gap: 24px;">
            @foreach($servicesList as $service)
                <div class="bg-white border border-gray-300 rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group">
                    <div>
                        <div class="font-cinzel font-bold text-base text-[#BFA16A] mb-8">
                            {{ $service['number'] }}
                        </div>

                        <div class="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                            <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                {!! $service['icon'] !!}
                            </svg>
                        </div>

                        <h3 class="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">
                            {{ $service['title'] }}
                        </h3>

                        <p class="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">
                            {{ $service['description'] }}
                        </p>
                    </div>

                    @php
                        $serviceSlug = \Illuminate\Support\Str::slug($service['title'] ?? '');
                    @endphp
                    <div class="pt-8 mt-auto">
                        <a href="{{ url('/services/' . $serviceSlug) }}"
                            class="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn">
                            <span>Learn More</span>
                            <span class="transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
