import { PageItem } from '@/types/cms';

export const INITIAL_CORE_PAGES: PageItem[] = [
  {
    id: 'core-home',
    title: 'Home Page',
    slug: 'home',
    status: 'Published',
    template: 'Home',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Core System',
    metaTitle: 'FS Real Estate | Premier Luxury Properties & Advisory Dubai',
    metaDescription: 'Independent luxury real estate advisory and curated property investment opportunities for families and investors across Dubai and the UAE.',
    metaKeywords: 'dubai real estate, luxury property, property advisory, dubai villas, penthouses, real estate investment',
    blocks: [
      {
        id: 'home-hero',
        type: 'text',
        sectionKey: 'HeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Hero Section',
          isVisible: true,
          subtitle: 'ADVISORY FIRST. ALWAYS.',
          title: 'BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.',
          body: 'Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.',
          buttonText: 'BOOK CONSULTATION',
          buttonUrl: '/contact',
          secondaryButtonText: 'EXPLORE OPPORTUNITIES',
          secondaryButtonUrl: '/opportunities',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'h-img-1',
              url: '/home_hero.png',
              alt: 'Luxury Villa Showcase',
              caption: 'Primary Hero Background (/home_hero.png)'
            }
          ]
        },
      },
      {
        id: 'home-stats',
        type: 'section',
        sectionKey: 'HomeStatsSection',
        isVisible: true,
        content: {
          sectionName: '2. Home Key Statistics Bar',
          isVisible: true,
          title: 'Advisory Performance Metrics',
          body: '500+ Families Advised • AED 1.2B+ Transaction Value • 100% Client First Approach • 10+ Years of Experience',
          bgColor: 'accent-light',
          items: [
            {
              label: '500+',
              value: 'Families Advised',
            },
            {
              label: 'AED 1.2B+',
              value: 'Transaction Value',
            },
            {
              label: '100%',
              value: 'Client First Approach',
            },
            {
              label: '10+',
              value: 'Years of Experience',
            },
          ],
          images: []
        },
      },
      {
        id: 'home-whoweare',
        type: 'text',
        sectionKey: 'WhoWeAreHomeSection',
        isVisible: true,
        content: {
          sectionName: '3. Who We Are Section',
          isVisible: true,
          subtitle: 'WHO WE ARE',
          title: 'We don\'t sell properties. We build strategies.',
          body: 'Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.',
          buttonText: 'LEARN MORE ABOUT US',
          buttonUrl: '/about',
          alignment: 'left',
          bgColor: 'white',
          items: [
            {
              label: 'Goal-Focused',
              value: 'Solutions aligned with your vision',
              icon: '/g.png',
            },
            {
              label: 'Market Insight',
              value: 'Data-driven analysis for confident decisions',
              icon: '/mar.png',
            },
            {
              label: 'Independent advice',
              value: 'Unbiased guidance that protects your Intersets.',
              icon: '/ind.png',
            },
          ],
          images: [
            {
              id: 'whoweare-img-1',
              url: '/whoweare.png',
              alt: 'Who We Are Villa Showcase',
              caption: 'Right Side Villa & Pool Showcase (/whoweare.png)',
            },
          ],
        },
      },
      {
        id: 'home-opportunities',
        type: 'section',
        sectionKey: 'FeaturedOpportunitiesSection',
        isVisible: true,
        content: {
          sectionName: '4. Featured Opportunities Section',
          isVisible: true,
          subtitle: 'FEATURED OPPORTUNITIES',
          title: 'Curated opportunities for your goals.',
          buttonText: 'View Opportunity',
          buttonUrl: '/opportunities',
          bgColor: 'white',
          items: [
            {
              label: 'The Valley',
              subtitle: 'By Emaar',
              badge: 'FAMILY LIVING',
              score: '92',
              value: 'A master-planned community designed for modern families.',
              image: '/the vally.png',
              link: '/opportunities'
            },
            {
              label: 'Grand Polo Club & Resort',
              subtitle: 'By Emaar',
              badge: 'LIFESTYLE',
              score: '89',
              value: 'Inspired by equestrian living and crafted for exceptional lifestyles.',
              image: '/grndpolo.png',
              link: '/opportunities'
            },
            {
              label: 'Dubai Hills Estate',
              subtitle: 'By Emaar',
              badge: 'FAMILY LIVING',
              score: '87',
              value: 'Green spaces, great schools and connected living.',
              image: '/dubaihill.png',
              link: '/opportunities'
            }
          ],
          images: [
            {
              id: 'opp-img-1',
              url: '/the vally.png',
              alt: 'The Valley by Emaar',
              caption: 'The Valley (Score: 92 | Family Living)'
            },
            {
              id: 'opp-img-2',
              url: '/grndpolo.png',
              alt: 'Grand Polo Club & Resort by Emaar',
              caption: 'Grand Polo Club & Resort (Score: 89 | Lifestyle)'
            },
            {
              id: 'opp-img-3',
              url: '/dubaihill.png',
              alt: 'Dubai Hills Estate by Emaar',
              caption: 'Dubai Hills Estate (Score: 87 | Family Living)'
            }
          ]
        },
      },
      {
        id: 'home-insights',
        type: 'section',
        sectionKey: 'InsightsSection',
        isVisible: true,
        content: {
          sectionName: '5. Market Insights Section',
          isVisible: true,
          subtitle: 'MARKET INSIGHTS',
          title: 'Intelligence that drives better decisions.',
          buttonText: 'Explore All Insights',
          buttonUrl: '/insights',
          bgColor: 'white',
          items: [
            {
              label: 'Market Outlook',
              value: 'dubai real estate market outlook 2024',
              image: '/outlook.png',
              link: '/insights'
            },
            {
              label: 'Investment Guide',
              value: 'villa vs apartment: which is right for you?',
              image: '/invest.png',
              link: '/insights'
            },
            {
              label: 'Buyer Guide',
              value: 'understanding payment plans in dubai',
              image: '/buyer.png',
              link: '/insights'
            },
            {
              label: 'Community Spotlight',
              value: 'why family living communities are in demand',
              image: '/spotlight.png',
              link: '/insights'
            }
          ],
          images: [
            {
              id: 'ins-img-1',
              url: '/outlook.png',
              alt: 'Market Outlook 2024',
              caption: 'Market Outlook (/outlook.png)'
            },
            {
              id: 'ins-img-2',
              url: '/invest.png',
              alt: 'Investment Guide: Villa vs Apartment',
              caption: 'Investment Guide (/invest.png)'
            },
            {
              id: 'ins-img-3',
              url: '/buyer.png',
              alt: 'Buyer Guide: Understanding Payment Plans',
              caption: 'Buyer Guide (/buyer.png)'
            },
            {
              id: 'ins-img-4',
              url: '/spotlight.png',
              alt: 'Community Spotlight: Family Living Communities',
              caption: 'Community Spotlight (/spotlight.png)'
            }
          ]
        },
      },
      {
        id: 'home-offplan',
        type: 'section',
        sectionKey: 'OffPlanPropertiesSection',
        isVisible: true,
        content: {
          sectionName: '6. Off-Plan Properties in Dubai',
          isVisible: true,
          subtitle: 'OFF-PLAN GUIDE & PROJECTS',
          title: 'Off-Plan Properties in Dubai',
          body: 'Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate.',
          buttonText: 'EXPLORE OFF-PLAN PROJECTS',
          buttonUrl: '/opportunities',
          bgColor: 'white',
          items: [
            {
              label: 'Lower Entry Price',
              value: 'Off-plan units are typically priced below comparable ready properties.',
            },
            {
              label: 'Staged Payments',
              value: 'Instalments spread across the construction period.',
            },
            {
              label: 'Capital Appreciation',
              value: 'Strong potential for capital growth upon project handover.',
            },
          ],
          images: [],
        },
      },
      {
        id: 'home-reviews',
        type: 'section',
        sectionKey: 'ReviewsHomeSection',
        isVisible: true,
        content: {
          sectionName: '7. Client Reviews Section',
          isVisible: true,
          subtitle: 'REVIEWS',
          title: 'WHAT OUR CLIENTS SAY',
          buttonText: 'READ MORE REVIEWS',
          buttonUrl: '/about',
          bgColor: 'white',
          items: [
            {
              label: 'Omer Khan',
              subtitle: 'Verified Client',
              badge: '5',
              value: "I was looking at the real estate market of Dubai and got in contact with Ms. Hana Taghdis of FS Advisory. She showed me multiple projects and finally I was able to select a unit of my choice. I've had a great experience..",
              image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&h=150&q=80',
            },
            {
              label: 'Nathalie Syvak',
              subtitle: 'Verified Client',
              badge: '5',
              value: 'Our real estate agent is Yulia Kravchenko, we are very pleased with her work and I would like to note her approach to the client. Starting from the first conversation, where I was asked all the necessary questions..',
              image: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&h=150&q=80',
            },
            {
              label: 'Mike Mike',
              subtitle: 'Verified Client',
              badge: '5',
              value: 'Ultimate admiration! I wanted to know more about the real estate business in Dubai. God sent me a unique intelligent young lady Yulia Kravchenko, who has undoubtedly the utmost competence in this skill. Very content..',
              image: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&h=150&q=80',
            },
            {
              label: 'Giuseppe Iorio',
              subtitle: 'Verified Client',
              badge: '5',
              value: 'Nadia is the person to talk with. She loves her job and is really prepared for any question you may have. Love makes business with her and hopefully we will make so many more..',
              image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&h=150&q=80',
            },
          ],
          images: [],
        },
      },
      {
        id: 'home-buyerguide',
        type: 'section',
        sectionKey: 'BuyerGuideHomeSection',
        isVisible: true,
        content: {
          sectionName: '8. Buyer Guide & FAQ Section',
          isVisible: true,
          subtitle: 'BUYER GUIDE',
          title: 'FREQUENTLY ASKED QUESTIONS',
          body: 'Answers to common questions about buying off-plan and ready properties in Dubai.',
          buttonText: 'DOWNLOAD BUYER GUIDE',
          buttonUrl: '/market-insights',
          bgColor: 'white',
          items: [
            {
              label: 'What Does "Off-Plan" Actually Mean?',
              value: 'Buying off-plan means purchasing a property before it is constructed or during its construction phase, directly from the developer based on architectural drawings, specifications, and building timelines.',
            },
            {
              label: 'How Do Off-Plan Payment Plans Typically Work?',
              value: 'Developers offer structured payment plans tied to construction milestones. You pay an initial down payment (usually 10–20%), followed by linked installments throughout construction, and settle the final balance upon completion.',
            },
            {
              label: 'Can An Off-Plan Purchase Qualify Me For A UAE Residency Visa?',
              value: 'Yes. Properties valued at AED 750,000 or above may qualify the buyer for a standard UAE investor visa, while investments of AED 2,000,000 or more can qualify for the prestigious 10-year UAE Golden Visa.',
            },
            {
              label: 'How Are Off-Plan Buyer Payments Protected?',
              value: 'All off-plan buyer payments in the UAE are strictly regulated by authorities such as RERA in Dubai. Payments are deposited directly into legally designated project escrow accounts.',
            },
            {
              label: 'Which Cities And Areas See The Most Off-Plan Activity?',
              value: 'Dubai and Abu Dhabi lead the UAE off-plan market. The most active hotspots include Downtown Dubai, Dubai Creek Harbour, Palm Jumeirah, Business Bay, JVC, and Yas Island.',
            },
          ],
          images: [],
        },
      },
    ],
  },
  {
    id: 'core-about',
    title: 'About Us',
    slug: 'about',
    status: 'Published',
    template: 'About',
    isFixed: true,
    lastEdited: '1 hour ago',
    author: 'FS Core System',
    blocks: [
      {
        id: 'about-hero',
        type: 'text',
        sectionKey: 'AboutHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. About Hero Section',
          isVisible: true,
          subtitle: 'ABOUT FS ADVISORY',
          title: 'WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS.',
          body: 'FS Advisory was founded on a simple belief — that real estate decisions are too important to be based on sales pressure or incomplete information.\n\nWe are here to guide families and investors to build wealth and a better life through property.',
          buttonText: 'READ MORE',
          buttonUrl: '/contact',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'abt-img-1',
              url: '/about_hero.png',
              alt: 'FS Advisory Office Reception',
              caption: 'FS Advisory Office Reception (/about_hero.png)'
            }
          ]
        },
      },
      {
        id: 'about-stats',
        type: 'section',
        sectionKey: 'StatsSection',
        isVisible: true,
        content: {
          sectionName: '2. Track Record & Stats',
          isVisible: true,
          title: 'Track Record & Stats Bar',
          body: 'Client First • Families Advised • Transaction Value • Markets',
          bgColor: 'white',
          items: [
            {
              label: '10+',
              value: 'Client First',
            },
            {
              label: '500+',
              value: 'Families Advised',
            },
            {
              label: 'AED 1.2B+',
              value: 'Transaction Value',
            },
            {
              label: '3',
              value: 'Markets',
            },
          ],
          images: []
        },
      },
      {
        id: 'about-values',
        type: 'text',
        sectionKey: 'AboutSection',
        isVisible: true,
        content: {
          sectionName: '3. Our Values & Global Markets',
          isVisible: true,
          title: 'OUR VALUES',
          subtitle: 'OUR MARKETS',
          body: 'Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.',
          alignment: 'left',
          bgColor: 'white',
          items: [
            {
              label: 'Client First',
              value: 'Your goals come before everything else.',
              icon: '/client.png',
            },
            {
              label: 'Integrity',
              value: 'Independent advice you can trust.',
              icon: '/integrity.png',
            },
            {
              label: 'Excellence',
              value: 'We set high standards in everything we do.',
              icon: '/excellence.png',
            },
            {
              label: 'Long-Term Thinking',
              value: 'We build relationships that last.',
              icon: '/long term.png',
            },
          ],
          images: [
            {
              id: 'abt-img-dubai',
              url: '/dubai.png',
              alt: 'Dubai, UAE',
              caption: 'Dubai, UAE'
            },
            {
              id: 'abt-img-karachi',
              url: '/karachi.png',
              alt: 'Karachi, Pakistan',
              caption: 'Karachi, Pakistan'
            },
            {
              id: 'abt-img-miami',
              url: '/miami.png',
              alt: 'Miami, USA',
              caption: 'Miami, USA'
            }
          ]
        },
      },
    ],
  },
  {
    id: 'core-advisory',
    title: 'Advisory Services',
    slug: 'advisory',
    status: 'Published',
    template: 'Advisory',
    isFixed: true,
    lastEdited: '2 hours ago',
    author: 'FS Core System',
    blocks: [
      {
        id: 'advisory-hero',
        type: 'text',
        sectionKey: 'AdvisoryHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Advisory Hero Section',
          isVisible: true,
          title: 'OUR ADVISORY',
          subtitle: 'APPROACH',
          body: 'We follow a disciplined advisory framework to help you make confident real estate decisions.',
          buttonText: 'BOOK CONSULTATION',
          buttonUrl: '/contact',
          secondaryButtonText: 'EXPLORE OPPORTUNITIES',
          secondaryButtonUrl: '/opportunities',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'adv-hero-img',
              url: '/advisoryhero.png',
              alt: 'FS Real Estate Advisory Approach',
              caption: 'Primary Hero Background (/advisoryhero.png)'
            }
          ]
        },
      },
      {
        id: 'advisory-framework',
        type: 'section',
        sectionKey: 'AdvisoryFrameworkSection',
        isVisible: true,
        content: {
          sectionName: '2. Five-Step Advisory Framework',
          isVisible: true,
          title: 'Our Advisory Framework',
          body: 'We follow a disciplined advisory framework to help you make confident real estate decisions.',
          bgColor: 'white',
          items: [
            {
              badge: '01',
              label: 'Understand',
              value: 'We learn about your goals, lifestyle and investment objectives.',
              icon: '/understand.png',
            },
            {
              badge: '02',
              label: 'Analyses',
              value: 'We research the market and evaluate all variables.',
              icon: '/analyses.png',
            },
            {
              badge: '03',
              label: 'Curate',
              value: 'We shortlist the most relevant opportunities for you.',
              icon: '/curate.png',
            },
            {
              badge: '04',
              label: 'Advise',
              value: 'We provide independent recommendations with clarity.',
              icon: '/advise.png',
            },
            {
              badge: '05',
              label: 'Support',
              value: 'We stay with you beyond the purchase for the long run.',
              icon: '/support.png',
            },
          ],
          images: []
        },
      },
      {
        id: 'advisory-clients',
        type: 'text',
        sectionKey: 'WhoWeWorkWithSection',
        isVisible: true,
        content: {
          sectionName: '3. Who We Work With Section',
          isVisible: true,
          title: 'Who We Work With',
          body: '',
          alignment: 'center',
          bgColor: 'white',
          items: [
            {
              label: 'Families',
              value: 'Finding The Right Home In The Right Community.',
              icon: '/families.png',
            },
            {
              label: 'Investors',
              value: 'Building Wealth Through Strategic Real Estate Investments.',
              icon: '/investor.png',
            },
            {
              label: 'Global Clients',
              value: 'Cross-Border Advisory With Local Expertise You Can Trust.',
              icon: '/global.png',
            },
          ],
          images: []
        },
      },
      {
        id: 'advisory-banner',
        type: 'button',
        sectionKey: 'AdvisoryStrategyBannerSection',
        isVisible: true,
        content: {
          sectionName: '4. Strategy Call-to-Action Banner',
          isVisible: true,
          subtitle: 'STRATEGY THAT WORKS',
          title: 'Independent. Objective.',
          body: 'Aligned With Your Goals.',
          buttonText: 'BOOK STRATEGY SESSION',
          buttonUrl: '/contact',
          alignment: 'left',
          bgColor: 'white',
          items: [
            {
              label: 'UAE MARKET EXPERTISE',
              subtitle: 'UAE MARKET',
              badge: 'EXPERTISE',
              value: 'In-depth local insight.',
              icon: '/uae market.png',
            },
            {
              label: 'DATA-DRIVEN STRATEGY',
              subtitle: 'DATA-DRIVEN',
              badge: 'STRATEGY',
              value: 'Clarity in every decision.',
              icon: '/datadriven.png',
            },
            {
              label: 'YOUR GOALS, OUR FOCUS',
              subtitle: 'YOUR GOALS,',
              badge: 'OUR FOCUS',
              value: 'Tailored strategies that deliver.',
              icon: '/goals.png',
            },
          ],
          images: [
            {
              id: 'banner-img-1',
              url: '/pillarimg.png',
              alt: 'FS Advisory Strategy Architecture',
              caption: 'Right Side Architecture Building (/pillarimg.png)'
            },
            {
              id: 'banner-img-2',
              url: '/fs.png',
              alt: 'FS Monogram Watermark',
              caption: 'FS Watermark Monogram (/fs.png)'
            }
          ]
        },
      },
      {
        id: 'advisory-areas',
        type: 'text',
        sectionKey: 'AreasOfAdvisorySection',
        isVisible: true,
        content: {
          sectionName: '5. Our Areas of Advisory Section',
          isVisible: true,
          title: 'Our Areas of Advisory',
          alignment: 'center',
          bgColor: 'white',
          items: [
            {
              label: 'Family Advisory',
              value: 'Family Advisory',
              icon: '/famm.png',
            },
            {
              label: 'Investment Advisory',
              value: 'Investment Advisory',
              icon: '/investment (2).png',
            },
            {
              label: 'Portfolio Advisory',
              value: 'Portfolio Advisory',
              icon: '/portfolio.png',
            },
            {
              label: 'Cross-Border Advisory',
              value: 'Cross-Border Advisory',
              icon: '/explore.png',
            },
          ],
          images: []
        },
      },
    ],
  },
  {
    id: 'core-opportunities',
    title: 'Opportunities',
    slug: 'opportunities',
    status: 'Published',
    template: 'Opportunities',
    isFixed: true,
    lastEdited: 'Yesterday',
    author: 'FS Core System',
    blocks: [
      {
        id: 'opp-hero',
        type: 'text',
        sectionKey: 'OpportunitiesHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Opportunities Hero Section',
          isVisible: true,
          title: 'CURATED REAL ESTATE',
          subtitle: 'OPPORTUNITIES',
          body: 'Every opportunity is evaluated through our proprietary framework to ensure it aligns with your goals for lifestyle and value',
          buttonText: 'EXPLORE OPPORTUNITIES',
          buttonUrl: '/opportunities',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'opp-hero-img',
              url: '/opportunityhero.png',
              alt: 'Curated Real Estate Opportunities',
              caption: 'Primary Hero Villa Background (/opportunityhero.png)'
            }
          ]
        },
      },
      {
        id: 'opp-categories',
        type: 'section',
        sectionKey: 'OpportunitiesSection',
        isVisible: true,
        content: {
          sectionName: '2. Explore Opportunities By',
          isVisible: true,
          title: 'EXPLORE OPPORTUNITIES BY',
          subtitle: 'OPPORTUNITIES',
          body: 'Discover properties and communities that match your lifestyle, your goals, and your vision for the future.',
          buttonText: 'visit properties.fsadvisory.ae',
          buttonUrl: 'https://properties.fsadvisory.ae',
          bgColor: 'white',
          items: [
            {
              label: 'Family Living',
              value: 'Communities designed for families and long-term happiness.',
              image: '/fam_livin.png',
              icon: '/Layer_1.png',
            },
            {
              label: 'Investment',
              value: 'High-potential opportunities focused on capital growth and rental returns.',
              image: '/investment.png',
              icon: '/Layer_1 (1).png',
            },
            {
              label: 'Luxury',
              value: 'Exceptional properties for those who seek the finest in lifestyle and design.',
              image: '/luxury.png',
              icon: '/Layer_1 (2).png',
            },
          ],
          images: [
            {
              id: 'opp-laptop-ss',
              url: '/laptop_Ss.png',
              alt: 'FS Advisory Platform Screenshot',
              caption: 'Platform Screenshot (/laptop_Ss.png)'
            },
            {
              id: 'opp-laptop-frame',
              url: '/laptopimg.png',
              alt: 'Laptop Frame Overlay',
              caption: 'Laptop Bezel Frame (/laptopimg.png)'
            }
          ]
        },
      },
      {
        id: 'opp-platform',
        type: 'section',
        sectionKey: 'OpportunitiesPlatformSection',
        isVisible: true,
        content: {
          sectionName: '3. Platform Showcase & Key Pillars',
          isVisible: true,
          subtitle: 'OPPORTUNITIES',
          title: 'EXPLORE ALL OPPORTUNITIES',
          body: 'ON OUR DEDICATED PLATFORM.',
          buttonText: 'visit properties.fsadvisory.ae',
          buttonUrl: 'https://properties.fsadvisory.ae',
          bgColor: 'white',
          items: [
            {
              label: 'Expert Analysis',
              subtitle: 'Data-Driven Insight',
              value: 'For Every Opportunity',
              icon: '/expert_analysis.png',
            },
            {
              label: 'Transparent Process',
              subtitle: 'Clear Information And',
              value: 'Complete Transparency.',
              icon: '/transparent.png',
            },
            {
              label: 'Better Decisions',
              subtitle: 'Guidance That Helps You',
              value: 'Invest With Confidence',
              icon: '/better_dec.png',
            },
          ],
          images: [
            {
              id: 'plat-laptop-ss',
              url: '/laptop_Ss.png',
              alt: 'FS Advisory Platform Screenshot',
              caption: 'Platform Screenshot (/laptop_Ss.png)'
            },
            {
              id: 'plat-laptop-frame',
              url: '/laptopimg.png',
              alt: 'Laptop Frame Overlay',
              caption: 'Laptop Bezel Frame (/laptopimg.png)'
            }
          ]
        },
      },
    ],
  },
  {
    id: 'core-services',
    title: 'Services',
    slug: 'services',
    status: 'Published',
    template: 'Services',
    isFixed: true,
    lastEdited: '2 days ago',
    author: 'FS Core System',
    blocks: [
      {
        id: 'serv-hero',
        type: 'text',
        sectionKey: 'ServicesHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Services Hero Section',
          isVisible: true,
          title: 'COMPREHENSIVE SERVICES, BEYOND REAL ESTATE',
          subtitle: 'COMPREHENSIVE SERVICES',
          body: 'From advisory and management to legal and immigration support, our services are designed to protect your interests and simplify your journey across the UAE.',
          buttonText: 'BOOK STRATEGY SESSION',
          buttonUrl: '/contact',
          secondaryButtonText: 'VIEW OUR SERVICES',
          secondaryButtonUrl: '#services-list',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'serv-hero-img',
              url: '/servicehero.png',
              alt: 'Luxury Architecture & Interior',
              caption: 'Services Hero Background (/servicehero.png)'
            }
          ]
        },
      },
      {
        id: 'serv-disciplines',
        type: 'section',
        sectionKey: 'ServicesDisciplinesSection',
        isVisible: true,
        content: {
          sectionName: '2. Six Core Advisory Disciplines & Banner',
          isVisible: true,
          title: 'Every service your investment in the UAE will ever need, under one advisory',
          subtitle: 'Six disciplines, one point of contact nothing gets missed.',
          buttonText: 'View All Services',
          buttonUrl: '/services',
          bannerTitle: 'Need A Service Tailored To Your Needs?',
          bannerBody: 'Tell us where you\'re starting from we\'ll map the advisory, legal and visa steps that apply to you.',
          bannerButtonText: 'Book Strategy Session',
          bannerButtonUrl: '/contact',
          bgColor: 'white',
          items: [
            {
              badge: '01',
              label: 'Property Advisory',
              value: 'Independent advisory for buying, investing and building a resilient property portfolio.',
              link: '/services'
            },
            {
              badge: '02',
              label: 'Property Management',
              value: 'End-to-end management for residential and investment properties, handled with care.',
              link: '/services'
            },
            {
              badge: '03',
              label: 'Golden Visa Assistance',
              value: 'We help you secure your UAE Golden Visa through qualifying property investment.',
              link: '/services'
            },
            {
              badge: '04',
              label: 'Investor Visa Assistance',
              value: 'Guidance and support for investor visa pathways and long-term residency in the UAE.',
              link: '/services'
            },
            {
              badge: '05',
              label: 'Power of Attorney',
              value: 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.',
              link: '/services'
            },
            {
              badge: '06',
              label: 'Estate & Succession Planning',
              value: 'Wills, asset protection and succession planning built around peace of mind.',
              link: '/services'
            }
          ],
          images: [
            {
              id: 'serv-monogram',
              url: '/fs.png',
              alt: 'FS Monogram Watermark',
              caption: 'FS Watermark & Monogram Asset (/fs.png)'
            }
          ]
        },
      },
    ],
  },
  {
    id: 'core-insights',
    title: 'Insights',
    slug: 'insights',
    status: 'Published',
    template: 'Insights',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Core System',
    blocks: [
      {
        id: 'ins-hero',
        type: 'text',
        sectionKey: 'InsightsHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Insights Hero Section',
          isVisible: true,
          subtitle: 'MARKET INSIGHTS',
          title: 'INTELLIGENCE THAT DRIVES BETTER DECISIONS.',
          body: 'Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.',
          buttonText: 'EXPLORE ALL INSIGHTS',
          buttonUrl: '/market-insights',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'ins-hero-img',
              url: '/insight_hero.png',
              alt: 'Insights Hero Banner',
              caption: 'Dubai Skyline Insights (/insight_hero.png)'
            }
          ]
        },
      },
      {
        id: 'ins-cards',
        type: 'section',
        sectionKey: 'InsightsCardsSection',
        isVisible: true,
        content: {
          sectionName: '2. Insights Cards Grid',
          isVisible: true,
          subtitle: 'MARKET INSIGHTS',
          title: 'Intelligence that drives better decisions.',
          buttonText: 'Explore All Insights',
          buttonUrl: '/market-insights',
          bgColor: 'white',
          items: [
            {
              label: 'Market Outlook',
              value: 'dubai real estate market outlook 2024',
              image: '/outlook.png',
              link: '/market-insights'
            },
            {
              label: 'Investment Guide',
              value: 'villa vs apartment: which is right for you?',
              image: '/invest.png',
              link: '/market-insights'
            },
            {
              label: 'Buyer Guide',
              value: 'understanding payment plans in dubai',
              image: '/buyer.png',
              link: '/market-insights'
            },
            {
              label: 'Community Spotlight',
              value: 'why family living communities are in demand',
              image: '/spotlight.png',
              link: '/market-insights'
            }
          ],
          images: []
        },
      },
    ],
  },
  {
    id: 'core-market-insights',
    title: 'Market Insights',
    slug: 'market-insights',
    status: 'Published',
    template: 'Insights',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Core System',
    blocks: [
      {
        id: 'mkt-hero',
        type: 'text',
        sectionKey: 'MarketInsightsHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Market Insights Hero Section',
          isVisible: true,
          subtitle: 'MARKET INTELLIGENCE',
          title: 'INSIGHTS THAT KEEP YOU AHEAD',
          body: 'Stay informed with the latest market trends, expert analysis and investment guides from across the UAE.',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'mkt-hero-img',
              url: '/marketinsight_hero.png',
              alt: 'Market Insights Hero Banner',
              caption: 'Market Insights Architecture (/marketinsight_hero.png)'
            }
          ]
        },
      },
      {
        id: 'mkt-grid',
        type: 'section',
        sectionKey: 'MarketInsightsGridSection',
        isVisible: true,
        content: {
          sectionName: '2. Market Insights Filter & Grid',
          isVisible: true,
          title: 'Market Insights & Research Grid',
          body: 'Filter and search through our comprehensive library of Dubai real estate reports.',
          bgColor: 'white',
          items: [
            {
              label: 'DUBAI REAL ESTATE MARKET OUTLOOK 2026',
              subtitle: 'JAN 10, 2026',
              badge: 'MARKET OUTLOOK',
              value: 'Key trends, price movements and what investors should watch this year.',
              image: '/marketoutlook2.png',
            },
            {
              label: 'VILLA VS APARTMENT: WHICH IS RIGHT FOR YOU?',
              subtitle: 'JAN 28, 2026',
              badge: 'BUYER GUIDES',
              value: 'A complete comparison to help you make the right choice for your lifestyle.',
              image: '/buyersguide2.png',
            },
            {
              label: 'UNDERSTANDING PAYMENT PLANS IN DUBAI',
              subtitle: 'DEC 15, 2026',
              badge: 'INVESTMENT GUIDES',
              value: 'Types of payment plans and how to choose wisely for your investment.',
              image: '/investment guide.png',
            },
            {
              label: 'WHY FAMILY LIVING COMMUNITIES ARE IN DEMAND',
              subtitle: 'JAN 10, 2026',
              badge: 'COMMUNITY INSIGHT',
              value: 'What makes these communities ideal for the future of family life.',
              image: '/community spotlight.png',
            },
          ],
          images: []
        },
      },
    ],
  },
  {
    id: 'core-contact',
    title: 'Contact Us',
    slug: 'contact',
    status: 'Published',
    template: 'Contact',
    isFixed: true,
    lastEdited: '4 days ago',
    author: 'FS Core System',
    blocks: [
      {
        id: 'cnt-hero',
        type: 'text',
        sectionKey: 'ContactHeroSection',
        isVisible: true,
        content: {
          sectionName: '1. Contact & Strategy Overview',
          isVisible: true,
          title: 'Let\'s Build Your Property Strategy',
          subtitle: 'Free 30-Minute Confidential Consultation',
          body: 'Speak directly with a senior property advisor to review your investment criteria, existing holdings, and upcoming market opportunities.',
          alignment: 'left',
          bgColor: 'white',
          images: [
            {
              id: 'cnt-office',
              url: 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
              alt: 'Business Bay Office Dubai',
              caption: 'Business Bay Advisory Office'
            }
          ]
        },
      },
      {
        id: 'cnt-info',
        type: 'section',
        sectionKey: 'ContactDetailsSection',
        isVisible: true,
        content: {
          sectionName: '2. Office & Contact Details',
          isVisible: true,
          title: 'Office & Advisory Communications',
          body: 'Phone: +971 50 133 4567 • Email: info@fsadvisory.ae • Office: Business Bay, Dubai, UAE • Hours: Monday–Friday 9AM–6PM.',
          bgColor: 'accent-light',
          images: []
        },
      },
      {
        id: 'cnt-form',
        type: 'button',
        sectionKey: 'BookingFormSection',
        isVisible: true,
        content: {
          sectionName: '3. Booking Modal & WhatsApp Trigger',
          isVisible: true,
          buttonText: 'Book Strategy Session On WhatsApp',
          buttonUrl: 'https://wa.me/971501334567',
          alignment: 'center',
          bgColor: 'accent-light',
          images: []
        },
      },
    ],
  },
];
