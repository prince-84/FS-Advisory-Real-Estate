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
                'desc' => 'Interactive Dubai RERA rent increase band & eviction notice timeline checker.',
                'order' => 100,
            ],
            [
                'key' => 'dubai-property-management-fee-calculator',
                'name' => 'Dubai Property Management Fee Calculator',
                'desc' => 'Year 1 & renewal management fee, leasing, VAT, and flat-fee comparison.',
                'order' => 101,
            ],
            [
                'key' => 'dubai-off-plan-escrow-oqood-checker',
                'name' => 'Off-Plan Project Escrow & Oqood Checker',
                'desc' => '7-check DLD, Mashrooi, Trakheesi, Escrow & Oqood verification.',
                'order' => 102,
            ],
            [
                'key' => 'dubai-net-rent-service-charge-checker',
                'name' => 'Dubai Net Rent & Service Charge Checker',
                'desc' => 'Gross vs net monthly and annual rental yield after Dubai costs.',
                'order' => 103,
            ],
            [
                'key' => 'dubai-golden-visa-property-checker',
                'name' => 'Dubai Golden Visa Property Checker',
                'desc' => 'Check whether your ownership share reaches the AED 2M threshold.',
                'order' => 104,
            ],
            [
                'key' => 'dubai-deal-xray-below-op-checker',
                'name' => 'Dubai Below OP Deal Checker',
                'desc' => 'Verify real discount vs OP, cash needed now, yields, and red flags.',
                'order' => 105,
            ],
            [
                'key' => 'dubai-agent-support-quiz',
                'name' => 'Real Estate Support Need Quiz',
                'desc' => 'Route buyers, sellers, and landlords to the right Dubai support path.',
                'order' => 106,
            ],
            [
                'key' => 'dubai-family-office-portfolio-checker',
                'name' => 'Family Office Portfolio & Net Yield Checker',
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
                    'content' => ['heading' => $it['name']],
                    'order' => $it['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}

