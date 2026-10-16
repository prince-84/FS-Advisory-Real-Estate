'use client';

import React, { useState, useRef, useEffect } from 'react';
import { 
  Search, 
  Bell, 
  Plus, 
  ExternalLink, 
  User, 
  ChevronDown, 
  Layers, 
  Lock, 
  Sparkles, 
  FileText, 
  CheckCircle2,
  LogOut
} from 'lucide-react';
import { PageItem, AuthUser } from '@/types/cms';

interface TopbarProps {
  searchTerm: string;
  setSearchTerm: (term: string) => void;
  pages: PageItem[];
  onOpenCreateModal: () => void;
  onEditPage?: (pageId: string) => void;
  activeViewTitle: string;
  currentUser?: AuthUser | null;
  onLogout?: () => void;
}

export const Topbar: React.FC<TopbarProps> = ({
  searchTerm,
  setSearchTerm,
  pages,
  onOpenCreateModal,
  activeViewTitle,
  currentUser,
  onLogout,
}) => {
  const [isStatsDropdownOpen, setIsStatsDropdownOpen] = useState(false);
  const dropdownRef = useRef<HTMLDivElement>(null);

  // Stats computation
  const totalPages = pages.length;
  const corePages = pages.filter((p) => p.isFixed);
  const dynamicPages = pages.filter((p) => !p.isFixed);
  const publishedCount = pages.filter((p) => p.status === 'Published').length;

  // Close dropdown on click outside
  useEffect(() => {
    function handleClickOutside(event: MouseEvent) {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target as Node)) {
        setIsStatsDropdownOpen(false);
      }
    }
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  return (
    <header className="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between sticky top-0 z-20 shadow-xs">
      {/* View Title */}
      <div className="flex items-center gap-4 shrink-0">
        <h2 className="text-xl font-bold text-slate-900 capitalize tracking-tight">
          {activeViewTitle}
        </h2>
        <span className="hidden xl:inline-flex items-center gap-1 text-xs text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full font-medium">
          fs-realestate-advisory.ae
          <ExternalLink className="w-3 h-3 text-slate-400" />
        </span>
      </div>

      {/* Center Search Bar */}
      <div className="flex-1 max-w-md mx-6">
        <div className="relative">
          <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            placeholder="Search pages, templates, or media assets..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            className="w-full bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-sm rounded-xl pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all"
          />
        </div>
      </div>

      {/* Right Controls: Stats & Pages Dropdown Menu */}
      <div className="flex items-center gap-3 shrink-0">
        {/* Pages & Stats Overview Dropdown Menu */}
        <div className="relative" ref={dropdownRef}>
          <button
            onClick={() => setIsStatsDropdownOpen(!isStatsDropdownOpen)}
            className={`px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2 transition-all border ${
              isStatsDropdownOpen
                ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                : 'bg-white hover:bg-slate-50 text-slate-800 border-slate-200 shadow-xs'
            }`}
          >
            <div className="flex items-center gap-1.5">
              <Layers className={`w-4 h-4 ${isStatsDropdownOpen ? 'text-white' : 'text-blue-600'}`} />
              <span>Pages & Stats</span>
            </div>

            <ChevronDown className={`w-3.5 h-3.5 transition-transform duration-200 ${
              isStatsDropdownOpen ? 'rotate-180 text-white' : 'text-slate-400'
            }`} />
          </button>

          {/* Dropdown Menu Modal/Panel */}
          {isStatsDropdownOpen && (
            <div className="absolute right-0 mt-2 w-96 bg-white border border-slate-200 rounded-3xl shadow-2xl z-50 p-5 space-y-4 animate-in fade-in slide-in-from-top-2 duration-150">
              {/* Header */}
              <div className="flex items-center justify-between pb-3 border-b border-slate-100">
                <div className="flex items-center gap-2">
                  <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <Layers className="w-4 h-4" />
                  </div>
                  <div>
                    <h4 className="text-sm font-bold text-slate-900">Website Pages & Stats</h4>
                    <p className="text-[11px] text-slate-500">Live summary of CMS content structure</p>
                  </div>
                </div>
                <button
                  onClick={() => {
                    setIsStatsDropdownOpen(false);
                    onOpenCreateModal();
                  }}
                  className="bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1 transition-colors"
                >
                  <Plus className="w-3.5 h-3.5" />
                  <span>Add Page</span>
                </button>
              </div>

              {/* 4 Stats Cards Row (Total, Core, Dynamic, Published) */}
              <div className="grid grid-cols-2 gap-2.5">
                {/* Total Pages */}
                <div className="bg-slate-50 border border-slate-200 rounded-2xl p-3 flex items-center justify-between">
                  <div>
                    <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Pages</div>
                    <div className="text-xl font-bold text-slate-900 mt-0.5">{totalPages}</div>
                    <div className="text-[10px] text-slate-500 mt-0.5">Active in CMS</div>
                  </div>
                  <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <FileText className="w-4 h-4" />
                  </div>
                </div>

                {/* Core Pages */}
                <div className="bg-slate-50 border border-slate-200 rounded-2xl p-3 flex items-center justify-between">
                  <div>
                    <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Core Pages</div>
                    <div className="text-xl font-bold text-blue-600 mt-0.5">{corePages.length}</div>
                    <div className="text-[10px] text-slate-500 mt-0.5 flex items-center gap-1">
                      <Lock className="w-2.5 h-2.5" /> Fixed Structure
                    </div>
                  </div>
                  <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <Lock className="w-4 h-4" />
                  </div>
                </div>

                {/* Dynamic Pages */}
                <div className="bg-slate-50 border border-slate-200 rounded-2xl p-3 flex items-center justify-between">
                  <div>
                    <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Dynamic Pages</div>
                    <div className="text-xl font-bold text-emerald-600 mt-0.5">{dynamicPages.length}</div>
                    <div className="text-[10px] text-slate-500 mt-0.5 flex items-center gap-1">
                      <Sparkles className="w-2.5 h-2.5 text-emerald-500" /> Custom created
                    </div>
                  </div>
                  <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <Sparkles className="w-4 h-4" />
                  </div>
                </div>

                {/* Published */}
                <div className="bg-slate-50 border border-slate-200 rounded-2xl p-3 flex items-center justify-between">
                  <div>
                    <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Published</div>
                    <div className="text-xl font-bold text-slate-900 mt-0.5">{publishedCount}</div>
                    <div className="text-[10px] text-emerald-600 font-medium mt-0.5 flex items-center gap-1">
                      <CheckCircle2 className="w-2.5 h-2.5" /> Live on site
                    </div>
                  </div>
                  <div className="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <CheckCircle2 className="w-4 h-4" />
                  </div>
                </div>
              </div>

              {/* Dropdown Bottom Action */}
              <div className="pt-2 border-t border-slate-100">
                <button
                  onClick={() => {
                    setIsStatsDropdownOpen(false);
                    onOpenCreateModal();
                  }}
                  className="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 rounded-xl flex items-center justify-center gap-2 transition-all shadow-xs"
                >
                  <Plus className="w-4 h-4" />
                  <span>Create New Dynamic Page</span>
                </button>
              </div>
            </div>
          )}
        </div>

        {/* Notifications */}
        <button 
          className="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-xl relative transition-colors"
          title="Notifications"
        >
          <Bell className="w-5 h-5" />
          <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-blue-600 rounded-full ring-2 ring-white"></span>
        </button>

        {/* Divider */}
        <div className="h-6 w-px bg-slate-200"></div>

        {/* User Profile & Logout */}
        <div className="flex items-center gap-3 pl-1">
          <div className="w-9 h-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-700 font-bold text-sm">
            <User className="w-5 h-5 text-blue-600" />
          </div>
          <div className="hidden lg:block text-left">
            <div className="text-xs font-bold text-slate-900 leading-tight">
              {currentUser?.name || 'FS Advisory Admin'}
            </div>
            <div className="text-[11px] text-slate-500">
              {currentUser?.email || 'admin@fsadvisory.ae'}
            </div>
          </div>
          {onLogout && (
            <button
              onClick={onLogout}
              className="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors ml-1 cursor-pointer"
              title="Sign Out"
            >
              <LogOut className="w-4 h-4" />
            </button>
          )}
        </div>
      </div>
    </header>
  );
};
