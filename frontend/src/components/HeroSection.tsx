'use client';

import React from 'react';
import { ChevronRight } from 'lucide-react';
import { renderFormattedTitle, FormattedText, detectHeadingTag } from '@/utils/formatText';

interface HeroSectionProps {
  onOpenBooking: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    body?: string;
    buttonText?: string;
    secondaryButtonText?: string;
    images?: Array<{ url: string; alt?: string }>;
  };
}

export default function HeroSection({ onOpenBooking, content }: HeroSectionProps) {
  const subtitle = content?.subtitle || 'ADVISORY FIRST. ALWAYS.';
  const body = content?.body || 'Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.';
  const buttonText = content?.buttonText || 'BOOK CONSULTATION';
  const secondaryButtonText = content?.secondaryButtonText || 'EXPLORE OPPORTUNITIES';
  const heroImage = content?.images?.[0]?.url || '/home_hero.png';
  const HeadingTag = detectHeadingTag(content?.title, 'h1');

  return (
    <section id="home" className="relative w-full min-h-screen flex items-center overflow-hidden bg-[#F9F7F2] pt-20">
      {/* Background / Right Image Container - Full top to bottom height and flush right edge */}
      <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        {/* Left smooth gradient blend matching reference design */}
        <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
        
        {/* Hero Image */}
        {/* eslint-disable-next-html-element-suppression */}
        <img
          src={heroImage}
          alt="Luxury Villa Showcase"
          className="w-full h-full object-cover object-center"
        />

        {/* Right Arrow - Icon only, no white circle */}
        <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
          <ChevronRight size={32} strokeWidth={2} />
        </div>
      </div>

      {/* Content Container */}
      <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-12 lg:py-16">
        <div className="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
          
          {/* Top Sub-header / Over-title */}
          <div className="space-y-4">
            <span className="inline-block font-inter text-xs sm:text-sm lg:text-base font-normal tracking-[0.2em] leading-tight text-[#171717] uppercase">
              <FormattedText text={subtitle} />
            </span>
            
            {/* Main Headline - Dynamically follows CMS tag (h1, h2, h3, etc.) */}
            <HeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.2] tracking-normal">
              {content?.title ? (
                renderFormattedTitle(content.title, { goldColor: '#B89562' })
              ) : (
                <>
                  <span className="block font-normal">BETTER ADVICE.</span>
                  <span className="block text-[#B89562] font-normal my-1">
                    STRONGER DECISIONS.
                  </span>
                  <span className="block font-normal">LASTING VALUE.</span>
                </>
              )}
            </HeadingTag>
          </div>

          {/* Subtle Divider Line */}
          <div className="w-full max-w-md h-[1px] bg-[#E2DBD0] my-6" />

          {/* Paragraph / Body Text */}
          <p className="font-poppins text-sm sm:text-base lg:text-[16px] font-light text-[#666461] leading-[1.6] max-w-xl tracking-[0.03em]">
            <FormattedText text={body} />
          </p>

          {/* Action Buttons */}
          <div className="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
            <button
              onClick={onOpenBooking}
              className="px-7 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-normal text-[14px] leading-[100%] tracking-normal uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0"
            >
              {buttonText}
            </button>

            <a
              href="#opportunities"
              className="px-7 py-3.5 rounded-md bg-white border border-[#DDD6CB] hover:border-[#B89562] text-[#2C2926] hover:text-[#B89562] font-poppins font-normal text-[14px] leading-[100%] tracking-normal uppercase shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5"
            >
              {secondaryButtonText}
            </a>
          </div>

        </div>
      </div>
    </section>
  );
}

