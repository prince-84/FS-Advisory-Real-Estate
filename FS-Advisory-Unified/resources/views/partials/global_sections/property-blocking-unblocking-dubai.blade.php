@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Property Blocking and Unblocking Dubai Checker';
    $subtitle = $secData['subtitle'] ?? 'MORTGAGED SALE BLOCKING, RELEASE & DLD TRANSFER FEES';
    $intro = $secData['body'] ?? 'Estimate DLD sale transfer fees, property blocking and release stages, and registrar charges for mortgaged or unmortgaged Dubai sales.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'pbu_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'property-blocking-unblocking-dubai' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                        <label for="{{ $uid }}_sale_price" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Sale price (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_sale_price" min="1" step="1" placeholder="e.g. 1800000"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="{{ $uid }}_err_sale_price" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_property_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Property type <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_property_type" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select property type</option>
                            <option value="Apartment or villa">Apartment or villa</option>
                            <option value="Land unified map">Land unified map</option>
                            <option value="Land outside Dubai Municipality">Land outside Dubai Municipality</option>
                        </select>
                        <p id="{{ $uid }}_err_property_type" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_seller_mortgage" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Seller mortgage <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_seller_mortgage" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select seller mortgage status</option>
                            <option value="Yes, settled from sale money">Yes, settled from sale money</option>
                            <option value="Yes, buyer bank settles">Yes, buyer bank settles</option>
                            <option value="No mortgage">No mortgage</option>
                        </select>
                        <p id="{{ $uid }}_err_seller_mortgage" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_buyer_new_mortgage" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Buyer new mortgage (AED, 0 if none) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_buyer_new_mortgage" min="0" step="1" value="0"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="{{ $uid }}_err_buyer_new_mortgage" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_blocking_payer" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Who pays blocking fee <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_blocking_payer" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select payer</option>
                            <option value="Buyer">Buyer</option>
                            <option value="Seller">Seller</option>
                            <option value="Split equally">Split equally</option>
                            <option value="Not agreed yet">Not agreed yet</option>
                        </select>
                        <p id="{{ $uid }}_err_blocking_payer" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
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
                        <div>
                            <span class="font-inter text-sm font-bold text-[#1C1B1A] block">Estimated fee total</span>
                            <span class="font-inter text-[11px] text-[#6B6760]">Excludes price, loan payoff, commission, NOC and bank charges</span>
                        </div>
                        <span id="{{ $uid }}_total" class="font-cinzel text-xl font-bold text-[#1C1B1A] text-right whitespace-nowrap"></span>
                    </div>

                    <div id="{{ $uid }}_new_mortgage_box" class="hidden rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-3.5 text-xs font-inter text-[#1C1B1A] space-y-1.5"></div>

                    <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-3.5 text-xs font-inter space-y-1">
                        <p><span class="font-semibold text-[#9E7B3B] uppercase tracking-wider">Status / Route:</span> <span id="{{ $uid }}_route" class="text-[#1C1B1A] font-medium"></span></p>
                        <p><span class="font-semibold text-[#9E7B3B] uppercase tracking-wider">Blocking payer:</span> <span id="{{ $uid }}_payer" class="text-[#1C1B1A] font-medium"></span></p>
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
    const fmt = (n) => {
        const rounded = Math.round(n * 100) / 100;
        return 'AED ' + rounded.toLocaleString('en-US', { minimumFractionDigits: rounded % 1 ? 2 : 0, maximumFractionDigits: 2 });
    };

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
        const priceRaw = el('sale_price').value.trim();
        const propType = el('property_type').value;
        const sellerMort = el('seller_mortgage').value;
        const newMortRaw = el('buyer_new_mortgage').value.trim();
        const payer = el('blocking_payer').value;

        let valid = true;
        const price = Number(priceRaw);
        if (!priceRaw || isNaN(price) || price < 1) { setErr('sale_price', 'Enter a sale price of at least AED 1.'); valid = false; } else setErr('sale_price', '');
        if (!propType) { setErr('property_type', 'Please select a property type.'); valid = false; } else setErr('property_type', '');
        if (!sellerMort) { setErr('seller_mortgage', 'Please select seller mortgage status.'); valid = false; } else setErr('seller_mortgage', '');
        const newMort = Number(newMortRaw);
        if (newMortRaw === '' || isNaN(newMort) || newMort < 0) { setErr('buyer_new_mortgage', 'Enter 0 or a valid mortgage amount.'); valid = false; } else setErr('buyer_new_mortgage', '');
        if (!payer) { setErr('blocking_payer', 'Please select who pays the blocking fee.'); valid = false; } else setErr('blocking_payer', '');
        if (!valid) return;

        const dldSale = price * 0.04;
        const registrar = price < 500000 ? 2100 : 4200;
        const titleDeed = 250;
        const mapFee = propType === 'Apartment or villa' ? 250 : (propType === 'Land unified map' ? 225 : 100);
        const kiFee = 20;

        const isNoMortgage = sellerMort === 'No mortgage';
        const blockingFee = isNoMortgage ? 0 : 1545;
        const releaseFee = isNoMortgage ? 0 : 1605;
        const feeTotal = dldSale + blockingFee + releaseFee + registrar + titleDeed + mapFee + kiFee;

        const lines = [
            ['DLD sale fee (4%)', fmt(dldSale)],
        ];
        if (!isNoMortgage) {
            const blockingNote = payer === 'Split equally' ? ' (AED 772.50 each)' : '';
            lines.push(['Blocking stage (DLD 1,020 + trustee 525)' + blockingNote, fmt(blockingFee)]);
            lines.push(['Release stage (DLD 1,290 + trustee 315)', fmt(releaseFee)]);
        }
        lines.push(['Sale registrar fee', fmt(registrar)]);
        lines.push(['Title deed fee', fmt(titleDeed)]);
        lines.push(['Map fee (' + propType + ')', fmt(mapFee)]);
        lines.push(['Knowledge + innovation fees', fmt(kiFee)]);

        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('total').textContent = fmt(feeTotal);

        const nmBox = el('new_mortgage_box');
        if (newMort > 0) {
            const newMortReg = newMort * 0.0025;
            const secondTotal = feeTotal + newMortReg;
            nmBox.innerHTML = `
                <div class="flex justify-between gap-4"><span>New mortgage registration (0.25% of ${fmt(newMort)}) + deed/map lines to confirm</span><span class="font-semibold">${fmt(newMortReg)}</span></div>
                <div class="flex justify-between gap-4 pt-1 border-t border-[#E8E3DA] font-bold"><span>Second total including new mortgage registration</span><span>${fmt(secondTotal)}</span></div>
            `;
            nmBox.classList.remove('hidden');
        } else {
            nmBox.classList.add('hidden');
        }

        el('route').textContent = isNoMortgage
            ? 'Blocking is for mortgaged sales. Sale fees only: 4% DLD, registrar, title deed, map, knowledge and innovation.'
            : 'Blocking and transfer at a DLD-approved trustee office.';

        el('payer').textContent = payer + (!isNoMortgage && payer === 'Split equally' ? ' (AED 772.50 each for blocking stage)' : '');

        const warnings = [];
        if (sellerMort === 'Yes, buyer bank settles') {
            warnings.push('Confirm with the trustee office whether blocking is required when settlement is bank to bank.');
        }
        if (payer === 'Not agreed yet' && !isNoMortgage) {
            warnings.push('DLD does not assign this fee. Agree the split in Form F.');
        }
        warnings.push('FS Advisory is not a DLD trustee; blocking and transfer at a DLD-approved trustee office; confirm cheques and liability letter with the trustee office and bank.');
        el('warnings').innerHTML = warnings.map(w => `<p>${w}</p>`).join('');

        const waMsg = `Hello FS Advisory, I checked Property Blocking & Unblocking fees (Price ${fmt(price)}, ${propType}, ${sellerMort}, Payer: ${payer}). Estimated fee total: ${fmt(feeTotal)}. Please advise.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        el('empty').classList.add('hidden');
        el('result').classList.remove('hidden');
    });
})();
</script>

