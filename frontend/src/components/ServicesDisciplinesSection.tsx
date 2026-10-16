'use client';

import React from 'react';
import Link from 'next/link';

interface ServicesDisciplinesSectionProps {
  onOpenBooking?: () => void;
  content?: {
    title?: string;
    subtitle?: string;
    buttonText?: string;
    bannerTitle?: string;
    bannerBody?: string;
    bannerButtonText?: string;
    items?: Array<{
      badge?: string;
      label: string;
      value: string;
      icon?: string;
      link?: string;
    }>;
  };
}

interface ServiceItem {
  number: string;
  title: string;
  description: string;
  icon: React.ReactNode;
}

export default function ServicesDisciplinesSection({
  onOpenBooking,
  content,
}: ServicesDisciplinesSectionProps) {
  const headingTitle = content?.title || 'Every service your investment in the UAE will ever need, under one advisory';
  const subtitleText = content?.subtitle || 'Six disciplines, one point of contact nothing gets missed.';
  const viewAllText = content?.buttonText || 'View All Services';
  const bannerTitleText = content?.bannerTitle || 'Need A Service Tailored To Your Needs?';
  const bannerBodyText = content?.bannerBody || "Tell us where you're starting from we'll map the advisory, legal and visa steps that apply to you.";
  const bannerBtnText = content?.bannerButtonText || 'Book Strategy Session';
  const services: ServiceItem[] = [
    {
      number: '01',
      title: 'Property Advisory',
      description:
        'Independent advisory for buying, investing and building a resilient property portfolio.',
      icon: (
        <svg
          className="w-5 h-5 text-[#BFA16A]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <circle cx="11" cy="11" r="7" />
          <line x1="21" y1="21" x2="16.65" y2="16.65" />
          <line x1="11" y1="8" x2="11" y2="14" />
          <line x1="8" y1="11" x2="14" y2="11" />
        </svg>
      ),
    },
    {
      number: '02',
      title: 'Property Management',
      description:
        'End-to-end management for residential and investment properties, handled with care.',
      icon: (
        <svg
          className="w-5 h-5 text-[#BFA16A]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-9.5z" />
          <path d="M9 21V12h6v9" />
        </svg>
      ),
    },
    {
      number: '03',
      title: 'Golden Visa Assistance',
      description:
        'We help you secure your UAE Golden Visa through qualifying property investment.',
      icon: (
        <svg
          className="w-5 h-5 text-[#BFA16A]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <circle cx="12" cy="8" r="5" />
          <path d="M12 13v8" />
          <path d="M9 18h6" />
          <circle cx="12" cy="8" r="2" />
        </svg>
      ),
    },
    {
      number: '04',
      title: 'Investor Visa Assistance',
      description:
        'Guidance and support for investor visa pathways and long-term residency in the UAE.',
      icon: (
        <svg
          className="w-5 h-5 text-[#BFA16A]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <rect x="3" y="3" width="7" height="7" rx="1" />
          <rect x="14" y="3" width="7" height="7" rx="1" />
          <rect x="14" y="14" width="7" height="7" rx="1" />
          <rect x="3" y="14" width="7" height="7" rx="1" />
        </svg>
      ),
    },
    {
      number: '05',
      title: 'Power of Attorney',
      description:
        'Secure and reliable Power of Attorney services, prepared and executed in the UAE.',
      icon: (
        <svg
          className="w-5 h-5 text-[#BFA16A]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
          <polyline points="14 2 14 8 20 8" />
          <line x1="16" y1="13" x2="8" y2="13" />
          <line x1="16" y1="17" x2="8" y2="17" />
          <line x1="10" y1="9" x2="8" y2="9" />
        </svg>
      ),
    },
    {
      number: '06',
      title: 'Estate & Succession Planning',
      description:
        'Wills, asset protection and succession planning built around peace of mind.',
      icon: (
        <svg
          className="w-5 h-5 text-[#BFA16A]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
          <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
        </svg>
      ),
    },
  ];

  return (
    <section className="w-full bg-white py-14 sm:py-20 lg:py-28">
      <div className="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">
        {/* Header Row */}
        <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14 lg:mb-16">
          <div className="max-w-4xl">
            {/* Main Heading: Playfair light, font size 42px */}
            <h2 className="font-playfair font-light text-3xl sm:text-4xl lg:text-[42px] leading-tight sm:leading-[1.25]">
              {headingTitle}
            </h2>
            {/* Content: Inter light 858585, font size 18px */}
            <p className="font-inter font-light text-[18px] text-[#858585] mt-4">
              {subtitleText}
            </p>
          </div>

          {/* View all services: Inter bold BFA16A */}
          <div className="lg:pb-1">
            <button
              onClick={onOpenBooking}
              className="font-inter font-bold text-sm sm:text-base text-[#BFA16A] hover:opacity-80 transition-opacity inline-flex items-center gap-2 group cursor-pointer"
            >
              <span>{viewAllText}</span>
              <span className="transition-transform group-hover:translate-x-1">&rarr;</span>
            </button>
          </div>
        </div>

        {/* Six Containers Grid with precise 6px spacing (gap-[6px]) and #E7E7E7 border stroke */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[6px]">
          {(content?.items && content.items.length > 0
            ? content.items.map((item, idx) => ({
                number: item.badge || `0${idx + 1}`,
                title: item.label,
                description: item.value,
                icon: services[idx % services.length]?.icon || services[0].icon,
              }))
            : services
          ).map((service, idx) => (
            <div
              key={idx}
              className="bg-white border border-[#E7E7E7] rounded-[6px] p-8 sm:p-10 lg:p-12 flex flex-col justify-between transition-all duration-300 hover:bg-[#F8F6F2] hover:border-[#D4BA8C] hover:shadow-[0_4px_20px_rgba(212,186,140,0.15)] group"
            >
              <div>
                {/* Numbers: Cinzel bold BFA16A */}
                <div className="font-cinzel font-bold text-base text-[#BFA16A] mb-8">
                  {service.number}
                </div>

                {/* Logo Box: F5F1E8 colour inside the logo box, rounded-[6px] */}
                <div className="w-12 h-12 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center mb-8">
                  {service.icon}
                </div>

                {/* Heading in the box: Playfair medium BFA16A */}
                <h3 className="font-playfair font-medium text-2xl text-[#BFA16A] mb-4">
                  {service.title}
                </h3>

                {/* Content: Inter 858585 */}
                <p className="font-inter text-sm sm:text-[15px] text-[#858585] leading-relaxed">
                  {service.description}
                </p>
              </div>

              {/* Learn more: Inter 171717 */}
              <div className="pt-8 mt-auto">
                <button
                  onClick={onOpenBooking}
                  className="font-inter text-sm text-[#171717] group-hover:text-[#BFA16A] transition-colors inline-flex items-center gap-2 group/btn cursor-pointer"
                >
                  <span>Learn More</span>
                  <span className="transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                </button>
              </div>
            </div>
          ))}
        </div>

        {/* CTA Banner Box beneath the 6 containers */}
        <div className="relative mt-8 sm:mt-12 bg-[#F9F7F2] border border-[#E7E7E7] rounded-[6px] p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8 overflow-hidden">
          {/* FS Watermark Logo in the right corner behind button */}
          <div className="absolute right-0 top-0 bottom-0 h-full w-[300px] sm:w-[380px] lg:w-[450px] pointer-events-none z-0 flex items-center justify-end p-4 lg:p-6 select-none overflow-hidden">
            <div
              className="h-full w-full bg-[#C7C7C7] opacity-30"
              style={{
                maskImage: 'url(/fs.png)',
                WebkitMaskImage: 'url(/fs.png)',
                maskSize: 'contain',
                WebkitMaskSize: 'contain',
                maskRepeat: 'no-repeat',
                WebkitMaskRepeat: 'no-repeat',
                maskPosition: 'right center',
                WebkitMaskPosition: 'right center',
              }}
            />
          </div>

          {/* Left Text Content */}
          <div className="relative z-10 max-w-xl">
            <h3 className="font-playfair font-light text-3xl sm:text-4xl lg:text-[40px] leading-tight text-[#1C1B1A]">
              {(() => {
                if (bannerTitleText.includes('Needs?')) {
                  const parts = bannerTitleText.split('Needs?');
                  return (
                    <>
                      {parts[0]}
                      <span className="text-[#BFA16A]">Needs?</span>
                      {parts[1]}
                    </>
                  );
                }
                return bannerTitleText;
              })()}
            </h3>
            <p className="font-inter font-light text-sm sm:text-base text-[#858585] mt-4 leading-relaxed">
              {bannerBodyText}
            </p>
          </div>

          {/* Right Action Button */}
          <div className="relative z-10 lg:pr-12">
            <button
              onClick={onOpenBooking}
              className="bg-[#C5A47E] hover:bg-[#B89562] text-white font-inter font-medium text-sm sm:text-base px-8 py-4 rounded-[6px] shadow-[0_4px_14px_rgba(197,164,126,0.35)] transition-all hover:shadow-[0_6px_20px_rgba(197,164,126,0.5)] cursor-pointer block text-center whitespace-nowrap"
            >
              {bannerBtnText}
            </button>
          </div>
        </div>
      </div>
    </section>
  );
}
