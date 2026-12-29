@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Sell Off-Plan Property in Dubai Before Handover — Break-Even Calculator';
    $subtitle = $secData['subtitle'] ?? 'OFF-PLAN RESALE BREAK-EVEN CALCULATOR';
    $intro = $secData['body'] ?? 'Calculate your exact break-even resale price, premium needed, cash back in hand, and net profit or loss before handover.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'opb_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Assalamualaikum, I want to sell my off plan unit in Dubai. Please help me work out my break-even price.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-sell-off-plan-break-even-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                        <div>
                            <label for="{{ $uid }}_original_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Original price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_original_price" placeholder="e.g. 1,200,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_original_price" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_paid_amount" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Paid amount (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_paid_amount" placeholder="e.g. 480,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_paid_amount" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_remaining_plan" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Remaining payment plan (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_remaining_plan" placeholder="e.g. 720,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_remaining_plan" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_expected_resale" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Expected resale price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_expected_resale" placeholder="e.g. 1,320,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_expected_resale" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_commission_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Commission rate (%)
                            </label>
                            <input type="number" step="0.1" min="0" max="10" id="{{ $uid }}_commission_rate" value="2"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_commission_rate" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="{{ $uid }}_vat_commission" checked class="w-4 h-4 accent-[#1C1B1A] rounded">
                                <span class="font-inter text-xs font-semibold text-[#1C1B1A]">Add 5% VAT on commission</span>
                            </label>
                        </div>

                        <div>
                            <label for="{{ $uid }}_noc_cost" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Developer NOC and transfer cost (AED)
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_noc_cost" value="5,250"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Confirmed with developer.</p>
                            <p id="{{ $uid }}_err_noc_cost" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_sunk_costs" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Sunk costs already paid (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_sunk_costs" value="0" placeholder="e.g. 48,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Registration fee and other booking costs already paid and not refunded.</p>
                            <p id="{{ $uid }}_err_sunk_costs" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>
                    </div>

                    <div id="{{ $uid }}_plan_mismatch_warn" class="hidden rounded-[6px] border border-[#B08D57] bg-[#FDF6E3] px-3.5 py-2.5 text-xs font-inter text-[#7A5410]">
                        Your paid and remaining figures do not add up to the original price, check your developer statement.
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
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Break-Even Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Instant Calculation</span>
                </div>

                <div id="{{ $uid }}_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your off-plan numbers to see break-even</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        Your break-even resale price, premium needed, cash back in hand, and net profit or loss will appear right here without reloading.
                    </p>
                </div>

                <div id="{{ $uid }}_result_body" class="hidden space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#858585]">Break-Even Resale Price</p>
                        <p id="{{ $uid }}_breakeven_big" class="font-playfair text-3xl sm:text-4xl font-semibold text-[#1C1B1A] mt-1"></p>
                        <p id="{{ $uid }}_premium_needed" class="font-inter text-xs text-[#4A4843] mt-1"></p>
                    </div>

                    <div id="{{ $uid }}_equity_warn" class="hidden rounded-[6px] border border-red-300 bg-red-50 px-3.5 py-2.5 text-xs font-inter text-red-800">
                        Expected resale price is below the remaining payment plan. The buyer would need to be paid to take over the plan.
                    </div>

                    <div id="{{ $uid }}_profit_box" class="rounded-[6px] border px-4 py-3 text-sm font-inter font-semibold"></div>

                    <div id="{{ $uid }}_rows" class="divide-y divide-[#E8E3DA]"></div>
                </div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => $uid . '_wa_btn',
                    'waHref' => $defaultWa,
                    'waLabel' => 'Send my break-even result on WhatsApp',
                ])

                <p class="font-inter text-[11px] text-[#858585]">
                    Developer NOC and transfer eligibility must be confirmed in writing.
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
    let remainingEdited = false;

    function parseNum(str) {
        if (str === null || str === undefined) return NaN;
        const cleaned = String(str).replace(/,/g, '').replace(/\s+/g, '').trim();
        if (cleaned === '') return NaN;
        return Number(cleaned);
    }

    function fmtAed(n) {
        const r = Math.round(n);
        return (r < 0 ? '-AED ' : 'AED ') + Math.abs(r).toLocaleString('en-US');
    }

    function clearErrors() {
        document.querySelectorAll(`[id^="${uid}_err_"]`).forEach((p) => { p.textContent = ''; p.classList.add('hidden'); });
        document.querySelectorAll(`#${uid}_form input`).forEach((i) => i.classList.remove('border-red-500'));
    }

    function setError(suffix, msg) {
        const inp = el(suffix);
        const p = el(`err_${suffix}`);
        if (inp) inp.classList.add('border-red-500');
        if (p) { p.textContent = msg; p.classList.remove('hidden'); }
    }

    function syncRemaining() {
        if (remainingEdited) return;
        const op = parseNum(el('original_price').value);
        const paid = parseNum(el('paid_amount').value);
        if (!isNaN(op) && op > 0 && !isNaN(paid) && paid >= 0 && paid <= op) {
            el('remaining_plan').value = Math.round(op - paid).toLocaleString('en-US');
        }
    }

    el('original_price').addEventListener('input', syncRemaining);
    el('paid_amount').addEventListener('input', syncRemaining);
    el('remaining_plan').addEventListener('input', () => { remainingEdited = true; });

    el('form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearErrors();

        const originalPrice = parseNum(el('original_price').value);
        const paidAmount = parseNum(el('paid_amount').value);
        const remainingPlan = parseNum(el('remaining_plan').value);
        const expectedResale = parseNum(el('expected_resale').value);
        const commRate = parseNum(el('commission_rate').value);
        const vatComm = el('vat_commission').checked;
        const nocCost = parseNum(el('noc_cost').value);
        const sunkRaw = el('sunk_costs').value.trim();
        const sunkCosts = sunkRaw === '' ? 0 : parseNum(sunkRaw);

        let valid = true;
        if (isNaN(originalPrice) || originalPrice <= 0) { setError('original_price', 'Enter an original price greater than 0.'); valid = false; }
        if (isNaN(paidAmount) || paidAmount < 0 || (!isNaN(originalPrice) && paidAmount > originalPrice)) {
            setError('paid_amount', 'Paid amount must be between 0 and the original price.');
            valid = false;
        }
        if (isNaN(remainingPlan) || remainingPlan < 0) { setError('remaining_plan', 'Remaining plan must be 0 or more.'); valid = false; }
        if (isNaN(expectedResale) || expectedResale <= 0) { setError('expected_resale', 'Enter an expected resale price greater than 0.'); valid = false; }
        if (isNaN(commRate) || commRate < 0 || commRate > 10) { setError('commission_rate', 'Commission rate must be between 0% and 10%.'); valid = false; }
        if (isNaN(nocCost) || nocCost < 0) { setError('noc_cost', 'NOC and transfer cost must be 0 or more.'); valid = false; }
        if (isNaN(sunkCosts) || sunkCosts < 0) { setError('sunk_costs', 'Sunk costs must be 0 or more.'); valid = false; }
        if (!valid) return;

        el('plan_mismatch_warn').classList.toggle('hidden', Math.abs((paidAmount + remainingPlan) - originalPrice) <= 1);

        const commFactor = (commRate / 100) * (vatComm ? 1.05 : 1);
        const commissionCost = expectedResale * commFactor;
        const equity = expectedResale - remainingPlan;
        const cashBack = equity - commissionCost - nocCost;
        const totalPutIn = paidAmount + sunkCosts;
        const profitOrLoss = cashBack - totalPutIn;
        const breakEvenPrice = (totalPutIn + remainingPlan + nocCost) / (1 - commFactor);
        const premiumNeededPct = ((breakEvenPrice / originalPrice) - 1) * 100;
        const premiumExpectedPct = ((expectedResale / originalPrice) - 1) * 100;
        const paidSharePct = (paidAmount / originalPrice) * 100;

        el('breakeven_big').textContent = fmtAed(breakEvenPrice);
        el('premium_needed').textContent = `Premium needed over original price: ${premiumNeededPct.toFixed(1)}%`;
        el('equity_warn').classList.toggle('hidden', expectedResale >= remainingPlan);

        const profitBox = el('profit_box');
        if (profitOrLoss >= 0) {
            profitBox.className = 'rounded-[6px] border border-[#2E7D32] bg-[#EEF7F0] text-[#1B5E20] px-4 py-3 text-sm font-inter font-semibold';
            profitBox.textContent = `Net Profit at expected price: ${fmtAed(profitOrLoss)}`;
        } else {
            profitBox.className = 'rounded-[6px] border border-red-300 bg-red-50 text-red-700 px-4 py-3 text-sm font-inter font-semibold';
            profitBox.textContent = `Net Loss at expected price: ${fmtAed(profitOrLoss)}`;
        }

        const rows = [
            { label: 'Cash back at expected price', value: fmtAed(cashBack), bold: true },
            { label: 'Gross equity (resale minus remaining)', value: fmtAed(equity) },
            { label: `Commission (${commRate}%${vatComm ? ' + 5% VAT' : ''})`, value: fmtAed(commissionCost) },
            { label: 'Developer NOC & transfer cost', value: fmtAed(nocCost) },
            { label: 'Total put in (paid + sunk costs)', value: fmtAed(totalPutIn) },
            { label: 'Premium at expected price', value: `${premiumExpectedPct.toFixed(1)}%` },
            { label: 'Paid share (confirm developer condition in writing)', value: `${paidSharePct.toFixed(1)}%` },
        ];

        const rowsBox = el('rows');
        rowsBox.innerHTML = '';
        rows.forEach((r) => {
            const div = document.createElement('div');
            div.className = 'py-2.5 flex items-center justify-between gap-4';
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

        const msg = `Assalamualaikum, I used the sell off plan break-even calculator. Original price ${fmtAed(originalPrice)}, paid ${fmtAed(paidAmount)}, remaining ${fmtAed(remainingPlan)}, expected resale ${fmtAed(expectedResale)}. Break-even price shown ${fmtAed(breakEvenPrice)}, cash back ${fmtAed(cashBack)}. Please confirm my developer NOC condition and what my unit can realistically sell for. Page: ${window.location.href}`;
        const waBtn = el('wa_btn');
        if (waBtn) waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;

        el('placeholder').classList.add('hidden');
        el('result_body').classList.remove('hidden');
        if (window.innerWidth < 1024) {
            el('result_panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
})();
</script>

