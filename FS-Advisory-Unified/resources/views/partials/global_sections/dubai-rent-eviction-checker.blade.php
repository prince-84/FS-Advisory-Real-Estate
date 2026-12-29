@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Dubai Rent Increase & Eviction Notice Checker';
    $subtitle = $secData['subtitle'] ?? 'RERA INDEX & NOTICE TIMELINE CHECKER';
    $intro = $secData['body'] ?? 'Check the maximum permitted rent increase band and your notice deadline or earliest vacant date indication in seconds.';
@endphp

<section id="dubai-rent-eviction-checker" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">

        <!-- Section Header -->
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">
                {{ $subtitle }}
            </p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">
                {{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span>
            </h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">
                {!! str_contains($intro, '<') ? $intro : e($intro) !!}
            </div>
        </div>

        <!-- 2-Column Layout: Form Left, Result Panel Right -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT: CHECKER FORM -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <form id="rentCheckerForm" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <!-- 1. Current annual rent in AED -->
                        <div>
                            <label for="rc_current_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                1. Current annual rent (AED) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" id="rc_current_rent" placeholder="e.g. 60,000"
                                class="rc-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_current_rent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 2. Area -->
                        <div>
                            <label for="rc_area" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                2. Area <span class="text-red-500">*</span>
                            </label>
                            <select id="rc_area"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="">Select Dubai area</option>
                                <option value="Downtown Dubai">Downtown Dubai</option>
                                <option value="Dubai Marina">Dubai Marina</option>
                                <option value="Palm Jumeirah">Palm Jumeirah</option>
                                <option value="Business Bay">Business Bay</option>
                                <option value="Jumeirah Village Circle (JVC)">Jumeirah Village Circle (JVC)</option>
                                <option value="Dubai Hills Estate">Dubai Hills Estate</option>
                                <option value="Arabian Ranches">Arabian Ranches</option>
                                <option value="Jumeirah Lake Towers (JLT)">Jumeirah Lake Towers (JLT)</option>
                                <option value="DIFC">DIFC</option>
                                <option value="City Walk">City Walk</option>
                                <option value="Dubai Creek Harbour">Dubai Creek Harbour</option>
                                <option value="Emaar Beachfront">Emaar Beachfront</option>
                                <option value="Damac Hills">Damac Hills</option>
                                <option value="Al Barsha">Al Barsha</option>
                                <option value="Mirdif">Mirdif</option>
                                <option value="Other Dubai area">Other Dubai area</option>
                            </select>
                            <p id="err_area" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 3. Bedrooms -->
                        <div>
                            <label for="rc_bedrooms" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                3. Bedrooms <span class="text-red-500">*</span>
                            </label>
                            <select id="rc_bedrooms"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="">Select bedrooms</option>
                                <option value="Studio">Studio</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5 or more">5 or more</option>
                            </select>
                            <p id="err_bedrooms" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 4. Ejari contract expiry date -->
                        <div>
                            <label for="rc_expiry_date" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                4. Ejari contract expiry date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="rc_expiry_date"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_expiry_date" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 5. Ejari registered -->
                        <div>
                            <label class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                5. Ejari registered <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="rc_ejari" value="Yes" checked class="peer sr-only">
                                    <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">Yes</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="rc_ejari" value="No" class="peer sr-only">
                                    <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">No</span>
                                </label>
                            </div>
                        </div>

                        <!-- 7. Proposed new annual rent in AED -->
                        <div>
                            <label for="rc_proposed_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                7. Proposed new annual rent (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="rc_proposed_rent" placeholder="e.g. 65,000"
                                class="rc-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_proposed_rent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 6. Index average annual rent -->
                        <div class="sm:col-span-2">
                            <label for="rc_index_avg" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                6. Index average annual rent for similar homes (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                            </label>
                            <input type="text" inputmode="numeric" id="rc_index_avg" placeholder="e.g. 80,000"
                                class="rc-currency w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p class="text-[11px] text-[#858585] mt-1 font-inter">From Dubai REST app or Dubai Land Department Smart Rental Index. Leave blank if you do not have it.</p>
                            <p id="err_index_avg" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 8. Notice type -->
                        <div>
                            <label for="rc_notice_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                8. Notice type <span class="text-red-500">*</span>
                            </label>
                            <select id="rc_notice_type"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="Rent change at renewal">Rent change at renewal</option>
                                <option value="Eviction at end of lease">Eviction at end of lease</option>
                            </select>
                        </div>

                        <!-- 9. Notice reason (shown for Eviction) -->
                        <div id="rc_reason_wrap" class="hidden">
                            <label for="rc_notice_reason" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                9. Notice reason <span class="text-red-500">*</span>
                            </label>
                            <select id="rc_notice_reason"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="">Select eviction reason</option>
                                <option value="Sale">Sale</option>
                                <option value="Own or family use">Own or family use</option>
                                <option value="Demolition and rebuild">Demolition and rebuild</option>
                                <option value="Major renovation">Major renovation</option>
                                <option value="Other or not stated">Other or not stated</option>
                            </select>
                            <p id="err_notice_reason" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 10. Notice served date -->
                        <div>
                            <label for="rc_served_date" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                10. Notice served date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="rc_served_date"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_served_date" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 11. Contract notice clause -->
                        <div>
                            <label for="rc_contract_clause" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                11. Contract notice clause <span class="text-red-500">*</span>
                            </label>
                            <select id="rc_contract_clause"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="No period agreed in contract">No period agreed in contract</option>
                                <option value="Period agreed in contract">Period agreed in contract</option>
                            </select>
                        </div>

                        <!-- Agreed months (shown when Period agreed in contract) -->
                        <div id="rc_clause_months_wrap" class="hidden">
                            <label for="rc_clause_months" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                Agreed notice period (months, 1-24) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="rc_clause_months" min="1" max="24" step="1" placeholder="e.g. 3"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <p id="err_clause_months" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                        </div>

                        <!-- 12. Service method -->
                        <div class="sm:col-span-2">
                            <label for="rc_service_method" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                12. Service method <span class="text-red-500">*</span>
                            </label>
                            <select id="rc_service_method"
                                class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <option value="Notary public">Notary public</option>
                                <option value="Registered mail">Registered mail</option>
                                <option value="Email or message">Email or message</option>
                                <option value="Hand delivered">Hand delivered</option>
                                <option value="Verbal only">Verbal only</option>
                            </select>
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
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24" id="rc_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Checker Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Instant Calculation</span>
                </div>

                <!-- Placeholder before first run -->
                <div id="rc_result_placeholder" class="space-y-4">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your tenancy details to see your indication</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        Your permitted rent increase band, notice deadline or earliest vacant date indication, and compliance checklist will appear right here without reloading the page.
                    </p>
                </div>

                <!-- Live Calculated Result -->
                <div id="rc_result_body" class="hidden space-y-4">
                    <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA]">
                        <p id="rc_headline_label" class="font-inter text-[11px] uppercase tracking-wider text-[#858585]"></p>
                        <p id="rc_headline_value" class="font-cinzel text-2xl sm:text-3xl text-[#1C1B1A] mt-1"></p>
                        <p id="rc_verdict_line" class="font-inter text-xs font-semibold text-[#9E7B3B] mt-1.5"></p>
                    </div>

                    <!-- Calculation Lines (one fact per line) -->
                    <div id="rc_calc_lines" class="space-y-2 text-xs font-inter text-[#4A4843] border-b border-[#E8E3DA] pb-4"></div>

                    <!-- Warning Boxes -->
                    <div id="rc_warnings" class="space-y-2.5"></div>

                    <!-- Band Table (shown when Index Average is blank) -->
                    <div id="rc_band_table_wrap" class="hidden space-y-2">
                        <p class="font-inter text-xs font-semibold text-[#1C1B1A]">Dubai RERA Rent Increase Band Table</p>
                        <div class="overflow-x-auto border border-[#E8E3DA] rounded-[6px]">
                            <table class="w-full text-left text-[11px] font-inter">
                                <thead class="bg-[#FAF8F5] text-[#4A4843] border-b border-[#E8E3DA]">
                                    <tr>
                                        <th class="py-2 px-3">Gap vs Index Average</th>
                                        <th class="py-2 px-3">Max Increase</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E8E3DA] text-[#1C1B1A]">
                                    <tr><td class="py-1.5 px-3">Up to 10%</td><td class="py-1.5 px-3 font-semibold">0%</td></tr>
                                    <tr><td class="py-1.5 px-3">Above 10% up to 20%</td><td class="py-1.5 px-3 font-semibold">5%</td></tr>
                                    <tr><td class="py-1.5 px-3">Above 20% up to 30%</td><td class="py-1.5 px-3 font-semibold">10%</td></tr>
                                    <tr><td class="py-1.5 px-3">Above 30% up to 40%</td><td class="py-1.5 px-3 font-semibold">15%</td></tr>
                                    <tr><td class="py-1.5 px-3">Above 40%</td><td class="py-1.5 px-3 font-semibold">20%</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-[11px] font-inter text-[#4A4843]">
                            Fetch the official index average for <strong id="rc_fetch_area"></strong> (<strong id="rc_fetch_beds"></strong>):
                            <a href="https://dubailand.gov.ae/en/eservices/rental-index/" target="_blank" rel="noopener noreferrer" class="text-[#9E7B3B] underline font-medium">Open DLD Smart Rental Index</a>
                        </p>
                    </div>

                    <!-- Notice Checklist -->
                    <div class="space-y-2">
                        <p class="font-inter text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Notice Compliance Checklist</p>
                        <ul id="rc_checklist" class="space-y-1.5 text-xs font-inter"></ul>
                    </div>

                    <p class="text-[11px] font-inter text-[#858585] border-t border-[#E8E3DA] pt-3">
                        General information only, not legal advice. Confirm the index figure and Gazette position before you act.
                    </p>
                </div>

                <!-- Action Buttons: Strategy Session, WhatsApp, Copy Message -->
                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => 'rc_whatsapp_btn',
                    'waHref' => 'https://wa.me/971524474422?text=Hello%20FS%20Advisory%2C%20I%20used%20the%20Dubai%20rent%20and%20eviction%20notice%20checker.%20Area%3A%20not%20entered.%20Bedrooms%3A%20not%20entered.%20Current%20rent%3A%20AED%20not%20entered.%20Ejari%20expiry%3A%20not%20entered.%20Notice%20type%3A%20not%20entered.%20Notice%20served%3A%20not%20entered.%20Checker%20result%3A%20not%20entered.%20Please%20advise%20my%20next%20step.',
                    'waLabel' => 'Send my checker result on WhatsApp',
                ])
            </div>

        </div>
    </div>
</section>

<script>
(function() {
    const form = document.getElementById('rentCheckerForm');
    if (!form) return;

    const noticeTypeEl = document.getElementById('rc_notice_type');
    const reasonWrap = document.getElementById('rc_reason_wrap');
    const clauseEl = document.getElementById('rc_contract_clause');
    const clauseMonthsWrap = document.getElementById('rc_clause_months_wrap');

    function parseDigits(val) {
        const cleaned = String(val || '').replace(/[^\d-]/g, '');
        if (cleaned === '' || cleaned === '-') return null;
        return parseInt(cleaned, 10);
    }

    function formatAED(num) {
        return Number(num).toLocaleString('en-US');
    }

    // Format currency inputs with commas on input (digits only)
    document.querySelectorAll('.rc-currency').forEach(function(inp) {
        inp.addEventListener('input', function() {
            const raw = this.value.replace(/[^\d]/g, '');
            this.value = raw === '' ? '' : Number(raw).toLocaleString('en-US');
        });
    });

    function toggleConditionalFields() {
        reasonWrap.classList.toggle('hidden', noticeTypeEl.value !== 'Eviction at end of lease');
        clauseMonthsWrap.classList.toggle('hidden', clauseEl.value !== 'Period agreed in contract');
    }
    noticeTypeEl.addEventListener('change', toggleConditionalFields);
    clauseEl.addEventListener('change', toggleConditionalFields);
    toggleConditionalFields();

    function showErr(id, msg) {
        const el = document.getElementById(id);
        if (!el) return;
        if (msg) {
            el.textContent = msg;
            el.classList.remove('hidden');
        } else {
            el.textContent = '';
            el.classList.add('hidden');
        }
    }

    function parseISODate(str) {
        if (!str) return null;
        const [y, m, d] = str.split('-').map(Number);
        if (!y || !m || !d) return null;
        return new Date(Date.UTC(y, m - 1, d));
    }

    function formatDisplayDate(date) {
        return date.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC'
        });
    }

    function addDaysUTC(date, days) {
        const d = new Date(date.getTime());
        d.setUTCDate(d.getUTCDate() + days);
        return d;
    }

    function addMonthsUTC(date, months) {
        const y = date.getUTCFullYear();
        const m = date.getUTCMonth();
        const day = date.getUTCDate();
        const targetMonth = m + months;
        const lastDayOfTarget = new Date(Date.UTC(y, targetMonth + 1, 0)).getUTCDate();
        return new Date(Date.UTC(y, targetMonth, Math.min(day, lastDayOfTarget)));
    }

    function badgeHtml(status) {
        if (status === 'Pass') {
            return '<span class="px-2 py-0.5 rounded-[4px] text-[10px] font-semibold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">Pass</span>';
        }
        if (status === 'Fail') {
            return '<span class="px-2 py-0.5 rounded-[4px] text-[10px] font-semibold uppercase bg-red-50 text-red-700 border border-red-200 shrink-0">Fail</span>';
        }
        return '<span class="px-2 py-0.5 rounded-[4px] text-[10px] font-semibold uppercase bg-amber-50 text-amber-700 border border-amber-200 shrink-0">Check</span>';
    }

    function calcBand(gap) {
        if (gap <= 10) return 0;
        if (gap <= 20) return 5;
        if (gap <= 30) return 10;
        if (gap <= 40) return 15;
        return 20;
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        let valid = true;

        const currentRent = parseDigits(document.getElementById('rc_current_rent').value);
        const area = document.getElementById('rc_area').value;
        const bedrooms = document.getElementById('rc_bedrooms').value;
        const expiryStr = document.getElementById('rc_expiry_date').value;
        const expiryDate = parseISODate(expiryStr);
        const ejari = document.querySelector('input[name="rc_ejari"]:checked')?.value || 'Yes';
        const indexAvg = parseDigits(document.getElementById('rc_index_avg').value);
        const proposedRent = parseDigits(document.getElementById('rc_proposed_rent').value);
        const noticeType = noticeTypeEl.value;
        const noticeReason = document.getElementById('rc_notice_reason').value;
        const servedStr = document.getElementById('rc_served_date').value;
        const servedDate = parseISODate(servedStr);
        const clause = clauseEl.value;
        const clauseMonthsRaw = document.getElementById('rc_clause_months').value;
        const serviceMethod = document.getElementById('rc_service_method').value;

        // Validations
        if (!currentRent || currentRent <= 0) {
            showErr('err_current_rent', 'Enter a current annual rent greater than zero.');
            valid = false;
        } else { showErr('err_current_rent', ''); }

        if (!area) {
            showErr('err_area', 'Please select an area.');
            valid = false;
        } else { showErr('err_area', ''); }

        if (!bedrooms) {
            showErr('err_bedrooms', 'Please select bedrooms.');
            valid = false;
        } else { showErr('err_bedrooms', ''); }

        if (!expiryDate) {
            showErr('err_expiry_date', 'Please enter the Ejari contract expiry date.');
            valid = false;
        } else { showErr('err_expiry_date', ''); }

        if (document.getElementById('rc_index_avg').value.trim() !== '' && (!indexAvg || indexAvg <= 0)) {
            showErr('err_index_avg', 'Index average must be greater than zero if entered.');
            valid = false;
        } else { showErr('err_index_avg', ''); }

        if (document.getElementById('rc_proposed_rent').value.trim() !== '' && (!proposedRent || proposedRent <= 0)) {
            showErr('err_proposed_rent', 'Proposed new rent must be greater than zero if entered.');
            valid = false;
        } else { showErr('err_proposed_rent', ''); }

        if (noticeType === 'Eviction at end of lease' && !noticeReason) {
            showErr('err_notice_reason', 'Please select an eviction notice reason.');
            valid = false;
        } else { showErr('err_notice_reason', ''); }

        if (!servedDate) {
            showErr('err_served_date', 'Please enter the notice served date.');
            valid = false;
        } else { showErr('err_served_date', ''); }

        let clauseMonths = null;
        if (clause === 'Period agreed in contract') {
            const parsedM = Number(clauseMonthsRaw);
            if (!Number.isInteger(parsedM) || parsedM < 1 || parsedM > 24) {
                showErr('err_clause_months', 'Enter a whole number of months from 1 to 24.');
                valid = false;
            } else {
                clauseMonths = parsedM;
                showErr('err_clause_months', '');
            }
        } else {
            showErr('err_clause_months', '');
        }

        if (!valid) return;

        // Calculations
        const lines = [];
        const warnings = [];
        let headlineLabel = '';
        let headlineValue = '';
        let verdictText = '';
        let waResultSummary = '';

        const bandTableWrap = document.getElementById('rc_band_table_wrap');
        bandTableWrap.classList.add('hidden');

        if (indexAvg !== null) {
            const rawGap = ((indexAvg - currentRent) / indexAvg) * 100;
            const gapRounded = Math.round(rawGap * 100) / 100;
            const band = calcBand(rawGap);
            const maxNewRent = Math.round(currentRent * (1 + band / 100));
            const maxIncreaseAed = maxNewRent - currentRent;

            headlineLabel = 'Maximum Permitted New Rent';
            headlineValue = 'AED ' + formatAED(maxNewRent);
            lines.push('<div><span class="text-[#858585]">Current rent:</span> <strong class="text-[#1C1B1A]">AED ' + formatAED(currentRent) + '</strong></div>');
            lines.push('<div><span class="text-[#858585]">Index average:</span> <strong class="text-[#1C1B1A]">AED ' + formatAED(indexAvg) + '</strong></div>');
            lines.push('<div><span class="text-[#858585]">Rent gap:</span> <strong class="text-[#1C1B1A]">' + gapRounded + '%</strong></div>');
            lines.push('<div><span class="text-[#858585]">Permitted band:</span> <strong class="text-[#1C1B1A]">' + band + '%</strong> (max increase AED ' + formatAED(maxIncreaseAed) + ')</div>');

            if (proposedRent !== null) {
                if (proposedRent <= maxNewRent) {
                    verdictText = 'Within the band indication';
                } else {
                    verdictText = 'Above the band indication by AED ' + formatAED(proposedRent - maxNewRent);
                }
                lines.push('<div><span class="text-[#858585]">Proposed new rent:</span> <strong class="text-[#1C1B1A]">AED ' + formatAED(proposedRent) + '</strong></div>');
            } else {
                verdictText = 'Band: ' + band + '% (Max AED ' + formatAED(maxNewRent) + ')';
            }
            waResultSummary = verdictText + ' (Max AED ' + formatAED(maxNewRent) + ')';
        } else {
            headlineLabel = 'Rent Increase Indication';
            headlineValue = 'Index Average Not Entered';
            verdictText = 'Indication only. Confirm on the Smart Rental Index.';
            bandTableWrap.classList.remove('hidden');
            document.getElementById('rc_fetch_area').textContent = area;
            document.getElementById('rc_fetch_beds').textContent = bedrooms;
            waResultSummary = 'Indication only. Confirm on the Smart Rental Index.';
        }

        // Notice timeline calculations
        let periodMetStatus = 'Pass';
        if (noticeType === 'Rent change at renewal') {
            const deadline = clauseMonths !== null
                ? addMonthsUTC(expiryDate, -clauseMonths)
                : addDaysUTC(expiryDate, -90);
            const inTime = servedDate.getTime() <= deadline.getTime();
            periodMetStatus = inTime ? 'Pass' : 'Fail';
            lines.push('<div><span class="text-[#858585]">Rent change notice deadline:</span> <strong class="text-[#1C1B1A]">' + formatDisplayDate(deadline) + '</strong></div>');
            lines.push('<div><span class="text-[#858585]">Notice timing:</span> <strong class="' + (inTime ? 'text-emerald-700' : 'text-red-700') + '">' + (inTime ? 'Notice is in time' : 'Notice served after deadline') + '</strong></div>');
        } else {
            const evictionMonths = clauseMonths !== null ? clauseMonths : 3;
            const servedPlusEviction = addMonthsUTC(servedDate, evictionMonths);
            const earliestVacant = servedPlusEviction.getTime() > expiryDate.getTime() ? servedPlusEviction : expiryDate;

            const servedPlus12 = addMonthsUTC(servedDate, 12);
            const twelveMonthComparison = servedPlus12.getTime() > expiryDate.getTime() ? servedPlus12 : expiryDate;

            if (indexAvg === null) {
                headlineLabel = 'Earliest Vacant Date Indication';
                headlineValue = formatDisplayDate(earliestVacant);
            }
            lines.push('<div><span class="text-[#858585]">Eviction notice period:</span> <strong class="text-[#1C1B1A]">' + evictionMonths + ' months</strong></div>');
            lines.push('<div><span class="text-[#858585]">Earliest vacant date indication:</span> <strong class="text-[#1C1B1A]">' + formatDisplayDate(earliestVacant) + '</strong></div>');
            lines.push('<div><span class="text-[#858585]">12-month comparison date:</span> <strong class="text-[#1C1B1A]">' + formatDisplayDate(twelveMonthComparison) + '</strong></div>');
            waResultSummary = 'Earliest vacant date indication: ' + formatDisplayDate(earliestVacant) + (indexAvg !== null ? ' | ' + waResultSummary : '');

            if (clauseMonths === null) {
                warnings.push('<div class="p-3 rounded-[6px] bg-amber-50 border border-amber-200 text-[11px] font-inter text-amber-900 leading-relaxed"><strong>Gazette Notice:</strong> Law No. 31 of 2026 takes effect on Official Gazette publication. Publication date not confirmed at last update. Confirm before relying on three months.</div>');
            }
        }

        // Served after expiry warning
        const servedBeforeExpiry = servedDate.getTime() <= expiryDate.getTime();
        if (!servedBeforeExpiry) {
            warnings.push('<div class="p-3 rounded-[6px] bg-amber-50 border border-amber-200 text-[11px] font-inter text-amber-900 leading-relaxed">Notice served after the Ejari expiry date: renewal terms may already have rolled over.</div>');
        }

        // Ejari No warning
        if (ejari === 'No') {
            warnings.push('<div class="p-3 rounded-[6px] bg-red-50 border border-red-200 text-[11px] font-inter text-red-900 leading-relaxed"><strong>Ejari Registration Warning:</strong> Unregistered tenancy contracts face enforcement and Rental Dispute Center filing restrictions. Register Ejari promptly.</div>');
        }

        // Checklist
        const reasonStatus = (noticeType === 'Eviction at end of lease' && noticeReason === 'Other or not stated') ? 'Check' : 'Pass';
        const ejariStatus = ejari === 'Yes' ? 'Pass' : 'Fail';
        const writtenProofStatus = (serviceMethod === 'Notary public' || serviceMethod === 'Registered mail') ? 'Pass' : 'Check';
        const clauseStatus = 'Pass';

        const checklistItems = [
            { label: 'Reason stated (' + (noticeType === 'Eviction at end of lease' ? noticeReason : 'Rent change at renewal') + ')', status: reasonStatus },
            { label: 'Notice period met', status: periodMetStatus },
            { label: 'Served before expiry where required', status: servedBeforeExpiry ? 'Pass' : 'Check' },
            { label: 'Ejari registered (' + ejari + ')', status: ejariStatus },
            { label: 'Written service proof (' + serviceMethod + ')', status: writtenProofStatus },
            { label: 'Contract clause checked (' + (clauseMonths ? clauseMonths + ' months' : 'No period agreed') + ')', status: clauseStatus },
        ];

        document.getElementById('rc_headline_label').textContent = headlineLabel;
        document.getElementById('rc_headline_value').textContent = headlineValue;
        document.getElementById('rc_verdict_line').textContent = verdictText;
        document.getElementById('rc_calc_lines').innerHTML = lines.join('');
        document.getElementById('rc_warnings').innerHTML = warnings.join('');
        document.getElementById('rc_checklist').innerHTML = checklistItems.map(function(item) {
            return '<li class="flex items-center justify-between gap-2 py-1 border-b border-[#E8E3DA]/60 last:border-b-0">' +
                '<span class="text-[#4A4843]">' + item.label + '</span>' +
                badgeHtml(item.status) +
            '</li>';
        }).join('');

        document.getElementById('rc_result_placeholder').classList.add('hidden');
        document.getElementById('rc_result_body').classList.remove('hidden');

        // Update WhatsApp URL
        const waMsg = 'Hello FS Advisory, I used the Dubai rent and eviction notice checker. ' +
            'Area: ' + (area || 'not entered') + '. ' +
            'Bedrooms: ' + (bedrooms || 'not entered') + '. ' +
            'Current rent: AED ' + (currentRent ? formatAED(currentRent) : 'not entered') + '. ' +
            'Ejari expiry: ' + (expiryStr || 'not entered') + '. ' +
            'Notice type: ' + (noticeType || 'not entered') + '. ' +
            'Notice served: ' + (servedStr || 'not entered') + '. ' +
            'Checker result: ' + (waResultSummary || 'not entered') + '. ' +
            'Please advise my next step.';
        document.getElementById('rc_whatsapp_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    });
})();
</script>

