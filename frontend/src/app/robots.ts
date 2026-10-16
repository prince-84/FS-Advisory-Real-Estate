import type { MetadataRoute } from 'next';

export default async function robots(): Promise<MetadataRoute.Robots> {
  const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';
  let isIndexingEnabled = false; // Default OFF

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
      disallow: isIndexingEnabled ? undefined : '/',
    },
  };
}
