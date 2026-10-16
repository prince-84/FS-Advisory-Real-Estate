'use client';

import React, { useState, useEffect, useMemo } from 'react';
import { 
  X, 
  Check, 
  Sparkles, 
  Layers, 
  Search, 
  CheckSquare, 
  Square, 
  SlidersHorizontal,
  ChevronDown,
  ChevronUp
} from 'lucide-react';
import { PageItem, PageTemplate, PageStatus, PageBlock } from '@/types/cms';
import { GLOBAL_SECTIONS_CATALOG, GlobalSectionDefinition } from '@/data/globalSectionsCatalog';

interface CreatePageModalProps {
  isOpen: boolean;
  onClose: () => void;
  onCreatePage: (newPage: PageItem) => void;
}

export const CreatePageModal: React.FC<CreatePageModalProps> = ({
  isOpen,
  onClose,
  onCreatePage,
}) => {
  const [title, setTitle] = useState('');
  const [slug, setSlug] = useState('');
  const [template, setTemplate] = useState<PageTemplate>('Custom');
  const [isSlugManuallyEdited, setIsSlugManuallyEdited] = useState(false);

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
  const [isSeoOpen, setIsSeoOpen] = useState(false);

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

  if (!isOpen) return null;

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

  const handleSave = (status: PageStatus) => {
    if (!title.trim()) {
      alert('Please provide a page title.');
      return;
    }

    const finalSlug = slug.trim() || title.toLowerCase().replace(/\s+/g, '-');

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
      status: status,
      template: template,
      isFixed: false, // Totally dynamic page
      lastEdited: 'Just now',
      author: 'Admin',
      metaTitle: metaTitle.trim() || `${title.trim()} | FS Real Estate Dubai`,
      metaDescription: metaDescription.trim(),
      metaKeywords: metaKeywords.trim(),
      blocks: blocks,
    };

    onCreatePage(newPage);
    setTitle('');
    setSlug('');
    setMetaTitle('');
    setMetaDescription('');
    setMetaKeywords('');
    setTemplate('Custom');
    setIsSlugManuallyEdited(false);
    onClose();
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/50 backdrop-blur-xs animate-in fade-in duration-200 overflow-y-auto">
      <div className="bg-white border border-slate-200 rounded-3xl max-w-2xl w-full p-5 sm:p-7 shadow-2xl space-y-5 my-8 max-h-[92vh] flex flex-col">
        {/* Header */}
        <div className="flex items-center justify-between pb-3 border-b border-slate-100 shrink-0">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-xs">
              <Sparkles className="w-5 h-5" />
            </div>
            <div>
              <h3 className="text-lg font-bold text-slate-900 leading-tight">Create Dynamic Custom Page</h3>
              <p className="text-xs text-slate-500">Pick ready website sections with tick/check or build custom</p>
            </div>
          </div>
          <button
            onClick={onClose}
            className="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Scrollable Form Body */}
        <div className="space-y-4 overflow-y-auto pr-1 flex-1">
          {/* Page Title & Slug Row */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                Page Title <span className="text-red-500">*</span>
              </label>
              <input
                type="text"
                placeholder="e.g. Palm Jumeirah Ultra-Luxury Showcase"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
                className="w-full bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all font-medium"
                autoFocus
              />
            </div>

            <div>
              <div className="flex items-center justify-between mb-1.5">
                <label className="block text-xs font-bold uppercase tracking-wider text-slate-700">
                  URL Route Path
                </label>
                <span className="text-[10px] text-slate-400 font-mono">auto-generated</span>
              </div>
              <div className="relative">
                <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-mono text-slate-400">
                  /
                </span>
                <input
                  type="text"
                  placeholder="palm-jumeirah-showcase"
                  value={slug}
                  onChange={(e) => {
                    setSlug(e.target.value);
                    setIsSlugManuallyEdited(true);
                  }}
                  className="w-full bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-xs font-mono rounded-xl pl-7 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all font-medium"
                />
              </div>
            </div>
          </div>

          {/* SECTION LIBRARY CHECKLIST - CORE USER REQUEST */}
          <div className="bg-slate-50/80 border border-slate-200 rounded-2xl p-4 space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <div className="flex items-center gap-2">
                <Layers className="w-4 h-4 text-blue-600" />
                <h4 className="text-xs font-bold uppercase tracking-wider text-slate-900">
                  Select Existing Website Sections ({selectedSectionIds.length} Selected)
                </h4>
              </div>

              {/* Quick Preset Buttons */}
              <div className="flex items-center gap-1.5 text-[11px]">
                <button
                  type="button"
                  onClick={handleSelectRecommended}
                  className="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-slate-200 hover:border-blue-300 rounded-lg font-semibold transition-colors cursor-pointer"
                >
                  ⭐ Recommended (5)
                </button>
                <button
                  type="button"
                  onClick={handleSelectAll}
                  className="px-2 py-1 text-slate-600 hover:text-slate-900 hover:bg-slate-200 rounded-lg transition-colors cursor-pointer"
                >
                  All
                </button>
                <button
                  type="button"
                  onClick={handleClearAll}
                  className="px-2 py-1 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer"
                >
                  Clear
                </button>
              </div>
            </div>

            <p className="text-[11px] text-slate-500 leading-normal">
              Tick the sections you want to include on this new page. They will be added with full authentic designs, icons, images and text ready to customize.
            </p>

            {/* Filter Pills & Search */}
            <div className="flex flex-col sm:flex-row gap-2 pt-1">
              <div className="relative flex-1">
                <Search className="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                <input
                  type="text"
                  placeholder="Search sections (hero, reviews, stats, faq...)"
                  value={sectionSearch}
                  onChange={(e) => setSectionSearch(e.target.value)}
                  className="w-full bg-white border border-slate-200 text-xs rounded-xl pl-8 pr-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>

              <div className="flex items-center gap-1 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
                {categories.slice(0, 5).map((cat) => (
                  <button
                    key={cat}
                    type="button"
                    onClick={() => setCategoryFilter(cat)}
                    className={`px-2 py-1 text-[10px] font-bold rounded-lg shrink-0 transition-colors cursor-pointer ${
                      categoryFilter === cat
                        ? 'bg-blue-600 text-white shadow-2xs'
                        : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
                    }`}
                  >
                    {cat}
                  </button>
                ))}
              </div>
            </div>

            {/* Checkable Sections List */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-[220px] overflow-y-auto pr-1">
              {filteredSections.map((sec) => {
                const isChecked = selectedSectionIds.includes(sec.id);
                return (
                  <div
                    key={sec.id}
                    onClick={() => toggleSection(sec.id)}
                    className={`p-2.5 rounded-xl border transition-all cursor-pointer flex items-start gap-2.5 group select-none ${
                      isChecked
                        ? 'bg-blue-50/70 border-blue-400 ring-1 ring-blue-400/20 shadow-xs'
                        : 'bg-white border-slate-200 hover:border-slate-300 hover:bg-slate-50'
                    }`}
                  >
                    <div className="mt-0.5 shrink-0 text-blue-600">
                      {isChecked ? (
                        <div className="w-4 h-4 rounded-md bg-blue-600 text-white flex items-center justify-center">
                          <Check className="w-3 h-3 stroke-[3]" />
                        </div>
                      ) : (
                        <div className="w-4 h-4 rounded-md border border-slate-300 bg-white group-hover:border-slate-400" />
                      )}
                    </div>

                    <div className="flex-1 min-w-0">
                      <div className="flex items-center justify-between gap-1 mb-0.5">
                        <span className="font-bold text-xs text-slate-900 truncate leading-snug">
                          {sec.title}
                        </span>
                        <span className="text-[9px] px-1.5 py-0.2 bg-slate-100 text-slate-600 font-bold rounded-md shrink-0 border border-slate-200">
                          {sec.pageOrigin}
                        </span>
                      </div>
                      <p className="text-[10px] text-slate-500 line-clamp-1 leading-snug">
                        {sec.description}
                      </p>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          {/* Collapsible SEO & Meta Settings */}
          <div className="border border-slate-200 rounded-2xl overflow-hidden bg-white">
            <button
              type="button"
              onClick={() => setIsSeoOpen(!isSeoOpen)}
              className="w-full px-4 py-2.5 bg-slate-50 hover:bg-slate-100/80 flex items-center justify-between text-left transition-colors cursor-pointer"
            >
              <div className="flex items-center gap-2">
                <SlidersHorizontal className="w-3.5 h-3.5 text-blue-600" />
                <span className="text-xs font-bold uppercase tracking-wider text-slate-700">
                  SEO & Search Engine Settings (Optional)
                </span>
              </div>
              {isSeoOpen ? <ChevronUp className="w-4 h-4 text-slate-400" /> : <ChevronDown className="w-4 h-4 text-slate-400" />}
            </button>

            {isSeoOpen && (
              <div className="p-4 space-y-3 bg-white border-t border-slate-200">
                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">
                    Meta Title
                  </label>
                  <input
                    type="text"
                    placeholder="e.g. Palm Jumeirah Ultra-Luxury Showcase | FS Real Estate"
                    value={metaTitle}
                    onChange={(e) => setMetaTitle(e.target.value)}
                    className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white"
                  />
                </div>

                <div>
                  <label className="block text-xs font-bold text-slate-700 mb-1">
                    Meta Description
                  </label>
                  <textarea
                    rows={2}
                    placeholder="Search engine summary snippet..."
                    value={metaDescription}
                    onChange={(e) => setMetaDescription(e.target.value)}
                    className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white resize-none"
                  />
                </div>
              </div>
            )}
          </div>
        </div>

        {/* Modal Footer Actions */}
        <div className="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 shrink-0">
          <span className="text-xs text-slate-500 font-medium">
            {selectedSectionIds.length} sections will be added
          </span>
          <div className="flex items-center gap-2.5">
            <button
              type="button"
              onClick={() => handleSave('Draft')}
              className="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer"
            >
              Save as Draft
            </button>
            <button
              type="button"
              onClick={() => handleSave('Published')}
              className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-md hover:shadow-lg flex items-center gap-1.5 cursor-pointer"
            >
              <Check className="w-4 h-4 stroke-[2.5]" />
              Publish Dynamic Page
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
