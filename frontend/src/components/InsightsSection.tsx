'use client';

import React from 'react';
import { ArrowRight } from 'lucide-react';

interface Insight {
  id: string;
  image: string;
  title: string;
  description: string;
}

const insights: Insight[] = [
  {
    id: 'market-outlook',
    image: '/outlook.png',
    title: 'Market Outlook',
    description: 'dubai real estate market outlook 2024',
  },
  {
    id: 'investment-guide',
    image: '/invest.png',
    title: 'Investment Guide',
    description: 'villa vs apartment: which is right for you?',
  },
  {
    id: 'buyer-guide',
    image: '/buyer.png',
    title: 'Buyer Guide',
    description: 'understanding payment plans in dubai',
  },
  {
    id: 'community-spotlight',
    image: '/spotlight.png',
    title: 'Community Spotlight',
    description: 'why family living communities are in demand',
  },
];

interface InsightsSectionProps {
  onOpenBooking?: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    buttonText?: string;
    items?: Array<{
      label: string;
      value: string;
      image?: string;
      link?: string;
    }>;
  };
}

export default function InsightsSection({ onOpenBooking, content }: InsightsSectionProps) {
  const subtitle = content?.subtitle || 'MARKET INSIGHTS';
  const title = content?.title || 'Intelligence that drives better decisions.';
  const btnText = content?.buttonText || 'EXPLORE ALL INSIGHTS';

  const defaultInsights: Insight[] = [
    {
      id: 'market-outlook',
      image: '/outlook.png',
      title: 'Market Outlook',
      description: 'dubai real estate market outlook 2024',
    },
    {
      id: 'investment-guide',
      image: '/invest.png',
      title: 'Investment Guide',
      description: 'villa vs apartment: which is right for you?',
    },
    {
      id: 'buyer-guide',
      image: '/buyer.png',
      title: 'Buyer Guide',
      description: 'understanding payment plans in dubai',
    },
    {
      id: 'community-spotlight',
      image: '/spotlight.png',
      title: 'Community Spotlight',
      description: 'why family living communities are in demand',
    },
  ];

  const itemsList = content?.items && content.items.length > 0
    ? content.items.map((item, idx) => ({
        id: `ins-${idx}`,
        image: item.image || '/outlook.png',
        title: item.label,
        description: item.value,
      }))
    : defaultInsights;

  return (
    <section id="insights" className="w-full bg-white pt-10 sm:pt-14 pb-8 sm:pb-10 overflow-hidden">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        {/* Top Header Row */}
        <div className="flex flex-col md:flex-row md:items-end justify-between mb-8 lg:mb-10 gap-6">
          <div className="space-y-3">
            <span className="inline-block font-inter font-normal text-base sm:text-lg lg:text-[22px] tracking-[0.09em] leading-[100%] text-[#BFA16A] uppercase">
              {subtitle}
            </span>
            <h2 className="font-playfair text-3xl sm:text-4xl lg:text-[40px] font-medium leading-[106%] tracking-normal text-[#1C1B1A]">
              {title}
            </h2>
          </div>

          <a
            href="#insights"
            onClick={(e) => {
              e.preventDefault();
              if (onOpenBooking) onOpenBooking();
            }}
            className="font-poppins font-medium text-sm sm:text-base text-[#BFA16A] hover:text-[#A58352] inline-flex items-center gap-2 transition-colors group mb-2"
          >
            <span>{btnText}</span>
            <ArrowRight className="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" />
          </a>
        </div>

        {/* 4 Market Insights Grid Cards */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
          {itemsList.map((item) => (
            <div
              key={item.id}
              className="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group"
            >
              {/* Card Image Container */}
              <div className="relative w-full h-[200px] sm:h-[220px] overflow-hidden">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src={item.image}
                  alt={item.title}
                  className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                />
              </div>

              {/* Card Content Area */}
              <div className="p-6 flex-1 flex flex-col justify-start space-y-1.5">
                <h3 className="font-poppins font-semibold text-lg text-[#BFA16A] leading-tight">
                  {item.title}
                </h3>
                <p className="font-poppins text-sm text-[#88857F] font-light leading-relaxed">
                  {item.description}
                </p>
              </div>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
