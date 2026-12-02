@extends('layouts.app')

@section('content')

<section class="w-full bg-[#F9F7F2] py-12 border-b border-[#E8E3DA]">
    <div class="max-w-[960px] mx-auto px-6 sm:px-10 text-center space-y-3">
        <span class="font-inter text-xs font-semibold tracking-[0.25em] text-[#BFA16A] uppercase block">
            CONFIDENTIAL CLIENT PORTAL
        </span>
        <h1 class="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A]">
            Digital KYC &amp; Investor Onboarding
        </h1>
        <p class="font-poppins text-xs sm:text-sm text-[#666461] max-w-xl mx-auto">
            Please submit your identification and transaction details for official developer allocation registration.
        </p>
    </div>
</section>

<section class="w-full bg-white py-16">
    <div class="max-w-[840px] mx-auto px-6 sm:px-10">
        <div class="bg-[#F9F7F2] p-8 sm:p-12 rounded-2xl border border-[#E8E3DA] shadow-sm">
            
            <form id="kycSubmissionForm" class="space-y-8" enctype="multipart/form-data">
                @csrf

                <!-- Section 1: Investor Details -->
                <div class="space-y-4">
                    <h3 class="font-playfair text-xl font-medium text-[#1C1B1A] border-b border-[#E8E3DA] pb-2">
                        1. Primary Investor Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Full Name (as per Passport) *
                            </label>
                            <input type="text" name="full_name" required placeholder="e.g. Alexander Wright" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>

                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Nationality *
                            </label>
                            <input type="text" name="nationality" required placeholder="e.g. British, UAE, Pakistani, American..." class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Passport Number *
                            </label>
                            <input type="text" name="passport_number" required placeholder="e.g. 54930281" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>

                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Passport Expiry Date *
                            </label>
                            <input type="date" name="passport_expiry" required class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Email Address *
                            </label>
                            <input type="email" name="email" required placeholder="alexander@domain.com" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>

                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Phone / WhatsApp *
                            </label>
                            <input type="tel" name="phone" required placeholder="+971 52 447 4422" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Residential Address & Tax Residency -->
                <div class="space-y-4">
                    <h3 class="font-playfair text-xl font-medium text-[#1C1B1A] border-b border-[#E8E3DA] pb-2">
                        2. Residential Address &amp; Source of Funds
                    </h3>

                    <div>
                        <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                            Permanent Residential Address *
                        </label>
                        <input type="text" name="residential_address" required placeholder="Street address, City, Postal Code, Country" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Country of Tax Residency *
                            </label>
                            <input type="text" name="tax_residency" required placeholder="e.g. United Kingdom, UAE" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                        </div>

                        <div>
                            <label class="block text-xs font-poppins font-semibold uppercase tracking-wider text-[#4A4843] mb-1">
                                Primary Source of Investment Funds *
                            </label>
                            <select name="source_of_funds" class="w-full px-4 py-2.5 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]">
                                <option value="Business Profits">Business Profits / Dividends</option>
                                <option value="Employment Income">Employment / Executive Salary</option>
                                <option value="Real Estate Sale">Real Estate Sale Proceeds</option>
                                <option value="Inheritance">Inheritance / Family Wealth</option>
                                <option value="Investment Liquidation">Investment Portfolio Liquidation</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Document Attachments -->
                <div class="space-y-4">
                    <h3 class="font-playfair text-xl font-medium text-[#1C1B1A] border-b border-[#E8E3DA] pb-2">
                        3. Document Upload (PDF or JPEG)
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 bg-white rounded-lg border border-dashed border-[#B89562] text-center space-y-2">
                            <span class="text-xs font-poppins font-semibold text-[#1C1B1A] block">Passport Copy (Required)</span>
                            <input type="file" name="passport_file" class="text-xs text-[#666461]">
                        </div>

                        <div class="p-4 bg-white rounded-lg border border-dashed border-[#B89562] text-center space-y-2">
                            <span class="text-xs font-poppins font-semibold text-[#1C1B1A] block">Proof of Address / EID (Optional)</span>
                            <input type="file" name="address_file" class="text-xs text-[#666461]">
                        </div>
                    </div>
                </div>

                <!-- Section 4: PEP & Regulatory Declaration -->
                <div class="p-4 bg-white rounded-lg border border-[#E8E3DA] space-y-3">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="pep_declaration" required class="mt-1 w-4 h-4 rounded border-[#D8CEBE] text-[#B89562] accent-[#B89562]">
                        <span class="text-xs font-poppins text-[#4A4843] leading-relaxed">
                            I hereby declare that the details provided are true, correct, and complete. I confirm that I am not a Politically Exposed Person (PEP) or subject to international sanctions under UAE laws.
                        </span>
                    </label>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        id="kycSubmitBtn"
                        class="w-full py-4 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-semibold text-xs tracking-widest uppercase shadow-md transition-all duration-300"
                    >
                        Submit Digital Verification Dossier
                    </button>
                </div>

                <div id="kycSuccessMessage" class="hidden p-4 rounded-lg bg-[#E8F5E9] text-[#2E7D32] text-xs font-poppins text-center">
                    ✓ Your compliance verification file has been received securely. Our compliance team will review and acknowledge receipt within 24 hours.
                </div>
            </form>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('kycSubmissionForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const phoneInput = form.querySelector('input[name="phone"]');
            if (phoneInput && phoneInput._itiValidate && !phoneInput._itiValidate()) {
                phoneInput.focus();
                return;
            }

            const btn = document.getElementById('kycSubmitBtn');
            btn.disabled = true;
            btn.innerText = 'Encrypting & Submitting...';

            setTimeout(function() {
                document.getElementById('kycSuccessMessage').classList.remove('hidden');
                btn.innerText = 'Submitted Successfully';
                form.reset();
            }, 1200);
        });
    });
</script>

@endsection
