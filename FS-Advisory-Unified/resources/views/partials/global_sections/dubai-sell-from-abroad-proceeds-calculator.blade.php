@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Sell Your Dubai Property From Abroad — Net Proceeds Calculator';
    $subtitle = $secData['subtitle'] ?? 'OVERSEAS SELLER NET PROCEEDS CALCULATOR';
    $intro = $secData['body'] ?? 'Estimate your net proceeds in hand after mortgage settlement, developer dues, commission, and transfer costs without travelling to Dubai.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'sfa_' . ($secModel->id ?? uniqid());
    $defaultWa = 'https://wa.me/971524474422?text=' . urlencode('Assalamualaikum, I live abroad and want to sell my Dubai property. Please help me work out my net proceeds and the POA steps.');
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-sell-from-abroad-proceeds-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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

        <!-- 2-Column Layout: Form Left, Result Panel Right -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT: CALCULATOR FORM -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <form id="{{ $uid }}_form" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="{{ $uid }}_expected_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Expected sale price (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_expected_price" placeholder="e.g. 2,000,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_expected_price" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_mortgage_balance" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Mortgage balance (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_mortgage_balance" value="0" placeholder="e.g. 800,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Use the figure on your bank liability letter if you have it.</p>
                            <p id="{{ $uid }}_err_mortgage_balance" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_dues" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Dues and service charges (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_dues" value="0" placeholder="e.g. 12,000"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Amount needed to clear the developer account for the NOC.</p>
                            <p id="{{ $uid }}_err_dues" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_noc_other" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                NOC & other seller costs (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_noc_other" value="0" placeholder="e.g. 525"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Developer NOC fee and any other seller costs you already know.</p>
                            <p id="{{ $uid }}_err_noc_other" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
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
                    </div>

                    <!-- Mortgage-only controls -->
                    <div id="{{ $uid }}_mortgage_extras" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-[#E8E3DA]">
                        <div class="flex flex-col justify-center">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="{{ $uid }}_early_settlement_toggle" checked class="w-4 h-4 accent-[#1C1B1A] rounded">
                                <span class="font-inter text-xs font-semibold text-[#1C1B1A]">Include early settlement estimate</span>
                            </label>
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">
                                Estimate within the Central Bank cap (lower of 1% of balance or AED 10,000, plus 5% VAT), confirmed by the bank liability letter.
                            </p>
                        </div>

                        <div>
                            <label for="{{ $uid }}_release_charges" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Mortgage release charges (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="{{ $uid }}_release_charges" value="0" placeholder="e.g. 1,605"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="{{ $uid }}_err_release_charges" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                            Check my result
                        </button>
                        <p class="mt-2 text-center font-inter text-[11px] text-[#858585]">
                            Proceeds are paid in the owner name. No personal data is stored.
                        </p>
                    </div>
                </form>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Net Proceeds Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Instant Calculation</span>
                </div>

                <!-- Placeholder -->
                <div id="{{ $uid }}_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your property figures to see net proceeds</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        Your estimated net proceeds in hand, itemised deduction lines, and net share of the sale price will appear right here without reloading.
                    </p>
                </div>

                <!-- Live Calculated Result -->
                <div id="{{ $uid }}_result_body" class="hidden space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p class="font-inter text-[11px] font-semibold uppercase tracking-wider text-[#858585]">Estimated Net Proceeds in Hand</p>
                        <p id="{{ $uid }}_net_proceeds_big" class="font-playfair text-3xl sm:text-4xl font-semibold text-[#1C1B1A] mt-1"></p>
                        <p id="{{ $uid }}_net_share_text" class="font-inter text-xs text-[#4A4843] mt-1"></p>
                    </div>

                    <div id="{{ $uid }}_shortfall_warn" class="hidden rounded-[6px] border border-red-300 bg-red-50 px-3.5 py-2.5 text-xs font-inter text-red-800">
                        The sale would not clear the mortgage and costs, and the shortfall would need to be paid in.
                    </div>

                    <div id="{{ $uid }}_rows" class="divide-y divide-[#E8E3DA]"></div>
                </div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => $uid . '_wa_btn',
                    'waHref' => $defaultWa,
                    'waLabel' => 'Send my net proceeds result on WhatsApp',
                ])

                <p class="font-inter text-[11px] text-[#858585]">
                    Proceeds are paid in the owner name. This is an estimate, not legal advice.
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

    function parseNum(str) {
        if (str === null || str === undefined) return NaN;
        const cleaned = String(str).replace(/,/g, '').replace(/\s+/g, '').trim();
        if (cleaned === '') return NaN;
        return Number(cleaned);
    }

    function fmtAed(n) {
        const rounded = Math.round(n);
        return (rounded < 0 ? '-AED ' : 'AED ') + Math.abs(rounded).toLocaleString('en-US');
    }

    function clearErrors() {
        document.querySelectorAll(`[id^="${uid}_err_"]`).forEach((p) => {
            p.textContent = '';
            p.classList.add('hidden');
        });
        document.querySelectorAll(`#${uid}_form input`).forEach((i) => i.classList.remove('border-red-500'));
    }

    function setError(suffix, msg) {
        const inp = el(suffix);
        const err = el(`err_${suffix}`);
        if (inp) inp.classList.add('border-red-500');
        if (err) {
            err.textContent = msg;
            err.classList.remove('hidden');
        }
    }

    function toggleMortgageExtras() {
        const m = parseNum(el('mortgage_balance').value);
        const show = !isNaN(m) && m > 0;
        el('mortgage_extras').classList.toggle('hidden', !show);
    }

    el('mortgage_balance').addEventListener('input', toggleMortgageExtras);
    toggleMortgageExtras();

    el('form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearErrors();

        const expectedPrice = parseNum(el('expected_price').value);
        const mortgage = parseNum(el('mortgage_balance').value);
        const dues = parseNum(el('dues').value);
        const commRate = parseNum(el('commission_rate').value);
        const vatComm = el('vat_commission').checked;
        const nocRaw = el('noc_other').value.trim();
        const nocOther = nocRaw === '' ? 0 : parseNum(nocRaw);
        const earlyOn = el('early_settlement_toggle').checked;
        const relRaw = el('release_charges').value.trim();
        const releaseCharges = relRaw === '' ? 0 : parseNum(relRaw);

        let valid = true;
        if (isNaN(expectedPrice) || expectedPrice <= 0) { setError('expected_price', 'Enter an expected sale price greater than 0.'); valid = false; }
        if (isNaN(mortgage) || mortgage < 0) { setError('mortgage_balance', 'Mortgage balance must be 0 or more.'); valid = false; }
        if (isNaN(dues) || dues < 0) { setError('dues', 'Dues and service charges must be 0 or more.'); valid = false; }
        if (isNaN(commRate) || commRate < 0 || commRate > 10) { setError('commission_rate', 'Commission rate must be between 0% and 10%.'); valid = false; }
        if (isNaN(nocOther) || nocOther < 0) { setError('noc_other', 'NOC and other costs must be 0 or more.'); valid = false; }
        if (mortgage > 0 && (isNaN(releaseCharges) || releaseCharges < 0)) { setError('release_charges', 'Release charges must be 0 or more.'); valid = false; }
        if (!valid) return;

        const rExpected = Math.round(expectedPrice);
        const rMortgage = Math.round(mortgage);
        const rDues = Math.round(dues);
        const rCommission = Math.round(expectedPrice * (commRate / 100) * (vatComm ? 1.05 : 1));
        const rNocOther = Math.round(nocOther);
        const rEarlySettlement = (rMortgage > 0 && earlyOn)
            ? Math.round(Math.min(mortgage * 0.01, 10000) * 1.05)
            : 0;
        const rRelease = rMortgage > 0 ? Math.round(releaseCharges) : 0;

        const totalDeductions = rMortgage + rDues + rCommission + rNocOther + rEarlySettlement + rRelease;
        const netProceeds = rExpected - totalDeductions;
        const netSharePct = (netProceeds / rExpected) * 100;

        const bigEl = el('net_proceeds_big');
        bigEl.textContent = fmtAed(netProceeds);
        bigEl.classList.toggle('text-red-600', netProceeds < 0);
        bigEl.classList.toggle('text-[#1C1B1A]', netProceeds >= 0);

        el('net_share_text').textContent = `Net share of sale price: ${netSharePct.toFixed(1)}%`;
        el('shortfall_warn').classList.toggle('hidden', netProceeds >= 0);

        const rows = [
            { label: 'Expected sale price', value: fmtAed(rExpected) },
            { label: 'Mortgage balance', value: fmtAed(rMortgage) },
            { label: 'Dues & service charges (NOC clearance)', value: fmtAed(rDues) },
            { label: `Agency commission (${commRate}%${vatComm ? ' + 5% VAT' : ''})`, value: fmtAed(rCommission) },
            { label: 'NOC & other seller costs', value: fmtAed(rNocOther) },
        ];
        if (rMortgage > 0) {
            rows.push({ label: 'Early settlement estimate (within CB cap)', value: fmtAed(rEarlySettlement) });
            rows.push({ label: 'Mortgage release charges', value: fmtAed(rRelease) });
        }
        rows.push({ label: 'Total deductions', value: fmtAed(totalDeductions), bold: true });
        rows.push({ label: 'Net proceeds in hand', value: fmtAed(netProceeds), bold: true });

        const rowsBox = el('rows');
        rowsBox.innerHTML = '';
        rows.forEach((r) => {
            const div = document.createElement('div');
            div.className = 'py-2.5 flex items-center justify-between gap-4';
            const l = document.createElement('span');
            l.className = `text-xs font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'font-medium text-[#4A4843]'}`;
            l.textContent = r.label;
            const v = document.createElement('span');
            v.className = `text-xs sm:text-sm font-inter ${r.bold ? 'font-bold text-[#1C1B1A]' : 'text-[#1C1B1A]'}`;
            v.textContent = r.value;
            div.appendChild(l);
            div.appendChild(v);
            rowsBox.appendChild(div);
        });

        const msg = `Assalamualaikum, I live abroad and want to sell my Dubai property. Expected price AED ${rExpected.toLocaleString('en-US')}, mortgage AED ${rMortgage.toLocaleString('en-US')}, dues AED ${rDues.toLocaleString('en-US')}. Net proceeds shown ${fmtAed(netProceeds)}. Please guide me on the POA route and confirm my exact figures. Page: ${window.location.href}`;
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

