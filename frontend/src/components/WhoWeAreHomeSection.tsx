'use client';

import React from 'react';
import Link from 'next/link';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface WhoWeAreHomeSectionProps {
  content?: {
    subtitle?: string;
    title?: string;
    body?: string;
    buttonText?: string;
    buttonUrl?: string;
    items?: Array<{ label: string; value: string; icon?: string }>;
    images?: Array<{ url: string; alt?: string }>;
  };
}

export default function WhoWeAreHomeSection({ content }: WhoWeAreHomeSectionProps) {
  const subtitle = content?.subtitle || 'WHO WE ARE';
  const bodyText = content?.body || 'Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.';
  const btnText = content?.buttonText || 'LEARN MORE ABOUT US';
  const btnUrl = content?.buttonUrl || '/about';
  const imageSrc = content?.images?.[0]?.url || '/whoweare.png';
  const HeadingTag = detectHeadingTag(content?.title, 'h2');

  const features = content?.items && content.items.length > 0
    ? content.items.map((item) => ({
        icon: item.icon || '/g.png',
        title: item.label,
        line1: item.value,
        line2: '',
      }))
    : [
        {
          icon: '/g.png',
          title: 'Goal-Focused',
          line1: 'Solutions aligned with your vision',
          line2: '',
        },
        {
          icon: '/mar.png',
          title: 'Market Insight',
          line1: 'Data-driven analysis for confident decisions',
          line2: '',
        },
        {
          icon: '/ind.png',
          title: 'Independent advice',
          line1: 'Unbiased guidance that protects your Intersets.',
          line2: '',
        },
      ];

  return (
    <section className="w-full bg-white py-12 lg:py-20 overflow-hidden">
      <div className="w-full flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-8">
        
        {/* Left Text & Features Content Area */}
        <div className="w-full lg:w-[55%] xl:w-[52%] pl-8 sm:pl-12 lg:pl-16 xl:pl-20 2xl:pl-[max(5rem,calc((100vw-1440px)/2+5rem))] pr-6 lg:pr-8 space-y-6 sm:space-y-8">
          
          {/* Tagline - Font Inter */}
          <span className="font-inter text-base sm:text-lg lg:text-[20px] font-semibold tracking-[0.2em] text-[#C5A47E] uppercase block">
            <FormattedText text={subtitle} />
          </span>

          {/* Main Heading - Dynamically follows CMS tag (h1, h2, h3, etc.) */}
          <HeadingTag className="font-playfair text-2xl sm:text-3xl lg:text-[40px] font-medium leading-[1.18] tracking-normal">
            {content?.title ? (
              renderFormattedTitle(content.title, { goldColor: '#C5A47E' })
            ) : (
              <>
                <span className="block text-[#1C1B1A]">We don't sell properties.</span>
                <span className="block text-[#C5A47E] mt-1">We build strategies.</span>
              </>
            )}
          </HeadingTag>

          {/* Paragraph / Content - Font Poppins */}
          <p className="font-poppins text-sm sm:text-base lg:text-[16px] font-light text-[#666461] leading-relaxed max-w-2xl">
            <FormattedText text={bodyText} />
          </p>

          {/* 3 Features Row - Font Poppins */}
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-5 lg:gap-6 pt-2 pb-2">
            {features.map((item, idx) => (
              <div key={idx} className="space-y-1.5">
                <div className="flex items-center gap-2">
                  {/* eslint-disable-next-html-element-suppression */}
                  <img
                    src={item.icon}
                    alt={item.title}
                    className="w-5 h-5 sm:w-6 sm:h-6 object-contain shrink-0"
                  />
                  <h3 className="font-poppins font-semibold text-sm sm:text-base lg:text-[15px] xl:text-[16px] text-[#1C1B1A] leading-tight whitespace-nowrap">
                    {item.title}
                  </h3>
                </div>
                <p className="font-poppins text-xs sm:text-[13px] lg:text-[14px] font-light text-[#88857F] leading-snug">
                  <span className="block">{item.line1}</span>
                  {item.line2 && <span className="block">{item.line2}</span>}
                </p>
              </div>
            ))}
          </div>

          {/* Learn More Button - Font Poppins */}
          <div className="pt-2">
            <Link
              href={btnUrl}
              className="inline-block px-7 py-3.5 rounded-lg bg-[#C5A47E] hover:bg-[#B89562] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0"
            >
              {btnText}
            </Link>
          </div>

        </div>

        {/* Right Image Container - Flush to Right Edge with Reduced Radius */}
        <div className="w-full lg:w-[45%] xl:w-[48%] h-[360px] sm:h-[440px] lg:h-[500px] xl:h-[520px] rounded-lg lg:rounded-r-none lg:rounded-l-xl overflow-hidden shadow-md border-y border-l border-[#E8E3DA]/80 shrink-0">
          {/* eslint-disable-next-html-element-suppression */}
          <img
            src={imageSrc}
            alt="Who We Are"
            className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
          />
        </div>

      </div>
    </section>
  );
}
