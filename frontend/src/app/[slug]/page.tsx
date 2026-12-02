'use client';

import React, { useState } from 'react';
import { useParams } from 'next/navigation';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { useCmsPage, CmsBlock } from '@/hooks/useCmsPage';

// All Modular Website Sections
import HeroSection from '@/components/HeroSection';
import WhoWeAreHomeSection from '@/components/WhoWeAreHomeSection';
import FeaturedOpportunitiesSection from '@/components/FeaturedOpportunitiesSection';
import ReviewsHomeSection from '@/components/ReviewsHomeSection';
import BuyerGuideHomeSection from '@/components/BuyerGuideHomeSection';
import HomeStatsSection from '@/components/HomeStatsSection';
import StatsSection from '@/components/StatsSection';
import AboutHeroSection from '@/components/AboutHeroSection';
import AboutSection from '@/components/AboutSection';
import AdvisoryHeroSection from '@/components/AdvisoryHeroSection';
import AdvisoryFrameworkSection from '@/components/AdvisoryFrameworkSection';
import WhoWeWorkWithSection from '@/components/WhoWeWorkWithSection';
import AdvisoryStrategyBannerSection from '@/components/AdvisoryStrategyBannerSection';
import AreasOfAdvisorySection from '@/components/AreasOfAdvisorySection';
import OpportunitiesHeroSection from '@/components/OpportunitiesHeroSection';
import OpportunitiesSection from '@/components/OpportunitiesSection';
import ServicesHeroSection from '@/components/ServicesHeroSection';
import ServicesDisciplinesSection from '@/components/ServicesDisciplinesSection';
import InsightsHeroSection from '@/components/InsightsHeroSection';
import InsightsSection from '@/components/InsightsSection';
import MarketInsightsHeroSection from '@/components/MarketInsightsHeroSection';
import LegalContentSection from '@/components/LegalContentSection';

export default function DynamicPage() {
  const params = useParams();
  const slug = (params?.slug as string) || '';
  const [isBookingOpen, setIsBookingOpen] = useState(false);

  const { pageData, loading, error, isBlockVisible } = useCmsPage(slug);

  const handleOpenBooking = () => setIsBookingOpen(true);
  const handleCloseBooking = () => setIsBookingOpen(false);

  // Render individual section dynamically based on section_key
  const renderDynamicSection = (block: CmsBlock, index: number) => {
    if (!isBlockVisible(block)) return null;

    const key = block.section_key || block.id;
    const content = block.content;

    switch (key) {
      // Home & Main Sections
      case 'HeroSection':
      case 'home-hero':
        return (
          <HeroSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      case 'WhoWeAreHomeSection':
      case 'home-whoweare':
        return (
          <WhoWeAreHomeSection
            key={block.id || index}
            content={content}
          />
        );

      case 'FeaturedOpportunitiesSection':
      case 'home-opportunities':
        return (
          <FeaturedOpportunitiesSection
            key={block.id || index}
            content={content}
          />
        );

      case 'HomeStatsSection':
      case 'home-stats':
        return (
          <HomeStatsSection
            key={block.id || index}
            content={content}
          />
        );

      case 'ReviewsHomeSection':
      case 'home-reviews':
        return (
          <ReviewsHomeSection
            key={block.id || index}
            content={content}
          />
        );

      case 'BuyerGuideHomeSection':
      case 'home-buyerguide':
        return (
          <BuyerGuideHomeSection
            key={block.id || index}
            content={content}
          />
        );

      // About Sections
      case 'AboutHeroSection':
      case 'about-hero':
        return (
          <AboutHeroSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      case 'StatsSection':
      case 'about-stats':
        return (
          <StatsSection
            key={block.id || index}
            content={content}
          />
        );

      case 'AboutSection':
      case 'about-values':
        return (
          <AboutSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      // Advisory Sections
      case 'AdvisoryHeroSection':
      case 'advisory-hero':
        return (
          <AdvisoryHeroSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      case 'AdvisoryFrameworkSection':
      case 'advisory-framework':
        return (
          <AdvisoryFrameworkSection
            key={block.id || index}
            content={content}
          />
        );

      case 'WhoWeWorkWithSection':
      case 'advisory-clients':
        return (
          <WhoWeWorkWithSection
            key={block.id || index}
            content={content}
          />
        );

      case 'AdvisoryStrategyBannerSection':
      case 'advisory-banner':
        return (
          <AdvisoryStrategyBannerSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      case 'AreasOfAdvisorySection':
      case 'advisory-areas':
        return (
          <AreasOfAdvisorySection
            key={block.id || index}
            content={content}
          />
        );

      // Opportunities Sections
      case 'OpportunitiesHeroSection':
      case 'opp-hero':
        return (
          <OpportunitiesHeroSection
            key={block.id || index}
            content={content}
          />
        );

      case 'OpportunitiesSection':
      case 'opp-categories':
        return (
          <OpportunitiesSection
            key={block.id || index}
            content={content}
          />
        );

      // Services Sections
      case 'ServicesHeroSection':
      case 'serv-hero':
        return (
          <ServicesHeroSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      case 'ServicesDisciplinesSection':
      case 'serv-disciplines':
        return (
          <ServicesDisciplinesSection
            key={block.id || index}
            onOpenBooking={handleOpenBooking}
            content={content}
          />
        );

      // Insights Sections
      case 'InsightsHeroSection':
      case 'ins-hero':
        return (
          <InsightsHeroSection
            key={block.id || index}
            content={content}
          />
        );

      case 'InsightsSection':
      case 'insights-cards':
        return (
          <InsightsSection
            key={block.id || index}
            content={content}
          />
        );

      case 'MarketInsightsHeroSection':
      case 'mkt-hero':
        return (
          <MarketInsightsHeroSection
            key={block.id || index}
            content={content}
          />
        );

      // Generic Custom Content Section Fallback
      default:
        return (
          <section
            key={block.id || index}
            className={`w-full py-16 px-6 lg:px-20 ${
              content?.bgColor === 'accent-light' ? 'bg-[#F9F7F2]' : 'bg-white'
            }`}
          >
            <div className="max-w-[1440px] mx-auto space-y-6">
              {content?.subtitle && (
                <span className="text-xs font-semibold tracking-widest text-[#BFA16A] uppercase block">
                  {content.subtitle}
                </span>
              )}
              {content?.title && (
                <h2 className="font-cinzel text-3xl sm:text-4xl font-normal text-[#1C1B1A]">
                  {content.title}
                </h2>
              )}
              {content?.body && (
                <p className="font-poppins text-sm sm:text-base text-[#666461] font-light leading-relaxed max-w-3xl whitespace-pre-line">
                  {content.body}
                </p>
              )}
              {content?.images && content.images.length > 0 && (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pt-4">
                  {content.images.map((img: any, imgIdx: number) => (
                    <div
                      key={img.id || imgIdx}
                      className="rounded-xl overflow-hidden shadow-sm border border-[#E8E3DA] h-64"
                    >
                      <img
                        src={img.url}
                        alt={img.alt || 'Asset'}
                        className="w-full h-full object-cover"
                      />
                    </div>
                  ))}
                </div>
              )}
              {content?.buttonText && (
                <div className="pt-4">
                  <button
                    onClick={handleOpenBooking}
                    className="px-7 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins text-xs font-medium uppercase tracking-wider shadow-md hover:shadow-lg transition-all"
                  >
                    {content.buttonText}
                  </button>
                </div>
              )}
            </div>
          </section>
        );
    }
  };

  // Loading State
  if (loading) {
    return (
      <main className="min-h-screen w-full bg-[#F9F7F2] flex items-center justify-center">
        <div className="flex flex-col items-center gap-3">
          <div className="w-8 h-8 rounded-full border-2 border-[#BFA16A] border-t-transparent animate-spin" />
          <span className="font-poppins text-xs text-[#666461] uppercase tracking-wider">
            Loading Page...
          </span>
        </div>
      </main>
    );
  }

  // Not Found State
  if (error || !pageData) {
    return (
      <main className="min-h-screen w-full bg-[#F9F7F2] text-[#1C1B1A]">
        <Header onOpenBooking={handleOpenBooking} />
        <div className="max-w-2xl mx-auto py-32 px-6 text-center space-y-4">
          <h1 className="font-cinzel text-4xl font-normal text-[#1C1B1A]">Page Not Found</h1>
          <p className="font-poppins text-sm text-[#666461] font-light">
            The page &ldquo;{slug}&rdquo; is currently not published or does not exist.
          </p>
          <a
            href="/"
            className="inline-block mt-4 px-6 py-3 rounded-md bg-[#1C1B1A] text-white font-poppins text-xs uppercase tracking-wider"
          >
            Return to Home
          </a>
        </div>
        <Footer onOpenBooking={handleOpenBooking} />
      </main>
    );
  }

  // Render Dynamic Page Blocks in exact order
  const blocks = (pageData.blocks || []).slice().sort((a, b) => (a.order || 0) - (b.order || 0));

  // Dedicated luxury layout for Legal Pages (Privacy Policy, Terms & Conditions, Disclaimer, Cookie Policy)
  if (pageData.template === 'Legal') {
    const headerBlock = blocks.find((b) => b.section_key === 'LegalHeaderSection');
    const contentBlock = blocks.find((b) => b.section_key === 'LegalContentSection') || blocks[0];

    return (
      <main className="min-h-screen w-full overflow-x-hidden bg-[#FAF9F5] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
        <Header onOpenBooking={handleOpenBooking} />
        <LegalContentSection
          content={{
            category: headerBlock?.content?.category || 'LEGAL',
            title: pageData.title,
            subtitle: headerBlock?.content?.subtitle || contentBlock?.content?.subtitle,
            lastUpdated: contentBlock?.content?.lastUpdated || '21 August 2026',
            notice: contentBlock?.content?.notice,
            body: contentBlock?.content?.body,
          }}
        />
        <Footer onOpenBooking={handleOpenBooking} />
        <BookingModal isOpen={isBookingOpen} onClose={handleCloseBooking} />
      </main>
    );
  }

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">
      {/* Header */}
      <Header onOpenBooking={handleOpenBooking} />

      {/* Dynamic Sections in Dragged / Configured Order */}
      {blocks.map((block, idx) => renderDynamicSection(block, idx))}

      {/* Footer */}
      <Footer onOpenBooking={handleOpenBooking} />

      {/* Booking Modal */}
      <BookingModal isOpen={isBookingOpen} onClose={handleCloseBooking} />
    </main>
  );
}
