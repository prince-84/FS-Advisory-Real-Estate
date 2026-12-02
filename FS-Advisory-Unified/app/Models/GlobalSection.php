<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalSection extends Model
{
    use HasFactory;

    protected $table = 'global_sections';

    protected $fillable = [
        'name',
        'section_key',
        'category',
        'screenshot',
        'blade_view',
        'description',
        'content',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'content' => 'array',
    ];

    /**
     * Get clean screenshot URL or fallback image
     */
    public function getScreenshotUrlAttribute(): string
    {
        if (empty($this->screenshot)) {
            return '';
        }

        if (str_starts_with($this->screenshot, 'http://') || str_starts_with($this->screenshot, 'https://')) {
            return $this->screenshot;
        }

        return asset(ltrim($this->screenshot, '/'));
    }

    /**
     * Get effective content (saved content or standard section defaults)
     */
    public function getEffectiveContentAttribute(): array
    {
        if (!empty($this->content) && is_array($this->content)) {
            return $this->content;
        }

        return static::defaultContentFor($this->section_key ?? '');
    }

    /**
     * Standard built-in default content by section key
     */
    public static function defaultContentFor(?string $key): array
    {
        $k = strtolower(trim((string) $key));

        if ($k === 'home-stats') {
            return [
                'heading' => 'Key Statistics',
                'subtitle' => 'OUR TRACK RECORD',
                'items' => [
                    ['figure' => '500+', 'title' => '500+', 'label' => '500+', 'text' => 'Families Advised', 'value' => 'Families Advised'],
                    ['figure' => 'AED 1.2B+', 'title' => 'AED 1.2B+', 'label' => 'AED 1.2B+', 'text' => 'Transaction Value', 'value' => 'Transaction Value'],
                    ['figure' => '100%', 'title' => '100%', 'label' => '100%', 'text' => 'Client First Approach', 'value' => 'Client First Approach'],
                    ['figure' => '10+', 'title' => '10+', 'label' => '10+', 'text' => 'Years of Experience', 'value' => 'Years of Experience'],
                ],
            ];
        }

        if ($k === 'about-stats') {
            return [
                'heading' => 'Key Statistics',
                'subtitle' => 'AT A GLANCE',
                'items' => [
                    ['figure' => '10+', 'title' => '10+', 'label' => '10+', 'text' => 'Client First', 'value' => 'Client First'],
                    ['figure' => '500+', 'title' => '500+', 'label' => '500+', 'text' => 'Families Advised', 'value' => 'Families Advised'],
                    ['figure' => 'AED 1.2B+', 'title' => 'AED 1.2B+', 'label' => 'AED 1.2B+', 'text' => 'Transaction Value', 'value' => 'Transaction Value'],
                    ['figure' => '3', 'title' => '3', 'label' => '3', 'text' => 'Markets', 'value' => 'Markets'],
                ],
            ];
        }

        if ($k === 'home-whoweare') {
            return [
                'heading' => "We don't sell properties. We build strategies.",
                'title' => "We don't sell properties. We build strategies.",
                'subtitle' => 'WHO WE ARE',
                'body' => 'Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.',
                'buttonText' => 'BOOK STRATEGY CALL',
                'buttonUrl' => '#booking-modal',
                'image' => 'whoweare.png',
                'items' => [
                    ['title' => 'Goal-Focused', 'text' => 'Solutions aligned with your vision', 'icon' => 'g.png', 'image' => 'g.png'],
                    ['title' => 'Market Insight', 'text' => 'Data-driven analysis for decisions', 'icon' => 'mar.png', 'image' => 'mar.png'],
                    ['title' => 'Independent advice', 'text' => 'Unbiased guidance protecting interests', 'icon' => 'ind.png', 'image' => 'ind.png'],
                ],
            ];
        }

        if ($k === 'about-values') {
            return [
                'heading' => 'OUR VALUES',
                'title' => 'OUR VALUES',
                'subtitle' => 'CORE PRINCIPLES',
                'body' => 'Uncompromising independence, proprietary quantitative research, and discretion for high-net-worth families in Dubai, Karachi, and Miami.',
                'items' => [
                    ['title' => 'CLIENT FIRST', 'text' => 'Your goals come before everything else.', 'icon' => 'client.png', 'image' => 'client.png'],
                    ['title' => 'INTEGRITY', 'text' => 'Independent advice you can trust.', 'icon' => 'integrity.png', 'image' => 'integrity.png'],
                    ['title' => 'EXCELLENCE', 'text' => 'We set high standards in everything we do.', 'icon' => 'excellence.png', 'image' => 'excellence.png'],
                    ['title' => 'LONG-TERM THINKING', 'text' => 'We build relationships that last.', 'icon' => 'long term.png', 'image' => 'long term.png'],
                ],
            ];
        }

        if ($k === 'about-markets') {
            return [
                'heading' => 'OUR MARKETS',
                'title' => 'OUR MARKETS',
                'subtitle' => 'GLOBAL REACH',
                'items' => [
                    ['title' => 'Dubai, UAE', 'image' => 'dubai.png'],
                    ['title' => 'Karachi, Pakistan', 'image' => 'karachi.png'],
                    ['title' => 'Miami, USA', 'image' => 'miami.png'],
                ],
            ];
        }

        if ($k === 'advisory-framework') {
            return [
                'heading' => 'Our Advisory Framework',
                'title' => 'Our Advisory Framework',
                'subtitle' => 'STEP-BY-STEP PROCESS',
                'items' => [
                    ['badge' => 'STEP 1', 'subtitle' => 'STEP 1', 'title' => 'Understand', 'text' => 'We start by understanding your goals, timeline, and risk appetite.', 'icon' => 'understand.png', 'image' => 'understand.png'],
                    ['badge' => 'STEP 2', 'subtitle' => 'STEP 2', 'title' => 'Analyse', 'text' => 'We review the market and identify developments that fit your criteria.', 'icon' => 'analyse.png', 'image' => 'analyse.png'],
                    ['badge' => 'STEP 3', 'subtitle' => 'STEP 3', 'title' => 'Curate', 'text' => 'We present a shortlist of options with clear analysis of each.', 'icon' => 'curate.png', 'image' => 'curate.png'],
                    ['badge' => 'STEP 4', 'subtitle' => 'STEP 4', 'title' => 'Advise', 'text' => 'We help you evaluate, negotiate, and decide with confidence.', 'icon' => 'advise.png', 'image' => 'advise.png'],
                    ['badge' => 'STEP 5', 'subtitle' => 'STEP 5', 'title' => 'Complete', 'text' => 'We support you through paperwork, handover, and ongoing management.', 'icon' => 'complete.png', 'image' => 'complete.png'],
                ],
            ];
        }

        if ($k === 'advisory-whoweworkwith') {
            return [
                'heading' => 'Who We Work With',
                'title' => 'Who We Work With',
                'subtitle' => 'OUR CLIENTELE',
                'items' => [
                    ['title' => 'Families', 'text' => 'Finding The Right Home In The Right Community.', 'icon' => 'families.png', 'image' => 'families.png'],
                    ['title' => 'Investors', 'text' => 'Building Wealth Through Strategic Real Estate Investments.', 'icon' => 'investor.png', 'image' => 'investor.png'],
                    ['title' => 'Global Clients', 'text' => 'Cross-Border Advisory With Local Expertise You Can Trust.', 'icon' => 'global.png', 'image' => 'global.png'],
                ],
            ];
        }

        if ($k === 'services-disciplines') {
            return [
                'heading' => 'Our Services & Disciplines',
                'title' => 'Our Services & Disciplines',
                'subtitle' => 'COMPREHENSIVE ADVISORY',
                'items' => [
                    ['badge' => '01', 'title' => 'Property Advisory', 'text' => 'Independent advisory for buying, investing and building a resilient property portfolio.'],
                    ['badge' => '02', 'title' => 'Property Management', 'text' => 'End-to-end management for residential and investment properties, handled with care.'],
                    ['badge' => '03', 'title' => 'Golden Visa Assistance', 'text' => 'We help you secure your UAE Golden Visa through qualifying property investment.'],
                    ['badge' => '04', 'title' => 'Investor Visa Assistance', 'text' => 'Guidance and support for investor visa pathways and long-term residency in the UAE.'],
                    ['badge' => '05', 'title' => 'Power of Attorney', 'text' => 'Secure and reliable Power of Attorney services, prepared and executed in the UAE.'],
                    ['badge' => '06', 'title' => 'Estate & Succession Planning', 'text' => 'Wills, asset protection and succession planning built around peace of mind.'],
                ],
            ];
        }

        if ($k === 'consultation-banner') {
            return [
                'heading' => 'Need A Service Tailored To Your Needs?',
                'title' => 'Need A Service Tailored To Your Needs?',
                'subtitle' => 'STRATEGY SESSION',
                'body' => "Tell us where you're starting from — we'll map the advisory, legal and visa steps that apply to you.",
                'buttonText' => 'Book Strategy Session',
                'buttonUrl' => '#booking-modal',
                'secondaryButtonText' => 'WhatsApp Advisory',
                'secondaryButtonUrl' => 'https://wa.me/971524474422',
            ];
        }

        if ($k === 'explore-opportunities' || $k === 'opportunities-categories') {
            return [
                'heading' => 'EXPLORE OPPORTUNITIES BY CATEGORY',
                'title' => 'EXPLORE OPPORTUNITIES BY CATEGORY',
                'subtitle' => 'CATEGORIES',
                'body' => 'Discover properties and communities that match your lifestyle, your goals, and your vision for the future.',
                'items' => [
                    ['title' => 'Family Living', 'text' => 'Communities designed for families and long-term happiness.', 'image' => 'fam_livin.png', 'icon' => 'Layer_1.png'],
                    ['title' => 'Investment', 'text' => 'High-potential opportunities focused on capital growth and rental returns.', 'image' => 'investment.png', 'icon' => 'Layer_1 (1).png'],
                    ['title' => 'Luxury', 'text' => 'Exceptional properties for those who seek the finest in lifestyle and design.', 'image' => 'luxury.png', 'icon' => 'Layer_1 (2).png'],
                ],
            ];
        }

        if ($k === 'opportunities-platform') {
            return [
                'heading' => 'EXPLORE ALL OPPORTUNITIES ON OUR DEDICATED PLATFORM.',
                'title' => 'EXPLORE ALL OPPORTUNITIES ON OUR DEDICATED PLATFORM.',
                'subtitle' => 'OPPORTUNITIES',
                'buttonText' => 'visit properties.fsadvisory.ae',
                'buttonUrl' => 'https://properties.fsadvisory.ae',
                'image' => 'laptop_Ss.png',
            ];
        }

        if ($k === 'opportunities-features') {
            return [
                'heading' => 'Why Choose Our Platform',
                'title' => 'Why Choose Our Platform',
                'subtitle' => 'PLATFORM BENEFITS',
                'items' => [
                    ['title' => 'Expert Analysis', 'subtitle' => 'Data-Driven Insight', 'text' => 'For Every Opportunity', 'icon' => 'expert_analysis.png', 'image' => 'expert_analysis.png'],
                    ['title' => 'Transparent Process', 'subtitle' => 'Clear Information And', 'text' => 'Complete Transparency.', 'icon' => 'transparent.png', 'image' => 'transparent.png'],
                    ['title' => 'Better Decisions', 'subtitle' => 'Guidance That Helps You', 'text' => 'Invest With Confidence', 'icon' => 'better_dec.png', 'image' => 'better_dec.png'],
                ],
            ];
        }

        if ($k === 'home-reviews') {
            return [
                'heading' => 'WHAT OUR CLIENTS SAY',
                'title' => 'WHAT OUR CLIENTS SAY',
                'subtitle' => '5.0 RATED REVIEWS',
            ];
        }

        if ($k === 'home-faqs') {
            return [
                'heading' => 'FREQUENTLY ASKED QUESTIONS',
                'title' => 'FREQUENTLY ASKED QUESTIONS',
                'subtitle' => 'ANSWERS TO COMMON INQUIRIES',
            ];
        }

        if ($k === 'home-offplan') {
            return [
                'heading' => 'Off-Plan Properties in Dubai',
                'title' => 'Off-Plan Properties in Dubai',
                'subtitle' => 'OFF-PLAN GUIDE & PROJECTS',
                'body' => '<p>Off-plan property in Dubai refers to the purchase of a new home directly from the developer before construction is complete, typically at a launch price and with a flexible, staged payment plan. It has become the most widely used route into the Dubai real estate market, accounting for roughly three-quarters of all transactions in the emirate.</p><p>We list more than 2,000 live off-plan projects from Dubai\'s leading developers, complete with verified pricing, detailed payment plans, and floor plans, giving investors a single, reliable source to research and compare opportunities across the city.</p>',
            ];
        }

        if ($k === 'home-opportunities') {
            return [
                'heading' => 'Curated opportunities for your goals.',
                'title' => 'Curated opportunities for your goals.',
                'subtitle' => 'FEATURED OPPORTUNITIES',
                'buttonText' => 'View All Opportunities',
                'buttonUrl' => '/opportunities',
                'items' => [
                    ['title' => 'The Valley', 'subtitle' => 'By Emaar', 'badge' => 'FAMILY LIVING', 'score' => '92', 'text' => 'A master-planned community designed for modern families.', 'image' => 'the vally.png', 'link' => '/opportunities'],
                    ['title' => 'Grand Polo Club & Resort', 'subtitle' => 'By Emaar', 'badge' => 'LIFESTYLE', 'score' => '89', 'text' => 'Inspired by equestrian living and crafted for exceptional lifestyles.', 'image' => 'grndpolo.png', 'link' => '/opportunities'],
                    ['title' => 'Dubai Hills Estate', 'subtitle' => 'By Emaar', 'badge' => 'FAMILY LIVING', 'score' => '87', 'text' => 'Green spaces, great schools and connected living.', 'image' => 'dubaihill.png', 'link' => '/opportunities'],
                ],
            ];
        }

        if ($k === 'insights-cards' || $k === 'insights' || str_contains($k, 'insight')) {
            return [
                'heading' => 'Latest Market Reports & Perspectives',
                'title' => 'Latest Market Reports & Perspectives',
                'subtitle' => 'RESEARCH & ANALYSIS',
                'items' => [
                    [
                        'image' => 'outlook.png',
                        'subtitle' => 'MARKET OUTLOOK',
                        'badge' => 'MARKET OUTLOOK',
                        'title' => 'DUBAI REAL ESTATE',
                        'text' => 'MARKET OUTLOOK 2024',
                        'link' => '/insights/dubai-real-estate-market-outlook-2024',
                    ],
                    [
                        'image' => 'invest.png',
                        'subtitle' => 'INVESTMENT GUIDE',
                        'badge' => 'INVESTMENT GUIDE',
                        'title' => 'VILLA VS APARTMENT:',
                        'text' => 'WHICH IS RIGHT FOR YOU?',
                        'link' => '/insights/villa-vs-apartment-which-is-right-for-you',
                    ],
                    [
                        'image' => 'buyer.png',
                        'subtitle' => 'BUYER GUIDE',
                        'badge' => 'BUYER GUIDE',
                        'title' => 'UNDERSTANDING PAYMENT',
                        'text' => 'PLANS IN DUBAI',
                        'link' => '/insights/understanding-payment-plans-in-dubai',
                    ],
                    [
                        'image' => 'spotlight.png',
                        'subtitle' => 'COMMUNITY SPOTLIGHT',
                        'badge' => 'COMMUNITY SPOTLIGHT',
                        'title' => 'WHY FAMILY LIVING',
                        'text' => 'COMMUNITIES ARE IN DEMAND',
                        'link' => '/insights/why-family-living-communities-are-in-demand',
                    ],
                ],
            ];
        }

        return [
            'heading' => '',
            'subtitle' => '',
            'body' => '',
            'buttonText' => '',
            'buttonUrl' => '',
            'items' => [],
        ];
    }
}
