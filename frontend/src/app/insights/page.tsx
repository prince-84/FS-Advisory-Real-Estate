'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import InsightsHeroSection from '@/components/InsightsHeroSection';
import InsightsCardsSection from '@/components/InsightsCardsSection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function InsightsPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('insights');

  const heroBlock = getBlock('InsightsHeroSection') || getBlock('ins-hero');
  const cardsBlock = getBlock('InsightsCardsSection') || getBlock('ins-cards');

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Insights Page Hero Section */}
      {isBlockVisible(heroBlock) && (
        <InsightsHeroSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={heroBlock?.content}
        />
      )}

      {/* Dedicated Insights Cards Section */}
      {isBlockVisible(cardsBlock) && (
        <InsightsCardsSection content={cardsBlock?.content} />
      )}

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}
