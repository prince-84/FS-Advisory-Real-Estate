@php
    $waBtnId = $waId ?? 'calc_wa_btn';
    $waUrl = $waHref ?? 'https://wa.me/971524474422';
    $waText = $waLabel ?? 'Send my result on WhatsApp';
    $copyBtnId = $waBtnId . '_copy';
    $copyMsgId = $waBtnId . '_copied';
@endphp

<div class="space-y-2.5 pt-2">
    <button type="button" onclick="if(typeof window.openBookingModal === 'function'){ window.openBookingModal(); } else { window.location.href='/contact'; }"
        class="w-full py-3 px-5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-sm transition cursor-pointer">
        Book a Strategy Session
    </button>

    <a id="{{ $waBtnId }}"
        href="{{ $waUrl }}"
        target="_blank" rel="noopener noreferrer"
        class="w-full inline-flex items-center justify-center py-3 px-5 rounded-[6px] bg-white border border-[#DCD6CC] hover:border-[#BFA16A] hover:bg-[#FAF8F5] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase transition">
        {{ $waText }}
    </a>

    <button type="button" id="{{ $copyBtnId }}"
        onclick="window.copyCalcResultMsg('{{ $waBtnId }}', '{{ $copyMsgId }}')"
        class="w-full inline-flex items-center justify-center py-3 px-5 rounded-[6px] bg-white border border-[#DCD6CC] hover:border-[#BFA16A] hover:bg-[#FAF8F5] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase transition cursor-pointer">
        Copy result message
    </button>

    <p id="{{ $copyMsgId }}" class="hidden text-[11px] font-inter text-emerald-700 text-center">
        Copied. Review and fill in any missing details before you send it.
    </p>
</div>

@once
<script>
window.copyCalcResultMsg = function(waId, statusId) {
    const waEl = document.getElementById(waId);
    const statusEl = document.getElementById(statusId);
    if (!waEl) return;
    let textToCopy = '';
    try {
        const url = new URL(waEl.href);
        textToCopy = url.searchParams.get('text') || waEl.href;
    } catch (e) {
        textToCopy = waEl.href;
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(textToCopy).then(function() {
            if (statusEl) {
                statusEl.classList.remove('hidden');
                setTimeout(() => statusEl.classList.add('hidden'), 4000);
            }
        });
    } else {
        const ta = document.createElement('textarea');
        ta.value = textToCopy;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        if (statusEl) {
            statusEl.classList.remove('hidden');
            setTimeout(() => statusEl.classList.add('hidden'), 4000);
        }
    }
};
</script>
@endonce

