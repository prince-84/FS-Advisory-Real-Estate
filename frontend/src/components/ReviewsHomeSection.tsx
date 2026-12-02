'use client';

import React, { useState, useRef } from 'react';
import { Star, ChevronLeft, ChevronRight } from 'lucide-react';

interface ReviewItem {
  id: string;
  name: string;
  role: string;
  avatar: string;
  review: string;
  fullReview?: string;
  rating: number;
}

const reviewsData: ReviewItem[] = [
  {
    id: '1',
    name: 'Omer Khan',
    role: 'Verified Client',
    avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80',
    review:
      "I was looking at the real estate market of Dubai and got in contact with Ms. Hana Taghdis of FS Advisory. She showed me multiple projects and finally I was able to select a unit of my choice. I've had a great experience..",
    rating: 5,
  },
  {
    id: '2',
    name: 'Nathalie Syvak',
    role: 'Verified Client',
    avatar: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&h=150&q=80',
    review:
      'Our real estate agent is Yulia Kravchenko, we are very pleased with her work and I would like to note her approach to the client. Starting from the first conversation, where I was asked all the necessary questions..',
    rating: 5,
  },
  {
    id: '3',
    name: 'Mike Mike',
    role: 'Verified Client',
    avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&h=150&q=80',
    review:
      'Ultimate admiration! I wanted to know more about the real estate business in Dubai. God sent me a unique intelligent young lady Yulia Kravchenko, who has undoubtedly the utmost competence in this skill. Very content..',
    rating: 5,
  },
  {
    id: '4',
    name: 'Giuseppe Iorio',
    role: 'Verified Client',
    avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&h=150&q=80',
    review:
      'Nadia is the person to talk with. She loves her job and is really prepared for any question you may have. Love makes business with her and hopefully we will make so many more..',
    rating: 5,
  },
];

interface ReviewsHomeSectionProps {
  content?: {
    title?: string;
    subtitle?: string;
    buttonText?: string;
    items?: Array<{
      label: string;
      subtitle?: string;
      value: string;
      image?: string;
      score?: string;
      badge?: string;
      rating?: number;
    }>;
  };
}

export default function ReviewsHomeSection({ content }: ReviewsHomeSectionProps = {}) {
  const headingTitle = content?.title || 'Latest Reviews';
  const subtitle = content?.subtitle || 'FROM 4 CLIENT REVIEWS';
  const btnText = content?.buttonText || 'SHOW ALL';

  const reviews = content?.items && content.items.length > 0
    ? content.items.map((item, idx) => ({
        id: String(idx + 1),
        name: item.label || 'Verified Client',
        role: item.subtitle || 'Verified Client',
        avatar: item.image && !item.image.endsWith('.png') && !item.image.includes('/g.png')
          ? item.image
          : (reviewsData[idx % reviewsData.length]?.avatar || 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80'),
        review: item.value || 'Exceptional advisory experience with FS Advisory.',
        rating: Math.max(1, Math.min(5, Number(item.rating || item.score || item.badge) || 5)),
      }))
    : reviewsData;

  const [activeCard, setActiveCard] = useState<string>('1');
  const [expandedReviews, setExpandedReviews] = useState<{ [key: string]: boolean }>({});
  const sliderRef = useRef<HTMLDivElement>(null);

  const toggleExpand = (id: string) => {
    setExpandedReviews((prev) => ({ ...prev, [id]: !prev[id] }));
  };

  const handlePrev = () => {
    if (sliderRef.current) {
      const container = sliderRef.current;
      const card = container.firstElementChild as HTMLElement;
      const scrollAmount = card ? card.offsetWidth + 24 : 320;
      if (container.scrollLeft <= 10) {
        container.scrollTo({ left: container.scrollWidth - container.clientWidth, behavior: 'smooth' });
      } else {
        container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
      }
    }
  };

  const handleNext = () => {
    if (sliderRef.current) {
      const container = sliderRef.current;
      const card = container.firstElementChild as HTMLElement;
      const scrollAmount = card ? card.offsetWidth + 24 : 320;
      if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 15) {
        container.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
      }
    }
  };

  return (
    <section id="reviews" className="w-full bg-[#1B1A19] py-16 lg:py-24 overflow-hidden border-t border-[#2A2928]">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        
        {/* Top Header Row */}
        <div className="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6">
          <h2 className="font-playfair font-light text-4xl sm:text-[46px] lg:text-[52px] leading-[63px] text-[#BFA16A] tracking-normal">
            {headingTitle}
          </h2>

          <div className="flex items-center gap-3 sm:gap-4 self-start md:self-end pb-1">
            <span className="font-poppins font-normal text-white text-base sm:text-lg">5.0</span>
            <div className="flex items-center gap-1 text-[#BFA16A]">
              {[...Array(5)].map((_, i) => (
                <Star key={i} className="w-4 h-4 fill-[#BFA16A] text-[#BFA16A]" />
              ))}
            </div>
            <span className="font-poppins font-light text-xs sm:text-[13px] text-[#939393] uppercase tracking-[0.14em]">
              {subtitle}
            </span>
          </div>
        </div>

        {/* Carousel & Cards Container with Side Arrows */}
        <div className="relative group/slider">
          {/* Left Arrow Button */}
          <button
            onClick={handlePrev}
            aria-label="Previous review"
            className="hidden md:flex absolute -left-4 lg:-left-6 xl:-left-12 2xl:-left-14 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#2A2928]/95 hover:bg-[#383634] text-[#939393] hover:text-white items-center justify-center transition-all duration-300 shadow-xl border border-[#3A3938] cursor-pointer"
          >
            <ChevronLeft className="w-5 h-5" />
          </button>

          {/* Right Arrow Button */}
          <button
            onClick={handleNext}
            aria-label="Next review"
            className="hidden md:flex absolute -right-4 lg:-right-6 xl:-right-12 2xl:-right-14 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#2A2928]/95 hover:bg-[#383634] text-[#939393] hover:text-white items-center justify-center transition-all duration-300 shadow-xl border border-[#3A3938] cursor-pointer"
          >
            <ChevronRight className="w-5 h-5" />
          </button>

          {/* Cards Horizontal Carousel Track */}
          <div
            ref={sliderRef}
            className="flex gap-6 overflow-x-auto scroll-smooth [&::-webkit-scrollbar]:hidden py-2"
            style={{ scrollbarWidth: 'none', msOverflowStyle: 'none' }}
          >
            {reviews.map((item) => {
              const isFirstOrActive = activeCard === item.id;
              const isExpanded = !!expandedReviews[item.id];

              return (
                <div
                  key={item.id}
                  onMouseEnter={() => setActiveCard(item.id)}
                  className={`shrink-0 w-full sm:w-[calc(50%-12px)] lg:w-[calc(25%-18px)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 cursor-pointer min-h-[340px] bg-[#181716]/60 backdrop-blur-sm border ${
                    isFirstOrActive ? 'border-[#BFA16A]' : 'border-[#939393]'
                  } hover:border-[#BFA16A]`}
                >
                  {/* Top: Avatar, Name, Role */}
                  <div>
                    <div className="flex items-center gap-3.5 mb-5">
                      {/* eslint-disable-next-html-element-suppression */}
                      <img
                        src={item.avatar}
                        alt={item.name}
                        className="w-11 h-11 rounded-full object-cover border border-[#939393]/40 shrink-0"
                      />
                      <div className="min-w-0">
                        <h4 className="font-poppins font-semibold text-white text-base sm:text-[17px] leading-[140%] truncate">
                          {item.name}
                        </h4>
                        <p className="font-poppins font-light text-xs text-[#939393] leading-none mt-1 truncate">
                          {item.role}
                        </p>
                      </div>
                    </div>

                    {/* Review Body */}
                    <p className={`font-poppins font-light text-[13px] sm:text-sm text-[#D1D1D1] leading-[1.65] ${isExpanded ? '' : 'line-clamp-4'}`}>
                      {item.review}
                    </p>
                  </div>

                  {/* Bottom: Divider, Rating Stars, Read More */}
                  <div className="pt-6 mt-auto">
                    <div className="w-full border-t border-[#939393]/30 mb-4" />
                    <div className="flex items-center justify-between">
                      <div className="flex items-center gap-1 text-[#BFA16A]">
                        {[...Array(5)].map((_, i) => (
                          <Star
                            key={i}
                            className={`w-3.5 h-3.5 ${
                              i < item.rating
                                ? 'fill-[#BFA16A] text-[#BFA16A]'
                                : 'text-[#4A4846] fill-[#2A2928]'
                            }`}
                          />
                        ))}
                      </div>
                      <button
                        type="button"
                        onClick={(e) => {
                          e.stopPropagation();
                          toggleExpand(item.id);
                        }}
                        className="font-poppins font-normal text-xs sm:text-[13px] text-white hover:text-[#BFA16A] transition-colors cursor-pointer"
                      >
                        {isExpanded ? 'Show Less' : 'Read More'}
                      </button>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>

          {/* Mobile Arrows controls */}
          <div className="flex md:hidden justify-center items-center gap-4 mt-6">
            <button
              onClick={handlePrev}
              aria-label="Previous review"
              className="w-10 h-10 rounded-full bg-[#2A2928] text-[#939393] hover:text-white flex items-center justify-center transition-colors cursor-pointer"
            >
              <ChevronLeft className="w-5 h-5" />
            </button>
            <button
              onClick={handleNext}
              aria-label="Next review"
              className="w-10 h-10 rounded-full bg-[#2A2928] text-[#939393] hover:text-white flex items-center justify-center transition-colors cursor-pointer"
            >
              <ChevronRight className="w-5 h-5" />
            </button>
          </div>
        </div>

        {/* Center Bottom Action Button */}
        <div className="flex justify-center mt-12 sm:mt-14">
          <button
            type="button"
            className="font-poppins font-normal text-sm uppercase tracking-wider text-white bg-[#BFA16A] hover:bg-[#a88a53] px-9 py-3 sm:py-3.5 rounded-[6px] transition-all duration-300 shadow-md hover:shadow-lg active:scale-[0.98] cursor-pointer"
          >
            {btnText}
          </button>
        </div>

      </div>
    </section>
  );
}
