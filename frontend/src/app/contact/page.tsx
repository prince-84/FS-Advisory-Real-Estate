'use client';

import React, { useState } from 'react';
import { useRouter } from 'next/navigation';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import BookingModal from '@/components/BookingModal';
import { Phone, Mail, MapPin, Clock, MessageSquare } from 'lucide-react';
import { useCmsPage } from '@/hooks/useCmsPage';

export default function ContactPage() {
  const router = useRouter();
  const [isBookingOpen, setIsBookingOpen] = useState(false);
  const [submitted, setSubmitted] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const { getBlock, isBlockVisible } = useCmsPage('contact');

  const [formData, setFormData] = useState({
    fullName: '',
    email: '',
    phone: '',
    role: '',
    message: '',
  });

  const heroBlock = getBlock('ContactHeroSection') || getBlock('cnt-hero');
  const infoBlock = getBlock('ContactDetailsSection') || getBlock('cnt-info');
  const formBlock = getBlock('BookingFormSection') || getBlock('cnt-form');

  const subtitleText = heroBlock?.content?.subtitle || 'FREE 30-MINUTE CONSULTATION';
  const titleText = heroBlock?.content?.title || "LET'S BUILD YOUR PROPERTY STRATEGY.";
  const bodyText = heroBlock?.content?.body || 'Book a free strategy session with our advisors and take the first confident step toward smarter property decisions in Dubai.';

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    try {
      await fetch('http://localhost:8000/api/v1/public/consultations', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: formData.fullName,
          full_name: formData.fullName,
          email: formData.email,
          phone: formData.phone,
          user_type: formData.role || 'Client',
          role: formData.role || 'Client',
          service_interest: 'Strategy Session',
          interest: 'Strategy Session',
          message: formData.message,
        }),
      });
      router.push('/thank-you');
    } catch (err) {
      console.error('Error submitting consultation from contact page:', err);
      router.push('/thank-you');
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleWhatsApp = () => {
    window.open('https://wa.me/971501334567', '_blank');
  };

  return (
    <main className="min-h-screen w-full overflow-x-hidden bg-white text-[#1C1B1A] selection:bg-[#B89562] selection:text-white flex flex-col justify-between">
      <Header onOpenBooking={() => setIsBookingOpen(true)} />

      {/* Main Contact Section */}
      <section className="w-full pt-32 sm:pt-36 pb-20 lg:pb-28">
        <div className="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            {/* Left Column: Heading & Contact Info */}
            <div className="lg:col-span-6 space-y-8">
              <div>
                {/* Tagline */}
                <p className="font-inter font-medium text-xs sm:text-sm tracking-[0.2em] text-[#858585] uppercase mb-4">
                  {subtitleText}
                </p>

                {/* Main Heading */}
                <h1 className="font-playfair font-light text-4xl sm:text-5xl lg:text-[52px] leading-[1.12] mb-6 uppercase text-[#1C1B1A]">
                  {titleText}
                </h1>

                {/* Content */}
                <p className="font-inter font-light text-sm sm:text-base text-[#858585] leading-relaxed max-w-lg">
                  {bodyText}
                </p>
              </div>

              {/* Contact List */}
              {isBlockVisible(infoBlock) && (
                <div className="space-y-6 pt-4">
                  {/* Call Us */}
                  <div className="flex items-start gap-4">
                    <div className="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                      <Phone className="w-5 h-5 text-[#BFA16A]" />
                    </div>
                    <div>
                      <h4 className="font-inter font-semibold text-sm text-[#1C1B1A]">Call us</h4>
                      <a
                        href={`tel:${infoBlock?.content?.phone?.replace(/\s+/g, '') || '+971501334567'}`}
                        className="font-inter text-sm text-[#858585] hover:text-[#BFA16A] transition-colors"
                      >
                        {infoBlock?.content?.phone || '+971 50 133 4567'}
                      </a>
                    </div>
                  </div>

                  {/* Email */}
                  <div className="flex items-start gap-4">
                    <div className="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                      <Mail className="w-5 h-5 text-[#BFA16A]" />
                    </div>
                    <div>
                      <h4 className="font-inter font-semibold text-sm text-[#1C1B1A]">Email</h4>
                      <a
                        href={`mailto:${infoBlock?.content?.email || 'info@fsadvisory.ae'}`}
                        className="font-inter text-sm text-[#858585] hover:text-[#BFA16A] transition-colors"
                      >
                        {infoBlock?.content?.email || 'info@fsadvisory.ae'}
                      </a>
                    </div>
                  </div>

                  {/* Office */}
                  <div className="flex items-start gap-4">
                    <div className="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                      <MapPin className="w-5 h-5 text-[#BFA16A]" />
                    </div>
                    <div>
                      <h4 className="font-inter font-semibold text-sm text-[#1C1B1A]">Office</h4>
                      <p className="font-inter text-sm text-[#858585] leading-relaxed max-w-xs">
                        {infoBlock?.content?.address || infoBlock?.content?.office || 'Empire Heights, A-16, F-A-06, Business Bay, Dubai UAE'}
                      </p>
                    </div>
                  </div>

                  {/* Hours */}
                  <div className="flex items-start gap-4">
                    <div className="w-11 h-11 rounded-[6px] bg-[#F5F1E8] flex items-center justify-center shrink-0 mt-0.5">
                      <Clock className="w-5 h-5 text-[#BFA16A]" />
                    </div>
                    <div>
                      <h4 className="font-inter font-semibold text-sm text-[#1C1B1A]">Hours</h4>
                      <p className="font-inter text-sm text-[#858585]">
                        {infoBlock?.content?.hours || 'Mon - Fri, 9:00 AM - 6:00 PM'}
                      </p>
                    </div>
                  </div>
                </div>
              )}
            </div>

            {/* Right Column: Form Card */}
            {isBlockVisible(formBlock) && (
              <div className="lg:col-span-6">
                <div className="bg-[#FAF8F5] border border-[#E7E7E7] rounded-[16px] p-8 sm:p-10 lg:p-12 shadow-sm">
                  <h2 className="font-playfair font-medium text-2xl sm:text-3xl text-[#1C1B1A] mb-2">
                    {formBlock?.content?.title || 'Book your strategy session'}
                  </h2>
                  <p className="font-inter font-light text-xs sm:text-sm text-[#858585] mb-8">
                    {formBlock?.content?.subtitle || "Tell us a little about your goals — we'll take it from there."}
                  </p>

                {submitted ? (
                  <div className="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-[6px] p-6 text-center space-y-2 animate-fade-in">
                    <h3 className="font-inter font-semibold text-base">Session Requested!</h3>
                    <p className="font-inter text-xs text-emerald-700">
                      Thank you for reaching out. One of our senior advisors will contact you shortly.
                    </p>
                  </div>
                ) : (
                  <form onSubmit={handleSubmit} className="space-y-5">
                    {/* Full Name */}
                    <div>
                      <label className="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                        Full Name *
                      </label>
                      <input
                        type="text"
                        required
                        value={formData.fullName}
                        onChange={(e) => setFormData({ ...formData, fullName: e.target.value })}
                        placeholder="Your full name"
                        className="w-full bg-white border border-[#E7E7E7] rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors"
                      />
                    </div>

                    {/* Email Address */}
                    <div>
                      <label className="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                        Email Address *
                      </label>
                      <input
                        type="email"
                        required
                        value={formData.email}
                        onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                        placeholder="Your Email Address"
                        className="w-full bg-white border border-[#E7E7E7] rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors"
                      />
                    </div>

                    {/* Phone Number */}
                    <div>
                      <label className="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                        Phone Number *
                      </label>
                      <input
                        type="tel"
                        required
                        value={formData.phone}
                        onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                        placeholder="+971  50  123  4567"
                        className="w-full bg-white border border-[#E7E7E7] rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors"
                      />
                    </div>

                    {/* What best describes you */}
                    <div>
                      <label className="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                        What best describes you?
                      </label>
                      <select
                        value={formData.role}
                        onChange={(e) => setFormData({ ...formData, role: e.target.value })}
                        className="w-full bg-white border border-[#E7E7E7] rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A] transition-colors cursor-pointer"
                      >
                        <option value="" disabled>Select an option</option>
                        <option value="First-time Buyer">First-time Buyer</option>
                        <option value="Property Investor">Property Investor</option>
                        <option value="HNW / Family Office">HNW / Family Office</option>
                        <option value="Seller / Landlord">Seller / Landlord</option>
                        <option value="Other">Other</option>
                      </select>
                    </div>

                    {/* How can we help? */}
                    <div>
                      <label className="font-inter text-xs font-semibold text-[#1C1B1A] mb-2 block">
                        How can we help?
                      </label>
                      <textarea
                        rows={3}
                        value={formData.message}
                        onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                        placeholder="Tell us about your goals"
                        className="w-full bg-white border border-[#E7E7E7] rounded-[6px] px-4 py-3 text-sm text-[#1C1B1A] placeholder-[#C2C2C2] focus:outline-none focus:border-[#BFA16A] transition-colors resize-none"
                      />
                    </div>

                    {/* Submit Button */}
                    <button
                      type="submit"
                      className="w-full bg-[#C5A47E] hover:bg-[#B89562] text-white font-inter font-medium text-sm py-3.5 rounded-[6px] transition-all shadow-sm cursor-pointer hover:shadow-md"
                    >
                      Book my session
                    </button>
                  </form>
                )}

                {/* WhatsApp Box */}
                <div
                  onClick={handleWhatsApp}
                  className="mt-6 bg-[#C5A47E]/10 border border-[#C5A47E]/25 rounded-[6px] p-4 flex items-center gap-4 hover:bg-[#C5A47E]/20 transition-all cursor-pointer group"
                >
                  <div className="w-10 h-10 rounded-[6px] bg-[#C5A47E] text-white flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <Phone className="w-5 h-5 fill-current" />
                  </div>
                  <div>
                    <h4 className="font-inter font-bold text-xs text-[#1C1B1A]">Prefer to message us?</h4>
                    <p className="font-inter text-[11px] text-[#858585] leading-tight mt-0.5">
                      Chat on WhatsApp — we typically reply within a few minutes.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          )}

          </div>
        </div>
      </section>

      <Footer onOpenBooking={() => setIsBookingOpen(true)} />
      <BookingModal isOpen={isBookingOpen} onClose={() => setIsBookingOpen(false)} />
    </main>
  );
}
