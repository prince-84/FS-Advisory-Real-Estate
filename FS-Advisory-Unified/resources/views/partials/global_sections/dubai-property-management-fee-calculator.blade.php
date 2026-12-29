@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Dubai Property Management Fee Calculator';
    $subtitle = $secData['subtitle'] ?? 'YEAR ONE & RENEWAL COST CALCULATOR';
    $intro = $secData['body'] ?? 'Compare percentage management fees, leasing and renewal charges, VAT, and flat-fee packages to see your exact net rent kept.';
@endphp

<section id="dubai-property-management-fee-calculator" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- LEFT: FORM -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <form id="mgmtFeeForm" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="mf_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                1. Annual rent or expected annual booking revenue (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="mf_rent" placeholder="e.g. 120,000"
                                class="mf-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_mf_rent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="mf_model" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                2. Letting model <span class="text-red-500">*</span>
                            </label>
                            <select id="mf_model" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="Long term residential">Long term residential</option>
                                <option value="Holiday home">Holiday home</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                            <p id="mf_model_hint" class="text-[11px] text-[#858585] mt-1 font-inter">Typical range: 5% to 8%</p>
                        </div>

                        <div>
                            <label for="mf_fee_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                3. Management fee % quoted <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="mf_fee_pct" step="0.1" min="0.1" max="50" value="6"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_mf_fee_pct" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="mf_base" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                4. Fee base <span class="text-red-500">*</span>
                            </label>
                            <select id="mf_base" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="Contracted rent">Contracted rent</option>
                                <option value="Collected rent or revenue after platform fees">Collected rent or revenue after platform fees</option>
                            </select>
                        </div>

                        <div id="mf_platform_wrap" class="hidden">
                            <label for="mf_platform_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Platform fee % (0–40)
                            </label>
                            <input type="number" id="mf_platform_pct" step="0.1" min="0" max="40" value="0"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_mf_platform_pct" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <div>
                            <label for="mf_flat_fee" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                5. Flat fee alternative (AED/year) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="mf_flat_fee" placeholder="e.g. 5,000"
                                class="mf-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">Published flat packages run about AED 3,950 to AED 5,000 a year.</p>
                        </div>

                        <div>
                            <label for="mf_leasing_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                6. Leasing fee <span class="text-red-500">*</span>
                            </label>
                            <select id="mf_leasing_type" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="None">None</option>
                                <option value="One month of rent" selected>One month of rent</option>
                                <option value="Percent of annual rent">Percent of annual rent</option>
                            </select>
                        </div>

                        <div id="mf_leasing_pct_wrap" class="hidden">
                            <label for="mf_leasing_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Leasing fee %
                            </label>
                            <input type="number" id="mf_leasing_pct" step="0.1" min="0" max="50" value="5"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div id="mf_leasing_payer_wrap">
                            <label for="mf_leasing_payer" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Leasing fee paid by
                            </label>
                            <select id="mf_leasing_payer" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="Owner">Owner</option>
                                <option value="Tenant">Tenant</option>
                                <option value="Shared equally">Shared equally</option>
                            </select>
                        </div>

                        <div>
                            <label for="mf_renewal_fee" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                7. Renewal fee (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="mf_renewal_fee" value="0"
                                class="mf-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div>
                            <label for="mf_service_charges" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                9. Annual service charges (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="mf_service_charges" placeholder="Optional"
                                class="mf-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        </div>

                        <div class="sm:col-span-2 flex items-center gap-3 pt-1">
                            <input type="checkbox" id="mf_vat" checked class="w-4 h-4 accent-[#BFA16A] rounded cursor-pointer">
                            <label for="mf_vat" class="font-inter text-xs font-medium text-[#1C1B1A] cursor-pointer">
                                8. Add 5 percent VAT on manager fees
                            </label>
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
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Fee Breakdown</span>
                    <span class="font-inter text-[11px] text-[#858585]">Year 1 &amp; Renewal</span>
                </div>

                <div id="mf_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your rent and quoted fee</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        See your Year 1 owner cost, Renewal year owner cost, net rent kept, and flat-fee comparison immediately.
                    </p>
                </div>

                <div id="mf_result_body" class="hidden space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3.5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                            <p class="font-inter text-[10px] uppercase tracking-wider text-[#858585]">Year 1 Owner Cost</p>
                            <p id="mf_res_y1_cost" class="font-cinzel text-xl text-[#1C1B1A] mt-0.5"></p>
                            <p id="mf_res_y1_net" class="font-inter text-[11px] font-semibold text-[#9E7B3B] mt-1"></p>
                        </div>
                        <div class="p-3.5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                            <p class="font-inter text-[10px] uppercase tracking-wider text-[#858585]">Renewal Year Cost</p>
                            <p id="mf_res_ren_cost" class="font-cinzel text-xl text-[#1C1B1A] mt-0.5"></p>
                            <p id="mf_res_ren_net" class="font-inter text-[11px] font-semibold text-[#9E7B3B] mt-1"></p>
                        </div>
                    </div>

                    <div id="mf_lines" class="space-y-1.5 text-xs font-inter text-[#4A4843] border-b border-[#E8E3DA] pb-4"></div>
                    <div id="mf_warnings" class="space-y-2"></div>

                    <p class="text-[11px] font-inter text-[#858585] border-t border-[#E8E3DA] pt-3">
                        Market ranges checked for 2027. There is no official tariff. Confirm every fee and extra in the manager's written terms.
                    </p>
                </div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => 'mf_wa_btn',
                    'waHref' => 'https://wa.me/971524474422?text=Hello%20FS%20Advisory%2C%20I%20used%20the%20Dubai%20property%20management%20fee%20calculator.%20Annual%20rent%3A%20AED%20not%20entered.%20Model%3A%20not%20entered.%20Fee%20quoted%3A%20not%20entered%20percent.%20Year%20one%20owner%20cost%3A%20AED%20not%20entered.%20Net%20rent%20kept%3A%20AED%20not%20entered.%20Please%20advise%20on%20managing%20my%20property.',
                    'waLabel' => 'Send my fee calculation on WhatsApp',
                ])
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const form = document.getElementById('mgmtFeeForm');
    if (!form) return;

    const modelDefaults = {
        'Long term residential': { def: 6, min: 5, max: 8, text: 'Typical range: 5% to 8%' },
        'Holiday home': { def: 20, min: 15, max: 25, text: 'Typical range: 15% to 25%' },
        'Commercial': { def: 8, min: 7, max: 10, text: 'Typical range: 7% to 10%' }
    };

    const modelEl = document.getElementById('mf_model');
    const feePctEl = document.getElementById('mf_fee_pct');
    const baseEl = document.getElementById('mf_base');
    const leasingTypeEl = document.getElementById('mf_leasing_type');

    function parseNum(v) {
        const c = String(v || '').replace(/[^\d]/g, '');
        return c === '' ? null : parseInt(c, 10);
    }
    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }

    document.querySelectorAll('.mf-currency').forEach(inp => {
        inp.addEventListener('input', function() {
            const raw = this.value.replace(/[^\d]/g, '');
            this.value = raw === '' ? '' : Number(raw).toLocaleString('en-US');
        });
    });

    modelEl.addEventListener('change', function() {
        const cfg = modelDefaults[this.value];
        if (cfg) {
            feePctEl.value = cfg.def;
            document.getElementById('mf_model_hint').textContent = cfg.text;
        }
    });

    function toggleExtras() {
        document.getElementById('mf_platform_wrap').classList.toggle('hidden', baseEl.value === 'Contracted rent');
        document.getElementById('mf_leasing_pct_wrap').classList.toggle('hidden', leasingTypeEl.value !== 'Percent of annual rent');
        document.getElementById('mf_leasing_payer_wrap').classList.toggle('hidden', leasingTypeEl.value === 'None');
    }
    baseEl.addEventListener('change', toggleExtras);
    leasingTypeEl.addEventListener('change', toggleExtras);
    toggleExtras();

    function setErr(id, msg) {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = msg || '';
        el.classList.toggle('hidden', !msg);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        let ok = true;
        const rent = parseNum(document.getElementById('mf_rent').value);
        const model = modelEl.value;
        const feePct = parseFloat(feePctEl.value);
        const baseType = baseEl.value;
        const platformPct = parseFloat(document.getElementById('mf_platform_pct').value || '0');
        const flatFee = parseNum(document.getElementById('mf_flat_fee').value);
        const leasingType = leasingTypeEl.value;
        const leasingPct = parseFloat(document.getElementById('mf_leasing_pct').value || '0');
        const leasingPayer = document.getElementById('mf_leasing_payer').value;
        const renewalFee = parseNum(document.getElementById('mf_renewal_fee').value) || 0;
        const serviceCharges = parseNum(document.getElementById('mf_service_charges').value) || 0;
        const vatOn = document.getElementById('mf_vat').checked;

        if (!rent || rent <= 0) { setErr('err_mf_rent', 'Enter annual rent greater than zero.'); ok = false; } else setErr('err_mf_rent', '');
        if (isNaN(feePct) || feePct <= 0 || feePct > 50) { setErr('err_mf_fee_pct', 'Fee percent must be above 0 and up to 50.'); ok = false; } else setErr('err_mf_fee_pct', '');
        if (baseType !== 'Contracted rent' && (isNaN(platformPct) || platformPct < 0 || platformPct > 40)) {
            setErr('err_mf_platform_pct', 'Platform percent must be from 0 to 40.'); ok = false;
        } else setErr('err_mf_platform_pct', '');

        if (!ok) return;

        const feeBaseAmount = baseType === 'Contracted rent' ? rent : rent * (1 - platformPct / 100);
        const mgmtBeforeVat = feeBaseAmount * (feePct / 100);
        const mgmtVat = vatOn ? mgmtBeforeVat * 0.05 : 0;
        const mgmtTotal = mgmtBeforeVat + mgmtVat;

        let leasingBase = 0;
        if (leasingType === 'One month of rent') leasingBase = rent / 12;
        else if (leasingType === 'Percent of annual rent') leasingBase = rent * (leasingPct / 100);

        let ownerLeasingBeforeVat = leasingBase;
        if (leasingPayer === 'Tenant') ownerLeasingBeforeVat = 0;
        else if (leasingPayer === 'Shared equally') ownerLeasingBeforeVat = leasingBase / 2;

        const ownerLeasingVat = vatOn ? ownerLeasingBeforeVat * 0.05 : 0;
        const ownerLeasingTotal = ownerLeasingBeforeVat + ownerLeasingVat;

        const renewalTotal = renewalFee + (vatOn ? renewalFee * 0.05 : 0);

        const y1OwnerCost = mgmtTotal + ownerLeasingTotal;
        const renOwnerCost = mgmtTotal + renewalTotal;

        const y1Net = rent - y1OwnerCost - serviceCharges;
        const renNet = rent - renOwnerCost - serviceCharges;

        const y1Eff = (y1OwnerCost / rent) * 100;
        const renEff = (renOwnerCost / rent) * 100;

        document.getElementById('mf_res_y1_cost').textContent = 'AED ' + fmt(y1OwnerCost);
        document.getElementById('mf_res_y1_net').textContent = 'Net kept: AED ' + fmt(y1Net) + ' (' + y1Eff.toFixed(1) + '% cost)';
        document.getElementById('mf_res_ren_cost').textContent = 'AED ' + fmt(renOwnerCost);
        document.getElementById('mf_res_ren_net').textContent = 'Net kept: AED ' + fmt(renNet) + ' (' + renEff.toFixed(1) + '% cost)';

        const lines = [
            '<div><span class="text-[#858585]">Management fee before VAT:</span> <strong class="text-[#1C1B1A]">AED ' + fmt(mgmtBeforeVat) + '</strong></div>',
            '<div><span class="text-[#858585]">Management VAT (5%):</span> <strong class="text-[#1C1B1A]">AED ' + fmt(mgmtVat) + '</strong></div>',
            '<div><span class="text-[#858585]">Management fee total:</span> <strong class="text-[#1C1B1A]">AED ' + fmt(mgmtTotal) + '</strong></div>',
            '<div><span class="text-[#858585]">Owner leasing fee before VAT:</span> <strong class="text-[#1C1B1A]">AED ' + fmt(ownerLeasingBeforeVat) + '</strong></div>',
            '<div><span class="text-[#858585]">Leasing VAT:</span> <strong class="text-[#1C1B1A]">AED ' + fmt(ownerLeasingVat) + '</strong></div>',
            '<div><span class="text-[#858585]">Owner leasing total:</span> <strong class="text-[#1C1B1A]">AED ' + fmt(ownerLeasingTotal) + '</strong></div>',
        ];
        if (renewalFee > 0) {
            lines.push('<div><span class="text-[#858585]">Renewal fee (incl. VAT):</span> <strong class="text-[#1C1B1A]">AED ' + fmt(renewalTotal) + '</strong></div>');
        }
        if (serviceCharges > 0) {
            lines.push('<div><span class="text-[#858585]">Owner service charges (separate):</span> <strong class="text-[#1C1B1A]">AED ' + fmt(serviceCharges) + '</strong></div>');
        }
        if (flatFee !== null && flatFee > 0) {
            const flatTotal = flatFee + (vatOn ? flatFee * 0.05 : 0);
            const diff = Math.abs(mgmtTotal - flatTotal);
            const cheaper = flatTotal < mgmtTotal ? 'Flat fee' : 'Percentage management fee';
            lines.push('<div class="pt-1.5 border-t border-[#E8E3DA]"><span class="text-[#858585]">Flat fee total (management fee only):</span> <strong class="text-[#1C1B1A]">AED ' + fmt(flatTotal) + '</strong> — <strong>' + cheaper + '</strong> is AED ' + fmt(diff) + ' cheaper.</div>');
        }
        document.getElementById('mf_lines').innerHTML = lines.join('');

        const warnings = [];
        const cfg = modelDefaults[model];
        if (cfg && (feePct < cfg.min || feePct > cfg.max)) {
            warnings.push('<div class="p-3 rounded-[6px] bg-amber-50 border border-amber-200 text-[11px] font-inter text-amber-900">Outside the typical published range for this model. Check what is included.</div>');
        }
        document.getElementById('mf_warnings').innerHTML = warnings.join('');

        document.getElementById('mf_placeholder').classList.add('hidden');
        document.getElementById('mf_result_body').classList.remove('hidden');

        const waMsg = 'Hello FS Advisory, I used the Dubai property management fee calculator. Annual rent: AED ' + fmt(rent) + '. Model: ' + model + '. Fee quoted: ' + feePct + ' percent. Year one owner cost: AED ' + fmt(y1OwnerCost) + '. Net rent kept: AED ' + fmt(y1Net) + '. Please advise on managing my property.';
        document.getElementById('mf_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    });
})();
</script>

