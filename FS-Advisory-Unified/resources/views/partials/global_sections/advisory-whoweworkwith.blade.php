@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $clientsBlock = $clients ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-advisory')->where('section_key', 'clients')->first()?->content ?? []));
    $defaultClients = [
        ['title' => 'Families', 'icon' => 'families.png', 'desc' => 'Finding The Right Home In The Right Community.'],
        ['title' => 'Investors', 'icon' => 'investor.png', 'desc' => 'Building Wealth Through Strategic Real Estate Investments.'],
        ['title' => 'Global Clients', 'icon' => 'global.png', 'desc' => 'Cross-Border Advisory With Local Expertise You Can Trust.'],
    ];
    $clientItems = [];
    if (!empty($clientsBlock['items']) && is_array($clientsBlock['items'])) {
        foreach ($clientsBlock['items'] as $idx => $it) {
            $clientItems[] = [
                'title' => $it['title'] ?? $it['label'] ?? ($defaultClients[$idx]['title'] ?? ''),
                'icon'  => !empty($it['icon']) ? ltrim($it['icon'], '/') : (!empty($it['image']) ? ltrim($it['image'], '/') : ($defaultClients[$idx]['icon'] ?? 'families.png')),
                'desc'  => $it['text'] ?? $it['desc'] ?? $it['description'] ?? $it['value'] ?? ($defaultClients[$idx]['desc'] ?? ''),
            ];
        }
    } else {
        $clientItems = $defaultClients;
    }
    $sectionHeading = $clientsBlock['heading'] ?? $clientsBlock['title'] ?? 'Who We Work With';
@endphp

<section id="advisory-clients-global" class="w-full bg-[#F8F6F2] py-16 sm:py-20 lg:py-24 border-t border-[#E8E3DA]">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-12 lg:space-y-16">
        <div class="text-center">
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[48px] font-normal text-[#1C1B1A] tracking-normal">
                {{ $sectionHeading }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($clientItems as $item)
                <div class="bg-white border border-[#E8E3DA]/80 p-8 sm:p-10 lg:p-12 rounded-[6px] flex flex-col items-center text-center h-full hover:shadow-md hover:border-[#BFA16A]/50 transition-all duration-300 group cursor-pointer" onclick="window.openBookingModal()">
                    <div class="w-14 h-14 rounded-[6px] bg-[#BFA16A] flex items-center justify-center mb-6 shrink-0 transition-transform duration-300 group-hover:scale-105 shadow-sm">
                        <img src="{{ asset($item['icon']) }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($item['icon'])) }}" class="w-7 h-7 object-contain brightness-0 invert" width="64" height="64" loading="lazy">
                    </div>
                    <h3 class="font-poppins font-bold text-lg sm:text-xl text-[#1C1B1A] mb-3">
                        {{ $item['title'] }}
                    </h3>
                    <p class="font-poppins font-light text-xs sm:text-sm text-[#858585] leading-relaxed max-w-[260px] mx-auto tracking-[0.02em]">
                        {{ $item['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
