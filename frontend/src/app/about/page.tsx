'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import AboutHeroSection from '@/components/AboutHeroSection';
import StatsSection from '@/components/StatsSection';
import AboutSection from '@/components/AboutSection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function AboutPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('about');

  const heroBlock = getBlock('AboutHeroSection') || getBlock('about-hero');
  const statsBlock = getBlock('StatsSection') || getBlock('about-stats');
  const valuesBlock = getBlock('AboutSection') || getBlock('about-values');

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      {/* Header Section */}
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* About Hero Section */}
      {isBlockVisible(heroBlock) && (
        <AboutHeroSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={heroBlock?.content}
        />
      )}

      {/* Stats Section */}
      {isBlockVisible(statsBlock) && (
        <StatsSection content={statsBlock?.content} />
      )}

      {/* Main About Details / Strategy & Values */}
      {isBlockVisible(valuesBlock) && (
        <AboutSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={valuesBlock?.content}
        />
      )}

      {/* Footer Section */}
      <Footer onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Booking Modal */}
      <BookingModal
        isOpen={isBookingOpen}
        onClose={() => setIsBookingOpen(false)}
      />
    </main>
  );
}

