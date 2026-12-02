'use client';

import React, { useState } from 'react';
import { useRouter } from 'next/navigation';
import { X, CheckCircle2, ShieldCheck, Clock, Calendar } from 'lucide-react';
import { buildKeyRequirement, getTrackingContext, sendLeadToCrm } from '@/utils/crmWebhook';

interface BookingModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function BookingModal({ isOpen, onClose }: BookingModalProps) {
  const router = useRouter();
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    interest: 'Acquisition Advisory',
    message: '',
  });
  const [marketingConsent, setMarketingConsent] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitted, setSubmitted] = useState(false);

  if (!isOpen) return null;

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);

    const tracking = getTrackingContext();
    // Message, question answer, and checkbox marketing consent separated by pipe sign (|)
    const keyRequirement = buildKeyRequirement(formData.message, formData.interest, marketingConsent);

    const crmPayload = {
      name: formData.name,
      phone: formData.phone,
      email: formData.email,
      source: 'Website',
      sub_source: 'FS Real Estate Advisory',
      utm_campaign: tracking.utm_campaign,
      campaign_url: tracking.campaign_url,
      project: '',
      developer: '',
      community: '',
      property_type: '',
      key_requirement: keyRequirement,
      activity_description: 'Consultation booking requested via modal',
    };

    // 1. Direct client-side dispatch to n8n CRM webhook
    sendLeadToCrm(crmPayload);

    // 2. Submit to backend API which saves to DB & forwards server-to-server to webhook
    try {
      const apiUrl = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';
      const res = await fetch(`${apiUrl}/api/v1/public/consultations`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          ...crmPayload,
          full_name: formData.name,
          service_interest: formData.interest,
          interest: formData.interest,
          message: formData.message,
          marketing_consent: marketingConsent,
        }),
      });

      if (!res.ok) {
        console.warn('Backend server response:', res.statusText);
      }
    } catch (err) {
      console.log('Sending consultation locally:', err);
    } finally {
      setIsSubmitting(false);
      resetAndClose();
      router.push('/thank-you');
    }
  };

  const resetAndClose = () => {
    setSubmitted(false);
    setFormData({
      name: '',
      email: '',
      phone: '',
      interest: 'Acquisition Advisory',
      message: '',
    });
    onClose();
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-md p-4 animate-fade-in overflow-y-auto">
      <div className="bg-[#F9F7F2] rounded-2xl max-w-xl w-full p-8 shadow-2xl border border-[#E8E3DA] relative my-8">
        
        {/* Close Button */}
        <button
          onClick={resetAndClose}
          className="absolute top-6 right-6 text-[#6E6C68] hover:text-[#1C1B1A] transition-colors p-2 rounded-full hover:bg-[#E8E3DA]/50"
          aria-label="Close modal"
        >
          <X size={20} />
        </button>

        {submitted ? (
          <div className="text-center py-8 space-y-6 animate-fade-in">
            <div className="w-16 h-16 mx-auto rounded-full bg-[#B89562]/15 text-[#B89562] flex items-center justify-center">
              <CheckCircle2 size={36} />
            </div>
            
            <div className="space-y-2">
              <h3 className="font-serif-luxury text-3xl font-medium text-[#1C1B1A]">
                Strategy Session Requested
              </h3>
              <p className="text-sm text-[#666461] max-w-md mx-auto leading-relaxed">
                Thank you, <span className="font-semibold text-[#1C1B1A]">{formData.name}</span>. Senior Real Estate Executive will reach out to you directly within 24 business hours.
              </p>
            </div>

            <div className="pt-4">
              <button
                onClick={resetAndClose}
                className="px-8 py-3 rounded-full bg-[#B89562] text-white text-xs font-bold tracking-widest uppercase hover:bg-[#A58352] transition-colors"
              >
                Close Window
              </button>
            </div>
          </div>
        ) : (
          <div className="space-y-6">
            <div className="space-y-2">
              <span className="text-[10px] font-bold tracking-[0.25em] text-[#B89562] uppercase block">
                CONFIDENTIAL & INDEPENDENT
              </span>
              <h2 className="font-serif-luxury text-3xl text-[#1C1B1A] font-medium leading-tight">
                Book a Strategy Session
              </h2>
              <p className="text-xs text-[#666461] leading-relaxed">
                Speak directly with senior UAE real estate advisors. Tailored guidance for high-net-worth acquisitions and portfolio strategy.
              </p>
            </div>

            <form onSubmit={handleSubmit} className="space-y-4">
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                    Full Name *
                  </label>
                  <input
                    type="text"
                    required
                    placeholder="e.g. Alexander Wright"
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    className="w-full px-4 py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                  />
                </div>

                <div>
                  <label className="block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                    Email Address *
                  </label>
                  <input
                    type="email"
                    required
                    placeholder="alexander@domain.com"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    className="w-full px-4 py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                  />
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                    Phone Number *
                  </label>
                  <input
                    type="tel"
                    required
                    placeholder="+971 52 447 4422"
                    value={formData.phone}
                    onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                    className="w-full px-4 py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                  />
                </div>

                <div>
                  <label className="block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                    Primary Interest
                  </label>
                  <select
                    value={formData.interest}
                    onChange={(e) => setFormData({ ...formData, interest: e.target.value })}
                    className="w-full px-4 py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                  >
                    <option value="Acquisition Advisory">Luxury Villa Acquisition</option>
                    <option value="Off-Plan Investment">Off-Plan Portfolio Investment</option>
                    <option value="Private Office Advisory">Family Office Advisory</option>
                    <option value="Asset Management">Asset Management & Sales</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-[11px] font-bold tracking-wider text-[#4A4843] uppercase mb-1">
                  Message / Requirements (Optional)
                </label>
                <textarea
                  rows={3}
                  placeholder="Share any specific areas (e.g. Palm Jumeirah, Emirates Hills) or timeline..."
                  value={formData.message}
                  onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                  className="w-full px-4 py-3 rounded-lg border border-[#D8CEBE] bg-white text-sm text-[#1C1B1A] focus:outline-none focus:border-[#B89562]"
                />
              </div>

              {/* Marketing Consent Checkbox */}
              <label className="flex items-start gap-3 cursor-pointer group select-none text-left pt-1">
                <input
                  type="checkbox"
                  checked={marketingConsent}
                  onChange={(e) => setMarketingConsent(e.target.checked)}
                  className="mt-0.5 w-4 h-4 rounded border-[#D8CEBE] text-[#B89562] focus:ring-[#B89562] focus:ring-offset-0 cursor-pointer accent-[#B89562] shrink-0"
                />
                <span className="font-inter text-xs text-[#555] group-hover:text-[#222] transition-colors leading-relaxed">
                  Yes, send me Dubai property market updates and new launch alerts by email. I can unsubscribe at any time. (Optional &mdash; you&rsquo;ll still get a reply without this.)
                </span>
              </label>

              <div className="flex items-center justify-between pt-2">
                <div className="flex items-center gap-2 text-[#6E6C68] text-xs">
                  <ShieldCheck size={16} className="text-[#B89562]" />
                  <span>100% Strict Confidentiality Guaranteed</span>
                </div>

                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="px-8 py-3.5 rounded-md bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white text-xs font-bold tracking-[0.18em] uppercase shadow-md transition-all duration-300 transform hover:-translate-y-0.5"
                >
                  {isSubmitting ? 'Submitting...' : 'Confirm Request'}
                </button>
              </div>
            </form>
          </div>
        )}
      </div>
    </div>
  );
}
