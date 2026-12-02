import type { MetadataRoute } from 'next';

interface ApiPage {
  slug: string;
  status?: string;
  updated_at?: string;
}

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const siteUrl = process.env.NEXT_PUBLIC_SITE_URL || 'https://fsadvisory.ae';
  const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'https://panel.fsadvisory.ae';

  // 1. Core static and legal pages with established priorities
  const staticRoutes: MetadataRoute.Sitemap = [
    {
      url: `${siteUrl}`,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 1.0,
    },
    {
      url: `${siteUrl}/about`,
      lastModified: new Date(),
      changeFrequency: 'weekly',
      priority: 0.8,
    },
    {
      url: `${siteUrl}/advisory`,
      lastModified: new Date(),
      changeFrequency: 'weekly',
      priority: 0.9,
    },
    {
      url: `${siteUrl}/opportunities`,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 0.9,
    },
    {
      url: `${siteUrl}/services`,
      lastModified: new Date(),
      changeFrequency: 'weekly',
      priority: 0.8,
    },
    {
      url: `${siteUrl}/insights`,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 0.8,
    },
    {
      url: `${siteUrl}/market-insights`,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 0.8,
    },
    {
      url: `${siteUrl}/contact`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.8,
    },
    {
      url: `${siteUrl}/kyc`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.7,
    },
    {
      url: `${siteUrl}/privacy-policy`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.5,
    },
    {
      url: `${siteUrl}/terms-conditions`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.5,
    },
    {
      url: `${siteUrl}/disclaimer`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.5,
    },
    {
      url: `${siteUrl}/cookie-policy`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.5,
    },
  ];

  // 2. Dynamically fetch CMS published pages to include in sitemap
  try {
    const res = await fetch(`${apiUrl}/api/v1/public/pages`, {
      next: { revalidate: 60 },
    });

    if (res.ok) {
      const json = await res.json();
      const pages: ApiPage[] = json?.data || [];

      const existingUrls = new Set(staticRoutes.map((r) => r.url.toLowerCase()));

      for (const p of pages) {
        if (!p.slug || p.status === 'Draft') continue;
        const pageSlug = p.slug.trim().toLowerCase();
        const pageUrl = pageSlug === 'home' ? `${siteUrl}` : `${siteUrl}/${pageSlug}`;

        if (!existingUrls.has(pageUrl.toLowerCase())) {
          existingUrls.add(pageUrl.toLowerCase());
          staticRoutes.push({
            url: pageUrl,
            lastModified: p.updated_at ? new Date(p.updated_at) : new Date(),
            changeFrequency: 'weekly',
            priority: 0.7,
          });
        }
      }
    }
  } catch (err) {
    console.warn('Could not fetch dynamic CMS pages for sitemap:', err);
  }

  return staticRoutes;
}
