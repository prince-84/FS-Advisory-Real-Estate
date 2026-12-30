@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Price per Sq Ft Calculator';
    $subtitle = $secData['subtitle'] ?? 'DLD AREA MEDIAN & USABLE AREA CHECKER';
    $intro = $secData['body'] ?? 'Calculate headline and usable price per sq ft, compare against DLD area medians, and see if a property is fairly priced or overpriced.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'psf_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Hello FS Advisory, I would like a free Dubai price per sq ft check.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-price-per-sqft-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">

        <div class="max-w-3xl mb-8 space-y-2 print:hidden">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">
                {{ $heading }} <span class="text-[#C5A47E]">{{ $todayLabel }}</span>
            </h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">
                {!! str_contains($intro, '<') ? $intro : e($intro) !!}
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- LEFT: FORM -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 print:hidden">
                <!-- 3 Mode Tabs -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2" role="tablist">
                    <button type="button" id="{{ $uid }}_tab_1" class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#1C1B1A] text-white border-[#1C1B1A]">
                        1. Check a Property
                    </button>
                    <button type="button" id="{{ $uid }}_tab_2" class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]">
                        2. Compare Two Properties
                    </button>
                    <button type="button" id="{{ $uid }}_tab_3" class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]">
                        3. Budget to Size
                    </button>
                </div>

                <form id="{{ $uid }}_form" novalidate class="space-y-4">
                    <!-- MODE 1 -->
                    <div id="{{ $uid }}_m1_fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="{{ $uid }}_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                1. Property price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_price" placeholder="e.g. 1,100,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_err_price" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="{{ $uid }}_size" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    2. Size <span class="text-red-500">*</span>
                                </label>
                                <input type="text" inputmode="decimal" id="{{ $uid }}_size" placeholder="e.g. 750"
                                    class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A]">
                                <p id="{{ $uid }}_err_size" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_unit" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    3. Unit
                                </label>
                                <select id="{{ $uid }}_unit" class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                    <option value="sqft">Sq Ft</option>
                                    <option value="sqm">Sq M</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="{{ $uid }}_size_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                4. Size type
                            </label>
                            <select id="{{ $uid }}_size_type" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="bua">Built-up area (BUA)</option>
                                <option value="suite">Suite (internal) area</option>
                                <option value="plot">Plot area (villa)</option>
                            </select>
                        </div>

                        <div>
                            <label for="{{ $uid }}_balcony" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                5. Balcony / terrace area (sq ft)
                            </label>
                            <input type="text" inputmode="decimal" id="{{ $uid }}_balcony" value="0" placeholder="e.g. 60"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_area" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                6. Area to compare
                            </label>
                            <select id="{{ $uid }}_area" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="citywide">Dubai citywide</option>
                                <option value="jvc">JVC</option>
                                <option value="arjan">Arjan</option>
                                <option value="business_bay">Business Bay</option>
                                <option value="other">Other (manual median)</option>
                            </select>
                        </div>

                        <div>
                            <label for="{{ $uid }}_status" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                7. Ready or Off-plan
                            </label>
                            <select id="{{ $uid }}_status" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="all">All registered sales</option>
                                <option value="ready">Ready</option>
                                <option value="offplan">Off-plan</option>
                            </select>
                        </div>

                        <div id="{{ $uid }}_manual_med_wrap" class="hidden sm:col-span-2">
                            <label for="{{ $uid }}_manual_med" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                8. Manual area median (AED / sq ft) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_manual_med" placeholder="e.g. 1,500"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_err_manual_med" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_service_charge" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                9. Service charge (AED / sq ft / yr)
                            </label>
                            <input type="text" inputmode="decimal" id="{{ $uid }}_service_charge" placeholder="Optional, e.g. 15"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_annual_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                10. Annual rent (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_annual_rent" placeholder="For gross yield"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_dld_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                DLD fee (%)
                            </label>
                            <input type="number" step="0.1" min="0" max="10" id="{{ $uid }}_dld_pct" value="4"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_comm_vat_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Agency + VAT (%)
                            </label>
                            <input type="number" step="0.05" min="0" max="10" id="{{ $uid }}_comm_vat_pct" value="2.1"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_currency" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                11. Currency
                            </label>
                            <select id="{{ $uid }}_currency" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="AED">AED</option>
                                <option value="USD">USD</option>
                                <option value="GBP">GBP</option>
                                <option value="PKR">PKR</option>
                                <option value="INR">INR</option>
                            </select>
                        </div>

                        <div id="{{ $uid }}_fx_wrap" class="hidden grid grid-cols-2 gap-2">
                            <div>
                                <label for="{{ $uid }}_fx_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Rate (1 AED=?)</label>
                                <input type="number" step="any" min="0" id="{{ $uid }}_fx_rate" placeholder="e.g. 0.272" class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm">
                            </div>
                            <div>
                                <label for="{{ $uid }}_fx_date" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Rate date</label>
                                <input type="date" id="{{ $uid }}_fx_date" class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- MODE 2: COMPARE TWO PROPERTIES -->
                    <div id="{{ $uid }}_m2_fields" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] space-y-3">
                            <p class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Property A</p>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Price (AED) *</label>
                                <input type="text" inputmode="numeric" id="{{ $uid }}_a_price" placeholder="e.g. 900,000" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Size (sq ft) *</label>
                                <input type="text" inputmode="decimal" id="{{ $uid }}_a_size" placeholder="e.g. 700" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Balcony (sq ft)</label>
                                <input type="text" inputmode="decimal" id="{{ $uid }}_a_balcony" value="0" placeholder="e.g. 50" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                        </div>

                        <div class="p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] space-y-3">
                            <p class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Property B</p>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Price (AED) *</label>
                                <input type="text" inputmode="numeric" id="{{ $uid }}_b_price" placeholder="e.g. 1,050,000" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Size (sq ft) *</label>
                                <input type="text" inputmode="decimal" id="{{ $uid }}_b_size" placeholder="e.g. 800" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Balcony (sq ft)</label>
                                <input type="text" inputmode="decimal" id="{{ $uid }}_b_balcony" value="0" placeholder="e.g. 80" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                        </div>
                        <p id="{{ $uid }}_err_m2" class="hidden sm:col-span-2 text-[11px] text-red-600 font-inter"></p>
                    </div>

                    <!-- MODE 3: BUDGET TO SIZE -->
                    <div id="{{ $uid }}_m3_fields" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="{{ $uid }}_m3_budget" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Budget (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_m3_budget" placeholder="e.g. 2,000,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_err_m3_budget" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>
                        <div>
                            <label for="{{ $uid }}_m3_area" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Pre-fill from area median
                            </label>
                            <select id="{{ $uid }}_m3_area" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="">Custom target price</option>
                                <option value="1405">Dubai citywide Ready (AED 1,405)</option>
                                <option value="1750">Dubai citywide Off-plan (AED 1,750)</option>
                                <option value="1480">JVC All (AED 1,480)</option>
                                <option value="1309">JVC Ready (AED 1,309)</option>
                                <option value="1576">JVC Off-plan (AED 1,576)</option>
                                <option value="1582">Arjan All (AED 1,582)</option>
                                <option value="1376">Arjan Ready (AED 1,376)</option>
                                <option value="1680">Arjan Off-plan (AED 1,680)</option>
                                <option value="2432">Business Bay All (AED 2,432)</option>
                                <option value="1872">Business Bay Ready (AED 1,872)</option>
                                <option value="2702">Business Bay Off-plan (AED 2,702)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="{{ $uid }}_m3_target" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Target price per sq ft (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_m3_target" placeholder="e.g. 1,600"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_err_m3_target" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                            Check price per sq ft
                        </button>
                    </div>
                </form>

                <!-- DLD Benchmark Reference Table -->
                <div class="pt-3 border-t border-[#E8E3DA] text-[11px] font-inter text-[#4A4843]">
                    <p class="font-semibold text-[#1C1B1A] mb-1.5">DLD Registered Median Benchmarks (AED / sq ft):</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <div class="p-2 bg-[#FAF8F5] rounded"><strong>Citywide:</strong> Ready 1,405 · Off-plan 1,750</div>
                        <div class="p-2 bg-[#FAF8F5] rounded"><strong>JVC:</strong> All 1,480 · Ready 1,309 · Off-plan 1,576</div>
                        <div class="p-2 bg-[#FAF8F5] rounded"><strong>Arjan:</strong> All 1,582 · Ready 1,376 · Off-plan 1,680</div>
                        <div class="p-2 bg-[#FAF8F5] rounded"><strong>Business Bay:</strong> All 2,432 · Ready 1,872 · Off-plan 2,702</div>
                    </div>
                    <p class="mt-1.5 text-[#858585]">Benchmarks updated: {{ $todayLabel }} (Nov 2025 – Nov 2026 DLD dataset).</p>
                </div>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4 lg:sticky lg:top-24 print:border-0 print:shadow-none" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Price per Sq Ft Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Instant Check</span>
                </div>

                <div id="{{ $uid }}_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter price and size to check fair value</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        See headline price per sq ft, usable internal price per sq ft, DLD median comparison, and all-in cost per sq ft.
                    </p>
                </div>

                <div id="{{ $uid }}_result_body" class="hidden space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p id="{{ $uid }}_headline_label" class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#858585]"></p>
                        <p id="{{ $uid }}_headline_value" class="font-playfair text-3xl sm:text-4xl font-semibold text-[#1C1B1A] mt-1"></p>
                        <p id="{{ $uid }}_verdict_line" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1.5"></p>
                    </div>

                    <div id="{{ $uid }}_rows" class="divide-y divide-[#E8E3DA]"></div>
                    <div id="{{ $uid }}_warnings" class="space-y-2"></div>

                    <div class="print:hidden">
                        <button type="button" id="{{ $uid }}_print_btn"
                            class="w-full py-2.5 px-4 rounded-[6px] bg-white border border-[#1C1B1A] hover:bg-[#FAF8F5] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase transition cursor-pointer">
                            Print / Save Result
                        </button>
                    </div>
                </div>

                <div class="print:hidden">
                    @include('partials.global_sections.calculator-action-buttons', [
                        'waId' => $uid . '_wa_btn',
                        'waHref' => $defaultWa,
                        'waLabel' => 'WhatsApp Free Price Check',
                    ])
                </div>

                <p class="font-inter text-[11px] text-[#858585]">
                    Area median is a guide, not a valuation. Floor, view, layout, age and condition move the price of one unit.
                </p>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const uid = @json($uid);
    const waNumber = '971524474422';
    const el = (s) => document.getElementById(`${uid}_${s}`);
    let activeMode = 1;

    const MEDIANS = {
        citywide: { all: 1405, ready: 1405, offplan: 1750 },
        jvc: { all: 1480, ready: 1309, offplan: 1576 },
        arjan: { all: 1582, ready: 1376, offplan: 1680 },
        business_bay: { all: 2432, ready: 1872, offplan: 2702 },
    };

    function parseNum(str) {
        if (str === null || str === undefined) return NaN;
        const c = String(str).replace(/,/g, '').replace(/\s+/g, '').trim();
        return c === '' ? NaN : Number(c);
    }

    function fmtAed(n) {
        const r = Math.round(n);
        return (r < 0 ? '-AED ' : 'AED ') + Math.abs(r).toLocaleString('en-US');
    }

    function switchMode(m) {
        activeMode = m;
        [1, 2, 3].forEach((i) => {
            const btn = el(`tab_${i}`);
            const on = i === m;
            btn.className = `py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer ${on ? 'bg-[#1C1B1A] text-white border-[#1C1B1A]' : 'bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]'}`;
            el(`m${i}_fields`).classList.toggle('hidden', !on);
        });
        el('placeholder').classList.remove('hidden');
        el('result_body').classList.add('hidden');
    }

    [1, 2, 3].forEach((i) => el(`tab_${i}`).addEventListener('click', () => switchMode(i)));
    el('area').addEventListener('change', (e) => el('manual_med_wrap').classList.toggle('hidden', e.target.value !== 'other'));
    el('currency').addEventListener('change', (e) => el('fx_wrap').classList.toggle('hidden', e.target.value === 'AED'));
    el('m3_area').addEventListener('change', (e) => { if (e.target.value) el('m3_target').value = e.target.value; });
    el('print_btn').addEventListener('click', () => window.print());

    function clearErrors() {
        document.querySelectorAll(`[id^="${uid}_err_"]`).forEach((p) => { p.textContent = ''; p.classList.add('hidden'); });
    }
    function setError(suffix, msg) {
        const p = el(`err_${suffix}`);
        if (p) { p.textContent = msg; p.classList.remove('hidden'); }
    }

    el('form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearErrors();

        const rows = [];
        const warnings = [];
        let waText = '';

        if (activeMode === 1) {
            const price = parseNum(el('price').value);
            const rawSize = parseNum(el('size').value);
            const unit = el('unit').value;
            const sizeSqFt = unit === 'sqm' ? rawSize * 10.7639 : rawSize;
            const sizeType = el('size_type').value;
            const balcony = Math.max(0, parseNum(el('balcony').value) || 0);
            const area = el('area').value;
            const status = el('status').value;
            const manualMed = parseNum(el('manual_med').value);
            const serviceRate = parseNum(el('service_charge').value) || 0;
            const annualRent = parseNum(el('annual_rent').value) || 0;
            const dldPct = parseFloat(el('dld_pct').value) || 4;
            const commVatPct = parseFloat(el('comm_vat_pct').value) || 2.1;

            let valid = true;
            if (!(price > 0)) { setError('price', 'Enter a property price above 0.'); valid = false; }
            if (!(rawSize > 0)) { setError('size', 'Enter a size above 0.'); valid = false; }
            if (area === 'other' && !(manualMed > 0)) { setError('manual_med', 'Enter manual area median above 0.'); valid = false; }
            if (!valid) return;

            if (sizeType === 'suite') warnings.push('Suite area is smaller than built-up area, so per sq ft looks higher. Compare like with like.');
            if (sizeType === 'plot') warnings.push('For villas, per sq ft on plot area and built-up area are different numbers. Check both.');

            const psf = price / sizeSqFt;
            const psm = psf * 10.7639;
            const usableSqFt = sizeSqFt - balcony;
            const usablePsf = (balcony > 0 && usableSqFt > 0) ? (price / usableSqFt) : psf;
            const median = area === 'other' ? manualMed : MEDIANS[area][status];
            const pctDiff = ((psf - median) / median) * 100;

            let verdict = 'Around area median';
            if (pctDiff < -5) verdict = 'Below area median';
            else if (pctDiff > 15) verdict = 'Well above area median — ask why';
            else if (pctDiff > 5) verdict = 'Above area median';

            const fairPrice = median * sizeSqFt;
            const diffAed = price - fairPrice;
            const allInPsf = price * (1 + (dldPct + commVatPct) / 100) / sizeSqFt;

            const curr = el('currency').value;
            const fxRate = parseFloat(el('fx_rate').value) || 0;
            const fxDate = el('fx_date').value;
            const fxSuffix = (curr !== 'AED' && fxRate > 0) ? ` (${curr} ${Math.round(psf * fxRate).toLocaleString('en-US')}/sq ft${fxDate ? ' on ' + fxDate : ''})` : '';

            el('headline_label').textContent = 'Headline Price per Sq Ft';
            el('headline_value').textContent = `${fmtAed(psf)} / sq ft${fxSuffix}`;
            el('verdict_line').textContent = `${verdict} (${Math.abs(pctDiff).toFixed(1)}% ${pctDiff >= 0 ? 'above' : 'below'} median)`;

            rows.push({ label: 'Price per sq m', value: `${fmtAed(psm)} / sq m` });
            if (balcony > 0) rows.push({ label: 'Usable area price per sq ft (excl. balcony)', value: `${fmtAed(usablePsf)} / sq ft`, bold: true });
            rows.push({ label: 'Area median per sq ft', value: `${fmtAed(median)} / sq ft` });
            rows.push({ label: 'Fair price at area median', value: fmtAed(fairPrice) });
            rows.push({ label: 'Difference vs area median', value: `${fmtAed(Math.abs(diffAed))} ${diffAed >= 0 ? 'above' : 'below'} area median price`, bold: true });
            rows.push({ label: `All-in cost per sq ft (+${(dldPct + commVatPct).toFixed(1)}%)`, value: `${fmtAed(allInPsf)} / sq ft` });
            if (serviceRate > 0) rows.push({ label: 'Annual service charge', value: fmtAed(serviceRate * sizeSqFt) });
            if (annualRent > 0) rows.push({ label: 'Gross rental yield', value: `${((annualRent / price) * 100).toFixed(2)}%` });

            waText = `Hello FS Advisory, Dubai Price per Sq Ft Check: Price ${fmtAed(price)}, Size ${Math.round(sizeSqFt)} sq ft, Headline ${fmtAed(psf)}/sq ft, Verdict: ${verdict}. Page: ${window.location.href}`;
        } else if (activeMode === 2) {
            const ap = parseNum(el('a_price').value), as = parseNum(el('a_size').value), ab = Math.max(0, parseNum(el('a_balcony').value) || 0);
            const bp = parseNum(el('b_price').value), bs = parseNum(el('b_size').value), bb = Math.max(0, parseNum(el('b_balcony').value) || 0);
            if (!(ap > 0 && as > 0 && bp > 0 && bs > 0 && as > ab && bs > bb)) {
                setError('m2', 'Enter valid positive prices and sizes (size must exceed balcony) for both properties.');
                return;
            }
            const aHead = ap / as, aUse = ap / (as - ab);
            const bHead = bp / bs, bUse = bp / (bs - bb);
            const cheaperUse = aUse <= bUse ? 'Property A' : 'Property B';
            const diffUse = Math.abs(aUse - bUse);
            if ((aHead < bHead && aUse > bUse) || (bHead < aHead && bUse > aUse)) {
                const cheaperHead = aHead < bHead ? 'Property A' : 'Property B';
                warnings.push(`${cheaperHead} looks cheaper on total area but costs more per usable sq ft.`);
            }
            el('headline_label').textContent = 'Usable Area Comparison';
            el('headline_value').textContent = `${cheaperUse} is cheaper`;
            el('verdict_line').textContent = `Usable difference: ${fmtAed(diffUse)} / sq ft`;
            rows.push({ label: 'Property A headline / usable per sq ft', value: `${fmtAed(aHead)} / ${fmtAed(aUse)}` });
            rows.push({ label: 'Property B headline / usable per sq ft', value: `${fmtAed(bHead)} / ${fmtAed(bUse)}` });
            rows.push({ label: 'Difference on A usable size', value: fmtAed(diffUse * (as - ab)), bold: true });
            waText = `Hello FS Advisory, Property Comparison: A ${fmtAed(aUse)}/sq ft usable vs B ${fmtAed(bUse)}/sq ft usable (${cheaperUse} cheaper by ${fmtAed(diffUse)}/sq ft). Page: ${window.location.href}`;
        } else {
            const budget = parseNum(el('m3_budget').value);
            const target = parseNum(el('m3_target').value);
            if (!(budget > 0)) { setError('m3_budget', 'Enter a budget above 0.'); return; }
            if (!(target > 0)) { setError('m3_target', 'Enter a target price per sq ft above 0.'); return; }
            const grossSize = budget / target;
            const allInSize = (budget / 1.061) / target;
            el('headline_label').textContent = 'Estimated Size Within Budget';
            el('headline_value').textContent = `${Math.round(grossSize).toLocaleString('en-US')} sq ft`;
            el('verdict_line').textContent = `With all-in fees (+6.1%): ${Math.round(allInSize).toLocaleString('en-US')} sq ft`;
            rows.push({ label: 'Property budget', value: fmtAed(budget) });
            rows.push({ label: 'Target price per sq ft', value: fmtAed(target) });
            rows.push({ label: 'Size at property price', value: `${Math.round(grossSize).toLocaleString('en-US')} sq ft` });
            rows.push({ label: 'Size with all-in buying costs (1.061x)', value: `${Math.round(allInSize).toLocaleString('en-US')} sq ft`, bold: true });
            waText = `Hello FS Advisory, Budget to Size Check: Budget ${fmtAed(budget)}, Target ${fmtAed(target)}/sq ft -> ${Math.round(grossSize)} sq ft (${Math.round(allInSize)} sq ft all-in). Page: ${window.location.href}`;
        }

        const rowsBox = el('rows');
        rowsBox.innerHTML = '';
        rows.forEach((r) => {
            const div = document.createElement('div');
            div.className = 'py-2 flex items-center justify-between gap-4';
            div.innerHTML = `<span class="text-xs font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#4A4843]'}">${r.label}</span><span class="text-xs sm:text-sm font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#1C1B1A]'}">${r.value}</span>`;
            rowsBox.appendChild(div);
        });
        el('warnings').innerHTML = warnings.map(w => `<div class="text-xs font-inter bg-[#FDF6E3] border border-[#E8D5B5] text-[#5C4410] rounded-[6px] px-3 py-2">${w}</div>`).join('');
        const waBtn = el('wa_btn');
        if (waBtn) waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(waText)}`;

        el('placeholder').classList.add('hidden');
        el('result_body').classList.remove('hidden');
        if (window.innerWidth < 1024) el('result_panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
})();
</script>

