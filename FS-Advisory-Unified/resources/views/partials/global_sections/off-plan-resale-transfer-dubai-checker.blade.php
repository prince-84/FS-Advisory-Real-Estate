@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Off-Plan Resale Transfer Checker';
    $subtitle = $secData['subtitle'] ?? 'OFF-PLAN EQUITY, DLD & TRANSFER DAY CASH CHECKER';
    $intro = $secData['body'] ?? 'Enter written figures only. Developer NOC and trustee lines must be confirmed for your project.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'oprt_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'off-plan-resale-transfer-dubai-checker' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="{{ $uid }}_resale" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Resale price (AED)</label>
                        <input type="number" id="{{ $uid }}_resale" min="0" step="1" placeholder="e.g. 1500000"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label for="{{ $uid }}_remaining" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Remaining instalments (AED)</label>
                        <input type="number" id="{{ $uid }}_remaining" min="0" step="1" placeholder="e.g. 900000"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="{{ $uid }}_noc" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Developer NOC fee (AED)</label>
                        <input type="number" id="{{ $uid }}_noc" min="0" step="1" placeholder="Enter written quote, do not guess"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p class="text-[11px] text-[#6B6760] mt-1 font-inter">Enter written quote, do not guess.</p>
                    </div>
                    <div>
                        <label for="{{ $uid }}_trustee" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Trustee fee entered (AED)</label>
                        <input type="number" id="{{ $uid }}_trustee" min="0" step="1" placeholder="e.g. 4200"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p class="text-[11px] text-[#6B6760] mt-1 font-inter">DLD sale page AED 4,000+VAT at 500,000+ / AED 2,000+VAT below, confirm off-plan line.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="{{ $uid }}_comm" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Commission (%)</label>
                        <input type="number" id="{{ $uid }}_comm" min="0" step="0.1" value="0"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label for="{{ $uid }}_comm_payer" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Commission payer</label>
                        <select id="{{ $uid }}_comm_payer" class="w-full min-h-[44px] px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="buyer">Buyer</option>
                            <option value="seller">Seller</option>
                        </select>
                    </div>
                    <div class="flex items-end pb-2">
                        <label class="inline-flex items-center gap-2 cursor-pointer font-inter text-xs font-semibold text-[#1C1B1A]">
                            <input type="checkbox" id="{{ $uid }}_comm_vat" class="w-4 h-4 accent-[#BFA16A]">
                            +5% VAT on comm.
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="{{ $uid }}_dld_payer" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">DLD 4% payer</label>
                        <select id="{{ $uid }}_dld_payer" class="w-full min-h-[44px] px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="split" selected>Split 2% + 2%</option>
                            <option value="buyer">Buyer 100%</option>
                            <option value="seller">Seller 100%</option>
                        </select>
                    </div>
                    <div>
                        <label for="{{ $uid }}_trustee_payer" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">Trustee payer</label>
                        <select id="{{ $uid }}_trustee_payer" class="w-full min-h-[44px] px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="buyer" selected>Buyer</option>
                            <option value="seller">Seller</option>
                        </select>
                    </div>
                    <div>
                        <label for="{{ $uid }}_noc_payer" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">NOC payer</label>
                        <select id="{{ $uid }}_noc_payer" class="w-full min-h-[44px] px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="buyer">Buyer</option>
                            <option value="seller" selected>Seller</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <h3 class="font-cinzel text-lg sm:text-xl text-[#1C1B1A] uppercase">Transfer Day Summary</h3>

                <div id="{{ $uid }}_equity_warn" class="hidden rounded-[6px] bg-amber-50 border border-amber-200 p-3 text-xs font-inter text-amber-900">
                    Remaining instalments equal or exceed resale price — buyer equity cheque is floored at AED 0.
                </div>

                <div id="{{ $uid }}_lines" class="space-y-2.5 text-sm font-inter border-t border-b border-[#E8E3DA] py-4"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-4">
                        <span class="block font-inter text-[11px] font-semibold uppercase tracking-wider text-[#9E7B3B]">Buyer cash transfer day</span>
                        <span id="{{ $uid }}_buyer_cash" class="font-cinzel text-xl font-bold text-[#1C1B1A]">AED 0</span>
                    </div>
                    <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-4">
                        <span class="block font-inter text-[11px] font-semibold uppercase tracking-wider text-[#9E7B3B]">Seller net proceeds</span>
                        <span id="{{ $uid }}_seller_net" class="font-cinzel text-xl font-bold text-[#1C1B1A]">AED 0</span>
                    </div>
                </div>

                <div class="rounded-[6px] bg-amber-50 border border-amber-200 p-3.5 text-xs font-inter text-amber-900">
                    FS Advisory is an advisory company, not a DLD registration trustee. Confirm NOC and pre-registration trustee charge in writing.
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
    const fmt = (n) => 'AED ' + Math.round(n).toLocaleString('en-US');

    function calc() {
        const resale = Math.max(0, Number(el('resale').value) || 0);
        const remaining = Math.max(0, Number(el('remaining').value) || 0);
        const noc = Math.max(0, Number(el('noc').value) || 0);
        const trustee = Math.max(0, Number(el('trustee').value) || 0);
        const commPct = Math.max(0, Number(el('comm').value) || 0);
        const commPayer = el('comm_payer').value;
        const commVat = el('comm_vat').checked;
        const dldPayer = el('dld_payer').value;
        const trusteePayer = el('trustee_payer').value;
        const nocPayer = el('noc_payer').value;

        const rawEquity = resale - remaining;
        const equity = Math.max(0, rawEquity);
        const showEqWarn = (resale > 0 || remaining > 0) && rawEquity <= 0;
        el('equity_warn').classList.toggle('hidden', !showEqWarn);

        const dld = resale * 0.04;
        const buyerDld = dldPayer === 'buyer' ? dld : (dldPayer === 'split' ? dld / 2 : 0);
        const sellerDld = dldPayer === 'seller' ? dld : (dldPayer === 'split' ? dld / 2 : 0);

        const comm = resale * (commPct / 100) * (commVat ? 1.05 : 1);
        const buyerComm = commPayer === 'buyer' ? comm : 0;
        const sellerComm = commPayer === 'seller' ? comm : 0;

        const buyerTrustee = trusteePayer === 'buyer' ? trustee : 0;
        const sellerTrustee = trusteePayer === 'seller' ? trustee : 0;
        const buyerNoc = nocPayer === 'buyer' ? noc : 0;
        const sellerNoc = nocPayer === 'seller' ? noc : 0;

        const buyerCash = equity + buyerDld + buyerTrustee + buyerComm + buyerNoc;
        const sellerNet = equity - sellerDld - sellerTrustee - sellerNoc - sellerComm;

        const lines = [
            ['Buyer equity cheque', fmt(equity)],
            ['DLD fee (4%)', fmt(dld)],
            ['Trustee fee entered', fmt(trustee)],
            ['Developer NOC fee', fmt(noc)],
            ['Commission' + (commVat ? ' (incl. 5% VAT)' : ''), fmt(comm)],
            ['Remaining instalments taken over', fmt(remaining)],
        ];

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('buyer_cash').textContent = fmt(buyerCash);
        el('seller_net').textContent = fmt(sellerNet);

        const waMsg = `Hello FS Advisory, I used the Off-Plan Resale Transfer Checker (Resale ${fmt(resale)}, Remaining ${fmt(remaining)}, Buyer Cash ${fmt(buyerCash)}, Seller Net ${fmt(sellerNet)}). Please review my figures.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);
    }

    ['resale', 'remaining', 'noc', 'trustee', 'comm', 'comm_payer', 'comm_vat', 'dld_payer', 'trustee_payer', 'noc_payer'].forEach((k) => {
        el(k).addEventListener('input', calc);
        el(k).addEventListener('change', calc);
    });
    calc();
})();
</script>

