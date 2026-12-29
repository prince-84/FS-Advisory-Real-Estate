<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Database\Seeder;

class ToolsMainPageSeeder extends Seeder
{
    public function run(): void
    {
        $existing = Page::where('id', 'core-tools')->orWhere('slug', 'tools')->first();
        $pageData = [
            'page_name' => 'Tools',
            'title' => 'Dubai Property Calculators and Checkers',
            'slug' => 'tools',
            'status' => 'Published',
            'template' => 'Tools',
            'is_fixed' => true,
            'author' => 'Faraz Shafi',
            'last_edited' => '2026-12-28 00:00:00',
            'meta_title' => 'Dubai Property Calculators and Checkers 2027 | FS Advisory',
            'meta_description' => 'Free Dubai property calculators and checkers: rent increase, buying cost, Golden Visa, net rent, escrow and Oqood checks with clear answers before you pay.',
            'meta_keywords' => 'dubai property calculators, dubai rent increase calculator, dubai buying cost calculator, golden visa checker dubai',
            'canonical_url' => 'https://fsadvisory.ae/tools',
        ];
        if ($existing) {
            $existing->update($pageData);
            $page = $existing;
        } else {
            $page = Page::create(array_merge(['id' => 'core-tools'], $pageData));
        }

        $longContentHtml = <<<'HTML'
<p>Every Dubai property decision has a number behind it. Rent increase, buying cost, Golden Visa value, net rent after service charges, or the cash you keep when you sell. These free calculators and checkers give you that number first, before you sign, pay or accept an offer.</p>
<p><em>Last updated: 28 December 2026. Reviewed by Faraz Shafi, Founder and Managing Director, FS Advisory.</em></p>

<h3>Which checker do you need</h3>
<ul>
    <li><strong>Can my landlord raise the rent?</strong> <a href="https://fsadvisory.ae/tools/dubai-rent-increase-eviction-notice-checker">Rent Increase and Eviction Notice Checker</a> &mdash; RERA cap band, 90-day notice and 3-month eviction rule.</li>
    <li><strong>What will buying really cost?</strong> <a href="https://fsadvisory.ae/tools/dubai-buying-cost-calculator">Buying Cost Calculator</a> &mdash; Transfer fee, agency, mortgage and total cash to keys.</li>
    <li><strong>Does my property qualify for Golden Visa?</strong> <a href="https://fsadvisory.ae/tools/dubai-golden-visa-property-checker">Golden Visa Property Checker</a> &mdash; AED 2 million rule and your share value.</li>
    <li><strong>What rent do I keep after charges?</strong> <a href="https://fsadvisory.ae/tools/dubai-net-rent-service-charge-checker">Net Rent and Service Charge Checker</a> &mdash; Gross rent minus service charges and management.</li>
    <li><strong>Is this off-plan project safe?</strong> <a href="https://fsadvisory.ae/tools/dubai-escrow-oqood-checker">Escrow and Oqood Checker</a> &mdash; Project registration, escrow account and permit checks.</li>
    <li><strong>Is this deal really below original price?</strong> <a href="https://fsadvisory.ae/tools/dubai-deal-xray-below-op-checker">Deal X-Ray Checker</a> &mdash; Price against original price and market value.</li>
</ul>

<h3>Expert Insights</h3>
<blockquote>
    <p>A calculator is only as good as the numbers you put in. Use your Ejari rent, your developer statement and your bank liability letter, not portal asking prices. When the result is close to a limit, get the documents checked before you act, because one wrong figure changes the answer.</p>
</blockquote>

<h3>How these Dubai property calculators work</h3>
<p>Enter your own figures and the checker works out the answer on the page. No sign up is needed to see the result. Each checker explains the rule behind the number, such as the RERA rent cap, the 90-day rent notice, the 3-month eviction notice under Law No. 31 of 2026, or the AED 2 million Golden Visa property rule, so you can see why the answer is what it is.</p>
<p>The results are a planning guide, not a court order or a bank approval. Official figures come from the Smart Rental Index, Dubai Land Department records, your developer statement and your bank. Where a checker needs an official figure, it tells you exactly which number to fetch and where from.</p>

<h3>When to talk to FS Advisory</h3>
<p>If your result shows a rent demand above the cap, an eviction notice that looks short, a buying cost higher than expected, or a deal that is not really below original price, talk to our team before you sign. Our <a href="https://fsadvisory.ae/advisory">Dubai advisory team</a> checks the documents behind the number, and our <a href="https://fsadvisory.ae/services">Dubai property services</a> cover buying, selling, management and visa assistance in one place.</p>
<p>Reviewed by Faraz Shafi. These calculators are general information for planning. They are not legal, tax or banking advice for your personal situation.</p>
<p><strong>Related FS Advisory pages:</strong> <a href="https://fsadvisory.ae/advisory">Advisory</a>, <a href="https://fsadvisory.ae/services">Services</a>, <a href="https://fsadvisory.ae/services/property-advisory">Property Advisory</a>, <a href="https://fsadvisory.ae/services/property-management">Property Management</a>, <a href="https://fsadvisory.ae/contact">Contact</a>.</p>
HTML;

        $blocks = [
            [
                'id' => 'tools-hero',
                'type' => 'text',
                'section_key' => 'ServicesHeroSection',
                'order' => 1,
                'is_visible' => true,
                'content' => [
                    'sectionName' => 'Tools Hero',
                    'subtitle' => 'FS Advisory Tools',
                    'heading' => 'Dubai Property Calculators and Checkers',
                    'title' => 'Dubai Property Calculators and Checkers',
                    'body' => 'Free calculators and checkers for Dubai property decisions. Rent increase, buying cost, Golden Visa, net rent and escrow checks, with the real numbers before you pay.',
                    'image' => '/servicehero.png',
                    'imageAlt' => 'Dubai property calculators and checkers FS Advisory',
                    'buttonText' => 'Book a Consultation',
                    'buttonUrl' => '#booking-modal',
                    'secondaryButtonText' => 'Use a Checker',
                    'secondaryButtonUrl' => '#tools-coverage',
                ],
            ],
            [
                'id' => 'tools-steps',
                'type' => 'section',
                'section_key' => 'ServicesStepsSection',
                'order' => 2,
                'is_visible' => true,
                'content' => [
                    'sectionName' => 'Tools Steps',
                    'eyebrow' => 'OUR PROCESS',
                    'heading' => 'How Our Checkers Work',
                    'subtitle' => 'Clear Dubai rules and real document numbers in four simple steps.',
                    'items' => [
                        [
                            'step' => '01',
                            'title' => 'Pick Your Checker',
                            'text' => 'Rent, buying cost, Golden Visa, net rent or escrow.',
                            'paragraph' => 'Choose the checker that matches your decision, from rent increase to escrow safety, and start with the question you need answered first.',
                        ],
                        [
                            'step' => '02',
                            'title' => 'Enter Your Figures',
                            'text' => 'Ejari rent, price, dues and dates from your documents.',
                            'paragraph' => 'Use real figures from your Ejari contract, developer statement and bank letter, not portal asking prices, so the answer matches your documents.',
                        ],
                        [
                            'step' => '03',
                            'title' => 'See The Answer',
                            'text' => 'Clear result with the rule behind the number.',
                            'paragraph' => 'The checker shows the result on the page with the Dubai rule behind it, RERA cap, DLD record or Law No. 31 of 2026, so you know why.',
                        ],
                        [
                            'step' => '04',
                            'title' => 'Talk To Us',
                            'text' => 'Document check before you sign or pay.',
                            'paragraph' => 'If the result is close to a limit or looks wrong, send us your documents and we confirm the number before you sign or pay anything.',
                        ],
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
                    'sectionName' => 'Tools Disciplines',
                    'eyebrow' => 'WHAT WE COVER',
                    'subtitle' => 'WHAT WE COVER',
                    'heading' => 'Every Key Dubai Property Check',
                    'body' => 'From RERA rent caps to off-plan escrow verification, run the exact check you need.',
                    'items' => [
                        [
                            'badge' => '01',
                            'title' => 'Rent Checkers',
                            'text' => 'RERA cap, 90-day notice and eviction rule checks.',
                            'link' => 'https://fsadvisory.ae/tools/dubai-rent-increase-eviction-notice-checker',
                        ],
                        [
                            'badge' => '02',
                            'title' => 'Buying Cost',
                            'text' => 'Transfer fee, agency and total cash to keys.',
                            'link' => 'https://fsadvisory.ae/tools/dubai-buying-cost-calculator',
                        ],
                        [
                            'badge' => '03',
                            'title' => 'Visa and Net Rent',
                            'text' => 'Golden Visa value and rent after service charges.',
                            'link' => 'https://fsadvisory.ae/tools/dubai-golden-visa-property-checker',
                        ],
                        [
                            'badge' => '04',
                            'title' => 'Deal and Escrow',
                            'text' => 'Below original price and off-plan safety checks.',
                            'link' => 'https://fsadvisory.ae/tools/dubai-escrow-oqood-checker',
                        ],
                    ],
                    'trust' => [
                        'eyebrow' => 'WHY PROPERTY OWNERS TRUST US',
                        'heading' => 'Why Property Owners Trust Us',
                        'body' => 'FS Advisory checks the property, the price and the paperwork before you pay. Every checker on this page is built on the real Dubai rules, RERA rent cap, Dubai Land Department records and Law No. 31 of 2026, so the answer you see matches the documents you will sign.',
                        'image' => '/servicehero.png',
                        'imageAlt' => 'Dubai property document and number check before buying',
                        'stats' => [
                            ['figure' => 'Free checkers', 'label' => 'No sign up needed'],
                            ['figure' => 'Real rules', 'label' => 'RERA, DLD and Law 31 based'],
                            ['figure' => 'Document check', 'label' => 'Before you sign or pay'],
                        ],
                    ],
                    'pillars' => [
                        ['title' => 'Independent Advice', 'text' => 'We work for the buyer, seller and landlord, not the developer.'],
                        ['title' => 'Numbers First', 'text' => 'Price, cost and rent checked in writing before any commitment.'],
                        ['title' => 'One Point of Contact', 'text' => 'Advisory, management and visa help from one team in Dubai.'],
                    ],
                    'bannerTitle' => 'Not Sure About Your Result?',
                    'bannerHeading' => 'Not Sure About Your Result?',
                    'bannerBody' => 'Send us your checker result and documents. We will confirm the number before you sign or pay.',
                    'bannerButtonText' => 'Book a Consultation',
                    'bannerButtonUrl' => 'https://fsadvisory.ae/contact',
                    'bannerImageAlt' => 'Talk to FS Advisory Dubai about your checker result',
                ],
            ],
            [
                'id' => 'tools-difference',
                'type' => 'SECTION',
                'section_key' => 'ServicesDifferenceSection',
                'order' => 4,
                'is_visible' => true,
                'content' => [
                    'sectionName' => 'Tools Difference',
                    'eyebrow' => 'THE DIFFERENCE',
                    'subtitle' => 'THE DIFFERENCE',
                    'heading' => 'Why FS Advisory',
                    'body' => 'FS Advisory checks the property, the price and the paperwork before you pay.',
                    'items' => [
                        [
                            'title' => 'No Sales Pressure',
                            'description' => 'We work for the buyer, seller and landlord, not the developer. Our advice reflects what the data supports, including when that means not proceeding.',
                        ],
                        [
                            'title' => 'Real Rules & Records',
                            'description' => 'Every checker on this page is built on real Dubai rules, RERA rent cap, Dubai Land Department records and Law No. 31 of 2026.',
                        ],
                        [
                            'title' => 'Numbers First',
                            'description' => 'Price, cost and rent checked in writing before any commitment. Real document figures give a correct answer, portal asking prices do not.',
                        ],
                        [
                            'title' => 'One Point of Contact',
                            'description' => 'Advisory, management and visa help from one team in Dubai, so your numbers and paperwork stay aligned from start to finish.',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'block-tools-fullcontent',
                'type' => 'FullContentSection',
                'section_key' => 'FullContentSection',
                'order' => 5,
                'is_visible' => true,
                'content' => [
                    'heading' => 'Dubai Property Calculators and Checkers Guide',
                    'body' => $longContentHtml,
                ],
            ],
            [
                'id' => 'tools-banner',
                'type' => 'section',
                'section_key' => 'ToolsBannerSection',
                'order' => 6,
                'is_visible' => true,
                'content' => [
                    'sectionName' => 'Consultation Banner',
                    'heading' => 'Not Sure About Your Result?',
                    'body' => 'Send us your checker result and documents. We will confirm the number before you sign or pay.',
                    'buttonText' => 'Book a Consultation',
                    'buttonUrl' => 'https://fsadvisory.ae/contact',
                ],
            ],
            [
                'id' => 'block-tools-faqs',
                'type' => 'FaqSection',
                'section_key' => 'FaqSection',
                'order' => 7,
                'is_visible' => true,
                'content' => [
                    'heading' => 'Frequently Asked Questions',
                    'subtitle' => 'TOOLS & CALCULATORS FAQ',
                    'items' => [
                        [
                            'question' => 'Are these Dubai property calculators free?',
                            'answer' => 'Yes. Every checker on this page is free to use and no sign up is needed to see the result.',
                        ],
                        [
                            'question' => 'Which checker should I use first?',
                            'answer' => 'Use the checker that matches your decision: rent increase for a landlord demand, buying cost before booking, Golden Visa before choosing a property, and escrow before paying a developer.',
                        ],
                        [
                            'question' => 'Are the results official?',
                            'answer' => 'No. Results are a planning guide based on the figures you enter. Official figures come from the Smart Rental Index, Dubai Land Department records, your developer statement and your bank.',
                        ],
                        [
                            'question' => 'What documents do I need before using a checker?',
                            'answer' => 'Keep your Ejari contract, developer statement, bank liability letter and any notice you received ready. Real document figures give a correct answer, portal asking prices do not.',
                        ],
                        [
                            'question' => 'What if my result looks wrong?',
                            'answer' => 'Check the figures you entered first. If the result still shows a problem, such as rent above the cap or a short eviction notice, talk to FS Advisory before you sign or pay.',
                        ],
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
