@extends('admin.layout')

@php
    $cfg = $entityConfig ?? [
        'label' => 'Service',
        'plural' => 'Services',
        'routePrefix' => 'admin.services.pages',
        'urlPrefix' => '/services',
        'defaultSecondaryText' => 'EXPLORE SERVICES',
        'defaultSecondaryUrl' => '/services',
    ];
    $eLabel = $cfg['label'];
    $ePlural = $cfg['plural'];
    $eRoute = $cfg['routePrefix'];
    $eUrl = $cfg['urlPrefix'];
    $isEdit = !empty($page->id);
    $isToolCreate = !$isEdit && (in_array($cfg['template'] ?? '', ['Tool', 'Overseas'], true) || in_array($eLabel, ['Tool', 'Overseas', 'Overseas Page'], true));
    $actionUrl = $isEdit ? route($eRoute . '.update', $page->id) : route($eRoute . '.store');
    $heroCleanImage = ltrim($hero['image'] ?? ($hero['images'][0]['url'] ?? ($isToolCreate ? '' : 'servicehero.png')), '/');
    $heroExistingImage = $hero['image'] ?? ($hero['images'][0]['url'] ?? ($isToolCreate ? '' : '/servicehero.png'));
    $heroPreviewSrc = !empty($heroCleanImage) ? (str_starts_with($heroExistingImage, 'http') ? $heroExistingImage : asset($heroCleanImage)) : ($isToolCreate ? '' : asset('servicehero.png'));
@endphp

@section('title', ($isEdit ? 'Edit ' . $eLabel . ': ' . $page->title : 'Create New ' . $eLabel . ' Page'))
@section('header_title', $ePlural . ' / ' . ($isEdit ? 'Edit ' . $page->title : 'Create ' . $eLabel . ' Page'))

@section('content')

<style>
    /* Pill Toggle Switch (Matching Pages Editor) */
    .fs-toggle-wrap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 6px 12px;
        background: #FAF8F5;
        border: 1px solid #E8E4DC;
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

<form action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data" id="service-page-form" class="space-y-6 pb-12">
    @csrf
    <input type="hidden" name="active_tab" id="active_tab_input" value="{{ request('tab', '') }}">

    <!-- Top Action & Navigation Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div class="flex items-center gap-3">
            <a href="{{ route($eRoute . '.index') }}" class="p-2 rounded-[6px] border border-[#DCD6CC] bg-white text-[#4B4845] hover:bg-[#FAF8F5] transition" title="Back to {{ $ePlural }} List">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">
                        {{ $isEdit ? 'Edit ' . $eLabel : 'New ' . $eLabel . ' Page' }}
                    </span>
                    @if($isEdit)
                        <span class="text-xs text-[#8C877F] font-mono">{{ $eUrl }}/{{ $page->slug }}</span>
                    @endif
                </div>
                <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-0.5">
                    {{ $isEdit ? ($page->page_name ?: $page->title) : 'Create Dynamic ' . $eLabel . ' Page' }}
                </h2>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($isEdit)
                <a href="{{ url($eUrl . '/' . $page->slug) }}" target="_blank" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5">
                    <span>View Live</span>
                    <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            @endif

            <button type="submit" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ $isEdit ? 'Save Changes' : 'Publish ' . $eLabel }}</span>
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
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Service Sections</h3>
                    <p class="text-[11px] text-[#8C877F] mt-0.5">Click section to configure</p>
                </div>
                <span class="text-[11px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">
                    10 Sections
                </span>
            </div>

            <!-- Tab Buttons List (Exact 1:1 Live Page Order) -->
            <div class="p-2 space-y-1">

                <!-- Tab 1: Service Identity & URL -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-identity')"
                    id="btn-tab-svc-identity"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between bg-[#FAF5EC] text-[#9E7B3B] font-semibold border-l-4 border-[#BFA16A] shadow-xs cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-white border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #1
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#9E7B3B] font-semibold truncate">Service Identity</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Title, Slug &amp; Status</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" title="Core Required"></span>
                </button>

                <!-- Tab 2: Hero Showcase Section -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-hero')"
                    id="btn-tab-svc-hero"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #2
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Hero Showcase</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Headline, Image &amp; CTA</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0" title="Hero Banner"></span>
                </button>

                <!-- Tab 3: Our Process (4 Steps) -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-process')"
                    id="btn-tab-svc-process"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #3
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Our Process</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">4 Numbered Step Cards</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0"></span>
                </button>

                <!-- Tab 4: What We Cover (4 Cards) -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-coverage')"
                    id="btn-tab-svc-coverage"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #4
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">What We Cover</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">4 Service Scope Cards</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0"></span>
                </button>

                <!-- Tab 5: Why Property Owners Trust Us -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-trust')"
                    id="btn-tab-svc-trust"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #5
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Why Owners Trust Us</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Copy, Stats &amp; Image</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0"></span>
                </button>

                <!-- Tab 6: Trust Pillars & Gold CTA Banner -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-pillars')"
                    id="btn-tab-svc-pillars"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #6
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Trust Pillars &amp; Banner</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">3 Pillars &amp; Gold CTA</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0"></span>
                </button>

                <!-- Tab 7: Long-Form Content Editor -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-content')"
                    id="btn-tab-svc-content"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #7
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Long-Form Content</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">WYSIWYG Scope &amp; Body</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0" title="Rich Content"></span>
                </button>

                <!-- Tab 8: Frequently Asked Questions (FAQs) -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-faqs')"
                    id="btn-tab-svc-faqs"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #8
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">FAQs Accordion</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Service Inquiries &amp; CRUD</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0" title="FAQ Accordion"></span>
                </button>

                <!-- Tab 9: Global Sections -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-global-sections')"
                    id="btn-tab-svc-global-sections"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #GS
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">Global Sections</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Select &amp; Position Order</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#BFA16A] flex-shrink-0" title="Reusable Library"></span>
                </button>

                <!-- Tab 10: SEO & Metadata -->
                <button
                    type="button"
                    onclick="switchServiceTab('tab-svc-seo')"
                    id="btn-tab-svc-seo"
                    class="svc-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between text-[#4B4845] border-l-4 border-transparent hover:bg-[#FAF8F5] cursor-pointer"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="tab-badge w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] text-[#8C877F] flex items-center justify-center text-[11px] font-mono font-bold flex-shrink-0">
                            #9
                        </span>
                        <div class="truncate">
                            <span class="text-xs font-medium block text-[#1C1B1A] truncate">SEO &amp; Metadata</span>
                            <span class="text-[10px] text-[#8C877F] font-mono block truncate">Meta Tags &amp; Search</span>
                        </div>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#8C877F] flex-shrink-0" title="SEO Details"></span>
                </button>

            </div>

            <!-- Quick Info Helper in Sidebar -->
            <div class="p-4 m-2 rounded-[8px] bg-[#FAF8F5] border border-[#E8E4DC] text-[11px] text-[#8C877F] space-y-2">
                <div class="flex items-center gap-1.5 font-semibold text-[#1C1B1A]">
                    <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Dynamic {{ $eLabel }} System</span>
                </div>
                <p class="leading-relaxed">
                    Changes made across all tabs will be saved simultaneously when you click <strong class="text-[#4B4845]">Save Changes</strong>.
                </p>
                @if($isEdit)
                    <div class="pt-2 border-t border-[#E8E4DC]/70">
                        <a href="{{ url($eUrl . '/' . $page->slug) }}" target="_blank" class="inline-flex items-center gap-1 text-[#9E7B3B] hover:underline font-medium">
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
            <!-- PANEL 1: SERVICE IDENTITY & URL                       -->
            <!-- ===================================================== -->
            <div id="tab-svc-identity" class="svc-tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#1</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">{{ $eLabel }} Identity &amp; URL</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Primary {{ strtolower($eLabel) }} title, URL route slug, publication status, and author details.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">Core Identity</span>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            {{ $eLabel }} Name / Title <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="serviceTitleInput"
                            name="title"
                            value="{{ old('title', $page->page_name ?: $page->title) }}"
                            required
                            placeholder="e.g. Property Advisory, Golden Visa & Immigration"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                            onkeyup="autoGenerateSlug(this.value)"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">This will be displayed as the main title across the website.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            URL Slug <span class="text-red-500">*</span>
                        </label>
                        <div class="flex rounded-[8px] border border-[#DCD6CC] overflow-hidden focus-within:border-[#BFA16A]">
                            <span class="px-3.5 py-2.5 bg-[#FAF8F5] border-r border-[#DCD6CC] text-xs font-mono text-[#8C877F] shrink-0">
                                {{ $eUrl }}/
                            </span>
                            <input
                                type="text"
                                id="serviceSlugInput"
                                name="slug"
                                value="{{ old('slug', $page->slug) }}"
                                placeholder="property-advisory"
                                class="w-full px-3.5 py-2.5 text-xs font-mono text-[#1C1B1A] focus:outline-none"
                            />
                        </div>
                        <p class="text-[11px] text-[#8C877F] mt-1">Unique public link URL. Automatically generated from title.</p>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Publication Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] bg-white focus:outline-none focus:border-[#BFA16A]">
                            <option value="Published" {{ old('status', $page->status) === 'Published' ? 'selected' : '' }}>Published (Visible to Visitors)</option>
                            <option value="Draft" {{ old('status', $page->status) === 'Draft' ? 'selected' : '' }}>Draft (Hidden from Public)</option>
                        </select>
                        <p class="text-[11px] text-[#8C877F] mt-1">Draft services can be edited safely without being indexed.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Author / Discipline Lead
                        </label>
                        <input
                            type="text"
                            name="author"
                            value="{{ old('author', $page->author ?: 'FS Advisory Core') }}"
                            readonly
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#E8E4DC] bg-[#FAF8F5] text-xs text-[#8C877F] focus:outline-none"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Managed automatically by system authentication.</p>
                    </div>
                </div>

                <!-- Tab Footer Navigation -->
                <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DC]">
                    <span class="text-xs text-[#8C877F]">Section 1 of 4</span>
                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-hero')"
                        class="px-5 py-2 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#F3EAD9] font-medium text-xs border border-[#EADBCA] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <span>Next: Hero Showcase Banner</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 2: HERO SHOWCASE SECTION                        -->
            <!-- ===================================================== -->
            <div id="tab-svc-hero" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#2</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Hero Showcase Section</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Top split luxury banner with headline, subtitle, lead paragraph, CTA buttons, and dedicated image upload.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer" title="Toggle Hero section visibility on live page">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="hero_is_visible" value="0">
                            <input type="checkbox" name="hero_is_visible" value="1" {{ ($hero['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
                    </label>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Hero Headline / Title
                        </label>
                        <input
                            type="text"
                            name="hero_title"
                            value="{{ old('hero_title', $hero['title'] ?? ($hero['heading'] ?? '')) }}"
                            placeholder="e.g. STRATEGIC PROPERTY ADVISORY ACROSS DUBAI"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">If left blank, will automatically use the Service Name.</p>
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Hero Subtitle / Tagline
                        </label>
                        <input
                            type="text"
                            name="hero_subtitle"
                            value="{{ old('hero_subtitle', $hero['subtitle'] ?? 'PREMIER ADVISORY DISCIPLINE') }}"
                            placeholder="e.g. PREMIER ADVISORY DISCIPLINE"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Gold highlighted mini-tag above the hero headline.</p>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-12">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Hero Lead Description
                        </label>
                        <textarea
                            name="hero_body"
                            rows="3"
                            placeholder="A concise, high-impact introductory statement explaining how this service protects and grows client wealth..."
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >{{ old('hero_body', $hero['body'] ?? '') }}</textarea>
                    </div>
                </div>

                <!-- DEDICATED HERO IMAGE UPLOAD BOX (LOCAL MACHINE FILE UPLOAD) -->
                <div class="admin-hero-card">
                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3 mb-4">
                        <div>
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Hero Background &amp; Showcase Image</h4>
                            <p class="text-[11px] text-[#8C877F] mt-0.5">Upload a high-resolution hero background image from your local computer or specify a custom URL.</p>
                        </div>
                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA] whitespace-nowrap">Local Machine Upload</span>
                    </div>

                    <div class="admin-hero-row">
                        <!-- Left: Live Thumbnail Preview -->
                        <div class="admin-hero-preview-col">
                            <div class="admin-hero-preview-box">
                                <img
                                    id="serviceHeroPreviewImg"
                                    src="{{ $heroPreviewSrc }}"
                                    alt="Service Hero Preview"
                                    onerror="this.src='{{ asset('servicehero.png') }}'"
                                >
                                <span style="position: absolute; bottom: 8px; left: 8px; background: rgba(0,0,0,0.72); color: #FFFFFF; font-size: 10px; font-weight: 500; padding: 2px 7px; border-radius: 4px; font-family: monospace;">Live Preview</span>
                            </div>
                        </div>

                        <!-- Right: File Upload Controls -->
                        <div class="admin-hero-controls-col">
                            <div>
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                                    Upload New Image (From Local Machine)
                                </label>
                                <input
                                    type="file"
                                    name="hero_image_file"
                                    accept="image/*"
                                    class="w-full text-xs text-[#4B4845] file:mr-3 file:py-2 file:px-3.5 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-[#9E7B3B] file:text-white hover:file:bg-[#86662E] file:cursor-pointer cursor-pointer border border-[#DCD6CC] rounded-[8px] bg-white p-1.5"
                                    onchange="previewServiceHeroImage(this)"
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
                                    name="hero_image"
                                    value="{{ old('hero_image', $heroExistingImage) }}"
                                    placeholder="/servicehero.png or https://..."
                                    class="w-full px-3.5 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HERO BUTTONS -->
                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Primary CTA Button Text
                        </label>
                        <input
                            type="text"
                            name="hero_button_text"
                            value="{{ old('hero_button_text', $hero['buttonText'] ?? ($isToolCreate ? '' : 'BOOK STRATEGY SESSION')) }}"
                            placeholder="{{ $isToolCreate ? 'Optional primary button text' : '' }}"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Primary CTA Link / Trigger
                        </label>
                        <input
                            type="text"
                            name="hero_button_url"
                            value="{{ old('hero_button_url', $hero['buttonUrl'] ?? ($isToolCreate ? '' : '#booking-modal')) }}"
                            placeholder="{{ $isToolCreate ? 'Optional e.g. #booking-modal' : '' }}"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Secondary Button Text
                        </label>
                        <input
                            type="text"
                            name="hero_secondary_button_text"
                            value="{{ old('hero_secondary_button_text', $hero['secondaryButtonText'] ?? ($isToolCreate ? '' : ($cfg['defaultSecondaryText'] ?? 'EXPLORE SERVICES'))) }}"
                            placeholder="{{ $isToolCreate ? 'Optional secondary button text' : '' }}"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Secondary Button Link
                        </label>
                        <input
                            type="text"
                            name="hero_secondary_button_url"
                            value="{{ old('hero_secondary_button_url', $hero['secondaryButtonUrl'] ?? ($isToolCreate ? '' : ($cfg['defaultSecondaryUrl'] ?? '/services'))) }}"
                            placeholder="{{ $isToolCreate ? 'Optional e.g. /tools' : '' }}"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                </div>

                <!-- Tab Footer Navigation -->
                <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DC]">
                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-identity')"
                        class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back: Service Identity</span>
                    </button>

                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-content')"
                        class="px-5 py-2 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#F3EAD9] font-medium text-xs border border-[#EADBCA] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <span>Next: Content Editor</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 3: IN-DEPTH CONTENT EDITOR (SUMMERNOTE WYSIWYG) -->
            <!-- ===================================================== -->
            <div id="tab-svc-content" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#3</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">In-Depth Content Editor</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Comprehensive rich-text article editor with inline images, headers, lists, and formatted tables.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer" title="Toggle Content Editor section visibility on live page">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="content_is_visible" value="0">
                            <input type="checkbox" name="content_is_visible" value="1" {{ ($contentBlock['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
                    </label>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Content Section Main Heading
                        </label>
                        <input
                            type="text"
                            name="content_title"
                            value="{{ old('content_title', $contentBlock['title'] ?? ($contentBlock['heading'] ?? ($isToolCreate ? '' : 'Overview & Strategic Methodology'))) }}"
                            placeholder="e.g. Overview & Strategic Methodology"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>

                    <div class="admin-form-col-6">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Content Section Subtitle / Category
                        </label>
                        <input
                            type="text"
                            name="content_subtitle"
                            value="{{ old('content_subtitle', $contentBlock['subtitle'] ?? ($isToolCreate ? '' : 'IN-DEPTH ADVISORY SCOPE')) }}"
                            placeholder="e.g. IN-DEPTH ADVISORY SCOPE"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider">
                            Full Service Content &amp; Details <span class="text-red-500">*</span>
                        </label>
                        <span class="text-[11px] text-[#9E7B3B] font-medium bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">
                            WYSIWYG • Drag &amp; Drop Image Upload &amp; Resizing Enabled
                        </span>
                    </div>
                    <textarea
                        id="serviceSummernoteEditor"
                        name="content_body"
                        class="summernote-field"
                    >{{ old('content_body', $contentBlock['body'] ?? '') }}</textarea>
                    <p class="text-[11px] text-[#8C877F] mt-1.5">
                        Drag and drop images directly into the text editor, resize with corner handles, or insert tables, lists, and formatted quotes.
                    </p>
                </div>

                <!-- Tab Footer Navigation -->
                <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DC]">
                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-hero')"
                        class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back: Hero Section</span>
                    </button>

                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-faqs')"
                        class="px-5 py-2 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#F3EAD9] font-medium text-xs border border-[#EADBCA] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <span>Next: FAQs Accordion</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 3B: SERVICE DETAIL SECTIONS                     -->
            <!-- ===================================================== -->
            @php
                $svcSections = is_array($contentBlock['sections'] ?? null) ? $contentBlock['sections'] : [];
                $procSec = $svcSections['process'] ?? [];
                $procItems = !empty($procSec['items']) ? $procSec['items'] : ($isToolCreate ? [
                    ['step' => '01', 'title' => '', 'text' => ''],
                    ['step' => '02', 'title' => '', 'text' => ''],
                    ['step' => '03', 'title' => '', 'text' => ''],
                    ['step' => '04', 'title' => '', 'text' => ''],
                ] : [
                    ['step' => '01', 'title' => 'Consultation', 'text' => 'We understand your budget, purpose and preferred locations.'],
                    ['step' => '02', 'title' => 'Strategy & Search', 'text' => 'We shortlist verified options that match your criteria.'],
                    ['step' => '03', 'title' => 'Due Diligence', 'text' => 'We check title, developer track record and true market value.'],
                    ['step' => '04', 'title' => 'Execution & Handover', 'text' => 'We coordinate documentation, terms and ongoing support.'],
                ]);
                $covSec = $svcSections['coverage'] ?? [];
                $covItems = !empty($covSec['items']) ? $covSec['items'] : ($isToolCreate ? [
                    ['title' => '', 'text' => ''],
                    ['title' => '', 'text' => ''],
                    ['title' => '', 'text' => ''],
                    ['title' => '', 'text' => ''],
                ] : [
                    ['title' => 'Strategic Advisory', 'text' => 'Finding and securing the right solution at the right terms.'],
                    ['title' => 'Documentation & Filing', 'text' => 'Preparing and verifying every legal and regulatory paper.'],
                    ['title' => 'Coordination & Liaison', 'text' => 'Direct representation with authorities, developers and banks.'],
                    ['title' => 'Due Diligence', 'text' => 'Verifying title, ownership and compliance before you commit.'],
                ]);
                $trSec = $svcSections['trust'] ?? [];
                $trStats = !empty($trSec['stats']) ? $trSec['stats'] : ($isToolCreate ? [
                    ['figure' => '', 'label' => ''],
                    ['figure' => '', 'label' => ''],
                    ['figure' => '', 'label' => ''],
                ] : [
                    ['figure' => '250+', 'label' => 'Properties Advised'],
                    ['figure' => '98%', 'label' => 'Client Satisfaction'],
                    ['figure' => '12+', 'label' => 'Combined Experience'],
                ]);
                $trImg = trim((string) ($trSec['image'] ?? ''));
                $pilSec = $svcSections['pillars'] ?? [];
                $defaultPilItems = $isToolCreate ? [
                    ['title' => '', 'text' => ''],
                    ['title' => '', 'text' => ''],
                    ['title' => '', 'text' => ''],
                ] : [
                    ['title' => 'No Sales Pressure', 'text' => 'We advise, we don’t push'],
                    ['title' => 'Verified Options Only', 'text' => 'Every detail is checked'],
                    ['title' => 'Ongoing Support', 'text' => 'We stay with you post-completion'],
                ];
                $rawPilItems = !empty($pilSec['items']) && is_array($pilSec['items']) ? array_values($pilSec['items']) : [];
                $pilItems = [];
                for ($pi = 0; $pi < 3; $pi++) {
                    $pilItems[] = $rawPilItems[$pi] ?? $defaultPilItems[$pi];
                }
                $banSec = $svcSections['banner'] ?? [];
            @endphp
            <!-- PANEL 3: OUR PROCESS (4 STEP CARDS) -->
            <div id="tab-svc-process" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">#3. Our Process (4 Step Cards)</h3>
                        <p class="text-xs text-[#8C877F] mt-1">Edit the 4 numbered process steps shown right below the Hero section.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="sections[process][is_visible]" value="0">
                            <input type="checkbox" name="sections[process][is_visible]" value="1" {{ ($procSec['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="sections[process][eyebrow]" value="{{ $procSec['eyebrow'] ?? ($isToolCreate ? '' : 'How We Help') }}" placeholder="Eyebrow" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">
                    <input type="text" name="sections[process][heading]" value="{{ $procSec['heading'] ?? ($isToolCreate ? '' : ('Our ' . ($page->title ?? 'Service') . ' Process')) }}" placeholder="Heading" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold">
                    <input type="text" name="sections[process][subtitle]" value="{{ $procSec['subtitle'] ?? ($isToolCreate ? '' : 'A clear, structured path from your first enquiry to keys in hand and beyond.') }}" placeholder="Subtitle" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($procItems as $pIdx => $pIt)
                        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 space-y-2.5">
                            <div class="flex items-center gap-2">
                                <input type="text" name="sections[process][items][{{ $pIdx }}][step]" value="{{ $pIt['step'] ?? sprintf('%02d', $pIdx + 1) }}" class="w-14 px-2 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs font-mono text-center">
                                <input type="text" name="sections[process][items][{{ $pIdx }}][title]" value="{{ $pIt['title'] ?? '' }}" placeholder="Step Title" class="flex-1 px-3 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs font-semibold">
                            </div>
                            <input type="text" name="sections[process][items][{{ $pIdx }}][text]" value="{{ $pIt['text'] ?? '' }}" placeholder="Step Description" class="w-full px-3 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- PANEL 4: WHAT WE COVER (4 SCOPE CARDS) -->
            <div id="tab-svc-coverage" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">#4. What We Cover (4 Cards)</h3>
                        <p class="text-xs text-[#8C877F] mt-1">Edit the 4 service scope cards displayed in the What We Cover section.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="sections[coverage][is_visible]" value="0">
                            <input type="checkbox" name="sections[coverage][is_visible]" value="1" {{ ($covSec['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="sections[coverage][eyebrow]" value="{{ $covSec['eyebrow'] ?? ($isToolCreate ? '' : 'What We Cover') }}" placeholder="Eyebrow" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">
                    <input type="text" name="sections[coverage][heading]" value="{{ $covSec['heading'] ?? ($isToolCreate ? '' : ('Our ' . ($page->title ?? 'Service') . ' Services')) }}" placeholder="Heading" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold">
                    <input type="text" name="sections[coverage][subtitle]" value="{{ $covSec['subtitle'] ?? ($isToolCreate ? '' : 'Independent advice and structured execution at every stage.') }}" placeholder="Subtitle" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($covItems as $cIdx => $cIt)
                        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 space-y-2.5">
                            <input type="text" name="sections[coverage][items][{{ $cIdx }}][title]" value="{{ $cIt['title'] ?? '' }}" placeholder="Card Title" class="w-full px-3 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs font-semibold">
                            <input type="text" name="sections[coverage][items][{{ $cIdx }}][text]" value="{{ $cIt['text'] ?? '' }}" placeholder="Card Description" class="w-full px-3 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- PANEL 5: WHY PROPERTY OWNERS TRUST US -->
            <div id="tab-svc-trust" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">#5. Why Property Owners Trust Us</h3>
                        <p class="text-xs text-[#8C877F] mt-1">Edit the split stats section, copy, CTA button, and right-side showcase image.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="sections[trust][is_visible]" value="0">
                            <input type="checkbox" name="sections[trust][is_visible]" value="1" {{ ($trSec['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="sections[trust][eyebrow]" value="{{ $trSec['eyebrow'] ?? ($isToolCreate ? '' : 'Why Property Owners Trust Us') }}" placeholder="Eyebrow" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">
                    <input type="text" name="sections[trust][buttonText]" value="{{ $trSec['buttonText'] ?? ($isToolCreate ? '' : 'Book Strategy Session') }}" placeholder="Button Text" class="px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">
                </div>
                <input type="text" name="sections[trust][heading]" value="{{ $trSec['heading'] ?? ($isToolCreate ? '' : 'Every recommendation is independent, never commission driven.') }}" placeholder="Heading" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs font-semibold">
                <textarea name="sections[trust][body]" rows="3" placeholder="Body description" class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs">{{ $trSec['body'] ?? ($isToolCreate ? '' : 'We don’t work for a developer or a listing — we work for you. Every option we bring you has been checked against the market, not just the brochure.') }}</textarea>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 bg-[#FAF8F5] p-4 rounded-[8px] border border-[#E8E4DC]">
                    <div class="w-24 h-16 rounded border border-[#DCD6CC] bg-white overflow-hidden shrink-0 flex items-center justify-center">
                        @if($trImg !== '')
                            <img src="{{ str_starts_with($trImg, 'http') ? $trImg : asset(ltrim($trImg, '/')) }}" alt="Trust Image" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] text-[#8C877F]">No Img</span>
                        @endif
                    </div>
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                        <input type="file" name="trust_image_file" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded p-1.5 bg-white">
                        <input type="text" name="sections[trust][image]" value="{{ $trImg }}" placeholder="Or paste image path/URL (leave empty for placeholder)" class="w-full px-2.5 py-1.5 rounded border border-[#DCD6CC] text-xs font-mono bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($trStats as $sIdx => $st)
                        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-3 space-y-2">
                            <input type="text" name="sections[trust][stats][{{ $sIdx }}][figure]" value="{{ $st['figure'] ?? '' }}" placeholder="250+" class="w-full px-2.5 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs font-bold">
                            <input type="text" name="sections[trust][stats][{{ $sIdx }}][label]" value="{{ $st['label'] ?? '' }}" placeholder="Properties Advised" class="w-full px-2.5 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- PANEL 6: TRUST PILLARS & GOLD CONSULTATION BANNER -->
            <div id="tab-svc-pillars" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">#6. Trust Pillars &amp; Gold Consultation Banner</h3>
                        <p class="text-xs text-[#8C877F] mt-1">Edit the 3 trust pillars strip and the full-width gold consultation banner.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="sections[pillars][is_visible]" value="0">
                            <input type="checkbox" name="sections[pillars][is_visible]" value="1" {{ ($pilSec['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($pilItems as $pilIdx => $pil)
                        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 space-y-2">
                            <input type="text" name="sections[pillars][items][{{ $pilIdx }}][title]" value="{{ $pil['title'] ?? '' }}" placeholder="Pillar Title" class="w-full px-2.5 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs font-semibold">
                            <input type="text" name="sections[pillars][items][{{ $pilIdx }}][text]" value="{{ $pil['text'] ?? '' }}" placeholder="Pillar Subtitle" class="w-full px-2.5 py-1.5 rounded bg-white border border-[#DCD6CC] text-xs">
                        </div>
                    @endforeach
                </div>
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#9E7B3B]">Gold Consultation Banner</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <input type="text" name="sections[banner][heading]" value="{{ $banSec['heading'] ?? ($isToolCreate ? '' : 'Ready to make your next property move?') }}" placeholder="Banner Heading" class="px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-semibold">
                        <input type="text" name="sections[banner][subtitle]" value="{{ $banSec['subtitle'] ?? ($isToolCreate ? '' : 'Book a one-on-one strategy session with our advisory team.') }}" placeholder="Banner Subtitle" class="px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs">
                        <input type="text" name="sections[banner][buttonText]" value="{{ $banSec['buttonText'] ?? ($isToolCreate ? '' : 'Book Strategy Session') }}" placeholder="Banner Button" class="px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs">
                    </div>
                    @php $banImg = trim((string) ($banSec['image'] ?? '')); @endphp
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 bg-white p-3 rounded-[6px] border border-[#E8E4DC]">
                        <div class="w-24 h-14 rounded border border-[#DCD6CC] bg-[#9E8250]/20 overflow-hidden shrink-0 flex items-center justify-center">
                            @if($banImg !== '')
                                <img src="{{ str_starts_with($banImg, 'http') ? $banImg : asset(ltrim($banImg, '/')) }}" alt="Banner Bg" class="w-full h-full object-cover">
                            @else
                                <span class="text-[10px] text-[#8C877F]">No Img</span>
                            @endif
                        </div>
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                            <input type="file" name="banner_image_file" accept="image/*" class="w-full text-xs text-[#4B4845] border border-[#DCD6CC] rounded p-1 bg-[#FAF8F5]">
                            <input type="text" name="sections[banner][image]" value="{{ $banImg }}" placeholder="Banner background image path/URL" class="w-full px-2.5 py-1.5 rounded border border-[#DCD6CC] text-xs font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 4: FREQUENTLY ASKED QUESTIONS (FAQS)             -->
            <!-- ===================================================== -->
            <div id="tab-svc-faqs" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#4</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Frequently Asked Questions (FAQs)</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Add, edit, and organize page-specific FAQ accordion questions and in-depth answers for this service.</p>
                    </div>
                    <label class="fs-toggle-wrap cursor-pointer" title="Toggle FAQ section visibility on live service page">
                        <span class="fs-toggle-switch">
                            <input type="hidden" name="faq_is_visible" value="0">
                            <input type="checkbox" name="faq_is_visible" value="1" {{ ($faq['is_visible'] ?? true) ? 'checked' : '' }}>
                            <span class="fs-toggle-slider"></span>
                        </span>
                        <span class="text-xs font-medium text-[#4B4845]">Visible on Page</span>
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
                            value="{{ old('faq_subtitle', $faq['subtitle'] ?? 'SERVICE INQUIRIES & DETAILS') }}"
                            placeholder="e.g. SERVICE INQUIRIES & DETAILS"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >
                    </div>
                </div>

                <!-- FAQs CRUD Repeater -->
                <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-3">
                        <div>
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Service FAQ Questions &amp; Answers</h4>
                            <p class="text-[11px] text-[#8C877F] mt-0.5">Build a curated list of questions addressing client needs for this service discipline.</p>
                        </div>
                        <button
                            type="button"
                            onclick="addServiceFaqItem()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#BFA16A] hover:text-white border border-[#EADBCA] text-xs font-semibold transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Add FAQ Item</span>
                        </button>
                    </div>

                    <div id="service-faq-items-list" class="space-y-4">
                        @php
                            $svcFaqs = $faq['items'] ?? [];
                        @endphp
                        @forelse($svcFaqs as $sIdx => $sItem)
                            <div class="service-faq-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative" data-index="{{ $sIdx }}">
                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="service-faq-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Question #{{ $sIdx + 1 }}</span>
                                    </div>
                                    <button
                                        type="button"
                                        onclick="removeServiceFaqItem(this)"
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
                                        name="faq_items[{{ $sIdx }}][question]"
                                        value="{{ $sItem['question'] ?? $sItem['title'] ?? '' }}"
                                        placeholder="e.g. How long does the advisory process take?"
                                        required
                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-sm font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Answer *</label>
                                    <textarea
                                        name="faq_items[{{ $sIdx }}][answer]"
                                        rows="3"
                                        placeholder="Comprehensive answer..."
                                        required
                                        class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                                    >{{ $sItem['answer'] ?? $sItem['text'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @empty
                            <div class="service-faq-empty text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                                <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-xs font-medium">No FAQ items yet. Click "Add FAQ Item" above to create one.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tab Footer Navigation -->
                <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DC]">
                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-content')"
                        class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back: Content Editor</span>
                    </button>

                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-seo')"
                        class="px-5 py-2 rounded-[6px] bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#F3EAD9] font-medium text-xs border border-[#EADBCA] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <span>Next: SEO &amp; Metadata</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ===================================================== -->
            <!-- PANEL 5: SEO & METADATA                               -->
            <!-- ===================================================== -->
            <div id="tab-svc-seo" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#5</span>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">SEO &amp; Search Engine Optimization</h3>
                        </div>
                        <p class="text-xs text-[#8C877F]">Customize how this service detail page appears in Google search results and social share previews.</p>
                    </div>
                    <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2.5 py-1 rounded border border-[#EADBCA]">SEO Tags</span>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-12">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Meta Title
                        </label>
                        <input
                            type="text"
                            name="meta_title"
                            value="{{ old('meta_title', $page->meta_title) }}"
                            placeholder="{{ ($page->title ?: 'Service') }} | FS Real Estate Advisory Dubai"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                        <p class="text-[11px] text-[#8C877F] mt-1">Recommended length: 50-60 characters.</p>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-12">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Meta Description
                        </label>
                        <textarea
                            name="meta_description"
                            rows="2"
                            placeholder="Brief description for search engines (150-160 characters)..."
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        >{{ old('meta_description', $page->meta_description) }}</textarea>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-col-12">
                        <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">
                            Meta Keywords
                        </label>
                        <input
                            type="text"
                            name="meta_keywords"
                            value="{{ old('meta_keywords', $page->meta_keywords) }}"
                            placeholder="dubai real estate, property advisory, investment, uae"
                            class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                        />
                    </div>
                </div>

                <!-- Tab Footer Navigation -->
                <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DC]">
                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-faqs')"
                        class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back: FAQs Accordion</span>
                    </button>

                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-global-sections')"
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
            <div id="tab-svc-global-sections" class="svc-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                @include('admin.global_sections.selector_tab', ['pageSelectedSections' => $page->global_sections ?? []])

                <!-- Tab Footer Navigation -->
                <div class="flex items-center justify-between pt-4 border-t border-[#E8E4DC]">
                    <button
                        type="button"
                        onclick="switchServiceTab('tab-svc-seo')"
                        class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back: SEO &amp; Metadata</span>
                    </button>

                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-2"
                        style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $isEdit ? 'Save Changes' : 'Publish Service' }}</span>
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- Bottom Submit Bar -->
    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E8E4DC]">
        <a href="{{ route($eRoute . '.index') }}" class="px-5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition">
            Cancel
        </a>
        <button type="submit" class="px-8 py-3 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ $isEdit ? 'Save Changes' : 'Create ' . $eLabel . ' Page' }}</span>
        </button>
    </div>

</form>

<script>
    // Live preview for hero image upload
    function previewServiceHeroImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('serviceHeroPreviewImg');
                if (preview) {
                    preview.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Auto generate clean URL slug if slug hasn't been manually edited
    let slugManuallyEdited = {{ $isEdit ? 'true' : 'false' }};
    const slugInput = document.getElementById('serviceSlugInput');
    if (slugInput) {
        slugInput.addEventListener('input', function() {
            slugManuallyEdited = true;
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
    }

    // Switch between vertical tabs smoothly
    function switchServiceTab(tabId) {
        const activeTabInput = document.getElementById('active_tab_input');
        if (activeTabInput) activeTabInput.value = tabId;

        // Hide all tab panels
        document.querySelectorAll('.svc-tab-panel').forEach(function(panel) {
            panel.classList.add('hidden');
        });

        // Show active panel
        const activePanel = document.getElementById(tabId);
        if (activePanel) {
            activePanel.classList.remove('hidden');

            // Refresh Summernote layout if switching to content tab
            if (tabId === 'tab-svc-content') {
                initServiceSummernote();
            }
        }

        // Reset all tab buttons
        document.querySelectorAll('.svc-tab-btn').forEach(function(btn) {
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
            switchServiceTab(savedTab);
        }
    });

    // Initialize Summernote WYSIWYG Editor with Media Upload & Image Resizing
    function initServiceSummernote() {
        const $editor = $('#serviceSummernoteEditor');
        if (!$editor.length || $editor.data('summernote-ready')) return;

        $editor.summernote({
            placeholder: 'Write the complete service description, benefits, client process, deliverables, and case highlights here...',
            tabsize: 2,
            height: 380,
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
                        uploadSummernoteServiceImage(files[i], $(this));
                    }
                }
            }
        });

        $editor.data('summernote-ready', true);
    }

    $(document).ready(function() {
        // Initialize summernote immediately
        initServiceSummernote();

        $('form').on('submit', function() {
            const $ed = $('#serviceSummernoteEditor');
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

    function uploadSummernoteServiceImage(file, editor) {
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

    function addServiceFaqItem() {
        const container = document.getElementById('service-faq-items-list');
        if (!container) return;
        const emptyState = container.querySelector('.service-faq-empty');
        if (emptyState) emptyState.remove();

        const existingRows = container.querySelectorAll('.service-faq-row');
        const newIndex = existingRows.length;
        const itemNumber = newIndex + 1;

        const row = document.createElement('div');
        row.className = 'service-faq-row bg-white border border-[#E8E4DC] rounded-[8px] p-4 space-y-3 shadow-xs hover:border-[#BFA16A] transition relative';
        row.setAttribute('data-index', newIndex);
        row.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                <div class="flex items-center gap-2">
                    <span class="service-faq-badge text-xs font-bold text-[#9E7B3B] uppercase tracking-wider">Question #${itemNumber}</span>
                </div>
                <button
                    type="button"
                    onclick="removeServiceFaqItem(this)"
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
                    placeholder="Comprehensive answer..."
                    required
                    class="w-full px-3 py-2 rounded-[6px] bg-[#FAF8F5] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]"
                ></textarea>
            </div>
        `;
        container.appendChild(row);
    }

    function removeServiceFaqItem(btn) {
        const row = btn.closest('.service-faq-row');
        const container = row.parentElement;
        row.remove();

        const rows = container.querySelectorAll('.service-faq-row');
        rows.forEach((r, idx) => {
            r.setAttribute('data-index', idx);
            const badge = r.querySelector('.service-faq-badge');
            if (badge) badge.textContent = 'Question #' + (idx + 1);
            r.querySelectorAll('input, textarea').forEach(input => {
                input.name = input.name.replace(/\[\d+\]/, `[${idx}]`);
            });
        });

        if (rows.length === 0) {
            container.innerHTML = `
                <div class="service-faq-empty text-center py-8 text-[#8C877F] bg-white rounded-[8px] border border-dashed border-[#DCD6CC]">
                    <svg class="w-8 h-8 mx-auto text-[#BFA16A]/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs font-medium">No FAQ items yet. Click "Add FAQ Item" above to create one.</p>
                </div>
            `;
        }
    }
</script>

@endsection
