<?php

namespace Database\Seeders;

use App\Models\GlobalSection;
use Illuminate\Database\Seeder;

class CalculatorGlobalSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'key' => 'dubai-rent-eviction-checker',
                'name' => 'Dubai Rent Increase & Eviction Notice Checker',
                'subtitle' => 'RERA INDEX & NOTICE TIMELINE CHECKER',
                'body' => 'Check the maximum permitted rent increase band and your notice deadline or earliest vacant date indication in seconds.',
                'desc' => 'Interactive Dubai RERA rent increase band & eviction notice timeline checker.',
                'order' => 100,
            ],
            [
                'key' => 'dubai-property-management-fee-calculator',
                'name' => 'Dubai Property Management Fee Calculator',
                'subtitle' => 'YEAR ONE & RENEWAL COST CALCULATOR',
                'body' => 'Compare percentage management fees, leasing and renewal charges, VAT, and flat-fee packages to see your exact net rent kept.',
                'desc' => 'Year 1 & renewal management fee, leasing, VAT, and flat-fee comparison.',
                'order' => 101,
            ],
            [
                'key' => 'dubai-off-plan-escrow-oqood-checker',
                'name' => 'Off-Plan Project Escrow & Oqood Checker',
                'subtitle' => 'ESCROW, OQOOD & TRAKHEESI CHECKER',
                'body' => 'Answer 7 quick verification checks to see whether to Proceed, Pause, or Stop before transferring funds.',
                'desc' => '7-check DLD, Mashrooi, Trakheesi, Escrow & Oqood verification.',
                'order' => 102,
            ],
            [
                'key' => 'dubai-net-rent-service-charge-checker',
                'name' => 'Dubai Net Rent & Service Charge Checker',
                'subtitle' => 'NET RENTAL INCOME AFTER SERVICE CHARGES',
                'body' => 'Calculate your true monthly and annual net rent after Dubai service charges, management fees, vacancy, cooling, and maintenance.',
                'desc' => 'Gross vs net monthly and annual rental yield after Dubai costs.',
                'order' => 103,
            ],
            [
                'key' => 'dubai-golden-visa-property-checker',
                'name' => 'Dubai Golden Visa Property Checker',
                'subtitle' => 'AED 2,000,000 SHARE & EQUITY CHECKER',
                'body' => 'Check whether your ownership share reaches the AED 2,000,000 threshold for UAE Golden Visa property eligibility.',
                'desc' => 'Check whether your ownership share reaches the AED 2M threshold.',
                'order' => 104,
            ],
            [
                'key' => 'dubai-deal-xray-below-op-checker',
                'name' => 'Dubai Below OP Deal Checker',
                'subtitle' => 'BELOW ORIGINAL PRICE & CASH BREAKDOWN',
                'body' => 'Verify the real discount vs original price, cash needed now, remaining developer balance, and document red flags.',
                'desc' => 'Verify real discount vs OP, cash needed now, yields, and red flags.',
                'order' => 105,
            ],
            [
                'key' => 'dubai-agent-support-quiz',
                'name' => 'Real Estate Support Need Quiz',
                'subtitle' => 'FIND YOUR EXACT SUPPORT PATH',
                'body' => 'Select your goal, location, timeline, and stage to get routed to the right Dubai advisory desk.',
                'desc' => 'Route buyers, sellers, and landlords to the right Dubai support path.',
                'order' => 106,
            ],
            [
                'key' => 'dubai-family-office-portfolio-checker',
                'name' => 'Family Office Portfolio & Net Yield Checker',
                'subtitle' => 'FAMILY OFFICE PORTFOLIO HEALTH CHECK',
                'body' => 'Review document readiness and calculate per-property net yield on acquisition cost without creating an account.',
                'desc' => 'Portfolio document intake checklist and per-property net yield calculator.',
                'order' => 107,
            ],
        ];

        foreach ($items as $it) {
            GlobalSection::updateOrCreate(
                ['section_key' => $it['key']],
                [
                    'name' => $it['name'],
                    'category' => 'Calculator',
                    'blade_view' => 'partials.global_sections.' . $it['key'],
                    'description' => $it['desc'],
                    'content' => [
                        'heading' => $it['name'],
                        'subtitle' => $it['subtitle'],
                        'body' => $it['body'],
                    ],
                    'order' => $it['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
