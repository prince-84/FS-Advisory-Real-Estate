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
            [
                'key' => 'dubai-eviction-notice-date-calculator',
                'name' => 'Dubai Eviction Notice Checker and Date Calculator',
                'subtitle' => 'FREE CHECKER • NO SIGN-UP',
                'body' => 'Check your eviction notice dates, rent increase cap, Ejari status, and estimated RDC filing fee in seconds.',
                'desc' => 'Tenant and overseas landlord eviction notice date calculator, RERA rent cap, POA & Ejari checks, and RDC fee estimator.',
                'order' => 108,
            ],
            [
                'key' => 'dubai-sell-from-abroad-proceeds-calculator',
                'name' => 'Sell Your Dubai Property From Abroad — Net Proceeds Calculator',
                'subtitle' => 'OVERSEAS SELLER NET PROCEEDS CALCULATOR',
                'body' => 'Estimate your net proceeds in hand after mortgage settlement, developer dues, commission, and transfer costs without travelling to Dubai.',
                'desc' => 'Overseas seller net proceeds calculator with mortgage early settlement estimate, NOC dues, and commission VAT.',
                'order' => 109,
            ],
            [
                'key' => 'dubai-buying-cost-calculator',
                'name' => 'Dubai Buying Cost Calculator — DLD Fees and Cash Needed',
                'subtitle' => 'CASH TO KEYS & DLD FEE CALCULATOR',
                'body' => 'Calculate DLD transfer fees, trustee charges, mortgage costs, first-year service charges, and total cash needed to get your keys.',
                'desc' => 'Cash & mortgage buying cost calculator with DLD fee, trustee fee bands, bank fees, and first-year service charges.',
                'order' => 110,
            ],
            [
                'key' => 'dubai-sell-off-plan-break-even-calculator',
                'name' => 'Sell Off-Plan Property in Dubai Before Handover — Break-Even Calculator',
                'subtitle' => 'OFF-PLAN RESALE BREAK-EVEN CALCULATOR',
                'body' => 'Calculate your exact break-even resale price, premium needed, cash back in hand, and net profit or loss before handover.',
                'desc' => 'Off-plan resale break-even price, premium percentage, cash back, and net profit or loss calculator.',
                'order' => 111,
            ],
            [
                'key' => 'dubai-mortgage-affordability-calculator',
                'name' => 'Dubai Mortgage Affordability Calculator',
                'subtitle' => 'UAE CENTRAL BANK LIMITS & CASH NEEDED',
                'body' => 'Calculate your maximum loan, maximum home price, required down payment, DLD and closing fees, and the exact limit holding your borrowing back.',
                'desc' => '3-mode UAE Central Bank mortgage affordability, salary needed, and cash-I-have calculator.',
                'order' => 112,
            ],
            [
                'key' => 'dubai-price-per-sqft-calculator',
                'name' => 'Dubai Price per Sq Ft Calculator',
                'subtitle' => 'DLD AREA MEDIAN & USABLE AREA CHECKER',
                'body' => 'Calculate headline and usable price per sq ft, compare against DLD area medians, and see if a property is fairly priced or overpriced.',
                'desc' => '3-mode DLD price per sq ft checker, property comparison, and budget-to-size calculator.',
                'order' => 113,
            ],
            [
                'key' => 'dubai-off-plan-vs-ready-calculator',
                'name' => 'Dubai Off-Plan vs Ready Property Calculator',
                'subtitle' => 'TRUE PREMIUM, LOST RENT & BREAK-EVEN COMPARISON',
                'body' => 'Compare an off-plan purchase against a ready home after lost net rent, payment plan time-value benefit, DLD waivers, and closing costs.',
                'desc' => 'Off-plan vs ready true premium, lost rent, DLD waiver, and break-even price comparison.',
                'order' => 114,
            ],
            [
                'key' => 'dubai-rent-vs-buy-calculator',
                'name' => 'Dubai Rent vs Buy Calculator',
                'subtitle' => 'TRUE NET COST, EQUITY & BREAK-EVEN YEAR',
                'body' => 'Compare renting versus buying in Dubai over your exact stay horizon, including buying/selling fees, mortgage interest, Ejari, and opportunity cost.',
                'desc' => 'Full 25-year rent vs buy net cost, payment breakdown, residency LTV, and break-even year calculator.',
                'order' => 115,
            ],
            [
                'key' => 'dubai-mortgage-release-checker',
                'name' => 'Dubai Mortgage Release Checker',
                'subtitle' => 'DLD MORTGAGE RELEASE & TRUSTEE FEE CHECKER',
                'body' => 'Estimate DLD mortgage release fees, trustee charges, and whether your release can go through your bank online system or a registration trustee office.',
                'desc' => 'DLD mortgage release, title deed, drawing fees, trustee fee, and route checker.',
                'order' => 116,
            ],
            [
                'key' => 'property-blocking-unblocking-dubai',
                'name' => 'Property Blocking and Unblocking Dubai Checker',
                'subtitle' => 'MORTGAGED SALE BLOCKING, RELEASE & DLD TRANSFER FEES',
                'body' => 'Estimate DLD sale transfer fees, property blocking and release stages, and registrar charges for mortgaged or unmortgaged Dubai sales.',
                'desc' => 'Mortgaged sale blocking, release, DLD 4% sale fee, registrar, and payer split checker.',
                'order' => 117,
            ],
            [
                'key' => 'dubai-gift-transfer-family-checker',
                'name' => 'Dubai Gift Transfer Family Checker',
                'subtitle' => 'DLD 0.125% FAMILY GIFT TRANSFER & TRUSTEE FEE CHECKER',
                'body' => 'Check eligibility and estimated DLD gift transfer fees (0.125%, minimum AED 2,000) versus a standard 4% sale transfer.',
                'desc' => 'DLD family/company gift transfer eligibility, 0.125% fee, and trustee fee checker.',
                'order' => 118,
            ],
            [
                'key' => 'off-plan-resale-transfer-dubai-checker',
                'name' => 'Off-Plan Resale Transfer Checker',
                'subtitle' => 'OFF-PLAN EQUITY, DLD & TRANSFER DAY CASH CHECKER',
                'body' => 'Enter written figures only. Developer NOC and trustee lines must be confirmed for your project.',
                'desc' => 'Off-plan resale buyer equity cheque, DLD 4%, NOC, commission, and seller net proceeds checker.',
                'order' => 119,
            ],
            [
                'key' => 'dubai-mortgage-registration-fee-calculator',
                'name' => 'Dubai Mortgage Registration Fee Calculator',
                'subtitle' => 'DLD 0.25% MORTGAGE REGISTRATION & SERVICE PARTNER FEE',
                'body' => 'Calculate your DLD 0.25% mortgage registration fee, fixed DLD charges, and optional service partner fee.',
                'desc' => 'DLD 0.25% mortgage registration, fixed fees, and optional service partner fee calculator.',
                'order' => 120,
            ],
            [
                'key' => 'dubai-property-transfer-trustee-office-checker',
                'name' => 'Property Transfer Trustee Office Checker',
                'subtitle' => 'DLD TRANSFER FEE, FIXED FEES & TRUSTEE OFFICE CHECKER',
                'body' => 'Calculate your DLD transfer fee share, fixed title/map/knowledge/innovation fees, and registration trustee fee.',
                'desc' => 'DLD 4% / 2% / custom share transfer fee, fixed fees, and trustee fee checker.',
                'order' => 121,
            ],
            [
                'key' => 'ejari-renewal-dubai-checker',
                'name' => 'Ejari Renewal Checker',
                'subtitle' => 'ONLINE VS TRUSTEE CENTRE FEE & DOCUMENT READINESS',
                'body' => 'Compare online (Dubai REST / DLD website) vs trustee centre Ejari renewal fees and verify your document readiness.',
                'desc' => 'Ejari online vs trustee centre fee comparison and document readiness checklist.',
                'order' => 122,
            ],
            [
                'key' => 'ejarah-lease-to-own-dld-registration-checker',
                'name' => 'Ejarah Lease-to-Own DLD Registration Checker',
                'subtitle' => 'OFFICIAL DLD LEASE-TO-OWN REGISTRATION FEE CHECKER',
                'body' => 'Enter your sale value and bank rental value to see DLD-listed Lease-to-Own registration fee lines.',
                'desc' => 'DLD Lease-to-Own 2%+2% sale share, 0.25% lease registration, and trustee fee checker.',
                'order' => 123,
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
