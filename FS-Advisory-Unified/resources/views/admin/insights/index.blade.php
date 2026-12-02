@extends('admin.layout')

@section('title', 'Insights Management')
@section('header_title', 'Market Insights & Articles')

@section('content')
<div class="space-y-6">

    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-[10px] border border-[#E8E4DC] shadow-[0_2px_8px_rgba(0,0,0,0.02)] sticky top-20 z-20">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#E8DCC9]">Insights CMS</span>
                <span class="text-xs text-[#8C877F] font-mono">/insights</span>
            </div>
            <h2 class="font-playfair text-xl font-normal text-[#1C1B1A] mt-1">Manage Market Reports &amp; Articles</h2>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ url('/insights') }}" target="_blank" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition flex items-center gap-1.5">
                <span>View Live /insights</span>
                <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>

            <button type="submit" form="insights-form" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save Insights Content
            </button>
        </div>
    </div>

    @php
        $hero = $heroBlock->content ?? [];
        $cards = $cardsBlock->content ?? [];

        $defaultArticles = [
            [
                'image' => 'outlook.png',
                'category' => 'MARKET OUTLOOK',
                'line1' => 'DUBAI REAL ESTATE',
                'line2' => 'MARKET OUTLOOK 2024',
                'link' => '/insights',
            ],
            [
                'image' => 'invest.png',
                'category' => 'INVESTMENT GUIDE',
                'line1' => 'VILLA VS APARTMENT:',
                'line2' => 'WHICH IS RIGHT FOR YOU?',
                'link' => '/insights',
            ],
            [
                'image' => 'buyer.png',
                'category' => 'BUYER GUIDE',
                'line1' => 'UNDERSTANDING PAYMENT',
                'line2' => 'PLANS IN DUBAI',
                'link' => '/insights',
            ],
            [
                'image' => 'spotlight.png',
                'category' => 'COMMUNITY SPOTLIGHT',
                'line1' => 'WHY FAMILY LIVING',
                'line2' => 'COMMUNITIES ARE IN DEMAND',
                'link' => '/insights',
            ],
        ];

        $articlesList = !empty($cards['items']) && is_array($cards['items']) ? $cards['items'] : $defaultArticles;
    @endphp

    <form id="insights-form" action="{{ route('admin.insights.update') }}" method="POST">
        @csrf

        <!-- Vertical Tabs Flex Layout -->
        <div class="admin-tabs-layout">
            
            <!-- LEFT VERTICAL TABS (290px Fixed) -->
            <div class="admin-tabs-left bg-white border border-[#E8E4DC] rounded-[10px] shadow-[0_2px_8px_rgba(0,0,0,0.02)] overflow-hidden">
                <div class="p-4 border-b border-[#E8E4DC] bg-[#FAF8F5] flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#1C1B1A]">Insights Sections</h3>
                        <p class="text-[11px] text-[#8C877F] mt-0.5">Select section to customize</p>
                    </div>
                    <span class="text-[11px] font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">
                        2 Sections
                    </span>
                </div>

                <div class="p-2 space-y-1">
                    <!-- Tab 1: Hero Banner -->
                    <button
                        type="button"
                        onclick="switchInsightsTab('tab-ins-hero')"
                        id="btn-tab-ins-hero"
                        class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between bg-[#FAF5EC] text-[#9E7B3B] font-semibold border-l-4 border-[#BFA16A] shadow-xs cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-[6px] bg-white border border-[#EADBCA] flex items-center justify-center text-[11px] font-mono font-bold text-[#9E7B3B]">
                                #1
                            </span>
                            <div>
                                <span class="text-xs font-semibold block text-[#1C1B1A]">Insights Hero</span>
                                <span class="text-[10px] text-[#8C877F] block">Top header &amp; description</span>
                            </div>
                        </div>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#BFA16A]"></span>
                    </button>

                    <!-- Tab 2: Articles Cards -->
                    <button
                        type="button"
                        onclick="switchInsightsTab('tab-ins-cards')"
                        id="btn-tab-ins-cards"
                        class="ins-tab-btn w-full text-left p-3 rounded-[8px] transition-all flex items-center justify-between hover:bg-[#FAF8F5] text-[#4B4845] border-l-4 border-transparent cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-[6px] bg-[#FAF8F5] border border-[#E8E4DC] flex items-center justify-center text-[11px] font-mono font-bold text-[#8C877F]">
                                #2
                            </span>
                            <div>
                                <span class="text-xs font-medium block text-[#1C1B1A]">Research Cards</span>
                                <span class="text-[10px] text-[#8C877F] block">4 featured market reports</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#FAF5EC] text-[#9E7B3B] font-semibold">4</span>
                    </button>
                </div>
            </div>

            <!-- RIGHT TAB PANELS (Fluid Remaining Width) -->
            <div class="admin-tabs-right">

                <!-- PANEL 1: INSIGHTS HERO BANNER -->
                <div id="tab-ins-hero" class="ins-tab-panel bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                    <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Insights Hero Header</h3>
                            <p class="text-xs text-[#6F6B64] mt-0.5">Top headline and introductory copy for the research library.</p>
                        </div>
                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">Hero Header</span>
                    </div>

                    <div>
                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Hero Headline</label>
                                <input type="text" name="hero[title]" value="{{ old('hero.title', $hero['title'] ?? 'MARKET INTELLIGENCE & RESEARCH') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Hero Subtitle / Description</label>
                                <textarea name="hero[subtitle]" rows="3" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">{{ old('hero.subtitle', $hero['subtitle'] ?? 'Actionable market data, transaction patterns, and regulatory advisory reports crafted by our research desk.') }}</textarea>
                            </div>
                        </div>

                        <div class="admin-form-row">
                            <div class="admin-form-col-12">
                                <label class="block text-xs font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Action Button Label</label>
                                <input type="text" name="hero[buttonText]" value="{{ old('hero.buttonText', $hero['buttonText'] ?? 'Explore Insights') }}" class="w-full px-4 py-2.5 rounded-[8px] border border-[#DCD6CC] text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PANEL 2: ARTICLES & RESEARCH CARDS -->
                <div id="tab-ins-cards" class="ins-tab-panel hidden bg-white border border-[#E8E4DC] rounded-[10px] p-6 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.02)] space-y-6">
                    <div class="border-b border-[#E8E4DC] pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Featured Research &amp; Advisory Articles</h3>
                            <p class="text-xs text-[#6F6B64] mt-0.5">Cards displayed across the Insights grid with images, categories, and headlines.</p>
                        </div>
                        <span class="text-[10px] uppercase font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA]">4 Cards</span>
                    </div>

                    <div class="admin-form-row">
                        @foreach(range(0, 3) as $i)
                            @php
                                $art = $articlesList[$i] ?? ($defaultArticles[$i] ?? []);
                                $cat = $art['category'] ?? ($defaultArticles[$i]['category'] ?? 'MARKET INSIGHT');
                                $l1 = $art['line1'] ?? ($defaultArticles[$i]['line1'] ?? '');
                                $l2 = $art['line2'] ?? ($defaultArticles[$i]['line2'] ?? '');
                                $img = $art['image'] ?? ($defaultArticles[$i]['image'] ?? 'outlook.png');
                                $link = $art['link'] ?? ($defaultArticles[$i]['link'] ?? '/insights');
                            @endphp
                            <div class="admin-form-col-6 bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-5 space-y-4 hover:border-[#BFA16A] transition">
                                <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-2">
                                    <span class="text-xs font-semibold text-[#9E7B3B] uppercase tracking-wider">Article #{{ $i + 1 }}</span>
                                    <span class="text-[10px] text-gray-500 font-mono">{{ $img }}</span>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Category Badge</label>
                                    <input type="text" name="cards[items][{{ $i }}][category]" value="{{ old("cards.items.{$i}.category", $cat) }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-semibold text-[#9E7B3B] focus:outline-none focus:border-[#BFA16A]" />
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Headline Line 1</label>
                                    <input type="text" name="cards[items][{{ $i }}][line1]" value="{{ old("cards.items.{$i}.line1", $l1) }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Headline Line 2</label>
                                    <input type="text" name="cards[items][{{ $i }}][line2]" value="{{ old("cards.items.{$i}.line2", $l2) }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                                </div>

                                <div class="admin-form-row !mb-0">
                                    <div class="admin-form-col-6">
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Image</label>
                                        <input type="text" name="cards[items][{{ $i }}][image]" value="{{ old("cards.items.{$i}.image", $img) }}" class="w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                                    </div>

                                    <div class="admin-form-col-6">
                                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Link URL</label>
                                        <input type="text" name="cards[items][{{ $i }}][link]" value="{{ old("cards.items.{$i}.link", $link) }}" class="w-full px-3 py-1.5 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

        <div class="flex justify-end pt-6 pb-12">
            <button type="submit" class="px-8 py-3 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-md hover:shadow-lg transition cursor-pointer" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                Save All Insights Content
            </button>
        </div>

    </form>

</div>

<script>
    function switchInsightsTab(tabId) {
        document.querySelectorAll('.ins-tab-panel').forEach(function(panel) {
            panel.classList.add('hidden');
        });

        const activePanel = document.getElementById(tabId);
        if (activePanel) {
            activePanel.classList.remove('hidden');
        }

        document.querySelectorAll('.ins-tab-btn').forEach(function(btn) {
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
