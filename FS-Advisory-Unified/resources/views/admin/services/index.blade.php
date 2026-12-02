@extends('admin.layout')

@section('title', 'Services Management')
@section('header_title', 'Services Page Management')

@section('content')
<div class="space-y-6">

    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">Services CMS</span>
                <span class="text-xs text-[#8C877F] font-mono">/services</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">Manage Services Sections &amp; Offerings</h2>
        </div>

            <a href="{{ route('admin.services.pages.index') }}" class="px-4 py-2 rounded-[6px] border border-[#BFA16A] bg-[#FAF5EC] text-xs font-semibold text-[#9E7B3B] hover:bg-[#F5EFE3] transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Dynamic Detail Pages</span>
            </a>

            <a href="{{ url('/services') }}" target="_blank" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5">
                <span>View Live /services</span>
                <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>

            <button type="submit" form="services-form" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save Services Changes
            </button>
        </div>
    </div>

    @php
        $hero = $heroBlock->content ?? [];
        $disciplines = $disciplinesBlock->content ?? [];

        $defaultServices = [
            [
                'number' => '01',
                'title' => 'Property Advisory',
                'description' => 'Independent advisory for buying, investing and building a resilient property portfolio.',
            ],
            [
                'number' => '02',
                'title' => 'Property Management',
                'description' => 'End-to-end management for residential and investment properties, handled with care.',
            ],
            [
                'number' => '03',
                'title' => 'Golden Visa & Immigration',
                'description' => 'Streamlined UAE residency via property investment, corporate setup, or retirement.',
            ],
            [
                'number' => '04',
                'title' => 'Corporate & Banking',
                'description' => 'Company formation, mainland and free zone setup, corporate and personal banking support.',
            ],
            [
                'number' => '05',
                'title' => 'Legal & Conveyancing',
                'description' => 'Expert contract drafting, title registration, dispute resolution, and cross-border structuring.',
            ],
            [
                'number' => '06',
                'title' => 'Currency & Wealth Solutions',
                'description' => 'Competitive FX transfer corridors, escrow handling, and institutional custody partnerships.',
            ],
        ];

        $servicesList = !empty($disciplines['items']) && is_array($disciplines['items']) ? $disciplines['items'] : $defaultServices;
    @endphp

    <form id="services-form" action="{{ route('admin.services.update') }}" method="POST">
        @csrf

        <!-- Vertical Tabs Flex Layout -->
        <div class="admin-tabs-layout">
            
            <!-- LEFT VERTICAL TABS (290px Fixed) -->
            <div class="admin-tabs-left bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
                <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Services Sections</h3>
                        <p class="text-[11px] text-[#8C877F] mt-0.5">Select section to customize</p>
                    </div>
                    <span class="text-[11px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">
                        3 Sections
                    </span>
                </div>

                <div class="p-2 space-y-1">
                    <!-- Tab 1: Hero Banner -->
                    <button
                        type="button"
                        onclick="switchServicesTab('tab-serv-hero')"
                        id="btn-tab-serv-hero"
                        class="serv-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between bg-[#FAF5EC] text-[#9E7B3B] font-semibold border-l-4 border-[#BFA16A] shadow-xs cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-[6px] bg-white border border-[#EADBCA] flex items-center justify-center text-[11px] font-mono font-bold text-[#9E7B3B]">
                                #1
                            </span>
                            <div>
                                <span class="text-xs font-semibold block text-[#1C1B1A]">Hero Banner</span>
                                <span class="text-[10px] text-[#8C877F] block">Top luxury image &amp; triggers</span>
                            </div>
                        </div>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#BFA16A]"></span>
                    </button>

                    <!-- Tab 2: Disciplines Header -->
                    <button
                        type="button"
                        onclick="switchServicesTab('tab-serv-header')"
                        id="btn-tab-serv-header"
                        class="serv-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between hover:bg-[#FAF8F5] text-[#4B4845] border-l-4 border-transparent cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] flex items-center justify-center text-[11px] font-mono font-bold text-[#8C877F]">
                                #2
                            </span>
                            <div>
                                <span class="text-xs font-medium block text-[#1C1B1A]">Disciplines Header</span>
                                <span class="text-[10px] text-[#8C877F] block">Headlines &amp; inline CTA</span>
                            </div>
                        </div>
                    </button>

                    <!-- Tab 3: 6 Service Offerings -->
                    <button
                        type="button"
                        onclick="switchServicesTab('tab-serv-cards')"
                        id="btn-tab-serv-cards"
                        class="serv-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between hover:bg-[#FAF8F5] text-[#4B4845] border-l-4 border-transparent cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] flex items-center justify-center text-[11px] font-mono font-bold text-[#8C877F]">
                                #3
                            </span>
                            <div>
                                <span class="text-xs font-medium block text-[#1C1B1A]">6 Core Offerings</span>
                                <span class="text-[10px] text-[#8C877F] block">Individual service cards</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#FAF5EC] text-[#9E7B3B] font-semibold">6</span>
                    </button>
                </div>
            </div>

            <!-- RIGHT TAB PANELS (Fluid Remaining Width) -->
            <div class="admin-tabs-right">

                <!-- PANEL 1: HERO SECTION -->
                <div id="tab-serv-hero" class="serv-tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                    <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Services Hero Section</h3>
                            <p class="text-xs text-[#6F6B64] mt-0.5">Top split hero banner with luxury image blend and booking triggers.</p>
                        </div>
                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">Hero Banner</span>
                    </div>

                    <div>
                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Hero Headline (HTML / Multi-line)</label>
                                <textarea name="hero[title]" rows="3" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">{{ old('hero.title', $hero['title'] ?? 'COMPREHENSIVE SERVICES, BEYOND REAL ESTATE') }}</textarea>
                                <p class="text-[11px] text-gray-400 mt-1">Default: "COMPREHENSIVE SERVICES, BEYOND REAL ESTATE".</p>
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Hero Paragraph / Body Copy</label>
                                <textarea name="hero[body]" rows="3" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">{{ old('hero.body', $hero['body'] ?? 'From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.') }}</textarea>
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-6">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Primary Button Text (Modal Trigger)</label>
                                <input type="text" name="hero[buttonText]" value="{{ old('hero.buttonText', $hero['buttonText'] ?? 'BOOK STRATEGY SESSION') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>

                            <div class="admin-form-col-6">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Secondary Button Text (Anchor Link)</label>
                                <input type="text" name="hero[secondaryButtonText]" value="{{ old('hero.secondaryButtonText', $hero['secondaryButtonText'] ?? 'VIEW OUR SERVICES') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Hero Background Image Path</label>
                                <input type="text" name="hero[image_url]" value="{{ old('hero.image_url', $hero['images'][0]['url'] ?? 'servicehero.png') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                                <p class="text-[11px] text-gray-500 mt-1">Relative to public directory, e.g. <code>servicehero.png</code>.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PANEL 2: DISCIPLINES SECTION HEADER -->
                <div id="tab-serv-header" class="serv-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                    <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Disciplines Section Header</h3>
                            <p class="text-xs text-[#6F6B64] mt-0.5">Section headlines, subtitle, and inline action button.</p>
                        </div>
                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">Header Copy</span>
                    </div>

                    <div>
                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Section Main Heading</label>
                                <input type="text" name="disciplines[title]" value="{{ old('disciplines.title', $disciplines['title'] ?? 'Every service your investment in the UAE will ever need, under one advisory') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Section Subtitle</label>
                                <input type="text" name="disciplines[subtitle]" value="{{ old('disciplines.subtitle', $disciplines['subtitle'] ?? 'Six disciplines, one point of contact nothing gets missed.') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Inline Button Label</label>
                                <input type="text" name="disciplines[buttonText]" value="{{ old('disciplines.buttonText', $disciplines['buttonText'] ?? 'View All Services') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PANEL 3: 6 INDIVIDUAL DISCIPLINES / SERVICES CARDS -->
                <div id="tab-serv-cards" class="serv-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                    <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Six Core Service Offerings</h3>
                            <p class="text-xs text-[#6F6B64] mt-0.5">Customize the card number, discipline title, and description for each offering.</p>
                        </div>
                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">Offerings</span>
                    </div>

                    <div class="admin-form-row">
                        @foreach(range(0, 5) as $i)
                            @php
                                $item = $servicesList[$i] ?? ($defaultServices[$i] ?? []);
                                $num = $item['number'] ?? sprintf('%02d', $i + 1);
                                $title = $item['title'] ?? '';
                                $desc = $item['description'] ?? '';
                            @endphp
                            <div class="admin-form-col-6 bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-5 space-y-4 hover:border-[#BFA16A] transition">
                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                    <span class="text-xs font-semibold text-[#9E7B3B] uppercase tracking-wider">Discipline #{{ $i + 1 }}</span>
                                    <input type="text" name="disciplines[items][{{ $i }}][number]" value="{{ old("disciplines.items.{$i}.number", $num) }}" class="w-16 px-2 py-1 rounded bg-white border border-[#DCD6CC] text-xs text-center font-cinzel font-bold text-[#1C1B1A]" />
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Service Title</label>
                                    <input type="text" name="disciplines[items][{{ $i }}][title]" value="{{ old("disciplines.items.{$i}.title", $title) }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Description</label>
                                    <textarea name="disciplines[items][{{ $i }}][description]" rows="3" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#4B4845] focus:outline-none focus:border-[#BFA16A]">{{ old("disciplines.items.{$i}.description", $desc) }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

        <div class="flex justify-end pt-6 pb-12">
            <button type="submit" class="px-8 py-3 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save All Services Changes
            </button>
        </div>

    </form>

</div>

<script>
    function switchServicesTab(tabId) {
        document.querySelectorAll('.serv-tab-panel').forEach(function(panel) {
            panel.classList.add('hidden');
        });

        const activePanel = document.getElementById(tabId);
        if (activePanel) {
            activePanel.classList.remove('hidden');
        }

        document.querySelectorAll('.serv-tab-btn').forEach(function(btn) {
            btn.classList.remove('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'font-semibold', 'border-l-4', 'border-[#BFA16A]', 'shadow-xs');
            btn.classList.add('text-[#4B4845]', 'border-l-4', 'border-transparent');
        });

        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-[#4B4845]', 'border-transparent');
            activeBtn.classList.add('bg-[#FAF5EC]', 'text-[#9E7B3B]', 'font-semibold', 'border-l-4', 'border-[#BFA16A]', 'shadow-xs');
        }
    }
</script>

@endsection
