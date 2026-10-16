'use client';

import React, { useState } from 'react';
import { Save, Check, Palette, Shield, Globe, User, Bell } from 'lucide-react';

interface SettingsViewProps {
  siteSettings?: Record<string, any>;
  onUpdateSetting?: (key: string, value: any) => Promise<void> | void;
}

export const SettingsView: React.FC<SettingsViewProps> = ({
  siteSettings,
  onUpdateSetting,
}) => {
  const [siteTitle, setSiteTitle] = useState('FS Real Estate Advisory');
  const [tagline, setTagline] = useState('We don\'t sell properties. We build strategies.');
  const [accentColor, setAccentColor] = useState('Royal Blue (#2563EB)');
  const [maintenanceMode, setMaintenanceMode] = useState(false);
  const [savedSuccess, setSavedSuccess] = useState(false);

  const isIndexingOn =
    siteSettings?.search_engine_indexing === '1' ||
    siteSettings?.search_engine_indexing === true ||
    siteSettings?.search_engine_indexing === 'true';

  const handleToggleIndexing = () => {
    if (onUpdateSetting) {
      onUpdateSetting('search_engine_indexing', isIndexingOn ? '0' : '1');
    }
  };

  const handleSaveSettings = () => {
    setSavedSuccess(true);
    setTimeout(() => setSavedSuccess(false), 2000);
  };

  return (
    <div className="space-y-6 pb-12 max-w-4xl">
      {/* Header */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold text-slate-900 tracking-tight">
            CMS System Settings
          </h1>
          <p className="text-slate-500 text-sm mt-1">
            Configure site metadata, strict 2-color theme rules, and admin preferences.
          </p>
        </div>
        <button
          onClick={handleSaveSettings}
          className="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center gap-2 transition-all shadow-sm"
        >
          {savedSuccess ? (
            <>
              <Check className="w-4 h-4 text-white" />
              <span>Saved!</span>
            </>
          ) : (
            <>
              <Save className="w-4 h-4" />
              <span>Save Changes</span>
            </>
          )}
        </button>
      </div>

      {/* General Settings Card */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-6">
        <div className="flex items-center gap-3 pb-4 border-b border-slate-100">
          <Globe className="w-5 h-5 text-blue-600" />
          <h3 className="font-bold text-slate-900 text-base">General Information</h3>
        </div>

        <div className="grid grid-cols-1 gap-4">
          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
              Website Title
            </label>
            <input
              type="text"
              value={siteTitle}
              onChange={(e) => setSiteTitle(e.target.value)}
              className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
          </div>

          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
              Tagline
            </label>
            <input
              type="text"
              value={tagline}
              onChange={(e) => setTagline(e.target.value)}
              className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
          </div>
        </div>
      </div>

      {/* Design System Rule Card */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-6">
        <div className="flex items-center gap-3 pb-4 border-b border-slate-100">
          <Palette className="w-5 h-5 text-blue-600" />
          <h3 className="font-bold text-slate-900 text-base">Design System & Theme Rules</h3>
        </div>

        <div className="space-y-4">
          <div className="p-4 bg-blue-50 border border-blue-100 rounded-2xl space-y-2">
            <div className="text-xs font-bold text-blue-900 uppercase tracking-wider flex items-center gap-2">
              <span className="w-2 h-2 rounded-full bg-blue-600" />
              Strict 2-Color Rule Enforcement
            </div>
            <p className="text-xs text-blue-700 leading-relaxed">
              Theme is configured for Light Mode only (Pure White `#FFFFFF`) + 1 Accent Color (`#2563EB`). No third color is permitted across buttons, badges, or editor blocks.
            </p>
          </div>

          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
              Active Accent Color Palette
            </label>
            <input
              type="text"
              disabled
              value={accentColor}
              className="w-full bg-slate-100 border border-slate-200 text-slate-700 text-xs font-mono rounded-xl px-4 py-2.5"
            />
          </div>
        </div>
      </div>

      {/* Public Website Search Engine Indexing Control */}
      <div className={`border rounded-2xl p-6 shadow-xs transition-colors ${
        isIndexingOn ? 'bg-emerald-50/60 border-emerald-200' : 'bg-amber-50/60 border-amber-200'
      } flex items-center justify-between`}>
        <div className="space-y-1 max-w-xl">
          <div className="flex items-center gap-2">
            <span className="font-bold text-slate-900 text-sm">Public Website Indexing (Googlebot / SEO)</span>
            <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full ${
              isIndexingOn ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900'
            }`}>
              {isIndexingOn ? 'PUBLIC SITE: ON' : 'PUBLIC SITE: OFF (DEFAULT)'}
            </span>
            <span className="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full border border-slate-200">
              CMS: Always OFF
            </span>
          </div>
          <div className="text-xs text-slate-600 leading-relaxed">
            {isIndexingOn
              ? 'Public website pages are allowed to be crawled and indexed by search engines. CMS portal remains permanently hidden (noindex).'
              : 'Public website pages are default hidden from search engines with noindex, nofollow and robots.txt disallow. CMS portal is permanently hidden.'}
          </div>
        </div>
        <button
          onClick={handleToggleIndexing}
          className={`w-14 h-7 rounded-full transition-colors relative p-0.5 shrink-0 ml-4 ${
            isIndexingOn ? 'bg-emerald-600' : 'bg-slate-300'
          }`}
          title={`Click to turn public website indexing ${isIndexingOn ? 'OFF' : 'ON'}`}
        >
          <span className={`block w-6 h-6 rounded-full bg-white shadow transition-transform ${
            isIndexingOn ? 'translate-x-7' : 'translate-x-0'
          }`} />
        </button>
      </div>

      {/* Maintenance Mode */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex items-center justify-between">
        <div className="space-y-1">
          <div className="font-bold text-slate-900 text-sm">Maintenance Mode</div>
          <div className="text-xs text-slate-500">
            Temporarily disable frontend site rendering for maintenance.
          </div>
        </div>
        <button
          onClick={() => setMaintenanceMode(!maintenanceMode)}
          className={`w-12 h-6 rounded-full transition-colors relative p-0.5 ${
            maintenanceMode ? 'bg-blue-600' : 'bg-slate-300'
          }`}
        >
          <span className={`block w-5 h-5 rounded-full bg-white transition-transform ${
            maintenanceMode ? 'translate-x-6' : 'translate-x-0'
          }`} />
        </button>
      </div>
    </div>
  );
};
