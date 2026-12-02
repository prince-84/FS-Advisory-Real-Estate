'use client';

import React from 'react';
import Link from 'next/link';
import { ChevronRight } from 'lucide-react';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface InsightsHeroSectionProps {
  onOpenBooking?: () => void;
  content?: any;
}

export default function InsightsHeroSection({ onOpenBooking, content }: InsightsHeroSectionProps) {
  const subtitleText = content?.subtitle || 'MARKET INSIGHTS';
  const titleText = content?.title || 'INTELLIGENCE THAT DRIVES BETTER DECISIONS.';
  const bodyText = content?.body || 'Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.';
  const buttonText = content?.buttonText || 'EXPLORE ALL INSIGHTS';
  const buttonUrl = content?.buttonUrl || '/market-insights';
  const imageUrl = content?.images?.[0]?.url || '/insight_hero.png';
  const HeadingTag = detectHeadingTag(content?.title, 'h1');

  return (
    <section className="relative w-full h-[613px] flex items-center overflow-hidden bg-[#F9F7F2] pt-20">
      {/* Background / Right Image Container - Full top to bottom height and flush right edge */}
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

        {/* Right Arrow - Icon only */}
        <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
          <ChevronRight size={32} strokeWidth={2} />
        </div>
      </div>

      {/* Content Container */}
      <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-12 lg:py-16">
        <div className="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
          
          {/* Top Sub-header / Over-title - Poppins Regular #858585 */}
          <div className="space-y-4">
            <span className="inline-block font-poppins font-normal text-xs sm:text-sm lg:text-[15px] tracking-[0.2em] leading-tight text-[#858585] uppercase">
              <FormattedText text={subtitleText} />
            </span>
            
            {/* Main Headline - Dynamically follows CMS tag */}
            <HeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase text-[#1C1B1A]">
              {renderFormattedTitle(titleText, { goldColor: '#C5A47E' })}
            </HeadingTag>
          </div>

          {/* Subtle Divider Line */}
          <div className="w-full max-w-md h-[1px] bg-[#E2DBD0] my-6" />

          {/* Paragraph / Body Text */}
          <p className="font-poppins text-xs sm:text-sm lg:text-[15px] font-light text-[#858585] leading-[1.65] max-w-xl tracking-[0.02em]">
            <FormattedText text={bodyText} />
          </p>

          {/* Action Button */}
          <div className="pt-4 lg:pt-6">
            <Link
              href={buttonUrl}
              className="inline-block px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-[#FFFFFF] font-poppins font-normal text-[12px] sm:text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 text-center"
            >
              {buttonText}
            </Link>
          </div>

        </div>
      </div>
    </section>
  );
}
