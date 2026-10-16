'use client';

import React from 'react';
import { ArrowRight } from 'lucide-react';

interface AdvisoryFrameworkSectionProps {
  content?: {
    title?: string;
    subtitle?: string;
    body?: string;
    items?: Array<{
      label: string;
      value: string;
      subtitle?: string;
      icon?: string;
    }>;
  };
}

export default function AdvisoryFrameworkSection({ content }: AdvisoryFrameworkSectionProps = {}) {
  const sectionTitle = content?.title || 'Our Advisory Framework';

  const defaultSteps = [
    {
      number: '01',
      title: 'Understand',
      icon: '/understand.png',
      line1: 'We learn about your goals,',
      line2: 'lifestyle and investment objectives.',
    },
    {
      number: '02',
      title: 'Analyses',
      icon: '/analyses.png',
      line1: 'We research the market and',
      line2: 'evaluate all variables.',
    },
    {
      number: '03',
      title: 'Curate',
      icon: '/curate.png',
      line1: 'We shortlist the most relevant',
      line2: 'opportunities for you.',
    },
    {
      number: '04',
      title: 'Advise',
      icon: '/advise.png',
      line1: 'We provide independent',
      line2: 'recommendations with clarity.',
    },
    {
      number: '05',
      title: 'Support',
      icon: '/support.png',
      line1: 'We stay with you beyond the',
      line2: 'purchase for the long run.',
    },
  ];

  const steps = content?.items && content.items.length > 0
    ? content.items.map((item, idx) => ({
        number: String(idx + 1).padStart(2, '0'),
        title: item.label,
        icon: item.icon || '/understand.png',
        line1: item.value,
        line2: item.subtitle || '',
      }))
    : defaultSteps;

  return (
    <section className="w-full bg-white py-20 lg:py-28">
      <div className="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        {/* Section Heading */}
        <div className="mb-12 lg:mb-16">
          <h2 className="font-playfair text-3xl sm:text-4xl lg:text-[48px] font-normal text-[#BFA16A] leading-[59px] tracking-wide">
            {sectionTitle}
          </h2>
        </div>

        {/* 5 Steps Grid Container */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-4 relative items-start">
          {steps.map((step, index) => (
            <div key={index} className="flex flex-col items-center text-center relative group">
              
              {/* Icon Container with #F8F6F2 Box Color */}
              <div className="relative mb-5">
                <div className="w-14 h-14 rounded-[6px] bg-[#F8F6F2] flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                  {/* eslint-disable-next-html-element-suppression */}
                  <img
                    src={step.icon}
                    alt={step.title}
                    className="w-6 h-6 object-contain"
                  />
                </div>
              </div>

              {/* Step Number */}
              <span className="font-poppins text-xs font-semibold text-[#858585] tracking-widest uppercase mb-1">
                {step.number}
              </span>

              {/* Step Title */}
              <h3 className="font-poppins font-bold text-base sm:text-lg text-[#1C1B1A] mb-2 leading-tight">
                {step.title}
              </h3>

              {/* Step Description - Formatted into 2 Lines */}
              <p className="font-poppins font-light text-xs text-[#858585] leading-relaxed max-w-[240px] mx-auto tracking-[0.03em]">
                <span className="block">{step.line1}</span>
                <span className="block">{step.line2}</span>
              </p>

              {/* Arrow Icon with #858585 Color */}
              {index < steps.length - 1 && (
                <div className="hidden lg:block absolute -right-3 top-5 -translate-y-1/2 text-[#858585] z-10">
                  <ArrowRight size={18} strokeWidth={1.75} />
                </div>
              )}
            </div>
          ))}
        </div>

      </div>
    </section>
  );
}
