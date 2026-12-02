@php
    $secContent = !empty($globalSection?->content) ? $globalSection->content : (!empty($globalSection?->effective_content) ? $globalSection->effective_content : null);
    $offplanBlock = $offplan ?? ($secContent ?: (\App\Models\PageBlock::where('page_id', 'core-home')->where('section_key', 'offplan')->first()?->content ?? []));
@endphp

<section id="off-plan-properties" class="w-full bg-white py-16 lg:py-24 overflow-hidden border-t border-[#E8E3DA]">
    <div class="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <div class="space-y-10 sm:space-y-12 max-w-[1280px]">
            @if(!empty($offplanBlock['body']))
                <div class="rich-text-content max-w-none">
                    {!! $offplanBlock['body'] !!}
                </div>
            @else
                <!-- Section 1: Overview -->
                <div class="space-y-4">
                    <h2 class="font-inter font-semibold text-2xl sm:text-[28px] lg:text-[32px] text-[#1C1B1A] leading-tight tracking-tight">
                        {{ $offplanBlock['title'] ?? 'Off-Plan Properties in Dubai' }}
                    </h2>
                    <div class="space-y-4 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                        <p>
                            Off-plan property in Dubai refers to the purchase of a new home directly from the developer
                            before construction is complete, typically at a launch price and with a flexible, staged payment
                            plan. It has become the most widely used route into the Dubai real estate market, accounting for
                            roughly three-quarters of all transactions in the emirate.
                        </p>
                        <p>
                            We list more than 2,000 live off-plan projects from Dubai's leading developers,
                            complete with verified pricing, detailed payment plans, and floor plans, giving investors a
                            single, reliable source to research and compare opportunities across the city.
                        </p>
                    </div>
                </div>

                <!-- Section 2: Why Buy -->
                <div class="space-y-4">
                    <h3 class="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                        Why Buy Off-Plan Property in Dubai?
                    </h3>
                    <p class="font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                        Off-plan is the preferred entry point for most investors because it brings together several distinct
                        advantages in a single transaction:
                    </p>
                    <ul class="list-disc pl-5 sm:pl-6 space-y-2.5 font-inter font-light text-[15px] sm:text-base leading-[1.8] text-[#2C2A29]">
                        <li><strong>Lower entry price.</strong> Off-plan units are typically priced below comparable ready properties.</li>
                        <li><strong>Staged payments.</strong> Pay in instalments spread across the construction period.</li>
                        <li><strong>Favourable tax environment.</strong> Zero property tax, zero capital gains tax, zero rental income tax.</li>
                        <li><strong>Golden Visa eligibility.</strong> Properties of AED 2M+ qualify for the 10-year UAE Golden Visa.</li>
                        <li><strong>Escrow-protected payments.</strong> Regulated by the Dubai Land Department (DLD).</li>
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>
