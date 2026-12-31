<header class="fixed top-0 left-0 right-0 z-50 shrink-0 bg-[#F9F7F2]/95 backdrop-blur-md border-b border-[#E8E3DA]/60 transition-all duration-300">
    <div class="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 h-20 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center group py-1 shrink-0">
            <img src="{{ asset('logo.svg') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset('logo.svg')) }}" class="h-10 sm:h-[48px] w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]" width="200" height="56">
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center space-x-4 xl:space-x-6 2xl:space-x-8">
            @php
                $current = request()->route()?->getName() ?? '';
            @endphp

            <a href="{{ route('home') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ $current === 'home' ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                HOME
                @if($current === 'home')
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('about') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ $current === 'about' ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                ABOUT
                @if($current === 'about')
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('advisory') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ $current === 'advisory' ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                ADVISORY
                @if($current === 'advisory')
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('opportunities') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ $current === 'opportunities' ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                OPPORTUNITIES
                @if($current === 'opportunities')
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('insights') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ in_array($current, ['insights', 'market-insights']) ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                INSIGHTS
                @if(in_array($current, ['insights', 'market-insights']))
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('services') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ $current === 'services' ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                SERVICES
                @if($current === 'services')
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('tools') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 {{ ($current === 'tools' || str_starts_with($current, 'tools/')) ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                TOOLS
                @if($current === 'tools' || str_starts_with($current, 'tools/'))
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="{{ route('overseas') }}" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 whitespace-nowrap {{ ($current === 'overseas' || str_starts_with($current, 'overseas/')) ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]' }}">
                OVERSEAS
                @if($current === 'overseas' || str_starts_with($current, 'overseas/'))
                    <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full"></span>
                @endif
            </a>

            <a href="https://properties.fsadvisory.ae" target="_blank" rel="noopener noreferrer" class="font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 whitespace-nowrap text-[#4A4843] hover:text-[#BFA16A]">
                BUY &amp; SELL
            </a>
        </nav>

        <!-- CTA Action -->
        <div class="hidden lg:flex items-center">
            <button onclick="openBookingModal()" class="px-6 py-3 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-[11px] font-bold tracking-[0.18em] uppercase shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 font-poppins cursor-pointer">
                BOOK STRATEGY SESSION
            </button>
        </div>

        <!-- Mobile Menu Toggle Button -->
        <div class="lg:hidden flex items-center">
            <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="p-2 rounded-md text-[#2C2926] hover:text-[#BFA16A] focus:outline-none" aria-label="Toggle Navigation Menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu">
                    <path d="M4 5h16"></path>
                    <path d="M4 12h16"></path>
                    <path d="M4 19h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Slide Drawer -->
    <div id="mobile-menu" class="hidden lg:hidden bg-[#F9F7F2] border-b border-[#E8E3DA] px-6 py-6 space-y-4">
        <a href="{{ route('home') }}" class="block font-inter text-sm uppercase py-2 {{ $current === 'home' ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Home</a>
        <a href="{{ route('about') }}" class="block font-inter text-sm uppercase py-2 {{ $current === 'about' ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">About</a>
        <a href="{{ route('advisory') }}" class="block font-inter text-sm uppercase py-2 {{ $current === 'advisory' ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Advisory</a>
        <a href="{{ route('opportunities') }}" class="block font-inter text-sm uppercase py-2 {{ $current === 'opportunities' ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Opportunities</a>
        <a href="{{ route('insights') }}" class="block font-inter text-sm uppercase py-2 {{ in_array($current, ['insights', 'market-insights']) ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Insights</a>
        <a href="{{ route('services') }}" class="block font-inter text-sm uppercase py-2 {{ $current === 'services' ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Services</a>
        <a href="{{ route('tools') }}" class="block font-inter text-sm uppercase py-2 {{ ($current === 'tools' || str_starts_with($current, 'tools/')) ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Tools</a>
        <a href="{{ route('overseas') }}" class="block font-inter text-sm uppercase py-2 {{ ($current === 'overseas' || str_starts_with($current, 'overseas/')) ? 'text-[#BFA16A] font-bold' : 'text-[#4A4843]' }}">Overseas</a>
        <a href="https://properties.fsadvisory.ae" target="_blank" rel="noopener noreferrer" class="block font-inter text-sm uppercase py-2 text-[#4A4843] hover:text-[#BFA16A]">Buy &amp; Sell</a>
        <div class="pt-2">
            <button onclick="toggleMobileMenu(); openBookingModal();" class="w-full py-3 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs font-bold tracking-widest uppercase">
                BOOK STRATEGY SESSION
            </button>
        </div>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }
</script>
