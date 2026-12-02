'use client';

import React, { useState, useRef } from 'react';
import Image from '@tiptap/extension-image';
import { ReactNodeViewRenderer, NodeViewWrapper, NodeViewProps } from '@tiptap/react';
import { 
  Trash2, 
  AlignLeft, 
  AlignCenter, 
  AlignRight, 
  ZoomIn, 
  ZoomOut,
  Maximize2
} from 'lucide-react';

const ResizableImageView: React.FC<NodeViewProps> = ({ node, updateAttributes, deleteNode, selected }) => {
  const [isHovered, setIsHovered] = useState(false);
  const containerRef = useRef<HTMLDivElement>(null);
  const isResizingRef = useRef(false);
  const startXRef = useRef(0);
  const startWidthRef = useRef(0);

  const { src, alt, width = '100%', alignment = 'center' } = node.attrs;

  // Quick width presets
  const setPresetWidth = (w: string) => {
    updateAttributes({ width: w });
  };

  // Increase/decrease width by 10%
  const adjustWidth = (delta: number) => {
    let currentPct = 100;
    if (typeof width === 'string' && width.endsWith('%')) {
      currentPct = parseInt(width, 10) || 100;
    } else if (typeof width === 'number') {
      currentPct = Math.round((width / (containerRef.current?.parentElement?.clientWidth || 800)) * 100);
    }
    const newPct = Math.max(20, Math.min(100, currentPct + delta));
    updateAttributes({ width: `${newPct}%` });
  };

  // Drag handle resizing
  const handleMouseDown = (e: React.MouseEvent) => {
    e.preventDefault();
    e.stopPropagation();
    isResizingRef.current = true;
    startXRef.current = e.clientX;
    startWidthRef.current = containerRef.current?.clientWidth || 300;

    const handleMouseMove = (moveEvent: MouseEvent) => {
      if (!isResizingRef.current || !containerRef.current?.parentElement) return;
      const parentWidth = containerRef.current.parentElement.clientWidth || 800;
      const diff = moveEvent.clientX - startXRef.current;
      const newWidthPx = Math.max(120, Math.min(parentWidth, startWidthRef.current + diff));
      const newPct = Math.round((newWidthPx / parentWidth) * 100);
      updateAttributes({ width: `${newPct}%` });
    };

    const handleMouseUp = () => {
      isResizingRef.current = false;
      document.removeEventListener('mousemove', handleMouseMove);
      document.removeEventListener('mouseup', handleMouseUp);
    };

    document.addEventListener('mousemove', handleMouseMove);
    document.addEventListener('mouseup', handleMouseUp);
  };

  const getAlignmentClass = () => {
    if (alignment === 'left') return 'mr-auto ml-0';
    if (alignment === 'right') return 'ml-auto mr-0';
    return 'mx-auto';
  };

  const showControls = selected || isHovered;

  return (
    <NodeViewWrapper
      className="my-3 block select-none"
      onMouseEnter={() => setIsHovered(true)}
      onMouseLeave={() => setIsHovered(false)}
    >
      <div
        ref={containerRef}
        className={`relative group transition-all duration-150 ${getAlignmentClass()}`}
        style={{ width: width || '100%', maxWidth: '100%' }}
      >
        {/* Floating Resizer & Alignment Toolbar */}
        {showControls && (
          <div
            className="absolute -top-11 left-1/2 -translate-x-1/2 bg-slate-900/95 text-white backdrop-blur-md px-2 py-1 rounded-xl shadow-xl z-30 flex items-center gap-1.5 text-[11px] font-medium border border-slate-700 animate-in fade-in duration-150 pointer-events-auto"
            onMouseDown={(e) => e.preventDefault()}
          >
            {/* Presets */}
            <button
              type="button"
              onClick={() => setPresetWidth('25%')}
              className={`px-1.5 py-0.5 rounded hover:bg-slate-700 transition-colors ${
                width === '25%' ? 'bg-blue-600 font-bold' : ''
              }`}
              title="Small (25%)"
            >
              25%
            </button>
            <button
              type="button"
              onClick={() => setPresetWidth('50%')}
              className={`px-1.5 py-0.5 rounded hover:bg-slate-700 transition-colors ${
                width === '50%' ? 'bg-blue-600 font-bold' : ''
              }`}
              title="Medium (50%)"
            >
              50%
            </button>
            <button
              type="button"
              onClick={() => setPresetWidth('75%')}
              className={`px-1.5 py-0.5 rounded hover:bg-slate-700 transition-colors ${
                width === '75%' ? 'bg-blue-600 font-bold' : ''
              }`}
              title="Large (75%)"
            >
              75%
            </button>
            <button
              type="button"
              onClick={() => setPresetWidth('100%')}
              className={`px-1.5 py-0.5 rounded hover:bg-slate-700 transition-colors ${
                width === '100%' ? 'bg-blue-600 font-bold' : ''
              }`}
              title="Full Width (100%)"
            >
              100%
            </button>

            <div className="h-3.5 w-px bg-slate-700 mx-0.5" />

            {/* Increase / Decrease Buttons */}
            <button
              type="button"
              onClick={() => adjustWidth(-10)}
              className="p-1 rounded hover:bg-slate-700 transition-colors"
              title="Decrease size (-10%)"
            >
              <ZoomOut className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onClick={() => adjustWidth(10)}
              className="p-1 rounded hover:bg-slate-700 transition-colors"
              title="Increase size (+10%)"
            >
              <ZoomIn className="w-3.5 h-3.5" />
            </button>

            <div className="h-3.5 w-px bg-slate-700 mx-0.5" />

            {/* Alignment */}
            <button
              type="button"
              onClick={() => updateAttributes({ alignment: 'left' })}
              className={`p-1 rounded hover:bg-slate-700 transition-colors ${
                alignment === 'left' ? 'bg-blue-600' : ''
              }`}
              title="Align Left"
            >
              <AlignLeft className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onClick={() => updateAttributes({ alignment: 'center' })}
              className={`p-1 rounded hover:bg-slate-700 transition-colors ${
                alignment === 'center' ? 'bg-blue-600' : ''
              }`}
              title="Align Center"
            >
              <AlignCenter className="w-3.5 h-3.5" />
            </button>
            <button
              type="button"
              onClick={() => updateAttributes({ alignment: 'right' })}
              className={`p-1 rounded hover:bg-slate-700 transition-colors ${
                alignment === 'right' ? 'bg-blue-600' : ''
              }`}
              title="Align Right"
            >
              <AlignRight className="w-3.5 h-3.5" />
            </button>

            <div className="h-3.5 w-px bg-slate-700 mx-0.5" />

            {/* Delete */}
            <button
              type="button"
              onClick={() => deleteNode()}
              className="p-1 rounded hover:bg-red-600 text-red-300 hover:text-white transition-colors"
              title="Remove Image"
            >
              <Trash2 className="w-3.5 h-3.5" />
            </button>
          </div>
        )}

        {/* The Image Element */}
        <div className={`relative rounded-xl overflow-hidden ${
          selected ? 'ring-2 ring-blue-600 ring-offset-2' : ''
        }`}>
          <img
            src={src}
            alt={alt || 'Content image'}
            className="w-full h-auto block rounded-xl shadow-sm transition-all"
            draggable={false}
          />

          {/* Interactive Drag Handle (Bottom-Right Corner) */}
          {showControls && (
            <div
              onMouseDown={handleMouseDown}
              className="absolute bottom-1.5 right-1.5 w-6 h-6 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-lg flex items-center justify-center cursor-nwse-resize z-20 transition-all hover:scale-110"
              title="Drag corner to resize image width"
            >
              <Maximize2 className="w-3 h-3 rotate-90" />
            </div>
          )}
        </div>
      </div>
    </NodeViewWrapper>
  );
};

export const ResizableImage = Image.extend({
  name: 'image',

  addAttributes() {
    return {
      ...this.parent?.(),
      width: {
        default: '100%',
        parseHTML: (element) => element.getAttribute('width') || element.style.width || '100%',
        renderHTML: (attributes) => {
          const alignStyle = 
            attributes.alignment === 'left'
              ? 'margin: 12px auto 12px 0;'
              : attributes.alignment === 'right'
              ? 'margin: 12px 0 12px auto;'
              : 'margin: 12px auto;';
          return {
            width: attributes.width,
            style: `width: ${attributes.width}; max-width: 100%; height: auto; display: block; ${alignStyle}`,
          };
        },
      },
      alignment: {
        default: 'center',
        parseHTML: (element) => {
          const style = element.style;
          if (style.marginLeft === '0px' || style.marginLeft === '0') return 'left';
          if (style.marginRight === '0px' || style.marginRight === '0') return 'right';
          return 'center';
        },
        renderHTML: (attributes) => ({
          'data-alignment': attributes.alignment || 'center',
        }),
      },
    };
  },

  addNodeView() {
    return ReactNodeViewRenderer(ResizableImageView);
  },
});
