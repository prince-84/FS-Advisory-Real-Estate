'use client';

import React from 'react';

interface LegalContentSectionProps {
  content?: {
    category?: string;
    title?: string;
    subtitle?: string;
    lastUpdated?: string;
    notice?: string;
    body?: string;
  };
}

export default function LegalContentSection({ content }: LegalContentSectionProps = {}) {
  const category = content?.category || 'LEGAL';
  const title = content?.title || 'Legal Information';
  const subtitle = content?.subtitle;
  const lastUpdated = content?.lastUpdated || '21 August 2026';
  const notice = content?.notice;
  const bodyHtml = content?.body || '';

  return (
    <div className="w-full bg-[#FAF9F5] text-[#1C1B1A]">
      {/* 1. Hero Header Banner */}
      <section className="w-full bg-[#F5EFE6] border-b border-[#EAE3D6] py-16 sm:py-20 lg:py-24 text-center px-6">
        <div className="max-w-3xl mx-auto space-y-3 sm:space-y-4">
          <span className="font-poppins text-xs font-semibold tracking-[0.24em] text-[#BFA16A] uppercase block">
            {category}
          </span>
          <h1 className="font-cinzel text-3xl sm:text-4xl md:text-5xl font-normal text-[#1C1B1A] tracking-tight">
            {title}
          </h1>
          {subtitle && (
            <p className="font-poppins text-xs sm:text-sm text-[#666461] font-light max-w-xl mx-auto leading-relaxed">
              {subtitle}
            </p>
          )}
        </div>
      </section>

      {/* 2. Main Content Body Container */}
      <section className="w-full py-12 sm:py-16 lg:py-20 px-6 sm:px-10 lg:px-12">
        <div className="max-w-4xl mx-auto bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 lg:p-14 shadow-sm border border-[#EFE9DF]">
          
          {/* Last Updated */}
          <div className="text-xs font-inter text-[#88857F] mb-6">
            Last updated: {lastUpdated}
          </div>

          {/* Legal Advisory Note Box */}
          {notice && (
            <div className="bg-[#F6F2EA] border border-[#E8E2D6] rounded-xl p-4 sm:p-5 mb-10 text-xs sm:text-[13px] text-[#666461] font-inter leading-relaxed">
              {notice}
            </div>
          )}

          {/* Document Content with H2 Headings */}
          <div
            className="legal-content prose prose-slate max-w-none 
              [&_h2]:font-cinzel [&_h2]:text-xl [&_h2]:sm:text-2xl [&_h2]:font-semibold [&_h2]:text-[#1C1B1A] [&_h2]:mt-10 [&_h2]:mb-3 [&_h2]:tracking-tight [&_h2]:border-b [&_h2]:border-[#F0EAE0] [&_h2]:pb-2
              [&_p]:font-inter [&_p]:font-light [&_p]:text-sm [&_p]:sm:text-[15px] [&_p]:leading-[1.8] [&_p]:text-[#3D3A37] [&_p]:mb-4
              [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-2.5 [&_ul]:mb-6
              [&_li]:font-inter [&_li]:font-light [&_li]:text-sm [&_li]:sm:text-[15px] [&_li]:leading-[1.8] [&_li]:text-[#3D3A37]
              [&_strong]:font-semibold [&_strong]:text-[#1C1B1A]
              [&_a]:text-[#BFA16A] [&_a]:underline [&_a]:underline-offset-4 [&_a]:hover:text-[#9E7D4E] [&_a]:transition-colors"
            dangerouslySetInnerHTML={{ __html: bodyHtml }}
          />

        </div>
      </section>
    </div>
  );
}
