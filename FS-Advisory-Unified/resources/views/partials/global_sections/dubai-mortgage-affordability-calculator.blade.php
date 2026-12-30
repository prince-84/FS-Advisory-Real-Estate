@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Mortgage Affordability Calculator';
    $subtitle = $secData['subtitle'] ?? 'UAE CENTRAL BANK LIMITS & CASH NEEDED';
    $intro = $secData['body'] ?? 'Calculate your maximum loan, maximum home price, required down payment, DLD and closing fees, and the exact limit holding your borrowing back.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'mac_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Hello FS Advisory, I would like a free Dubai mortgage affordability check.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-mortgage-affordability-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">

        <!-- Section Header -->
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
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm print:hidden">
                <!-- 3 Mode Tabs -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mb-6" role="tablist">
                    <button type="button" id="{{ $uid }}_tab_1" class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#1C1B1A] text-white border-[#1C1B1A]">
                        1. How Much Can I Borrow
                    </button>
                    <button type="button" id="{{ $uid }}_tab_2" class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]">
                        2. Salary Needed for a Home
                    </button>
                    <button type="button" id="{{ $uid }}_tab_3" class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]">
                        3. Cash I Have
                    </button>
                </div>

                <form id="{{ $uid }}_form" novalidate class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Buyer Type (All modes) -->
                        <div class="sm:col-span-2">
                            <label for="{{ $uid }}_buyer_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Buyer type
                            </label>
                            <select id="{{ $uid }}_buyer_type" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="expat_first">Expatriate resident — first home</option>
                                <option value="uae_first">UAE national — first home</option>
                                <option value="expat_second">Expatriate resident — second or investment home</option>
                                <option value="uae_second">UAE national — second or investment home</option>
                                <option value="offplan">Off-plan purchase</option>
                                <option value="non_resident">Non-resident (planning)</option>
                            </select>
                            <p id="{{ $uid }}_ltv_hint" class="text-[11px] text-[#858585] mt-1 font-inter"></p>
                        </div>

                        <!-- Non-resident editable LTV -->
                        <div id="{{ $uid }}_nr_ltv_wrap" class="hidden sm:col-span-2 p-3 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px]">
                            <label for="{{ $uid }}_nr_ltv" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1">
                                Non-resident planning LTV (50%–65%)
                            </label>
                            <input type="number" min="50" max="65" step="1" id="{{ $uid }}_nr_ltv" value="60"
                                class="w-full sm:w-40 px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A]">
                            <p class="text-[11px] text-[#7A5410] mt-1 font-inter">Non-resident LTV is bank policy, not a Central Bank band.</p>
                        </div>

                        <!-- Mode 2: Home Price & Down Payment % -->
                        <div id="{{ $uid }}_m2_price_wrap" class="hidden">
                            <label for="{{ $uid }}_m2_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Target home price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_m2_price" placeholder="e.g. 1,500,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_m2_price" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>
                        <div id="{{ $uid }}_m2_down_wrap" class="hidden">
                            <label for="{{ $uid }}_m2_down_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Down payment (%)
                            </label>
                            <input type="number" min="5" max="95" step="1" id="{{ $uid }}_m2_down_pct" value="20"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <!-- Mode 3: Cash available -->
                        <div id="{{ $uid }}_m3_cash_wrap" class="hidden sm:col-span-2">
                            <label for="{{ $uid }}_m3_cash" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Cash available for down payment &amp; fees (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_m3_cash" placeholder="e.g. 400,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_m3_cash" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- Income fields (Modes 1 & 3) -->
                        <div id="{{ $uid }}_income_wrap">
                            <label for="{{ $uid }}_income" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Gross monthly income (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_income" placeholder="e.g. 30,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Salary plus fixed allowances your bank counts.</p>
                            <p id="{{ $uid }}_err_income" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div id="{{ $uid }}_coborrower_wrap">
                            <label for="{{ $uid }}_coborrower" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Co-borrower monthly income (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_coborrower" value="0"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div id="{{ $uid }}_counted_wrap">
                            <label for="{{ $uid }}_counted_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Income bank will count (%)
                            </label>
                            <input type="number" min="1" max="100" step="1" id="{{ $uid }}_counted_pct" value="100"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">100% salaried; lower (e.g. 70%) if self-employed.</p>
                        </div>

                        <!-- Existing loans & cards (All modes) -->
                        <div>
                            <label for="{{ $uid }}_existing_loans" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Existing monthly loan payments (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_existing_loans" value="0" placeholder="Car, personal loan"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_card_limits" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Total credit card limits (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_card_limits" value="0" placeholder="e.g. 40,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Banks count 5% of total limits monthly, even if unused.</p>
                        </div>

                        <!-- Rate, Stress, Term -->
                        <div>
                            <label for="{{ $uid }}_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Expected mortgage rate (% / yr)
                            </label>
                            <input type="number" min="0.1" max="15" step="0.1" id="{{ $uid }}_rate" value="4.5"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_stress" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Stress margin (percentage points)
                            </label>
                            <input type="number" min="2" max="4" step="0.25" id="{{ $uid }}_stress" value="2"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_term" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Term (years, max 25)
                            </label>
                            <input type="number" min="1" max="25" step="1" id="{{ $uid }}_term" value="25"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <!-- Mode 1 extra fields -->
                        <div id="{{ $uid }}_age_wrap">
                            <label for="{{ $uid }}_age" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Your age <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="number" min="21" max="75" step="1" id="{{ $uid }}_age" placeholder="e.g. 35"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div id="{{ $uid }}_m1_cash_wrap">
                            <label for="{{ $uid }}_m1_cash" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Cash for down payment &amp; fees <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_m1_cash" placeholder="Optional AED"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <!-- Valuation + Bank fee editable small fields -->
                        <div>
                            <label for="{{ $uid }}_val_bank_fees" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Valuation + bank arrangement fees (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_val_bank_fees" value="7,350"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <!-- Comfort payment slider (Mode 1) -->
                        <div id="{{ $uid }}_comfort_wrap" class="sm:col-span-2 p-3.5 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px]">
                            <div class="flex items-center justify-between gap-2">
                                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                    <input type="checkbox" id="{{ $uid }}_comfort_on" class="w-4 h-4 accent-[#1C1B1A] rounded">
                                    <span class="font-inter text-xs font-semibold text-[#1C1B1A]">Show comfort payment loan (separate from 50% bank max)</span>
                                </label>
                                <span id="{{ $uid }}_comfort_val" class="font-inter text-xs font-bold text-[#9E7B3B]">30%</span>
                            </div>
                            <input type="range" min="15" max="50" step="1" value="30" id="{{ $uid }}_comfort_pct" class="w-full mt-2 accent-[#1C1B1A]">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                            Calculate affordability
                        </button>
                    </div>
                </form>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4 lg:sticky lg:top-24 print:border-0 print:shadow-none" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Affordability Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Central Bank Limits</span>
                </div>

                <div id="{{ $uid }}_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your income or target price to calculate</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        See your maximum mortgage, home price, down payment, DLD + closing fees, and which Central Bank limit caps your borrowing.
                    </p>
                </div>

                <div id="{{ $uid }}_result_body" class="hidden space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p id="{{ $uid }}_headline_label" class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#858585]"></p>
                        <p id="{{ $uid }}_headline_value" class="font-playfair text-3xl sm:text-4xl font-semibold text-[#1C1B1A] mt-1"></p>
                        <p id="{{ $uid }}_limit_line" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1.5"></p>
                    </div>

                    <div id="{{ $uid }}_shortfall_box" class="hidden rounded-[6px] border border-red-300 bg-red-50 px-3.5 py-2.5 text-xs font-inter text-red-800"></div>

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
                        'waLabel' => 'WhatsApp Free Affordability Check',
                    ])
                </div>

                <p class="font-inter text-[11px] text-[#858585]">
                    This is an estimate under Central Bank limits, not a bank approval. Banks set their own minimum salary, income counting and rate, and may lend less.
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

    function parseNum(str) {
        if (str === null || str === undefined) return NaN;
        const c = String(str).replace(/,/g, '').replace(/\s+/g, '').trim();
        return c === '' ? NaN : Number(c);
    }

    function fmtAed(n) {
        const r = Math.round(n);
        return (r < 0 ? '-AED ' : 'AED ') + Math.abs(r).toLocaleString('en-US');
    }

    function getPolicy(buyerType, priceForBand, nrLtv) {
        const high = priceForBand > 5000000;
        switch (buyerType) {
            case 'expat_first': return { ltv: high ? 0.70 : 0.80, mult: 7, note: 'Expat first home: 80% LTV up to AED 5M (70% above 5M), 7x annual income.' };
            case 'uae_first': return { ltv: high ? 0.75 : 0.85, mult: 8, note: 'UAE national first home: 85% LTV up to AED 5M (75% above 5M), 8x annual income.' };
            case 'expat_second': return { ltv: 0.60, mult: 7, note: 'Expat second/investment: 60% LTV, 7x annual income.' };
            case 'uae_second': return { ltv: 0.65, mult: 8, note: 'UAE national second/investment: 65% LTV, 8x annual income.' };
            case 'offplan': return { ltv: 0.50, mult: 7, note: 'Off-plan mortgage is capped at 50% LTV, and many banks lend only at later construction stages.' };
            case 'non_resident': return { ltv: Math.min(0.65, Math.max(0.50, (nrLtv || 60) / 100)), mult: 7, note: 'Non-resident LTV is bank policy (50%–65%), not a Central Bank band.' };
            default: return { ltv: 0.80, mult: 7, note: '' };
        }
    }

    function loanFromMonthlyPayment(payment, annualRatePct, years) {
        if (payment <= 0) return 0;
        const n = years * 12;
        const r = (annualRatePct / 100) / 12;
        if (r === 0) return payment * n;
        return payment * (1 - Math.pow(1 + r, -n)) / r;
    }

    function monthlyPaymentFromLoan(loan, annualRatePct, years) {
        if (loan <= 0) return 0;
        const n = years * 12;
        const r = (annualRatePct / 100) / 12;
        if (r === 0) return loan / n;
        return loan * r / (1 - Math.pow(1 + r, -n));
    }

    function calcFees(price, loan, valBankFees) {
        const dld = price * 0.04;
        const agency = price * 0.02 * 1.05;
        const mortReg = loan > 0 ? (loan * 0.0025 + 290) : 0;
        const total = dld + agency + mortReg + valBankFees;
        return { dld, agency, mortReg, valBankFees, total };
    }

    function updateLtvHint() {
        const bt = el('buyer_type').value;
        el('nr_ltv_wrap').classList.toggle('hidden', bt !== 'non_resident');
        const pol = getPolicy(bt, 1000000, parseNum(el('nr_ltv').value));
        el('ltv_hint').textContent = pol.note;
        if (activeMode === 2) {
            el('m2_down_pct').value = Math.round((1 - pol.ltv) * 100);
        }
    }

    function switchMode(m) {
        activeMode = m;
        [1, 2, 3].forEach((i) => {
            const btn = el(`tab_${i}`);
            const on = i === m;
            btn.className = `py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer ${on ? 'bg-[#1C1B1A] text-white border-[#1C1B1A]' : 'bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]'}`;
        });
        el('m2_price_wrap').classList.toggle('hidden', m !== 2);
        el('m2_down_wrap').classList.toggle('hidden', m !== 2);
        el('m3_cash_wrap').classList.toggle('hidden', m !== 3);
        el('income_wrap').classList.toggle('hidden', m === 2);
        el('coborrower_wrap').classList.toggle('hidden', m === 2);
        el('counted_wrap').classList.toggle('hidden', m === 2);
        el('age_wrap').classList.toggle('hidden', m !== 1);
        el('m1_cash_wrap').classList.toggle('hidden', m !== 1);
        el('comfort_wrap').classList.toggle('hidden', m !== 1);
        updateLtvHint();
        el('placeholder').classList.remove('hidden');
        el('result_body').classList.add('hidden');
    }

    [1, 2, 3].forEach((i) => el(`tab_${i}`).addEventListener('click', () => switchMode(i)));
    el('buyer_type').addEventListener('change', updateLtvHint);
    el('comfort_pct').addEventListener('input', (e) => { el('comfort_val').textContent = `${e.target.value}%`; });
    el('print_btn').addEventListener('click', () => window.print());
    updateLtvHint();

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

        const buyerType = el('buyer_type').value;
        const nrLtv = parseNum(el('nr_ltv').value) || 60;
        const existingLoans = Math.max(0, parseNum(el('existing_loans').value) || 0);
        const cardLimits = Math.max(0, parseNum(el('card_limits').value) || 0);
        const cardMonthly = cardLimits * 0.05;
        const rate = parseFloat(el('rate').value) || 4.5;
        const stress = Math.min(4, Math.max(2, parseFloat(el('stress').value) || 2));
        const stressRate = rate + stress;
        const term = Math.min(25, Math.max(1, parseInt(el('term').value, 10) || 25));
        const valBankFees = Math.max(0, parseNum(el('val_bank_fees').value) || 0);

        const rows = [];
        const warnings = [];
        el('shortfall_box').classList.add('hidden');

        if (buyerType === 'non_resident') warnings.push('Non-resident LTV is bank policy, not a Central Bank band.');
        if (buyerType === 'offplan') warnings.push('Off-plan mortgage is capped at 50%, and many banks lend only at later construction stages.');
        warnings.push('Note: Fees cannot be added to the mortgage; they must be paid in cash. After the fixed period, rate becomes EIBOR + margin (stress payment is shown above).');

        let waText = '';

        if (activeMode === 1) {
            const income = parseNum(el('income').value);
            if (!(income > 0)) { setError('income', 'Enter gross monthly income greater than 0.'); return; }
            const coborrower = Math.max(0, parseNum(el('coborrower').value) || 0);
            const countedPct = Math.min(100, Math.max(1, parseFloat(el('counted_pct').value) || 100));
            const countedIncome = (income + coborrower) * (countedPct / 100);
            const room = (countedIncome * 0.50) - existingLoans - cardMonthly;

            const age = parseInt(el('age').value, 10) || 0;
            if (age > 0) {
                const maxAge = countedPct < 100 ? 70 : 65;
                if (age + term > maxAge) {
                    warnings.push(`Age check: age (${age}) + term (${term} yrs) exceeds ${maxAge}. Bank may shorten your loan term.`);
                }
            }

            if (room <= 0) {
                el('headline_label').textContent = 'Maximum Loan';
                el('headline_value').textContent = 'AED 0';
                el('limit_line').textContent = 'Limiting factor: Debt burden limit — reduce existing debts first; no loan is available on current commitments.';
                el('rows').innerHTML = '';
                el('warnings').innerHTML = warnings.map(w => `<div class="text-xs font-inter bg-[#FDF6E3] border border-[#E8D5B5] text-[#5C4410] rounded-[6px] px-3 py-2">${w}</div>`).join('');
                el('placeholder').classList.add('hidden');
                el('result_body').classList.remove('hidden');
                return;
            }

            const dbrLoan = loanFromMonthlyPayment(room, stressRate, term);
            const pol1 = getPolicy(buyerType, 1000000, nrLtv);
            const incomeMultLoan = pol1.mult * (countedIncome * 12);
            let maxLoan = Math.min(dbrLoan, incomeMultLoan);
            let limitReason = dbrLoan <= incomeMultLoan ? 'Debt burden limit (50% DBR)' : `Income multiple limit (${pol1.mult}x annual income)`;

            let polFinal = pol1;
            let maxPrice = maxLoan / polFinal.ltv;
            if (maxPrice > 5000000 && (buyerType === 'expat_first' || buyerType === 'uae_first')) {
                const polHigh = getPolicy(buyerType, maxPrice, nrLtv);
                const priceAtHigh = maxLoan / polHigh.ltv;
                if (priceAtHigh > 5000000) {
                    polFinal = polHigh;
                    maxPrice = priceAtHigh;
                } else {
                    maxPrice = 5000000;
                }
            }

            const cashInput = parseNum(el('m1_cash').value);
            if (cashInput > 0) {
                // Solve max price within cashInput
                const ltv = polFinal.ltv;
                const priceCash = (cashInput - 290 - valBankFees) / ((1 - ltv) + 0.04 + 0.02 * 1.05 + 0.0025 * ltv);
                if (priceCash < maxPrice) {
                    const feesNeededAtMax = calcFees(maxPrice, maxLoan, valBankFees).total + (maxPrice - maxLoan);
                    const shortfall = Math.max(0, feesNeededAtMax - cashInput);
                    el('shortfall_box').textContent = `Cash shortfall: ${fmtAed(shortfall)}. On your available cash (${fmtAed(cashInput)}), max affordable home price is ${fmtAed(priceCash)}.`;
                    el('shortfall_box').classList.remove('hidden');
                }
            }

            const downPayment = maxPrice - maxLoan;
            const fees = calcFees(maxPrice, maxLoan, valBankFees);
            const totalCash = downPayment + fees.total;
            const actualMonthly = monthlyPaymentFromLoan(maxLoan, rate, term);
            const stressMonthly = monthlyPaymentFromLoan(maxLoan, stressRate, term);
            const dbrAfter = ((stressMonthly + existingLoans + cardMonthly) / countedIncome) * 100;

            el('headline_label').textContent = 'Maximum Loan (AED)';
            el('headline_value').textContent = fmtAed(maxLoan);
            el('limit_line').textContent = `Limiting factor: ${limitReason}`;

            rows.push({ label: 'Maximum home price', value: fmtAed(maxPrice), bold: true });
            rows.push({ label: `Down payment (${Math.round((1 - polFinal.ltv) * 100)}%)`, value: fmtAed(downPayment) });
            rows.push({ label: 'DLD fee (4%)', value: fmtAed(fees.dld) });
            rows.push({ label: 'Agency fee (2% + VAT)', value: fmtAed(fees.agency) });
            rows.push({ label: 'Mortgage registration (0.25% + AED 290)', value: fmtAed(fees.mortReg) });
            rows.push({ label: 'Valuation + bank arrangement fees', value: fmtAed(fees.valBankFees) });
            rows.push({ label: 'Total fees (paid in cash)', value: fmtAed(fees.total), bold: true });
            rows.push({ label: 'Total cash needed (down + fees)', value: fmtAed(totalCash), bold: true });
            rows.push({ label: `Monthly payment at ${rate}%`, value: fmtAed(actualMonthly) });
            rows.push({ label: `Stress-tested payment at ${stressRate}%`, value: fmtAed(stressMonthly) });
            rows.push({ label: 'DBR after mortgage (50% limit)', value: `${dbrAfter.toFixed(1)}%` });

            if (el('comfort_on').checked) {
                const cPct = parseFloat(el('comfort_pct').value) / 100;
                const cRoom = Math.max(0, (countedIncome * cPct) - existingLoans - cardMonthly);
                const cLoan = Math.min(loanFromMonthlyPayment(cRoom, stressRate, term), incomeMultLoan);
                rows.push({ label: `Comfort loan (${el('comfort_pct').value}% income cap)`, value: fmtAed(cLoan), bold: true });
            }

            waText = `Hello FS Advisory, Dubai Mortgage Affordability Check (Mode 1): Income ${fmtAed(income)}, Max Loan ${fmtAed(maxLoan)}, Max Price ${fmtAed(maxPrice)}, Total Cash Needed ${fmtAed(totalCash)}, Limit: ${limitReason}. Page: ${window.location.href}`;
        } else if (activeMode === 2) {
            const price = parseNum(el('m2_price').value);
            if (!(price > 0)) { setError('m2_price', 'Enter a target home price greater than 0.'); return; }
            const downPct = Math.min(95, Math.max(5, parseFloat(el('m2_down_pct').value) || 20));
            const downPayment = price * (downPct / 100);
            const loan = price - downPayment;
            const actualMonthly = monthlyPaymentFromLoan(loan, rate, term);
            const stressMonthly = monthlyPaymentFromLoan(loan, stressRate, term);
            const minIncome = (stressMonthly + existingLoans + cardMonthly) * 2;
            const fees = calcFees(price, loan, valBankFees);
            const totalCash = downPayment + fees.total;

            warnings.push('Bank minimum salary rules also apply (typically AED 10,000–15,000/month); this figure reflects the Central Bank 50% DBR limit.');

            el('headline_label').textContent = 'Minimum Gross Monthly Income Needed';
            el('headline_value').textContent = fmtAed(minIncome);
            el('limit_line').textContent = `Loan needed: ${fmtAed(loan)} (${100 - downPct}% LTV)`;

            rows.push({ label: `Monthly payment at ${rate}%`, value: fmtAed(actualMonthly) });
            rows.push({ label: `Stress-tested payment at ${stressRate}%`, value: fmtAed(stressMonthly) });
            rows.push({ label: `Down payment (${downPct}%)`, value: fmtAed(downPayment) });
            rows.push({ label: 'DLD fee (4%)', value: fmtAed(fees.dld) });
            rows.push({ label: 'Agency fee (2% + VAT)', value: fmtAed(fees.agency) });
            rows.push({ label: 'Mortgage registration (0.25% + AED 290)', value: fmtAed(fees.mortReg) });
            rows.push({ label: 'Valuation + bank arrangement fees', value: fmtAed(fees.valBankFees) });
            rows.push({ label: 'Total fees', value: fmtAed(fees.total), bold: true });
            rows.push({ label: 'Total cash needed (down + fees)', value: fmtAed(totalCash), bold: true });

            waText = `Hello FS Advisory, Salary Needed Check (Mode 2): Home Price ${fmtAed(price)}, Loan ${fmtAed(loan)}, Min Income Needed ${fmtAed(minIncome)}/mo, Total Cash ${fmtAed(totalCash)}. Page: ${window.location.href}`;
        } else {
            const cash = parseNum(el('m3_cash').value);
            const income = parseNum(el('income').value);
            if (!(cash > 0)) { setError('m3_cash', 'Enter available cash greater than 0.'); return; }
            if (!(income > 0)) { setError('income', 'Enter gross monthly income greater than 0.'); return; }
            const coborrower = Math.max(0, parseNum(el('coborrower').value) || 0);
            const countedPct = Math.min(100, Math.max(1, parseFloat(el('counted_pct').value) || 100));
            const countedIncome = (income + coborrower) * (countedPct / 100);
            const room = Math.max(0, (countedIncome * 0.50) - existingLoans - cardMonthly);

            const pol1 = getPolicy(buyerType, 1000000, nrLtv);
            const solveCashPrice = (ltv) => (cash - 290 - valBankFees) / ((1 - ltv) + 0.04 + 0.02 * 1.05 + 0.0025 * ltv);
            let cashMaxPrice = solveCashPrice(pol1.ltv);
            let polFinal = pol1;
            if (cashMaxPrice > 5000000 && (buyerType === 'expat_first' || buyerType === 'uae_first')) {
                polFinal = getPolicy(buyerType, cashMaxPrice, nrLtv);
                cashMaxPrice = Math.max(5000000, solveCashPrice(polFinal.ltv));
            }

            const dbrLoan = loanFromMonthlyPayment(room, stressRate, term);
            const multLoan = polFinal.mult * (countedIncome * 12);
            const incomeLoan = Math.min(dbrLoan, multLoan);
            const incomeMaxPrice = incomeLoan / polFinal.ltv;

            const finalMaxPrice = Math.max(0, Math.min(cashMaxPrice, incomeMaxPrice));
            const limitText = cashMaxPrice <= incomeMaxPrice ? 'Your cash' : (dbrLoan <= multLoan ? 'Debt burden limit (50% DBR)' : 'Income multiple limit');
            const loan = finalMaxPrice * polFinal.ltv;
            const downPayment = finalMaxPrice - loan;
            const fees = calcFees(finalMaxPrice, loan, valBankFees);
            const monthly = monthlyPaymentFromLoan(loan, rate, term);

            el('headline_label').textContent = 'Maximum Home Price';
            el('headline_value').textContent = fmtAed(finalMaxPrice);
            el('limit_line').textContent = `Limiting factor: ${limitText}`;

            rows.push({ label: 'Max price from cash (with fees)', value: fmtAed(cashMaxPrice) });
            rows.push({ label: 'Max price from income', value: fmtAed(incomeMaxPrice) });
            rows.push({ label: 'Loan amount', value: fmtAed(loan), bold: true });
            rows.push({ label: 'Down payment', value: fmtAed(downPayment) });
            rows.push({ label: 'Total fees (DLD + agency + reg + bank)', value: fmtAed(fees.total) });
            rows.push({ label: `Monthly payment at ${rate}%`, value: fmtAed(monthly) });

            waText = `Hello FS Advisory, Cash I Have Check (Mode 3): Cash ${fmtAed(cash)}, Max Price ${fmtAed(finalMaxPrice)}, Loan ${fmtAed(loan)}, Limit: ${limitText}. Page: ${window.location.href}`;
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

