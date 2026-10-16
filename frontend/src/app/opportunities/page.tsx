'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import OpportunitiesHeroSection from '@/components/OpportunitiesHeroSection';
import OpportunitiesSection from '@/components/OpportunitiesSection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function OpportunitiesPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('opportunities');

  const heroBlock = getBlock('OpportunitiesHeroSection') || getBlock('opp-hero');
  const categoriesBlock = getBlock('OpportunitiesSection') || getBlock('opp-categories');
  const platformBlock = getBlock('OpportunitiesPlatformSection') || getBlock('opp-platform');

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {isBlockVisible(heroBlock) && (
        <OpportunitiesHeroSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={heroBlock?.content}
        />
      )}

      {(isBlockVisible(categoriesBlock) || isBlockVisible(platformBlock)) && (
        <OpportunitiesSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={categoriesBlock?.content}
          platformContent={platformBlock?.content}
        />
      )}

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}
