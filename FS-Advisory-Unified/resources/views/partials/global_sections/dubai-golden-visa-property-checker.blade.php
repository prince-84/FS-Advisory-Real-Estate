@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Dubai Golden Visa Property Checker: Does Your Share Reach AED 2M?';
    $subtitle = $secData['subtitle'] ?? 'AED 2,000,000 SHARE & EQUITY CHECKER';
    $intro = $secData['body'] ?? 'Check whether your ownership share reaches the AED 2,000,000 threshold for UAE Golden Visa property eligibility.';
@endphp

<section id="dubai-golden-visa-property-checker" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label for="gv_value" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            1. Property value (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" inputmode="numeric" id="gv_value" placeholder="e.g. 2,400,000"
                            class="gv-input gv-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_gv_value" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="gv_share" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            2. Your ownership share (%) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="gv_share" min="1" max="100" step="0.1" value="100"
                            class="gv-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p class="text-[11px] text-[#858585] mt-1 font-inter">100 if the property is only in your name. 50 if you own half.</p>
                        <p id="err_gv_share" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="gv_paid" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            3. Amount paid towards your share (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" inputmode="numeric" id="gv_paid" value="0"
                            class="gv-input gv-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p class="text-[11px] text-[#858585] mt-1 font-inter">Amount you have paid towards your share, not the full property.</p>
                        <p id="err_gv_paid" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            4. Mortgage on the property <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="gv_mortgage" value="No" checked class="gv-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">No</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="gv_mortgage" value="Yes" class="gv-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">Yes</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            5. Property status <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="gv_status" value="Ready" checked class="gv-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">Ready</span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="gv_status" value="Off plan" class="gv-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">Off plan</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Golden Visa Share Check</span>
                    <span class="font-inter text-[11px] text-[#858585]">Live Calculation</span>
                </div>

                <div id="gv_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your property value to check your share</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">Your share value and gap to AED 2,000,000 update automatically as you type.</p>
                </div>

                <div id="gv_result_body" class="hidden space-y-4">
                    <div id="gv_card" class="p-4 rounded-[6px] border">
                        <p class="font-inter text-[10px] uppercase tracking-wider text-[#858585]">Gap to AED 2,000,000</p>
                        <p id="gv_gap_big" class="font-cinzel text-3xl text-[#1C1B1A] mt-0.5"></p>
                        <p id="gv_state_heading" class="font-playfair text-base font-medium text-[#1C1B1A] mt-2"></p>
                        <p id="gv_state_body" class="font-inter text-xs text-[#4A4843] mt-1 leading-relaxed"></p>
                    </div>

                    <div id="gv_lines" class="space-y-1.5 text-xs font-inter text-[#4A4843]"></div>
                    <div id="gv_warnings" class="space-y-2"></div>

                    <p class="text-[11px] font-inter text-[#858585] border-t border-[#E8E3DA] pt-3">
                        This is not an approval. The issuing authority decides every application. Confirm eligibility with a DLD centre.
                    </p>
                </div>

                <div class="space-y-2 pt-1">
                    @include('partials.global_sections.calculator-action-buttons', [
                        'waId' => 'gv_wa_btn',
                        'waHref' => 'https://wa.me/971524474422?text=Hello%20FS%20Advisory%2C%20I%20used%20the%20Golden%20Visa%20Property%20Checker.%20Property%20value%20AED%20not%20entered%20yet%2C%20my%20share%20100%20percent%2C%20share%20value%20AED%20not%20entered%20yet%2C%20paid%20AED%200%2C%20mortgage%20no%2C%20property%20status%20ready%2C%20gap%20to%20AED%202%2C000%2C000%20is%20AED%20not%20entered%20yet.%20Please%20advise%20my%20next%20step.',
                        'waLabel' => 'Send my result on WhatsApp',
                    ])
                    <div class="text-center pt-1">
                        <a href="https://fsadvisory.ae/contact" class="font-inter text-[11px] text-[#9E7B3B] hover:underline">Prefer email or callback? Contact FS Advisory</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const valEl = document.getElementById('gv_value');
    if (!valEl) return;

    function parseWhole(v) {
        const c = String(v || '').replace(/[^\d]/g, '');
        return c === '' ? null : parseInt(c, 10);
    }
    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }

    document.querySelectorAll('.gv-currency').forEach(inp => {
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

    function run() {
        const propVal = parseWhole(valEl.value);
        const sharePct = parseFloat(document.getElementById('gv_share').value);
        const paidAmt = parseWhole(document.getElementById('gv_paid').value) ?? 0;
        const mortgage = document.querySelector('input[name="gv_mortgage"]:checked')?.value || 'No';
        const status = document.querySelector('input[name="gv_status"]:checked')?.value || 'Ready';

        let ok = true;
        if (!propVal || propVal <= 0) { setErr('err_gv_value', 'Property value must be above zero.'); ok = false; } else setErr('err_gv_value', '');
        if (isNaN(sharePct) || sharePct <= 0 || sharePct > 100) { setErr('err_gv_share', 'Share percent must be above 0 and up to 100.'); ok = false; } else setErr('err_gv_share', '');
        if (paidAmt < 0) { setErr('err_gv_paid', 'Paid amount must be zero or above.'); ok = false; } else setErr('err_gv_paid', '');

        if (!ok) {
            document.getElementById('gv_placeholder').classList.remove('hidden');
            document.getElementById('gv_result_body').classList.add('hidden');
            return;
        }

        const shareVal = propVal * sharePct / 100;
        const gap = Math.max(0, 2000000 - shareVal);
        const paidPct = shareVal > 0 ? (paidAmt / shareVal) * 100 : 0;

        const card = document.getElementById('gv_card');
        let heading = '', body = '', nextStep = '';

        if (gap > 0) {
            card.className = 'p-4 rounded-[6px] border bg-amber-50 border-amber-200';
            heading = 'Gap of AED ' + fmt(gap) + ' on your share';
            body = 'Your share value is AED ' + fmt(shareVal) + ' compared with the AED 2,000,000 figure, leaving a gap of AED ' + fmt(gap) + '.';
            nextStep = 'Talk to us before booking. Options may include a larger share, a different property or a second property, subject to DLD confirmation.';
        } else if (mortgage === 'Yes') {
            card.className = 'p-4 rounded-[6px] border bg-blue-50 border-blue-200';
            heading = 'Value figure reached, mortgage confirmation needed';
            body = 'Your share value is AED ' + fmt(shareVal) + '.';
            nextStep = 'Ask your bank for a letter showing amount paid and balance, and confirm the position with a DLD centre in writing.';
        } else if (status === 'Off plan') {
            card.className = 'p-4 rounded-[6px] border bg-amber-50 border-amber-200';
            heading = 'Your share value reaches AED 2,000,000 on these figures';
            body = 'Off-plan eligibility requires written DLD confirmation.';
            nextStep = 'Get written confirmation from a DLD centre for your unit before booking.';
        } else {
            card.className = 'p-4 rounded-[6px] border bg-emerald-50 border-emerald-200';
            heading = 'Your share value reaches AED 2,000,000 on these figures';
            body = 'This is not an approval. The issuing authority decides every application.';
            nextStep = 'Prepare value proof and confirm documents with a DLD centre.';
        }

        document.getElementById('gv_gap_big').textContent = 'AED ' + fmt(gap);
        document.getElementById('gv_state_heading').textContent = heading;
        document.getElementById('gv_state_body').textContent = body + ' ' + nextStep;

        const lines = [
            '<div class="flex justify-between"><span>Share value:</span><strong>AED ' + fmt(shareVal) + '</strong></div>',
            '<div class="flex justify-between"><span>Amount paid:</span><strong>AED ' + fmt(paidAmt) + (shareVal > 0 ? ' (' + Math.round(paidPct) + '% of share)' : '') + '</strong></div>',
            '<div class="flex justify-between"><span>Mortgage:</span><strong>' + mortgage + '</strong></div>',
            '<div class="flex justify-between"><span>Property status:</span><strong>' + status + '</strong></div>',
        ];
        document.getElementById('gv_lines').innerHTML = lines.join('');

        const warns = [];
        if (paidAmt > shareVal) {
            warns.push('<div class="p-3 rounded-[6px] bg-amber-50 border border-amber-200 text-[11px] font-inter text-amber-900">Paid amount is higher than your share value. Check the figures.</div>');
        }
        if (status === 'Off plan') {
            warns.push('<div class="p-3 rounded-[6px] bg-amber-50 border border-amber-200 text-[11px] font-inter text-amber-900">Off plan eligibility was not verified on the official DLD page checked for this tool. Get written confirmation from a DLD centre for your unit before booking.</div>');
        }
        document.getElementById('gv_warnings').innerHTML = warns.join('');

        document.getElementById('gv_placeholder').classList.add('hidden');
        document.getElementById('gv_result_body').classList.remove('hidden');

        const waMsg = 'Hello FS Advisory, I used the Golden Visa Property Checker. Property value AED ' + fmt(propVal) +
            ', my share ' + sharePct + ' percent, share value AED ' + fmt(shareVal) +
            ', paid AED ' + fmt(paidAmt) + ', mortgage ' + mortgage.toLowerCase() +
            ', property status ' + status.toLowerCase() + ', gap to AED 2,000,000 is AED ' + fmt(gap) + '. Please advise my next step.';
        document.getElementById('gv_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    }

    document.querySelectorAll('.gv-input').forEach(el => el.addEventListener('input', run));
    document.querySelectorAll('.gv-radio').forEach(el => el.addEventListener('change', run));
})();
</script>

