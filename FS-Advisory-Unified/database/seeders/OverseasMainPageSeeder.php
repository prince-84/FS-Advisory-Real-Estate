<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Database\Seeder;

class OverseasMainPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = Page::where('id', 'core-overseas')->orWhere('slug', 'overseas')->first();
        $pageData = [
            'page_name' => 'Overseas',
            'title' => 'Buy, Sell & Manage Dubai Property From Abroad',
            'slug' => 'overseas',
            'status' => 'Published',
            'template' => 'OverseasMain',
            'is_fixed' => true,
            'author' => 'Faraz Shafi',
            'last_edited' => now()->format('Y-m-d H:i:s'),
            'meta_title' => 'Overseas Dubai Property Advisory | FS Advisory',
            'meta_description' => 'Independent Dubai real estate guidance for overseas buyers, sellers, and landlords — remote transfers, POA support, escrow checks, and Golden Visa structuring.',
            'meta_keywords' => 'buy dubai property from abroad, sell dubai property overseas, dubai real estate overseas investors, power of attorney dubai property',
            'canonical_url' => 'https://fsadvisory.ae/overseas',
        ];
        if ($page) {
            $page->update($pageData);
        } else {
            $page = Page::create(array_merge(['id' => 'core-overseas'], $pageData));
        }

        $blocks = [
            [
                'id' => 'overseas-hero',
                'type' => 'text',
                'section_key' => 'OverseasHeroSection',
                'order' => 1,
                'content' => [
                    'sectionName' => 'Overseas Hero',
                    'subtitle' => 'FS ADVISORY OVERSEAS DESK',
                    'heading' => 'Buy, Sell & Manage Dubai Property From Abroad',
                    'body' => 'Clear, independent guidance for non-resident buyers, overseas sellers, and international landlords investing in Dubai without travelling.',
                    'image' => '',
                    'buttonText' => 'Book a Consultation',
                    'buttonUrl' => '#booking-modal',
                    'secondaryButtonText' => 'Explore Overseas Guides',
                    'secondaryButtonUrl' => '#overseas-list',
                ],
            ],
            [
                'id' => 'overseas-steps',
                'type' => 'section',
                'section_key' => 'ServicesStepsSection',
                'order' => 2,
                'content' => [
                    'sectionName' => '8 Steps Process',
                    'eyebrow' => 'OUR PROCESS',
                    'heading' => 'Eight Clear Steps From Abroad',
                    'subtitle' => 'A clear, structured path from your first enquiry to completion.',
                    'items' => [
                        ['step' => '01', 'title' => 'Consultation', 'text' => 'Share your overseas goal & budget', 'paragraph' => 'We begin by understanding whether you are buying, selling, renting out, or structuring a Golden Visa from abroad.'],
                        ['step' => '02', 'title' => 'Valuation', 'text' => 'Data-backed DLD market valuation', 'paragraph' => 'We benchmark comparable Dubai Land Department transactions, rental yields, and developer track records.'],
                        ['step' => '03', 'title' => 'Due Diligence', 'text' => 'Escrow, Oqood & title verification', 'paragraph' => 'We verify project registration, escrow account status, service charges, and any outstanding developer dues.'],
                        ['step' => '04', 'title' => 'Strategy', 'text' => 'Clear fee & net proceeds plan', 'paragraph' => 'You receive a written breakdown of DLD fees, mortgage/POA costs, and expected net returns before committing.'],
                        ['step' => '05', 'title' => 'Viewings', 'text' => 'Live video or vetted inspection', 'paragraph' => 'Whether via live video walkthrough or trusted on-ground inspection, we shortlist verified properties only.'],
                        ['step' => '06', 'title' => 'Reports', 'text' => 'Transparent progress & ROI reports', 'paragraph' => 'Receive clear comparative reports on payment plans, projected net yield, and service charge benchmarks.'],
                        ['step' => '07', 'title' => 'Contracts', 'text' => 'Negotiation, POA & trustee transfer', 'paragraph' => 'We coordinate MOUs, developer NOCs, attested Power of Attorney steps, and Trustee Office transfers with proceeds in the owner name.'],
                        ['step' => '08', 'title' => 'After Sales', 'text' => 'Handover, snagging & management', 'paragraph' => 'Our support continues post-transfer with snagging inspections, Ejari leasing, and ongoing property oversight.'],
                    ],
                ],
            ],
            [
                'id' => 'overseas-disciplines',
                'type' => 'section',
                'section_key' => 'OverseasDisciplinesSection',
                'order' => 3,
                'content' => [
                    'sectionName' => 'Overseas Disciplines',
                    'subtitle' => 'WHAT WE COVER',
                    'heading' => 'Every Key Overseas Dubai Property Path',
                    'items' => [
                        ['number' => '01', 'title' => 'Buying From Abroad', 'description' => 'Remote booking, escrow verification, DLD fees, and mortgage planning for non-residents.'],
                        ['number' => '02', 'title' => 'Selling Without Travelling', 'description' => 'Net proceeds calculation, bank liability clearance, NOC steps, and Power of Attorney coordination.'],
                        ['number' => '03', 'title' => 'Remote Landlord Support', 'description' => 'Ejari, RERA rent checks, eviction notice timelines, and hands-off property management.'],
                        ['number' => '04', 'title' => 'Golden Visa & Succession', 'description' => 'AED 2M+ property eligibility checks and family-office succession structuring.'],
                    ],
                ],
            ],
            [
                'id' => 'overseas-difference',
                'type' => 'SECTION',
                'section_key' => 'ServicesDifferenceSection',
                'order' => 4,
                'content' => [
                    'sectionName' => 'Overseas Difference',
                    'eyebrow' => 'THE DIFFERENCE',
                    'subtitle' => 'THE DIFFERENCE',
                    'heading' => 'Why FS Advisory',
                    'body' => 'Independent advice backed by DLD transaction records, written fee breakdowns, and direct communication with our Dubai advisory desk.',
                    'items' => [
                        ['title' => 'Proceeds in Owner Name', 'description' => 'Sale proceeds are always structured to be paid directly in the registered owner name.'],
                        ['title' => 'DLD Verified Data', 'description' => 'Every price, yield, and escrow check is cross-referenced against official Dubai Land Department records.'],
                        ['title' => 'Single Point of Contact', 'description' => 'One senior advisor coordinating with trustees, developers, and your local representatives.'],
                        ['title' => 'No Sales Pressure', 'description' => 'We work for the buyer, seller, and landlord — our advice reflects what the numbers support.'],
                    ],
                ],
            ],
            [
                'id' => 'overseas-content',
                'type' => 'FullContentSection',
                'section_key' => 'FullContentSection',
                'order' => 5,
                'content' => [
                    'sectionName' => 'Full Content',
                    'heading' => 'Investing in Dubai Real Estate From Abroad',
                    'subtitle' => 'INDEPENDENT OVERSEAS DESK',
                    'body' => '<p>Whether you are based in the UK, India, Pakistan, Europe, or elsewhere, buying or selling Dubai property remotely requires clear verification of numbers, trustee procedures, and Power of Attorney requirements before you commit.</p><p>Select any country or topic guide above, or book a 30-minute consultation with our Dubai advisory team to map your exact next steps.</p>',
                ],
            ],
            [
                'id' => 'overseas-banner',
                'type' => 'section',
                'section_key' => 'OverseasBannerSection',
                'order' => 6,
                'content' => [
                    'sectionName' => 'Consultation Banner',
                    'heading' => 'Need Advice Tailored To Your Country & Goals?',
                    'body' => 'Book a 30-minute consultation with our Dubai advisory team. No obligation. Phone & WhatsApp: +971 52 447 4422.',
                    'buttonText' => 'Book a Consultation',
                    'buttonUrl' => '#booking-modal',
                ],
            ],
            [
                'id' => 'overseas-faqs',
                'type' => 'FaqSection',
                'section_key' => 'FaqSection',
                'order' => 7,
                'content' => [
                    'sectionName' => 'FAQs',
                    'subtitle' => 'OVERSEAS PROPERTY FAQ',
                    'heading' => 'Frequently Asked Questions',
                    'items' => [
                        ['question' => 'Can I buy or sell Dubai property without travelling to the UAE?', 'answer' => 'Yes. Many transactions are completed remotely using a properly attested Power of Attorney or developer-approved remote transfer procedures, with sale proceeds paid in the owner name.'],
                        ['question' => 'Do non-residents qualify for mortgages in Dubai?', 'answer' => 'Yes, several UAE banks offer non-resident mortgages, typically around 50% to 65% LTV depending on bank policy and income documentation.'],
                        ['question' => 'How do I verify an off-plan project before paying from abroad?', 'answer' => 'Always verify the project registration, escrow account number, and Oqood registration through Dubai Land Department records before transferring booking funds.'],
                    ],
                ],
            ],
        ];

        foreach ($blocks as $b) {
            PageBlock::updateOrCreate(
                ['id' => $b['id']],
                [
                    'page_id' => $page->id,
                    'type' => $b['type'],
                    'section_key' => $b['section_key'],
                    'is_visible' => true,
                    'order' => $b['order'],
                    'content' => $b['content'],
                ]
            );
        }
    }
}

