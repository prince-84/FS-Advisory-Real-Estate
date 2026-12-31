@extends('admin.layout')

@section('title', 'Edit ' . ($page->page_name ?? $page->title))
@section('header_title', 'Pages / ' . ($page->page_name ?? $page->title))

@section('content')

<style>
    .admin-tabs-layout {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        width: 100%;
    }
    .admin-tabs-left {
        width: 290px;
        min-width: 290px;
        max-width: 290px;
        flex-shrink: 0;
        position: sticky;
        top: 90px;
    }
    .admin-tabs-right {
        flex: 1 1 0%;
        min-width: 0;
        width: 100%;
    }
    .admin-form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 16px;
    }
    .admin-form-col-6 {
        flex: 1 1 calc(50% - 8px);
        min-width: 240px;
    }
    .admin-form-col-4 {
        flex: 1 1 calc(33.333% - 11px);
        min-width: 220px;
    }
    .admin-form-col-12 {
        flex: 1 1 100%;
        width: 100%;
    }
    @media (max-width: 960px) {
        .admin-tabs-layout {
            flex-direction: column;
        }
        .admin-tabs-left {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            position: static !important;
        }
    }
    /* Dedicated Hero Background & Showcase Image Card */
    .admin-hero-card {
        background: #FAF8F5;
        border: 1px solid #E8E4DC;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .admin-hero-row {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 24px;
        width: 100%;
    }
    .admin-hero-preview-col {
        flex: 0 0 280px;
        width: 280px;
        max-width: 280px;
        min-width: 240px;
    }
    .admin-hero-preview-box {
        width: 100%;
        height: 165px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #DCD6CC;
        background-color: #F0EDE8;
        position: relative;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .admin-hero-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }
    .admin-hero-controls-col {
        flex: 1 1 0%;
        min-width: 260px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    @media (max-width: 820px) {
        .admin-hero-row {
            flex-direction: column;
        }
        .admin-hero-preview-col {
            flex: 1 1 100%;
            width: 100%;
            max-width: 100%;
        }
        .admin-hero-preview-box {
            height: 200px;
        }
    }
    /* Proper Luxury Toggle Switch */
    .fs-toggle-wrap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #FAF8F5;
        border: 1px solid #E8E4DC;
        padding: 5px 12px;
        border-radius: 8px;
        user-select: none;
    }
    .fs-toggle-switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 22px;
        cursor: pointer;
        margin: 0;
        flex-shrink: 0;
    }
    .fs-toggle-switch input {
        opacity: 0 !important;
        width: 0 !important;
        height: 0 !important;
        position: absolute !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: none !important;
    }
    .fs-toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #D1D5DB;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 22px;
    }
    .fs-toggle-slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.25);
    }
    .fs-toggle-switch input:checked + .fs-toggle-slider {
        background-color: #10B981;
    }
    .fs-toggle-switch input:checked + .fs-toggle-slider:before {
        transform: translateX(20px);
    }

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
        list-style-position: outside !important;
        margin-bottom: 6px !important;
        line-height: 1.75 !important;
        color: #1C1B1A !important;
    }
    .note-editable ul li,
    .note-editor .note-editable ul li {
        list-style-type: disc !important;
    }
    .note-editable ol li,
    .note-editor .note-editable ol li {
        list-style-type: decimal !important;
    }
    .note-editable ul ul,
    .note-editor .note-editable ul ul {
        list-style-type: circle !important;
        margin-top: 4px !important;
        margin-bottom: 6px !important;
        padding-left: 1.5rem !important;
    }
    .note-editable ul ul li,
    .note-editor .note-editable ul ul li {
        list-style-type: circle !important;
    }
    .note-editable ul ul ul,
    .note-editor .note-editable ul ul ul {
        list-style-type: square !important;
    }
    .note-editable ul ul ul li,
    .note-editor .note-editable ul ul ul li {
        list-style-type: square !important;
    }
    .note-editable ol ol,
    .note-editor .note-editable ol ol {
        list-style-type: lower-alpha !important;
        margin-top: 4px !important;
        margin-bottom: 6px !important;
        padding-left: 1.5rem !important;
    }
    .note-editable ol ol li,
    .note-editor .note-editable ol ol li {
        list-style-type: lower-alpha !important;
    }
</style>

<form method="POST" action="{{ route('admin.pages.update', $page->id) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    <input type="hidden" name="active_tab" id="active_tab_input" value="{{ request('tab', '') }}">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.pages.index') }}" class="text-xs text-[#8C877F] hover:text-[#BFA16A] transition flex items-center gap-1 font-medium">
                    &larr; Back to Pages
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-xs font-mono text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">/{{ $page->slug === 'home' ? '' : $page->slug }}</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">{{ $page->page_name ?? $page->title }}</h2>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ url($page->slug === 'home' ? '/' : '/' . $page->slug) }}" target="_blank" class="px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5">
                <span>View Live</span>
                <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>

            @php
                $isDraftStatus = strtolower((string) ($page->status ?? 'published')) === 'draft';
            @endphp
            <select
                name="status"
                aria-label="Page Status"
                class="px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-semibold {{ $isDraftStatus ? 'text-amber-700' : 'text-emerald-700' }} focus:outline-none focus:border-[#BFA16A] cursor-pointer"
            >
                <option value="Published" {{ !$isDraftStatus ? 'selected' : '' }}>Published</option>
                <option value="Draft" {{ $isDraftStatus ? 'selected' : '' }}>Draft</option>
            </select>

            <!-- Single Save Changes Button -->
            <button
                type="submit"
                class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer"
                style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
            >
                Save Changes
            </button>
        </div>
    </div>

    <!-- Main Vertical Tabs Layout (Solid Flexbox) -->
    <div class="admin-tabs-layout">
        
        <!-- LEFT COLUMN: VERTICAL TABS NAVIGATION (290px Fixed) -->
        <div class="admin-tabs-left bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Page Sections</h3>
                    <p class="text-[11px] text-[#8C877F] mt-0.5">Click any section to edit</p>
                </div>
                <span class="text-[11px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">
                    {{ $page->blocks->count() }} Sections
                </span>
            </div>

            <!-- Tab Buttons List -->
            <div class="p-2 space-y-1 max-h-[calc(100vh-270px)] overflow-y-auto">

                @php
                    $hasNewAdvisorySections = ($page->id === 'core-advisory') && $page->blocks->contains(function ($b) {
                        return $b->id === 'advisory-process' || $b->section_key === 'AdvisoryProcessSection';
                    });
                @endphp

                <!-- Tabs 1 to N: Section Blocks -->
                @php
                    $sidebarBlocks = $page->blocks;
                    if (($page->id ?? '') === 'core-home' || ($page->slug ?? '') === 'home') {
                        $homePriority = [
                            'HeroSection' => 1, 'home-hero' => 1,
                            'WatchStoriesSection' => 2, 'watch-stories' => 2,
                            'WhoWeAreHomeSection' => 3, 'home-whoweare' => 3,
                            'HomeStatsSection' => 4, 'home-stats' => 4,
                            'FeaturedOpportunitiesSection' => 5, 'home-opportunities' => 5,
                            'BuyRentShowcaseSection' => 6, 'home-buy-rent' => 6,
                            'LuxuryPropertiesSection' => 7, 'home-luxury-properties' => 7,
                            'PromptConsultationSection' => 8, 'home-prompt-consultation' => 8,
                            'VisitOfficeSection' => 9, 'home-visit-office' => 9,
                            'BlogCardsSection' => 10, 'home-blog-cards' => 10,
                            'InsightsSection' => 11, 'home-insights' => 11,
                            'OffPlanPropertiesSection' => 12, 'home-offplan' => 12,
                            'BuyerGuideHomeSection' => 13, 'home-buyerguide' => 13,
                            'ReviewsHomeSection' => 14, 'home-reviews' => 14,
                            'FaqSection' => 15, 'home-faqs' => 15,
                        ];
                        $sidebarBlocks = $sidebarBlocks->sortBy(function ($b) use ($homePriority) {
                            $key = $b->section_key ?? $b->type ?? '';
                            foreach ($homePriority as $match => $rank) {
                                if (stripos($b->id, $match) !== false || strcasecmp($key, $match) === 0 || strcasecmp($b->type ?? '', $match) === 0) {
                                    return $rank;
                                }
                            }
                            return 100 + (int) ($b->order ?? 0);
                        })->values();
                    }
                    $displayNum = 0;
                @endphp
                @foreach($sidebarBlocks as $idx => $block)
                    @php
                        if ($hasNewAdvisorySections && (in_array($block->id, ['advisory-framework', 'advisory-clients']) || in_array($block->section_key, ['AdvisoryFrameworkSection', 'WhoWeWorkWithSection']))) {
                            continue;
                        }
                        $displayNum++;
                        $content = $block->content ?? [];
                        $blockName = $content['sectionName'] ?? $block->section_key ?? $block->type ?? ('Section ' . $displayNum);
                        $isFaqTab = ($block->type === 'FaqSection' || $block->section_key === 'FaqSection' || in_array($block->section_key, ['home-buyerguide', 'BuyerGuideHomeSection']) || stripos($blockName, 'FAQ') !== false);
                        $friendlyName = $isFaqTab ? 'FAQs' : str_replace(['Section', 'core-', 'serv-', 'ins-'], '', $blockName);
                        $friendlyName = preg_replace('/^\d+\.\s*/', '', trim($friendlyName));
                        $friendlyName = preg_replace('/(?<!\ )[A-Z]/', ' $0', $friendlyName);
                        $friendlyName = trim($friendlyName);
                        $isFirstTab = ($displayNum === 1);
                    @endphp
                    <button
                        type="button"
                        onclick="switchSectionTab('tab-block-{{ $block->id }}')"
                        id="btn-tab-block-{{ $block->id }}"
                        class="section-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between {{ $isFirstTab ? 'bg-[#FAF5EC] text-[#9E7B3B] font-semibold border-l-4 border-[#BFA16A] shadow-xs' : 'text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5]' }} cursor-pointer"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-[6px] {{ $isFirstTab ? 'bg-white border-[#EADBCA] text-[#9E7B3B]' : 'bg-[#FAF8F5] border-[#E8E4DC] text-[#8C877F]' }} border flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                                #{{ $displayNum }}
                            </span>
                            <div class="truncate">
                                <span class="text-xs font-medium block {{ $isFirstTab ? 'text-[#9E7B3B] font-semibold' : 'text-[#1C1B1A]' }} truncate">{{ $friendlyName ?: $blockName }}</span>
                                <span class="text-[10px] text-[#8C877F] font-mono block truncate">{{ $block->type }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            @if($block->is_visible)
                                <span class="w-2 h-2 rounded-full bg-emerald-500" title="Visible on Live Site"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-gray-300" title="Hidden"></span>
                            @endif
                        </div>
                    </button>
                @endforeach

                <!-- Divider -->
                <div class="pt-2 mt-2 border-t border-[#E8E4DC]/60"></div>

                <!-- Global Sections Tab Button -->
                <button
                    type="button"
                    onclick="switchSectionTab('tab-global-sections')"
                    id="btn-tab-global-sections"
                    class="section-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-7 h-7 rounded-[6px] bg-white border border-[#E8E4DC] flex items-center justify-center flex-shrink-0 text-[#BFA16A] font-mono text-[10px] font-bold">
                            GS
                        </div>
                        <div class="truncate">
                            <span class="text-xs font-semibold block truncate text-[#1C1B1A]">Global Sections</span>
                            <span class="text-[10px] text-[#8C877F] block truncate">Select &amp; Position Order</span>
                        </div>
                    </div>
                    <span id="pageTabGsCountBadge" class="text-[10px] font-bold text-[#BFA16A] bg-[#FAF5EC] px-1.5 py-0.5 rounded border border-[#EADBCA] flex-shrink-0">
                        {{ is_array($page->global_sections) ? count($page->global_sections) : 0 }}
                    </span>
                </button>

                <!-- Last Tab: General & SEO -->
                <button
                    type="button"
                    onclick="switchSectionTab('tab-seo')"
                    id="btn-tab-seo"
                    class="section-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-7 h-7 rounded-[6px] bg-white border border-[#E8E4DC] flex items-center justify-center flex-shrink-0 text-[#8C877F]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="truncate">
                            <span class="text-xs font-semibold block truncate">General &amp; SEO</span>
                            <span class="text-[10px] text-[#8C877F] block truncate">Metadata &amp; Controls</span>
                        </div>
                    </div>
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8C877F] flex-shrink-0"></span>
                </button>

            </div>
        </div>

        <!-- RIGHT COLUMN: ACTIVE TAB CONTENT PANEL (Fluid Remaining Width) -->
        <div class="admin-tabs-right">

            <!-- PANEL: GLOBAL SECTIONS SELECTOR & ORDER -->
            <div id="tab-global-sections" class="section-tab-panel hidden space-y-6">
                @include('admin.global_sections.selector_tab', ['pageSelectedSections' => $page->global_sections ?? []])
            </div>

            <!-- PANEL: GENERAL & SEO SETTINGS (LAST TAB) -->
            <div id="tab-seo" class="section-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-playfair font-normal text-xl text-[#1C1B1A]">General &amp; Search Engine Optimization (SEO)</h3>
                        <p class="text-xs text-[#6F6B64] mt-0.5">Configure meta title, description, and meta keywords. Canonical URLs are automatically generated for each page.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">SEO Controls</span>
                </div>

                <div>
                    <!-- Row 1: Meta Title -->
                    <div class="admin-form-row">
                        <div class="admin-form-col-12">
                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Meta Title (SEO Browser Tab)</label>
                            <input
                                type="text"
                                name="meta_title"
                                value="{{ old('meta_title', $page->meta_title) }}"
                                placeholder="Luxury Real Estate Advisory Dubai"
                                class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            >
                        </div>
                    </div>

                    <!-- Row 3: Meta Description -->
                    <div class="admin-form-row">
                        <div class="admin-form-col-12">
                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Meta Description</label>
                            <textarea
                                name="meta_description"
                                rows="3"
                                placeholder="Detailed page summary for Google search snippet..."
                                class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            >{{ old('meta_description', $page->meta_description) }}</textarea>
                        </div>
                    </div>

                    <!-- Row 4: Meta Keywords -->
                    <div class="admin-form-row">
                        <div class="admin-form-col-12">
                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Meta Keywords</label>
                            <input
                                type="text"
                                name="meta_keywords"
                                value="{{ old('meta_keywords', $page->meta_keywords) }}"
                                placeholder="real estate, dubai luxury, wealth preservation, property advisory"
                                class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANELS 1 TO N: EACH SECTION BLOCK -->
            @foreach($page->blocks as $idx => $block)
                @php
                    if ($hasNewAdvisorySections && (in_array($block->id, ['advisory-framework', 'advisory-clients']) || in_array($block->section_key, ['AdvisoryFrameworkSection', 'WhoWeWorkWithSection']))) {
                        continue;
                    }
                    $content = $block->content ?? [];
                    $blockName = $content['sectionName'] ?? $block->section_key ?? $block->type ?? ('Section ' . ($idx + 1));
                    $friendlyName = str_replace(['Section', 'core-', 'serv-', 'ins-'], '', $blockName);
                    $friendlyName = preg_replace('/(?<!\ )[A-Z]/', ' $0', $friendlyName);
                    $friendlyName = trim($friendlyName);
                @endphp

                @php
                    $isFaqBlock = ($block->type === 'FaqSection' || $block->section_key === 'FaqSection' || in_array($block->section_key, ['home-buyerguide', 'BuyerGuideHomeSection']) || stripos($blockName, 'FAQ') !== false);

                    $isOpportunitiesBlock = (
                        in_array($block->section_key, ['FeaturedOpportunitiesSection']) 
                        || in_array($block->id, ['home-opportunities']) 
                        || stripos($blockName, 'Featured Opportunities') !== false
                    );

                    $isStatsBlock = in_array($block->section_key, ['HomeStatsSection', 'StatsSection', 'TrackRecordSection']) 
                        || in_array($block->id, ['home-stats', 'about-stats']) 
                        || stripos($blockName, 'Stat') !== false;

                    $isWhoWeAreBlock = in_array($block->section_key, ['WhoWeAreHomeSection', 'WhoWeAreSection']) 
                        || in_array($block->id, ['home-whoweare']) 
                        || stripos($blockName, 'Who We Are') !== false;

                    $isHeroBlock = !$isFaqBlock && !$isOpportunitiesBlock && !$isStatsBlock && !$isWhoWeAreBlock && (($idx === 0) 
                        || (strpos($block->id, 'hero') !== false) 
                        || (strpos($block->section_key, 'Hero') !== false) 
                        || (stripos($blockName, 'Hero') !== false));
                    $isAboutHeroBlock = ($block->id === 'about-hero' 
                        || in_array($block->section_key, ['AboutHeroSection']) 
                        || ($page->slug === 'about' && ($idx === 0 || strpos($block->id, 'hero') !== false)));
                    $isContactHeroBlock = ($block->id === 'cnt-hero' 
                        || in_array($block->section_key, ['ContactHeroSection']) 
                        || ($page->slug === 'contact' && ($idx === 0 || strpos($block->id, 'hero') !== false)));
                    $isContactInfoBlock = ($block->id === 'cnt-info' 
                        || in_array($block->section_key, ['ContactDetailsSection'])
                        || ($page->slug === 'contact' && strpos($block->id, 'info') !== false));
                    $isContactFormBlock = ($block->id === 'cnt-form' 
                        || in_array($block->section_key, ['BookingFormSection'])
                        || ($page->slug === 'contact' && strpos($block->id, 'form') !== false));
                    $isOppCategoriesBlock = ($block->id === 'opp-categories' 
                        || in_array($block->section_key, ['OpportunitiesSection']) 
                        || ($page->slug === 'opportunities' && ($block->order === 2 || strpos($block->id, 'categories') !== false)));
                    $isOppPlatformBlock = ($block->id === 'opp-platform' 
                        || in_array($block->section_key, ['OpportunitiesPlatformSection']) 
                        || ($page->slug === 'opportunities' && ($block->order === 3 || strpos($block->id, 'platform') !== false)));
                    $isBuyRentBlock = ($block->id === 'home-buy-rent'
                        || in_array($block->section_key, ['BuyRentShowcaseSection']));
                    $isBlogCardsBlock = ($block->id === 'home-blog-cards'
                        || in_array($block->section_key, ['BlogCardsSection']));
                    $isLuxuryPropsBlock = ($block->id === 'home-luxury-properties'
                        || in_array($block->section_key, ['LuxuryPropertiesSection']));
                    $isWatchStoriesBlock = ($block->id === 'home-watch-stories'
                        || $block->type === 'WatchStoriesSection'
                        || in_array($block->section_key, ['WatchStoriesSection']));
                    $isServicesStepsBlock = ($block->id === 'services-steps'
                        || in_array($block->section_key, ['ServicesStepsSection']));
                    $isServicesDiffBlock = ($block->id === 'services-difference'
                        || in_array($block->section_key, ['ServicesDifferenceSection']));
                    $isVisitOfficeBlock = ($block->id === 'home-visit-office'
                        || in_array($block->section_key, ['VisitOfficeSection']));
                    $isPromptConsultationBlock = ($block->id === 'home-prompt-consultation'
                        || in_array($block->section_key, ['PromptConsultationSection']));
                    $isAdvProcessBlock = ($block->id === 'advisory-process'
                        || in_array($block->section_key, ['AdvisoryProcessSection']));
                    $isAdvCoverageBlock = ($block->id === 'advisory-coverage'
                        || in_array($block->section_key, ['AdvisoryCoverageSection']));
                    $isAdvTrustBlock = ($block->id === 'advisory-trust'
                        || in_array($block->section_key, ['AdvisoryTrustSection']));
                    $isAdvPillarsBlock = ($block->id === 'advisory-pillars'
                        || in_array($block->section_key, ['AdvisoryPillarsSection']));
                    $isAdvBannerBlock = ($block->id === 'advisory-banner'
                        || in_array($block->section_key, ['AdvisoryBannerSection']));
                    $isInsightsCardsBlock = ($block->id === 'ins-cards'
                        || in_array($block->section_key, ['InsightsCardsSection'])
                        || ($page->slug === 'insights' && ($block->order === 2 || strpos($block->id, 'cards') !== false)));
                    $heroExistingImage = $content['images'][0]['url'] ?? $content['image'] ?? '';
                    $heroPreviewId = 'preview-hero-' . $block->id;
                    $heroCleanImage = ltrim($heroExistingImage, '/');

                    $statsItems = $content['items'] ?? [];
                    if (empty($statsItems) && $isStatsBlock) {
                        $statsItems = [
                            ['figure' => '500+', 'label' => '500+', 'text' => 'Families Advised', 'value' => 'Families Advised'],
                            ['figure' => 'AED 1.2B+', 'label' => 'AED 1.2B+', 'text' => 'Transaction Value', 'value' => 'Transaction Value'],
                            ['figure' => '100%', 'label' => '100%', 'text' => 'Client First Approach', 'value' => 'Client First Approach'],
                            ['figure' => '10+', 'label' => '10+', 'text' => 'Years of Experience', 'value' => 'Years of Experience'],
                        ];
                    }

                    $whoPillars = $content['items'] ?? [];
                    if (empty($whoPillars) && $isWhoWeAreBlock) {
                        $whoPillars = [
                            ['title' => 'Goal-Focused', 'label' => 'Goal-Focused', 'text' => 'Solutions aligned with your vision', 'value' => 'Solutions aligned with your vision', 'icon' => 'g.png'],
                            ['title' => 'Market Insight', 'label' => 'Market Insight', 'text' => 'Data-driven analysis for decisions', 'value' => 'Data-driven analysis for decisions', 'icon' => 'mar.png'],
                            ['title' => 'Independent advice', 'label' => 'Independent advice', 'text' => 'Unbiased guidance protecting interests', 'value' => 'Unbiased guidance protecting interests', 'icon' => 'ind.png'],
                        ];
                    }

                    $oppCards = $content['items'] ?? [];
                    if (empty($oppCards) && $isOpportunitiesBlock) {
                        $oppCards = [
                            [
                                'title' => 'The Valley',
                                'label' => 'The Valley',
                                'subtitle' => 'By Emaar',
                                'badge' => 'FAMILY LIVING',
                                'score' => '92',
                                'description' => 'A master-planned community designed for modern families.',
                                'value' => 'A master-planned community designed for modern families.',
                                'image' => '/the vally.png',
                                'link' => '/opportunities'
                            ],
                            [
                                'title' => 'Grand Polo Club & Resort',
                                'label' => 'Grand Polo Club & Resort',
                                'subtitle' => 'By Emaar',
                                'badge' => 'LIFESTYLE',
                                'score' => '89',
                                'description' => 'Inspired by equestrian living and crafted for exceptional lifestyles.',
                                'value' => 'Inspired by equestrian living and crafted for exceptional lifestyles.',
                                'image' => '/grndpolo.png',
                                'link' => '/opportunities'
                            ],
                            [
                                'title' => 'Dubai Hills Estate',
                                'label' => 'Dubai Hills Estate',
                                'subtitle' => 'By Emaar',
                                'badge' => 'FAMILY LIVING',
                                'score' => '87',
                                'description' => 'Green spaces, great schools and connected living.',
                                'value' => 'Green spaces, great schools and connected living.',
                                'image' => '/dubaihill.png',
                                'link' => '/opportunities'
                            ],
                        ];
                    }
                    $isValuesBlock = in_array($block->section_key, ['AboutSection', 'ValuesSection']) 
                        || in_array($block->id, ['about-values']) 
                        || stripos($blockName, 'Values') !== false;
                    $valueItems = $content['items'] ?? [];
                    if (empty($valueItems) && $isValuesBlock) {
                        $valueItems = [
                            ['title' => 'Client First', 'label' => 'Client First', 'text' => 'Your goals come before everything else.', 'value' => 'Your goals come before everything else.', 'icon' => '/client.png'],
                            ['title' => 'Integrity', 'label' => 'Integrity', 'text' => 'Independent advice you can trust.', 'value' => 'Independent advice you can trust.', 'icon' => '/integrity.png'],
                            ['title' => 'Excellence', 'label' => 'Excellence', 'text' => 'We set high standards in everything we do.', 'value' => 'We set high standards in everything we do.', 'icon' => '/excellence.png'],
                            ['title' => 'Long-Term Thinking', 'label' => 'Long-Term Thinking', 'text' => 'We build relationships that last.', 'value' => 'We build relationships that last.', 'icon' => '/long term.png'],
                        ];
                    }

                    $isMarketsBlock = in_array($block->section_key, ['AboutMarketsSection', 'MarketsSection']) 
                        || in_array($block->id, ['about-markets']) 
                        || stripos($blockName, 'Market') !== false;
                    $marketCards = $content['items'] ?? [];
                    if (empty($marketCards) && $isMarketsBlock) {
                        $marketCards = [
                            ['title' => 'Dubai, UAE', 'label' => 'Dubai, UAE', 'image' => '/dubai.png'],
                            ['title' => 'Karachi, Pakistan', 'label' => 'Karachi, Pakistan', 'image' => '/karachi.png'],
                            ['title' => 'Miami, USA', 'label' => 'Miami, USA', 'image' => '/miami.png'],
                        ];
                    }

                    $isAdvisoryFrameworkBlock = in_array($block->section_key, ['AdvisoryFrameworkSection', 'FrameworkSection']) 
                        || in_array($block->id, ['advisory-framework']) 
                        || stripos($blockName, 'Framework') !== false;
                    $frameworkCards = $content['items'] ?? [];
                    if (empty($frameworkCards) && $isAdvisoryFrameworkBlock) {
                        $frameworkCards = [
                            ['badge' => '01', 'title' => 'Understand', 'label' => 'Understand', 'text' => 'We learn about your goals, lifestyle and investment objectives.', 'value' => 'We learn about your goals, lifestyle and investment objectives.', 'icon' => '/understand.png'],
                            ['badge' => '02', 'title' => 'Analyses', 'label' => 'Analyses', 'text' => 'We research the market and evaluate all variables.', 'value' => 'We research the market and evaluate all variables.', 'icon' => '/analyses.png'],
                            ['badge' => '03', 'title' => 'Curate', 'label' => 'Curate', 'text' => 'We shortlist the most relevant opportunities for you.', 'value' => 'We shortlist the most relevant opportunities for you.', 'icon' => '/curate.png'],
                            ['badge' => '04', 'title' => 'Advise', 'label' => 'Advise', 'text' => 'We provide independent recommendations with clarity.', 'value' => 'We provide independent recommendations with clarity.', 'icon' => '/advise.png'],
                            ['badge' => '05', 'title' => 'Support', 'label' => 'Support', 'text' => 'We stay with you beyond the purchase for the long run.', 'value' => 'We stay with you beyond the purchase for the long run.', 'icon' => '/support.png'],
                        ];
                    }

                    $isWhoWeWorkWithBlock = in_array($block->section_key, ['WhoWeWorkWithSection']) 
                        || in_array($block->id, ['advisory-clients']) 
                        || stripos($blockName, 'Who We Work With') !== false;
                    $workWithCards = $content['items'] ?? [];
                    if (empty($workWithCards) && $isWhoWeWorkWithBlock) {
                        $workWithCards = [
                            ['title' => 'Families', 'label' => 'Families', 'text' => 'Finding The Right Home In The Right Community.', 'value' => 'Finding The Right Home In The Right Community.', 'icon' => '/families.png'],
                            ['title' => 'Investors', 'label' => 'Investors', 'text' => 'Building Wealth Through Strategic Real Estate Investments.', 'value' => 'Building Wealth Through Strategic Real Estate Investments.', 'icon' => '/investor.png'],
                            ['title' => 'Global Clients', 'label' => 'Global Clients', 'text' => 'Cross-Border Advisory With Local Expertise You Can Trust.', 'value' => 'Cross-Border Advisory With Local Expertise You Can Trust.', 'icon' => '/global.png'],
                        ];
                    }

                    $isDisciplinesBlock = in_array($block->section_key, ['ServicesDisciplinesSection', 'DisciplinesSection']) 
                        || in_array($block->id, ['serv-disciplines']) 
                        || stripos($blockName, 'Disciplines') !== false;
                    $disciplineCards = $content['items'] ?? [];
                    if (empty($disciplineCards) && $isDisciplinesBlock) {
                        $disciplineCards = [
                            ['badge' => '01', 'title' => 'Property Advisory', 'label' => 'Property Advisory', 'text' => 'Independent advisory for buying, investing and building a resilient property portfolio.', 'value' => 'Independent advisory for buying, investing and building a resilient property portfolio.', 'link' => '/services'],
                            ['badge' => '02', 'title' => 'Property Management', 'label' => 'Property Management', 'text' => 'End-to-end management for residential and investment properties, handled with care.', 'value' => 'End-to-end management for residential and investment properties, handled with care.', 'link' => '/services'],
                            ['badge' => '03', 'title' => 'Golden Visa Assistance', 'label' => 'Golden Visa Assistance', 'text' => 'We help you secure your UAE Golden Visa through qualifying property investment.', 'value' => 'We help you secure your UAE Golden Visa through qualifying property investment.', 'link' => '/services'],
                            ['badge' => '04', 'title' => 'Investor Visa Assistance', 'label' => 'Investor Visa Assistance', 'text' => 'Guidance and support for investor visa pathways and long-term residency in the UAE.', 'value' => 'Guidance and support for investor visa pathways and long-term residency in the UAE.', 'link' => '/services'],
                            ['badge' => '05', 'title' => 'Power of Attorney', 'label' => 'Power of Attorney', 'text' => 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.', 'value' => 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.', 'link' => '/services'],
                            ['badge' => '06', 'title' => 'Estate & Succession Planning', 'label' => 'Estate & Succession Planning', 'text' => 'Wills, asset protection and succession planning built around peace of mind.', 'value' => 'Wills, asset protection and succession planning built around peace of mind.', 'link' => '/services'],
                        ];
                    }

                    $isOpportunitiesPillarsBlock = in_array($block->section_key, ['OpportunitiesPillarsSection']) 
                        || in_array($block->id, ['opp-pillars']) 
                        || (stripos($blockName, 'Key Pillars') !== false || stripos($blockName, 'Feature Pillars') !== false);
                    $oppPillars = $content['items'] ?? [];
                    if (empty($oppPillars) && $isOpportunitiesPillarsBlock) {
                        $oppPillars = [
                            ['title' => 'Expert Analysis', 'label' => 'Expert Analysis', 'subtitle' => 'Data-Driven Insight', 'line1' => 'Data-Driven Insight', 'text' => 'For Every Opportunity', 'value' => 'For Every Opportunity', 'line2' => 'For Every Opportunity', 'icon' => '/expert_analysis.png'],
                            ['title' => 'Transparent Process', 'label' => 'Transparent Process', 'subtitle' => 'Clear Information And', 'line1' => 'Clear Information And', 'text' => 'Complete Transparency.', 'value' => 'Complete Transparency.', 'line2' => 'Complete Transparency.', 'icon' => '/transparent.png'],
                            ['title' => 'Better Decisions', 'label' => 'Better Decisions', 'subtitle' => 'Guidance That Helps You', 'line1' => 'Guidance That Helps You', 'text' => 'Invest With Confidence', 'value' => 'Invest With Confidence', 'line2' => 'Invest With Confidence', 'icon' => '/better_dec.png'],
                        ];
                    }

                    $oppCategoryCards = $content['items'] ?? [];
                    if (empty($oppCategoryCards) && $isOppCategoriesBlock) {
                        $oppCategoryCards = [
                            ['title' => 'Family Living', 'label' => 'Family Living', 'description' => 'Communities designed for families and long-term happiness.', 'value' => 'Communities designed for families and long-term happiness.', 'image' => '/fam_livin.png', 'icon' => '/Layer_1.png'],
                            ['title' => 'Investment', 'label' => 'Investment', 'description' => 'High-potential opportunities focused on capital growth and rental returns.', 'value' => 'High-potential opportunities focused on capital growth and rental returns.', 'image' => '/investment.png', 'icon' => '/Layer_1 (1).png'],
                            ['title' => 'Luxury', 'label' => 'Luxury', 'description' => 'Exceptional properties for those who seek the finest in lifestyle and design.', 'value' => 'Exceptional properties for those who seek the finest in lifestyle and design.', 'image' => '/luxury.png', 'icon' => '/Layer_1 (2).png'],
                        ];
                    }

                    $insightCardsList = $content['items'] ?? [];
                    if (empty($insightCardsList) && $isInsightsCardsBlock) {
                        $insightCardsList = [
                            ['category' => 'MARKET OUTLOOK', 'line1' => 'DUBAI REAL ESTATE', 'line2' => 'MARKET OUTLOOK 2024', 'image' => '/outlook.png', 'link' => '/insights/dubai-real-estate-market-outlook-2024'],
                            ['category' => 'INVESTMENT GUIDE', 'line1' => 'VILLA VS APARTMENT:', 'line2' => 'WHICH IS RIGHT FOR YOU?', 'image' => '/invest.png', 'link' => '/insights/villa-vs-apartment-which-is-right-for-you'],
                            ['category' => 'BUYER GUIDE', 'line1' => 'UNDERSTANDING PAYMENT', 'line2' => 'PLANS IN DUBAI', 'image' => '/buyer.png', 'link' => '/insights/understanding-payment-plans-in-dubai'],
                            ['category' => 'COMMUNITY SPOTLIGHT', 'line1' => 'WHY FAMILY LIVING', 'line2' => 'COMMUNITIES ARE IN DEMAND', 'image' => '/spotlight.png', 'link' => '/insights/why-family-living-communities-are-in-demand'],
                        ];
                    }

                    $buyRentItemsList = $content['items'] ?? [];
                    if (empty($buyRentItemsList) && $isBuyRentBlock) {
                        $buyRentItemsList = [
                            ['title' => 'BUY', 'link' => '/opportunities?type=buy', 'image' => '/the vally.png'],
                            ['title' => 'RENT', 'link' => '/opportunities?type=rent', 'image' => '/grndpolo.png'],
                        ];
                    }

                    $blogCardsItemsList = $content['items'] ?? [];
                    if (empty($blogCardsItemsList) && $isBlogCardsBlock) {
                        $blogCardsItemsList = [
                            ['title' => 'START OF SALES: HILLSEDGE', 'badge' => 'LAUNCHES', 'image' => '/the vally.png', 'link' => '/insights'],
                            ['title' => 'PRELAUNCH: LIV MARITIME', 'badge' => 'WATERFRONT', 'image' => '/grndpolo.png', 'link' => '/insights'],
                            ['title' => 'DUBAI REAL ESTATE PROPERTY MARKET IN 2024', 'badge' => 'MARKET REPORT', 'image' => '/dubaihill.png', 'link' => '/insights'],
                        ];
                    }

                    $luxFiltersList = $content['filters'] ?? [];
                    if (empty($luxFiltersList) && $isLuxuryPropsBlock) {
                        $luxFiltersList = ['Penthouses', 'Apartments', 'Townhouses', 'Villas'];
                    }
                    $luxCardsList = $content['items'] ?? [];
                    if (empty($luxCardsList) && $isLuxuryPropsBlock) {
                        $luxCardsList = [
                            ['title' => 'Artesia D', 'location' => 'Artesia', 'badge' => 'Apartments', 'subtitle' => 'Apartment', 'beds' => '2', 'baths' => '3', 'area' => '1368 sq.ft', 'price' => 'AED 1,510,000', 'image' => '/the vally.png', 'link' => '/opportunities'],
                            ['title' => 'Apartment Building 3', 'location' => 'Bluewaters Residences', 'badge' => 'Apartments', 'subtitle' => 'Apartment', 'beds' => '1', 'baths' => '2', 'area' => '1133 sq.ft', 'price' => 'AED 6,500,000', 'image' => '/grndpolo.png', 'link' => '/opportunities'],
                            ['title' => 'Regalia by Deyaar', 'location' => 'Business Bay', 'badge' => 'Apartments', 'subtitle' => 'Apartment', 'beds' => '1', 'baths' => '2', 'area' => '818 sq.ft', 'price' => 'AED 1,400,000', 'image' => '/dubaihill.png', 'link' => '/opportunities'],
                        ];
                    }

                    $svcStepsList = $content['items'] ?? [];
                    if (empty($svcStepsList) && $isServicesStepsBlock) {
                        $svcStepsList = [
                            ['subtitle' => 'Consultation', 'title' => 'Personal initial consultation', 'description' => 'We begin by understanding your investment goals, preferred communities, budget, and timeline.', 'image' => ''],
                            ['subtitle' => 'Valuation', 'title' => 'Data-backed market valuation', 'description' => 'We benchmark comparable DLD transactions, rental yields, and developer track records.', 'image' => ''],
                            ['subtitle' => 'Due Diligence', 'title' => 'Complete legal & escrow verification', 'description' => 'Before any commitment, we verify title deeds, Oqood registration, and escrow accounts.', 'image' => ''],
                            ['subtitle' => 'Strategy', 'title' => 'Tailored acquisition & visa mapping', 'description' => 'We align property selection with Golden Visa, Investor Visa, and succession requirements.', 'image' => ''],
                            ['subtitle' => 'Viewings', 'title' => 'Curated private inspections', 'description' => 'In person in Dubai or via live video walkthrough, we arrange focused viewings of vetted properties.', 'image' => ''],
                            ['subtitle' => 'Reports', 'title' => 'Transparent progress & analytics', 'description' => 'Receive clear comparative reports on payment plans, projected ROI, and service charges.', 'image' => ''],
                            ['subtitle' => 'Contracts', 'title' => 'Negotiation & SPA execution', 'description' => 'We negotiate favorable terms and coordinate MOUs, NOCs, POA, and Trustee Office transfers.', 'image' => ''],
                            ['subtitle' => 'After Sales', 'title' => 'Handover, snagging & management', 'description' => 'Our partnership continues post-handover with snagging inspections, Ejari leasing, and management.', 'image' => ''],
                        ];
                    }

                    $svcDiffList = $content['items'] ?? [];
                    if (empty($svcDiffList) && $isServicesDiffBlock) {
                        $svcDiffList = [
                            ['title' => 'No Sales Pressure', 'description' => 'We are compensated when you transact, not when you agree with us. Our advice reflects what the data supports, including when that means not proceeding.'],
                            ['title' => 'On-Ground Daily', 'description' => 'We tour communities, track DLD transactions, and review launches continuously. Recommendations come from direct market involvement, not portal browsing.'],
                            ['title' => 'Data Before Opinion', 'description' => 'Price-per-sqft benchmarks, absorption rates, supply pipelines. Analysis precedes every recommendation. Vague optimism is not a service we offer.'],
                            ['title' => 'Long-Term Framing', 'description' => 'We consider exit liquidity, infrastructure timelines, and demand cycles — not just today’s asking price. Our clients make decisions they are still comfortable with in five years.'],
                        ];
                    }
                @endphp

                <div id="tab-block-{{ $block->id }}" class="section-tab-panel {{ $idx === 0 ? '' : 'hidden' }} bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                    
                    <!-- Section Header -->
                    <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">{{ $friendlyName ?: $blockName }}</h3>
                            @if($block->section_key === 'FullContentSection' || $block->type === 'FullContentSection')
                                <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-0.5 rounded border border-[#EADBCA]">Full WYSIWYG Content</span>
                            @elseif($isFaqBlock)
                                <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-0.5 rounded border border-[#EADBCA]">FAQ Accordion CRUD</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="fs-toggle-wrap cursor-pointer" title="Toggle section visibility on live site">
                                <span class="fs-toggle-switch">
                                    <input type="hidden" name="blocks[{{ $block->id }}][is_visible]" value="0">
                                    <input type="checkbox" name="blocks[{{ $block->id }}][is_visible]" value="1" {{ $block->is_visible ? 'checked' : '' }}>
                                    <span class="fs-toggle-slider"></span>
                                </span>
                                <span class="text-xs font-medium text-[#4B4845]">Visible on Site</span>
                            </label>
                            <input type="hidden" name="blocks[{{ $block->id }}][order]" value="{{ $block->order }}">
                        </div>
                    </div>

                    <!-- Editable Fields -->
                    <div>
                        @if($idx === 0)
                            <!-- Master Page Name (First Tab Only) -->
                            <div class="admin-form-row">
                                <div class="admin-form-col-12">
                                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Page Name *</label>
                                    <input
                                        type="text"
                                        name="page_name"
                                        value="{{ old('page_name', $page->page_name ?? $page->title) }}"
                                        required
                                        placeholder="e.g. Home Page"
                                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >
                                    <input type="hidden" name="title" value="{{ old('page_name', $page->page_name ?? $page->title) }}">
                                    <p class="text-[11px] text-[#8C877F] mt-1">Master name of this page across admin panel and listings.</p>
                                </div>
                            </div>
                        @endif

                        @if($isWatchStoriesBlock)
                            <!-- WATCH / INSTAGRAM STORIES EDITOR -->
                            <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-5">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Section Heading</label>
                                        <input type="text" name="blocks[{{ $block->id }}][heading]" value="{{ $content['heading'] ?? 'Watch' }}" placeholder="Watch" class="w-full px-3.5 py-2 rounded-[8px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Section Subtitle</label>
                                        <input type="text" name="blocks[{{ $block->id }}][subtitle]" value="{{ $content['subtitle'] ?? '60-second answers from our team' }}" placeholder="60-second answers from our team" class="w-full px-3.5 py-2 rounded-[8px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Right Link Label (Optional)</label>
                                        <input type="text" name="blocks[{{ $block->id }}][buttonText]" value="{{ $content['buttonText'] ?? 'All videos' }}" placeholder="All videos" class="w-full px-3.5 py-2 rounded-[8px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Right Link URL (Optional)</label>
                                        <input type="text" name="blocks[{{ $block->id }}][buttonUrl]" value="{{ $content['buttonUrl'] ?? 'https://www.instagram.com/fsrealestateadvisory/' }}" placeholder="https://www.instagram.com/..." class="w-full px-3.5 py-2 rounded-[8px] bg-white border border-[#DCD6CC] text-sm font-mono text-[#1C1B1A]">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between border-t border-[#EAE6DF] pt-4">
                                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Instagram / Story Items</h4>
                                    <button type="button" onclick="addWatchStoryItem('{{ $block->id }}')" class="px-3.5 py-1.5 rounded-[6px] bg-[#BFA16A] text-white text-xs font-semibold cursor-pointer">+ Add Story</button>
                                </div>

                                <div id="watch-stories-list-{{ $block->id }}" class="space-y-4">
                                    @foreach(($content['items'] ?? []) as $sIdx => $stItem)
                                        <div class="watch-story-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3">
                                            <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#F2EFE9]">
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2 py-0.5 rounded bg-[#BFA16A] text-white text-[11px] font-mono font-bold">#{{ $sIdx + 1 }}</span>
                                                    <span class="text-xs font-semibold text-[#1C1B1A]">{{ !empty($stItem['title']) ? $stItem['title'] : 'New Story / Reel' }}</span>
                                                </div>
                                                <button type="button" onclick="this.closest('.watch-story-row').remove()" class="text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded cursor-pointer">Delete</button>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                                <div>
                                                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Title / Short Para</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][title]" value="{{ $stItem['title'] ?? '' }}" placeholder="e.g. Buying property in Dubai..." class="w-full px-3.5 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Instagram / Video Link</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][instagram_url]" value="{{ $stItem['instagram_url'] ?? '' }}" placeholder="https://www.instagram.com/reel/..." class="w-full px-3.5 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Upload Video (.mp4 / .webm &mdash; Auto-plays in popup)</label>
                                                    <input type="file" accept="video/mp4,video/webm,video/quicktime" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][video_file]" class="w-full px-3 py-2 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Or Video URL (.mp4 / YouTube Shorts)</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][video_url]" value="{{ $stItem['video_url'] ?? '' }}" placeholder="/uploads/pages/video.mp4 or https://youtube.com/shorts/..." class="w-full px-3.5 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Thumbnail Image</label>
                                                    <div class="flex items-center gap-3">
                                                        @php
                                                            $stImg = trim((string) ($stItem['image'] ?? ''));
                                                            $stImgSrc = $stImg !== '' ? (str_starts_with($stImg, 'http') ? $stImg : asset(ltrim($stImg, '/'))) : '';
                                                        @endphp
                                                        <img id="watch-thumb-preview-{{ $block->id }}-{{ $sIdx }}"
                                                            src="{{ $stImgSrc }}"
                                                            alt="Thumbnail preview"
                                                            class="w-12 h-12 rounded-full object-cover border border-[#BFA16A] shrink-0 {{ $stImgSrc !== '' ? '' : 'hidden' }}">
                                                        <input type="file" accept="image/*" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][image_file]"
                                                            onchange="previewWatchThumb(this, 'watch-thumb-preview-{{ $block->id }}-{{ $sIdx }}')"
                                                            class="w-full px-3 py-2 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                    </div>
                                                    <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][image]" value="{{ $stItem['image'] ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @elseif($isStatsBlock)
                            <!-- DEDICATED 4 COUNTER SETUP (FIGURE & TEXT ONLY) -->
                            <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4">
                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                    <div>
                                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">4 Performance Statistics Counters</h4>
                                        <p class="text-[11px] text-[#8C877F] mt-0.5">Customize each counter's number/figure and descriptive label text separately.</p>
                                    </div>
                                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">4 Live Metrics</span>
                                </div>

                                <div class="admin-form-row !mb-0">
                                    @foreach(range(0, 3) as $cIdx)
                                        @php
                                            $item = $statsItems[$cIdx] ?? [];
                                            $fig = $item['figure'] ?? $item['label'] ?? '';
                                            $txt = $item['text'] ?? $item['value'] ?? '';
                                        @endphp
                                        <div class="admin-form-col-6 bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition">
                                            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-1.5">
                                                <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Counter #{{ $cIdx + 1 }}</span>
                                                <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Figure (Number / Value) *</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][items][{{ $cIdx }}][figure]"
                                                    value="{{ $fig }}"
                                                    placeholder="e.g. 500+ or AED 1.2B+"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Text / Label *</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][items][{{ $cIdx }}][text]"
                                                    value="{{ $txt }}"
                                                    placeholder="e.g. Families Advised"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            @if(!$isContactFormBlock && !$isAdvPillarsBlock)
                            <!-- Section Heading -->
                            <div class="admin-form-row">
                                <div class="admin-form-col-12">
                                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Heading</label>
                                    <input
                                        type="text"
                                        name="blocks[{{ $block->id }}][heading]"
                                        value="{{ trim(strip_tags($content['heading'] ?? $content['title'] ?? $content['page_name'] ?? '')) }}"
                                        placeholder="Section heading (plain text only)"
                                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >
                                    <input type="hidden" name="blocks[{{ $block->id }}][title]" value="{{ trim(strip_tags($content['heading'] ?? $content['title'] ?? $content['page_name'] ?? '')) }}">
                                    <input type="hidden" name="blocks[{{ $block->id }}][page_name]" value="{{ trim(strip_tags($content['heading'] ?? $content['title'] ?? $content['page_name'] ?? '')) }}">
                                    <p class="text-[11px] text-[#8C877F] mt-1">Plain text only. Frontend automatically applies the styled &lt;h1&gt; heading.</p>
                                </div>
                            </div>
                            @endif
                            @if(!$isWhoWeWorkWithBlock && !$isAdvisoryFrameworkBlock && !$isOpportunitiesPillarsBlock && !$isContactInfoBlock && !$isContactFormBlock && !$isVisitOfficeBlock && !$isAdvPillarsBlock)
                            <!-- Tagline / Subtitle -->
                            <div class="admin-form-row">
                                <div class="admin-form-col-12">
                                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Tagline / Subtitle</label>
                                    <input
                                        type="text"
                                        name="blocks[{{ $block->id }}][subtitle]"
                                        value="{{ trim(strip_tags($content['subtitle'] ?? '')) }}"
                                        placeholder="Section subtitle / tagline"
                                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >
                                </div>
                            </div>
                            @endif

                            @if($isFaqBlock)
                                @php
                                    $faqItems = $content['items'] ?? [];
                                    if (empty($faqItems) && !empty($content['faq_items'])) {
                                        $faqItems = $content['faq_items'];
                                    }
                                @endphp
                                <!-- DEDICATED FAQ CRUD REPEATER SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Frequently Asked Questions (CRUD)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Add, edit, or delete questions and in-depth answers displayed in the interactive accordion on this page.</p>
                                        </div>
                                        <button
                                            type="button"
                                            onclick="addFaqItem('{{ $block->id }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#BFA16A] hover:text-white border border-[#EADBCA] text-xs font-semibold transition cursor-pointer"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            <span>Add FAQ Item</span>
                                        </button>
                                    </div>

                                    <div id="faq-items-list-{{ $block->id }}" class="space-y-4">
                                        @forelse($faqItems as $fIdx => $fItem)
                                            @php
                                                $qText = $fItem['question'] ?? $fItem['title'] ?? $fItem['label'] ?? '';
                                                $aText = $fItem['answer'] ?? $fItem['text'] ?? $fItem['value'] ?? $fItem['description'] ?? '';
                                            @endphp
                                            <div class="faq-item-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative" data-index="{{ $fIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="faq-item-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Question #{{ $fIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeFaqItem(this)"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Question *</label>
                                                    <input
                                                        type="text"
                                                        name="blocks[{{ $block->id }}][items][{{ $fIdx }}][question]"
                                                        value="{{ $qText }}"
                                                        placeholder="e.g. Can foreigners own freehold property in Dubai?"
                                                        required
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Answer *</label>
                                                    <textarea
                                                        name="blocks[{{ $block->id }}][items][{{ $fIdx }}][answer]"
                                                        rows="3"
                                                        placeholder="Detailed, informative answer..."
                                                        required
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >{{ $aText }}</textarea>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="faq-empty-state text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <p class="text-xs font-medium">No FAQ items yet. Click "Add FAQ Item" above to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isHeroBlock && !$isFaqBlock && !$isContactHeroBlock)
                                <!-- DEDICATED HERO & SHOWCASE IMAGE UPLOAD SETUP -->
                                <div class="admin-hero-card">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3 mb-4">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Hero Background &amp; Showcase Image</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Upload a high-resolution hero background image from your local computer or specify a custom URL.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] whitespace-nowrap">Hero Image</span>
                                    </div>

                                    <div class="admin-hero-row" style="display: flex; gap: 24px; align-items: flex-start; width: 100%;">
                                        <!-- Left: Live Thumbnail Preview (Fixed width, never squishes controls) -->
                                        <div class="admin-hero-preview-col" style="flex: 0 0 280px; width: 280px; max-width: 280px;">
                                            <div class="admin-hero-preview-box" style="width: 100%; height: 165px; border-radius: 8px; overflow: hidden; border: 1px solid #DCD6CC; background: #F0EDE8; position: relative;">
                                                <img
                                                    id="{{ $heroPreviewId }}"
                                                    src="{{ !empty($heroCleanImage) ? (str_starts_with($heroExistingImage, 'http') ? $heroExistingImage : asset($heroCleanImage)) : asset('servicehero.png') }}"
                                                    alt="{{ $friendlyName ?: $blockName }}"
                                                    style="width: 100%; height: 100%; object-fit: cover; object-position: center; display: block;"
                                                    onerror="this.src='{{ asset('servicehero.png') }}'"
                                                >
                                                <span style="position: absolute; bottom: 8px; left: 8px; background: rgba(0,0,0,0.72); color: #FFFFFF; font-size: 10px; font-weight: 500; padding: 2px 7px; border-radius: 4px; font-family: monospace;">Live Preview</span>
                                            </div>
                                        </div>

                                        <!-- Right: File Upload Controls -->
                                        <div class="admin-hero-controls-col" style="flex: 1 1 0%; min-width: 260px; width: 100%; display: flex; flex-direction: column; gap: 14px;">
                                            <div>
                                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                                                    Upload New Image (From Local Machine)
                                                </label>
                                                <input
                                                    type="file"
                                                    name="blocks[{{ $block->id }}][hero_image_file]"
                                                    accept="image/*"
                                                    class="w-full text-xs text-[#4B4845] file:mr-3 file:py-2 file:px-3.5 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[8px] bg-white p-1.5"
                                                    onchange="updateOppImagePreview(this, '{{ $heroPreviewId }}')"
                                                >
                                                <p class="text-[11px] text-[#8C877F] mt-1.5">
                                                    Supports JPG, PNG, WEBP, AVIF (Max 12MB). File is saved automatically to <code class="font-mono text-[#9E7B3B] bg-white px-1.5 py-0.5 rounded border border-[#EADBCA]">public/uploads/hero/</code>.
                                                </p>
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider mb-1">
                                                    Current Image Path / Custom URL:
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][hero_image]"
                                                    value="{{ $heroExistingImage ?: '/servicehero.png' }}"
                                                    placeholder="/servicehero.png or https://..."
                                                    class="w-full px-3.5 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Image Alt Text (SEO)</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][image_alt]"
                                                    value="{{ $content['image_alt'] ?? ($content['images'][0]['alt'] ?? '') }}"
                                                    placeholder="Descriptive alt text for this image"
                                                    class="w-full px-3.5 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    @if(!$isAboutHeroBlock)
                                    <!-- Dual CTA Button Configuration -->
                                    <div class="mt-4 pt-4 border-t border-[#EAE6DF] space-y-3">
                                        <div class="admin-form-row !mb-0">
                                            <div class="admin-form-col-6">
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Primary CTA Button Text</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][buttonText]"
                                                    value="{{ $content['buttonText'] ?? 'BOOK STRATEGY SESSION' }}"
                                                    placeholder="BOOK STRATEGY SESSION"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                            <div class="admin-form-col-6">
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Primary CTA URL / Target</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][buttonUrl]"
                                                    value="{{ $content['buttonUrl'] ?? '#booking-modal' }}"
                                                    placeholder="#booking-modal or /contact"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                        <div class="admin-form-row !mb-0">
                                            <div class="admin-form-col-6">
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Secondary Button Text</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][secondaryButtonText]"
                                                    value="{{ $content['secondaryButtonText'] ?? 'EXPLORE OPPORTUNITIES' }}"
                                                    placeholder="EXPLORE OPPORTUNITIES"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                            <div class="admin-form-col-6">
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Secondary Button URL</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][secondaryButtonUrl]"
                                                    value="{{ $content['secondaryButtonUrl'] ?? '/opportunities' }}"
                                                    placeholder="/opportunities"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            @endif

                            @if(!$isOpportunitiesBlock && !$isMarketsBlock && !$isFaqBlock && !$isDisciplinesBlock && !$isAdvisoryFrameworkBlock && !$isWhoWeWorkWithBlock && !$isOpportunitiesPillarsBlock && !$isContactInfoBlock && !$isContactFormBlock && !$isServicesDiffBlock && !$isVisitOfficeBlock && !$isLuxuryPropsBlock && !$isPromptConsultationBlock && !$isAdvPillarsBlock && !$isAdvBannerBlock)
                                <!-- Description (Summernote WYSIWYG Editor) -->
                                <div class="admin-form-row">
                                    <div class="admin-form-col-12">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider">Description (Rich Text &amp; Images)</label>
                                            <span class="text-[11px] text-[#9E7B3B] font-medium bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">WYSIWYG • Image Upload &amp; Resize Enabled</span>
                                        </div>
                                        <textarea
                                            name="blocks[{{ $block->id }}][body]"
                                            rows="6"
                                            placeholder="Enter section description, format paragraphs, or insert images..."
                                            class="summernote-editor w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A]"
                                        >{{ $content['body'] ?? '' }}</textarea>
                                        <p class="text-[11px] text-[#8C877F] mt-1.5">Click the picture icon or drag &amp; drop images anywhere into any paragraph. Click on inserted images to resize (100%, 50%, 25% or drag corner handles) and float left/right.</p>
                                    </div>
                                </div>
                            @endif

                            @if($isOppPlatformBlock)
                                <!-- DEDICATED PLATFORM SHOWCASE SCREENSHOT SETUP -->
                                <div class="admin-hero-card mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3 mb-4">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Platform Showcase &amp; Laptop Mockup Image</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Upload or specify a screenshot of the dedicated property platform displayed inside the laptop mockup on the live page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] whitespace-nowrap">Laptop Screen</span>
                                    </div>

                                    @php
                                        $platExistingImg = $content['images'][0]['url'] ?? $content['image'] ?? '/laptop_Ss.png';
                                        $platCleanImg = ltrim($platExistingImg, '/');
                                        $platPreviewId = 'preview-plat-' . $block->id;
                                    @endphp
                                    <div class="admin-hero-row" style="display: flex; gap: 24px; align-items: flex-start; width: 100%;">
                                        <div class="admin-hero-preview-col" style="flex: 0 0 280px; width: 280px; max-width: 280px;">
                                            <div class="admin-hero-preview-box" style="width: 100%; height: 165px; border-radius: 8px; overflow: hidden; border: 1px solid #DCD6CC; background: #F0EDE8; position: relative;">
                                                <img
                                                    id="{{ $platPreviewId }}"
                                                    src="{{ !empty($platCleanImg) ? (str_starts_with($platExistingImg, 'http') ? $platExistingImg : asset($platCleanImg)) : asset('laptop_Ss.png') }}"
                                                    alt="Platform Screenshot"
                                                    style="width: 100%; height: 100%; object-fit: cover; object-position: top; display: block;"
                                                    onerror="this.src='{{ asset('laptop_Ss.png') }}'"
                                                >
                                                <span style="position: absolute; bottom: 8px; left: 8px; background: rgba(0,0,0,0.72); color: #FFFFFF; font-size: 10px; font-weight: 500; padding: 2px 7px; border-radius: 4px; font-family: monospace;">Laptop Screen</span>
                                            </div>
                                        </div>

                                        <div class="admin-hero-controls-col" style="flex: 1 1 0%; min-width: 260px; width: 100%; display: flex; flex-direction: column; gap: 14px;">
                                            <div>
                                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                                                    Upload Screenshot (From Local Machine)
                                                </label>
                                                <input
                                                    type="file"
                                                    name="blocks[{{ $block->id }}][hero_image_file]"
                                                    accept="image/*"
                                                    class="w-full text-xs text-[#4B4845] file:mr-3 file:py-2 file:px-3.5 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[8px] bg-white p-1.5"
                                                    onchange="updateOppImagePreview(this, '{{ $platPreviewId }}')"
                                                >
                                                <p class="text-[11px] text-[#8C877F] mt-1.5">
                                                    Recommended size: 1200x750 (aspect ratio ~1.6). Uploaded image is displayed inside the laptop mockup frame.
                                                </p>
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider mb-1">
                                                    Current Image Path / Custom URL:
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][hero_image]"
                                                    value="{{ $platExistingImg }}"
                                                    placeholder="/laptop_Ss.png or https://..."
                                                    class="w-full px-3.5 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($isContactInfoBlock)
                                <!-- DEDICATED DIRECT CONTACT CHANNELS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Direct Contact Channels</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize phone, email, office address, and operating hours shown in the contact info list on the live page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Contact Info</span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Call Us / Phone Number -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                Call Us (Phone Number) *
                                            </label>
                                            <input
                                                type="text"
                                                name="blocks[{{ $block->id }}][phone]"
                                                value="{{ $content['phone'] ?? '+971 52 447 4422' }}"
                                                placeholder="+971 52 447 4422"
                                                class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                            >
                                        </div>

                                        <!-- Email Address -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                Email Address *
                                            </label>
                                            <input
                                                type="email"
                                                name="blocks[{{ $block->id }}][email]"
                                                value="{{ $content['email'] ?? 'faraz@fsadvisory.ae' }}"
                                                placeholder="faraz@fsadvisory.ae"
                                                class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                            >
                                        </div>

                                        <!-- Office Location / Address -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                Office Address *
                                            </label>
                                            <input
                                                type="text"
                                                name="blocks[{{ $block->id }}][address]"
                                                value="{{ $content['address'] ?? $content['office'] ?? '3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates' }}"
                                                placeholder="3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates"
                                                class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                            >
                                        </div>

                                        <!-- Operating Hours -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                Operating / Working Hours *
                                            </label>
                                            <input
                                                type="text"
                                                name="blocks[{{ $block->id }}][hours]"
                                                value="{{ $content['hours'] ?? 'Mon - Fri, 9:00 AM - 6:00 PM' }}"
                                                placeholder="Mon - Fri, 9:00 AM - 6:00 PM"
                                                class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                            >
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($isContactFormBlock)
                                <!-- DEDICATED FORM & WHATSAPP CARD SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Consultation Form &amp; WhatsApp Card Configuration</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize lead strategy session form card headings, button label, and direct WhatsApp chat trigger.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Form &amp; WhatsApp</span>
                                    </div>

                                    <div class="space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <!-- Form Card Title -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                    Form Card Title
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][title]"
                                                    value="{{ $content['title'] ?? 'Book your strategy session' }}"
                                                    placeholder="Book your strategy session"
                                                    class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>

                                            <!-- Form Card Subtitle -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                    Form Card Subtitle
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][subtitle]"
                                                    value="{{ $content['subtitle'] ?? "Tell us a little about your goals — we'll take it from there." }}"
                                                    placeholder="Tell us a little about your goals — we'll take it from there."
                                                    class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <!-- Form Submit Button Text -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                    Form Submit Button Text
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][buttonText]"
                                                    value="{{ $content['buttonText'] ?? 'Book my session' }}"
                                                    placeholder="Book my session"
                                                    class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>

                                            <!-- WhatsApp Direct Link / Number -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                    WhatsApp Direct Link / Target URL
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][buttonUrl]"
                                                    value="{{ $content['buttonUrl'] ?? 'https://wa.me/971524474422' }}"
                                                    placeholder="https://wa.me/971524474422"
                                                    class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <!-- WhatsApp Box Title -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                    WhatsApp Card Heading
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][whatsappTitle]"
                                                    value="{{ $content['whatsappTitle'] ?? 'Prefer to message us?' }}"
                                                    placeholder="Prefer to message us?"
                                                    class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>

                                            <!-- WhatsApp Box Subtitle -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                                    WhatsApp Card Subtext
                                                </label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][whatsappSubtitle]"
                                                    value="{{ $content['whatsappSubtitle'] ?? 'Chat on WhatsApp — we typically reply within a few minutes.' }}"
                                                    placeholder="Chat on WhatsApp — we typically reply within a few minutes."
                                                    class="w-full px-3.5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($isWhoWeAreBlock)
                                <!-- DEDICATED PILLARS / FEATURES SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Core Feature Pillars (Title &amp; Text)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize and add multiple icon feature highlights displayed above the button on the live page.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="who-pillars-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($whoPillars) }} {{ count($whoPillars) === 1 ? 'Pillar' : 'Pillars' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addWhoPillar('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Pillar</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="who-pillars-grid-{{ $block->id }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @forelse($whoPillars as $pIdx => $pItem)
                                            @php
                                                $pTitle = $pItem['title'] ?? $pItem['label'] ?? '';
                                                $pText = $pItem['text'] ?? $pItem['value'] ?? '';
                                                $pIcon = $pItem['icon'] ?? (['g.png', 'mar.png', 'ind.png'][$pIdx % 3] ?? 'g.png');
                                            @endphp
                                            <div class="who-pillar-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $pIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        @if(!empty($pIcon))
                                                            <img src="{{ asset(ltrim($pIcon, '/')) }}" alt="{{ $pTitle }}" class="w-4 h-4 object-contain">
                                                        @endif
                                                        <span class="who-pillar-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Pillar #{{ $pIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeWhoPillar(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this pillar"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $pIdx }}][icon]" value="{{ $pIcon }}">

                                                <div class="space-y-3 flex-1">
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Pillar Title *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $pIdx }}][title]"
                                                            value="{{ $pTitle }}"
                                                            placeholder="e.g. Goal-Focused"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>

                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Pillar Text / Description *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $pIdx }}][text]"
                                                            value="{{ $pText }}"
                                                            placeholder="e.g. Solutions aligned with your vision"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="who-pillars-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No feature pillars yet. Click "+ Add Pillar" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isOppCategoriesBlock)
                                <!-- DEDICATED OPPORTUNITIES CATEGORY CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Category Cards (Image, Icon, Title &amp; Description)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Edit the category cards (Family Living, Investment, Luxury, etc.) displayed on the Opportunities page.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="opp-cat-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($oppCategoryCards) }} {{ count($oppCategoryCards) === 1 ? 'Card' : 'Cards' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addOppCategoryCard('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Card</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="opp-cat-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @forelse($oppCategoryCards as $cIdx => $cItem)
                                            @php
                                                $cTitle = $cItem['title'] ?? $cItem['label'] ?? '';
                                                $cDesc = $cItem['description'] ?? $cItem['value'] ?? $cItem['text'] ?? '';
                                                $cImg = $cItem['image'] ?? (['/fam_livin.png', '/investment.png', '/luxury.png'][$cIdx % 3] ?? '/fam_livin.png');
                                                $cIcon = $cItem['icon'] ?? (['/Layer_1.png', '/Layer_1 (1).png', '/Layer_1 (2).png'][$cIdx % 3] ?? '/Layer_1.png');
                                                $cCleanImg = ltrim($cImg, '/');
                                                $cCleanIcon = ltrim($cIcon, '/');
                                                $cImgPreviewId = 'preview-opp-cat-img-' . $block->id . '-' . $cIdx;
                                                $cIconPreviewId = 'preview-opp-cat-icon-' . $block->id . '-' . $cIdx;
                                            @endphp
                                            <div class="opp-cat-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3.5 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $cIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                        <span class="opp-cat-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Card #{{ $cIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeOppCategoryCard(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this card"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <!-- Card Cover Image Preview & Upload -->
                                                <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                                                        <img
                                                            id="{{ $cImgPreviewId }}"
                                                            src="{{ str_starts_with($cImg, 'http') ? $cImg : asset($cCleanImg) }}"
                                                            alt="{{ $cTitle }}"
                                                            class="w-full h-full object-cover object-center"
                                                            onerror="this.src='{{ asset('fam_livin.png') }}'"
                                                        >
                                                    </div>
                                                    <div>
                                                        <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $cIdx }}][image]" value="{{ $cImg }}">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Image</label>
                                                        <input
                                                            type="file"
                                                            name="blocks[{{ $block->id }}][items][{{ $cIdx }}][image_file]"
                                                            accept="image/*"
                                                            class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                            onchange="updateOppImagePreview(this, '{{ $cImgPreviewId }}')"
                                                        >
                                                    </div>
                                                </div>

                                                <!-- Center Icon Badge Preview & Upload -->
                                                <div class="flex items-center gap-3 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="w-11 h-11 rounded-[6px] bg-white flex items-center justify-center border border-[#DCD6CC] shrink-0 p-2 shadow-2xs">
                                                        <img
                                                            id="{{ $cIconPreviewId }}"
                                                            src="{{ str_starts_with($cIcon, 'http') ? $cIcon : asset($cCleanIcon) }}"
                                                            alt="{{ $cTitle }} icon"
                                                            class="w-6 h-6 object-contain"
                                                            onerror="this.src='{{ asset('Layer_1.png') }}'"
                                                        >
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $cIdx }}][icon]" value="{{ $cIcon }}">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Icon</label>
                                                        <input
                                                            type="file"
                                                            name="blocks[{{ $block->id }}][items][{{ $cIdx }}][icon_file]"
                                                            accept="image/*"
                                                            class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                            onchange="updateOppImagePreview(this, '{{ $cIconPreviewId }}')"
                                                        >
                                                    </div>
                                                </div>

                                                <div class="space-y-3 flex-1">
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Title *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $cIdx }}][title]"
                                                            value="{{ $cTitle }}"
                                                            placeholder="e.g. Family Living"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>

                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description *</label>
                                                        <textarea
                                                            name="blocks[{{ $block->id }}][items][{{ $cIdx }}][description]"
                                                            rows="2"
                                                            placeholder="e.g. Communities designed for families and long-term happiness."
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >{{ $cDesc }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="opp-cat-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No category cards yet. Click "+ Add Card" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isVisitOfficeBlock)
                                @php
                                    $visitOfficeItems = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [];
                                @endphp
                                <!-- DEDICATED VISIT OUR OFFICE SIMPLE IMAGE GALLERY EDITOR -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Office Gallery Images</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Add or remove office photos for the coverflow carousel (first image starts in center).</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="visit-office-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($visitOfficeItems) }} {{ count($visitOfficeItems) === 1 ? 'Image' : 'Images' }}
                                            </span>
                                            <button type="button" onclick="addVisitOfficeImage('{{ $block->id }}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                                <span>+ Add Image</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="visit-office-grid-{{ $block->id }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @forelse($visitOfficeItems as $voIdx => $voItem)
                                            @php
                                                $voImg = trim((string) (is_array($voItem) ? ($voItem['image'] ?? $voItem['url'] ?? '') : $voItem));
                                                $voPreviewId = 'preview-visit-office-' . $block->id . '-' . $voIdx;
                                            @endphp
                                            <div class="visit-office-card bg-white border border-[#E8E4DC] rounded-[8px] p-3.5 space-y-2.5 shadow-xs" data-index="{{ $voIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <span class="visit-office-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Image #{{ $voIdx + 1 }}</span>
                                                    <button type="button" onclick="removeVisitOfficeImage(this, '{{ $block->id }}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition cursor-pointer">Delete</button>
                                                </div>
                                                <div class="w-full h-32 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#FAF8F5] flex items-center justify-center">
                                                    @if($voImg !== '')
                                                        <img id="{{ $voPreviewId }}" src="{{ str_starts_with($voImg, 'http') ? $voImg : asset(ltrim($voImg, '/')) }}" alt="Office Photo" class="w-full h-full object-cover">
                                                    @else
                                                        <img id="{{ $voPreviewId }}" src="" alt="Preview" class="w-full h-full object-cover hidden">
                                                        <span class="text-[10px] text-[#8C877F]">No Image</span>
                                                    @endif
                                                </div>
                                                <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $voIdx }}][image]" value="{{ $voImg }}">
                                                <input type="file" name="blocks[{{ $block->id }}][items][{{ $voIdx }}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '{{ $voPreviewId }}')">
                                            </div>
                                        @empty
                                            <div class="visit-office-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No office images yet. Click "+ Add Image" to upload.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isServicesDiffBlock)
                                <!-- DEDICATED THE DIFFERENCE ITEMS EDITOR (HEADING + CONTENT + ADD/DELETE) -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Difference Points (Heading &amp; Content)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Add, edit, or delete numbered difference points displayed below the Services cards.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="svc-diff-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($svcDiffList) }} {{ count($svcDiffList) === 1 ? 'Item' : 'Items' }}
                                            </span>
                                            <button type="button" onclick="addSvcDiffItem('{{ $block->id }}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                                <span>+ Add Item</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="svc-diff-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @forelse($svcDiffList as $dIdx => $dItem)
                                            <div class="svc-diff-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs" data-index="{{ $dIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <span class="svc-diff-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">{{ sprintf('%02d', $dIdx + 1) }}</span>
                                                    <button type="button" onclick="removeSvcDiffItem(this, '{{ $block->id }}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition cursor-pointer">Delete</button>
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Heading *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $dIdx }}][title]" value="{{ $dItem['title'] ?? '' }}" placeholder="e.g. No Sales Pressure" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Content *</label>
                                                    <textarea name="blocks[{{ $block->id }}][items][{{ $dIdx }}][description]" rows="3" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">{{ $dItem['description'] ?? $dItem['text'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="svc-diff-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No items yet. Click "+ Add Item" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isServicesStepsBlock)
                                <!-- DEDICATED SERVICES 8-STEP PROCESS EDITOR -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Process Steps (Tab Label, Detail Heading, Content &amp; Image)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Icons are hardcoded in the template; edit each step's text and upload its side-by-side image below.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                            {{ count($svcStepsList) }} Steps
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($svcStepsList as $stIdx => $stItem)
                                            @php
                                                $stLabel = $stItem['subtitle'] ?? ('Step ' . ($stIdx + 1));
                                                $stTitle = $stItem['title'] ?? '';
                                                $stDesc = $stItem['description'] ?? $stItem['text'] ?? '';
                                                $stImg = trim((string) ($stItem['image'] ?? ''));
                                                $stPreviewId = 'preview-svc-step-' . $block->id . '-' . $stIdx;
                                                $stIconUrl = asset('images/services-steps/step-' . (($stIdx % 8) + 1) . '.png');
                                            @endphp
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <img src="{{ $stIconUrl }}" alt="{{ $stLabel }}" class="w-5 h-5 object-contain">
                                                        <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Step #{{ $stIdx + 1 }} &mdash; {{ $stLabel }}</span>
                                                    </div>
                                                </div>
                                                <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="relative w-full h-24 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-white flex items-center justify-center">
                                                        @if($stImg !== '')
                                                            <img id="{{ $stPreviewId }}" src="{{ str_starts_with($stImg, 'http') ? $stImg : asset(ltrim($stImg, '/')) }}" alt="{{ $stTitle }}" class="w-full h-full object-cover">
                                                        @else
                                                            <img id="{{ $stPreviewId }}" src="" alt="Preview" class="w-full h-full object-cover hidden">
                                                            <div class="flex flex-col items-center gap-1 text-[#8C877F]">
                                                                <img src="{{ $stIconUrl }}" alt="{{ $stLabel }}" class="w-7 h-7 object-contain opacity-80">
                                                                <span class="text-[10px]">No Image</span>
                                                            </div>
                                                        @endif
                                                        <span class="absolute top-1.5 left-1.5 w-7 h-7 rounded-md bg-white/95 border border-[#E8E4DC] shadow-xs flex items-center justify-center p-1" title="Step {{ $stIdx + 1 }} Icon">
                                                            <img src="{{ $stIconUrl }}" alt="{{ $stLabel }}" class="w-full h-full object-contain">
                                                        </span>
                                                    </div>
                                                    <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $stIdx }}][image]" value="{{ $stImg }}">
                                                    <input type="file" name="blocks[{{ $block->id }}][items][{{ $stIdx }}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '{{ $stPreviewId }}')">
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Icon Tab Label *</label>
                                                        <input type="text" name="blocks[{{ $block->id }}][items][{{ $stIdx }}][subtitle]" value="{{ $stLabel }}" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Detail Heading *</label>
                                                        <input type="text" name="blocks[{{ $block->id }}][items][{{ $stIdx }}][title]" value="{{ $stTitle }}" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Detail Content *</label>
                                                    <textarea name="blocks[{{ $block->id }}][items][{{ $stIdx }}][description]" rows="2" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">{{ $stDesc }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isLuxuryPropsBlock)
                                <!-- DEDICATED LUXURY PROPERTIES SECTION (FILTERS + PROPERTY CARDS) -->
                                <div class="space-y-5 mb-5">
                                    <!-- Filter Tabs Manager -->
                                    <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 space-y-3">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#EAE6DF] pb-3">
                                            <div>
                                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Filter Tabs (Add, Rename &amp; Delete)</h4>
                                                <p class="text-[11px] text-[#8C877F] mt-0.5">Manage the category filter tabs shown below the Luxury Properties heading.</p>
                                            </div>
                                            <button type="button" onclick="addLuxFilter('{{ $block->id }}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                                <span>+ Add Filter</span>
                                            </button>
                                        </div>
                                        <div id="lux-filters-list-{{ $block->id }}" class="flex flex-wrap gap-2.5">
                                            @foreach($luxFiltersList as $fIdx => $fName)
                                                <div class="lux-filter-chip flex items-center gap-1.5 bg-white border border-[#DCD6CC] rounded-[6px] px-2.5 py-1.5 shadow-2xs">
                                                    <input type="text" name="blocks[{{ $block->id }}][filters][]" value="{{ $fName }}" oninput="syncLuxFilterDropdowns('{{ $block->id }}')" placeholder="Filter name" class="lux-filter-input text-xs font-medium text-[#1C1B1A] w-28 focus:outline-none">
                                                    <button type="button" onclick="removeLuxFilter(this, '{{ $block->id }}')" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-1 cursor-pointer" title="Delete filter">&times;</button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Property Cards Manager -->
                                    <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                            <div>
                                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Property Cards (Image, Specs, Price &amp; Redirect Link)</h4>
                                                <p class="text-[11px] text-[#8C877F] mt-0.5">Assign each property card to a filter tab and customize its details.</p>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span id="lux-cards-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                    {{ count($luxCardsList) }} {{ count($luxCardsList) === 1 ? 'Card' : 'Cards' }}
                                                </span>
                                                <button type="button" onclick="addLuxPropertyCard('{{ $block->id }}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs font-semibold uppercase tracking-wider cursor-pointer">
                                                    <span>+ Add Property</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div id="lux-cards-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            @forelse($luxCardsList as $lIdx => $lItem)
                                                @php
                                                    $lTitle = $lItem['title'] ?? $lItem['label'] ?? '';
                                                    $lLoc = $lItem['location'] ?? '';
                                                    $lFilter = $lItem['badge'] ?? $lItem['category'] ?? ($luxFiltersList[0] ?? 'Apartments');
                                                    $lType = $lItem['subtitle'] ?? 'Apartment';
                                                    $lBeds = $lItem['beds'] ?? '2';
                                                    $lBaths = $lItem['baths'] ?? '2';
                                                    $lArea = $lItem['area'] ?? '1200 sq.ft';
                                                    $lPrice = $lItem['price'] ?? 'AED 1,500,000';
                                                    $lLink = $lItem['link'] ?? '/opportunities';
                                                    $lImg = $lItem['image'] ?? '/the vally.png';
                                                    $lCleanImg = ltrim($lImg, '/');
                                                    $lPreviewId = 'preview-lux-card-' . $block->id . '-' . $lIdx;
                                                @endphp
                                                <div class="lux-card-item bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $lIdx }}">
                                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                        <span class="lux-card-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Property #{{ $lIdx + 1 }}</span>
                                                        <button type="button" onclick="removeLuxPropertyCard(this, '{{ $block->id }}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition cursor-pointer">Delete</button>
                                                    </div>

                                                    <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                        <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                                                            <img id="{{ $lPreviewId }}" src="{{ str_starts_with($lImg, 'http') ? $lImg : asset($lCleanImg) }}" alt="{{ $lTitle }}" class="w-full h-full object-cover object-center" onerror="this.src='{{ asset('the vally.png') }}'">
                                                        </div>
                                                        <div>
                                                            <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][image]" value="{{ $lImg }}">
                                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Property Image</label>
                                                            <input type="file" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white bg-white p-1 rounded-[6px] border border-[#DCD6CC]" onchange="updateOppImagePreview(this, '{{ $lPreviewId }}')">
                                                        </div>
                                                    </div>

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Property Title *</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][title]" value="{{ $lTitle }}" placeholder="e.g. Artesia D" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Location *</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][location]" value="{{ $lLoc }}" placeholder="e.g. Business Bay" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Filter Tab *</label>
                                                            <select name="blocks[{{ $block->id }}][items][{{ $lIdx }}][badge]" class="lux-card-filter-select w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                                @foreach($luxFiltersList as $fOpt)
                                                                    <option value="{{ $fOpt }}" {{ strcasecmp(trim($lFilter), trim($fOpt)) === 0 ? 'selected' : '' }}>{{ $fOpt }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Type Label</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][subtitle]" value="{{ $lType }}" placeholder="e.g. Apartment" class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                        </div>
                                                    </div>

                                                    <div class="grid grid-cols-3 gap-2">
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Beds</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][beds]" value="{{ $lBeds }}" placeholder="2" class="w-full px-2 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Baths</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][baths]" value="{{ $lBaths }}" placeholder="3" class="w-full px-2 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Area</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][area]" value="{{ $lArea }}" placeholder="1368 sq.ft" class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                        </div>
                                                    </div>

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Price *</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][price]" value="{{ $lPrice }}" placeholder="AED 1,510,000" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Redirect Link URL *</label>
                                                            <input type="text" name="blocks[{{ $block->id }}][items][{{ $lIdx }}][link]" value="{{ $lLink }}" placeholder="/opportunities" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="lux-cards-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                    <p class="text-xs font-medium">No property cards yet. Click "+ Add Property" to create one.</p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($isBlogCardsBlock)
                                <!-- DEDICATED HOME BLOG CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Blog Cards (Heading, Tagline, Image &amp; Redirect Link)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Card #1 displays as the large featured left card; Cards #2 &amp; #3 stack on the right.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="home-blog-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($blogCardsItemsList) }} {{ count($blogCardsItemsList) === 1 ? 'Card' : 'Cards' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addHomeBlogCard('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Blog Card</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="home-blog-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @forelse($blogCardsItemsList as $bIdx => $bItem)
                                            @php
                                                $bTitle = $bItem['title'] ?? $bItem['label'] ?? '';
                                                $bBadge = $bItem['badge'] ?? $bItem['subtitle'] ?? 'BLOG';
                                                $bLink = $bItem['link'] ?? '/insights';
                                                $bImg = $bItem['image'] ?? (['/the vally.png', '/grndpolo.png', '/dubaihill.png'][$bIdx % 3] ?? '/the vally.png');
                                                $bCleanImg = ltrim($bImg, '/');
                                                $bPreviewId = 'preview-home-blog-img-' . $block->id . '-' . $bIdx;
                                            @endphp
                                            <div class="home-blog-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $bIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                        <span class="home-blog-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Card #{{ $bIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeHomeBlogCard(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this blog card"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                                                        <img
                                                            id="{{ $bPreviewId }}"
                                                            src="{{ str_starts_with($bImg, 'http') ? $bImg : asset($bCleanImg) }}"
                                                            alt="{{ $bTitle }}"
                                                            class="w-full h-full object-cover object-center"
                                                            onerror="this.src='{{ asset('the vally.png') }}'"
                                                        >
                                                    </div>
                                                    <div>
                                                        <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $bIdx }}][image]" value="{{ $bImg }}">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Image</label>
                                                        <input
                                                            type="file"
                                                            name="blocks[{{ $block->id }}][items][{{ $bIdx }}][image_file]"
                                                            accept="image/*"
                                                            class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                            onchange="updateOppImagePreview(this, '{{ $bPreviewId }}')"
                                                        >
                                                    </div>
                                                </div>

                                                <div class="space-y-2.5 flex-1">
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Tagline / Category *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $bIdx }}][badge]"
                                                            value="{{ $bBadge }}"
                                                            placeholder="e.g. LAUNCHES"
                                                            required
                                                            class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Heading *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $bIdx }}][title]"
                                                            value="{{ $bTitle }}"
                                                            placeholder="e.g. START OF SALES: HILLSEDGE"
                                                            required
                                                            class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Redirect Link URL *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $bIdx }}][link]"
                                                            value="{{ $bLink }}"
                                                            placeholder="e.g. /insights/..."
                                                            required
                                                            class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="home-blog-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No blog cards yet. Click "+ Add Blog Card" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isBuyRentBlock)
                                <!-- DEDICATED BUY & RENT INTERACTIVE HOVER SHOWCASE SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Interactive Hover Options (BUY / RENT Buttons, Links &amp; Images)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Each option acts as a clickable button on the left and switches the right-side showcase image on hover.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="buy-rent-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($buyRentItemsList) }} {{ count($buyRentItemsList) === 1 ? 'Option' : 'Options' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addBuyRentOption('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Option</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="buy-rent-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @forelse($buyRentItemsList as $brIdx => $brItem)
                                            @php
                                                $brTitle = $brItem['title'] ?? $brItem['label'] ?? ($brIdx === 0 ? 'BUY' : 'RENT');
                                                $brLink = $brItem['link'] ?? '/opportunities';
                                                $brImg = $brItem['image'] ?? ($brIdx === 0 ? '/the vally.png' : '/grndpolo.png');
                                                $brCleanImg = ltrim($brImg, '/');
                                                $brPreviewId = 'preview-buy-rent-img-' . $block->id . '-' . $brIdx;
                                            @endphp
                                            <div class="buy-rent-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $brIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                        <span class="buy-rent-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Option #{{ $brIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeBuyRentOption(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this option"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="w-full h-32 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                                                        <img
                                                            id="{{ $brPreviewId }}"
                                                            src="{{ str_starts_with($brImg, 'http') ? $brImg : asset($brCleanImg) }}"
                                                            alt="{{ $brTitle }}"
                                                            class="w-full h-full object-cover object-center"
                                                            onerror="this.src='{{ asset('the vally.png') }}'"
                                                        >
                                                    </div>
                                                    <div>
                                                        <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $brIdx }}][image]" value="{{ $brImg }}">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Hover Showcase Image</label>
                                                        <input
                                                            type="file"
                                                            name="blocks[{{ $block->id }}][items][{{ $brIdx }}][image_file]"
                                                            accept="image/*"
                                                            class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                            onchange="updateOppImagePreview(this, '{{ $brPreviewId }}')"
                                                        >
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Heading / Button Text *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $brIdx }}][title]"
                                                            value="{{ $brTitle }}"
                                                            placeholder="e.g. BUY or RENT"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Redirect Link URL *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $brIdx }}][link]"
                                                            value="{{ $brLink }}"
                                                            placeholder="e.g. /opportunities?type=buy"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="buy-rent-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No options yet. Click "+ Add Option" to create BUY / RENT buttons.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isInsightsCardsBlock)
                                <!-- DEDICATED INSIGHTS CARDS GRID SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Insights Article Cards (Image, Category, Headline &amp; Link)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Edit the article cards displayed in the Insights Grid on the Insights page.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="ins-cards-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($insightCardsList) }} {{ count($insightCardsList) === 1 ? 'Card' : 'Cards' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addInsightPageCard('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Card</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="ins-cards-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @forelse($insightCardsList as $iIdx => $iItem)
                                            @php
                                                $iCat = $iItem['category'] ?? $iItem['badge'] ?? $iItem['label'] ?? 'MARKET INSIGHT';
                                                $iLine1 = $iItem['line1'] ?? $iItem['title'] ?? '';
                                                $iLine2 = $iItem['line2'] ?? $iItem['text'] ?? '';
                                                $iImg = $iItem['image'] ?? (['/outlook.png', '/invest.png', '/buyer.png', '/spotlight.png'][$iIdx % 4] ?? '/outlook.png');
                                                $iLink = $iItem['link'] ?? '/insights';
                                                $iCleanImg = ltrim($iImg, '/');
                                                $iImgPreviewId = 'preview-ins-card-img-' . $block->id . '-' . $iIdx;
                                            @endphp
                                            <div class="ins-card-item bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $iIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                        <span class="ins-card-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Card #{{ $iIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeInsightPageCard(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this card"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                                                        <img
                                                            id="{{ $iImgPreviewId }}"
                                                            src="{{ str_starts_with($iImg, 'http') ? $iImg : asset($iCleanImg) }}"
                                                            alt="{{ $iLine1 }}"
                                                            class="w-full h-full object-cover object-center"
                                                            onerror="this.src='{{ asset('outlook.png') }}'"
                                                        >
                                                    </div>
                                                    <div>
                                                        <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $iIdx }}][image]" value="{{ $iImg }}">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Image</label>
                                                        <input
                                                            type="file"
                                                            name="blocks[{{ $block->id }}][items][{{ $iIdx }}][image_file]"
                                                            accept="image/*"
                                                            class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                            onchange="updateOppImagePreview(this, '{{ $iImgPreviewId }}')"
                                                        >
                                                    </div>
                                                </div>

                                                <div class="space-y-2.5 flex-1">
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Category Badge *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $iIdx }}][badge]"
                                                            value="{{ $iCat }}"
                                                            placeholder="e.g. MARKET OUTLOOK"
                                                            required
                                                            class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Headline Line 1 *</label>
                                                            <input
                                                                type="text"
                                                                name="blocks[{{ $block->id }}][items][{{ $iIdx }}][line1]"
                                                                value="{{ $iLine1 }}"
                                                                placeholder="e.g. DUBAI REAL ESTATE"
                                                                required
                                                                class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                            >
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Headline Line 2 *</label>
                                                            <input
                                                                type="text"
                                                                name="blocks[{{ $block->id }}][items][{{ $iIdx }}][line2]"
                                                                value="{{ $iLine2 }}"
                                                                placeholder="e.g. MARKET OUTLOOK 2024"
                                                                required
                                                                class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                            >
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Article Link URL</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $iIdx }}][link]"
                                                            value="{{ $iLink }}"
                                                            placeholder="/insights/dubai-real-estate-market-outlook-2024"
                                                            class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="ins-cards-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No insight cards yet. Click "+ Add Card" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isOpportunitiesPillarsBlock)
                                <!-- DEDICATED OPPORTUNITIES FEATURE PILLARS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Key Feature Pillars (Icon, Title &amp; 2 Sub-Lines)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize and add multiple feature highlights displayed under the platform showcase on the Opportunities page.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="opp-pillars-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($oppPillars) }} {{ count($oppPillars) === 1 ? 'Pillar' : 'Pillars' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addOppPillar('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Pillar</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="opp-pillars-grid-{{ $block->id }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @forelse($oppPillars as $pIdx => $pItem)
                                            @php
                                                $pTitle = $pItem['title'] ?? $pItem['label'] ?? '';
                                                $pLine1 = $pItem['subtitle'] ?? $pItem['line1'] ?? '';
                                                $pLine2 = $pItem['text'] ?? $pItem['value'] ?? $pItem['line2'] ?? '';
                                                $pIcon = $pItem['icon'] ?? (['/expert_analysis.png', '/transparent.png', '/better_dec.png'][$pIdx % 3] ?? '/expert_analysis.png');
                                                $pCleanIcon = ltrim($pIcon, '/');
                                                $previewId = 'preview-opp-pillar-' . $block->id . '-' . $pIdx;
                                            @endphp
                                            <div class="opp-pillar-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3.5 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $pIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                        <span class="opp-pillar-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Pillar #{{ $pIdx + 1 }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeOppPillar(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this pillar"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <!-- Icon Preview & File Upload -->
                                                <div class="flex items-center gap-3 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                                                    <div class="w-12 h-12 rounded-[6px] bg-white flex items-center justify-center border border-[#DCD6CC] shrink-0 p-2 shadow-2xs">
                                                        <img
                                                            id="{{ $previewId }}"
                                                            src="{{ asset($pCleanIcon) }}"
                                                            alt="{{ $pTitle }}"
                                                            class="w-7 h-7 object-contain"
                                                            onerror="this.src='{{ asset('expert_analysis.png') }}'"
                                                        >
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $pIdx }}][icon]" value="{{ $pIcon }}">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Pillar Icon</label>
                                                        <input
                                                            type="file"
                                                            name="blocks[{{ $block->id }}][items][{{ $pIdx }}][image_file]"
                                                            accept="image/*"
                                                            class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                            onchange="updateOppImagePreview(this, '{{ $previewId }}')"
                                                        >
                                                    </div>
                                                </div>

                                                <div class="space-y-3 flex-1">
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Pillar Title *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $pIdx }}][title]"
                                                            value="{{ $pTitle }}"
                                                            placeholder="e.g. Expert Analysis"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>

                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Line 1 (Subtitle) *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $pIdx }}][subtitle]"
                                                            value="{{ $pLine1 }}"
                                                            placeholder="e.g. Data-Driven Insight"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>

                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Line 2 (Description) *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $pIdx }}][text]"
                                                            value="{{ $pLine2 }}"
                                                            placeholder="e.g. For Every Opportunity"
                                                            required
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="opp-pillars-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No feature pillars yet. Click "+ Add Pillar" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isValuesBlock)
                                <!-- DEDICATED 4 VALUES CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">4 Core Value Cards (Title &amp; Description)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize the 4 brand value cards displayed on the About Us page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">4 Values</span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach(range(0, 3) as $vIdx)
                                            @php
                                                $vItem = $valueItems[$vIdx] ?? [];
                                                $vTitle = $vItem['title'] ?? $vItem['label'] ?? '';
                                                $vText = $vItem['text'] ?? $vItem['description'] ?? $vItem['value'] ?? '';
                                                $vIcon = $vItem['icon'] ?? (['/client.png', '/integrity.png', '/excellence.png', '/long term.png'][$vIdx] ?? '/client.png');
                                                $vIconClean = ltrim($vIcon, '/');
                                            @endphp
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        @if(!empty($vIconClean))
                                                            <div class="w-7 h-7 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center p-1">
                                                                <img src="{{ asset($vIconClean) }}" alt="{{ $vTitle }}" class="w-4 h-4 object-contain">
                                                            </div>
                                                        @endif
                                                        <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Value Card #{{ $vIdx + 1 }}</span>
                                                    </div>
                                                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                </div>

                                                <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $vIdx }}][icon]" value="{{ $vIcon }}">

                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Title *</label>
                                                    <input
                                                        type="text"
                                                        name="blocks[{{ $block->id }}][items][{{ $vIdx }}][title]"
                                                        value="{{ $vTitle }}"
                                                        placeholder="e.g. Client First"
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Description *</label>
                                                    <textarea
                                                        name="blocks[{{ $block->id }}][items][{{ $vIdx }}][text]"
                                                        rows="2"
                                                        placeholder="e.g. Your goals come before everything else."
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >{{ $vText }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isMarketsBlock)
                                <!-- DEDICATED 3 GLOBAL MARKET CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">3 Global Market Showcase Cards</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize the 3 strategic global market cards (Image upload &amp; City / Region title).</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">3 Markets</span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        @foreach(range(0, 2) as $mIdx)
                                            @php
                                                $mItem = $marketCards[$mIdx] ?? [];
                                                $mTitle = $mItem['title'] ?? $mItem['label'] ?? (['Dubai, UAE', 'Karachi, Pakistan', 'Miami, USA'][$mIdx] ?? '');
                                                $mImage = $mItem['image'] ?? (['/dubai.png', '/karachi.png', '/miami.png'][$mIdx] ?? '/dubai.png');
                                                $mCleanImage = ltrim($mImage, '/');
                                                $previewId = 'preview-mkt-' . $block->id . '-' . $mIdx;
                                            @endphp
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3.5 shadow-xs hover:border-[#BFA16A] transition">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Market #{{ $mIdx + 1 }}</span>
                                                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                </div>

                                                <!-- Image Preview -->
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Market Image</label>
                                                    <div class="w-full h-36 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-gray-100 relative shadow-xs mb-2">
                                                        <img
                                                            id="{{ $previewId }}"
                                                            src="{{ asset($mCleanImage) }}"
                                                            alt="{{ $mTitle }}"
                                                            class="w-full h-full object-cover object-center"
                                                            onerror="this.src='{{ asset('dubai.png') }}'"
                                                        >
                                                        <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[9px] px-1.5 py-0.5 rounded">Preview</span>
                                                    </div>

                                                    <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $mIdx }}][image]" value="{{ $mImage }}">

                                                    <label class="block text-[10px] font-medium text-[#6F6B64] mb-1">Upload New Image:</label>
                                                    <input
                                                        type="file"
                                                        name="blocks[{{ $block->id }}][items][{{ $mIdx }}][image_file]"
                                                        accept="image/*"
                                                        class="w-full text-xs text-[#4B4845] file:mr-2 file:py-1 file:px-2.5 file:rounded-[4px] file:border-0 file:text-[11px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                        onchange="updateOppImagePreview(this, '{{ $previewId }}')"
                                                    >
                                                </div>

                                                <!-- Market Title -->
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">City / Country Name *</label>
                                                    <input
                                                        type="text"
                                                        name="blocks[{{ $block->id }}][items][{{ $mIdx }}][title]"
                                                        value="{{ $mTitle }}"
                                                        placeholder="e.g. Dubai, UAE"
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isAdvisoryFrameworkBlock)
                                <!-- DEDICATED 5-STEP ADVISORY FRAMEWORK CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">5-Step Advisory Framework Process Cards</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize the 5 framework steps (Step badge, Title, Icon upload &amp; Description) displayed on the Advisory page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">5 Steps</span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        @foreach(range(0, 4) as $sIdx)
                                            @php
                                                $sItem = $frameworkCards[$sIdx] ?? [];
                                                $sBadge = $sItem['badge'] ?? str_pad($sIdx + 1, 2, '0', STR_PAD_LEFT);
                                                $sTitle = $sItem['title'] ?? $sItem['label'] ?? (['Understand', 'Analyses', 'Curate', 'Advise', 'Support'][$sIdx] ?? '');
                                                $sText = $sItem['text'] ?? $sItem['desc'] ?? $sItem['description'] ?? $sItem['value'] ?? '';
                                                $sIcon = $sItem['icon'] ?? $sItem['image'] ?? (['/understand.png', '/analyses.png', '/curate.png', '/advise.png', '/support.png'][$sIdx] ?? '/understand.png');
                                                $sCleanIcon = ltrim($sIcon, '/');
                                                $previewId = 'preview-adv-fw-' . $block->id . '-' . $sIdx;
                                            @endphp
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-5 space-y-4 shadow-xs hover:border-[#BFA16A] transition flex flex-col justify-between">
                                                <div class="space-y-4">
                                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2.5">
                                                        <div class="flex items-center gap-2">
                                                            <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                            <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Step #{{ $sIdx + 1 }}</span>
                                                        </div>
                                                        <span class="text-xs font-mono font-bold text-[#C5A47E] bg-[#FAF8F5] px-2 py-0.5 rounded border border-[#E8E4DC]">{{ $sBadge }}</span>
                                                    </div>

                                                    <!-- Icon Preview & File Upload (Horizontal Bar) -->
                                                    <div class="flex items-center gap-3.5 bg-[#FAF8F5] p-3 rounded-[6px] border border-[#EAE6DF]">
                                                        <div class="w-12 h-12 rounded-[8px] bg-white flex items-center justify-center border border-[#DCD6CC] shrink-0 p-2 shadow-2xs">
                                                            <img
                                                                id="{{ $previewId }}"
                                                                src="{{ asset($sCleanIcon) }}"
                                                                alt="{{ $sTitle }}"
                                                                class="w-7 h-7 object-contain"
                                                                onerror="this.src='{{ asset('understand.png') }}'"
                                                            >
                                                        </div>

                                                        <div class="flex-1 min-w-0">
                                                            <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $sIdx }}][icon]" value="{{ $sIcon }}">
                                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Step Icon</label>
                                                            <input
                                                                type="file"
                                                                name="blocks[{{ $block->id }}][items][{{ $sIdx }}][image_file]"
                                                                accept="image/*"
                                                                class="w-full text-xs text-[#4B4845] file:mr-2 file:py-1 file:px-2.5 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                                onchange="updateOppImagePreview(this, '{{ $previewId }}')"
                                                            >
                                                        </div>
                                                    </div>

                                                    <!-- Step Badge & Step Title (2 Columns) -->
                                                    <div class="grid grid-cols-3 gap-3">
                                                        <div class="col-span-1">
                                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Step Badge *</label>
                                                            <input
                                                                type="text"
                                                                name="blocks[{{ $block->id }}][items][{{ $sIdx }}][badge]"
                                                                value="{{ $sBadge }}"
                                                                placeholder="0{{ $sIdx + 1 }}"
                                                                class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono font-bold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                            >
                                                        </div>
                                                        <div class="col-span-2">
                                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Step Title *</label>
                                                            <input
                                                                type="text"
                                                                name="blocks[{{ $block->id }}][items][{{ $sIdx }}][title]"
                                                                value="{{ $sTitle }}"
                                                                placeholder="e.g. Understand"
                                                                class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-bold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                            >
                                                        </div>
                                                    </div>

                                                    <!-- Step Description -->
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description *</label>
                                                        <textarea
                                                            name="blocks[{{ $block->id }}][items][{{ $sIdx }}][text]"
                                                            rows="3"
                                                            placeholder="Enter step details..."
                                                            class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs leading-relaxed font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >{{ $sText }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isWhoWeWorkWithBlock)
                                <!-- DEDICATED 3 CLIENT TARGET CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">3 Client Focus Cards (Who We Work With)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize the 3 client focus cards (Title, Icon upload &amp; Description) displayed on the Advisory page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">3 Cards</span>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        @foreach(range(0, 2) as $wIdx)
                                            @php
                                                $wItem = $workWithCards[$wIdx] ?? [];
                                                $wTitle = $wItem['title'] ?? $wItem['label'] ?? (['Families', 'Investors', 'Global Clients'][$wIdx] ?? '');
                                                $wText = $wItem['text'] ?? $wItem['desc'] ?? $wItem['description'] ?? $wItem['value'] ?? '';
                                                $wIcon = $wItem['icon'] ?? $wItem['image'] ?? (['/families.png', '/investor.png', '/global.png'][$wIdx] ?? '/families.png');
                                                $wCleanIcon = ltrim($wIcon, '/');
                                                $previewId = 'preview-adv-client-' . $block->id . '-' . $wIdx;
                                            @endphp
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3.5 shadow-xs hover:border-[#BFA16A] transition">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Client Card #{{ $wIdx + 1 }}</span>
                                                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                                                </div>

                                                <!-- Icon Preview & Upload -->
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Icon</label>
                                                    <div class="w-14 h-14 rounded-[6px] bg-[#BFA16A] flex items-center justify-center mb-2 mx-auto shadow-sm p-2">
                                                        <img
                                                            id="{{ $previewId }}"
                                                            src="{{ asset($wCleanIcon) }}"
                                                            alt="{{ $wTitle }}"
                                                            class="w-7 h-7 object-contain brightness-0 invert"
                                                            onerror="this.src='{{ asset('families.png') }}'"
                                                        >
                                                    </div>

                                                    <input type="hidden" name="blocks[{{ $block->id }}][items][{{ $wIdx }}][icon]" value="{{ $wIcon }}">

                                                    <label class="block text-[10px] font-medium text-[#6F6B64] mb-1">Upload New Icon:</label>
                                                    <input
                                                        type="file"
                                                        name="blocks[{{ $block->id }}][items][{{ $wIdx }}][image_file]"
                                                        accept="image/*"
                                                        class="w-full text-xs text-[#4B4845] file:mr-2 file:py-1 file:px-2.5 file:rounded-[4px] file:border-0 file:text-[11px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                        onchange="updateOppImagePreview(this, '{{ $previewId }}')"
                                                    >
                                                </div>

                                                <!-- Card Title -->
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Title *</label>
                                                    <input
                                                        type="text"
                                                        name="blocks[{{ $block->id }}][items][{{ $wIdx }}][title]"
                                                        value="{{ $wTitle }}"
                                                        placeholder="e.g. Families"
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >
                                                </div>

                                                <!-- Card Description -->
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description *</label>
                                                    <textarea
                                                        name="blocks[{{ $block->id }}][items][{{ $wIdx }}][text]"
                                                        rows="2"
                                                        placeholder="e.g. Finding The Right Home In The Right Community."
                                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                    >{{ $wText }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isOpportunitiesBlock)
                                <!-- DEDICATED DYNAMIC FEATURED OPPORTUNITY CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-5 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Featured Opportunity Cards (Dynamic Cards)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize showcase opportunity cards (Image, Score, Title, Developer, Category Badge &amp; Description). Display-only showcase cards without individual detail links.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="opp-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($oppCards) }} {{ count($oppCards) === 1 ? 'Card' : 'Cards' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addOpportunityCard('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Opportunity Card</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Section Top Action Button Configuration (Optional) -->
                                    <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-bold text-[#1C1B1A] uppercase tracking-wider">Section Top-Right Action Button (Optional)</span>
                                            <span class="text-[10px] text-[#8C877F]">Leave text empty to hide the header button</span>
                                        </div>
                                        <div class="admin-form-row !mb-0">
                                            <div class="admin-form-col-6">
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Header Button Text</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][buttonText]"
                                                    value="{{ $content['buttonText'] ?? '' }}"
                                                    placeholder="Optional (leave empty for none)"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                            <div class="admin-form-col-6">
                                                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Header Button URL / Target</label>
                                                <input
                                                    type="text"
                                                    name="blocks[{{ $block->id }}][buttonUrl]"
                                                    value="{{ $content['buttonUrl'] ?? '' }}"
                                                    placeholder="e.g. /opportunities"
                                                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dynamic Opportunity Cards List -->
                                    <div id="opp-cards-list-{{ $block->id }}" class="space-y-6">
                                        @forelse($oppCards as $oIdx => $cItem)
                                            @php
                                                $cTitle = $cItem['title'] ?? $cItem['label'] ?? '';
                                                $cSubtitle = $cItem['subtitle'] ?? $cItem['developer'] ?? 'By Emaar';
                                                $cBadge = $cItem['badge'] ?? $cItem['category'] ?? 'FAMILY LIVING';
                                                $cScore = $cItem['score'] ?? '90';
                                                $cText = $cItem['description'] ?? $cItem['value'] ?? $cItem['text'] ?? '';
                                                $cImage = $cItem['image'] ?? (['/the vally.png', '/grndpolo.png', '/dubaihill.png'][$oIdx] ?? '/the vally.png');
                                                $previewId = 'preview-opp-' . $block->id . '-' . $oIdx;
                                            @endphp
                                            <div class="opp-card-item w-full bg-white border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 shadow-xs hover:border-[#BFA16A] transition" data-index="{{ $oIdx }}">
                                                <!-- Row Header -->
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3 mb-4">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="opp-card-number w-7 h-7 rounded-full bg-[#FAF5EC] text-[#9E7B3B] text-xs font-bold flex items-center justify-center border border-[#EADBCA]">
                                                            #{{ $oIdx + 1 }}
                                                        </span>
                                                        <div>
                                                            <h5 class="opp-card-heading text-sm font-bold text-[#1C1B1A]">Opportunity Card #{{ $oIdx + 1 }}</h5>
                                                            <span class="opp-card-title-preview text-[11px] text-[#8C877F]">{{ $cTitle ?: ('Card ' . ($oIdx + 1)) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="opp-card-score-preview text-xs uppercase font-semibold px-2.5 py-1 rounded bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA]">
                                                            FS SCORE: {{ $cScore }}
                                                        </span>
                                                        <button
                                                            type="button"
                                                            onclick="removeOpportunityCard(this, '{{ $block->id }}')"
                                                            class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                            title="Delete this opportunity card"
                                                        >
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            <span>Delete</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Image Preview & File Upload Box -->
                                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 mb-4">
                                                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-2">
                                                        Card Image &amp; Media Upload
                                                    </label>
                                                    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                                                        <!-- Thumbnail Preview -->
                                                        <div class="w-36 h-24 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-gray-100 shrink-0 relative shadow-xs">
                                                            <img
                                                                id="{{ $previewId }}"
                                                                src="{{ asset(ltrim($cImage, '/')) }}"
                                                                alt="{{ $cTitle }}"
                                                                class="opp-card-preview-img w-full h-full object-cover object-center"
                                                                onerror="this.src='{{ asset('the vally.png') }}'"
                                                            >
                                                            <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[9px] px-1.5 py-0.5 rounded">Preview</span>
                                                        </div>

                                                        <!-- Upload Controls -->
                                                        <div class="flex-1 w-full space-y-2">
                                                            <div>
                                                                <label class="block text-[11px] font-medium text-[#6F6B64] mb-1">
                                                                    Choose Image From Computer:
                                                                </label>
                                                                <input
                                                                    type="file"
                                                                    name="blocks[{{ $block->id }}][items][{{ $oIdx }}][image_file]"
                                                                    accept="image/*"
                                                                    class="opp-card-file-input w-full text-xs text-[#4B4845] file:mr-3 file:py-1.5 file:px-3 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                                                    onchange="updateOppImagePreview(this, '{{ $previewId }}')"
                                                                >
                                                                <p class="text-[10px] text-[#8C877F] mt-0.5">Supports JPG, PNG, WEBP (Max 10MB). Image updates immediately upon saving.</p>
                                                            </div>

                                                            <div>
                                                                <label class="block text-[10px] uppercase font-semibold text-[#8C877F] mb-1">
                                                                    Current File Path (or enter manual URL):
                                                                </label>
                                                                <input
                                                                    type="text"
                                                                    name="blocks[{{ $block->id }}][items][{{ $oIdx }}][image]"
                                                                    value="{{ $cImage }}"
                                                                    placeholder="/the vally.png"
                                                                    class="opp-card-image-input w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Row 1: Property Title & Developer -->
                                                <div class="admin-form-row">
                                                    <div class="admin-form-col-6">
                                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Property Title *</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $oIdx }}][title]"
                                                            value="{{ $cTitle }}"
                                                            placeholder="e.g. The Valley"
                                                            required
                                                            oninput="const p = this.closest('.opp-card-item').querySelector('.opp-card-title-preview'); if(p) p.textContent = this.value || 'Card'"
                                                            class="opp-card-title-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>

                                                    <div class="admin-form-col-6">
                                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Developer / Subtitle</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $oIdx }}][subtitle]"
                                                            value="{{ $cSubtitle }}"
                                                            placeholder="e.g. By Emaar"
                                                            class="opp-card-subtitle-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>

                                                <!-- Row 2: Category Badge & FS Score -->
                                                <div class="admin-form-row">
                                                    <div class="admin-form-col-6">
                                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Badge / Category Tag</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $oIdx }}][badge]"
                                                            value="{{ $cBadge }}"
                                                            placeholder="e.g. FAMILY LIVING or LIFESTYLE"
                                                            class="opp-card-badge-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>

                                                    <div class="admin-form-col-6">
                                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">FS Score (Badge Value)</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $oIdx }}][score]"
                                                            value="{{ $cScore }}"
                                                            placeholder="e.g. 92"
                                                            oninput="const s = this.closest('.opp-card-item').querySelector('.opp-card-score-preview'); if(s) s.textContent = 'FS SCORE: ' + (this.value || '0')"
                                                            class="opp-card-score-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-bold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>

                                                <!-- Row 3: Description -->
                                                <div class="admin-form-row !mb-0">
                                                    <div class="admin-form-col-12">
                                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Card Description / Summary *</label>
                                                        <textarea
                                                            name="blocks[{{ $block->id }}][items][{{ $oIdx }}][description]"
                                                            rows="2"
                                                            placeholder="e.g. A master-planned community designed for modern families."
                                                            class="opp-card-desc-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs leading-relaxed text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >{{ $cText }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="opp-empty-state text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                                <p class="text-xs font-medium">No opportunity cards yet. Click "+ Add Opportunity Card" above to add one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if($isDisciplinesBlock)
                                <!-- DEDICATED SERVICES & DISCIPLINES CARDS SETUP -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Service Disciplines Cards (Dynamic CRUD)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Customize, re-order, add, or delete service cards displayed in the disciplines grid on the live page.</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="disciplines-count-{{ $block->id }}" class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                                                {{ count($disciplineCards) }} {{ count($disciplineCards) === 1 ? 'Card' : 'Cards' }}
                                            </span>
                                            <button
                                                type="button"
                                                onclick="addDisciplineCard('{{ $block->id }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-semibold uppercase tracking-wider transition shadow-2xs cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                <span>+ Add Service Card</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div id="disciplines-grid-{{ $block->id }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @forelse($disciplineCards as $dIdx => $dItem)
                                            @php
                                                $dBadge = $dItem['badge'] ?? sprintf('%02d', $dIdx + 1);
                                                $dTitle = $dItem['title'] ?? $dItem['label'] ?? '';
                                                $dText = $dItem['text'] ?? $dItem['value'] ?? $dItem['description'] ?? '';
                                                $dLink = $dItem['link'] ?? '/services';
                                            @endphp
                                            <div class="discipline-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between" data-index="{{ $dIdx }}">
                                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="discipline-badge text-xs font-bold text-[#BFA16A] font-cinzel">Card #{{ $dBadge }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onclick="removeDisciplineCard(this, '{{ $block->id }}')"
                                                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                                                        title="Delete this service card"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        <span>Delete</span>
                                                    </button>
                                                </div>

                                                <div class="space-y-3 flex-1">
                                                    <div class="grid grid-cols-3 gap-2">
                                                        <div class="col-span-1">
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Number / Badge</label>
                                                            <input
                                                                type="text"
                                                                name="blocks[{{ $block->id }}][items][{{ $dIdx }}][badge]"
                                                                value="{{ $dBadge }}"
                                                                placeholder="01"
                                                                class="discipline-badge-input w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono font-bold text-[#BFA16A] focus:outline-none focus:border-[#BFA16A]"
                                                            >
                                                        </div>
                                                        <div class="col-span-2">
                                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Service Title *</label>
                                                            <input
                                                                type="text"
                                                                name="blocks[{{ $block->id }}][items][{{ $dIdx }}][title]"
                                                                value="{{ $dTitle }}"
                                                                placeholder="e.g. Property Advisory"
                                                                required
                                                                class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                            >
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Service Description *</label>
                                                        <textarea
                                                            name="blocks[{{ $block->id }}][items][{{ $dIdx }}][text]"
                                                            rows="3"
                                                            placeholder="e.g. Independent advisory for buying, investing and building..."
                                                            required
                                                            class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >{{ $dText }}</textarea>
                                                    </div>

                                                    <div>
                                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Target Link URL</label>
                                                        <input
                                                            type="text"
                                                            name="blocks[{{ $block->id }}][items][{{ $dIdx }}][link]"
                                                            value="{{ $dLink }}"
                                                            placeholder="/services or /services/property-advisory"
                                                            class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="disciplines-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                                <p class="text-xs font-medium">No service cards yet. Click "+ Add Service Card" to create one.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Bottom Strategy Consultation Banner -->
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="border-b border-[#EAE6DF] pb-3">
                                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Bottom Callout Banner</h4>
                                        <p class="text-[11px] text-[#8C877F] mt-0.5">Customize the consultation banner displayed below the cards.</p>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Banner Title</label>
                                            <input type="text" name="blocks[{{ $block->id }}][bannerTitle]" value="{{ $content['bannerTitle'] ?? 'Need A Service Tailored To Your Needs?' }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Banner Button Text</label>
                                            <input type="text" name="blocks[{{ $block->id }}][bannerButtonText]" value="{{ $content['bannerButtonText'] ?? 'Book Strategy Session' }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                        <div class="col-span-full">
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Banner Description</label>
                                            <input type="text" name="blocks[{{ $block->id }}][bannerBody]" value="{{ $content['bannerBody'] ?? "Tell us where you're starting from — we'll map the advisory, legal and visa steps that apply to you." }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($isAdvProcessBlock)
                                @php
                                    $advProcItems = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
                                        ['badge' => '01', 'title' => 'Consultation', 'description' => 'We understand your budget, purpose and preferred locations.'],
                                        ['badge' => '02', 'title' => 'Property Search', 'description' => 'We shortlist verified properties that match your criteria.'],
                                        ['badge' => '03', 'title' => 'Due Diligence', 'description' => 'We check title, developer track record and true market value.'],
                                        ['badge' => '04', 'title' => 'Closing & Handover', 'description' => 'We coordinate DLD transfers, contracts and ongoing support.'],
                                    ];
                                @endphp
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Process Step Cards (4 Numbered Cards)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Edit the numbered steps shown on the Advisory page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">{{ count($advProcItems) }} Steps</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($advProcItems as $apIdx => $apItem)
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs">
                                                <div class="flex items-center gap-3 border-b border-[#EAE6DF] pb-2">
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $apIdx }}][badge]" value="{{ $apItem['badge'] ?? $apItem['step'] ?? sprintf('%02d', $apIdx + 1) }}" class="w-16 px-2.5 py-1 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-bold text-[#9E7B3B] text-center">
                                                    <span class="text-xs font-semibold text-[#1C1B1A]">Step #{{ $apIdx + 1 }}</span>
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Title *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $apIdx }}][title]" value="{{ $apItem['title'] ?? '' }}" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description *</label>
                                                    <textarea name="blocks[{{ $block->id }}][items][{{ $apIdx }}][description]" rows="2" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">{{ $apItem['description'] ?? $apItem['text'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isAdvCoverageBlock)
                                @php
                                    $advCovItems = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
                                        ['title' => 'Buying Advisory', 'description' => 'Finding and securing the right property at the right price.'],
                                        ['title' => 'Selling Advisory', 'description' => 'Positioning and pricing your property for the best outcome.'],
                                        ['title' => 'Leasing Advisory', 'description' => 'Sourcing tenants or rental homes on fair, secure terms.'],
                                        ['title' => 'Due Diligence', 'description' => 'Verifying title, ownership and documentation before you commit.'],
                                    ];
                                @endphp
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">What We Cover (4 Scope Cards)</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Edit the 4 advisory service scope cards displayed on the Advisory page.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">{{ count($advCovItems) }} Cards</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($advCovItems as $acIdx => $acItem)
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs">
                                                <div class="border-b border-[#EAE6DF] pb-2">
                                                    <span class="text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Scope Card #{{ $acIdx + 1 }}</span>
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Title *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $acIdx }}][title]" value="{{ $acItem['title'] ?? '' }}" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description *</label>
                                                    <textarea name="blocks[{{ $block->id }}][items][{{ $acIdx }}][description]" rows="2" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">{{ $acItem['description'] ?? $acItem['text'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isAdvTrustBlock)
                                @php
                                    $advTrustImg = trim((string) ($content['image'] ?? ($content['images'][0]['url'] ?? '')));
                                    $advTrustPreviewId = 'preview-adv-trust-' . $block->id;
                                    $advTrustStats = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
                                        ['title' => '250+', 'description' => 'Properties Advised'],
                                        ['title' => '98%', 'description' => 'Client Satisfaction'],
                                        ['title' => '12+', 'description' => 'Combined Experience'],
                                    ];
                                @endphp
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-5 mb-5">
                                    <div class="border-b border-[#EAE6DF] pb-3">
                                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Trust Section Image &amp; 3 Key Statistics</h4>
                                        <p class="text-[11px] text-[#8C877F] mt-0.5">Upload the right-side showcase image and customize the 3 trust metrics.</p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center bg-white p-4 rounded-[8px] border border-[#E8E4DC]">
                                        <div class="md:col-span-4 h-32 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#FAF8F5] flex items-center justify-center">
                                            @if($advTrustImg !== '')
                                                <img id="{{ $advTrustPreviewId }}" src="{{ str_starts_with($advTrustImg, 'http') ? $advTrustImg : asset(ltrim($advTrustImg, '/')) }}" alt="Trust Image" class="w-full h-full object-cover">
                                            @else
                                                <img id="{{ $advTrustPreviewId }}" src="" alt="Preview" class="w-full h-full object-cover hidden">
                                                <span class="text-[10px] text-[#8C877F]">No Image</span>
                                            @endif
                                        </div>
                                        <div class="md:col-span-8 space-y-2">
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider">Upload Right-Side Image</label>
                                            <input type="file" name="blocks[{{ $block->id }}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded-[6px] bg-white p-1.5" onchange="updateOppImagePreview(this, '{{ $advTrustPreviewId }}')">
                                            <input type="text" name="blocks[{{ $block->id }}][hero_image]" value="{{ $advTrustImg }}" placeholder="/uploads/..." class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @foreach($advTrustStats as $atIdx => $atItem)
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-2.5 shadow-xs">
                                                <span class="text-[10px] font-bold text-[#9E7B3B] uppercase tracking-wider block">Stat #{{ $atIdx + 1 }}</span>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Figure *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $atIdx }}][title]" value="{{ $atItem['title'] ?? $atItem['figure'] ?? '' }}" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Label *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $atIdx }}][description]" value="{{ $atItem['description'] ?? $atItem['label'] ?? '' }}" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isAdvPillarsBlock)
                                @php
                                    $advPillarItems = !empty($content['items']) && is_array($content['items']) ? $content['items'] : [
                                        ['title' => 'No Sales Pressure', 'description' => 'We advise, we don’t push'],
                                        ['title' => 'Verified Listings Only', 'description' => 'Every property is checked'],
                                        ['title' => 'Ongoing Support', 'description' => 'We stay with you post-purchase'],
                                    ];
                                @endphp
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                                        <div>
                                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Three Trust Pillars Strip</h4>
                                            <p class="text-[11px] text-[#8C877F] mt-0.5">Edit the 3 centered trust pillars displayed above the Gold Consultation Banner.</p>
                                        </div>
                                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">3 Pillars</span>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        @foreach($advPillarItems as $plIdx => $plItem)
                                            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-2.5 shadow-xs">
                                                <span class="text-[10px] font-bold text-[#9E7B3B] uppercase tracking-wider block">Pillar #{{ $plIdx + 1 }}</span>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Heading *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $plIdx }}][title]" value="{{ $plItem['title'] ?? '' }}" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Subtitle *</label>
                                                    <input type="text" name="blocks[{{ $block->id }}][items][{{ $plIdx }}][description]" value="{{ $plItem['description'] ?? $plItem['text'] ?? '' }}" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isAdvBannerBlock)
                                @php
                                    $advBannerImg = trim((string) ($content['image'] ?? ($content['images'][0]['url'] ?? '')));
                                    $advBannerPreviewId = 'preview-adv-banner-' . $block->id;
                                @endphp
                                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4 mb-5">
                                    <div class="border-b border-[#EAE6DF] pb-3">
                                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Gold Consultation Banner Background Image</h4>
                                        <p class="text-[11px] text-[#8C877F] mt-0.5">Optional background image shown with the gold tint behind the banner text.</p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center bg-white p-4 rounded-[8px] border border-[#E8E4DC]">
                                        <div class="md:col-span-4 h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#9E8250]/20 flex items-center justify-center">
                                            @if($advBannerImg !== '')
                                                <img id="{{ $advBannerPreviewId }}" src="{{ str_starts_with($advBannerImg, 'http') ? $advBannerImg : asset(ltrim($advBannerImg, '/')) }}" alt="Banner Image" class="w-full h-full object-cover">
                                            @else
                                                <img id="{{ $advBannerPreviewId }}" src="" alt="Preview" class="w-full h-full object-cover hidden">
                                                <span class="text-[10px] text-[#8C877F]">No Image (Solid Gold)</span>
                                            @endif
                                        </div>
                                        <div class="md:col-span-8 space-y-2">
                                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider">Upload Banner Background Image</label>
                                            <input type="file" name="blocks[{{ $block->id }}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded-[6px] bg-white p-1.5" onchange="updateOppImagePreview(this, '{{ $advBannerPreviewId }}')">
                                            <input type="text" name="blocks[{{ $block->id }}][hero_image]" value="{{ $advBannerImg }}" placeholder="/uploads/..." class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!$isFaqBlock && !$isHeroBlock && !$isOpportunitiesBlock && !$isAdvisoryFrameworkBlock && !$isWhoWeWorkWithBlock && !$isOpportunitiesPillarsBlock && !$isContactInfoBlock && !$isContactFormBlock && !$isOppCategoriesBlock && !$isAdvProcessBlock && !$isAdvCoverageBlock && !$isAdvPillarsBlock)
                                <!-- Button Text & Button URL -->
                                <div class="admin-form-row">
                                    <div class="admin-form-col-6">
                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">{{ $isDisciplinesBlock ? 'Inline Header Link Text' : 'Button Text (CTA)' }}</label>
                                        <input
                                            type="text"
                                            name="blocks[{{ $block->id }}][buttonText]"
                                            value="{{ $content['buttonText'] ?? ($isDisciplinesBlock ? 'View All Services' : '') }}"
                                            placeholder="{{ $isDisciplinesBlock ? 'View All Services' : 'e.g. LEARN MORE ABOUT US' }}"
                                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                        >
                                    </div>

                                    <div class="admin-form-col-6">
                                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Button Link URL / Anchor</label>
                                        <input
                                            type="text"
                                            name="blocks[{{ $block->id }}][buttonUrl]"
                                            value="{{ $content['buttonUrl'] ?? ($isDisciplinesBlock ? '#booking-modal' : '') }}"
                                            placeholder="{{ $isDisciplinesBlock ? '#booking-modal or /services' : 'e.g. /about or #services-list' }}"
                                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                        >
                                    </div>
                                </div>

                                @if(!$isContactInfoBlock && !$isContactFormBlock && !$isOppCategoriesBlock && !$isOppPlatformBlock && isset($content['secondaryButtonText']) && !empty($content['secondaryButtonText']))
                                    <div class="admin-form-row">
                                        <div class="admin-form-col-6">
                                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Secondary Button Text</label>
                                            <input
                                                type="text"
                                                name="blocks[{{ $block->id }}][secondaryButtonText]"
                                                value="{{ $content['secondaryButtonText'] ?? '' }}"
                                                placeholder="e.g. EXPLORE OPPORTUNITIES"
                                                class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                            >
                                        </div>

                                        <div class="admin-form-col-6">
                                            <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Secondary Button URL</label>
                                            <input
                                                type="text"
                                                name="blocks[{{ $block->id }}][secondaryButtonUrl]"
                                                value="{{ $content['secondaryButtonUrl'] ?? '' }}"
                                                placeholder="e.g. /opportunities"
                                                class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                            >
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endif
                    </div>

                </div>
            @endforeach

        </div>

    </div>

    <!-- Bottom Spacer -->
    <div class="pb-12"></div>

</form>

<script>
    function switchSectionTab(tabId) {
        const activeTabInput = document.getElementById('active_tab_input');
        if (activeTabInput) activeTabInput.value = tabId;

        // Hide all tab panels
        document.querySelectorAll('.section-tab-panel').forEach(function(panel) {
            panel.classList.add('hidden');
        });

        // Show active panel
        const activePanel = document.getElementById(tabId);
        if (activePanel) {
            activePanel.classList.remove('hidden');

            // Initialize or refresh summernote editor in active tab
            $(activePanel).find('.summernote-editor').each(function() {
                initSingleSummernote($(this));
            });
        }

        // Reset all tab buttons
        document.querySelectorAll('.section-tab-btn').forEach(function(btn) {
            btn.classList.remove('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'font-semibold', 'border-l-4', 'border-[#BFA16A]', 'shadow-xs');
            btn.classList.add('text-[#4B4845]', 'border-l-4', 'border-transparent');
        });

        // Highlight active tab button
        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-[#4B4845]', 'border-transparent');
            activeBtn.classList.add('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'font-semibold', 'border-l-4', 'border-[#BFA16A]', 'shadow-xs');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const savedTab = new URLSearchParams(window.location.search).get('tab');
        if (savedTab && document.getElementById(savedTab)) {
            switchSectionTab(savedTab);
        }
    });

    function addWatchStoryItem(blockId) {
        const list = document.getElementById('watch-stories-list-' + blockId);
        if (!list) return;
        const count = list.querySelectorAll('.watch-story-row').length + 1;
        const idx = (count - 1) + '_' + Date.now();
        const card = document.createElement('div');
        card.className = 'watch-story-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3';
        card.innerHTML = `
            <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#F2EFE9]">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[#BFA16A] text-white text-[11px] font-mono font-bold">#${count}</span>
                    <span class="text-xs font-semibold text-[#1C1B1A]">New Story / Reel</span>
                </div>
                <button type="button" onclick="this.closest('.watch-story-row').remove()" class="text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded cursor-pointer">Delete</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Title / Short Para</label>
                    <input type="text" name="blocks[${blockId}][items][${idx}][title]" value="" placeholder="e.g. Buying property in Dubai..." class="w-full px-3.5 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Instagram / Video Link</label>
                    <input type="text" name="blocks[${blockId}][items][${idx}][instagram_url]" value="" placeholder="https://www.instagram.com/reel/..." class="w-full px-3.5 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Upload Video (.mp4 / .webm &mdash; Auto-plays in popup)</label>
                    <input type="file" accept="video/mp4,video/webm,video/quicktime" name="blocks[${blockId}][items][${idx}][video_file]" class="w-full px-3 py-2 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Or Video URL (.mp4 / YouTube Shorts)</label>
                    <input type="text" name="blocks[${blockId}][items][${idx}][video_url]" value="" placeholder="/uploads/pages/video.mp4 or https://youtube.com/shorts/..." class="w-full px-3.5 py-2.5 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#4B4845] mb-1.5">Thumbnail Image</label>
                    <div class="flex items-center gap-3">
                        <img id="watch-thumb-preview-${blockId}-${idx}" src="" alt="Thumbnail preview" class="w-12 h-12 rounded-full object-cover border border-[#BFA16A] shrink-0 hidden">
                        <input type="file" accept="image/*" name="blocks[${blockId}][items][${idx}][image_file]"
                            onchange="previewWatchThumb(this, 'watch-thumb-preview-${blockId}-${idx}')"
                            class="w-full px-3 py-2 rounded-[8px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                    </div>
                    <input type="hidden" name="blocks[${blockId}][items][${idx}][image]" value="">
                </div>
            </div>
        `;
        list.appendChild(card);
    }

    function previewWatchThumb(input, previewId) {
        const img = document.getElementById(previewId);
        if (!img || !input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }

    function initSingleSummernote($el) {
        if ($el.data('summernote-ready')) {
            return;
        }

        $el.summernote({
            placeholder: 'Write formatted paragraphs, headings, or upload images directly...',
            tabsize: 2,
            height: 340,
            minHeight: 220,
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
            popover: {
                image: [
                    ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                    ['float', ['floatLeft', 'floatRight', 'floatNone']],
                    ['remove', ['removeMedia']]
                ],
                link: [
                    ['link', ['linkDialogShow', 'unlink']]
                ],
                table: [
                    ['add', ['addRowDown', 'addRowUp', 'addColLeft', 'addColRight']],
                    ['delete', ['deleteRow', 'deleteCol', 'deleteTable']],
                ]
            },
            callbacks: {
                onChange: function(contents) {
                    var temp = document.createElement('div');
                    temp.innerHTML = contents;
                    var text = (temp.textContent || temp.innerText || '').trim();
                    var hasMedia = /<(img|iframe|video|audio|svg)/i.test(contents);
                    if ($el.summernote('isEmpty') || (!hasMedia && text === '')) {
                        $el.val('');
                    } else {
                        $el.val(contents);
                    }
                },
                onImageUpload: function(files) {
                    for (let i = 0; i < files.length; i++) {
                        uploadSummernoteImage(files[i], $el);
                    }
                }
            }
        });

        $el.data('summernote-ready', true);
    }

    function uploadSummernoteImage(file, $editor) {
        const data = new FormData();
        data.append('image', file);
        data.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '{{ route('admin.media.upload') }}',
            method: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res && res.url) {
                    $editor.summernote('insertImage', res.url, function($image) {
                        $image.css('max-width', '100%');
                        $image.attr('alt', file.name || 'Content Image');
                    });
                }
            },
            error: function(err) {
                console.warn('Image server upload error, using local fallback', err);
                const reader = new FileReader();
                reader.onload = function(e) {
                    $editor.summernote('insertImage', e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function addFaqItem(blockId) {
        const container = document.getElementById('faq-items-list-' + blockId);
        if (!container) return;
        const emptyState = container.querySelector('.faq-empty-state');
        if (emptyState) emptyState.remove();

        const existingRows = container.querySelectorAll('.faq-item-row');
        const newIndex = existingRows.length;
        const itemNumber = newIndex + 1;

        const row = document.createElement('div');
        row.className = 'faq-item-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative';
        row.setAttribute('data-index', newIndex);
        row.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="faq-item-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Question #${itemNumber}</span>
                </div>
                <button
                    type="button"
                    onclick="removeFaqItem(this)"
                    class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Question *</label>
                <input
                    type="text"
                    name="blocks[${blockId}][items][${newIndex}][question]"
                    value=""
                    placeholder="Enter frequently asked question..."
                    required
                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Answer *</label>
                <textarea
                    name="blocks[${blockId}][items][${newIndex}][answer]"
                    rows="3"
                    placeholder="Detailed, informative answer..."
                    required
                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                ></textarea>
            </div>
        `;
        container.appendChild(row);
    }

    function removeFaqItem(btn) {
        const row = btn.closest('.faq-item-row');
        const container = row.parentElement;
        row.remove();

        const rows = container.querySelectorAll('.faq-item-row');
        rows.forEach((r, idx) => {
            r.setAttribute('data-index', idx);
            const badge = r.querySelector('.faq-item-badge');
            if (badge) badge.textContent = 'Question #' + (idx + 1);
            r.querySelectorAll('input, textarea').forEach(input => {
                input.name = input.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
            });
        });

        if (rows.length === 0) {
            container.innerHTML = `
                <div class="faq-empty-state text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                    <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs font-medium">No FAQ items yet. Click "Add FAQ Item" above to create one.</p>
                </div>
            `;
        }
    }

    // Who We Are Dynamic Feature Pillars CRUD
    function addWhoPillar(blockId) {
        const grid = document.getElementById('who-pillars-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.who-pillars-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.who-pillar-card');
        const newIndex = existingCards.length;
        const itemNumber = newIndex + 1;
        const fallbackIcons = ['g.png', 'mar.png', 'ind.png'];
        const icon = fallbackIcons[newIndex % fallbackIcons.length];

        const card = document.createElement('div');
        card.className = 'who-pillar-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <img src="/${icon}" alt="Pillar Icon" class="w-4 h-4 object-contain">
                    <span class="who-pillar-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Pillar #${itemNumber}</span>
                </div>
                <button
                    type="button"
                    onclick="removeWhoPillar(this, '${blockId}')"
                    class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                    title="Delete this pillar"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>

            <input type="hidden" name="blocks[${blockId}][items][${newIndex}][icon]" value="${icon}">

            <div class="space-y-3 flex-1">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Pillar Title *</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][title]"
                        value=""
                        placeholder="e.g. Tailored Strategy"
                        required
                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Pillar Text / Description *</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][text]"
                        value=""
                        placeholder="e.g. Solutions crafted around your family vision"
                        required
                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateWhoPillarsCount(blockId);
    }

    function removeWhoPillar(btn, blockId) {
        const card = btn.closest('.who-pillar-card');
        if (!card) return;
        const grid = card.parentElement;
        card.remove();

        const cards = grid.querySelectorAll('.who-pillar-card');
        cards.forEach((c, idx) => {
            c.setAttribute('data-index', idx);
            const badge = c.querySelector('.who-pillar-badge');
            if (badge) badge.textContent = 'Pillar #' + (idx + 1);
            c.querySelectorAll('input').forEach(input => {
                input.name = input.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
            });
        });

        if (cards.length === 0) {
            grid.innerHTML = `
                <div class="who-pillars-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                    <p class="text-xs font-medium">No feature pillars yet. Click "+ Add Pillar" to create one.</p>
                </div>
            `;
        }
        updateWhoPillarsCount(blockId);
    }

    function updateWhoPillarsCount(blockId) {
        const grid = document.getElementById('who-pillars-grid-' + blockId);
        const badge = document.getElementById('who-pillars-count-' + blockId);
        if (!grid || !badge) return;
        const count = grid.querySelectorAll('.who-pillar-card').length;
        badge.textContent = count + (count === 1 ? ' Pillar' : ' Pillars');
    }

    // Services Difference Section CRUD
    function addSvcDiffItem(blockId) {
        const grid = document.getElementById('svc-diff-grid-' + blockId);
        if (!grid) return;
        const empty = grid.querySelector('.svc-diff-empty');
        if (empty) empty.remove();
        const idx = grid.querySelectorAll('.svc-diff-card').length;
        const num = String(idx + 1).padStart(2, '0');
        const card = document.createElement('div');
        card.className = 'svc-diff-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs';
        card.setAttribute('data-index', idx);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <span class="svc-diff-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">${num}</span>
                <button type="button" onclick="removeSvcDiffItem(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition cursor-pointer">Delete</button>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Heading *</label>
                <input type="text" name="blocks[${blockId}][items][${idx}][title]" value="" placeholder="e.g. No Sales Pressure" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Content *</label>
                <textarea name="blocks[${blockId}][items][${idx}][description]" rows="3" required class="w-full px-3 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]"></textarea>
            </div>
        `;
        grid.appendChild(card);
        updateSvcDiffCount(blockId);
    }

    function removeSvcDiffItem(btn, blockId) {
        const card = btn.closest('.svc-diff-card');
        if (card) card.remove();
        const grid = document.getElementById('svc-diff-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.svc-diff-card');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="svc-diff-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No items yet. Click "+ Add Item" to create one.</p></div>`;
        } else {
            cards.forEach((c, i) => {
                c.setAttribute('data-index', i);
                const badge = c.querySelector('.svc-diff-badge');
                if (badge) badge.textContent = String(i + 1).padStart(2, '0');
                c.querySelectorAll('input, textarea').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${i}]`);
                });
            });
        }
        updateSvcDiffCount(blockId);
    }

    function updateSvcDiffCount(blockId) {
        const grid = document.getElementById('svc-diff-grid-' + blockId);
        const countEl = document.getElementById('svc-diff-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.svc-diff-card').length;
        countEl.textContent = count + (count === 1 ? ' Item' : ' Items');
    }

    // Visit Our Office Gallery CRUD
    function addVisitOfficeImage(blockId) {
        const grid = document.getElementById('visit-office-grid-' + blockId);
        if (!grid) return;
        const empty = grid.querySelector('.visit-office-empty');
        if (empty) empty.remove();
        const idx = grid.querySelectorAll('.visit-office-card').length;
        const previewId = 'preview-visit-office-' + blockId + '-' + idx + '-' + Date.now();
        const card = document.createElement('div');
        card.className = 'visit-office-card bg-white border border-[#E8E4DC] rounded-[8px] p-3.5 space-y-2.5 shadow-xs';
        card.setAttribute('data-index', idx);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <span class="visit-office-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Image #${idx + 1}</span>
                <button type="button" onclick="removeVisitOfficeImage(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition cursor-pointer">Delete</button>
            </div>
            <div class="w-full h-32 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#FAF8F5] flex items-center justify-center">
                <img id="${previewId}" src="" alt="Preview" class="w-full h-full object-cover hidden">
                <span class="text-[10px] text-[#8C877F]">No Image</span>
            </div>
            <input type="hidden" name="blocks[${blockId}][items][${idx}][image]" value="">
            <input type="file" name="blocks[${blockId}][items][${idx}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '${previewId}')">
        `;
        grid.appendChild(card);
        updateVisitOfficeCount(blockId);
    }

    function removeVisitOfficeImage(btn, blockId) {
        const card = btn.closest('.visit-office-card');
        if (card) card.remove();
        const grid = document.getElementById('visit-office-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.visit-office-card');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="visit-office-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No office images yet. Click "+ Add Image" to upload.</p></div>`;
        } else {
            cards.forEach((c, i) => {
                c.setAttribute('data-index', i);
                const badge = c.querySelector('.visit-office-badge');
                if (badge) badge.textContent = 'Image #' + (i + 1);
                c.querySelectorAll('input').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${i}]`);
                });
            });
        }
        updateVisitOfficeCount(blockId);
    }

    function updateVisitOfficeCount(blockId) {
        const grid = document.getElementById('visit-office-grid-' + blockId);
        const countEl = document.getElementById('visit-office-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.visit-office-card').length;
        countEl.textContent = count + (count === 1 ? ' Image' : ' Images');
    }

    // Luxury Properties Filter Tabs & Property Cards CRUD
    function addLuxFilter(blockId) {
        const list = document.getElementById('lux-filters-list-' + blockId);
        if (!list) return;
        const chip = document.createElement('div');
        chip.className = 'lux-filter-chip flex items-center gap-1.5 bg-white border border-[#DCD6CC] rounded-[6px] px-2.5 py-1.5 shadow-2xs';
        chip.innerHTML = `
            <input type="text" name="blocks[${blockId}][filters][]" value="" oninput="syncLuxFilterDropdowns('${blockId}')" placeholder="New Filter" class="lux-filter-input text-xs font-medium text-[#1C1B1A] w-28 focus:outline-none">
            <button type="button" onclick="removeLuxFilter(this, '${blockId}')" class="text-rose-500 hover:text-rose-700 text-xs font-bold px-1 cursor-pointer" title="Delete filter">&times;</button>
        `;
        list.appendChild(chip);
        chip.querySelector('input').focus();
    }

    function removeLuxFilter(btn, blockId) {
        const chip = btn.closest('.lux-filter-chip');
        if (chip) chip.remove();
        syncLuxFilterDropdowns(blockId);
    }

    function syncLuxFilterDropdowns(blockId) {
        const list = document.getElementById('lux-filters-list-' + blockId);
        const grid = document.getElementById('lux-cards-grid-' + blockId);
        if (!list || !grid) return;
        const filters = Array.from(list.querySelectorAll('.lux-filter-input')).map(i => i.value.trim()).filter(Boolean);
        grid.querySelectorAll('.lux-card-filter-select').forEach(sel => {
            const current = sel.value;
            sel.innerHTML = '';
            filters.forEach(f => {
                const opt = document.createElement('option');
                opt.value = f;
                opt.textContent = f;
                if (f.toLowerCase() === current.toLowerCase()) opt.selected = true;
                sel.appendChild(opt);
            });
        });
    }

    function addLuxPropertyCard(blockId) {
        const grid = document.getElementById('lux-cards-grid-' + blockId);
        const list = document.getElementById('lux-filters-list-' + blockId);
        if (!grid) return;
        const empty = grid.querySelector('.lux-cards-empty');
        if (empty) empty.remove();

        const idx = grid.querySelectorAll('.lux-card-item').length;
        const fallbackImgs = ['/the vally.png', '/grndpolo.png', '/dubaihill.png'];
        const img = fallbackImgs[idx % fallbackImgs.length];
        const previewId = 'preview-lux-card-' + blockId + '-' + idx;
        const filters = list ? Array.from(list.querySelectorAll('.lux-filter-input')).map(i => i.value.trim()).filter(Boolean) : ['Apartments'];
        const optsHtml = (filters.length ? filters : ['Apartments']).map(f => `<option value="${f}">${f}</option>`).join('');

        const card = document.createElement('div');
        card.className = 'lux-card-item bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', idx);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <span class="lux-card-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Property #${idx + 1}</span>
                <button type="button" onclick="removeLuxPropertyCard(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition cursor-pointer">Delete</button>
            </div>
            <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                    <img id="${previewId}" src="${img}" alt="Property" class="w-full h-full object-cover object-center">
                </div>
                <div>
                    <input type="hidden" name="blocks[${blockId}][items][${idx}][image]" value="${img}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Property Image</label>
                    <input type="file" name="blocks[${blockId}][items][${idx}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white bg-white p-1 rounded-[6px] border border-[#DCD6CC]" onchange="updateOppImagePreview(this, '${previewId}')">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Property Title *</label><input type="text" name="blocks[${blockId}][items][${idx}][title]" value="" placeholder="e.g. Artesia D" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]"></div>
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Location *</label><input type="text" name="blocks[${blockId}][items][${idx}][location]" value="" placeholder="e.g. Business Bay" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]"></div>
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Filter Tab *</label><select name="blocks[${blockId}][items][${idx}][badge]" class="lux-card-filter-select w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]">${optsHtml}</select></div>
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Type Label</label><input type="text" name="blocks[${blockId}][items][${idx}][subtitle]" value="Apartment" class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]"></div>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Beds</label><input type="text" name="blocks[${blockId}][items][${idx}][beds]" value="2" class="w-full px-2 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]"></div>
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Baths</label><input type="text" name="blocks[${blockId}][items][${idx}][baths]" value="2" class="w-full px-2 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]"></div>
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Area</label><input type="text" name="blocks[${blockId}][items][${idx}][area]" value="1200 sq.ft" class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A]"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Price *</label><input type="text" name="blocks[${blockId}][items][${idx}][price]" value="AED 1,500,000" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A]"></div>
                <div><label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Redirect Link URL *</label><input type="text" name="blocks[${blockId}][items][${idx}][link]" value="/opportunities" required class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A]"></div>
            </div>
        `;
        grid.appendChild(card);
        updateLuxCardCount(blockId);
    }

    function removeLuxPropertyCard(btn, blockId) {
        const card = btn.closest('.lux-card-item');
        if (card) card.remove();
        const grid = document.getElementById('lux-cards-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.lux-card-item');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="lux-cards-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No property cards yet. Click "+ Add Property" to create one.</p></div>`;
        } else {
            cards.forEach((c, i) => {
                c.setAttribute('data-index', i);
                const badge = c.querySelector('.lux-card-badge');
                if (badge) badge.textContent = 'Property #' + (i + 1);
                c.querySelectorAll('input, select').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${i}]`);
                });
            });
        }
        updateLuxCardCount(blockId);
    }

    function updateLuxCardCount(blockId) {
        const grid = document.getElementById('lux-cards-grid-' + blockId);
        const countEl = document.getElementById('lux-cards-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.lux-card-item').length;
        countEl.textContent = count + (count === 1 ? ' Card' : ' Cards');
    }

    // Home Page Blog Cards CRUD
    function addHomeBlogCard(blockId) {
        const grid = document.getElementById('home-blog-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.home-blog-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.home-blog-card');
        const newIndex = existingCards.length;
        const itemNumber = newIndex + 1;
        const fallbackImgs = ['/the vally.png', '/grndpolo.png', '/dubaihill.png'];
        const img = fallbackImgs[newIndex % fallbackImgs.length];
        const previewId = 'preview-home-blog-img-' + blockId + '-' + newIndex;

        const card = document.createElement('div');
        card.className = 'home-blog-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                    <span class="home-blog-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Card #${itemNumber}</span>
                </div>
                <button type="button" onclick="removeHomeBlogCard(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer" title="Delete this blog card">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>
            <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                    <img id="${previewId}" src="${img}" alt="Blog Card Image" class="w-full h-full object-cover object-center">
                </div>
                <div>
                    <input type="hidden" name="blocks[${blockId}][items][${newIndex}][image]" value="${img}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Image</label>
                    <input type="file" name="blocks[${blockId}][items][${newIndex}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '${previewId}')">
                </div>
            </div>
            <div class="space-y-2.5 flex-1">
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Tagline / Category *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][badge]" value="MARKET INSIGHT" placeholder="e.g. LAUNCHES" required class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Heading *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][title]" value="" placeholder="e.g. START OF SALES: HILLSEDGE" required class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Redirect Link URL *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][link]" value="/insights" placeholder="e.g. /insights/..." required class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateHomeBlogCount(blockId);
    }

    function removeHomeBlogCard(btn, blockId) {
        const card = btn.closest('.home-blog-card');
        if (!card) return;
        card.remove();
        const grid = document.getElementById('home-blog-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.home-blog-card');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="home-blog-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No blog cards yet. Click "+ Add Blog Card" to create one.</p></div>`;
        } else {
            cards.forEach((c, idx) => {
                c.setAttribute('data-index', idx);
                const badge = c.querySelector('.home-blog-badge');
                if (badge) badge.textContent = 'Card #' + (idx + 1);
                c.querySelectorAll('input').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
                });
            });
        }
        updateHomeBlogCount(blockId);
    }

    function updateHomeBlogCount(blockId) {
        const grid = document.getElementById('home-blog-grid-' + blockId);
        const countEl = document.getElementById('home-blog-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.home-blog-card').length;
        countEl.textContent = count + (count === 1 ? ' Card' : ' Cards');
    }

    // Home Page Buy & Rent Interactive Showcase CRUD
    function addBuyRentOption(blockId) {
        const grid = document.getElementById('buy-rent-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.buy-rent-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.buy-rent-card');
        const newIndex = existingCards.length;
        const itemNumber = newIndex + 1;
        const fallbackImgs = ['/the vally.png', '/grndpolo.png', '/dubaihill.png'];
        const img = fallbackImgs[newIndex % fallbackImgs.length];
        const previewId = 'preview-buy-rent-img-' + blockId + '-' + newIndex;

        const card = document.createElement('div');
        card.className = 'buy-rent-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                    <span class="buy-rent-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Option #${itemNumber}</span>
                </div>
                <button type="button" onclick="removeBuyRentOption(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer" title="Delete this option">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>
            <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-full h-32 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                    <img id="${previewId}" src="${img}" alt="Option Image" class="w-full h-full object-cover object-center">
                </div>
                <div>
                    <input type="hidden" name="blocks[${blockId}][items][${newIndex}][image]" value="${img}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Hover Showcase Image</label>
                    <input type="file" name="blocks[${blockId}][items][${newIndex}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '${previewId}')">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Heading / Button Text *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][title]" value="" placeholder="e.g. BUY or RENT" required class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Redirect Link URL *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][link]" value="/opportunities" placeholder="e.g. /opportunities?type=buy" required class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateBuyRentCount(blockId);
    }

    function removeBuyRentOption(btn, blockId) {
        const card = btn.closest('.buy-rent-card');
        if (!card) return;
        card.remove();
        const grid = document.getElementById('buy-rent-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.buy-rent-card');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="buy-rent-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No options yet. Click "+ Add Option" to create BUY / RENT buttons.</p></div>`;
        } else {
            cards.forEach((c, idx) => {
                c.setAttribute('data-index', idx);
                const badge = c.querySelector('.buy-rent-badge');
                if (badge) badge.textContent = 'Option #' + (idx + 1);
                c.querySelectorAll('input').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
                });
            });
        }
        updateBuyRentCount(blockId);
    }

    function updateBuyRentCount(blockId) {
        const grid = document.getElementById('buy-rent-grid-' + blockId);
        const countEl = document.getElementById('buy-rent-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.buy-rent-card').length;
        countEl.textContent = count + (count === 1 ? ' Option' : ' Options');
    }

    // Insights Page Cards Grid CRUD (Section 2)
    function addInsightPageCard(blockId) {
        const grid = document.getElementById('ins-cards-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.ins-cards-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.ins-card-item');
        const newIndex = existingCards.length;
        const itemNumber = newIndex + 1;
        const fallbackImgs = ['/outlook.png', '/invest.png', '/buyer.png', '/spotlight.png'];
        const img = fallbackImgs[newIndex % fallbackImgs.length];
        const imgPreviewId = 'preview-ins-card-img-' + blockId + '-' + newIndex;

        const card = document.createElement('div');
        card.className = 'ins-card-item bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                    <span class="ins-card-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Card #${itemNumber}</span>
                </div>
                <button type="button" onclick="removeInsightPageCard(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer" title="Delete this card">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>
            <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                    <img id="${imgPreviewId}" src="${img}" alt="Card Image" class="w-full h-full object-cover object-center">
                </div>
                <div>
                    <input type="hidden" name="blocks[${blockId}][items][${newIndex}][image]" value="${img}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Image</label>
                    <input type="file" name="blocks[${blockId}][items][${newIndex}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '${imgPreviewId}')">
                </div>
            </div>
            <div class="space-y-2.5 flex-1">
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Category Badge *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][badge]" value="MARKET INSIGHT" placeholder="e.g. MARKET OUTLOOK" required class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Headline Line 1 *</label>
                        <input type="text" name="blocks[${blockId}][items][${newIndex}][line1]" value="" placeholder="e.g. DUBAI REAL ESTATE" required class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Headline Line 2 *</label>
                        <input type="text" name="blocks[${blockId}][items][${newIndex}][line2]" value="" placeholder="e.g. MARKET OUTLOOK 2024" required class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Article Link URL</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][link]" value="/insights" placeholder="/insights/..." class="w-full px-3 py-1.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateInsightPageCardCount(blockId);
    }

    function removeInsightPageCard(btn, blockId) {
        const card = btn.closest('.ins-card-item');
        if (!card) return;
        card.remove();
        const grid = document.getElementById('ins-cards-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.ins-card-item');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="ins-cards-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No insight cards yet. Click "+ Add Card" to create one.</p></div>`;
        } else {
            cards.forEach((c, idx) => {
                c.setAttribute('data-index', idx);
                const badge = c.querySelector('.ins-card-badge');
                if (badge) badge.textContent = 'Card #' + (idx + 1);
                c.querySelectorAll('input').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
                });
            });
        }
        updateInsightPageCardCount(blockId);
    }

    function updateInsightPageCardCount(blockId) {
        const grid = document.getElementById('ins-cards-grid-' + blockId);
        const countEl = document.getElementById('ins-cards-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.ins-card-item').length;
        countEl.textContent = count + (count === 1 ? ' Card' : ' Cards');
    }

    // Opportunities Dynamic Category Cards CRUD (Section 2)
    function addOppCategoryCard(blockId) {
        const grid = document.getElementById('opp-cat-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.opp-cat-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.opp-cat-card');
        const newIndex = existingCards.length;
        const itemNumber = newIndex + 1;
        const fallbackImgs = ['/fam_livin.png', '/investment.png', '/luxury.png'];
        const fallbackIcons = ['/Layer_1.png', '/Layer_1 (1).png', '/Layer_1 (2).png'];
        const img = fallbackImgs[newIndex % fallbackImgs.length];
        const icon = fallbackIcons[newIndex % fallbackIcons.length];
        const imgPreviewId = 'preview-opp-cat-img-' + blockId + '-' + newIndex;
        const iconPreviewId = 'preview-opp-cat-icon-' + blockId + '-' + newIndex;

        const card = document.createElement('div');
        card.className = 'opp-cat-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3.5 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                    <span class="opp-cat-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Card #${itemNumber}</span>
                </div>
                <button type="button" onclick="removeOppCategoryCard(this, '${blockId}')" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer" title="Delete this card">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>
            <div class="space-y-2 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-full h-28 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8]">
                    <img id="${imgPreviewId}" src="${img}" alt="Card Image" class="w-full h-full object-cover object-center">
                </div>
                <div>
                    <input type="hidden" name="blocks[${blockId}][items][${newIndex}][image]" value="${img}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Image</label>
                    <input type="file" name="blocks[${blockId}][items][${newIndex}][image_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '${imgPreviewId}')">
                </div>
            </div>
            <div class="flex items-center gap-3 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-11 h-11 rounded-[6px] bg-white flex items-center justify-center border border-[#DCD6CC] shrink-0 p-2 shadow-2xs">
                    <img id="${iconPreviewId}" src="${icon}" alt="Card Icon" class="w-6 h-6 object-contain">
                </div>
                <div class="flex-1 min-w-0">
                    <input type="hidden" name="blocks[${blockId}][items][${newIndex}][icon]" value="${icon}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Card Icon</label>
                    <input type="file" name="blocks[${blockId}][items][${newIndex}][icon_file]" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1" onchange="updateOppImagePreview(this, '${iconPreviewId}')">
                </div>
            </div>
            <div class="space-y-3 flex-1">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Title *</label>
                    <input type="text" name="blocks[${blockId}][items][${newIndex}][title]" value="" placeholder="e.g. Family Living" required class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description *</label>
                    <textarea name="blocks[${blockId}][items][${newIndex}][description]" rows="2" placeholder="e.g. Communities designed for families and long-term happiness." required class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"></textarea>
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateOppCategoryCount(blockId);
    }

    function removeOppCategoryCard(btn, blockId) {
        const card = btn.closest('.opp-cat-card');
        if (!card) return;
        card.remove();
        const grid = document.getElementById('opp-cat-grid-' + blockId);
        if (!grid) return;
        const cards = grid.querySelectorAll('.opp-cat-card');
        if (cards.length === 0) {
            grid.innerHTML = `<div class="opp-cat-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]"><p class="text-xs font-medium">No category cards yet. Click "+ Add Card" to create one.</p></div>`;
        } else {
            cards.forEach((c, idx) => {
                c.setAttribute('data-index', idx);
                const badge = c.querySelector('.opp-cat-badge');
                if (badge) badge.textContent = 'Card #' + (idx + 1);
                c.querySelectorAll('input, textarea').forEach(el => {
                    if (el.name) el.name = el.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
                });
            });
        }
        updateOppCategoryCount(blockId);
    }

    function updateOppCategoryCount(blockId) {
        const grid = document.getElementById('opp-cat-grid-' + blockId);
        const countEl = document.getElementById('opp-cat-count-' + blockId);
        if (!grid || !countEl) return;
        const count = grid.querySelectorAll('.opp-cat-card').length;
        countEl.textContent = count + (count === 1 ? ' Card' : ' Cards');
    }

    // Opportunities Dynamic Key Feature Pillars CRUD
    function addOppPillar(blockId) {
        const grid = document.getElementById('opp-pillars-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.opp-pillars-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.opp-pillar-card');
        const newIndex = existingCards.length;
        const itemNumber = newIndex + 1;
        const fallbackIcons = ['/expert_analysis.png', '/transparent.png', '/better_dec.png'];
        const icon = fallbackIcons[newIndex % fallbackIcons.length];
        const previewId = 'preview-opp-pillar-' + blockId + '-' + newIndex;

        const card = document.createElement('div');
        card.className = 'opp-pillar-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3.5 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A]"></span>
                    <span class="opp-pillar-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Pillar #${itemNumber}</span>
                </div>
                <button
                    type="button"
                    onclick="removeOppPillar(this, '${blockId}')"
                    class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                    title="Delete this pillar"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>

            <!-- Icon Preview & File Upload -->
            <div class="flex items-center gap-3 bg-[#FAF8F5] p-2.5 rounded-[6px] border border-[#EAE6DF]">
                <div class="w-12 h-12 rounded-[6px] bg-white flex items-center justify-center border border-[#DCD6CC] shrink-0 p-2 shadow-2xs">
                    <img
                        id="${previewId}"
                        src="${icon}"
                        alt="Pillar Icon"
                        class="w-7 h-7 object-contain"
                        onerror="this.src='/expert_analysis.png'"
                    >
                </div>
                <div class="flex-1 min-w-0">
                    <input type="hidden" name="blocks[${blockId}][items][${newIndex}][icon]" value="${icon}">
                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-[#6F6B64] mb-1">Pillar Icon</label>
                    <input
                        type="file"
                        name="blocks[${blockId}][items][${newIndex}][image_file]"
                        accept="image/*"
                        class="w-full text-xs text-[#4B4845] file:mr-2 file:py-0.5 file:px-2 file:rounded-[4px] file:border-0 file:text-[10px] file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                        onchange="updateOppImagePreview(this, '${previewId}')"
                    >
                </div>
            </div>

            <div class="space-y-3 flex-1">
                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Pillar Title *</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][title]"
                        value=""
                        placeholder="e.g. Expert Analysis"
                        required
                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Line 1 (Subtitle) *</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][subtitle]"
                        value=""
                        placeholder="e.g. Data-Driven Insight"
                        required
                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Line 2 (Description) *</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][text]"
                        value=""
                        placeholder="e.g. For Every Opportunity"
                        required
                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateOppPillarsCount(blockId);
    }

    function removeOppPillar(btn, blockId) {
        const card = btn.closest('.opp-pillar-card');
        if (!card) return;
        const grid = card.parentElement;
        card.remove();

        const cards = grid.querySelectorAll('.opp-pillar-card');
        cards.forEach((c, idx) => {
            c.setAttribute('data-index', idx);
            const badge = c.querySelector('.opp-pillar-badge');
            if (badge) badge.textContent = 'Pillar #' + (idx + 1);
            c.querySelectorAll('input').forEach(input => {
                input.name = input.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
            });
        });

        if (cards.length === 0) {
            grid.innerHTML = `
                <div class="opp-pillars-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                    <p class="text-xs font-medium">No feature pillars yet. Click "+ Add Pillar" to create one.</p>
                </div>
            `;
        }
        updateOppPillarsCount(blockId);
    }

    function updateOppPillarsCount(blockId) {
        const grid = document.getElementById('opp-pillars-grid-' + blockId);
        const badge = document.getElementById('opp-pillars-count-' + blockId);
        if (!grid || !badge) return;
        const count = grid.querySelectorAll('.opp-pillar-card').length;
        badge.textContent = count + (count === 1 ? ' Pillar' : ' Pillars');
    }

    // Service Disciplines Cards Dynamic CRUD
    function addDisciplineCard(blockId) {
        const grid = document.getElementById('disciplines-grid-' + blockId);
        if (!grid) return;
        const emptyState = grid.querySelector('.disciplines-empty');
        if (emptyState) emptyState.remove();

        const existingCards = grid.querySelectorAll('.discipline-card');
        const newIndex = existingCards.length;
        const badgeNum = String(newIndex + 1).padStart(2, '0');

        const card = document.createElement('div');
        card.className = 'discipline-card bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative flex flex-col justify-between';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="discipline-badge text-xs font-bold text-[#BFA16A] font-cinzel">Card #${badgeNum}</span>
                </div>
                <button
                    type="button"
                    onclick="removeDisciplineCard(this, '${blockId}')"
                    class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                    title="Delete this service card"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </div>

            <div class="space-y-3 flex-1">
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-1">
                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Number / Badge</label>
                        <input
                            type="text"
                            name="blocks[${blockId}][items][${newIndex}][badge]"
                            value="${badgeNum}"
                            placeholder="01"
                            class="discipline-badge-input w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono font-bold text-[#BFA16A] focus:outline-none focus:border-[#BFA16A]"
                        >
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Service Title *</label>
                        <input
                            type="text"
                            name="blocks[${blockId}][items][${newIndex}][title]"
                            value=""
                            placeholder="e.g. Asset Protection"
                            required
                            class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Service Description *</label>
                    <textarea
                        name="blocks[${blockId}][items][${newIndex}][text]"
                        rows="3"
                        placeholder="e.g. Bespoke asset protection and structuring advisory..."
                        required
                        class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    ></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Target Link URL</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][link]"
                        value="/services"
                        placeholder="/services or /services/detail"
                        class="w-full px-2.5 py-1.5 rounded-[5px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>
            </div>
        `;
        grid.appendChild(card);
        updateDisciplinesCount(blockId);
    }

    function removeDisciplineCard(btn, blockId) {
        const card = btn.closest('.discipline-card');
        if (!card) return;
        const grid = card.parentElement;
        card.remove();

        const cards = grid.querySelectorAll('.discipline-card');
        cards.forEach((c, idx) => {
            c.setAttribute('data-index', idx);
            const badgeNum = String(idx + 1).padStart(2, '0');
            const badgeText = c.querySelector('.discipline-badge');
            if (badgeText) badgeText.textContent = 'Card #' + badgeNum;
            const badgeInput = c.querySelector('.discipline-badge-input');
            if (badgeInput && (!badgeInput.value || /^\d+$/.test(badgeInput.value.trim()))) {
                badgeInput.value = badgeNum;
            }
            c.querySelectorAll('input, textarea').forEach(input => {
                input.name = input.name.replace(/\[items\]\[\d+\]/, `[items][${idx}]`);
            });
        });

        if (cards.length === 0) {
            grid.innerHTML = `
                <div class="disciplines-empty col-span-full text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                    <p class="text-xs font-medium">No service cards yet. Click "+ Add Service Card" to create one.</p>
                </div>
            `;
        }
        updateDisciplinesCount(blockId);
    }

    function updateDisciplinesCount(blockId) {
        const grid = document.getElementById('disciplines-grid-' + blockId);
        const badge = document.getElementById('disciplines-count-' + blockId);
        if (!grid || !badge) return;
        const count = grid.querySelectorAll('.discipline-card').length;
        badge.textContent = count + (count === 1 ? ' Card' : ' Cards');
    }

    // Featured Opportunity Cards Dynamic CRUD
    function addOpportunityCard(blockId) {
        const list = document.getElementById('opp-cards-list-' + blockId);
        if (!list) return;

        const emptyState = list.querySelector('.opp-empty-state');
        if (emptyState) emptyState.remove();

        const existingCards = list.querySelectorAll('.opp-card-item');
        const newIndex = existingCards.length;
        const cardNum = newIndex + 1;
        const previewId = 'preview-opp-' + blockId + '-' + newIndex;

        const card = document.createElement('div');
        card.className = 'opp-card-item w-full bg-white border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 shadow-xs hover:border-[#BFA16A] transition';
        card.setAttribute('data-index', newIndex);
        card.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="opp-card-number w-7 h-7 rounded-full bg-[#FAF5EC] text-[#9E7B3B] text-xs font-bold flex items-center justify-center border border-[#EADBCA]">
                        #${cardNum}
                    </span>
                    <div>
                        <h5 class="opp-card-heading text-sm font-bold text-[#1C1B1A]">Opportunity Card #${cardNum}</h5>
                        <span class="opp-card-title-preview text-[11px] text-[#8C877F]">New Opportunity</span>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="opp-card-score-preview text-xs uppercase font-semibold px-2.5 py-1 rounded bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA]">
                        FS SCORE: 90
                    </span>
                    <button
                        type="button"
                        onclick="removeOpportunityCard(this, '${blockId}')"
                        class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-2 py-1 rounded transition flex items-center gap-1 cursor-pointer"
                        title="Delete this opportunity card"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Delete</span>
                    </button>
                </div>
            </div>

            <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 mb-4">
                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-2">
                    Card Image &amp; Media Upload
                </label>
                <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                    <div class="w-36 h-24 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-gray-100 shrink-0 relative shadow-xs">
                        <img
                            id="${previewId}"
                            src="/the vally.png"
                            alt="Preview"
                            class="opp-card-preview-img w-full h-full object-cover object-center"
                        >
                        <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[9px] px-1.5 py-0.5 rounded">Preview</span>
                    </div>

                    <div class="flex-1 w-full space-y-2">
                        <div>
                            <label class="block text-[11px] font-medium text-[#6F6B64] mb-1">
                                Choose Image From Computer:
                            </label>
                            <input
                                type="file"
                                name="blocks[${blockId}][items][${newIndex}][image_file]"
                                accept="image/*"
                                class="opp-card-file-input w-full text-xs text-[#4B4845] file:mr-3 file:py-1.5 file:px-3 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[6px] bg-white p-1"
                                onchange="updateOppImagePreview(this, '${previewId}')"
                            >
                            <p class="text-[10px] text-[#8C877F] mt-0.5">Supports JPG, PNG, WEBP (Max 10MB). Image updates immediately upon saving.</p>
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase font-semibold text-[#8C877F] mb-1">
                                Current File Path (or enter manual URL):
                            </label>
                            <input
                                type="text"
                                name="blocks[${blockId}][items][${newIndex}][image]"
                                value="/the vally.png"
                                placeholder="/the vally.png"
                                class="opp-card-image-input w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-col-6">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Property Title *</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][title]"
                        value=""
                        placeholder="e.g. Palm Jumeirah Villa"
                        required
                        oninput="const p = this.closest('.opp-card-item').querySelector('.opp-card-title-preview'); if(p) p.textContent = this.value || 'Card'"
                        class="opp-card-title-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>

                <div class="admin-form-col-6">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Developer / Subtitle</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][subtitle]"
                        value=""
                        placeholder="e.g. By Emaar"
                        class="opp-card-subtitle-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-col-6">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Badge / Category Tag</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][badge]"
                        value="FAMILY LIVING"
                        placeholder="e.g. FAMILY LIVING or LIFESTYLE"
                        class="opp-card-badge-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>

                <div class="admin-form-col-6">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">FS Score (Badge Value)</label>
                    <input
                        type="text"
                        name="blocks[${blockId}][items][${newIndex}][score]"
                        value="90"
                        placeholder="e.g. 92"
                        oninput="const s = this.closest('.opp-card-item').querySelector('.opp-card-score-preview'); if(s) s.textContent = 'FS SCORE: ' + (this.value || '0')"
                        class="opp-card-score-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-bold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    >
                </div>
            </div>

            <div class="admin-form-row !mb-0">
                <div class="admin-form-col-12">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Card Description / Summary *</label>
                    <textarea
                        name="blocks[${blockId}][items][${newIndex}][description]"
                        rows="2"
                        placeholder="e.g. A master-planned community designed for modern families."
                        class="opp-card-desc-input w-full px-4 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs leading-relaxed text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                    ></textarea>
                </div>
            </div>
        `;

        list.appendChild(card);
        updateOppBadgeCount(blockId);
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function removeOpportunityCard(button, blockId) {
        const card = button.closest('.opp-card-item');
        if (!card) return;
        const list = document.getElementById('opp-cards-list-' + blockId);
        card.remove();

        if (list) {
            const cards = list.querySelectorAll('.opp-card-item');
            cards.forEach((c, idx) => {
                const cardNum = idx + 1;
                c.setAttribute('data-index', idx);
                const numBadge = c.querySelector('.opp-card-number');
                if (numBadge) numBadge.textContent = '#' + cardNum;
                const heading = c.querySelector('.opp-card-heading');
                if (heading) heading.textContent = 'Opportunity Card #' + cardNum;

                const previewImg = c.querySelector('.opp-card-preview-img');
                const newPreviewId = 'preview-opp-' + blockId + '-' + idx;
                if (previewImg) previewImg.id = newPreviewId;

                const fileInput = c.querySelector('.opp-card-file-input');
                if (fileInput) {
                    fileInput.name = `blocks[${blockId}][items][${idx}][image_file]`;
                    fileInput.setAttribute('onchange', `updateOppImagePreview(this, '${newPreviewId}')`);
                }

                const imgInput = c.querySelector('.opp-card-image-input');
                if (imgInput) imgInput.name = `blocks[${blockId}][items][${idx}][image]`;

                const titleInput = c.querySelector('.opp-card-title-input');
                if (titleInput) titleInput.name = `blocks[${blockId}][items][${idx}][title]`;

                const subtitleInput = c.querySelector('.opp-card-subtitle-input');
                if (subtitleInput) subtitleInput.name = `blocks[${blockId}][items][${idx}][subtitle]`;

                const badgeInput = c.querySelector('.opp-card-badge-input');
                if (badgeInput) badgeInput.name = `blocks[${blockId}][items][${idx}][badge]`;

                const scoreInput = c.querySelector('.opp-card-score-input');
                if (scoreInput) scoreInput.name = `blocks[${blockId}][items][${idx}][score]`;

                const descInput = c.querySelector('.opp-card-desc-input');
                if (descInput) descInput.name = `blocks[${blockId}][items][${idx}][description]`;
            });

            if (cards.length === 0) {
                list.innerHTML = `
                    <div class="opp-empty-state text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                        <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <p class="text-xs font-medium">No opportunity cards yet. Click "+ Add Opportunity Card" above to add one.</p>
                    </div>
                `;
            }
        }

        updateOppBadgeCount(blockId);
    }

    function updateOppBadgeCount(blockId) {
        const list = document.getElementById('opp-cards-list-' + blockId);
        const badge = document.getElementById('opp-count-' + blockId);
        if (!list || !badge) return;
        const count = list.querySelectorAll('.opp-card-item').length;
        badge.textContent = count + (count === 1 ? ' Card' : ' Cards');
    }

    function updateOppImagePreview(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(previewId);
                if (img) {
                    img.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Initialize Summernote on page load
    $(document).ready(function() {
        // Initialize Summernote for currently visible panel
        $('.section-tab-panel:not(.hidden) .summernote-editor').each(function() {
            initSingleSummernote($(this));
        });

        // Pre-initialize remaining editors so form submit captures them reliably
        setTimeout(function() {
            $('.summernote-editor').each(function() {
                initSingleSummernote($(this));
            });
        }, 300);

        // Explicit form submission sync
        $('form').on('submit', function() {
            $('.summernote-editor').each(function() {
                var $t = $(this);
                if ($t.data('summernote-ready') || $t.next().hasClass('note-editor')) {
                    try {
                        var html = $t.summernote('code');
                        var temp = document.createElement('div');
                        temp.innerHTML = html;
                        var text = (temp.textContent || temp.innerText || '').trim();
                        var hasMedia = /<(img|iframe|video|audio|svg)/i.test(html);
                        if ($t.summernote('isEmpty') || (!hasMedia && text === '')) {
                            $t.val('');
                            if (this) this.value = '';
                        } else {
                            $t.val(html);
                            if (this) this.value = html;
                        }
                    } catch(e) {
                        console.warn('Summernote sync error:', e);
                    }
                }
            });
        });
    });
</script>

@endsection
