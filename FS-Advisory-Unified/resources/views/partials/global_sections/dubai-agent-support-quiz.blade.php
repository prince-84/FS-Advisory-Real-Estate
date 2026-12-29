@php
    $secData = isset($globalSection) ? ($globalSection->content ?? []) : [];
    $heading = $secData['heading'] ?? 'Real Estate Support Need Quiz';
    $subtitle = $secData['subtitle'] ?? 'FIND YOUR EXACT SUPPORT PATH';
    $intro = $secData['body'] ?? 'Select your goal, location, timeline, and stage to get routed to the right Dubai advisory desk.';
@endphp

<section id="dubai-agent-support-quiz" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">{{ $heading }} <span class="text-[#C5A47E]">{{ now()->timezone('Asia/Dubai')->format('l, M j, Y') }}</span></h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">{!! str_contains($intro, '<') ? $intro : e($intro) !!}</div>
        </div>

        <div class="bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm max-w-4xl">
            <div id="sq_quiz_card" class="space-y-6">
                <!-- 1. Goal -->
                <div class="space-y-2">
                    <p class="font-inter text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Step 1: What is your goal?</p>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                        @foreach(['buy' => 'Buy', 'sell' => 'Sell', 'rent' => 'Rent', 'manage' => 'Manage', 'second opinion' => 'Second opinion'] as $val => $lbl)
                            <label class="cursor-pointer">
                                <input type="radio" name="sq_goal" value="{{ $val }}" class="sq-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition">{{ $lbl }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Location -->
                <div class="space-y-2">
                    <p class="font-inter text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Step 2: Where are you currently located?</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach(['in Dubai', 'elsewhere in the UAE', 'abroad'] as $loc)
                            <label class="cursor-pointer">
                                <input type="radio" name="sq_location" value="{{ $loc }}" class="sq-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition capitalize">{{ $loc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Timeline -->
                <div class="space-y-2">
                    <p class="font-inter text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Step 3: What is your timeline?</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach(['within one month', 'one to three months', 'more than three months', 'just researching'] as $tl)
                            <label class="cursor-pointer">
                                <input type="radio" name="sq_timeline" value="{{ $tl }}" class="sq-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition capitalize">{{ $tl }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 4. Stage (only for buy or sell) -->
                <div id="sq_stage_wrap" class="hidden space-y-2">
                    <p class="font-inter text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Step 4: What is your current stage?</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach(['no property yet', 'shortlist ready', 'offer received', 'paperwork stage'] as $st)
                            <label class="cursor-pointer">
                                <input type="radio" name="sq_stage" value="{{ $st }}" class="sq-radio peer sr-only">
                                <span class="block text-center py-2.5 px-3 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-xs font-inter font-semibold text-[#4A4843] peer-checked:bg-[#1C1B1A] peer-checked:text-white peer-checked:border-[#1C1B1A] transition capitalize">{{ $st }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="button" id="sq_submit_btn" disabled
                    class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition opacity-50 cursor-not-allowed">
                    Show My Support Path
                </button>
            </div>

            <!-- Result Card (replaces quiz in same position) -->
            <div id="sq_result_card" class="hidden space-y-5">
                <div class="flex items-center justify-between border-b border-[#E8E3DA] pb-3">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Recommended Support Path</span>
                    <button type="button" id="sq_reset_btn" class="font-inter text-xs text-[#9E7B3B] hover:underline cursor-pointer">Change answers</button>
                </div>

                <h3 id="sq_route_name" class="font-cinzel text-2xl text-[#1C1B1A]"></h3>
                <p id="sq_route_desc" class="font-inter text-sm text-[#4A4843] leading-relaxed"></p>

                <div id="sq_selected_summary" class="p-4 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] text-xs font-inter text-[#4A4843] space-y-1"></div>

                @include('partials.global_sections.calculator-action-buttons', [
                    'waId' => 'sq_wa_btn',
                    'waHref' => 'https://wa.me/971524474422',
                    'waLabel' => 'Send my result on WhatsApp',
                ])
                <a id="sq_mgmt_link" href="https://fsadvisory.ae/services/property-management" class="hidden inline-block font-inter text-xs font-semibold text-[#9E7B3B] hover:underline">
                    View Property Management Service →
                </a>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const btn = document.getElementById('sq_submit_btn');
    if (!btn) return;

    function getVal(name) {
        return document.querySelector('input[name="' + name + '"]:checked')?.value || null;
    }

    function updateState() {
        const goal = getVal('sq_goal');
        const loc = getVal('sq_location');
        const tl = getVal('sq_timeline');
        const needStage = goal === 'buy' || goal === 'sell';
        document.getElementById('sq_stage_wrap').classList.toggle('hidden', !needStage);
        const stage = needStage ? getVal('sq_stage') : 'not applicable';

        const ready = Boolean(goal && loc && tl && (!needStage || stage));
        btn.disabled = !ready;
        btn.classList.toggle('opacity-50', !ready);
        btn.classList.toggle('cursor-not-allowed', !ready);
        btn.classList.toggle('cursor-pointer', ready);
    }

    document.querySelectorAll('.sq-radio').forEach(r => r.addEventListener('change', updateState));

    btn.addEventListener('click', function() {
        const goal = getVal('sq_goal');
        const loc = getVal('sq_location');
        const tl = getVal('sq_timeline');
        const stage = (goal === 'buy' || goal === 'sell') ? getVal('sq_stage') : 'not applicable';

        let routeName = '', desc = '';
        if (goal === 'buy' && loc === 'abroad') {
            routeName = 'Overseas Buyer Support';
            desc = 'We arrange live video viewings and handle remote paperwork, escrow checks, and POA coordination on your behalf.';
        } else if (goal === 'buy') {
            routeName = 'Buyer Support in Dubai';
            desc = 'We prepare a verified shortlist matched to your criteria and coordinate accompanied viewings and due diligence.';
        } else if (goal === 'sell') {
            routeName = 'Seller Support';
            desc = 'We start with a pricing discussion based on DLD transfers and coordinate NOC, buyer verification, and trustee transfer.';
        } else if (goal === 'rent' || goal === 'manage') {
            routeName = 'Rental and Management Support';
            desc = 'We handle tenant screening, Ejari registration, rent collection, and ongoing maintenance coordination.';
        } else {
            routeName = 'Second Opinion Review';
            desc = 'Share the offer details, payment schedule, or draft agreement with us for an independent check before you commit.';
        }

        if (tl === 'just researching') {
            desc += ' There is no rush, and the first discussion is free.';
        }

        document.getElementById('sq_route_name').textContent = routeName;
        document.getElementById('sq_route_desc').textContent = desc;
        document.getElementById('sq_selected_summary').innerHTML =
            '<div><strong>Goal:</strong> ' + goal + '</div>' +
            '<div><strong>Location:</strong> ' + loc + '</div>' +
            '<div><strong>Timeline:</strong> ' + tl + '</div>' +
            '<div><strong>Stage:</strong> ' + stage + '</div>';

        document.getElementById('sq_mgmt_link').classList.toggle('hidden', !(goal === 'rent' || goal === 'manage'));

        const waMsg = 'Hello FS Advisory, I used the agent support quiz on your website. I want to ' + goal +
            '. I am currently ' + loc + '. My timeline is ' + tl + '. My stage is ' + stage + '. Please guide me on the next step.';
        document.getElementById('sq_wa_btn').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        document.getElementById('sq_quiz_card').classList.add('hidden');
        document.getElementById('sq_result_card').classList.remove('hidden');
    });

    document.getElementById('sq_reset_btn').addEventListener('click', function() {
        document.getElementById('sq_result_card').classList.add('hidden');
        document.getElementById('sq_quiz_card').classList.remove('hidden');
    });
})();
</script>

