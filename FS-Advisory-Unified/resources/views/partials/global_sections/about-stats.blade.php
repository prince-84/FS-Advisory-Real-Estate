@php
    $statsBlock = $stats ?? (\App\Models\PageBlock::where('page_id', 'core-about')->where('section_key', 'stats')->first()?->content ?? []);
    $statsItems = $statsBlock['items'] ?? [
        ['label' => '10+', 'value' => 'Client First'],
        ['label' => '500+', 'value' => 'Families Advised'],
        ['label' => 'AED 1.2B+', 'value' => 'Transaction Value'],
        ['label' => '3', 'value' => 'Markets'],
    ];
@endphp

<section id="about-stats-global" class="w-full bg-white py-8 lg:py-12 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E8E3DA]">
            @foreach($statsItems as $index => $item)
                <div class="flex flex-col items-center justify-center text-center py-6 sm:py-8 md:py-4 px-4 sm:px-6 group cursor-pointer">
                    <span class="font-poppins text-3xl sm:text-4xl lg:text-[34px] font-bold text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors duration-300 mb-1">
                        {{ $item['label'] ?? '' }}
                    </span>
                    <span class="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-[#666461] transition-colors duration-300 whitespace-nowrap">
                        {{ $item['value'] ?? '' }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>
