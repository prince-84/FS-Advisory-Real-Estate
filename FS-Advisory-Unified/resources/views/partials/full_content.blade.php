@php
    $fullContent = $fullContent ?? ($blocks['FullContentSection'] ?? $blocks['page-fullcontent'] ?? $blocks['block-' . ($page->slug ?? '') . '-fullcontent'] ?? []);
    $fcBody = $fullContent['body'] ?? '';
    $fcHeading = trim(strip_tags($fullContent['heading'] ?? $fullContent['title'] ?? ''));
    $fcSubtitle = trim(strip_tags($fullContent['subtitle'] ?? ''));
@endphp

@if(!empty($fcBody))
    <!-- FULL IN-DEPTH CONTENT SECTION (CMS DRIVEN) -->
    <section class="w-full bg-white py-16 lg:py-24 overflow-hidden border-t border-[#E8E3DA]">
        <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <div class="space-y-8 max-w-[1280px]">
                @if(!empty($fcHeading))
                    <div class="space-y-2">
                        @if(!empty($fcSubtitle))
                            <span class="font-inter text-xs sm:text-sm font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                                {{ $fcSubtitle }}
                            </span>
                        @endif
                        <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.18] tracking-normal text-[#1C1B1A]">
                            {{ $fcHeading }}
                        </h2>
                    </div>
                @endif
                <div class="rich-text-content max-w-none">
                    {!! $fcBody !!}
                </div>
            </div>
        </div>
    </section>
@endif

