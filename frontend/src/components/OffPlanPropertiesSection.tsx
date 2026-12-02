'use client';

import React from 'react';

interface OffPlanPropertiesSectionProps {
  content?: {
    title?: string;
    subtitle?: string;
    body?: string;
    items?: Array<{ label: string; value: string }>;
  };
}

export default function OffPlanPropertiesSection({ content }: OffPlanPropertiesSectionProps = {}) {
  const mainTitle = content?.title || 'Off-Plan Properties in Dubai';
  const introBody = content?.body;

  return (
    <section id="off-plan-properties" className="w-full bg-white pt-2 sm:pt-4 pb-16 sm:pb-24 overflow-hidden">
      <div className="w-full max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20">
        <div className="space-y-8 sm:space-y-10 max-w-[1280px]">
          {introBody ? (
            <div
              className="rich-text-content max-w-none"
              dangerouslySetInnerHTML={{ __html: introBody }}
            />
          ) : (
            <>
              {/* Section 1: Overview */}
              <div className="space-y-3.5 sm:space-y-4">
                <h2 className="font-inter font-semibold text-2xl sm:text-[28px] lg:text-[32px] text-[#1C1B1A] leading-tight tracking-tight">
                  {mainTitle}
                </h2>
                <div className="space-y-3.5 sm:space-y-4 font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  <p>
                    Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate, largely because it combines the lowest entry price, instalment-based payments during construction, and strong potential for capital appreciation by the time the project is handed over.
                  </p>
                  <p>
                    Offplans.com lists more than 2,000 live off-plan projects from Dubai's leading developers, complete with verified pricing, detailed payment plans, and floor plans, giving investors a single, reliable source to research and compare opportunities across the city.
                  </p>
                  <p>
                    If you are new to off-plan investing, we recommend starting with our complete Off-Plan Dubai Guide, browsing our curated list of off-plan projects in Dubai and off-plan apartments in Dubai, comparing payment plans across developers, or exploring the full catalogue of live off-plan projects currently on the market.
                  </p>
                </div>
              </div>

              {/* Section 2: Why Buy */}
              <div className="space-y-3.5 sm:space-y-4">
                <h3 className="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                  Why Buy Off-Plan Property in Dubai?
                </h3>
                <p className="font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  Off-plan is the preferred entry point for most investors because it brings together several distinct advantages in a single transaction:
                </p>
                <ul className="list-disc pl-5 sm:pl-6 space-y-2.5 font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  <li>
                    Lower entry price. Off-plan units are typically priced below comparable ready properties, since developers offer launch-stage pricing to attract early buyers.
                  </li>
                  <li>
                    Staged payments. Rather than paying the full purchase price upfront, buyers pay in instalments spread across the construction period, keeping capital available for other investments.
                  </li>
                  <li>
                    Favourable tax environment. Dubai imposes no annual property tax, no tax on rental income, and no capital gains tax, allowing investors to retain a greater share of their returns.
                  </li>
                  <li>
                    Golden Visa eligibility. A property purchase of AED 2 million or more can qualify the buyer for a 10-year UAE Golden Visa, offering long-term residency benefits.
                  </li>
                  <li>
                    Escrow-protected payments. Every off-plan payment is held in a government-regulated escrow account and released to the developer only once construction milestones have been independently certified, ensuring that funds are tied directly to verified progress on site.
                  </li>
                </ul>
                <p className="font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  Together, these factors make off-plan property one of the most accessible and structurally protected ways to enter the Dubai real estate market, whether for personal use or investment purposes.
                </p>
              </div>

              {/* Section 3: How to Buy */}
              <div className="space-y-3.5 sm:space-y-4">
                <h3 className="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                  How to Buy an Off-Plan Property in Dubai
                </h3>
                <p className="font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  The purchasing process is transparent and well-regulated, and it is open to international buyers with no residency requirement. It generally follows five key stages:
                </p>
                <ol className="list-decimal pl-5 sm:pl-6 space-y-2.5 font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  <li>
                    Shortlist and compare. Identify suitable projects based on community, developer reputation, budget, and expected handover date, and compare the available payment plans.
                  </li>
                  <li>
                    Reserve the unit. Pay a booking fee and sign the developer's reservation form to secure your chosen unit.
                  </li>
                  <li>
                    Sign the Sales & Purchase Agreement (SPA). Formalise the purchase and pay the initial down payment, usually between 10% and 20% of the property value.
                  </li>
                  <li>
                    Register with the Dubai Land Department. Pay the applicable registration fee and receive your Oqood, the interim title document confirming your ownership during the off-plan period.
                  </li>
                  <li>
                    Complete the payment plan and take handover. Continue instalment payments through the construction period, then receive the finished unit along with the full title deed upon completion.
                  </li>
                </ol>
              </div>

              {/* Section 4: Off-Plan vs. Ready */}
              <div className="space-y-3.5 sm:space-y-4">
                <h3 className="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                  Off-Plan vs. Ready Property in Dubai
                </h3>
                <div className="space-y-3.5 sm:space-y-4 font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  <p>
                    Both off-plan and ready properties have a place in a well-balanced investment strategy, and the right choice depends largely on an investor's goals and timeline.
                  </p>
                  <p>
                    A ready property generates rental income immediately and allows buyers to inspect the exact unit before purchase, but it typically requires a larger upfront payment and comes at a higher overall price point. An off-plan property, by contrast, trades that immediate income for a lower entry cost, a longer and more manageable payment schedule, and the opportunity for the property's value to appreciate before the buyer even takes possession.
                  </p>
                  <p>
                    Many experienced investors in Dubai use both strategies in tandem — allocating capital to off-plan projects to build a growing portfolio over time, while relying on ready units to maintain steady rental cash flow. We encourage you to browse our full range of off-plan projects to compare current prices, developers, and payment structures side by side.
                  </p>
                </div>
              </div>

              {/* Section 5: Popular Off-Plan Areas */}
              <div className="space-y-3.5 sm:space-y-4">
                <h3 className="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                  Popular Off-Plan Areas in Dubai
                </h3>
                <ul className="list-disc pl-5 sm:pl-6 space-y-2 font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  <li>Dubai Marina</li>
                  <li>Business Bay</li>
                  <li>Downtown Dubai</li>
                  <li>Dubai Creek Harbour</li>
                  <li>Dubai Hills Estate</li>
                  <li>Jumeirah Village Circle (JVC)</li>
                  <li>Dubai South</li>
                  <li>Palm Jumeirah</li>
                </ul>
              </div>

              {/* Section 6: Leading Developers */}
              <div className="space-y-3.5 sm:space-y-4">
                <h3 className="font-inter font-semibold text-xl sm:text-2xl text-[#1C1B1A] leading-snug tracking-tight">
                  Leading Off-Plan Developers in Dubai
                </h3>
                <ul className="list-disc pl-5 sm:pl-6 space-y-2 font-inter font-light text-[15px] sm:text-base leading-[1.75] text-[#2C2A29]">
                  <li>Emaar</li>
                  <li>DAMAC</li>
                  <li>Sobha</li>
                  <li>Binghatti</li>
                  <li>Nakheel</li>
                  <li>Danube</li>
                </ul>
              </div>
            </>
          )}
        </div>
      </div>
    </section>
  );
}
