@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Rent vs Buy Calculator';
    $subtitle = $secData['subtitle'] ?? 'TRUE NET COST, EQUITY & BREAK-EVEN YEAR';
    $intro = $secData['body'] ?? 'Compare renting versus buying in Dubai over your exact stay horizon, including buying/selling fees, mortgage interest, Ejari, and opportunity cost.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'rvb_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Hello FS Advisory, I would like to review my Dubai Rent vs Buy calculation.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-rent-vs-buy-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                <form id="{{ $uid }}_form" novalidate class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="{{ $uid }}_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                1. Annual rent for the same home (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" min="1" step="any" id="{{ $uid }}_rent" value="68000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_err_rent" class="hidden text-[11px] text-red-600 mt-1"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                2. Home price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" min="1" step="any" id="{{ $uid }}_price" value="1100000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_err_price" class="hidden text-[11px] text-red-600 mt-1"></p>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="{{ $uid }}_residency" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                3. Residency status
                            </label>
                            <select id="{{ $uid }}_residency" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="uae_first">UAE national, first home</option>
                                <option value="expat_first" selected>Resident expat, first home</option>
                                <option value="uae_second">UAE national, second home or investment</option>
                                <option value="expat_second">Resident expat, second home or investment</option>
                                <option value="non_resident">Non-resident buyer (planning figure, banks differ)</option>
                                <option value="offplan">Off-plan purchase with mortgage</option>
                            </select>
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">This sets your minimum down payment.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <div class="flex justify-between items-center mb-1">
                                <label for="{{ $uid }}_years" class="font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider">
                                    4. Years you will stay
                                </label>
                                <span id="{{ $uid }}_years_val" class="font-inter text-xs font-bold text-[#9E7B3B]">7 years</span>
                            </div>
                            <input type="range" min="1" max="25" step="1" id="{{ $uid }}_years" value="7" class="w-full accent-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_down_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                5. Down payment (%)
                            </label>
                            <input type="number" min="5" max="100" step="1" id="{{ $uid }}_down_pct" value="20"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                            <p id="{{ $uid }}_down_warn" class="hidden text-[11px] text-[#7A5410] mt-1 font-inter">
                                Below the usual minimum for this residency status. Your bank decides the final loan.
                            </p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                6. Mortgage rate (% per year)
                            </label>
                            <input type="number" min="0" max="20" step="0.1" id="{{ $uid }}_rate" value="4.5"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>

                        <div>
                            <label for="{{ $uid }}_term" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                7. Mortgage term (years)
                            </label>
                            <select id="{{ $uid }}_term" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                                <option value="15">15 years</option>
                                <option value="20">20 years</option>
                                <option value="25" selected>25 years</option>
                            </select>
                        </div>

                        <div>
                            <label for="{{ $uid }}_service" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                8. Service charges &amp; maintenance / yr (AED)
                            </label>
                            <input type="number" min="0" step="any" id="{{ $uid }}_service" value="17500"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A]">
                        </div>
                    </div>

                    <!-- Advanced Collapsed -->
                    <div class="border-t border-[#E8E3DA] pt-3">
                        <button type="button" id="{{ $uid }}_adv_btn" class="font-inter text-xs font-semibold text-[#9E7B3B] underline cursor-pointer">
                            + Advanced assumptions (rent rise, growth, fees)
                        </button>
                        <div id="{{ $uid }}_adv_box" class="hidden mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px]">
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">9. Rent rise (% / yr)</label>
                                <input type="number" min="0" max="20" step="0.5" id="{{ $uid }}_rent_rise" value="2" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">10. Home price growth (% / yr)</label>
                                <input type="number" min="-10" max="20" step="0.5" id="{{ $uid }}_price_growth" value="0" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">11. Return on cash kept invested (% / yr)</label>
                                <input type="number" min="0" max="20" step="0.5" id="{{ $uid }}_inv_return" value="4" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">12. Buying fees (% of price)</label>
                                <input type="number" min="0" max="20" step="0.1" id="{{ $uid }}_buy_fees_pct" value="7.5" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">13. Selling fee (% of sale price)</label>
                                <input type="number" min="0" max="15" step="0.1" id="{{ $uid }}_sell_fee_pct" value="2.1" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">14. Rent agent commission (% incl. VAT)</label>
                                <input type="number" min="0" max="15" step="0.25" id="{{ $uid }}_rent_comm_pct" value="5.25" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">15. Ejari fee / yr (AED)</label>
                                <input type="number" min="0" step="10" id="{{ $uid }}_ejari" value="220" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm">
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Year-by-year table -->
                <div class="pt-3 border-t border-[#E8E3DA]">
                    <button type="button" id="{{ $uid }}_chart_btn" class="font-inter text-xs font-semibold text-[#1C1B1A] underline cursor-pointer">
                        + Year-by-year net cost table (Years 1–25)
                    </button>
                    <div id="{{ $uid }}_chart_box" class="hidden mt-3 max-h-64 overflow-y-auto border border-[#E8E3DA] rounded-[6px]">
                        <table class="w-full text-xs font-inter text-left">
                            <thead class="bg-[#FAF8F5] text-[#1C1B1A] sticky top-0">
                                <tr>
                                    <th class="px-3 py-2">Year</th>
                                    <th class="px-3 py-2 text-right">Net Cost Renting</th>
                                    <th class="px-3 py-2 text-right">Net Cost Buying</th>
                                </tr>
                            </thead>
                            <tbody id="{{ $uid }}_yearly_tbody" class="divide-y divide-[#E8E3DA]"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Methodology Expandable -->
                <div class="pt-2 border-t border-[#E8E3DA]">
                    <button type="button" id="{{ $uid }}_meth_btn" class="font-inter text-xs font-semibold text-[#1C1B1A] underline cursor-pointer">
                        + How this calculator works (Methodology)
                    </button>
                    <p id="{{ $uid }}_meth_box" class="hidden mt-2 text-xs font-inter text-[#4A4843] leading-relaxed bg-[#FAF8F5] p-3.5 rounded-[6px] border border-[#E8E3DA]">
                        How this calculator works. Renting counts the agent commission once, the rent each year with the rent rise you choose, and the Ejari fee each year, minus what the cash you would have used to buy could earn if kept invested. Buying counts the down payment and buying fees at the start, mortgage payments and service charges while you stay, and gives back the sale price minus the selling fee and the remaining loan at the end. The down payment and loan principal you repay are not a cost because you keep that equity when you sell. Dubai Municipality housing fee and utility bills are not counted on either side because tenant and owner-occupier both pay housing fee on rental value, and utilities depend on use. The refundable rent deposit is not counted. Price growth starts at 0 percent because growth is not guaranteed.
                    </p>
                </div>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4 lg:sticky lg:top-24 border-t-[4px] border-t-[#B08D57] print:border-0 print:shadow-none" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Rent vs Buy Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Live Calculation</span>
                </div>

                <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                    <p id="{{ $uid }}_verdict_title" class="font-playfair text-2xl font-semibold text-[#1C1B1A]"></p>
                    <p id="{{ $uid }}_breakeven_text" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1"></p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs font-inter">
                    <div class="p-3 bg-[#FAF8F5] rounded-[6px] border border-[#E8E3DA]">
                        <p class="text-[#858585]">Cash needed to buy</p>
                        <p id="{{ $uid }}_cash_buy" class="font-bold text-sm text-[#1C1B1A] mt-0.5"></p>
                    </div>
                    <div class="p-3 bg-[#FAF8F5] rounded-[6px] border border-[#E8E3DA]">
                        <p class="text-[#858585]">Monthly mortgage</p>
                        <p id="{{ $uid }}_monthly_mort" class="font-bold text-sm text-[#1C1B1A] mt-0.5"></p>
                    </div>
                </div>

                <!-- Payment Breakdown Table -->
                <div class="border border-[#E8E3DA] rounded-[6px] overflow-hidden">
                    <table class="w-full text-xs font-inter">
                        <thead class="bg-[#FAF8F5] text-[#1C1B1A]">
                            <tr>
                                <th class="px-3 py-2 text-left">Payment Breakdown</th>
                                <th class="px-3 py-2 text-right">Rent</th>
                                <th class="px-3 py-2 text-right">Buy</th>
                            </tr>
                        </thead>
                        <tbody id="{{ $uid }}_bd_tbody" class="divide-y divide-[#E8E3DA]"></tbody>
                    </table>
                </div>

                <div class="print:hidden">
                    <button type="button" id="{{ $uid }}_print_btn"
                        class="w-full py-2.5 px-4 rounded-[6px] bg-white border border-[#1C1B1A] hover:bg-[#FAF8F5] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase transition cursor-pointer">
                        Print Result
                    </button>
                </div>

                <div class="print:hidden">
                    @include('partials.global_sections.calculator-action-buttons', [
                        'waId' => $uid . '_wa_btn',
                        'waHref' => $defaultWa,
                        'waLabel' => 'WhatsApp My Result',
                    ])
                </div>

                <p class="font-inter text-[11px] text-[#858585]">
                    Estimate only. Test price growth at 0 percent and mortgage rate higher than your fixed rate.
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
    let downEditedManually = false;

    function fmtAed(n, forceMinus = false) {
        const r = Math.round(n);
        if (forceMinus && r > 0) return `-AED ${r.toLocaleString('en-US')}`;
        return (r < 0 ? '-AED ' : 'AED ') + Math.abs(r).toLocaleString('en-US');
    }

    function getMinDown(residency, price) {
        switch (residency) {
            case 'uae_first': return price <= 5000000 ? 15 : 25;
            case 'expat_first': return price <= 5000000 ? 20 : 30;
            case 'uae_second': return 35;
            case 'expat_second': return 40;
            case 'non_resident': return 50;
            case 'offplan': return 50;
            default: return 20;
        }
    }

    function calcForHorizon(stayYears, inputs) {
        const { rent, price, downPct, rate, term, service, rentRise, priceGrowth, invReturn, buyFeesPct, sellFeePct, rentCommPct, ejari } = inputs;
        const downFrac = downPct / 100;
        const loan = downPct >= 100 ? 0 : price * (1 - downFrac);
        const totalMonths = term * 12;
        const stayMonths = Math.min(stayYears * 12, totalMonths);
        const r = (rate / 100) / 12;

        let monthlyPmt = 0;
        if (loan > 0) {
            monthlyPmt = r === 0 ? (loan / totalMonths) : (loan * r / (1 - Math.pow(1 + r, -totalMonths)));
        }

        let balance = loan;
        let interestPaid = 0;
        let paymentsMade = 0;
        for (let m = 1; m <= stayMonths; m++) {
            const interest = r === 0 ? 0 : balance * r;
            const principal = Math.min(balance, monthlyPmt - interest);
            interestPaid += interest;
            balance = Math.max(0, balance - principal);
            paymentsMade += (interest + principal);
        }

        const upfrontBuy = price * downFrac + price * (buyFeesPct / 100);
        let rentTotal = 0;
        for (let y = 0; y < stayYears; y++) {
            rentTotal += rent * Math.pow(1 + rentRise / 100, y);
        }
        const rentAgentComm = rent * (rentCommPct / 100);
        const ejariTotal = ejari * stayYears;
        const invGain = upfrontBuy * (Math.pow(1 + invReturn / 100, stayYears) - 1);

        const salePrice = price * Math.pow(1 + priceGrowth / 100, stayYears);
        const sellingFee = salePrice * (sellFeePct / 100);
        const netSaleProceeds = salePrice - sellingFee - balance;

        const rentInitial = rentAgentComm;
        const rentRecurring = rentTotal + ejariTotal;
        const rentMoneyBack = invGain;
        const rentNet = rentInitial + rentRecurring - rentMoneyBack;

        const buyInitial = upfrontBuy;
        const buyRecurring = paymentsMade + service * stayYears;
        const buyMoneyBack = netSaleProceeds;
        const buyNet = buyInitial + buyRecurring - buyMoneyBack;

        return { loan, monthlyPmt, upfrontBuy, rentInitial, rentRecurring, rentMoneyBack, rentNet, buyInitial, buyRecurring, buyMoneyBack, buyNet };
    }

    function runCalc() {
        const rent = parseFloat(el('rent').value);
        const price = parseFloat(el('price').value);
        el('err_rent').classList.add('hidden');
        el('err_price').classList.add('hidden');
        if (!(rent > 0)) { el('err_rent').textContent = 'Enter annual rent above 0.'; el('err_rent').classList.remove('hidden'); return; }
        if (!(price > 0)) { el('err_price').textContent = 'Enter home price above 0.'; el('err_price').classList.remove('hidden'); return; }

        const residency = el('residency').value;
        const minDown = getMinDown(residency, price);
        if (!downEditedManually) {
            el('down_pct').value = minDown;
        }
        const downPct = Math.min(100, Math.max(5, parseFloat(el('down_pct').value) || minDown));
        el('down_warn').classList.toggle('hidden', downPct >= minDown);

        const years = parseInt(el('years').value, 10) || 7;
        el('years_val').textContent = `${years} ${years === 1 ? 'year' : 'years'}`;

        const inputs = {
            rent, price, downPct,
            rate: parseFloat(el('rate').value) || 0,
            term: parseInt(el('term').value, 10) || 25,
            service: parseFloat(el('service').value) || 0,
            rentRise: parseFloat(el('rent_rise').value) || 0,
            priceGrowth: parseFloat(el('price_growth').value) || 0,
            invReturn: parseFloat(el('inv_return').value) || 0,
            buyFeesPct: parseFloat(el('buy_fees_pct').value) || 0,
            sellFeePct: parseFloat(el('sell_fee_pct').value) || 0,
            rentCommPct: parseFloat(el('rent_comm_pct').value) || 0,
            ejari: parseFloat(el('ejari').value) || 0,
        };

        const res = calcForHorizon(years, inputs);

        let breakEvenYear = null;
        const tbody = el('yearly_tbody');
        tbody.innerHTML = '';
        for (let y = 1; y <= 25; y++) {
            const yrRes = calcForHorizon(y, inputs);
            if (breakEvenYear === null && yrRes.buyNet <= yrRes.rentNet) {
                breakEvenYear = y;
            }
            const tr = document.createElement('tr');
            tr.className = y === years ? 'bg-[#FAF5EC] font-semibold' : '';
            tr.innerHTML = `<td class="px-3 py-1.5">Year ${y}</td><td class="px-3 py-1.5 text-right">${fmtAed(yrRes.rentNet)}</td><td class="px-3 py-1.5 text-right">${fmtAed(yrRes.buyNet)}</td>`;
            tbody.appendChild(tr);
        }

        const diff = Math.abs(res.buyNet - res.rentNet);
        el('verdict_title').textContent = res.rentNet <= res.buyNet
            ? `Renting costs ${fmtAed(diff)} less over ${years} years`
            : `Buying costs ${fmtAed(diff)} less over ${years} years`;
        el('breakeven_text').textContent = breakEvenYear !== null
            ? `Break-even year: Year ${breakEvenYear}`
            : 'Buying does not break even within 25 years on these figures.';

        el('cash_buy').textContent = fmtAed(res.upfrontBuy);
        el('monthly_mort').textContent = fmtAed(res.monthlyPmt);

        const bd = el('bd_tbody');
        bd.innerHTML = `
            <tr><td class="px-3 py-2 text-[#4A4843]">Initial payments</td><td class="px-3 py-2 text-right">${fmtAed(res.rentInitial)}</td><td class="px-3 py-2 text-right">${fmtAed(res.buyInitial)}</td></tr>
            <tr><td class="px-3 py-2 text-[#4A4843]">Recurring payments (${years} yrs)</td><td class="px-3 py-2 text-right">${fmtAed(res.rentRecurring)}</td><td class="px-3 py-2 text-right">${fmtAed(res.buyRecurring)}</td></tr>
            <tr><td class="px-3 py-2 text-[#4A4843]">Money back at end</td><td class="px-3 py-2 text-right">${fmtAed(res.rentMoneyBack, true)}</td><td class="px-3 py-2 text-right">${fmtAed(res.buyMoneyBack, true)}</td></tr>
            <tr class="bg-[#FAF8F5] font-bold"><td class="px-3 py-2 text-[#1C1B1A]">Net cost over ${years} yrs</td><td class="px-3 py-2 text-right text-[#1C1B1A]">${fmtAed(res.rentNet)}</td><td class="px-3 py-2 text-right text-[#1C1B1A]">${fmtAed(res.buyNet)}</td></tr>
        `;

        const waMsg = `Hello FS Advisory, Rent vs Buy (${years} yrs): Rent ${fmtAed(rent)}/yr, Price ${fmtAed(price)}, Net Rent ${fmtAed(res.rentNet)}, Net Buy ${fmtAed(res.buyNet)} (${el('verdict_title').textContent}). Page: ${window.location.href}`;
        const waBtn = el('wa_btn');
        if (waBtn) waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMsg)}`;
    }

    el('residency').addEventListener('change', () => { downEditedManually = false; runCalc(); });
    el('price').addEventListener('input', () => { downEditedManually = false; runCalc(); });
    el('down_pct').addEventListener('input', () => { downEditedManually = true; runCalc(); });
    el('adv_btn').addEventListener('click', () => el('adv_box').classList.toggle('hidden'));
    el('chart_btn').addEventListener('click', () => el('chart_box').classList.toggle('hidden'));
    el('meth_btn').addEventListener('click', () => el('meth_box').classList.toggle('hidden'));
    el('print_btn').addEventListener('click', () => window.print());

    document.querySelectorAll(`#${uid}_form input, #${uid}_form select`).forEach((inp) => {
        if (inp.id !== `${uid}_down_pct` && inp.id !== `${uid}_price` && inp.id !== `${uid}_residency`) {
            inp.addEventListener('input', runCalc);
            inp.addEventListener('change', runCalc);
        }
    });
    runCalc();
})();
</script>

