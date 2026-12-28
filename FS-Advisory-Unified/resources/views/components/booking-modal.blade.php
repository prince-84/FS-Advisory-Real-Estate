<div
    id="bookingModal"
    class="fixed inset-0 z-[100] hidden items-start sm:items-center justify-center bg-black/70 backdrop-blur-md p-3 sm:p-4 transition-all duration-300 overflow-y-auto"
    aria-hidden="true"
>
    <div class="relative bg-[#F9F7F2] rounded-2xl max-w-xl w-full p-5 sm:p-8 shadow-2xl border border-[#E8E3DA] my-2 sm:my-8 max-h-[94vh] overflow-y-auto animate-fade-in">
        
        <!-- Close Button -->
        <button
            type="button"
            onclick="window.closeBookingModal()"
            class="absolute top-5 right-5 text-[#6E6C68] hover:text-[#1C1B1A] transition-colors p-2 rounded-full hover:bg-[#E8E3DA]/60"
            aria-label="Close modal"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div id="bookingModalContent" class="space-y-6">
            <div class="space-y-2">
                <span class="text-[10px] font-bold tracking-[0.25em] text-[#B89562] uppercase block">
                    CONFIDENTIAL &amp; INDEPENDENT
                </span>
                <h2 class="font-serif-luxury text-2xl sm:text-3xl text-[#1C1B1A] font-medium leading-tight">
                    Book a Strategy Session
                </h2>
                <p class="text-xs text-[#666461] leading-relaxed">
                    Speak directly with senior UAE real estate advisors. Tailored guidance for high-net-worth acquisitions and portfolio strategy.
                </p>
            </div>

            <form id="bookingModalForm" class="space-y-3 sm:space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="hidden sm:block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                            Full Name *
                        </label>
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="Full Name *"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                        >
                    </div>

                    <div>
                        <label class="hidden sm:block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                            Email Address *
                        </label>
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="Email Address *"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="hidden sm:block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                            Phone Number *
                        </label>
                        <input
                            type="tel"
                            id="bookingPhoneInput"
                            name="phone"
                            required
                            placeholder="52 447 4422"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                        >
                    </div>

                    <div>
                        <label class="hidden sm:block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                            Primary Interest
                        </label>
                        <select
                            name="interest"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                        >
                            <option value="Acquisition Advisory">Luxury Villa Acquisition</option>
                            <option value="Off-Plan Investment">Off-Plan Portfolio Investment</option>
                            <option value="Private Office Advisory">Family Office Advisory</option>
                            <option value="Asset Management">Asset Management &amp; Sales</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="hidden sm:block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                        Message / Requirements (Optional)
                    </label>
                    <textarea
                        name="message"
                        rows="2"
                        placeholder="Message / Requirements (Optional) — specific areas or timeline..."
                        class="w-full px-4 py-2.5 sm:py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                    ></textarea>
                </div>

                <!-- Marketing Consent Checkbox -->
                <label class="flex items-start gap-3 cursor-pointer group select-none text-left pt-1">
                    <input
                        type="checkbox"
                        name="marketing_consent"
                        value="1"
                        class="mt-0.5 w-4 h-4 rounded border-[#D8CEBE] text-[#B89562] focus:ring-[#B89562] focus:ring-offset-0 cursor-pointer accent-[#B89562] shrink-0"
                    >
                    <span class="font-inter text-xs text-[#555] group-hover:text-[#222] transition-colors leading-relaxed">
                        Yes, send me Dubai property market updates and new launch alerts by email. I can unsubscribe at any time. (Optional &mdash; you'll still get a reply without this.)
                    </span>
                </label>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <div class="flex items-center justify-center sm:justify-start gap-2 text-[#6E6C68] text-xs">
                        <svg class="w-4 h-4 text-[#B89562]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>100% Strict Confidentiality</span>
                    </div>

                    <button
                        type="submit"
                        id="bookingSubmitBtn"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md transition-all duration-300 transform hover:-translate-y-0.5"
                    >
                        Confirm Request
                    </button>
                </div>
            </form>
        </div>

        <!-- Success Message Screen -->
        <div id="bookingModalSuccess" class="hidden text-center py-8 space-y-6">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#B89562]/15 text-[#B89562] flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            
            <div class="space-y-2">
                <h3 class="font-serif-luxury text-3xl font-medium text-[#1C1B1A]">
                    Strategy Session Requested
                </h3>
                <p class="text-sm text-[#666461] max-w-md mx-auto leading-relaxed">
                    Thank you. Our Senior Real Estate Executive will reach out to you directly within 24 business hours.
                </p>
            </div>

            <div class="pt-4">
                <button
                    type="button"
                    onclick="window.closeBookingModal()"
                    class="px-8 py-3 rounded-full bg-[#B89562] text-white text-xs font-bold tracking-widest uppercase hover:bg-[#A58352] transition-colors"
                >
                    Close Window
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    window.openBookingModal = function() {
        const modal = document.getElementById('bookingModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';

            const phoneInput = document.getElementById('bookingPhoneInput');
            if (phoneInput && window.initFSPhoneInput) {
                window.initFSPhoneInput(phoneInput);
            }
        }
    };

    window.closeBookingModal = function() {
        const modal = document.getElementById('bookingModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('bookingModalForm');
        if (!form) return;

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const phoneInput = document.getElementById('bookingPhoneInput');
            if (phoneInput && phoneInput._itiValidate && !phoneInput._itiValidate()) {
                phoneInput.focus();
                return;
            }

            const btn = document.getElementById('bookingSubmitBtn');
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Submitting...';

            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());
            if (phoneInput && phoneInput._iti) {
                payload.phone = phoneInput._iti.getNumber();
            }
            payload.source = 'Website';
            payload.sub_source = 'FS Real Estate Advisory AE';
            payload.campaign_url = window.location.href;
            payload.utm_campaign = new URLSearchParams(window.location.search).get('utm_campaign') || '';

            try {
                const response = await fetch('/api/v1/public/consultations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(payload)
                });

                window.location.href = "{{ route('thank-you') }}";
            } catch (err) {
                console.error(err);
                window.location.href = "{{ route('thank-you') }}";
            } finally {
                btn.disabled = false;
                btn.innerText = originalText;
            }
        });
    });
</script>
