'use client';

import React, { useState, useEffect } from 'react';
import { Sidebar } from '@/components/Sidebar';
import { Topbar } from '@/components/Topbar';
import { DashboardView } from '@/components/DashboardView';
import { PagesView } from '@/components/PagesView';
import { PageEditorView } from '@/components/PageEditorView';
import { MediaLibraryView } from '@/components/MediaLibraryView';
import { SettingsView } from '@/components/SettingsView';
import { CreatePageView } from '@/components/CreatePageView';
import { DeleteConfirmModal } from '@/components/DeleteConfirmModal';
import { LoginView } from '@/components/LoginView';
import { CMSView, PageItem, AuthUser } from '@/types/cms';
import { INITIAL_CORE_PAGES } from '@/data/initialPages';
import {
  getStoredToken,
  getStoredUser,
  apiGetPages,
  apiCreatePage,
  apiUpdatePage,
  apiDeletePage,
  apiLogout,
  apiGetSettings,
  apiSaveSettings,
} from '@/lib/api';

export default function CMSMainPage() {
  const [isMounted, setIsMounted] = useState(false);
  const [isAuthenticated, setIsAuthenticated] = useState(false);
  const [currentUser, setCurrentUser] = useState<AuthUser | null>(null);

  const [activeView, setActiveView] = useState<CMSView>('dashboard');
  const [editingPageId, setEditingPageId] = useState<string | null>(null);
  const [searchTerm, setSearchTerm] = useState('');
  const [isSidebarCollapsed, setIsSidebarCollapsed] = useState(false);

  // Modals state
  const [pageToDelete, setPageToDelete] = useState<PageItem | null>(null);

  const [pages, setPages] = useState<PageItem[]>(INITIAL_CORE_PAGES);
  const [siteSettings, setSiteSettings] = useState<Record<string, any>>({
    search_engine_indexing: '0', // Default OFF
  });

  // Check authentication session on mount
  useEffect(() => {
    setIsMounted(true);
    const token = getStoredToken();
    const user = getStoredUser();

    if (token) {
      setIsAuthenticated(true);
      if (user) {
        setCurrentUser(user);
      }
    }

    const handleUnauthorized = () => {
      setIsAuthenticated(false);
      setCurrentUser(null);
    };

    window.addEventListener('cms:unauthorized', handleUnauthorized);
    return () => {
      window.removeEventListener('cms:unauthorized', handleUnauthorized);
    };
  }, []);

  // Fetch pages from Laravel Backend API using Passport token
  const loadPages = async () => {
    try {
      const data = await apiGetPages();
      if (Array.isArray(data) && data.length > 0) {
        // Map backend pages to CMS PageItem format with fallback to INITIAL_CORE_PAGES
        const mappedPages: PageItem[] = data.map((p: any) => {
          const initialCorePage = INITIAL_CORE_PAGES.find(
            (ip) => ip.id === p.id || ip.slug === p.slug
          );
          const backendBlocks = p.blocks
            ? p.blocks.map((b: any) => ({
                id: b.id,
                type: b.type,
                sectionKey: b.section_key,
                isVisible: Boolean(b.is_visible),
                content: b.content || {},
              }))
            : [];

          let finalBlocks = backendBlocks;
          if (
            initialCorePage &&
            initialCorePage.blocks &&
            initialCorePage.blocks.length > backendBlocks.length
          ) {
            const existingBlockIds = new Set(backendBlocks.map((b: any) => b.id));
            const missingBlocks = initialCorePage.blocks.filter(
              (ib) => !existingBlockIds.has(ib.id)
            );
            finalBlocks = [...backendBlocks, ...missingBlocks];
          }

          return {
            id: p.id,
            title: p.title,
            slug: p.slug,
            status: p.status,
            template: p.template,
            isFixed: Boolean(p.is_fixed),
            lastEdited: p.last_edited || 'Just now',
            author: p.author || 'FS Core System',
            metaTitle: p.meta_title || p.metaTitle || initialCorePage?.metaTitle || '',
            metaDescription:
              p.meta_description || p.metaDescription || initialCorePage?.metaDescription || '',
            metaKeywords:
              p.meta_keywords || p.metaKeywords || initialCorePage?.metaKeywords || '',
            canonicalUrl:
              p.canonical_url || p.canonicalUrl || initialCorePage?.canonicalUrl || '',
            blocks: finalBlocks.length > 0 ? finalBlocks : initialCorePage?.blocks || [],
          };
        });

        // Ensure all 8 core website pages from INITIAL_CORE_PAGES exist in state
        const mappedPageIds = new Set(mappedPages.map((p) => p.id));
        const missingCorePages = INITIAL_CORE_PAGES.filter(
          (ip) => !mappedPageIds.has(ip.id)
        );
        const mergedPages = [...mappedPages, ...missingCorePages];

        setPages(mergedPages);
      }
    } catch (err) {
      console.log('CMS backend fallback to local data:', err);
    }
  };

  // Fetch site settings from Laravel Backend API
  const loadSettings = async () => {
    try {
      const data = await apiGetSettings();
      if (data && typeof data === 'object') {
        setSiteSettings((prev) => ({
          ...prev,
          ...data,
        }));
      }
    } catch (err) {
      console.warn('Failed to load settings:', err);
    }
  };

  useEffect(() => {
    if (isAuthenticated) {
      loadPages();
      loadSettings();
    }
  }, [isAuthenticated]);

  const handleUpdateSetting = async (key: string, value: any) => {
    setSiteSettings((prev) => ({
      ...prev,
      [key]: value,
    }));
    try {
      await apiSaveSettings({ [key]: value });
    } catch (err) {
      console.error(`Failed to save setting ${key}:`, err);
    }
  };

  // Handlers
  const handleLoginSuccess = (user: AuthUser) => {
    setCurrentUser(user);
    setIsAuthenticated(true);
  };

  const handleLogout = async () => {
    await apiLogout();
    setIsAuthenticated(false);
    setCurrentUser(null);
    setEditingPageId(null);
    setActiveView('dashboard');
  };

  const handleCreatePage = async (newPage: PageItem) => {
    setPages((prev) => [newPage, ...prev]);

    try {
      await apiCreatePage(newPage);
    } catch (err) {
      console.error('Failed to save new page to backend:', err);
    }

    setEditingPageId(newPage.id);
    setActiveView('editor');
  };

  const handleEditPage = (pageId: string) => {
    setEditingPageId(pageId);
    setActiveView('editor');
  };

  const handleSavePage = async (updatedPage: PageItem) => {
    setPages((prev) =>
      prev.map((p) => (p.id === updatedPage.id ? updatedPage : p))
    );

    try {
      await apiUpdatePage(updatedPage.id, updatedPage);
      console.log('Page saved to Laravel backend successfully.');
    } catch (err) {
      console.error('Error saving page to backend:', err);
    }
  };

  const handleDeletePage = async (pageId: string) => {
    const target = pages.find((p) => p.id === pageId);
    if (target?.isFixed) {
      alert('Core website pages cannot be deleted.');
      return;
    }
    setPages((prev) => prev.filter((p) => p.id !== pageId));

    try {
      await apiDeletePage(pageId);
    } catch (err) {
      console.error('Error deleting page from backend:', err);
    }

    if (editingPageId === pageId) {
      setEditingPageId(null);
      setActiveView('pages');
    }
  };

  const handleSyncSectionToPages = async (
    sectionKey: string,
    updatedContent: any,
    targetPageIds: string[]
  ) => {
    // 1. Update React state for all target pages
    setPages((prevPages) =>
      prevPages.map((p) => {
        if (!targetPageIds.includes(p.id)) return p;
        const newBlocks = p.blocks.map((b) => {
          if (b.sectionKey === sectionKey) {
            return {
              ...b,
              content: JSON.parse(JSON.stringify(updatedContent)),
            };
          }
          return b;
        });
        return {
          ...p,
          blocks: newBlocks,
          lastEdited: 'Just now',
        };
      })
    );

    // 2. Persist to Laravel backend for each affected target page
    for (const pageId of targetPageIds) {
      const pageToUpdate = pages.find((p) => p.id === pageId);
      if (pageToUpdate) {
        const updatedPage: PageItem = {
          ...pageToUpdate,
          blocks: pageToUpdate.blocks.map((b) =>
            b.sectionKey === sectionKey
              ? { ...b, content: JSON.parse(JSON.stringify(updatedContent)) }
              : b
          ),
          lastEdited: 'Just now',
        };
        try {
          await apiUpdatePage(pageId, updatedPage);
        } catch (err) {
          console.error(`Failed to sync section to backend for page ${pageId}:`, err);
        }
      }
    }
  };

  const handlePreviewPage = (page: PageItem) => {
    setEditingPageId(page.id);
    setActiveView('editor');
  };

  const editingPage = pages.find((p) => p.id === editingPageId);

  if (!isMounted) {
    return (
      <div className="min-h-screen bg-slate-50 flex items-center justify-center">
        <div className="w-8 h-8 rounded-full border-2 border-blue-600 border-t-transparent animate-spin" />
      </div>
    );
  }

  // If unauthenticated, render Passport Login view
  if (!isAuthenticated) {
    return <LoginView onLoginSuccess={handleLoginSuccess} />;
  }

  return (
    <div className="min-h-screen bg-slate-50 flex">
      {/* Fixed Sidebar */}
      <Sidebar
        activeView={activeView}
        setActiveView={setActiveView}
        pages={pages}
        onOpenCreateModal={() => setActiveView('create-page')}
        onEditPage={handleEditPage}
        isCollapsed={isSidebarCollapsed}
        setIsCollapsed={setIsSidebarCollapsed}
        onLogout={handleLogout}
      />

      {/* Main Workspace Area */}
      <div className="flex-1 flex flex-col min-w-0">
        {/* Topbar (Shown except when in full block editor mode or dedicated create page mode) */}
        {activeView !== 'editor' && activeView !== 'create-page' && (
          <Topbar
            searchTerm={searchTerm}
            setSearchTerm={setSearchTerm}
            pages={pages}
            onOpenCreateModal={() => setActiveView('create-page')}
            onEditPage={handleEditPage}
            activeViewTitle={
              activeView === 'dashboard'
                ? 'Dashboard Overview'
                : activeView === 'pages'
                ? 'Pages Management'
                : activeView === 'media'
                ? 'Media Asset Library'
                : 'CMS Settings'
            }
            currentUser={currentUser}
            onLogout={handleLogout}
          />
        )}

        {/* Dynamic Views */}
        <main className={`flex-1 overflow-y-auto ${activeView === 'create-page' ? 'p-3 sm:p-5 lg:p-6' : activeView === 'editor' ? 'p-0' : 'p-6 md:p-8'}`}>
          {activeView === 'dashboard' && (
            <DashboardView
              pages={pages}
              onOpenCreateModal={() => setActiveView('create-page')}
              onEditPage={handleEditPage}
              onPreviewPage={handlePreviewPage}
              onConfirmDelete={(p) => setPageToDelete(p)}
              searchTerm={searchTerm}
              siteSettings={siteSettings}
              onUpdateSetting={handleUpdateSetting}
            />
          )}

          {activeView === 'pages' && (
            <PagesView
              pages={pages}
              onOpenCreateModal={() => setActiveView('create-page')}
              onEditPage={handleEditPage}
              onPreviewPage={handlePreviewPage}
              onConfirmDelete={(p) => setPageToDelete(p)}
              searchTerm={searchTerm}
              setSearchTerm={setSearchTerm}
            />
          )}

          {activeView === 'editor' && editingPage && (
            <PageEditorView
              page={editingPage}
              pages={pages}
              onBack={() => setActiveView('pages')}
              onSavePage={handleSavePage}
              onSyncSectionToPages={handleSyncSectionToPages}
            />
          )}

          {activeView === 'create-page' && (
            <CreatePageView
              onBack={() => setActiveView('pages')}
              onCreatePage={handleCreatePage}
            />
          )}

          {activeView === 'media' && <MediaLibraryView />}

          {activeView === 'settings' && (
            <SettingsView
              siteSettings={siteSettings}
              onUpdateSetting={handleUpdateSetting}
            />
          )}
        </main>
      </div>

      {/* Delete Confirmation Modal */}
      <DeleteConfirmModal
        page={pageToDelete}
        onClose={() => setPageToDelete(null)}
        onConfirm={handleDeletePage}
      />
    </div>
  );
}
