@php
    $promptContent = $promptBlock ?? [];
    $promptTitle = trim(strip_tags($promptContent['heading'] ?? $promptContent['title'] ?? 'Prompt consultation'));
    $promptBody = trim(strip_tags($promptContent['subtitle'] ?? $promptContent['body'] ?? 'Fill in the form and our agent will contact you shortly.'));
    $promptBtnText = trim(strip_tags($promptContent['buttonText'] ?? 'Enquire now'));
    $promptBtnUrl = trim((string) ($promptContent['buttonUrl'] ?? '#booking-modal'));
@endphp

<section id="prompt-consultation" class="relative w-full bg-gradient-to-r from-[#B89562] via-[#C5A47E] to-[#9E8250] text-white py-14 sm:py-16 lg:py-20 overflow-hidden border-y border-[#B89562]/40">
    <!-- Subtle Dubai Skyline Line-Art (Right Side) -->
    <div class="absolute inset-y-0 right-0 w-full md:w-[60%] lg:w-[52%] pointer-events-none flex items-end justify-end opacity-25">
        <svg viewBox="0 0 680 240" class="w-full h-full max-h-[240px]" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMaxYMax meet">
            <g stroke="#FFFFFF" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round">
                <!-- Left Towers -->
                <rect x="40" y="135" width="34" height="105" />
                <line x1="48" y1="145" x2="48" y2="230" opacity="0.5"/>
                <line x1="57" y1="145" x2="57" y2="230" opacity="0.5"/>
                <line x1="66" y1="145" x2="66" y2="230" opacity="0.5"/>

                <path d="M92 240 V110 L108 98 L124 110 V240" />
                <line x1="108" y1="98" x2="108" y2="240" opacity="0.5"/>

                <!-- Burj Al Arab Silhouette -->
                <path d="M150 240 V92 Q200 135 190 240" />
                <line x1="150" y1="80" x2="150" y2="240" />
                <line x1="150" y1="120" x2="180" y2="120" opacity="0.5"/>
                <line x1="150" y1="150" x2="186" y2="150" opacity="0.5"/>
                <line x1="150" y1="180" x2="189" y2="180" opacity="0.5"/>

                <!-- Mid-Rise Skyline -->
                <rect x="215" y="145" width="42" height="95" />
                <path d="M268 240 V120 L292 108 V240" />

                <!-- Burj Khalifa Centerpiece -->
                <path d="M350 240 V165 L358 165 V125 L366 125 V88 L373 88 V52 L378 52 V14 L382 14 V52 L387 52 V88 L394 88 V125 L402 125 V165 L410 165 V240" />
                <line x1="380" y1="14" x2="380" y2="240" opacity="0.6"/>

                <!-- Modern Angled Tower -->
                <path d="M435 240 V95 L468 78 V240" />
                <line x1="448" y1="88" x2="448" y2="240" opacity="0.5"/>
                <line x1="458" y1="83" x2="458" y2="240" opacity="0.5"/>

                <!-- Atlantis / Arch Resort Silhouette -->
                <path d="M495 240 V142 H525 V124 H545 V142 H560 V118 C560 105 588 105 588 118 V142 H603 V124 H623 V142 H655 V240" />
                <path d="M562 240 V182 C562 166 586 166 586 182 V240" />
                <line x1="495" y1="170" x2="655" y2="170" opacity="0.45"/>
            </g>
        </svg>
    </div>

    <!-- Subtle Left Gold Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#9E8250]/85 via-[#B89562]/60 to-transparent pointer-events-none"></div>

    <!-- Content Container -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-xl space-y-4">
            <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-normal text-white leading-tight">
                {{ $promptTitle }}
            </h2>

            @if(!empty($promptBody))
                <p class="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-white/90 leading-relaxed">
                    {{ $promptBody }}
                </p>
            @endif

            <div class="pt-3">
                @if(empty($promptBtnUrl) || $promptBtnUrl === '#booking-modal')
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-8 py-3.5 rounded-[4px] bg-white text-[#B89562] hover:bg-[#FAF8F5] shadow-md font-inter font-semibold text-xs sm:text-[13px] tracking-[0.15em] uppercase transition-all duration-300 cursor-pointer">
                        {{ $promptBtnText }}
                    </button>
                @else
                    <a href="{{ url($promptBtnUrl) }}"
                        class="inline-block px-8 py-3.5 rounded-[4px] bg-white text-[#B89562] hover:bg-[#FAF8F5] shadow-md font-inter font-semibold text-xs sm:text-[13px] tracking-[0.15em] uppercase transition-all duration-300">
                        {{ $promptBtnText }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
