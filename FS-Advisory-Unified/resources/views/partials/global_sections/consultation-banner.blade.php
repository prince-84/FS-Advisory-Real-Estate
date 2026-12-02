<!-- GLOBAL SECTION: NEED TAILORED SERVICE / STRATEGY BANNER (EXACT 1:1 MATCH TO SERVICES PAGE) -->
<section class="w-full bg-white py-16 sm:py-20 lg:py-24 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="bg-[#F9F7F2] border border-gray-300 rounded-[8px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <!-- Left Text Content -->
            <div class="max-w-2xl">
                <h2 class="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-normal leading-[1.2] text-[#1C1B1A]">
                    <span class="block">{{ $globalSection?->content['title'] ?? 'Need A Service Tailored To Your' }}</span>
                    <span class="block text-[#C5A47E]" style="color: #C5A47E;">{{ $globalSection?->content['subtitle'] ?? 'Needs?' }}</span>
                </h2>
                <p class="font-inter font-light text-xs sm:text-sm text-[#858585] mt-4 sm:mt-5 max-w-xl leading-relaxed">
                    {{ $globalSection?->content['body'] ?? "Tell us where you're starting from — we'll map the advisory, legal and visa steps that apply to you." }}
                </p>
            </div>

            <!-- Right Action Button -->
            <div class="flex-shrink-0 flex flex-col sm:flex-row items-center gap-3">
                <button type="button" onclick="window.openBookingModal()"
                    class="px-8 py-3.5 sm:px-9 sm:py-4 rounded-[6px] text-white font-inter font-medium text-sm sm:text-[14.5px] transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 shadow-md hover:shadow-lg cursor-pointer whitespace-nowrap"
                    style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                    {{ $globalSection?->content['buttonText'] ?? 'Book Strategy Session' }}
                </button>
                <a href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer"
                    class="px-6 py-3.5 sm:py-4 rounded-[6px] bg-white border border-[#DCD6CC] text-[#1C1B1A] hover:bg-[#FAF8F5] font-inter font-medium text-sm transition-all duration-300 cursor-pointer whitespace-nowrap">
                    WhatsApp Advisory
                </a>
            </div>
        </div>
    </div>
</section>
