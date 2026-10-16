'use client';

import React, { useState, useEffect } from 'react';
import { Upload, Search, Image as ImageIcon, Copy, Check, Trash2, Loader2, AlertCircle, RefreshCw } from 'lucide-react';
import { MediaItem } from '@/types/cms';
import { apiGetMedia, apiUploadMedia, apiDeleteMedia } from '@/lib/api';

export const MediaLibraryView: React.FC = () => {
  const [copiedId, setCopiedId] = useState<string | null>(null);
  const [searchTerm, setSearchTerm] = useState('');
  const [mediaItems, setMediaItems] = useState<MediaItem[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [isUploading, setIsUploading] = useState(false);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  const fetchMediaAssets = async () => {
    setIsLoading(true);
    setErrorMessage(null);
    try {
      const items = await apiGetMedia();
      setMediaItems(items);
    } catch (err: any) {
      console.error('Failed to load media assets from backend:', err);
      setErrorMessage(err.message || 'Failed to load media assets from /admin/media.');
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    fetchMediaAssets();
  }, []);

  const handleCopyUrl = (url: string, id: string) => {
    navigator.clipboard.writeText(url);
    setCopiedId(id);
    setTimeout(() => setCopiedId(null), 1500);
  };

  const handleFileUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const files = e.target.files;
    if (!files || files.length === 0) return;

    const file = files[0];
    setIsUploading(true);
    setErrorMessage(null);

    try {
      const uploadedItem = await apiUploadMedia(file);
      setMediaItems((prev) => [uploadedItem, ...prev]);
    } catch (err: any) {
      console.error('Error uploading file to /admin/media:', err);
      setErrorMessage(err.message || 'Upload failed. File must be an image/pdf under 10MB.');
    } finally {
      setIsUploading(false);
      // Reset input value
      e.target.value = '';
    }
  };

  const handleDeleteMedia = async (id: string) => {
    if (!confirm('Are you sure you want to delete this media asset?')) return;

    try {
      await apiDeleteMedia(id);
      setMediaItems((prev) => prev.filter((m) => m.id !== id));
    } catch (err: any) {
      console.error('Error deleting media asset:', err);
      alert(err.message || 'Failed to delete media asset.');
    }
  };

  const filteredMedia = mediaItems.filter((item) =>
    item.name.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div className="space-y-6 pb-12">
      {/* Header & Upload */}
      <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div className="flex items-center gap-2">
            <h1 className="text-2xl font-bold text-slate-900 tracking-tight">
              Media Asset Library
            </h1>
            <span className="text-xs bg-blue-50 text-blue-700 font-bold px-2 py-0.5 rounded-full border border-blue-200">
              /admin/media
            </span>
          </div>
          <p className="text-slate-500 text-sm mt-1">
            Uploaded images are stored via Laravel Storage Link and served directly with public URLs.
          </p>
        </div>

        <div className="flex items-center gap-2">
          <button
            onClick={fetchMediaAssets}
            disabled={isLoading}
            className="p-2.5 text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors"
            title="Refresh assets"
          >
            <RefreshCw className={`w-4 h-4 ${isLoading ? 'animate-spin' : ''}`} />
          </button>

          <label className="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl flex items-center justify-center gap-2 transition-all shadow-sm cursor-pointer shrink-0">
            {isUploading ? (
              <>
                <Loader2 className="w-4 h-4 animate-spin" />
                <span>Uploading...</span>
              </>
            ) : (
              <>
                <Upload className="w-5 h-5" />
                <span>Upload Asset</span>
              </>
            )}
            <input
              type="file"
              accept="image/*,.pdf"
              disabled={isUploading}
              onChange={handleFileUpload}
              className="hidden"
            />
          </label>
        </div>
      </div>

      {/* Error Message Alert */}
      {errorMessage && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-xs flex items-center justify-between animate-in fade-in">
          <div className="flex items-center gap-2">
            <AlertCircle className="w-4 h-4 text-red-600 shrink-0" />
            <span className="font-medium">{errorMessage}</span>
          </div>
          <button
            onClick={() => setErrorMessage(null)}
            className="text-red-500 hover:text-red-700 font-bold text-xs"
          >
            Dismiss
          </button>
        </div>
      )}

      {/* Filter / Search Bar */}
      <div className="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs flex items-center justify-between">
        <div className="relative w-full max-w-md">
          <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            placeholder="Search media files by name..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            className="w-full bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 text-xs rounded-xl pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>
        <span className="text-xs text-slate-500 font-medium">
          {filteredMedia.length} Assets
        </span>
      </div>

      {/* Media Grid or Loading/Empty */}
      {isLoading ? (
        <div className="h-64 bg-white border border-slate-200 rounded-2xl flex flex-col items-center justify-center gap-3 text-slate-400">
          <Loader2 className="w-8 h-8 animate-spin text-blue-600" />
          <span className="text-xs font-semibold">Connecting to /admin/media and fetching assets...</span>
        </div>
      ) : filteredMedia.length === 0 ? (
        <div className="bg-white border border-dashed border-slate-200 rounded-2xl p-12 text-center space-y-3">
          <div className="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
            <ImageIcon className="w-6 h-6" />
          </div>
          <h3 className="text-base font-bold text-slate-800">No media assets found</h3>
          <p className="text-xs text-slate-400 max-w-sm mx-auto">
            Upload images, logos, and banners to your media storage. They will be immediately available across all page editor image fields.
          </p>
        </div>
      ) : (
        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
          {filteredMedia.map((item) => (
            <div
              key={item.id}
              className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs hover:border-blue-400 transition-all group flex flex-col justify-between"
            >
              <div className="aspect-video bg-slate-100 relative overflow-hidden flex items-center justify-center">
                <img
                  src={item.url}
                  alt={item.name}
                  className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                  onError={(e) => {
                    (e.target as HTMLImageElement).src =
                      'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80';
                  }}
                />
              </div>
              <div className="p-4 space-y-2">
                <div className="font-bold text-slate-900 text-xs truncate" title={item.name}>
                  {item.name}
                </div>
                <div className="flex items-center justify-between text-[11px] text-slate-400">
                  <span>{item.size}</span>
                  <span>{item.uploadedAt}</span>
                </div>
                <div className="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                  <button
                    onClick={() => handleCopyUrl(item.url, item.id)}
                    className="flex-1 bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 text-[11px] font-semibold py-1.5 rounded-lg flex items-center justify-center gap-1 transition-colors"
                  >
                    {copiedId === item.id ? (
                      <>
                        <Check className="w-3.5 h-3.5 text-emerald-600" />
                        <span>Copied!</span>
                      </>
                    ) : (
                      <>
                        <Copy className="w-3.5 h-3.5" />
                        <span>Copy URL</span>
                      </>
                    )}
                  </button>
                  <button
                    onClick={() => handleDeleteMedia(item.id)}
                    className="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition-colors"
                    title="Delete Asset"
                  >
                    <Trash2 className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
};
