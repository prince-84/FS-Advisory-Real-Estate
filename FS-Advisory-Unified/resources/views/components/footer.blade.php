<footer class="w-full bg-[#141312] text-white pt-12 sm:pt-16 pb-8 border-t border-[#262422]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">
        
        <!-- Row 1: Logo & CONTACT Header -->
        <div class="flex items-center justify-between gap-6 pb-8 sm:pb-10 border-b border-[#2A2724]">
            <a href="{{ route('home') }}" class="inline-block">
                <img
                    src="{{ asset('footer-logo.svg') }}"
                    alt="FS Real Estate Advisory"
                    class="h-9 sm:h-11 md:h-12 w-auto object-contain block"
                >
            </a>

            <a
                href="{{ route('contact') }}"
                class="font-poppins font-normal text-xl sm:text-2xl md:text-[28px] text-white tracking-[0.25em] hover:text-[#BFA16A] transition-colors uppercase"
            >
                CONTACT
            </a>
        </div>

        <!-- Row 2: Navigation Columns + Right Info Area -->
        <div class="pt-10 sm:pt-12 pb-8 sm:pb-10 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-8 lg:gap-6">
            
            <!-- Column 1: COMPANY -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
                    COMPANY
                </h4>
                <ul class="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">Buy</a></li>
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">Communities</a></li>
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">Developers</a></li>
                    <li><a href="{{ route('insights') }}" class="hover:text-[#BFA16A] transition-colors">Insights</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[#BFA16A] transition-colors">About Us</a></li>
                </ul>
            </div>

            <!-- Column 2: OPPORTUNITIES -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
                    OPPORTUNITIES
                </h4>
                <ul class="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">All Opportunities</a></li>
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">Off-Plan</a></li>
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">Ready Properties</a></li>
                    <li><a href="{{ route('opportunities') }}" class="hover:text-[#BFA16A] transition-colors">Communities</a></li>
                </ul>
            </div>

            <!-- Column 3: INSIGHTS -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
                    INSIGHTS
                </h4>
                <ul class="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
                    <li><a href="{{ route('insights') }}" class="hover:text-[#BFA16A] transition-colors">Market Outlook</a></li>
                    <li><a href="{{ route('insights') }}" class="hover:text-[#BFA16A] transition-colors">Investment Guides</a></li>
                    <li><a href="{{ route('insights') }}" class="hover:text-[#BFA16A] transition-colors">Community Insights</a></li>
                    <li><a href="{{ route('insights') }}" class="hover:text-[#BFA16A] transition-colors">News & Updates</a></li>
                </ul>
            </div>

            <!-- Column 4: SERVICES -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
                    SERVICES
                </h4>
                <ul class="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
                    <li><a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Property Advisory</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Property Management</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Visa Assistance</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-[#BFA16A] transition-colors">Legal Services</a></li>
                </ul>
            </div>

            <!-- Column 5: Right Info Block (Dubai, UAE + Tagline + Social Icons) -->
            <div class="col-span-2 md:col-span-4 lg:col-span-4 flex flex-col lg:items-end lg:text-right space-y-2.5 pt-4 lg:pt-0">
                <h3 class="font-poppins font-semibold text-2xl sm:text-[26px] text-white leading-tight">
                    Dubai, UAE
                </h3>
                <p class="font-poppins font-normal text-xs sm:text-sm text-[#E0E0E0] leading-snug">
                    we don't sell properties.
                </p>
                <p class="font-poppins font-normal text-xs sm:text-sm text-[#E0E0E0] leading-snug">
                    we build strategies.
                </p>

                @php
                    $cleanSetting = function($key, $default) {
                        try {
                            $val = \App\Models\SiteSetting::where('key', $key)->value('value');
                            if (!$val) return $default;
                            if (is_string($val)) {
                                $decoded = json_decode($val, true);
                                if (is_string($decoded) && !empty($decoded)) return $decoded;
                                $trimmed = trim($val, "\"'\t\n\r ");
                                if ($trimmed !== '') return $trimmed;
                            }
                        } catch (\Throwable $e) {}
                        return $default;
                    };
                    $socialLinkedin = $cleanSetting('social_linkedin', 'https://www.linkedin.com/company/fsrealestateadvisory/');
                    $socialInstagram = $cleanSetting('social_instagram', 'https://www.instagram.com/fsrealestateadvisoryuae/');
                    $socialFacebook = $cleanSetting('social_facebook', 'https://www.facebook.com/fsrealestateadvisory');
                    $socialTiktok = $cleanSetting('social_tiktok', 'https://www.tiktok.com/@fsrealestateadvisory');
                @endphp

                <!-- Social Icons in Gold -->
                <div class="flex items-center gap-4 pt-3 text-[#BFA16A]">
                    <!-- LinkedIn -->
                    <a
                        href="{{ $socialLinkedin }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hover:text-white transition-all duration-300 transform hover:scale-110"
                        aria-label="LinkedIn"
                    >
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>

                    <!-- Instagram -->
                    <a
                        href="{{ $socialInstagram }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hover:text-white transition-all duration-300 transform hover:scale-110"
                        aria-label="Instagram"
                    >
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>

                    <!-- Facebook -->
                    <a
                        href="{{ $socialFacebook }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hover:text-white transition-all duration-300 transform hover:scale-110"
                        aria-label="Facebook"
                    >
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                        </svg>
                    </a>

                    <!-- TikTok -->
                    <a
                        href="{{ $socialTiktok }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hover:text-white transition-all duration-300 transform hover:scale-110"
                        aria-label="TikTok"
                    >
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.82 4.49 6.3 6.3 0 0 0 1.88-4.49V8.75a8.28 8.28 0 0 0 4.84 1.56V6.86a4.87 4.87 0 0 1-.95-.17z"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        <!-- Row 3: Search Bar (Left) & Call Us Button (Right) -->
        <div class="pb-10 sm:pb-12 flex flex-col lg:flex-row items-center justify-between gap-6">
            <!-- Search Input Bar -->
            <form action="{{ route('opportunities') }}" method="GET" class="w-full sm:w-[320px] md:w-[360px]">
                <div class="relative flex items-center">
                    <svg class="w-4 h-4 text-[#8C8A85] absolute left-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"></line>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        placeholder="Search properties or guides..."
                        class="w-full bg-transparent border border-[#3A3733] focus:border-[#BFA16A] rounded-full py-2.5 sm:py-3 pl-11 pr-5 text-sm text-white placeholder-[#8C8A85] focus:outline-none transition-colors"
                    >
                </div>
            </form>

            <!-- Call Us / Strategy Session Button -->
            <div class="w-full lg:w-auto flex justify-start lg:justify-end">
                <button
                    type="button"
                    onclick="window.openBookingModal()"
                    class="w-full sm:w-[320px] md:w-[360px] inline-flex items-center justify-center gap-3 py-3 sm:py-3.5 px-8 rounded-full border border-[#BFA16A] text-[#BFA16A] hover:bg-[#BFA16A] hover:text-white transition-all duration-300 font-poppins font-normal text-sm sm:text-base cursor-pointer group"
                >
                    <svg class="w-4 h-4 stroke-[1.75] stroke-current group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Schedule Consultation</span>
                </button>
            </div>
        </div>

        <!-- Row 4: Bottom Sub-Footer Bar -->
        <div class="border-t border-[#2A2724] pt-8 flex flex-col md:flex-row items-center justify-between gap-5 font-poppins text-xs sm:text-[13px] text-[#9E9E9E]">
            
            <!-- Left: Copyright & DED License -->
            <div class="flex flex-col items-center sm:items-start text-center sm:text-left space-y-1">
                <span>
                    &copy; 2026 FS Advisory for Real Estate L.L.C. (trading as FS Real Estate Advisory). All rights reserved.
                </span>
                <span class="text-[#88857F]">
                    DED License No: 1589638
                </span>
            </div>

            <!-- Right: Legal Policies -->
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-xs text-[#88857F]">
                <a href="{{ route('page.dynamic', 'privacy-policy') }}" class="hover:text-[#BFA16A] transition-colors">Privacy Policy</a>
                <span class="text-[#444]">&middot;</span>
                <a href="{{ route('page.dynamic', 'terms-conditions') }}" class="hover:text-[#BFA16A] transition-colors">Terms &amp; Conditions</a>
                <span class="text-[#444]">&middot;</span>
                <a href="{{ route('page.dynamic', 'disclaimer') }}" class="hover:text-[#BFA16A] transition-colors">Disclaimer</a>
                <span class="text-[#444]">&middot;</span>
                <a href="{{ route('page.dynamic', 'cookie-policy') }}" class="hover:text-[#BFA16A] transition-colors">Cookie Policy</a>
                <span class="text-[#444]">&middot;</span>
                <a href="{{ route('kyc') }}" class="hover:text-[#BFA16A] transition-colors">KYC Form</a>
            </div>

        </div>

    </div>
</footer>
