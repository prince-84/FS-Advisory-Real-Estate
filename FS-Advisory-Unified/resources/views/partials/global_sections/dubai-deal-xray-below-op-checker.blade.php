@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Dubai Below OP Deal Checker: Discount and Cash Needed';
    $subtitle = $secData['subtitle'] ?? 'BELOW ORIGINAL PRICE & CASH BREAKDOWN';
    $intro = $secData['body'] ?? 'Verify the real discount vs original price, cash needed now, remaining developer balance, and document red flags.';
@endphp

<section id="dubai-deal-xray-below-op-checker" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <form id="belowOpForm" novalidate class="space-y-6">
                    <!-- Group 1: The deal -->
                    <div class="space-y-4">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B] border-b border-[#E8E3DA] pb-1.5">The Deal</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="op_orig" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Original price paid to developer (AED) *</label>
                                <input type="text" inputmode="numeric" id="op_orig" placeholder="e.g. 1,500,000"
                                    class="op-curr w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                                <p id="err_op_orig" class="hidden text-[11px] text-red-600 mt-1"></p>
                            </div>
                            <div>
                                <label class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Original price already includes 4% DLD fee?</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="cursor-pointer"><input type="radio" name="op_incl_dld" value="No" checked class="peer sr-only"><span class="block text-center py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-semibold peer-checked:bg-[#1C1B1A] peer-checked:text-white">No</span></label>
                                    <label class="cursor-pointer"><input type="radio" name="op_incl_dld" value="Yes" class="peer sr-only"><span class="block text-center py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-semibold peer-checked:bg-[#1C1B1A] peer-checked:text-white">Yes</span></label>
                                </div>
                            </div>
                            <div>
                                <label for="op_asking" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Seller asking price (AED) *</label>
                                <input type="text" inputmode="numeric" id="op_asking" placeholder="e.g. 1,350,000"
                                    class="op-curr w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                                <p id="err_op_asking" class="hidden text-[11px] text-red-600 mt-1"></p>
                            </div>
                            <div>
                                <label for="op_paid" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Amount seller paid to developer (AED) *</label>
                                <input type="text" inputmode="numeric" id="op_paid" placeholder="e.g. 600,000"
                                    class="op-curr w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                                <p id="err_op_paid" class="hidden text-[11px] text-red-600 mt-1"></p>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="op_rem" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Remaining balance owed to developer (AED) *</label>
                                <input type="text" inputmode="numeric" id="op_rem" placeholder="e.g. 900,000"
                                    class="op-curr w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                                <p id="err_op_rem" class="hidden text-[11px] text-red-600 mt-1"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Group 2: Transfer costs -->
                    <div class="space-y-4">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B] border-b border-[#E8E3DA] pb-1.5">Transfer Costs</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="op_dld_basis" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">DLD fee calculated on</label>
                                <select id="op_dld_basis" class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter">
                                    <option value="asking">Asking price</option>
                                    <option value="original">Original price</option>
                                </select>
                            </div>
                            <div>
                                <label for="op_agency" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Agency fee (AED)</label>
                                <input type="text" inputmode="numeric" id="op_agency" value="0" class="op-curr w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                            </div>
                            <div>
                                <label for="op_other" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Other transfer fees (AED)</label>
                                <input type="text" inputmode="numeric" id="op_other" value="0" class="op-curr w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                            </div>
                        </div>
                    </div>

                    <!-- Group 3: Rent outlook -->
                    <div class="space-y-4">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B] border-b border-[#E8E3DA] pb-1.5">Rent Outlook (Optional)</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="op_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Expected yearly rent (AED)</label>
                                <input type="text" inputmode="numeric" id="op_rent" placeholder="e.g. 90,000" class="op-curr w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                            </div>
                            <div>
                                <label for="op_sc" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">Yearly service charge (AED)</label>
                                <input type="text" inputmode="numeric" id="op_sc" placeholder="e.g. 15,000" class="op-curr w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                            </div>
                        </div>
                    </div>

                    <!-- Group 4: Documents checked -->
                    <div class="space-y-3">
                        <h3 class="font-inter text-xs font-bold uppercase tracking-wider text-[#9E7B3B] border-b border-[#E8E3DA] pb-1.5">Documents Checked</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs font-inter">
                            <label class="flex items-center gap-2 p-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] cursor-pointer">
                                <input type="checkbox" id="op_proof_seen" class="accent-[#BFA16A]"> <span>OP proof seen</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] cursor-pointer">
                                <input type="checkbox" id="op_noc_ok" class="accent-[#BFA16A]"> <span>NOC confirmed</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] cursor-pointer">
                                <input type="checkbox" id="op_bal_ok" class="accent-[#BFA16A]"> <span>Balance confirmed</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition cursor-pointer">
                        Check my result
                    </button>
                </form>
            </div>

            <!-- RIGHT: RESULT -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Deal X-Ray Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">AED Only</span>
                </div>

                <div id="bx_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter deal numbers and click Check my result</p>
                    <p class="font-inter text-xs text-[#4A4843]">Calculates real discount, cash needed now, total cost, yields, and red flags.</p>
                </div>

                <div id="bx_result_body" class="hidden space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p id="bx_disc_label" class="font-inter text-[10px] uppercase tracking-wider text-[#858585]">Real Discount</p>
                        <p id="bx_disc_val" class="font-cinzel text-3xl text-[#1C1B1A] mt-0.5"></p>
                        <p id="bx_cash_now_line" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1"></p>
                    </div>

                    <div id="bx_lines" class="space-y-1.5 text-xs font-inter text-[#4A4843] border-b border-[#E8E3DA] pb-4"></div>
                    <ul id="bx_flags" class="space-y-2 text-xs font-inter"></ul>

                    <p class="text-[11px] font-inter text-[#858585] border-t border-[#E8E3DA] pt-3">
                        This checker verifies deal maths only. It is not a valuation.
                    </p>
                </div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => 'bx_wa_btn',
                    'waHref' => 'https://wa.me/971524474422?text=Hello%20FS%20Advisory%2C%20I%20found%20a%20below%20OP%20deal%20in%20Dubai%20and%20want%20it%20verified%20before%20I%20pay.%20Please%20guide%20me.',
                    'waLabel' => 'Send my result on WhatsApp',
                ])
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const form = document.getElementById('belowOpForm');
    if (!form) return;

    function pNum(v) {
        const c = String(v || '').replace(/[^\d]/g, '');
        return c === '' ? null : parseInt(c, 10);
    }
    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }

    let remTouched = false;
    document.getElementById('op_rem').addEventListener('input', () => { remTouched = true; });
    function suggestRem() {
        if (remTouched) return;
        const o = pNum(document.getElementById('op_orig').value);
        const p = pNum(document.getElementById('op_paid').value);
        if (o !== null && p !== null && o >= p) {
            document.getElementById('op_rem').value = (o - p).toLocaleString('en-US');
        }
    }
    document.getElementById('op_orig').addEventListener('input', suggestRem);
    document.getElementById('op_paid').addEventListener('input', suggestRem);

    document.querySelectorAll('.op-curr').forEach(inp => {
        inp.addEventListener('input', function() {
            const raw = this.value.replace(/[^\d]/g, '');
            this.value = raw === '' ? '' : Number(raw).toLocaleString('en-US');
        });
    });

    function setErr(id, msg) {
        const el = document.getElementById(id);
        el.textContent = msg || '';
        el.classList.toggle('hidden', !msg);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const orig = pNum(document.getElementById('op_orig').value);
        const inclDld = document.querySelector('input[name="op_incl_dld"]:checked')?.value === 'Yes';
        const asking = pNum(document.getElementById('op_asking').value);
        const paid = pNum(document.getElementById('op_paid').value);
        const rem = pNum(document.getElementById('op_rem').value);
        const dldBasis = document.getElementById('op_dld_basis').value;
        const agency = pNum(document.getElementById('op_agency').value) || 0;
        const other = pNum(document.getElementById('op_other').value) || 0;
        const rent = pNum(document.getElementById('op_rent').value) || 0;
        const sc = pNum(document.getElementById('op_sc').value) || 0;

        let ok = true;
        if (!orig || orig <= 0) { setErr('err_op_orig', 'Original price must be greater than zero.'); ok = false; } else setErr('err_op_orig', '');
        if (!asking || asking <= 0) { setErr('err_op_asking', 'Asking price must be greater than zero.'); ok = false; } else setErr('err_op_asking', '');
        if (paid === null || paid < 0 || (orig && paid > orig)) { setErr('err_op_paid', 'Paid amount cannot exceed original price.'); ok = false; } else setErr('err_op_paid', '');
        if (rem === null || rem < 0) { setErr('err_op_rem', 'Remaining balance is required.'); ok = false; } else setErr('err_op_rem', '');
        if (!ok) return;

        const adjOp = inclDld ? orig / 1.04 : orig;
        const discAmt = adjOp - asking;
        const discPct = (discAmt / adjOp) * 100;
        const cashToSeller = asking - rem;
        const dldFee = 0.04 * (dldBasis === 'asking' ? asking : adjOp);
        const cashNeededNow = cashToSeller + dldFee + agency + other;
        const totalCost = asking + dldFee + agency + other;
        const savingAfterFees = adjOp - totalCost;
        const paidPct = (paid / adjOp) * 100;

        document.getElementById('bx_disc_label').textContent = discAmt >= 0 ? 'Real Discount' : 'Premium Above Original Price';
        document.getElementById('bx_disc_val').textContent = Math.abs(discPct).toFixed(1) + '% (AED ' + fmt(Math.abs(discAmt)) + ')';
        document.getElementById('bx_cash_now_line').textContent = 'Cash needed now: AED ' + fmt(cashNeededNow);

        const lines = [
            '<div class="flex justify-between"><span>Adjusted original price:</span><strong>AED ' + fmt(adjOp) + '</strong></div>',
            '<div class="flex justify-between"><span>Cash to seller:</span><strong>AED ' + fmt(cashToSeller) + '</strong></div>',
            '<div class="flex justify-between"><span>DLD fee (4%):</span><strong>AED ' + fmt(dldFee) + '</strong></div>',
            '<div class="flex justify-between"><span>Agency + other fees:</span><strong>AED ' + fmt(agency + other) + '</strong></div>',
            '<div class="flex justify-between"><span>Balance still owed to developer:</span><strong>AED ' + fmt(rem) + '</strong></div>',
            '<div class="flex justify-between"><span>Total cost:</span><strong>AED ' + fmt(totalCost) + '</strong></div>',
            '<div class="flex justify-between"><span>Saving after fees vs OP:</span><strong>AED ' + fmt(savingAfterFees) + '</strong></div>',
            '<div class="flex justify-between"><span>Seller paid % of OP:</span><strong>' + paidPct.toFixed(1) + '%</strong></div>',
        ];
        if (rent > 0) {
            const grossY = (rent / totalCost) * 100;
            const netY = ((rent - sc) / totalCost) * 100;
            lines.push('<div class="flex justify-between"><span>Gross yield:</span><strong>' + grossY.toFixed(1) + '%</strong></div>');
            lines.push('<div class="flex justify-between"><span>Net yield:</span><strong>' + netY.toFixed(1) + '%</strong></div>');
            if (document.getElementById('op_sc').value.trim() === '') {
                lines.push('<div class="text-[11px] text-[#858585]">Net yield excludes service charges (left blank).</div>');
            }
        }
        document.getElementById('bx_lines').innerHTML = lines.join('');

        const flags = [];
        if (Math.abs((paid + rem) - adjOp) > 1000) flags.push('Paid amount and remaining balance do not add up to the original price. Confirm the developer statement.');
        if (cashToSeller < 0) flags.push('Strong warning: discount is larger than the amount the seller has paid. Verify with documents before any payment.');
        if (paidPct < 30) flags.push('Paid is below 30%: many developers require 30% or more paid before issuing an NOC.');
        if (!document.getElementById('op_proof_seen').checked) flags.push('Original price proof not seen yet. Ask for the SPA or Oqood record.');
        if (!document.getElementById('op_noc_ok').checked) flags.push('Developer NOC eligibility not confirmed yet.');
        if (!document.getElementById('op_bal_ok').checked) flags.push('Outstanding balance not confirmed with the developer yet.');
        if (inclDld) flags.push('Discount was recalculated after removing the included 4% DLD fee.');

        document.getElementById('bx_flags').innerHTML = flags.map(f =>
            '<li class="p-2.5 rounded-[6px] bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-2"><span>⚠</span><span>' + f + '</span></li>'
        ).join('');

        document.getElementById('bx_placeholder').classList.add('hidden');
        document.getElementById('bx_result_body').classList.remove('hidden');

        const waMsg = 'Hello FS Advisory, I checked a below OP deal on your website. Original price AED ' + fmt(orig) +
            ', asking price AED ' + fmt(asking) + ', discount ' + discPct.toFixed(1) + ' percent, cash needed now AED ' + fmt(cashNeededNow) +
            ', balance owed to developer AED ' + fmt(rem) + '. Please verify this deal for me.';
        document.getElementById('bx_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    });
})();
</script>

