@extends('admin.layout')

@php
    $isEdit = !empty($section->id);
    $actionUrl = $isEdit ? route('admin.global-sections.update', $section->id) : route('admin.global-sections.store');
    
    // Screenshot URL
    $hasExistingScreenshot = !empty($section->screenshot);
    $existingScreenshot = $hasExistingScreenshot ? (str_starts_with($section->screenshot, 'http') ? $section->screenshot : asset(ltrim($section->screenshot, '/'))) : '';

    // Effective Content values
    $secContent = $content ?? ($section->effective_content ?? []);
    $headingVal = old('heading', $secContent['heading'] ?? ($secContent['title'] ?? ''));
    $subtitleVal = old('subtitle', $secContent['subtitle'] ?? '');
    $bodyVal = old('body', $secContent['body'] ?? '');
    $btnTextVal = old('buttonText', $secContent['buttonText'] ?? '');
    $btnUrlVal = old('buttonUrl', $secContent['buttonUrl'] ?? '');
    $secBtnTextVal = old('secondaryButtonText', $secContent['secondaryButtonText'] ?? '');
    $secBtnUrlVal = old('secondaryButtonUrl', $secContent['secondaryButtonUrl'] ?? '');
    $imageVal = old('image', $secContent['image'] ?? '');
    $hasSectionImage = !empty($imageVal);
    $sectionImageUrl = $hasSectionImage ? (str_starts_with($imageVal, 'http') ? $imageVal : asset(ltrim($imageVal, '/'))) : '';

    $itemsList = old('items', $secContent['items'] ?? []);
    if (!is_array($itemsList)) {
        $itemsList = [];
    }

    // Determine relevant features/tabs dynamically per section type
    $secKey = strtolower(trim((string) ($section->section_key ?? '')));
    $secName = strtolower(trim((string) ($section->name ?? '')));
    $target = $secKey . ' ' . $secName;

    $isStats = str_contains($target, 'stat') || str_contains($target, 'counter') || str_contains($target, 'track');
    $isOffplan = str_contains($target, 'offplan') || str_contains($target, 'off-plan');
    $isConsultation = str_contains($target, 'consultation') || str_contains($target, 'banner');
    $isPlatform = str_contains($target, 'platform');
    $isWhoWeAre = str_contains($target, 'whoweare') || str_contains($target, 'who we are');
    $isValues = str_contains($target, 'value');
    $isMarkets = str_contains($target, 'market') || str_contains($target, 'city');
    $isFramework = str_contains($target, 'framework') || str_contains($target, 'process');
    $isClients = str_contains($target, 'who we work') || str_contains($target, 'client');
    $isDisciplines = str_contains($target, 'discipline');
    $isFeatures = str_contains($target, 'feature');
    $isCategories = str_contains($target, 'categor') || str_contains($target, 'explore');
    $isReviews = str_contains($target, 'review') || str_contains($target, 'testimonial');
    $isFaqs = str_contains($target, 'faq') || str_contains($target, 'question');
    $isOpps = str_contains($target, 'opportunit') && !$isCategories && !$isPlatform && !$isFeatures;
    $isHero = str_contains($target, 'hero');

    // Configure which tabs are necessary
    $showContentTab = false;
    $showButtonsTab = false;
    $showRepeaterTab = false;
    $showBody = true;
    $showImage = false;
    $repeaterLabel = 'Repeated Items / Cards';
    $contentTabLabel = 'Content & Text';

    if ($isStats) {
        // Statistics counters ONLY have items
        $showContentTab = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Statistics Counters';
    } elseif ($isOffplan) {
        $showContentTab = true;
        $showBody = true;
        $showButtonsTab = false;
        $showRepeaterTab = false;
        $contentTabLabel = 'Section Copy & Guide';
    } elseif ($isConsultation) {
        $showContentTab = true;
        $showBody = true;
        $showButtonsTab = true;
        $showRepeaterTab = false;
        $contentTabLabel = 'Banner Text & Copy';
    } elseif ($isPlatform) {
        $showContentTab = true;
        $showBody = false;
        $showImage = true;
        $showButtonsTab = true;
        $showRepeaterTab = false;
        $contentTabLabel = 'Platform Showcase';
    } elseif ($isWhoWeAre) {
        $showContentTab = true;
        $showBody = true;
        $showImage = true;
        $showButtonsTab = true;
        $showRepeaterTab = true;
        $repeaterLabel = '3 Strategic Pillars';
        $contentTabLabel = 'Introduction & Story';
    } elseif ($isValues) {
        $showContentTab = true;
        $showBody = true;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Core Values (4 Cards)';
        $contentTabLabel = 'Section Header';
    } elseif ($isMarkets) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Market Locations';
        $contentTabLabel = 'Section Header';
    } elseif ($isFramework) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = '5 Framework Steps';
        $contentTabLabel = 'Framework Title';
    } elseif ($isClients) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Clientele Groups';
        $contentTabLabel = 'Section Title';
    } elseif ($isDisciplines) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Six Disciplines Grid';
        $contentTabLabel = 'Disciplines Header';
    } elseif ($isFeatures) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Platform Features';
        $contentTabLabel = 'Features Title';
    } elseif ($isCategories) {
        $showContentTab = true;
        $showBody = true;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Categories (3 Cards)';
        $contentTabLabel = 'Category Intro';
    } elseif ($isReviews) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Client Reviews Carousel';
        $contentTabLabel = 'Reviews Header';
    } elseif ($isFaqs) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = false;
        $showRepeaterTab = true;
        $repeaterLabel = 'Buyer FAQs Accordion';
        $contentTabLabel = 'FAQs Header';
    } elseif ($isOpps) {
        $showContentTab = true;
        $showBody = false;
        $showButtonsTab = true;
        $showRepeaterTab = true;
        $repeaterLabel = 'Featured Properties';
        $contentTabLabel = 'Section Header';
    } elseif ($isHero) {
        $showContentTab = true;
        $showBody = true;
        $showImage = true;
        $showButtonsTab = true;
        $showRepeaterTab = false;
        $contentTabLabel = 'Hero Banner & Media';
    } else {
        // Generic / New Section
        $showContentTab = true;
        $showBody = true;
        $showImage = true;
        $showButtonsTab = true;
        $showRepeaterTab = true;
        $repeaterLabel = 'Repeated Items / Cards';
        $contentTabLabel = 'Content & Text';
    }

    // Determine initial active tab
    $initialTab = 'tab-content';
    if (!$showContentTab && $showRepeaterTab) {
        $initialTab = 'tab-repeater';
    } elseif (!$showContentTab && $showButtonsTab) {
        $initialTab = 'tab-buttons';
    }

    // Total tabs count
    $activeTabsCount = ($showContentTab ? 1 : 0) + ($showButtonsTab ? 1 : 0) + ($showRepeaterTab ? 1 : 0);

    $availableBladeViews = [
        'partials.global_sections.home-hero' => 'Home - Hero Banner',
        'partials.global_sections.home-stats' => 'Home - Key Statistics Bar',
        'partials.global_sections.home-whoweare' => 'Home - Who We Are (3 Pillars)',
        'partials.global_sections.home-opportunities' => 'Home - Featured Opportunities',
        'partials.global_sections.home-offplan' => 'Home - Off-Plan Properties in Dubai',
        'partials.global_sections.home-reviews' => 'Home - Client Reviews Carousel',
        'partials.global_sections.home-faqs' => 'Home - Buyer FAQs Accordion',
        'partials.global_sections.about-hero' => 'About - Hero Banner',
        'partials.global_sections.about-stats' => 'About - Key Statistics Counter',
        'partials.global_sections.about-values' => 'About - Core Values (4 Cards)',
        'partials.global_sections.about-markets' => 'About - Global Markets (Dubai, Karachi, Miami)',
        'partials.global_sections.advisory-hero' => 'Advisory - Hero Banner',
        'partials.global_sections.advisory-framework' => 'Advisory - 5-Step Advisory Framework',
        'partials.global_sections.advisory-whoweworkwith' => 'Advisory - Who We Work With',
        'partials.global_sections.services-hero' => 'Services - Hero Banner',
        'partials.global_sections.services-disciplines' => 'Services - Six Disciplines Grid',
        'partials.global_sections.consultation-banner' => 'Services - Strategy Consultation Banner',
        'partials.global_sections.opportunities-hero' => 'Opportunities - Hero Banner',
        'partials.global_sections.opportunities-categories' => 'Opportunities - Explore Categories',
        'partials.global_sections.opportunities-platform' => 'Opportunities - Platform Showcase',
        'partials.global_sections.opportunities-features' => 'Opportunities - Platform Features',
        'partials.global_sections.insights-hero' => 'Insights - Hero Banner',
        'partials.global_sections.insights-cards' => 'Insights - Articles Grid',
    ];
@endphp

@section('title', ($isEdit ? 'Edit Section: ' . $section->name : 'Add New Global Section'))
@section('header_title', 'Sections / ' . ($isEdit ? 'Edit ' . $section->name : 'Add Global Section'))

@section('content')

<style>
    /* Summernote Lists & Bullets Display Guarantee */
    .note-editable ul,
    .note-editor .note-editable ul {
        list-style-type: disc !important;
        list-style-position: outside !important;
        padding-left: 2rem !important;
        margin-top: 10px !important;
        margin-bottom: 14px !important;
    }
    .note-editable ol,
    .note-editor .note-editable ol {
        list-style-type: decimal !important;
        list-style-position: outside !important;
        padding-left: 2rem !important;
        margin-top: 10px !important;
        margin-bottom: 14px !important;
    }
    .note-editable li,
    .note-editor .note-editable li {
        display: list-item !important;
        margin-bottom: 6px !important;
        line-height: 1.6 !important;
    }

    /* Tab switcher navigation */
    .section-tab-btn {
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 500;
        color: #666461;
        border-bottom: 2px solid transparent;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        background: transparent;
        border-top: none;
        border-left: none;
        border-right: none;
    }
    .section-tab-btn:hover {
        color: #1C1B1A;
        border-color: #DCD6CC;
    }
    .section-tab-btn.active {
        color: #9E7B3B;
        border-color: #BFA16A;
        font-weight: 600;
    }
    .tab-content-panel {
        display: none;
    }
    .tab-content-panel.active {
        display: block;
    }
</style>

<div style="max-width: 1050px; margin: 0 auto; width: 100%;">
    <form id="globalSectionForm" action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-16">
        @csrf

        <!-- Top Action Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.global-sections.index') }}" class="p-2 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:bg-[#FAF8F5] transition" title="Back to Global Sections">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">
                            {{ $isEdit ? 'Global Section' : 'New Global Section' }}
                        </span>
                        @if($isEdit && !empty($section->category))
                            <span class="text-xs text-[#8C877F] font-mono">{{ $section->category }}</span>
                        @endif
                    </div>
                    <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-0.5">
                        {{ $isEdit ? $section->name : 'Register Reusable Website Section' }}
                    </h2>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.global-sections.index') }}" class="px-4 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $isEdit ? 'Save Changes' : 'Create Global Section' }}</span>
                </button>
            </div>
        </div>

        @if (isset($errors) && $errors->any())
            <div class="p-4 rounded-[8px] bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                <p class="font-semibold">Please fix the following validation errors:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- CORE SECTION DETAILS & SCREENSHOT CARD (PROMINENT AT TOP)      -->
        <!-- ============================================================== -->
        <div class="bg-white border border-[#E8E4DC] rounded-[10px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
            <div class="border-b border-[#E8E4DC] pb-3 mb-5 flex items-center justify-between">
                <div>
                    <h3 class="font-playfair text-base font-normal text-[#1C1B1A]">Section Identity &amp; Visual Thumbnail</h3>
                    <p class="text-xs text-[#8C877F]">Section name and screenshot preview used in the CMS dynamic page builder.</p>
                </div>
                <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">Core Config</span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; align-items: start;">
                <!-- Left Column: Name, Category, Active -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Section Name / Title in CMS <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $section->name) }}"
                            required
                            placeholder="e.g. Home - Key Statistics Counter, Who We Are, Client Reviews"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                                Category
                            </label>
                            <select
                                name="category"
                                class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                            >
                                @php
                                    $catVal = old('category', $section->category ?: 'General');
                                @endphp
                                <option value="Home Page" {{ $catVal === 'Home Page' ? 'selected' : '' }}>Home Page</option>
                                <option value="About Page" {{ $catVal === 'About Page' ? 'selected' : '' }}>About Page</option>
                                <option value="Advisory" {{ $catVal === 'Advisory' ? 'selected' : '' }}>Advisory</option>
                                <option value="Services" {{ $catVal === 'Services' ? 'selected' : '' }}>Services</option>
                                <option value="Opportunities" {{ $catVal === 'Opportunities' ? 'selected' : '' }}>Opportunities</option>
                                <option value="Insights" {{ $catVal === 'Insights' ? 'selected' : '' }}>Insights</option>
                                <option value="General" {{ $catVal === 'General' ? 'selected' : '' }}>General</option>
                            </select>
                        </div>

                        <div class="flex items-center pt-6">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $section->is_active ?? true) ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#BFA16A]"></div>
                                <span class="ml-2 text-xs font-semibold text-[#1C1B1A]">Active in Builder</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Upload Screenshot Image
                        </label>
                        <input
                            type="file"
                            name="screenshot_file"
                            accept="image/*"
                            onchange="previewSectionScreenshot(this)"
                            class="w-full text-xs text-[#4B4845] file:mr-3 file:py-2 file:px-3 file:rounded-[6px] file:border file:border-[#DCD6CC] file:text-xs file:font-semibold file:bg-white file:text-[#4B4845] hover:file:bg-[#FAF8F5] file:cursor-pointer bg-white p-1 rounded-[8px] border border-[#DCD6CC]"
                        />
                    </div>
                </div>

                <!-- Right Column: Bounded Screenshot Thumbnail Live Preview -->
                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                        Card Selector Thumbnail Preview
                    </label>
                    <div style="width: 100%; height: 160px; max-height: 160px; border-radius: 8px; overflow: hidden; border: 1px dashed #DCD6CC; background: #FAF8F5; position: relative;">
                        <div id="noScreenshotPlaceholder" style="{{ $hasExistingScreenshot ? 'display: none;' : 'display: flex;' }}; flex-direction: column; align-items: center; justify-content: center; height: 100%; width: 100%; padding: 15px; text-align: center; color: #8C877F;">
                            <svg class="w-7 h-7 text-[#C0B9AF] mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-medium">No Image Uploaded</span>
                        </div>

                        <img
                            id="sectionScreenshotPreviewImg"
                            src="{{ $existingScreenshot }}"
                            alt="Screenshot Preview"
                            style="{{ $hasExistingScreenshot ? 'display: block;' : 'display: none;' }}; width: 100%; height: 100%; object-fit: cover; object-position: top;"
                        />
                    </div>
                    <span class="text-[10px] text-[#8C877F] block text-center mt-1 font-mono">Live thumbnail in Page Builder selector</span>
                </div>
            </div>

            <input type="hidden" name="screenshot" value="{{ $section->screenshot }}">
            <input type="hidden" name="section_key" value="{{ $section->section_key }}">
            <input type="hidden" name="blade_view" value="{{ $section->blade_view }}">
            <input type="hidden" name="order" value="{{ $section->order ?: 0 }}">
        </div>

        <!-- ============================================================== -->
        <!-- DYNAMIC RELEVANT TABS NAVIGATION (ONLY ESSENTIAL TABS SHOWN)   -->
        <!-- ============================================================== -->
        @if($activeTabsCount > 1)
            <div class="bg-white rounded-[10px] border border-[#E8E4DC] px-4 shadow-[0_2px_8px_rgba(0,0,0,0.02)] flex items-center gap-2 overflow-x-auto">
                @if($showContentTab)
                    <button type="button" class="section-tab-btn {{ $initialTab === 'tab-content' ? 'active' : '' }}" onclick="switchSectionTab('tab-content')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>{{ $contentTabLabel }}</span>
                    </button>
                @endif

                @if($showButtonsTab)
                    <button type="button" class="section-tab-btn {{ $initialTab === 'tab-buttons' ? 'active' : '' }}" onclick="switchSectionTab('tab-buttons')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        <span>Action Buttons (CTA)</span>
                    </button>
                @endif

                @if($showRepeaterTab)
                    <button type="button" class="section-tab-btn {{ $initialTab === 'tab-repeater' ? 'active' : '' }}" onclick="switchSectionTab('tab-repeater')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        <span>{{ $repeaterLabel }}</span>
                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA] ml-1">{{ count($itemsList) }}</span>
                    </button>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB 1: CONTENT & TEXT (ONLY WHEN RELEVANT TO THIS SECTION)     -->
        <!-- ============================================================== -->
        @if($showContentTab)
            <div id="tab-content" class="tab-content-panel {{ $initialTab === 'tab-content' ? 'active' : '' }} bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-playfair text-lg font-normal text-[#1C1B1A]">{{ $contentTabLabel }}</h3>
                        <p class="text-xs text-[#8C877F]">Edit the main heading and content for this section.</p>
                    </div>
                </div>

                <!-- Section Heading -->
                <div>
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                        Main Heading / Title
                    </label>
                    <input
                        type="text"
                        name="heading"
                        value="{{ $headingVal }}"
                        placeholder="e.g. {{ $headingVal ?: 'Enter section title' }}"
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    />
                </div>

                <!-- Subtitle (if applicable) -->
                @if(!$isMarkets && !$isFramework && !$isClients && !$isFeatures)
                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Subtitle / Eyebrow Tagline
                        </label>
                        <input
                            type="text"
                            name="subtitle"
                            value="{{ $subtitleVal }}"
                            placeholder="e.g. {{ $subtitleVal ?: 'OPTIONAL EYEBROW TAGLINE' }}"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                @endif

                <!-- Body Editor (WYSIWYG) -->
                @if($showBody)
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-semibold text-[#4B4845] uppercase tracking-wider">
                                Description / Rich Text Body
                            </label>
                            <span class="text-[10px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">
                                Summernote WYSIWYG
                            </span>
                        </div>
                        <textarea
                            id="sectionBodyEditor"
                            name="body"
                            rows="7"
                            class="summernote-editor w-full px-4 py-3 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >{{ $bodyVal }}</textarea>
                    </div>
                @endif

                <!-- Showcase / Hero Image (if applicable) -->
                @if($showImage)
                    <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-5 space-y-4">
                        <span class="text-xs font-bold text-[#1C1B1A] uppercase tracking-wider block">Section Side / Showcase Image</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                            <div>
                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                    Upload Image File
                                </label>
                                <input
                                    type="file"
                                    name="image_file"
                                    accept="image/*"
                                    onchange="previewShowcaseImage(this)"
                                    class="w-full text-xs text-[#4B4845] file:mr-2 file:py-1.5 file:px-3 file:rounded file:border file:border-[#DCD6CC] file:text-xs file:bg-white bg-white p-1 rounded border border-[#DCD6CC]"
                                />
                                <input
                                    type="text"
                                    name="image"
                                    id="imageTextInput"
                                    value="{{ $imageVal }}"
                                    placeholder="or image path e.g. whoweare.png"
                                    class="w-full px-3 py-1.5 mt-2 rounded border border-[#DCD6CC] text-xs text-[#1C1B1A] bg-white"
                                />
                            </div>
                            <div>
                                <div style="width: 100%; height: 120px; border-radius: 6px; overflow: hidden; border: 1px dashed #DCD6CC; background: #FFFFFF; display: flex; align-items: center; justify-content: center;">
                                    <img
                                        id="showcaseImagePreview"
                                        src="{{ $sectionImageUrl }}"
                                        alt="Showcase Preview"
                                        style="{{ $hasSectionImage ? 'display: block;' : 'display: none;' }}; width: 100%; height: 100%; object-fit: cover;"
                                    />
                                    <span id="noShowcasePlaceholder" style="{{ $hasSectionImage ? 'display: none;' : 'display: block;' }};" class="text-xs text-[#8C877F]">No image selected</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB 2: ACTION BUTTONS (ONLY WHEN RELEVANT TO THIS SECTION)     -->
        <!-- ============================================================== -->
        @if($showButtonsTab)
            <div id="tab-buttons" class="tab-content-panel {{ $initialTab === 'tab-buttons' ? 'active' : '' }} bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-playfair text-lg font-normal text-[#1C1B1A]">Call to Action (CTA) Buttons</h3>
                        <p class="text-xs text-[#8C877F]">Configure action button labels and destination links for this section.</p>
                    </div>
                </div>

                <!-- Primary Button Group -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-5 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#BFA16A] inline-block"></span>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#1C1B1A]">Primary Button</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                Button Text
                            </label>
                            <input
                                type="text"
                                name="buttonText"
                                value="{{ $btnTextVal }}"
                                placeholder="e.g. BOOK STRATEGY CALL"
                                class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                            />
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                Button Link / URL
                            </label>
                            <input
                                type="text"
                                name="buttonUrl"
                                value="{{ $btnUrlVal }}"
                                placeholder="e.g. #booking-modal, /contact, /opportunities"
                                class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                            />
                        </div>
                    </div>
                </div>

                <!-- Secondary Button Group (if applicable) -->
                @if($isConsultation || $isHero)
                    <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-5 space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#8C877F] inline-block"></span>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#1C1B1A]">Secondary Button</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                    Secondary Button Text
                                </label>
                                <input
                                    type="text"
                                    name="secondaryButtonText"
                                    value="{{ $secBtnTextVal }}"
                                    placeholder="e.g. WhatsApp Advisory"
                                    class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                />
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                    Secondary Button URL
                                </label>
                                <input
                                    type="text"
                                    name="secondaryButtonUrl"
                                    value="{{ $secBtnUrlVal }}"
                                    placeholder="e.g. https://wa.me/971524474422"
                                    class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                />
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB 3: REPEATER ITEMS (ONLY WHEN RELEVANT TO THIS SECTION)     -->
        <!-- ============================================================== -->
        @if($showRepeaterTab)
            <div id="tab-repeater" class="tab-content-panel {{ $initialTab === 'tab-repeater' ? 'active' : '' }} bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-playfair text-lg font-normal text-[#1C1B1A]">{{ $repeaterLabel }}</h3>
                        <p class="text-xs text-[#8C877F]">
                            @if($isStats)
                                Configure statistic numbers/figures and descriptive text labels.
                            @elseif($isMarkets)
                                Manage market locations (e.g. Dubai, Karachi, Miami) and city photos.
                            @elseif($isFramework)
                                Manage each step of the advisory framework with badge, title, and description.
                            @elseif($isFaqs)
                                Manage accordion questions and answers.
                            @else
                                Manage items, cards, or pillars for this section.
                            @endif
                        </p>
                    </div>
                    <button
                        type="button"
                        onclick="addRepeaterRow()"
                        class="px-4 py-2 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow transition cursor-pointer flex items-center gap-1.5 self-start sm:self-auto"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Add Item</span>
                    </button>
                </div>

                <!-- Dynamic Items Container -->
                <div id="repeaterRowsContainer" class="space-y-4">
                    @forelse($itemsList as $idx => $it)
                        @php
                            $itemTitle = $it['title'] ?? $it['figure'] ?? $it['label'] ?? '';
                            $itemSubtitle = $it['subtitle'] ?? $it['badge'] ?? '';
                            $itemText = $it['text'] ?? $it['description'] ?? $it['value'] ?? $it['answer'] ?? '';
                            $itemLink = $it['link'] ?? $it['url'] ?? '';
                            $itemImg = $it['image'] ?? $it['icon'] ?? '';
                            $hasItemImg = !empty($itemImg);
                            $itemImgUrl = $hasItemImg ? (str_starts_with($itemImg, 'http') ? $itemImg : asset(ltrim($itemImg, '/'))) : '';
                        @endphp
                        <div class="repeater-row border border-[#E8E4DC] rounded-[8px] bg-[#FAF8F5] p-5 space-y-3 transition" data-row-index="{{ $idx }}">
                            <div class="flex items-center justify-between border-b border-[#E8E4DC] pb-2">
                                <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Item #{{ $idx + 1 }}</span>
                                <button type="button" onclick="removeRepeaterRow(this)" class="text-xs text-red-500 hover:text-red-700 font-medium flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Remove</span>
                                </button>
                            </div>

                            @if($isStats)
                                <!-- Streamlined 2-Field Layout for Statistics Counters -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Statistic Figure / Number <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][title]"
                                            value="{{ $itemTitle }}"
                                            placeholder="e.g. 500+, AED 1.2B+, 100%, 10+"
                                            class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white font-mono"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Statistic Label / Description <span class="text-red-500">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][text]"
                                            value="{{ $itemText }}"
                                            placeholder="e.g. Families Advised, Transaction Value, Years of Experience"
                                            class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        />
                                    </div>
                                </div>
                            @elseif($isMarkets)
                                <!-- Streamlined Layout for Market Cards -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Market City &amp; Country
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][title]"
                                            value="{{ $itemTitle }}"
                                            placeholder="e.g. Dubai, UAE"
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            City Photo
                                        </label>
                                        <div class="flex items-center gap-2">
                                            @if($hasItemImg)
                                                <img src="{{ $itemImgUrl }}" alt="Market" class="w-10 h-10 rounded border border-[#DCD6CC] object-cover shrink-0">
                                            @endif
                                            <input
                                                type="file"
                                                name="items[{{ $idx }}][image_file]"
                                                accept="image/*"
                                                class="w-full text-[10px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-white bg-white p-1 rounded border border-[#DCD6CC]"
                                            />
                                        </div>
                                        <input type="hidden" name="items[{{ $idx }}][image]" value="{{ $itemImg }}" />
                                    </div>
                                </div>
                            @elseif($isFaqs)
                                <!-- Streamlined Layout for FAQs -->
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Question
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][title]"
                                            value="{{ $itemTitle }}"
                                            placeholder="e.g. Can foreign nationals purchase freehold property in Dubai?"
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Answer
                                        </label>
                                        <textarea
                                            name="items[{{ $idx }}][text]"
                                            rows="2"
                                            placeholder="Detailed answer..."
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        >{{ $itemText }}</textarea>
                                    </div>
                                </div>
                            @else
                                <!-- General Multi-Field Card Repeater -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Title / Name
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][title]"
                                            value="{{ $itemTitle }}"
                                            placeholder="e.g. CLIENT FIRST, Understand"
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Subtitle / Badge / Step
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][subtitle]"
                                            value="{{ $itemSubtitle }}"
                                            placeholder="e.g. STEP 1, By Emaar"
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Icon / Image
                                        </label>
                                        <div class="flex items-center gap-2">
                                            @if($hasItemImg)
                                                <img src="{{ $itemImgUrl }}" alt="Icon" class="w-8 h-8 rounded border border-[#DCD6CC] object-contain bg-white p-0.5 shrink-0">
                                            @endif
                                            <input
                                                type="file"
                                                name="items[{{ $idx }}][image_file]"
                                                accept="image/*"
                                                class="w-full text-[10px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-white bg-white p-1 rounded border border-[#DCD6CC]"
                                            />
                                        </div>
                                        <input type="hidden" name="items[{{ $idx }}][image]" value="{{ $itemImg }}" />
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Description / Text
                                        </label>
                                        <textarea
                                            name="items[{{ $idx }}][text]"
                                            rows="2"
                                            placeholder="Description..."
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        >{{ $itemText }}</textarea>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                            Link / URL (Optional)
                                        </label>
                                        <input
                                            type="text"
                                            name="items[{{ $idx }}][link]"
                                            value="{{ $itemLink }}"
                                            placeholder="e.g. /opportunities"
                                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                                        />
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div id="noItemsNotice" class="p-8 text-center bg-[#FAF8F5] border border-dashed border-[#DCD6CC] rounded-[8px] text-[#8C877F]">
                            <p class="text-xs">No items added yet.</p>
                            <p class="text-[11px] mt-1">Click the "Add Item" button above to add rows to this section.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        <!-- Optional Collapsible Advanced Technical Settings (Cleanly tucked away, not a tab) -->
        <details class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 text-xs">
            <summary class="font-semibold text-[#8C877F] cursor-pointer hover:text-[#1C1B1A] transition">
                Advanced Developer Settings (Key, Blade View, Order)
            </summary>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 mt-3 border-t border-[#E8E4DC]">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                        Unique Slug Identifier
                    </label>
                    <input
                        type="text"
                        name="section_key"
                        value="{{ old('section_key', $section->section_key) }}"
                        class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] bg-white"
                    />
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                        Blade Component View
                    </label>
                    <input
                        type="text"
                        name="blade_view"
                        value="{{ old('blade_view', $section->blade_view) }}"
                        class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] bg-white"
                    />
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                        Display Order Priority
                    </label>
                    <input
                        type="number"
                        name="order"
                        value="{{ old('order', $section->order ?: 0) }}"
                        class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] bg-white"
                    />
                </div>
            </div>
        </details>

        <!-- Bottom Submit Bar -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E8E4DC]">
            <a href="{{ route('admin.global-sections.index') }}" class="px-5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
                Cancel
            </a>
            <button type="submit" class="px-8 py-3 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ $isEdit ? 'Save Changes' : 'Create Global Section' }}</span>
            </button>
        </div>

    </form>
</div>

<script>
    // Tab switching function
    function switchSectionTab(tabId) {
        document.querySelectorAll('.section-tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content-panel').forEach(panel => panel.classList.remove('active'));

        const targetBtn = Array.from(document.querySelectorAll('.section-tab-btn')).find(b => {
            const oc = b.getAttribute('onclick') || '';
            return oc.includes(tabId);
        });
        if (targetBtn) targetBtn.classList.add('active');

        const targetPanel = document.getElementById(tabId);
        if (targetPanel) targetPanel.classList.add('active');
    }

    // Live preview for screenshot file upload
    function previewSectionScreenshot(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('sectionScreenshotPreviewImg');
                const placeholder = document.getElementById('noScreenshotPlaceholder');
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Live preview for showcase image upload
    function previewShowcaseImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('showcaseImagePreview');
                const placeholder = document.getElementById('noShowcasePlaceholder');
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Dynamic Items Repeater Add & Remove
    function getNextRepeaterIndex() {
        const rows = document.querySelectorAll('#repeaterRowsContainer .repeater-row');
        let maxIdx = -1;
        rows.forEach(r => {
            const idx = parseInt(r.getAttribute('data-row-index') || '-1', 10);
            if (idx > maxIdx) maxIdx = idx;
        });
        return maxIdx + 1;
    }

    const isStatsSection = {{ $isStats ? 'true' : 'false' }};
    const isMarketsSection = {{ $isMarkets ? 'true' : 'false' }};
    const isFaqsSection = {{ $isFaqs ? 'true' : 'false' }};

    function addRepeaterRow() {
        const container = document.getElementById('repeaterRowsContainer');
        const emptyNotice = document.getElementById('noItemsNotice');
        if (emptyNotice) {
            emptyNotice.style.display = 'none';
        }

        const idx = getNextRepeaterIndex();
        let rowInnerHtml = '';

        if (isStatsSection) {
            rowInnerHtml = `
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Statistic Figure / Number <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][title]"
                            value=""
                            placeholder="e.g. 500+, AED 1.2B+, 100%"
                            class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white font-mono"
                        />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Statistic Label / Description <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][text]"
                            value=""
                            placeholder="e.g. Families Advised, Transaction Value"
                            class="w-full px-3 py-2.5 rounded-[6px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        />
                    </div>
                </div>
            `;
        } else if (isMarketsSection) {
            rowInnerHtml = `
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Market City & Country
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][title]"
                            value=""
                            placeholder="e.g. Dubai, UAE"
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            City Photo
                        </label>
                        <input
                            type="file"
                            name="items[${idx}][image_file]"
                            accept="image/*"
                            class="w-full text-[10px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-white bg-white p-1 rounded border border-[#DCD6CC]"
                        />
                    </div>
                </div>
            `;
        } else if (isFaqsSection) {
            rowInnerHtml = `
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Question
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][title]"
                            value=""
                            placeholder="e.g. Can foreign nationals purchase freehold property in Dubai?"
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Answer
                        </label>
                        <textarea
                            name="items[${idx}][text]"
                            rows="2"
                            placeholder="Detailed answer..."
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        ></textarea>
                    </div>
                </div>
            `;
        } else {
            rowInnerHtml = `
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Title / Name
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][title]"
                            value=""
                            placeholder="e.g. CLIENT FIRST, Understand"
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Subtitle / Badge / Step
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][subtitle]"
                            value=""
                            placeholder="e.g. STEP 1, By Emaar"
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Icon / Image
                        </label>
                        <input
                            type="file"
                            name="items[${idx}][image_file]"
                            accept="image/*"
                            class="w-full text-[10px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-white bg-white p-1 rounded border border-[#DCD6CC]"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Description / Text
                        </label>
                        <textarea
                            name="items[${idx}][text]"
                            rows="2"
                            placeholder="Description..."
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        ></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                            Link / URL (Optional)
                        </label>
                        <input
                            type="text"
                            name="items[${idx}][link]"
                            value=""
                            placeholder="e.g. /opportunities"
                            class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white"
                        />
                    </div>
                </div>
            `;
        }

        const rowHtml = `
            <div class="repeater-row border border-[#E8E4DC] rounded-[8px] bg-[#FAF8F5] p-5 space-y-3 transition" data-row-index="${idx}">
                <div class="flex items-center justify-between border-b border-[#E8E4DC] pb-2">
                    <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Item #${idx + 1}</span>
                    <button type="button" onclick="removeRepeaterRow(this)" class="text-xs text-red-500 hover:text-red-700 font-medium flex items-center gap-1 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Remove</span>
                    </button>
                </div>
                ${rowInnerHtml}
            </div>
        `;
        container.insertAdjacentHTML('beforeend', rowHtml);
    }

    function removeRepeaterRow(btn) {
        const row = btn.closest('.repeater-row');
        if (row) {
            row.remove();
        }
        const remaining = document.querySelectorAll('#repeaterRowsContainer .repeater-row');
        if (remaining.length === 0) {
            const emptyNotice = document.getElementById('noItemsNotice');
            if (emptyNotice) emptyNotice.style.display = 'block';
        }
    }

    // Initialize Summernote Lite WYSIWYG
    document.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery && $.fn.summernote) {
            $('.summernote-editor').summernote({
                placeholder: 'Enter rich text paragraphs, headings, formatted bullet points, or links...',
                tabsize: 2,
                height: 300,
                minHeight: 180,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onChange: function(contents) {
                        var $el = $(this);
                        var temp = document.createElement('div');
                        temp.innerHTML = contents;
                        var text = (temp.textContent || temp.innerText || '').trim();
                        var hasMedia = /<(img|iframe|video|audio|svg)/i.test(contents);
                        if ($el.summernote('isEmpty') || (!hasMedia && text === '')) {
                            $el.val('');
                        } else {
                            $el.val(contents);
                        }
                    }
                }
            });

            $('form').on('submit', function() {
                $('.summernote-editor').each(function() {
                    var $t = $(this);
                    if ($t.summernote('codeview.isActivated')) {
                        $t.summernote('codeview.deactivate');
                    }
                    var html = $t.summernote('code');
                    var temp = document.createElement('div');
                    temp.innerHTML = html;
                    var text = (temp.textContent || temp.innerText || '').trim();
                    var hasMedia = /<(img|iframe|video|audio|svg)/i.test(html);
                    if ($t.summernote('isEmpty') || (!hasMedia && text === '')) {
                        $t.val('');
                    } else {
                        $t.val(html);
                    }
                });
            });
        }
    });
</script>

@endsection
