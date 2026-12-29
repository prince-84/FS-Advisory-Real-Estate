@extends('admin.layout')

@php
    $isEdit = !empty($page->id) && $page->exists;
    $actionUrl = $isEdit ? route('admin.insights.pages.update', $page->id) : route('admin.insights.pages.store');
    $heroCleanImage = ltrim($hero['image'] ?? ($hero['images'][0]['url'] ?? 'insight_hero.png'), '/');
    $heroExistingImage = $hero['image'] ?? ($hero['images'][0]['url'] ?? '/insight_hero.png');
    $heroPreviewSrc = !empty($heroCleanImage) ? (str_starts_with($heroExistingImage, 'http') ? $heroExistingImage : asset($heroCleanImage)) : asset('insight_hero.png');
@endphp

@section('title', ($isEdit ? 'Edit Article: ' . $page->title : 'Create New Market Article & Report'))
@section('header_title', 'Insights / ' . ($isEdit ? 'Edit ' . $page->title : 'Create Market Article'))

@section('content')

<style>
    /* Main Solid Flexbox Vertical Tabs Layout */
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

    /* Form Rows & Responsive Columns */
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

<form action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data" id="insight-page-form" class="space-y-6 pb-12">
    @csrf
    <input type="hidden" name="active_tab" id="active_tab_input" value="{{ request('tab', '') }}">

    <!-- Top Action & Navigation Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.insights.pages.index') }}" class="p-2 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:bg-[#FAF8F5] transition" title="Back to Insights List">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">
                        {{ $isEdit ? 'Edit Article' : 'New Market Article' }}
                    </span>
                    @if($isEdit)
                        <span class="text-xs text-[#8C877F] font-mono">/insights/{{ $page->slug }}</span>
                    @endif
                </div>
                <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-0.5">
                    {{ $isEdit ? ($page->page_name ?: $page->title) : 'Create Dynamic Market Report & Article' }}
                </h2>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($isEdit)
                <a href="{{ url('/insights/' . $page->slug) }}" target="_blank" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5">
                    <span>View Live</span>
                    <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            @endif

            <button type="submit" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ $isEdit ? 'Save Changes' : 'Publish Article' }}</span>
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

    <!-- Main Vertical Tabs Layout (Solid Flexbox) -->
    <div class="admin-tabs-layout">

        <!-- ========================================================= -->
        <!-- LEFT COLUMN: VERTICAL TABS NAVIGATION (290px Fixed)      -->
        <!-- ========================================================= -->
        <div class="admin-tabs-left bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Article Sections</h3>
                    <p class="text-[11px] text-[#8C877F] mt-0.5">Click section to configure</p>
                </div>
                <span class="text-[11px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">
                    5 Sections
                </span>
            </div>

            <!-- Tab Buttons List -->
            <div class="p-2 space-y-1">

                <!-- Tab 1: Article Identity & URL -->
                <button
                    type="button"
                    onclick="switchInsightTab('tab-ins-identity')"
                    id="btn-tab-ins-identity"
                    class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between bg-[#FAF5EC] text-[#9E7B3B] font-semibold border-l-4 border-[#BFA16A] shadow-xs cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-white border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #1
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#9E7B3B] font-semibold truncate">Article Identity</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Title, Slug &amp; Category</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" title="Core Required"></span>
                </button>

                <!-- Tab 2: Hero Showcase Section -->
                <button
                    type="button"
                    onclick="switchInsightTab('tab-ins-hero')"
                    id="btn-tab-ins-hero"
                    class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #2
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Hero Showcase</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Headline, Image &amp; Meta</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0" title="Hero Banner"></span>
                </button>

                <!-- Tab 3: Content Editor -->
                <button
                    type="button"
                    onclick="switchInsightTab('tab-ins-content')"
                    id="btn-tab-ins-content"
                    class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #3
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Content Editor</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">WYSIWYG Article Body</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0" title="Rich Content"></span>
                </button>

                <!-- Tab 4: Frequently Asked Questions (FAQs) -->
                <button
                    type="button"
                    onclick="switchInsightTab('tab-ins-faqs')"
                    id="btn-tab-ins-faqs"
                    class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #4
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">FAQs Accordion</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Article Topics &amp; CRUD</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" title="FAQ Accordion"></span>
                </button>

                <!-- Tab 5: SEO & Metadata -->
                <button
                    type="button"
                    onclick="switchInsightTab('tab-ins-seo')"
                    id="btn-tab-ins-seo"
                    class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #5
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">SEO &amp; Metadata</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Meta Tags &amp; Search</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#8C877F] flex-shrink-0" title="SEO Details"></span>
                </button>

                <!-- Tab 6: Global Sections -->
                <button
                    type="button"
                    onclick="switchInsightTab('tab-ins-global-sections')"
                    id="btn-tab-ins-global-sections"
                    class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #6
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Global Sections</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Fixed Screenshots</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0" title="Reusable Library"></span>
                </button>

            </div>

            <!-- Quick Info Helper in Sidebar -->
            <div class="p-4 m-2 rounded-[8px] bg-[#FAF8F5] border border-[#E8E4DC] text-[11px] text-[#8C877F] space-y-2">
                <div class="flex items-center gap-1.5 font-semibold text-[#1C1B1A]">
                    <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Dynamic Insights System</span>
                </div>
                <p class="leading-relaxed">
                    Changes across all tabs are saved simultaneously when you click <strong class="text-[#4B4845]">Save Changes</strong>.
                </p>
                @if($isEdit)
                    <div class="pt-2 border-t border-[#E8E4DC]/70">
                        <a href="{{ url('/insights/' . $page->slug) }}" target="_blank" class="inline-flex items-center gap-1 text-[#9E7B3B] hover:underline font-medium">
                            <span>Open live preview</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @endif
            </div>

        </div>

        <!-- ========================================================= -->
        <!-- RIGHT COLUMN: ACTIVE TAB CONTENT PANELS                   -->
        <!-- ========================================================= -->
        <div class="admin-tabs-right">

            <!-- ===================================================== -->
            <!-- PANEL 1: ARTICLE IDENTITY & CLASSIFICATION            -->
            <!-- ===================================================== -->
            <div id="tab-ins-identity" class="ins-tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#1</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Article Identity &amp; URL</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Primary article headline, route URL slug, category classification, and author details.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Core Identity</span>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Article Title / Headline <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="insightTitleInput"
                            name="title"
                            value="{{ old('title', $page->page_name ?: $page->title) }}"
                            required
                            placeholder="e.g. Dubai Real Estate Market Outlook 2024"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            onkeyup="autoGenerateSlug(this.value)"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">This will be displayed as the main title across cards and the article page.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Category / Sector <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="category"
                            value="{{ old('category', $hero['category'] ?? ($hero['subtitle'] ?? 'MARKET OUTLOOK')) }}"
                            required
                            placeholder="e.g. MARKET OUTLOOK, INVESTMENT GUIDE, BUYER GUIDE, COMMUNITY SPOTLIGHT"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] uppercase"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">E.g. MARKET OUTLOOK, INVESTMENT GUIDE, BUYER GUIDE, COMMUNITY SPOTLIGHT.</p>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            URL Slug <span class="text-red-500">*</span>
                        </label>
                        <div class="flex rounded-[8px] border border-[#DCD6CC] overflow-hidden focus-within:border-[#BFA16A]">
                            <span class="px-3.5 py-2.5 bg-[#FAF8F5] border-r border-[#DCD6CC] text-xs font-mono text-[#8C877F] shrink-0">
                                /insights/
                            </span>
                            <input
                                type="text"
                                id="insightSlugInput"
                                name="slug"
                                value="{{ old('slug', $page->slug) }}"
                                required
                                placeholder="dubai-real-estate-market-outlook-2024"
                                class="w-full px-3.5 py-2.5 text-xs font-mono text-[#1C1B1A] focus:outline-none"
                            />
                        </div>
                        <p class="text-[11px] text-[#8C877F] mt-1">Unique SEO URL path. Lowercase letters, numbers, and hyphens only.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Publication Status <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="status"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] bg-white cursor-pointer"
                        >
                            <option value="Published" {{ old('status', $page->status) === 'Published' ? 'selected' : '' }}>
                                Published (Live on Website)
                            </option>
                            <option value="Draft" {{ old('status', $page->status) === 'Draft' ? 'selected' : '' }}>
                                Draft (Hidden from Public)
                            </option>
                        </select>
                        <p class="text-[11px] text-[#8C877F] mt-1">Set to Published when ready for client and search engine viewing.</p>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-4">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Author / Desk
                        </label>
                        <input
                            type="text"
                            name="author"
                            value="{{ old('author', $page->author ?: 'FS Advisory Research Desk') }}"
                            placeholder="e.g. FS Advisory Research Desk"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div class="admin-form-col-4">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Read Time
                        </label>
                        <input
                            type="text"
                            name="read_time"
                            value="{{ old('read_time', $hero['read_time'] ?? '5 MIN READ') }}"
                            placeholder="e.g. 5 MIN READ"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] uppercase"
                        />
                    </div>

                    <div class="admin-form-col-4">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Publication Date / Month
                        </label>
                        <input
                            type="text"
                            name="published_date"
                            value="{{ old('published_date', $hero['published_date'] ?? now()->format('F Y')) }}"
                            placeholder="e.g. October 2024"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                </div>

                <!-- Step Next Helper -->
                <div class="pt-4 border-t border-[#E8E4DC] flex justify-end">
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-hero')"
                        class="px-5 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#4B4845] hover:bg-[#FAF5EC] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition flex items-center gap-2 cursor-pointer"
                    >
                        <span>Next: Hero Showcase &amp; Image</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 2: HERO SHOWCASE SECTION                        -->
            <!-- ===================================================== -->
            <div id="tab-ins-hero" class="ins-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#2</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Hero Showcase Section</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Configure the top visual presentation banner, headline typography, summary excerpt, and call-to-action buttons.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Hero Banner</span>
                </div>

                <!-- Hero Section Titles -->
                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Hero Headline
                        </label>
                        <input
                            type="text"
                            name="hero_title"
                            value="{{ old('hero_title', $hero['title'] ?? ($hero['heading'] ?? '')) }}"
                            placeholder="Leave blank to use Article Title"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">If blank, it will automatically mirror the Article Title.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Category Tagline / Badge
                        </label>
                        <input
                            type="text"
                            name="hero_subtitle"
                            value="{{ old('hero_subtitle', $hero['subtitle'] ?? 'MARKET OUTLOOK') }}"
                            placeholder="e.g. MARKET OUTLOOK, INVESTMENT INTELLIGENCE"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] uppercase"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Displayed in elegant luxury gold lettering above the main title.</p>
                    </div>
                </div>

                <div class="admin-form-col-12">
                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                        Executive Summary / Hero Excerpt
                    </label>
                    <textarea
                        name="hero_body"
                        rows="3"
                        placeholder="Provide a concise 1-2 sentence executive summary of the report to intrigue high-net-worth investors..."
                        class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] resize-none"
                    >{{ old('hero_body', $hero['body'] ?? '') }}</textarea>
                </div>

                <!-- Dedicated Hero Showcase Image Card -->
                <div class="admin-hero-card">
                    <div class="flex items-center justify-between mb-3 border-b border-[#E8E4DC] pb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#1C1B1A] uppercase tracking-wider">Showcase &amp; Background Image</span>
                            <span class="text-[10px] text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA] font-medium">Hero Visual</span>
                        </div>
                        <span class="text-[11px] text-[#8C877F]">Recommended: 1920x1080 (JPG, PNG, WebP)</span>
                    </div>

                    <div class="admin-hero-row">
                        <!-- Preview Column -->
                        <div class="admin-hero-preview-col">
                            <div class="admin-hero-preview-box">
                                <img
                                    id="insightHeroPreviewImg"
                                    src="{{ $heroPreviewSrc }}"
                                    alt="Hero Preview"
                                    onerror="this.src='{{ asset('insight_hero.png') }}'"
                                />
                            </div>
                            <span class="text-[10px] text-[#8C877F] block text-center mt-1.5 font-mono">Live Visual Preview</span>
                        </div>

                        <!-- Controls Column -->
                        <div class="admin-hero-controls-col">
                            <div>
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                    Upload New Hero Image
                                </label>
                                <input
                                    type="file"
                                    name="hero_image_file"
                                    accept="image/*"
                                    onchange="previewInsightHeroImage(this)"
                                    class="w-full text-xs text-[#4B4845] file:mr-3 file:py-2 file:px-4 file:rounded-[6px] file:border file:border-[#DCD6CC] file:text-xs file:font-semibold file:bg-white file:text-[#4B4845] hover:file:bg-[#FAF8F5] file:cursor-pointer"
                                />
                                <p class="text-[11px] text-[#8C877F] mt-1">Upload a high-resolution photograph. Automatically saved to <code>/uploads/hero/</code>.</p>
                            </div>

                            <div class="pt-2 border-t border-[#E8E4DC]/60">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                    Or Specify Existing Image Path / URL
                                </label>
                                <input
                                    type="text"
                                    name="hero_image"
                                    id="insightHeroImagePath"
                                    value="{{ old('hero_image', $hero['image'] ?? ($hero['images'][0]['url'] ?? '/insight_hero.png')) }}"
                                    placeholder="/outlook.png or /insight_hero.png"
                                    class="w-full px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Call to Action Buttons -->
                <div class="border-t border-[#E8E4DC] pt-5">
                    <h4 class="text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-3">Hero Call-To-Action Buttons</h4>

                    <div class="admin-form-row">
                        <div class="admin-form-col-6">
                            <label class="block text-[11px] font-semibold text-[#666461] uppercase tracking-wider mb-1">
                                Primary CTA Button Text
                            </label>
                            <input
                                type="text"
                                name="hero_button_text"
                                value="{{ old('hero_button_text', $hero['buttonText'] ?? 'BOOK STRATEGY SESSION') }}"
                                class="w-full px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                        <div class="admin-form-col-6">
                            <label class="block text-[11px] font-semibold text-[#666461] uppercase tracking-wider mb-1">
                                Primary CTA Button URL
                            </label>
                            <input
                                type="text"
                                name="hero_button_url"
                                value="{{ old('hero_button_url', $hero['buttonUrl'] ?? '#booking-modal') }}"
                                class="w-full px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-form-col-6">
                            <label class="block text-[11px] font-semibold text-[#666461] uppercase tracking-wider mb-1">
                                Secondary CTA Button Text
                            </label>
                            <input
                                type="text"
                                name="hero_secondary_button_text"
                                value="{{ old('hero_secondary_button_text', $hero['secondaryButtonText'] ?? 'EXPLORE ALL INSIGHTS') }}"
                                class="w-full px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                        <div class="admin-form-col-6">
                            <label class="block text-[11px] font-semibold text-[#666461] uppercase tracking-wider mb-1">
                                Secondary CTA Button URL
                            </label>
                            <input
                                type="text"
                                name="hero_secondary_button_url"
                                value="{{ old('hero_secondary_button_url', $hero['secondaryButtonUrl'] ?? '/insights') }}"
                                class="w-full px-3.5 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-identity')"
                        class="px-5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition"
                    >
                        Back: Article Identity
                    </button>
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-content')"
                        class="px-5 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#4B4845] hover:bg-[#FAF5EC] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition flex items-center gap-2 cursor-pointer"
                    >
                        <span>Next: Content Editor</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 3: IN-DEPTH CONTENT EDITOR                      -->
            <!-- ===================================================== -->
            <div id="tab-ins-content" class="ins-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#3</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">In-Depth Article Content Editor</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Compose your comprehensive market intelligence report, charts, analysis, and key findings using the luxury WYSIWYG editor.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Rich Editor</span>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Content Heading
                        </label>
                        <input
                            type="text"
                            name="content_title"
                            value="{{ old('content_title', $contentBlock['title'] ?? ($contentBlock['heading'] ?? 'Executive Analysis & Market Overview')) }}"
                            placeholder="e.g. Executive Analysis & Market Overview"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Content Subtitle / Scope Tag
                        </label>
                        <input
                            type="text"
                            name="content_subtitle"
                            value="{{ old('content_subtitle', $contentBlock['subtitle'] ?? 'IN-DEPTH RESEARCH SCOPE') }}"
                            placeholder="e.g. IN-DEPTH RESEARCH SCOPE"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] uppercase"
                        />
                    </div>
                </div>

                <div class="admin-form-col-12">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider">
                            Comprehensive Article Body (Rich Text)
                        </label>
                        <span class="text-[11px] text-[#8C877F]">Drag &amp; drop images directly into the editor</span>
                    </div>

                    <!-- Summernote Editor Container -->
                    <div class="border border-[#DCD6CC] rounded-[8px] overflow-hidden bg-white">
                        <textarea
                            id="insightSummernoteEditor"
                            name="content_body"
                            class="hidden"
                        >{{ old('content_body', $contentBlock['body'] ?? '') }}</textarea>
                    </div>
                    <p class="text-[11px] text-[#8C877F] mt-1.5">Supports headings, formatted paragraphs, bulleted lists, client quotes, tables, and responsive images.</p>
                </div>

                <!-- Navigation Buttons -->
                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-hero')"
                        class="px-5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition"
                    >
                        Back: Hero Showcase
                    </button>
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-faqs')"
                        class="px-5 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#4B4845] hover:bg-[#FAF5EC] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition flex items-center gap-2 cursor-pointer"
                    >
                        <span>Next: FAQs Accordion</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 4: FREQUENTLY ASKED QUESTIONS (FAQS)             -->
            <!-- ===================================================== -->
            <div id="tab-ins-faqs" class="ins-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#4</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Frequently Asked Questions (FAQs)</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Add, edit, and organize article-specific FAQ questions and comprehensive answers.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer" title="Toggle FAQ section visibility on live insight page">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="faq_is_visible" value="0">
                            <input type="checkbox" name="faq_is_visible" value="1" {{ ($faq['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Article</span>
                    </label>
                </div>

                <!-- Heading & Subtitle -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">FAQ Section Heading</label>
                        <input
                            type="text"
                            name="faq_heading"
                            value="{{ old('faq_heading', $faq['heading'] ?? 'Frequently Asked Questions') }}"
                            placeholder="e.g. Frequently Asked Questions"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">FAQ Tagline / Subtitle</label>
                        <input
                            type="text"
                            name="faq_subtitle"
                            value="{{ old('faq_subtitle', $faq['subtitle'] ?? 'ARTICLE & TOPIC QUESTIONS') }}"
                            placeholder="e.g. ARTICLE & TOPIC QUESTIONS"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >
                    </div>
                </div>

                <!-- FAQs CRUD Repeater -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                        <div>
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Article FAQ Questions &amp; Answers</h4>
                            <p class="text-[11px] text-[#8C877F] mt-0.5">Build a curated list of questions addressing inquiries related to this market insight.</p>
                        </div>
                        <button
                            type="button"
                            onclick="addInsightFaqItem()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#BFA16A] hover:text-white border border-[#EADBCA] text-xs font-semibold transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Add FAQ Item</span>
                        </button>
                    </div>

                    <div id="insight-faq-items-list" class="space-y-4">
                        @php
                            $insFaqs = $faq['items'] ?? [];
                        @endphp
                        @forelse($insFaqs as $iIdx => $iItem)
                            <div class="insight-faq-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative" data-index="{{ $iIdx }}">
                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="insight-faq-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Question #{{ $iIdx + 1 }}</span>
                                    </div>
                                    <button
                                        type="button"
                                        onclick="removeInsightFaqItem(this)"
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
                                        name="faq_items[{{ $iIdx }}][question]"
                                        value="{{ $iItem['question'] ?? $iItem['title'] ?? '' }}"
                                        placeholder="e.g. How does this impact long-term rental yields?"
                                        required
                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Answer *</label>
                                    <textarea
                                        name="faq_items[{{ $iIdx }}][answer]"
                                        rows="3"
                                        placeholder="In-depth analytical answer..."
                                        required
                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >{{ $iItem['answer'] ?? $iItem['text'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @empty
                            <div class="insight-faq-empty text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-xs font-medium">No FAQ items yet. Click "Add FAQ Item" above to create one.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-content')"
                        class="px-5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition"
                    >
                        Back: Content Editor
                    </button>
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-seo')"
                        class="px-5 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#4B4845] hover:bg-[#FAF5EC] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition flex items-center gap-2 cursor-pointer"
                    >
                        <span>Next: SEO &amp; Metadata</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 5: SEO & SOCIAL METADATA                        -->
            <!-- ===================================================== -->
            <div id="tab-ins-seo" class="ins-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#5</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">SEO &amp; Search Metadata</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Customize Google search snippets, meta descriptions, and keywords to rank on premier UAE property searches.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#8C877F] bg-gray-100 px-2.5 py-1 rounded">Search Visibility</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Meta Title Tag
                        </label>
                        <input
                            type="text"
                            name="meta_title"
                            value="{{ old('meta_title', $page->meta_title) }}"
                            placeholder="e.g. Dubai Real Estate Market Outlook 2024 | FS Advisory"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Leave empty to generate automatically from Article Title.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Meta Description Tag
                        </label>
                        <textarea
                            name="meta_description"
                            rows="3"
                            placeholder="Concise overview summarizing the article for Google search result snippets..."
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] resize-none"
                        >{{ old('meta_description', $page->meta_description) }}</textarea>
                        <p class="text-[11px] text-[#8C877F] mt-1">Recommended length: 140 - 160 characters.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Meta Keywords
                        </label>
                        <input
                            type="text"
                            name="meta_keywords"
                            value="{{ old('meta_keywords', $page->meta_keywords) }}"
                            placeholder="dubai property report, uae real estate insights, investment guide, luxury property analysis"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Comma-separated key phrases.</p>
                    </div>

                    <div class="p-4 rounded-[8px] bg-[#FAF8F5] border border-[#E8E4DC] text-xs text-[#4B4845] space-y-1">
                        <span class="font-semibold block text-[#1C1B1A]">Canonical URL Preview:</span>
                        <code class="text-[11px] font-mono text-[#9E7B3B] block">
                            {{ url('/insights') }}/<span id="canonicalSlugPreview">{{ $page->slug ?: 'article-slug' }}</span>
                        </code>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-faqs')"
                        class="px-5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition"
                    >
                        Back: FAQs Accordion
                    </button>
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-global-sections')"
                        class="px-5 py-2.5 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold text-[#4B4845] hover:bg-[#FAF5EC] hover:text-[#9E7B3B] hover:border-[#BFA16A] transition flex items-center gap-2 cursor-pointer"
                    >
                        <span>Next: Global Sections</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 6: GLOBAL SECTIONS THUMBNAIL SELECTOR           -->
            <!-- ===================================================== -->
            <div id="tab-ins-global-sections" class="ins-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                @include('admin.global_sections.selector_tab', ['pageSelectedSections' => $page->global_sections ?? []])

                <!-- Navigation Buttons -->
                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button
                        type="button"
                        onclick="switchInsightTab('tab-ins-seo')"
                        class="px-5 py-2.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition"
                    >
                        Back: SEO &amp; Metadata
                    </button>
                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-2"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $isEdit ? 'Save Changes' : 'Publish Article' }}</span>
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- Bottom Submit Bar -->
    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E8E4DC]">
        <a href="{{ route('admin.insights.pages.index') }}" class="px-5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
            Cancel
        </a>
        <button type="submit" class="px-8 py-3 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ $isEdit ? 'Save Changes' : 'Publish Article' }}</span>
        </button>
    </div>

</form>

<script>
    // Live preview for hero image upload
    function previewInsightHeroImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('insightHeroPreviewImg');
                if (preview) {
                    preview.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Auto generate clean URL slug if slug hasn't been manually edited
    let slugManuallyEdited = {{ $isEdit ? 'true' : 'false' }};
    const slugInput = document.getElementById('insightSlugInput');
    const slugPreview = document.getElementById('canonicalSlugPreview');
    if (slugInput) {
        slugInput.addEventListener('input', function() {
            slugManuallyEdited = true;
            if (slugPreview) slugPreview.textContent = this.value || 'article-slug';
        });
    }

    function autoGenerateSlug(title) {
        if (slugManuallyEdited) return;
        if (!slugInput) return;
        const cleanSlug = title
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
        slugInput.value = cleanSlug;
        if (slugPreview) slugPreview.textContent = cleanSlug || 'article-slug';
    }

    // Switch between vertical tabs smoothly
    function switchInsightTab(tabId) {
        const activeTabInput = document.getElementById('active_tab_input');
        if (activeTabInput) activeTabInput.value = tabId;

        // Hide all tab panels
        document.querySelectorAll('.ins-tab-panel').forEach(function(panel) {
            panel.classList.add('hidden');
        });

        // Show active panel
        const activePanel = document.getElementById(tabId);
        if (activePanel) {
            activePanel.classList.remove('hidden');

            // Refresh Summernote layout if switching to content tab
            if (tabId === 'tab-ins-content') {
                initInsightSummernote();
            }
        }

        // Reset all tab buttons
        document.querySelectorAll('.ins-tab-btn').forEach(function(btn) {
            btn.classList.remove('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'font-semibold', 'border-l-4', 'border-[#BFA16A]', 'shadow-xs');
            btn.classList.add('text-[#4B4845]', 'border-l-4', 'border-transparent');
            const badge = btn.querySelector('.tab-badge');
            if (badge) {
                badge.classList.remove('bg-white', 'border-[#EADBCA]', 'text-[#9E7B3B]');
                badge.classList.add('bg-[#FAF8F5]', 'border-[#E8E4DC]', 'text-[#8C877F]');
            }
        });

        // Highlight active tab button
        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-[#4B4845]', 'border-transparent');
            activeBtn.classList.add('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'font-semibold', 'border-l-4', 'border-[#BFA16A]', 'shadow-xs');
            const badge = activeBtn.querySelector('.tab-badge');
            if (badge) {
                badge.classList.remove('bg-[#FAF8F5]', 'border-[#E8E4DC]', 'text-[#8C877F]');
                badge.classList.add('bg-white', 'border-[#EADBCA]', 'text-[#9E7B3B]');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const savedTab = new URLSearchParams(window.location.search).get('tab');
        if (savedTab && document.getElementById(savedTab)) {
            switchInsightTab(savedTab);
        }
    });

    // Initialize Summernote WYSIWYG Editor with Media Upload & Image Resizing
    function initInsightSummernote() {
        const $editor = $('#insightSummernoteEditor');
        if (!$editor.length || $editor.data('summernote-ready')) return;

        $editor.summernote({
            placeholder: 'Write the complete market intelligence analysis, key takeaways, price dynamics, community trends, and strategic advice here...',
            tabsize: 2,
            height: 420,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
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
            styleTags: [
                'p',
                { title: 'Heading 2', tag: 'h2', className: 'text-2xl font-playfair font-medium text-[#1C1B1A] my-4' },
                { title: 'Heading 3', tag: 'h3', className: 'text-xl font-playfair font-medium text-[#BFA16A] my-3' },
                { title: 'Subheading', tag: 'h4', className: 'text-base font-semibold text-[#1C1B1A] my-2' },
                'blockquote'
            ],
            callbacks: {
                onChange: function(contents) {
                    var temp = document.createElement('div');
                    temp.innerHTML = contents;
                    var text = (temp.textContent || temp.innerText || '').trim();
                    var hasMedia = /<(img|iframe|video|audio|svg)/i.test(contents);
                    if ($editor.summernote('isEmpty') || (!hasMedia && text === '')) {
                        $editor.val('');
                    } else {
                        $editor.val(contents);
                    }
                },
                onImageUpload: function(files) {
                    for (let i = 0; i < files.length; i++) {
                        uploadSummernoteInsightImage(files[i], $(this));
                    }
                }
            }
        });

        $editor.data('summernote-ready', true);
    }

    $(document).ready(function() {
        // Initialize summernote immediately
        initInsightSummernote();

        $('form').on('submit', function() {
            const $ed = $('#insightSummernoteEditor');
            if ($ed.data('summernote-ready')) {
                if ($ed.summernote('codeview.isActivated')) {
                    $ed.summernote('codeview.deactivate');
                }
                var html = $ed.summernote('code');
                var temp = document.createElement('div');
                temp.innerHTML = html;
                var text = (temp.textContent || temp.innerText || '').trim();
                var hasMedia = /<(img|iframe|video|audio|svg)/i.test(html);
                if ($ed.summernote('isEmpty') || (!hasMedia && text === '')) {
                    $ed.val('');
                } else {
                    $ed.val(html);
                }
            }
        });
    });

    function uploadSummernoteInsightImage(file, editor) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '{{ route("admin.media.upload") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response && response.url) {
                    editor.summernote('insertImage', response.url, function($image) {
                        $image.css('max-width', '100%');
                        $image.css('height', 'auto');
                        $image.addClass('rounded-lg shadow-sm my-4');
                    });
                }
            },
            error: function(err) {
                console.error('Summernote image upload failed:', err);
                alert('Could not upload image. Please try a smaller image (JPG/PNG).');
            }
        });
    }

    function addInsightFaqItem() {
        const container = document.getElementById('insight-faq-items-list');
        if (!container) return;
        const emptyState = container.querySelector('.insight-faq-empty');
        if (emptyState) emptyState.remove();

        const existingRows = container.querySelectorAll('.insight-faq-row');
        const newIndex = existingRows.length;
        const itemNumber = newIndex + 1;

        const row = document.createElement('div');
        row.className = 'insight-faq-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative';
        row.setAttribute('data-index', newIndex);
        row.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="insight-faq-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Question #${itemNumber}</span>
                </div>
                <button
                    type="button"
                    onclick="removeInsightFaqItem(this)"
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
                    name="faq_items[${newIndex}][question]"
                    value=""
                    placeholder="Enter frequently asked question..."
                    required
                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                >
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Answer *</label>
                <textarea
                    name="faq_items[${newIndex}][answer]"
                    rows="3"
                    placeholder="In-depth analytical answer..."
                    required
                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                ></textarea>
            </div>
        `;
        container.appendChild(row);
    }

    function removeInsightFaqItem(btn) {
        const row = btn.closest('.insight-faq-row');
        const container = row.parentElement;
        row.remove();

        const rows = container.querySelectorAll('.insight-faq-row');
        rows.forEach((r, idx) => {
            r.setAttribute('data-index', idx);
            const badge = r.querySelector('.insight-faq-badge');
            if (badge) badge.textContent = 'Question #' + (idx + 1);
            r.querySelectorAll('input, textarea').forEach(input => {
                input.name = input.name.replace(/\[\d+\]/, `[${idx}]`);
            });
        });

        if (rows.length === 0) {
            container.innerHTML = `
                <div class="insight-faq-empty text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                    <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs font-medium">No FAQ items yet. Click "Add FAQ Item" above to create one.</p>
                </div>
            `;
        }
    }
</script>

@endsection
