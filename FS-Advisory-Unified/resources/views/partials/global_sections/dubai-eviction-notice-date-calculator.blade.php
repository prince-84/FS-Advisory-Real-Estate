@php
    $secModel = $globalSection ?? ($section ?? null);
    $secData = is_array($secModel->content ?? null) ? $secModel->content : [];
    $heading = $secData['heading'] ?? 'Dubai Eviction Notice Checker and Date Calculator';
    $subtitle = $secData['subtitle'] ?? 'FREE CHECKER • NO SIGN-UP';
    $intro = $secData['body'] ?? 'Check your eviction notice dates, rent increase cap, Ejari status, and estimated RDC filing fee in seconds.';
    $todayLabel = now()->timezone('Asia/Dubai')->format('l, M j, Y');
    $uid = 'evn_' . ($secModel->id ?? uniqid());

    $countries = [
        'India', 'Pakistan', 'Bangladesh', 'Philippines', 'Egypt', 'China',
        'United Kingdom', 'Russia', 'United States', 'UAE', 'Nepal', 'Sri Lanka',
        'Lebanon', 'Jordan', 'Syria', 'Iran', 'Turkey', 'France', 'Germany',
        'Italy', 'Ukraine', 'Canada', 'Nigeria', 'Other country',
    ];

    $currencies = [
        'AED', 'INR', 'PKR', 'BDT', 'PHP', 'EGP', 'CNY', 'GBP', 'RUB', 'USD',
        'NPR', 'LKR', 'LBP', 'JOD', 'SYP', 'IRR', 'TRY', 'EUR', 'CAD', 'NGN',
        'UAH', 'Other',
    ];
@endphp

<section id="{{ $secModel->section_key ?? 'dubai-eviction-notice-date-calculator' }}" class="w-full bg-[#F9F7F2] py-12 lg:py-16 border-b border-[#E8E3DA] print:bg-white print:py-4 print:border-0">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 xl:px-20">

        <!-- Section Header -->
        <div class="max-w-3xl mb-8 space-y-2 print:hidden">
            <p class="font-inter font-medium text-xs tracking-[0.2em] text-[#C5A47E] uppercase">
                {{ $subtitle }}
            </p>
            <h2 class="font-cinzel font-normal text-2xl sm:text-3xl text-[#1C1B1A] uppercase leading-snug">
                {{ $heading }} <span class="text-[#C5A47E]">{{ $todayLabel }}</span>
            </h2>
            <div class="font-inter font-light text-sm sm:text-base text-[#4A4843] leading-relaxed [&_p]:mb-1 [&_p:last-child]:mb-0">
                {!! str_contains($intro, '<') ? $intro : e($intro) !!}
            </div>
        </div>

        <!-- 2-Column Layout: Form Left, Result Panel Right -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT: CHECKER FORM -->
            <div class="lg:col-span-7 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm print:hidden">

                <!-- Role Tabs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mb-6" role="tablist" aria-label="Select your role">
                    <button
                        type="button"
                        id="{{ $uid }}_tab_tenant"
                        data-role="tenant"
                        class="py-3 px-4 rounded-[6px] border font-inter text-xs sm:text-sm font-semibold transition cursor-pointer bg-[#1C1B1A] text-white border-[#1C1B1A]"
                        aria-selected="true"
                    >
                        I am the tenant
                    </button>
                    <button
                        type="button"
                        id="{{ $uid }}_tab_landlord"
                        data-role="landlord"
                        class="py-3 px-4 rounded-[6px] border font-inter text-xs sm:text-sm font-semibold transition cursor-pointer bg-[#FAF8F5] text-[#4A4843] border-[#DCD6CC] hover:border-[#BFA16A]"
                        aria-selected="false"
                    >
                        I am the landlord outside the UAE
                    </button>
                </div>

                <form id="{{ $uid }}_form" novalidate class="space-y-5">
                    <!-- TENANT FIELDS -->
                    <div id="{{ $uid }}_tenant_fields" class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_t_expiry" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Contract expiry date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="{{ $uid }}_t_expiry" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_t_expiry" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_t_notice_date" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Notice received date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="{{ $uid }}_t_notice_date" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_t_notice_date" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_t_notice_type" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Notice type <span class="text-red-500">*</span>
                                </label>
                                <select id="{{ $uid }}_t_notice_type" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Eviction">Eviction</option>
                                    <option value="Rent increase">Rent increase</option>
                                </select>
                            </div>
                            <div id="{{ $uid }}_t_reason_wrap">
                                <label for="{{ $uid }}_t_reason" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Eviction reason
                                </label>
                                <select id="{{ $uid }}_t_reason" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Sale">Sale</option>
                                    <option value="Owner or first-degree family use">Owner or first-degree family use</option>
                                    <option value="Demolition">Demolition</option>
                                    <option value="Major renovation">Major renovation</option>
                                    <option value="Higher rent only">Higher rent only</option>
                                    <option value="Other / Not stated">Other / Not stated</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_t_delivery" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    How was the notice delivered?
                                </label>
                                <select id="{{ $uid }}_t_delivery" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Notary public">Notary public</option>
                                    <option value="Registered mail">Registered mail</option>
                                    <option value="Email">Email</option>
                                    <option value="WhatsApp">WhatsApp</option>
                                    <option value="Verbal">Verbal</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label for="{{ $uid }}_t_ejari" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Ejari registered? <span class="text-red-500">*</span>
                                </label>
                                <select id="{{ $uid }}_t_ejari" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                    <option value="Not sure">Not sure</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label for="{{ $uid }}_t_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Current annual rent (AED) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_t_rent" placeholder="e.g. 60000" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_t_rent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_t_index" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Smart Rental Index average (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_t_index" placeholder="e.g. 80000" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                            <div>
                                <label for="{{ $uid }}_t_proposed" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Proposed annual rent (AED) <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_t_proposed" placeholder="e.g. 72000" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label for="{{ $uid }}_t_country" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Your country <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                                </label>
                                <select id="{{ $uid }}_t_country" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="">Select country (optional)</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country }}">{{ $country }}</option>
                                    @endforeach
                                </select>
                                <input type="text" id="{{ $uid }}_t_country_other" placeholder="Enter your country" class="hidden mt-2 w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                            <div>
                                <label for="{{ $uid }}_t_currency" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Currency <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                                </label>
                                <select id="{{ $uid }}_t_currency" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    @foreach($currencies as $curr)
                                        <option value="{{ $curr }}">{{ $curr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="{{ $uid }}_t_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Exchange rate (1 AED = ?)
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_t_rate" placeholder="e.g. 2" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_t_rate" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                        </div>

                        <!-- More Details Toggle -->
                        <div>
                            <button type="button" id="{{ $uid }}_t_more_btn" class="font-inter text-xs font-semibold text-[#9E7B3B] hover:text-[#1C1B1A] underline cursor-pointer">
                                + More details (optional)
                            </button>
                            <div id="{{ $uid }}_t_more_box" class="hidden mt-3 grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px]">
                                <div>
                                    <label for="{{ $uid }}_t_contract_months" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                        Contract notice period (months)
                                    </label>
                                    <input type="number" min="0" step="1" id="{{ $uid }}_t_contract_months" placeholder="e.g. 12" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                                <div>
                                    <label for="{{ $uid }}_t_moving_cost" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                        Moving cost (AED)
                                    </label>
                                    <input type="number" min="0" step="any" id="{{ $uid }}_t_moving_cost" placeholder="Optional" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                                <div>
                                    <label for="{{ $uid }}_t_salary" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                        Monthly salary (AED)
                                    </label>
                                    <input type="number" min="0" step="any" id="{{ $uid }}_t_salary" placeholder="Optional" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LANDLORD FIELDS -->
                    <div id="{{ $uid }}_landlord_fields" class="hidden space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_l_country" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Owner location <span class="text-red-500">*</span>
                                </label>
                                <select id="{{ $uid }}_l_country" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="">Select owner location</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country }}">{{ $country }}</option>
                                    @endforeach
                                </select>
                                <input type="text" id="{{ $uid }}_l_country_other" placeholder="Enter owner country" class="hidden mt-2 w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_l_country" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_l_expiry" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Contract expiry date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="{{ $uid }}_l_expiry" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_l_expiry" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_l_eviction_date" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Proposed eviction date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="{{ $uid }}_l_eviction_date" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_l_eviction_date" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_l_reason" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Eviction reason
                                </label>
                                <select id="{{ $uid }}_l_reason" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Sale">Sale</option>
                                    <option value="Owner or first-degree family use">Owner or first-degree family use</option>
                                    <option value="Demolition">Demolition</option>
                                    <option value="Major renovation">Major renovation</option>
                                    <option value="Higher rent only">Higher rent only</option>
                                    <option value="Other / Not stated">Other / Not stated</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_l_ejari" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Ejari registered?
                                </label>
                                <select id="{{ $uid }}_l_ejari" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                    <option value="Not sure">Not sure</option>
                                </select>
                            </div>
                            <div>
                                <label for="{{ $uid }}_l_poa" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Power of attorney
                                </label>
                                <select id="{{ $uid }}_l_poa" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="None">None</option>
                                    <option value="General wording">General wording</option>
                                    <option value="Explicit notice and RDC powers">Explicit notice and RDC powers</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_l_paying" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Tenant paying rent?
                                </label>
                                <select id="{{ $uid }}_l_paying" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div id="{{ $uid }}_l_unpaid_wrap" class="hidden">
                                <label for="{{ $uid }}_l_unpaid" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Unpaid amount (AED)
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_l_unpaid" placeholder="e.g. 25000" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_l_rent" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Annual rent (AED) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_l_rent" placeholder="e.g. 85000" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_l_rent" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                            <div>
                                <label for="{{ $uid }}_l_contract_months" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Contract notice period (months)
                                </label>
                                <input type="number" min="0" step="1" id="{{ $uid }}_l_contract_months" placeholder="Optional, e.g. 12" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="{{ $uid }}_l_currency" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Currency <span class="text-[#858585] font-normal normal-case">(Optional)</span>
                                </label>
                                <select id="{{ $uid }}_l_currency" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                    @foreach($currencies as $curr)
                                        <option value="{{ $curr }}">{{ $curr }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="{{ $uid }}_l_rate" class="block font-inter text-xs font-semibold text-[#1C1B1A] uppercase tracking-wider mb-1.5">
                                    Exchange rate (1 AED = ?)
                                </label>
                                <input type="number" min="0" step="any" id="{{ $uid }}_l_rate" placeholder="e.g. 2" class="w-full px-3.5 py-2.5 rounded-[6px] border border-[#DCD6CC] bg-[#FAF8F5] focus:bg-white text-sm font-inter text-[#1C1B1A] focus:outline-none focus:border-[#BFA16A]">
                                <p id="{{ $uid }}_err_l_rate" class="hidden text-[11px] text-red-600 mt-1 font-inter"></p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] hover:from-[#B89562] hover:to-[#A58352] text-white font-poppins font-medium text-xs sm:text-sm tracking-wider uppercase shadow-sm transition-all duration-300 cursor-pointer">
                            <span class="hidden sm:inline">CHECK MY NOTICE AND CALCULATE MY DATES</span>
                            <span class="sm:hidden">CHECK MY NOTICE</span>
                        </button>
                        <p class="mt-2 text-center font-inter text-[11px] text-[#858585]">
                            No sign-up. No passport, Emirates ID or contract upload.
                        </p>
                    </div>
                </form>
            </div>

            <!-- RIGHT: RESULT PANEL -->
            <div class="lg:col-span-5 bg-white border border-[#E8E3DA] rounded-[6px] p-6 sm:p-8 shadow-sm space-y-5 lg:sticky lg:top-24 print:border-0 print:shadow-none" id="{{ $uid }}_result_panel">
                <div class="border-b border-[#E8E3DA] pb-3 flex items-center justify-between">
                    <span class="font-inter text-[11px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">Your Result</span>
                    <span class="font-inter text-[11px] text-[#858585]">Instant Calculation</span>
                </div>

                <!-- Placeholder before first run -->
                <div id="{{ $uid }}_result_placeholder" class="space-y-4">
                    <p class="font-playfair text-xl text-[#1C1B1A]">Enter your notice details to calculate your dates</p>
                    <p class="font-inter text-xs text-[#4A4843] leading-relaxed">
                        Your 12-month and 3-month notice scenarios, RERA rent increase cap, Ejari / POA compliance checks, and estimated RDC filing fee will appear right here without reloading the page.
                    </p>
                </div>

                <!-- Live Calculated Result -->
                <div id="{{ $uid }}_result_body" class="hidden space-y-4">
                    <div id="{{ $uid }}_verdict_strip" class="rounded-[6px] border px-4 py-3 text-xs sm:text-sm font-inter font-semibold"></div>

                    <div id="{{ $uid }}_result_rows" class="divide-y divide-[#E8E3DA]"></div>

                    <div id="{{ $uid }}_warnings_box" class="hidden space-y-2"></div>

                    <p class="text-[11px] font-inter text-[#5C5449] bg-[#FAF8F5] border border-[#E8E3DA] rounded-[6px] px-3.5 py-2.5 leading-relaxed">
                        Law No. 31 of 2026 (3-month scenario) is not yet confirmed in the Official Gazette; both 12-month and 3-month scenarios are shown.
                    </p>

                    <div class="print:hidden">
                        <button type="button" id="{{ $uid }}_print_btn"
                            class="w-full py-2.5 px-4 rounded-[6px] bg-white border border-[#1C1B1A] hover:bg-[#FAF8F5] text-[#1C1B1A] font-poppins font-medium text-xs tracking-wider uppercase transition cursor-pointer">
                            Print or save result
                        </button>
                    </div>
                </div>

                <div class="print:hidden">
                    @include('partials.global_sections.calculator-action-buttons', [
                        'waId' => $uid . '_wa_btn',
                        'waHref' => 'https://wa.me/971524474422?text=' . urlencode('Hello FS Advisory, I would like to review my Dubai eviction notice dates.'),
                        'waLabel' => 'Send result on WhatsApp',
                    ])
                </div>

                <p class="font-inter text-[11px] text-[#858585] pt-1">
                    This is a first check, not legal advice.
                </p>
            </div>

        </div>
    </div>
</section>

<script>
(function () {
    const uid = @json($uid);
    const waNumber = '971524474422';

    const el = (suffix) => document.getElementById(`${uid}_${suffix}`);

    let activeRole = 'tenant';

    function parseUtcDate(str) {
        if (!str || !/^\d{4}-\d{2}-\d{2}$/.test(str)) return null;
        const [y, m, d] = str.split('-').map(Number);
        return new Date(Date.UTC(y, m - 1, d));
    }

    function formatIsoDate(date) {
        if (!date) return '';
        const y = date.getUTCFullYear();
        const m = String(date.getUTCMonth() + 1).padStart(2, '0');
        const d = String(date.getUTCDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function formatDisplayDate(date) {
        if (!date) return '-';
        return date.toLocaleDateString('en-GB', {
            timeZone: 'UTC',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    function diffDays(dateA, dateB) {
        return Math.round((dateA.getTime() - dateB.getTime()) / 86400000);
    }

    function subtractCalendarMonths(date, months) {
        const y = date.getUTCFullYear();
        const m = date.getUTCMonth();
        const d = date.getUTCDate();
        const targetMonthTotal = y * 12 + m - months;
        const targetY = Math.floor(targetMonthTotal / 12);
        const targetM = ((targetMonthTotal % 12) + 12) % 12;
        const lastDay = new Date(Date.UTC(targetY, targetM + 1, 0)).getUTCDate();
        return new Date(Date.UTC(targetY, targetM, Math.min(d, lastDay)));
    }

    function formatNum(n) {
        return Math.round(n).toLocaleString('en-US');
    }

    function formatMoney(aed, currency, rate) {
        const base = `AED ${formatNum(aed)}`;
        if (currency && currency !== 'AED' && rate > 0) {
            const converted = aed * rate;
            return `${base} (${currency} ${formatNum(converted)} at 1 AED = ${rate} ${currency})`;
        }
        return base;
    }

    function getRentCap(currentRent, indexAvg) {
        if (!(currentRent > 0) || !(indexAvg > 0)) return null;
        const belowPct = ((indexAvg - currentRent) / indexAvg) * 100;
        let cap = 0;
        if (belowPct <= 10) cap = 0;
        else if (belowPct <= 20) cap = 5;
        else if (belowPct <= 30) cap = 10;
        else if (belowPct <= 40) cap = 15;
        else cap = 20;
        return { belowPct, cap };
    }

    function calcRdcFee(annualRent) {
        const raw = annualRent * 0.035;
        return Math.min(20000, Math.max(500, raw));
    }

    function clearErrors() {
        document.querySelectorAll(`[id^="${uid}_err_"]`).forEach((p) => {
            p.textContent = '';
            p.classList.add('hidden');
        });
        document.querySelectorAll(`#${uid}_form input, #${uid}_form select`).forEach((inp) => {
            inp.classList.remove('border-red-500');
        });
    }

    function setError(fieldSuffix, message) {
        const input = el(fieldSuffix);
        const err = el(`err_${fieldSuffix}`);
        if (input) input.classList.add('border-red-500');
        if (err) {
            err.textContent = message;
            err.classList.remove('hidden');
        }
    }

    function switchRole(role) {
        activeRole = role;
        clearErrors();
        const isTenant = role === 'tenant';
        el('tenant_fields').classList.toggle('hidden', !isTenant);
        el('landlord_fields').classList.toggle('hidden', isTenant);

        const activeClasses = ['bg-[#1C1B1A]', 'text-white', 'border-[#1C1B1A]'];
        const inactiveClasses = ['bg-[#FAF8F5]', 'text-[#4A4843]', 'border-[#DCD6CC]'];

        const tBtn = el('tab_tenant');
        const lBtn = el('tab_landlord');
        tBtn.setAttribute('aria-selected', isTenant ? 'true' : 'false');
        lBtn.setAttribute('aria-selected', isTenant ? 'false' : 'true');

        activeClasses.forEach((c) => {
            tBtn.classList.toggle(c, isTenant);
            lBtn.classList.toggle(c, !isTenant);
        });
        inactiveClasses.forEach((c) => {
            tBtn.classList.toggle(c, !isTenant);
            lBtn.classList.toggle(c, isTenant);
        });

        el('result_placeholder').classList.remove('hidden');
        el('result_body').classList.add('hidden');
    }

    el('tab_tenant').addEventListener('click', () => switchRole('tenant'));
    el('tab_landlord').addEventListener('click', () => switchRole('landlord'));

    el('t_notice_type').addEventListener('change', (e) => {
        el('t_reason_wrap').classList.toggle('hidden', e.target.value !== 'Eviction');
    });

    el('t_country').addEventListener('change', (e) => {
        el('t_country_other').classList.toggle('hidden', e.target.value !== 'Other country');
    });

    el('l_country').addEventListener('change', (e) => {
        el('l_country_other').classList.toggle('hidden', e.target.value !== 'Other country');
    });

    el('l_paying').addEventListener('change', (e) => {
        el('l_unpaid_wrap').classList.toggle('hidden', e.target.value !== 'No');
    });

    el('t_more_btn').addEventListener('click', () => {
        const box = el('t_more_box');
        const isHidden = box.classList.contains('hidden');
        box.classList.toggle('hidden', !isHidden);
        el('t_more_btn').textContent = isHidden ? '- Hide extra details' : '+ More details (optional)';
    });

    el('print_btn').addEventListener('click', () => {
        window.print();
    });

    function renderResult(verdictType, verdictText, rows, warnings, waText) {
        const strip = el('verdict_strip');
        strip.className = 'rounded-[6px] border px-4 py-3 text-xs sm:text-sm font-inter font-semibold';
        if (verdictType === 'aligned') {
            strip.classList.add('bg-[#EEF7F0]', 'border-[#2E7D32]', 'text-[#1B5E20]');
        } else {
            strip.classList.add('bg-[#FDF6E3]', 'border-[#B08D57]', 'text-[#7A5410]');
        }
        strip.textContent = verdictText;

        const rowsContainer = el('result_rows');
        rowsContainer.innerHTML = '';
        rows.forEach((row) => {
            const div = document.createElement('div');
            div.className = 'py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 sm:gap-4';
            const lbl = document.createElement('span');
            lbl.className = 'text-xs font-inter font-semibold text-[#1C1B1A]';
            lbl.textContent = row.label;
            const val = document.createElement('span');
            val.className = 'text-xs sm:text-sm font-inter text-[#4A4843] sm:text-right';
            val.textContent = row.value;
            div.appendChild(lbl);
            div.appendChild(val);
            rowsContainer.appendChild(div);
        });

        const warnBox = el('warnings_box');
        warnBox.innerHTML = '';
        if (warnings.length > 0) {
            warnBox.classList.remove('hidden');
            warnings.forEach((w) => {
                const p = document.createElement('div');
                p.className = 'text-xs font-inter bg-[#FDF6E3] border border-[#E8D5B5] text-[#5C4410] rounded-[6px] px-3.5 py-2.5 leading-relaxed';
                p.textContent = w;
                warnBox.appendChild(p);
            });
        } else {
            warnBox.classList.add('hidden');
        }

        const waBtn = el('wa_btn');
        if (waBtn) {
            waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(waText)}`;
        }

        el('result_placeholder').classList.add('hidden');
        el('result_body').classList.remove('hidden');

        if (window.innerWidth < 1024) {
            el('result_panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    el('form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearErrors();

        const rows = [];
        const warnings = [];
        let missingDoc = false;
        let hasCheckWarning = false;

        if (activeRole === 'tenant') {
            const expiry = parseUtcDate(el('t_expiry').value);
            const noticeDate = parseUtcDate(el('t_notice_date').value);
            const noticeType = el('t_notice_type').value;
            const reason = el('t_reason').value;
            const delivery = el('t_delivery').value;
            const ejari = el('t_ejari').value;
            const currentRent = parseFloat(el('t_rent').value);
            const indexAvg = parseFloat(el('t_index').value);
            const proposedRent = parseFloat(el('t_proposed').value);
            const countrySel = el('t_country').value;
            const country = countrySel === 'Other country' ? (el('t_country_other').value.trim() || 'Other country') : countrySel;
            const currency = el('t_currency').value;
            const rateRaw = el('t_rate').value.trim();
            const rate = rateRaw !== '' ? parseFloat(rateRaw) : 0;
            const contractMonths = parseInt(el('t_contract_months').value, 10) || 0;
            const movingCost = parseFloat(el('t_moving_cost').value) || 0;
            const salary = parseFloat(el('t_salary').value) || 0;

            let valid = true;
            if (!expiry) { setError('t_expiry', 'Please enter your contract expiry date.'); valid = false; }
            if (!noticeDate) { setError('t_notice_date', 'Please enter the date you received the notice.'); valid = false; }
            if (!(currentRent > 0)) { setError('t_rent', 'Please enter your current annual rent in AED.'); valid = false; }
            if (rateRaw !== '' && !(rate > 0)) { setError('t_rate', 'Exchange rate must be greater than 0.'); valid = false; }
            if (!valid) return;

            const noticeDays = diffDays(expiry, noticeDate);
            const rdcFee = calcRdcFee(currentRent);

            if (country) {
                rows.push({ label: 'Selected country', value: country });
            }
            rows.push({ label: 'Notice type', value: noticeType });
            rows.push({ label: 'Contract expiry date', value: formatDisplayDate(expiry) });
            rows.push({ label: 'Notice received date', value: formatDisplayDate(noticeDate) });
            rows.push({ label: 'Days before contract expiry', value: `${noticeDays} days` });

            if (noticeType === 'Eviction') {
                rows.push({ label: 'Eviction reason', value: reason });
                const latest12 = subtractCalendarMonths(expiry, 12);
                const latest3 = subtractCalendarMonths(expiry, 3);
                const pass12 = noticeDate.getTime() <= latest12.getTime();
                const pass3 = noticeDate.getTime() <= latest3.getTime();

                rows.push({
                    label: '12-month scenario (latest notice)',
                    value: `${formatDisplayDate(latest12)} (${pass12 ? 'On time' : 'Late'})`
                });
                rows.push({
                    label: '3-month scenario (latest notice)',
                    value: `${formatDisplayDate(latest3)} (${pass3 ? 'On time' : 'Late'})`
                });

                if (!pass12) {
                    hasCheckWarning = true;
                    warnings.push(`Under the 12-month eviction notice rule, notice needed to be served on or before ${formatDisplayDate(latest12)}.`);
                }
                if (contractMonths > 0) {
                    const contractLatest = subtractCalendarMonths(expiry, contractMonths);
                    if (noticeDate.getTime() > contractLatest.getTime()) {
                        hasCheckWarning = true;
                        warnings.push(`Contract notice clause (${contractMonths} months) requires notice on or before ${formatDisplayDate(contractLatest)}, which is longer than the statutory check.`);
                    }
                }
                if (reason === 'Higher rent only' || reason === 'Other / Not stated') {
                    hasCheckWarning = true;
                    warnings.push('Legal ground warning: "Higher rent only" or an unstated reason is not a valid statutory eviction ground under Dubai Law No. 33 of 2008, even if the dates appear aligned.');
                }
                if (delivery === 'WhatsApp' || delivery === 'Verbal') {
                    hasCheckWarning = true;
                    warnings.push(`Weak delivery proof: ${delivery} delivery does not satisfy the formal Notary Public or registered mail requirement.`);
                }
            } else {
                if (noticeDays < 90) {
                    hasCheckWarning = true;
                    warnings.push(`Rent increase notice was received ${noticeDays} days before expiry, which is less than the standard 90-day window. Check your tenancy contract for any specific notice clause.`);
                }
                if (contractMonths > 0) {
                    const contractLatest = subtractCalendarMonths(expiry, contractMonths);
                    if (noticeDate.getTime() > contractLatest.getTime()) {
                        hasCheckWarning = true;
                        warnings.push(`Your contract specifies a ${contractMonths}-month notice period (on or before ${formatDisplayDate(contractLatest)}).`);
                    }
                }
                if (delivery === 'WhatsApp' || delivery === 'Verbal') {
                    hasCheckWarning = true;
                    warnings.push(`Delivery note: ${delivery} notice can be disputed if formal written proof is contested.`);
                }
            }

            if (ejari === 'No' || ejari === 'Not sure') {
                missingDoc = true;
                warnings.push('Ejari registration is missing or unconfirmed. An active Ejari certificate is normally required before filing or defending a case at the RDC.');
            }
            rows.push({ label: 'Ejari registered', value: ejari });
            rows.push({ label: 'Current annual rent', value: formatMoney(currentRent, currency, rate) });

            if (indexAvg > 0) {
                const capInfo = getRentCap(currentRent, indexAvg);
                const maxRent = currentRent * (1 + capInfo.cap / 100);
                rows.push({ label: 'Smart Rental Index average', value: formatMoney(indexAvg, currency, rate) });
                rows.push({ label: 'Permitted rent increase cap', value: `${capInfo.cap}% (${capInfo.belowPct.toFixed(1)}% below index)` });
                rows.push({ label: 'Maximum permitted rent', value: formatMoney(maxRent, currency, rate) });

                if (proposedRent > 0) {
                    const excess = Math.max(0, proposedRent - maxRent);
                    rows.push({ label: 'Proposed annual rent', value: formatMoney(proposedRent, currency, rate) });
                    rows.push({ label: 'Excess above cap', value: formatMoney(excess, currency, rate) });
                    if (excess > 0) {
                        hasCheckWarning = true;
                        warnings.push(`The proposed rent exceeds the RERA index cap by ${formatMoney(excess, currency, rate)}.`);
                    }
                }
            } else if (proposedRent > 0) {
                rows.push({ label: 'Proposed annual rent', value: formatMoney(proposedRent, currency, rate) });
            }

            rows.push({ label: 'Estimated RDC filing fee (3.5%, min 500, max 20,000)', value: formatMoney(rdcFee, currency, rate) });

            if (movingCost > 0) {
                rows.push({ label: 'Estimated moving cost', value: formatMoney(movingCost, currency, rate) });
            }
            if (salary > 0) {
                const monthsOfSalary = (currentRent / 12) / salary * 100;
                rows.push({ label: 'Monthly rent vs salary', value: `${monthsOfSalary.toFixed(1)}% of monthly salary` });
            }

            let verdictType = 'aligned';
            let verdictText = 'The date appears aligned; obtain legal advice before serving or accepting notice.';
            if (missingDoc) {
                verdictType = 'warning';
                verdictText = 'A document is missing';
            } else if (hasCheckWarning) {
                verdictType = 'warning';
                verdictText = 'Check before you act';
            }

            const waLines = [
                'Dubai Eviction & Date Check (Tenant)',
                country ? `Country: ${country}` : null,
                `Notice type: ${noticeType}`,
                `Contract expiry: ${formatIsoDate(expiry)}`,
                `Notice received: ${formatIsoDate(noticeDate)} (${noticeDays} days before expiry)`,
                noticeType === 'Eviction' ? `Eviction reason: ${reason}` : null,
                `Ejari: ${ejari}`,
                `Current rent: AED ${formatNum(currentRent)}`,
                proposedRent > 0 ? `Proposed rent: AED ${formatNum(proposedRent)}` : null,
                `Est. RDC fee: AED ${formatNum(rdcFee)}`,
                `Result: ${verdictText}`,
                `Page: ${window.location.href}`,
            ].filter(Boolean).join('\n');

            renderResult(verdictType, verdictText, rows, warnings, waLines);
        } else {
            const countrySel = el('l_country').value;
            const country = countrySel === 'Other country' ? el('l_country_other').value.trim() : countrySel;
            const expiry = parseUtcDate(el('l_expiry').value);
            const evictionDate = parseUtcDate(el('l_eviction_date').value);
            const reason = el('l_reason').value;
            const ejari = el('l_ejari').value;
            const poa = el('l_poa').value;
            const paying = el('l_paying').value;
            const unpaid = parseFloat(el('l_unpaid').value) || 0;
            const annualRent = parseFloat(el('l_rent').value);
            const contractMonths = parseInt(el('l_contract_months').value, 10) || 0;
            const currency = el('l_currency').value;
            const rateRaw = el('l_rate').value.trim();
            const rate = rateRaw !== '' ? parseFloat(rateRaw) : 0;

            let valid = true;
            if (!country) { setError('l_country', 'Please select the owner location.'); valid = false; }
            if (!expiry) { setError('l_expiry', 'Please enter the contract expiry date.'); valid = false; }
            if (!evictionDate) { setError('l_eviction_date', 'Please enter the proposed eviction date.'); valid = false; }
            if (!(annualRent > 0)) { setError('l_rent', 'Please enter the annual rent in AED.'); valid = false; }
            if (rateRaw !== '' && !(rate > 0)) { setError('l_rate', 'Exchange rate must be greater than 0.'); valid = false; }
            if (!valid) return;

            const latest12 = subtractCalendarMonths(evictionDate, 12);
            const latest3 = subtractCalendarMonths(evictionDate, 3);
            const rdcFee = calcRdcFee(annualRent);

            rows.push({ label: 'Owner location', value: country });
            rows.push({ label: 'Contract expiry date', value: formatDisplayDate(expiry) });
            rows.push({ label: 'Proposed eviction date', value: formatDisplayDate(evictionDate) });
            rows.push({ label: 'Latest notice date (12-month scenario)', value: formatDisplayDate(latest12) });
            rows.push({ label: 'Latest notice date (3-month scenario)', value: formatDisplayDate(latest3) });
            rows.push({ label: 'Eviction reason', value: reason });
            rows.push({ label: 'Ejari registered', value: ejari });
            rows.push({ label: 'Power of attorney', value: poa });
            rows.push({ label: 'Annual rent', value: formatMoney(annualRent, currency, rate) });
            rows.push({ label: 'Estimated RDC filing fee (3.5%, min 500, max 20,000)', value: formatMoney(rdcFee, currency, rate) });

            if (contractMonths > 0) {
                const contractLatest = subtractCalendarMonths(evictionDate, contractMonths);
                rows.push({ label: `Contract notice clause (${contractMonths} months)`, value: formatDisplayDate(contractLatest) });
                if (contractMonths > 3) {
                    hasCheckWarning = true;
                    warnings.push(`Your contract specifies a ${contractMonths}-month notice period (${formatDisplayDate(contractLatest)}), which is longer than the 3-month scenario.`);
                }
            }

            if (reason === 'Higher rent only' || reason === 'Other / Not stated') {
                hasCheckWarning = true;
                warnings.push('Legal ground warning: "Higher rent only" or an unstated reason is not a valid statutory eviction ground in Dubai.');
            }
            if (ejari === 'No' || ejari === 'Not sure') {
                missingDoc = true;
                warnings.push('Ejari registration is missing or unconfirmed. An active Ejari certificate is normally required for RDC filings.');
            }
            if (poa === 'General wording') {
                missingDoc = true;
                warnings.push('Document warning: A Power of Attorney with general wording is often rejected; explicit notice and RDC powers are typically required.');
            } else if (poa === 'None' && country !== 'UAE') {
                missingDoc = true;
                warnings.push('Document warning: As an owner outside the UAE without a Power of Attorney, a notarised POA with explicit notice and RDC powers is typically needed to serve notice locally.');
            }
            if (paying === 'No') {
                hasCheckWarning = true;
                const unpaidText = unpaid > 0 ? ` (unpaid: ${formatMoney(unpaid, currency, rate)})` : '';
                warnings.push(`Non-payment reminder${unpaidText}: Serve a formal 30-day payment notice via Notary Public or registered mail. Do not change locks or disconnect utilities/services.`);
            }

            let verdictType = 'aligned';
            let verdictText = 'The date appears aligned; obtain legal advice before serving or accepting notice.';
            if (missingDoc) {
                verdictType = 'warning';
                verdictText = 'A document is missing';
            } else if (hasCheckWarning) {
                verdictType = 'warning';
                verdictText = 'Check before you act';
            }

            const waLines = [
                'Dubai Eviction & Date Check (Landlord Outside UAE)',
                `Owner location: ${country}`,
                `Contract expiry: ${formatIsoDate(expiry)}`,
                `Proposed eviction date: ${formatIsoDate(evictionDate)}`,
                `12-month latest notice: ${formatIsoDate(latest12)}`,
                `3-month latest notice: ${formatIsoDate(latest3)}`,
                `Eviction reason: ${reason}`,
                `Ejari: ${ejari}`,
                `POA: ${poa}`,
                `Annual rent: AED ${formatNum(annualRent)}`,
                `Est. RDC fee: AED ${formatNum(rdcFee)}`,
                `Result: ${verdictText}`,
                `Page: ${window.location.href}`,
            ].filter(Boolean).join('\n');

            renderResult(verdictType, verdictText, rows, warnings, waLines);
        }
    });
})();
</script>
