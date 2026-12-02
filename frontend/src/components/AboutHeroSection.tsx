'use client';

import React from 'react';
import { ChevronRight } from 'lucide-react';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface AboutHeroSectionProps {
  onOpenBooking?: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    body?: string;
    buttonText?: string;
    buttonUrl?: string;
    imageUrl?: string;
    images?: Array<{ url: string; alt?: string; caption?: string }>;
  };
}

export default function AboutHeroSection({ onOpenBooking, content }: AboutHeroSectionProps) {
  const subtitle = content?.subtitle || 'ABOUT FS ADVISORY';
  const bodyText = content?.body || 'FS Advisory was founded on a simple belief — that real estate decisions are too important to be based on sales pressure or incomplete information.\n\nWe are here to guide families and investors to build wealth and a better life through property.';
  const btnText = content?.buttonText || 'READ MORE';
  const btnUrl = content?.buttonUrl;
  const heroImg = content?.images?.[0]?.url || (content as any)?.imageUrl || '/about_hero.png';
  const heroAlt = content?.images?.[0]?.alt || content?.images?.[0]?.caption || 'FS Advisory Office Reception';
  const HeadingTag = detectHeadingTag(content?.title, 'h1');

  const handleButtonClick = (e: React.MouseEvent) => {
    if (!btnUrl || btnUrl === '#book' || btnUrl === '/book') {
      e.preventDefault();
      onOpenBooking?.();
    } else if (btnUrl.startsWith('#')) {
      e.preventDefault();
      const el = document.querySelector(btnUrl);
      if (el) {
        el.scrollIntoView({ behavior: 'smooth' });
      }
    }
  };

  return (
    <section className="relative w-full min-h-screen flex items-center overflow-hidden bg-[#F9F7F2] pt-20">
      {/* Background / Right Image Container - Full top to bottom height and flush right edge */}
      <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        {/* Left smooth gradient blend matching reference design */}
        <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
        
        {/* Hero Image */}
        {/* eslint-disable-next-html-element-suppression */}
        <img
          src={heroImg}
          alt={heroAlt}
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
            <span className="inline-block font-inter text-xs sm:text-sm lg:text-base font-normal tracking-[0.2em] leading-tight text-[#BFA16A] uppercase">
              <FormattedText text={subtitle} />
            </span>
            
            {/* Main Headline - Dynamically follows CMS tag */}
            <HeadingTag className="font-cinzel text-2xl sm:text-3xl lg:text-[42px] font-normal leading-[1.25] tracking-tight uppercase">
              {content?.title ? (
                renderFormattedTitle(content.title, { goldColor: '#C5A47E' })
              ) : (
                <>
                  <span className="block text-[#1C1B1A] whitespace-nowrap">WE EXIST TO BRING CLARITY,</span>
                  <span className="block text-[#1C1B1A] my-1 whitespace-nowrap">
                    INTEGRITY AND STRATEGY TO
                  </span>
                  <span className="block text-[#C5A47E] whitespace-nowrap">REAL ESTATE DECISIONS.</span>
                </>
              )}
            </HeadingTag>
          </div>

          {/* Divider Line between Heading & Content */}
          <div className="w-full max-w-xl h-[1px] bg-[#858585]" />

          {/* Paragraph / Body Text */}
          <div className="font-poppins text-xs sm:text-sm lg:text-[14.5px] font-light text-[#666461] leading-[1.65] max-w-xl tracking-[0.015em]">
            <FormattedText text={bodyText} />
          </div>

          {/* Action Buttons */}
          <div className="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
            {btnUrl && btnUrl !== '#book' && btnUrl !== '/book' && !btnUrl.startsWith('#') ? (
              <a
                href={btnUrl}
                className="px-7 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-normal text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 text-center inline-block"
              >
                {btnText}
              </a>
            ) : (
              <button
                onClick={handleButtonClick}
                className="px-7 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-normal text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 text-center"
              >
                {btnText}
              </button>
            )}
          </div>

        </div>
      </div>
    </section>
  );
}
