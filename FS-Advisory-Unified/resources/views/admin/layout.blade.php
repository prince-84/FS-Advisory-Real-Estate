<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Console') | FS Real Estate Advisory</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS / App Asset -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery (Required for Summernote) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Summernote Lite (Bootstrap-independent WYSIWYG Editor) -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <style>
        .font-cinzel { font-family: 'Cinzel', serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }

        /* Summernote Luxury Custom Styling */
        .note-editor.note-frame {
            border: 1px solid #DCD6CC !important;
            border-radius: 8px !important;
            background-color: #FFFFFF !important;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .note-editor.note-frame .note-toolbar {
            background-color: #FAF8F5 !important;
            border-bottom: 1px solid #E8E4DC !important;
            padding: 8px 10px !important;
        }
        .note-editor.note-frame .note-statusbar {
            background-color: #FAF8F5 !important;
            border-top: 1px solid #E8E4DC !important;
        }
        .note-btn {
            background-color: #FFFFFF !important;
            border: 1px solid #DCD6CC !important;
            border-radius: 5px !important;
            color: #4B4845 !important;
            font-size: 12px !important;
            padding: 5px 9px !important;
            transition: all 0.15s ease !important;
        }
        .note-btn:hover, .note-btn.active {
            background-color: #FAF5EC !important;
            border-color: #BFA16A !important;
            color: #9E7B3B !important;
        }
        .note-editable {
            font-family: 'Inter', sans-serif !important;
            font-size: 14px !important;
            color: #1C1B1A !important;
            line-height: 1.75 !important;
            background-color: #FFFFFF !important;
            min-height: 240px;
        }
        .note-editable p {
            margin-bottom: 12px;
        }
        .note-editable h2 {
            font-size: 24px;
            font-weight: 600;
            margin-top: 18px;
            margin-bottom: 10px;
            color: #1C1B1A;
        }
        .note-editable h3 {
            font-size: 18px;
            font-weight: 600;
            margin-top: 16px;
            margin-bottom: 8px;
            color: #1C1B1A;
        }
        .note-editable img {
            border-radius: 6px;
            margin: 8px 0;
            cursor: pointer;
        }

        /* Summernote List & Bullets Styles (Fix for Tailwind CSS Preflight reset) */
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
        .note-editable blockquote,
        .note-editor .note-editable blockquote {
            border-left: 3px solid #BFA16A !important;
            padding-left: 1rem !important;
            margin: 12px 0 !important;
            color: #6E6C68 !important;
            font-style: italic !important;
        }

        /* Summernote Dropdown Menus */
        .note-dropdown-menu {
            min-width: 140px !important;
            padding: 6px 0 !important;
            background: #FFFFFF !important;
            border: 1px solid #DCD6CC !important;
            border-radius: 6px !important;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08) !important;
            z-index: 1050 !important;
        }
        .note-dropdown-item,
        .note-dropdown-menu a {
            display: block !important;
            padding: 6px 14px !important;
            font-size: 12px !important;
            color: #1C1B1A !important;
            text-decoration: none !important;
            cursor: pointer !important;
            transition: background 0.15s ease !important;
        }
        .note-dropdown-item:hover,
        .note-dropdown-menu a:hover {
            background-color: #FAF5EC !important;
            color: #9E7B3B !important;
        }
        /* Image Resizing Popover & Handles */
        .note-popover .popover-content {
            padding: 5px 8px !important;
            background-color: #1C1B1A !important;
            border-radius: 6px !important;
        }
        .note-popover .note-btn {
            background-color: #2C2A29 !important;
            border-color: #4B4845 !important;
            color: #FFFFFF !important;
        }
        .note-popover .note-btn:hover {
            background-color: #BFA16A !important;
            color: #FFFFFF !important;
        }
        .note-control-selection {
            border: 2px dashed #BFA16A !important;
        }
        .note-control-selection .note-control-handle {
            background-color: #BFA16A !important;
            border: 1px solid #FFFFFF !important;
        }

        /* Robust Core Layout Styles (Completely immune to missing build classes) */
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #F8F6F2;
            color: #1C1B1A;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .admin-layout-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background-color: #F8F6F2;
        }
        .admin-sidebar {
            width: 270px;
            min-width: 270px;
            max-width: 270px;
            background-color: #FFFFFF;
            border-right: 1px solid #E8E4DC;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            flex-shrink: 0;
            z-index: 40;
            box-shadow: 2px 0 16px rgba(0, 0, 0, 0.02);
        }
        .admin-main-container {
            flex: 1 1 0%;
            min-width: 0;
            display: flex;
            flex-direction: column;
            background-color: #F8F6F2;
        }
        .admin-top-bar {
            height: 64px;
            min-height: 64px;
            background-color: #FFFFFF;
            border-bottom: 1px solid #E8E4DC;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
        }
        .admin-content-body {
            flex: 1 1 auto;
            padding: 28px;
            max-width: 1400px;
            width: 100%;
        }

        /* Nav link active styles */
        .admin-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 500;
            color: #55514B;
            text-decoration: none;
            transition: all 0.15s ease;
            margin-bottom: 3px;
        }
        .admin-nav-item:hover {
            background-color: #FAF8F4;
            color: #1C1B1A;
        }
        .admin-nav-item.active {
            background-color: #FAF5EC;
            color: #9E7B3B;
            font-weight: 600;
            border-left: 3px solid #BFA16A;
        }

        /* Global Vertical Tabs & Form Row Layout */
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

        /* Mobile sidebar drawer */
        @media (max-width: 768px) {
            .admin-sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                transform: translateX(-100%);
                transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 50;
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.1);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .mobile-close-btn {
                display: block !important;
            }
            .admin-top-bar {
                padding: 0 16px;
            }
            .admin-content-body {
                padding: 16px;
            }
        }
        @media (min-width: 769px) {
            .mobile-close-btn {
                display: none !important;
            }
            .mobile-menu-trigger {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div id="mobile-backdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 z-40 bg-black/30 backdrop-blur-xs hidden transition-opacity"></div>

    <div class="admin-layout-wrapper">

        <!-- Proper Sidebar (Solid Sticky Flex Column, NEVER Overlays Desktop Content) -->
        <aside id="admin-sidebar" class="admin-sidebar">
            
            <div>
                <!-- Brand Header -->
                <div class="h-20 flex items-center justify-between px-6 border-b border-[#E8E4DC] bg-[#FAF8F5]">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-decoration-none">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#FAF5EC] to-[#EFE3CF] border border-[#DFCBB2] flex items-center justify-center flex-shrink-0 shadow-xs">
                            <img src="{{ asset('favicon.svg') }}" alt="FS Logo" class="h-6 w-auto">
                        </div>
                        <div class="min-w-0">
                            <span class="font-cinzel text-[13px] font-bold tracking-[0.16em] text-[#1C1B1A] block leading-tight truncate">FS ADVISORY</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="text-[9.5px] uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#F5EFE3] px-1.5 py-0.5 rounded border border-[#E8DCC9]">CMS Portal</span>
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            </div>
                        </div>
                    </a>

                    <!-- Close button (Mobile Only) -->
                    <button type="button" onclick="toggleAdminSidebar()" class="mobile-close-btn text-gray-400 hover:text-gray-700 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Navigation Modules -->
                <div class="px-4 py-5 overflow-y-auto max-h-[calc(100vh-210px)]">
                    <div class="text-[10px] font-semibold text-[#9E978C] tracking-[0.18em] uppercase px-3 mb-2">Core Modules</div>
                    <nav>
                        
                        <!-- 1. Dashboard -->
                        <a href="{{ route('admin.dashboard') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Dashboard Overview</span>
                            </div>
                        </a>

                        <!-- 2. Pages -->
                        <a href="{{ route('admin.pages.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.pages.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span>Pages</span>
                            </div>
                        </a>

                        <!-- 3. Dynamic Services Management CRUD -->
                        <a href="{{ route('admin.services.pages.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.services.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>Services</span>
                            </div>
                        </a>

                        <!-- 3b. Dynamic Tools Management CRUD -->
                        <a href="{{ route('admin.tools.pages.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.tools.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.tools.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Tools</span>
                            </div>
                        </a>

                        <!-- 3c. Dynamic Overseas Management CRUD -->
                        <a href="{{ route('admin.overseas.pages.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.overseas.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.overseas.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Overseas</span>
                            </div>
                        </a>

                        <!-- 4. Dedicated Insights Management CRUD -->
                        <a href="{{ route('admin.insights.pages.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.insights.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.insights.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                <span>Insights &amp; Articles</span>
                            </div>
                        </a>

                        <!-- 5. Client Reviews -->
                        <a href="{{ route('admin.reviews.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.reviews.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                <span>Reviews</span>
                            </div>
                        </a>

                        <!-- Footer -->
                        <a href="{{ route('admin.footer.index') }}"
                            class="admin-nav-item {{ request()->routeIs('admin.footer.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.footer.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                                <span>Footer</span>
                            </div>
                        </a>

                        <!-- Site Settings -->
                        <a href="{{ route('admin.settings.index') }}" 
                            class="admin-nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 {{ request()->routeIs('admin.settings.*') ? 'text-[#BFA16A]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Site Settings</span>
                            </div>
                        </a>

                    </nav>
                </div>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-[#E8E4DC] bg-[#FAF8F5] space-y-3">
                <!-- View Live Site Button -->
                <a href="{{ url('/') }}" target="_blank" 
                    class="flex items-center justify-between w-full px-3.5 py-2 text-xs rounded-[8px] bg-white border border-[#E2DBD0] text-[#423F3A] hover:bg-[#FAF6EE] hover:text-[#1C1B1A] transition shadow-2xs font-medium">
                    <span class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>View Live Site</span>
                    </span>
                    <span class="text-gray-400 font-mono text-[11px]">&rarr;</span>
                </a>

                <!-- User Profile -->
                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#C5A47E] to-[#E3D1B9] text-[#1C1B1A] flex items-center justify-center font-bold text-xs uppercase shadow-xs flex-shrink-0">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="leading-tight truncate">
                            <div class="text-xs font-semibold text-[#1C1B1A] truncate">{{ auth()->user()->name ?? 'Administrator' }}</div>
                            <div class="text-[10px] text-gray-500 truncate">{{ auth()->user()->email ?? 'admin@fsadvisory.ae' }}</div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}" class="flex-shrink-0">
                        @csrf
                        <button type="submit" title="Logout" class="text-gray-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main-container">
            <!-- Top App Bar -->
            <header class="admin-top-bar">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleAdminSidebar()" class="mobile-menu-trigger text-gray-600 hover:text-black p-2 rounded-lg hover:bg-gray-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-semibold font-playfair text-[#1C1B1A] leading-tight">@yield('header_title', 'Admin Dashboard')</h1>
                        <p class="text-[11px] text-[#8C877F] hidden sm:block">FS Real Estate Advisory Master Control Platform</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Zero-PM2 SSR Active</span>
                    </div>

                    <a href="{{ url('/') }}" target="_blank" class="px-3 py-1.5 text-xs text-[#6F6B64] hover:text-[#1C1B1A] border border-[#E0D9CE] hover:border-[#BFA16A] rounded-[6px] transition flex items-center gap-1.5 bg-white">
                        <span>Website</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </header>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mx-7 mt-6 p-4 rounded-[8px] bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="mx-7 mt-6 p-4 rounded-[8px] bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900">&times;</button>
                </div>
            @endif

            @if (session('info'))
                <div class="mx-7 mt-6 p-4 rounded-[8px] bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-blue-700 hover:text-blue-900">&times;</button>
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="mx-7 mt-6 p-4 rounded-[8px] bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs">
                    <div class="font-semibold mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Please review the errors below:</span>
                    </div>
                    <ul class="list-disc pl-6 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Body -->
            <main class="admin-content-body">
                @yield('content')
                @yield('admin_content')
            </main>
        </div>

    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('hidden');
        }

        // Global Summernote Sync on Form Submission & Button Click
        function fsGlobalSyncSummernote(scope) {
            if (!window.jQuery || !$.fn.summernote) return;
            const $root = scope ? $(scope) : $(document);
            $root.find('.summernote-editor, .summernote-field, #serviceSummernoteEditor, #insightSummernoteEditor, #pageSummernoteEditor, textarea[data-summernote-ready]').each(function() {
                const $t = $(this);
                try {
                    if ($t.data('summernote-ready') || $t.next().hasClass('note-editor')) {
                        const html = $t.summernote('code');
                        const temp = document.createElement('div');
                        temp.innerHTML = html;
                        const text = (temp.textContent || temp.innerText || '').trim();
                        const hasMedia = /<(img|iframe|video|audio|svg)/i.test(html);

                        if ($t.summernote('isEmpty') || (!hasMedia && text === '')) {
                            $t.val('');
                            if (this) this.value = '';
                        } else {
                            $t.val(html);
                            if (this) this.value = html;
                        }
                    }
                } catch (e) {
                    console.warn('Summernote sync error:', e);
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (window.jQuery) {
                $(document).on('submit', 'form', function() {
                    fsGlobalSyncSummernote(this);
                });
                $(document).on('click', 'button[type="submit"], input[type="submit"]', function() {
                    const form = this.closest('form');
                    fsGlobalSyncSummernote(form || document);
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
