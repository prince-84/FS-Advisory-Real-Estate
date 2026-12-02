'use client';

import React, { useState, useEffect, useRef, useCallback } from 'react';
import { useEditor, EditorContent } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import { ResizableImage } from './ResizableImageExtension';
import Link from '@tiptap/extension-link';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';
import { TextStyle } from '@tiptap/extension-text-style';
import Color from '@tiptap/extension-color';
import Placeholder from '@tiptap/extension-placeholder';
import {
  Bold,
  Italic,
  Underline as UnderlineIcon,
  Strikethrough,
  AlignLeft,
  AlignCenter,
  AlignRight,
  AlignJustify,
  List,
  ListOrdered,
  Link as LinkIcon,
  Image as ImageIcon,
  Code,
  RotateCcw,
  RotateCw,
  RemoveFormatting,
  Sparkles,
  Palette,
  Minus,
  ChevronDown,
  Loader2,
  Heading1,
  Heading2,
  Heading3,
  Quote,
} from 'lucide-react';
import { MediaPickerModal } from './MediaPickerModal';
import { apiUploadMedia } from '@/lib/api';

export interface TipTapEditorProps {
  label?: string;
  value: string;
  onChange: (html: string) => void;
  placeholder?: string;
  minHeight?: string;
  showGoldOption?: boolean;
}

const PRESET_COLORS = [
  { name: 'Signature Gold', hex: '#BFA16A' },
  { name: 'Warm Gold', hex: '#C5A47E' },
  { name: 'Deep Gold', hex: '#9E7D4E' },
  { name: 'Dark Charcoal', hex: '#1C1B1A' },
  { name: 'Slate Muted', hex: '#6E6C68' },
  { name: 'Navy Blue', hex: '#2563EB' },
  { name: 'Crimson Red', hex: '#DC2626' },
  { name: 'Emerald Green', hex: '#059669' },
  { name: 'Light Border', hex: '#E8E3DA' },
  { name: 'Pure White', hex: '#FFFFFF' },
];

export const TipTapEditor: React.FC<TipTapEditorProps> = ({
  label,
  value,
  onChange,
  placeholder = 'Type your content here...',
  minHeight = '140px',
  showGoldOption = true,
}) => {
  const [isCodeView, setIsCodeView] = useState(false);
  const [codeValue, setCodeValue] = useState(value || '');
  const [showColorPicker, setShowColorPicker] = useState(false);
  const [showStyleDropdown, setShowStyleDropdown] = useState(false);
  const [customColor, setCustomColor] = useState('#BFA16A');
  const [isMediaModalOpen, setIsMediaModalOpen] = useState(false);
  const [isUploadingImage, setIsUploadingImage] = useState(false);
  const fileInputRef = useRef<HTMLInputElement>(null);

  const editor = useEditor({
    extensions: [
      StarterKit.configure({
        heading: {
          levels: [1, 2, 3],
        },
      }),
      Underline,
      TextStyle,
      Color,
      TextAlign.configure({
        types: ['heading', 'paragraph'],
      }),
      Link.configure({
        openOnClick: false,
        HTMLAttributes: {
          class: 'text-blue-600 underline cursor-pointer',
        },
      }),
      ResizableImage.configure({
        inline: false,
        allowBase64: false,
      }),
      Placeholder.configure({
        placeholder: placeholder,
      }),
    ],
    content: value || '',
    onUpdate: ({ editor }) => {
      const html = editor.getHTML();
      setCodeValue(html);
      onChange(html);
    },
    editorProps: {
      attributes: {
        class: 'tiptap p-4 text-xs text-slate-900 focus:outline-none leading-relaxed transition-all',
        style: `min-height: ${minHeight};`,
      },
      handleDrop: (view, event, slice, moved) => {
        if (!moved && event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length > 0) {
          const file = event.dataTransfer.files[0];
          if (file.type.startsWith('image/')) {
            event.preventDefault();
            setIsUploadingImage(true);
            apiUploadMedia(file)
              .then((res) => {
                const fixedUrl = res.url.replace(/^http:\/\/localhost\/storage/, 'http://localhost:8000/storage');
                const { schema } = view.state;
                const coordinates = view.posAtCoords({ left: event.clientX, top: event.clientY });
                const node = schema.nodes.image.create({ src: fixedUrl, alt: 'Uploaded image' });
                const transaction = view.state.tr.insert(coordinates ? coordinates.pos : view.state.selection.from, node);
                view.dispatch(transaction);
              })
              .catch((err) => {
                console.error('Image drop upload failed:', err);
              })
              .finally(() => {
                setIsUploadingImage(false);
              });
            return true;
          }
        }
        return false;
      },
      handlePaste: (view, event) => {
        const items = event.clipboardData?.items;
        if (items) {
          for (let i = 0; i < items.length; i++) {
            if (items[i].type.startsWith('image/')) {
              const file = items[i].getAsFile();
              if (file) {
                event.preventDefault();
                setIsUploadingImage(true);
                apiUploadMedia(file)
                  .then((res) => {
                    const fixedUrl = res.url.replace(/^http:\/\/localhost\/storage/, 'http://localhost:8000/storage');
                    const { schema } = view.state;
                    const node = schema.nodes.image.create({ src: fixedUrl, alt: 'Pasted image' });
                    const transaction = view.state.tr.replaceSelectionWith(node);
                    view.dispatch(transaction);
                  })
                  .catch((err) => {
                    console.error('Image paste upload failed:', err);
                  })
                  .finally(() => {
                    setIsUploadingImage(false);
                  });
                return true;
              }
            }
          }
        }
        return false;
      },
    },
  });

  // Sync external value changes into editor
  useEffect(() => {
    if (editor && value !== editor.getHTML() && !isCodeView) {
      editor.commands.setContent(value || '', { emitUpdate: false });
      setCodeValue(value || '');
    }
  }, [value, editor, isCodeView]);

  // Close dropdowns on outside click
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      const target = e.target as HTMLElement;
      if (!target.closest('.tiptap-dropdown-container')) {
        setShowColorPicker(false);
        setShowStyleDropdown(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  // Insert image callback from MediaPickerModal or direct upload
  const handleInsertImage = useCallback(
    (imageUrl: string) => {
      if (!imageUrl) return;
      const fixedUrl = imageUrl.replace(/^http:\/\/localhost\/storage/, 'http://localhost:8000/storage');

      if (isCodeView) {
        const imgTag = `<p><img src="${fixedUrl}" alt="Content image" style="max-width: 100%; height: auto; border-radius: 8px; margin: 12px 0; display: block;" /></p>`;
        const newVal = (codeValue || '') + '\n' + imgTag;
        setCodeValue(newVal);
        onChange(newVal);
        return;
      }

      if (editor) {
        editor.chain().focus().setImage({ src: fixedUrl, alt: 'Content image' }).run();
      }
    },
    [editor, isCodeView, codeValue, onChange]
  );

  // Quick direct local file upload handler
  const handleDirectUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const files = e.target.files;
    if (!files || files.length === 0) return;
    const file = files[0];
    setIsUploadingImage(true);
    try {
      const res = await apiUploadMedia(file);
      handleInsertImage(res.url);
    } catch (err: any) {
      console.error('Direct upload failed:', err);
      alert(err.message || 'Image upload failed. Ensure file is an image under 10MB.');
    } finally {
      setIsUploadingImage(false);
      e.target.value = '';
    }
  };

  const handleApplyColor = (hex: string) => {
    if (editor) {
      editor.chain().focus().setColor(hex).run();
    }
    setShowColorPicker(false);
  };

  const handleApplyGold = () => {
    if (editor) {
      editor.chain().focus().setColor('#BFA16A').run();
    }
  };

  const handleSetLink = () => {
    if (!editor) return;
    const previousUrl = editor.getAttributes('link').href;
    const url = prompt('Enter URL (e.g. https://... or /contact):', previousUrl || 'https://');
    if (url === null) return;
    if (url === '') {
      editor.chain().focus().extendMarkRange('link').unsetLink().run();
      return;
    }
    editor.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
  };

  const wordCount = (value || '').replace(/<[^>]*>/g, '').trim().split(/\s+/).filter(Boolean).length;
  const charCount = (value || '').replace(/<[^>]*>/g, '').length;

  // Detect active heading/paragraph style name
  let currentStyleName = 'Paragraph';
  if (editor?.isActive('heading', { level: 1 })) currentStyleName = 'Heading 1';
  else if (editor?.isActive('heading', { level: 2 })) currentStyleName = 'Heading 2';
  else if (editor?.isActive('heading', { level: 3 })) currentStyleName = 'Heading 3';
  else if (editor?.isActive('blockquote')) currentStyleName = 'Quote';

  return (
    <div className="space-y-1.5 tiptap-wrapper font-sans">
      {label && (
        <div className="flex items-center justify-between">
          <label className="text-[11px] font-bold uppercase tracking-wider text-slate-700">
            {label}
          </label>
          <div className="flex items-center gap-2 text-[10px] text-slate-400 font-mono">
            <span>{wordCount} words</span>
            <span>•</span>
            <span>{charCount} chars</span>
          </div>
        </div>
      )}

      {/* Main TipTap Container */}
      <div className="border border-slate-300 rounded-2xl overflow-hidden bg-white shadow-2xs focus-within:ring-2 focus-within:ring-blue-600 focus-within:border-blue-600 transition-all">
        {/* Modern Rich Toolbar */}
        <div className="bg-slate-100/90 border-b border-slate-200 p-1.5 flex flex-wrap items-center gap-1 select-none text-slate-700">
          
          {/* Paragraph / Heading Style Dropdown */}
          <div className="relative tiptap-dropdown-container">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => {
                setShowStyleDropdown(!showStyleDropdown);
                setShowColorPicker(false);
              }}
              className="h-7 px-2.5 text-xs font-medium bg-white hover:bg-slate-50 border border-slate-200 rounded-lg flex items-center gap-1.5 shadow-2xs transition-colors"
              title="Block Style"
            >
              <span>{currentStyleName}</span>
              <ChevronDown className="w-3 h-3 text-slate-400" />
            </button>

            {showStyleDropdown && (
              <div className="absolute top-full left-0 mt-1 w-44 bg-white border border-slate-200 rounded-xl shadow-lg z-30 p-1 space-y-0.5 text-xs">
                <button
                  type="button"
                  onMouseDown={(e) => e.preventDefault()}
                  onClick={() => {
                    editor?.chain().focus().setParagraph().run();
                    setShowStyleDropdown(false);
                  }}
                  className={`w-full text-left px-2.5 py-1.5 rounded-lg flex items-center justify-between ${
                    editor?.isActive('paragraph') ? 'bg-blue-50 text-blue-700 font-semibold' : 'hover:bg-slate-100 text-slate-800'
                  }`}
                >
                  <span>Normal (Paragraph)</span>
                </button>
                <button
                  type="button"
                  onMouseDown={(e) => e.preventDefault()}
                  onClick={() => {
                    editor?.chain().focus().toggleHeading({ level: 1 }).run();
                    setShowStyleDropdown(false);
                  }}
                  className={`w-full text-left px-2.5 py-1.5 rounded-lg flex items-center justify-between font-bold text-base ${
                    editor?.isActive('heading', { level: 1 }) ? 'bg-blue-50 text-blue-700' : 'hover:bg-slate-100 text-slate-900'
                  }`}
                >
                  <span>Heading 1</span>
                  <Heading1 className="w-4 h-4 text-slate-400" />
                </button>
                <button
                  type="button"
                  onMouseDown={(e) => e.preventDefault()}
                  onClick={() => {
                    editor?.chain().focus().toggleHeading({ level: 2 }).run();
                    setShowStyleDropdown(false);
                  }}
                  className={`w-full text-left px-2.5 py-1.5 rounded-lg flex items-center justify-between font-bold text-sm ${
                    editor?.isActive('heading', { level: 2 }) ? 'bg-blue-50 text-blue-700' : 'hover:bg-slate-100 text-slate-900'
                  }`}
                >
                  <span>Heading 2</span>
                  <Heading2 className="w-4 h-4 text-slate-400" />
                </button>
                <button
                  type="button"
                  onMouseDown={(e) => e.preventDefault()}
                  onClick={() => {
                    editor?.chain().focus().toggleHeading({ level: 3 }).run();
                    setShowStyleDropdown(false);
                  }}
                  className={`w-full text-left px-2.5 py-1.5 rounded-lg flex items-center justify-between font-semibold text-xs ${
                    editor?.isActive('heading', { level: 3 }) ? 'bg-blue-50 text-blue-700' : 'hover:bg-slate-100 text-slate-900'
                  }`}
                >
                  <span>Heading 3</span>
                  <Heading3 className="w-4 h-4 text-slate-400" />
                </button>
                <button
                  type="button"
                  onMouseDown={(e) => e.preventDefault()}
                  onClick={() => {
                    editor?.chain().focus().toggleBlockquote().run();
                    setShowStyleDropdown(false);
                  }}
                  className={`w-full text-left px-2.5 py-1.5 rounded-lg flex items-center justify-between italic ${
                    editor?.isActive('blockquote') ? 'bg-blue-50 text-blue-700' : 'hover:bg-slate-100 text-slate-700'
                  }`}
                >
                  <span>Quote</span>
                  <Quote className="w-3.5 h-3.5 text-slate-400" />
                </button>
              </div>
            )}
          </div>

          <div className="h-4 w-[1px] bg-slate-300 mx-0.5" />

          {/* Typography Controls */}
          <div className="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-2xs">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().toggleBold().run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('bold') ? 'bg-blue-600 text-white shadow-xs' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Bold (Ctrl+B)"
            >
              <Bold className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().toggleItalic().run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('italic') ? 'bg-blue-600 text-white shadow-xs' : 'hover:bg-slate-100 text-slate-700 italic'
              }`}
              title="Italic (Ctrl+I)"
            >
              <Italic className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().toggleUnderline().run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('underline') ? 'bg-blue-600 text-white shadow-xs' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Underline (Ctrl+U)"
            >
              <UnderlineIcon className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().toggleStrike().run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('strike') ? 'bg-blue-600 text-white shadow-xs' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Strikethrough"
            >
              <Strikethrough className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().unsetAllMarks().clearNodes().run()}
              className="w-7 h-7 flex items-center justify-center hover:bg-slate-100 rounded text-slate-500 transition-colors"
              title="Clear Formatting"
            >
              <RemoveFormatting className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Color Palette Dropdown */}
          <div className="relative tiptap-dropdown-container">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => {
                setShowColorPicker(!showColorPicker);
                setShowStyleDropdown(false);
              }}
              className="h-7 px-2 bg-white hover:bg-slate-50 border border-slate-200 rounded-lg flex items-center gap-1 shadow-2xs transition-colors"
              title="Text Color"
            >
              <Palette className="w-3.5 h-3.5 text-amber-600" />
              <ChevronDown className="w-3 h-3 text-slate-400" />
            </button>

            {showColorPicker && (
              <div className="absolute top-full left-0 mt-1 w-56 bg-white border border-slate-200 rounded-2xl shadow-xl z-30 p-3 space-y-2.5">
                <span className="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                  Select Brand Color
                </span>
                <div className="grid grid-cols-5 gap-1.5">
                  {PRESET_COLORS.map((c) => (
                    <button
                      key={c.hex}
                      type="button"
                      onMouseDown={(e) => e.preventDefault()}
                      onClick={() => handleApplyColor(c.hex)}
                      className="w-8 h-8 rounded-lg border border-slate-300 hover:scale-110 transition-transform relative group shadow-2xs"
                      style={{ backgroundColor: c.hex }}
                      title={`${c.name} (${c.hex})`}
                    />
                  ))}
                </div>

                {/* Custom Hex */}
                <div className="pt-2 border-t border-slate-100 flex items-center gap-1.5">
                  <input
                    type="color"
                    value={customColor}
                    onChange={(e) => setCustomColor(e.target.value)}
                    className="w-7 h-7 rounded border border-slate-300 cursor-pointer p-0"
                  />
                  <input
                    type="text"
                    value={customColor}
                    onChange={(e) => setCustomColor(e.target.value)}
                    className="flex-1 text-xs px-2 py-1 border border-slate-200 rounded-lg font-mono"
                    placeholder="#BFA16A"
                  />
                  <button
                    type="button"
                    onMouseDown={(e) => e.preventDefault()}
                    onClick={() => handleApplyColor(customColor)}
                    className="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold rounded-lg"
                  >
                    Set
                  </button>
                </div>
              </div>
            )}
          </div>

          {/* Quick Luxury Gold Highlight Button */}
          {showGoldOption && (
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={handleApplyGold}
              className="h-7 px-2.5 bg-gradient-to-r from-amber-100 to-amber-50 hover:from-amber-200 hover:to-amber-100 text-amber-900 border border-amber-300 rounded-lg text-xs font-bold flex items-center gap-1 shadow-2xs transition-all"
              title="Highlight Selection with Luxury Gold (#BFA16A)"
            >
              <Sparkles className="w-3.5 h-3.5 text-amber-600" />
              <span>Gold Text</span>
            </button>
          )}

          <div className="h-4 w-[1px] bg-slate-300 mx-0.5" />

          {/* Text Alignment */}
          <div className="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-2xs">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().setTextAlign('left').run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive({ textAlign: 'left' }) ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Align Left"
            >
              <AlignLeft className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().setTextAlign('center').run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive({ textAlign: 'center' }) ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Align Center"
            >
              <AlignCenter className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().setTextAlign('right').run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive({ textAlign: 'right' }) ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Align Right"
            >
              <AlignRight className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().setTextAlign('justify').run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive({ textAlign: 'justify' }) ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Justify"
            >
              <AlignJustify className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Lists */}
          <div className="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-2xs">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().toggleBulletList().run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('bulletList') ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Bullet List"
            >
              <List className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().toggleOrderedList().run()}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('orderedList') ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Numbered List"
            >
              <ListOrdered className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Insert Media / Link / Divider */}
          <div className="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-2xs">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={handleSetLink}
              className={`w-7 h-7 flex items-center justify-center rounded transition-colors ${
                editor?.isActive('link') ? 'bg-blue-600 text-white' : 'hover:bg-slate-100 text-slate-700'
              }`}
              title="Insert Link"
            >
              <LinkIcon className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => setIsMediaModalOpen(true)}
              className="w-7 h-7 flex items-center justify-center hover:bg-blue-50 text-slate-700 hover:text-blue-600 rounded transition-colors relative"
              title="Insert Image (Upload or Media Library)"
            >
              {isUploadingImage ? (
                <Loader2 className="w-3.5 h-3.5 animate-spin text-blue-600" />
              ) : (
                <ImageIcon className="w-3.5 h-3.5" />
              )}
            </button>
            <input
              type="file"
              ref={fileInputRef}
              accept="image/*"
              onChange={handleDirectUpload}
              className="hidden"
            />
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().setHorizontalRule().run()}
              className="w-7 h-7 flex items-center justify-center hover:bg-slate-100 rounded text-slate-700 transition-colors"
              title="Insert Horizontal Line"
            >
              <Minus className="w-3.5 h-3.5" />
            </button>
          </div>

          <div className="h-4 w-[1px] bg-slate-300 mx-0.5" />

          {/* Undo / Redo */}
          <div className="flex items-center bg-white border border-slate-200 rounded-lg p-0.5 shadow-2xs">
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().undo().run()}
              disabled={!editor?.can().undo()}
              className="w-7 h-7 flex items-center justify-center hover:bg-slate-100 disabled:opacity-30 disabled:hover:bg-transparent rounded text-slate-700 transition-colors"
              title="Undo (Ctrl+Z)"
            >
              <RotateCcw className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onMouseDown={(e) => e.preventDefault()}
              onClick={() => editor?.chain().focus().redo().run()}
              disabled={!editor?.can().redo()}
              className="w-7 h-7 flex items-center justify-center hover:bg-slate-100 disabled:opacity-30 disabled:hover:bg-transparent rounded text-slate-700 transition-colors"
              title="Redo (Ctrl+Y)"
            >
              <RotateCw className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* View Code Mode Button (TipTap HTML/WYSIWYG Toggle) */}
          <button
            type="button"
            onMouseDown={(e) => e.preventDefault()}
            onClick={() => {
              if (isCodeView && editor) {
                editor.commands.setContent(codeValue, { emitUpdate: false });
                onChange(codeValue);
              }
              setIsCodeView(!isCodeView);
            }}
            className={`h-7 px-2.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all border shadow-2xs ml-auto ${
              isCodeView
                ? 'bg-slate-800 text-white border-slate-900 ring-2 ring-slate-800/20'
                : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'
            }`}
            title="Toggle HTML Source Code View"
          >
            <Code className="w-3.5 h-3.5" />
            <span>{isCodeView ? 'WYSIWYG' : 'HTML'}</span>
          </button>
        </div>

        {/* Editor Body */}
        {isCodeView ? (
          /* HTML Source View Mode */
          <div className="relative">
            <textarea
              value={codeValue}
              onChange={(e) => {
                setCodeValue(e.target.value);
                onChange(e.target.value);
              }}
              className="w-full p-4 font-mono text-xs bg-slate-900 text-emerald-400 focus:outline-none focus:ring-0 leading-relaxed resize-y border-0 block"
              style={{ minHeight }}
              placeholder="<!-- Edit raw HTML source here -->"
            />
            <span className="absolute bottom-2 right-2 text-[10px] font-mono text-slate-500 bg-slate-800/80 px-2 py-0.5 rounded">
              HTML Source View
            </span>
          </div>
        ) : (
          /* TipTap Visual WYSIWYG Mode */
          <EditorContent editor={editor} />
        )}

        {/* TipTap Bottom Status Bar */}
        <div className="bg-slate-50 px-3 py-1.5 border-t border-slate-200 flex items-center justify-between text-[10px] text-slate-400 font-mono">
          <div className="flex items-center gap-2">
            <span className={`w-1.5 h-1.5 rounded-full ${isUploadingImage ? 'bg-blue-600 animate-ping' : 'bg-emerald-500'} inline-block`} />
            <span>
              {isUploadingImage
                ? 'Uploading image asset to server...'
                : `TipTap Modern Editor • ${isCodeView ? 'Code View' : 'Visual WYSIWYG'}`}
            </span>
          </div>
          <div className="flex items-center gap-3">
            <span>Engine: ProseMirror / TipTap</span>
            <span>Format: HTML5</span>
          </div>
        </div>
      </div>

      {/* Media Picker & Direct Upload Modal */}
      <MediaPickerModal
        isOpen={isMediaModalOpen}
        onClose={() => setIsMediaModalOpen(false)}
        onSelectImage={handleInsertImage}
      />
    </div>
  );
};
