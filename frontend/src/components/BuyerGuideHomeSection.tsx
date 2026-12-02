'use client';

import React, { useState } from 'react';
import { Home, Plus, Minus, ArrowRight } from 'lucide-react';

interface FAQItem {
  id: string;
  question: string;
  answer: string;
}

const leftColumnFaqs: FAQItem[] = [
  {
    id: 'left-1',
    question: 'What Does "Off-Plan" Actually Mean?',
    answer:
      'Buying off-plan means purchasing a property before it is constructed or during its construction phase, directly from the developer based on architectural drawings, specifications, and building timelines.',
  },
  {
    id: 'left-2',
    question: 'How Do Off-Plan Payment Plans Typically Work?',
    answer:
      'Developers offer structured payment plans tied to construction milestones. You pay an initial down payment (usually 10–20%), followed by linked installments throughout construction, and settle the final balance upon completion or through a post-handover plan.',
  },
  {
    id: 'left-3',
    question: 'Can An Off-Plan Purchase Qualify Me For A UAE Residency Visa?',
    answer:
      'Yes. Properties valued at AED 750,000 or above may qualify the buyer for a standard UAE investor visa, while investments of AED 2,000,000 or more can qualify for the prestigious 10-year UAE Golden Visa, subject to official immigration rules.',
  },
  {
    id: 'left-4',
    question: 'How Are Off-Plan Buyer Payments Protected?',
    answer:
      'All off-plan buyer payments in the UAE are strictly regulated by authorities such as RERA in Dubai. Payments are deposited directly into legally designated project escrow accounts, which release funds to developers only as physical construction milestones are independently verified.',
  },
  {
    id: 'left-5',
    question: 'What Happens If A Project Is Delayed Or Doesn\'t Complete?',
    answer:
      'Regulated Developers Are Required To Keep Buyer Funds In Escrow And Can Face Penalties For Missing Registered Timelines, Which Gives Buyers Some Recourse. Even So, Delays Happen Across The Market, So It\'s Worth Reviewing A Developer\'s History On Previous Projects Before Committing To A New Launch.',
  },
];

const rightColumnFaqs: FAQItem[] = [
  {
    id: 'right-1',
    question: 'Which Cities And Areas See The Most Off-Plan Activity?',
    answer:
      'Dubai and Abu Dhabi lead the UAE off-plan market. The most active hotspots include Downtown Dubai, Dubai Creek Harbour, Palm Jumeirah, Business Bay, Jumeirah Village Circle (JVC), and Yas Island in Abu Dhabi.',
  },
  {
    id: 'right-2',
    question: 'What Does "Off-Plan" Actually Mean?',
    answer:
      'Off-plan investments allow buyers to purchase prime real estate at launch rates before values appreciate. This offers high potential capital gains upon completion, along with accessible payment schedules without requiring immediate full mortgage financing.',
  },
  {
    id: 'right-3',
    question: 'What Should I Check Before Choosing An Off-Plan Project?',
    answer:
      'Always verify the developer\'s background and track record of on-time delivery, ensure the project and its escrow account are officially registered with the Land Department, and assess the location\'s planned future infrastructure.',
  },
  {
    id: 'right-4',
    question: 'Is Off-Plan Property A Good Investment?',
    answer:
      'Yes, UAE off-plan properties historically offer attractive yields (often between 6% to 9%+), competitive pricing compared to ready stock, strong capital growth upon completion, and the benefits of a zero-tax real estate environment.',
  },
  {
    id: 'right-5',
    question: 'How Do I Actually Go About Buying Off-Plan?',
    answer:
      'Start by speaking with an independent property advisor, selecting your preferred unit, submitting a booking deposit with your passport, signing the Sales and Purchase Agreement (SPA), and finalizing your initial registration with the land department.',
  },
];

interface BuyerGuideHomeSectionProps {
  onOpenBooking?: () => void;
  content?: {
    subtitle?: string;
    title?: string;
    body?: string;
    buttonText?: string;
    items?: Array<{
      label: string;
      value: string;
    }>;
  };
}

export default function BuyerGuideHomeSection({ onOpenBooking, content }: BuyerGuideHomeSectionProps) {
  const subtitle = content?.subtitle || 'FS Advisory property · Buyer guide';
  const headingTitle = content?.title || 'Everything you need to know about UAE off-plan property';
  const bodyText = content?.body || 'Answers To The Questions We Hear Most From People Exploring An Off-Plan Purchase In The UAE — From How The Process Works To Ownership, Payment Plans, And What To Check Before You Commit.';
  const btnText = content?.buttonText || 'Talk To A Property Advisor';

  // Dynamically split items from CMS into 2 columns, fallback to default static items
  const allFaqs: FAQItem[] = (content?.items && content.items.length > 0)
    ? content.items.map((item, idx) => ({
        id: `faq-${idx + 1}`,
        question: item.label,
        answer: item.value,
      }))
    : [...leftColumnFaqs, ...rightColumnFaqs];

  const midPoint = Math.ceil(allFaqs.length / 2);
  const leftFaqs = (content?.items && content.items.length > 0) ? allFaqs.slice(0, midPoint) : leftColumnFaqs;
  const rightFaqs = (content?.items && content.items.length > 0) ? allFaqs.slice(midPoint) : rightColumnFaqs;

  // First item or default open item
  const [openItems, setOpenItems] = useState<{ [key: string]: boolean }>({
    'left-5': true,
    'faq-1': true,
  });

  const toggleItem = (id: string) => {
    setOpenItems((prev) => ({
      ...prev,
      [id]: !prev[id],
    }));
  };

  const renderFaqColumn = (items: FAQItem[]) => (
    <div className="flex flex-col">
      {items.map((item) => {
        const isOpen = !!openItems[item.id];
        return (
          <div
            key={item.id}
            className="border-b border-[#ECE7DF] py-5 sm:py-6 transition-colors"
          >
            <button
              type="button"
              onClick={() => toggleItem(item.id)}
              className="w-full flex items-center justify-between text-left group gap-4 cursor-pointer"
              aria-expanded={isOpen}
            >
              <span className="font-poppins font-normal text-[15px] sm:text-[16px] text-[#6B6B6B] group-hover:text-[#BA9B67] transition-colors leading-snug">
                {item.question}
              </span>
              <span className="flex-shrink-0 text-[#6B6B6B] group-hover:text-[#BA9B67] transition-colors">
                {isOpen ? (
                  <Minus className="w-4 h-4 stroke-[1.5]" />
                ) : (
                  <Plus className="w-4 h-4 stroke-[1.5]" />
                )}
              </span>
            </button>

            {isOpen && (
              <div className="mt-3.5 pr-6 sm:pr-8 animate-fadeIn">
                <p className="font-poppins font-normal text-xs sm:text-[13px] leading-[1.65] text-[#AAAAAA]">
                  {item.answer}
                </p>
              </div>
            )}
          </div>
        );
      })}
    </div>
  );

  return (
    <section id="buyer-guide" className="w-full bg-[#FAF8F5] py-16 lg:py-24 overflow-hidden border-t border-[#ECE7DF]">
      <div className="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">
        
        {/* Top Meta Label / Tagline */}
        <div className="flex items-center justify-center gap-2 mb-3 sm:mb-4">
          <Home className="w-4 h-4 text-[#BA9B67] stroke-[1.75]" />
          <span className="font-inter font-medium text-xs sm:text-[13.5px] text-[#9E9E9E] tracking-normal">
            {subtitle}
          </span>
        </div>

        {/* Main Title / Heading */}
        <h2 className="font-poppins font-bold text-3xl sm:text-4xl lg:text-[44px] text-[#525252] text-center leading-[1.2] tracking-tight max-w-[850px] mx-auto">
          {headingTitle}
        </h2>

        {/* Subtitle / Content */}
        <p className="font-poppins font-normal text-xs sm:text-[13.5px] sm:leading-[1.65] text-[#AAAAAA] text-center max-w-[820px] mx-auto mt-4 px-2">
          {bodyText}
        </p>

        {/* Outer White Card */}
        <div className="mt-10 sm:mt-14 bg-white rounded-[20px] sm:rounded-[24px] border border-[#ECE7DF] p-6 sm:p-10 lg:p-12 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
          
          {/* Two-Column FAQ Grid */}
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-x-12 xl:gap-x-16">
            {renderFaqColumn(leftFaqs)}
            {renderFaqColumn(rightFaqs)}
          </div>

          {/* Bottom Action Footer Row */}
          <div className="mt-8 pt-6 sm:mt-10 sm:pt-8 flex flex-col sm:flex-row items-center justify-between gap-5">
            <span className="font-poppins font-normal text-xs sm:text-[14px] text-[#AAAAAA] text-center sm:text-left">
              Still Have A Question That Isn't Covered Here?
            </span>

            <button
              type="button"
              onClick={onOpenBooking}
              className="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-[#BA9B67] hover:bg-[#a68853] text-white font-poppins font-normal text-xs sm:text-[13.5px] px-6 py-3 sm:py-3.5 rounded-[8px] transition-all duration-200 shadow-sm hover:shadow active:scale-[0.98] cursor-pointer"
            >
              <span>{btnText}</span>
              <ArrowRight className="w-4 h-4" />
            </button>
          </div>

        </div>

      </div>
    </section>
  );
}
