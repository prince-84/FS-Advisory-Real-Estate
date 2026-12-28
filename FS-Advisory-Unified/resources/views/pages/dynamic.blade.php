@extends('layouts.app')

@section('content')

@php
    $heroContent = $hero['content'] ?? $hero ?? [];
    $pageTitle = $page->page_name ?: $page->title;
    $heroTitle = $heroContent['heading'] ?? ($heroContent['title'] ?? $pageTitle);
    $heroSubtitle = $heroContent['subtitle'] ?? 'EXCLUSIVE REAL ESTATE ADVISORY';
    $heroBody = $heroContent['body'] ?? 'Strategic, independent property advisory and market intelligence across Dubai and the UAE.';

    $heroImgUrl = $heroContent['image'] ?? ($heroContent['images'][0]['url'] ?? 'servicehero.webp');
    $cleanHeroImg = ltrim($heroImgUrl, '/');
    $heroImgSrc = str_starts_with($heroImgUrl, 'http') ? $heroImgUrl : asset($cleanHeroImg ?: 'servicehero.webp');

    $primaryBtnText = $heroContent['buttonText'] ?? 'BOOK STRATEGY SESSION';
    $primaryBtnUrl = $heroContent['buttonUrl'] ?? '#booking-modal';
    $secondaryBtnText = $heroContent['secondaryButtonText'] ?? 'EXPLORE OPPORTUNITIES';
    $secondaryBtnUrl = $heroContent['secondaryButtonUrl'] ?? '/opportunities';
@endphp

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:HeroSection'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:hero'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:serv-hero'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:LegalHeaderSection'])

<!-- 1. LUXURY HERO SHOWCASE SECTION (MATCHING FIXED PAGES) -->
<section class="relative w-full min-h-[85vh] flex items-center overflow-hidden bg-[#F9F7F2]">
    <!-- Background / Right Image Container -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        <!-- Smooth Left Gradient Overlay -->
        <div class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2"></div>
        <img
            src="{{ $heroImgSrc }}"
            alt="{{ \App\Providers\AppServiceProvider::imgAlt($heroImgSrc) }}"
            class="w-full h-full object-cover object-center"
            onerror="this.src='{{ asset('servicehero.webp') }}'"
         width="1600" height="900">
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
                <span class="text-[#858585]">Advisory</span>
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

<!-- 2. DYNAMIC CONTENT SECTION (IF PRESENT) -->
@php
    $displayBlocks = [];
    if (isset($contentBlocks) && count($contentBlocks) > 0) {
        foreach ($contentBlocks as $cb) {
            $isFaq = ($cb->type === 'FaqSection' || $cb->section_key === 'FaqSection' || stripos($cb->section_key, 'faq') !== false || stripos($cb->type, 'faq') !== false);
            $isHero = ($cb->type === 'HeroSection' || stripos($cb->type, 'hero') !== false || stripos($cb->section_key, 'hero') !== false);
            if ($isFaq || $isHero) {
                continue;
            }
            $c = $cb->content ?? [];
            if (!empty($c['body']) || !empty($c['items']) || !empty($c['images'])) {
                $displayBlocks[] = $c;
            }
        }
    } elseif (!empty($blocks)) {
        foreach ($blocks as $k => $b) {
            $isFaq = ($k === 'FaqSection' || stripos($k, 'faq') !== false);
            $isHero = ($k === 'hero' || $k === 'dynamic-hero' || stripos($k, 'hero') !== false);
            if ($isFaq || $isHero) {
                continue;
            }
            if (!empty($b['body']) || !empty($b['items']) || !empty($b['images'])) {
                $displayBlocks[] = $b;
            }
        }
    }
@endphp

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FullContentSection'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:serv-content'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:LegalContentSection'])

@if(count($displayBlocks) > 0)
<section class="w-full bg-white py-16 lg:py-24">
    <div class="max-w-[1240px] mx-auto px-6 sm:px-10 lg:px-16 space-y-12">
        @foreach($displayBlocks as $block)
            <div class="space-y-6 prose prose-neutral max-w-none">
                @if(!empty($block['title']) && $block['title'] !== $heroTitle)
                    <h2 class="font-playfair text-2xl sm:text-3xl font-medium text-[#1C1B1A]">
                        {{ $block['title'] }}
                    </h2>
                @endif

                @if(!empty($block['subtitle']) && $block['subtitle'] !== $heroSubtitle)
                    <h3 class="font-poppins text-xs sm:text-sm font-semibold tracking-wider text-[#BFA16A] uppercase">
                        {{ $block['subtitle'] }}
                    </h3>
                @endif

                @if(!empty($block['body']))
                    <div class="rich-text-content max-w-none font-poppins text-sm sm:text-base text-[#4A4843] leading-relaxed space-y-4">
                        {!! str_contains($block['body'], '<') ? $block['body'] : nl2br(e($block['body'])) !!}
                    </div>
                @endif

                @if(!empty($block['items']) && is_array($block['items']))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                        @foreach($block['items'] as $item)
                            <div class="p-6 rounded-xl bg-[#F9F7F2] border border-[#E8E4DC] space-y-2">
                                <h4 class="font-poppins font-semibold text-base text-[#1C1B1A]">{{ $item['label'] ?? ($item['title'] ?? '') }}</h4>
                                <p class="font-poppins text-xs sm:text-sm text-[#666461] leading-relaxed">{{ $item['value'] ?? ($item['text'] ?? ($item['desc'] ?? '')) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(!empty($block['images']) && is_array($block['images']))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                        @foreach($block['images'] as $img)
                            <div class="rounded-xl overflow-hidden border border-[#E8E4DC]">
                                <img src="{{ asset($img['url'] ?? '') }}" alt="{{ \App\Providers\AppServiceProvider::imgAlt(asset($img['url'] ?? '')) }}" class="w-full h-auto object-cover" width="800" height="600" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endif

@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'before:FaqSection'])
@include('partials.global_sections.render', ['selectedSections' => $page->global_sections ?? [], 'slot' => 'bottom'])

<!-- 3. Page-Specific FAQs Accordion (Always above footer, below all other sections) -->
@include('partials.page_faqs')

@endsection
