'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import AdvisoryHeroSection from '@/components/AdvisoryHeroSection';
import AdvisoryFrameworkSection from '@/components/AdvisoryFrameworkSection';
import WhoWeWorkWithSection from '@/components/WhoWeWorkWithSection';
import AdvisoryStrategyBannerSection from '@/components/AdvisoryStrategyBannerSection';
import AreasOfAdvisorySection from '@/components/AreasOfAdvisorySection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function AdvisoryPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('advisory');

  const heroBlock = getBlock('AdvisoryHeroSection') || getBlock('advisory-hero');
  const frameworkBlock = getBlock('AdvisoryFrameworkSection') || getBlock('advisory-framework');
  const clientsBlock = getBlock('WhoWeWorkWithSection') || getBlock('advisory-clients');
  const bannerBlock = getBlock('AdvisoryStrategyBannerSection') || getBlock('advisory-banner');
  const areasBlock = getBlock('AreasOfAdvisorySection') || getBlock('advisory-areas');

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Advisory Hero Section */}
      {isBlockVisible(heroBlock) && (
        <AdvisoryHeroSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={heroBlock?.content}
        />
      )}

      {/* Our Advisory Framework Section */}
      {isBlockVisible(frameworkBlock) && (
        <AdvisoryFrameworkSection content={frameworkBlock?.content} />
      )}

      {/* Who We Work With Section */}
      {isBlockVisible(clientsBlock) && (
        <WhoWeWorkWithSection content={clientsBlock?.content} />
      )}

      {/* Strategy That Works Banner Section */}
      {isBlockVisible(bannerBlock) && (
        <AdvisoryStrategyBannerSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={bannerBlock?.content}
        />
      )}

      {/* Our Areas of Advisory Section */}
      {isBlockVisible(areasBlock) && (
        <AreasOfAdvisorySection content={areasBlock?.content} />
      )}

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}
