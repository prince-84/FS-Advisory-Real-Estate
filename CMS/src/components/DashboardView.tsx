'use client';

import React from 'react';
import { 
  FileText, 
  CheckCircle2, 
  Clock, 
  Plus, 
  Edit3, 
  Eye, 
  Trash2, 
  Layers,
  Search,
  Lock,
  Sparkles,
  ShieldCheck,
  Globe,
  Radio,
  AlertCircle
} from 'lucide-react';
import { PageItem } from '@/types/cms';

interface DashboardViewProps {
  pages: PageItem[];
  onOpenCreateModal: () => void;
  onEditPage: (pageId: string) => void;
  onPreviewPage: (page: PageItem) => void;
  onConfirmDelete: (page: PageItem) => void;
  searchTerm: string;
  siteSettings?: Record<string, any>;
  onUpdateSetting?: (key: string, value: any) => Promise<void> | void;
}

export const DashboardView: React.FC<DashboardViewProps> = ({
  pages,
  onOpenCreateModal,
  onEditPage,
  onPreviewPage,
  onConfirmDelete,
  searchTerm,
  siteSettings,
  onUpdateSetting,
}) => {
  const totalPages = pages.length;
  const corePagesCount = pages.filter((p) => p.isFixed).length;
  const dynamicPagesCount = pages.filter((p) => !p.isFixed).length;
  const publishedPages = pages.filter((p) => p.status === 'Published').length;

  const filteredPages = pages.filter(
    (p) =>
      p.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
      p.slug.toLowerCase().includes(searchTerm.toLowerCase()) ||
      p.template.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const isIndexingOn =
    siteSettings?.search_engine_indexing === '1' ||
    siteSettings?.search_engine_indexing === true ||
    siteSettings?.search_engine_indexing === 'true';

  const [isSavingSetting, setIsSavingSetting] = React.useState(false);
  const [settingFeedback, setSettingFeedback] = React.useState<string | null>(null);

  const handleToggleIndexing = async () => {
    if (!onUpdateSetting) return;
    setIsSavingSetting(true);
    try {
      const nextVal = isIndexingOn ? '0' : '1';
      await onUpdateSetting('search_engine_indexing', nextVal);
      setSettingFeedback(
        nextVal === '1'
          ? 'Public Website Indexing Enabled: Search engines can now crawl and index public website pages.'
          : 'Public Website Indexing Disabled: Default protection active (noindex, nofollow) on public website.'
      );
      setTimeout(() => setSettingFeedback(null), 3500);
    } finally {
      setIsSavingSetting(false);
    }
  };

  return (
    <div className="space-y-8 pb-12">
      {/* Top Banner / Welcome */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div className="flex items-center gap-2 mb-1">
            <h1 className="text-2xl font-bold text-slate-900 tracking-tight">
              Website Content Dashboard
            </h1>
            <span className="text-xs bg-blue-50 text-blue-700 font-semibold px-2.5 py-0.5 rounded-full border border-blue-200 flex items-center gap-1">
              <ShieldCheck className="w-3.5 h-3.5" />
              Core Pages Protected
            </span>
          </div>
          <p className="text-slate-500 text-sm">
            Core website pages (Home, About, Advisory, Opportunities, Services, Insights, Contact) have fixed layouts with editable content. Dynamic custom pages can be created or deleted freely.
          </p>
        </div>
        <button
          onClick={onOpenCreateModal}
          className="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center justify-center gap-2 transition-all shadow-xs shrink-0"
        >
          <Plus className="w-5 h-5" />
          <span>+ Add Dynamic Page</span>
        </button>
      </div>

      {/* Public Website Search Engine Indexing Control Card */}
      <div
        className={`border rounded-2xl p-6 transition-all duration-300 shadow-xs ${
          isIndexingOn
            ? 'bg-gradient-to-r from-emerald-50/80 via-white to-white border-emerald-300'
            : 'bg-gradient-to-r from-amber-50/70 via-slate-50/50 to-white border-amber-300/80'
        }`}
      >
        <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div className="flex items-start gap-4">
            <div
              className={`w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-xs transition-colors ${
                isIndexingOn
                  ? 'bg-emerald-600 text-white shadow-emerald-200'
                  : 'bg-amber-600 text-white shadow-amber-200'
              }`}
            >
              <Globe className="w-6 h-6" />
            </div>
            <div className="space-y-1.5">
              <div className="flex flex-wrap items-center gap-2.5">
                <h2 className="text-base font-bold text-slate-900">
                  Public Website Indexing Control (SEO / Googlebot)
                </h2>
                {isIndexingOn ? (
                  <span className="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    <span className="w-2 h-2 rounded-full bg-emerald-600 animate-pulse" />
                    PUBLIC SITE: INDEXING ON
                  </span>
                ) : (
                  <span className="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                    <span className="w-2 h-2 rounded-full bg-amber-600" />
                    PUBLIC SITE: INDEXING OFF (DEFAULT)
                  </span>
                )}
                <span className="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md border border-slate-200 font-medium">
                  🔒 CMS Portal: Permanently Disallowed
                </span>
              </div>

              <p className="text-xs text-slate-600 max-w-2xl leading-relaxed">
                {isIndexingOn ? (
                  <>
                    <strong className="text-emerald-800">Public Website Indexing is active.</strong> Search engine crawlers (Google, Bing) are permitted to index public frontend pages.
                  </>
                ) : (
                  <>
                    <strong className="text-amber-900">Public Website Indexing is default OFF.</strong> All public pages return <code className="bg-amber-100/70 text-amber-900 px-1 py-0.5 rounded font-mono text-[11px]">noindex, nofollow</code> headers and <code className="bg-amber-100/70 text-amber-900 px-1 py-0.5 rounded font-mono text-[11px]">robots.txt</code> blocks crawlers. Enable when ready for public launch.
                  </>
                )}
              </p>

              <div className="flex flex-wrap items-center gap-2.5 pt-1 text-[11px] font-mono text-slate-500">
                <span className="inline-flex items-center gap-1 bg-white/90 px-2.5 py-1 rounded-lg border border-slate-200 shadow-2xs">
                  <span className="text-slate-400 font-sans font-semibold">Public Meta:</span>
                  <span className={isIndexingOn ? 'text-emerald-700 font-bold' : 'text-amber-800 font-bold'}>
                    {isIndexingOn ? '<meta name="robots" content="index, follow" />' : '<meta name="robots" content="noindex, nofollow" />'}
                  </span>
                </span>
                <span className="inline-flex items-center gap-1 bg-white/90 px-2.5 py-1 rounded-lg border border-slate-200 shadow-2xs">
                  <span className="text-slate-400 font-sans font-semibold">Public robots.txt:</span>
                  <span className={isIndexingOn ? 'text-emerald-700 font-bold' : 'text-amber-800 font-bold'}>
                    {isIndexingOn ? 'Allow: /' : 'Disallow: /'}
                  </span>
                </span>
                <span className="inline-flex items-center gap-1 bg-slate-50 px-2 py-0.5 rounded text-[10px] text-slate-500 border border-slate-200">
                  CMS robots.txt: Always Disallow: /
                </span>
              </div>

              {settingFeedback && (
                <div className="mt-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1.5 rounded-lg inline-flex items-center gap-1.5 animate-fadeIn">
                  <CheckCircle2 className="w-3.5 h-3.5" />
                  {settingFeedback}
                </div>
              )}
            </div>
          </div>

          {/* Toggle Switch Component */}
          <div className="flex items-center gap-4 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-xs shrink-0 self-start lg:self-center">
            <div className="text-right">
              <div className="text-xs font-bold text-slate-800">
                Public Website
              </div>
              <div className={`text-[11px] font-bold ${isIndexingOn ? 'text-emerald-700' : 'text-amber-700'}`}>
                {isIndexingOn ? 'ON (Crawlers Allowed)' : 'OFF (Hidden & Protected)'}
              </div>
            </div>

            <button
              type="button"
              role="switch"
              aria-checked={isIndexingOn}
              disabled={isSavingSetting}
              onClick={handleToggleIndexing}
              className={`w-16 h-8 flex items-center rounded-full p-1 cursor-pointer transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 ${
                isIndexingOn ? 'bg-emerald-600 focus:ring-emerald-500' : 'bg-slate-300 focus:ring-slate-400'
              } ${isSavingSetting ? 'opacity-60 cursor-not-allowed' : ''}`}
              title={`Click to turn public website indexing ${isIndexingOn ? 'OFF' : 'ON'}`}
            >
              <span
                className={`bg-white w-6 h-6 rounded-full shadow-md transform transition-transform duration-200 ease-in-out flex items-center justify-center text-[10px] font-bold ${
                  isIndexingOn ? 'translate-x-8 text-emerald-700' : 'translate-x-0 text-slate-600'
                }`}
              >
                {isIndexingOn ? 'ON' : 'OFF'}
              </span>
            </button>
          </div>
        </div>
      </div>

      {/* Main Pages Table Card */}
      <div className="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        {/* Table Header Controls */}
        <div className="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h3 className="text-lg font-bold text-slate-900">Pages Directory & Management</h3>
            <p className="text-xs text-slate-500 mt-0.5">
              Click edit to update sections or blocks. Core pages maintain frontend component layouts.
            </p>
          </div>
          <div className="flex items-center gap-3">
            <span className="text-xs text-slate-500 font-medium">
              Showing {filteredPages.length} of {pages.length} pages
            </span>
          </div>
        </div>

        {/* Table Content */}
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                <th className="py-3.5 px-6">Page Name & Route</th>
                <th className="py-3.5 px-4">Type</th>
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
                  <td colSpan={7} className="py-12 text-center text-slate-400">
                    <Search className="w-8 h-8 mx-auto mb-2 text-slate-300" />
                    No pages matched your search query.
                  </td>
                </tr>
              ) : (
                filteredPages.map((page) => (
                  <tr 
                    key={page.id}
                    className="hover:bg-slate-50/80 transition-colors group"
                  >
                    <td className="py-4 px-6">
                      <div className="font-semibold text-slate-900 group-hover:text-blue-600 transition-colors flex items-center gap-2">
                        {page.title}
                        {page.isFixed && (
                          <span title="Core website page with fixed structure">
                            <Lock className="w-3.5 h-3.5 text-blue-500" />
                          </span>
                        )}
                      </div>
                      <div className="text-xs text-slate-500 font-mono mt-0.5">
                        /{page.slug}
                      </div>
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
                      <span className="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg font-medium inline-block border border-slate-200">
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
                        {/* Edit Button */}
                        <button
                          onClick={() => onEditPage(page.id)}
                          className="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors text-xs font-semibold flex items-center gap-1.5"
                          title="Edit Content"
                        >
                          <Edit3 className="w-3.5 h-3.5" />
                          Edit
                        </button>

                        {/* View Preview Button */}
                        <button
                          onClick={() => onPreviewPage(page)}
                          className="px-2.5 py-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-colors text-xs font-medium flex items-center gap-1"
                          title="Preview Page"
                        >
                          <Eye className="w-3.5 h-3.5" />
                          View
                        </button>

                        {/* Delete Button (Disabled for Core Pages) */}
                        {page.isFixed ? (
                          <button
                            disabled
                            className="px-2.5 py-1.5 rounded-lg text-slate-300 cursor-not-allowed text-xs flex items-center"
                            title="Core system page cannot be deleted"
                          >
                            <Lock className="w-3.5 h-3.5" />
                          </button>
                        ) : (
                          <button
                            onClick={() => onConfirmDelete(page)}
                            className="px-2.5 py-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors text-xs"
                            title="Delete Dynamic Page"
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
    </div>
  );
};
