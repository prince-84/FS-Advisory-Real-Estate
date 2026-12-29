@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Check a Dubai Off-Plan Project Before You Pay';
    $subtitle = $secData['subtitle'] ?? 'ESCROW, OQOOD & TRAKHEESI CHECKER';
    $intro = $secData['body'] ?? 'Answer 7 quick verification checks to see whether to Proceed, Pause, or Stop before transferring funds.';
@endphp

<section id="dubai-off-plan-escrow-oqood-checker" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- LEFT: 7 QUESTIONS -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5">
                <div>
                    <label for="op_project_name" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        Project Name <span class="text-[#858585] font-normal normal-case">(Optional — included in WhatsApp message)</span>
                    </label>
                    <input type="text" id="op_project_name" placeholder="e.g. Dubai Creek Residences"
                        class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>

                @php
                    $opQuestions = [
                        1 => '1. Is the developer named on your reservation form in the Dubai Land Department register of developers?',
                        2 => '2. Does the project appear as active in the Project Status Enquiry or Mashrooi in Dubai REST?',
                        3 => '3. Does the advert show a Trakheesi permit number, and does the Madmoun QR code scan correctly?',
                        4 => '4. Do the escrow bank, account name and account number match on the project record, the agreement and the payment request?',
                        5 => '5. Are you being asked to pay only into that project escrow account, with no other account mentioned?',
                        6 => '6. Have you read the sale and purchase agreement, including unit, price, schedule and completion date?',
                        7 => '7. If you have signed, did you receive the Oqood provisional registration certificate, or are you still inside 90 days from signing?',
                    ];
                @endphp

                <div class="space-y-4">
                    @foreach($opQuestions as $qNum => $qLabel)
                        <div class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] space-y-2.5" id="op_q_box_{{ $qNum }}">
                            <p class="font-inter text-xs sm:text-sm font-medium text-[#1C1B1A] leading-snug">{{ $qLabel }}</p>
                            <div class="grid {{ $qNum === 7 ? 'grid-cols-2 sm:grid-cols-4' : 'grid-cols-3' }} gap-2">
                                @foreach(['Yes', 'No', 'Not sure'] as $opt)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="op_q{{ $qNum }}" value="{{ $opt }}" class="op-q-radio peer sr-only">
                                        <span class="block text-center py-2 px-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">{{ $opt }}</span>
                                    </label>
                                @endforeach
                                @if($qNum === 7)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="op_q7" value="Not signed yet" class="op-q-radio peer sr-only">
                                        <span class="block text-center py-2 px-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">Not signed yet</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <!-- Signing Date (shown only when Q7 is No) -->
                    <div id="op_q7_date_wrap" class="hidden p-4 rounded-[6px] bg-amber-50 border border-amber-200 space-y-2">
                        <label for="op_signing_date" class="block font-inter text-xs font-semibold text-[#1C1B1A]">
                            When did you sign the SPA? (90-day Oqood rule)
                        </label>
                        <input type="date" id="op_signing_date"
                            class="w-full sm:w-64 px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                </div>

                <p id="op_validation_msg" class="hidden text-xs text-red-600 font-inter font-medium"></p>

                <button type="button" id="op_check_btn"
                    class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                    Check my result
                </button>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Verification Verdict</span>
                    <span id="op_score_badge" class="font-inter text-[11px] font-semibold text-[#858585]">0 / 7 Yes</span>
                </div>

                <div id="op_placeholder" class="space-y-3">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Answer all 7 checks to see your verdict</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        Any failed hard-stop check (Project Active, Escrow Match, or Escrow-Only Payment) immediately triggers a Red Stop warning.
                    </p>
                </div>

                <div id="op_result_body" class="hidden space-y-4">
                    <div id="op_status_card" class="p-4 rounded-[6px] border">
                        <div class="flex items-center justify-between gap-2">
                            <span id="op_status_word" class="px-2.5 py-1 rounded-[4px] text-xs font-bold uppercase tracking-wider"></span>
                            <span id="op_yes_count_text" class="font-inter text-xs font-semibold"></span>
                        </div>
                        <p id="op_status_heading" class="font-playfair text-lg text-[#1C1B1A] mt-2"></p>
                    </div>

                    <ul id="op_next_steps" class="space-y-2 text-xs font-inter text-[#4A4843]"></ul>
                </div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => 'op_wa_btn',
                    'waHref' => 'https://wa.me/971524474422?text=Hello%2C%20I%20ran%20the%20off-plan%20escrow%20and%20Oqood%20checker.%20My%20result%20and%20project%20name%20are%3A%20',
                    'waLabel' => 'Send my checker result on WhatsApp',
                ])
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const checkBtn = document.getElementById('op_check_btn');
    if (!checkBtn) return;

    const hardStops = {
        2: 'Ask for written proof of active project registration in Dubai REST / Mashrooi.',
        4: 'Ask for the official DLD escrow letter matching the project record, SPA, and payment request.',
        5: 'Do not transfer to any personal, broker, or non-escrow account. Request written escrow-only bank details.'
    };
    const softLabels = {
        1: 'Confirm the developer in the official DLD Register of Developers.',
        3: 'Verify the Trakheesi permit number and scan the Madmoun QR code.',
        6: 'Review the full SPA (unit, price, payment schedule, completion date) before signing.'
    };

    function getAnswers() {
        const ans = {};
        for (let i = 1; i <= 7; i++) {
            const el = document.querySelector('input[name="op_q' + i + '"]:checked');
            ans[i] = el ? el.value : null;
        }
        return ans;
    }

    function evaluate(showMissingMsg) {
        const ans = getAnswers();
        const q7DateWrap = document.getElementById('op_q7_date_wrap');
        q7DateWrap.classList.toggle('hidden', ans[7] !== 'No');

        let firstMissing = null;
        for (let i = 1; i <= 7; i++) {
            if (!ans[i]) { firstMissing = i; break; }
        }

        const msgEl = document.getElementById('op_validation_msg');
        if (firstMissing !== null) {
            if (showMissingMsg) {
                msgEl.textContent = 'Please answer question ' + firstMissing + ' before viewing the result.';
                msgEl.classList.remove('hidden');
            }
            return;
        }
        msgEl.classList.add('hidden');

        // Count Yes answers out of applicable questions
        const applicable = ans[7] === 'Not signed yet' ? 6 : 7;
        let yesCount = 0;
        for (let i = 1; i <= 7; i++) {
            if (ans[i] === 'Yes') yesCount++;
        }

        const failedHard = [];
        [2, 4, 5].forEach(q => { if (ans[q] === 'No') failedHard.push(q); });

        let q7Over90 = false;
        if (ans[7] === 'No') {
            const sigVal = document.getElementById('op_signing_date').value;
            if (sigVal) {
                const sigDate = new Date(sigVal + 'T00:00:00Z');
                const now = new Date();
                const diffDays = (now.getTime() - sigDate.getTime()) / (1000 * 60 * 60 * 24);
                if (diffDays > 90) q7Over90 = true;
            }
        }

        const softIssues = [];
        [1, 3, 6].forEach(q => { if (ans[q] === 'No' || ans[q] === 'Not sure') softIssues.push(q); });
        [2, 4, 5].forEach(q => { if (ans[q] === 'Not sure') softIssues.push(q); });
        if (ans[7] === 'Not sure' || (ans[7] === 'No' && !q7Over90)) softIssues.push(7);

        let colour = 'Green';
        let word = 'Proceed';
        let heading = 'Checks passed. Proceed to price and plan.';
        const steps = [];

        if (failedHard.length > 0 || q7Over90) {
            colour = 'Red';
            word = 'Stop';
            heading = 'Stop. Do not pay yet.';
            failedHard.forEach(q => steps.push('<li><strong>Check ' + q + ' failed:</strong> ' + hardStops[q] + '</li>'));
            if (q7Over90) steps.push('<li><strong>Check 7 failed (>90 days):</strong> Ask the developer in writing why Oqood provisional registration has not been issued within 90 days.</li>');
        } else if (softIssues.length > 0) {
            colour = 'Amber';
            word = 'Pause';
            heading = 'Pause and finish one check.';
            const first = softIssues[0];
            steps.push('<li><strong>Next check (Q' + first + '):</strong> ' + (softLabels[first] || hardStops[first] || 'Confirm Oqood registration status with DLD / developer.') + '</li>');
        } else {
            steps.push('<li>Keep your signed SPA, escrow payment receipts, and Oqood certificate together in one folder.</li>');
        }

        const card = document.getElementById('op_status_card');
        const badge = document.getElementById('op_status_word');
        if (colour === 'Red') {
            card.className = 'p-4 rounded-[6px] border bg-red-50 border-red-200';
            badge.className = 'px-2.5 py-1 rounded-[4px] text-xs font-bold uppercase tracking-wider bg-red-600 text-white';
        } else if (colour === 'Amber') {
            card.className = 'p-4 rounded-[6px] border bg-amber-50 border-amber-200';
            badge.className = 'px-2.5 py-1 rounded-[4px] text-xs font-bold uppercase tracking-wider bg-amber-500 text-white';
        } else {
            card.className = 'p-4 rounded-[6px] border bg-emerald-50 border-emerald-200';
            badge.className = 'px-2.5 py-1 rounded-[4px] text-xs font-bold uppercase tracking-wider bg-emerald-600 text-white';
        }

        badge.textContent = colour + ' — ' + word;
        document.getElementById('op_yes_count_text').textContent = yesCount + ' / ' + applicable + ' Yes';
        document.getElementById('op_score_badge').textContent = yesCount + ' / ' + applicable + ' Yes';
        document.getElementById('op_status_heading').textContent = heading;
        document.getElementById('op_next_steps').innerHTML = steps.join('');

        document.getElementById('op_placeholder').classList.add('hidden');
        document.getElementById('op_result_body').classList.remove('hidden');

        const proj = document.getElementById('op_project_name').value.trim() || 'Not specified';
        const issuesList = failedHard.concat(softIssues).map(q => 'Q' + q).join(', ') || 'None';
        const waText = 'Hello, I ran the off-plan escrow and Oqood checker. My result and project name are: ' +
            colour + ' (' + word + '), Unconfirmed/Failed checks: ' + issuesList + ', Project: ' + proj;
        document.getElementById('op_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waText);
    }

    document.querySelectorAll('.op-q-radio').forEach(r => r.addEventListener('change', () => evaluate(false)));
    document.getElementById('op_signing_date').addEventListener('change', () => evaluate(false));
    checkBtn.addEventListener('click', () => evaluate(true));
})();
</script>

