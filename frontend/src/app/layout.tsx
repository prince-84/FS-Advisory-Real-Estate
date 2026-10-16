import type { Metadata } from 'next';
import { Cormorant_Garamond, Plus_Jakarta_Sans, Cinzel, Poppins, Inter, Playfair_Display } from 'next/font/google';
import './globals.css';

const cormorant = Cormorant_Garamond({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-cormorant',
  display: 'swap',
});

const plusJakarta = Plus_Jakarta_Sans({
  subsets: ['latin'],
  weight: ['300', '400', '500', '600', '700'],
  variable: '--font-plus-jakarta',
  display: 'swap',
});

const cinzel = Cinzel({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-cinzel',
  display: 'swap',
});

const poppins = Poppins({
  subsets: ['latin'],
  weight: ['300', '400', '500', '600', '700'],
  variable: '--font-poppins',
  display: 'swap',
});

const inter = Inter({
  subsets: ['latin'],
  weight: ['300', '400', '500', '600', '700'],
  variable: '--font-inter',
  display: 'swap',
});

const playfair = Playfair_Display({
  subsets: ['latin'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-playfair',
  display: 'swap',
});

export async function generateMetadata(): Promise<Metadata> {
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
    title: 'FS Real Estate Advisory | Better Advice. Stronger Decisions.',
    description: 'Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.',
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
  };
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" suppressHydrationWarning className={`${cormorant.variable} ${plusJakarta.variable} ${cinzel.variable} ${poppins.variable} ${inter.variable} ${playfair.variable}`}>
      <body suppressHydrationWarning className="antialiased bg-[#F9F7F2] text-[#1C1B1A]">
        {children}
      </body>
    </html>
  );
}
