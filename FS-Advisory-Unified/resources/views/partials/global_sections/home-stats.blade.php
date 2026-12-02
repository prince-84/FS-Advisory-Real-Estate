<!-- GLOBAL SECTION: STATS COUNTER BAR (EXACT 1:1 MATCH TO HOME PAGE) -->
@php
    $defaultHomeStats = [
        ['figure' => '500+', 'label' => '500+', 'text' => 'Families Advised', 'value' => 'Families Advised'],
        ['figure' => 'AED 1.2B+', 'label' => 'AED 1.2B+', 'text' => 'Transaction Value', 'value' => 'Transaction Value'],
        ['figure' => '100%', 'label' => '100%', 'text' => 'Client First Approach', 'value' => 'Client First Approach'],
        ['figure' => '10+', 'label' => '10+', 'text' => 'Years of Experience', 'value' => 'Years of Experience'],
    ];
    $homeStatsList = !empty($globalSection?->content['items']) && is_array($globalSection->content['items'])
        ? $globalSection->content['items']
        : $defaultHomeStats;
@endphp

<section class="w-full bg-white py-12 sm:py-16 lg:py-16 border-y border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E8E3DA]">
            @foreach($homeStatsList as $index => $item)
                @php
                    $fig = $item['figure'] ?? $item['label'] ?? '';
                    $lbl = $item['text'] ?? $item['value'] ?? '';
                    $alignClass = $index === 0 ? 'text-left pl-0 pr-4 sm:pr-6' : ($index === count($homeStatsList) - 1 ? 'text-right pr-0 pl-4 sm:pl-6' : 'text-center px-4 sm:px-6');
                @endphp
                <div class="flex flex-col items-center justify-center {{ $alignClass }} py-6 sm:py-8 md:py-4 group">
                    <span class="font-poppins text-3xl sm:text-4xl lg:text-[32px] font-bold text-[#1C1B1A] tracking-tight mb-1.5 transition-colors duration-300">
                        {{ $fig }}
                    </span>
                    <span class="font-poppins text-xs sm:text-sm lg:text-[16px] font-light text-[#7A756F] whitespace-nowrap">
                        {{ $lbl }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>
