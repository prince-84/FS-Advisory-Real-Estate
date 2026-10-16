'use client';

import React, { useState } from 'react';
import { 
  LayoutDashboard, 
  FileText, 
  Plus, 
  Image as ImageIcon, 
  Settings, 
  LogOut, 
  ChevronRight,
  ChevronLeft,
  ChevronDown,
  Building2,
  Lock,
  Sparkles
} from 'lucide-react';
import { CMSView, PageItem } from '@/types/cms';

interface SidebarProps {
  activeView: CMSView;
  setActiveView: (view: CMSView) => void;
  pages: PageItem[];
  onOpenCreateModal: () => void;
  onEditPage: (pageId: string) => void;
  isCollapsed: boolean;
  setIsCollapsed: (collapsed: boolean) => void;
  onLogout?: () => void;
}

export const Sidebar: React.FC<SidebarProps> = ({
  activeView,
  setActiveView,
  pages,
  onOpenCreateModal,
  onEditPage,
  isCollapsed,
  setIsCollapsed,
  onLogout,
}) => {
  const [isCoreOpen, setIsCoreOpen] = useState(true);
  const [isDynamicOpen, setIsDynamicOpen] = useState(true);

  const corePages = pages.filter((p) => p.isFixed);
  const dynamicPages = pages.filter((p) => !p.isFixed);

  return (
    <aside 
      className={`bg-white border-r border-slate-200 transition-all duration-300 flex flex-col h-screen sticky top-0 z-30 ${
        isCollapsed ? 'w-20' : 'w-64'
      }`}
    >
      {/* Brand Header */}
      <div className="h-16 border-b border-slate-200 flex items-center justify-between px-4">
        {!isCollapsed && (
          <div className="flex items-center gap-3">
            <div className="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-xs font-bold text-lg">
              <Building2 className="w-5 h-5" />
            </div>
            <div>
              <h1 className="font-bold text-slate-900 leading-none text-base">FS Advisory</h1>
              <span className="text-[11px] font-medium text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded-full inline-block mt-1">
                CMS v1.2
              </span>
            </div>
          </div>
        )}

        {isCollapsed && (
          <div className="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-xs font-bold text-lg mx-auto">
            <Building2 className="w-5 h-5" />
          </div>
        )}

        <button
          onClick={() => setIsCollapsed(!isCollapsed)}
          className="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors hidden md:flex"
          title={isCollapsed ? "Expand Sidebar" : "Collapse Sidebar"}
        >
          {isCollapsed ? <ChevronRight className="w-5 h-5" /> : <ChevronLeft className="w-5 h-5" />}
        </button>
      </div>

      {/* Navigation List */}
      <div className="flex-1 overflow-y-auto p-3 space-y-6">
        <div>
          {!isCollapsed && (
            <div className="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">
              Main Menu
            </div>
          )}
          <nav className="space-y-1">
            {/* Dashboard */}
            <button
              onClick={() => setActiveView('dashboard')}
              className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors ${
                activeView === 'dashboard'
                  ? 'bg-blue-600 text-white shadow-xs'
                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
              }`}
            >
              <LayoutDashboard className="w-5 h-5 shrink-0" />
              {!isCollapsed && <span>Dashboard</span>}
            </button>

            {/* Pages View */}
            <button
              onClick={() => setActiveView('pages')}
              className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors justify-between ${
                activeView === 'pages' || activeView === 'editor'
                  ? 'bg-blue-600 text-white shadow-xs'
                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
              }`}
            >
              <div className="flex items-center gap-3">
                <FileText className="w-5 h-5 shrink-0" />
                {!isCollapsed && <span>Pages Directory</span>}
              </div>
              {!isCollapsed && (
                <span className={`text-xs px-2 py-0.5 rounded-full font-semibold ${
                  activeView === 'pages' || activeView === 'editor' 
                    ? 'bg-blue-700 text-white' 
                    : 'bg-slate-200 text-slate-700'
                }`}>
                  {pages.length}
                </span>
              )}
            </button>

            {/* Quick Add Dynamic Page */}
            <button
              onClick={onOpenCreateModal}
              className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors border mt-2 cursor-pointer ${
                activeView === 'create-page'
                  ? 'bg-blue-600 text-white border-blue-600 shadow-xs'
                  : 'text-slate-600 hover:bg-blue-50 hover:text-blue-600 border-dashed border-slate-300 hover:border-blue-400'
              }`}
              title="Add Dynamic Page"
            >
              <Plus className={`w-5 h-5 shrink-0 ${activeView === 'create-page' ? 'text-white' : 'text-blue-600'}`} />
              {!isCollapsed && <span className={`font-semibold ${activeView === 'create-page' ? 'text-white' : 'text-blue-600'}`}>Add Dynamic Page</span>}
            </button>
          </nav>
        </div>

        {/* 1. Core Fixed Website Pages Dropdown */}
        {!isCollapsed && (
          <div className="border border-slate-200/80 rounded-2xl p-1.5 bg-slate-50/50">
            <button
              onClick={() => setIsCoreOpen(!isCoreOpen)}
              className="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-[11px] font-bold text-slate-700 uppercase tracking-wider hover:bg-slate-100 transition-colors group"
            >
              <div className="flex items-center gap-1.5">
                <Lock className="w-3.5 h-3.5 text-blue-600" />
                <span>Core Pages</span>
                <span className="text-[10px] bg-blue-50 text-blue-700 font-semibold px-1.5 py-0.2 rounded-full border border-blue-200">
                  {corePages.length}
                </span>
              </div>
              <div className="flex items-center gap-1">
                <span className="text-[10px] bg-slate-200/70 text-slate-600 px-1.5 py-0.2 rounded font-mono font-normal">
                  Fixed
                </span>
                {isCoreOpen ? (
                  <ChevronDown className="w-4 h-4 text-slate-400 group-hover:text-slate-700 transition-transform" />
                ) : (
                  <ChevronRight className="w-4 h-4 text-slate-400 group-hover:text-slate-700 transition-transform" />
                )}
              </div>
            </button>

            {isCoreOpen && (
              <div className="space-y-0.5 pt-1.5 pr-1 animate-in fade-in slide-in-from-top-1 duration-150">
                {corePages.map((page) => (
                  <button
                    key={page.id}
                    onClick={() => onEditPage(page.id)}
                    className="w-full flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-white hover:text-blue-600 hover:shadow-xs transition-all text-left group"
                  >
                    <span className="truncate max-w-[130px]">{page.title}</span>
                    <span className="text-[10px] px-1.5 py-0.5 rounded bg-blue-50 text-blue-600 font-semibold group-hover:bg-blue-600 group-hover:text-white transition-colors">
                      Core
                    </span>
                  </button>
                ))}
              </div>
            )}
          </div>
        )}

        {/* 2. Dynamic Pages Dropdown */}
        {!isCollapsed && (
          <div className="border border-slate-200/80 rounded-2xl p-1.5 bg-slate-50/50">
            <button
              onClick={() => setIsDynamicOpen(!isDynamicOpen)}
              className="w-full flex items-center justify-between px-2.5 py-2 rounded-xl text-[11px] font-bold text-slate-700 uppercase tracking-wider hover:bg-slate-100 transition-colors group"
            >
              <div className="flex items-center gap-1.5">
                <Sparkles className="w-3.5 h-3.5 text-emerald-600" />
                <span>Dynamic Pages</span>
                <span className="text-[10px] bg-emerald-50 text-emerald-700 font-semibold px-1.5 py-0.2 rounded-full border border-emerald-200">
                  {dynamicPages.length}
                </span>
              </div>
              <div className="flex items-center gap-1">
                <span className="text-[10px] bg-emerald-100/60 text-emerald-700 px-1.5 py-0.2 rounded font-mono font-normal">
                  Custom
                </span>
                {isDynamicOpen ? (
                  <ChevronDown className="w-4 h-4 text-slate-400 group-hover:text-slate-700 transition-transform" />
                ) : (
                  <ChevronRight className="w-4 h-4 text-slate-400 group-hover:text-slate-700 transition-transform" />
                )}
              </div>
            </button>

            {isDynamicOpen && (
              <div className="space-y-0.5 pt-1.5 pr-1 animate-in fade-in slide-in-from-top-1 duration-150">
                {dynamicPages.length === 0 ? (
                  <div className="px-3 py-2 text-[11px] text-slate-400 italic">
                    No custom pages yet. Click "Add Dynamic Page" above to create one.
                  </div>
                ) : (
                  <div className="space-y-0.5 max-h-40 overflow-y-auto">
                    {dynamicPages.map((page) => (
                      <button
                        key={page.id}
                        onClick={() => onEditPage(page.id)}
                        className="w-full flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-white hover:text-emerald-700 hover:shadow-xs transition-all text-left group"
                      >
                        <span className="truncate max-w-[130px]">{page.title}</span>
                        <span className={`text-[10px] px-1.5 py-0.5 rounded ${
                          page.status === 'Published'
                            ? 'bg-emerald-50 text-emerald-600 font-semibold'
                            : 'bg-amber-50 text-amber-600 font-semibold'
                        }`}>
                          {page.status}
                        </span>
                      </button>
                    ))}
                  </div>
                )}
              </div>
            )}
          </div>
        )}

        {/* Media & Settings */}
        <div>
          {!isCollapsed && (
            <div className="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">
              System
            </div>
          )}
          <nav className="space-y-1">
            <button
              onClick={() => setActiveView('media')}
              className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors ${
                activeView === 'media'
                  ? 'bg-blue-600 text-white shadow-xs'
                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
              }`}
            >
              <ImageIcon className="w-5 h-5 shrink-0" />
              {!isCollapsed && <span>Media Library</span>}
            </button>

            <button
              onClick={() => setActiveView('settings')}
              className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors ${
                activeView === 'settings'
                  ? 'bg-blue-600 text-white shadow-xs'
                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
              }`}
            >
              <Settings className="w-5 h-5 shrink-0" />
              {!isCollapsed && <span>Settings</span>}
            </button>
          </nav>
        </div>
      </div>

      {/* Footer / Logout */}
      <div className="p-3 border-t border-slate-200">
        <button
          onClick={onLogout}
          className="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
        >
          <LogOut className="w-5 h-5 shrink-0" />
          {!isCollapsed && <span>Logout</span>}
        </button>
      </div>
    </aside>
  );
};
