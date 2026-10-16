'use client';

import React, { useState, useEffect } from 'react';
import { 
  ArrowLeft, 
  Eye, 
  EyeOff,
  RotateCcw, 
  RotateCw, 
  Plus, 
  Type, 
  Image as ImageIcon, 
  MousePointerClick, 
  Square, 
  Trash2, 
  ArrowUp, 
  ArrowDown, 
  CheckCircle2, 
  AlignLeft, 
  AlignCenter, 
  AlignRight, 
  Sliders, 
  X, 
  Lock, 
  Sparkles,
  Layers,
  Upload,
  ExternalLink,
  Check,
  ArrowRight,
  ChevronRight,
  Search,
  Star,
  HelpCircle,
  GripVertical,
  CheckSquare,
  RefreshCw
} from 'lucide-react';
import { PageItem, PageBlock, BlockType, PageStatus, SectionImage, BlockItem } from '@/types/cms';
import { GLOBAL_SECTIONS_CATALOG, GlobalSectionDefinition } from '@/data/globalSectionsCatalog';
import { ImageFieldWithPicker } from './ImageFieldWithPicker';

interface PageEditorViewProps {
  page: PageItem;
  pages?: PageItem[];
  onBack: () => void;
  onSavePage: (updatedPage: PageItem) => void;
  onSyncSectionToPages?: (sectionKey: string, updatedContent: any, targetPageIds: string[]) => Promise<void>;
}

const RichTextEditorInput: React.FC<{
  label: string;
  value: string;
  onChange: (val: string) => void;
  isTextArea?: boolean;
  rows?: number;
  showThreeLineBuilder?: boolean;
  placeholder?: string;
  inputClassName?: string;
}> = ({
  label,
  value,
  onChange,
  isTextArea = false,
  rows = 3,
  showThreeLineBuilder = false,
  placeholder,
  inputClassName = '',
}) => {
  const [useThreeLines, setUseThreeLines] = useState(false);
  const [line1, setLine1] = useState('');
  const [line2Gold, setLine2Gold] = useState('');
  const [line3, setLine3] = useState('');
  const textareaRef = React.useRef<HTMLTextAreaElement>(null);

  useEffect(() => {
    if (value && showThreeLineBuilder) {
      if (value.includes('STRONGER DECISIONS.')) {
        const parts = value.split('STRONGER DECISIONS.');
        setLine1(parts[0].replace(/<.*?>|\[.*?\]/g, '').trim());
        setLine2Gold('STRONGER DECISIONS.');
        setLine3((parts[1] || '').replace(/<.*?>|\[.*?\]/g, '').trim());
      } else if (value.includes('\n')) {
        const lines = value.split('\n');
        setLine1(lines[0] || '');
        setLine2Gold(lines[1] || '');
        setLine3(lines[2] || '');
      }
    }
  }, []);

  const insertTag = (startTag: string, endTag: string = '') => {
    const el = textareaRef.current;
    if (!el) {
      if (!endTag) {
        onChange(`${value}${startTag}`);
      } else {
        const sampleText = startTag.includes('gold') ? 'Golden Text' : 'Colored Text';
        onChange(`${value}${startTag}${sampleText}${endTag}`);
      }
      return;
    }

    const start = el.selectionStart ?? value.length;
    const end = el.selectionEnd ?? value.length;
    const selectedText = value.substring(start, end);

    let replacement = '';
    if (!endTag) {
      replacement = startTag;
    } else if (selectedText.length > 0) {
      replacement = `${startTag}${selectedText}${endTag}`;
    } else {
      const sample = startTag.includes('gold')
        ? 'Golden Text'
        : startTag.includes('color')
        ? 'Colored Text'
        : startTag.includes('b>')
        ? 'Bold Text'
        : startTag.includes('i>')
        ? 'Italic Text'
        : 'Text';
      replacement = `${startTag}${sample}${endTag}`;
    }

    const newValue = value.substring(0, start) + replacement + value.substring(end);
    onChange(newValue);

    setTimeout(() => {
      if (el) {
        el.focus();
        const cursorTarget = start + replacement.length;
        el.setSelectionRange(cursorTarget, cursorTarget);
      }
    }, 10);
  };

  const updateThreeLines = (l1: string, l2: string, l3: string) => {
    setLine1(l1);
    setLine2Gold(l2);
    setLine3(l3);
    const constructed = `${l1}\n<gold>${l2}</gold>\n${l3}`.trim();
    onChange(constructed);
  };

  return (
    <div className="space-y-2 p-3.5 bg-slate-50/80 border border-slate-200/90 rounded-2xl shadow-2xs">
      <div className="flex items-center justify-between">
        <label className="text-[11px] font-bold uppercase tracking-wider text-slate-700">
          {label}
        </label>

        {showThreeLineBuilder && (
          <button
            type="button"
            onClick={() => setUseThreeLines(!useThreeLines)}
            className="text-[10px] font-bold text-amber-800 bg-amber-100 hover:bg-amber-200 border border-amber-300 px-2.5 py-1 rounded-lg transition-colors cursor-pointer flex items-center gap-1 shadow-2xs"
          >
            {useThreeLines ? '⚡ Plain Editor' : '✨ 3-Line Gold Title Builder'}
          </button>
        )}
      </div>

      {useThreeLines ? (
        <div className="space-y-2 pt-1">
          <div>
            <label className="text-[10px] font-bold text-slate-500 uppercase block mb-0.5">Line 1 (Normal Text)</label>
            <input
              type="text"
              value={line1}
              onChange={(e) => updateThreeLines(e.target.value, line2Gold, line3)}
              placeholder="BETTER ADVICE."
              className="w-full bg-white border border-slate-200 text-slate-900 text-xs rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-amber-500 font-semibold"
            />
          </div>
          <div>
            <label className="text-[10px] font-bold text-amber-600 uppercase block mb-0.5 flex items-center gap-1">
              <span className="w-2 h-2 rounded-full bg-amber-500 inline-block" /> Line 2 (Golden Highlight)
            </label>
            <input
              type="text"
              value={line2Gold}
              onChange={(e) => updateThreeLines(line1, e.target.value, line3)}
              placeholder="STRONGER DECISIONS."
              className="w-full bg-amber-50/60 border border-amber-300 text-amber-900 font-bold text-xs rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-amber-500"
            />
          </div>
          <div>
            <label className="text-[10px] font-bold text-slate-500 uppercase block mb-0.5">Line 3 (Normal Text)</label>
            <input
              type="text"
              value={line3}
              onChange={(e) => updateThreeLines(line1, line2Gold, e.target.value)}
              placeholder="LASTING VALUE."
              className="w-full bg-white border border-slate-200 text-slate-900 text-xs rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-amber-500 font-semibold"
            />
          </div>
        </div>
      ) : (
        <>
          {/* Quick Formatting Toolbar (Directly above the text box) */}
          <div className="flex items-center flex-wrap gap-1.5 p-1.5 bg-white border border-slate-200 rounded-xl shadow-2xs">
            <button
              type="button"
              onClick={() => insertTag('<gold>', '</gold>')}
              className="px-2.5 py-1 text-[11px] font-bold bg-amber-100 text-amber-800 hover:bg-amber-200 rounded-lg border border-amber-300 flex items-center gap-1 transition-colors cursor-pointer shadow-2xs"
              title="Insert Golden Highlighted Text (or wrap selected text)"
            >
              ✨ Gold Text
            </button>
            <div className="h-4 w-[1px] bg-slate-200 mx-0.5" />
            <button
              type="button"
              onClick={() => insertTag('<color code="#BFA16A">', '</color>')}
              className="w-5 h-5 rounded-full bg-[#BFA16A] border border-amber-400 hover:scale-110 transition-transform cursor-pointer"
              title="Gold Color (#BFA16A)"
            />
            <button
              type="button"
              onClick={() => insertTag('<color code="#C5A47E">', '</color>')}
              className="w-5 h-5 rounded-full bg-[#C5A47E] border border-amber-400 hover:scale-110 transition-transform cursor-pointer"
              title="Bronze Gold Color (#C5A47E)"
            />
            <button
              type="button"
              onClick={() => insertTag('<color code="#1C1B1A">', '</color>')}
              className="w-5 h-5 rounded-full bg-[#1C1B1A] border border-slate-400 hover:scale-110 transition-transform cursor-pointer"
              title="Dark Color (#1C1B1A)"
            />
            <button
              type="button"
              onClick={() => insertTag('<color code="#858585">', '</color>')}
              className="w-5 h-5 rounded-full bg-[#858585] border border-slate-400 hover:scale-110 transition-transform cursor-pointer"
              title="Gray Muted Color (#858585)"
            />
            <div className="h-4 w-[1px] bg-slate-200 mx-0.5" />
            <button
              type="button"
              onClick={() => insertTag('<b>', '</b>')}
              className="px-2 py-1 text-[11px] font-bold text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer"
              title="Bold Text (<b>...</b>)"
            >
              <b>B</b>
            </button>
            <button
              type="button"
              onClick={() => insertTag('<i>', '</i>')}
              className="px-2 py-1 text-[11px] font-serif italic text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer"
              title="Italic Text (<i>...</i>)"
            >
              <i>I</i>
            </button>
            <button
              type="button"
              onClick={() => insertTag('\n')}
              className="px-2 py-1 text-[10px] text-slate-600 hover:bg-slate-100 rounded-lg border border-slate-200 cursor-pointer"
              title="Insert Line Break (↵ Break)"
            >
              ↵ Break
            </button>
          </div>

          {/* Actual Input / Textarea */}
          <textarea
            ref={textareaRef}
            rows={isTextArea ? rows : Math.max(rows, 2)}
            value={value}
            onChange={(e) => onChange(e.target.value)}
            className={`w-full bg-white border border-slate-200 text-slate-900 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-600 font-sans resize-y leading-relaxed shadow-2xs transition-all ${inputClassName}`}
            placeholder={placeholder || 'Type content... Use toolbar above to format or highlight text'}
          />
        </>
      )}

      {/* Live Mini Preview Box */}
      {value && (
        <div className="p-2.5 bg-white/90 rounded-xl border border-slate-200 text-xs space-y-1 shadow-2xs">
          <span className="text-[9px] font-bold tracking-wider uppercase text-slate-400 block">
            Live Preview (Realtime Render)
          </span>
          <div className="text-slate-800 leading-snug">
            {value.split('\n').map((line, idx) => (
              <div key={idx}>
                {line.includes('<gold>') || line.includes('[gold]') || line.includes('STRONGER DECISIONS') ? (
                  <span className="text-[#BFA16A] font-semibold">{line.replace(/<.*?>|\[.*?\]/g, '')}</span>
                ) : (
                  <span>{line.replace(/<.*?>|\[.*?\]/g, '')}</span>
                )}
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
};

export const PageEditorView: React.FC<PageEditorViewProps> = ({
  page,
  pages = [],
  onBack,
  onSavePage,
  onSyncSectionToPages,
}) => {
  const [currentPage, setCurrentPage] = useState<PageItem>(page);
  const [selectedBlockId, setSelectedBlockId] = useState<string | null>(
    page.blocks[0]?.id || null
  );
  // Active Section Tab ('all' or specific block.id)
  const [activeTab, setActiveTab] = useState<string>(page.blocks[0]?.id || 'all');
  const [autosaveStatus, setAutosaveStatus] = useState<'Saved' | 'Saving...'>('Saved');
  const [isPreviewOpen, setIsPreviewOpen] = useState(false);

  // Global Section Library modal state
  const [isSectionLibraryOpen, setIsSectionLibraryOpen] = useState(false);
  const [librarySearch, setLibrarySearch] = useState('');
  const [libraryCategory, setLibraryCategory] = useState('All');

  // Sync to other pages modal state
  const [syncModalBlock, setSyncModalBlock] = useState<PageBlock | null>(null);
  const [selectedSyncPageIds, setSelectedSyncPageIds] = useState<string[]>([]);
  const [isSyncing, setIsSyncing] = useState(false);
  const [syncSuccessToast, setSyncSuccessToast] = useState<string | null>(null);

  // Helper to find other pages that have a block with this sectionKey
  const getPagesWithSectionKey = (key?: string) => {
    if (!key) return [];
    return (pages || []).filter(
      (p) => p.id !== currentPage.id && p.blocks.some((b) => b.sectionKey === key)
    );
  };

  const handleOpenSyncModal = (block: PageBlock) => {
    const matching = getPagesWithSectionKey(block.sectionKey);
    setSyncModalBlock(block);
    setSelectedSyncPageIds(matching.map((p) => p.id));
  };

  const handleExecuteSync = async () => {
    if (!syncModalBlock || !syncModalBlock.sectionKey || !onSyncSectionToPages) return;
    if (selectedSyncPageIds.length === 0) {
      alert('Please select at least one page to sync changes to.');
      return;
    }
    setIsSyncing(true);
    try {
      await onSyncSectionToPages(
        syncModalBlock.sectionKey,
        syncModalBlock.content,
        selectedSyncPageIds
      );
      const targetNames = (pages || [])
        .filter((p) => selectedSyncPageIds.includes(p.id))
        .map((p) => p.title)
        .join(', ');
      setSyncSuccessToast(`✓ Successfully synced to ${targetNames}!`);
      setTimeout(() => setSyncSuccessToast(null), 5000);
      setSyncModalBlock(null);
    } catch (err) {
      console.error('Failed to sync section:', err);
      alert('Failed to sync section to other pages. Please try again.');
    } finally {
      setIsSyncing(false);
    }
  };

  // Drag and drop reordering states
  const [draggedBlockIndex, setDraggedBlockIndex] = useState<number | null>(null);
  const [dragOverBlockIndex, setDragOverBlockIndex] = useState<number | null>(null);

  // Undo / Redo history stacks
  const [history, setHistory] = useState<PageBlock[][]>([page.blocks]);
  const [historyIndex, setHistoryIndex] = useState(0);

  // Sync prop changes
  useEffect(() => {
    setCurrentPage(page);
    const initialId = page.blocks[0]?.id || null;
    setSelectedBlockId(initialId);
    setActiveTab(initialId || 'all');
    setHistory([page.blocks]);
    setHistoryIndex(0);
  }, [page]);

  // Update blocks with history tracking
  const updateBlocks = (newBlocks: PageBlock[]) => {
    setAutosaveStatus('Saving...');
    const newHistory = history.slice(0, historyIndex + 1);
    newHistory.push(newBlocks);
    setHistory(newHistory);
    setHistoryIndex(newHistory.length - 1);

    const updated = {
      ...currentPage,
      blocks: newBlocks,
      lastEdited: 'Just now',
    };
    setCurrentPage(updated);

    setTimeout(() => {
      setAutosaveStatus('Saved');
    }, 500);
  };

  const handleUndo = () => {
    if (historyIndex > 0) {
      const prevIndex = historyIndex - 1;
      setHistoryIndex(prevIndex);
      setCurrentPage({
        ...currentPage,
        blocks: history[prevIndex],
      });
    }
  };

  const handleRedo = () => {
    if (historyIndex < history.length - 1) {
      const nextIndex = historyIndex + 1;
      setHistoryIndex(nextIndex);
      setCurrentPage({
        ...currentPage,
        blocks: history[nextIndex],
      });
    }
  };

  // Handler to update SEO metadata (meta title, description, keywords)
  const handleUpdateSeoMetadata = (field: 'metaTitle' | 'metaDescription' | 'metaKeywords', value: string) => {
    setAutosaveStatus('Saving...');
    const updated = {
      ...currentPage,
      [field]: value,
      lastEdited: 'Just now',
    };
    setCurrentPage(updated);
    setTimeout(() => {
      setAutosaveStatus('Saved');
    }, 400);
  };

  // Toggle Visibility of a section (Show / Hide)
  const handleToggleVisibility = (blockId: string) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const nextVis = !(b.isVisible ?? true);
        return {
          ...b,
          isVisible: nextVis,
          content: {
            ...b.content,
            isVisible: nextVis,
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Add new image to a block
  const handleAddImageToBlock = (blockId: string) => {
    const newImage: SectionImage = {
      id: `img-${Date.now()}`,
      url: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
      alt: 'Luxury Real Estate Asset',
      caption: 'New Asset Showcase',
    };

    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const existingImages = b.content.images || [];
        return {
          ...b,
          content: {
            ...b.content,
            images: [...existingImages, newImage],
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Update specific image properties
  const handleUpdateImage = (
    blockId: string,
    imageId: string,
    field: keyof SectionImage,
    value: string
  ) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const updatedImages = (b.content.images || []).map((img) =>
          img.id === imageId ? { ...img, [field]: value } : img
        );
        return {
          ...b,
          content: {
            ...b.content,
            images: updatedImages,
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Remove specific image from block
  const handleRemoveImage = (blockId: string, imageId: string) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const updatedImages = (b.content.images || []).filter(
          (img) => img.id !== imageId
        );
        return {
          ...b,
          content: {
            ...b.content,
            images: updatedImages,
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Update specific item inside block.content.items
  const handleUpdateBlockItem = (
    blockId: string,
    itemIndex: number,
    field: keyof BlockItem,
    value: string
  ) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const currentItems = b.content.items || [];
        const newItems = currentItems.map((item, idx) =>
          idx === itemIndex ? { ...item, [field]: value } : item
        );
        return {
          ...b,
          content: {
            ...b.content,
            items: newItems,
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Add new item to block
  const handleAddBlockItem = (blockId: string) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const currentItems = b.content.items || [];
        const isOpportunities = b.sectionKey === 'FeaturedOpportunitiesSection';
        const isInsights = b.sectionKey === 'InsightsSection';
        const isStats = b.sectionKey === 'StatsSection' || b.sectionKey === 'HomeStatsSection';
        const isReviews = b.sectionKey === 'ReviewsHomeSection' || b.id === 'home-reviews';
        const isFaq = b.sectionKey === 'BuyerGuideHomeSection' || b.id === 'home-buyerguide';
        let newItem: BlockItem;

        if (isOpportunities) {
          newItem = {
            label: 'New Premier Opportunity',
            subtitle: 'By Developer',
            badge: 'PRIME ASSET',
            score: '90',
            value: 'Curated luxury investment opportunity.',
            image: '/the vally.png',
            link: '/opportunities',
          };
        } else if (isReviews) {
          newItem = {
            label: 'New Client Name',
            subtitle: 'Verified Client',
            badge: '5',
            value: 'Outstanding advice and completely transparent service from FS Advisory throughout our property search in Dubai.',
            image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80',
          };
        } else if (isFaq) {
          newItem = {
            label: 'New Frequently Asked Question?',
            value: 'Detailed explanation and clear guidance for investors and buyers.',
          };
        } else if (isInsights) {
          newItem = {
            label: 'New Market Insight',
            value: 'Comprehensive intelligence report overview and key trends.',
            image: '/outlook.png',
            link: '/insights',
          };
        } else if (isStats) {
          newItem = {
            label: '10+',
            value: 'New Stat Metric',
          };
        } else {
          newItem = {
            label: 'New Strategic Feature',
            value: 'Feature description or key metric',
            icon: '/g.png',
          };
        }
        return {
          ...b,
          content: {
            ...b.content,
            items: [...currentItems, newItem],
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Remove item from block
  const handleRemoveBlockItem = (blockId: string, itemIndex: number) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        const currentItems = b.content.items || [];
        return {
          ...b,
          content: {
            ...b.content,
            items: currentItems.filter((_, idx) => idx !== itemIndex),
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Add new dynamic block to page
  const handleAddBlock = (type: BlockType) => {
    const newBlockId = `block-${Date.now()}`;
    let newContent = {};

    if (type === 'text') {
      newContent = {
        title: 'New Section Title',
        body: 'Click here to edit this paragraph text or adjust parameters in the right panel.',
        fontSize: 'lg',
        alignment: 'left',
        bgColor: 'white',
        isVisible: true,
        images: [],
      };
    } else if (type === 'image') {
      newContent = {
        title: 'Featured Image Section',
        isVisible: true,
        images: [
          {
            id: `img-${Date.now()}`,
            url: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
            alt: 'Real Estate Asset',
            caption: 'Prime Property Portfolio',
          },
        ],
        bgColor: 'white',
      };
    } else if (type === 'button') {
      newContent = {
        buttonText: 'Explore Strategic Offerings',
        buttonUrl: '/contact',
        alignment: 'center',
        bgColor: 'accent-light',
        isVisible: true,
        images: [],
      };
    } else if (type === 'section') {
      newContent = {
        title: 'Highlighted Container Section',
        body: 'Custom callout container section for strategic data metrics.',
        bgColor: 'accent-light',
        alignment: 'left',
        isVisible: true,
        images: [],
      };
    }

    const newBlock: PageBlock = {
      id: newBlockId,
      type,
      isVisible: true,
      content: newContent,
    };

    const updatedBlocks = [...currentPage.blocks, newBlock];
    updateBlocks(updatedBlocks);
    setSelectedBlockId(newBlockId);
    setActiveTab(newBlockId);
  };

  // Reorder blocks by drag and drop
  const handleDropBlock = (fromIndex: number | null, toIndex: number) => {
    if (fromIndex === null || fromIndex === toIndex || fromIndex < 0 || toIndex < 0) return;
    const newBlocks = [...currentPage.blocks];
    const [movedBlock] = newBlocks.splice(fromIndex, 1);
    newBlocks.splice(toIndex, 0, movedBlock);
    updateBlocks(newBlocks);
    setDraggedBlockIndex(null);
    setDragOverBlockIndex(null);
  };

  // Add section from global existing website library
  const handleAddGlobalSection = (secDef: GlobalSectionDefinition) => {
    const count = currentPage.blocks.filter((b) => b.sectionKey === secDef.sectionKey).length;
    const newBlockId = `sec-${secDef.sectionKey.toLowerCase()}-${Date.now()}`;
    const newBlock: PageBlock = {
      id: newBlockId,
      type: secDef.type,
      sectionKey: secDef.sectionKey,
      isVisible: true,
      content: {
        ...JSON.parse(JSON.stringify(secDef.defaultContent)),
        sectionName: `${currentPage.blocks.length + 1}. ${secDef.title}${count > 0 ? ` (#${count + 1})` : ''}`,
      },
    };
    const updated = [...currentPage.blocks, newBlock];
    updateBlocks(updated);
    setSelectedBlockId(newBlockId);
    setActiveTab(newBlockId);
  };

  // Delete block (only for dynamic pages)
  const handleDeleteBlock = (blockId: string) => {
    if (currentPage.isFixed) {
      alert('This is a Core Website Page. Structural sections are preserved to ensure frontend stability.');
      return;
    }
    if (currentPage.blocks.length <= 1) {
      alert('A page must contain at least one section.');
      return;
    }
    const updatedBlocks = currentPage.blocks.filter((b) => b.id !== blockId);
    updateBlocks(updatedBlocks);
    const nextId = updatedBlocks[0]?.id || 'all';
    setSelectedBlockId(nextId);
    setActiveTab(nextId);
  };

  // Move block up / down
  const handleMoveBlock = (index: number, direction: 'up' | 'down') => {
    const targetIndex = direction === 'up' ? index - 1 : index + 1;
    if (targetIndex < 0 || targetIndex >= currentPage.blocks.length) return;

    const newBlocks = [...currentPage.blocks];
    const [moved] = newBlocks.splice(index, 1);
    newBlocks.splice(targetIndex, 0, moved);
    updateBlocks(newBlocks);
  };

  // Update specific block content property
  const handleUpdateBlockContent = (blockId: string, key: string, value: any) => {
    const updatedBlocks = currentPage.blocks.map((b) => {
      if (b.id === blockId) {
        return {
          ...b,
          content: {
            ...b.content,
            [key]: value,
          },
        };
      }
      return b;
    });
    updateBlocks(updatedBlocks);
  };

  // Save changes
  const handleSave = (status?: PageStatus) => {
    const updated = {
      ...currentPage,
      status: status || currentPage.status,
      lastEdited: 'Just now',
    };
    onSavePage(updated);
    alert(`"${updated.title}" saved successfully (${updated.status})!`);
  };

  const selectedBlock = currentPage.blocks.find((b) => b.id === selectedBlockId);

  // Filter blocks based on active tab
  const displayedBlocks = activeTab === 'all'
    ? currentPage.blocks
    : currentPage.blocks.filter((b) => b.id === activeTab);

  // Helper to format concise box labels without horizontal scrolling
  const getShortSectionName = (name?: string, idx?: number) => {
    if (!name) return `Sec ${(idx ?? 0) + 1}`;
    return name
      .replace(/ Section$/i, '')
      .replace(/ Preview$/i, '')
      .replace(/ Showcase$/i, '')
      .replace(/Home Key Statistics Bar/i, '2. Stats Bar')
      .replace(/Featured Opportunities/i, '4. Opportunities')
      .replace(/Market Insights/i, '5. Insights');
  };

  return (
    <div className="flex flex-col h-[calc(100vh-64px)] bg-slate-50">
      {/* Top Editor Control Bar */}
      <div className="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between z-10">
        {/* Left: Back & Title info */}
        <div className="flex items-center gap-4">
          <button
            onClick={onBack}
            className="p-2 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-colors flex items-center gap-1.5 text-xs font-semibold"
          >
            <ArrowLeft className="w-4 h-4" />
            Pages Directory
          </button>
          <div className="h-5 w-px bg-slate-200" />
          <div>
            <div className="flex items-center gap-2">
              <h2 className="font-bold text-slate-900 text-base flex items-center gap-1.5">
                {currentPage.title}
                {currentPage.isFixed && (
                  <span className="text-[10px] bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full font-semibold border border-blue-200 flex items-center gap-1">
                    <Lock className="w-3 h-3" /> Core Page (Fixed Structure)
                  </span>
                )}
              </h2>
              <span className={`text-[10px] px-2 py-0.5 rounded-full font-semibold ${
                currentPage.status === 'Published' 
                  ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                  : 'bg-amber-50 text-amber-700 border border-amber-200'
              }`}>
                {currentPage.status}
              </span>
            </div>
            <div className="text-[11px] font-mono text-slate-400">/{currentPage.slug}</div>
          </div>
        </div>

        {/* Center: Undo/Redo & Autosave */}
        <div className="flex items-center gap-4">
          <div className="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200">
            <button
              onClick={handleUndo}
              disabled={historyIndex <= 0}
              className="p-1.5 text-slate-600 hover:text-slate-900 disabled:opacity-30 disabled:hover:text-slate-600 rounded-lg"
              title="Undo"
            >
              <RotateCcw className="w-4 h-4" />
            </button>
            <button
              onClick={handleRedo}
              disabled={historyIndex >= history.length - 1}
              className="p-1.5 text-slate-600 hover:text-slate-900 disabled:opacity-30 disabled:hover:text-slate-600 rounded-lg"
              title="Redo"
            >
              <RotateCw className="w-4 h-4" />
            </button>
          </div>

          <div className="flex items-center gap-1.5 text-xs text-slate-500">
            <span className={`w-2 h-2 rounded-full ${
              autosaveStatus === 'Saved' ? 'bg-emerald-500' : 'bg-blue-600 animate-pulse'
            }`} />
            <span className="font-medium text-[11px]">{autosaveStatus}</span>
          </div>
        </div>

        {/* Right: Actions */}
        <div className="flex items-center gap-3">
          <button
            onClick={() => setIsPreviewOpen(true)}
            className="px-3.5 py-2 rounded-xl text-slate-700 hover:bg-slate-100 border border-slate-200 text-xs font-semibold flex items-center gap-1.5 transition-colors"
          >
            <Eye className="w-4 h-4 text-slate-500" />
            Preview Page
          </button>
          <button
            onClick={() => handleSave('Draft')}
            className="px-3.5 py-2 rounded-xl text-slate-700 hover:bg-slate-100 border border-slate-200 text-xs font-bold transition-colors"
          >
            Save Draft
          </button>
          <button
            onClick={() => handleSave('Published')}
            className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors shadow-xs flex items-center gap-1.5"
          >
            <CheckCircle2 className="w-4 h-4" />
            Publish Updates
          </button>
        </div>
      </div>

      {/* Sections Box Navigation Bar (Wrapped boxes, no scrollbar) */}
      <div className="bg-white border-b border-slate-200 px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 shadow-2xs">
        <div className="flex flex-wrap items-center gap-2">
          <span className="text-[11px] font-bold text-slate-400 uppercase tracking-wider shrink-0 pr-1 flex items-center gap-1.5">
            <Layers className="w-3.5 h-3.5 text-blue-600" /> Sections:
          </span>

          {/* All Sections Overview Box */}
          <button
            onClick={() => setActiveTab('all')}
            className={`px-3 py-1.5 rounded-xl text-xs font-semibold transition-all border shrink-0 ${
              activeTab === 'all'
                ? 'bg-blue-600 text-white border-blue-600 shadow-xs'
                : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100 hover:border-slate-300'
            }`}
          >
            All Sections ({currentPage.blocks.length})
          </button>

          {/* Individual Section Boxes */}
          {currentPage.blocks.map((block, idx) => {
            const isTabActive = activeTab === block.id;
            const isBlockVisible = block.isVisible ?? true;
            const imagesCount = block.content.images?.length || (block.content.imageUrl ? 1 : 0);
            const shortName = getShortSectionName(block.content.sectionName, idx);

            return (
              <button
                key={block.id}
                onClick={() => {
                  setActiveTab(block.id);
                  setSelectedBlockId(block.id);
                }}
                title={block.content.sectionName || `Section ${idx + 1}`}
                className={`px-3 py-1.5 rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5 shrink-0 border ${
                  isTabActive
                    ? 'bg-blue-600 text-white border-blue-600 shadow-xs'
                    : isBlockVisible
                    ? 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300'
                    : 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100'
                }`}
              >
                <span>{shortName}</span>

                {/* Show/Hide status tag */}
                {!isBlockVisible && (
                  <span title="Hidden from live website" className="text-[10px] bg-amber-200/80 text-amber-900 px-1.5 py-0.2 rounded font-mono flex items-center gap-0.5">
                    <EyeOff className="w-2.5 h-2.5" /> Hidden
                  </span>
                )}

                {/* Images Counter Badge */}
                {imagesCount > 0 && (
                  <span className={`text-[10px] px-1.5 py-0.2 rounded font-mono ${
                    isTabActive ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-600'
                  }`}>
                    🖼️ {imagesCount}
                  </span>
                )}
              </button>
            );
          })}
        </div>

        {/* Section Library and Quick Add Actions */}
        <div className="flex items-center gap-2 shrink-0">
          <button
            type="button"
            onClick={() => setIsSectionLibraryOpen(true)}
            className="text-xs bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold px-3.5 py-1.5 rounded-xl flex items-center gap-1.5 shrink-0 transition-all shadow-xs cursor-pointer"
          >
            <Sparkles className="w-3.5 h-3.5" />
            Website Sections Library ({GLOBAL_SECTIONS_CATALOG.length})
          </button>

          {!currentPage.isFixed && (
            <button
              type="button"
              onClick={() => handleAddBlock('text')}
              className="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-3 py-1.5 rounded-xl flex items-center gap-1 shrink-0 transition-colors border border-slate-300 cursor-pointer"
            >
              <Plus className="w-3.5 h-3.5" /> Blank Section
            </button>
          )}
        </div>
      </div>

      {/* Main Canvas & Settings Layout */}
      <div className="flex-1 flex overflow-hidden">
        {/* Center Editor Canvas */}
        <div className="flex-1 overflow-y-auto p-8 space-y-6">
          {/* SEO Metadata & Search Engine Optimization Card (Present on ALL pages: Core & Dynamic) */}
          <div className="max-w-5xl mx-auto bg-white border border-slate-200 rounded-3xl p-6 shadow-xs space-y-4">
            <div className="flex items-center justify-between pb-3 border-b border-slate-100">
              <div className="flex items-center gap-2.5">
                <div className="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                  <Search className="w-4 h-4" />
                </div>
                <div>
                  <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                    SEO & Search Engine Metadata
                    <span className="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-semibold border border-slate-200">
                      Page Metadata
                    </span>
                  </h3>
                  <p className="text-[11px] text-slate-500">Configure meta title, meta description, and keywords for search engines</p>
                </div>
              </div>
            </div>

            {/* 3 Input Boxes for SEO */}
            <div className="grid grid-cols-1 gap-4">
              {/* 1. Meta Title (Input Box) */}
              <div>
                <div className="flex items-center justify-between mb-1.5">
                  <label className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                    Meta Title <span className="text-blue-600 font-normal text-[11px] font-mono">(input box)</span>
                  </label>
                  <span className={`text-[10px] font-mono ${
                    (currentPage.metaTitle || '').length > 60 ? 'text-amber-600 font-bold' : 'text-slate-400'
                  }`}>
                    {(currentPage.metaTitle || '').length} / 60 chars
                  </span>
                </div>
                <input
                  type="text"
                  placeholder="e.g. FS Real Estate | Premier Luxury Properties & Investment Advisory Dubai"
                  value={currentPage.metaTitle || ''}
                  onChange={(e) => handleUpdateSeoMetadata('metaTitle', e.target.value)}
                  className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all font-medium"
                />
              </div>

              {/* 2. Meta Description (Textarea Box) */}
              <div>
                <div className="flex items-center justify-between mb-1.5">
                  <label className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                    Meta Description <span className="text-blue-600 font-normal text-[11px] font-mono">(textarea box)</span>
                  </label>
                  <span className={`text-[10px] font-mono ${
                    (currentPage.metaDescription || '').length > 160 ? 'text-amber-600 font-bold' : 'text-slate-400'
                  }`}>
                    {(currentPage.metaDescription || '').length} / 160 chars
                  </span>
                </div>
                <textarea
                  rows={3}
                  placeholder="e.g. Discover prime luxury real estate in Dubai with FS Real Estate. Exclusive villas, penthouses, and strategic property investments..."
                  value={currentPage.metaDescription || ''}
                  onChange={(e) => handleUpdateSeoMetadata('metaDescription', e.target.value)}
                  className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all font-medium resize-none leading-relaxed"
                />
              </div>

              {/* 3. Meta Keywords (Input Box) */}
              <div>
                <div className="flex items-center justify-between mb-1.5">
                  <label className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                    Meta Keywords / Keywords <span className="text-blue-600 font-normal text-[11px] font-mono">(input box)</span>
                  </label>
                  <span className="text-[10px] text-slate-400 font-mono">
                    Comma-separated tags
                  </span>
                </div>
                <input
                  type="text"
                  placeholder="e.g. dubai real estate, luxury property, luxury villas, property investment, fs real estate"
                  value={currentPage.metaKeywords || ''}
                  onChange={(e) => handleUpdateSeoMetadata('metaKeywords', e.target.value)}
                  className="w-full bg-slate-50 border border-slate-200 text-slate-900 text-xs rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all font-medium font-mono"
                />
              </div>
            </div>
          </div>

          {/* Core Page Fixed Structure Notice Banner */}
          {currentPage.isFixed && (
            <div className="max-w-5xl mx-auto bg-blue-50/70 border border-blue-200 rounded-2xl p-4 shadow-xs flex items-start gap-3">
              <div className="p-2 rounded-xl bg-blue-600 text-white shrink-0 mt-0.5">
                <Lock className="w-4 h-4" />
              </div>
              <div className="text-xs">
                <div className="font-bold text-blue-900 flex items-center gap-2">
                  <span>Core Website Page (Fixed Frontend Structure)</span>
                  <span className="text-[10px] bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-mono">
                    Tabbed Sections Mode
                  </span>
                </div>
                <div className="text-blue-700 mt-0.5 leading-relaxed">
                  Click any tab above to switch sections directly. Use the <strong>Show / Hide</strong> toggle to control live section visibility, and attach or edit multiple section images below.
                </div>
              </div>
            </div>
          )}

          {/* Rendered Block List (Filtered by active tab) */}
          <div className="max-w-5xl mx-auto space-y-6">
            {displayedBlocks.map((block, index) => {
              const isSelected = selectedBlockId === block.id;
              const isBlockVisible = block.isVisible ?? true;
              const blockImages = block.content.images || [];
              const actualIndex = currentPage.blocks.findIndex((b) => b.id === block.id);
              const isDragged = draggedBlockIndex === actualIndex;
              const isDragOver = dragOverBlockIndex === actualIndex;

              return (
                <div
                  key={block.id}
                  onClick={() => setSelectedBlockId(block.id)}
                  draggable={!currentPage.isFixed}
                  onDragStart={(e) => {
                    e.dataTransfer.setData('text/plain', String(actualIndex));
                    setDraggedBlockIndex(actualIndex);
                  }}
                  onDragOver={(e) => {
                    e.preventDefault();
                    setDragOverBlockIndex(actualIndex);
                  }}
                  onDragLeave={() => {
                    if (dragOverBlockIndex === actualIndex) setDragOverBlockIndex(null);
                  }}
                  onDrop={(e) => {
                    e.preventDefault();
                    handleDropBlock(draggedBlockIndex, actualIndex);
                  }}
                  onDragEnd={() => {
                    setDraggedBlockIndex(null);
                    setDragOverBlockIndex(null);
                  }}
                  className={`bg-white rounded-3xl border transition-all cursor-pointer relative group ${
                    isSelected
                      ? 'border-blue-600 ring-2 ring-blue-600/20 shadow-md'
                      : 'border-slate-200 hover:border-slate-300 shadow-xs'
                  } ${!isBlockVisible ? 'border-dashed border-amber-300 bg-amber-50/20' : ''} ${
                    isDragOver ? 'ring-2 ring-blue-500 bg-blue-50/30 scale-[1.01]' : ''
                  } ${isDragged ? 'opacity-40' : ''}`}
                >
                  {/* Section Label Header with Visibility Toggle and Controls */}
                  <div className="px-6 py-3.5 border-b border-slate-100 flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider bg-slate-50/50 rounded-t-3xl">
                    <div className="flex items-center gap-2">
                      {!currentPage.isFixed && (
                        <div
                          className="cursor-grab active:cursor-grabbing text-slate-400 hover:text-blue-600 p-1 rounded hover:bg-slate-200/60 transition-colors"
                          title="Drag and drop to reorder this section"
                        >
                          <GripVertical className="w-4 h-4" />
                        </div>
                      )}
                      <span className="flex items-center gap-1.5 text-blue-600">
                        {currentPage.isFixed && <Lock className="w-3.5 h-3.5 text-blue-600" />}
                        {block.content.sectionName || `Section ${index + 1}`}
                      </span>
                      {block.sectionKey && (
                        <span className="font-mono text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded font-normal">
                          {block.sectionKey}
                        </span>
                      )}
                    </div>

                    {/* Section Visibility & Actions Bar */}
                    <div className="flex items-center gap-2">
                      {/* One-Click Global Sync Button */}
                      {block.sectionKey && onSyncSectionToPages && (
                        (() => {
                          const matchingPages = getPagesWithSectionKey(block.sectionKey);
                          const count = matchingPages.length;
                          return (
                            <button
                              type="button"
                              onClick={(e) => {
                                e.stopPropagation();
                                handleOpenSyncModal(block);
                              }}
                              className={`px-2.5 py-1 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-all border cursor-pointer ${
                                count > 0
                                  ? 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100 hover:border-blue-300 shadow-2xs'
                                  : 'bg-slate-50 text-slate-500 border-slate-200 hover:bg-slate-100'
                              }`}
                              title={
                                count > 0
                                  ? `Sync edits of this section to ${count} other page(s) (${matchingPages.map((p) => p.title).join(', ')})`
                                  : 'This section is currently only on this page'
                              }
                            >
                              <RefreshCw className="w-3.5 h-3.5 text-blue-600" />
                              <span>{count > 0 ? `Sync (${count} Pages)` : 'Sync Section'}</span>
                            </button>
                          );
                        })()
                      )}

                      {/* Show / Hide Toggle Button */}
                      <button
                        onClick={(e) => {
                          e.stopPropagation();
                          handleToggleVisibility(block.id);
                        }}
                        className={`px-3 py-1 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors border ${
                          isBlockVisible
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'
                            : 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100'
                        }`}
                        title={isBlockVisible ? 'Section is visible on live site. Click to hide.' : 'Section is hidden. Click to show.'}
                      >
                        {isBlockVisible ? (
                          <>
                            <Eye className="w-3.5 h-3.5 text-emerald-600" />
                            <span>Visible</span>
                          </>
                        ) : (
                          <>
                            <EyeOff className="w-3.5 h-3.5 text-amber-600" />
                            <span>Hidden</span>
                          </>
                        )}
                      </button>

                      {/* Content Alignment Selector */}
                      <div className="flex items-center gap-0.5 bg-white border border-slate-200 rounded-xl p-0.5 shadow-2xs">
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            handleUpdateBlockContent(block.id, 'alignment', 'left');
                          }}
                          className={`p-1 rounded-lg transition-colors cursor-pointer ${
                            (block.content.alignment || 'left') === 'left'
                              ? 'bg-blue-600 text-white'
                              : 'text-slate-400 hover:text-slate-700'
                          }`}
                          title="Align Left"
                        >
                          <AlignLeft className="w-3.5 h-3.5" />
                        </button>
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            handleUpdateBlockContent(block.id, 'alignment', 'center');
                          }}
                          className={`p-1 rounded-lg transition-colors cursor-pointer ${
                            block.content.alignment === 'center'
                              ? 'bg-blue-600 text-white'
                              : 'text-slate-400 hover:text-slate-700'
                          }`}
                          title="Align Center"
                        >
                          <AlignCenter className="w-3.5 h-3.5" />
                        </button>
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            handleUpdateBlockContent(block.id, 'alignment', 'right');
                          }}
                          className={`p-1 rounded-lg transition-colors cursor-pointer ${
                            block.content.alignment === 'right'
                              ? 'bg-blue-600 text-white'
                              : 'text-slate-400 hover:text-slate-700'
                          }`}
                          title="Align Right"
                        >
                          <AlignRight className="w-3.5 h-3.5" />
                        </button>
                      </div>

                      {/* Move Up/Down & Delete buttons */}
                      <div className="flex items-center gap-1 bg-white border border-slate-200 rounded-xl p-0.5">
                        <button
                          onClick={(e) => {
                            e.stopPropagation();
                            handleMoveBlock(index, 'up');
                          }}
                          disabled={index === 0}
                          className="p-1 text-slate-400 hover:text-slate-700 disabled:opacity-20"
                          title="Move Up"
                        >
                          <ArrowUp className="w-3.5 h-3.5" />
                        </button>
                        <button
                          onClick={(e) => {
                            e.stopPropagation();
                            handleMoveBlock(index, 'down');
                          }}
                          disabled={index === currentPage.blocks.length - 1}
                          className="p-1 text-slate-400 hover:text-slate-700 disabled:opacity-20"
                          title="Move Down"
                        >
                          <ArrowDown className="w-3.5 h-3.5" />
                        </button>
                        {!currentPage.isFixed && (
                          <button
                            onClick={(e) => {
                              e.stopPropagation();
                              handleDeleteBlock(block.id);
                            }}
                            className="p-1 text-slate-400 hover:text-red-600"
                            title="Delete Section"
                          >
                            <Trash2 className="w-3.5 h-3.5" />
                          </button>
                        )}
                      </div>
                    </div>
                  </div>

                  {/* Hidden Alert Banner if hidden */}
                  {!isBlockVisible && (
                    <div className="mx-6 mt-4 p-3 bg-amber-50 border border-amber-200 rounded-2xl flex items-center justify-between text-xs text-amber-800">
                      <div className="flex items-center gap-2">
                        <EyeOff className="w-4 h-4 text-amber-600" />
                        <span>This section is currently <strong>Hidden</strong> and will not be displayed to visitors on the live website.</span>
                      </div>
                      <button
                        onClick={(e) => {
                          e.stopPropagation();
                          handleToggleVisibility(block.id);
                        }}
                        className="font-bold underline hover:text-amber-900 ml-2"
                      >
                        Show Section
                      </button>
                    </div>
                  )}

                  {/* Block Content Render */}
                  <div className={`p-6 space-y-6 ${!isBlockVisible ? 'opacity-70' : ''}`}>
                    {/* Text / Headings / Subtitle */}
                    <div className={`space-y-3 text-${block.content.alignment || 'left'}`}>
                      {block.content.subtitle !== undefined && (
                        <RichTextEditorInput
                          label="Subtitle / Tagline"
                          value={block.content.subtitle || ''}
                          onChange={(val) =>
                            handleUpdateBlockContent(block.id, 'subtitle', val)
                          }
                          placeholder="Section tagline... e.g. ADVISORY FIRST. ALWAYS."
                          inputClassName="text-xs font-bold uppercase tracking-widest text-blue-600 font-sans"
                          rows={1}
                        />
                      )}

                      <RichTextEditorInput
                        label="Headline Title"
                        value={block.content.title || ''}
                        onChange={(val) =>
                          handleUpdateBlockContent(block.id, 'title', val)
                        }
                        showThreeLineBuilder={true}
                        placeholder="Headline Title... e.g. BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE."
                        inputClassName="text-lg sm:text-xl font-bold text-slate-900 leading-tight"
                        rows={2}
                      />

                      {block.content.body !== undefined && (
                        <RichTextEditorInput
                          label="Body Content Description"
                          value={block.content.body || ''}
                          onChange={(val) =>
                            handleUpdateBlockContent(block.id, 'body', val)
                          }
                          isTextArea={true}
                          rows={4}
                          placeholder="Section description text..."
                          inputClassName="text-sm text-slate-700 leading-relaxed font-sans"
                        />
                      )}

                      {/* Button Action Setting if applicable */}
                      {(block.content.buttonText !== undefined || block.type === 'button') && (
                        <>
                          <div className="pt-2 flex flex-col sm:flex-row sm:items-center gap-3">
                            <div className="flex-1">
                              <label className="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                Button Label
                              </label>
                              <input
                                type="text"
                                value={block.content.buttonText || ''}
                                onChange={(e) =>
                                  handleUpdateBlockContent(block.id, 'buttonText', e.target.value)
                                }
                                placeholder="Button Text..."
                                className="w-full text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
                              />
                            </div>
                            <div className="flex-1">
                              <label className="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                Button Target Route
                              </label>
                              <input
                                type="text"
                                value={block.content.buttonUrl || ''}
                                onChange={(e) =>
                                  handleUpdateBlockContent(block.id, 'buttonUrl', e.target.value)
                                }
                                placeholder="/route..."
                                className="w-full text-xs font-mono text-slate-600 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
                              />
                            </div>
                          </div>

                          {/* Optional Secondary Button (e.g. Explore Opportunities) */}
                          {block.content.secondaryButtonText !== undefined && (
                            <div className="pt-1 flex flex-col sm:flex-row sm:items-center gap-3">
                              <div className="flex-1">
                                <label className="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                  Secondary Button Label
                                </label>
                                <input
                                  type="text"
                                  value={block.content.secondaryButtonText || ''}
                                  onChange={(e) =>
                                    handleUpdateBlockContent(block.id, 'secondaryButtonText', e.target.value)
                                  }
                                  placeholder="Secondary Button Text..."
                                  className="w-full text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
                                />
                              </div>
                              <div className="flex-1">
                                <label className="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                  Secondary Target Route
                                </label>
                                <input
                                  type="text"
                                  value={block.content.secondaryButtonUrl || ''}
                                  onChange={(e) =>
                                    handleUpdateBlockContent(block.id, 'secondaryButtonUrl', e.target.value)
                                  }
                                  placeholder="/route..."
                                  className="w-full text-xs font-mono text-slate-600 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
                                />
                              </div>
                            </div>
                          )}
                        </>
                      )}
                    </div>

                    {/* Key Feature Columns / Items (e.g. Goal-Focused, Market Insight or Opportunities) */}
                    {block.content.items && (
                      <div className="pt-4 border-t border-slate-100 space-y-3">
                        <div className="flex items-center justify-between">
                          <label className="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                            <Sparkles className="w-4 h-4 text-blue-600" />
                            {block.sectionKey === 'FeaturedOpportunitiesSection'
                              ? 'Curated Opportunities Cards'
                              : block.sectionKey === 'InsightsSection'
                              ? 'Market Insights Cards'
                              : block.sectionKey === 'StatsSection' || block.sectionKey === 'HomeStatsSection'
                              ? 'Track Record & Key Stats Items'
                              : block.sectionKey === 'ReviewsHomeSection' || block.id === 'home-reviews'
                              ? 'Client Reviews & Testimonials'
                              : block.sectionKey === 'BuyerGuideHomeSection' || block.id === 'home-buyerguide'
                              ? 'Buyer Guide FAQ Items'
                              : 'Key Features & Pillars'}{' '}
                            ({block.content.items.length})
                          </label>
                          <button
                            onClick={(e) => {
                              e.stopPropagation();
                              handleAddBlockItem(block.id);
                            }}
                            className="px-3 py-1.5 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white rounded-xl text-xs font-semibold flex items-center gap-1 transition-all"
                          >
                            <Plus className="w-3.5 h-3.5" /> Add{' '}
                            {block.sectionKey === 'FeaturedOpportunitiesSection'
                              ? 'Opportunity'
                              : block.sectionKey === 'InsightsSection'
                              ? 'Insight Card'
                              : block.sectionKey === 'StatsSection' || block.sectionKey === 'HomeStatsSection'
                              ? 'Stat Item'
                              : block.sectionKey === 'ReviewsHomeSection' || block.id === 'home-reviews'
                              ? 'Review'
                              : block.sectionKey === 'BuyerGuideHomeSection' || block.id === 'home-buyerguide'
                              ? 'FAQ Question'
                              : 'Feature'}
                          </button>
                        </div>

                        <div className={`grid gap-3 ${
                          block.sectionKey === 'InsightsSection' || block.sectionKey === 'StatsSection' || block.sectionKey === 'HomeStatsSection'
                            ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'
                            : block.sectionKey === 'ReviewsHomeSection' || block.id === 'home-reviews'
                            ? 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4'
                            : 'grid-cols-1 md:grid-cols-3'
                        }`}>
                          {block.content.items.map((item, itmIdx) => {
                            const isStatsBlock = block.sectionKey === 'StatsSection' || block.sectionKey === 'HomeStatsSection';

                            if (isStatsBlock) {
                              return (
                                <div
                                  key={itmIdx}
                                  className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2 relative group/item"
                                >
                                  <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                                    <span>Stat Item #{itmIdx + 1}</span>
                                    <button
                                      onClick={(e) => {
                                        e.stopPropagation();
                                        handleRemoveBlockItem(block.id, itmIdx);
                                      }}
                                      className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                      title="Remove Stat"
                                    >
                                      <Trash2 className="w-3.5 h-3.5" />
                                    </button>
                                  </div>

                                  <div>
                                    <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                      Stat Value / Metric (Number)
                                    </label>
                                    <input
                                      type="text"
                                      value={item.label}
                                      onChange={(e) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'label', e.target.value)
                                      }
                                      className="w-full text-xs font-bold text-slate-900 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600"
                                      placeholder="e.g. 10+ or AED 1.2B+"
                                    />
                                  </div>

                                  <div>
                                    <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                      Stat Label / Description
                                    </label>
                                    <input
                                      type="text"
                                      value={item.value}
                                      onChange={(e) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'value', e.target.value)
                                      }
                                      className="w-full text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600"
                                      placeholder="e.g. Client First or Families Advised"
                                    />
                                  </div>
                                </div>
                              );
                            }

                            if (block.sectionKey === 'InsightsSection') {
                              return (
                                <div
                                  key={itmIdx}
                                  className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2 relative group/item"
                                >
                                  <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                                    <span>Insight #{itmIdx + 1}</span>
                                    <button
                                      onClick={(e) => {
                                        e.stopPropagation();
                                        handleRemoveBlockItem(block.id, itmIdx);
                                      }}
                                      className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                      title="Remove Card"
                                    >
                                      <Trash2 className="w-3.5 h-3.5" />
                                    </button>
                                  </div>

                                  {/* Thumbnail & Image URL */}
                                  <div className="space-y-1">
                                    {item.image && (
                                      <div className="h-24 bg-slate-200 rounded-lg overflow-hidden relative border border-slate-200">
                                        <img
                                          src={item.image}
                                          alt={item.label}
                                          className="w-full h-full object-cover"
                                          onError={(e) => {
                                            (e.target as HTMLImageElement).src = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80';
                                          }}
                                        />
                                      </div>
                                    )}
                                    <ImageFieldWithPicker
                                      label="Card Image Path"
                                      value={item.image || ''}
                                      onChange={(val) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'image', val)
                                      }
                                      placeholder="/outlook.png or choose from media"
                                      compact
                                    />
                                  </div>

                                  {/* Title in Gold style */}
                                  <div>
                                    <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                      Insight Title
                                    </label>
                                    <input
                                      type="text"
                                      value={item.label}
                                      onChange={(e) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'label', e.target.value)
                                      }
                                      className="w-full text-xs font-bold text-amber-700 bg-white border border-slate-200 rounded-lg px-2.5 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                      placeholder="Market Outlook"
                                    />
                                  </div>

                                  {/* Subtitle / Description */}
                                  <div>
                                    <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                      Description
                                    </label>
                                    <textarea
                                      rows={2}
                                      value={item.value}
                                      onChange={(e) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'value', e.target.value)
                                      }
                                      className="w-full text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-2.5 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600 resize-none leading-tight"
                                      placeholder="dubai real estate market outlook 2024"
                                    />
                                    </div>
                                  </div>
                                );
                              }

                              const isReviewsBlock = block.sectionKey === 'ReviewsHomeSection' || block.id === 'home-reviews';
                              const isFaqBlock = block.sectionKey === 'BuyerGuideHomeSection' || block.id === 'home-buyerguide';

                              // Dedicated Client Review Card (Matches review card styling)
                              if (isReviewsBlock) {
                                const avatarSrc = item.image && !item.image.endsWith('.png') && !item.image.includes('/g.png')
                                  ? item.image
                                  : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80';

                                return (
                                  <div
                                    key={itmIdx}
                                    className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2.5 relative group/item hover:border-amber-400 transition-colors"
                                  >
                                    {/* Header with Star Badge & Remove */}
                                    <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold uppercase">
                                      <span className="flex items-center gap-1.5 text-amber-700">
                                        <Star className="w-3.5 h-3.5 fill-amber-400 text-amber-500" />
                                        Review #{itmIdx + 1}
                                      </span>
                                      <button
                                        onClick={(e) => {
                                          e.stopPropagation();
                                          handleRemoveBlockItem(block.id, itmIdx);
                                        }}
                                        className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                        title="Remove Review"
                                      >
                                        <Trash2 className="w-3.5 h-3.5" />
                                      </button>
                                    </div>

                                    {/* Avatar Thumbnail & Image Path */}
                                    <div className="space-y-1">
                                      <div className="flex items-center gap-2.5">
                                        <div className="w-12 h-12 rounded-full overflow-hidden shrink-0 border-2 border-amber-300 bg-slate-200 shadow-sm">
                                          <img
                                            src={avatarSrc}
                                            alt={item.label}
                                            className="w-full h-full object-cover"
                                            onError={(e) => {
                                              (e.target as HTMLImageElement).src = 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80';
                                            }}
                                          />
                                        </div>
                                        <div className="flex-1 min-w-0">
                                          <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                            Client Avatar URL
                                          </label>
                                          <input
                                            type="text"
                                            value={item.image || ''}
                                            onChange={(e) =>
                                              handleUpdateBlockItem(block.id, itmIdx, 'image', e.target.value)
                                            }
                                            className="w-full text-[11px] font-mono text-slate-700 bg-white border border-slate-200 rounded-lg px-2.5 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                            placeholder="https://images.unsplash.com/..."
                                          />
                                        </div>
                                      </div>
                                    </div>

                                    {/* Client Name & Role / Status */}
                                    <div className="grid grid-cols-2 gap-2">
                                      <div>
                                        <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                          Client Name
                                        </label>
                                        <input
                                          type="text"
                                          value={item.label === 'New Strategic Feature' ? 'New Client Name' : item.label}
                                          onChange={(e) =>
                                            handleUpdateBlockItem(block.id, itmIdx, 'label', e.target.value)
                                          }
                                          className="w-full text-xs font-bold text-slate-900 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                          placeholder="e.g. Omer Khan"
                                        />
                                      </div>
                                      <div>
                                        <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                          Client Role / Status
                                        </label>
                                        <input
                                          type="text"
                                          value={item.subtitle || 'Verified Client'}
                                          onChange={(e) =>
                                            handleUpdateBlockItem(block.id, itmIdx, 'subtitle', e.target.value)
                                          }
                                          className="w-full text-xs font-semibold text-slate-600 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                          placeholder="Verified Client"
                                        />
                                      </div>
                                    </div>

                                    {/* Star Rating */}
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Star Rating
                                      </label>
                                      <div className="flex items-center gap-2">
                                        <input
                                          type="text"
                                          value={item.badge || item.score || '5'}
                                          onChange={(e) => {
                                            handleUpdateBlockItem(block.id, itmIdx, 'badge', e.target.value);
                                            handleUpdateBlockItem(block.id, itmIdx, 'score', e.target.value);
                                          }}
                                          className="w-16 text-xs font-bold text-amber-700 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600 text-center"
                                          placeholder="5"
                                        />
                                        <div className="flex items-center text-amber-400 text-xs tracking-wider">
                                          {'★'.repeat(Math.min(5, Math.max(1, Number(item.badge || item.score || 5))))}
                                        </div>
                                      </div>
                                    </div>

                                    {/* Review Testimonial Text */}
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Review Testimonial
                                      </label>
                                      <textarea
                                        rows={3}
                                        value={item.value === 'Feature description or key metric' ? 'Outstanding advice and professional guidance from FS Advisory.' : item.value}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'value', e.target.value)
                                        }
                                        className="w-full text-xs text-slate-700 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-600 resize-none leading-relaxed"
                                        placeholder="Write the client's review testimonial..."
                                      />
                                    </div>
                                  </div>
                                );
                              }

                              // Dedicated FAQ Card
                              if (isFaqBlock) {
                                return (
                                  <div
                                    key={itmIdx}
                                    className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2.5 relative group/item hover:border-blue-300 transition-colors"
                                  >
                                    <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold uppercase">
                                      <span className="flex items-center gap-1.5 text-blue-600">
                                        <HelpCircle className="w-3.5 h-3.5" />
                                        FAQ #{itmIdx + 1}
                                      </span>
                                      <button
                                        onClick={(e) => {
                                          e.stopPropagation();
                                          handleRemoveBlockItem(block.id, itmIdx);
                                        }}
                                        className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                        title="Remove FAQ"
                                      >
                                        <Trash2 className="w-3.5 h-3.5" />
                                      </button>
                                    </div>
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Question
                                      </label>
                                      <input
                                        type="text"
                                        value={item.label}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'label', e.target.value)
                                        }
                                        className="w-full text-xs font-bold text-slate-900 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                        placeholder="What Does Off-Plan Actually Mean?"
                                      />
                                    </div>
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Answer
                                      </label>
                                      <textarea
                                        rows={3}
                                        value={item.value}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'value', e.target.value)
                                        }
                                        className="w-full text-xs text-slate-700 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-600 resize-none leading-relaxed"
                                        placeholder="Buying off-plan means purchasing..."
                                      />
                                    </div>
                                  </div>
                                );
                              }

                              const isOppCard = (block.sectionKey === 'FeaturedOpportunitiesSection' || !!item.score || !!item.badge || !!item.image) && !isReviewsBlock && !isFaqBlock;

                            if (isOppCard) {
                              return (
                                <div
                                  key={itmIdx}
                                  className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2.5 relative group/item"
                                >
                                  {/* Header with Badges & Remove */}
                                  <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                                    <span>Opportunity #{itmIdx + 1}</span>
                                    <button
                                      onClick={(e) => {
                                        e.stopPropagation();
                                        handleRemoveBlockItem(block.id, itmIdx);
                                      }}
                                      className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                      title="Remove Card"
                                    >
                                      <Trash2 className="w-3.5 h-3.5" />
                                    </button>
                                  </div>

                                  {/* Image Thumbnail & Path */}
                                  <div className="space-y-1">
                                    {item.image && (
                                      <div className="h-24 bg-slate-200 rounded-lg overflow-hidden relative border border-slate-200">
                                        <img
                                          src={item.image}
                                          alt={item.label}
                                          className="w-full h-full object-cover"
                                          onError={(e) => {
                                            (e.target as HTMLImageElement).src = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80';
                                          }}
                                        />
                                      </div>
                                    )}
                                    <ImageFieldWithPicker
                                      label="Card Image Path"
                                      value={item.image || ''}
                                      onChange={(val) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'image', val)
                                      }
                                      placeholder="/the vally.png or choose from media"
                                      compact
                                    />
                                  </div>

                                  {/* Score & Category Badge */}
                                  <div className="grid grid-cols-2 gap-2">
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        FS Score
                                      </label>
                                      <input
                                        type="text"
                                        value={item.score || ''}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'score', e.target.value)
                                        }
                                        className="w-full text-xs font-bold text-slate-900 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600 text-center"
                                        placeholder="92"
                                      />
                                    </div>
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Category Tag
                                      </label>
                                      <input
                                        type="text"
                                        value={item.badge || ''}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'badge', e.target.value)
                                        }
                                        className="w-full text-xs font-semibold text-amber-700 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600 uppercase"
                                        placeholder="FAMILY LIVING"
                                      />
                                    </div>
                                  </div>

                                  {/* Title & Developer */}
                                  <div className="grid grid-cols-2 gap-2">
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Project Title
                                      </label>
                                      <input
                                        type="text"
                                        value={item.label}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'label', e.target.value)
                                        }
                                        className="w-full text-xs font-bold text-slate-900 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                        placeholder="The Valley"
                                      />
                                    </div>
                                    <div>
                                      <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                        Developer
                                      </label>
                                      <input
                                        type="text"
                                        value={item.subtitle || ''}
                                        onChange={(e) =>
                                          handleUpdateBlockItem(block.id, itmIdx, 'subtitle', e.target.value)
                                        }
                                        className="w-full text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600"
                                        placeholder="By Emaar"
                                      />
                                    </div>
                                  </div>

                                  {/* Description */}
                                  <div>
                                    <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                      Short Description
                                    </label>
                                    <textarea
                                      rows={2}
                                      value={item.value}
                                      onChange={(e) =>
                                        handleUpdateBlockItem(block.id, itmIdx, 'value', e.target.value)
                                      }
                                      className="w-full text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-600 resize-none leading-tight"
                                      placeholder="A master-planned community designed for modern families."
                                    />
                                  </div>
                                </div>
                              );
                            }

                            // Standard feature item
                            return (
                              <div
                                key={itmIdx}
                                className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2 relative group/item"
                              >
                                <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                                  <span className="flex items-center gap-1.5">
                                    {item.icon && (
                                      <img
                                        src={item.icon}
                                        alt=""
                                        className="w-4 h-4 object-contain"
                                        onError={(e) => {
                                          (e.target as HTMLElement).style.display = 'none';
                                        }}
                                      />
                                    )}
                                    Feature #{itmIdx + 1}
                                  </span>
                                  <button
                                    onClick={(e) => {
                                      e.stopPropagation();
                                      handleRemoveBlockItem(block.id, itmIdx);
                                    }}
                                    className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                    title="Remove Feature"
                                  >
                                    <Trash2 className="w-3.5 h-3.5" />
                                  </button>
                                </div>

                                <div>
                                  <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                    Title / Heading
                                  </label>
                                  <input
                                    type="text"
                                    value={item.label}
                                    onChange={(e) =>
                                      handleUpdateBlockItem(block.id, itmIdx, 'label', e.target.value)
                                    }
                                    className="w-full text-xs font-semibold text-slate-900 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600"
                                    placeholder="e.g. Goal-Focused"
                                  />
                                </div>

                                <div>
                                  <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                    Description Text
                                  </label>
                                  <textarea
                                    rows={2}
                                    value={item.value}
                                    onChange={(e) =>
                                      handleUpdateBlockItem(block.id, itmIdx, 'value', e.target.value)
                                    }
                                    className="w-full text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600 resize-none leading-tight"
                                    placeholder="e.g. Solutions aligned with your vision"
                                  />
                                </div>

                                <div>
                                  <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                    Icon Asset Path
                                  </label>
                                  <input
                                    type="text"
                                    value={item.icon || ''}
                                    onChange={(e) =>
                                      handleUpdateBlockItem(block.id, itmIdx, 'icon', e.target.value)
                                    }
                                    className="w-full text-[11px] font-mono text-slate-600 bg-white border border-slate-200 rounded-lg px-2.5 py-1 focus:outline-none focus:ring-2 focus:ring-blue-600"
                                    placeholder="/icon.png"
                                  />
                                </div>
                              </div>
                            );
                          })}
                        </div>
                      </div>
                    )}

                    {/* Section Images Management & Gallery (1 or more images per section) */}
                    <div className="pt-4 border-t border-slate-100 space-y-3">
                      <div className="flex items-center justify-between">
                        <label className="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                          <ImageIcon className="w-4 h-4 text-blue-600" />
                          Section Images & Media Assets ({blockImages.length})
                        </label>
                        <button
                          onClick={(e) => {
                            e.stopPropagation();
                            handleAddImageToBlock(block.id);
                          }}
                          className="px-3 py-1.5 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white rounded-xl text-xs font-semibold flex items-center gap-1 transition-all"
                        >
                          <Plus className="w-3.5 h-3.5" /> Add Image
                        </button>
                      </div>

                      {blockImages.length === 0 ? (
                        <div className="border border-dashed border-slate-200 rounded-2xl p-5 text-center bg-slate-50/50">
                          <ImageIcon className="w-7 h-7 text-slate-300 mx-auto mb-1.5" />
                          <p className="text-xs text-slate-500 font-medium">No images attached to this section yet.</p>
                          <button
                            onClick={(e) => {
                              e.stopPropagation();
                              handleAddImageToBlock(block.id);
                            }}
                            className="mt-2 text-xs text-blue-600 font-bold hover:underline"
                          >
                            + Attach Image / Banner
                          </button>
                        </div>
                      ) : (
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                          {blockImages.map((img, imgIdx) => (
                            <div
                              key={img.id}
                              className="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2 relative group/img"
                            >
                              <div className="flex items-center justify-between pb-1 border-b border-slate-200 text-[10px] font-bold text-slate-500 uppercase">
                                <span>Image #{imgIdx + 1}</span>
                                <button
                                  onClick={(e) => {
                                    e.stopPropagation();
                                    handleRemoveImage(block.id, img.id);
                                  }}
                                  className="text-slate-400 hover:text-red-600 p-1 rounded transition-colors"
                                  title="Remove Image"
                                >
                                  <Trash2 className="w-3.5 h-3.5" />
                                </button>
                              </div>

                              {/* Thumbnail Preview */}
                              <div className="h-32 bg-slate-200 rounded-xl overflow-hidden relative border border-slate-200 flex items-center justify-center">
                                <img
                                  src={img.url}
                                  alt={img.alt || 'Asset'}
                                  className="w-full h-full object-cover"
                                  onError={(e) => {
                                    (e.target as HTMLImageElement).src = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80';
                                  }}
                                />
                              </div>

                              {/* Image URL Input */}
                              <ImageFieldWithPicker
                                label="Image URL / Path"
                                value={img.url}
                                onChange={(val) =>
                                  handleUpdateImage(block.id, img.id, 'url', val)
                                }
                                placeholder="https://... or choose from media"
                              />

                              {/* Image Alt & Caption */}
                              <div className="grid grid-cols-2 gap-2">
                                <div>
                                  <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                    Alt Text
                                  </label>
                                  <input
                                    type="text"
                                    value={img.alt || ''}
                                    onChange={(e) =>
                                      handleUpdateImage(block.id, img.id, 'alt', e.target.value)
                                    }
                                    className="w-full text-xs bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-600 text-slate-800"
                                    placeholder="Alt description"
                                  />
                                </div>
                                <div>
                                  <label className="text-[10px] font-bold text-slate-400 uppercase block mb-0.5">
                                    Caption
                                  </label>
                                  <input
                                    type="text"
                                    value={img.caption || ''}
                                    onChange={(e) =>
                                      handleUpdateImage(block.id, img.id, 'caption', e.target.value)
                                    }
                                    className="w-full text-xs bg-white border border-slate-200 rounded-lg px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-600 text-slate-800"
                                    placeholder="Caption"
                                  />
                                </div>
                              </div>
                            </div>
                          ))}
                        </div>
                      )}
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        </div>

      </div>

      {/* Live Preview Modal */}
      {isPreviewOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-xs animate-in fade-in duration-200">
          <div className="bg-white rounded-3xl max-w-4xl w-full h-[85vh] flex flex-col overflow-hidden shadow-2xl">
            {/* Modal Bar */}
            <div className="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
              <div className="flex items-center gap-3">
                <span className="w-3 h-3 rounded-full bg-red-500" />
                <span className="w-3 h-3 rounded-full bg-yellow-500" />
                <span className="w-3 h-3 rounded-full bg-green-500" />
                <span className="text-xs font-mono text-slate-300 ml-2">
                  Live Preview: https://fs-realestate-advisory.ae/{currentPage.slug}
                </span>
              </div>
              <button
                onClick={() => setIsPreviewOpen(false)}
                className="p-1 text-slate-400 hover:text-white rounded-lg"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Page Render Body (Omits hidden sections) */}
            <div className="flex-1 overflow-y-auto p-8 lg:p-10 bg-white">
              <div className="max-w-4xl mx-auto space-y-12">
                {currentPage.blocks
                  .filter((b) => b.isVisible ?? true)
                  .map((b) => {
                    const hasItems = b.content.items && b.content.items.length > 0;
                    const hasSingleImage = b.content.images && b.content.images.length === 1;

                    // If section is AboutHeroSection, render exact About hero matching frontend design
                    if (b.sectionKey === 'AboutHeroSection') {
                      const heroImg = b.content.images?.[0]?.url || b.content.imageUrl || '/about_hero.png';
                      return (
                        <div key={b.id} className="relative rounded-3xl overflow-hidden bg-[#F9F7F2] border border-[#E8E3DA] p-8 sm:p-12 min-h-[440px] flex items-center shadow-xs">
                          {/* Right Background Image with smooth left gradient blend */}
                          <div className="absolute inset-y-0 right-0 w-full lg:w-[60%] z-0 h-full">
                            <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/60 to-transparent w-full lg:w-1/2" />
                            <img
                              src={heroImg}
                              alt="About Hero"
                              className="w-full h-full object-cover object-center"
                            />
                            <div className="absolute right-4 top-1/2 -translate-y-1/2 z-20 text-white/90">
                              <ChevronRight size={32} />
                            </div>
                          </div>

                          {/* Left Content Area */}
                          <div className="relative z-10 max-w-xl space-y-5">
                            {b.content.subtitle && (
                              <span className="inline-block text-xs sm:text-sm font-medium tracking-[0.2em] text-[#BFA16A] uppercase">
                                {b.content.subtitle}
                              </span>
                            )}

                            <h1 className="text-2xl sm:text-3xl lg:text-[32px] font-normal leading-tight tracking-tight uppercase">
                              {b.content.title ? (
                                b.content.title.includes('\n') ? (
                                  b.content.title.split('\n').map((line, lIdx, arr) => (
                                    <span key={lIdx} className={`block ${lIdx === arr.length - 1 ? 'text-[#C5A47E]' : 'text-[#1C1B1A]'}`}>
                                      {line}
                                    </span>
                                  ))
                                ) : b.content.title.includes(',') ? (
                                  b.content.title.split(',').map((part, pIdx, arr) => (
                                    <span key={pIdx} className={`block ${pIdx === arr.length - 1 ? 'text-[#C5A47E]' : 'text-[#1C1B1A]'}`}>
                                      {part.trim()}{pIdx < arr.length - 1 ? ',' : ''}
                                    </span>
                                  ))
                                ) : (
                                  <span className="block text-[#1C1B1A]">{b.content.title}</span>
                                )
                              ) : (
                                <>
                                  <span className="block text-[#1C1B1A]">WE EXIST TO BRING CLARITY,</span>
                                  <span className="block text-[#1C1B1A] my-0.5">INTEGRITY AND STRATEGY TO</span>
                                  <span className="block text-[#C5A47E]">REAL ESTATE DECISIONS.</span>
                                </>
                              )}
                            </h1>

                            <div className="w-full max-w-md h-[1px] bg-[#858585]/60" />

                            {b.content.body && (
                              <p className="text-xs sm:text-sm text-[#666461] font-light leading-relaxed whitespace-pre-line max-w-lg">
                                {b.content.body}
                              </p>
                            )}

                            {b.content.buttonText && (
                              <div className="pt-2">
                                <span className="inline-block px-7 py-3 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-medium text-xs tracking-wider uppercase shadow-md">
                                  {b.content.buttonText}
                                </span>
                              </div>
                            )}
                          </div>
                        </div>
                      );
                    }

                    // If section is AdvisoryHeroSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'AdvisoryHeroSection' || b.id === 'advisory-hero') {
                      const heroImg = b.content.images?.[0]?.url || '/advisoryhero.png';
                      return (
                        <div key={b.id} className="relative w-full min-h-[460px] lg:min-h-[520px] flex items-center overflow-hidden bg-[#F9F7F2] rounded-3xl border border-[#E8E3DA] my-4">
                          {/* Right Background / Image Container */}
                          <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
                            {/* Smooth gradient transition */}
                            <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
                            
                            {/* Hero Image */}
                            <img
                              src={heroImg}
                              alt={b.content.title || 'Advisory Hero'}
                              className="w-full h-full object-cover object-center"
                              onError={(e) => {
                                (e.target as HTMLImageElement).src = '/advisoryhero.png';
                              }}
                            />

                            {/* Right Slider Arrow */}
                            <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 drop-shadow-lg">
                              <ChevronRight size={32} strokeWidth={2} />
                            </div>
                          </div>

                          {/* Content Container */}
                          <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 py-12 lg:py-16">
                            <div className="max-w-xl lg:max-w-2xl space-y-5 lg:space-y-6">
                              
                              {/* Main Headline */}
                              <div className="space-y-1">
                                <h1 className="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.15] uppercase">
                                  <span className="block font-normal">{b.content.title || 'OUR ADVISORY'}</span>
                                  {b.content.subtitle && (
                                    <span className="block text-[#BFA16A] font-normal mt-1">
                                      {b.content.subtitle}
                                    </span>
                                  )}
                                </h1>
                              </div>

                              {/* Separator Line */}
                              <div className="w-full max-w-xl border-b border-[#E8E3DA]/80 my-4" />

                              {/* Description Paragraph */}
                              {b.content.body && (
                                <p className="font-poppins text-sm sm:text-base text-[#666461] font-light leading-relaxed max-w-xl">
                                  {b.content.body}
                                </p>
                              )}

                              {/* Action Buttons */}
                              <div className="flex flex-wrap items-center gap-4 pt-3 lg:pt-5">
                                {b.content.buttonText && (
                                  <span className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-normal text-[13px] tracking-wider uppercase shadow-md inline-block">
                                    {b.content.buttonText}
                                  </span>
                                )}

                                {b.content.secondaryButtonText && (
                                  <span className="px-7 py-3.5 rounded-[6px] bg-white border border-[#E8E3DA] text-[#1C1B1A] font-poppins font-normal text-[13px] tracking-wider uppercase shadow-sm inline-block">
                                    {b.content.secondaryButtonText}
                                  </span>
                                )}
                              </div>

                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is OpportunitiesHeroSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'OpportunitiesHeroSection' || b.id === 'opp-hero') {
                      const heroImg = b.content.images?.[0]?.url || '/opportunityhero.png';
                      return (
                        <div key={b.id} className="relative w-full min-h-[460px] lg:min-h-[520px] flex items-center overflow-hidden bg-[#F9F7F2] rounded-3xl border border-[#E8E3DA] my-4">
                          {/* Background / Right Image Container */}
                          <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
                            {/* Left smooth gradient blend */}
                            <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
                            
                            {/* Hero Image */}
                            <img
                              src={heroImg}
                              alt={b.content.title || 'Curated Real Estate Opportunities'}
                              className="w-full h-full object-cover object-top"
                              onError={(e) => {
                                (e.target as HTMLImageElement).src = '/opportunityhero.png';
                              }}
                            />

                            {/* Right Arrow */}
                            <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 drop-shadow-lg">
                              <ChevronRight size={32} strokeWidth={2} />
                            </div>
                          </div>

                          {/* Content Container */}
                          <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 py-8 lg:py-12">
                            <div className="max-w-xl lg:max-w-2xl space-y-4 lg:space-y-5">
                              
                              {/* Main Headline */}
                              <div className="space-y-1">
                                <h1 className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.15] uppercase">
                                  <span className="block font-normal whitespace-nowrap">{b.content.title || 'CURATED REAL ESTATE'}</span>
                                  {b.content.subtitle && (
                                    <span className="block text-[#BFA16A] font-normal mt-1">
                                      {b.content.subtitle}
                                    </span>
                                  )}
                                </h1>
                              </div>

                              {/* Thin Separator Line */}
                              <div className="w-full max-w-xl h-[1px] bg-[#E2DBD0] my-4 lg:my-5" />

                              {/* Paragraph / Description Text */}
                              {b.content.body && (
                                <p className="font-poppins text-sm sm:text-base text-[#666461] font-light leading-relaxed max-w-xl">
                                  {b.content.body}
                                </p>
                              )}

                              {/* Action Button */}
                              {b.content.buttonText && (
                                <div className="pt-2 lg:pt-3">
                                  <span className="px-7 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-normal text-[13px] tracking-wider uppercase shadow-md inline-block">
                                    {b.content.buttonText}
                                  </span>
                                </div>
                              )}

                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is InsightsHeroSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'InsightsHeroSection' || b.id === 'ins-hero') {
                      const heroImg = b.content.images?.[0]?.url || '/insight_hero.png';
                      return (
                        <div key={b.id} className="relative w-full min-h-[460px] lg:min-h-[520px] flex items-center overflow-hidden bg-[#F9F7F2] rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
                            <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
                            <img
                              src={heroImg}
                              alt="Dubai Skyline Market Insights"
                              className="w-full h-full object-cover object-center"
                              onError={(e) => {
                                (e.target as HTMLImageElement).src = '/insight_hero.png';
                              }}
                            />
                            <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 drop-shadow-lg">
                              <ChevronRight size={32} strokeWidth={2} />
                            </div>
                          </div>

                          <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 py-12 lg:py-16">
                            <div className="max-w-xl lg:max-w-2xl space-y-5 lg:space-y-6">
                              <div className="space-y-3">
                                <span className="inline-block font-poppins font-normal text-xs sm:text-sm tracking-[0.2em] leading-tight text-[#858585] uppercase">
                                  {b.content.subtitle || 'MARKET INSIGHTS'}
                                </span>
                                <h1 className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase">
                                  {(() => {
                                    const titleStr = b.content.title || 'INTELLIGENCE THAT DRIVES BETTER DECISIONS.';
                                    const parts = titleStr.split(' ');
                                    const first = parts[0] || 'INTELLIGENCE';
                                    const rest = parts.slice(1).join(' ') || 'THAT DRIVES BETTER DECISIONS.';
                                    return (
                                      <>
                                        <span className="text-[#C5A47E]">{first} </span>
                                        <span className="text-[#1C1B1A]">{rest}</span>
                                      </>
                                    );
                                  })()}
                                </h1>
                              </div>

                              <div className="w-full max-w-md h-[1px] bg-[#E2DBD0] my-5" />

                              {b.content.body && (
                                <p className="font-poppins text-xs sm:text-sm font-light text-[#858585] leading-[1.65] max-w-xl">
                                  {b.content.body}
                                </p>
                              )}

                              {b.content.buttonText && (
                                <div className="pt-3 lg:pt-4">
                                  <span className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-normal text-[12px] sm:text-[13px] tracking-wider uppercase shadow-md inline-block">
                                    {b.content.buttonText}
                                  </span>
                                </div>
                              )}
                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is MarketInsightsHeroSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'MarketInsightsHeroSection' || b.id === 'mkt-hero') {
                      const heroImg = b.content.images?.[0]?.url || '/marketinsight_hero.png';
                      return (
                        <div key={b.id} className="relative w-full min-h-[460px] lg:min-h-[520px] flex items-center overflow-hidden bg-[#F9F7F2] rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
                            <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
                            <img
                              src={heroImg}
                              alt="Market Insights Hero"
                              className="w-full h-full object-cover object-center"
                              onError={(e) => {
                                (e.target as HTMLImageElement).src = '/marketinsight_hero.png';
                              }}
                            />
                            <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 drop-shadow-lg">
                              <ChevronRight size={32} strokeWidth={2} />
                            </div>
                          </div>

                          <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 py-12 lg:py-16">
                            <div className="max-w-xl lg:max-w-2xl space-y-5 lg:space-y-6">
                              <div className="space-y-3">
                                <span className="inline-block font-poppins font-normal text-xs sm:text-sm tracking-[0.2em] leading-tight text-[#858585] uppercase">
                                  {b.content.subtitle || 'MARKET INTELLIGENCE'}
                                </span>
                                <h1 className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase">
                                  <span className="block">
                                    <span className="text-[#C5A47E]">INSIGHTS </span>
                                    <span className="text-[#1C1B1A]">THAT KEEP</span>
                                  </span>
                                  <span className="block text-[#1C1B1A] mt-1">
                                    YOU AHEAD
                                  </span>
                                </h1>
                              </div>

                              <div className="w-full max-w-md h-[1px] bg-[#E2DBD0] my-5" />

                              {b.content.body && (
                                <p className="font-poppins text-xs sm:text-sm font-light text-[#858585] leading-[1.65] max-w-xl">
                                  {b.content.body}
                                </p>
                              )}
                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is ServicesHeroSection, render exact layout matching frontend & reference design
                    if (b.sectionKey === 'ServicesHeroSection' || b.id === 'serv-hero') {
                      const heroImg = b.content.images?.[0]?.url || '/servicehero.png';
                      return (
                        <div key={b.id} className="relative w-full min-h-[460px] lg:min-h-[520px] flex items-center overflow-hidden bg-[#F9F7F2] rounded-3xl border border-[#E8E3DA] my-4">
                          {/* Background / Right Image Container */}
                          <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
                            {/* Left smooth gradient blend matching reference design */}
                            <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
                            
                            {/* Hero Image */}
                            <img
                              src={heroImg}
                              alt={b.content.title || 'Luxury Architecture & Interior'}
                              className="w-full h-full object-cover object-center"
                              onError={(e) => {
                                (e.target as HTMLImageElement).src = '/servicehero.png';
                              }}
                            />

                            {/* Right Arrow */}
                            <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 drop-shadow-lg">
                              <ChevronRight size={32} strokeWidth={2} />
                            </div>
                          </div>

                          {/* Content Container */}
                          <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 py-8 lg:py-12">
                            <div className="max-w-xl lg:max-w-2xl space-y-4 lg:space-y-5">
                              
                              {/* Main Headline */}
                              <div>
                                <h1 className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase">
                                  <span className="block text-[#1C1B1A]">COMPREHENSIVE</span>
                                  <span className="block my-1">
                                    <span className="text-[#1C1B1A]">SERVICES, </span>
                                    <span className="text-[#C5A47E]">BEYOND</span>
                                  </span>
                                  <span className="block text-[#1C1B1A]">REAL ESTATE</span>
                                </h1>
                              </div>

                              {/* Subtle Divider Line */}
                              <div className="w-full max-w-lg h-[1px] bg-[#E2DBD0] my-5" />

                              {/* Paragraph / Body Text */}
                              {b.content.body && (
                                <p className="font-poppins text-xs sm:text-sm lg:text-[15.5px] font-light text-[#858585] leading-[1.7] max-w-2xl tracking-[0.015em]">
                                  {b.content.body}
                                </p>
                              )}

                              {/* Action Buttons */}
                              <div className="flex flex-wrap items-center gap-6 pt-3 lg:pt-5">
                                {b.content.buttonText && (
                                  <span className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-md inline-block">
                                    {b.content.buttonText}
                                  </span>
                                )}

                                {b.content.secondaryButtonText && (
                                  <span className="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase text-[#858585] hover:text-[#1C1B1A] underline-offset-4 underline inline-block">
                                    {b.content.secondaryButtonText}
                                  </span>
                                )}
                              </div>

                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is ServicesDisciplinesSection, render 6-card grid & bottom CTA banner matching frontend
                    if (b.sectionKey === 'ServicesDisciplinesSection' || b.id === 'serv-disciplines') {
                      const disciplines = (b.content.items && b.content.items.length > 0)
                        ? b.content.items
                        : [
                            { badge: '01', label: 'Property Advisory', value: 'Independent advisory for buying, investing and building a resilient property portfolio.' },
                            { badge: '02', label: 'Property Management', value: 'End-to-end management for residential and investment properties, handled with care.' },
                            { badge: '03', label: 'Golden Visa Assistance', value: 'We help you secure your UAE Golden Visa through qualifying property investment.' },
                            { badge: '04', label: 'Investor Visa Assistance', value: 'Guidance and support for investor visa pathways and long-term residency in the UAE.' },
                            { badge: '05', label: 'Power of Attorney', value: 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.' },
                            { badge: '06', label: 'Estate & Succession Planning', value: 'Wills, asset protection and succession planning built around peace of mind.' }
                          ];

                      return (
                        <div key={b.id} className="w-full bg-white py-10 sm:py-14 lg:py-20 rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16">
                            {/* Header Row */}
                            <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 lg:mb-12">
                              <div className="max-w-4xl">
                                <h2 className="font-playfair font-light text-2xl sm:text-3xl lg:text-[36px] leading-tight text-[#1C1B1A]">
                                  {b.content.title || 'Every service your investment in the UAE will ever need, under one advisory'}
                                </h2>
                                {b.content.subtitle && (
                                  <p className="font-inter font-light text-sm sm:text-base text-[#858585] mt-3">
                                    {b.content.subtitle}
                                  </p>
                                )}
                              </div>

                              {b.content.buttonText && (
                                <div className="lg:pb-1">
                                  <span className="font-inter font-bold text-sm text-[#BFA16A] inline-flex items-center gap-2">
                                    <span>{b.content.buttonText}</span>
                                    <span>&rarr;</span>
                                  </span>
                                </div>
                              )}
                            </div>

                            {/* Six Containers Grid */}
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[6px]">
                              {disciplines.map((item, idx) => (
                                <div
                                  key={idx}
                                  className="bg-white border border-[#E7E7E7] rounded-[6px] p-6 sm:p-8 flex flex-col justify-between"
                                >
                                  <div>
                                    <div className="font-cinzel font-bold text-sm text-[#BFA16A] mb-6">
                                      {item.badge || `0${idx + 1}`}
                                    </div>
                                    <div className="w-10 h-10 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-6 text-[#BFA16A]">
                                      <Search className="w-4 h-4" />
                                    </div>
                                    <h3 className="font-playfair font-medium text-xl text-[#BFA16A] mb-3">
                                      {item.label}
                                    </h3>
                                    <p className="font-inter text-xs sm:text-sm text-[#858585] leading-relaxed">
                                      {item.value}
                                    </p>
                                  </div>
                                  <div className="pt-6 mt-auto">
                                    <span className="font-inter text-xs font-semibold text-[#171717] inline-flex items-center gap-1.5">
                                      <span>Learn More</span>
                                      <span>&rarr;</span>
                                    </span>
                                  </div>
                                </div>
                              ))}
                            </div>

                            {/* CTA Banner Box */}
                            <div className="relative mt-8 sm:mt-12 bg-[#F9F7F2] border border-[#E7E7E7] rounded-[6px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8 overflow-hidden">
                              {/* FS Watermark Logo in right corner */}
                              <div className="absolute right-0 top-0 bottom-0 h-full w-[300px] sm:w-[380px] pointer-events-none z-0 flex items-center justify-end p-4 lg:p-6 select-none overflow-hidden opacity-30">
                                <img src="/fs.png" alt="" className="h-full object-contain object-right" />
                              </div>

                              {/* Left Text Content */}
                              <div className="relative z-10 max-w-xl">
                                <h3 className="font-playfair font-light text-2xl sm:text-3xl lg:text-[40px] leading-tight text-[#1C1B1A]">
                                  {(() => {
                                    const title = b.content.bannerTitle || 'Need A Service Tailored To Your Needs?';
                                    if (title.includes('Needs?')) {
                                      const parts = title.split('Needs?');
                                      return (
                                        <>
                                          {parts[0]}
                                          <span className="text-[#BFA16A]">Needs?</span>
                                          {parts[1]}
                                        </>
                                      );
                                    }
                                    return title;
                                  })()}
                                </h3>
                                <p className="font-inter font-light text-xs sm:text-sm lg:text-base text-[#858585] mt-4 leading-relaxed">
                                  {b.content.bannerBody || "Tell us where you're starting from we'll map the advisory, legal and visa steps that apply to you."}
                                </p>
                              </div>

                              {/* Right Action Button */}
                              <div className="relative z-10 lg:pr-8">
                                <span className="bg-[#C5A47E] hover:bg-[#B89562] text-white font-inter font-medium text-xs sm:text-sm px-8 py-4 rounded-[6px] shadow-[0_4px_14px_rgba(197,164,126,0.35)] inline-block whitespace-nowrap cursor-pointer">
                                  {b.content.bannerButtonText || 'Book Strategy Session'}
                                </span>
                              </div>
                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is MarketInsightsGridSection, render 4-card grid with category filter bar matching frontend
                    if (b.sectionKey === 'MarketInsightsGridSection' || b.id === 'mkt-grid') {
                      const mktCards = (b.content.items && b.content.items.length > 0)
                        ? b.content.items
                        : [
                            { label: 'DUBAI REAL ESTATE MARKET OUTLOOK 2026', value: 'Key trends, price movements and what investors should watch this year.', subtitle: 'JAN 10, 2026', badge: 'MARKET OUTLOOK', image: '/marketoutlook2.png' },
                            { label: 'VILLA VS APARTMENT: WHICH IS RIGHT FOR YOU?', value: 'A complete comparison to help you make the right choice for your lifestyle.', subtitle: 'JAN 28, 2026', badge: 'BUYER GUIDES', image: '/buyersguide2.png' },
                            { label: 'UNDERSTANDING PAYMENT PLANS IN DUBAI', value: 'Types of payment plans and how to choose wisely for your investment.', subtitle: 'DEC 15, 2026', badge: 'INVESTMENT GUIDES', image: '/investment guide.png' },
                            { label: 'WHY FAMILY LIVING COMMUNITIES ARE IN DEMAND', value: 'What makes these communities ideal for the future of family life.', subtitle: 'JAN 10, 2026', badge: 'COMMUNITY INSIGHT', image: '/community spotlight.png' },
                          ];

                      const filterTabs = ['VIEW ALL INSIGHTS', 'MARKET OUTLOOK', 'INVESTMENT GUIDES', 'BUYER GUIDES', 'COMMUNITY INSIGHTS', 'LEGAL & TAX'];

                      return (
                        <div key={b.id} className="w-full bg-white py-10 lg:py-16 overflow-hidden rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12">
                            {/* Filter Bar */}
                            <div className="bg-[#FAF8F5] border border-[#E7E7E7] rounded-[6px] p-4 sm:p-6 mb-10">
                              <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                                {filterTabs.map((tab, idx) => (
                                  <div
                                    key={idx}
                                    className={`px-3 py-2.5 rounded-[6px] font-inter font-medium text-xs tracking-wider uppercase text-center whitespace-nowrap border cursor-pointer ${
                                      idx === 0 ? 'bg-[#BFA16A] text-white border-[#BFA16A]' : 'bg-white border-[#E7E7E7] text-[#1C1B1A]'
                                    }`}
                                  >
                                    {tab}
                                  </div>
                                ))}
                              </div>
                            </div>

                            {/* 4 Cards Grid */}
                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                              {mktCards.map((item, idx) => (
                                <div
                                  key={idx}
                                  className="bg-white border border-[#E7E7E7] rounded-[6px] overflow-hidden flex flex-col justify-between hover:bg-[#FFFCF6] hover:border-[#D4BA8C] transition-all duration-300 group cursor-pointer"
                                >
                                  <div>
                                    <div className="relative w-full h-[220px] overflow-hidden bg-[#F9F7F2]">
                                      {item.badge && (
                                        <div className="absolute top-3 left-3 z-10 font-poppins text-[10px] tracking-wider uppercase px-2.5 py-1 rounded bg-white/95 text-[#1C1B1A] group-hover:bg-[#BFA16A] group-hover:text-white transition-colors">
                                          {item.badge}
                                        </div>
                                      )}
                                      {item.image && (
                                        <img
                                          src={item.image}
                                          alt={item.label}
                                          className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                          onError={(e) => {
                                            (e.target as HTMLElement).style.display = 'none';
                                          }}
                                        />
                                      )}
                                    </div>

                                    <div className="p-5 space-y-2.5">
                                      {item.subtitle && (
                                        <span className="font-poppins text-xs text-[#858585] block uppercase">
                                          {item.subtitle}
                                        </span>
                                      )}
                                      <h3 className="font-cinzel text-base font-normal text-[#1C1B1A] leading-snug uppercase group-hover:text-[#BFA16A] transition-colors">
                                        {item.label}
                                      </h3>
                                      <p className="font-poppins text-xs font-light text-[#858585] leading-relaxed">
                                        {item.value}
                                      </p>
                                    </div>
                                  </div>

                                  <div className="px-5 pb-5 pt-1">
                                    <span className="font-inter font-bold text-xs tracking-widest text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors uppercase">
                                      READ MORE &gt;
                                    </span>
                                  </div>
                                </div>
                              ))}
                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is OpportunitiesSection (Explore Opportunities By), render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'OpportunitiesSection' || b.id === 'opp-categories') {
                      const categoryCards = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(item => ({
                            title: item.label,
                            description: item.value,
                            image: item.image || '/fam_livin.png',
                            logo: item.icon || '/Layer_1.png',
                          }))
                        : [
                            { title: 'Family Living', description: 'Communities designed for families and long-term happiness.', image: '/fam_livin.png', logo: '/Layer_1.png' },
                            { title: 'Investment', description: 'High-potential opportunities focused on capital growth and rental returns.', image: '/investment.png', logo: '/Layer_1 (1).png' },
                            { title: 'Luxury', description: 'Exceptional properties for those who seek the finest in lifestyle and design.', image: '/luxury.png', logo: '/Layer_1 (2).png' },
                          ];

                      const laptopSS = b.content.images?.[0]?.url || '/laptop_Ss.png';
                      const laptopFrame = b.content.images?.[1]?.url || '/laptopimg.png';

                      return (
                        <div key={b.id} className="w-full bg-[#FAF8F5] py-12 lg:py-16 overflow-hidden rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12 space-y-14 lg:space-y-20">
                            
                            {/* DIV 1: EXPLORE OPPORTUNITIES BY (CATEGORY CARDS) */}
                            <div className="space-y-10 lg:space-y-12">
                              {/* Header Title & Subtitle */}
                              <div className="text-center space-y-3 max-w-2xl mx-auto">
                                <h2 className="font-playfair font-light text-2xl sm:text-[34px] tracking-[0.08em] text-[#BFA16A] uppercase leading-tight">
                                  {b.content.title || 'EXPLORE OPPORTUNITIES BY'}
                                </h2>
                                {b.content.body && (
                                  <p className="font-inter font-light text-sm sm:text-[15px] text-[#858585] leading-relaxed max-w-xl mx-auto">
                                    {b.content.body}
                                  </p>
                                )}
                              </div>

                              {/* 3 Category Cards Grid */}
                              <div className="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                                {categoryCards.map((card, idx) => (
                                  <div
                                    key={idx}
                                    className="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer"
                                  >
                                    {/* Image Container */}
                                    <div className="relative w-full h-[240px] sm:h-[270px] lg:h-[290px] overflow-hidden">
                                      <img
                                        src={card.image}
                                        alt={card.title}
                                        className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                        onError={(e) => {
                                          (e.target as HTMLElement).style.display = 'none';
                                        }}
                                      />
                                    </div>

                                    {/* Overlapping Icon Badge */}
                                    <div className="relative z-10 flex justify-center -mt-6">
                                      <div className="w-12 h-12 rounded-[6px] bg-white border border-[#E8E3DA] shadow-md flex items-center justify-center p-2.5 bg-white/95 backdrop-blur-sm group-hover:border-[#BFA16A] transition-colors">
                                        <img
                                          src={card.logo}
                                          alt={`${card.title} logo`}
                                          className="w-6 h-6 object-contain"
                                          onError={(e) => {
                                            (e.target as HTMLElement).style.display = 'none';
                                          }}
                                        />
                                      </div>
                                    </div>

                                    {/* Card Text Area */}
                                    <div className="p-6 pt-3 pb-7 text-center flex-1 flex flex-col justify-start space-y-2">
                                      <h3 className="font-poppins font-semibold text-lg sm:text-[20px] text-[#1C1B1A]">
                                        {card.title}
                                      </h3>
                                      <p className="font-inter font-light text-xs sm:text-[14px] text-[#858585] leading-relaxed max-w-[280px] mx-auto">
                                        {card.description}
                                      </p>
                                    </div>
                                  </div>
                                ))}
                              </div>
                            </div>

                            {/* DIV 2: DEDICATED PLATFORM BANNER */}
                            <div className="relative w-full bg-[#F7F4EE] rounded-[6px] border border-[#E8E3DA] overflow-hidden shadow-sm flex flex-col lg:flex-row items-center justify-between p-8 sm:p-10 lg:p-12 min-h-[360px] gap-8">
                              
                              {/* Right Gold Accent Layer */}
                              <div className="absolute right-0 top-0 bottom-0 w-full lg:w-[38%] bg-[#C5A47E] hidden lg:block rounded-r-[6px] z-0 pointer-events-none" />

                              {/* Left Text Content Container */}
                              <div className="relative z-10 w-full lg:w-[58%] space-y-4 lg:space-y-5">
                                <span className="inline-block font-poppins text-xs font-semibold tracking-[0.2em] text-[#858585] uppercase">
                                  {b.content.subtitle || 'OPPORTUNITIES'}
                                </span>
                                
                                <h2 className="font-cinzel text-2xl sm:text-3xl lg:text-[36px] font-normal leading-[1.2]">
                                  <span className="block text-[#1C1B1A]">Explore All Opportunities</span>
                                  <span className="block text-[#BFA16A] mt-1">On Our Dedicated Platform.</span>
                                </h2>

                                {b.content.buttonText && (
                                  <div className="pt-2">
                                    <span className="px-6 py-3 rounded-[6px] bg-[#BFA16A] text-white font-poppins font-normal text-xs sm:text-sm shadow-sm inline-block">
                                      {b.content.buttonText}
                                    </span>
                                  </div>
                                )}
                              </div>

                              {/* Right Laptop Mockup Container */}
                              <div className="relative z-10 w-full lg:w-[48%] flex justify-center lg:justify-end">
                                <div className="relative w-full max-w-[480px] aspect-[1.66/1]">
                                  {/* Screenshot inside laptop bezel */}
                                  <div className="absolute top-[11.8%] left-[12.2%] right-[12.2%] bottom-[13.6%] overflow-hidden bg-white">
                                    <img
                                      src={laptopSS}
                                      alt="FS Advisory Platform Screenshot"
                                      className="w-full h-full object-cover object-top"
                                    />
                                  </div>

                                  {/* Laptop frame overlay */}
                                  <img
                                    src={laptopFrame}
                                    alt="Laptop Mockup"
                                    className="relative z-10 w-full h-full object-contain pointer-events-none drop-shadow-xl"
                                  />
                                </div>
                              </div>

                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is OpportunitiesPlatformSection (Platform Showcase & Key Pillars), render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'OpportunitiesPlatformSection' || b.id === 'opp-platform') {
                      const featuresList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(item => ({
                            title: item.label,
                            line1: item.subtitle || item.value.split(' ')[0] || '',
                            line2: item.value || '',
                            icon: item.icon || '/expert_analysis.png',
                          }))
                        : [
                            { title: 'Expert Analysis', line1: 'Data-Driven Insight', line2: 'For Every Opportunity', icon: '/expert_analysis.png' },
                            { title: 'Transparent Process', line1: 'Clear Information And', line2: 'Complete Transparency.', icon: '/transparent.png' },
                            { title: 'Better Decisions', line1: 'Guidance That Helps You', line2: 'Invest With Confidence', icon: '/better_dec.png' },
                          ];

                      const laptopSS = b.content.images?.[0]?.url || '/laptop_Ss.png';
                      const laptopFrame = b.content.images?.[1]?.url || '/laptopimg.png';

                      return (
                        <div key={b.id} className="w-full bg-white py-10 lg:py-14 overflow-hidden rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12 space-y-12 lg:space-y-16">
                            
                            {/* TOP PLATFORM BANNER */}
                            <div className="relative w-full bg-[#F7F4EE] rounded-[6px] border border-[#E8E3DA] overflow-hidden shadow-sm flex flex-col lg:flex-row items-center justify-between p-8 sm:p-10 lg:p-12 min-h-[360px] gap-8">
                              
                              {/* Right Gold Accent Layer */}
                              <div className="absolute right-0 top-0 bottom-0 w-full lg:w-[38%] bg-[#C5A47E] hidden lg:block rounded-r-[6px] z-0 pointer-events-none" />

                              {/* Left Text Content Container */}
                              <div className="relative z-10 w-full lg:w-[58%] space-y-4 lg:space-y-5">
                                <span className="inline-block font-poppins text-xs font-semibold tracking-[0.2em] text-[#858585] uppercase">
                                  {b.content.subtitle || 'OPPORTUNITIES'}
                                </span>
                                
                                <h2 className="font-cinzel text-2xl sm:text-3xl lg:text-[36px] font-normal leading-[1.2]">
                                  <span className="block text-[#1C1B1A]">{b.content.title || 'EXPLORE ALL OPPORTUNITIES'}</span>
                                  <span className="block text-[#BFA16A] mt-1">{b.content.body || 'ON OUR DEDICATED PLATFORM.'}</span>
                                </h2>

                                {b.content.buttonText && (
                                  <div className="pt-2">
                                    <span className="px-6 py-3 rounded-[6px] bg-[#BFA16A] text-white font-poppins font-normal text-xs sm:text-sm shadow-sm inline-block">
                                      {b.content.buttonText}
                                    </span>
                                  </div>
                                )}
                              </div>

                              {/* Right Laptop Mockup Container */}
                              <div className="relative z-10 w-full lg:w-[48%] flex justify-center lg:justify-end">
                                <div className="relative w-full max-w-[480px] aspect-[1.66/1]">
                                  {/* Screenshot inside laptop bezel */}
                                  <div className="absolute top-[11.8%] left-[12.2%] right-[12.2%] bottom-[13.6%] overflow-hidden bg-white">
                                    <img
                                      src={laptopSS}
                                      alt="FS Advisory Platform Screenshot"
                                      className="w-full h-full object-cover object-top"
                                    />
                                  </div>

                                  {/* Laptop frame overlay */}
                                  <img
                                    src={laptopFrame}
                                    alt="Laptop Mockup"
                                    className="relative z-10 w-full h-full object-contain pointer-events-none drop-shadow-xl"
                                  />
                                </div>
                              </div>

                            </div>

                            {/* BOTTOM 3 FEATURE PILLARS ROW */}
                            <div className="grid grid-cols-1 md:grid-cols-3 gap-8 pt-2">
                              {featuresList.map((feature, idx) => (
                                <div key={idx} className="flex items-center gap-4 sm:gap-5">
                                  <div className="w-14 h-14 sm:w-16 sm:h-16 rounded-[6px] bg-[#F8F6F2] border border-[#E7E7E7] flex items-center justify-center shrink-0 p-3.5 shadow-2xs">
                                    <img
                                      src={feature.icon}
                                      alt={feature.title}
                                      className="w-8 h-8 object-contain"
                                      onError={(e) => {
                                        (e.target as HTMLElement).style.display = 'none';
                                      }}
                                    />
                                  </div>

                                  <div className="space-y-1">
                                    <h4 className="font-playfair font-light text-xl sm:text-[22px] text-[#343434] leading-tight">
                                      {feature.title}
                                    </h4>
                                    <p className="font-inter font-light text-xs sm:text-[14px] text-[#858585] leading-snug">
                                      <span className="block">{feature.line1}</span>
                                      <span className="block">{feature.line2}</span>
                                    </p>
                                  </div>
                                </div>
                              ))}
                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is AdvisoryFrameworkSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'AdvisoryFrameworkSection' || b.id === 'advisory-framework') {
                      const stepsList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map((item, idx) => ({
                            number: item.badge || `0${idx + 1}`,
                            title: item.label,
                            description: item.value,
                            icon: item.icon || '/understand.png',
                          }))
                        : [
                            { number: '01', title: 'Understand', icon: '/understand.png', description: 'We learn about your goals, lifestyle and investment objectives.' },
                            { number: '02', title: 'Analyses', icon: '/analyses.png', description: 'We research the market and evaluate all variables.' },
                            { number: '03', title: 'Curate', icon: '/curate.png', description: 'We shortlist the most relevant opportunities for you.' },
                            { number: '04', title: 'Advise', icon: '/advise.png', description: 'We provide independent recommendations with clarity.' },
                            { number: '05', title: 'Support', icon: '/support.png', description: 'We stay with you beyond the purchase for the long run.' },
                          ];

                      return (
                        <div key={b.id} className="w-full bg-white py-12 lg:py-16 overflow-hidden rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12">
                            
                            {/* Section Heading */}
                            <div className="mb-10 lg:mb-12">
                              <h2 className="font-playfair text-2xl sm:text-3xl lg:text-[40px] font-normal text-[#BFA16A] leading-tight tracking-wide">
                                {b.content.title || 'Our Advisory Framework'}
                              </h2>
                            </div>

                            {/* 5 Steps Grid Container */}
                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-4 relative items-start">
                              {stepsList.map((step, index) => (
                                <div key={index} className="flex flex-col items-center text-center relative group">
                                  
                                  {/* Icon Container */}
                                  <div className="relative mb-4">
                                    <div className="w-14 h-14 rounded-[6px] bg-[#F8F6F2] flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                                      <img
                                        src={step.icon}
                                        alt={step.title}
                                        className="w-6 h-6 object-contain"
                                        onError={(e) => {
                                          (e.target as HTMLElement).style.display = 'none';
                                        }}
                                      />
                                    </div>
                                  </div>

                                  {/* Step Number */}
                                  <span className="font-poppins text-xs font-semibold text-[#858585] tracking-widest uppercase mb-1">
                                    {step.number}
                                  </span>

                                  {/* Step Title */}
                                  <h3 className="font-poppins font-bold text-base sm:text-lg text-[#1C1B1A] mb-2 leading-tight">
                                    {step.title}
                                  </h3>

                                  {/* Step Description */}
                                  <p className="font-poppins font-light text-xs text-[#858585] leading-relaxed max-w-[240px] mx-auto">
                                    {step.description}
                                  </p>

                                  {/* Arrow Icon */}
                                  {index < stepsList.length - 1 && (
                                    <div className="hidden lg:block absolute -right-3 top-5 -translate-y-1/2 text-[#858585] z-10">
                                      <ArrowRight size={18} strokeWidth={1.75} />
                                    </div>
                                  )}
                                </div>
                              ))}
                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is WhoWeWorkWithSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'WhoWeWorkWithSection' || b.id === 'advisory-clients') {
                      const clientsList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(item => ({
                            title: item.label,
                            description: item.value,
                            icon: item.icon || '/families.png',
                          }))
                        : [
                            { title: 'Families', icon: '/families.png', description: 'Finding The Right Home In The Right Community.' },
                            { title: 'Investors', icon: '/investor.png', description: 'Building Wealth Through Strategic Real Estate Investments.' },
                            { title: 'Global Clients', icon: '/global.png', description: 'Cross-Border Advisory With Local Expertise You Can Trust.' },
                          ];

                      return (
                        <div key={b.id} className="w-full bg-[#F8F6F2] py-12 lg:py-16 overflow-hidden rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12 space-y-10 lg:space-y-12">
                            
                            {/* Section Heading */}
                            <div className="text-center">
                              <h2 className="font-playfair font-light text-3xl sm:text-4xl lg:text-[40px] text-[#1C1B1A] leading-tight tracking-normal">
                                {b.content.title || 'Who We Work With'}
                              </h2>
                            </div>

                            {/* 3 Cards Container */}
                            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                              {clientsList.map((item, index) => (
                                <div
                                  key={index}
                                  className="bg-white border border-[#E8E3DA]/80 p-7 sm:p-9 lg:p-10 rounded-[6px] flex flex-col items-center text-center h-full hover:shadow-md transition-all duration-300 group cursor-pointer"
                                >
                                  {/* Gold Logo Box (#BFA16A) */}
                                  <div className="w-14 h-14 rounded-[6px] bg-[#BFA16A] flex items-center justify-center mb-6 shrink-0 transition-transform duration-300 group-hover:scale-105">
                                    <img
                                      src={item.icon}
                                      alt={item.title}
                                      className="w-7 h-7 object-contain [filter:brightness(0)_invert(1)]"
                                      onError={(e) => {
                                        (e.target as HTMLElement).style.display = 'none';
                                      }}
                                    />
                                  </div>

                                  {/* Title */}
                                  <h3 className="font-poppins font-bold text-lg sm:text-xl text-[#1C1B1A] mb-3">
                                    {item.title}
                                  </h3>

                                  {/* Description Content */}
                                  <p className="font-poppins font-light text-xs sm:text-sm text-[#858585] leading-relaxed max-w-[260px] mx-auto">
                                    {item.description}
                                  </p>
                                </div>
                              ))}
                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is AdvisoryStrategyBannerSection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'AdvisoryStrategyBannerSection' || b.id === 'advisory-banner') {
                      const badgesList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(item => ({
                            icon: item.icon || '/uae market.png',
                            titleLine1: item.subtitle || item.label.split(' ')[0] || item.label,
                            titleLine2: item.badge || item.label.split(' ').slice(1).join(' ') || '',
                            subtitle: item.value,
                          }))
                        : [
                            { icon: '/uae market.png', titleLine1: 'UAE MARKET', titleLine2: 'EXPERTISE', subtitle: 'In-depth local insight.' },
                            { icon: '/datadriven.png', titleLine1: 'DATA-DRIVEN', titleLine2: 'STRATEGY', subtitle: 'Clarity in every decision.' },
                            { icon: '/goals.png', titleLine1: 'YOUR GOALS,', titleLine2: 'OUR FOCUS', subtitle: 'Tailored strategies that deliver.' },
                          ];

                      const pillarImg = b.content.images?.[0]?.url || '/pillarimg.png';
                      const fsLogoImg = b.content.images?.[1]?.url || '/fs.png';

                      return (
                        <div key={b.id} className="w-full bg-white py-6 lg:py-10 overflow-hidden my-4">
                          <div className="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                            
                            {/* Strategy Banner Card Container */}
                            <div className="bg-[#F8F6F2] rounded-[6px] overflow-hidden border border-[#E8E3DA] relative shadow-[0_4px_24px_rgba(0,0,0,0.03)] min-h-[420px] lg:h-[450px] flex items-center">
                              
                              {/* FS Logo Image behind the pillar image */}
                              <div className="absolute right-[22%] sm:right-[26%] lg:right-[28%] top-1/2 -translate-y-1/2 z-[1] h-[80%] lg:h-[90%] w-auto flex items-center justify-center pointer-events-none select-none opacity-20">
                                <img
                                  src={fsLogoImg}
                                  alt="FS Monogram"
                                  className="h-full w-auto object-contain brightness-0 opacity-80"
                                  onError={(e) => {
                                    (e.target as HTMLElement).style.display = 'none';
                                  }}
                                />
                              </div>

                              {/* Right Building Image */}
                              <div className="absolute right-0 bottom-0 h-full w-[48%] lg:w-[42%] z-[2] pointer-events-none flex items-end justify-end overflow-hidden">
                                <img
                                  src={pillarImg}
                                  alt="FS Advisory Strategy Architecture"
                                  className="h-full w-auto max-w-none object-contain object-bottom-right"
                                  onError={(e) => {
                                    (e.target as HTMLElement).style.display = 'none';
                                  }}
                                />
                              </div>

                              {/* Left Content Column */}
                              <div className="relative z-10 w-full lg:w-[60%] p-8 sm:p-10 lg:p-12 flex flex-col justify-between h-full">
                                
                                {/* Tagline & Main Headline */}
                                <div>
                                  <span className="inline-block font-inter font-normal text-xs sm:text-[13px] tracking-[0.2em] text-[#BFA16A] uppercase mb-3">
                                    {b.content.subtitle || 'STRATEGY THAT WORKS'}
                                  </span>
                                  <h2 className="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-normal leading-[1.18]">
                                    <span className="block text-[#1C1B1A] whitespace-nowrap">
                                      {b.content.title || 'Independent. Objective.'}
                                    </span>
                                    <span className="block text-[#BFA16A] mt-1 whitespace-nowrap">
                                      {b.content.body || 'Aligned With Your Goals.'}
                                    </span>
                                  </h2>
                                </div>

                                {/* 3 Feature Badges in a Horizontal Row */}
                                <div className="flex flex-wrap lg:flex-nowrap items-center gap-5 lg:gap-6 mt-7 lg:mt-8">
                                  {badgesList.map((badge, index) => (
                                    <div key={index} className="flex items-center space-x-3 group">
                                      <div className="w-11 h-11 rounded-[6px] bg-[#F1EAE1] flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                                        <img
                                          src={badge.icon}
                                          alt={badge.titleLine1}
                                          className="w-5 h-5 object-contain"
                                          onError={(e) => {
                                            (e.target as HTMLElement).style.display = 'none';
                                          }}
                                        />
                                      </div>
                                      <div className="flex flex-col text-left">
                                        <span className="font-poppins font-bold text-[11px] text-[#BFA16A] uppercase tracking-tight leading-tight">
                                          {badge.titleLine1}
                                        </span>
                                        <span className="font-poppins font-bold text-[11px] text-[#BFA16A] uppercase tracking-tight leading-tight">
                                          {badge.titleLine2}
                                        </span>
                                        <span className="font-poppins font-light text-[10px] text-[#858585] mt-0.5 whitespace-nowrap">
                                          {badge.subtitle}
                                        </span>
                                      </div>
                                    </div>
                                  ))}
                                </div>

                                {/* Action Button */}
                                {b.content.buttonText && (
                                  <div className="mt-7 lg:mt-8">
                                    <span className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-semibold text-[11px] tracking-[0.16em] uppercase shadow-[0_4px_14px_rgba(184,149,98,0.25)] inline-block">
                                      {b.content.buttonText}
                                    </span>
                                  </div>
                                )}

                              </div>

                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is AreasOfAdvisorySection, render exact layout matching frontend & screenshot
                    if (b.sectionKey === 'AreasOfAdvisorySection' || b.id === 'advisory-areas') {
                      const areasList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(item => ({
                            title: item.label,
                            icon: item.icon || '/famm.png',
                          }))
                        : [
                            { title: 'Family Advisory', icon: '/famm.png' },
                            { title: 'Investment Advisory', icon: '/investment (2).png' },
                            { title: 'Portfolio Advisory', icon: '/portfolio.png' },
                            { title: 'Cross-Border Advisory', icon: '/explore.png' },
                          ];

                      return (
                        <div key={b.id} className="w-full bg-white py-12 lg:py-16 overflow-hidden rounded-3xl border border-[#E8E3DA] my-4">
                          <div className="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12 space-y-10 lg:space-y-12">
                            
                            {/* Section Heading */}
                            <div className="text-center">
                              <h2 className="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#BFA16A] leading-tight tracking-normal">
                                {b.content.title || 'Our Areas of Advisory'}
                              </h2>
                            </div>

                            {/* 4 Items Row */}
                            <div className="flex flex-wrap lg:flex-nowrap items-center justify-center lg:justify-between gap-6 lg:gap-8">
                              {areasList.map((area, index) => (
                                <div
                                  key={index}
                                  className="flex items-center space-x-3.5 cursor-pointer group shrink-0"
                                >
                                  <div className="w-13 h-13 sm:w-14 sm:h-14 rounded-[6px] bg-[#F8F6F2] flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                                    <img
                                      src={area.icon}
                                      alt={area.title}
                                      className="w-6 h-6 object-contain"
                                      onError={(e) => {
                                        (e.target as HTMLElement).style.display = 'none';
                                      }}
                                    />
                                  </div>

                                  <h3 className="font-poppins font-medium text-base sm:text-[19px] text-black whitespace-nowrap">
                                    {area.title}
                                  </h3>
                                </div>
                              ))}
                            </div>

                          </div>
                        </div>
                      );
                    }

                    // If section is StatsSection or HomeStatsSection, render exact stats bar matching frontend & screenshot
                    if (b.sectionKey === 'StatsSection' || b.sectionKey === 'HomeStatsSection') {
                      const statsList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(i => ({ number: i.label, label: i.value }))
                        : (b.sectionKey === 'HomeStatsSection'
                          ? [
                              { number: '500+', label: 'Families Advised' },
                              { number: 'AED 1.2B+', label: 'Transaction Value' },
                              { number: '100%', label: 'Client First Approach' },
                              { number: '10+', label: 'Years of Experience' },
                            ]
                          : [
                              { number: '10+', label: 'Client First' },
                              { number: '500+', label: 'Families Advised' },
                              { number: 'AED 1.2B+', label: 'Transaction Value' },
                              { number: '3', label: 'Markets' },
                            ]);

                      return (
                        <div key={b.id} className="w-full bg-white py-10 sm:py-12 border border-[#E8E3DA] rounded-3xl shadow-xs my-4">
                          <div className="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12">
                            <div className="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E8E3DA]">
                              {statsList.map((stat, index) => (
                                <div
                                  key={index}
                                  className={`flex flex-col py-4 md:py-2 px-4 group cursor-pointer ${
                                    index === 0
                                      ? 'items-start justify-center pl-0'
                                      : index === statsList.length - 1
                                      ? 'items-end justify-center pr-0'
                                      : 'items-center justify-center text-center'
                                  }`}
                                >
                                  <div className="inline-flex flex-col items-center text-center">
                                    <span className="font-poppins text-2xl sm:text-3xl lg:text-[34px] font-bold text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors duration-300 mb-1">
                                      {stat.number}
                                    </span>
                                    <span className="font-poppins text-xs sm:text-sm lg:text-base font-light text-[#666461] transition-colors duration-300 whitespace-nowrap">
                                      {stat.label}
                                    </span>
                                  </div>
                                </div>
                              ))}
                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section has items and a single image (e.g. Who We Are section), render 2-column real frontend layout
                    if (hasItems && hasSingleImage) {
                      const img = b.content.images![0];
                      return (
                        <div 
                          key={b.id} 
                          className="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs"
                        >
                          <div className="flex flex-col lg:flex-row items-center justify-between gap-8">
                            {/* Left Text & Features Content Area */}
                            <div className="w-full lg:w-[55%] space-y-5">
                              {b.content.subtitle && (
                                <span className="text-xs sm:text-sm font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                                  {b.content.subtitle}
                                </span>
                              )}

                              <h2 className="text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
                                {b.content.title}
                              </h2>

                              {b.content.body && (
                                <p className="text-slate-600 text-sm sm:text-base leading-relaxed">
                                  {b.content.body}
                                </p>
                              )}

                              {/* 3 Features Row */}
                              <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                                {b.content.items!.map((item, idx) => (
                                  <div key={idx} className="space-y-1">
                                    <div className="flex items-center gap-2">
                                      {item.icon && (
                                        <img
                                          src={item.icon}
                                          alt={item.label}
                                          className="w-5 h-5 object-contain shrink-0"
                                          onError={(e) => {
                                            (e.target as HTMLElement).style.display = 'none';
                                          }}
                                        />
                                      )}
                                      <h3 className="font-bold text-xs sm:text-sm text-slate-900 leading-tight">
                                        {item.label}
                                      </h3>
                                    </div>
                                    <p className="text-xs text-slate-500 leading-snug">
                                      {item.value}
                                    </p>
                                  </div>
                                ))}
                              </div>

                              {/* Action Button */}
                              {b.content.buttonText && (
                                <div className="pt-2">
                                  <span className="inline-block px-6 py-3 rounded-xl bg-[#C5A47E] hover:bg-[#B89562] text-white font-semibold text-xs tracking-wider uppercase shadow-xs transition-colors cursor-pointer">
                                    {b.content.buttonText}
                                  </span>
                                </div>
                              )}
                            </div>

                            {/* Right Image Container */}
                            <div className="w-full lg:w-[45%] h-72 sm:h-80 lg:h-96 rounded-2xl overflow-hidden shadow-md border border-slate-200 shrink-0">
                              <img
                                src={img.url}
                                alt={img.alt || 'Asset'}
                                className="w-full h-full object-cover"
                              />
                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is Featured Opportunities (or has opportunity cards), render real frontend grid cards
                    if (b.sectionKey === 'FeaturedOpportunitiesSection' || (hasItems && b.content.items!.some(i => i.score || i.badge))) {
                      return (
                        <div key={b.id} className="p-6 sm:p-8 rounded-3xl bg-[#FAF8F5] border border-[#E8E3DA] shadow-xs">
                          {/* Header Title Row */}
                          <div className="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                            <div className="space-y-1.5">
                              {b.content.subtitle && (
                                <span className="text-xs font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
                                  {b.content.subtitle}
                                </span>
                              )}
                              <h2 className="text-2xl sm:text-3xl font-bold leading-tight">
                                <span className="block text-[#1C1B1A]">Curated opportunities</span>
                                <span className="block text-[#C5A47E]">for your goals.</span>
                              </h2>
                            </div>

                            {(b.content.buttonText || b.content.buttonUrl) && (
                              <div className="font-semibold text-sm text-[#C5A47E] hover:text-[#B89562] inline-flex items-center gap-1.5 cursor-pointer">
                                <span>{b.content.buttonText || 'View Opportunity'}</span>
                                <ArrowRight className="w-4 h-4" />
                              </div>
                            )}
                          </div>

                          {/* 3 Opportunities Grid Cards */}
                          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {b.content.items!.map((item, idx) => (
                              <div
                                key={idx}
                                className="bg-white rounded-xl overflow-hidden border border-[#E8E3DA] shadow-xs hover:shadow-md transition-all flex flex-col group"
                              >
                                {/* Card Image with FS Score */}
                                <div className="relative w-full h-48 overflow-hidden bg-slate-100">
                                  {item.image && (
                                    <img
                                      src={item.image}
                                      alt={item.label}
                                      className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                      onError={(e) => {
                                        (e.target as HTMLImageElement).src = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80';
                                      }}
                                    />
                                  )}
                                  {item.score && (
                                    <div className="absolute top-3 left-3 bg-white px-2.5 py-1 rounded-lg border border-[#E8E3DA] shadow-xs text-center flex flex-col items-center justify-center min-w-[55px]">
                                      <span className="font-bold text-xs text-[#1C1B1A] leading-none mb-0.5">
                                        {item.score}
                                      </span>
                                      <span className="text-[7px] font-semibold text-[#88857F] tracking-wider uppercase leading-none">
                                        FS SCORE
                                      </span>
                                    </div>
                                  )}
                                </div>

                                {/* Content */}
                                <div className="p-5 flex-1 flex flex-col justify-between space-y-3">
                                  <div className="space-y-2">
                                    <div className="flex items-start justify-between gap-2">
                                      <div>
                                        <h3 className="font-bold text-sm sm:text-base text-[#1C1B1A] leading-snug">
                                          {item.label}
                                        </h3>
                                        {item.subtitle && (
                                          <p className="text-xs text-[#88857F] font-light mt-0.5">
                                            {item.subtitle}
                                          </p>
                                        )}
                                      </div>
                                      {item.badge && (
                                        <span className="bg-[#F7F4EE] text-[#BFA16A] text-[8px] font-semibold tracking-wider uppercase px-2 py-0.5 rounded border border-[#E8E3DA]/60 shrink-0">
                                          {item.badge}
                                        </span>
                                      )}
                                    </div>

                                    <p className="text-xs text-[#666461] leading-relaxed">
                                      {item.value}
                                    </p>
                                  </div>

                                  <div className="pt-2 border-t border-slate-100">
                                    <span className="text-xs font-semibold text-[#C5A47E] inline-flex items-center gap-1">
                                      <span>View Opportunity</span>
                                      <ArrowRight className="w-3.5 h-3.5" />
                                    </span>
                                  </div>
                                </div>
                              </div>
                            ))}
                          </div>
                        </div>
                      );
                    }

                    // If section is InsightsSection, render 4-card real frontend insights grid
                    if (b.sectionKey === 'InsightsSection') {
                      return (
                        <div key={b.id} className="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xs">
                          {/* Top Header Row */}
                          <div className="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                            <div className="space-y-1.5">
                              {b.content.subtitle && (
                                <span className="text-xs font-semibold tracking-[0.1em] text-[#BFA16A] uppercase block">
                                  {b.content.subtitle}
                                </span>
                              )}
                              <h2 className="text-2xl sm:text-3xl font-bold leading-tight">
                                <span className="block text-[#1C1B1A]">Intelligence that drives</span>
                                <span className="block text-[#BFA16A]">better decisions.</span>
                              </h2>
                            </div>

                            {(b.content.buttonText || b.content.buttonUrl) && (
                              <div className="font-semibold text-sm text-[#BFA16A] hover:text-[#A58352] inline-flex items-center gap-1.5 cursor-pointer mb-1">
                                <span>{b.content.buttonText || 'Explore All Insights'}</span>
                                <ArrowRight className="w-4 h-4" />
                              </div>
                            )}
                          </div>

                          {/* 4 Market Insights Grid Cards */}
                          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            {(b.content.items || []).map((item, idx) => (
                              <div
                                key={idx}
                                className="bg-white rounded-xl overflow-hidden border border-[#E8E3DA] shadow-xs hover:shadow-md transition-all flex flex-col group cursor-pointer"
                              >
                                {/* Card Image Container */}
                                <div className="relative w-full h-44 overflow-hidden bg-slate-100">
                                  {item.image && (
                                    <img
                                      src={item.image}
                                      alt={item.label}
                                      className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                      onError={(e) => {
                                        (e.target as HTMLImageElement).src = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80';
                                      }}
                                    />
                                  )}
                                </div>

                                {/* Card Content Area */}
                                <div className="p-5 flex-1 flex flex-col justify-start space-y-1.5">
                                  <h3 className="font-bold text-base text-[#BFA16A] leading-snug">
                                    {item.label}
                                  </h3>
                                  <p className="text-xs text-[#88857F] font-light leading-relaxed">
                                    {item.value}
                                  </p>
                                </div>
                              </div>
                            ))}
                          </div>
                        </div>
                      );
                    }

                    // If section is WhoWeAreHomeSection, render exact preview matching frontend
                    if (b.sectionKey === 'WhoWeAreHomeSection' || b.id === 'home-whoweare') {
                      const whoWeAreItems = (b.content.items && b.content.items.length > 0)
                        ? b.content.items
                        : [
                            { label: 'Goal-Focused', value: 'Solutions aligned with your vision', icon: '/g.png' },
                            { label: 'Market Insight', value: 'Data-driven analysis for confident decisions', icon: '/mar.png' },
                            { label: 'Independent advice', value: 'Unbiased guidance that protects your Intersets.', icon: '/ind.png' },
                          ];
                      const whoWeAreImg = b.content.images?.[0]?.url || b.content.imageUrl || '/whoweare.png';

                      return (
                        <div key={b.id} className="w-full bg-white p-6 sm:p-10 rounded-3xl border border-[#E8E3DA]">
                          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <div className="space-y-5">
                              <span className="text-xs font-semibold tracking-widest text-[#BFA16A] uppercase">
                                {b.content.subtitle || 'WHO WE ARE'}
                              </span>
                              <h2 className="font-cinzel text-xl sm:text-2xl font-normal text-[#1C1B1A]">
                                {b.content.title || "We don't sell properties. We build strategies."}
                              </h2>
                              <div className="w-full h-px bg-[#858585]/60" />
                              <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light leading-relaxed whitespace-pre-line">
                                {b.content.body}
                              </p>
                              <div className="space-y-2.5 pt-1">
                                {whoWeAreItems.map((item, itmIdx) => (
                                  <div key={itmIdx} className="flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    {item.icon && <img src={item.icon} alt={item.label} className="w-5 h-5 object-contain shrink-0 mt-0.5" />}
                                    <div>
                                      <h4 className="font-cinzel text-xs font-semibold text-[#1C1B1A]">{item.label}</h4>
                                      <p className="font-poppins text-xs text-[#666461]">{item.value}</p>
                                    </div>
                                  </div>
                                ))}
                              </div>
                              {b.content.buttonText && (
                                <div className="pt-2">
                                  <span className="inline-block px-6 py-2.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs uppercase tracking-wider font-medium shadow-md">
                                    {b.content.buttonText}
                                  </span>
                                </div>
                              )}
                            </div>
                            <div className="h-[320px] rounded-2xl overflow-hidden shadow-sm border border-[#E8E3DA]">
                              <img src={whoWeAreImg} alt="Who We Are" className="w-full h-full object-cover" />
                            </div>
                          </div>
                        </div>
                      );
                    }

                    // If section is AboutSection (Our Values & Our Markets), render exact 100% matching layout from screenshot
                    if (b.sectionKey === 'AboutSection' || b.id === 'about-values') {
                      const valuesList = (b.content.items && b.content.items.length > 0)
                        ? b.content.items.map(item => ({
                            icon: item.icon || '/client.png',
                            title: item.label,
                            description: item.value,
                          }))
                        : [
                            { icon: '/client.png', title: 'Client First', description: 'Your goals come before everything else.' },
                            { icon: '/integrity.png', title: 'Integrity', description: 'Independent advice you can trust.' },
                            { icon: '/excellence.png', title: 'Excellence', description: 'We set high standards in everything we do.' },
                            { icon: '/long term.png', title: 'Long-Term Thinking', description: 'We build relationships that last.' },
                          ];

                      const marketsList = (b.content.images && b.content.images.length > 0)
                        ? b.content.images.map(img => ({
                            image: img.url,
                            title: img.alt || img.caption || 'Market Location',
                            subtitle: img.caption && img.caption !== img.alt ? img.caption : null,
                          }))
                        : [
                            { image: '/dubai.png', title: 'Dubai, UAE', subtitle: null },
                            { image: '/karachi.png', title: 'Karachi, Pakistan', subtitle: null },
                            { image: '/miami.png', title: 'Miami, USA', subtitle: null },
                          ];

                      return (
                        <div key={b.id} className="w-full bg-white py-10 lg:py-16 overflow-hidden rounded-3xl border border-[#E8E3DA]">
                          <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-12 space-y-12 lg:space-y-16">
                            
                            {/* OUR VALUES SECTION */}
                            <div className="space-y-4 lg:space-y-6">
                              <h2 className="font-cinzel text-2xl sm:text-3xl lg:text-[32px] font-normal text-[#1C1B1A] uppercase tracking-wider">
                                {b.content.title || 'OUR VALUES'}
                              </h2>
                              {b.content.body && (
                                <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light max-w-2xl leading-relaxed whitespace-pre-line">
                                  {b.content.body}
                                </p>
                              )}

                              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pt-2">
                                {valuesList.map((val, index) => (
                                  <div
                                    key={index}
                                    className="bg-white hover:bg-[#F8F6F2] transition-colors duration-300 border border-[#E8E3DA]/80 p-6 sm:p-7 rounded-[6px] flex flex-col justify-start h-full group"
                                  >
                                    <div className="w-14 h-14 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-6 shrink-0">
                                      <img
                                        src={val.icon}
                                        alt={val.title}
                                        className="w-7 h-7 object-contain"
                                      />
                                    </div>

                                    <h3 className="font-cinzel text-lg sm:text-xl lg:text-[20px] font-medium text-[#BFA16A] mb-2 leading-tight">
                                      {val.title}
                                    </h3>

                                    <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light leading-relaxed">
                                      {val.description}
                                    </p>
                                  </div>
                                ))}
                              </div>
                            </div>

                            {/* OUR MARKETS SECTION */}
                            <div className="space-y-6 lg:space-y-8">
                              <h2 className="font-cinzel text-2xl sm:text-3xl lg:text-[32px] font-normal text-[#1C1B1A] uppercase tracking-wider">
                                {b.content.subtitle || 'OUR MARKETS'}
                              </h2>

                              <div className={`grid gap-6 ${marketsList.length === 3 ? 'grid-cols-1 md:grid-cols-3' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'}`}>
                                {marketsList.map((market, index) => (
                                  <div key={index} className="group">
                                    <div className="w-full h-[220px] sm:h-[250px] lg:h-[280px] rounded-[6px] overflow-hidden mb-4 shadow-sm border border-[#E8E3DA]/60">
                                      <img
                                        src={market.image}
                                        alt={market.title}
                                        className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                      />
                                    </div>

                                    <div>
                                      <h3 className="font-poppins text-base sm:text-lg font-medium text-[#1C1B1A]">
                                        {market.title}
                                      </h3>
                                      {market.subtitle && (
                                        <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light mt-0.5">
                                          {market.subtitle}
                                        </p>
                                      )}
                                    </div>
                                  </div>
                                ))}
                              </div>
                            </div>

                          </div>
                        </div>
                      );
                    }

                    // Standard Block Preview
                    return (
                      <div 
                        key={b.id} 
                        className={`p-6 rounded-3xl ${
                          b.content.bgColor === 'accent-light' ? 'bg-blue-50/60 border border-blue-100' : 'border border-slate-100'
                        }`}
                      >
                        <div className={`space-y-4 text-${b.content.alignment || 'left'}`}>
                          {b.content.subtitle && (
                            <div className="text-xs font-bold tracking-widest text-blue-600 uppercase">
                              {b.content.subtitle}
                            </div>
                          )}
                          <h2 className="text-2xl sm:text-3xl font-bold text-slate-900">{b.content.title}</h2>
                          {b.content.body && (
                            <p className="text-slate-600 leading-relaxed text-sm">{b.content.body}</p>
                          )}

                          {/* Render Items if available without single image */}
                          {hasItems && (
                            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                              {b.content.items!.map((item, idx) => (
                                <div key={idx} className="space-y-1 bg-white p-3 rounded-xl border border-slate-200">
                                  <div className="flex items-center gap-2">
                                    {item.icon && (
                                      <img
                                        src={item.icon}
                                        alt=""
                                        className="w-5 h-5 object-contain"
                                      />
                                    )}
                                    <h3 className="font-bold text-xs text-slate-900">{item.label}</h3>
                                  </div>
                                  <p className="text-xs text-slate-500 leading-snug">{item.value}</p>
                                </div>
                              ))}
                            </div>
                          )}

                          {/* Render Images if available */}
                          {b.content.images && b.content.images.length > 0 && (
                            <div className={`grid gap-4 pt-2 ${
                              b.content.images.length === 1 ? 'grid-cols-1' : 'grid-cols-2'
                            }`}>
                              {b.content.images.map((img) => (
                                <div key={img.id} className="space-y-1.5">
                                  <img
                                    src={img.url}
                                    alt={img.alt || 'Asset'}
                                    className="rounded-2xl w-full h-64 object-cover shadow-xs border border-slate-200"
                                  />
                                  {img.caption && (
                                    <p className="text-xs text-slate-400 text-center">{img.caption}</p>
                                  )}
                                </div>
                              ))}
                            </div>
                          )}

                          {(b.content.buttonText || b.content.secondaryButtonText) && (
                            <div className="pt-2 flex flex-wrap items-center gap-3">
                              {b.content.buttonText && (
                                <span className="inline-block bg-blue-600 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-xs">
                                  {b.content.buttonText} →
                                </span>
                              )}
                              {b.content.secondaryButtonText && (
                                <span className="inline-block bg-white text-slate-800 border border-slate-300 font-bold text-xs px-5 py-2.5 rounded-xl shadow-xs">
                                  {b.content.secondaryButtonText}
                                </span>
                              )}
                            </div>
                          )}
                        </div>
                      </div>
                    );
                  })}
              </div>
            </div>
          </div>
        </div>
      )}

      {/* GLOBAL WEBSITE SECTION LIBRARY MODAL */}
      {isSectionLibraryOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/60 backdrop-blur-xs animate-in fade-in duration-200 overflow-y-auto">
          <div className="bg-white border border-slate-200 rounded-3xl max-w-4xl w-full p-6 shadow-2xl space-y-4 my-8 max-h-[90vh] flex flex-col">
            {/* Header */}
            <div className="flex items-center justify-between pb-3 border-b border-slate-100 shrink-0">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-xs">
                  <Sparkles className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-slate-900 leading-tight">
                    Website Section Library ({GLOBAL_SECTIONS_CATALOG.length} Sections Available)
                  </h3>
                  <p className="text-xs text-slate-500">
                    Click &ldquo;+ Add to Page&rdquo; to insert any pre-built website section into &ldquo;{currentPage.title}&rdquo;.
                  </p>
                </div>
              </div>
              <button
                type="button"
                onClick={() => setIsSectionLibraryOpen(false)}
                className="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Search & Categories Bar */}
            <div className="flex flex-col sm:flex-row gap-2 shrink-0">
              <div className="relative flex-1">
                <Search className="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                <input
                  type="text"
                  placeholder="Search existing sections by title, category, or origin page..."
                  value={librarySearch}
                  onChange={(e) => setLibrarySearch(e.target.value)}
                  className="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                />
              </div>
              <div className="flex items-center gap-1 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
                {['All', 'Hero Banners', 'Core Philosophy', 'Opportunities & Portfolios', 'Advisory Frameworks', 'Trust & FAQs', 'Stats & Metrics', 'Services & Insights'].map((cat) => (
                  <button
                    key={cat}
                    type="button"
                    onClick={() => setLibraryCategory(cat)}
                    className={`px-2.5 py-1.5 text-xs font-semibold rounded-xl shrink-0 transition-colors cursor-pointer ${
                      libraryCategory === cat
                        ? 'bg-blue-600 text-white shadow-xs'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                    }`}
                  >
                    {cat}
                  </button>
                ))}
              </div>
            </div>

            {/* Sections Catalog Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-3 overflow-y-auto pr-1 flex-1 py-1">
              {GLOBAL_SECTIONS_CATALOG
                .filter((sec) => {
                  const matchQuery =
                    sec.title.toLowerCase().includes(librarySearch.toLowerCase()) ||
                    sec.description.toLowerCase().includes(librarySearch.toLowerCase()) ||
                    sec.pageOrigin.toLowerCase().includes(librarySearch.toLowerCase());
                  const matchCat = libraryCategory === 'All' || sec.category === libraryCategory;
                  return matchQuery && matchCat;
                })
                .map((sec) => {
                  const currentInstances = currentPage.blocks.filter((b) => b.sectionKey === sec.sectionKey);
                  const isAlreadyAdded = currentInstances.length > 0;

                  return (
                    <div
                      key={sec.id}
                      className={`p-4 rounded-2xl border transition-all flex flex-col justify-between gap-3 ${
                        isAlreadyAdded
                          ? 'bg-blue-50/40 border-blue-200 hover:border-blue-300'
                          : 'bg-white border-slate-200 hover:border-slate-300 hover:shadow-xs'
                      }`}
                    >
                      <div className="space-y-1.5">
                        <div className="flex items-center justify-between gap-2">
                          <span className="font-bold text-xs text-slate-900 leading-snug">
                            {sec.title}
                          </span>
                          <span className="text-[10px] px-2 py-0.5 bg-slate-100 text-slate-700 font-bold rounded-md border border-slate-200">
                            From: {sec.pageOrigin}
                          </span>
                        </div>
                        <p className="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                          {sec.description}
                        </p>
                      </div>

                      <div className="flex items-center justify-between pt-2 border-t border-slate-100">
                        <span className="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                          {sec.category}
                        </span>

                        <div className="flex items-center gap-2">
                          {isAlreadyAdded && (
                            <span className="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200 flex items-center gap-1">
                              <Check className="w-3 h-3 stroke-[2.5]" /> Added ({currentInstances.length})
                            </span>
                          )}
                          <button
                            type="button"
                            onClick={() => handleAddGlobalSection(sec)}
                            className="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1 cursor-pointer"
                          >
                            <Plus className="w-3.5 h-3.5" />
                            {isAlreadyAdded ? 'Add Another' : 'Add to Page'}
                          </button>
                        </div>
                      </div>
                    </div>
                  );
                })}
            </div>

            {/* Footer */}
            <div className="pt-3 border-t border-slate-100 flex items-center justify-between shrink-0">
              <span className="text-xs text-slate-500 font-medium">
                Current Page has {currentPage.blocks.length} sections. Drag and drop any section to reorder.
              </span>
              <button
                type="button"
                onClick={() => setIsSectionLibraryOpen(false)}
                className="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors cursor-pointer"
              >
                Done
              </button>
            </div>
          </div>
        </div>
      )}

      {/* SYNC SECTION TO OTHER PAGES MODAL */}
      {syncModalBlock && (
        <div
          className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 animate-in fade-in duration-200"
          onClick={() => {
            if (!isSyncing) setSyncModalBlock(null);
          }}
        >
          <div
            className="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl border border-slate-200 flex flex-col space-y-5 animate-in zoom-in-95 duration-150"
            onClick={(e) => e.stopPropagation()}
          >
            {/* Header */}
            <div className="flex items-start justify-between pb-4 border-b border-slate-100">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-xs">
                  <RefreshCw className={`w-5 h-5 ${isSyncing ? 'animate-spin' : ''}`} />
                </div>
                <div>
                  <div className="flex items-center gap-2">
                    <h3 className="text-base font-bold text-slate-900 leading-tight">
                      Sync Section Across Pages
                    </h3>
                    <span className="font-mono text-[10px] text-blue-700 bg-blue-50 px-2 py-0.5 rounded font-semibold border border-blue-200">
                      {syncModalBlock.sectionKey}
                    </span>
                  </div>
                  <p className="text-xs text-slate-500 mt-0.5">
                    Apply this section&apos;s latest edits to the original and other pages
                  </p>
                </div>
              </div>
              <button
                type="button"
                disabled={isSyncing}
                onClick={() => setSyncModalBlock(null)}
                className="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Current Editing Section Info */}
            <div className="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-2 text-xs">
              <div className="flex items-center justify-between text-slate-500">
                <span className="font-semibold uppercase tracking-wider text-[10px]">Source Section</span>
                <span className="font-medium text-slate-700">From page: <strong>{currentPage.title}</strong></span>
              </div>
              <div className="text-sm font-bold text-slate-900">
                {syncModalBlock.content.sectionName || syncModalBlock.content.title || 'Selected Section'}
              </div>
              {syncModalBlock.content.subtitle && (
                <div className="text-slate-500 text-[11px] truncate">
                  Subtitle: {syncModalBlock.content.subtitle}
                </div>
              )}
            </div>

            {/* Target Pages Checklist */}
            <div className="space-y-3">
              {(() => {
                const matchingPages = getPagesWithSectionKey(syncModalBlock.sectionKey);
                if (matchingPages.length === 0) {
                  return (
                    <div className="p-4 bg-amber-50 border border-amber-200 rounded-2xl text-xs text-amber-800 space-y-1">
                      <div className="font-bold">No other pages currently use this sectionKey.</div>
                      <div className="text-amber-700/90 leading-relaxed">
                        This section currently only exists on <strong>{currentPage.title}</strong>. When you create new dynamic pages using this section, they will appear here for 1-click synchronization.
                      </div>
                    </div>
                  );
                }

                return (
                  <>
                    <div className="flex items-center justify-between">
                      <label className="text-xs font-bold uppercase tracking-wider text-slate-700">
                        Select Pages to Update ({selectedSyncPageIds.length}/{matchingPages.length})
                      </label>
                      <div className="flex items-center gap-2 text-[11px]">
                        <button
                          type="button"
                          onClick={() => setSelectedSyncPageIds(matchingPages.map((p) => p.id))}
                          className="text-blue-600 hover:underline font-semibold cursor-pointer"
                        >
                          Select All
                        </button>
                        <span className="text-slate-300">•</span>
                        <button
                          type="button"
                          onClick={() => setSelectedSyncPageIds([])}
                          className="text-slate-500 hover:underline cursor-pointer"
                        >
                          Clear
                        </button>
                      </div>
                    </div>

                    <div className="max-h-56 overflow-y-auto space-y-2 pr-1">
                      {matchingPages.map((targetPage) => {
                        const isChecked = selectedSyncPageIds.includes(targetPage.id);
                        return (
                          <div
                            key={targetPage.id}
                            onClick={() => {
                              setSelectedSyncPageIds((prev) =>
                                prev.includes(targetPage.id)
                                  ? prev.filter((id) => id !== targetPage.id)
                                  : [...prev, targetPage.id]
                              );
                            }}
                            className={`p-3 rounded-xl border transition-all cursor-pointer flex items-center justify-between ${
                              isChecked
                                ? 'bg-blue-50/70 border-blue-300 ring-1 ring-blue-500/20'
                                : 'bg-white border-slate-200 hover:bg-slate-50'
                            }`}
                          >
                            <div className="flex items-center gap-3">
                              <div
                                className={`w-4 h-4 rounded border flex items-center justify-center transition-colors ${
                                  isChecked
                                    ? 'bg-blue-600 border-blue-600 text-white'
                                    : 'border-slate-300 bg-white'
                                }`}
                              >
                                {isChecked && <Check className="w-3 h-3 stroke-[3]" />}
                              </div>
                              <div>
                                <div className="text-xs font-bold text-slate-900 flex items-center gap-2">
                                  <span>{targetPage.title}</span>
                                  {targetPage.isFixed && (
                                    <span className="text-[9px] bg-slate-100 text-slate-600 font-semibold px-1.5 py-0.2 rounded border border-slate-200">
                                      Core Page
                                    </span>
                                  )}
                                </div>
                                <span className="text-[10px] font-mono text-slate-400">
                                  /{targetPage.slug || ''}
                                </span>
                              </div>
                            </div>

                            <span className="text-[10px] text-blue-600 font-semibold">
                              {isChecked ? 'Will Update' : 'Skip'}
                            </span>
                          </div>
                        );
                      })}
                    </div>
                  </>
                );
              })()}
            </div>

            {/* Explanatory Note */}
            <p className="text-[11px] text-slate-400 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-200">
              💡 <strong>Note:</strong> Syncing will copy this section&apos;s title, body, images, and items to the matching section on the selected pages. All other sections on those pages will remain untouched.
            </p>

            {/* Modal Actions */}
            <div className="pt-3 border-t border-slate-100 flex items-center justify-between">
              <button
                type="button"
                disabled={isSyncing}
                onClick={() => setSyncModalBlock(null)}
                className="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold transition-colors cursor-pointer"
              >
                Cancel
              </button>
              <button
                type="button"
                disabled={isSyncing || selectedSyncPageIds.length === 0}
                onClick={handleExecuteSync}
                className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-xs font-bold transition-all shadow-md hover:shadow-lg flex items-center gap-2 cursor-pointer"
              >
                <RefreshCw className={`w-3.5 h-3.5 ${isSyncing ? 'animate-spin' : ''}`} />
                <span>
                  {isSyncing
                    ? 'Syncing Pages...'
                    : `Sync Changes to ${selectedSyncPageIds.length} Page${selectedSyncPageIds.length === 1 ? '' : 's'}`}
                </span>
              </button>
            </div>
          </div>
        </div>
      )}

      {/* FLOATING SUCCESS TOAST */}
      {syncSuccessToast && (
        <div className="fixed bottom-6 right-6 z-50 bg-emerald-600 text-white px-4 py-3 rounded-2xl shadow-xl flex items-center gap-2.5 text-xs font-bold animate-in slide-in-from-bottom-3 duration-200">
          <CheckCircle2 className="w-4 h-4" />
          <span>{syncSuccessToast}</span>
        </div>
      )}
    </div>
  );
};
