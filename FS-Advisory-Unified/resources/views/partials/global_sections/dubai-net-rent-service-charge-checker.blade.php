@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Dubai Net Rent Calculator — Gross vs Net Rental Yield';
    $subtitle = $secData['subtitle'] ?? 'NET RENTAL INCOME AFTER SERVICE CHARGES';
    $intro = $secData['body'] ?? 'Calculate your true monthly and annual net rent after Dubai service charges, management fees, vacancy, cooling, and maintenance.';
@endphp

<section id="dubai-net-rent-service-charge-checker" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="nr_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            1. Annual gross rent (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_rent" min="1" max="10000000" value="120000"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_nr_rent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="nr_size" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            2. Unit size (sq ft) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_size" min="100" max="20000" value="900"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_nr_size" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="nr_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            3. Service charge rate (AED / sq ft / year) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_rate" min="0" max="100" step="0.01" value="15.54"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p class="text-[11px] text-[#858585] mt-1 font-inter">Default 15.54 AED/sq ft reflects the DLD Mollak median service charge benchmark (2026/2027).</p>
                        <p id="err_nr_rate" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="nr_mgmt" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            4. Management fee (% of rent) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_mgmt" min="0" max="30" step="0.1" value="5"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_nr_mgmt" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="nr_vacancy" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            5. Vacancy (weeks / year) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_vacancy" min="0" max="52" step="1" value="2"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_nr_vacancy" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="nr_cooling" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            6. Cooling cost (AED / month) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_cooling" min="0" max="20000" value="0"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_nr_cooling" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="nr_maint" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            7. Maintenance allowance (AED / year) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="nr_maint" min="0" max="500000" value="3000"
                            class="nr-input w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="err_nr_maint" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>
                </div>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Net Rent Output</span>
                    <span id="nr_kept_pct" class="font-inter text-xs font-semibold text-[#1C1B1A]"></span>
                </div>

                <div id="nr_headline_box" class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                    <p class="font-inter text-[11px] uppercase tracking-wider text-[#858585]">Net Rent Per Month</p>
                    <p id="nr_net_month" class="font-cinzel text-3xl text-[#1C1B1A] mt-1"></p>
                    <p id="nr_net_year_line" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1"></p>
                    <p id="nr_neg_warn" class="hidden font-inter text-xs font-semibold text-red-700 mt-1.5">Costs meet or exceed the rent on these inputs.</p>
                </div>

                <div id="nr_cost_lines" class="space-y-1.5 text-xs font-inter text-[#4A4843] border-b border-[#E8E3DA] pb-4"></div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => 'nr_wa_btn',
                    'waHref' => 'https://wa.me/971524474422',
                    'waLabel' => 'Send my net rent result on WhatsApp',
                ])
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const inputs = document.querySelectorAll('.nr-input');
    if (!inputs.length) return;

    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }

    function validateField(id, min, max, label) {
        const raw = document.getElementById(id).value.trim();
        const err = document.getElementById('err_' + id);
        if (raw === '' || isNaN(Number(raw))) {
            err.textContent = label + ' is required.'; err.classList.remove('hidden'); return null;
        }
        const val = Number(raw);
        if (val < min || val > max) {
            err.textContent = label + ' must be between ' + min.toLocaleString() + ' and ' + max.toLocaleString() + '.';
            err.classList.remove('hidden'); return null;
        }
        err.classList.add('hidden');
        return val;
    }

    function calculate() {
        const rent = validateField('nr_rent', 1, 10000000, 'Annual gross rent');
        const size = validateField('nr_size', 100, 20000, 'Unit size');
        const rate = validateField('nr_rate', 0, 100, 'Service charge rate');
        const mgmtPct = validateField('nr_mgmt', 0, 30, 'Management fee');
        const vacancyWeeks = validateField('nr_vacancy', 0, 52, 'Vacancy weeks');
        const coolingMonthly = validateField('nr_cooling', 0, 20000, 'Cooling cost');
        const maintenanceYear = validateField('nr_maint', 0, 500000, 'Maintenance allowance');

        if ([rent, size, rate, mgmtPct, vacancyWeeks, coolingMonthly, maintenanceYear].some(v => v === null)) return;

        const serviceChargeYear = size * rate;
        const coolingYear = coolingMonthly * 12;
        const managementYear = rent * mgmtPct / 100;
        const vacancyYear = (rent / 52) * vacancyWeeks;
        const totalCosts = serviceChargeYear + coolingYear + managementYear + vacancyYear + maintenanceYear;
        const netYear = rent - totalCosts;
        const netMonth = netYear / 12;
        const keptPercent = (netYear / rent) * 100;

        const box = document.getElementById('nr_headline_box');
        const negWarn = document.getElementById('nr_neg_warn');
        if (netYear <= 0) {
            box.className = 'p-4 rounded-[6px] bg-amber-50 border border-amber-300';
            negWarn.classList.remove('hidden');
        } else {
            box.className = 'p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]';
            negWarn.classList.add('hidden');
        }

        document.getElementById('nr_net_month').textContent = 'AED ' + fmt(netMonth) + ' / mo';
        document.getElementById('nr_net_year_line').textContent = 'Net rent per year: AED ' + fmt(netYear);
        document.getElementById('nr_kept_pct').textContent = keptPercent.toFixed(1) + '% Kept';

        document.getElementById('nr_cost_lines').innerHTML = [
            '<div class="flex justify-between"><span>Service charges (' + size + ' sq ft × ' + rate + '):</span><strong>AED ' + fmt(serviceChargeYear) + '</strong></div>',
            '<div class="flex justify-between"><span>Management fee (' + mgmtPct + '%):</span><strong>AED ' + fmt(managementYear) + '</strong></div>',
            '<div class="flex justify-between"><span>Vacancy allowance (' + vacancyWeeks + ' wks):</span><strong>AED ' + fmt(vacancyYear) + '</strong></div>',
            '<div class="flex justify-between"><span>Cooling cost (12 mos):</span><strong>AED ' + fmt(coolingYear) + '</strong></div>',
            '<div class="flex justify-between"><span>Maintenance allowance:</span><strong>AED ' + fmt(maintenanceYear) + '</strong></div>',
            '<div class="flex justify-between pt-2 border-t border-[#E8E3DA] text-[#1C1B1A]"><span>Total annual costs:</span><strong>AED ' + fmt(totalCosts) + '</strong></div>',
        ].join('');

        const waMsg = 'Hello, I used the net rent checker. My rent, size and service charge rate are: ' +
            'Rent AED ' + fmt(rent) + ', Size ' + size + ' sq ft, Service charge ' + rate + ' AED/sq ft. ' +
            'Net rent is AED ' + fmt(netMonth) + '/month (AED ' + fmt(netYear) + '/year, ' + keptPercent.toFixed(1) + '% kept).';
        document.getElementById('nr_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    }

    inputs.forEach(inp => inp.addEventListener('input', calculate));
    calculate();
})();
</script>

