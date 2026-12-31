@php
    $stepsContent = $stepsBlock ?? [];
    $stepsTagline = trim(strip_tags($stepsContent['subtitle'] ?? 'TRANSPARENT ADVISORY PROCESS'));
    $stepsHeading = trim(strip_tags($stepsContent['heading'] ?? $stepsContent['title'] ?? 'Our 8 steps to success'));
    $stepsIntro = trim(strip_tags($stepsContent['body'] ?? 'A fast, uncomplicated, and transparent advisory process depends on expertise at every stage. At FS Real Estate Advisory, we guide you clearly from your first consultation to handover and beyond.'));

    $hardcodedIconFiles = [
        'images/services-steps/step-1.png',
        'images/services-steps/step-2.png',
        'images/services-steps/step-3.png',
        'images/services-steps/step-4.png',
        'images/services-steps/step-5.png',
        'images/services-steps/step-6.png',
        'images/services-steps/step-7.png',
        'images/services-steps/step-8.png',
    ];

    $defaultSteps = [
        ['subtitle' => 'Consultation', 'title' => 'Personal initial consultation', 'description' => 'We begin by understanding your investment goals, preferred communities, budget, and timeline so every step is tailored to you.', 'image' => ''],
        ['subtitle' => 'Valuation', 'title' => 'Data-backed market valuation', 'description' => 'We benchmark comparable DLD transactions, rental yields, and developer track records to establish true market value.', 'image' => ''],
        ['subtitle' => 'Due Diligence', 'title' => 'Complete legal & escrow verification', 'description' => 'Before any commitment, we verify title deeds, Oqood registration, escrow accounts, and developer milestones.', 'image' => ''],
        ['subtitle' => 'Strategy', 'title' => 'Tailored acquisition & visa mapping', 'description' => 'We align property selection with Golden Visa, Investor Visa, and long-term succession requirements.', 'image' => ''],
        ['subtitle' => 'Viewings', 'title' => 'Curated private inspections', 'description' => 'Whether in person in Dubai or via live video walkthrough, we arrange focused viewings of vetted properties only.', 'image' => ''],
        ['subtitle' => 'Reports', 'title' => 'Transparent progress & analytics', 'description' => 'Receive clear comparative reports on payment plans, projected ROI, and service charge benchmarks.', 'image' => ''],
        ['subtitle' => 'Contracts', 'title' => 'Negotiation & SPA execution', 'description' => 'We negotiate favorable terms and coordinate MOUs, NOCs, Power of Attorney, and Trustee Office transfers.', 'image' => ''],
        ['subtitle' => 'After Sales', 'title' => 'Handover, snagging & management', 'description' => 'Our partnership continues post-handover with snagging inspections, Ejari leasing, and ongoing asset management.', 'image' => ''],
    ];

    $rawSteps = !empty($stepsContent['items']) && is_array($stepsContent['items']) ? $stepsContent['items'] : $defaultSteps;
    $stepsList = [];
    foreach ($rawSteps as $idx => $st) {
        $def = $defaultSteps[$idx % count($defaultSteps)];
        $img = trim((string) ($st['image'] ?? ''));
        $stepsList[] = [
            'label' => $st['subtitle'] ?? $def['subtitle'],
            'title' => $st['title'] ?? $st['label'] ?? $def['title'],
            'description' => $st['description'] ?? $st['text'] ?? $st['value'] ?? $def['description'],
            'image_url' => $img !== '' ? (str_starts_with($img, 'http') ? $img : asset(ltrim($img, '/'))) : '',
            'icon_url' => asset($hardcodedIconFiles[$idx % count($hardcodedIconFiles)]),
        ];
    }
@endphp

<section id="services-steps-process" class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-24 border-y border-[#E8E3DA] overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <!-- Centered Header -->
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-3">
            @if(!empty($stepsTagline))
                <span class="font-inter text-[11px] sm:text-xs font-semibold tracking-[0.22em] text-[#C5A47E] uppercase block">
                    {{ $stepsTagline }}
                </span>
            @endif
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-tight">
                {{ $stepsHeading }}
            </h2>
            @if(!empty($stepsIntro))
                <p class="font-inter font-light text-xs sm:text-sm lg:text-[15px] text-[#666461] leading-relaxed">
                    {{ $stepsIntro }}
                </p>
            @endif
        </div>

        <!-- Horizontal Interactive Step Icons Bar -->
        <div class="relative border-b border-[#E2DDD3] mb-10 sm:mb-12">
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
                @foreach($stepsList as $sIdx => $step)
                    @php $isFirstStep = ($sIdx === 0); @endphp
                    <button type="button"
                        data-svc-step-btn="{{ $sIdx }}"
                        class="svc-step-tab group relative pb-5 pt-2 flex flex-col items-center text-center gap-2.5 cursor-pointer transition-all duration-200">
                        <span class="svc-step-icon transition-all duration-200 {{ $isFirstStep ? 'opacity-100 scale-105' : 'opacity-80 group-hover:opacity-100' }}">
                            <img src="{{ $step['icon_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($step['icon_url']) }}" class="w-8 h-8 object-contain" width="64" height="64" loading="lazy">
                        </span>
                        <span class="svc-step-label font-inter text-xs tracking-wide transition-colors duration-200 {{ $isFirstStep ? 'text-[#1C1B1A] font-semibold' : 'text-[#666461] group-hover:text-[#1C1B1A]' }}">
                            {{ $step['label'] }}
                        </span>
                        <!-- Active Gold Underline + Dot -->
                        <span class="svc-step-bar absolute inset-x-2 -bottom-[1px] h-[2px] transition-opacity duration-200 {{ $isFirstStep ? 'bg-[#B89562] opacity-100' : 'bg-[#B89562] opacity-0' }}">
                            <span class="w-2 h-2 rounded-full bg-[#B89562] absolute left-1/2 -translate-x-1/2 -top-[3px]"></span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Side-by-Side Image Container & Text Container -->
        <div class="space-y-0">
            @foreach($stepsList as $sIdx => $step)
                <div data-svc-step-panel="{{ $sIdx }}"
                    class="svc-step-panel grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center {{ $sIdx === 0 ? '' : 'hidden' }}">
                    <!-- Left Image Container -->
                    <div class="lg:col-span-6">
                        <div class="w-full h-[260px] sm:h-[340px] lg:h-[380px] rounded-[6px] overflow-hidden border border-[#E8E3DA] bg-white flex items-center justify-center shadow-xs">
                            @if(!empty($step['image_url']))
                                <img src="{{ $step['image_url'] }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($step['image_url']) }}" class="w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
                            @else
                                <span class="font-inter text-xs text-[#A8A298] tracking-wider uppercase">Image Placeholder</span>
                            @endif
                        </div>
                    </div>

                    <!-- Right Text Container -->
                    <div class="lg:col-span-6 space-y-4 lg:pl-4">
                        @php
                            $stepLabelText = trim((string) ($step['label'] ?? ''));
                            $isGenericStepLabel = $stepLabelText === '' || preg_match('/^step\s*0*' . ($sIdx + 1) . '$/i', $stepLabelText);
                        @endphp
                        <span class="font-inter text-[11px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                            STEP {{ sprintf('%02d', $sIdx + 1) }}@if(!$isGenericStepLabel) &mdash; {{ $stepLabelText }}@endif
                        </span>
                        <h3 class="font-playfair text-2xl sm:text-3xl font-medium text-[#1C1B1A] leading-snug">
                            {{ $step['title'] }}
                        </h3>
                        <p class="font-inter font-light text-sm sm:text-base text-[#666461] leading-relaxed max-w-xl">
                            {{ $step['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    (function () {
        const root = document.getElementById('services-steps-process');
        if (!root) return;
        const tabs = Array.from(root.querySelectorAll('[data-svc-step-btn]'));
        const panels = Array.from(root.querySelectorAll('[data-svc-step-panel]'));

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const idx = tab.getAttribute('data-svc-step-btn');
                tabs.forEach(t => {
                    const active = t === tab;
                    const icon = t.querySelector('.svc-step-icon');
                    const label = t.querySelector('.svc-step-label');
                    const bar = t.querySelector('.svc-step-bar');
                    if (icon) {
                        icon.classList.toggle('opacity-100', active);
                        icon.classList.toggle('scale-105', active);
                        icon.classList.toggle('opacity-80', !active);
                    }
                    if (label) {
                        label.classList.toggle('text-[#1C1B1A]', active);
                        label.classList.toggle('font-semibold', active);
                        label.classList.toggle('text-[#666461]', !active);
                    }
                    if (bar) {
                        bar.classList.toggle('opacity-100', active);
                        bar.classList.toggle('opacity-0', !active);
                    }
                });
                panels.forEach(p => {
                    p.classList.toggle('hidden', p.getAttribute('data-svc-step-panel') !== idx);
                });
            });
        });
    })();
</script>
