@extends('admin.layout')

@section('title', 'Create New Page')
@section('header_title', 'Pages / Create New Page')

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
    .admin-form-col-12 {
        flex: 1 1 100%;
        width: 100%;
    }

    /* Toggle Switch Styling */
    .fs-toggle-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        cursor: pointer;
        margin: 0;
        flex-shrink: 0;
    }
    .fs-toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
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
        border-radius: 24px;
    }
    .fs-toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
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

    /* Dedicated Hero Showcase Preview Card */
    .admin-hero-card {
        background: #FAF8F5;
        border: 1px solid #E8E4DC;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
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
    }
</style>

<form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.pages.index') }}" class="text-xs text-[#8C877F] hover:text-[#BFA16A] transition flex items-center gap-1 font-medium">
                    &larr; Back to Pages
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-xs font-mono text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]" id="topSlugPreview">/new-page</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1" id="topPageTitle">Create New Dynamic Page</h2>
        </div>

        <div class="flex items-center gap-3">
            <!-- Draft / Published Quick Toggle for Dynamic Pages -->
            <div class="flex items-center gap-2.5 bg-[#FAF8F5] border border-[#E8E4DC] px-3.5 py-1.5 rounded-[8px]">
                <label class="fs-toggle-switch">
                    <input type="checkbox" id="statusToggle" checked onchange="updatePageStatus(this.checked)">
                    <span class="fs-toggle-slider"></span>
                </label>
                <span class="text-xs font-semibold text-[#1C1B1A]" id="statusToggleLabel">Published</span>
                <input type="hidden" name="status" id="statusHiddenInput" value="published">
            </div>

            <button
                type="submit"
                class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer"
                style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
            >
                Save Page
            </button>
        </div>
    </div>

    <!-- Main Vertical Tabs Layout -->
    <div class="admin-tabs-layout">
        
        <!-- LEFT COLUMN: VERTICAL TABS NAVIGATION (290px Fixed) -->
        <div class="admin-tabs-left bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5]">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Page Setup Steps</h3>
                <p class="text-[11px] text-[#8C877F] mt-0.5">Configure your dynamic page</p>
            </div>

            <nav class="p-2 space-y-1" id="sectionTabsNav">
                <!-- Tab 1: Identity & Routing -->
                <button
                    type="button"
                    onclick="switchTab('tab-identity')"
                    id="btn-tab-identity"
                    class="w-full text-left px-3.5 py-2.5 rounded-[8px] text-xs font-medium transition flex items-center justify-between group tab-btn active bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA]"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-semibold bg-[#BFA16A] text-white flex-shrink-0">1</span>
                        <span class="truncate">Identity &amp; URL</span>
                    </div>
                    <span class="text-[10px] opacity-70 group-hover:opacity-100 font-mono">&rarr;</span>
                </button>

                <!-- Tab 2: Hero Section (Automatic with default /servicehero.png) -->
                <button
                    type="button"
                    onclick="switchTab('tab-hero')"
                    id="btn-tab-hero"
                    class="w-full text-left px-3.5 py-2.5 rounded-[8px] text-xs font-medium transition flex items-center justify-between group tab-btn text-[#4B4845] hover:bg-[#FAF8F5] border border-transparent"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-semibold bg-[#E8E4DC] text-[#4B4845] flex-shrink-0">2</span>
                        <span class="truncate">Hero Section</span>
                    </div>
                    <span class="text-[10px] text-[#9E7B3B] font-semibold font-mono bg-[#FAF5EC] px-1.5 py-0.5 rounded border border-[#EADBCA]">Auto</span>
                </button>

                <!-- Tab 3: Content Body -->
                <button
                    type="button"
                    onclick="switchTab('tab-content')"
                    id="btn-tab-content"
                    class="w-full text-left px-3.5 py-2.5 rounded-[8px] text-xs font-medium transition flex items-center justify-between group tab-btn text-[#4B4845] hover:bg-[#FAF8F5] border border-transparent"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-semibold bg-[#E8E4DC] text-[#4B4845] flex-shrink-0">3</span>
                        <span class="truncate">Content Editor</span>
                    </div>
                    <span class="text-[10px] opacity-70 group-hover:opacity-100 font-mono">&rarr;</span>
                </button>

                <!-- Tab 4: Global Sections -->
                <button
                    type="button"
                    onclick="switchTab('tab-global-sections')"
                    id="btn-tab-global-sections"
                    class="w-full text-left px-3.5 py-2.5 rounded-[8px] text-xs font-medium transition flex items-center justify-between group tab-btn text-[#4B4845] hover:bg-[#FAF8F5] border border-transparent"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-semibold bg-[#E8E4DC] text-[#4B4845] flex-shrink-0">4</span>
                        <span class="truncate">Global Sections</span>
                    </div>
                    <span class="text-[10px] text-[#9E7B3B] font-semibold font-mono bg-[#FAF5EC] px-1.5 py-0.5 rounded border border-[#EADBCA]" id="sidebarIncludedBadge">0</span>
                </button>

                <!-- Tab 5: SEO & Metadata -->
                <button
                    type="button"
                    onclick="switchTab('tab-seo')"
                    id="btn-tab-seo"
                    class="w-full text-left px-3.5 py-2.5 rounded-[8px] text-xs font-medium transition flex items-center justify-between group tab-btn text-[#4B4845] hover:bg-[#FAF8F5] border border-transparent"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-semibold bg-[#E8E4DC] text-[#4B4845] flex-shrink-0">5</span>
                        <span class="truncate">SEO &amp; Metadata</span>
                    </div>
                    <span class="text-[10px] opacity-70 group-hover:opacity-100 font-mono">&rarr;</span>
                </button>
            </nav>
        </div>

        <!-- RIGHT COLUMN: TAB PANELS -->
        <div class="admin-tabs-right">

            <!-- TAB 1: IDENTITY & URL ROUTING -->
            <div id="tab-identity" class="tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4">
                    <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Page Identity &amp; Live Route</h3>
                    <p class="text-xs text-[#8C877F] mt-1">Set the page title, URL slug, and publication status.</p>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Page Name / Title <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            id="pageTitleInput"
                            value="{{ old('title') }}"
                            required
                            placeholder="e.g. Dubai Luxury Living"
                            onkeyup="handleTitleChange(this.value)"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <input type="hidden" name="page_name" id="pageNameHidden" value="{{ old('page_name') }}">
                        <p class="text-[11px] text-[#8C877F] mt-1">The primary name of your page across the system.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            URL Slug <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center">
                            <span class="px-3 py-2.5 bg-[#FAF8F5] border border-r-0 border-[#DCD6CC] rounded-l-[8px] text-xs text-[#8C877F] font-mono">/</span>
                            <input
                                type="text"
                                name="slug"
                                id="pageSlugInput"
                                value="{{ old('slug') }}"
                                placeholder="e.g. dubai-luxury-living"
                                onkeyup="handleSlugChange(this.value)"
                                class="w-full px-3 py-2.5 rounded-r-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] font-mono focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                        <p class="text-[11px] text-[#8C877F] mt-1">Live URL: <code class="font-mono text-[#9E7B3B]" id="slugHelpText">{{ url('/new-page') }}</code></p>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Publication Status <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="status_select"
                            id="statusSelect"
                            onchange="updatePageStatus(this.value === 'published')"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >
                            <option value="published" selected>Published (Publicly Accessible)</option>
                            <option value="draft">Draft (Hidden from public)</option>
                        </select>
                        <p class="text-[11px] text-[#8C877F] mt-1">Dynamic pages can be saved as Draft or Published anytime.</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E8E4DC] flex justify-end">
                    <button type="button" onclick="switchTab('tab-hero')" class="px-5 py-2 rounded-[6px] text-white text-xs font-medium cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        Next: Hero Section &rarr;
                    </button>
                </div>
            </div>

            <!-- TAB 2: HERO SHOWCASE SECTION (AUTOMATICALLY GENERATED) -->
            <div id="tab-hero" class="tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6 hidden">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Dedicated Hero Showcase Section</h3>
                        <p class="text-xs text-[#8C877F] mt-1">Every dynamic page automatically features a luxury split hero banner with full height (min-h-[85vh]), default image, and dual CTA buttons.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Auto Hero</span>
                </div>

                <!-- Hero Notice Banner -->
                <div class="p-3.5 rounded-[8px] bg-[#FAF8F5] border border-[#EADBCA] text-xs text-[#8C764C] flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#BFA16A] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>By default, the Hero banner is pre-configured with <strong>/servicehero.png</strong> and matching luxury typography. You can customize the fields below or keep the defaults.</span>
                </div>

                <div class="space-y-4">
                    <!-- Hero Headline -->
                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Hero Headline (H1 Cinzel Heading)
                        </label>
                        <input
                            type="text"
                            name="hero_title"
                            id="heroTitleInput"
                            value="{{ old('hero_title') }}"
                            placeholder="Defaults to Page Title (e.g. DUBAI LUXURY LIVING)"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Leave blank to use the Page Name automatically.</p>
                    </div>

                    <!-- Hero Subtitle / Tagline -->
                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Hero Subtitle / Tagline
                        </label>
                        <input
                            type="text"
                            name="hero_subtitle"
                            value="{{ old('hero_subtitle', 'EXCLUSIVE REAL ESTATE ADVISORY') }}"
                            placeholder="e.g. EXCLUSIVE REAL ESTATE ADVISORY"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <!-- Hero Body / Paragraph -->
                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Hero Introduction Paragraph
                        </label>
                        <textarea
                            name="hero_body"
                            rows="3"
                            placeholder="Strategic, independent property advisory and market intelligence across Dubai and the UAE."
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >{{ old('hero_body', 'Strategic, independent property advisory and market intelligence across Dubai and the United Arab Emirates.') }}</textarea>
                    </div>

                    <!-- Hero Showcase Image Setup (Default /servicehero.png) -->
                    <div class="admin-hero-card">
                        <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3 mb-4">
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Hero Background &amp; Showcase Image</h4>
                                <p class="text-[11px] text-[#8C877F] mt-0.5">Pre-set by default to <code class="font-mono text-[#9E7B3B]">/servicehero.png</code>. Upload a custom image or change path below.</p>
                            </div>
                            <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] whitespace-nowrap">Default Set</span>
                        </div>

                        <div class="admin-hero-row">
                            <!-- Left: Live Preview -->
                            <div class="admin-hero-preview-col">
                                <div class="admin-hero-preview-box">
                                    <img
                                        id="createHeroPreviewImg"
                                        src="{{ asset('servicehero.png') }}"
                                        alt="Default Hero Showcase"
                                        onerror="this.src='{{ asset('servicehero.png') }}'"
                                    >
                                    <span style="position: absolute; bottom: 8px; left: 8px; background: rgba(0,0,0,0.72); color: #FFFFFF; font-size: 10px; font-weight: 500; padding: 2px 7px; border-radius: 4px; font-family: monospace;">Live Preview</span>
                                </div>
                            </div>

                            <!-- Right: File Upload and Custom Path -->
                            <div class="admin-hero-controls-col">
                                <div>
                                    <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                                        Upload Custom Image (From Computer)
                                    </label>
                                    <input
                                        type="file"
                                        name="hero_image_file"
                                        id="createHeroFileInput"
                                        accept="image/*"
                                        onchange="previewHeroFile(this)"
                                        class="w-full text-xs text-[#4B4845] file:mr-3 file:py-2 file:px-3.5 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[8px] bg-white p-1.5"
                                    >
                                    <p class="text-[11px] text-[#8C877F] mt-1.5">
                                        Optional. Leave empty to automatically use the default <strong>/servicehero.png</strong> image.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#8C877F] uppercase tracking-wider mb-1">
                                        Hero Image Path / Custom URL:
                                    </label>
                                    <input
                                        type="text"
                                        name="hero_image"
                                        id="createHeroPathInput"
                                        value="{{ old('hero_image', '/servicehero.png') }}"
                                        oninput="document.getElementById('createHeroPreviewImg').src = this.value || '{{ asset('servicehero.png') }}'"
                                        placeholder="/servicehero.png"
                                        class="w-full px-3.5 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dual Action Buttons -->
                    <div class="admin-form-row">
                        <div class="admin-form-col-6">
                            <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Primary CTA Button Text</label>
                            <input
                                type="text"
                                name="hero_button_text"
                                value="{{ old('hero_button_text', 'BOOK STRATEGY SESSION') }}"
                                class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                        <div class="admin-form-col-6">
                            <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Primary CTA URL / Target</label>
                            <input
                                type="text"
                                name="hero_button_url"
                                value="{{ old('hero_button_url', '#booking-modal') }}"
                                placeholder="#booking-modal or /contact"
                                class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-form-col-6">
                            <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Secondary Button Text</label>
                            <input
                                type="text"
                                name="hero_secondary_button_text"
                                value="{{ old('hero_secondary_button_text', 'EXPLORE OPPORTUNITIES') }}"
                                class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                        <div class="admin-form-col-6">
                            <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Secondary Button URL</label>
                            <input
                                type="text"
                                name="hero_secondary_button_url"
                                value="{{ old('hero_secondary_button_url', '/opportunities') }}"
                                placeholder="/opportunities"
                                class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            />
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button type="button" onclick="switchTab('tab-identity')" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5]">
                        &larr; Back
                    </button>
                    <button type="button" onclick="switchTab('tab-content')" class="px-5 py-2 rounded-[6px] text-white text-xs font-medium cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        Next: Content Editor &rarr;
                    </button>
                </div>
            </div>

            <!-- TAB 3: CONTENT EDITOR -->
            <div id="tab-content" class="tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6 hidden">
                <div class="border-b border-[#E8E4DC] pb-4">
                    <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Content Editor</h3>
                    <p class="text-xs text-[#8C877F] mt-1">Add in-depth article body, overview paragraphs, and media below the Hero Showcase.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Overview Heading / Subtitle (Optional)
                        </label>
                        <input
                            type="text"
                            name="subtitle"
                            value="{{ old('subtitle') }}"
                            placeholder="e.g. COMPREHENSIVE STRATEGIC OVERVIEW"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">
                            Page Article / Body Content (Rich Text)
                        </label>
                        <textarea
                            name="body"
                            id="pageSummernoteEditor"
                            rows="12"
                            class="w-full rounded-[8px] bg-white border border-[#DCD6CC]"
                        >{{ old('body') }}</textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button type="button" onclick="switchTab('tab-hero')" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5]">
                        &larr; Back
                    </button>
                    <button type="button" onclick="switchTab('tab-global-sections')" class="px-5 py-2 rounded-[6px] text-white text-xs font-medium cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        Next: Global Sections &rarr;
                    </button>
                </div>
            </div>

            <!-- TAB 4: GLOBAL SECTIONS SELECTOR -->
            <div id="tab-global-sections" class="tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6 hidden">
                @include('admin.global_sections.selector_tab', ['pageSelectedSections' => []])

                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button type="button" onclick="switchTab('tab-content')" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5]">
                        &larr; Back
                    </button>
                    <button type="button" onclick="switchTab('tab-seo')" class="px-5 py-2 rounded-[6px] text-white text-xs font-medium cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        Next: SEO &amp; Metadata &rarr;
                    </button>
                </div>
            </div>

            <!-- TAB 5: SEO & METADATA -->
            <div id="tab-seo" class="tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6 hidden">
                <div class="border-b border-[#E8E4DC] pb-4">
                    <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">SEO Meta Tags &amp; Canonical URL</h3>
                    <p class="text-xs text-[#8C877F] mt-1">Optimize search engine visibility and social share cards.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Meta Title</label>
                        <input
                            type="text"
                            name="meta_title"
                            id="metaTitleInput"
                            value="{{ old('meta_title') }}"
                            placeholder="e.g. Dubai Luxury Living | FS Real Estate Advisory"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Meta Description</label>
                        <textarea
                            name="meta_description"
                            id="metaDescriptionInput"
                            rows="3"
                            placeholder="A concise summary of this page for Google search results."
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >{{ old('meta_description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#1C1B1A] mb-1.5">Meta Keywords</label>
                        <input
                            type="text"
                            name="meta_keywords"
                            value="{{ old('meta_keywords') }}"
                            placeholder="e.g. dubai real estate, luxury property, residency advisory"
                            class="w-full px-3.5 py-2.5 rounded-[8px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E8E4DC] flex justify-between">
                    <button type="button" onclick="switchTab('tab-global-sections')" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5]">
                        &larr; Back
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        Save Page
                    </button>
                </div>
            </div>

        </div>
    </div>
</form>

<script>
    // Tab Switching Functionality
    function switchTab(tabId) {
        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.classList.add('hidden');
        });
        const targetPanel = document.getElementById(tabId);
        if (targetPanel) {
            targetPanel.classList.remove('hidden');
        }

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'border-[#EADBCA]');
            btn.classList.add('text-[#4B4845]', 'border-transparent');
            const badge = btn.querySelector('span:first-child');
            if (badge) {
                badge.classList.remove('bg-[#BFA16A]', 'text-white');
                badge.classList.add('bg-[#E8E4DC]', 'text-[#4B4845]');
            }
        });

        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-[#4B4845]', 'border-transparent');
            activeBtn.classList.add('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'border-[#EADBCA]');
            const badge = activeBtn.querySelector('span:first-child');
            if (badge) {
                badge.classList.remove('bg-[#E8E4DC]', 'text-[#4B4845]');
                badge.classList.add('bg-[#BFA16A]', 'text-white');
            }
        }
    }

    // Auto-slug Generation Helper
    let slugTouched = false;
    function handleTitleChange(val) {
        document.getElementById('topPageTitle').textContent = val.trim() || 'Create New Dynamic Page';
        const pageNameHidden = document.getElementById('pageNameHidden');
        if (pageNameHidden) {
            pageNameHidden.value = val;
        }
        if (!slugTouched) {
            const slug = slugify(val);
            document.getElementById('pageSlugInput').value = slug;
            handleSlugChange(slug);
        }
        const metaTitleInput = document.getElementById('metaTitleInput');
        if (metaTitleInput && !metaTitleInput.value) {
            metaTitleInput.placeholder = (val.trim() || 'Your Page') + ' | FS Real Estate Advisory Dubai';
        }
        const heroTitleInput = document.getElementById('heroTitleInput');
        if (heroTitleInput && !heroTitleInput.value) {
            heroTitleInput.placeholder = val.trim() || 'Defaults to Page Title';
        }
    }

    function handleSlugChange(val) {
        const clean = slugify(val);
        document.getElementById('topSlugPreview').textContent = '/' + (clean || 'new-page');
        document.getElementById('slugHelpText').textContent = '{{ url('/') }}/' + (clean || 'new-page');
    }

    document.getElementById('pageSlugInput').addEventListener('input', function() {
        slugTouched = true;
    });

    function slugify(text) {
        return text.toString().toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }

    // Status Toggle Synchronization
    function updatePageStatus(isPublished) {
        const hiddenInput = document.getElementById('statusHiddenInput');
        const toggleCheckbox = document.getElementById('statusToggle');
        const toggleLabel = document.getElementById('statusToggleLabel');
        const statusSelect = document.getElementById('statusSelect');

        const status = isPublished ? 'published' : 'draft';
        hiddenInput.value = status;
        toggleCheckbox.checked = isPublished;
        toggleLabel.textContent = isPublished ? 'Published' : 'Draft';
        if (statusSelect) {
            statusSelect.value = status;
        }
    }

    // Hero Image Live Preview from File
    function previewHeroFile(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById('createHeroPreviewImg');
                if (previewImg) {
                    previewImg.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Initialize Summernote WYSIWYG
    document.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery && $.fn.summernote) {
            $('#pageSummernoteEditor').summernote({
                placeholder: 'Write your page content, sections, or descriptions here...',
                tabsize: 2,
                height: 350,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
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
                const $ed = $('#pageSummernoteEditor');
                if ($ed.length && ($ed.data('summernote-ready') || $ed.next().hasClass('note-editor'))) {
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
        }
    });
</script>

@endsection
