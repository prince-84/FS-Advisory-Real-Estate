@extends('layouts.app')

@section('content')

    @php
        $hero = $blocks['ContactHeroSection'] ?? $blocks['cnt-hero'] ?? [];
        $info = $blocks['ContactDetailsSection'] ?? $blocks['cnt-info'] ?? [];
        $formBlock = $blocks['BookingFormSection'] ?? $blocks['cnt-form'] ?? [];

        $subtitle = $hero['subtitle'] ?? 'CONFIDENT STEP TOWARD SMARTER PROPERTY DECISIONS IN DUBAI.';
        $title = $hero['heading'] ?? $hero['title'] ?? "LET'S BUILD YOUR PROPERTY STRATEGY";
        $body = $hero['body'] ?? 'This isn\'t a form that locks you into anything. It\'s simply how we make sure the right property consultant is prepared for your specific situation before you even walk in the door.';
        $phone = $info['phone'] ?? '+971 52 447 4422';
        $email = $info['email'] ?? 'faraz@fsadvisory.ae';
        $office = $info['address'] ?? $info['office'] ?? '3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates';
        $hours = $info['hours'] ?? 'Mon - Fri, 9:00 AM - 6:00 PM';

        $formTitle = $formBlock['title'] ?? 'Book your strategy session';
        $formSubtitle = $formBlock['subtitle'] ?? "Tell us a little about your goals — we'll take it from there.";
        $formBtnText = $formBlock['buttonText'] ?? 'Book my session';
        $whatsappUrl = $formBlock['buttonUrl'] ?? 'https://wa.me/971524474422';
        $whatsappTitle = $formBlock['whatsappTitle'] ?? 'Prefer to message us?';
        $whatsappSubtitle = $formBlock['whatsappSubtitle'] ?? 'Chat on WhatsApp — we typically reply within a few minutes.';
    @endphp

    <!-- MAIN CONTACT SECTION (MATCHING DESIGN REFERENCE) -->
    <section class="w-full bg-white py-14 sm:py-20 lg:py-24 text-[#1C1B1A]">
        <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">

                <!-- Left Column: Heading & Contact Info -->
                <div class="space-y-8">
                    <div>
                        <!-- Tagline -->
                        <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#858585] uppercase mb-4">
                            {{ $subtitle }}
                        </p>

                        <!-- Main Heading: Cinzel, 42px standard -->
                        <h1
                            class="font-cinzel font-normal text-3xl sm:text-4xl lg:text-[42px] leading-[1.15] mb-6 uppercase text-[#1C1B1A]">
                            @if(stripos($title, 'STRATEGY') !== false)
                                LET'S BUILD YOUR<br>PROPERTY STRATEGY
                            @else
                                {!! nl2br(e($title)) !!}
                            @endif
                        </h1>

                        <!-- Description -->
                        @if(!empty(trim(strip_tags($body))))
                            <div class="font-inter font-light text-sm sm:text-base text-[#858585] leading-relaxed max-w-lg mb-8 [&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0">
                                {!! str_contains($body, '<') ? $body : '<p>' . e($body) . '</p>' !!}
                            </div>
                        @endif
                    </div>

                    <!-- Contact List -->
                    <div class="space-y-6 pt-2">
                        <!-- Call Us -->
                        <div class="flex items-start gap-4">
                            <div
                                class="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-inter font-semibold text-sm text-[#1C1B1A]">Call us</h4>
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}"
                                    class="font-inter text-sm text-[#858585] hover:text-[#BFA16A] transition-colors">
                                    {{ $phone }}
                                </a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-4">
                            <div
                                class="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-inter font-semibold text-sm text-[#1C1B1A]">Email</h4>
                                <a href="mailto:{{ $email }}"
                                    class="font-inter text-sm text-[#858585] hover:text-[#BFA16A] transition-colors">
                                    {{ $email }}
                                </a>
                            </div>
                        </div>

                        <!-- Office -->
                        <div class="flex items-start gap-4">
                            <div
                                class="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-inter font-semibold text-sm text-[#1C1B1A]">Office</h4>
                                <p class="font-inter text-sm text-[#858585] leading-relaxed max-w-xs">
                                    {{ $office }}
                                </p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start gap-4">
                            <div
                                class="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-[#BFA16A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-inter font-semibold text-sm text-[#1C1B1A]">Hours</h4>
                                <p class="font-inter text-sm text-[#858585]">
                                    {{ $hours }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Form Card -->
                <div class="w-full">
                    <div class="bg-[#FAF8F5] border border-gray-300 rounded-[16px] p-8 sm:p-10 lg:p-12 shadow-sm">
                        <h2 class="font-playfair font-medium text-2xl sm:text-3xl text-[#1C1B1A] mb-2">
                            {{ $formTitle }}
                        </h2>
                        <p class="font-inter font-light text-xs sm:text-sm text-[#858585] mb-8">
                            {{ $formSubtitle }}
                        </p>

                        <form id="contactPageForm" class="space-y-5">
                            @csrf

                            <!-- Full Name -->
                            <div>
                                <label class="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                                    Full Name *
                                </label>
                                <input type="text" name="name" required placeholder="Your full name"
                                    class="w-full bg-white border border-gray-300 rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors">
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label class="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                                    Email Address *
                                </label>
                                <input type="email" name="email" required placeholder="Your Email Address"
                                    class="w-full bg-white border border-gray-300 rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors">
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label class="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                                    Phone Number *
                                </label>
                                <input type="tel" name="phone" required placeholder="52 447 4422"
                                    class="w-full bg-white border border-gray-300 rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors">
                            </div>

                            <!-- What best describes you? -->
                            <div>
                                <label class="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                                    What best describes you?
                                </label>
                                <select name="role"
                                    class="w-full bg-white border border-gray-300 rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] transition-colors cursor-pointer">
                                    <option value="" disabled selected>Select an option</option>
                                    <option value="First-time Buyer">First-time Buyer</option>
                                    <option value="Property Investor">Property Investor</option>
                                    <option value="HNW / Family Office">HNW / Family Office</option>
                                    <option value="Seller / Landlord">Seller / Landlord</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <!-- How can we help? -->
                            <div>
                                <label class="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                                    How can we help?
                                </label>
                                <textarea name="message" rows="3" placeholder="Tell us about your goals"
                                    class="w-full bg-white border border-gray-300 rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors resize-none"></textarea>
                            </div>

                            <!-- Marketing Consent Checkbox -->
                            <label class="flex items-start gap-3 cursor-pointer group select-none text-left pt-1">
                                <input type="checkbox" name="marketing_consent" value="1"
                                    class="mt-0.5 w-4 h-4 rounded border-[#D8CEBE] text-[#BFA16A] focus:ring-[#BFA16A] focus:ring-offset-0 cursor-pointer accent-[#BFA16A] shrink-0">
                                <span
                                    class="font-inter text-xs text-[#555] group-hover:text-[#222] transition-colors leading-relaxed">
                                    Yes, send me Dubai property market updates and new launch alerts by email. I can
                                    unsubscribe at any time. (Optional &mdash; you'll still get a reply without this.)
                                </span>
                            </label>

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button type="submit" id="contactSubmitBtn"
                                    class="w-full text-white font-inter font-medium text-sm py-3.5 rounded-[6px] transition-all shadow-sm cursor-pointer hover:shadow-md"
                                    style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                                    {{ $formBtnText }}
                                </button>
                            </div>

                            <!-- Form Status Message -->
                            <div id="contactFormSuccess"
                                class="hidden p-4 rounded-lg bg-[#E8F5E9] text-[#2E7D32] text-xs font-inter text-center">
                                ✓ Thank you for reaching out. One of our senior advisors will contact you shortly.
                            </div>
                        </form>

                        <!-- WhatsApp Box -->
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                            class="mt-6 bg-[#C5A47E]/10 border border-gray-300 rounded-[6px] p-4 flex items-center gap-4 hover:bg-[#C5A47E]/20 transition-all cursor-pointer group block">
                            <div class="w-10 h-10 rounded-[6px] text-white flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform"
                                style="background-color: #C5A47E;">
                                <svg class="w-5 h-5 fill-white text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-inter font-bold text-xs text-[#1C1B1A]">{{ $whatsappTitle }}</h4>
                                <p class="font-inter text-[11px] text-[#858585] leading-tight mt-0.5">
                                    {{ $whatsappSubtitle }}
                                </p>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('contactPageForm');
            if (!form) return;

            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                const phoneInput = form.querySelector('input[name="phone"]');
                if (phoneInput && phoneInput._itiValidate && !phoneInput._itiValidate()) {
                    phoneInput.focus();
                    return;
                }

                const btn = document.getElementById('contactSubmitBtn');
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
                    await fetch('/api/v1/public/consultations', {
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
                    btn.innerText = 'Book my session';
                }
            });
        });
    </script>

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])

    <!-- In-Depth Full Content Section (CMS) -->
    @include('partials.full_content')

    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])

    <!-- Frequently Asked Questions (CMS) -->
    @include('partials.page_faqs')

    <!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
    @include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

@endsection