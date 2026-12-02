import type { Metadata } from 'next';
import './globals.css';

export async function generateMetadata(): Promise<Metadata> {
  const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'https://panel.fsadvisory.ae';
  let isIndexingEnabled = false; // Default OFF

  const siteUrl = process.env.NEXT_PUBLIC_SITE_URL || 'https://fsadvisory.ae';
  let title = 'FS Real Estate | Premier Luxury Properties & Advisory Dubai';
  let description =
    'Independent luxury real estate advisory and curated property investment opportunities for families and investors across Dubai and the UAE.';
  let keywords =
    'dubai real estate, luxury property, property advisory, dubai villas, penthouses, real estate investment';
  let canonical = siteUrl;

  try {
    const [settingsRes, pageRes] = await Promise.allSettled([
      fetch(`${apiUrl}/api/v1/public/settings`, { next: { revalidate: 30 } }),
      fetch(`${apiUrl}/api/v1/public/pages/home`, { next: { revalidate: 10 } }),
    ]);

    if (settingsRes.status === 'fulfilled' && settingsRes.value.ok) {
      const data = await settingsRes.value.json();
      const val = data?.data?.search_engine_indexing;
      isIndexingEnabled = val === '1' || val === true || val === 'true';
    }

    if (pageRes.status === 'fulfilled' && pageRes.value.ok) {
      const pageJson = await pageRes.value.json();
      const p = pageJson?.data;
      if (p) {
        const metaTitle = p.meta_title || p.metaTitle;
        const metaDesc = p.meta_description || p.metaDescription;
        const metaKw = p.meta_keywords || p.metaKeywords;
        const customCanonical = p.canonical_url || p.canonicalUrl;
        if (metaTitle) title = metaTitle;
        if (metaDesc) description = metaDesc;
        if (metaKw) keywords = metaKw;
        if (customCanonical) canonical = customCanonical;
      }
    }
  } catch {
    // Graceful fallback to default values
  }

  return {
    metadataBase: new URL(siteUrl),
    title,
    description,
    keywords,
    alternates: {
      canonical,
    },
    robots: {
      index: isIndexingEnabled,
      follow: isIndexingEnabled,
      nocache: !isIndexingEnabled,
      googleBot: {
        index: isIndexingEnabled,
        follow: isIndexingEnabled,
        noimageindex: !isIndexingEnabled,
      },
    },
    openGraph: {
      title,
      description,
      url: canonical,
      type: 'website',
    },
    twitter: {
      card: 'summary_large_image',
      title,
      description,
    },
    icons: {
      icon: [
        { url: '/favicon.svg?v=2', type: 'image/svg+xml' },
        { url: '/favicon.ico?v=2' },
      ],
      apple: '/favicon.svg?v=2',
    },
  };
}

import FaqSchema from '@/components/FaqSchema';

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" suppressHydrationWarning>
      <head>
        <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml" />
        <link rel="alternate icon" href="/favicon.ico?v=2" />
        <link rel="apple-touch-icon" href="/favicon.svg?v=2" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link
          href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet"
        />
        <FaqSchema />
      </head>
      <body suppressHydrationWarning className="antialiased bg-[#F9F7F2] text-[#1C1B1A]">
        {children}
      </body>
    </html>
  );
}
