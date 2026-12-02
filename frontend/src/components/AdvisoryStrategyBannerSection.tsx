'use client';

import React from 'react';
import { FormattedText, detectHeadingTag } from '@/utils/formatText';

interface AdvisoryStrategyBannerSectionProps {
  onOpenBooking?: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    buttonText?: string;
    buttonUrl?: string;
    items?: Array<{
      label: string;
      subtitle?: string;
      value?: string;
      icon?: string;
    }>;
  };
}

export default function AdvisoryStrategyBannerSection({
  onOpenBooking,
  content,
}: AdvisoryStrategyBannerSectionProps) {
  const subtitle = content?.subtitle || 'STRATEGY THAT WORKS';
  const headingTitle = content?.title || 'Independent. Objective. Aligned With Your Goals.';
  const btnText = content?.buttonText || 'BOOK STRATEGY SESSION';
  const HeadingTag = detectHeadingTag(content?.title, 'h2');

  const defaultBadges = [
    {
      icon: '/uae market.png',
      titleLine1: 'UAE MARKET',
      titleLine2: 'EXPERTISE',
      subtitle: 'In-depth local insight.',
    },
    {
      icon: '/datadriven.png',
      titleLine1: 'DATA-DRIVEN',
      titleLine2: 'STRATEGY',
      subtitle: 'Clarity in every decision.',
    },
    {
      icon: '/goals.png',
      titleLine1: 'YOUR GOALS,',
      titleLine2: 'OUR FOCUS',
      subtitle: 'Tailored strategies that deliver.',
    },
  ];

  const badges = content?.items && content.items.length > 0
    ? content.items.map((item) => {
        const words = (item.label || '').split(' ');
        const mid = Math.ceil(words.length / 2);
        return {
          icon: item.icon || '/uae market.png',
          titleLine1: words.slice(0, mid).join(' ') || item.label,
          titleLine2: words.slice(mid).join(' '),
          subtitle: item.subtitle || item.value || '',
        };
      })
    : defaultBadges;

  return (
    <section className="w-full bg-white py-20 lg:py-28 overflow-hidden">
      <div className="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        {/* Strategy Banner Card Container */}
        <div className="bg-[#F8F6F2] rounded-[6px] overflow-hidden border border-[#E8E3DA] relative shadow-[0_4px_24px_rgba(0,0,0,0.03)] min-h-[440px] lg:h-[460px] flex items-center">
          
          {/* FS Logo Image (/fs.png) behind the pillar image - S half showing */}
          <div className="absolute right-[22%] sm:right-[26%] lg:right-[28%] top-1/2 -translate-y-1/2 z-[1] h-[80%] lg:h-[90%] w-auto flex items-center justify-center pointer-events-none select-none opacity-20">
            {/* eslint-disable-next-html-element-suppression */}
            <img
              src="/fs.png"
              alt="FS Monogram"
              className="h-full w-auto object-contain brightness-0 opacity-80"
            />
          </div>

          {/* Right Building Image - Layered on top of the FS logo */}
          <div className="absolute right-0 bottom-0 h-full w-[48%] lg:w-[42%] z-[2] pointer-events-none flex items-end justify-end overflow-hidden">
            {/* eslint-disable-next-html-element-suppression */}
            <img
              src="/pillarimg.png"
              alt="FS Advisory Strategy Architecture"
              className="h-full w-auto max-w-none object-contain object-bottom-right"
            />
          </div>

          {/* Left Content Column */}
          <div className="relative z-10 w-full lg:w-[60%] p-8 sm:p-10 lg:p-12 flex flex-col justify-between h-full">
            
            {/* Tagline & Main Headline (Exactly 2 Lines) */}
            <div>
              <span className="inline-block font-inter font-normal text-xs sm:text-[13px] tracking-[0.2em] text-[#BFA16A] uppercase mb-3">
                <FormattedText text={subtitle} />
              </span>
              {/* Main Headline - Dynamically follows CMS tag */}
              <HeadingTag className="font-playfair text-3xl sm:text-4xl lg:text-[42px] xl:text-[44px] font-normal leading-[1.18]">
                {content?.title ? (
                  <FormattedText text={content.title} />
                ) : (
                  <>
                    <span className="block text-[#1C1B1A]">Independent. Objective.</span>
                    <span className="block text-[#BFA16A] mt-1">
                      Aligned With Your Goals.
                    </span>
                  </>
                )}
              </HeadingTag>
            </div>

            {/* 3 Feature Badges in a Horizontal Row */}
            <div className="flex flex-wrap lg:flex-nowrap items-center gap-6 lg:gap-7 mt-7 lg:mt-8">
              {badges.map((badge, index) => (
                <div key={index} className="flex items-center space-x-3 group">
                  {/* Icon Box with #F1EAE1 Color */}
                  <div className="w-11 h-11 rounded-[6px] bg-[#F1EAE1] flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                    {/* eslint-disable-next-html-element-suppression */}
                    <img
                      src={badge.icon}
                      alt={badge.titleLine1}
                      className="w-5 h-5 object-contain"
                    />
                  </div>
                  {/* Badge Text: 2-line title in #BFA16A and subtitle in #858585 */}
                  <div className="flex flex-col text-left">
                    <span className="font-poppins font-bold text-[11px] text-[#BFA16A] uppercase tracking-tight leading-tight">
                      {badge.titleLine1}
                    </span>
                    <span className="font-poppins font-bold text-[11px] text-[#BFA16A] uppercase tracking-tight leading-tight">
                      {badge.titleLine2}
                    </span>
                    <span className="font-poppins font-light text-[10px] text-[#858585] mt-0.5 whitespace-nowrap">
                      {badge.subtitle}
                    </span>
                  </div>
                </div>
              ))}
            </div>

            {/* Action Button */}
            <div className="mt-7 lg:mt-8">
              <button
                onClick={onOpenBooking}
                className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-semibold text-[11px] tracking-[0.16em] uppercase shadow-[0_4px_14px_rgba(184,149,98,0.25)] hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0"
              >
                BOOK STRATEGY SESSION
              </button>
            </div>

          </div>

        </div>

      </div>
    </section>
  );
}
