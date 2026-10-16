'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import HeroSection from '@/components/HeroSection';
import HomeStatsSection from '@/components/HomeStatsSection';
import WhoWeAreHomeSection from '@/components/WhoWeAreHomeSection';
import FeaturedOpportunitiesSection from '@/components/FeaturedOpportunitiesSection';
import InsightsSection from '@/components/InsightsSection';
import OffPlanPropertiesSection from '@/components/OffPlanPropertiesSection';
import ReviewsHomeSection from '@/components/ReviewsHomeSection';
import BuyerGuideHomeSection from '@/components/BuyerGuideHomeSection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function Home() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('home');

  const heroBlock = getBlock('HeroSection') || getBlock('home-hero');
  const statsBlock = getBlock('HomeStatsSection') || getBlock('home-stats');
  const whoWeAreBlock = getBlock('WhoWeAreHomeSection') || getBlock('home-whoweare');
  const oppBlock = getBlock('FeaturedOpportunitiesSection') || getBlock('home-opportunities');
  const insightsBlock = getBlock('InsightsSection') || getBlock('home-insights');
  const offplanBlock = getBlock('OffPlanPropertiesSection') || getBlock('home-offplan');
  const reviewsBlock = getBlock('ReviewsHomeSection') || getBlock('home-reviews');
  const buyerGuideBlock = getBlock('BuyerGuideHomeSection') || getBlock('home-buyerguide');

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      {/* Header Section */}
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Hero Section */}
      {isBlockVisible(heroBlock) && (
        <HeroSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={heroBlock?.content}
        />
      )}

      {/* Home Stats Section */}
      {isBlockVisible(statsBlock) && (
        <HomeStatsSection content={statsBlock?.content} />
      )}

      {/* Who We Are Section */}
      {isBlockVisible(whoWeAreBlock) && (
        <WhoWeAreHomeSection content={whoWeAreBlock?.content} />
      )}

      {/* Featured Opportunities Section */}
      {isBlockVisible(oppBlock) && (
        <FeaturedOpportunitiesSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={oppBlock?.content}
        />
      )}

      {/* Market Insights Section */}
      {isBlockVisible(insightsBlock) && (
        <InsightsSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={insightsBlock?.content}
        />
      )}

      {/* Off-Plan Properties Section */}
      {isBlockVisible(offplanBlock) && (
        <OffPlanPropertiesSection content={offplanBlock?.content} />
      )}

      {/* Latest Reviews Section */}
      {isBlockVisible(reviewsBlock) && (
        <ReviewsHomeSection content={reviewsBlock?.content} />
      )}

      {/* UAE Off-Plan Buyer Guide Section */}
      {isBlockVisible(buyerGuideBlock) && (
        <BuyerGuideHomeSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={buyerGuideBlock?.content}
        />
      )}

      {/* Footer Section */}
      <Footer onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Strategy Session Booking Modal */}
      <BookingModal
        isOpen={isBookingOpen}
        onClose={() => setIsBookingOpen(false)}
      />
    </main>
  );
}
