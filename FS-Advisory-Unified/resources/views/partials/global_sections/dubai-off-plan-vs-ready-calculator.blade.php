@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Off-Plan vs Ready Property Calculator';
    $subtitle = $secData['subtitle'] ?? 'TRUE PREMIUM, LOST RENT & BREAK-EVEN COMPARISON';
    $intro = $secData['body'] ?? 'Compare an off-plan purchase against a ready home after lost net rent, payment plan time-value benefit, DLD waivers, and closing costs.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'opr_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Hello FS Advisory, I would like to compare an off-plan vs ready property in Dubai.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-off-plan-vs-ready-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
            <!-- LEFT: TWO-COLUMN INPUTS -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 print:hidden">
                <form id="{{ $uid }}_form" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Off-Plan Home -->
                        <div class="p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] space-y-3">
                            <p class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Off-Plan Home</p>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Off-plan price (AED) *</label>
                                <input type="number" min="1" step="any" id="{{ $uid }}_op_price" value="1500000" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                                <p id="{{ $uid }}_err_op_price" class="hidden text-[11px] text-red-600 mt-1"></p>
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Size (sq ft, optional)</label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_op_size" value="800" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Booking payment (%)</label>
                                <input type="number" min="0" max="100" step="0.1" id="{{ $uid }}_booking_pct" value="20" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Paid before handover (% incl. booking)</label>
                                <input type="number" min="0" max="100" step="0.1" id="{{ $uid }}_paid_before_pct" value="60" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Handover wait (months)</label>
                                <input type="number" min="1" max="120" step="1" id="{{ $uid }}_handover_months" value="36" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">DLD fee waived by developer (%)</label>
                                <select id="{{ $uid }}_dld_waiver" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                                    <option value="0" selected>0%</option>
                                    <option value="50">50%</option>
                                    <option value="100">100%</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Post-handover plan (months)</label>
                                <input type="number" min="0" max="120" step="1" id="{{ $uid }}_post_months" value="0" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                        </div>

                        <!-- Ready Home -->
                        <div class="p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] space-y-3">
                            <p class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Ready Home</p>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Ready comparable price (AED) *</label>
                                <input type="number" min="1" step="any" id="{{ $uid }}_ready_price" value="1400000" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                                <p id="{{ $uid }}_err_ready_price" class="hidden text-[11px] text-red-600 mt-1"></p>
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Size (sq ft, optional)</label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_ready_size" value="800" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Expected annual rent (AED)</label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_annual_rent" value="90000" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Running costs (% of rent)</label>
                                <input type="number" min="0" max="100" step="0.5" id="{{ $uid }}_running_pct" value="25" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Agency fee + VAT (%)</label>
                                <input type="number" min="0" max="10" step="0.1" id="{{ $uid }}_agency_pct" value="2.1" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Trustee &amp; admin fees (AED)</label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_trustee_fee" value="4200" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Your Money -->
                    <div class="p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Opportunity cost (% per year)</label>
                            <input type="number" min="0" max="25" step="0.25" id="{{ $uid }}_opp_pct" value="4" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Delay buffer (months)</label>
                            <input type="number" min="0" max="60" step="1" id="{{ $uid }}_delay_months" value="0" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                        Compare Off-Plan vs Ready
                    </button>
                </form>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4 lg:sticky lg:top-24 print:border-0 print:shadow-none" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">True Cost Comparison</span>
                    <span class="font-inter text-[11px] text-[#858585]">Live Result</span>
                </div>

                <div id="{{ $uid }}_result_body" class="space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p id="{{ $uid }}_true_label" class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#858585]">True Premium</p>
                        <p id="{{ $uid }}_true_value" class="font-playfair text-3xl sm:text-4xl font-semibold text-[#1C1B1A] mt-1"></p>
                        <p id="{{ $uid }}_verdict_line" class="font-inter text-xs text-[#4A4843] mt-1.5 leading-relaxed"></p>
                        <p id="{{ $uid }}_breakeven_line" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1"></p>
                    </div>

                    <div id="{{ $uid }}_rows" class="divide-y divide-[#E8E3DA]"></div>

                    <div class="space-y-1.5 text-[11px] font-inter text-[#5C5449] bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] p-3">
                        <p>&bull; Price growth is not counted in this comparison; future growth is not guaranteed.</p>
                        <p>&bull; Construction delay, developer risk, and resale restrictions are not priced in — test with Delay Buffer.</p>
                        <p>&bull; Mortgage limits differ: ready up to 80% LTV, off-plan up to 50% LTV (confirm with your bank).</p>
                        <p>&bull; Golden Visa (AED 2M+ property) 10-year visa benefit is not included in the cash calculation.</p>
                    </div>

                    <div class="print:hidden">
                        <button type="button" id="{{ $uid }}_print_btn"
                            class="w-full py-2.5 px-4 rounded-[6px] bg-white border border-[#1C1B1A] hover:bg-[#FAF8F5] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase transition cursor-pointer">
                            Print Result
                        </button>
                    </div>
                </div>

                <div class="print:hidden">
                    @include('partials.global_sections.calculator-action-buttons', [
                        'waId' => $uid . '_wa_btn',
                        'waHref' => $defaultWa,
                        'waLabel' => 'WhatsApp My Result',
                    ])
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const uid = @json($uid);
    const waNumber = '971524474422';
    const el = (s) => document.getElementById(`${uid}_${s}`);

    function fmtAed(n) {
        const r = Math.round(n);
        return (r < 0 ? '-AED ' : 'AED ') + Math.abs(r).toLocaleString('en-US');
    }

    function computeForPrice(opPrice, params) {
        const { bookingPct, paidBeforePct, handoverMonths, dldWaiverPct, postMonths, readyPrice, annualRent, runningPct, agencyPct, trusteeFee, oppPct, delayMonths } = params;
        const totalWait = handoverMonths + delayMonths;
        const lostNetRent = annualRent * (1 - runningPct / 100) * (totalWait / 12);

        const rMonth = (oppPct / 100) / 12;
        const discount = (amt, m) => (rMonth === 0 ? amt : amt / Math.pow(1 + rMonth, m));

        const bookingAmt = opPrice * (bookingPct / 100);
        const beforeAmt = opPrice * (Math.max(0, paidBeforePct - bookingPct) / 100);
        const remainderAmt = opPrice * (Math.max(0, 100 - paidBeforePct) / 100);

        let pv = bookingAmt;
        if (handoverMonths > 0 && beforeAmt > 0) {
            const perM = beforeAmt / handoverMonths;
            for (let m = 1; m <= handoverMonths; m++) pv += discount(perM, m);
        } else {
            pv += beforeAmt;
        }
        if (postMonths > 0 && remainderAmt > 0) {
            const perP = remainderAmt / postMonths;
            for (let m = 1; m <= postMonths; m++) pv += discount(perP, handoverMonths + m);
        } else {
            pv += discount(remainderAmt, handoverMonths);
        }

        const benefit = opPrice - pv;
        const dldWaiverSaving = opPrice * 0.04 * (dldWaiverPct / 100);
        const headlineGap = opPrice - readyPrice;
        const truePremium = headlineGap + lostNetRent - benefit - dldWaiverSaving;

        return { headlineGap, lostNetRent, benefit, dldWaiverSaving, truePremium };
    }

    function solveBreakEven(params) {
        let lo = 0, hi = params.readyPrice * 3;
        for (let i = 0; i < 60; i++) {
            const mid = (lo + hi) / 2;
            const res = computeForPrice(mid, params);
            if (res.truePremium > 0) hi = mid;
            else lo = mid;
        }
        return (lo + hi) / 2;
    }

    function runCalc() {
        const opPrice = parseFloat(el('op_price').value);
        const readyPrice = parseFloat(el('ready_price').value);
        el('err_op_price').classList.add('hidden');
        el('err_ready_price').classList.add('hidden');
        if (!(opPrice > 0)) { el('err_op_price').textContent = 'Enter off-plan price > 0.'; el('err_op_price').classList.remove('hidden'); return; }
        if (!(readyPrice > 0)) { el('err_ready_price').textContent = 'Enter ready price > 0.'; el('err_ready_price').classList.remove('hidden'); return; }

        const params = {
            bookingPct: parseFloat(el('booking_pct').value) || 0,
            paidBeforePct: parseFloat(el('paid_before_pct').value) || 0,
            handoverMonths: parseInt(el('handover_months').value, 10) || 0,
            dldWaiverPct: parseFloat(el('dld_waiver').value) || 0,
            postMonths: parseInt(el('post_months').value, 10) || 0,
            readyPrice,
            annualRent: parseFloat(el('annual_rent').value) || 0,
            runningPct: parseFloat(el('running_pct').value) || 0,
            agencyPct: parseFloat(el('agency_pct').value) || 0,
            trusteeFee: parseFloat(el('trustee_fee').value) || 0,
            oppPct: parseFloat(el('opp_pct').value) || 0,
            delayMonths: parseInt(el('delay_months').value, 10) || 0,
        };

        const res = computeForPrice(opPrice, params);
        const breakEvenPrice = solveBreakEven(params);

        const opSize = parseFloat(el('op_size').value) || 0;
        const readySize = parseFloat(el('ready_size').value) || 0;

        const opDldPaid = opPrice * 0.04 * (1 - params.dldWaiverPct / 100);
        const cashDayOne = opPrice * (params.bookingPct / 100) + opDldPaid;
        const cashBeforeHandover = opPrice * (params.paidBeforePct / 100) + opDldPaid;
        const readyTotalCash = readyPrice * (1 + 0.04 + params.agencyPct / 100) + params.trusteeFee;

        const isPremium = res.truePremium >= 0;
        el('true_label').textContent = isPremium ? 'True Premium (Off-Plan Costs More)' : 'True Saving (Off-Plan Saves)';
        el('true_value').textContent = fmtAed(Math.abs(res.truePremium));
        el('verdict_line').textContent = isPremium
            ? `Off-plan costs ${fmtAed(res.truePremium)} more in real terms. It only wins if the new building, payment plan or future growth is worth that to you.`
            : `Off-plan saves ${fmtAed(Math.abs(res.truePremium))} in real terms on these numbers.`;
        el('breakeven_line').textContent = `Break-even off-plan price: ${fmtAed(breakEvenPrice)}`;

        const rows = [
            { label: 'Headline price gap (off-plan minus ready)', value: fmtAed(res.headlineGap) },
        ];
        if (opSize > 0 && readySize > 0) {
            const opPsf = opPrice / opSize;
            const rPsf = readyPrice / readySize;
            const psfPrem = ((opPsf - rPsf) / rPsf) * 100;
            rows.push({ label: 'Price per sq ft (Off-Plan vs Ready)', value: `${fmtAed(opPsf)} vs ${fmtAed(rPsf)} (${psfPrem >= 0 ? '+' : ''}${psfPrem.toFixed(1)}%)` });
        }
        rows.push({ label: `Lost net rent (${params.handoverMonths + params.delayMonths} months)`, value: fmtAed(res.lostNetRent) });
        rows.push({ label: 'Payment plan time-value benefit', value: `-${fmtAed(res.benefit)}` });
        rows.push({ label: 'DLD waiver saving', value: `-${fmtAed(res.dldWaiverSaving)}` });
        rows.push({ label: 'Cash on day one (off-plan)', value: fmtAed(cashDayOne), bold: true });
        rows.push({ label: 'Cash before handover (off-plan)', value: fmtAed(cashBeforeHandover) });
        rows.push({ label: 'Ready home total cash (price + DLD + agency + trustee)', value: fmtAed(readyTotalCash), bold: true });

        const rowsBox = el('rows');
        rowsBox.innerHTML = '';
        rows.forEach((r) => {
            const div = document.createElement('div');
            div.className = 'py-2 flex items-center justify-between gap-4';
            div.innerHTML = `<span class="text-xs font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#4A4843]'}">${r.label}</span><span class="text-xs sm:text-sm font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#1C1B1A]'}">${r.value}</span>`;
            rowsBox.appendChild(div);
        });

        const waMsg = `Hello FS Advisory, Off-Plan vs Ready Comparison: Off-plan ${fmtAed(opPrice)}, Ready ${fmtAed(readyPrice)}, ${isPremium ? 'True Premium' : 'True Saving'} ${fmtAed(Math.abs(res.truePremium))}, Break-even ${fmtAed(breakEvenPrice)}, Day-1 cash ${fmtAed(cashDayOne)}. Page: ${window.location.href}`;
        const waBtn = el('wa_btn');
        if (waBtn) waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMsg)}`;
    }

    el('print_btn').addEventListener('click', () => window.print());
    document.querySelectorAll(`#${uid}_form input, #${uid}_form select`).forEach((inp) => {
        inp.addEventListener('input', runCalc);
        inp.addEventListener('change', runCalc);
    });
    el('form').addEventListener('submit', (e) => { e.preventDefault(); runCalc(); });
    runCalc();
})();
</script>

