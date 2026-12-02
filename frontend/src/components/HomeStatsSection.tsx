'use client';

import React from 'react';

interface HomeStatsSectionProps {
  content?: {
    title?: string;
    body?: string;
    items?: Array<{ label: string; value: string }>;
  };
}

export default function HomeStatsSection({ content }: HomeStatsSectionProps = {}) {
  const defaultStats = [
    {
      number: '500+',
      label: 'Families Advised',
    },
    {
      number: 'AED 1.2B+',
      label: 'Transaction Value',
    },
    {
      number: '100%',
      label: 'Client First Approach',
    },
    {
      number: '10+',
      label: 'Years of Experience',
    },
  ];

  const stats = content?.items && content.items.length > 0
    ? content.items.map((item) => ({
        number: item.label || '',
        label: item.value || '',
      }))
    : defaultStats;

  return (
    <section className="w-full bg-white py-12 lg:py-16">
      <div className="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <div className="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E8E3DA]">
          {stats.map((stat, index) => (
            <div
              key={index}
              className={`flex flex-col py-6 md:py-4 px-4 group cursor-pointer ${
                index === 0
                  ? 'items-start justify-center pl-0'
                  : index === stats.length - 1
                  ? 'items-end justify-center pr-0 text-right'
                  : 'items-center justify-center text-center'
              }`}
            >
              <div
                className={`inline-flex flex-col ${
                  index === 0
                    ? 'items-start text-left'
                    : index === stats.length - 1
                    ? 'items-end text-right'
                    : 'items-center text-center'
                }`}
              >
                <span className="font-poppins text-2xl sm:text-3xl lg:text-[32px] font-bold text-[#1C1B1A] group-hover:text-[#BFA16A] transition-colors duration-300 mb-1">
                  {stat.number}
                </span>
                <span className="font-poppins text-xs sm:text-sm lg:text-base font-light text-[#666461] transition-colors duration-300 whitespace-nowrap">
                  {stat.label}
                </span>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
