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
  metaTitle?: string;
  meta_description?: string;
  metaDescription?: string;
  meta_keywords?: string;
  metaKeywords?: string;
  canonical_url?: string;
  canonicalUrl?: string;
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

  // Dynamically synchronize document SEO tags (Title, Description, Keywords, Canonical, OG, Twitter) from CMS
  useEffect(() => {
    if (!pageData || typeof document === 'undefined') return;

    const metaTitle = pageData.meta_title || pageData.metaTitle;
    const metaDescription = pageData.meta_description || pageData.metaDescription;
    const metaKeywords = pageData.meta_keywords || pageData.metaKeywords;
    const customCanonical = pageData.canonical_url || pageData.canonicalUrl;

    if (metaTitle) {
      document.title = metaTitle;

      // og:title
      let ogTitle = document.querySelector('meta[property="og:title"]');
      if (!ogTitle) {
        ogTitle = document.createElement('meta');
        ogTitle.setAttribute('property', 'og:title');
        document.head.appendChild(ogTitle);
      }
      ogTitle.setAttribute('content', metaTitle);

      // twitter:title
      let twTitle = document.querySelector('meta[name="twitter:title"]');
      if (!twTitle) {
        twTitle = document.createElement('meta');
        twTitle.setAttribute('name', 'twitter:title');
        document.head.appendChild(twTitle);
      }
      twTitle.setAttribute('content', metaTitle);
    }

    if (metaDescription) {
      // meta description
      let metaDesc = document.querySelector('meta[name="description"]');
      if (!metaDesc) {
        metaDesc = document.createElement('meta');
        metaDesc.setAttribute('name', 'description');
        document.head.appendChild(metaDesc);
      }
      metaDesc.setAttribute('content', metaDescription);

      // og:description
      let ogDesc = document.querySelector('meta[property="og:description"]');
      if (!ogDesc) {
        ogDesc = document.createElement('meta');
        ogDesc.setAttribute('property', 'og:description');
        document.head.appendChild(ogDesc);
      }
      ogDesc.setAttribute('content', metaDescription);

      // twitter:description
      let twDesc = document.querySelector('meta[name="twitter:description"]');
      if (!twDesc) {
        twDesc = document.createElement('meta');
        twDesc.setAttribute('name', 'twitter:description');
        document.head.appendChild(twDesc);
      }
      twDesc.setAttribute('content', metaDescription);
    }

    if (metaKeywords) {
      // meta keywords
      let metaKw = document.querySelector('meta[name="keywords"]');
      if (!metaKw) {
        metaKw = document.createElement('meta');
        metaKw.setAttribute('name', 'keywords');
        document.head.appendChild(metaKw);
      }
      metaKw.setAttribute('content', metaKeywords);
    }

    // Synchronize canonical link tag (<link rel="canonical" href="..." />)
    const siteOrigin = typeof window !== 'undefined' ? window.location.origin : 'https://fsadvisory.ae';
    const autoCanonical = `${siteOrigin}${slug === 'home' || slug === '' ? '' : '/' + slug}`;
    const targetCanonical = customCanonical || autoCanonical;

    if (targetCanonical) {
      let canonicalLink = document.querySelector('link[rel="canonical"]');
      if (!canonicalLink) {
        canonicalLink = document.createElement('link');
        canonicalLink.setAttribute('rel', 'canonical');
        document.head.appendChild(canonicalLink);
      }
      canonicalLink.setAttribute('href', targetCanonical);
    }
  }, [pageData, slug]);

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
