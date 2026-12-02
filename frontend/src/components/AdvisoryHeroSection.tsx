'use client';

import React from 'react';
import Link from 'next/link';
import { ChevronRight } from 'lucide-react';
import { FormattedText, renderFormattedTitle, detectHeadingTag } from '@/utils/formatText';

interface AdvisoryHeroSectionProps {
  onOpenBooking?: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    body?: string;
    buttonText?: string;
    secondaryButtonText?: string;
    images?: Array<{ url: string; alt?: string }>;
  };
}

export default function AdvisoryHeroSection({ onOpenBooking, content }: AdvisoryHeroSectionProps) {
  const subtitleText = content?.subtitle || 'APPROACH';
  const titleText = content?.title || 'OUR ADVISORY';
  const bodyText = content?.body || 'We follow a disciplined advisory framework to help you make confident real estate decisions.';
  const btn1Text = content?.buttonText || 'BOOK CONSULTATION';
  const btn2Text = content?.secondaryButtonText || 'EXPLORE OPPORTUNITIES';
  const heroImg = content?.images?.[0]?.url || '/advisoryhero.png';
  const HeadingTag = detectHeadingTag(content?.title, 'h1');
  return (
    <section className="relative w-full min-h-screen flex items-center overflow-hidden bg-[#F9F7F2] pt-20">
      {/* Right Background / Image Container */}
      <div className="absolute inset-y-0 right-0 w-full lg:w-[56%] xl:w-[60%] z-0 h-full">
        {/* Smooth gradient transition matching reference design */}
        <div className="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-[#F9F7F2] via-[#F9F7F2]/50 to-transparent w-full lg:w-1/2" />
        
        {/* Hero Image */}
        {/* eslint-disable-next-html-element-suppression */}
        <img
          src={heroImg}
          alt="FS Real Estate Advisory Approach"
          className="w-full h-full object-cover object-center"
        />

        {/* Right Slider Arrow */}
        <div className="absolute right-4 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-20 text-white/90 hover:text-white transition-all cursor-pointer drop-shadow-lg hover:scale-110">
          <ChevronRight size={32} strokeWidth={2} />
        </div>
      </div>

      {/* Content Container */}
      <div className="relative z-10 w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 py-12 lg:py-16">
        <div className="max-w-xl lg:max-w-2xl space-y-6 lg:space-y-7">
          
          {/* Main Headline - Dynamically follows CMS tag */}
          <div className="space-y-1">
            <HeadingTag className="font-cinzel text-3xl sm:text-4xl lg:text-[42px] font-normal text-[#1C1B1A] leading-[1.15] tracking-normal uppercase">
              <span className="block font-normal">{renderFormattedTitle(titleText, { goldColor: '#BFA16A' })}</span>
              {subtitleText && (
                <span className="block text-[#BFA16A] font-normal mt-1">
                  <FormattedText text={subtitleText} />
                </span>
              )}
            </HeadingTag>
          </div>

          {/* Thin Separator Line */}
          <div className="w-full max-w-xl border-b border-[#E8E3DA]/80 my-4" />

          {/* Subtitle / Description Paragraph */}
          <p className="font-poppins text-sm sm:text-base lg:text-[15px] text-[#666461] font-light leading-relaxed max-w-xl tracking-[0.01em]">
            <FormattedText text={bodyText} />
          </p>

          {/* Action Buttons */}
          <div className="flex flex-wrap items-center gap-4 pt-4 lg:pt-6">
            <button
              onClick={onOpenBooking}
              className="px-7 py-3.5 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-normal text-[13px] leading-[100%] tracking-wider uppercase shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0"
            >
              {btn1Text}
            </button>

            <Link
              href="/opportunities"
              className="px-7 py-3.5 rounded-[6px] bg-white border border-[#E8E3DA] hover:border-[#B89562] text-[#1C1B1A] hover:text-[#B89562] font-poppins font-normal text-[13px] leading-[100%] tracking-wider uppercase shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5"
            >
              {btn2Text}
            </Link>
          </div>

        </div>
      </div>
    </section>
  );
}
