@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Property Transfer Trustee Office Checker';
    $subtitle = $secData['subtitle'] ?? 'DLD TRANSFER FEE, FIXED FEES & TRUSTEE OFFICE CHECKER';
    $intro = $secData['body'] ?? 'Calculate your DLD transfer fee share, fixed title/map/knowledge/innovation fees, and registration trustee fee.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'dptto_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-property-transfer-trustee-office-checker' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5">
                <div>
                    <label for="{{ $uid }}_value" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        1. Sale value (AED) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="{{ $uid }}_value" min="1" step="1" placeholder="e.g. 1500000"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    <p id="{{ $uid }}_err_value" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                </div>

                <div>
                    <label for="{{ $uid }}_prop" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        2. Property type
                    </label>
                    <select id="{{ $uid }}_prop" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <option value="250">Apartment/Villa (map 250)</option>
                        <option value="225">Land, Dubai Municipality unified map (225)</option>
                        <option value="100">Land outside DM (100)</option>
                    </select>
                </div>

                <div>
                    <label for="{{ $uid }}_share_mode" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        3. Your DLD fee share
                    </label>
                    <select id="{{ $uid }}_share_mode" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <option value="4">Full 4%</option>
                        <option value="2">Half 2%</option>
                        <option value="custom">Custom %</option>
                    </select>
                </div>

                <div id="{{ $uid }}_custom_wrap" class="hidden">
                    <label for="{{ $uid }}_custom_pct" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        Custom DLD share (%)
                    </label>
                    <input type="number" id="{{ $uid }}_custom_pct" min="0" max="4" step="0.1" value="2"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
            </div>

            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <h3 class="font-cinzel text-lg sm:text-xl text-[#1C1B1A] uppercase">Trustee Transfer Breakdown</h3>

                <p id="{{ $uid }}_empty" class="font-inter text-sm text-[#6B6760]">
                    Enter a valid sale value above AED 0 to calculate fees.
                </p>

                <div id="{{ $uid }}_result" class="hidden space-y-4">
                    <div id="{{ $uid }}_lines" class="space-y-2.5 text-sm font-inter border-t border-b border-[#E8E3DA] py-4"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-4">
                            <span class="block font-inter text-[11px] font-semibold uppercase tracking-wider text-[#9E7B3B]">Your-share total</span>
                            <span id="{{ $uid }}_your_total" class="font-cinzel text-xl font-bold text-[#1C1B1A]"></span>
                            <span class="block text-[11px] text-[#6B6760] mt-1 font-inter">Fixed/trustee payer to confirm in agreement</span>
                        </div>
                        <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-4">
                            <span class="block font-inter text-[11px] font-semibold uppercase tracking-wider text-[#9E7B3B]">Full 4% stack total</span>
                            <span id="{{ $uid }}_full_total" class="font-cinzel text-xl font-bold text-[#1C1B1A]"></span>
                        </div>
                    </div>

                    <div class="rounded-[6px] bg-amber-50 border border-amber-200 p-3.5 text-xs font-inter text-amber-900">
                        DLD lists 2% seller + 2% buyer; agreement decides split. FS Advisory is not a DLD registration trustee.
                    </div>

                    <a id="{{ $uid }}_wa" href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer" style="min-height: 46px;"
                        class="w-full py-3 px-5 inline-flex items-center justify-center gap-2 rounded-[6px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-inter text-xs font-semibold tracking-[0.15em] uppercase transition">
                        WhatsApp FS Advisory (+971 52 447 4422)
                    </a>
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

    function calc() {
        const mode = el('share_mode').value;
        el('custom_wrap').classList.toggle('hidden', mode !== 'custom');

        const raw = el('value').value.trim();
        const val = Number(raw);
        if (!raw || isNaN(val) || val <= 0) {
            if (raw !== '') {
                el('value').classList.add('border-red-500');
                el('err_value').textContent = 'Enter a sale value greater than AED 0.';
                el('err_value').classList.remove('hidden');
            } else {
                el('value').classList.remove('border-red-500');
                el('err_value').classList.add('hidden');
            }
            el('result').classList.add('hidden');
            el('empty').classList.remove('hidden');
            return;
        }

        el('value').classList.remove('border-red-500');
        el('err_value').classList.add('hidden');

        const mapFee = Number(el('prop').value) || 250;
        const sharePct = mode === 'custom' ? Math.max(0, Number(el('custom_pct').value) || 0) : Number(mode);

        const transferFull = val * 0.04;
        const transferYours = val * (sharePct / 100);
        const fixed = 250 + mapFee + 10 + 10;
        const trustee = val >= 500000 ? 4200 : 2100;

        const fullTotal = transferFull + fixed + trustee;
        const yourTotal = transferYours + fixed + trustee;

        const lines = [
            ['Your DLD transfer share (' + sharePct + '%)', fmt(transferYours)],
            ['Full 4% DLD transfer fee', fmt(transferFull)],
            ['Fixed fees (250 title + ' + mapFee + ' map + 10 + 10)', fmt(fixed)],
            ['Trustee office fee (incl. VAT)', fmt(trustee)],
        ];

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('your_total').textContent = fmt(yourTotal);
        el('full_total').textContent = fmt(fullTotal);

        const waMsg = `Hello FS Advisory, I checked Property Transfer Trustee Office fees (Sale value ${fmt(val)}, Share ${sharePct}%). Your-share total: ${fmt(yourTotal)}, Full stack: ${fmt(fullTotal)}.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        el('empty').classList.add('hidden');
        el('result').classList.remove('hidden');
    }

    ['value', 'prop', 'share_mode', 'custom_pct'].forEach((k) => {
        el(k).addEventListener('input', calc);
        el(k).addEventListener('change', calc);
    });
})();
</script>

