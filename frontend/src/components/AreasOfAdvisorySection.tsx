'use client';

import React from 'react';

interface AreasOfAdvisorySectionProps {
  content?: {
    title?: string;
    subtitle?: string;
    items?: Array<{
      label: string;
      icon?: string;
    }>;
  };
}

export default function AreasOfAdvisorySection({ content }: AreasOfAdvisorySectionProps = {}) {
  const sectionTitle = content?.title || 'Our Areas of Advisory';

  const defaultAreas = [
    {
      title: 'Family Advisory',
      icon: '/famm.png',
    },
    {
      title: 'Investment Advisory',
      icon: '/investment (2).png',
    },
    {
      title: 'Portfolio Advisory',
      icon: '/portfolio.png',
    },
    {
      title: 'Cross-Border Advisory',
      icon: '/explore.png',
    },
  ];

  const areas = content?.items && content.items.length > 0
    ? content.items.map((item) => ({
        title: item.label,
        icon: item.icon || '/famm.png',
      }))
    : defaultAreas;

  return (
    <section className="w-full bg-white pt-0 pb-16 lg:pb-24 overflow-hidden">
      <div className="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 space-y-12 lg:space-y-16">
        
        {/* Section Heading - Centered */}
        <div className="text-center">
          <h2 className="font-playfair text-3xl sm:text-4xl lg:text-[48px] font-normal text-[#BFA16A] leading-[59px] tracking-normal">
            {sectionTitle}
          </h2>
        </div>

        {/* 4 Items Row - Centered and evenly balanced */}
        <div className="flex flex-wrap lg:flex-nowrap items-center justify-center lg:justify-between gap-6 lg:gap-8">
          {areas.map((area, index) => (
            <div
              key={index}
              className="flex items-center space-x-3.5 cursor-pointer group shrink-0"
            >
              {/* Icon Box Container with Permanent #F8F6F2 Background */}
              <div className="w-13 h-13 sm:w-14 sm:h-14 rounded-[6px] bg-[#F8F6F2] flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                {/* eslint-disable-next-html-element-suppression */}
                <img
                  src={area.icon}
                  alt={area.title}
                  className="w-6 h-6 object-contain"
                />
              </div>

              {/* Title - Single Line (whitespace-nowrap), Poppins Medium 20px Pure Black */}
              <h3 className="font-poppins font-medium text-base sm:text-[20px] text-black whitespace-nowrap">
                {area.title}
              </h3>
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
