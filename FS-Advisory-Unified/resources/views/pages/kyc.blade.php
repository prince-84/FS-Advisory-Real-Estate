@extends('layouts.app')

@section('content')

<section class="w-full bg-[#F9F7F2] py-16 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1040px] mx-auto px-6 sm:px-10 lg:px-16 text-center space-y-4">
        <span class="font-inter text-xs sm:text-sm font-semibold tracking-[0.25em] text-[#BFA16A] uppercase block">
            REGULATORY COMPLIANCE &amp; ONBOARDING
        </span>
        <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A]">
            Client Due Diligence &amp; KYC
        </h1>
        <p class="font-poppins text-sm sm:text-base text-[#666461] max-w-2xl mx-auto leading-relaxed">
            In compliance with UAE Federal AML/CFT regulations and the Dubai Land Department (DLD), FS Advisory conducts confidential client due diligence prior to formal transaction facilitation.
        </p>
    </div>
</section>

<section class="w-full bg-white py-16 lg:py-24">
    <div class="max-w-[900px] mx-auto px-6 sm:px-10 space-y-12">
        <div class="bg-[#F9F7F2] p-8 sm:p-12 rounded-2xl border border-[#E8E3DA] space-y-6">
            <h2 class="font-playfair text-2xl sm:text-3xl font-medium text-[#1C1B1A]">
                Required Verification Documents
            </h2>
            <p class="font-poppins text-sm text-[#666461] leading-relaxed">
                To initiate acquisition contracts with regulated master developers in Dubai, the following standard identification items are compiled securely:
            </p>

            <div class="space-y-4 pt-2">
                <div class="flex items-start gap-4">
                    <span class="w-6 h-6 rounded-full bg-[#BFA16A] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                    <div>
                        <h4 class="font-poppins font-semibold text-sm text-[#1C1B1A]">Valid Passport Copy</h4>
                        <p class="font-poppins text-xs text-[#666461]">Clear color copy with at least 6 months validity from date of submission.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <span class="w-6 h-6 rounded-full bg-[#BFA16A] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                    <div>
                        <h4 class="font-poppins font-semibold text-sm text-[#1C1B1A]">Proof of Residential Address</h4>
                        <p class="font-poppins text-xs text-[#666461]">Utility bill, bank statement, or tenancy contract dated within the last 3 months.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <span class="w-6 h-6 rounded-full bg-[#BFA16A] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                    <div>
                        <h4 class="font-poppins font-semibold text-sm text-[#1C1B1A]">UAE Emirates ID &amp; Visa (For UAE Residents)</h4>
                        <p class="font-poppins text-xs text-[#666461]">Both sides of Emirates ID and valid residency visa page.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <span class="w-6 h-6 rounded-full bg-[#BFA16A] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                    <div>
                        <h4 class="font-poppins font-semibold text-sm text-[#1C1B1A]">Corporate Documents (For Corporate Entities)</h4>
                        <p class="font-poppins text-xs text-[#666461]">Certificate of Incorporation, Memorandum of Association (MOA), Register of Ultimate Beneficial Owners (UBO), and Board Resolution.</p>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-[#E8E3DA] flex flex-wrap items-center justify-between gap-4">
                <a
                    href="{{ route('kyc-form') }}"
                    class="px-8 py-3.5 rounded-md bg-[#BFA16A] hover:bg-[#A58352] text-white font-poppins font-medium text-xs uppercase tracking-wider transition-colors"
                >
                    Complete Digital KYC Form
                </a>
                <span class="text-xs text-[#88857F] font-poppins">
                    🔒 256-Bit SSL Encrypted &amp; Strictly Confidential
                </span>
            </div>
        </div>
    </div>
</section>

<!-- In-Depth Full Content Section (CMS) -->
@include('partials.full_content')

<!-- Frequently Asked Questions (CMS) -->
@include('partials.page_faqs')

<!-- Dynamic Selected Global Sections (Preserving User-Defined Position Order) -->
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? []])

@endsection
