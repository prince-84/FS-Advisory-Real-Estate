'use client';

import React from 'react';
import Link from 'next/link';

interface InsightArticle {
  id: string;
  image: string;
  category: string;
  line1: string;
  line2: string;
}

const articles: InsightArticle[] = [
  {
    id: 'market-outlook',
    image: '/marketoutlook.png',
    category: 'MARKET OUTLOOK',
    line1: 'DUBAI REAL ESTATE',
    line2: 'MARKET OUTLOOK 2024',
  },
  {
    id: 'investment-guide',
    image: '/investment guide.png',
    category: 'INVESTMENT GUIDE',
    line1: 'VILLA VS APARTMENT:',
    line2: 'WHICH IS RIGHT FOR YOU?',
  },
  {
    id: 'buyer-guide',
    image: '/buyer guide.png',
    category: 'BUYER GUIDE',
    line1: 'UNDERSTANDING PAYMENT',
    line2: 'PLANS IN DUBAI',
  },
  {
    id: 'community-spotlight',
    image: '/community spotlight.png',
    category: 'COMMUNITY SPOTLIGHT',
    line1: 'WHY FAMILY LIVING',
    line2: 'COMMUNITIES ARE IN DEMAND',
  },
];

interface InsightsCardsSectionProps {
  content?: {
    items?: Array<{
      id?: string;
      label?: string;
      value?: string;
      image?: string;
      category?: string;
      line1?: string;
      line2?: string;
      link?: string;
    }>;
    images?: Array<{ url: string; alt?: string }>;
  };
}

export default function InsightsCardsSection({ content }: InsightsCardsSectionProps = {}) {
  const displayArticles: InsightArticle[] = content?.items && content.items.length > 0
    ? content.items.map((item, index) => {
        let l1 = item.line1 || '';
        let l2 = item.line2 || '';
        if (!l1 && !l2 && item.value) {
          const parts = item.value.split(':');
          if (parts.length > 1) {
            l1 = parts[0] + ':';
            l2 = parts.slice(1).join(':').trim();
          } else {
            l1 = item.value;
          }
        }
        return {
          id: item.id || `insight-${index}`,
          image: item.image || content?.images?.[index]?.url || '/marketoutlook.png',
          category: (item.category || item.label || 'MARKET INSIGHT').toUpperCase(),
          line1: (l1 || 'DUBAI REAL ESTATE').toUpperCase(),
          line2: (l2 || '').toUpperCase(),
        };
      })
    : articles;

  return (
    <section className="w-full bg-white py-14 lg:py-20 overflow-hidden">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        {/* 4 Cards Grid - Evenly distributed */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 justify-items-center">
          {displayArticles.map((item) => (
            <Link
              key={item.id}
              href="/market-insights"
              className="w-full max-w-[360px] bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer"
            >
              {/* Image Container - Reduced height & proper aspect fit */}
              <div className="relative w-full h-[225px] overflow-hidden bg-[#F9F7F2]">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src={item.image}
                  alt={`${item.line1} ${item.line2}`}
                  className="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-[1.03]"
                />
              </div>

              {/* Text Card Area - Compact height & exactly 2 lines */}
              <div className="w-full p-5 sm:p-6 flex flex-col justify-start space-y-2.5 bg-white">
                {/* Card Heading - Poppins, #171717, Regular */}
                <span className="font-poppins font-normal text-xs sm:text-[12.5px] tracking-[0.14em] text-[#171717] uppercase block">
                  {item.category}
                </span>

                {/* Text - Cinzel, #171717, Regular, Exactly 2 lines */}
                <h3 className="font-cinzel font-normal text-xs sm:text-[13.5px] lg:text-[14.5px] xl:text-[15.5px] text-[#171717] leading-[22px] sm:leading-[24px] lg:leading-[26px] uppercase tracking-normal">
                  <span className="block whitespace-nowrap">{item.line1}</span>
                  <span className="block whitespace-nowrap">{item.line2}</span>
                </h3>
              </div>
            </Link>
          ))}
        </div>

      </div>
    </section>
  );
}
