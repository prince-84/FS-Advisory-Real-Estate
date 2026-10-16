'use client';

import React, { useState } from 'react';
import { ImageIcon, Upload, Loader2, Check, ExternalLink } from 'lucide-react';
import { MediaPickerModal } from './MediaPickerModal';
import { apiUploadMedia } from '@/lib/api';

interface ImageFieldWithPickerProps {
  label: string;
  value: string;
  onChange: (url: string) => void;
  placeholder?: string;
  compact?: boolean;
}

export const ImageFieldWithPicker: React.FC<ImageFieldWithPickerProps> = ({
  label,
  value,
  onChange,
  placeholder = 'https://... or select asset',
  compact = false,
}) => {
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [isUploading, setIsUploading] = useState(false);

  const handleQuickUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const files = e.target.files;
    if (!files || files.length === 0) return;

    const file = files[0];
    setIsUploading(true);

    try {
      const media = await apiUploadMedia(file);
      onChange(media.url);
    } catch (err: any) {
      console.error('Quick upload to /admin/media failed:', err);
      alert(err.message || 'Image upload failed. Ensure file is an image under 10MB.');
    } finally {
      setIsUploading(false);
      e.target.value = '';
    }
  };

  return (
    <div className="space-y-1">
      <div className="flex items-center justify-between">
        <label className={`${compact ? 'text-[9px]' : 'text-[10px]'} font-bold text-slate-500 uppercase tracking-wider block`}>
          {label}
        </label>
        <div className="flex items-center gap-1">
          {/* Pick from Media Library button */}
          <button
            type="button"
            onClick={(e) => {
              e.stopPropagation();
              setIsModalOpen(true);
            }}
            className="text-[10px] font-bold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100/70 px-2 py-0.5 rounded flex items-center gap-1 transition-colors"
            title="Browse /admin/media"
          >
            <ImageIcon className="w-3 h-3" />
            <span>Library</span>
          </button>

          {/* Direct File Upload button */}
          <label
            onClick={(e) => e.stopPropagation()}
            className="text-[10px] font-bold text-slate-600 hover:text-blue-600 bg-slate-100 hover:bg-blue-50 px-2 py-0.5 rounded flex items-center gap-1 transition-colors cursor-pointer"
            title="Upload file to /admin/media"
          >
            {isUploading ? (
              <>
                <Loader2 className="w-3 h-3 animate-spin text-blue-600" />
                <span className="text-blue-600">Uploading...</span>
              </>
            ) : (
              <>
                <Upload className="w-3 h-3" />
                <span>Upload</span>
              </>
            )}
            <input
              type="file"
              accept="image/*"
              disabled={isUploading}
              onChange={handleQuickUpload}
              className="hidden"
            />
          </label>
        </div>
      </div>

      <div className="relative">
        <input
          type="text"
          value={value}
          onChange={(e) => onChange(e.target.value)}
          placeholder={placeholder}
          className={`w-full ${
            compact ? 'text-[11px] py-1' : 'text-xs py-1.5'
          } font-mono bg-white border border-slate-200 rounded-lg px-2.5 focus:outline-none focus:ring-1 focus:ring-blue-600 text-slate-800`}
        />
      </div>

      {/* Media Picker Modal */}
      <MediaPickerModal
        isOpen={isModalOpen}
        onClose={() => setIsModalOpen(false)}
        onSelectImage={(url) => onChange(url)}
        currentValue={value}
      />
    </div>
  );
};
