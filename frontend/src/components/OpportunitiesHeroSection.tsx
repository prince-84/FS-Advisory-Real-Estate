'use client';

import React from 'react';
import { ChevronRight } from 'lucide-react';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface OpportunitiesHeroSectionProps {
  onOpenBooking?: () => void;
  content?: any;
}

export default function OpportunitiesHeroSection({ onOpenBooking, content }: OpportunitiesHeroSectionProps) {
  const scrollToOpportunities = () => {
    const section = document.getElementById('opportunities');
    if (section) {
      section.scrollIntoView({ behavior: 'smooth' });
    } else if (onOpenBooking) {
      onOpenBooking();
    }
  };

  const titleText = content?.title || 'CURATED REAL ESTATE';
  const subtitleText = content?.subtitle || 'OPPORTUNITIES';
  const bodyText = content?.body || 'Every opportunity is evaluated through our proprietary framework to ensure it aligns with your goals for lifestyle and value';
  const buttonText = content?.buttonText || 'EXPLORE OPPORTUNITIES';
  const imageUrl = content?.images?.[0]?.url || '/opportunityhero.png';
  const HeadingTag = detectHeadingTag(content?.title, 'h1');

  return (
    <section className="relative w-full h-[600px] flex items-center overflow-hidden bg-[#F9F7F2] pt-20">
      {/* Background / Right Image Container - Full top to bottom height and flush right edge */}
      <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        {/* Left smooth gradient blend matching reference design */}
        <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
        
        {/* Hero Image */}
        {/* eslint-disable-next-html-element-suppression */}
        <img
          src={imageUrl}
          alt={titleText}
          className="w-full h-full object-cover object-top"
        />

        {/* Right Arrow */}
        <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
          <ChevronRight size={32} strokeWidth={2} />
        </div>
      </div>

      {/* Content Container */}
      <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-4 lg:py-6">
        <div className="max-w-xl lg:max-w-2xl space-y-4 lg:space-y-5">
          
          {/* Main Headline */}
          <div className="space-y-1">
            <HeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.15] tracking-normal uppercase">
              <span className="block font-normal">{renderFormattedTitle(titleText, { goldColor: '#BFA16A' })}</span>
              <span className="block text-[#BFA16A] font-normal mt-1">
                <FormattedText text={subtitleText} />
              </span>
            </HeadingTag>
          </div>

          {/* Thin Separator Line */}
          <div className="w-full max-w-xl h-[1px] bg-[#E2DBD0] my-5 lg:my-6" />

          {/* Paragraph / Description Text */}
          <p className="font-poppins text-sm sm:text-base lg:text-[16px] text-[#666461] font-light leading-relaxed max-w-xl tracking-[0.01em]">
            <FormattedText text={bodyText} />
          </p>

          {/* Action Button */}
          <div className="pt-2 lg:pt-3">
            <button
              onClick={scrollToOpportunities}
              className="px-7 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-normal text-[13px] sm:text-[14px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0"
            >
              {buttonText}
            </button>
          </div>

        </div>
      </div>
    </section>
  );
}
