<!-- GLOBAL SECTION: CORE VALUES (EXACT 1:1 MATCH TO ABOUT PAGE) -->
@php
    $defaultValueItems = [
        ['title' => 'CLIENT FIRST', 'label' => 'CLIENT FIRST', 'text' => 'Your goals come before everything else.', 'value' => 'Your goals come before everything else.', 'icon' => 'client.png'],
        ['title' => 'INTEGRITY', 'label' => 'INTEGRITY', 'text' => 'Independent advice you can trust.', 'value' => 'Independent advice you can trust.', 'icon' => 'integrity.png'],
        ['title' => 'EXCELLENCE', 'label' => 'EXCELLENCE', 'text' => 'We set high standards in everything we do.', 'value' => 'We set high standards in everything we do.', 'icon' => 'excellence.png'],
        ['title' => 'LONG-TERM THINKING', 'label' => 'LONG-TERM THINKING', 'text' => 'We build relationships that last.', 'value' => 'We build relationships that last.', 'icon' => 'long term.png'],
    ];
    $valueCards = !empty($globalSection?->content['items']) && is_array($globalSection->content['items']) 
        ? $globalSection->content['items'] 
        : $defaultValueItems;
    $fallbackValueIcons = ['client.png', 'integrity.png', 'excellence.png', 'long term.png'];
@endphp

<section class="w-full bg-white py-16 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-10 sm:space-y-12">
        <!-- Left-Aligned Header -->
        <div class="space-y-3">
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-[40px] font-normal text-[#1C1B1A] uppercase tracking-wider">
                {{ $globalSection?->content['heading'] ?? $globalSection?->content['title'] ?? 'OUR VALUES' }}
            </h2>
            <p class="font-poppins text-xs sm:text-sm lg:text-[14px] font-light text-[#666461] max-w-2xl leading-relaxed">
                {{ $globalSection?->content['body'] ?? 'Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.' }}
            </p>
        </div>

        <!-- 4 White Cards with Icon Box & Gold Titles -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @foreach($valueCards as $vIdx => $vItem)
                @php
                    $vTitle = trim(strip_tags($vItem['title'] ?? $vItem['label'] ?? ''));
                    $vText = trim(strip_tags($vItem['text'] ?? $vItem['description'] ?? $vItem['value'] ?? ''));
                    $vIcon = ltrim($vItem['icon'] ?? ($fallbackValueIcons[$vIdx] ?? 'client.png'), '/');
                @endphp
                <div class="bg-white hover:bg-[#F9F7F2] transition-colors duration-300 border border-[#E8E3DA] p-6 sm:p-7 lg:p-8 rounded-[8px] cursor-pointer flex flex-col justify-start h-full group shadow-[0_2px_15px_rgba(0,0,0,0.02)]">
                    <div class="w-14 h-14 rounded-[8px] bg-[#F5F1E8] flex items-center justify-center mb-6 shrink-0">
                        <img src="{{ asset($vIcon) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($vIcon)) }}" class="w-7 h-7 object-contain" width="64" height="64" loading="lazy">
                    </div>
                    <h3 class="font-cinzel text-lg sm:text-xl lg:text-[20px] font-normal text-[#BFA16A] mb-2.5 leading-tight uppercase">
                        {{ $vTitle }}
                    </h3>
                    <p class="font-poppins text-xs sm:text-[13.5px] text-[#666461] font-light leading-relaxed">
                        {{ $vText }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
