@php
    $content = $globalSection?->content ?? [];
    $processEyebrow = $content['eyebrow'] ?? $content['subtitle'] ?? 'How We Help';
    $processHeading = $content['heading'] ?? $content['title'] ?? 'Our Advisory Process';
    $processSubtitle = $content['body'] ?? 'A clear, structured path from your first enquiry to keys in hand and beyond.';
    $processSteps = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
        ['step' => '01', 'title' => 'Consultation', 'description' => 'We understand your budget, purpose and preferred locations.'],
        ['step' => '02', 'title' => 'Strategy & Search', 'description' => 'We shortlist verified options that match your criteria.'],
        ['step' => '03', 'title' => 'Due Diligence', 'description' => 'We check title, developer track record and true market value.'],
        ['step' => '04', 'title' => 'Execution & Handover', 'description' => 'We coordinate documentation, terms and ongoing support.'],
    ];
    $procWords = preg_split('/\s+/', trim(strip_tags($processHeading)), -1, PREG_SPLIT_NO_EMPTY);
    $procWordCount = count($procWords);
@endphp
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-12">
        <div class="max-w-2xl space-y-2.5">
            <span class="font-inter text-xs sm:text-sm font-medium tracking-[0.15em] text-[#88857F] block">{{ $processEyebrow }}</span>
            <h2 class="font-playfair text-3xl sm:text-4xl font-normal text-[#1C1B1A] leading-tight">
                @if($procWordCount >= 3)
                    <span class="text-[#B89562]">{{ $procWords[0] }}</span>
                    <span> {{ implode(' ', array_slice($procWords, 1, -1)) }} </span>
                    <span class="text-[#B89562]">{{ $procWords[$procWordCount - 1] }}</span>
                @elseif($procWordCount === 2)
                    <span class="text-[#B89562]">{{ $procWords[0] }}</span>
                    <span> {{ $procWords[1] }}</span>
                @else
                    <span class="text-[#B89562]">{{ $processHeading }}</span>
                @endif
            </h2>
            @if(!empty($processSubtitle))
                <p class="font-inter font-light text-sm text-[#666461] leading-relaxed">{{ $processSubtitle }}</p>
            @endif
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($processSteps as $sIdx => $step)
                <div class="group rounded-[6px] p-7 sm:p-8 border bg-white border-[#E8E3DA] hover:bg-[#B89562] hover:border-[#B89562] hover:shadow-md transition-all duration-300 flex flex-col justify-between min-h-[230px]">
                    <div class="space-y-5">
                        <span class="font-cinzel text-xs font-semibold tracking-widest block text-[#B89562] group-hover:text-white/90 transition-colors">
                            {{ $step['step'] ?? sprintf('%02d', $sIdx + 1) }}
                        </span>
                        <div class="w-10 h-10 rounded-[6px] flex items-center justify-center bg-[#FAF5EC] text-[#BFA16A] border border-[#EADBCA] group-hover:bg-white group-hover:text-[#B89562] group-hover:border-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="pt-6 space-y-2">
                        <h3 class="font-playfair text-lg font-medium text-[#B89562] group-hover:text-white transition-colors">{{ $step['title'] ?? '' }}</h3>
                        <p class="font-inter text-xs leading-relaxed text-[#666461] group-hover:text-white/90 transition-colors">{{ $step['description'] ?? $step['text'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
