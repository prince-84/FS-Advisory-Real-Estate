'use client';

import React from 'react';
import Link from 'next/link';
import { ChevronRight } from 'lucide-react';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface ServicesHeroSectionProps {
  onOpenBooking?: () => void;
  content?: {
    title?: string;
    body?: string;
    buttonText?: string;
    secondaryButtonText?: string;
    images?: Array<{ url: string; alt?: string }>;
  };
}

export default function ServicesHeroSection({ onOpenBooking, content }: ServicesHeroSectionProps) {
  const heroImage = content?.images?.[0]?.url || '/servicehero.png';
  const bodyText = content?.body || 'From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.';
  const primaryBtnText = content?.buttonText || 'BOOK STRATEGY SESSION';
  const secondaryBtnText = content?.secondaryButtonText || 'VIEW OUR SERVICES';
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
          src={heroImage}
          alt="Luxury Architecture & Interior"
          className="w-full h-full object-cover object-center"
        />

        {/* Right Arrow */}
        <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
          <ChevronRight size={32} strokeWidth={2} />
        </div>
      </div>

      {/* Content Container */}
      <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-12 lg:py-16">
        <div className="max-w-2xl lg:max-w-[720px] xl:max-w-[760px] space-y-6 lg:space-y-7">
          
          {/* Main Headline - Cinzel Regular */}
          <div>
            <HeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.2] tracking-tight uppercase">
              {content?.title ? (
                renderFormattedTitle(content.title, { goldColor: '#C5A47E' })
              ) : (
                <>
                  <span className="block text-[#1C1B1A]">COMPREHENSIVE</span>
                  <span className="block my-1">
                    <span className="text-[#1C1B1A]">SERVICES, </span>
                    <span className="text-[#C5A47E]">BEYOND</span>
                  </span>
                  <span className="block text-[#1C1B1A]">REAL ESTATE</span>
                </>
              )}
            </HeadingTag>
          </div>

          {/* Subtle Divider Line */}
          <div className="w-full max-w-lg h-[1px] bg-[#E2DBD0] my-5" />

          {/* Paragraph / Body Text */}
          <p className="font-poppins text-xs sm:text-sm lg:text-[15.5px] font-light text-[#858585] leading-[1.7] max-w-2xl tracking-[0.015em]">
            <FormattedText text={bodyText} />
          </p>

          {/* Action Buttons - Poppins Regular, #858585 */}
          <div className="flex flex-wrap items-center gap-6 pt-3 lg:pt-5">
            {/* Left Gold CTA Button */}
            <button
              onClick={onOpenBooking}
              className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-normal text-[11.5px] sm:text-[12px] leading-[100%] tracking-[0.14em] uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 text-center"
            >
              {primaryBtnText}
            </button>

            {/* Right Text Link - Poppins Regular, #858585 */}
            <a
              href="#services-list"
              className="font-poppins font-normal text-[11.5px] sm:text-[12px] tracking-[0.14em] uppercase text-[#858585] hover:text-[#1C1B1A] transition-colors underline-offset-4 hover:underline"
            >
              {secondaryBtnText}
            </a>
          </div>

        </div>
      </div>
    </section>
  );
}
