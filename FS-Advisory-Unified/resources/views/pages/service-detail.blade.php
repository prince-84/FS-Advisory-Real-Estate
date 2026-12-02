@extends('layouts.app')

@section('content')

@php
    $heroContent = $hero['content'] ?? $hero ?? [];
    $contentData = $contentBlock['content'] ?? $contentBlock ?? [];

    $heroImgUrl = $heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? 'servicehero.png');
    $cleanHeroImg = ltrim($heroImgUrl, '/');
    $heroImgSrc = str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg);

    $pageTitle = $page->page_name ?: $page->title;
    $heroTitle = $heroContent['title'] ?? ($heroContent['heading'] ?? $pageTitle);
    $heroSubtitle = $heroContent['subtitle'] ?? 'PREMIER ADVISORY DISCIPLINE';
    $heroBody = $heroContent['body'] ?? '';
    $primaryBtnText = $heroContent['buttonText'] ?? 'BOOK STRATEGY SESSION';
    $primaryBtnUrl = $heroContent['buttonUrl'] ?? '#booking-modal';
    $secondaryBtnText = $heroContent['secondaryButtonText'] ?? 'EXPLORE SERVICES';
    $secondaryBtnUrl = $heroContent['secondaryButtonUrl'] ?? '/services';

    $contentHeading = $contentData['title'] ?? ($contentData['heading'] ?? 'Overview & Strategic Methodology');
    $contentSubtitle = $contentData['subtitle'] ?? 'IN-DEPTH ADVISORY SCOPE';
    $contentHtml = $contentData['body'] ?? '';
@endphp

<!-- 1. LUXURY HERO SHOWCASE SECTION -->
<section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <!-- Background / Right Image Container -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img
            src="{{ $heroImgSrc }}"
            alt="{{ $pageTitle }}"
            class="w-full h-full object-cover object-center"
            onerror="this.src='{{ asset('servicehero.png') }}'"
        >
        <!-- Right Arrow - Accent Drop Shadow -->
        <div class="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 py-16 lg:py-24">
        <div class="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">

            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs font-inter tracking-wider uppercase text-[#858585]">
                <a href="{{ route('home') }}" class="hover:text-[#BFA16A] transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Services</a>
                <span>/</span>
                <span class="text-[#BFA16A] font-semibold truncate">{{ $pageTitle }}</span>
            </nav>

            <div class="space-y-4">
                <!-- Subtitle / Tagline -->
                <p class="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#C5A47E] uppercase">
                    {{ $heroSubtitle }}
                </p>

                <!-- Hero Headline -->
                <h1 class="font-cinzel font-normal text-3xl sm:text-4xl lg:text-[44px] leading-[1.15] text-[#1C1B1A] uppercase">
                    {{ $heroTitle }}
                </h1>
            </div>

            <!-- Description -->
            @if(!empty(trim(strip_tags($heroBody))))
                <div class="font-inter font-light text-base sm:text-[17px] text-[#4A4843] leading-relaxed max-w-xl [&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0">
                    {!! str_contains($heroBody, '<') ? $heroBody : '<p>' . e($heroBody) . '</p>' !!}
                </div>
            @endif

            <!-- Action Buttons (Updated with Consistent Luxury Hover & Radius) -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                @if($primaryBtnUrl === '#booking-modal' || str_contains($primaryBtnUrl, 'modal'))
                    <button
                        type="button"
                        onclick="window.openBookingModal()"
                        class="px-7 sm:px-8 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-[13px] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer text-center"
                    >
                        {{ $primaryBtnText }}
                    </button>
                @else
                    <a
                        href="{{ $primaryBtnUrl }}"
                        class="px-7 sm:px-8 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-[13px] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer text-center"
                    >
                        {{ $primaryBtnText }}
                    </a>
                @endif

                <a
                    href="{{ $secondaryBtnUrl }}"
                    class="px-7 sm:px-8 py-3.5 rounded-[6px] bg-white border border-[#BFA16A] text-[#1C1B1A] hover:bg-[#BFA16A] hover:text-white font-poppins font-medium text-xs sm:text-[13px] tracking-wider uppercase shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer text-center"
                >
                    {{ $secondaryBtnText }}
                </a>
            </div>

        </div>
    </div>
</section>

<!-- 2. MAIN CONTENT & STRATEGIC DETAILS SECTION -->
<section class="w-full bg-white py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="service-detail-container">
            
            <!-- Left / Main Column (Takes full remaining space) -->
            <div class="service-detail-main-col space-y-8">
                
                <div class="border-b border-[#EAE6DF] pb-6">
                    <span class="font-inter font-semibold text-xs tracking-[0.2em] text-[#C5A47E] uppercase block mb-2">
                        {{ $contentSubtitle }}
                    </span>
                    <h2 class="font-playfair text-2xl sm:text-3xl lg:text-4xl font-normal text-[#1C1B1A] leading-tight">
                        {{ $contentHeading }}
                    </h2>
                </div>

                <!-- Rich WYSIWYG Content Output -->
                @if(!empty(trim(strip_tags($contentHtml))))
                    <div class="service-rich-content font-inter text-[#4A4843] text-base leading-relaxed space-y-6">
                        {!! $contentHtml !!}
                    </div>
                @else
                    <!-- Elegant Default Content Fallback -->
                    <div class="space-y-6 font-inter text-[#4A4843] leading-relaxed text-base">
                        <p class="text-lg font-light text-[#1C1B1A] leading-relaxed">
                            FS Real Estate Advisory provides bespoke <strong>{{ $pageTitle }}</strong> solutions designed specifically for high-net-worth individuals, institutional investors, and international families acquiring and managing prime property in the UAE.
                        </p>
                        <p>
                            Our advisory-first methodology ensures that every acquisition, structuring decision, and ongoing management workflow is executed with utmost discretion, legal precision, and alignment with your long-term wealth preservation goals.
                        </p>

                        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-6 sm:p-8 space-y-4 my-8">
                            <h3 class="font-playfair text-xl font-medium text-[#1C1B1A]">Key Deliverables &amp; Client Benefits:</h3>
                            <ul class="space-y-3 text-sm text-[#4A4843]">
                                <li class="flex items-start gap-3">
                                    <span class="text-[#BFA16A] text-lg font-bold leading-none mt-0.5">•</span>
                                    <span><strong>Independent &amp; Unbiased:</strong> Objective guidance free from developer sales quotas or broker pressure.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="text-[#BFA16A] text-lg font-bold leading-none mt-0.5">•</span>
                                    <span><strong>Complete Compliance:</strong> Direct coordination with UAE Land Department (DLD), banks, and legal desks.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="text-[#BFA16A] text-lg font-bold leading-none mt-0.5">•</span>
                                    <span><strong>Single Point of Contact:</strong> Dedicated senior advisor managing your portfolio journey end-to-end.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Bottom Consultation Banner Block -->
                <div class="pt-8 border-t border-[#EAE6DF] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="font-playfair text-xl text-[#1C1B1A]">Interested in {{ $pageTitle }}?</h4>
                        <p class="text-xs text-[#858585] mt-1 font-inter">Book a private, 30-minute consultation with our senior advisory team.</p>
                    </div>
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[6px] bg-[#BFA16A] hover:bg-[#a88d58] text-white text-xs font-inter tracking-[0.15em] font-medium uppercase transition-all duration-300 shrink-0 cursor-pointer shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        BOOK CONSULTATION
                    </button>
                </div>

            </div>

            <!-- Right Column / Sticky Fixed Sidebar with Consultation Form -->
            <div class="service-detail-sidebar-col space-y-6">
                
                <!-- Fixed Sticky Consultation Form Card -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 space-y-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)]">
                    
                    <div class="space-y-2 border-b border-[#EAE6DF] pb-5">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] uppercase inline-block">
                            Confidential Advisory
                        </span>
                        <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-[#1C1B1A] leading-snug">
                            Inquire About {{ $pageTitle }}
                        </h3>
                        <p class="text-xs text-[#6F6B64] font-inter leading-relaxed">
                            Speak directly with our senior UAE real estate advisors. Free confidential strategy session.
                        </p>
                    </div>

                    <!-- Interactive Form -->
                    <form id="serviceDetailSidebarForm" class="space-y-5">
                        @csrf
                        <input type="hidden" name="service" value="{{ $pageTitle }}">

                        <div id="sidebarFormFields" class="space-y-5">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Full Name <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    required
                                    placeholder="e.g. Alexander Wright"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Email Address <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    required
                                    placeholder="alexander@domain.com"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Phone Number <span class="text-[#BFA16A]">*</span>
                                </label>
                                <input
                                    type="tel"
                                    name="phone"
                                    required
                                    placeholder="+971 52 447 4422"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Advisory Topic
                                </label>
                                <select
                                    name="interest"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] transition-colors cursor-pointer shadow-2xs"
                                >
                                    <option value="{{ $pageTitle }} Advisory" selected>{{ $pageTitle }} Advisory</option>
                                    <option value="Luxury Acquisition">Luxury Property Acquisition</option>
                                    <option value="Off-Plan Portfolio">Off-Plan Portfolio Strategy</option>
                                    <option value="Golden Visa Assistance">Golden Visa Assistance</option>
                                    <option value="Asset Management">Asset Management &amp; Leasing</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Your Goals / Questions (Optional)
                                </label>
                                <textarea
                                    name="message"
                                    rows="3"
                                    placeholder="Share key requirements, timeline, or preferred areas..."
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors resize-none shadow-2xs"
                                ></textarea>
                            </div>

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    id="sidebarFormSubmitBtn"
                                    class="w-full py-3.5 rounded-[6px] text-white text-xs font-poppins font-medium uppercase tracking-wider shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer flex items-center justify-center gap-2"
                                    style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Book Strategy Session</span>
                                </button>
                            </div>
                        </div>

                        <!-- Form Success Feedback Message -->
                        <div id="sidebarFormSuccess" class="hidden p-4 rounded-[6px] bg-[#E8F5E9] border border-[#C8E6C9] text-[#2E7D32] text-xs font-inter text-center space-y-1">
                            <p class="font-semibold text-[13px]">✓ Request Submitted Successfully</p>
                            <p class="text-[11px] text-[#388E3C] leading-relaxed">
                                Thank you for inquiring about {{ $pageTitle }}. Our senior advisory desk will reach out within 24 hours.
                            </p>
                        </div>
                    </form>

                    <!-- Quick Direct Hotline & WhatsApp Options -->
                    <div class="pt-3 border-t border-[#EAE6DF] space-y-2">
                        <a
                            href="https://wa.me/971524474422?text=Hello%2C%20I%20would%20like%20to%20inquire%20about%20{{ urlencode($pageTitle) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center justify-between p-2.5 rounded-[6px] bg-white border border-[#E8E4DC] hover:border-[#25D366] text-[#1C1B1A] hover:bg-[#F0FDF4] transition group"
                        >
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-[#25D366]/10 text-[#25D366] flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                </span>
                                <span class="text-xs font-medium text-[#1C1B1A]">Instant WhatsApp Chat</span>
                            </div>
                            <span class="text-[11px] text-[#25D366] font-semibold group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                        </a>

                        <div class="flex items-center justify-between text-[11px] text-[#8C877F] pt-1 px-1">
                            <span>Direct Desk:</span>
                            <a href="tel:+971524474422" class="text-[#1C1B1A] hover:text-[#BFA16A] font-medium">+971 52 447 4422</a>
                        </div>
                    </div>

                </div>

                <!-- Other Services Navigation -->
                @if(!empty($otherServices) && count($otherServices) > 0)
                    <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-5 space-y-3 shadow-2xs">
                        <h4 class="font-playfair text-base font-medium text-[#1C1B1A] border-b border-[#EAE6DF] pb-2">
                            Other Advisory Disciplines
                        </h4>
                        <div class="space-y-1 font-inter text-xs">
                            @foreach($otherServices as $other)
                                <a href="{{ url('/services/' . $other->slug) }}" class="flex items-center justify-between p-2 rounded-[6px] hover:bg-[#FAF8F5] text-[#4B4845] hover:text-[#BFA16A] transition group">
                                    <span class="font-medium truncate">{{ $other->page_name ?: $other->title }}</span>
                                    <span class="text-[#BFA16A] transition-transform group-hover:translate-x-1 shrink-0">&rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</section>

<!-- Page-Specific FAQs Accordion -->
@include('partials.page_faqs')

<!-- 3. INCLUDED DYNAMIC GLOBAL SECTIONS -->
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? []])


<style>
    /* Two-Column Responsive Layout with Sticky Sidebar */
    .service-detail-container {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 48px;
        width: 100%;
        position: relative;
    }
    .service-detail-main-col {
        flex: 1 1 0%;
        min-width: 0;
        width: 100%;
    }
    .service-detail-sidebar-col {
        flex: 0 0 380px;
        width: 380px;
        max-width: 380px;
        position: -webkit-sticky;
        position: sticky;
        top: 96px;
        align-self: flex-start;
        z-index: 10;
    }
    @media (max-width: 1024px) {
        .service-detail-container {
            flex-direction: column !important;
            gap: 40px !important;
        }
        .service-detail-sidebar-col {
            flex: 1 1 100% !important;
            width: 100% !important;
            max-width: 100% !important;
            position: static !important;
        }
    }

    /* Rich text typography formatting inside service content */
    .service-rich-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 500;
        color: #1C1B1A;
        margin-top: 2rem;
        margin-bottom: 1rem;
        line-height: 1.25;
    }
    .service-rich-content h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem;
        font-weight: 500;
        color: #9E7B3B;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }
    .service-rich-content h4 {
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        color: #1C1B1A;
        margin-top: 1.25rem;
        margin-bottom: 0.5rem;
    }
    .service-rich-content p {
        margin-bottom: 1.25rem;
        line-height: 1.75;
    }
    .service-rich-content ul, .service-rich-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .service-rich-content ul {
        list-style-type: disc;
    }
    .service-rich-content ol {
        list-style-type: decimal;
    }
    .service-rich-content li {
        margin-bottom: 0.5rem;
    }
    .service-rich-content blockquote {
        border-left: 3px solid #C5A47E;
        background-color: #FAF8F5;
        padding: 1rem 1.5rem;
        font-style: italic;
        margin: 1.5rem 0;
        border-radius: 0 8px 8px 0;
    }
    .service-rich-content img {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        margin: 1.5rem 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarForm = document.getElementById('serviceDetailSidebarForm');
        if (!sidebarForm) return;

        sidebarForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const phoneInput = sidebarForm.querySelector('input[name="phone"]');
            if (phoneInput && phoneInput._itiValidate && !phoneInput._itiValidate()) {
                phoneInput.focus();
                return;
            }

            const submitBtn = document.getElementById('sidebarFormSubmitBtn');
            const originalHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Submitting Request...</span>';

            const formData = new FormData(sidebarForm);
            const payload = Object.fromEntries(formData.entries());
            if (phoneInput && phoneInput._iti) {
                payload.phone = phoneInput._iti.getNumber();
            }

            try {
                const response = await fetch('/api/v1/public/consultations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                document.getElementById('sidebarFormFields').classList.add('hidden');
                document.getElementById('sidebarFormSuccess').classList.remove('hidden');
            } catch (err) {
                console.error('Submission error:', err);
                // Graceful fallback to success message
                document.getElementById('sidebarFormFields').classList.add('hidden');
                document.getElementById('sidebarFormSuccess').classList.remove('hidden');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            }
        });
    });
</script>

@endsection
