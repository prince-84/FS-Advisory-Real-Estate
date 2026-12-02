'use client';

import React, { useState, useEffect, useMemo } from 'react';
import { 
  ArrowLeft,
  Check, 
  Sparkles, 
  Layers, 
  Search, 
  SlidersHorizontal,
  Globe,
  FileText,
  Eye,
  ArrowRight,
  HelpCircle,
  Compass,
  X,
  ZoomIn,
  ImageIcon,
  CheckCircle2,
  LayoutList,
  LayoutGrid
} from 'lucide-react';
import { PageItem, PageTemplate, PageStatus, PageBlock } from '@/types/cms';
import { GLOBAL_SECTIONS_CATALOG, GlobalSectionDefinition } from '@/data/globalSectionsCatalog';

interface CreatePageViewProps {
  onBack: () => void;
  onCreatePage: (newPage: PageItem) => void;
}

export const CreatePageView: React.FC<CreatePageViewProps> = ({
  onBack,
  onCreatePage,
}) => {
  const [title, setTitle] = useState('');
  const [slug, setSlug] = useState('');
  const [template, setTemplate] = useState<PageTemplate>('Custom');
  const [isSlugManuallyEdited, setIsSlugManuallyEdited] = useState(false);
  const [targetStatus, setTargetStatus] = useState<PageStatus>('Published');

  // Selected global section IDs to include on page creation
  const [selectedSectionIds, setSelectedSectionIds] = useState<string[]>([
    'global-hero',
    'global-whoweare',
    'global-featured-opps',
    'global-reviews',
    'global-buyerguide',
  ]);

  const [sectionSearch, setSectionSearch] = useState('');
  const [categoryFilter, setCategoryFilter] = useState<string>('All');
  // Display mode: 'full' (full width 1-column scrollable stream) vs 'grid' (multi-column)
  const [displayMode, setDisplayMode] = useState<'full' | 'grid'>('full');

  // Enlarge screenshot preview modal state
  const [previewModalSection, setPreviewModalSection] = useState<GlobalSectionDefinition | null>(null);

  // SEO state
  const [metaTitle, setMetaTitle] = useState('');
  const [metaDescription, setMetaDescription] = useState('');
  const [metaKeywords, setMetaKeywords] = useState('');

  // Auto-generate slug from title unless manually edited
  useEffect(() => {
    if (!isSlugManuallyEdited) {
      const generatedSlug = title
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
      setSlug(generatedSlug);
    }
  }, [title, isSlugManuallyEdited]);

  // Categories list
  const categories = useMemo(() => {
    const set = new Set<string>();
    GLOBAL_SECTIONS_CATALOG.forEach((s) => set.add(s.category));
    return ['All', ...Array.from(set)];
  }, []);

  // Filtered sections in catalog
  const filteredSections = useMemo(() => {
    return GLOBAL_SECTIONS_CATALOG.filter((sec) => {
      const matchesSearch =
        sec.title.toLowerCase().includes(sectionSearch.toLowerCase()) ||
        sec.description.toLowerCase().includes(sectionSearch.toLowerCase()) ||
        sec.pageOrigin.toLowerCase().includes(sectionSearch.toLowerCase());
      const matchesCategory =
        categoryFilter === 'All' || sec.category === categoryFilter;
      return matchesSearch && matchesCategory;
    });
  }, [sectionSearch, categoryFilter]);

  const toggleSection = (id: string) => {
    setSelectedSectionIds((prev) =>
      prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id]
    );
  };

  const handleSelectAll = () => {
    setSelectedSectionIds(GLOBAL_SECTIONS_CATALOG.map((s) => s.id));
  };

  const handleClearAll = () => {
    setSelectedSectionIds([]);
  };

  const handleSelectRecommended = () => {
    setSelectedSectionIds([
      'global-hero',
      'global-whoweare',
      'global-featured-opps',
      'global-reviews',
      'global-buyerguide',
    ]);
  };

  const handleSave = (statusOverride?: PageStatus) => {
    if (!title.trim()) {
      alert('Please enter a Page Title before creating.');
      return;
    }

    const finalSlug = slug.trim() || title.toLowerCase().replace(/\s+/g, '-');
    const finalStatus = statusOverride || targetStatus;

    // Build blocks from chosen global sections (or default starter if none chosen)
    let blocks: PageBlock[] = [];
    if (selectedSectionIds.length > 0) {
      blocks = selectedSectionIds
        .map((secId, idx) => {
          const catalogItem = GLOBAL_SECTIONS_CATALOG.find((s) => s.id === secId);
          if (!catalogItem) return null;
          return {
            id: `block-${Date.now()}-${idx + 1}`,
            type: catalogItem.type,
            sectionKey: catalogItem.sectionKey,
            isVisible: true,
            content: {
              ...JSON.parse(JSON.stringify(catalogItem.defaultContent)),
              sectionName: `${idx + 1}. ${catalogItem.title}`,
            },
          };
        })
        .filter(Boolean) as PageBlock[];
    } else {
      blocks = [
        {
          id: `block-${Date.now()}-1`,
          type: 'text',
          sectionKey: 'HeroSection',
          isVisible: true,
          content: {
            title: title.trim(),
            subtitle: 'EXCLUSIVE ADVISORY',
            body: `Welcome to the ${title.trim()} dynamic page. Click on any block to edit its contents or use the block toolbar to add more sections.`,
            bgColor: 'white',
            alignment: 'left',
          },
        },
      ];
    }

    const newPage: PageItem = {
      id: `dynamic-page-${Date.now()}`,
      title: title.trim(),
      slug: finalSlug,
      status: finalStatus,
      template: template,
      isFixed: false,
      lastEdited: 'Just now',
      author: 'FS Advisory Admin',
      metaTitle: metaTitle.trim() || `${title.trim()} | FS Real Estate Dubai`,
      metaDescription: metaDescription.trim() || `Explore ${title.trim()} on FS Real Estate Advisory.`,
      metaKeywords: metaKeywords.trim(),
      blocks: blocks,
    };

    onCreatePage(newPage);
  };

  const templateOptions: PageTemplate[] = [
    'Custom',
    'Advisory',
    'Opportunities',
    'Insights',
    'About',
    'Services',
    'Legal',
    'Blank',
  ];

  return (
    <div className="space-y-6 pb-28 w-full">
      {/* Top Sticky Header - Full Width */}
      <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 sticky top-0 z-20 backdrop-blur-md bg-white/95">
        <div className="flex items-center gap-3.5">
          <button
            onClick={onBack}
            className="p-2.5 rounded-xl border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors cursor-pointer"
            title="Back to Pages"
          >
            <ArrowLeft className="w-5 h-5" />
          </button>
          <div>
            <div className="flex items-center gap-2">
              <span className="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                New Page Creation
              </span>
              <span className="text-xs text-slate-400">/</span>
              <span className="text-xs text-slate-500 font-mono">
                /{slug || 'untitled-page'}
              </span>
            </div>
            <h1 className="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-0.5">
              {title.trim() ? title : 'Create Dynamic Page'}
            </h1>
          </div>
        </div>

        {/* Top Actions */}
        <div className="flex items-center gap-2.5 shrink-0">
          <button
            type="button"
            onClick={onBack}
            className="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            onClick={() => handleSave('Draft')}
            className="px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-800 text-xs font-bold transition-colors cursor-pointer"
          >
            Save as Draft
          </button>
          <button
            type="button"
            onClick={() => handleSave('Published')}
            className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-md hover:shadow-lg flex items-center gap-2 cursor-pointer"
          >
            <Sparkles className="w-4 h-4" />
            <span>Create &amp; Open Editor</span>
          </button>
        </div>
      </div>

      {/* FULL WIDTH LINEAR FLOW */}

      {/* STEP 1: Page Identity & Route URL */}
      <section className="bg-white border border-slate-200 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 shadow-xs space-y-5 w-full">
        <div className="flex items-center justify-between pb-4 border-b border-slate-100">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
              01
            </div>
            <div>
              <h3 className="font-bold text-slate-900 text-base">Page Identity &amp; URL Route</h3>
              <p className="text-xs text-slate-500">Enter the title and configure route path for the live website</p>
            </div>
          </div>
          <span className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Step 1 of 3</span>
        </div>

        <div className="space-y-4">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
            {/* Page Title */}
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                Page Title <span className="text-red-500">*</span>
              </label>
              <input
                type="text"
                placeholder="e.g. Palm Jumeirah Ultra-Luxury Penthouses"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                className="w-full bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-base rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all font-semibold"
                autoFocus
              />
            </div>

            {/* URL Route Slug */}
            <div>
              <div className="flex items-center justify-between mb-1.5">
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                  Route Slug / URL Path
                </label>
                <span className="text-[11px] text-slate-400">
                  {isSlugManuallyEdited ? 'Custom Slug' : 'Auto-generated from title'}
                </span>
              </div>
              <div className="flex items-center rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-3 focus-within:ring-2 focus-within:ring-blue-600 focus-within:bg-white transition-all">
                <span className="text-xs font-mono text-slate-400 select-none">
                  fs-realestate-advisory.ae/
                </span>
                <input
                  type="text"
                  placeholder="palm-jumeirah-penthouses"
                  value={slug}
                  onChange={(e) => {
                    setSlug(e.target.value);
                    setIsSlugManuallyEdited(true);
                  }}
                  className="flex-1 bg-transparent border-none text-slate-900 placeholder:text-slate-400 text-xs font-mono font-bold focus:outline-none pl-1"
                />
                {isSlugManuallyEdited && (
                  <button
                    type="button"
                    onClick={() => setIsSlugManuallyEdited(false)}
                    className="text-[10px] text-blue-600 font-bold hover:underline ml-2"
                  >
                    Reset
                  </button>
                )}
              </div>
            </div>
          </div>

          {/* Template Preset Chips */}
          <div className="pt-2">
            <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
              Template Preset
            </label>
            <div className="flex flex-wrap gap-2">
              {templateOptions.map((t) => (
                <button
                  key={t}
                  type="button"
                  onClick={() => setTemplate(t)}
                  className={`px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                    template === t
                      ? 'bg-blue-600 text-white shadow-xs'
                      : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 border border-slate-200'
                  }`}
                >
                  {t}
                </button>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* STEP 2: Choose Starter Sections with Visual Screenshots (Full Page Width) */}
      <section className="bg-white border border-slate-200 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 shadow-xs space-y-5 w-full">
        <div className="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
              02
            </div>
            <div>
              <div className="flex items-center gap-2">
                <h3 className="font-bold text-slate-900 text-base">
                  Choose Page Sections with Visual Screenshots
                </h3>
                <span className="text-xs bg-blue-50 text-blue-700 font-bold px-2.5 py-0.5 rounded-full border border-blue-200">
                  {selectedSectionIds.length} Selected
                </span>
              </div>
              <p className="text-xs text-slate-500 mt-0.5">
                Each card shows the live visual screenshot. Click any card to toggle selection or click &quot;View Screenshot&quot; to inspect full size.
              </p>
            </div>
          </div>

          {/* Quick Preset Buttons & View Mode Switcher */}
          <div className="flex flex-wrap items-center justify-between gap-3 text-xs">
            <div className="flex items-center gap-1.5">
              <button
                type="button"
                onClick={handleSelectRecommended}
                className="px-3.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-xl font-bold transition-colors cursor-pointer"
              >
                ⭐ Recommended (5)
              </button>
              <button
                type="button"
                onClick={handleSelectAll}
                className="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition-colors cursor-pointer"
              >
                Select All
              </button>
              <button
                type="button"
                onClick={handleClearAll}
                className="px-3.5 py-1.5 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-xl font-semibold transition-colors cursor-pointer"
              >
                Clear
              </button>
            </div>

            {/* Display Switcher: Full Page (1-Column) vs Grid View */}
            <div className="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200">
              <button
                type="button"
                onClick={() => setDisplayMode('full')}
                className={`px-3 py-1.5 rounded-lg font-bold text-xs transition-all flex items-center gap-1.5 cursor-pointer ${
                  displayMode === 'full'
                    ? 'bg-white text-blue-600 shadow-2xs'
                    : 'text-slate-600 hover:text-slate-900'
                }`}
                title="Full width single-column scrolling"
              >
                <LayoutList className="w-3.5 h-3.5" />
                <span>Full Page (1-Column)</span>
              </button>
              <button
                type="button"
                onClick={() => setDisplayMode('grid')}
                className={`px-3 py-1.5 rounded-lg font-bold text-xs transition-all flex items-center gap-1.5 cursor-pointer ${
                  displayMode === 'grid'
                    ? 'bg-white text-blue-600 shadow-2xs'
                    : 'text-slate-600 hover:text-slate-900'
                }`}
                title="Multi-column grid view"
              >
                <LayoutGrid className="w-3.5 h-3.5" />
                <span>Grid View</span>
              </button>
            </div>
          </div>
        </div>

        {/* Filter Search & Category Tabs */}
        <div className="space-y-3">
          <div className="relative">
            <Search className="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
            <input
              type="text"
              placeholder="Search sections by name, keyword, or page origin..."
              value={sectionSearch}
              onChange={(e) => setSectionSearch(e.target.value)}
              className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white"
            />
          </div>

          {/* Category Filter Tabs */}
          <div className="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
            {categories.map((cat) => (
              <button
                key={cat}
                type="button"
                onClick={() => setCategoryFilter(cat)}
                className={`px-3 py-1.5 text-xs font-bold rounded-xl shrink-0 transition-colors cursor-pointer ${
                  categoryFilter === cat
                    ? 'bg-blue-600 text-white shadow-xs'
                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70 border border-slate-200'
                }`}
              >
                {cat}
              </button>
            ))}
          </div>
        </div>

        {/* SECTION CARDS: FULL WIDTH 1-COLUMN FEED (Default) OR GRID */}
        {displayMode === 'full' ? (
          <div className="flex flex-col gap-6 pt-2 w-full">
            {filteredSections.map((sec) => {
              const isChecked = selectedSectionIds.includes(sec.id);
              return (
                <div
                  key={sec.id}
                  onClick={() => toggleSection(sec.id)}
                  className={`w-full rounded-2xl sm:rounded-3xl border transition-all cursor-pointer overflow-hidden group select-none bg-white flex flex-col ${
                    isChecked
                      ? 'border-blue-600 ring-2 ring-blue-600/25 shadow-md'
                      : 'border-slate-200 hover:border-blue-400 hover:shadow-sm'
                  }`}
                >
                  {/* Cinematic Full-Width Preview Banner */}
                  <div className={`relative w-full aspect-[21/9] sm:aspect-[2.6/1] min-h-[170px] max-h-[340px] overflow-hidden border-b border-slate-100 flex items-center justify-center ${
                    sec.category === 'Stats & Metrics' ? 'bg-white p-4 sm:p-6' : 'bg-slate-950'
                  }`}>
                    <img
                      src={sec.previewImage || '/home_hero.png'}
                      alt={sec.title}
                      className={`w-full h-full transition-transform duration-300 ${
                        sec.category === 'Stats & Metrics'
                          ? 'object-contain object-center max-h-[180px] group-hover:scale-[1.01]'
                          : 'object-cover object-top group-hover:scale-[1.015]'
                      }`}
                      onError={(e) => {
                        (e.target as HTMLImageElement).src = '/home_hero.png';
                      }}
                    />
                    {/* Gradient Overlay for crisp legibility (only for non-stats banners) */}
                    {sec.category !== 'Stats & Metrics' && (
                      <div className="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-black/35 pointer-events-none" />
                    )}

                    {/* Top-Left: Selection Action Pill */}
                    <div className="absolute top-3.5 left-3.5 z-10">
                      {isChecked ? (
                        <div className="px-3.5 py-1.5 rounded-xl bg-blue-600 text-white font-bold text-xs flex items-center gap-2 shadow-lg">
                          <Check className="w-4 h-4 stroke-[3]" />
                          <span>Included in Page</span>
                        </div>
                      ) : (
                        <div className="px-3.5 py-1.5 rounded-xl bg-slate-900/85 backdrop-blur-md text-white font-semibold text-xs flex items-center gap-2 border border-white/20 hover:border-white/50 transition-colors shadow-md">
                          <div className="w-4 h-4 rounded border border-slate-300 bg-black/30" />
                          <span>Click to Add</span>
                        </div>
                      )}
                    </div>

                    {/* Top-Right: Origin Badge & Inspect Button */}
                    <div className="absolute top-3.5 right-3.5 z-10 flex items-center gap-2">
                      <span className="text-xs px-2.5 py-1 bg-slate-900/85 backdrop-blur-md text-white font-bold rounded-lg border border-white/20">
                        {sec.pageOrigin}
                      </span>
                      <button
                        type="button"
                        onClick={(e) => {
                          e.stopPropagation();
                          setPreviewModalSection(sec);
                        }}
                        className="px-3 py-1.5 rounded-lg bg-black/60 hover:bg-blue-600 text-white text-xs font-bold backdrop-blur-md transition-colors flex items-center gap-1.5 shadow-sm cursor-pointer"
                        title="Inspect Full Screenshot"
                      >
                        <ZoomIn className="w-3.5 h-3.5" />
                        <span>Inspect</span>
                      </button>
                    </div>

                    {/* Bottom Image Caption & Details */}
                    <div className="absolute bottom-3.5 left-4 right-4 z-10 flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                      <div>
                        <h4 className="text-white font-bold text-base sm:text-lg drop-shadow-md">
                          {sec.title}
                        </h4>
                        <p className="text-white/85 text-xs sm:text-sm drop-shadow-sm line-clamp-1 max-w-3xl">
                          {sec.description}
                        </p>
                      </div>
                      <span className="text-xs text-white/90 bg-black/50 px-2.5 py-1 rounded-lg backdrop-blur-xs font-medium self-start sm:self-auto shrink-0">
                        {sec.category}
                      </span>
                    </div>
                  </div>

                  {/* Card Bottom Meta Bar */}
                  <div className="p-3.5 sm:p-4 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div className="flex items-center gap-2 text-slate-600">
                      <span className="font-bold text-slate-900">{sec.title}</span>
                      <span className="text-slate-300">•</span>
                      <span className="text-blue-700 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-md font-semibold text-[11px]">
                        {sec.category}
                      </span>
                      <span className="text-slate-400 font-mono text-[11px]">{sec.type}</span>
                    </div>

                    <div className="flex items-center gap-3">
                      <button
                        type="button"
                        onClick={(e) => {
                          e.stopPropagation();
                          setPreviewModalSection(sec);
                        }}
                        className="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors cursor-pointer"
                      >
                        <Eye className="w-3.5 h-3.5" />
                        <span>View Screenshot</span>
                      </button>
                      <span className={`text-xs font-bold ${isChecked ? 'text-blue-600' : 'text-slate-400'}`}>
                        {isChecked ? '✓ Selected' : 'Not added'}
                      </span>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        ) : (
          /* Multi-Column Grid View */
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 pt-2">
            {filteredSections.map((sec) => {
              const isChecked = selectedSectionIds.includes(sec.id);
              return (
                <div
                  key={sec.id}
                  onClick={() => toggleSection(sec.id)}
                  className={`rounded-2xl border transition-all cursor-pointer flex flex-col overflow-hidden group select-none bg-white ${
                    isChecked
                      ? 'border-blue-600 ring-2 ring-blue-600/20 shadow-md'
                      : 'border-slate-200 hover:border-blue-400 hover:shadow-sm'
                  }`}
                >
                  {/* Visual Screenshot / Preview Banner */}
                  <div className={`relative aspect-[16/10] w-full overflow-hidden border-b border-slate-100 flex items-center justify-center ${
                    sec.category === 'Stats & Metrics' ? 'bg-white p-3' : 'bg-slate-950'
                  }`}>
                    <img
                      src={sec.previewImage || '/home_hero.png'}
                      alt={sec.title}
                      className={`w-full h-full transition-transform duration-300 ${
                        sec.category === 'Stats & Metrics'
                          ? 'object-contain object-center group-hover:scale-105'
                          : 'object-cover object-top group-hover:scale-105'
                      }`}
                      onError={(e) => {
                        (e.target as HTMLImageElement).src = '/home_hero.png';
                      }}
                    />
                    {sec.category !== 'Stats & Metrics' && (
                      <div className="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-black/25 pointer-events-none" />
                    )}

                    {/* Top-Left: Checkbox Selection Pill */}
                    <div className="absolute top-2.5 left-2.5 z-10">
                      {isChecked ? (
                        <div className="px-2.5 py-1 rounded-lg bg-blue-600 text-white font-bold text-xs flex items-center gap-1.5 shadow-md">
                          <Check className="w-3.5 h-3.5 stroke-[3]" />
                          <span>Included</span>
                        </div>
                      ) : (
                        <div className="px-2.5 py-1 rounded-lg bg-slate-900/80 backdrop-blur-md text-slate-300 font-medium text-xs flex items-center gap-1.5 border border-white/20 group-hover:border-white/50 transition-colors">
                          <div className="w-3.5 h-3.5 rounded border border-slate-400 bg-black/20" />
                          <span>Add</span>
                        </div>
                      )}
                    </div>

                    {/* Top-Right: Origin Badge & Inspect Button */}
                    <div className="absolute top-2.5 right-2.5 z-10 flex items-center gap-1.5">
                      <span className="text-[10px] px-2 py-0.5 bg-slate-900/85 backdrop-blur-md text-white font-bold rounded-md border border-white/20">
                        {sec.pageOrigin}
                      </span>
                      <button
                        type="button"
                        onClick={(e) => {
                          e.stopPropagation();
                          setPreviewModalSection(sec);
                        }}
                        className="px-2 py-1 rounded-md bg-black/60 hover:bg-blue-600 text-white text-[10px] font-bold backdrop-blur-md transition-colors flex items-center gap-1 shadow-sm"
                        title="Inspect Full Screenshot"
                      >
                        <ZoomIn className="w-3 h-3" />
                        <span>Inspect</span>
                      </button>
                    </div>

                    {/* Bottom Image Caption Bar */}
                    <div className="absolute bottom-2 left-2.5 right-2.5 z-10 flex items-center justify-between text-[11px] text-white/90 font-medium drop-shadow-md">
                      <span className="truncate max-w-[180px] font-semibold">{sec.title}</span>
                      <span className="text-[10px] text-white/80 bg-black/40 px-1.5 py-0.5 rounded backdrop-blur-xs">
                        {sec.category}
                      </span>
                    </div>
                  </div>

                  {/* Card Content Details */}
                  <div className="p-3.5 flex-1 flex flex-col justify-between space-y-2">
                    <div>
                      <h4 className="font-bold text-xs sm:text-sm text-slate-900 group-hover:text-blue-600 transition-colors truncate">
                        {sec.title}
                      </h4>
                      <p className="text-[11px] text-slate-500 line-clamp-2 leading-relaxed mt-1">
                        {sec.description}
                      </p>
                    </div>

                    <div className="pt-2 border-t border-slate-100 flex items-center justify-between">
                      <span className="text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">
                        {sec.category}
                      </span>

                      <button
                        type="button"
                        onClick={(e) => {
                          e.stopPropagation();
                          setPreviewModalSection(sec);
                        }}
                        className="text-[11px] font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors"
                      >
                        <Eye className="w-3.5 h-3.5" />
                        <span>Screenshot</span>
                      </button>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        )}

        {/* Selected Sequence Assembly Strip */}
        <div className="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-2.5 mt-2">
          <div className="flex items-center justify-between">
            <h4 className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
              <Compass className="w-4 h-4 text-blue-600" />
              <span>Assembly Order Preview ({selectedSectionIds.length} Blocks)</span>
            </h4>
            <span className="text-xs text-slate-400 font-medium">Assembled top-to-bottom on page</span>
          </div>

          {selectedSectionIds.length === 0 ? (
            <div className="p-3 bg-white border border-dashed border-slate-200 rounded-xl text-center text-xs text-slate-400">
              No sections selected. A blank starter hero section will be generated automatically.
            </div>
          ) : (
            <div className="flex flex-wrap gap-2 pt-1">
              {selectedSectionIds.map((secId, i) => {
                const sec = GLOBAL_SECTIONS_CATALOG.find((s) => s.id === secId);
                return (
                  <div
                    key={secId}
                    className="bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-800 flex items-center gap-2 shadow-2xs"
                  >
                    <span className="w-4 h-4 rounded-full bg-blue-100 text-blue-700 text-[10px] flex items-center justify-center font-bold">
                      {i + 1}
                    </span>
                    <span>{sec?.title || secId}</span>
                  </div>
                );
              })}
            </div>
          )}
        </div>
      </section>

      {/* STEP 3: Publication & SEO Settings (Clean linear cards) */}
      <section className="bg-white border border-slate-200 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-7 shadow-xs space-y-6 w-full">
        <div className="flex items-center justify-between pb-4 border-b border-slate-100">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xs">
              03
            </div>
            <div>
              <h3 className="font-bold text-slate-900 text-base">Publication &amp; SEO Metadata</h3>
              <p className="text-xs text-slate-500">Configure page publication status and search engine appearance</p>
            </div>
          </div>
          <span className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Step 3 of 3</span>
        </div>

        {/* Publication Status & Google SERP Preview in Balanced 2-Column Row */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
          {/* Publication Status */}
          <div className="space-y-3">
            <label className="text-xs font-bold uppercase tracking-wider text-slate-700 block">
              Initial Publishing Status
            </label>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <button
                type="button"
                onClick={() => setTargetStatus('Published')}
                className={`p-3.5 rounded-2xl border text-xs font-bold transition-all text-left flex items-center justify-between cursor-pointer ${
                  targetStatus === 'Published'
                    ? 'bg-emerald-50 text-emerald-800 border-emerald-300 ring-2 ring-emerald-500/20 shadow-xs'
                    : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'
                }`}
              >
                <div>
                  <div className="font-bold text-sm">✓ Publish Live</div>
                  <div className="text-[11px] text-slate-500 font-normal mt-0.5">Immediately active on website</div>
                </div>
                {targetStatus === 'Published' && (
                  <div className="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center">
                    <Check className="w-3.5 h-3.5 stroke-[3]" />
                  </div>
                )}
              </button>

              <button
                type="button"
                onClick={() => setTargetStatus('Draft')}
                className={`p-3.5 rounded-2xl border text-xs font-bold transition-all text-left flex items-center justify-between cursor-pointer ${
                  targetStatus === 'Draft'
                    ? 'bg-amber-50 text-amber-800 border-amber-300 ring-2 ring-amber-500/20 shadow-xs'
                    : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'
                }`}
              >
                <div>
                  <div className="font-bold text-sm">✎ Save as Draft</div>
                  <div className="text-[11px] text-slate-500 font-normal mt-0.5">Hidden from public until published</div>
                </div>
                {targetStatus === 'Draft' && (
                  <div className="w-5 h-5 rounded-full bg-amber-600 text-white flex items-center justify-center">
                    <Check className="w-3.5 h-3.5 stroke-[3]" />
                  </div>
                )}
              </button>
            </div>
          </div>

          {/* Live Google Search Preview */}
          <div className="space-y-3">
            <div className="flex items-center justify-between">
              <label className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <Globe className="w-4 h-4 text-blue-600" />
                <span>Google SERP Live Snippet Preview</span>
              </label>
              <span className="text-[10px] text-blue-600 font-bold bg-blue-50 px-2 py-0.5 rounded-full">
                Live Preview
              </span>
            </div>

            <div className="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
              <div className="text-[11px] text-slate-400 font-mono truncate">
                https://fs-realestate-advisory.ae/{slug || 'page'}
              </div>
              <div className="text-sm font-bold text-blue-700 truncate hover:underline cursor-pointer">
                {metaTitle || (title ? `${title} | FS Real Estate Dubai` : 'Page Title | FS Real Estate')}
              </div>
              <div className="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                {metaDescription || (title ? `Explore ${title} on FS Real Estate Advisory. Tailored luxury property portfolio strategies.` : 'Add a meta description to preview how your page appears on Google search results.')}
              </div>
            </div>
          </div>
        </div>

        {/* SEO Inputs */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
          <div>
            <div className="flex items-center justify-between mb-1.5">
              <label className="text-xs font-bold text-slate-700 uppercase">
                Meta Title
              </label>
              <span className="text-[10px] text-slate-400">
                {metaTitle.length}/60 chars
              </span>
            </div>
            <input
              type="text"
              placeholder="e.g. Palm Jumeirah Ultra-Luxury Showcase"
              value={metaTitle}
              onChange={(e) => setMetaTitle(e.target.value)}
              className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white"
            />
          </div>

          <div>
            <label className="text-xs font-bold text-slate-700 uppercase block mb-1.5">
              Meta Keywords
            </label>
            <input
              type="text"
              placeholder="dubai real estate, luxury villa, palm jumeirah"
              value={metaKeywords}
              onChange={(e) => setMetaKeywords(e.target.value)}
              className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white"
            />
          </div>

          <div className="md:col-span-2">
            <div className="flex items-center justify-between mb-1.5">
              <label className="text-xs font-bold text-slate-700 uppercase">
                Meta Description
              </label>
              <span className="text-[10px] text-slate-400">
                {metaDescription.length}/160 chars
              </span>
            </div>
            <textarea
              rows={2}
              placeholder="Search engine summary snippet for Google..."
              value={metaDescription}
              onChange={(e) => setMetaDescription(e.target.value)}
              className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white resize-none"
            />
          </div>
        </div>
      </section>

      {/* Bottom Sticky Action Footer - Full Width */}
      <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4 w-full">
        <div className="flex items-center gap-2 text-xs text-slate-500 font-medium">
          <CheckCircle2 className="w-4 h-4 text-emerald-600" />
          <span>
            Ready to create: <strong className="text-slate-800">{selectedSectionIds.length} sections selected</strong> for route <strong className="text-blue-600 font-mono">/{slug || 'untitled-page'}</strong>
          </span>
        </div>

        <div className="flex items-center gap-3">
          <button
            type="button"
            onClick={onBack}
            className="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            onClick={() => handleSave('Draft')}
            className="px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-800 text-xs font-bold transition-colors cursor-pointer"
          >
            Save as Draft
          </button>
          <button
            type="button"
            onClick={() => handleSave('Published')}
            className="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-md hover:shadow-lg flex items-center gap-2 cursor-pointer"
          >
            <Sparkles className="w-4 h-4" />
            <span>Create &amp; Open in Editor</span>
          </button>
        </div>
      </div>

      {/* FULL SCREENSHOT LIGHTBOX MODAL */}
      {previewModalSection && (
        <div 
          className="fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-md flex items-center justify-center p-4 animate-in fade-in duration-200"
          onClick={() => setPreviewModalSection(null)}
        >
          <div 
            className="bg-white rounded-3xl max-w-4xl w-full overflow-hidden shadow-2xl border border-slate-200 flex flex-col max-h-[90vh] animate-in zoom-in-95 duration-150"
            onClick={(e) => e.stopPropagation()}
          >
            {/* Modal Header */}
            <div className="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                  <ImageIcon className="w-5 h-5" />
                </div>
                <div>
                  <div className="flex items-center gap-2">
                    <h3 className="font-bold text-slate-900 text-base">{previewModalSection.title}</h3>
                    <span className="text-[10px] px-2 py-0.5 bg-blue-50 text-blue-700 font-bold rounded-md border border-blue-200">
                      {previewModalSection.pageOrigin} Page
                    </span>
                    <span className="text-[10px] px-2 py-0.5 bg-slate-100 text-slate-600 font-bold rounded-md">
                      {previewModalSection.category}
                    </span>
                  </div>
                  <p className="text-xs text-slate-500 mt-0.5">High-resolution visual layout screenshot</p>
                </div>
              </div>
              <button
                type="button"
                onClick={() => setPreviewModalSection(null)}
                className="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Modal Body: Full Image Display */}
            <div className={`p-6 overflow-y-auto flex-1 flex flex-col items-center justify-center min-h-[350px] ${
              previewModalSection.category === 'Stats & Metrics' ? 'bg-slate-100' : 'bg-slate-950/90'
            }`}>
              <div className={`w-full rounded-2xl overflow-hidden border shadow-2xl p-6 flex items-center justify-center ${
                previewModalSection.category === 'Stats & Metrics' ? 'bg-white border-slate-200' : 'bg-slate-900 border-white/10'
              }`}>
                <img
                  src={previewModalSection.previewImage || '/home_hero.png'}
                  alt={previewModalSection.title}
                  className="w-full h-auto max-h-[55vh] object-contain mx-auto"
                  onError={(e) => {
                    (e.target as HTMLImageElement).src = '/home_hero.png';
                  }}
                />
              </div>
              <p className="text-xs text-slate-400 mt-4 text-center max-w-xl leading-relaxed">
                {previewModalSection.description}
              </p>
            </div>

            {/* Modal Footer Actions */}
            <div className="px-6 py-4 bg-white border-t border-slate-100 flex items-center justify-between shrink-0">
              <span className="text-xs text-slate-500">
                Section Type: <strong className="text-slate-700">{previewModalSection.type}</strong>
              </span>

              <div className="flex items-center gap-2.5">
                <button
                  type="button"
                  onClick={() => setPreviewModalSection(null)}
                  className="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer"
                >
                  Close
                </button>
                <button
                  type="button"
                  onClick={() => {
                    toggleSection(previewModalSection.id);
                  }}
                  className={`px-5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer ${
                    selectedSectionIds.includes(previewModalSection.id)
                      ? 'bg-red-50 text-red-600 border border-red-200 hover:bg-red-100'
                      : 'bg-blue-600 text-white hover:bg-blue-700 shadow-md'
                  }`}
                >
                  {selectedSectionIds.includes(previewModalSection.id) ? (
                    <>
                      <X className="w-4 h-4" />
                      <span>Remove from Page</span>
                    </>
                  ) : (
                    <>
                      <Check className="w-4 h-4 stroke-[3]" />
                      <span>Include this Section</span>
                    </>
                  )}
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
