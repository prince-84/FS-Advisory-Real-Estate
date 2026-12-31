@php
    if ((!\App\Models\GlobalSection::where('section_key', 'ejarah-lease-to-own-dld-registration-checker')->exists() || \App\Models\GlobalSection::where('category', 'Calculator')->count() === 0) && class_exists(\Database\Seeders\CalculatorGlobalSectionsSeeder::class)) {
        (new \Database\Seeders\CalculatorGlobalSectionsSeeder())->run();
    }
    $allGlobalSections = \App\Models\GlobalSection::where('is_active', true)->orderBy('order', 'asc')->get();
    $rawSelectedSections = $pageSelectedSections ?? ($page->global_sections ?? []);
    if (!is_array($rawSelectedSections)) {
        $rawSelectedSections = json_decode($rawSelectedSections, true) ?? [];
    }

    $normalizedSelectedSections = [];
    foreach ($rawSelectedSections as $item) {
        if (is_string($item) && trim($item) !== '') {
            $normalizedSelectedSections[] = [
                'key' => trim($item),
                'position' => 'bottom',
            ];
        } elseif (is_array($item) && !empty($item['key'])) {
            $normalizedSelectedSections[] = [
                'key' => trim((string) $item['key']),
                'position' => !empty($item['position']) ? trim((string) $item['position']) : 'bottom',
            ];
        }
    }

    $friendlyNames = [
        'HeroSection' => 'Hero',
        'AboutHeroSection' => 'Hero',
        'AdvisoryHeroSection' => 'Hero',
        'OpportunitiesHeroSection' => 'Hero',
        'ServicesHeroSection' => 'Hero',
        'InsightsHeroSection' => 'Hero',
        'ContactHeroSection' => 'Hero',
        'LegalHeaderSection' => 'Page Header',
        'serv-hero' => 'Service Hero',
        'insight-hero' => 'Insight Hero',
        'HomeStatsSection' => 'Home Key Statistics Bar',
        'StatsSection' => 'Key Statistics Bar',
        'WhoWeAreHomeSection' => 'Who We Are',
        'FeaturedOpportunitiesSection' => 'Featured Opportunities',
        'BuyRentShowcaseSection' => 'Buy & Rent Showcase',
        'LuxuryPropertiesSection' => 'Luxury Properties',
        'PromptConsultationSection' => 'Prompt Consultation Banner',
        'VisitOfficeSection' => 'Visit Our Office',
        'BlogCardsSection' => 'Blog Cards',
        'OffPlanPropertiesSection' => 'Off-Plan Properties in Dubai (Long-Form)',
        'AboutValuesSection' => 'Our Values',
        'AboutMarketsSection' => 'Global Markets',
        'AdvisoryFrameworkSection' => 'Advisory Framework',
        'WhoWeWorkWithSection' => 'Who We Work With',
        'AdvisoryProcessSection' => '2. Property Advisory Process (4 Steps)',
        'AdvisoryCoverageSection' => '3. What We Cover (4 Scope Cards)',
        'AdvisoryTrustSection' => '4. Why Property Owners Trust Us',
        'AdvisoryPillarsSection' => '5. Three Trust Pillars Strip',
        'AdvisoryBannerSection' => '6. Gold Consultation Banner',
        'OpportunitiesSection' => 'Portfolio Categories',
        'OpportunitiesPlatformSection' => 'Digital Platform Showcase',
        'OpportunitiesPillarsSection' => 'Platform Pillars',
        'ServicesDisciplinesSection' => 'Six Disciplines Grid',
        'ServicesDifferenceSection' => 'The Difference (Why FS Advisory)',
        'ServicesStepsSection' => '8 Steps Process Section',
        'InsightsCardsSection' => 'Market Reports & Perspectives',
        'ContactDetailsSection' => 'Contact Details',
        'BookingFormSection' => 'Booking Form',
        'LegalContentSection' => 'Legal Content',
        'serv-content' => 'Service Content',
        'insight-content' => 'Insight Content',
        'FullContentSection' => 'Full Content (Long-Form)',
        'FaqSection' => 'FAQs',
    ];

    $placementSlots = [];
    if (isset($page) && $page && $page->relationLoaded('blocks') ? $page->blocks->count() : (isset($page) && $page && method_exists($page, 'blocks') && $page->blocks()->count() > 0)) {
        $pageBlocks = $page->blocks()->orderBy('order', 'asc')->get();
        $addedAfterHero = false;
        foreach ($pageBlocks as $blk) {
            $sKey = $blk->section_key ?: $blk->id;
            $labelName = $friendlyNames[$sKey] ?? ($blk->content['sectionName'] ?? $sKey);
            $placementSlots[] = [
                'value' => 'before:' . $sKey,
                'label' => 'Above: ' . $labelName,
            ];
            if (!$addedAfterHero && ($sKey === 'serv-hero' || str_contains(strtolower($sKey), 'hero') || $sKey === 'LegalHeaderSection')) {
                $placementSlots[] = [
                    'value' => 'after:hero',
                    'label' => 'After: Hero (Right Below Hero)',
                ];
                $addedAfterHero = true;
            }
            if (($page->slug ?? '') === 'home' && $sKey === 'OffPlanPropertiesSection') {
                $placementSlots[] = [
                    'value' => 'before:ReviewsHomeSection',
                    'label' => 'Above: Verified Reviews (After Off-Plan)',
                ];
            }
        }
        if (!$addedAfterHero) {
            array_unshift($placementSlots, [
                'value' => 'after:hero',
                'label' => 'After: Hero (Right Below Hero)',
            ]);
        }
    } else {
        $placementSlots = [
            ['value' => 'before:HeroSection', 'label' => 'Top of Page (Above Hero)'],
            ['value' => 'after:hero', 'label' => 'After: Hero (Right Below Hero)'],
            ['value' => 'before:FullContentSection', 'label' => 'Above: Full Content'],
            ['value' => 'before:FaqSection', 'label' => 'Above: FAQs'],
        ];
    }
    $placementSlots[] = [
        'value' => 'bottom',
        'label' => 'Bottom of Page (After All Sections)',
    ];

    $pageSelectedSections = $normalizedSelectedSections;
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="border-b border-[#E8E4DC] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-6 h-6 rounded-[5px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] flex items-center justify-center text-xs font-mono font-bold">#GS</span>
                <h3 class="font-playfair text-xl font-normal text-[#1C1B1A]">Select &amp; Position Global Sections</h3>
            </div>
            <p class="text-xs text-[#8C877F]">Choose which reusable sections appear on this page and arrange their exact display order (position).</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-[#9E7B3B] bg-[#FAF5EC] px-3 py-1 rounded-full border border-[#EADBCA]">
                <span id="selectedCountText">{{ count($pageSelectedSections) }}</span> Sections Included
            </span>
            <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>In-Place Editor Active</span>
            </span>
        </div>
    </div>

    <!-- PANEL 1: ACTIVE ORDERED LIST (POSITION MANAGER) -->
    <div class="bg-[#FAF8F5] border border-[#E8E4DC] rounded-[10px] p-5 space-y-4 shadow-2xs">
        <div class="flex items-center justify-between border-b border-[#E8E4DC] pb-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-[#1C1B1A] uppercase tracking-wider">Page Section Order &amp; Positions</span>
                <span class="text-[10px] text-[#9E7B3B] bg-[#FAF5EC] px-2 py-0.5 rounded border border-[#EADBCA] font-medium">Live Sequence</span>
            </div>
            <span class="text-[11px] text-[#8C877F]">Sections render on this page in the exact sequence below</span>
        </div>

        <!-- Container for ordered sections -->
        <div id="gs-ordered-list-container" class="space-y-2.5">
            <!-- Dynamically populated via JavaScript -->
        </div>

        <!-- Hidden input container for form submission -->
        <div id="gs-hidden-inputs-container">
            <!-- Dynamically populated via JavaScript -->
        </div>

        <!-- Empty state when no section is selected -->
        <div id="gs-empty-order-state" class="py-8 px-4 text-center rounded-[8px] border border-dashed border-[#DCD6CC] bg-white hidden">
            <div class="w-10 h-10 rounded-full bg-[#FAF5EC] text-[#9E7B3B] flex items-center justify-center mx-auto mb-2 border border-[#EADBCA]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <p class="text-xs font-semibold text-[#1C1B1A]">No Global Sections Added To This Page Yet</p>
            <p class="text-[11px] text-[#8C877F] mt-1 max-w-sm mx-auto">
                Click <strong>"+ Add to Page"</strong> on any section in the library below to include it and set its position.
            </p>
        </div>
    </div>

    <!-- PANEL 2: AVAILABLE GLOBAL SECTIONS LIBRARY (CARDS GRID) -->
    <div class="space-y-4 pt-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-xs font-bold text-[#1C1B1A] uppercase tracking-wider">Available Global Sections Library</h4>
                <p class="text-[11px] text-[#8C877F] mt-0.5">Click to add or remove sections for this page</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <div class="inline-flex items-center rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] p-0.5">
                    <button type="button" id="gsFilterBtn-other" onclick="filterGlobalSectionLibrary('other')"
                        class="px-3 py-1 rounded-[5px] text-[11px] font-semibold transition cursor-pointer bg-[#1C1B1A] text-white">
                        Other Sections
                    </button>
                    <button type="button" id="gsFilterBtn-calculator" onclick="filterGlobalSectionLibrary('calculator')"
                        class="px-3 py-1 rounded-[5px] text-[11px] font-semibold transition cursor-pointer text-[#4B4845] hover:text-[#1C1B1A]">
                        Calculators
                    </button>
                </div>
                <span id="gsLibraryAvailableCount" class="text-[11px] font-mono text-[#8C877F]">{{ $allGlobalSections->count() }} Available</span>
            </div>
        </div>

        @if($allGlobalSections->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="globalSectionsSelectorGrid">
                @foreach($allGlobalSections as $sec)
                    <div
                        id="gs-card-{{ $sec->section_key }}"
                        data-gs-type="{{ strtolower($sec->category ?? '') === 'calculator' ? 'calculator' : 'other' }}"
                        class="rounded-[10px] border border-[#E8E4DC] bg-white transition-all duration-200 overflow-hidden flex flex-col group shadow-xs hover:shadow-md"
                    >
                        <!-- Screenshot Thumbnail Box -->
                        <div class="relative w-full bg-[#FAF8F5] border-b border-[#E8E4DC] overflow-hidden" style="height: 160px; width: 100%; position: relative;">
                            @if(!empty($sec->screenshot_url))
                                <img
                                    src="{{ $sec->screenshot_url }}"
                                    alt="{{ $sec->name }}"
                                    class="transition-transform duration-300 group-hover:scale-102"
                                    style="width: 100%; height: 100%; object-fit: cover; object-position: top; display: block;"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-[#9E978C] bg-[#FAF8F5]">
                                    <svg class="w-7 h-7 mb-1 text-[#C0B9AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[11px] font-medium">No Image</span>
                                </div>
                            @endif

                            <!-- Position Pill Badge on Thumbnail (Updated by JS) -->
                            <div id="gs-card-badge-{{ $sec->section_key }}" class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-[4px] text-[11px] font-semibold flex items-center gap-1.5 shadow-sm transition-all hidden">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span id="gs-card-badge-text-{{ $sec->section_key }}">Included</span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                @if(!empty($sec->category))
                                    <span class="inline-block px-2 py-0.5 rounded text-[9.5px] font-semibold tracking-wider uppercase bg-[#FAF5EC] text-[#9E7B3B] border border-[#EADBCA] mb-1">
                                        {{ $sec->category }}
                                    </span>
                                @endif
                                <h4 class="font-playfair text-sm font-semibold text-[#1C1B1A] leading-snug group-hover:text-[#9E7B3B] transition-colors">
                                    {{ $sec->name }}
                                </h4>
                            </div>

                            <!-- Add / Remove Button & Edit Content Button -->
                            <div class="pt-2 border-t border-[#E8E4DC]/60 flex items-center gap-2">
                                <button
                                    type="button"
                                    id="gs-card-btn-{{ $sec->section_key }}"
                                    onclick="toggleGlobalSection('{{ $sec->section_key }}')"
                                    class="flex-1 py-2 px-3 rounded-[6px] text-xs font-semibold uppercase tracking-wider transition-all duration-150 flex items-center justify-center gap-1.5 cursor-pointer"
                                >
                                    <span>+ Add to Page</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="openGlobalSectionEditor('{{ $sec->section_key }}')"
                                    class="py-2 px-3 rounded-[6px] border border-[#DCD6CC] text-[#4B4845] hover:text-[#9E7B3B] hover:border-[#BFA16A] hover:bg-[#FAF8F5] text-xs font-semibold uppercase tracking-wider transition flex items-center justify-center gap-1 cursor-pointer bg-white shadow-2xs"
                                    title="Edit section content and fields"
                                >
                                    <svg class="w-3.5 h-3.5 text-[#BFA16A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Edit</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 rounded-[8px] bg-[#FAF8F5] border border-[#E8E4DC] text-center space-y-3">
                <p class="text-xs text-[#8C877F]">No global sections available yet in the library.</p>
                <a href="{{ route('admin.global-sections.create') }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] bg-[#FAF5EC] border border-[#BFA16A] text-xs font-semibold text-[#9E7B3B] hover:bg-[#BFA16A] hover:text-white transition">
                    <span>+ Create Your First Global Section</span>
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Global Section In-Place Edit Modal Overlay -->
<div id="globalSectionModalOverlay" onclick="if(event.target === this) closeGlobalSectionModal()" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden transition-all duration-300">
    <div id="globalSectionModalContent" class="relative w-full flex flex-col min-h-0" style="width: 100%; max-width: 680px; height: 85vh; max-height: 85vh; display: flex; flex-direction: column; min-height: 0;">
        <!-- Spinner placeholder while loading -->
        <div class="bg-white rounded-[12px] shadow-2xl border border-[#DCD6CC] py-24 text-center">
            <svg class="w-8 h-8 mx-auto animate-spin text-[#BFA16A]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            <p class="mt-3 text-xs font-semibold text-[#8C877F] uppercase tracking-wider">Loading Section Editor...</p>
        </div>
    </div>
</div>

<!-- Floating Luxury Toast Notification -->
<div id="gsToastNotification" class="fixed bottom-6 right-6 z-60 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-3 bg-[#1F1E1D] text-white px-5 py-3.5 rounded-[8px] shadow-2xl border border-[#BFA16A]/50 text-xs font-medium">
    <div class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
    </div>
    <span id="gsToastMessage">Global Section updated successfully.</span>
</div>

<script>
    // State: Ordered array of { key, position } objects
    let selectedItems = @json($normalizedSelectedSections);
    const placementSlots = @json($placementSlots);
    const validSlotValues = new Set(placementSlots.map(s => s.value));

    // Static map of all sections info for instant DOM rendering
    const allSectionsInfo = {
        @foreach($allGlobalSections as $sec)
            "{{ $sec->section_key }}": {
                name: @json($sec->name),
                screenshot: @json($sec->screenshot_url),
                key: @json($sec->section_key),
                isCalculator: {{ strtolower($sec->category ?? '') === 'calculator' ? 'true' : 'false' }}
            },
        @endforeach
    };

    function getSlotIndex(pos) {
        const idx = placementSlots.findIndex(s => s.value === pos);
        return idx !== -1 ? idx : placementSlots.length - 1;
    }

    function sortSelectedItems() {
        selectedItems = selectedItems
            .map((item, idx) => ({ ...item, _origIdx: idx }))
            .sort((a, b) => {
                const diff = getSlotIndex(a.position) - getSlotIndex(b.position);
                return diff !== 0 ? diff : (a._origIdx - b._origIdx);
            })
            .map(({ _origIdx, ...rest }) => rest);
    }

    // Normalize legacy 'after:serv-hero' to 'after:hero'
    selectedItems = selectedItems
        .filter(item => item && allSectionsInfo[item.key])
        .map(item => {
            const pos = item.position === 'after:serv-hero' ? 'after:hero' : item.position;
            return {
                key: item.key,
                position: validSlotValues.has(pos) ? pos : 'bottom'
            };
        });
    sortSelectedItems();

    // Initialize UI on load
    document.addEventListener('DOMContentLoaded', function() {
        renderGlobalSectionsUI();
        filterGlobalSectionLibrary('other');
    });

    function filterGlobalSectionLibrary(type) {
        const cards = document.querySelectorAll('#globalSectionsSelectorGrid > [data-gs-type]');
        let visibleCount = 0;
        cards.forEach(function(card) {
            const match = card.getAttribute('data-gs-type') === type;
            card.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });
        const countEl = document.getElementById('gsLibraryAvailableCount');
        if (countEl) countEl.textContent = visibleCount + ' Available';

        const otherBtn = document.getElementById('gsFilterBtn-other');
        const calcBtn = document.getElementById('gsFilterBtn-calculator');
        if (otherBtn && calcBtn) {
            const activeCls = 'px-3 py-1 rounded-[5px] text-[11px] font-semibold transition cursor-pointer bg-[#1C1B1A] text-white';
            const inactiveCls = 'px-3 py-1 rounded-[5px] text-[11px] font-semibold transition cursor-pointer text-[#4B4845] hover:text-[#1C1B1A]';
            otherBtn.className = type === 'other' ? activeCls : inactiveCls;
            calcBtn.className = type === 'calculator' ? activeCls : inactiveCls;
        }
    }

    // Re-render both panels
    function renderGlobalSectionsUI() {
        sortSelectedItems();
        renderOrderedList();
        renderLibraryCards();
        updateCountBadge();
    }

    // Render Active Ordered List (Position Manager)
    function renderOrderedList() {
        const container = document.getElementById('gs-ordered-list-container');
        const hiddenContainer = document.getElementById('gs-hidden-inputs-container');
        const emptyState = document.getElementById('gs-empty-order-state');

        if (!container || !hiddenContainer) return;

        container.innerHTML = '';
        hiddenContainer.innerHTML = '';

        if (selectedItems.length === 0) {
            if (emptyState) emptyState.classList.remove('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');

        selectedItems.forEach((item, index) => {
            const key = item.key;
            const sec = allSectionsInfo[key];
            if (!sec) return;

            const position = index + 1;
            const slotIdx = getSlotIndex(item.position);
            const isFirst = (index === 0 && slotIdx === 0);
            const isLast = (index === selectedItems.length - 1 && slotIdx === placementSlots.length - 1);

            // Item Row Card
            const itemEl = document.createElement('div');
            itemEl.className = 'flex flex-col lg:flex-row lg:items-center justify-between gap-3 p-3 sm:p-3.5 bg-white border border-[#E8E4DC] rounded-[8px] shadow-2xs hover:border-[#DCD6CC] transition-all';
            
            // Left: Position Badge + Thumbnail + Title + Placement Selector
            const leftCol = document.createElement('div');
            leftCol.className = 'flex items-center gap-3.5 min-w-0 flex-1';

            const positionBadge = document.createElement('div');
            positionBadge.className = 'w-7 h-7 rounded-[6px] bg-[#FAF5EC] border border-[#EADBCA] text-[#9E7B3B] font-mono font-bold text-xs flex items-center justify-center flex-shrink-0';
            positionBadge.textContent = '#' + position;

            const thumbBox = document.createElement('div');
            thumbBox.className = 'w-16 h-11 rounded-[5px] overflow-hidden border border-[#DCD6CC] bg-[#F0EDE8] flex-shrink-0';
            
            if (sec.screenshot) {
                const img = document.createElement('img');
                img.src = sec.screenshot;
                img.alt = sec.name;
                img.className = 'w-full h-full object-cover object-top';
                thumbBox.appendChild(img);
            } else {
                thumbBox.innerHTML = '<div class="w-full h-full flex items-center justify-center text-[9px] text-[#8C877F] font-mono">No Img</div>';
            }

            const titleBox = document.createElement('div');
            titleBox.className = 'min-w-0 flex-1 space-y-1';
            titleBox.innerHTML = `
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs font-semibold text-[#1C1B1A] truncate">${escapeHtml(sec.name)}</span>
                    <span class="text-[10px] text-[#9E7B3B] bg-[#FAF5EC] px-1.5 py-0.2 rounded font-mono font-medium border border-[#EADBCA]">Position ${position}</span>
                </div>
            `;

            // Placement Dropdown
            const placementWrap = document.createElement('div');
            placementWrap.className = 'flex items-center gap-1.5';
            const placementLabel = document.createElement('span');
            placementLabel.className = 'text-[10px] font-semibold uppercase tracking-wider text-[#8C877F] shrink-0';
            placementLabel.textContent = 'Placement:';

            const placementSelect = document.createElement('select');
            placementSelect.className = 'text-[11px] font-medium text-[#1C1B1A] bg-[#FAF8F5] border border-[#DCD6CC] rounded-[5px] px-2 py-1 focus:outline-none focus:border-[#BFA16A] max-w-full sm:max-w-[280px] cursor-pointer';
            placementSlots.forEach(slot => {
                const opt = document.createElement('option');
                opt.value = slot.value;
                opt.textContent = slot.label;
                if (slot.value === item.position) opt.selected = true;
                placementSelect.appendChild(opt);
            });
            placementSelect.onchange = (e) => updateSectionPosition(index, e.target.value);

            placementWrap.appendChild(placementLabel);
            placementWrap.appendChild(placementSelect);
            titleBox.appendChild(placementWrap);

            leftCol.appendChild(positionBadge);
            leftCol.appendChild(thumbBox);
            leftCol.appendChild(titleBox);

            // Right: Position Controls (Move Up, Move Down, Edit, Remove)
            const rightCol = document.createElement('div');
            rightCol.className = 'flex items-center gap-1.5 self-end lg:self-center flex-shrink-0';

            // Move Up Button
            const upBtn = document.createElement('button');
            upBtn.type = 'button';
            upBtn.title = isFirst ? 'Already at top of page' : 'Move Up (Appear earlier on page)';
            upBtn.disabled = isFirst;
            upBtn.className = `p-1.5 rounded-[5px] border text-xs flex items-center gap-1 transition ${isFirst ? 'opacity-30 cursor-not-allowed border-[#E8E4DC] text-gray-400 bg-gray-50' : 'cursor-pointer border-[#DCD6CC] text-[#4B4845] hover:bg-[#FAF8F5] hover:text-[#9E7B3B] hover:border-[#BFA16A] bg-white'}`;
            upBtn.innerHTML = `
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                <span class="text-[11px] font-medium hidden md:inline">Up</span>
            `;
            upBtn.onclick = () => moveSection(index, -1);

            // Move Down Button
            const downBtn = document.createElement('button');
            downBtn.type = 'button';
            downBtn.title = isLast ? 'Already at bottom of page' : 'Move Down (Appear later on page)';
            downBtn.disabled = isLast;
            downBtn.className = `p-1.5 rounded-[5px] border text-xs flex items-center gap-1 transition ${isLast ? 'opacity-30 cursor-not-allowed border-[#E8E4DC] text-gray-400 bg-gray-50' : 'cursor-pointer border-[#DCD6CC] text-[#4B4845] hover:bg-[#FAF8F5] hover:text-[#9E7B3B] hover:border-[#BFA16A] bg-white'}`;
            downBtn.innerHTML = `
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                <span class="text-[11px] font-medium hidden md:inline">Down</span>
            `;
            downBtn.onclick = () => moveSection(index, 1);

            // Remove Button
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.title = 'Remove from this page';
            removeBtn.className = 'p-1.5 rounded-[5px] border border-red-200 text-red-500 hover:bg-red-50 hover:border-red-300 text-xs flex items-center gap-1 transition cursor-pointer ml-1 bg-white';
            removeBtn.innerHTML = `
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span class="text-[11px] font-medium hidden md:inline">Remove</span>
            `;
            removeBtn.onclick = () => removeSection(key);

            // In-Place Edit Section Content Button
            const editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.title = 'Edit section content, text & items';
            editBtn.className = 'p-1.5 rounded-[5px] border border-[#BFA16A]/50 bg-[#FAF5EC] text-[#9E7B3B] hover:bg-[#BFA16A] hover:text-white text-xs flex items-center gap-1 transition cursor-pointer font-medium shadow-2xs ml-0.5';
            editBtn.innerHTML = `
                <svg class="w-3.5 h-3.5 text-[#BFA16A] group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span class="text-[11px] font-semibold">Edit</span>
            `;
            editBtn.onclick = () => openGlobalSectionEditor(key);

            rightCol.appendChild(upBtn);
            rightCol.appendChild(downBtn);
            rightCol.appendChild(editBtn);
            rightCol.appendChild(removeBtn);

            itemEl.appendChild(leftCol);
            itemEl.appendChild(rightCol);

            container.appendChild(itemEl);

            // Add ordered hidden inputs for form submission
            const keyInput = document.createElement('input');
            keyInput.type = 'hidden';
            keyInput.name = `global_sections[${index}][key]`;
            keyInput.value = key;
            hiddenContainer.appendChild(keyInput);

            const posInput = document.createElement('input');
            posInput.type = 'hidden';
            posInput.name = `global_sections[${index}][position]`;
            posInput.value = item.position;
            hiddenContainer.appendChild(posInput);
        });
    }

    // Render Available Library Cards Grid
    function renderLibraryCards() {
        Object.keys(allSectionsInfo).forEach(key => {
            const card = document.getElementById('gs-card-' + key);
            const badge = document.getElementById('gs-card-badge-' + key);
            const badgeText = document.getElementById('gs-card-badge-text-' + key);
            const btn = document.getElementById('gs-card-btn-' + key);

            if (!card || !btn) return;

            const index = selectedItems.findIndex(item => item.key === key);
            const isSelected = (index !== -1);

            if (isSelected) {
                // Card is added to page
                card.className = 'rounded-[10px] border-2 border-[#BFA16A] bg-[#FAF5EC]/30 shadow-md ring-2 ring-[#BFA16A]/20 transition-all duration-200 overflow-hidden flex flex-col group';
                
                if (badge && badgeText) {
                    badge.classList.remove('hidden');
                    badge.className = 'absolute top-2.5 right-2.5 px-2.5 py-1 rounded-[4px] text-[11px] font-semibold flex items-center gap-1.5 shadow-sm transition-all bg-emerald-600 text-white';
                    badgeText.textContent = 'Position #' + (index + 1);
                }

                btn.className = 'w-full py-2 px-3 rounded-[6px] text-xs font-semibold uppercase tracking-wider transition-all duration-150 flex items-center justify-center gap-1.5 cursor-pointer bg-white border border-red-300 text-red-600 hover:bg-red-50';
                btn.innerHTML = `
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Remove from Page</span>
                `;
            } else {
                // Card is not added
                card.className = 'rounded-[10px] border border-[#E8E4DC] bg-white transition-all duration-200 overflow-hidden flex flex-col group shadow-xs hover:shadow-md';
                
                if (badge) {
                    badge.classList.add('hidden');
                }

                btn.className = 'w-full py-2 px-3 rounded-[6px] text-xs font-semibold uppercase tracking-wider transition-all duration-150 flex items-center justify-center gap-1.5 cursor-pointer text-white shadow-xs hover:shadow-md';
                btn.style.background = 'linear-gradient(135deg, #C5A47E 0%, #B89562 100%)';
                btn.innerHTML = `
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Add to Page</span>
                `;
            }
        });
    }

    // Toggle Section (Add or remove)
    function toggleGlobalSection(key) {
        const index = selectedItems.findIndex(item => item.key === key);
        if (index === -1) {
            const info = allSectionsInfo[key] || {};
            let defaultPos = 'bottom';
            if (info.isCalculator && validSlotValues.has('after:hero')) {
                defaultPos = 'after:hero';
            }
            selectedItems.push({ key: key, position: defaultPos });
        } else {
            selectedItems.splice(index, 1);
        }
        renderGlobalSectionsUI();
    }

    // Remove Section
    function removeSection(key) {
        const index = selectedItems.findIndex(item => item.key === key);
        if (index !== -1) {
            selectedItems.splice(index, 1);
            renderGlobalSectionsUI();
        }
    }

    // Update section placement slot directly from dropdown
    function updateSectionPosition(index, newPosition) {
        if (!selectedItems[index]) return;
        selectedItems[index].position = newPosition;
        renderGlobalSectionsUI();
    }

    // Move Section Up or Down (within slot or across page slots)
    function moveSection(index, direction) {
        if (!selectedItems[index]) return;
        const currentSlotIdx = getSlotIndex(selectedItems[index].position);
        const neighborIdx = index + direction;

        if (
            neighborIdx >= 0 &&
            neighborIdx < selectedItems.length &&
            getSlotIndex(selectedItems[neighborIdx].position) === currentSlotIdx
        ) {
            // Swap with adjacent global section in the same slot
            const temp = selectedItems[index];
            selectedItems[index] = selectedItems[neighborIdx];
            selectedItems[neighborIdx] = temp;
        } else {
            // Move to previous or next placement slot on the page
            const targetSlotIdx = currentSlotIdx + direction;
            if (targetSlotIdx < 0 || targetSlotIdx >= placementSlots.length) return;
            selectedItems[index].position = placementSlots[targetSlotIdx].value;
        }

        renderGlobalSectionsUI();
    }

    // Update count badge
    function updateCountBadge() {
        const countText = document.getElementById('selectedCountText');
        if (countText) {
            countText.textContent = selectedItems.length;
        }
        // If tab badge in parent pages form exists:
        const pageTabBadge = document.getElementById('pageTabGsCountBadge');
        if (pageTabBadge) {
            pageTabBadge.textContent = selectedItems.length;
        }
    }

    // Helper: escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    // Modal In-Place Global Section Editor
    function openGlobalSectionEditor(key) {
        const modal = document.getElementById('globalSectionModalOverlay');
        const content = document.getElementById('globalSectionModalContent');
        if (!modal || !content) return;

        // Ensure modal & toast live directly under <body> so they are never nested inside a parent <form>
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        const toast = document.getElementById('gsToastNotification');
        if (toast && toast.parentElement !== document.body) {
            document.body.appendChild(toast);
        }

        modal.classList.remove('hidden');
        content.innerHTML = `
            <div class="py-24 text-center">
                <svg class="w-8 h-8 mx-auto animate-spin text-[#BFA16A]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <p class="mt-3 text-xs font-semibold text-[#8C877F] uppercase tracking-wider">Loading Section Editor...</p>
            </div>
        `;

        fetch(`/admin/global-sections/${encodeURIComponent(key)}/modal-form`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Failed to load section editor');
            return res.text();
        })
        .then(html => {
            content.innerHTML = html;
            // Initialize Summernote if modal body editor exists
            if (window.jQuery && $.fn.summernote && $('#modalSummernoteBody').length) {
                $('#modalSummernoteBody').summernote({
                    placeholder: 'Write section content...',
                    tabsize: 2,
                    height: 120,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            }
        })
        .catch(err => {
            console.error(err);
            content.innerHTML = `
                <div class="p-8 text-center text-red-600">
                    <p class="text-sm font-semibold">Failed to load section data.</p>
                    <p class="text-xs text-[#8C877F] mt-1">${escapeHtml(err.message)}</p>
                    <button type="button" onclick="closeGlobalSectionModal()" class="mt-4 px-4 py-2 bg-white border border-[#DCD6CC] rounded-[6px] text-xs font-medium text-[#4B4845]">Close</button>
                </div>
            `;
        });
    }

    function closeGlobalSectionModal() {
        const modal = document.getElementById('globalSectionModalOverlay');
        if (window.jQuery && $.fn.summernote && $('#modalSummernoteBody').length) {
            try {
                if ($('#modalSummernoteBody').next().hasClass('note-editor')) {
                    $('#modalSummernoteBody').summernote('destroy');
                }
            } catch(e) {}
        }
        if (modal) modal.classList.add('hidden');
    }

    function submitAjaxGlobalSectionForm() {
        const form = document.getElementById('ajaxGlobalSectionEditForm') || document.getElementById('ajaxGlobalSectionForm');
        if (!form) return;

        // Sync Summernote WYSIWYG
        if (window.jQuery && $.fn.summernote && $('#modalSummernoteBody').length) {
            try {
                const html = $('#modalSummernoteBody').summernote('code');
                $('#modalSummernoteBody').val(html);
            } catch(e) {}
        }

        const saveBtn = document.getElementById('modalSaveBtn');
        const spinner = document.getElementById('modalSaveSpinner');
        const saveText = document.getElementById('modalSaveText');

        if (saveBtn) saveBtn.disabled = true;
        if (spinner) spinner.classList.remove('hidden');
        if (saveText) saveText.textContent = 'Saving...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(async res => {
            const data = await res.json().catch(() => null);
            if (!res.ok) {
                const err = (data && data.message) ? data.message : 'Server returned status ' + res.status;
                throw new Error(err);
            }
            return data;
        })
        .then(data => {
            if (data && data.success) {
                // Update local registry
                const key = data.section.section_key;
                if (allSectionsInfo[key]) {
                    allSectionsInfo[key].name = data.section.name;
                    if (data.section.screenshot) {
                        allSectionsInfo[key].screenshot = data.section.screenshot;
                    }
                }
                // Update visible card title in library grid if present
                const cardTitleEl = document.querySelector(`#gs-card-${key} h4`);
                if (cardTitleEl) {
                    cardTitleEl.textContent = data.section.name;
                }
                // Re-render the ordered sections list
                renderGlobalSectionsUI();

                // Show Toast & Close
                showGsToast(data.message || 'Section updated successfully!');
                closeGlobalSectionModal();
            } else {
                alert((data && data.message) ? data.message : 'Could not save section.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error saving section: ' + err.message);
        })
        .finally(() => {
            if (saveBtn) saveBtn.disabled = false;
            if (spinner) spinner.classList.add('hidden');
            if (saveText) saveText.textContent = 'Save Section Changes';
        });
    }

    function modalAddRepeaterRow() {
        const container = document.getElementById('modalRepeaterRows');
        const empty = document.getElementById('modalRepeaterEmpty');
        if (empty) empty.classList.add('hidden');
        if (!container) return;

        const currentRows = container.querySelectorAll('.modal-repeater-row');
        const idx = currentRows.length;
        const hasItemImages = container.dataset.hasItemImages === '1';
        const isInsights = container.dataset.isInsights === '1';

        const categoryHtml = isInsights ? `
            <div>
                <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">Category Badge</label>
                <input type="text" name="items[${idx}][subtitle]" value="MARKET INSIGHT" placeholder="e.g. INVESTMENT GUIDE" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
            </div>
        ` : '';

        const imageHtml = hasItemImages ? `
            <div class="pt-1 border-t border-[#EAE6DF]/70">
                <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1.5">Card Image (Upload or Filename / URL)</label>
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2.5">
                    <div class="w-14 h-10 rounded-[5px] overflow-hidden border border-[#DCD6CC] bg-white shrink-0 flex items-center justify-center">
                        <img src="" alt="Preview" class="modal-item-img-preview w-full h-full object-cover hidden">
                        <span class="modal-item-img-empty text-[9px] text-[#8C877F]">No Img</span>
                    </div>
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                        <input type="file" name="items[${idx}][image_file]" accept="image/*" onchange="previewModalItemImage(this)" class="w-full text-[11px] text-[#4B4845] file:mr-2 file:py-1 file:px-2 file:rounded file:border file:border-[#DCD6CC] file:text-[10px] file:bg-[#FAF8F5] bg-white p-1 rounded-[5px] border border-[#DCD6CC]">
                        <input type="text" name="items[${idx}][image]" value="" placeholder="e.g. outlook.png or /uploads/..." class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-mono text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                    </div>
                </div>
            </div>
        ` : '';

        const row = document.createElement('div');
        row.className = 'modal-repeater-row border border-[#E8E4DC] rounded-[8px] bg-[#FAF8F5] p-3 space-y-2.5 relative';
        row.dataset.index = idx;
        row.innerHTML = `
            <div class="flex items-center justify-between border-b border-[#EAE6DF] pb-1.5">
                <span class="text-[11px] font-bold text-[#9E7B3B] uppercase tracking-wider">Item #${idx + 1}</span>
                <button type="button" onclick="modalRemoveRepeaterRow(this)" class="text-[11px] text-red-500 hover:text-red-700 font-medium flex items-center gap-1 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Remove</span>
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">${isInsights ? 'Article Headline (Line 1)' : 'Title / Figure'}</label>
                    <input type="text" name="items[${idx}][title]" value="" placeholder="${isInsights ? 'e.g. VILLA VS APARTMENT:' : 'e.g. 500+ or Title'}" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs font-semibold text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-[#4B4845] uppercase tracking-wider mb-1">${isInsights ? 'Article Subtitle (Line 2)' : 'Description / Text'}</label>
                    <input type="text" name="items[${idx}][text]" value="" placeholder="${isInsights ? 'e.g. WHICH IS RIGHT FOR YOU?' : 'e.g. Description or label'}" class="w-full px-2.5 py-1.5 rounded-[5px] bg-white border border-[#DCD6CC] text-xs text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                </div>
            </div>
            ${categoryHtml}
            ${imageHtml}
        `;
        container.appendChild(row);
    }

    function previewModalShowcaseImage(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const preview = document.getElementById('modalShowcaseImgPreview');
        const empty = document.getElementById('modalShowcaseImgEmpty');
        const reader = new FileReader();
        reader.onload = function (e) {
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            if (empty) {
                empty.classList.add('hidden');
            }
        };
        reader.readAsDataURL(file);
    }

    function previewModalItemImage(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const row = input.closest('.modal-repeater-row');
        if (!row) return;
        const preview = row.querySelector('.modal-item-img-preview');
        const empty = row.querySelector('.modal-item-img-empty');
        const reader = new FileReader();
        reader.onload = function (e) {
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            if (empty) {
                empty.classList.add('hidden');
            }
        };
        reader.readAsDataURL(file);
    }

    function modalRemoveRepeaterRow(btn) {
        const row = btn.closest('.modal-repeater-row');
        if (!row) return;
        row.remove();

        const container = document.getElementById('modalRepeaterRows');
        const rows = container ? container.querySelectorAll('.modal-repeater-row') : [];
        if (rows.length === 0) {
            const empty = document.getElementById('modalRepeaterEmpty');
            if (empty) empty.classList.remove('hidden');
        } else {
            rows.forEach((r, i) => {
                r.dataset.index = i;
                const title = r.querySelector('.text-\\[11px\\].font-bold');
                if (title) title.textContent = 'Item #' + (i + 1);
                r.querySelectorAll('input').forEach(input => {
                    input.name = input.name.replace(/items\[\d+\]/, `items[${i}]`);
                });
            });
        }
    }

    function showGsToast(message) {
        const toast = document.getElementById('gsToastNotification');
        const msgEl = document.getElementById('gsToastMessage');
        if (!toast) return;
        if (msgEl) msgEl.textContent = message || 'Saved successfully';
        toast.classList.remove('opacity-0', 'translate-y-20', 'pointer-events-none');
        toast.classList.add('opacity-100', 'translate-y-0');
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-20', 'pointer-events-none');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 3500);
    }

    // Render initially
    renderGlobalSectionsUI();
</script>
