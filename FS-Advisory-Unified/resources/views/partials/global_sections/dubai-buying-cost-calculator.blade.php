@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Buying Cost Calculator — DLD Fees and Cash Needed';
    $subtitle = $secData['subtitle'] ?? 'CASH TO KEYS & DLD FEE CALCULATOR';
    $intro = $secData['body'] ?? 'Calculate DLD transfer fees, trustee charges, mortgage costs, first-year service charges, and total cash needed to get your keys.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'bcc_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Hello FS Advisory, I used the Cash to Keys Calculator. Price AED not entered yet, purchase type cash, fees subtotal AED not entered yet, cash needed at transfer AED not entered yet, cash to keys and first year AED not entered yet. Currency shown AED only. Please check my figures before I make an offer.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-buying-cost-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">

        <!-- Section Header -->
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">
                {{ $subtitle }}
            </p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">
                {{ $heading }} <span class="text-[#C5A47E]">{{ $todayLabel }}</span>
            </h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">
                {!! str_contains($intro, '<') ? $intro : e($intro) !!}
            </div>
        </div>

        <!-- 2-Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT: FORM -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <form id="{{ $uid }}_form" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- 1. Property price -->
                        <div>
                            <label for="{{ $uid }}_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                1. Property price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_price" placeholder="e.g. 1,200,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_price" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 2. Purchase type -->
                        <div>
                            <label class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                2. Purchase type <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" id="{{ $uid }}_type_cash"
                                    class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#1C1B1A] text-white border-[#1C1B1A]">
                                    Cash
                                </button>
                                <button type="button" id="{{ $uid }}_type_mortgage"
                                    class="py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]">
                                    Mortgage
                                </button>
                            </div>
                        </div>

                        <!-- 3. Down payment (Mortgage only) -->
                        <div id="{{ $uid }}_down_wrap" class="hidden">
                            <label for="{{ $uid }}_down_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                3. Down payment (% of price)
                            </label>
                            <input type="number" step="0.1" min="1" max="99" id="{{ $uid }}_down_pct" value="20"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_down_pct" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 4. Share of DLD fee -->
                        <div>
                            <label for="{{ $uid }}_dld_share" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                4. Your share of DLD fee (%)
                            </label>
                            <input type="number" step="1" min="0" max="100" id="{{ $uid }}_dld_share" value="100"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_dld_share" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 5. Agent commission -->
                        <div>
                            <label for="{{ $uid }}_comm_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                5. Agent commission (% of price)
                            </label>
                            <input type="number" step="0.1" min="0" max="100" id="{{ $uid }}_comm_pct" value="2"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_comm_pct" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 6. VAT on commission -->
                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="{{ $uid }}_vat_comm" checked class="w-4 h-4 accent-[#1C1B1A] rounded">
                                <span class="font-inter text-xs font-semibold text-[#1C1B1A]">6. Add 5% VAT on commission</span>
                            </label>
                        </div>

                        <!-- 7 & 8. Mortgage fees -->
                        <div id="{{ $uid }}_arr_wrap" class="hidden">
                            <label for="{{ $uid }}_arr_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                7. Bank arrangement fee (% of loan)
                            </label>
                            <input type="number" step="0.1" min="0" max="100" id="{{ $uid }}_arr_pct" value="1"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Example figure. Replace with your bank quote.</p>
                            <label class="inline-flex items-center gap-2 mt-2 cursor-pointer select-none">
                                <input type="checkbox" id="{{ $uid }}_vat_arr" checked class="w-4 h-4 accent-[#1C1B1A] rounded">
                                <span class="font-inter text-xs text-[#4A4843]">Add 5% VAT on arrangement fee</span>
                            </label>
                        </div>

                        <div id="{{ $uid }}_val_wrap" class="hidden">
                            <label for="{{ $uid }}_valuation" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                8. Valuation fee (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_valuation" value="3,150"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Example figure. Replace with your bank quote.</p>
                        </div>

                        <!-- 9. Unit size -->
                        <div>
                            <label for="{{ $uid }}_size" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                9. Unit size (sq ft) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_size" placeholder="e.g. 800"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_size" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 10. Service charge -->
                        <div>
                            <label for="{{ $uid }}_service_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                10. Service charge (AED / sq ft / yr) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="decimal" id="{{ $uid }}_service_rate" placeholder="e.g. 15"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_service_rate" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 11. DEWA deposit -->
                        <div>
                            <label for="{{ $uid }}_dewa" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                11. DEWA deposit (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_dewa" value="2,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <!-- 12. Furnishing budget -->
                        <div>
                            <label for="{{ $uid }}_furnishing" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                12. Furnishing budget (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_furnishing" value="0"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <!-- 13. Currency -->
                        <div>
                            <label for="{{ $uid }}_currency" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                13. Currency
                            </label>
                            <select id="{{ $uid }}_currency"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="AED">AED only</option>
                                <option value="PKR">PKR</option>
                                <option value="USD">USD</option>
                                <option value="GBP">GBP</option>
                                <option value="INR">INR</option>
                            </select>
                        </div>

                        <div id="{{ $uid }}_fx_wrap" class="hidden sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px]">
                            <div>
                                <label for="{{ $uid }}_fx_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Exchange rate (units per 1 AED)
                                </label>
                                <input type="number" step="any" min="0" id="{{ $uid }}_fx_rate" placeholder="Enter your bank rate"
                                    class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p class="text-[11px] text-[#858585] mt-1 font-inter">Enter the rate your bank offered, as units per 1 AED, with its date. We do not set the rate.</p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_fx_date" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Rate date
                                </label>
                                <input type="date" id="{{ $uid }}_fx_date"
                                    class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                            Check my result
                        </button>
                    </div>
                </form>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Cash to Keys Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Live Calculation</span>
                </div>

                <div id="{{ $uid }}_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter price, unit size &amp; service charge</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        Every fee line, cash needed at transfer, and total cash to keys and first year will appear here live as you type.
                    </p>
                </div>

                <div id="{{ $uid }}_result_body" class="hidden space-y-4">
                    <div id="{{ $uid }}_fx_note" class="hidden rounded-[6px] border border-[#B08D57] bg-[#FDF6E3] px-3.5 py-2.5 text-xs font-inter text-[#7A5410]">
                        Please enter your exchange rate above to see foreign currency totals. Showing AED totals only.
                    </div>

                    <div id="{{ $uid }}_rows" class="divide-y divide-[#E8E3DA]"></div>

                    <div class="grid grid-cols-1 gap-3 pt-2">
                        <div class="p-3.5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                            <p class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#858585]">Cash Needed at Transfer</p>
                            <p id="{{ $uid }}_cash_transfer" class="font-playfair text-2xl font-semibold text-[#1C1B1A] mt-0.5"></p>
                            <p id="{{ $uid }}_cash_transfer_fx" class="hidden font-inter text-xs text-[#4A4843] mt-0.5"></p>
                        </div>
                        <div class="p-3.5 rounded-[6px] bg-[#FAF8F5] border border-[#C5A47E]">
                            <p class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#9E7B3B]">Cash to Keys &amp; First Year</p>
                            <p id="{{ $uid }}_cash_keys" class="font-playfair text-2xl font-semibold text-[#1C1B1A] mt-0.5"></p>
                            <p id="{{ $uid }}_cash_keys_fx" class="hidden font-inter text-xs text-[#4A4843] mt-0.5"></p>
                        </div>
                    </div>
                </div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => $uid . '_wa_btn',
                    'waHref' => $defaultWa,
                    'waLabel' => 'Send my total on WhatsApp',
                ])

                <p class="font-inter text-[11px] text-[#858585]">
                    No entered figures are stored. <a href="/contact" class="underline hover:text-[#1C1B1A]">Contact FS Advisory</a>.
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
    let purchaseType = 'Cash';

    function parseNum(str) {
        if (str === null || str === undefined) return NaN;
        const cleaned = String(str).replace(/,/g, '').replace(/\s+/g, '').trim();
        if (cleaned === '') return NaN;
        return Number(cleaned);
    }

    function fmtAed(n) {
        return 'AED ' + Math.round(n).toLocaleString('en-US');
    }

    function setPurchaseType(type) {
        purchaseType = type;
        const isMort = type === 'Mortgage';
        ['down_wrap', 'arr_wrap', 'val_wrap'].forEach((id) => el(id).classList.toggle('hidden', !isMort));

        const cBtn = el('type_cash');
        const mBtn = el('type_mortgage');
        cBtn.className = `py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer ${!isMort ? 'bg-[#1C1B1A] text-white border-[#1C1B1A]' : 'bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]'}`;
        mBtn.className = `py-2.5 px-3 rounded-[6px] border text-xs font-inter font-semibold transition cursor-pointer ${isMort ? 'bg-[#1C1B1A] text-white border-[#1C1B1A]' : 'bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC]'}`;
        calculate(false);
    }

    el('type_cash').addEventListener('click', () => setPurchaseType('Cash'));
    el('type_mortgage').addEventListener('click', () => setPurchaseType('Mortgage'));

    el('currency').addEventListener('change', () => {
        el('fx_wrap').classList.toggle('hidden', el('currency').value === 'AED');
        calculate(false);
    });

    function clearErrors() {
        document.querySelectorAll(`[id^="${uid}_err_"]`).forEach((p) => { p.textContent = ''; p.classList.add('hidden'); });
    }
    function setError(suffix, msg) {
        const p = el(`err_${suffix}`);
        if (p) { p.textContent = msg; p.classList.remove('hidden'); }
    }

    function calculate(showValidation) {
        if (showValidation) clearErrors();

        const price = parseNum(el('price').value);
        const size = parseNum(el('size').value);
        const serviceRate = parseNum(el('service_rate').value);
        const downPct = parseNum(el('down_pct').value);
        const dldShare = parseNum(el('dld_share').value);
        const commPct = parseNum(el('comm_pct').value);
        const vatComm = el('vat_comm').checked;
        const arrPct = parseNum(el('arr_pct').value);
        const vatArr = el('vat_arr').checked;
        const valuation = parseNum(el('valuation').value) || 0;
        const dewa = parseNum(el('dewa').value) || 0;
        const furnishing = parseNum(el('furnishing').value) || 0;

        if (!(price > 0) || !(size > 0) || !(serviceRate > 0)) {
            if (showValidation) {
                if (!(price > 0)) setError('price', 'Enter a property price above 0.');
                if (!(size > 0)) setError('size', 'Enter a unit size above 0.');
                if (!(serviceRate > 0)) setError('service_rate', 'Enter a service charge rate above 0.');
            }
            el('placeholder').classList.remove('hidden');
            el('result_body').classList.add('hidden');
            return;
        }

        if (purchaseType === 'Mortgage' && (!(downPct > 0) || downPct >= 100)) {
            if (showValidation) setError('down_pct', 'Down payment must be above 0% and below 100%.');
            return;
        }

        const dldShareSafe = isNaN(dldShare) ? 100 : Math.min(100, Math.max(0, dldShare));
        const commPctSafe = isNaN(commPct) ? 2 : Math.min(100, Math.max(0, commPct));
        const arrPctSafe = isNaN(arrPct) ? 1 : Math.min(100, Math.max(0, arrPct));

        const dldFee = Math.round(price * 0.04 * (dldShareSafe / 100));
        const trusteeFee = price < 500000 ? 2100 : 4200;
        const titleAllowance = 580;
        const commission = Math.round(price * (commPctSafe / 100) * (vatComm ? 1.05 : 1));
        const firstYearService = Math.round(size * serviceRate);

        let loanAmount = 0;
        let downPayment = 0;
        let mortgageReg = 0;
        let arrFee = 0;
        let valFee = 0;

        if (purchaseType === 'Mortgage') {
            loanAmount = Math.round(price * (100 - downPct) / 100);
            downPayment = Math.round(price - loanAmount);
            mortgageReg = Math.round(loanAmount * 0.0025 + 290);
            arrFee = Math.round(loanAmount * (arrPctSafe / 100) * (vatArr ? 1.05 : 1));
            valFee = Math.round(valuation);
        }

        const feesSubtotal = dldFee + trusteeFee + titleAllowance + commission + mortgageReg + arrFee + valFee;
        const feesPct = ((feesSubtotal / price) * 100).toFixed(1);
        const cashTransfer = (purchaseType === 'Mortgage' ? downPayment : Math.round(price)) + feesSubtotal;
        const cashKeys = cashTransfer + Math.round(dewa) + firstYearService + Math.round(furnishing);

        const rows = [
            { label: `DLD fee (4% × ${dldShareSafe}%)`, value: fmtAed(dldFee) },
            { label: 'Trustee fee (incl. VAT)', value: fmtAed(trusteeFee) },
            { label: 'Title & admin allowance (confirm at trustee office)', value: fmtAed(titleAllowance) },
            { label: `Agent commission (${commPctSafe}%${vatComm ? ' + 5% VAT' : ''})`, value: fmtAed(commission) },
        ];
        if (purchaseType === 'Mortgage') {
            rows.push({ label: `Loan amount (${100 - downPct}% LTV)`, value: fmtAed(loanAmount) });
            rows.push({ label: `Down payment (${downPct}%)`, value: fmtAed(downPayment) });
            rows.push({ label: 'Mortgage registration (0.25% + AED 290)', value: fmtAed(mortgageReg) });
            rows.push({ label: `Bank arrangement fee (${arrPctSafe}%${vatArr ? ' + 5% VAT' : ''})`, value: fmtAed(arrFee) });
            rows.push({ label: 'Valuation fee', value: fmtAed(valFee) });
        }
        rows.push({ label: `Fees subtotal (${feesPct} percent of price)`, value: fmtAed(feesSubtotal), bold: true });
        rows.push({ label: 'DEWA deposit', value: fmtAed(dewa) });
        rows.push({ label: `First-year service charge (${size} sq ft × ${serviceRate})`, value: fmtAed(firstYearService) });
        if (furnishing > 0) {
            rows.push({ label: 'Furnishing budget', value: fmtAed(furnishing) });
        }

        const rowsBox = el('rows');
        rowsBox.innerHTML = '';
        rows.forEach((r) => {
            const div = document.createElement('div');
            div.className = 'py-2 flex items-center justify-between gap-4';
            const l = document.createElement('span');
            l.className = `text-xs font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#4A4843]'}`;
            l.textContent = r.label;
            const v = document.createElement('span');
            v.className = `text-xs sm:text-sm font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#1C1B1A]'}`;
            v.textContent = r.value;
            div.appendChild(l);
            div.appendChild(v);
            rowsBox.appendChild(div);
        });

        el('cash_transfer').textContent = fmtAed(cashTransfer);
        el('cash_keys').textContent = fmtAed(cashKeys);

        const curr = el('currency').value;
        const fxRate = parseFloat(el('fx_rate').value);
        const fxDate = el('fx_date').value;
        let currText = 'AED only';

        if (curr !== 'AED') {
            if (fxRate > 0) {
                el('fx_note').classList.add('hidden');
                const dateNote = fxDate ? ` on ${fxDate}` : '';
                el('cash_transfer_fx').textContent = `${curr} ${Math.round(cashTransfer * fxRate).toLocaleString('en-US')} (rate ${fxRate}${dateNote})`;
                el('cash_keys_fx').textContent = `${curr} ${Math.round(cashKeys * fxRate).toLocaleString('en-US')} (rate ${fxRate}${dateNote})`;
                el('cash_transfer_fx').classList.remove('hidden');
                el('cash_keys_fx').classList.remove('hidden');
                currText = `${curr} at ${fxRate}${dateNote}`;
            } else {
                el('fx_note').classList.remove('hidden');
                el('cash_transfer_fx').classList.add('hidden');
                el('cash_keys_fx').classList.add('hidden');
                currText = `${curr} (rate not entered yet)`;
            }
        } else {
            el('fx_note').classList.add('hidden');
            el('cash_transfer_fx').classList.add('hidden');
            el('cash_keys_fx').classList.add('hidden');
        }

        const msg = `Hello FS Advisory, I used the Cash to Keys Calculator. Price ${fmtAed(price)}, purchase type ${purchaseType.toLowerCase()}, fees subtotal ${fmtAed(feesSubtotal)}, cash needed at transfer ${fmtAed(cashTransfer)}, cash to keys and first year ${fmtAed(cashKeys)}. Currency shown ${currText}. Please check my figures before I make an offer. Page: ${window.location.href}`;
        const waBtn = el('wa_btn');
        if (waBtn) waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;

        el('placeholder').classList.add('hidden');
        el('result_body').classList.remove('hidden');
    }

    document.querySelectorAll(`#${uid}_form input, #${uid}_form select`).forEach((inp) => {
        inp.addEventListener('input', () => calculate(false));
        inp.addEventListener('change', () => calculate(false));
    });

    el('form').addEventListener('submit', (e) => {
        e.preventDefault();
        calculate(true);
        if (window.innerWidth < 1024) {
            el('result_panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
})();
</script>

