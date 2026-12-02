'use client';

import React from 'react';

interface OpportunitiesSectionProps {
  onOpenBooking?: () => void;
  content?: {
    title?: string;
    subtitle?: string;
    body?: string;
    buttonText?: string;
    buttonUrl?: string;
    items?: Array<{
      label: string;
      value: string;
      image?: string;
      icon?: string;
    }>;
  };
  platformContent?: {
    title?: string;
    subtitle?: string;
    body?: string;
    buttonText?: string;
    buttonUrl?: string;
    items?: Array<{
      label: string;
      subtitle?: string;
      value?: string;
      icon?: string;
    }>;
    images?: Array<{ url: string }>;
  };
}

export default function OpportunitiesSection({
  onOpenBooking,
  content,
  platformContent,
}: OpportunitiesSectionProps) {
  const catTitle = content?.heading || content?.title || 'EXPLORE OPPORTUNITIES BY';
  const catBody = content?.body || 'Discover properties and communities that match your lifestyle, your goals, and your vision for the future.';

  const platSubtitle = platformContent?.subtitle || 'OPPORTUNITIES';
  const platTitle = platformContent?.heading || platformContent?.title || 'Explore All Opportunities';
  const platBody = platformContent?.body || 'On Our Dedicated Platform.';
  const platBtnText = platformContent?.buttonText || 'visit properties.fsadvisory.ae';

  const defaultCategoryCards = [
    {
      id: 'family-living',
      title: 'Family Living',
      description: 'Communities designed for families and long-term happiness.',
      image: '/fam_livin.png',
      logo: '/Layer_1.png',
    },
    {
      id: 'investment',
      title: 'Investment',
      description: 'High-potential opportunities focused on capital growth and rental returns.',
      image: '/investment.png',
      logo: '/Layer_1 (1).png',
    },
    {
      id: 'luxury',
      title: 'Luxury',
      description: 'Exceptional properties for those who seek the finest in lifestyle and design.',
      image: '/luxury.png',
      logo: '/Layer_1 (2).png',
    },
  ];

  const categoryCards = content?.items && content.items.length > 0
    ? content.items.map((item, idx) => ({
        id: `cat-${idx}`,
        title: item.label,
        description: item.value,
        image: item.image || '/fam_livin.png',
        logo: item.icon || '/Layer_1.png',
      }))
    : defaultCategoryCards;

  const defaultFeatures = [
    {
      icon: '/expert_analysis.png',
      title: 'Expert Analysis',
      line1: 'Data-Driven Insight',
      line2: 'For Every Opportunity',
    },
    {
      icon: '/transparent.png',
      title: 'Transparent Process',
      line1: 'Clear Information And',
      line2: 'Complete Transparency.',
    },
    {
      icon: '/better_dec.png',
      title: 'Better Decisions',
      line1: 'Guidance That Helps You',
      line2: 'Invest With Confidence',
    },
  ];

  const features = platformContent?.items && platformContent.items.length > 0
    ? platformContent.items.map((item) => ({
        icon: item.icon || '/expert_analysis.png',
        title: item.label,
        line1: item.subtitle || item.value || '',
        line2: item.subtitle ? (item.value || '') : '',
      }))
    : defaultFeatures;

  return (
    <section id="opportunities" className="w-full bg-[#FAF8F5] py-24 lg:py-32 border-t border-[#E8E3DA]">
      <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20 space-y-20 lg:space-y-28">
        
        {/* ================= DIV 1: EXPLORE OPPORTUNITIES BY (CATEGORY CARDS) ================= */}
        <div className="space-y-12 lg:space-y-14">
          {/* Header Title & Subtitle: Playfair light 36px & Inter light 16px */}
          <div className="text-center space-y-3 max-w-2xl mx-auto">
            <h2 className="font-playfair font-light text-3xl sm:text-[36px] tracking-[0.08em] text-[#BFA16A] uppercase leading-tight">
              {catTitle}
            </h2>
            <p className="font-inter font-light text-sm sm:text-[16px] text-[#858585] leading-relaxed max-w-xl mx-auto">
              {catBody}
            </p>
          </div>

          {/* 3 Category Cards Grid: Corner radius 6px, Poppins semi bold 22px title, Inter light 16px text */}
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            {categoryCards.map((card) => (
              <div
                key={card.id}
                className="bg-white rounded-[6px] overflow-hidden border border-[#E8E3DA] shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group"
              >
                {/* Image Container */}
                <div className="relative w-full h-[270px] sm:h-[290px] lg:h-[310px] overflow-hidden">
                  {/* eslint-disable-next-html-element-suppression */}
                  <img
                    src={card.image}
                    alt={card.title}
                    className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                  />
                </div>

                {/* Overlapping Icon Badge */}
                <div className="relative z-10 flex justify-center -mt-6">
                  <div className="w-13 h-13 rounded-[6px] bg-white border border-[#E8E3DA] shadow-md flex items-center justify-center p-2.5 bg-white/95 backdrop-blur-sm group-hover:border-[#BFA16A] transition-colors">
                    {/* eslint-disable-next-html-element-suppression */}
                    <img
                      src={card.logo}
                      alt={`${card.title} logo`}
                      className="w-6 h-6 object-contain"
                    />
                  </div>
                </div>

                {/* Card Text Area */}
                <div className="p-8 pt-4 pb-8 text-center flex-1 flex flex-col justify-start space-y-2.5">
                  <h3 className="font-poppins font-semibold text-xl sm:text-[22px] text-[#1C1B1A]">
                    {card.title}
                  </h3>
                  <p className="font-inter font-light text-sm sm:text-[16px] text-[#858585] leading-relaxed max-w-[280px] mx-auto">
                    {card.description}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* ================= DIV 2: DEDICATED PLATFORM BANNER (Corner radius 6px) ================= */}
        <div className="relative w-full bg-[#F7F4EE] rounded-[6px] border border-[#E8E3DA] overflow-hidden shadow-sm flex flex-col lg:flex-row items-center justify-between p-8 sm:p-10 lg:p-12 min-h-[380px] gap-8">
          
          {/* Right Gold Accent Layer behind Laptop Mockup */}
          <div className="absolute right-0 top-0 bottom-0 w-full lg:w-[38%] bg-[#C5A47E] hidden lg:block rounded-r-[6px] z-0 pointer-events-none" />

          {/* Left Text Content Container */}
          <div className="relative z-10 w-full lg:w-[58%] space-y-5 lg:space-y-6">
            <span className="inline-block font-poppins text-xs font-semibold tracking-[0.2em] text-[#858585] uppercase">
              {platSubtitle}
            </span>
            
            <h2 className="font-cinzel text-2xl sm:text-3xl lg:text-[38px] xl:text-[42px] font-normal leading-[1.2] tracking-normal">
              <span className="block text-[#1C1B1A]">{platTitle}</span>
              <span className="block text-[#BFA16A] mt-1">{platBody}</span>
            </h2>

            <div className="pt-2">
              <button
                onClick={onOpenBooking}
                className="px-7 py-3.5 rounded-[6px] bg-[#BFA16A] hover:bg-[#A58852] text-white font-poppins font-normal text-xs sm:text-sm leading-[100%] tracking-normal shadow-sm hover:shadow transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer"
              >
                {platBtnText}
              </button>
            </div>
          </div>

          {/* Right Laptop Mockup Container */}
          <div className="relative z-10 w-full lg:w-[48%] flex justify-center lg:justify-end">
            <div className="relative w-full max-w-[540px] aspect-[1.66/1]">
              {/* Screenshot inside laptop bezel */}
              <div className="absolute top-[11.8%] left-[12.2%] right-[12.2%] bottom-[13.6%] overflow-hidden bg-white">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src="/laptop_Ss.png"
                  alt="FS Advisory Platform Screenshot"
                  className="w-full h-full object-cover object-top"
                />
              </div>

              {/* Laptop frame overlay */}
              {/* eslint-disable-next-html-element-suppression */}
              <img
                src="/laptopimg.png"
                alt="Laptop Mockup"
                className="relative z-10 w-full h-full object-contain pointer-events-none drop-shadow-xl"
              />
            </div>
          </div>

        </div>

        {/* ================= DIV 3: 3 FEATURE PILLARS ROW ================= */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8 pt-4">
          {features.map((feature, idx) => (
            <div key={idx} className="flex items-center gap-4 sm:gap-5">
              {/* Icon Box: F8F6F2 colour, corner radius 6px */}
              <div className="w-14 h-14 sm:w-16 sm:h-16 rounded-[6px] bg-[#F8F6F2] border border-[#E7E7E7] flex items-center justify-center shrink-0 p-3.5 shadow-2xs">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src={feature.icon}
                  alt={feature.title}
                  className="w-8 h-8 object-contain"
                />
              </div>

              {/* Feature Content */}
              <div className="space-y-1">
                {/* Heading: Playfair light #343434, 22px */}
                <h4 className="font-playfair font-light text-xl sm:text-[22px] text-[#343434] leading-tight">
                  {feature.title}
                </h4>
                {/* Text: Inter light #858585, 14px, 2 lines */}
                <p className="font-inter font-light text-xs sm:text-[14px] text-[#858585] leading-snug">
                  <span className="block">{feature.line1}</span>
                  <span className="block">{feature.line2}</span>
                </p>
              </div>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
