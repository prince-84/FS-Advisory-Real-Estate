'use client';

import React from 'react';
import { FormattedText, detectHeadingTag } from '@/utils/formatText';

interface AboutSectionProps {
  onOpenBooking?: () => void;
  content?: {
    title?: string;
    subtitle?: string;
    body?: string;
    items?: Array<{
      label: string;
      value: string;
      icon?: string;
    }>;
    images?: Array<{
      id?: string;
      url: string;
      alt?: string;
      caption?: string;
    }>;
  };
}

export default function AboutSection({ onOpenBooking, content }: AboutSectionProps = {}) {
  const valuesTitle = content?.title || 'OUR VALUES';
  const marketsTitle = content?.subtitle || 'OUR MARKETS';
  const ValuesHeadingTag = detectHeadingTag(content?.title, 'h2');

  const defaultValues = [
    {
      icon: '/client.png',
      title: 'Client First',
      description: 'Your goals come before everything else.',
    },
    {
      icon: '/integrity.png',
      title: 'Integrity',
      description: 'Independent advice you can trust.',
    },
    {
      icon: '/excellence.png',
      title: 'Excellence',
      description: 'We set high standards in everything we do.',
    },
    {
      icon: '/long term.png',
      title: 'Long-Term Thinking',
      description: 'We build relationships that last.',
    },
  ];

  const values = content?.items && content.items.length > 0
    ? content.items.map((item) => ({
        icon: item.icon || '/client.png',
        title: item.label,
        description: item.value,
      }))
    : defaultValues;

  const defaultMarkets = [
    {
      image: '/dubai.png',
      title: 'Dubai, UAE',
      subtitle: null,
    },
    {
      image: '/karachi.png',
      title: 'Karachi, Pakistan',
      subtitle: null,
    },
    {
      image: '/miami.png',
      title: 'Miami, USA',
      subtitle: '(coming soon)',
    },
  ];

  const markets = content?.images && content.images.length > 0
    ? content.images.map((img) => {
        const rawTitle = img.caption || img.alt || 'Market Location';
        const isComingSoon = rawTitle.toLowerCase().includes('coming soon');
        return {
          image: img.url,
          title: isComingSoon ? rawTitle.replace(/\s*\(coming soon\)/i, '').trim() : rawTitle,
          subtitle: isComingSoon
            ? '(coming soon)'
            : (img.caption && img.alt && img.caption !== img.alt ? img.alt : null),
        };
      })
    : defaultMarkets;

  return (
    <section id="about" className="w-full bg-white py-14 lg:py-20 overflow-hidden">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-16 lg:space-y-20">
        
        {/* OUR VALUES SECTION */}
        <div className="space-y-8 lg:space-y-10">
          <div className="space-y-3">
            <ValuesHeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[36px] font-normal text-[#1C1B1A] uppercase tracking-wider">
              <FormattedText text={valuesTitle} />
            </ValuesHeadingTag>
            {content?.body && (
              <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light max-w-2xl leading-relaxed whitespace-pre-line">
                <FormattedText text={content.body} />
              </p>
            )}
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            {values.map((val, index) => (
              <div
                key={index}
                className="bg-white hover:bg-[#F8F6F2] transition-colors duration-300 border border-[#E8E3DA]/80 p-6 sm:p-7 lg:p-8 rounded-[6px] cursor-pointer flex flex-col justify-start h-full group"
              >
                {/* Small Logo Icon Box with Permanent Color #F5F1E8 */}
                <div className="w-14 h-14 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-6 shrink-0">
                  {/* eslint-disable-next-html-element-suppression */}
                  <img
                    src={val.icon}
                    alt={val.title}
                    className="w-7 h-7 object-contain"
                  />
                </div>

                {/* Title */}
                <h3 className="font-cinzel text-lg sm:text-xl lg:text-[22px] font-medium text-[#BFA16A] mb-2 leading-tight">
                  <FormattedText text={val.title} />
                </h3>

                {/* Description */}
                <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light leading-relaxed">
                  <FormattedText text={val.description} />
                </p>
              </div>
            ))}
          </div>
        </div>

        {/* OUR MARKETS SECTION */}
        <div className="space-y-8 lg:space-y-10">
          <h2 className="font-cinzel text-2xl sm:text-3xl lg:text-[36px] font-normal text-[#1C1B1A] uppercase tracking-wider">
            {marketsTitle}
          </h2>

          <div className={`grid gap-6 lg:gap-8 ${
            markets.length === 3
              ? 'grid-cols-1 md:grid-cols-3'
              : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
          }`}>
            {markets.map((market, index) => (
              <div key={index} className="group cursor-pointer">
                {/* Image Container */}
                <div className="w-full h-[240px] sm:h-[270px] lg:h-[300px] rounded-[6px] overflow-hidden mb-4 shadow-sm border border-[#E8E3DA]/60 bg-[#F9F7F2]">
                  {/* eslint-disable-next-html-element-suppression */}
                  <img
                    src={market.image}
                    alt={market.title}
                    className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                  />
                </div>

                {/* Label & Subtitle */}
                <div>
                  <h3 className="font-poppins text-base sm:text-lg font-medium text-[#1C1B1A]">
                    {market.title}
                  </h3>
                  {market.subtitle && (
                    <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light mt-0.5">
                      {market.subtitle}
                    </p>
                  )}
                </div>
              </div>
            ))}
          </div>
        </div>

      </div>
    </section>
  );
}
