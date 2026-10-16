import type { MetadataRoute } from 'next';

// CMS Admin Portal must ALWAYS remain unindexed by search engines
export default function robots(): MetadataRoute.Robots {
  return {
    rules: {
      userAgent: '*',
      disallow: '/',
    },
  };
}
