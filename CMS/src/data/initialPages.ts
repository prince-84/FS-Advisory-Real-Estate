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
          images: []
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
          images: []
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
          body: 'Phone: +971 52 447 4422 • Email: faraz@fsadvisory.ae • Office: 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates • Hours: Monday–Friday 9AM–6PM.',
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
          buttonUrl: 'https://wa.me/971524474422',
          alignment: 'center',
          bgColor: 'accent-light',
          images: []
        },
      },
    ],
  },
  {
    id: 'legal-privacy-policy',
    title: 'Privacy Policy',
    slug: 'privacy-policy',
    status: 'Published',
    template: 'Legal',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Legal Team',
    canonicalUrl: 'https://fsadvisory.ae/privacy-policy',
    metaTitle: 'Privacy Policy | FS Real Estate Advisory Dubai',
    metaDescription: 'Learn how FS Real Estate Advisory collects, uses, and protects your personal data in accordance with UAE PDPL and GDPR.',
    metaKeywords: 'privacy policy, data protection, uae pdpl, gdpr, fs advisory privacy',
    blocks: [
      {
        id: 'legal-privacy-content',
        type: 'text',
        sectionKey: 'LegalContentSection',
        isVisible: true,
        content: {
          sectionName: 'Privacy Policy Content',
          category: 'LEGAL',
          title: 'Privacy Policy',
          subtitle: 'How we collect, use and protect your personal data.',
          lastUpdated: '21 August 2026',
          notice: 'This is a general template data protection policy. It covers the UAE Personal Data Protection Law (PDPL), the EU/UK General Data Protection Regulation (GDPR), and US state privacy laws (including California Consumer Privacy Act / CCPA/CPRA) — as you seem to operate globally and engage international buyers and investors. Have this reviewed by a qualified lawyer before publishing.',
          body: `<h2>1. Who We Are</h2>\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C. ("we", "us", "our"), a company registered in Dubai, United Arab Emirates (DED License No: 1589638). This Privacy Policy explains how we handle personal data collected through our website (fsadvisory.ae), direct inquiries via email, phone, or messaging platforms, and through our interactions with clients, prospective investors, and visitors to our platform.</p>\n<p>Contact for privacy questions: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a> | <a href="tel:+971524474422">+971 52 447 4422</a></p>\n\n<h2>2. Personal Data We Collect</h2>\n<p>We collect personal data that you provide directly, and data about how you interact with our website, including:</p>\n<ul>\n  <li><strong>Contact details</strong> — such as full name, email address, phone number, country of residence.</li>\n  <li><strong>Property preferences</strong> — details on your investment requirements (e.g. buying criteria, property types, budgets, timelines, preferred developers or communities).</li>\n  <li><strong>Communications</strong> — records of calls, WhatsApp messages, emails, and notes from advisory consultations.</li>\n  <li><strong>Technical & usage data</strong> — IP address, browser type, device type, pages viewed, time spent on site, referral source, geolocation data at city/country level, and cookie identifiers.</li>\n  <li><strong>Advertising data</strong> — information collected via advertising platforms (e.g. Google Ads, Meta/Facebook, LinkedIn) when you interact with our ads on outside websites, search engines, and social platforms.</li>\n  <li><strong>Data from third parties</strong> — where developers, mortgage providers, or partners share information relevant to an instruction you have asked us to assist with.</li>\n</ul>\n\n<h2>3. How We Use Your Data</h2>\n<ul>\n  <li>To respond to your inquiries and deliver the real estate advisory services you request.</li>\n  <li>To send property recommendations, market updates, and relevant opportunities in Dubai's real estate market (including off-plan releases and developer presentations you opt into).</li>\n  <li>To connect you with accredited developers (Emaar, Nakheel, Sobha, etc.) or partner platforms if you are pursuing a specific property purchase.</li>\n  <li>To improve our website performance, content, and user experience.</li>\n  <li>To comply with legal, regulatory, and licensing obligations (including RERA/Dubai Land Department requirements where applicable).</li>\n  <li>To detect and prevent fraud or misuse of our services.</li>\n</ul>\n\n<h2>4. Legal Basis for Processing (EU/EEA & UK Visitors)</h2>\n<p>Where GDPR applies, we rely on your consent (e.g. for marketing communications and non-essential cookies), our legitimate interests (e.g. responding to inquiries, improving our platform, fraud prevention), or performance of a contract (e.g. once you formally engage us for a mandate). You may withdraw consent at any time without affecting the lawfulness of processing before withdrawal.</p>\n\n<h2>5. Who We Share Data With</h2>\n<ul>\n  <li><strong>Developers (e.g. Emaar and other Dubai developers)</strong> — where necessary to progress a property enquiry, booking, or transaction on your behalf.</li>\n  <li><strong>Service providers</strong> — mortgage consultants, legal advisors, conveyance agents, and property management companies we refer you to, with your prior knowledge and permission.</li>\n  <li><strong>Advertising & analytics platforms</strong> — Google, Meta, and similar platforms, which process data under their own privacy policies to help us deliver relevant advertising and measure performance.</li>\n  <li><strong>Internal providers</strong> — hosting, CRM, and cloud communication tools we use to operate our business.</li>\n  <li><strong>Authorities</strong> — where required by law, regulation, court order, or legal request (e.g. RERA, Dubai Land Department, courts).</li>\n</ul>\n<p>We do not sell your personal data. Where US State laws define a "sale" or "share" for cross-context behavioral advertising, refer to section 8 on your rights.</p>\n\n<h2>6. Email & WhatsApp Marketing</h2>\n<p>We send market updates and recommendations only to people who have expressly requested or opted in to receive marketing communications from us. We do not distribute spam or mass unverified lists.</p>\n<p>We never purchase, rent, lease or exchange email lists, and we do not scrape or harvest addresses from property portals, public registries or social media.</p>\n<p>Every marketing email contains an unsubscribe link, honored within 48 hours. You can also ask us to stop WhatsApp updates at any time with a simple reply.</p>\n\n<h2>7. International Data Transfers</h2>\n<p>We are based in the UAE. If you are located in the EU/EEA, UK, or elsewhere, your data may be transferred to and processed in the UAE and other countries where our service providers operate. Where required, we rely on appropriate safeguards such as Standard Contractual Clauses or equivalent mechanisms for transfers.</p>\n\n<h2>8. Your Rights</h2>\n<p>If you are in the EU/EEA or UK (GDPR): you have the right to access, correct, delete, restrict, or object to processing of your data, request data portability, withdraw consent, and lodge a complaint with your local data protection authority.</p>\n<p>If you are resident in the UAE: the UAE PDPL and equivalent laws grant you similar rights to access, correct, erase, and object to processing of your personal data, and to request restriction of processing.</p>\n<p>If you are in California or another US state with a comprehensive privacy law (CCPA/CPRA and similar): you have a right to know what personal data we collect, access it, delete it, correct inaccuracies, opt out of the "sale" or "sharing" of personal data for cross-context behavioral advertising, and not be discriminated against for exercising these rights.</p>\n<p>To exercise any of these rights, contact us at <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a>. We may need to verify your identity before handling a request.</p>\n\n<h2>9. Data Retention</h2>\n<p>We retain personal data for as long as needed to provide our services, maintain business records, execute instructions (including UAE real estate documentation), and to comply with applicable records retention rules. Inactive inquiry data is archived and periodically deleted unless ongoing communications or transaction requirements require retention.</p>\n\n<h2>10. Security</h2>\n<p>We use reasonable technical and organizational measures to protect your personal data, but no method of transmission or electronic storage is 100% secure. Use caution when sharing sensitive information online.</p>\n\n<h2>11. Children's Privacy</h2>\n<p>Our services are directed at adults seeking property advisory services. We do not knowingly collect personal data from children.</p>\n\n<h2>12. Changes to this Policy</h2>\n<p>We may update this Privacy Policy from time to time. The "Last updated" date at the top reflects the most recent revision. All updates will be published on this page.</p>\n\n<h2>13. Contact Us</h2>\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Website: <a href="https://fsadvisory.ae">fsadvisory.ae</a><br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>`,
        },
      },
    ],
  },
  {
    id: 'legal-terms-conditions',
    title: 'Terms & Conditions',
    slug: 'terms-conditions',
    status: 'Published',
    template: 'Legal',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Legal Team',
    canonicalUrl: 'https://fsadvisory.ae/terms-conditions',
    metaTitle: 'Terms & Conditions | FS Real Estate Advisory Dubai',
    metaDescription: 'Review the Terms & Conditions governing your use of the FS Real Estate Advisory platform and advisory services.',
    metaKeywords: 'terms and conditions, terms of use, legal agreement, real estate advisory terms, fs advisory',
    blocks: [
      {
        id: 'legal-terms-content',
        type: 'text',
        sectionKey: 'LegalContentSection',
        isVisible: true,
        content: {
          sectionName: 'Terms & Conditions Content',
          category: 'LEGAL',
          title: 'Terms & Conditions',
          subtitle: 'The terms that apply when you use our website or engage our advisory services.',
          lastUpdated: '21 August 2026',
          notice: 'This is a general terms-of-use template for a Dubai-based real estate advisory business providing marketing and advisory for off-plan property. Adapt and have this reviewed by a qualified lawyer before publishing to ensure it accurately reflects your client agreement terms and broker/agency relationship.',
          body: `<h2>1. Acceptance of These Terms</h2>\n<p>By access or use of the FS Real Estate Advisory website or the services we offer (from here "Site"), or by engaging us for advisory services, you agree to be bound by these Terms & Conditions. If you do not agree, please do not use the Site or our services.</p>\n\n<h2>2. Who We Are</h2>\n<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C., a licensed real estate company registered in Dubai, United Arab Emirates (DED License No: 1589638). We provide independent advisory and curation for Dubai's leading developers — we are an advisory intermediary, not the developer, seller, or principal counter-party in any transaction we assist with.</p>\n\n<h2>3. Our Role & Fees</h2>\n<p>Our advisory services are generally free to buyers and investors — commission or referral remuneration is typically paid by the relevant developer or seller entity upon successful completion of your transaction. If any bespoke advisory service (such as detailed legal structuring, independent snagging, or property management) carries a separate fee, this will always be discussed and agreed with you before we engage together.</p>\n\n<h2>4. No Professional, Legal, Financial or Investment Advice</h2>\n<p>Nothing on this website or in our communications constitutes binding legal, tax, financial, or investment advice. FS Real Estate Advisory is purely a property advisory and marketing consultant, operating under general market information and data sourced from developers and official government sources. You should always consult independent licensed professionals (lawyer, tax advisor, certified accountant) before committing to any property purchase, investment, or contract.</p>\n\n<h2>5. Acceptable Use of This Site</h2>\n<p>You agree not to:</p>\n<ul>\n  <li>Use this Site for any unlawful purpose or in violation of applicable laws.</li>\n  <li>Attempt to gain unauthorized access to our hosting, servers, networks, or databases.</li>\n  <li>Scrape, copy, or reproduce Site content for commercial purposes without our written permission.</li>\n  <li>Submit false, misleading, or fraudulent information through our forms or contact channels.</li>\n  <li>Use the Site to transmit malware or engage in any activity that damages the Site's operation.</li>\n</ul>\n\n<h2>6. Intellectual Property</h2>\n<p>All text, graphics, logos, and other content on this Site (other than third-party developer imagery and content used with permission or under fair use) is owned by or licensed to FS Real Estate Advisory and may not be reproduced without our written consent.</p>\n\n<h2>7. Third-Party Content & Links</h2>\n<p>This Site may reference or display content from third-party developers (including Emaar Properties) and links to third-party websites. We do not control and are not responsible for the accuracy, reliability, or content of third-party material. Any property information sourced from a developer is subject to change by the developer without notice.</p>\n\n<h2>8. Submissions Through Our Forms</h2>\n<p>When you submit an enquiry, you confirm the information you provide is accurate and that you consent to being contacted by phone, email, or WhatsApp regarding your enquiry, in line with our Privacy Policy.</p>\n\n<h2>9. Limitation of Liability</h2>\n<p>To the fullest extent permitted by law, FS Real Estate Advisory is not liable for any indirect, incidental, or consequential loss arising from your use of this Site or reliance on any information published on it, including indicative pricing, yield estimates, or appreciation projections that do not materialize as expected. Nothing in these Terms excludes liability that cannot be excluded under applicable law.</p>\n\n<h2>10. Indemnification</h2>\n<p>You agree to indemnify and hold FS Real Estate Advisory harmless from any claims or demands arising from your misuse of the Site or breach of these Terms.</p>\n\n<h2>11. Governing Law & Jurisdiction</h2>\n<p>These Terms are governed by the laws of the United Arab Emirates and, where applicable, the Emirate of Dubai. Any disputes arising from these Terms or your use of the Site shall be subject to the exclusive jurisdiction of the courts of Dubai, UAE, without prejudice to any mandatory consumer protection rights you may have under the law of your own country of residence.</p>\n\n<h2>12. Changes to These Terms</h2>\n<p>We may update these Terms from time to time. Continued use of the Site after changes are posted constitutes acceptance of the updated Terms.</p>\n\n<h2>13. Contact Us</h2>\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Website: <a href="https://fsadvisory.ae">fsadvisory.ae</a><br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>`,
        },
      },
    ],
  },
  {
    id: 'legal-disclaimer',
    title: 'Disclaimer',
    slug: 'disclaimer',
    status: 'Published',
    template: 'Legal',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Legal Team',
    canonicalUrl: 'https://fsadvisory.ae/disclaimer',
    metaTitle: 'Disclaimer | FS Real Estate Advisory Dubai',
    metaDescription: 'Important disclosures, general information statements, and regulatory details regarding FS Real Estate Advisory.',
    metaKeywords: 'disclaimer, real estate disclaimer, investment disclosure, uae real estate rules, fs advisory',
    blocks: [
      {
        id: 'legal-disclaimer-content',
        type: 'text',
        sectionKey: 'LegalContentSection',
        isVisible: true,
        content: {
          sectionName: 'Disclaimer Content',
          category: 'LEGAL',
          title: 'Disclaimer',
          subtitle: 'Important information about how to interpret the content on this website.',
          lastUpdated: '21 August 2026',
          notice: 'This is a general disclaimer template. It is a starting point, not legal advice — have it reviewed by a qualified lawyer before publishing, particularly given real estate advertising rules differ across the UAE/GCC, EU/EEA and USA.',
          body: `<h2>1. General Information Only</h2>\n<p>The content on this website — including community descriptions, pricing, payment plans, rental yield ranges, and market commentary — is provided for general informational purposes only. It does not constitute an offer, solicitation, or recommendation to buy, sell, or invest in any property.</p>\n\n<h2>2. No Guarantee of Returns, Yield or Appreciation</h2>\n<p>Any rental yield percentage, return on investment (ROI), or capital appreciation figure referenced on this Site is an <strong>indicative estimate</strong> based on general market information at the time of publication. It is not a forecast, promise, or guarantee of future performance. Actual returns depend on factors outside our control, including market conditions, tenancy, service charges, and the specific unit purchased. Past performance of any community or developer is not a reliable indicator of future results.</p>\n\n<h2>3. Not Financial, Legal, Tax or Immigration Advice</h2>\n<p>Nothing on this website constitutes financial, legal, tax, or immigration advice, including in relation to Golden Visa eligibility, mortgage suitability, or investment structuring. You should obtain independent professional advice specific to your circumstances before making any decision.</p>\n\n<h2>4. Developer & Property Information</h2>\n<p>Prices, availability, floor plans, payment plans, and handover dates referenced on this Site are supplied or derived from developer marketing materials (including, where applicable, Emaar Properties) and are subject to change by the developer without notice. We recommend confirming current figures directly with us before making any commitment.</p>\n\n<h2>5. Regulatory Status</h2>\n<p>FS Real Estate Advisory is a real estate advisory firm operating under DED License No: 1589638. We are licensed to operate in Dubai's real estate market; we are not RERA, the Dubai Land Department, or any other government authority, and nothing on this Site should be read as an official government communication.</p>\n\n<h2>6. Testimonials</h2>\n<p>Client testimonials published on this Site reflect the genuine, individual experience of that client at the time it was given. Testimonials are not necessarily representative of the experience of every client, and past client outcomes do not guarantee similar results for you.</p>\n\n<h2>7. Third-Party Links</h2>\n<p>This Site may link to third-party websites for your convenience. We do not endorse and are not responsible for the content, accuracy, or practices of any third-party site.</p>\n\n<h2>8. Accuracy of Information</h2>\n<p>While we take reasonable care to keep information on this Site accurate and up to date, we make no warranty as to its completeness or accuracy, and we accept no liability for any error or omission. See also our Terms & Conditions for our limitation of liability.</p>\n\n<h2>9. Contact Us</h2>\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>`,
        },
      },
    ],
  },
  {
    id: 'legal-cookie-policy',
    title: 'Cookie Policy',
    slug: 'cookie-policy',
    status: 'Published',
    template: 'Legal',
    isFixed: true,
    lastEdited: 'Just now',
    author: 'FS Legal Team',
    canonicalUrl: 'https://fsadvisory.ae/cookie-policy',
    metaTitle: 'Cookie Policy | FS Real Estate Advisory Dubai',
    metaDescription: 'Understand how cookies and tracking technologies are utilized across the FS Real Estate Advisory website.',
    metaKeywords: 'cookie policy, cookies, tracking technologies, analytics, advertising tags, fs advisory',
    blocks: [
      {
        id: 'legal-cookie-content',
        type: 'text',
        sectionKey: 'LegalContentSection',
        isVisible: true,
        content: {
          sectionName: 'Cookie Policy Content',
          category: 'LEGAL',
          title: 'Cookie Policy',
          subtitle: 'How we use cookies and similar technologies on this website, and how you can control them.',
          lastUpdated: '21 August 2026',
          notice: 'Note: This policy describes cookies this website may use once analytics and advertising tags are installed (e.g. Google Ads, Meta Pixel, LinkedIn Insight Tag). Before turning on any such tag for visitors in the EU/EEA or UK, GDPR/ePrivacy rules generally require a consent banner that blocks non-essential cookies until the visitor opts in — this page alone does not satisfy that requirement. Update the list below to match the exact tools actually installed, and add a consent banner before running EU-facing ads or analytics.',
          body: `<h2>1. What Are Cookies?</h2>\n<p>Cookies are small text files placed on your device when you visit a website. They help the site function, remember your preferences, and — where used for marketing — understand how visitors interact with ads and content. "Similar technologies" includes things like pixels, tags and local storage that work in a comparable way.</p>\n\n<h2>2. Types of Cookies We Use</h2>\n<ul>\n  <li><strong>Strictly Necessary</strong><br/>Required for the website to function — for example, remembering that you've opened the mobile menu or an enquiry form. These cannot be switched off without affecting core site functionality.</li>\n  <li><strong>Analytics & Performance</strong><br/>Help us understand how visitors use the site (pages viewed, time on page, general location at a city/country level) so we can improve it. These may be set by tools such as Google Analytics.</li>\n  <li><strong>Advertising & Marketing</strong><br/>Used to measure the performance of our paid advertising (Google Ads, Meta/Facebook and Instagram ads, LinkedIn ads) and to show you relevant remarketing ads if you've previously visited our site. These are typically set by the advertising platform itself.</li>\n  <li><strong>Functional</strong><br/>Remember choices you've made (such as a form you've partially filled in) to improve your experience on return visits.</li>\n</ul>\n\n<h2>3. Third-Party Cookies</h2>\n<p>Some cookies on this Site may be set by third parties we work with, including advertising and analytics platforms (e.g. Google, Meta, LinkedIn) and embedded media (e.g. our lifestyle video player). These third parties are responsible for their own cookies and privacy practices; we recommend reviewing their respective privacy and cookie policies.</p>\n\n<h2>4. Cookies and Your Region</h2>\n<ul>\n  <li><strong>EU/EEA and UK visitors:</strong> non-essential cookies (analytics, advertising, functional) should only be set with your prior consent, and you should be able to withdraw consent at any time.</li>\n  <li><strong>US visitors:</strong> depending on your state, you may have the right to opt out of the "sale" or "sharing" of your data via cookies for cross-context behavioral advertising — see our Privacy Policy for how to exercise this.</li>\n  <li><strong>UAE/GCC visitors:</strong> we aim to only use cookies as reasonably necessary and disclosed in this policy, consistent with the UAE Personal Data Protection Law.</li>\n</ul>\n\n<h2>5. How to Control Cookies</h2>\n<ul>\n  <li>Most browsers let you block or delete cookies via their settings menu — check your browser's help section for instructions.</li>\n  <li>You can opt out of Google's advertising cookies via <strong>Google Ads Settings</strong>.</li>\n  <li>You can manage Meta/Facebook ad preferences via your <strong>Facebook Ad Preferences</strong>.</li>\n  <li>You can opt out of many advertising networks at once via the <strong>Your Online Choices (EU)</strong> or <strong>Digital Advertising Alliance (US)</strong> opt-out pages.</li>\n  <li>Blocking essential cookies may prevent parts of this Site — such as our enquiry forms — from working correctly.</li>\n</ul>\n\n<h2>6. Changes to This Policy</h2>\n<p>We may update this Cookie Policy as we add or change the tools this Site uses. The "Last updated" date above reflects the most recent revision.</p>\n\n<h2>7. Contact Us</h2>\n<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>`,
        },
      },
    ],
  },
];
