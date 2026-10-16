'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import MarketInsightsHeroSection from '@/components/MarketInsightsHeroSection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

interface MarketCardItem {
  id: string;
  category: string;
  isGoldBadge?: boolean;
  image: string;
  date: string;
  title: string;
  excerpt: string;
}

const cardsData: MarketCardItem[] = [
  {
    id: 'market-outlook-2026',
    category: 'MARKET OUTLOOK',
    image: '/marketoutlook2.png',
    date: 'JAN 10, 2026',
    title: 'DUBAI REAL ESTATE MARKET OUTLOOK 2026',
    excerpt: 'Key trends, price movements and what investors should watch this year.',
  },
  {
    id: 'villa-vs-apartment',
    category: 'BUYER GUIDES',
    isGoldBadge: true,
    image: '/buyersguide2.png',
    date: 'JAN 28, 2026',
    title: 'VILLA VS APARTMENT: WHICH IS RIGHT FOR YOU?',
    excerpt: 'A complete comparison to help you make the right choice for your lifestyle.',
  },
  {
    id: 'payment-plans-dubai',
    category: 'INVESTMENT GUIDES',
    image: '/investment guide.png',
    date: 'DEC 15, 2026',
    title: 'UNDERSTANDING PAYMENT PLANS IN DUBAI',
    excerpt: 'Types of payment plans and how to choose wisely for your investment.',
  },
  {
    id: 'family-living-communities',
    category: 'COMMUNITY INSIGHT',
    image: '/community spotlight.png',
    date: 'JAN 10, 2026',
    title: 'WHY FAMILY LIVING COMMUNITIES ARE IN DEMAND',
    excerpt: 'What makes these communities ideal for the future of family life.',
  },
];

export default function MarketInsightsPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const [activeFilter, setActiveFilter] = useState('VIEW ALL INSIGHTS');
  const { getBlock, isBlockVisible } = useCmsPage('market-insights');

  const heroBlock = getBlock('MarketInsightsHeroSection') || getBlock('mkt-hero');
  const gridBlock = getBlock('MarketInsightsGridSection') || getBlock('mkt-grid');

  const filterTabs = [
    'VIEW ALL INSIGHTS',
    'MARKET OUTLOOK',
    'INVESTMENT GUIDES',
    'BUYER GUIDES',
    'COMMUNITY INSIGHTS',
    'LEGAL & TAX',
  ];

  const displayCards: MarketCardItem[] = gridBlock?.content?.items && gridBlock.content.items.length > 0
    ? gridBlock.content.items.map((item: any, idx: number) => ({
        id: item.id || `mkt-card-${idx}`,
        category: (item.badge || item.category || 'MARKET OUTLOOK').toUpperCase(),
        isGoldBadge: item.isGoldBadge || item.badge === 'BUYER GUIDES',
        image: item.image || '/marketoutlook2.png',
        date: item.subtitle || item.date || 'JAN 10, 2026',
        title: (item.label || item.title || '').toUpperCase(),
        excerpt: item.value || item.excerpt || '',
      }))
    : cardsData;

  const filteredCards = displayCards.filter((card) => {
    if (activeFilter === 'VIEW ALL INSIGHTS') return true;
    if (activeFilter === 'COMMUNITY INSIGHTS' && card.category === 'COMMUNITY INSIGHT') return true;
    return card.category === activeFilter;
  });

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white flex flex-col justify-between">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Market Insights Hero Section (Height 613px) */}
      {isBlockVisible(heroBlock) && (
        <MarketInsightsHeroSection onOpenBooking={() => setIsBookingOpen(true)} content={heroBlock?.content} />
      )}

      {/* Main Section with Filter Box & Cards Grid */}
      {isBlockVisible(gridBlock) && (
        <section className="w-full bg-white py-14 lg:py-20">
          <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
          
          {/* Filter Buttons Container Box */}
          <div className="bg-[#FAF8F5] border border-[#E7E7E7] rounded-[6px] p-6 sm:p-8 mb-12">
            <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
              {filterTabs.map((tab) => (
                <button
                  key={tab}
                  onClick={() => setActiveFilter(tab)}
                  className="px-4 py-3 rounded-[6px] font-inter font-medium text-xs tracking-wider uppercase transition-all duration-200 cursor-pointer text-center whitespace-nowrap bg-white border border-[#E7E7E7] text-[#1C1B1A] hover:bg-[#BFA16A] hover:text-white hover:border-[#BFA16A]"
                >
                  {tab}
                </button>
              ))}
            </div>
          </div>

          {/* 4 Cards Grid - Hover color #FFFCF6 */}
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
            {filteredCards.map((item) => (
              <div
                key={item.id}
                onClick={() => setIsBookingOpen(true)}
                className="bg-white border border-[#E7E7E7] rounded-[6px] overflow-hidden flex flex-col justify-between transition-all duration-300 hover:bg-[#FFFCF6] hover:border-[#D4BA8C] hover:shadow-md group cursor-pointer"
              >
                <div>
                  {/* Image Container with Top-Left Badge */}
                  <div className="relative w-full h-[240px] sm:h-[260px] overflow-hidden bg-[#F9F7F2]">
                    {/* Category Badge top-left: White by default, #BFA16A on card hover */}
                    <div
                      className="absolute top-4 left-4 z-10 font-poppins font-normal text-[11px] tracking-wider uppercase px-3 py-1.5 rounded-[4px] shadow-sm bg-white/95 text-[#1C1B1A] group-hover:bg-[#BFA16A] group-hover:text-white transition-colors duration-300"
                    >
                      {item.category}
                    </div>

                    {/* eslint-disable-next-html-element-suppression */}
                    <img
                      src={item.image}
                      alt={item.title}
                      className="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-[1.03]"
                    />
                  </div>

                  {/* Card Content Area */}
                  <div className="p-6 sm:p-7 space-y-3">
                    {/* Date */}
                    <span className="font-poppins font-normal text-xs text-[#858585] tracking-wider block uppercase">
                      {item.date}
                    </span>

                    {/* Title - Cinzel Regular */}
                    <h3 className="font-cinzel font-normal text-base sm:text-lg text-[#1C1B1A] leading-snug uppercase group-hover:text-[#BFA16A] transition-colors">
                      {item.title}
                    </h3>

                    {/* Excerpt - Poppins Light */}
                    <p className="font-poppins font-light text-xs sm:text-[13px] text-[#858585] leading-relaxed">
                      {item.excerpt}
                    </p>
                  </div>
                </div>

                {/* Read More Link */}
                <div className="px-6 sm:px-7 pb-6 pt-2 mt-auto">
                  <span className="font-inter font-bold text-xs tracking-widest text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-1 uppercase">
                    READ MORE &gt;
                  </span>
                </div>
              </div>
            ))}
          </div>

        </div>
      </section>
      )}

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}
