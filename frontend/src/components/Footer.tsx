'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { Search, Phone } from 'lucide-react';

interface FooterProps {
  onOpenBooking?: () => void;
}

export default function Footer({ onOpenBooking }: FooterProps) {
  const [searchQuery, setSearchQuery] = useState('');

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    if (searchQuery.trim()) {
      window.location.href = `/opportunities?q=${encodeURIComponent(searchQuery.trim())}`;
    }
  };

  const companyLinks = [
    { name: 'Buy', href: '/opportunities' },
    { name: 'Communities', href: '/opportunities' },
    { name: 'Developers', href: '/opportunities' },
    { name: 'Insights', href: '/market-insights' },
    { name: 'About Us', href: '/about' },
  ];

  const opportunitiesLinks = [
    { name: 'All Opportunities', href: '/opportunities' },
    { name: 'Off-Plan', href: '/opportunities' },
    { name: 'Ready Properties', href: '/opportunities' },
    { name: 'Communities', href: '/opportunities' },
  ];

  const insightsLinks = [
    { name: 'Market Outlook', href: '/market-insights' },
    { name: 'Investment Guides', href: '/market-insights' },
    { name: 'Community Insights', href: '/market-insights' },
    { name: 'News & Updates', href: '/market-insights' },
  ];

  const servicesLinks = [
    { name: 'Property Advisory', href: '/services' },
    { name: 'Property Management', href: '/services' },
    { name: 'Visa Assistance', href: '/services' },
    { name: 'Legal Services', href: '/services' },
  ];

  return (
    <footer className="w-full bg-[#141312] text-white pt-12 sm:pt-16 pb-8 border-t border-[#262422]">
      <div className="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 xl:px-20">
        
        {/* Row 1: Logo & CONTACT Header */}
        <div className="flex items-center justify-between gap-6 pb-8 sm:pb-10 border-b border-[#2A2724]">
          <Link href="/" className="inline-block">
            {/* eslint-disable-next-html-element-suppression */}
            <img
              src="/footer-logo.svg"
              alt="FS Real Estate Advisory"
              className="h-9 sm:h-11 md:h-12 w-auto object-contain block"
            />
          </Link>

          <Link
            href="/contact"
            className="font-poppins font-normal text-xl sm:text-2xl md:text-[28px] text-white tracking-[0.25em] hover:text-[#BFA16A] transition-colors uppercase"
          >
            CONTACT
          </Link>
        </div>

        {/* Row 2: Navigation Columns + Right Info Area */}
        <div className="pt-10 sm:pt-12 pb-8 sm:pb-10 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-8 lg:gap-6">
          
          {/* Column 1: COMPANY */}
          <div className="lg:col-span-2 space-y-4">
            <h4 className="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
              COMPANY
            </h4>
            <ul className="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
              {companyLinks.map((link, idx) => (
                <li key={idx}>
                  <Link
                    href={link.href}
                    className="hover:text-[#BFA16A] transition-colors"
                  >
                    {link.name}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Column 2: OPPORTUNITIES */}
          <div className="lg:col-span-2 space-y-4">
            <h4 className="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
              OPPORTUNITIES
            </h4>
            <ul className="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
              {opportunitiesLinks.map((link, idx) => (
                <li key={idx}>
                  <Link
                    href={link.href}
                    className="hover:text-[#BFA16A] transition-colors"
                  >
                    {link.name}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Column 3: INSIGHTS */}
          <div className="lg:col-span-2 space-y-4">
            <h4 className="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
              INSIGHTS
            </h4>
            <ul className="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
              {insightsLinks.map((link, idx) => (
                <li key={idx}>
                  <Link
                    href={link.href}
                    className="hover:text-[#BFA16A] transition-colors"
                  >
                    {link.name}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Column 4: SERVICES */}
          <div className="lg:col-span-2 space-y-4">
            <h4 className="font-poppins font-medium text-xs sm:text-[13px] tracking-[0.18em] text-[#BFA16A] uppercase">
              SERVICES
            </h4>
            <ul className="space-y-3 font-poppins font-normal text-xs sm:text-[13.5px] text-white">
              {servicesLinks.map((link, idx) => (
                <li key={idx}>
                  <Link
                    href={link.href}
                    className="hover:text-[#BFA16A] transition-colors"
                  >
                    {link.name}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Column 5: Right Info Block (Dubai, UAE + Tagline + Social Icons) */}
          <div className="col-span-2 md:col-span-4 lg:col-span-4 flex flex-col lg:items-end lg:text-right space-y-2.5 pt-4 lg:pt-0">
            <h3 className="font-poppins font-semibold text-2xl sm:text-[26px] text-white leading-tight">
              Dubai, UAE
            </h3>
            <p className="font-poppins font-normal text-xs sm:text-sm text-[#E0E0E0] leading-snug">
              we don't sell properties.
            </p>
            <p className="font-poppins font-normal text-xs sm:text-sm text-[#E0E0E0] leading-snug">
              we build strategies.
            </p>

            {/* Social Icons in Gold */}
            <div className="flex items-center gap-4 pt-3 text-[#BFA16A]">
              {/* LinkedIn */}
              <a
                href="https://www.linkedin.com/company/fsrealestateadvisory/"
                target="_blank"
                rel="noopener noreferrer"
                className="hover:text-white transition-all duration-300 transform hover:scale-110"
                aria-label="LinkedIn"
              >
                <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
                  <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                </svg>
              </a>

              {/* Instagram */}
              <a
                href="https://www.instagram.com/fsrealestateadvisoryuae/"
                target="_blank"
                rel="noopener noreferrer"
                className="hover:text-white transition-all duration-300 transform hover:scale-110"
                aria-label="Instagram"
              >
                <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
                  <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
              </a>

              {/* Facebook */}
              <a
                href="https://www.facebook.com/fsrealestateadvisory"
                target="_blank"
                rel="noopener noreferrer"
                className="hover:text-white transition-all duration-300 transform hover:scale-110"
                aria-label="Facebook"
              >
                <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
                  <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                </svg>
              </a>

              {/* TikTok */}
              <a
                href="https://www.tiktok.com/@fsrealestateadvisory"
                target="_blank"
                rel="noopener noreferrer"
                className="hover:text-white transition-all duration-300 transform hover:scale-110"
                aria-label="TikTok"
              >
                <svg className="w-5 h-5 fill-current" viewBox="0 0 24 24">
                  <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.82 4.49 6.3 6.3 0 0 0 1.88-4.49V8.75a8.28 8.28 0 0 0 4.84 1.56V6.86a4.87 4.87 0 0 1-.95-.17z"/>
                </svg>
              </a>
            </div>
          </div>

        </div>

        {/* Row 3: Search Bar (Left) & Call Us Button (Right) */}
        <div className="pb-10 sm:pb-12 flex flex-col lg:flex-row items-center justify-between gap-6">
          {/* Search Input Bar */}
          <form onSubmit={handleSearch} className="w-full sm:w-[320px] md:w-[360px]">
            <div className="relative flex items-center">
              <Search className="w-4 h-4 text-[#8C8A85] absolute left-4 pointer-events-none" />
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Search"
                className="w-full bg-transparent border border-[#3A3733] focus:border-[#BFA16A] rounded-full py-2.5 sm:py-3 pl-11 pr-5 text-sm text-white placeholder-[#8C8A85] focus:outline-none transition-colors"
              />
            </div>
          </form>

          {/* Call Us Button */}
          <div className="w-full lg:w-auto flex justify-start lg:justify-end">
            {onOpenBooking ? (
              <button
                type="button"
                onClick={onOpenBooking}
                className="w-full sm:w-[320px] md:w-[360px] inline-flex items-center justify-center gap-3 py-3 sm:py-3.5 px-8 rounded-full border border-[#BFA16A] text-[#BFA16A] hover:bg-[#BFA16A] hover:text-white transition-all duration-300 font-poppins font-normal text-sm sm:text-base cursor-pointer group"
              >
                <Phone className="w-4 h-4 stroke-[1.75] text-[#BFA16A] group-hover:text-white transition-colors" />
                <span>Call us</span>
              </button>
            ) : (
              <a
                href="tel:+971524474422"
                className="w-full sm:w-[320px] md:w-[360px] inline-flex items-center justify-center gap-3 py-3 sm:py-3.5 px-8 rounded-full border border-[#BFA16A] text-[#BFA16A] hover:bg-[#BFA16A] hover:text-white transition-all duration-300 font-poppins font-normal text-sm sm:text-base cursor-pointer group"
              >
                <Phone className="w-4 h-4 stroke-[1.75] text-[#BFA16A] group-hover:text-white transition-colors" />
                <span>Call us</span>
              </a>
            )}
          </div>
        </div>

        {/* Row 4: Bottom Sub-Footer Bar */}
        <div className="border-t border-[#2A2724] pt-8 flex flex-col md:flex-row items-center justify-between gap-5 font-poppins text-xs sm:text-[13px] text-[#9E9E9E]">
          
          {/* Left: Copyright & DED License */}
          <div className="flex flex-col items-center sm:items-start text-center sm:text-left space-y-1">
            <span>
              &copy; 2026 FS Advisory for Real Estate L.L.C. (trading as FS Real Estate Advisory). All rights reserved.
            </span>
            <span className="text-[#88857F]">
              DED License No: 1589638
            </span>
          </div>

          {/* Right: Legal Policies */}
          <div className="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-xs text-[#88857F]">
            <Link href="/privacy-policy" className="hover:text-[#BFA16A] transition-colors">
              Privacy Policy
            </Link>
            <span className="text-[#444]">&middot;</span>
            <Link href="/terms-conditions" className="hover:text-[#BFA16A] transition-colors">
              Terms &amp; Conditions
            </Link>
            <span className="text-[#444]">&middot;</span>
            <Link href="/disclaimer" className="hover:text-[#BFA16A] transition-colors">
              Disclaimer
            </Link>
            <span className="text-[#444]">&middot;</span>
            <Link href="/cookie-policy" className="hover:text-[#BFA16A] transition-colors">
              Cookie Policy
            </Link>
            <span className="text-[#444]">&middot;</span>
            <Link href="/kyc" className="hover:text-[#BFA16A] transition-colors">
              KYC Form
            </Link>
          </div>

        </div>

      </div>
    </footer>
  );
}
