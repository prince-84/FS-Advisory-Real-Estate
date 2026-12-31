@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Ejari Renewal Checker';
    $subtitle = $secData['subtitle'] ?? 'ONLINE VS TRUSTEE CENTRE FEE & DOCUMENT READINESS';
    $intro = $secData['body'] ?? 'Compare online (Dubai REST / DLD website) vs trustee centre Ejari renewal fees and verify your document readiness.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'erjc_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'ejari-renewal-dubai-checker' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                    <label for="{{ $uid }}_channel" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        1. Renewal channel
                    </label>
                    <select id="{{ $uid }}_channel" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <option value="compare" selected>Compare both</option>
                        <option value="online">Online (Dubai REST / DLD website)</option>
                        <option value="centre">Trustee centre</option>
                    </select>
                </div>

                <div>
                    <label for="{{ $uid }}_years" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        2. Contract years to budget (1–5)
                    </label>
                    <input type="number" id="{{ $uid }}_years" min="1" max="5" step="1" value="1"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>

                <div class="space-y-2.5 pt-1">
                    <span class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider">3. Document readiness checklist</span>
                    <label class="flex items-start gap-2.5 cursor-pointer font-inter text-sm text-[#1C1B1A]">
                        <input type="checkbox" id="{{ $uid }}_c1" checked class="mt-0.5 w-4 h-4 accent-[#BFA16A]">
                        <span>Signed renewed Unified Tenancy Contract</span>
                    </label>
                    <label class="flex items-start gap-2.5 cursor-pointer font-inter text-sm text-[#1C1B1A]">
                        <input type="checkbox" id="{{ $uid }}_c2" checked class="mt-0.5 w-4 h-4 accent-[#BFA16A]">
                        <span>IDs match contract</span>
                    </label>
                    <label class="flex items-start gap-2.5 cursor-pointer font-inter text-sm text-[#1C1B1A]">
                        <input type="checkbox" id="{{ $uid }}_c3" checked class="mt-0.5 w-4 h-4 accent-[#BFA16A]">
                        <span>Rent increase checked (cap + 90-day notice)</span>
                    </label>
                    <label class="flex items-start gap-2.5 cursor-pointer font-inter text-sm text-[#1C1B1A]">
                        <input type="checkbox" id="{{ $uid }}_c4" checked class="mt-0.5 w-4 h-4 accent-[#BFA16A]">
                        <span>Representative POA ready if applicable</span>
                    </label>
                </div>
            </div>

            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <h3 class="font-cinzel text-lg sm:text-xl text-[#1C1B1A] uppercase">Ejari Renewal Result</h3>

                <div id="{{ $uid }}_lines" class="space-y-2.5 text-sm font-inter border-t border-b border-[#E8E3DA] py-4"></div>

                <div id="{{ $uid }}_status_box" class="rounded-[6px] p-4 border text-sm font-inter"></div>

                <div class="rounded-[6px] bg-amber-50 border border-amber-200 p-3.5 text-xs font-inter text-amber-900">
                    FS Advisory guides/checks documents; DLD channels register Ejari; FS is not a DLD trustee.
                </div>

                <a id="{{ $uid }}_wa" href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer" style="min-height: 46px;"
                    class="w-full py-3 px-5 inline-flex items-center justify-center gap-2 rounded-[6px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-inter text-xs font-semibold tracking-[0.15em] uppercase transition">
                    WhatsApp FS Advisory (+971 52 447 4422)
                </a>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const uid = @json($uid);
    const el = (s) => document.getElementById(uid + '_' + s);
    const fmt = (n) => {
        const r = Math.round(n * 100) / 100;
        return 'AED ' + r.toLocaleString('en-US', { minimumFractionDigits: r % 1 ? 2 : 0, maximumFractionDigits: 2 });
    };

    function calc() {
        const channel = el('channel').value;
        let years = parseInt(el('years').value, 10) || 1;
        if (years < 1) years = 1;
        if (years > 5) years = 5;

        const onlineTotal = 177.75 * years;
        const centreTotal = 220 * years;
        const saving = 42.25 * years;

        const lines = [];
        if (channel === 'online') {
            lines.push(['Online renewal total (' + years + ' yr)', fmt(onlineTotal)]);
            lines.push(['Trustee centre comparison (' + years + ' yr)', fmt(centreTotal)]);
            lines.push(['Online saving vs trustee centre', fmt(saving)]);
        } else if (channel === 'centre') {
            lines.push(['Trustee centre total (' + years + ' yr)', fmt(centreTotal)]);
            lines.push(['Online comparison (' + years + ' yr)', fmt(onlineTotal)]);
            lines.push(['Potential saving via online', fmt(saving)]);
        } else {
            lines.push(['Online (Dubai REST / DLD website) (' + years + ' yr)', fmt(onlineTotal)]);
            lines.push(['Trustee centre (' + years + ' yr)', fmt(centreTotal)]);
            lines.push(['Saving with online channel', fmt(saving)]);
        }

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        const checks = [
            ['c1', 'Signed renewed contract missing'],
            ['c2', 'IDs do not match contract'],
            ['c3', 'Rent increase cap / 90-day notice not checked'],
            ['c4', 'Representative POA not ready'],
        ];
        const missing = checks.filter(([id]) => !el(id).checked).map(([, msg]) => msg);

        const box = el('status_box');
        if (missing.length === 0) {
            box.className = 'rounded-[6px] p-4 border bg-emerald-50 border-emerald-200 text-emerald-900 text-sm font-inter';
            box.innerHTML = '<strong>Document readiness: Ready to register.</strong><br><span class="text-xs">Next step: Submit via ' + (channel === 'centre' ? 'a DLD-approved trustee centre.' : 'Dubai REST / DLD online channel.') + '</span>';
        } else {
            box.className = 'rounded-[6px] p-4 border bg-red-50 border-red-200 text-red-900 text-sm font-inter';
            box.innerHTML = '<strong>Not ready:</strong> ' + missing.join('; ') + '.<br><span class="text-xs">Next step: Complete the missing item(s) before submitting your Ejari renewal.</span>';
        }

        const waMsg = `Hello FS Advisory, I checked Ejari Renewal (${channel}, ${years} yr, Status: ${missing.length === 0 ? 'Ready' : 'Not ready'}). Please assist.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    }

    ['channel', 'years', 'c1', 'c2', 'c3', 'c4'].forEach((k) => {
        el(k).addEventListener('input', calc);
        el(k).addEventListener('change', calc);
    });
    calc();
})();
</script>

