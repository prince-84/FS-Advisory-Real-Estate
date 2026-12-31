@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Mortgage Release Checker';
    $subtitle = $secData['subtitle'] ?? 'DLD MORTGAGE RELEASE & TRUSTEE FEE CHECKER';
    $intro = $secData['body'] ?? 'Estimate DLD mortgage release fees, trustee charges, and whether your release can go through your bank online system or a registration trustee office.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'dmrc_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-mortgage-release-checker' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="max-w-3xl mb-8 space-y-2">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">{{ $subtitle }}</p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">
                {{ $heading }} <span class="text-[#C5A47E]">{{ $todayLabel }}</span>
            </h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed">
                {!! str_contains($intro, '<') ? $intro : e($intro) !!}
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm">
                <form id="{{ $uid }}_form" novalidate class="space-y-4">
                    <div>
                        <label for="{{ $uid }}_release_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Release type <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_release_type" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select release type</option>
                            <option value="Regular mortgage">Regular mortgage</option>
                            <option value="Usufruct">Usufruct</option>
                            <option value="Provisional (off-plan)">Provisional (off-plan)</option>
                            <option value="Provisional registration">Provisional registration</option>
                            <option value="Portfolio">Portfolio</option>
                        </select>
                        <p id="{{ $uid }}_err_release_type" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_followed_by_sale" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Followed by sale <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_followed_by_sale" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select option</option>
                            <option value="No">No</option>
                            <option value="Yes">Yes</option>
                        </select>
                        <p id="{{ $uid }}_err_followed_by_sale" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_title_deed_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Title deed type <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_title_deed_type" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select title deed type</option>
                            <option value="Ordinary title deed">Ordinary title deed</option>
                            <option value="Usufruct title deed">Usufruct title deed</option>
                            <option value="No ordinary deed (confirm at trustee office)">No ordinary deed (confirm at trustee office)</option>
                        </select>
                        <p id="{{ $uid }}_err_title_deed_type" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_drawings" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Number of drawings / maps <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_drawings" min="1" step="1" value="1"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="{{ $uid }}_err_drawings" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_bank_letter_ready" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Bank removal letter ready <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_bank_letter_ready" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select status</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="Not asked yet">Not asked yet</option>
                        </select>
                        <p id="{{ $uid }}_err_bank_letter_ready" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <button type="button" id="{{ $uid }}_submit" style="min-height: 48px;"
                        class="w-full py-3.5 px-5 bg-[#1C1B1A] hover:bg-[#BFA16A] text-white font-inter text-xs font-semibold tracking-[0.18em] uppercase rounded-[6px] transition cursor-pointer">
                        Check my total
                    </button>
                </form>
            </div>

            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <h3 class="font-cinzel text-lg sm:text-xl text-[#1C1B1A] uppercase">Your estimated total</h3>

                <p id="{{ $uid }}_empty" class="font-inter text-sm text-[#6B6760]">
                    Enter your figures to see the total.
                </p>

                <div id="{{ $uid }}_result" class="hidden space-y-4">
                    <div id="{{ $uid }}_lines" class="space-y-2.5 text-sm font-inter border-t border-b border-[#E8E3DA] py-4"></div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <span class="font-inter text-sm font-bold text-[#1C1B1A]">Total at trustee office</span>
                        <span id="{{ $uid }}_total" class="font-cinzel text-xl font-bold text-[#1C1B1A] text-right"></span>
                    </div>

                    <div id="{{ $uid }}_sale_linked" class="hidden rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-3 text-xs font-inter text-[#1C1B1A]"></div>

                    <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-3.5 text-xs font-inter">
                        <span class="font-semibold text-[#9E7B3B] uppercase tracking-wider block mb-1">Route</span>
                        <span id="{{ $uid }}_route" class="text-[#1C1B1A] font-medium"></span>
                    </div>

                    <div id="{{ $uid }}_warnings" class="rounded-[6px] bg-amber-50 border border-amber-200 p-3.5 text-xs font-inter text-amber-900 space-y-1.5"></div>

                    <a id="{{ $uid }}_wa" href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer" style="min-height: 46px;"
                        class="w-full py-3 px-5 inline-flex items-center justify-center gap-2 rounded-[6px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-inter text-xs font-semibold tracking-[0.15em] uppercase transition">
                        WhatsApp FS Advisory
                    </a>

                    <p class="font-inter text-[11px] text-[#6B6760] leading-relaxed">
                        Estimate from DLD published fees checked 30 December 2026. Confirm the final amount with the trustee office or your bank before you pay. FS Advisory is an advisory company, not a DLD registration trustee.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const uid = @json($uid);
    const el = (s) => document.getElementById(uid + '_' + s);
    const fmt = (n) => 'AED ' + Math.round(n).toLocaleString('en-US');

    function setErr(key, msg) {
        const input = el(key);
        const err = el('err_' + key);
        if (msg) {
            input.classList.add('border-red-500');
            err.textContent = msg;
            err.classList.remove('hidden');
        } else {
            input.classList.remove('border-red-500');
            err.textContent = '';
            err.classList.add('hidden');
        }
    }

    el('submit').addEventListener('click', function () {
        const releaseType = el('release_type').value;
        const followedBySale = el('followed_by_sale').value;
        const deedType = el('title_deed_type').value;
        const drawingsRaw = el('drawings').value.trim();
        const bankLetter = el('bank_letter_ready').value;

        let valid = true;
        if (!releaseType) { setErr('release_type', 'Please select a release type.'); valid = false; } else setErr('release_type', '');
        if (!followedBySale) { setErr('followed_by_sale', 'Please select Yes or No.'); valid = false; } else setErr('followed_by_sale', '');
        if (!deedType) { setErr('title_deed_type', 'Please select a title deed type.'); valid = false; } else setErr('title_deed_type', '');

        const drawings = Number(drawingsRaw);
        if (!drawingsRaw || !Number.isInteger(drawings) || drawings < 1) {
            setErr('drawings', 'Enter a whole number of 1 or more.');
            valid = false;
        } else setErr('drawings', '');

        if (!bankLetter) { setErr('bank_letter_ready', 'Please select bank letter status.'); valid = false; } else setErr('bank_letter_ready', '');

        if (!valid) return;

        const hasOrdinaryOrUsufruct = (deedType === 'Ordinary title deed' || deedType === 'Usufruct title deed');
        const deedFee = hasOrdinaryOrUsufruct ? 250 : 0;
        const knowledgeFee = 10 * drawings;
        const innovationFee = 10 * drawings;
        const dldFees = 1000 + deedFee + knowledgeFee + innovationFee;
        const trusteeFee = 315;
        const total = dldFees + trusteeFee;

        const route = (releaseType === 'Regular mortgage' && followedBySale === 'No')
            ? 'Bank online mortgage system or trustee office'
            : 'Registration trustee office';

        const lines = [
            ['DLD mortgage release base fee', fmt(1000)],
            ['Title deed fee' + (hasOrdinaryOrUsufruct ? '' : ' (confirm at trustee office)'), fmt(deedFee)],
            ['Knowledge fee (' + drawings + ' x AED 10)', fmt(knowledgeFee)],
            ['Innovation fee (' + drawings + ' x AED 10)', fmt(innovationFee)],
            ['DLD fees subtotal', fmt(dldFees)],
            ['Trustee fee (AED 300 + 5% VAT)', fmt(trusteeFee)],
        ];

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('total').textContent = fmt(total);
        el('route').textContent = route;

        const saleLinkedEl = el('sale_linked');
        if (followedBySale === 'Yes') {
            saleLinkedEl.innerHTML = '<strong>Sale-linked release figure (separate, not added to standalone total):</strong> AED 1,290 + AED 315 = <strong>AED 1,605</strong>';
            saleLinkedEl.classList.remove('hidden');
        } else {
            saleLinkedEl.classList.add('hidden');
        }

        const warnings = [];
        if (!hasOrdinaryOrUsufruct) {
            warnings.push('No ordinary deed selected: confirm title deed fee at the trustee office.');
        }
        if (bankLetter !== 'Yes') {
            warnings.push('Next step: Ask your bank for the mortgage removal letter and final settlement figure in writing.');
        }
        warnings.push('Bank early settlement and bank letter charges are separate and must be confirmed with the bank. FS Advisory is not a DLD trustee.');

        el('warnings').innerHTML = warnings.map(w => `<p>${w}</p>`).join('');

        const waMsg = `Hello FS Advisory, I checked Dubai Mortgage Release fees (${releaseType}, Followed by sale: ${followedBySale}, ${deedType}, ${drawings} drawing(s)). Estimated total: ${fmt(total)} (${route}). Please advise on next steps.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        el('empty').classList.add('hidden');
        el('result').classList.remove('hidden');
    });
})();
</script>

