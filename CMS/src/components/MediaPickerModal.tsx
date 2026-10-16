'use client';

import React, { useState, useEffect } from 'react';
import { X, Search, Upload, Check, ImageIcon, Loader2 } from 'lucide-react';
import { MediaItem } from '@/types/cms';
import { apiGetMedia, apiUploadMedia } from '@/lib/api';

interface MediaPickerModalProps {
  isOpen: boolean;
  onClose: () => void;
  onSelectImage: (imageUrl: string) => void;
  currentValue?: string;
}

export const MediaPickerModal: React.FC<MediaPickerModalProps> = ({
  isOpen,
  onClose,
  onSelectImage,
  currentValue,
}) => {
  const [mediaItems, setMediaItems] = useState<MediaItem[]>([]);
  const [isLoading, setIsLoading] = useState(false);
  const [isUploading, setIsUploading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  const loadMedia = async () => {
    setIsLoading(true);
    setErrorMessage(null);
    try {
      const items = await apiGetMedia();
      setMediaItems(items);
    } catch (err: any) {
      console.error('Error fetching media assets:', err);
      setErrorMessage(err.message || 'Failed to load media assets from backend.');
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    if (isOpen) {
      loadMedia();
    }
  }, [isOpen]);

  const handleFileUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const files = e.target.files;
    if (!files || files.length === 0) return;

    const file = files[0];
    setIsUploading(true);
    setErrorMessage(null);

    try {
      const uploadedItem = await apiUploadMedia(file);
      setMediaItems((prev) => [uploadedItem, ...prev]);
      onSelectImage(uploadedItem.url);
      onClose();
    } catch (err: any) {
      console.error('Upload failed:', err);
      setErrorMessage(err.message || 'Upload failed. File must be under 10MB.');
    } finally {
      setIsUploading(false);
    }
  };

  if (!isOpen) return null;

  const filteredItems = mediaItems.filter((item) =>
    item.name.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
      <div className="bg-white w-full max-w-4xl rounded-3xl shadow-2xl border border-slate-200 flex flex-col max-h-[85vh] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        {/* Header */}
        <div className="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
              <ImageIcon className="w-5 h-5" />
            </div>
            <div>
              <h3 className="font-bold text-slate-900 text-base">Select Image from Media Library</h3>
              <p className="text-xs text-slate-500">Pick an existing asset or upload a new one to /admin/media</p>
            </div>
          </div>
          <button
            onClick={onClose}
            className="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Toolbar: Search & Direct Upload */}
        <div className="p-4 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
          <div className="relative w-full sm:max-w-md">
            <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              placeholder="Search assets by file name..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full bg-white border border-slate-200 text-slate-900 placeholder:text-slate-400 text-xs rounded-xl pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
          </div>

          <label className="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-4 py-2 rounded-xl flex items-center justify-center gap-2 transition-all shadow-xs cursor-pointer shrink-0">
            {isUploading ? (
              <>
                <Loader2 className="w-4 h-4 animate-spin" />
                <span>Uploading to /admin/media...</span>
              </>
            ) : (
              <>
                <Upload className="w-4 h-4" />
                <span>Upload New Asset</span>
              </>
            )}
            <input
              type="file"
              accept="image/*"
              disabled={isUploading}
              onChange={handleFileUpload}
              className="hidden"
            />
          </label>
        </div>

        {/* Error message */}
        {errorMessage && (
          <div className="px-6 py-2 bg-red-50 text-red-600 text-xs font-medium border-b border-red-200">
            {errorMessage}
          </div>
        )}

        {/* Media Grid */}
        <div className="p-6 overflow-y-auto flex-1">
          {isLoading ? (
            <div className="h-64 flex flex-col items-center justify-center gap-3 text-slate-400">
              <Loader2 className="w-8 h-8 animate-spin text-blue-600" />
              <span className="text-xs font-medium">Loading media assets from /admin/media...</span>
            </div>
          ) : filteredItems.length === 0 ? (
            <div className="h-64 border border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center gap-2 p-6 text-center">
              <ImageIcon className="w-8 h-8 text-slate-300" />
              <p className="text-sm font-bold text-slate-700">No media assets found</p>
              <p className="text-xs text-slate-400 max-w-xs">
                Upload images using the button above to populate your media library.
              </p>
            </div>
          ) : (
            <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
              {filteredItems.map((item) => {
                const isSelected = currentValue === item.url;
                return (
                  <button
                    key={item.id}
                    type="button"
                    onClick={() => {
                      onSelectImage(item.url);
                      onClose();
                    }}
                    className={`relative text-left rounded-2xl overflow-hidden border-2 transition-all group flex flex-col bg-slate-50 cursor-pointer ${
                      isSelected
                        ? 'border-blue-600 ring-2 ring-blue-600/20'
                        : 'border-slate-200 hover:border-blue-400'
                    }`}
                  >
                    <div className="aspect-video bg-slate-100 relative overflow-hidden flex items-center justify-center">
                      <img
                        src={item.url}
                        alt={item.name}
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                      />
                      {isSelected && (
                        <div className="absolute top-2 right-2 w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-md">
                          <Check className="w-3.5 h-3.5" />
                        </div>
                      )}
                    </div>
                    <div className="p-2.5">
                      <div className="text-[11px] font-bold text-slate-800 truncate" title={item.name}>
                        {item.name}
                      </div>
                      <div className="text-[10px] text-slate-400 flex items-center justify-between mt-1">
                        <span>{item.size}</span>
                        <span>{item.uploadedAt}</span>
                      </div>
                    </div>
                  </button>
                );
              })}
            </div>
          )}
        </div>

        {/* Footer */}
        <div className="px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
          <span>{filteredItems.length} media assets available</span>
          <button
            type="button"
            onClick={onClose}
            className="px-4 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold rounded-xl text-xs transition-colors"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>
  );
};
