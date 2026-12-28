@php
    $calcKey = $globalSection->section_key ?? '';
    $calcName = $globalSection->name ?? 'this Calculator';

    $guides = [
        'dubai-rent-eviction-checker' => [
            'eyebrow' => 'HOW TO USE THIS CHECKER',
            'heading' => 'How to Check Your Rent Increase & Eviction Notice',
            'steps' => [
                ['step' => '01', 'title' => 'Enter Tenancy Details', 'text' => 'Fill in your current annual rent, Dubai area, bedrooms, Ejari expiry date, and whether Ejari is registered.'],
                ['step' => '02', 'title' => 'Add Index & Notice Info', 'text' => 'Optionally enter the DLD Smart Rental Index average and proposed rent, then select your notice type, served date, contract clause, and service method.'],
                ['step' => '03', 'title' => 'Review Your Verdict', 'text' => 'Click "Check my result" to see the permitted RERA increase band, notice deadline or earliest vacant date, and the 6-point compliance checklist.'],
                ['step' => '04', 'title' => 'Share on WhatsApp', 'text' => 'Tap "Send my checker result on WhatsApp" to send your pre-filled summary directly to an FS Advisory specialist.'],
            ],
        ],
        'dubai-property-management-fee-calculator' => [
            'eyebrow' => 'HOW TO USE THIS CALCULATOR',
            'heading' => 'How to Calculate Your Management Fee & Net Rent',
            'steps' => [
                ['step' => '01', 'title' => 'Enter Rent & Model', 'text' => 'Input your annual rent or booking revenue and choose Long term residential, Holiday home, or Commercial to prefill typical fee ranges.'],
                ['step' => '02', 'title' => 'Set Fee & Leasing Terms', 'text' => 'Adjust the quoted fee %, choose contracted or collected fee base, add any flat-fee alternative, leasing fee, renewal fee, and VAT toggle.'],
                ['step' => '03', 'title' => 'Compare Year 1 vs Renewal', 'text' => 'Click "Check my result" to compare Year 1 owner cost, Renewal year cost, net rent kept, and flat-fee savings side by side.'],
                ['step' => '04', 'title' => 'Request Advisory Review', 'text' => 'Use the WhatsApp button to send your exact breakdown to FS Advisory for a tailored management proposal.'],
            ],
        ],
        'dubai-off-plan-escrow-oqood-checker' => [
            'eyebrow' => 'HOW TO USE THIS CHECKER',
            'heading' => 'How to Verify an Off-Plan Project Before Paying',
            'steps' => [
                ['step' => '01', 'title' => 'Enter Project Name', 'text' => 'Optionally enter the project name so it is included in your summary, then answer all 7 verification questions honestly.'],
                ['step' => '02', 'title' => 'Check Hard-Stop Rules', 'text' => 'Questions 2, 4, and 5 (active project, matching escrow details, escrow-only payment) are hard stops — any "No" triggers an immediate Stop warning.'],
                ['step' => '03', 'title' => 'Confirm Oqood & Soft Checks', 'text' => 'If Question 7 is "No", enter your signing date to check the 90-day Oqood rule. Review your Stop, Pause, or Proceed verdict.'],
                ['step' => '04', 'title' => 'Verify Before Transfer', 'text' => 'Send your checker result on WhatsApp so our team can help verify missing documents before you transfer funds.'],
            ],
        ],
        'dubai-net-rent-service-charge-checker' => [
            'eyebrow' => 'HOW TO USE THIS CALCULATOR',
            'heading' => 'How to Calculate Your True Monthly Net Rent',
            'steps' => [
                ['step' => '01', 'title' => 'Enter Rent & Unit Size', 'text' => 'Type your annual gross rent in AED and unit size in sq ft. The result updates live as you type.'],
                ['step' => '02', 'title' => 'Adjust Annual Costs', 'text' => 'Update the service charge rate (default 15.54 AED/sq ft Mollak median), management %, vacancy weeks, cooling, and maintenance allowance.'],
                ['step' => '03', 'title' => 'Review Monthly Net Rent', 'text' => 'Check your net rent per month, annual net income, and kept percentage of gross rent in the right-hand panel.'],
                ['step' => '04', 'title' => 'Get Cost Optimisation Help', 'text' => 'Tap "Send my net rent result on WhatsApp" to discuss leasing, renewal, or management options with FS Advisory.'],
            ],
        ],
        'dubai-golden-visa-property-checker' => [
            'eyebrow' => 'HOW TO USE THIS CHECKER',
            'heading' => 'How to Check Your Golden Visa Property Share',
            'steps' => [
                ['step' => '01', 'title' => 'Enter Property Value & Share', 'text' => 'Enter the total property value in AED and your ownership percentage (100% if sole owner, 50% if joint).'],
                ['step' => '02', 'title' => 'Add Paid Amount & Status', 'text' => 'Enter the amount paid towards your share, and toggle whether the property has a mortgage and is Ready or Off plan.'],
                ['step' => '03', 'title' => 'Check AED 2M Gap', 'text' => 'The checker instantly calculates your share value and any gap to AED 2,000,000, with clear next steps for mortgage or off-plan cases.'],
                ['step' => '04', 'title' => 'Confirm with Advisory', 'text' => 'Send your result on WhatsApp or via our contact page to confirm documentation with a DLD centre.'],
            ],
        ],
        'dubai-deal-xray-below-op-checker' => [
            'eyebrow' => 'HOW TO USE THIS CHECKER',
            'heading' => 'How to Check a Below-OP Resale Deal',
            'steps' => [
                ['step' => '01', 'title' => 'Enter Deal Figures', 'text' => 'Input the original price (and whether it includes 4% DLD), seller asking price, amount already paid, and remaining developer balance.'],
                ['step' => '02', 'title' => 'Add Transfer & Rent Outlook', 'text' => 'Select the DLD fee basis, add any agency or transfer fees, and optionally enter expected rent and service charges for yield figures.'],
                ['step' => '03', 'title' => 'Tick Documents Checked', 'text' => 'Mark whether you have seen OP proof, NOC eligibility, and developer balance confirmation, then click "Check my result".'],
                ['step' => '04', 'title' => 'Review Red Flags & Maths', 'text' => 'Inspect the real discount, cash needed now, total cost, and red-flag warnings, then send to FS Advisory on WhatsApp for verification.'],
            ],
        ],
        'dubai-agent-support-quiz' => [
            'eyebrow' => 'HOW TO USE THIS QUIZ',
            'heading' => 'How to Find Your Right Support Path',
            'steps' => [
                ['step' => '01', 'title' => 'Select Your Goal', 'text' => 'Choose whether you want to buy, sell, rent, manage a property, or get an independent second opinion.'],
                ['step' => '02', 'title' => 'Choose Location & Timeline', 'text' => 'Pick where you are currently based (in Dubai, elsewhere in the UAE, or abroad) and your expected timeline.'],
                ['step' => '03', 'title' => 'Set Your Stage', 'text' => 'For buying or selling, select your current stage, then click "Show My Support Path" to see your tailored route.'],
                ['step' => '04', 'title' => 'Connect on WhatsApp', 'text' => 'Click "Send my result on WhatsApp" with your answers pre-filled for immediate guidance.'],
            ],
        ],
        'dubai-family-office-portfolio-checker' => [
            'eyebrow' => 'HOW TO USE THIS CHECKER',
            'heading' => 'How to Run Your Portfolio Health Check',
            'steps' => [
                ['step' => '01', 'title' => 'Complete Part A Intake', 'text' => 'Select your property count, mandate goal, holding period, ownership structure, management, reporting need, and available documents.'],
                ['step' => '02', 'title' => 'Enter Property Figures', 'text' => 'In Part B, enter annual rent, service charges, management/maintenance, other costs, vacancy, and total acquisition cost per property.'],
                ['step' => '03', 'title' => 'Add Multiple Properties', 'text' => 'Use "+ Add another property" (up to 10 rows) to calculate individual net yields and your blended portfolio net yield on cost.'],
                ['step' => '04', 'title' => 'Request Confidential Review', 'text' => 'All figures stay in your browser until you tap "Send my portfolio summary on WhatsApp".'],
            ],
        ],
    ];

    $guide = $guides[$calcKey] ?? [
        'eyebrow' => 'HOW TO USE THIS TOOL',
        'heading' => 'How to Use ' . $calcName,
        'steps' => [
            ['step' => '01', 'title' => 'Enter Your Details', 'text' => 'Fill in the required fields in the tool above using your property or tenancy figures.'],
            ['step' => '02', 'title' => 'View Instant Results', 'text' => 'Your calculation and any compliance or cost notes appear immediately on the same page without reloading.'],
            ['step' => '03', 'title' => 'Review Warnings & Notes', 'text' => 'Check any highlighted notices or checklist items before making a financial commitment.'],
            ['step' => '04', 'title' => 'Consult FS Advisory', 'text' => 'Use the WhatsApp button in the result panel to send your summary directly to our Dubai advisory team.'],
        ],
    ];
@endphp

<section class="w-full bg-white py-10 lg:py-14 border-b border-[#E8E3DA]">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20 space-y-8">
        <div class="max-w-2xl space-y-1.5">
            <p class="font-inter text-xs font-semibold uppercase tracking-[0.2em] text-[#C5A47E]">
                {{ $guide['eyebrow'] }}
            </p>
            <h3 class="font-playfair text-2xl sm:text-3xl font-normal text-[#1C1B1A]">
                {{ $guide['heading'] }}
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($guide['steps'] as $item)
                <div class="p-5 rounded-[6px] bg-[#FAF8F5] border border-[#E8E3DA] space-y-2.5">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-[6px] bg-white border border-[#EADBCA] font-cinzel text-xs font-bold text-[#9E7B3B]">
                        {{ $item['step'] }}
                    </span>
                    <h4 class="font-playfair text-base font-medium text-[#1C1B1A]">
                        {{ $item['title'] }}
                    </h4>
                    <p class="font-inter font-light text-xs text-[#4A4843] leading-relaxed">
                        {{ $item['text'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

