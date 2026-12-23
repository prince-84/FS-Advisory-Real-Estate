@once
<style>
    .fs-hero-split {
        display: flex;
        flex-direction: column;
        gap: 2.25rem;
        width: 100%;
    }
    .fs-hero-split-left {
        width: 100%;
        min-width: 0;
    }
    .fs-hero-split-right {
        width: 100%;
        max-width: 430px;
    }
    @media (min-width: 1024px) {
        .fs-hero-split {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 3rem;
        }
        .fs-hero-split-left {
            flex: 1 1 0%;
            max-width: 650px;
        }
        .fs-hero-split-right {
            flex: 0 0 410px;
            width: 410px;
            max-width: 410px;
            margin-left: auto;
        }
    }
    .fs-hero-glass-card {
        width: 100%;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.32);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.55);
        padding: 1.5rem;
        box-shadow: 0 12px 36px rgba(28, 27, 26, 0.14);
    }
    .fs-hero-glass-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(216, 206, 190, 0.9);
        border-radius: 6px;
        padding-top: 0.625rem;
        padding-bottom: 0.625rem;
        padding-right: 0.875rem;
        font-size: 13px;
        color: #1C1B1A;
        outline: none;
        transition: all 0.2s ease;
    }
    .fs-hero-glass-input:not(.iti__tel-input) {
        padding-left: 0.875rem;
    }
    .fs-hero-glass-input:focus {
        background: #FFFFFF;
        border-color: #BFA16A;
    }
</style>
@endonce

@php
    $heroFormUid = $formId ?? ('heroLeadForm_' . substr(md5($interestLabel ?? 'page'), 0, 6));
    $heroPhoneId = $heroFormUid . '_phone';
    $heroErrorId = $heroFormUid . '_error';
    $heroBtnId = $heroFormUid . '_btn';
    $heroInterest = $interestLabel ?? 'Property Advisory';
@endphp

<div class="fs-hero-glass-card">
    <div class="space-y-1.5 mb-4">
        <span class="inline-block font-inter text-[10px] font-semibold tracking-[0.2em] uppercase text-[#9E7B3B] bg-white/80 px-2.5 py-0.5 rounded border border-[#E8E3DA]">
            Private Advisory
        </span>
        <h2 class="font-playfair text-xl sm:text-2xl font-medium text-[#1C1B1A] leading-snug">
            Speak With An Advisor
        </h2>
        <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
            Share your details for a confidential consultation.
        </p>
    </div>

    <form id="{{ $heroFormUid }}" class="space-y-3.5">
        <input type="hidden" name="interest" value="{{ $heroInterest }}">

        <div id="{{ $heroErrorId }}" class="hidden p-2.5 rounded-[6px] bg-red-50/95 border border-red-200 text-red-700 text-xs font-inter"></div>

        <div class="space-y-3.5">
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#1C1B1A] mb-1">
                    Full Name <span class="text-[#9E7B3B]">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    required
                    placeholder="Your full name"
                    class="fs-hero-glass-input"
                >
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#1C1B1A] mb-1">
                    Email Address <span class="text-[#9E7B3B]">*</span>
                </label>
                <input
                    type="email"
                    name="email"
                    required
                    placeholder="you@example.com"
                    class="fs-hero-glass-input"
                >
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#1C1B1A] mb-1">
                    Phone Number <span class="text-[#9E7B3B]">*</span>
                </label>
                <input
                    type="tel"
                    id="{{ $heroPhoneId }}"
                    name="phone"
                    required
                    placeholder="52 447 4422"
                    class="fs-hero-glass-input"
                >
            </div>

            <button
                type="submit"
                id="{{ $heroBtnId }}"
                class="w-full mt-1 py-3 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 cursor-pointer"
            >
                Request Callback
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('{{ $heroFormUid }}');
    const phoneInput = document.getElementById('{{ $heroPhoneId }}');
    if (!form || !phoneInput) return;

    if (typeof window.initFSPhoneInput === 'function' && !phoneInput._iti) {
        window.initFSPhoneInput(phoneInput);
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const errBox = document.getElementById('{{ $heroErrorId }}');
        const btn = document.getElementById('{{ $heroBtnId }}');

        errBox.classList.add('hidden');
        errBox.textContent = '';

        if (phoneInput._itiValidate && phoneInput.value.trim() !== '' && !phoneInput._itiValidate()) {
            phoneInput.focus();
            return;
        }

        const nameVal = (form.querySelector('[name="name"]')?.value || '').trim();
        const emailVal = (form.querySelector('[name="email"]')?.value || '').trim();
        let phoneVal = (phoneInput.value || '').trim();
        const activeIti = phoneInput._iti;
        if (activeIti) {
            const fullNum = activeIti.getNumber();
            if (fullNum) {
                phoneVal = fullNum;
            } else {
                const dial = activeIti.getSelectedCountryData()?.dialCode;
                if (dial && phoneVal && !phoneVal.startsWith('+')) {
                    phoneVal = '+' + dial + ' ' + phoneVal;
                }
            }
        }

        if (!nameVal || !emailVal || !phoneVal) {
            errBox.textContent = 'Please complete Name, Email, and Phone Number.';
            errBox.classList.remove('hidden');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Sending...';

        try {
            await fetch('/api/v1/public/consultations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    name: nameVal,
                    email: emailVal,
                    phone: phoneVal,
                    interest: form.querySelector('[name="interest"]')?.value || 'Property Advisory',
                    source: 'Website',
                    sub_source: 'FS Real Estate Advisory AE',
                    campaign_url: window.location.href,
                    utm_campaign: new URLSearchParams(window.location.search).get('utm_campaign') || '',
                    message: 'Submitted via Hero Consultation Form'
                })
            });

            window.location.href = "{{ route('thank-you') }}";
        } catch (err) {
            console.error(err);
            window.location.href = "{{ route('thank-you') }}";
        }
    });
});
</script>
