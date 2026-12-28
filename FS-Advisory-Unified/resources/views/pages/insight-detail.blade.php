@extends('layouts.app')

@section('content')

@php
    $heroContent = $hero['content'] ?? $hero ?? [];
    $contentData = $contentBlock['content'] ?? $contentBlock ?? [];

    $heroImgUrl = $heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? 'insight_hero.webp');
    $cleanHeroImg = ltrim($heroImgUrl, '/');
    $heroImgSrc = str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg);

    $pageTitle = $page->page_name ?: $page->title;
    $heroTitle = $heroContent['title'] ?? ($heroContent['heading'] ?? $pageTitle);
    $heroSubtitle = $heroContent['subtitle'] ?? ($heroContent['category'] ?? 'MARKET OUTLOOK');
    $heroBody = $heroContent['body'] ?? '';
    $readTime = $heroContent['read_time'] ?? '5 MIN READ';
    $publishedDate = $heroContent['published_date'] ?? ($page->created_at ? $page->created_at->format('F Y') : 'October 2024');
    $authorName = $page->author ?: 'Faraz Shafi';

    $primaryBtnText = $heroContent['buttonText'] ?? 'BOOK STRATEGY SESSION';
    $primaryBtnUrl = $heroContent['buttonUrl'] ?? '#booking-modal';
    $secondaryBtnText = $heroContent['secondaryButtonText'] ?? 'EXPLORE ALL INSIGHTS';
    $secondaryBtnUrl = $heroContent['secondaryButtonUrl'] ?? '/insights';

    $contentHeading = $contentData['title'] ?? ($contentData['heading'] ?? 'Executive Analysis & Market Overview');
    $contentSubtitle = $contentData['subtitle'] ?? 'IN-DEPTH RESEARCH SCOPE';
    $contentHtml = $contentData['body'] ?? '';
@endphp

<!-- 1. LUXURY HERO SHOWCASE SECTION -->
<section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <!-- Background / Right Image Container -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img
            src="{{ $heroImgSrc }}"
            alt="{{ \App\Providers\AppServiceProvider::imgAlt($heroImgSrc) }}"
            class="w-full h-full object-cover object-center"
            onerror="this.src='{{ asset('insight_hero.webp') }}'"
         width="1600" height="900">
        <!-- Right Arrow Accent Drop Shadow -->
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
                <a href="{{ route('insights') }}" class="hover:text-[#BFA16A] transition-colors">Market Insights</a>
                <span>/</span>
                <span class="text-[#BFA16A] font-semibold truncate">{{ $pageTitle }}</span>
            </nav>

            <div class="space-y-4">
                <!-- Category Badge -->
                <div class="flex items-center gap-3">
                    <span class="font-inter font-semibold text-xs tracking-[0.2em] text-[#C5A47E] uppercase">
                        {{ $heroSubtitle }}
                    </span>
                    <span class="w-1 h-1 rounded-full bg-[#C5A47E]"></span>
                    <span class="font-inter text-xs text-[#858585] tracking-wider uppercase font-medium">
                        {{ $readTime }}
                    </span>
                    <span class="w-1 h-1 rounded-full bg-[#C5A47E]"></span>
                    <span class="font-inter text-xs text-[#858585] tracking-wider uppercase font-medium">
                        {{ $publishedDate }}
                    </span>
                </div>

                <!-- Hero Headline -->
                <h1 class="font-cinzel font-normal text-3xl sm:text-4xl lg:text-[44px] leading-[1.15] text-[#1C1B1A] uppercase">
                    {{ $heroTitle }}
                </h1>

                <!-- Author & Last Updated Date -->
                @php
                    $lastUpdatedDisplay = $page->updated_at ? $page->updated_at->format('F j, Y') : $publishedDate;
                @endphp
                <div class="flex flex-wrap items-center gap-2 text-xs text-[#6F6B64] font-inter">
                    <span>By</span>
                    <strong class="text-[#1C1B1A] font-semibold">{{ $authorName }}</strong>
                    <span class="w-1 h-1 rounded-full bg-[#C5A47E]"></span>
                    <span>Last updated: <strong class="text-[#1C1B1A] font-medium">{{ $lastUpdatedDisplay }}</strong></span>
                </div>
            </div>

            <!-- Description -->
            @if(!empty(trim(strip_tags($heroBody))))
                <div class="font-inter font-light text-base sm:text-[17px] text-[#4A4843] leading-relaxed max-w-xl [&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0">
                    {!! str_contains($heroBody, '<') ? $heroBody : '<p>' . e($heroBody) . '</p>' !!}
                </div>
            @endif

            <!-- Action Buttons -->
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

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'after:hero'])

<!-- 2. MAIN CONTENT & STRATEGIC DETAILS SECTION -->
<section class="w-full bg-white py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        <div class="insight-detail-container">
            
            <!-- Left / Main Column (Takes full remaining space) -->
            <div class="insight-detail-main-col space-y-8">
                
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
                    <div class="insight-rich-content font-inter text-[#4A4843] text-base leading-relaxed space-y-6">
                        {!! $contentHtml !!}
                    </div>
                @else
                    <!-- Elegant Default Content Fallback -->
                    <div class="space-y-6 font-inter text-[#4A4843] leading-relaxed text-base">
                        <p class="text-lg font-light text-[#1C1B1A] leading-relaxed">
                            Dubai’s prime real estate sector continues to establish new benchmarks for international capital inflows, driven by structural economic reforms, 10-year Golden Visa legislation, and sustained demand from family offices and ultra-high-net-worth investors across Europe, Asia, and North America.
                        </p>
                        <p>
                            At <strong>FS Real Estate Advisory</strong>, our dedicated research team provides institutional-grade intelligence and granular neighborhood-level valuations to ensure our clients capture asymmetric upside while mitigating transaction risk.
                        </p>

                        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-6 sm:p-8 space-y-4 my-8">
                            <h3 class="font-playfair text-xl font-medium text-[#1C1B1A]">Key Strategic Takeaways:</h3>
                            <ul class="space-y-3 text-sm text-[#4A4843]">
                                <li class="flex items-start gap-3">
                                    <span class="text-[#BFA16A] text-lg font-bold leading-none mt-0.5">•</span>
                                    <span><strong>Sustained Capital Growth:</strong> Prime waterfront and master-planned golf communities outpace broader global luxury real estate indices.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="text-[#BFA16A] text-lg font-bold leading-none mt-0.5">•</span>
                                    <span><strong>Attractive Payment Structuring:</strong> Flexible post-handover payment terms continue to optimize capital allocation for discerning portfolio builders.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="text-[#BFA16A] text-lg font-bold leading-none mt-0.5">•</span>
                                    <span><strong>Regulatory Security:</strong> Direct escrow protections governed by RERA and the Dubai Land Department provide unrivaled buyer transparency.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Bottom Consultation Banner Block -->
                <div class="pt-8 border-t border-[#EAE6DF] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h4 class="font-playfair text-xl text-[#1C1B1A]">Looking for personalized market advisory?</h4>
                        <p class="text-xs text-[#858585] mt-1 font-inter">Book a private, 30-minute consultation with our senior advisory research team.</p>
                    </div>
                    <button type="button" onclick="window.openBookingModal()"
                        class="px-7 py-3.5 rounded-[6px] bg-[#BFA16A] hover:bg-[#a88d58] text-white text-xs font-inter tracking-[0.15em] font-medium uppercase transition-all duration-300 shrink-0 cursor-pointer shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        BOOK CONSULTATION
                    </button>
                </div>

            </div>

            <!-- Right Column / Sticky Fixed Sidebar with Consultation Form -->
            <div class="insight-detail-sidebar-col space-y-6">
                
                <!-- Fixed Sticky Consultation Form Card -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 space-y-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)]">
                    
                    <div class="space-y-2 border-b border-[#EAE6DF] pb-5">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] uppercase inline-block">
                            Confidential Inquiry
                        </span>
                        <h3 class="font-playfair text-xl sm:text-[22px] font-normal text-[#1C1B1A] leading-snug">
                            Consult On This Report
                        </h3>
                        <p class="text-xs text-[#6F6B64] font-inter leading-relaxed">
                            Speak directly with senior FS advisors regarding this market research report and upcoming off-plan allocations.
                        </p>
                    </div>

                    <!-- Interactive Form -->
                    <form id="insightDetailSidebarForm" class="space-y-5">
                        @csrf
                        <input type="hidden" name="source" value="Insight Article: {{ $pageTitle }}">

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
                                    placeholder="52 447 4422"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] placeholder-[#A5A096] focus:outline-none focus:border-[#BFA16A] transition-colors shadow-2xs"
                                >
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Investment Focus
                                </label>
                                <select
                                    name="interest"
                                    class="w-full bg-white border border-[#D8CEBE] rounded-[6px] px-4 py-3 text-[13px] text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] transition-colors cursor-pointer shadow-2xs"
                                >
                                    <option value="{{ $heroSubtitle }} Research" selected>{{ $heroSubtitle }} (Report Focus)</option>
                                    <option value="Off-Plan High Yield">Off-Plan High Yield Allocations</option>
                                    <option value="Prime Luxury Villas">Prime Luxury Villas &amp; Mansions</option>
                                    <option value="Golden Visa Advisory">UAE Golden Visa Investment</option>
                                    <option value="Commercial & Office Assets">Commercial Real Estate</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-[#3D3A37] mb-2">
                                    Questions or Requirements (Optional)
                                </label>
                                <textarea
                                    name="message"
                                    rows="3"
                                    placeholder="Share your budget range, target areas, or specific investment inquiries..."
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
                                    <span>Request Market Consultation</span>
                                </button>
                            </div>
                        </div>

                        <!-- Form Success Feedback Message -->
                        <div id="sidebarFormSuccess" class="hidden p-4 rounded-[6px] bg-[#E8F5E9] border border-[#C8E6C9] text-[#2E7D32] text-xs font-inter text-center space-y-1">
                            <div class="flex items-center justify-center gap-1.5 font-semibold">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Inquiry Received</span>
                            </div>
                            <p>Our senior real estate advisory desk will contact you within 24 hours.</p>
                        </div>
                    </form>

                </div>

                <!-- Recent Market Reports & Articles Card -->
                @if(isset($recentInsights) && $recentInsights->count() > 0)
                    <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 space-y-4 shadow-sm">
                        <div class="border-b border-[#EAE6DF] pb-3 flex items-center justify-between">
                            <h4 class="font-playfair text-lg text-[#1C1B1A]">Other Market Reports</h4>
                            <a href="{{ route('insights') }}" class="text-[11px] font-inter font-medium text-[#BFA16A] hover:underline uppercase tracking-wider">
                                View All
                            </a>
                        </div>
                        <ul class="space-y-3">
                            @foreach($recentInsights as $otherItem)
                                <li>
                                    <a href="{{ url('/insights/' . $otherItem->slug) }}" class="group flex items-start gap-3 text-xs font-inter text-[#4A4843] hover:text-[#BFA16A] transition-colors">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#BFA16A] mt-1.5 flex-shrink-0 group-hover:scale-125 transition-transform"></span>
                                        <span class="leading-relaxed font-medium group-hover:underline">
                                            {{ $otherItem->page_name ?: $otherItem->title }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Direct Private WhatsApp Advisory Card -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-6 text-center space-y-3 shadow-2xs">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-[#8C877F] block">Direct Executive Desk</span>
                    <h5 class="font-playfair text-base text-[#1C1B1A]">Prefer Immediate WhatsApp Communication?</h5>
                    <p class="text-xs text-[#6F6B64] font-inter leading-relaxed">
                        Connect with our Managing Director &amp; Senior Advisory Desk via encrypted WhatsApp.
                    </p>
                    <a
                        href="https://wa.me/971524474422?text={{ urlencode('Hello FS Advisory, I am inquiring regarding your market report: ' . $pageTitle) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-[6px] bg-[#25D366] hover:bg-[#20BD5A] text-white text-xs font-inter font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition-all duration-300"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>Direct WhatsApp</span>
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

<!-- Page-Specific FAQs Accordion (Always above footer, below all other sections) -->
@include('partials.page_faqs')

<style>
    /* 2-Column Responsive Layout with Sticky Sidebar */
    .insight-detail-container {
        display: flex;
        gap: 48px;
        align-items: flex-start;
        width: 100%;
    }
    .insight-detail-main-col {
        flex: 1 1 0%;
        min-width: 0;
        width: 100%;
    }
    .insight-detail-sidebar-col {
        width: 400px;
        min-width: 400px;
        max-width: 400px;
        flex-shrink: 0;
        position: -webkit-sticky;
        position: sticky;
        top: 96px;
        align-self: flex-start;
        z-index: 10;
    }
    @media (max-width: 1100px) {
        .insight-detail-container {
            flex-direction: column;
            gap: 40px;
        }
        .insight-detail-sidebar-col {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            position: static !important;
        }
    }

    /* Luxury Rich Content Styles */
    .insight-rich-content {
        font-family: 'Inter', sans-serif;
        color: #383531;
        font-size: 16px;
        line-height: 1.8;
    }
    .insight-rich-content h2 {
        font-family: 'Cinzel', serif;
        font-size: 1.75rem;
        color: #1C1B1A;
        margin-top: 2.25rem;
        margin-bottom: 1rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .insight-rich-content h3 {
        font-family: 'Cinzel', serif;
        font-size: 1.35rem;
        color: #9E7B3B;
        margin-top: 1.75rem;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }
    .insight-rich-content h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1C1B1A;
        margin-top: 1.25rem;
        margin-bottom: 0.5rem;
    }
    .insight-rich-content p {
        margin-bottom: 1.35rem;
        line-height: 1.8;
    }
    .insight-rich-content ul, .insight-rich-content ol {
        margin-left: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .insight-rich-content ul {
        list-style-type: disc;
    }
    .insight-rich-content ol {
        list-style-type: decimal;
    }
    .insight-rich-content li {
        margin-bottom: 0.6rem;
    }
    .insight-rich-content blockquote {
        border-left: 3px solid #C5A47E;
        background-color: #FAF8F5;
        padding: 1.2rem 1.6rem;
        font-style: italic;
        margin: 1.75rem 0;
        border-radius: 0 8px 8px 0;
        color: #4A4843;
    }
    .insight-rich-content img {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        margin: 1.75rem 0;
        max-width: 100%;
        height: auto;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarForm = document.getElementById('insightDetailSidebarForm');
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
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                window.location.href = "{{ route('thank-you') }}";
            } catch (err) {
                console.error('Submission error:', err);
                window.location.href = "{{ route('thank-you') }}";
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            }
        });
    });
</script>

@php
    $at = chr(64);
    $slug = ltrim((string) ($page->slug ?? ''), '/');
    $exact14Schemas = [
        'dubai-property-market-in-2027' => [
            'headline' => 'Dubai Property Market Forecast 2027: Buy Now or Wait?',
            'description' => 'Dubai property market forecast 2027 explained: Forecasts about prices, supply and rates, and whether to buy now or wait.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1797596284_dubai-property-market-forecast-2027.jpg'],
            'datePublished' => '2026-12-18T12:21:53.000000+00:00',
            'dateModified' => '2026-12-18T12:21:53.000000+00:00',
        ],
        'aldar-vs-modon-vs-eagle-hills-2027' => [
            'headline' => 'Aldar vs Modon vs Eagle Hills in 2027: Which to Choose',
            'description' => 'Aldar, Modon or Eagle Hills in 2027? Compare prices, payment plans, locations and delivery records, and choose the right Abu Dhabi developer.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796900422_7a72c374-9fbc-4bec-ba2e-8e0df7514913.webp'],
            'datePublished' => '2026-12-10T11:00:22.000000+00:00',
            'dateModified' => '2026-12-10T11:00:22.000000+00:00',
        ],
        'best-areas-to-buy-property-in-dubai-in-2027' => [
            'headline' => 'Best Areas to Buy Property in Dubai in 2027: A Practical Guide for Investors',
            'description' => 'Looking for the best areas to buy property in Dubai in 2027? Compare prices, rental yields and risks across top communities before you invest.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796970581_best-areas-to-buy-property-in-dubai-in-2027.webp'],
            'datePublished' => '2026-12-11T06:35:26.000000+00:00',
            'dateModified' => '2026-12-11T06:35:26.000000+00:00',
        ],
        'buying-property-in-abu-dhabi-for-foreigners' => [
            'headline' => 'Buying Property in Abu Dhabi for Foreigners: Freehold Zones, Costs and Steps (2027)',
            'description' => 'Buying property in Abu Dhabi for foreigners made simple: freehold zones, step-by-step process, registration costs and the AED 2 million Golden Visa.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1797326250_buying-property-in-abu-dhabi-for-foreigners.jpg'],
            'datePublished' => '2026-12-15T09:17:30.000000+00:00',
            'dateModified' => '2026-12-15T09:17:30.000000+00:00',
        ],
        'dubai-property-market-outlook-2027' => [
            'headline' => 'Dubai Property Market Outlook 2027 for Buyers: Prices, Supply and Whether to Buy',
            'description' => 'Dubai property market outlook 2027 for buyers: 2026 sales recap, supply, labelled price forecasts, off-plan vs ready, costs, risks and who should buy.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1797321417_dubai-property-market-outlook-2027-for-buyers.webp'],
            'datePublished' => '2026-12-15T07:57:22.000000+00:00',
            'dateModified' => '2026-12-15T07:57:22.000000+00:00',
        ],
        'golden-visa-through-dubai-property-in-2027-the-aed-2-million-rule' => [
            'headline' => 'Golden Visa Through Dubai Property in 2027: The AED 2 Million Rule',
            'description' => 'Golden Visa through Dubai property in 2027: the AED 2 million threshold, mortgage and off-plan rules, fees and family sponsorship, explained.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796284123_golden-visa-through-dubai-property-in-2027-the-aed-2-million-rule.webp'],
            'datePublished' => '2026-12-04T14:28:31.000000+00:00',
            'dateModified' => '2026-12-04T14:28:31.000000+00:00',
        ],
        'how-long-to-sell-property-in-dubai-2027' => [
            'headline' => 'How Long Does It Take to Sell Property in Dubai in 2027?',
            'description' => 'How long does it take to sell property in Dubai in 2027? Week by week timelines for cash and mortgaged sales, fees, Form F and the trustee transfer.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796902364_7c1361f6-8474-41cc-9f77-a53109dfba34.webp'],
            'datePublished' => '2026-12-10T11:32:44.000000+00:00',
            'dateModified' => '2026-12-10T11:32:44.000000+00:00',
        ],
        'how-to-get-a-mortgage-in-dubai-in-2027' => [
            'headline' => 'How to Get a Mortgage in Dubai in 2027: Can You Borrow, How Much and What It Costs',
            'description' => 'How to get a mortgage in Dubai in 2027: how much you can borrow, what it costs, rules for non-residents and off-plan buyers, and the steps to approval.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796968479_how-to-get-a-mortgage-in-dubai-in-2027.webp'],
            'datePublished' => '2026-12-11T05:54:39.000000+00:00',
            'dateModified' => '2026-12-11T05:54:39.000000+00:00',
        ],
        'how-to-sell-property-in-dubai-in-2027' => [
            'headline' => 'How to Sell Property in Dubai in 2027',
            'description' => 'Selling a property in Dubai in 2027 is a clear process once you know the order of events, the costs, and the documents.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796883869_9f1ce9c0-5007-441d-9319-764fc69a.jpg'],
            'datePublished' => '2026-12-10T06:24:29.000000+00:00',
            'dateModified' => '2026-12-10T06:24:29.000000+00:00',
        ],
        'off-plan-vs-ready-property-in-dubai-2027-which-should-you-buy' => [
            'headline' => 'Off-Plan vs Ready Property in Dubai 2027: Which Should You Buy?',
            'description' => 'Off-plan or ready in Dubai in 2027? Prices, payment plans, rental income, delay risk and resale, compared so you can choose by your goal and timeline.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796282368_off-plan-vs-ready-property-in-dubai-2027-which-should-you-buy.webp'],
            'datePublished' => '2026-12-03T07:20:22.000000+00:00',
            'dateModified' => '2026-12-03T07:20:22.000000+00:00',
        ],
        'property-management-dubai-costs-and-services' => [
            'headline' => 'Property Management Dubai Costs and Services: What You Pay and What You Get',
            'description' => 'Property management Dubai costs explained: management fees, tenant placement, renewals, Ejari and maintenance, plus what to check before you sign.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1797229972_sa-31-1024x576.webp'],
            'datePublished' => '2026-12-14T06:32:52.000000+00:00',
            'dateModified' => '2026-12-14T06:32:52.000000+00:00',
        ],
        'rent-vs-buy-in-dubai-2027' => [
            'headline' => 'Rent vs Buy in Dubai 2027: Which Is Better?',
            'description' => 'Rent vs buy Dubai 2027: compare real costs, mortgage rates, rental yields and break-even years to decide whether renting or buying suits you.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796968999_rent-vs-buy-in-dubai-2027-which-is-better.webp'],
            'datePublished' => '2026-12-11T06:03:19.000000+00:00',
            'dateModified' => '2026-12-11T06:03:19.000000+00:00',
        ],
        'the-full-cost-of-buying-property-in-dubai-in-2027' => [
            'headline' => 'The Full Cost of Buying Property in Dubai in 2027',
            'description' => 'Buying property in Dubai in 2027? The price is not the total. Every fee, DLD 4 percent, trustee, agency and mortgage, with two worked examples.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796281413_the-full-cost-of-buying-property-in-dubai-in-2027.webp'],
            'datePublished' => '2026-12-03T07:03:33.000000+00:00',
            'dateModified' => '2026-12-03T07:03:33.000000+00:00',
        ],
        'villa-vs-apartment-dubai-2027' => [
            'headline' => 'Villa vs Apartment in Dubai in 2027: Investment Guide',
            'description' => 'Villa vs apartment in Dubai in 2027? Compare prices, yields, service charges and resale with Q3 2026 figures, and choose the right property for your budget.',
            'image' => ['https://fsadvisory.ae/uploads/hero/1796898124_35d9a54c-bfaf-4cd3-ba46-09ccb8a5259a.webp'],
            'datePublished' => '2026-12-10T10:22:04.000000+00:00',
            'dateModified' => '2026-12-10T10:22:04.000000+00:00',
        ],
    ];

    $matched = $exact14Schemas[$slug] ?? null;
    $blogUrl = $matched ? ('https://fsadvisory.ae/insights/' . $slug) : url('/insights/' . $slug);

    if ($matched) {
        $isoPublished = $matched['datePublished'];
        $isoModified = $matched['dateModified'];
        $schemaHeadline = $matched['headline'];
        $schemaDesc = $matched['description'];
        $schemaImages = $matched['image'];
    } else {
        try {
            $isoPublished = !empty($heroContent['published_date'])
                ? \Carbon\Carbon::parse($heroContent['published_date'])->toIso8601String()
                : ($page->created_at ? $page->created_at->toIso8601String() : now()->toIso8601String());
        } catch (\Throwable $e) {
            $isoPublished = $page->created_at ? $page->created_at->toIso8601String() : now()->toIso8601String();
        }
        $isoModified = $page->updated_at ? $page->updated_at->toIso8601String() : $isoPublished;
        $schemaHeadline = $heroTitle;
        $schemaDesc = trim(strip_tags($page->meta_description ?: ($heroBody ?: $heroTitle)));
        $schemaImages = !empty($heroImgSrc) ? [$heroImgSrc] : [];
    }

    $blogSchema = [
        $at . 'context' => 'https://schema.org',
        $at . 'type' => 'Article',
        $at . 'id' => $blogUrl . '#article',
        'headline' => $schemaHeadline,
        'description' => $schemaDesc,
    ];
    if (!empty($schemaImages)) {
        $blogSchema['image'] = $schemaImages;
    }
    $blogSchema['datePublished'] = $isoPublished;
    $blogSchema['dateModified'] = $isoModified;
    $blogSchema['author'] = [
        $at . 'type' => 'Person',
        'name' => $authorName,
        'jobTitle' => 'Founder and Managing Director',
        'worksFor' => [
            $at . 'id' => 'https://fsadvisory.ae/#organization',
        ],
    ];
    $blogSchema['publisher'] = [
        $at . 'id' => 'https://fsadvisory.ae/#organization',
    ];
    $blogSchema['mainEntityOfPage'] = [
        $at . 'type' => 'WebPage',
        $at . 'id' => $blogUrl,
    ];
    $blogSchema['inLanguage'] = 'en';
    $blogSchema['isPartOf'] = [
        $at . 'id' => 'https://fsadvisory.ae/#website',
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

@endsection
