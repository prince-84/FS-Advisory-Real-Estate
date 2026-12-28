@php
    $content = $globalSection?->content ?? [];
    $trustEyebrow = $content['eyebrow'] ?? $content['subtitle'] ?? 'Why Property Owners Trust Us';
    $trustHeading = $content['heading'] ?? $content['title'] ?? 'Every recommendation is independent, never commission driven.';
    $trustBody = $content['body'] ?? 'We don’t work for a developer or a listing — we work for you. Every option we bring you has been checked against the market, not just the brochure.';
    $trustBtnText = $content['buttonText'] ?? 'Book Strategy Session';
    $rawTrustImg = trim((string) ($content['image'] ?? ''));
    $trustImgSrc = $rawTrustImg !== '' ? (str_starts_with($rawTrustImg, 'http') ? $rawTrustImg : asset(ltrim($rawTrustImg, '/'))) : '';
    $trustStats = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
        ['figure' => '250+', 'label' => 'Properties Advised'],
        ['figure' => '98%', 'label' => 'Client Satisfaction'],
        ['figure' => '12+', 'label' => 'Combined Experience'],
    ];
    $trustWords = preg_split('/\s+/', trim(strip_tags($trustHeading)), -1, PREG_SPLIT_NO_EMPTY);
    $uid = 'gs-trust-' . ($globalSection?->id ?? rand(100, 999));
@endphp
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-3">
                    <span class="font-inter text-xs font-medium tracking-[0.15em] text-[#88857F] block">{{ $trustEyebrow }}</span>
                    <h2 id="{{ $uid }}" class="font-playfair text-3xl sm:text-4xl font-normal text-[#1C1B1A] leading-tight">
                        @foreach($trustWords as $tw)<span class="trust-word">{{ $tw }}</span>@if(!$loop->last) @endif @endforeach
                    </h2>
                    <script>
                        (function () {
                            const h2 = document.getElementById('{{ $uid }}');
                            if (!h2) return;
                            function colorTrustLines() {
                                const words = Array.from(h2.querySelectorAll('.trust-word'));
                                if (!words.length) return;
                                words.forEach(w => { w.style.color = ''; });
                                let lineIndex = 0;
                                let currentTop = words[0].offsetTop;
                                words.forEach(w => {
                                    if (Math.abs(w.offsetTop - currentTop) > 6) {
                                        lineIndex++;
                                        currentTop = w.offsetTop;
                                    }
                                    if (lineIndex >= 1) w.style.color = '#B89562';
                                });
                            }
                            colorTrustLines();
                            if (document.fonts && document.fonts.ready) document.fonts.ready.then(colorTrustLines);
                            window.addEventListener('resize', () => window.requestAnimationFrame(colorTrustLines));
                        })();
                    </script>
                    <p class="font-inter font-light text-sm sm:text-base text-[#666461] leading-relaxed">{{ $trustBody }}</p>
                </div>
                <div class="grid grid-cols-3 gap-6 py-4 border-y border-[#E8E3DA]">
                    @foreach($trustStats as $st)
                        <div>
                            <div class="font-playfair text-2xl sm:text-3xl font-normal text-[#B89562]">{{ $st['figure'] ?? $st['title'] ?? '' }}</div>
                            <div class="font-inter text-[11px] text-[#88857F] mt-1">{{ $st['label'] ?? $st['description'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
                <div>
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[4px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                        {{ $trustBtnText }}
                    </button>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="w-full h-[340px] sm:h-[400px] lg:h-[440px] rounded-[8px] overflow-hidden border border-[#E8E3DA] bg-[#F9F7F2] flex items-center justify-center">
                    @if($trustImgSrc !== '')
                        <img src="{{ $trustImgSrc }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt($trustImgSrc) }}" class="w-full h-full object-cover object-center" width="800" height="600" loading="lazy">
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
