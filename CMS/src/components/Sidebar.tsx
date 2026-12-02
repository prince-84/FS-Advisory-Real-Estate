'use client';

import React from 'react';
import { 
  LayoutDashboard, 
  FileText, 
  Plus, 
  Settings, 
  LogOut, 
  ChevronRight, 
  ChevronLeft, 
  Building2 
} from 'lucide-react';
import { CMSView, PageItem } from '@/types/cms';

interface SidebarProps {
  activeView: CMSView;
  setActiveView: (view: CMSView) => void;
  pages: PageItem[];
  onOpenCreateModal: () => void;
  onEditPage?: (pageId: string) => void;
  isCollapsed: boolean;
  setIsCollapsed: (collapsed: boolean) => void;
  onLogout?: () => void;
}

export const Sidebar: React.FC<SidebarProps> = ({
  activeView,
  setActiveView,
  pages,
  onOpenCreateModal,
  isCollapsed,
  setIsCollapsed,
  onLogout,
}) => {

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


        {/* Settings */}
        <div>
          {!isCollapsed && (
            <div className="text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">
              System
            </div>
          )}
          <nav className="space-y-1">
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
