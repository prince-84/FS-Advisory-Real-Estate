@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Portfolio Intake & Net Yield Checker';
    $subtitle = $secData['subtitle'] ?? 'FAMILY OFFICE PORTFOLIO HEALTH CHECK';
    $intro = $secData['body'] ?? 'Review document readiness and calculate per-property net yield on acquisition cost without creating an account.';
@endphp

<section id="dubai-family-office-portfolio-checker" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-8">
        <div class="max-w-3xl space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <!-- PART A: PORTFOLIO INTAKE CHECKLIST -->
        <div class="bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="font-playfair text-xl text-[#1C1B1A] border-b border-[#E8E3DA] pb-3">Part A: Portfolio Intake Checklist</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label for="fo_count" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">1. Dubai properties owned or planned (1–50)</label>
                    <input type="number" id="fo_count" min="1" max="50" value="1" class="fo-a w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                </div>
                <div>
                    <label for="fo_goal" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">2. Mandate goal</label>
                    <select id="fo_goal" class="fo-a w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                        <option>Income</option><option>Growth</option><option>Residency linked holding</option><option>Mixed</option>
                    </select>
                </div>
                <div>
                    <label for="fo_hold" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">3. Holding period</label>
                    <select id="fo_hold" class="fo-a w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                        <option>Under 3 years</option><option>3 to 5 years</option><option selected>5 to 10 years</option><option>Generational</option>
                    </select>
                </div>
                <div>
                    <label for="fo_owner" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">4. Ownership today</label>
                    <select id="fo_owner" class="fo-a w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                        <option>Personal name</option><option>Company</option><option>Foundation or trust route</option><option>Not yet decided</option>
                    </select>
                </div>
                <div>
                    <label for="fo_mgmt" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">6. Current management</label>
                    <select id="fo_mgmt" class="fo-a w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                        <option>Self managed</option><option>Agent managed</option><option>No management yet</option>
                    </select>
                </div>
                <div>
                    <label for="fo_report" class="block font-inter text-xs font-semibold text-[#1C1B1A] mb-1">7. Reporting need</label>
                    <select id="fo_report" class="fo-a w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter">
                        <option>Monthly statement</option><option>Quarterly review</option><option>Both</option>
                    </select>
                </div>
                <div class="sm:col-span-2 lg:col-span-3 space-y-2">
                    <p class="font-inter text-xs font-semibold text-[#1C1B1A]">5. Documents available</p>
                    <div class="flex flex-wrap gap-3 text-xs font-inter">
                        @foreach(['title deeds', 'Ejari contracts', 'service charge statements', 'mortgage statements', 'payment plan schedules'] as $doc)
                            <label class="flex items-center gap-2 px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] cursor-pointer">
                                <input type="checkbox" class="fo-doc fo-a accent-[#BFA16A]" value="{{ $doc }}">
                                <span class="capitalize">{{ $doc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div id="fo_readiness_box" class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] text-xs font-inter text-[#4A4843] space-y-1"></div>
        </div>

        <!-- PART B: REPEATABLE PER-PROPERTY NET YIELD CALCULATOR -->
        <div class="bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8E3DA] pb-3">
                <h3 class="font-playfair text-xl text-[#1C1B1A]">Part B: Per-Property Net Yield Calculator</h3>
                <button type="button" id="fo_add_row_btn"
                    class="px-4 py-2 rounded-[6px] border border-[#BFA16A] text-xs font-semibold text-[#9E7B3B] hover:bg-[#FAF5EC] transition cursor-pointer">
                    + Add another property
                </button>
            </div>

            <div id="fo_rows_container" class="space-y-4"></div>

            <!-- Totals Row -->
            <div id="fo_totals_box" class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] space-y-1 text-xs font-inter"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start pt-2 border-t border-[#E8E3DA]">
                <div class="lg:col-span-7 space-y-1">
                    <p class="text-[11px] font-inter text-[#858585]">Indicative figures from the numbers you entered. Not financial advice and not a promised return.</p>
                    <p class="text-[11px] font-inter text-[#858585]">Figures you enter stay in your browser until you choose to send the WhatsApp summary.</p>
                </div>
                <div class="lg:col-span-5">
                    @include('partials.global_sections.calculator-action-buttons', [
                        'waId' => 'fo_wa_btn',
                        'waHref' => 'https://wa.me/971524474422',
                        'waLabel' => 'Send my portfolio summary on WhatsApp',
                    ])
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const rowsContainer = document.getElementById('fo_rows_container');
    if (!rowsContainer) return;

    function pNum(v) {
        const c = String(v || '').replace(/[^\d]/g, '');
        return c === '' ? 0 : parseInt(c, 10);
    }
    function fmt(n) { return Math.round(n).toLocaleString('en-US'); }

    function updateReadiness() {
        const checked = [], missing = [];
        document.querySelectorAll('.fo-doc').forEach(cb => (cb.checked ? checked : missing).push(cb.value));
        const hasTitle = checked.includes('title deeds');
        const hasEjari = checked.includes('Ejari contracts');
        const firstStep = (!hasTitle || !hasEjari)
            ? 'Document collection before valuation or rent advice.'
            : (missing.length === 0 ? 'Portfolio health check can start from your documents.' : 'Share available documents; we will collect the remaining items.');
        document.getElementById('fo_readiness_box').innerHTML =
            '<div><strong>Present:</strong> ' + (checked.length ? checked.join(', ') : 'None selected') + '</div>' +
            '<div><strong>Missing:</strong> ' + (missing.length ? missing.join(', ') : 'None') + '</div>' +
            '<div><strong>Recommended first step:</strong> ' + firstStep + '</div>';
        return firstStep;
    }

    function createRow(idx) {
        const div = document.createElement('div');
        div.className = 'fo-prop-row p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] space-y-3';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="font-inter text-xs font-bold text-[#1C1B1A] uppercase">Property #${idx}</span>
                <button type="button" class="fo-del-btn text-xs text-red-600 hover:underline cursor-pointer ${idx === 1 ? 'hidden' : ''}">Remove</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs font-inter">
                <div><label class="block font-semibold mb-1">Property label *</label><input type="text" class="fo-inp fo-label w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" placeholder="e.g. Marina Gate 1204"></div>
                <div><label class="block font-semibold mb-1">Annual rent collected (AED) *</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-rent w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" value="100,000"></div>
                <div><label class="block font-semibold mb-1">Service charges (AED) *</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-sc w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" value="15,000"></div>
                <div><label class="block font-semibold mb-1">Mgmt &amp; maintenance (AED) *</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-mm w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" value="5,000"></div>
                <div><label class="block font-semibold mb-1">Other annual costs (AED)</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-other w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" value="0"></div>
                <div><label class="block font-semibold mb-1">Vacancy allowance (AED)</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-vac w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" value="0"></div>
                <div><label class="block font-semibold mb-1">Total acquisition cost (AED) *</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-acq w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" value="1,600,000"></div>
                <div><label class="block font-semibold mb-1">Current est. value (AED)</label><input type="text" inputmode="numeric" class="fo-inp fo-curr fo-val w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] bg-white" placeholder="Optional"></div>
            </div>
            <div class="fo-row-out text-xs font-inter text-[#1C1B1A] pt-2 border-t border-[#E8E3DA] flex flex-wrap gap-4"></div>
        `;
        div.querySelectorAll('.fo-curr').forEach(inp => {
            inp.addEventListener('input', function() {
                const raw = this.value.replace(/[^\d]/g, '');
                this.value = raw === '' ? '' : Number(raw).toLocaleString('en-US');
            });
        });
        div.querySelectorAll('.fo-inp').forEach(inp => inp.addEventListener('input', calcAll));
        div.querySelector('.fo-del-btn').addEventListener('click', function() {
            const hasVal = pNum(div.querySelector('.fo-rent').value) > 0 || pNum(div.querySelector('.fo-acq').value) > 0;
            if (hasVal && !confirm('Remove this property row?')) return;
            div.remove();
            calcAll();
        });
        rowsContainer.appendChild(div);
    }

    function calcAll() {
        const firstStep = updateReadiness();
        let sumNet = 0, sumAcq = 0;

        document.querySelectorAll('.fo-prop-row').forEach(row => {
            const rent = pNum(row.querySelector('.fo-rent').value);
            const sc = pNum(row.querySelector('.fo-sc').value);
            const mm = pNum(row.querySelector('.fo-mm').value);
            const other = pNum(row.querySelector('.fo-other').value);
            const vac = pNum(row.querySelector('.fo-vac').value);
            const acq = pNum(row.querySelector('.fo-acq').value);
            const curVal = pNum(row.querySelector('.fo-val').value);
            const out = row.querySelector('.fo-row-out');

            if (acq <= 0) {
                out.innerHTML = '<span class="text-red-600">Acquisition cost must be greater than zero to calculate yield.</span>';
                return;
            }
            const net = rent - sc - mm - other - vac;
            const netYield = (net / acq) * 100;
            const grossYield = (rent / acq) * 100;
            sumNet += net;
            sumAcq += acq;

            let html = '<span><strong>Net annual income:</strong> AED ' + fmt(net) + '</span>' +
                '<span><strong>Net yield on cost:</strong> ' + netYield.toFixed(2) + '%</span>' +
                '<span><strong>Gross yield:</strong> ' + grossYield.toFixed(2) + '%</span>';
            if (curVal > 0) {
                html += '<span><strong>Net yield on current value:</strong> ' + ((net / curVal) * 100).toFixed(2) + '%</span>';
            }
            if (net < 0) {
                html += '<span class="text-red-700 font-semibold">Negative net income. Review charges, rent and hold case.</span>';
            } else if (netYield < 3) {
                html += '<span class="text-amber-700 font-semibold">Low net yield. Check service charges and renewal rent.</span>';
            }
            out.innerHTML = html;
        });

        const blended = sumAcq > 0 ? ((sumNet / sumAcq) * 100).toFixed(2) : '0.00';
        document.getElementById('fo_totals_box').innerHTML =
            '<div class="flex flex-wrap gap-6 text-[#1C1B1A]">' +
            '<span><strong>Total Net Annual Income:</strong> AED ' + fmt(sumNet) + '</span>' +
            '<span><strong>Total Acquisition Cost:</strong> AED ' + fmt(sumAcq) + '</span>' +
            '<span><strong>Blended Net Yield on Cost:</strong> ' + blended + '%</span>' +
            '</div><div class="text-[11px] text-[#858585]">Blended figure for reference. Decisions are made per property.</div>';

        const waMsg = 'Hello FS Advisory, we are a family office reviewing Dubai property. Properties owned or planned: ' +
            document.getElementById('fo_count').value + '. Mandate goal: ' + document.getElementById('fo_goal').value +
            '. Holding period: ' + document.getElementById('fo_hold').value +
            '. Checker result: ' + firstStep + ' Blended net yield on cost: ' + blended + '%. Please arrange a confidential portfolio health check.';
        document.getElementById('fo_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    }

    document.getElementById('fo_add_row_btn').addEventListener('click', function() {
        const count = document.querySelectorAll('.fo-prop-row').length;
        if (count >= 10) { alert('Maximum 10 property rows allowed.'); return; }
        createRow(count + 1);
        calcAll();
    });
    document.querySelectorAll('.fo-a').forEach(el => el.addEventListener('change', calcAll));
    createRow(1);
    calcAll();
})();
</script>

