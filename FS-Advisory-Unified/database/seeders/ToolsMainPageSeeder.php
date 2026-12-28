<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Database\Seeder;

class ToolsMainPageSeeder extends Seeder
{
    public function run(): void
    {
        $page = Page::updateOrCreate(
            ['id' => 'core-tools'],
            [
                'page_name' => 'Tools',
                'title' => 'Dubai Real Estate Calculators & Advisory Tools | FS Advisory',
                'slug' => 'tools',
                'status' => 'Published',
                'template' => 'Tools',
                'is_fixed' => true,
                'author' => 'FS Advisory Admin',
                'last_edited' => now()->format('Y-m-d H:i:s'),
                'meta_title' => 'Dubai Real Estate Calculators & Checkers | FS Real Estate Advisory',
                'meta_description' => 'Free interactive Dubai real estate calculators and checkers for rent increases, eviction notices, Golden Visa eligibility, net rental yield, management fees, and off-plan escrow checks.',
                'meta_keywords' => 'dubai real estate tools, dubai rent calculator, golden visa checker, net yield calculator, fs advisory',
                'canonical_url' => 'https://fsadvisory.ae/tools',
            ]
        );

        $blocks = [
            [
                'id' => 'tools-hero',
                'type' => 'text',
                'section_key' => 'ServicesHeroSection',
                'order' => 1,
                'is_visible' => true,
                'content' => [
                    'subtitle' => 'PRECISION ADVISORY TOOLS',
                    'heading' => 'Dubai Real Estate Calculators & Checkers',
                    'title' => 'Dubai Real Estate Calculators & Checkers',
                    'body' => 'Independent, instant calculators and compliance checkers built to help Dubai buyers, sellers, and landlords verify numbers before making a commitment.',
                    'image' => '/servicehero.png',
                    'buttonText' => 'BOOK STRATEGY SESSION',
                    'buttonUrl' => '#booking-modal',
                    'secondaryButtonText' => 'EXPLORE SERVICES',
                    'secondaryButtonUrl' => '/services',
                ],
            ],
            [
                'id' => 'tools-steps',
                'type' => 'section',
                'section_key' => 'ServicesStepsSection',
                'order' => 2,
                'is_visible' => true,
                'content' => [
                    'eyebrow' => 'HOW OUR TOOLS WORK',
                    'heading' => 'Verify Your Numbers in Three Clear Steps',
                    'subtitle' => 'Every calculator runs privately in your browser with instant results and optional WhatsApp advisory review.',
                    'items' => [
                        ['step' => '01', 'title' => 'Enter Your Figures', 'text' => 'Input your rent, property price, service charges, or contract dates into the interactive tool.'],
                        ['step' => '02', 'title' => 'Instant Breakdown', 'text' => 'View permitted bands, net yields, cash needed, or compliance flags immediately on the same page.'],
                        ['step' => '03', 'title' => 'Advisory Review', 'text' => 'Send your result on WhatsApp or book a strategy session for a human second opinion.'],
                    ],
                ],
            ],
            [
                'id' => 'tools-disciplines',
                'type' => 'section',
                'section_key' => 'ServicesDisciplinesSection',
                'order' => 3,
                'is_visible' => true,
                'content' => [
                    'subtitle' => 'INTERACTIVE ADVISORY SUITE',
                    'heading' => 'Our Dubai Property Tools & Checkers',
                    'body' => 'Select any tool below to run instant calculations, check RERA rules, and verify costs.',
                    'items' => [],
                ],
            ],
            [
                'id' => 'tools-difference',
                'type' => 'SECTION',
                'section_key' => 'ServicesDifferenceSection',
                'order' => 4,
                'is_visible' => true,
                'content' => [
                    'heading' => 'Independent Maths, Never Sales Hype',
                    'body' => 'Our tools are built around actual DLD rules, Mollak medians, and transparent fee formulas so you can make decisions with clarity.',
                ],
            ],
            [
                'id' => 'block-tools-fullcontent',
                'type' => 'FullContentSection',
                'section_key' => 'FullContentSection',
                'order' => 5,
                'is_visible' => true,
                'content' => [
                    'heading' => 'Built for Dubai Buyers, Landlords & Family Offices',
                    'body' => '<p>Whether you are checking a RERA rent renewal notice, verifying an off-plan escrow account before transferring a booking deposit, or calculating net rental yield after Mollak service charges, these tools give you clear, transparent numbers in seconds.</p><p>You can update this content anytime from <strong>CMS &rarr; Pages &rarr; Tools</strong>.</p>',
                ],
            ],
            [
                'id' => 'block-tools-faqs',
                'type' => 'FaqSection',
                'section_key' => 'FaqSection',
                'order' => 6,
                'is_visible' => true,
                'content' => [
                    'heading' => 'Frequently Asked Questions',
                    'subtitle' => 'TOOLS & CALCULATORS FAQ',
                    'items' => [
                        ['question' => 'Do these calculators store my personal or property data?', 'answer' => 'No. All calculations run locally in your browser. Nothing is stored unless you choose to send a summary on WhatsApp or submit a consultation form.'],
                        ['question' => 'Can I speak with an advisor after running a tool?', 'answer' => 'Yes. Every tool includes a one-click WhatsApp button with your result pre-filled and a Strategy Session booking option.'],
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
                    'is_visible' => $b['is_visible'],
                    'order' => $b['order'],
                    'content' => $b['content'],
                ]
            );
        }
    }
}

