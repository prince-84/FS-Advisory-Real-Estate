'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { Menu, X } from 'lucide-react';
import FaqSchema from '@/components/FaqSchema';

interface HeaderProps {
  onOpenBooking: () => void;
}

export default function Header({ onOpenBooking }: HeaderProps) {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const pathname = usePathname();

  const navItems = [
    { name: 'HOME', href: '/' },
    { name: 'ABOUT', href: '/about' },
    { name: 'ADVISORY', href: '/advisory' },
    { name: 'OPPORTUNITIES', href: '/opportunities' },
    { name: 'INSIGHTS', href: '/insights' },
    { name: 'SERVICES', href: '/services' },
    { name: 'CONTACT', href: '/contact' },
    { name: 'KYC FORM', href: '/kyc' },
  ];

  return (
    <header className="fixed top-0 left-0 right-0 z-50 shrink-0 bg-[#F9F7F2]/95 backdrop-blur-md border-b border-[#E8E3DA]/60 transition-all duration-300">
      <FaqSchema />
      <div className="max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20 h-20 flex items-center justify-between">
        
        {/* Brand Logo */}
        <Link href="/" className="flex items-center group py-1 shrink-0">
          {/* eslint-disable-next-html-element-suppression */}
          <img
            src="/logo.svg"
            alt="FS Real Estate Advisory"
            className="h-10 sm:h-[48px] w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]"
          />
        </Link>

        {/* Desktop Navigation Links */}
        <nav className="hidden lg:flex items-center space-x-5 xl:space-x-8 2xl:space-x-10">
          {navItems.map((item) => {
            const isActive = pathname === item.href || (item.href === '/' && pathname === '/');
            return (
              <Link
                key={item.name}
                href={item.href}
                className={`font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 relative py-1 ${
                  isActive
                    ? 'text-[#BFA16A]'
                    : 'text-[#4A4843] hover:text-[#BFA16A]'
                }`}
              >
                {item.name}
                {isActive && (
                  <span className="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#BFA16A] rounded-full animate-fade-in" />
                )}
              </Link>
            );
          })}
        </nav>

        {/* Header Right CTA Button */}
        <div className="hidden lg:flex items-center">
          <button
            onClick={onOpenBooking}
            className="px-6 py-3 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-[11px] font-bold tracking-[0.18em] uppercase shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 font-poppins"
          >
            BOOK STRATEGY SESSION
          </button>
        </div>

        {/* Mobile Menu Button */}
        <div className="lg:hidden flex items-center">
          <button
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            className="p-2 rounded-md text-[#2C2926] hover:text-[#BFA16A] focus:outline-none"
            aria-label="Toggle Navigation Menu"
          >
            {mobileMenuOpen ? <X size={26} /> : <Menu size={26} />}
          </button>
        </div>
      </div>

      {/* Mobile Menu Drawer */}
      {mobileMenuOpen && (
        <div className="lg:hidden bg-[#F9F7F2] border-b border-[#E8E3DA] px-6 pt-4 pb-8 space-y-4 animate-fade-in">
          <div className="flex flex-col space-y-4">
            {navItems.map((item) => {
              const isActive = pathname === item.href;
              return (
                <Link
                  key={item.name}
                  href={item.href}
                  onClick={() => setMobileMenuOpen(false)}
                  className={`font-inter font-normal text-[11px] leading-[100%] tracking-[0.05em] uppercase transition-colors duration-200 ${
                    isActive ? 'text-[#BFA16A]' : 'text-[#4A4843] hover:text-[#BFA16A]'
                  }`}
                >
                  {item.name}
                </Link>
              );
            })}
            <div className="pt-2">
              <button
                onClick={() => {
                  setMobileMenuOpen(false);
                  onOpenBooking();
                }}
                className="w-full py-3 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white text-xs font-bold tracking-widest uppercase shadow-sm font-poppins"
              >
                BOOK STRATEGY SESSION
              </button>
            </div>
          </div>
        </div>
      )}
    </header>
  );
}
