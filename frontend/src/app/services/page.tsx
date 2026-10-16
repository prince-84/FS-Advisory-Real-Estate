'use client';

import React, { useState } from 'react';
import Header from '@/components/Header';
import ServicesHeroSection from '@/components/ServicesHeroSection';
import ServicesDisciplinesSection from '@/components/ServicesDisciplinesSection';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function ServicesPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('services');

  const heroBlock = getBlock('ServicesHeroSection') || getBlock('serv-hero');
  const disciplinesBlock = getBlock('ServicesDisciplinesSection') || getBlock('serv-disciplines');

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Services Page Hero Section */}
      {isBlockVisible(heroBlock) && (
        <ServicesHeroSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={heroBlock?.content}
        />
      )}

      {/* Six Disciplines Services Section */}
      {isBlockVisible(disciplinesBlock) && (
        <ServicesDisciplinesSection
          onOpenBooking={() => setIsBookingOpen(true)}
          content={disciplinesBlock?.content}
        />
      )}

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}

