@php
    $content = $globalSection?->content ?? [];
    $coverageEyebrow = $content['eyebrow'] ?? $content['subtitle'] ?? 'What We Cover';
    $coverageHeading = $content['heading'] ?? $content['title'] ?? 'Our Advisory Services';
    $coverageSubtitle = $content['body'] ?? 'Independent advice and structured execution at every stage.';
    $coverageItems = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
        ['title' => 'Strategic Advisory', 'description' => 'Finding and securing the right solution at the right terms.'],
        ['title' => 'Documentation & Filing', 'description' => 'Preparing and verifying every legal and regulatory paper.'],
        ['title' => 'Coordination & Liaison', 'description' => 'Direct representation with authorities, developers and banks.'],
        ['title' => 'Due Diligence', 'description' => 'Verifying title, ownership and compliance before you commit.'],
    ];
@endphp
<section class="w-full bg-[#FAF8F5] py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2.5">
            <span class="font-inter text-xs sm:text-sm font-medium tracking-[0.15em] text-[#88857F] block">{{ $coverageEyebrow }}</span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-normal text-[#B89562] leading-tight">{{ $coverageHeading }}</h2>
            @if(!empty($coverageSubtitle))
                <p class="font-inter font-light text-sm text-[#666461] leading-relaxed">{{ $coverageSubtitle }}</p>
            @endif
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($coverageItems as $cov)
                <div class="bg-white border border-[#E8E3DA] hover:border-[#C5A47E] rounded-[6px] p-7 space-y-4 transition-all duration-300 shadow-2xs hover:shadow-md">
                    <div class="w-10 h-10 rounded-[6px] bg-[#FAF5EC] border border-[#EADBCA] text-[#BFA16A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="font-playfair text-lg font-medium text-[#1C1B1A]">{{ $cov['title'] ?? '' }}</h3>
                    <p class="font-inter text-xs text-[#666461] leading-relaxed">{{ $cov['description'] ?? $cov['text'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
