@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Gift Transfer Family Checker';
    $subtitle = $secData['subtitle'] ?? 'DLD 0.125% FAMILY GIFT TRANSFER & TRUSTEE FEE CHECKER';
    $intro = $secData['body'] ?? 'Check eligibility and estimated DLD gift transfer fees (0.125%, minimum AED 2,000) versus a standard 4% sale transfer.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'dgtf_' . ($secModel->id ?? uniqid());
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-gift-transfer-family-checker' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA]">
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
                        <label for="{{ $uid }}_recipient" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Recipient <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_recipient" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select recipient</option>
                            <option value="Mother">Mother</option>
                            <option value="Father">Father</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Son or daughter">Son or daughter</option>
                            <option value="Company">Company</option>
                            <option value="Brother or sister">Brother or sister</option>
                            <option value="Other relative or friend">Other relative or friend</option>
                        </select>
                        <p id="{{ $uid }}_err_recipient" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_valuation" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Property valuation (AED) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_valuation" min="1" step="1" placeholder="e.g. 2400000"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="{{ $uid }}_err_valuation" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_property_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Property type <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_property_type" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select property type</option>
                            <option value="Apartment or villa">Apartment or villa</option>
                            <option value="Land under Dubai Municipality unified map">Land under Dubai Municipality unified map</option>
                            <option value="Land not under Dubai Municipality">Land not under Dubai Municipality</option>
                        </select>
                        <p id="{{ $uid }}_err_property_type" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_restricted" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Restricted or granted land? <span class="text-red-500">*</span>
                        </label>
                        <select id="{{ $uid }}_restricted" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            <option value="">Select option</option>
                            <option value="No">No</option>
                            <option value="Yes">Yes</option>
                            <option value="Not sure">Not sure</option>
                        </select>
                        <p id="{{ $uid }}_err_restricted" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                    </div>

                    <div>
                        <label for="{{ $uid }}_share_percent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                            Share percent (1 to 100) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="{{ $uid }}_share_percent" min="1" max="100" step="1" value="100"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                        <p id="{{ $uid }}_err_share_percent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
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

                    <div id="{{ $uid }}_total_row" class="flex items-center justify-between gap-4 pt-1">
                        <span class="font-inter text-sm font-bold text-[#1C1B1A]">Estimated total</span>
                        <span id="{{ $uid }}_total" class="font-cinzel text-xl font-bold text-[#1C1B1A] text-right"></span>
                    </div>

                    <div id="{{ $uid }}_comparison_box" class="hidden rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-3 text-xs font-inter text-[#1C1B1A]"></div>

                    <div class="rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] p-3.5 text-xs font-inter">
                        <span class="font-semibold text-[#9E7B3B] uppercase tracking-wider block mb-1">Eligibility / Route</span>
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
        const recipient = el('recipient').value;
        const valRaw = el('valuation').value.trim();
        const propType = el('property_type').value;
        const restricted = el('restricted').value;
        const shareRaw = el('share_percent').value.trim();

        let valid = true;
        if (!recipient) { setErr('recipient', 'Please select a recipient.'); valid = false; } else setErr('recipient', '');
        const valuation = Number(valRaw);
        if (!valRaw || isNaN(valuation) || valuation < 1) { setErr('valuation', 'Enter a valuation of at least AED 1.'); valid = false; } else setErr('valuation', '');
        if (!propType) { setErr('property_type', 'Please select a property type.'); valid = false; } else setErr('property_type', '');
        if (!restricted) { setErr('restricted', 'Please select restricted/granted status.'); valid = false; } else setErr('restricted', '');
        const share = Number(shareRaw);
        if (!shareRaw || isNaN(share) || share < 1 || share > 100) { setErr('share_percent', 'Enter a share between 1 and 100.'); valid = false; } else setErr('share_percent', '');
        if (!valid) return;

        const eligible = ['Mother', 'Father', 'Spouse', 'Son or daughter', 'Company'];
        const warnings = [];

        if (!eligible.includes(recipient)) {
            el('lines').classList.add('hidden');
            el('total_row').classList.add('hidden');
            el('comparison_box').classList.add('hidden');
            el('route').textContent = 'Not on the DLD gift list - confirm route and fee with DLD or the trustee office.';
            warnings.push('FS Advisory is not a DLD trustee; registration at a DLD-approved trustee centre; confirm valuation and documents before paying.');
            el('warnings').innerHTML = warnings.map(w => `<p>${w}</p>`).join('');
            el('empty').classList.add('hidden');
            el('result').classList.remove('hidden');
            return;
        }

        if (restricted === 'Yes') {
            el('lines').classList.add('hidden');
            el('total_row').classList.add('hidden');
            el('comparison_box').classList.add('hidden');
            el('route').textContent = 'DLD gift service excludes restricted or granted land - confirm with DLD.';
            warnings.push('FS Advisory is not a DLD trustee; registration at a DLD-approved trustee centre; confirm valuation and documents before paying.');
            el('warnings').innerHTML = warnings.map(w => `<p>${w}</p>`).join('');
            el('empty').classList.add('hidden');
            el('result').classList.remove('hidden');
            return;
        }

        const giftFee = Math.max(0.00125 * valuation * (share / 100), 2000);
        const mapFee = propType === 'Apartment or villa' ? 250 : (propType === 'Land under Dubai Municipality unified map' ? 225 : 100);
        const titleDeed = 250;
        const kiFee = 20;
        const trusteeFee = valuation < 2000000 ? 2100 : 4200;
        const total = giftFee + titleDeed + mapFee + kiFee + trusteeFee;
        const saleComparison = valuation * 0.04;

        el('lines').classList.remove('hidden');
        el('total_row').classList.remove('hidden');

        const lines = [
            ['DLD gift fee (0.125%, min AED 2,000)', fmt(giftFee)],
            ['Title deed fee', fmt(titleDeed)],
            ['Map fee (' + propType + ')', fmt(mapFee)],
            ['Knowledge (AED 10) + Innovation (AED 10)', fmt(kiFee)],
            ['Trustee fee incl. VAT', fmt(trusteeFee)],
        ];
        el('lines').innerHTML = lines.map(([l, v]) =>
            `<div class="flex items-start justify-between gap-4"><span class="text-[#4A4843]">${l}</span><span class="font-semibold text-[#1C1B1A] text-right whitespace-nowrap">${v}</span></div>`
        ).join('');

        el('total').textContent = fmt(total);
        el('comparison_box').innerHTML = `<strong>Standard 4% sale comparison DLD fee (comparison only):</strong> ${fmt(saleComparison)}`;
        el('comparison_box').classList.remove('hidden');
        el('route').textContent = 'Eligible DLD family/company gift transfer at a DLD-approved trustee centre.';

        if (restricted === 'Not sure') {
            warnings.push('Confirm with DLD whether the land is restricted or granted before applying.');
        }
        if (share < 100) {
            warnings.push('Partial share fee basis must be confirmed with the trustee office.');
        }
        warnings.push('FS Advisory is not a DLD trustee; registration at a DLD-approved trustee centre; confirm valuation and documents before paying.');
        el('warnings').innerHTML = warnings.map(w => `<p>${w}</p>`).join('');

        const waMsg = `Hello FS Advisory, I checked Dubai Gift Transfer fees (${recipient}, valuation ${fmt(valuation)}, ${propType}, ${share}% share). Estimated total: ${fmt(total)}. Please advise.`;
        el('wa').href = 'https://wa.me/971524474422?text=' + encodeURIComponent(waMsg);

        el('empty').classList.add('hidden');
        el('result').classList.remove('hidden');
    });
})();
</script>

