@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Mortgage Registration Fee Calculator';
    $subtitle = $secData['subtitle'] ?? 'DLD 0.25% MORTGAGE REGISTRATION & SERVICE PARTNER FEE';
    $intro = $secData['body'] ?? 'Calculate your DLD 0.25% mortgage registration fee, fixed DLD charges, and optional service partner fee.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'dmrfc_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-mortgage-registration-fee-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                    <label for="{{ $uid }}_loan" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        1. Loan amount (AED) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="{{ $uid }}_loan" min="1" step="1" placeholder="e.g. 1200000"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    <p id="{{ $uid }}_err_loan" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                </div>

                <div>
                    <label for="{{ $uid }}_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                        2. Mortgage type
                    </label>
                    <select id="{{ $uid }}_type" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <option value="ordinary">Ordinary title deed</option>
                        <option value="provisional">Provisional (Oqood)</option>
                    </select>
                </div>

                <div class="pt-1">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer font-inter text-xs font-semibold text-[#1C1B1A]">
                        <input type="checkbox" id="{{ $uid }}_partner" checked class="w-4 h-4 accent-[#BFA16A]">
                        3. Include service partner fee
                    </label>
                </div>
            </div>

            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <h3 class="font-cinzel text-lg sm:text-xl text-[#1C1B1A] uppercase">Mortgage Registration Breakdown</h3>

                <p id="{{ $uid }}_empty" class="font-inter text-sm text-[#6B6760]">
                    Enter a valid loan amount above AED 0 to calculate fees.
                </p>

                <div id="{{ $uid }}_result" class="hidden space-y-4">
                    <div id="{{ $uid }}_lines" class="space-y-2.5 text-sm font-inter border-t border-b border-[#E8E3DA] py-4"></div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <span class="font-inter text-sm font-bold text-[#1C1B1A]">Total estimated fees</span>
                        <span id="{{ $uid }}_total" class="font-cinzel text-xl font-bold text-[#1C1B1A] text-right"></span>
                    </div>

                    <div class="rounded-[6px] bg-amber-50 border border-amber-200 p-3.5 text-xs font-inter text-amber-900">
                        FS Advisory is not a DLD registration trustee; confirm final total with bank/trustee.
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
    const fmt = (n) => {
        const r = Math.round(n * 100) / 100;
        return 'AED ' + r.toLocaleString('en-US', { minimumFractionDigits: r % 1 ? 2 : 0, maximumFractionDigits: 2 });
    };

    function calc() {
        const raw = el('loan').value.trim();
        const loan = Number(raw);
        if (!raw || isNaN(loan) || loan <= 0) {
            if (raw !== '') {
                el('loan').classList.add('border-red-500');
                el('err_loan').textContent = 'Enter a loan amount greater than AED 0.';
                el('err_loan').classList.remove('hidden');
            } else {
                el('loan').classList.remove('border-red-500');
                el('err_loan').classList.add('hidden');
            }
            el('result').classList.add('hidden');
            el('empty').classList.remove('hidden');
            return;
        }

        el('loan').classList.remove('border-red-500');
        el('err_loan').classList.add('hidden');

        const type = el('type').value;
        const includePartner = el('partner').checked;
        const registration = loan * 0.0025;
        const dldFixed = 270;
        const dldSubtotal = registration + dldFixed;
        const partnerFee = includePartner ? (type === 'provisional' ? 5250 : 4200) : 0;
        const total = dldSubtotal + partnerFee;

        const lines = [
            ['Mortgage registration fee (0.25%)', fmt(registration)],
            ['Fixed DLD fees (250 + 10 + 10)', fmt(dldFixed)],
            ['DLD subtotal', fmt(dldSubtotal)],
            ['Service partner fee' + (includePartner ? (type === 'provisional' ? ' (AED 5,000 + VAT)' : ' (AED 4,000 + VAT)') : ''), includePartner ? fmt(partnerFee) : 'Excluded'],
        ];

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('total').textContent = fmt(total);
        const waMsg = `Hello FS Advisory, I calculated Mortgage Registration fees (Loan ${fmt(loan)}, ${type === 'provisional' ? 'Provisional Oqood' : 'Ordinary title deed'}, Partner fee: ${includePartner ? fmt(partnerFee) : 'Excluded'}). Total: ${fmt(total)}.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        el('empty').classList.add('hidden');
        el('result').classList.remove('hidden');
    }

    ['loan', 'type', 'partner'].forEach((k) => {
        el(k).addEventListener('input', calc);
        el(k).addEventListener('change', calc);
    });
})();
</script>

