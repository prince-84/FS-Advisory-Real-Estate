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
                'section_key' => 'OverseasStepsSection',
                'order' => 2,
                'content' => [
                    'sectionName' => 'Overseas Steps',
                    'subtitle' => 'HOW IT WORKS',
                    'heading' => 'Four Clear Steps From Abroad',
                    'items' => [
                        ['number' => '01', 'title' => 'Share Your Goal', 'description' => 'Tell us whether you are buying, selling, renting out, or structuring a Golden Visa from abroad.'],
                        ['number' => '02', 'title' => 'Verify Numbers & Docs', 'description' => 'We check DLD transaction prices, escrow/Oqood, service charges, and POA wording before you commit.'],
                        ['number' => '03', 'title' => 'Remote Execution', 'description' => 'Proceed via verified developer/trustee channels with proceeds always paid in the owner name.'],
                        ['number' => '04', 'title' => 'Ongoing Oversight', 'description' => 'Clear reporting, Ejari renewals, and net yield tracking while you stay overseas.'],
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
                'type' => 'section',
                'section_key' => 'OverseasDifferenceSection',
                'order' => 4,
                'content' => [
                    'sectionName' => 'Overseas Difference',
                    'subtitle' => 'WHY OVERSEAS OWNERS WORK WITH US',
                    'heading' => 'Built For Clarity Across Borders',
                    'body' => 'Independent advice backed by DLD transaction records, written fee breakdowns, and direct communication with our Dubai advisory desk.',
                    'pillars' => [
                        ['title' => 'Proceeds in Owner Name', 'description' => 'Sale proceeds are always structured to be paid directly in the registered owner name.'],
                        ['title' => 'DLD Verified Data', 'description' => 'Every price, yield, and escrow check is cross-referenced against official Dubai records.'],
                        ['title' => 'Single Point of Contact', 'description' => 'One senior advisor coordinating with trustees, developers, and your local representatives.'],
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

