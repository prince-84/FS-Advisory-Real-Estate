'use client';

import { useState, useEffect, useCallback } from 'react';

export interface CmsBlock {
  id: string;
  type?: string;
  section_key?: string;
  is_visible?: boolean | number;
  order?: number;
  content?: Record<string, any>;
}

export interface CmsPageData {
  id: string;
  title: string;
  slug: string;
  status: string;
  template: string;
  meta_title?: string;
  meta_description?: string;
  meta_keywords?: string;
  blocks?: CmsBlock[];
}

export function useCmsPage(slug: string) {
  const [pageData, setPageData] = useState<CmsPageData | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<any>(null);

  useEffect(() => {
    let isMounted = true;
    const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';

    fetch(`${apiUrl}/api/v1/public/pages/${slug}`)
      .then((res) => {
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return res.json();
      })
      .then((data) => {
        if (isMounted && data.success && data.data) {
          setPageData(data.data);
        }
      })
      .catch((err) => {
        if (isMounted) {
          setError(err);
          // Graceful fallback to static template content
        }
      })
      .finally(() => {
        if (isMounted) setLoading(false);
      });

    return () => {
      isMounted = false;
    };
  }, [slug]);

  const getBlock = useCallback(
    (keyOrId: string): CmsBlock | undefined => {
      if (!pageData?.blocks) return undefined;
      return pageData.blocks.find(
        (b) => b.section_key === keyOrId || b.id === keyOrId
      );
    },
    [pageData]
  );

  const isBlockVisible = useCallback(
    (blockOrKey: CmsBlock | string | undefined): boolean => {
      if (!blockOrKey) return true; // default visible when CMS block is loading or not configured
      const block = typeof blockOrKey === 'string' ? getBlock(blockOrKey) : blockOrKey;
      if (!block) return true;
      return block.is_visible !== false && block.is_visible !== 0;
    },
    [getBlock]
  );

  const getBlockContent = useCallback(
    (keyOrId: string): Record<string, any> | undefined => {
      return getBlock(keyOrId)?.content;
    },
    [getBlock]
  );

  return {
    pageData,
    loading,
    error,
    getBlock,
    isBlockVisible,
    getBlockContent,
  };
}
