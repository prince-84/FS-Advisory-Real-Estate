'use client';

import React from 'react';
import { FormattedText } from '@/utils/formatText';

interface WhoWeWorkWithSectionProps {
  content?: {
    title?: string;
    subtitle?: string;
    body?: string;
    items?: Array<{
      label: string;
      value: string;
      icon?: string;
    }>;
  };
}

export default function WhoWeWorkWithSection({ content }: WhoWeWorkWithSectionProps = {}) {
  const sectionTitle = content?.title || 'Who We Work With';

  const defaultClients = [
    {
      title: 'Families',
      icon: '/families.png',
      description: 'Finding The Right Home In The Right Community.',
    },
    {
      title: 'Investors',
      icon: '/investor.png',
      description: 'Building Wealth Through Strategic Real Estate Investments.',
    },
    {
      title: 'Global Clients',
      icon: '/global.png',
      description: 'Cross-Border Advisory With Local Expertise You Can Trust.',
    },
  ];

  const clients = content?.items && content.items.length > 0
    ? content.items.map((item) => ({
        title: item.label,
        icon: item.icon || '/families.png',
        description: item.value,
      }))
    : defaultClients;

  return (
    <section className="w-full min-h-[80vh] flex items-center justify-center bg-[#F8F6F2] py-12 lg:py-16 overflow-hidden">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-12 lg:space-y-16 my-auto">
        
        {/* Section Heading - Playfair Light, Black, line-height 1.64 */}
        <div className="text-center">
          <h2 className="font-playfair font-light text-3xl sm:text-4xl lg:text-[42px] text-[#1C1B1A] leading-[1.64] tracking-normal">
            <FormattedText text={sectionTitle} />
          </h2>
        </div>

        {/* 3 Cards Container */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
          {clients.map((item, index) => (
            <div
              key={index}
              className="bg-white border border-[#E8E3DA]/80 p-8 sm:p-10 lg:p-12 rounded-[6px] flex flex-col items-center text-center h-full hover:shadow-md hover:border-[#BFA16A]/50 transition-all duration-300 group cursor-pointer"
            >
              {/* Gold Logo Box (#BFA16A) */}
              <div className="w-14 h-14 rounded-[6px] bg-[#BFA16A] flex items-center justify-center mb-6 shrink-0 transition-transform duration-300 group-hover:scale-105">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src={item.icon}
                  alt={item.title}
                  className="w-7 h-7 object-contain filter invert brightness-0 [filter:brightness(0)_invert(1)]"
                />
              </div>

              {/* Title */}
              <h3 className="font-poppins font-bold text-lg sm:text-xl text-[#1C1B1A] mb-3">
                <FormattedText text={item.title} />
              </h3>

              {/* Description Content with #858585 Color */}
              <p className="font-poppins font-light text-xs sm:text-sm text-[#858585] leading-relaxed max-w-[260px] mx-auto tracking-[0.02em]">
                <FormattedText text={item.description} />
              </p>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
