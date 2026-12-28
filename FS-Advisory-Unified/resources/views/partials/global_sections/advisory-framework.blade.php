<!-- GLOBAL SECTION: 5-STEP ADVISORY FRAMEWORK (EXACT 1:1 MATCH TO ADVISORY PAGE) -->
@php
    $defaultFrameworkSteps = [
        [
            'badge' => 'STEP 1',
            'title' => 'Understand',
            'desc' => 'We start by understanding your goals, timeline, and risk appetite.',
            'icon' => 'understand.png',
        ],
        [
            'badge' => 'STEP 2',
            'title' => 'Analyse',
            'desc' => 'We review the market and identify developments that fit your criteria.',
            'icon' => 'analyse.png',
        ],
        [
            'badge' => 'STEP 3',
            'title' => 'Curate',
            'desc' => 'We present a shortlist of options with clear analysis of each.',
            'icon' => 'curate.png',
        ],
        [
            'badge' => 'STEP 4',
            'title' => 'Advise',
            'desc' => 'We help you evaluate, negotiate, and decide with confidence.',
            'icon' => 'advise.png',
        ],
        [
            'badge' => 'STEP 5',
            'title' => 'Complete',
            'desc' => 'We support you through paperwork, handover, and ongoing management.',
            'icon' => 'complete.png',
        ],
    ];
    $frameworkSteps = !empty($globalSection?->content['items']) && is_array($globalSection->content['items'])
        ? $globalSection->content['items']
        : $defaultFrameworkSteps;
@endphp

<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        <!-- Section Heading -->
        <div class="mb-12 sm:mb-16">
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[48px] font-normal text-[#C5A47E] tracking-normal">
                {{ $globalSection?->content['heading'] ?? $globalSection?->content['title'] ?? 'Our Advisory Framework' }}
            </h2>
        </div>

        <!-- 5 Steps Process Container -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-4 relative items-start">
            @foreach($frameworkSteps as $index => $step)
                @php
                    $rawIcon = $step['icon'] ?? $step['image'] ?? 'understand.png';
                    $stepIcon = str_starts_with($rawIcon, 'http') ? $rawIcon : asset(ltrim($rawIcon, '/'));
                @endphp
                <div class="flex flex-col items-center text-center relative group">
                    <!-- Icon Box -->
                    <div class="relative mb-4">
                        <div class="w-14 h-14 rounded-[8px] bg-[#F8F6F2] flex items-center justify-center shrink-0 shadow-[0_1px_3px_rgba(0,0,0,0.04)] transition-transform duration-300 group-hover:scale-105">
                            <img
                                src="{{ $stepIcon }}"
                                alt="{{ \App\Providers\AppServiceProvider::imgAlt($stepIcon) }}"
                                class="w-6 h-6 object-contain"
                                onerror="this.style.display='none'"
                             width="64" height="64" loading="lazy">
                        </div>
                    </div>

                    <!-- Step Number -->
                    <span class="font-poppins text-xs font-semibold text-[#88857F] tracking-widest uppercase mb-1 block">
                        {{ $step['badge'] ?? ('STEP ' . ($index + 1)) }}
                    </span>

                    <!-- Step Title -->
                    <h3 class="font-poppins font-bold text-base sm:text-[17px] text-[#1C1B1A] mb-2 leading-snug">
                        {{ $step['title'] }}
                    </h3>

                    <!-- Step Description -->
                    <p class="font-poppins text-xs sm:text-[13px] text-[#666461] leading-relaxed max-w-[220px]">
                        {{ $step['desc'] ?? ($step['text'] ?? '') }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>
