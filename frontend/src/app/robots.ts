import type { MetadataRoute } from 'next';

export default async function robots(): Promise<MetadataRoute.Robots> {
  const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'https://panel.fsadvisory.ae';
  const siteUrl = process.env.NEXT_PUBLIC_SITE_URL || 'https://fsadvisory.ae';
  let isIndexingEnabled = false; // Default OFF until enabled in CMS Settings

  try {
    const res = await fetch(`${apiUrl}/api/v1/public/settings`, {
      next: { revalidate: 30 },
    });
    if (res.ok) {
      const data = await res.json();
      const val = data?.data?.search_engine_indexing;
      isIndexingEnabled = val === '1' || val === true || val === 'true';
    }
  } catch {
    isIndexingEnabled = false;
  }

  return {
    rules: {
      userAgent: '*',
      allow: isIndexingEnabled ? '/' : undefined,
      disallow: isIndexingEnabled ? ['/admin/', '/admin', '/thank-you', '/kyc-form', '/api/', '/_next/'] : '/',
    },
    sitemap: `${siteUrl}/sitemap.xml`,
  };
}
