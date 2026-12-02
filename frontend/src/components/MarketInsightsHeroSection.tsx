'use client';

import React from 'react';
import { ChevronRight } from 'lucide-react';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface MarketInsightsHeroSectionProps {
  onOpenBooking?: () => void;
  content?: any;
}

export default function MarketInsightsHeroSection({
  onOpenBooking,
  content,
}: MarketInsightsHeroSectionProps) {
  const subtitleText = content?.subtitle || 'MARKET INTELLIGENCE';
  const titleText = content?.title || 'INSIGHTS THAT KEEP YOU AHEAD';
  const bodyText = content?.body || 'Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.';
  const imageUrl = content?.images?.[0]?.url || '/marketinsight_hero.png';
  const HeadingTag = detectHeadingTag(content?.title, 'h1');

  return (
    <section className="relative w-full h-[613px] flex items-center overflow-hidden bg-[#F9F7F2] pt-20">
      {/* Background / Right Image Container - Height 613px */}
      <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        {/* Left smooth gradient blend matching reference design */}
        <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />

        {/* Hero Image */}
        {/* eslint-disable-next-html-element-suppression */}
        <img
          src={imageUrl}
          alt={titleText}
          className="w-full h-full object-cover object-center"
        />

        {/* Right Arrow - Chevron */}
        <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
          <ChevronRight size={32} strokeWidth={2} />
        </div>
      </div>

      {/* Content Container */}
      <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-12 lg:py-16">
        <div className="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
          
          {/* Tagline - Poppins Regular #858585 */}
          <div className="space-y-4">
            <span className="inline-block font-poppins font-normal text-xs sm:text-sm lg:text-[15px] tracking-[0.2em] leading-tight text-[#858585] uppercase">
              <FormattedText text={subtitleText} />
            </span>

            {/* Main Headline - Dynamically follows CMS tag */}
            <HeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase">
              <span className="block text-[#1C1B1A]">
                {renderFormattedTitle(titleText, { goldColor: '#C5A47E' })}
              </span>
            </HeadingTag>
          </div>

          {/* Subtle Divider Line */}
          <div className="w-full max-w-md h-[1px] bg-[#E2DBD0] my-6" />

          {/* Paragraph / Body Text - Poppins Light #858585 */}
          <p className="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-[#858585] leading-[1.65] max-w-xl tracking-[0.02em]">
            <FormattedText text={bodyText} />
          </p>

        </div>
      </div>
    </section>
  );
}
