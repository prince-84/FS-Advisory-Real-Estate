'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { CheckCircle2, ShieldCheck, ArrowRight, Phone, MessageSquare, Compass, BookOpen } from 'lucide-react';

export default function ThankYouPage() {
  const [isBookingOpen, setIsBookingOpen] = useState(false);

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-[#FAF8F5] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white flex flex-col justify-between">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Confirmation Section */}
      <section className="w-full pt-32 sm:pt-40 pb-20 lg:pb-28">
        <div className="max-w-[1240px] mx-auto px-6 sm:px-10 lg:px-16">
          
          {/* Main Card */}
          <div className="bg-white rounded-[24px] border border-[#ECE7DF] p-8 sm:p-14 lg:p-16 shadow-[0_4px_35px_rgba(0,0,0,0.03)] text-center relative overflow-hidden">
            
            {/* Top Accent Icon */}
            <div className="w-20 h-20 mx-auto rounded-full bg-[#FAF5EC] border border-[#BFA16A]/30 text-[#BFA16A] flex items-center justify-center mb-6 shadow-sm">
              <CheckCircle2 className="w-10 h-10 stroke-[1.75]" />
            </div>

            {/* Sub-label */}
            <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FAF5EC] border border-[#BFA16A]/20 text-[#BFA16A] text-xs font-semibold tracking-[0.2em] uppercase mb-4">
              <ShieldCheck className="w-3.5 h-3.5" />
              <span>REQUEST RECEIVED & CONFIDENTIAL</span>
            </div>

            {/* Main Heading */}
            <h1 className="font-playfair font-normal text-3xl sm:text-4xl lg:text-5xl text-[#1C1B1A] mb-4 max-w-2xl mx-auto leading-tight">
              Thank you for trusting FS Advisory.
            </h1>

            {/* Subtitle Message */}
            <p className="font-poppins font-normal text-sm sm:text-base text-[#6B6B6B] max-w-xl mx-auto leading-relaxed mb-10">
              Your strategy session request has been successfully submitted. One of our Senior Real Estate Executives will contact you directly within 24 business hours.
            </p>

            {/* What Happens Next - 3 Column Steps */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 text-left my-10 pt-8 border-t border-[#ECE7DF]">
              
              <div className="p-6 rounded-[16px] bg-[#FAF8F5] border border-[#EFECE6] space-y-3">
                <span className="w-8 h-8 rounded-full bg-[#BFA16A] text-white font-poppins font-semibold text-xs flex items-center justify-center">
                  01
                </span>
                <h3 className="font-poppins font-semibold text-base text-[#1C1B1A]">
                  Advisor Review
                </h3>
                <p className="font-poppins font-normal text-xs text-[#7A756F] leading-relaxed">
                  Our advisory team reviews your goals, preferred locations, and investment profile to prepare tailored market intelligence.
                </p>
              </div>

              <div className="p-6 rounded-[16px] bg-[#FAF8F5] border border-[#EFECE6] space-y-3">
                <span className="w-8 h-8 rounded-full bg-[#BFA16A] text-white font-poppins font-semibold text-xs flex items-center justify-center">
                  02
                </span>
                <h3 className="font-poppins font-semibold text-base text-[#1C1B1A]">
                  Private Strategy Session
                </h3>
                <p className="font-poppins font-normal text-xs text-[#7A756F] leading-relaxed">
                  A 30-minute confidential consultation focused on your objective — whether high-yield off-plan or family residence acquisitions.
                </p>
              </div>

              <div className="p-6 rounded-[16px] bg-[#FAF8F5] border border-[#EFECE6] space-y-3">
                <span className="w-8 h-8 rounded-full bg-[#BFA16A] text-white font-poppins font-semibold text-xs flex items-center justify-center">
                  03
                </span>
                <h3 className="font-poppins font-semibold text-base text-[#1C1B1A]">
                  Curated Allocations
                </h3>
                <p className="font-poppins font-normal text-xs text-[#7A756F] leading-relaxed">
                  Exclusive access to hand-picked inventory, vetted developers, and pre-launch pricing that match your financial model.
                </p>
              </div>

            </div>

            {/* Direct Instant Contact Banner */}
            <div className="mt-8 p-6 rounded-[16px] bg-[#FAF5EC]/70 border border-[#BFA16A]/20 flex flex-col sm:flex-row items-center justify-between gap-4 text-left">
              <div>
                <h4 className="font-poppins font-semibold text-sm text-[#1C1B1A]">
                  Need an immediate consultation?
                </h4>
                <p className="font-poppins text-xs text-[#7A756F] mt-0.5">
                  Connect directly with our advisory desk on WhatsApp or give us a call.
                </p>
              </div>

              <div className="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <a
                  href="https://wa.me/971524474422"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#20ba5a] text-white font-poppins text-xs font-medium px-5 py-2.5 rounded-full transition-all shadow-sm"
                >
                  <MessageSquare className="w-4 h-4 fill-current" />
                  <span>Chat on WhatsApp</span>
                </a>
                <a
                  href="tel:+971524474422"
                  className="inline-flex items-center justify-center gap-2 bg-[#1C1B1A] hover:bg-[#33312E] text-white font-poppins text-xs font-medium px-5 py-2.5 rounded-full transition-all shadow-sm"
                >
                  <Phone className="w-3.5 h-3.5 text-[#BFA16A]" />
                  <span>Call +971 52 447 4422</span>
                </a>
              </div>
            </div>

            {/* Action Buttons to explore site */}
            <div className="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
              <Link
                href="/opportunities"
                className="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#BA9B67] hover:bg-[#a68853] text-white font-poppins font-medium text-xs sm:text-sm px-8 py-3.5 rounded-full transition-all shadow-sm hover:shadow"
              >
                <Compass className="w-4 h-4" />
                <span>Explore Opportunities</span>
                <ArrowRight className="w-4 h-4" />
              </Link>

              <Link
                href="/market-insights"
                className="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-transparent hover:bg-[#FAF5EC] border border-[#D8CEBE] text-[#1C1B1A] font-poppins font-medium text-xs sm:text-sm px-8 py-3.5 rounded-full transition-all"
              >
                <BookOpen className="w-4 h-4 text-[#BFA16A]" />
                <span>Read Market Insights</span>
              </Link>

              <Link
                href="/"
                className="w-full sm:w-auto inline-flex items-center justify-center text-xs text-[#7A756F] hover:text-[#BFA16A] font-poppins font-medium px-4 py-3.5 transition-colors underline underline-offset-4"
              >
                Return to Homepage
              </Link>
            </div>

          </div>

        </div>
      </section>

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}
