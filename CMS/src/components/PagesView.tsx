'use client';

import React, { useState } from 'react';
import { 
  FileText, 
  Plus, 
  Edit3, 
  Eye, 
  Trash2, 
  Search, 
  Grid,
  List as ListIcon,
  Lock,
  Sparkles,
  ShieldCheck,
  Layers
} from 'lucide-react';
import { PageItem, PageStatus } from '@/types/cms';

interface PagesViewProps {
  pages: PageItem[];
  onOpenCreateModal: () => void;
  onEditPage: (pageId: string) => void;
  onPreviewPage: (page: PageItem) => void;
  onConfirmDelete: (page: PageItem) => void;
  searchTerm: string;
  setSearchTerm: (term: string) => void;
}

type FilterCategory = 'All' | 'Core' | 'Dynamic' | 'Published' | 'Draft';

export const PagesView: React.FC<PagesViewProps> = ({
  pages,
  onOpenCreateModal,
  onEditPage,
  onPreviewPage,
  onConfirmDelete,
  searchTerm,
  setSearchTerm,
}) => {
  const [filter, setFilter] = useState<FilterCategory>('All');
  const [viewMode, setViewMode] = useState<'table' | 'grid'>('table');

  const coreCount = pages.filter((p) => p.isFixed).length;
  const dynamicCount = pages.filter((p) => !p.isFixed).length;
  const publishedCount = pages.filter((p) => p.status === 'Published').length;
  const draftCount = pages.filter((p) => p.status === 'Draft').length;

  const filteredPages = pages.filter((page) => {
    const matchesSearch =
      page.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
      page.slug.toLowerCase().includes(searchTerm.toLowerCase()) ||
      page.template.toLowerCase().includes(searchTerm.toLowerCase());

    let matchesFilter = true;
    if (filter === 'Core') matchesFilter = page.isFixed;
    else if (filter === 'Dynamic') matchesFilter = !page.isFixed;
    else if (filter === 'Published') matchesFilter = page.status === 'Published';
    else if (filter === 'Draft') matchesFilter = page.status === 'Draft';

    return matchesSearch && matchesFilter;
  });

  return (
    <div className="space-y-6 pb-12">
      {/* Header & Controls */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div className="flex items-center gap-2 mb-1">
            <h1 className="text-2xl font-bold text-slate-900 tracking-tight">
              All Website Pages
            </h1>
            <span className="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-0.5 rounded-full border border-slate-200">
              7 Core + {dynamicCount} Dynamic
            </span>
          </div>
          <p className="text-slate-500 text-sm">
            Core website pages maintain fixed layouts matching your live frontend components, while custom dynamic pages provide flexible block layouts.
          </p>
        </div>
        <button
          onClick={onOpenCreateModal}
          className="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center justify-center gap-2 transition-all shadow-xs shrink-0"
        >
          <Plus className="w-5 h-5" />
          <span>Add Dynamic Page</span>
        </button>
      </div>

      {/* Filter & Search Bar */}
      <div className="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        {/* Category & Status Filters */}
        <div className="flex items-center gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
          <button
            onClick={() => setFilter('All')}
            className={`px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors shrink-0 ${
              filter === 'All'
                ? 'bg-blue-600 text-white shadow-xs'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            }`}
          >
            All Pages ({pages.length})
          </button>
          <button
            onClick={() => setFilter('Core')}
            className={`px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors shrink-0 flex items-center gap-1.5 ${
              filter === 'Core'
                ? 'bg-blue-600 text-white shadow-xs'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            }`}
          >
            <Lock className="w-3.5 h-3.5" />
            Core (Fixed) ({coreCount})
          </button>
          <button
            onClick={() => setFilter('Dynamic')}
            className={`px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors shrink-0 flex items-center gap-1.5 ${
              filter === 'Dynamic'
                ? 'bg-blue-600 text-white shadow-xs'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            }`}
          >
            <Sparkles className="w-3.5 h-3.5" />
            Dynamic ({dynamicCount})
          </button>
          <button
            onClick={() => setFilter('Published')}
            className={`px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors shrink-0 ${
              filter === 'Published'
                ? 'bg-blue-600 text-white shadow-xs'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            }`}
          >
            Published ({publishedCount})
          </button>
          <button
            onClick={() => setFilter('Draft')}
            className={`px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors shrink-0 ${
              filter === 'Draft'
                ? 'bg-blue-600 text-white shadow-xs'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
            }`}
          >
            Drafts ({draftCount})
          </button>
        </div>

        {/* View Mode Toggle */}
        <div className="flex items-center gap-2 self-end sm:self-auto">
          <div className="bg-slate-100 p-1 rounded-xl flex items-center gap-1 border border-slate-200">
            <button
              onClick={() => setViewMode('table')}
              className={`p-1.5 rounded-lg transition-colors ${
                viewMode === 'table'
                  ? 'bg-white text-blue-600 shadow-xs'
                  : 'text-slate-500 hover:text-slate-800'
              }`}
              title="Table View"
            >
              <ListIcon className="w-4 h-4" />
            </button>
            <button
              onClick={() => setViewMode('grid')}
              className={`p-1.5 rounded-lg transition-colors ${
                viewMode === 'grid'
                  ? 'bg-white text-blue-600 shadow-xs'
                  : 'text-slate-500 hover:text-slate-800'
              }`}
              title="Grid View"
            >
              <Grid className="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>

      {/* Pages Content View */}
      {viewMode === 'table' ? (
        <div className="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                  <th className="py-3.5 px-6">Page Name</th>
                  <th className="py-3.5 px-4">URL Slug</th>
                  <th className="py-3.5 px-4">Page Type</th>
                  <th className="py-3.5 px-4">Template</th>
                  <th className="py-3.5 px-4">Status</th>
                  <th className="py-3.5 px-4">Sections / Blocks</th>
                  <th className="py-3.5 px-4">Last Edited</th>
                  <th className="py-3.5 px-6 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-200 text-sm">
                {filteredPages.length === 0 ? (
                  <tr>
                    <td colSpan={8} className="py-12 text-center text-slate-400">
                      No pages found matching the selected filter.
                    </td>
                  </tr>
                ) : (
                  filteredPages.map((page) => (
                    <tr 
                      key={page.id}
                      className="hover:bg-slate-50/80 transition-colors group"
                    >
                      <td className="py-4 px-6 font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">
                        <div className="flex items-center gap-2">
                          {page.title}
                          {page.isFixed && (
                            <span title="Core website page with fixed structure">
                              <Lock className="w-3.5 h-3.5 text-blue-500" />
                            </span>
                          )}
                        </div>
                      </td>
                      <td className="py-4 px-4 font-mono text-xs text-slate-500">
                        /{page.slug}
                      </td>
                      <td className="py-4 px-4">
                        {page.isFixed ? (
                          <span className="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-lg font-semibold inline-flex items-center gap-1 border border-blue-200">
                            <Lock className="w-3 h-3" /> Core (Fixed)
                          </span>
                        ) : (
                          <span className="text-xs bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-lg font-semibold inline-flex items-center gap-1 border border-emerald-200">
                            <Sparkles className="w-3 h-3" /> Dynamic
                          </span>
                        )}
                      </td>
                      <td className="py-4 px-4">
                        <span className="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg font-medium border border-slate-200">
                          {page.template}
                        </span>
                      </td>
                      <td className="py-4 px-4">
                        <span className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ${
                          page.status === 'Published'
                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                            : 'bg-amber-50 text-amber-700 border border-amber-200'
                        }`}>
                          <span className={`w-1.5 h-1.5 rounded-full ${
                            page.status === 'Published' ? 'bg-emerald-500' : 'bg-amber-500'
                          }`} />
                          {page.status}
                        </span>
                      </td>
                      <td className="py-4 px-4 text-xs font-semibold text-slate-700">
                        {page.blocks.length} {page.isFixed ? 'Sections' : 'Blocks'}
                      </td>
                      <td className="py-4 px-4 text-xs text-slate-500">
                        {page.lastEdited}
                      </td>
                      <td className="py-4 px-6 text-right">
                        <div className="flex items-center justify-end gap-2">
                          <button
                            onClick={() => onEditPage(page.id)}
                            className="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors text-xs font-semibold flex items-center gap-1.5"
                          >
                            <Edit3 className="w-3.5 h-3.5" />
                            Edit
                          </button>
                          <button
                            onClick={() => onPreviewPage(page)}
                            className="px-2.5 py-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-colors text-xs font-medium flex items-center gap-1"
                          >
                            <Eye className="w-3.5 h-3.5" />
                            View
                          </button>
                          {page.isFixed ? (
                            <button
                              disabled
                              className="px-2.5 py-1.5 rounded-lg text-slate-300 cursor-not-allowed text-xs"
                              title="Core system page is fixed and cannot be deleted"
                            >
                              <Lock className="w-3.5 h-3.5" />
                            </button>
                          ) : (
                            <button
                              onClick={() => onConfirmDelete(page)}
                              className="px-2.5 py-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors text-xs"
                              title="Delete Page"
                            >
                              <Trash2 className="w-3.5 h-3.5" />
                            </button>
                          )}
                        </div>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      ) : (
        /* Grid View */
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {filteredPages.map((page) => (
            <div
              key={page.id}
              className="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs hover:border-blue-400 transition-all flex flex-col justify-between group"
            >
              <div>
                <div className="flex items-center justify-between mb-3">
                  <div className="flex items-center gap-1.5">
                    {page.isFixed ? (
                      <span className="text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded-lg font-semibold inline-flex items-center gap-1 border border-blue-200">
                        <Lock className="w-3 h-3" /> Core
                      </span>
                    ) : (
                      <span className="text-xs bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-lg font-semibold inline-flex items-center gap-1 border border-emerald-200">
                        <Sparkles className="w-3 h-3" /> Dynamic
                      </span>
                    )}
                    <span className="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded-lg font-medium border border-slate-200">
                      {page.template}
                    </span>
                  </div>
                  <span className={`inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold ${
                    page.status === 'Published'
                      ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                      : 'bg-amber-50 text-amber-700 border border-amber-200'
                  }`}>
                    {page.status}
                  </span>
                </div>

                <h3 className="font-bold text-slate-900 text-lg group-hover:text-blue-600 transition-colors flex items-center gap-2">
                  {page.title}
                  {page.isFixed && <Lock className="w-3.5 h-3.5 text-blue-500" />}
                </h3>
                <div className="text-xs text-slate-500 font-mono mt-1">
                  /{page.slug}
                </div>

                <div className="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                  <span>{page.blocks.length} {page.isFixed ? 'Sections' : 'Content Blocks'}</span>
                  <span>Edited {page.lastEdited}</span>
                </div>
              </div>

              <div className="mt-6 flex items-center justify-between pt-4 border-t border-slate-100 gap-2">
                <button
                  onClick={() => onEditPage(page.id)}
                  className="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs py-2 rounded-xl flex items-center justify-center gap-1.5 transition-colors"
                >
                  <Edit3 className="w-3.5 h-3.5" />
                  Edit {page.isFixed ? 'Sections' : 'Page'}
                </button>
                <button
                  onClick={() => onPreviewPage(page)}
                  className="p-2 text-slate-500 hover:text-slate-900 bg-slate-100 rounded-xl hover:bg-slate-200 transition-colors"
                  title="Preview"
                >
                  <Eye className="w-4 h-4" />
                </button>
                {page.isFixed ? (
                  <button
                    disabled
                    className="p-2 text-slate-300 bg-slate-50 rounded-xl cursor-not-allowed"
                    title="Core system page cannot be deleted"
                  >
                    <Lock className="w-4 h-4" />
                  </button>
                ) : (
                  <button
                    onClick={() => onConfirmDelete(page)}
                    className="p-2 text-slate-400 hover:text-red-600 bg-slate-100 rounded-xl hover:bg-red-50 transition-colors"
                    title="Delete"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                )}
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
};
