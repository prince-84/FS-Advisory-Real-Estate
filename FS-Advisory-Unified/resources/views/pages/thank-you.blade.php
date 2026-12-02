@extends('layouts.app')

@section('content')

<section class="w-full pt-16 pb-24">
    <div class="max-w-[1240px] mx-auto px-6 sm:px-10 lg:px-16">
        <div class="bg-white rounded-[24px] border border-[#ECE7DF] p-8 sm:p-14 lg:p-16 shadow-[0_4px_35px_rgba(0,0,0,0.03)] text-center relative overflow-hidden">
            
            <div class="w-20 h-20 mx-auto rounded-full bg-[#FAF5EC] border border-[#BFA16A]/30 text-[#BFA16A] flex items-center justify-center mb-6 shadow-sm">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FAF5EC] border border-[#BFA16A]/20 text-[#BFA16A] text-xs font-semibold tracking-[0.2em] uppercase mb-4">
                <span>REQUEST RECEIVED &amp; CONFIDENTIAL</span>
            </div>

            <h1 class="font-playfair font-normal text-3xl sm:text-4xl lg:text-5xl text-[#1C1B1A] mb-4 max-w-2xl mx-auto leading-tight">
                Thank you for trusting FS Advisory.
            </h1>

            <p class="font-poppins font-normal text-sm sm:text-base text-[#6B6B6B] max-w-xl mx-auto leading-relaxed mb-10">
                Your strategy session request has been successfully submitted. One of our Senior Real Estate Executives will contact you directly within 24 business hours.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left my-10 pt-8 border-t border-[#ECE7DF]">
                <div class="p-6 rounded-[16px] bg-[#FAF8F5] border border-[#EFECE6] space-y-3">
                    <span class="w-8 h-8 rounded-full bg-[#BFA16A] text-white font-poppins font-semibold text-xs flex items-center justify-center">01</span>
                    <h3 class="font-poppins font-semibold text-base text-[#1C1B1A]">Advisor Review</h3>
                    <p class="font-poppins font-normal text-xs text-[#7A756F] leading-relaxed">
                        Our advisory team reviews your goals, preferred locations, and investment profile to prepare tailored market intelligence.
                    </p>
                </div>

                <div class="p-6 rounded-[16px] bg-[#FAF8F5] border border-[#EFECE6] space-y-3">
                    <span class="w-8 h-8 rounded-full bg-[#BFA16A] text-white font-poppins font-semibold text-xs flex items-center justify-center">02</span>
                    <h3 class="font-poppins font-semibold text-base text-[#1C1B1A]">Direct Introduction</h3>
                    <p class="font-poppins font-normal text-xs text-[#7A756F] leading-relaxed">
                        A senior partner reaches out via your preferred channel (Phone, WhatsApp, or Email) to schedule your private call.
                    </p>
                </div>

                <div class="p-6 rounded-[16px] bg-[#FAF8F5] border border-[#EFECE6] space-y-3">
                    <span class="w-8 h-8 rounded-full bg-[#BFA16A] text-white font-poppins font-semibold text-xs flex items-center justify-center">03</span>
                    <h3 class="font-poppins font-semibold text-base text-[#1C1B1A]">Tailored Strategy</h3>
                    <p class="font-poppins text-xs text-[#7A756F] leading-relaxed">
                        We present curated project options, financial yield forecasts, and developer comparison dossiers with complete transparency.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
                <a
                    href="{{ route('opportunities') }}"
                    class="px-8 py-3.5 rounded-full bg-[#1C1B1A] text-white font-poppins font-medium text-xs tracking-wider uppercase hover:bg-[#BFA16A] transition-colors"
                >
                    Browse Opportunities
                </a>
                <a
                    href="{{ route('home') }}"
                    class="px-8 py-3.5 rounded-full border border-[#ECE7DF] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase hover:bg-[#FAF8F5] transition-colors"
                >
                    Return Home
                </a>
            </div>

        </div>
    </div>
</section>

@endsection
