@php
    $content = $globalSection?->content ?? [];
    $pillarItems = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
        ['title' => 'No Sales Pressure', 'description' => 'We advise, we don’t push'],
        ['title' => 'Verified Options Only', 'description' => 'Every detail is checked'],
        ['title' => 'Ongoing Support', 'description' => 'We stay with you post-completion'],
    ];
@endphp
<section class="w-full bg-white py-14 sm:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            @foreach($pillarItems as $pIdx => $pil)
                <div class="space-y-3 flex flex-col items-center">
                    <div class="text-[#BFA16A] flex items-center justify-center">
                        @if($pIdx === 0)
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8M14 7h7v7"/></svg>
                        @elseif($pIdx === 1)
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 6-8 12L4 9l8-6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 9h16"/></svg>
                        @endif
                    </div>
                    <h3 class="font-playfair text-xl font-medium text-[#B89562]">{{ $pil['title'] ?? '' }}</h3>
                    <p class="font-inter text-xs text-[#88857F]">{{ $pil['description'] ?? $pil['text'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
