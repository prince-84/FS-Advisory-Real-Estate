@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Ejarah Lease-to-Own DLD Registration Checker';
    $subtitle = $secData['subtitle'] ?? 'OFFICIAL DLD LEASE-TO-OWN REGISTRATION FEE CHECKER';
    $intro = $secData['body'] ?? 'Enter your sale value and bank rental value to see DLD-listed Lease-to-Own registration fee lines.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'elto_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'ejarah-lease-to-own-dld-registration-checker' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                        <label for="{{ $uid }}_sale" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Sale value (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_sale" min="1" step="1" placeholder="e.g. 1200000"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="{{ $uid }}_err_sale" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_rental" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Rental value from bank lease letter (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_rental" min="1" step="1" placeholder="e.g. 900000"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p class="text-[11px] text-[#6B6760] mt-1 font-inter">Use rental value in the bank letter, not market rent.</p>
                        <p id="{{ $uid }}_err_rental" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_split" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Who pays seller 2%
                        </label>
                        <select id="{{ $uid }}_split" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="separate" selected>Show separately (2% seller + 2% purchaser)</option>
                            <option value="seller">Seller pays seller 2%</option>
                            <option value="purchaser">Purchaser pays both (4%)</option>
                        </select>
                    </div>

                    <div>
                        <label for="{{ $uid }}_map" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Land plot map fee (confirm with trustee office)
                        </label>
                        <select id="{{ $uid }}_map" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="0" selected>None (AED 0)</option>
                            <option value="225">Unified Dubai Municipality map (AED 225)</option>
                            <option value="100">Outside Dubai Municipality (AED 100)</option>
                        </select>
                    </div>

                    <button type="button" id="{{ $uid }}_submit" style="min-height: 48px;"
                        class="w-full py-3.5 px-5 bg-[#1C1B1A] hover:bg-[#BFA16A] text-white font-inter text-xs font-semibold tracking-[0.18em] uppercase rounded-[6px] transition cursor-pointer">
                        Calculate DLD Fees
                    </button>
                </form>
            </div>

            <div class="lg:col-span-6 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-4">
                <h3 class="font-cinzel text-lg sm:text-xl text-[#1C1B1A] uppercase">Your estimated total</h3>

                <p id="{{ $uid }}_empty" class="font-inter text-sm text-[#6B6760]">
                    Enter sale value and bank lease rental value to see DLD registration fees.
                </p>

                <div id="{{ $uid }}_result" class="hidden space-y-4">
                    <div id="{{ $uid }}_lines" class="space-y-2.5 text-sm font-inter border-t border-b border-[#E8E3DA] py-4"></div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <span class="font-inter text-sm font-bold text-[#1C1B1A]">Total estimated fees</span>
                        <span id="{{ $uid }}_total" class="font-cinzel text-xl font-bold text-[#1C1B1A] text-right"></span>
                    </div>

                    <div class="rounded-[6px] bg-amber-50 border border-amber-200 p-3.5 text-xs font-inter text-amber-900">
                        Estimate from official DLD percentages checked 30 December 2026, not bank approval, not Islamic finance advice. Bank terms must be confirmed with your bank. FS Advisory is not a finance provider or DLD trustee.
                    </div>

                    <a id="{{ $uid }}_wa" href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer" style="min-height: 46px;"
                        class="w-full py-3 px-5 inline-flex items-center justify-center gap-2 rounded-[6px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-inter text-xs font-semibold tracking-[0.15em] uppercase transition">
                        WhatsApp FS Advisory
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
        const saleRaw = el('sale').value.trim();
        const rentalRaw = el('rental').value.trim();
        const sale = Number(saleRaw);
        const rental = Number(rentalRaw);

        let valid = true;
        if (!saleRaw || isNaN(sale) || sale <= 0) { setErr('sale', 'Enter a sale value greater than AED 0.'); valid = false; } else setErr('sale', '');
        if (!rentalRaw || isNaN(rental) || rental <= 0) { setErr('rental', 'Enter a rental value greater than AED 0.'); valid = false; } else setErr('rental', '');
        if (!valid) {
            el('result').classList.add('hidden');
            el('empty').classList.remove('hidden');
            return;
        }

        const split = el('split').value;
        const mapFee = Number(el('map').value) || 0;
        const sellerShare = sale * 0.02;
        const purchaserShare = sale * 0.02;
        const leaseReg = rental * 0.0025;
        const titleDeed = 250;
        const kiFee = 20;
        const trustee = sale >= 500000 ? 4200 : 2100;
        const total = sellerShare + purchaserShare + leaseReg + titleDeed + kiFee + trustee + mapFee;

        const lines = [];
        if (split === 'purchaser') {
            lines.push(['Sale transfer fee (4% paid by purchaser)', fmt(sellerShare + purchaserShare)]);
        } else {
            lines.push(['Seller share (2% of sale value)', fmt(sellerShare)]);
            lines.push(['Purchaser share (2% of sale value)', fmt(purchaserShare)]);
        }
        lines.push(['Lease registration (0.25% of bank rental value)', fmt(leaseReg)]);
        lines.push(['Title deed fee', fmt(titleDeed)]);
        lines.push(['Knowledge (AED 10) + Innovation (AED 10)', fmt(kiFee)]);
        lines.push(['Trustee office fee incl. VAT (separate from DLD)', fmt(trustee)]);
        if (mapFee > 0) {
            lines.push(['Land plot map fee (confirm with trustee)', fmt(mapFee)]);
        }

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('total').textContent = fmt(total);
        const waMsg = `Hello FS Advisory, I checked Ejarah Lease-to-Own DLD fees (Sale ${fmt(sale)}, Bank rental ${fmt(rental)}, Map ${fmt(mapFee)}). Estimated total: ${fmt(total)}.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        el('empty').classList.add('hidden');
        el('result').classList.remove('hidden');
    });
})();
</script>

