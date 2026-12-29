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
        style="background-color: #25D366; color: #FFFFFF;"
        class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-[6px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-sm transition">
        <svg class="w-4 h-4 shrink-0 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.008.578.016.188.008.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.359 2.438 1.516.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
        <span>{{ $waText }}</span>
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

