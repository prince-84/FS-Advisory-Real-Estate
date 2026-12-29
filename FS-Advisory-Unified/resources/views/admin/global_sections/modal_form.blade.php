@php
    $actionUrl = route('admin.global-sections.update', $section->id);
    
    // Screenshot URL
    $hasExistingScreenshot = !empty($section->screenshot);
    $existingScreenshot = $hasExistingScreenshot ? (str_starts_with($section->screenshot, 'http') ? $section->screenshot : asset(ltrim($section->screenshot, '/'))) : '';

    // Effective Content values
    $secContent = $content ?? ($section->effective_content ?? []);
    $headingVal = $secContent['heading'] ?? ($secContent['title'] ?? '');
    $subtitleVal = $secContent['subtitle'] ?? '';
    $bodyVal = $secContent['body'] ?? '';
    $btnTextVal = $secContent['buttonText'] ?? '';
    $btnUrlVal = $secContent['buttonUrl'] ?? '';
    $secBtnTextVal = $secContent['secondaryButtonText'] ?? '';
    $secBtnUrlVal = $secContent['secondaryButtonUrl'] ?? '';
    $imageVal = $secContent['image'] ?? '';
    $hasSectionImage = !empty($imageVal);
    $sectionImageUrl = $hasSectionImage ? (str_starts_with($imageVal, 'http') ? $imageVal : asset(ltrim($imageVal, '/'))) : '';

    $itemsList = $secContent['items'] ?? [];
    if (!is_array($itemsList)) {
        $itemsList = [];
    }

    // Determine relevant features dynamically
    $secKey = strtolower(trim((string) ($section->section_key ?? '')));
    $secName = strtolower(trim((string) ($section->name ?? '')));
    $target = $secKey . ' ' . $secName;

    $isStats = str_contains($target, 'stat') || str_contains($target, 'counter') || str_contains($target, 'track');
    $isOffplan = str_contains($target, 'offplan') || str_contains($target, 'off-plan');
    $isConsultation = str_contains($target, 'consultation') || str_contains($target, 'banner');
    $isPlatform = str_contains($target, 'platform');
    $isWhoWeAre = str_contains($target, 'whoweare') || str_contains($target, 'who we are');
    $isValues = str_contains($target, 'value');
    $isInsights = str_contains($target, 'insight') || str_contains($target, 'article');
    $isBlog = str_contains($target, 'blog') || str_contains($target, 'news');
    $isBuyRent = str_contains($target, 'buy-rent') || str_contains($target, 'buy & rent');
    $isLuxuryProps = str_contains($target, 'luxury-propert') || str_contains($target, 'luxury propert');
    $isPrompt = str_contains($target, 'prompt');
    $isMarkets = (str_contains($target, 'market') && !$isInsights) || str_contains($target, 'city');
    $isFramework = str_contains($target, 'framework') || str_contains($target, 'process');
    $isClients = str_contains($target, 'who we work') || str_contains($target, 'client');
    $isDisciplines = str_contains($target, 'discipline');
    $isFeatures = str_contains($target, 'feature');
    $isCategories = str_contains($target, 'categor') || str_contains($target, 'explore');
    $isReviews = str_contains($target, 'review') || str_contains($target, 'testimonial');
    $isFaqs = str_contains($target, 'faq') || str_contains($target, 'question');
    $isHero = str_contains($target, 'hero');
    $isOpportunities = str_contains($target, 'opportunit') && !$isCategories && !$isPlatform && !$isFeatures;
    $hasItemImages = $isInsights || $isBlog || $isBuyRent || $isLuxuryProps || $isOpportunities || $isMarkets || $isCategories || $isReviews || $isWhoWeAre || $isValues || $isFramework || $isClients || $isFeatures;
    $isCalculator = strtolower(trim((string) ($section->category ?? ''))) === 'calculator';
    $showShowcaseImage = !$isCalculator && ($isWhoWeAre || $isPlatform || $isHero || $hasSectionImage);

    $showContentTab = $isCalculator || !$isStats;
    $showBody = $isCalculator || (!$isPlatform && !$isStats && !$isInsights && !$isLuxuryProps);
    $showButtonsTab = !$isCalculator && ($isConsultation || $isPrompt || $isLuxuryProps || $isHero || $isPlatform || $isWhoWeAre || !empty($btnTextVal));
    $showRepeaterTab = !$isCalculator && ($isStats || $isWhoWeAre || $isValues || $isMarkets || $isInsights || $isBlog || $isBuyRent || $isLuxuryProps || $isFramework || $isDisciplines || $isCategories || $isReviews || $isFaqs || count($itemsList) > 0);
    
    $repeaterLabel = 'Repeated Items / Cards';
    if ($isStats) $repeaterLabel = 'Statistics Counters';
    elseif ($isWhoWeAre) $repeaterLabel = '3 Strategic Pillars';
    elseif ($isValues) $repeaterLabel = 'Core Values (4 Cards)';
    elseif ($isMarkets) $repeaterLabel = 'Market Cities';
    elseif ($isInsights) $repeaterLabel = 'Market Intelligence Articles (4 Cards)';
    elseif ($isBlog) $repeaterLabel = 'News & Blog Cards';
    elseif ($isBuyRent) $repeaterLabel = 'Interactive Hover Options (BUY / RENT)';
    elseif ($isLuxuryProps) $repeaterLabel = 'Luxury Property Cards';
    elseif ($isFramework) $repeaterLabel = 'Framework Steps';
    elseif ($isFaqs) $repeaterLabel = 'FAQs Questions & Answers';
@endphp

<div class="bg-white rounded-[12px] shadow-2xl border border-[#E8E4DC] overflow-hidden w-full flex flex-col" style="display: flex; flex-direction: column; height: 100%; max-height: 100%; overflow: hidden;">
    <!-- Modal Header -->
    <div class="px-5 py-3 border-b border-[#E8E4DC] bg-[#FAF8F5] flex items-center justify-between shrink-0" style="flex-shrink: 0;">
        <div class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-[6px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-[11px] font-mono font-bold">#GS</span>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[9.5px] uppercase tracking-wider font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-1.5 py-0.5 rounded border border-[#EADBCA]">Global Section Editor</span>
                    @if(!empty($section->category))
                        <span class="text-[11px] text-[#8C877F] font-mono">{{ $section->category }}</span>
                    @endif
                </div>
                <h3 class="font-playfair text-base font-semibold text-[#1C1B1A] leading-tight">{{ $section->name }}</h3>
            </div>
        </div>

        <button type="button" onclick="closeGlobalSectionModal()" class="w-7 h-7 rounded-full hover:bg-[#EAE6DF] text-gray-400 hover:text-gray-700 flex items-center justify-center transition cursor-pointer" title="Close Modal">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Error Alert Container -->
    <div id="modalErrorAlert" class="hidden mx-5 mt-3 p-3 rounded-[6px] bg-red-50 border border-red-200 text-red-700 text-xs shrink-0"></div>

    <!-- Modal Scrollable Body -->
    <form id="ajaxGlobalSectionEditForm" action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); submitAjaxGlobalSectionForm();" class="overflow-y-auto px-5 py-4 space-y-4 flex-1 min-h-0" style="flex: 1 1 0%; min-height: 0; overflow-y: auto; scrollbar-width: thin;">
        @csrf

        <!-- Identity & Status Box -->
        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Section CMS Name *</label>
                <input type="text" name="name" value="{{ $section->name }}" required class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs font-medium text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Category</label>
                <input type="text" name="category" value="{{ $section->category }}" class="w-full px-3 py-2 rounded-[6px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
            </div>
            <input type="hidden" name="section_key" value="{{ $section->section_key }}">
            <input type="hidden" name="blade_view" value="{{ $section->blade_view }}">
            <input type="hidden" name="is_active" value="1">
        </div>

        @if($showContentTab)
            <!-- Section Content & Copy -->
            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-5 space-y-4 shadow-2xs">
                <div class="border-b border-[#EAE6DF] pb-2 flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#1C1B1A]">Heading &amp; Text Content</h4>
                    <span class="text-[10px] text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA] font-medium">Live Copy</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Section Heading / Title</label>
                        <input type="text" name="heading" value="{{ $headingVal }}" placeholder="e.g. Off-Plan Properties in Dubai" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Tagline / Subtitle</label>
                        <input type="text" name="subtitle" value="{{ $subtitleVal }}" placeholder="e.g. CURATED LUXURY REAL ESTATE" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                </div>

                @if($showBody)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider">Description (Rich Text &amp; Images)</label>
                            <span class="text-[10px] text-[#9E7B3B] font-medium bg-[#FAF5EC] px-1.5 py-0.5 rounded border border-[#EADBCA]">Summernote WYSIWYG</span>
                        </div>
                        <textarea id="modalSummernoteBody" name="body" rows="5" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A]">{{ $bodyVal }}</textarea>
                    </div>
                @endif

                @if($showShowcaseImage)
                    <div class="pt-2 border-t border-[#EAE6DF]">
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Section Showcase Image</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 bg-[#FAF8F5] p-3 rounded-[8px] border border-[#E8E4DC]">
                            <div class="w-24 h-16 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-white shrink-0 flex items-center justify-center">
                                @if($hasSectionImage)
                                    <img id="modalShowcaseImgPreview" src="{{ $sectionImageUrl }}" alt="Showcase Image" class="w-full h-full object-cover">
                                @else
                                    <img id="modalShowcaseImgPreview" src="" alt="Showcase Image" class="w-full h-full object-cover hidden">
                                    <span id="modalShowcaseImgEmpty" class="text-[10px] text-[#8C877F]">No Img</span>
                                @endif
                            </div>
                            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                                <input type="file" name="image_file" accept="image/*" onchange="previewModalShowcaseImage(this)" class="w-full text-[11px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-white bg-white p-1 rounded-[5px] border border-[#DCD6CC]">
                                <input type="text" name="image" value="{{ $imageVal }}" placeholder="e.g. whoweare.png or /uploads/..." class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @if($showButtonsTab)
            <!-- CTA Buttons -->
            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-5 space-y-4 shadow-2xs">
                <div class="border-b border-[#EAE6DF] pb-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#1C1B1A]">Call To Action (CTA) Buttons</h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Primary Button Text</label>
                        <input type="text" name="buttonText" value="{{ $btnTextVal }}" placeholder="e.g. BOOK STRATEGY SESSION" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Primary Button URL</label>
                        <input type="text" name="buttonUrl" value="{{ $btnUrlVal }}" placeholder="e.g. #booking-modal or /contact" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Secondary Button Text</label>
                        <input type="text" name="secondaryButtonText" value="{{ $secBtnTextVal }}" placeholder="e.g. EXPLORE OPPORTUNITIES" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Secondary Button URL</label>
                        <input type="text" name="secondaryButtonUrl" value="{{ $secBtnUrlVal }}" placeholder="e.g. /opportunities" class="w-full px-3 py-2 rounded-[6px] border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                </div>
            </div>
        @endif

        @if($showRepeaterTab)
            <!-- Repeated Items / Cards / Counters -->
            <div class="bg-white border border-[#E8E4DC] rounded-[8px] p-5 space-y-4 shadow-2xs">
                <div class="border-b border-[#EAE6DF] pb-2 flex items-center justify-between">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#1C1B1A]">{{ $repeaterLabel }}</h4>
                        <p class="text-[11px] text-[#8C877F]">Customize individual cards, figures, or repeated items in this section.</p>
                    </div>
                    <button type="button" onclick="modalAddRepeaterRow()" class="px-3 py-1.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-xs hover:shadow transition cursor-pointer flex items-center gap-1" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Add Row</span>
                    </button>
                </div>

                <div id="modalRepeaterRows" class="space-y-3" data-has-item-images="{{ $hasItemImages ? '1' : '0' }}" data-is-insights="{{ $isInsights ? '1' : '0' }}">
                    @forelse($itemsList as $idx => $it)
                        @php
                            $itemTitle = $it['title'] ?? $it['figure'] ?? $it['label'] ?? '';
                            $itemSubtitle = $it['subtitle'] ?? $it['badge'] ?? '';
                            $itemBadge = $it['badge'] ?? $itemSubtitle;
                            $itemText = $it['text'] ?? $it['description'] ?? $it['value'] ?? $it['answer'] ?? '';
                            $itemScore = $it['score'] ?? '';
                            $itemLink = $it['link'] ?? $it['url'] ?? '';
                            $itemImg = $it['image'] ?? ($it['icon'] ?? '');
                            $itemImgUrl = !empty($itemImg) ? (str_starts_with($itemImg, 'http') ? $itemImg : asset(ltrim($itemImg, '/'))) : '';
                        @endphp
                        <div class="modal-repeater-row border border-[#E8E4DC] rounded-[8px] bg-[#FAF8F5] p-3 space-y-2.5 relative" data-index="{{ $idx }}">
                            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-1.5">
                                <span class="text-[11px] font-bold text-[#9E7B3B] uppercase tracking-wider">Item #{{ $idx + 1 }}</span>
                                <button type="button" onclick="modalRemoveRepeaterRow(this)" class="text-[11px] text-red-500 hover:text-red-700 font-medium flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Remove</span>
                                </button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                        {{ $isStats ? 'Statistic Figure (e.g. 500+)' : ($isFaqs ? 'Question' : ($isInsights ? 'Article Headline (Line 1)' : 'Title / Figure')) }}
                                    </label>
                                    <input type="text" name="items[{{ $idx }}][title]" value="{{ $itemTitle }}" placeholder="{{ $isInsights ? 'e.g. VILLA VS APARTMENT:' : '' }}" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">
                                        {{ $isStats ? 'Statistic Label (e.g. Families Advised)' : ($isFaqs ? 'Answer' : ($isInsights ? 'Article Subtitle (Line 2)' : 'Description / Text')) }}
                                    </label>
                                    <input type="text" name="items[{{ $idx }}][text]" value="{{ $itemText }}" placeholder="{{ $isInsights ? 'e.g. WHICH IS RIGHT FOR YOU?' : '' }}" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                            </div>
                            @if($isInsights)
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Category Badge</label>
                                    <input type="text" name="items[{{ $idx }}][subtitle]" value="{{ $itemSubtitle ?: 'INVESTMENT GUIDE' }}" placeholder="e.g. INVESTMENT GUIDE" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                            @elseif($isOpportunities || $isFramework || $isDisciplines || $isFeatures || $isBlog)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @if($isOpportunities || $isFramework || $isFeatures)
                                        <div>
                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">{{ $isOpportunities ? 'Developer / Subtitle' : ($isFeatures ? 'Line 1 (Subtitle)' : 'Step Subtitle') }}</label>
                                            <input type="text" name="items[{{ $idx }}][subtitle]" value="{{ $itemSubtitle }}" placeholder="e.g. By Emaar" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                    @endif
                                    @if($isOpportunities || $isFramework || $isDisciplines || $isBlog)
                                        <div>
                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">{{ $isOpportunities || $isBlog ? 'Category Badge' : 'Step / Number Badge' }}</label>
                                            <input type="text" name="items[{{ $idx }}][badge]" value="{{ $itemBadge }}" placeholder="e.g. LAUNCHES or MARKET REPORT" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                    @endif
                                    @if($isOpportunities)
                                        <div>
                                            <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">FS Score</label>
                                            <input type="text" name="items[{{ $idx }}][score]" value="{{ $itemScore }}" placeholder="e.g. 92" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                    @endif
                                </div>
                            @endif
                            @if($isInsights || $isOpportunities || $isBlog || $isBuyRent || $isLuxuryProps)
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Card Link URL</label>
                                    <input type="text" name="items[{{ $idx }}][link]" value="{{ $itemLink }}" placeholder="e.g. /opportunities or /insights/..." class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                            @endif
                            @if($isLuxuryProps)
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-1">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Filter Tab</label>
                                        <input type="text" name="items[{{ $idx }}][badge]" value="{{ $itemBadge }}" placeholder="Apartments" class="w-full px-2 py-1 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Location</label>
                                        <input type="text" name="items[{{ $idx }}][location]" value="{{ $it['location'] ?? '' }}" placeholder="Business Bay" class="w-full px-2 py-1 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Price</label>
                                        <input type="text" name="items[{{ $idx }}][price]" value="{{ $it['price'] ?? '' }}" placeholder="AED 1,510,000" class="w-full px-2 py-1 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Area</label>
                                        <input type="text" name="items[{{ $idx }}][area]" value="{{ $it['area'] ?? '' }}" placeholder="1368 sq.ft" class="w-full px-2 py-1 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A]">
                                    </div>
                                </div>
                            @endif
                            @if($hasItemImages || !empty($itemImg))
                                <div class="pt-1 border-t border-[#EAE6DF]/70">
                                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Card Image (Upload or Filename / URL)</label>
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2.5">
                                        <div class="w-14 h-10 rounded-[5px] overflow-hidden border border-[#DCD6CC] bg-white shrink-0 flex items-center justify-center">
                                            @if(!empty($itemImgUrl))
                                                <img src="{{ $itemImgUrl }}" alt="Preview" class="modal-item-img-preview w-full h-full object-cover">
                                            @else
                                                <img src="" alt="Preview" class="modal-item-img-preview w-full h-full object-cover hidden">
                                                <span class="modal-item-img-empty text-[9px] text-[#8C877F]">No Img</span>
                                            @endif
                                        </div>
                                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                                            <input type="file" name="items[{{ $idx }}][image_file]" accept="image/*" onchange="previewModalItemImage(this)" class="w-full text-[11px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-[#FAF8F5] bg-white p-1 rounded-[5px] border border-[#DCD6CC]">
                                            <input type="text" name="items[{{ $idx }}][image]" value="{{ $itemImg }}" placeholder="e.g. outlook.png or /uploads/..." class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div id="modalRepeaterEmpty" class="text-center py-6 text-xs text-[#8C877F] border border-dashed border-[#DCD6CC] rounded-[8px] bg-white">
                            No items yet. Click "Add Row" to add a new card/item.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        <!-- Screenshot / Visual Thumbnail Preview & Update -->
        <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[8px] p-4 flex flex-col sm:flex-row items-center gap-4">
            <div class="w-28 h-18 rounded-[6px] overflow-hidden border border-[#DCD6CC] bg-white shrink-0">
                @if($hasExistingScreenshot)
                    <img id="modalScreenshotPreview" src="{{ $existingScreenshot }}" alt="{{ $section->name }}" class="w-full h-full object-cover">
                @else
                    <div id="modalScreenshotPreview" class="w-full h-full flex items-center justify-center text-[10px] text-[#8C877F]">No Image</div>
                @endif
            </div>
            <div class="flex-1 space-y-1">
                <label class="block text-[11px] font-semibold text-[#4B4845] uppercase tracking-wider">Update Section Screenshot / Preview Image</label>
                <input type="file" name="screenshot_file" accept="image/*" class="w-full text-xs text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[11px] file:bg-white bg-white p-1 rounded border border-[#DCD6CC]">
                <input type="hidden" name="screenshot" value="{{ $section->screenshot }}">
            </div>
        </div>

    </form>

    <!-- Modal Footer Actions -->
    <div class="px-5 py-3 border-t border-[#E8E4DC] bg-[#FAF8F5] flex items-center justify-between shrink-0" style="flex-shrink: 0;">
        <button type="button" onclick="closeGlobalSectionModal()" class="px-4 py-2 rounded-[6px] border border-[#DCD6CC] bg-white text-xs font-medium text-[#4B4845] hover:bg-[#FAF8F5] transition cursor-pointer">
            Cancel
        </button>
        <button id="modalSaveBtn" type="button" onclick="submitAjaxGlobalSectionForm()" class="px-6 py-2.5 rounded-[6px] text-white text-xs font-semibold uppercase tracking-wider shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-2" style="background: linear-gradient(135deg, #C5A47E 0%, #B89562 100%);">
            <svg id="modalSaveSpinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <span id="modalSaveText">Save Section Changes</span>
        </button>
    </div>
</div>

