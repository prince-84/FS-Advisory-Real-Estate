<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PageBlock;

class InsightPagesSeeder extends Seeder
{
    /**
     * Run the database seeds for Dynamic Market Insights & Articles.
     */
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'dubai-real-estate-market-outlook-2024',
                'title' => 'Dubai Real Estate: Market Outlook 2024',
                'category' => 'MARKET OUTLOOK',
                'image' => 'outlook.png',
                'read_time' => '6 MIN READ',
                'published_date' => 'October 2024',
                'excerpt' => 'A comprehensive macro and micro-market analysis of Dubai’s real estate trajectory, capital growth forecasts, foreign wealth migration patterns, and supply-demand metrics.',
                'content' => '
                    <p class="lead">Dubai’s luxury residential market continues to record unprecedented transaction volumes and resilient capital appreciation across both prime villa sanctuaries and iconic waterfront apartment addresses.</p>
                    
                    <h2>1. Macroeconomic Drivers & Influx of Global Capital</h2>
                    <p>Unlike historical cyclical rallies, the current expansion is firmly anchored in structural institutional reforms, long-term investor residency visas, and the UAE’s strategic neutrality as a safe-haven destination for international wealth preservation. Over 4,500 millionaires relocated to the UAE over the past 18 months, allocating significant portions of their family office capital into prime residential, commercial, and hospitality real estate assets.</p>

                    <blockquote>
                        "Dubai has transformed from a speculative trading hub into an institutional-grade wealth sanctuary offering global connectivity, zero personal income taxation, and transparent regulatory governance."
                    </blockquote>

                    <h2>2. Prime Neighborhood Performance & Yield Profiles</h2>
                    <p>Capital appreciation has been most acute across prime master-planned enclaves where physical land scarcity restricts new supply pipeline:</p>
                    <ul>
                        <li><strong>Palm Jumeirah & Jumeirah Bay Island:</strong> Luxury waterfront villas and penthouses recorded an average of 18.4% year-on-year capital appreciation, with benchmark prices surpassing AED 4,500 per square foot.</li>
                        <li><strong>Dubai Hills Estate & Emirates Hills:</strong> Golf-course luxury estates witnessed strong domestic family occupancy and high rental yield resilience averaging 6.8% gross.</li>
                        <li><strong>Downtown Dubai & DIFC:</strong> Sustained tenant demand from multinational executive relocations driving occupancy rates above 94% across premium towers.</li>
                    </ul>

                    <h2>3. Off-Plan Allocation Strategies for Discerning Buyers</h2>
                    <p>With Tier-1 developers continuing to launch marquee projects with attractive 70/30 and 80/20 payment structures, off-plan capital allocations present calculated capital appreciation windows between groundbreaking and handover milestones. Key developer governance backed by mandatory RERA escrow accounts ensures complete client capital protection.</p>
                ',
            ],
            [
                'slug' => 'villa-vs-apartment-which-is-right-for-you',
                'title' => 'Villa vs Apartment: Which Is Right For You?',
                'category' => 'INVESTMENT GUIDE',
                'image' => 'invest.png',
                'read_time' => '5 MIN READ',
                'published_date' => 'September 2024',
                'excerpt' => 'An objective comparative framework evaluating lifestyle privacy, rental yields, capital appreciation dynamics, and maintenance considerations between luxury villas and high-end apartments.',
                'content' => '
                    <p class="lead">Choosing between an expansive private villa and an ultra-prime luxury apartment in Dubai is one of the pivotal decisions facing private investors and relocating international families.</p>
                    
                    <h2>1. The Case for Private Luxury Villas</h2>
                    <p>Dubai’s luxury villas—situated in master communities such as Palm Jumeirah, Dubai Hills Estate, Tilal Al Ghaf, and Arabian Ranches—offer unrivaled privacy, private swimming pools, expansive landscaped gardens, and dedicated staff accommodation. For long-term family residency and end-user living, villas provide a timeless sense of ownership and autonomy.</p>

                    <h2>2. The Case for High-End Waterfront & City Apartments</h2>
                    <p>Prime apartments—spanning Downtown Dubai, Dubai Marina, Dubai Creek Harbour, and Business Bay—deliver turnkey convenience, world-class hotel-style concierge services, infinity pools, and panoramic skyline vistas. From an investment perspective, apartments generally yield higher gross rental yields (6.5% – 8.5%) and benefit from higher tenant turnover velocity and lower upfront maintenance costs.</p>

                    <blockquote>
                        "Investors prioritizing steady cash flow and liquidity typically favor city-center apartments, while clients focused on long-term capital preservation and family lifestyle gravitate toward prime gated villas."
                    </blockquote>

                    <h2>3. Comparative Decision Matrix</h2>
                    <ul>
                        <li><strong>Gross Rental Yields:</strong> Apartments (6.5% – 8.5%) vs Villas (5.0% – 6.5%)</li>
                        <li><strong>Long-Term Capital Growth:</strong> Villas currently lead due to severe supply constraints on detached land plots.</li>
                        <li><strong>Service Charges:</strong> Apartments are subject to square-foot communal service fees, whereas villa owners directly control internal maintenance and landscaping budgets.</li>
                    </ul>
                ',
            ],
            [
                'slug' => 'understanding-payment-plans-in-dubai',
                'title' => 'Understanding Payment Plans In Dubai',
                'category' => 'BUYER GUIDE',
                'image' => 'buyer.png',
                'read_time' => '7 MIN READ',
                'published_date' => 'August 2024',
                'excerpt' => 'A master guide decoding construction-linked, post-handover, and balloon payment plans offered by premier UAE developers to optimize portfolio cash flow.',
                'content' => '
                    <p class="lead">One of the most competitive advantages of investing in Dubai’s off-plan real estate sector is the flexibility of structured developer payment plans that optimize liquidity and capital deployment.</p>
                    
                    <h2>1. Construction-Linked Payment Milestones</h2>
                    <p>Under Dubai Real Estate Regulatory Agency (RERA) regulations, construction-linked plans require developers to achieve verifiable construction benchmarks certified by third-party engineering auditors before funds can be released from the project’s escrow account. Typically structured as:</p>
                    <ul>
                        <li><strong>10% – 20% Down Payment:</strong> Due upon booking and Sales & Purchase Agreement (SPA) signing (+ 4% DLD fee).</li>
                        <li><strong>40% – 50% During Construction:</strong> Divided into quarterly installments linked to physical build stages (foundations, superstructure, façade).</li>
                        <li><strong>30% – 40% On Handover:</strong> Payable upon key handover, unit snagging, and title deed registration.</li>
                    </ul>

                    <h2>2. Post-Handover Payment Plans (PHPP)</h2>
                    <p>Post-handover payment plans enable investors to collect rental yields from tenants or occupy the residence while continuing to pay remaining balance installments over 2 to 5 years interest-free. This creates self-funding properties where tenant rental yields offset future developer payments.</p>

                    <blockquote>
                        "A well-negotiated post-handover plan allows smart investors to achieve leveraged returns without incurring bank mortgage interest rates or arrangement fees."
                    </blockquote>

                    <h2>3. Escrow Security & Legal Protections</h2>
                    <p>Under UAE Law No. 8 of 2007, every developer must establish an escrow account with an approved bank. Buyer payments are deposited directly into this segregated account and disbursed exclusively for construction activities, eliminating developer insolvency risk.</p>
                ',
            ],
            [
                'slug' => 'why-family-living-communities-are-in-demand',
                'title' => 'Why Family Living Communities Are In Demand',
                'category' => 'COMMUNITY SPOTLIGHT',
                'image' => 'spotlight.png',
                'read_time' => '5 MIN READ',
                'published_date' => 'July 2024',
                'excerpt' => 'Exploring why master-planned suburban communities with British & IB curriculum schools, green parks, and sports amenities are driving sustained residential capital growth.',
                'content' => '
                    <p class="lead">As an increasing volume of expatriate executives, entrepreneurs, and global founders relocate their families permanently to Dubai, demand for comprehensive master-planned communities has reached historic highs.</p>
                    
                    <h2>1. The "15-Minute City" Master-Planned Philosophy</h2>
                    <p>Master communities such as Dubai Hills Estate, Tilal Al Ghaf, Jumeirah Golf Estates, and Damac Hills are designed around self-sustaining neighborhood ecosystems where world-class schools, healthcare clinics, retail hubs, and championship golf courses are all reachable within minutes.</p>

                    <h2>2. Proximity to Outstanding KHDA-Rated Schools</h2>
                    <p>For international families, educational excellence is the primary determinant of property location. Communities located within immediate proximity to top-tier international institutions—such as King’s School, Repton, Dubai College, and GEMS Wellington—command a demonstrable 15% – 20% rental premium and experience virtually zero tenant vacancy periods.</p>

                    <blockquote>
                        "Homes within walking distance to accredited British and International Baccalaureate schools consistently exhibit the highest secondary-market resale retention in the UAE."
                    </blockquote>

                    <h2>3. Health, Wellness & Outdoor Lifestyle Infrastructure</h2>
                    <p>Modern family living in Dubai prioritizes pedestrianized green corridors, cycling circuits, swimmable crystal lagoons, and community sports parks. These holistic wellness features protect long-term asset value and create resilient neighborhoods where families establish deep multi-year roots.</p>
                ',
            ],
        ];

        foreach ($articles as $index => $item) {
            $pageId = 'insight-' . $item['slug'];

            $page = Page::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'id' => $pageId,
                    'page_name' => $item['title'],
                    'title' => $item['title'],
                    'template' => 'Insight',
                    'status' => 'Published',
                    'is_fixed' => false,
                    'author' => 'FS Advisory Research Desk',
                    'last_edited' => now()->format('Y-m-d H:i:s'),
                    'meta_title' => $item['title'] . ' | FS Advisory Dubai Insights',
                    'meta_description' => $item['excerpt'],
                    'meta_keywords' => strtolower($item['category']) . ', dubai real estate, market intelligence, fs advisory, property investment',
                    'canonical_url' => url('/insights/' . $item['slug']),
                ]
            );

            // Block 1: Hero Section
            PageBlock::updateOrCreate(
                [
                    'page_id' => $page->id,
                    'section_key' => 'ins-hero',
                ],
                [
                    'id' => 'block-hero-' . $page->id,
                    'type' => 'InsightHeroSection',
                    'order' => 1,
                    'is_visible' => true,
                    'content' => [
                        'heading' => $item['title'],
                        'title' => $item['title'],
                        'subtitle' => $item['category'],
                        'category' => $item['category'],
                        'body' => $item['excerpt'],
                        'image' => $item['image'],
                        'images' => [
                            ['url' => $item['image'], 'alt' => $item['title']],
                        ],
                        'read_time' => $item['read_time'],
                        'published_date' => $item['published_date'],
                        'buttonText' => 'BOOK STRATEGY SESSION',
                        'buttonUrl' => '#booking-modal',
                        'secondaryButtonText' => 'EXPLORE ALL INSIGHTS',
                        'secondaryButtonUrl' => '/insights',
                    ],
                ]
            );

            // Block 2: In-Depth Content Editor Section
            PageBlock::updateOrCreate(
                [
                    'page_id' => $page->id,
                    'section_key' => 'ins-content',
                ],
                [
                    'id' => 'block-content-' . $page->id,
                    'type' => 'InsightContentSection',
                    'order' => 2,
                    'is_visible' => true,
                    'content' => [
                        'title' => 'Executive Analysis & Market Overview',
                        'subtitle' => 'IN-DEPTH RESEARCH SCOPE',
                        'body' => trim($item['content']),
                    ],
                ]
            );
        }
    }
}
