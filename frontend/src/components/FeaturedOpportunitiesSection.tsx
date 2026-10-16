'use client';

import React from 'react';
import Link from 'next/link';
import { ArrowRight } from 'lucide-react';

interface FeaturedOpportunitiesSectionProps {
  onOpenBooking?: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    buttonText?: string;
    buttonUrl?: string;
    items?: Array<{
      label: string;
      subtitle?: string;
      badge?: string;
      score?: string;
      value: string;
      image?: string;
      link?: string;
    }>;
  };
}

export default function FeaturedOpportunitiesSection({ onOpenBooking, content }: FeaturedOpportunitiesSectionProps) {
  const subtitle = content?.subtitle || 'FEATURED OPPORTUNITIES';
  const title = content?.title || 'Curated opportunities for your goals.';
  const btnText = content?.buttonText || 'View All Opportunities';
  const btnUrl = content?.buttonUrl || '/opportunities';

  const defaultOpportunities = [
    {
      id: 'the-valley',
      score: '92',
      image: '/the vally.png',
      title: 'The Valley',
      developer: 'By Emaar',
      badge: 'FAMILY LIVING',
      description: 'A master-planned community designed for modern families.',
    },
    {
      id: 'grand-polo-club',
      score: '89',
      image: '/grndpolo.png',
      title: 'Grand Polo Club & Resort',
      developer: 'By Emaar',
      badge: 'LIFESTYLE',
      description: 'Inspired by equestrian living and crafted for exceptional lifestyles..',
    },
    {
      id: 'dubai-hills-estate',
      score: '87',
      image: '/dubaihill.png',
      title: 'Dubai Hills Estate',
      developer: 'By Emaar',
      badge: 'FAMILY LIVING',
      description: 'Green spaces, great schools and connected living.',
    },
  ];

  const opportunities = content?.items && content.items.length > 0
    ? content.items.map((item, idx) => ({
        id: `opp-${idx}`,
        score: item.score || '90',
        image: item.image || '/the vally.png',
        title: item.label,
        developer: item.subtitle || 'By Emaar',
        badge: item.badge || 'CURATED',
        description: item.value,
      }))
    : defaultOpportunities;

  return (
    <section id="featured-opportunities" className="w-full bg-[#FAF8F5] py-16 lg:py-24 border-t border-[#E8E3DA]">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        {/* Header Title Row */}
        <div className="flex flex-col md:flex-row md:items-end justify-between mb-10 lg:mb-12 gap-6">
          <div className="space-y-2">
            <span className="font-inter text-xs sm:text-sm font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
              {subtitle}
            </span>
            <h2 className="font-playfair text-3xl sm:text-4xl lg:text-[42px] font-medium leading-[1.18] tracking-normal text-[#1C1B1A]">
              {title}
            </h2>
          </div>

          <Link
            href="/opportunities"
            className="font-poppins font-medium text-sm sm:text-base text-[#C5A47E] hover:text-[#B89562] inline-flex items-center gap-2 transition-colors group mb-1"
          >
            <span>View Opportunity</span>
            <ArrowRight className="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" />
          </Link>
        </div>

        {/* 3 Opportunities Grid Cards */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
          {opportunities.map((item) => (
            <div
              key={item.id}
              className="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group cursor-pointer"
            >
              {/* Card Image Container */}
              <div className="relative w-full h-[220px] sm:h-[240px] overflow-hidden">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src={item.image}
                  alt={item.title}
                  className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                />

                {/* Top-Left FS SCORE Overlay Badge */}
                <div className="absolute top-4 left-4 bg-white px-3 py-1.5 rounded-[6px] border border-[#E8E3DA] shadow-sm text-center flex flex-col items-center justify-center min-w-[65px]">
                  <span className="font-poppins font-bold text-xs text-[#1C1B1A] leading-none mb-0.5">
                    {item.score}
                  </span>
                  <span className="font-inter text-[8px] font-semibold text-[#88857F] tracking-wider uppercase leading-none">
                    FS SCORE
                  </span>
                </div>
              </div>

              {/* Card Content Area */}
              <div className="p-6 flex-1 flex flex-col justify-between space-y-4">
                <div className="space-y-3">
                  {/* Title & Badge Row */}
                  <div className="flex items-start justify-between gap-3">
                    <div>
                      <h3 className="font-poppins font-bold text-base sm:text-lg text-[#1C1B1A] leading-tight">
                        {item.title}
                      </h3>
                      <p className="font-poppins text-xs text-[#88857F] font-light mt-0.5">
                        {item.developer}
                      </p>
                    </div>

                    <span className="bg-[#F7F4EE] text-[#BFA16A] text-[9px] font-semibold tracking-wider uppercase px-2.5 py-1 rounded-md border border-[#E8E3DA]/60 shrink-0">
                      {item.badge}
                    </span>
                  </div>

                  {/* Description */}
                  <p className="font-poppins text-xs sm:text-sm font-light text-[#666461] leading-relaxed">
                    {item.description}
                  </p>
                </div>

                {/* Bottom View Opportunity Link */}
                <div className="pt-2 border-t border-gray-100">
                  <Link
                    href="/opportunities"
                    className="font-poppins font-medium text-xs sm:text-sm text-[#C5A47E] group-hover:text-[#B89562] inline-flex items-center gap-1.5 transition-colors"
                  >
                    <span>View Opportunity</span>
                    <ArrowRight className="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" />
                  </Link>
                </div>
              </div>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
