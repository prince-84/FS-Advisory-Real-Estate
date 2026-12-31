<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $meta['title'] ?? 'FS Real Estate | Premier Luxury Properties & Advisory Dubai' }}</title>
    <meta name="description" content="{{ $meta['description'] ?? 'Independent luxury real estate advisory and curated property investment opportunities for families and investors across Dubai and the UAE.' }}">
    <meta name="keywords" content="{{ $meta['keywords'] ?? 'dubai real estate, luxury property, property advisory, dubai villas, penthouses, real estate investment' }}">
    @php
        // Resolve robust, SEO-compliant canonical URL for current page
        $rawCanonical = $meta['canonical'] ?? ($page->canonical_url ?? null);
        $requestHost = strtolower(request()->getHost());
        $isLocalHost = in_array($requestHost, ['localhost', '127.0.0.1'], true) || str_contains($requestHost, '.test');
        $siteOrigin = $isLocalHost ? url('/') : 'https://fsadvisory.ae';

        if (!empty($rawCanonical)) {
            $trimmed = trim($rawCanonical);
            if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
                $parsed = parse_url($trimmed);
                $canonicalHost = strtolower($parsed['host'] ?? '');
                if (in_array($canonicalHost, ['localhost', '127.0.0.1', 'fsadvisory.ae', 'www.fsadvisory.ae'], true) || str_contains($canonicalHost, '.test')) {
                    $cleanPath = $parsed['path'] ?? '/';
                    $cleanPath = ($cleanPath === '/' || $cleanPath === '') ? '/' : '/' . trim($cleanPath, '/');
                    $canonicalUrl = rtrim($siteOrigin, '/') . ($cleanPath === '/' ? '/' : $cleanPath);
                } else {
                    $canonicalUrl = $trimmed;
                }
            } else {
                $cleanPath = '/' . ltrim($trimmed, '/');
                $canonicalUrl = rtrim($siteOrigin, '/') . ($cleanPath === '/' ? '/' : rtrim($cleanPath, '/'));
            }
        } else {
            $path = request()->getPathInfo();
            $cleanPath = ($path === '/' || $path === '') ? '/' : rtrim($path, '/');
            $canonicalUrl = rtrim($siteOrigin, '/') . ($cleanPath === '/' ? '/' : $cleanPath);
        }

        $currentHost = strtolower(request()->getHost());
        $whitelistedHosts = [
            'fsadvisory.ae',
            'www.fsadvisory.ae',
            'api.fsadvisory.ae',
            'campaigns.fsadvisory.ae',
            'cms.fsadvisory.ae',
            'crm.fsadvisory.ae',
            'panel.fsadvisory.ae',
            'localhost',
            '127.0.0.1',
        ];

        $isUnwantedSubdomain = str_ends_with($currentHost, 'fsadvisory.ae')
            && !in_array($currentHost, $whitelistedHosts, true);

        try {
            $indexingSetting = \App\Models\Setting::where('key', 'search_engine_indexing')->value('value');
            $isIndexable = in_array($indexingSetting, ['1', 1, 'true', true], true);
        } catch (\Throwable $e) {
            $isIndexable = true;
        }

        if ($isUnwantedSubdomain || !empty($meta['noindex']) || request()->is('kyc', 'kyc-form')) {
            $isIndexable = false;
        }
    @endphp

    <!-- Google Search Console Verification -->
    <meta name="google-site-verification" content="BRAPP59C_Rh9L4dmcVzlgHL1jkrpo92PU8UbVbfkB14" />

    <!-- Canonical URL Tag -->
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if($isIndexable)
        <meta name="robots" content="index, follow">
        <meta name="googlebot" content="index, follow">
    @else
        <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
        <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    @endif

    @php
        $ogTitle = $meta['title'] ?? 'FS Real Estate | Premier Luxury Properties & Advisory Dubai';
        $ogDescription = $meta['description'] ?? 'Independent luxury real estate advisory and curated property investment opportunities.';
        $ogType = $meta['type'] ?? 'website';
        $rawOgImage = $meta['image'] ?? 'home_hero.png';
        if (str_starts_with($rawOgImage, 'http://') || str_starts_with($rawOgImage, 'https://')) {
            $ogImage = $rawOgImage;
        } else {
            $ogImage = rtrim($siteOrigin, '/') . '/' . ltrim($rawOgImage, '/');
        }
    @endphp

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="FS Real Estate Advisory">
    <meta property="og:locale" content="en_AE">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $ogTitle }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="twitter:image:alt" content="{{ $ogTitle }}">

    <!-- Crisp SVG & Multi-size Favicons -->
    <link rel="icon" href="{{ asset('favicon.svg') }}?v=2" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}?v=2">

    <!-- Google Fonts Preconnect & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Schema.org Organization, RealEstateAgent & WebSite Rich Snippets -->
    @verbatim
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "@id": "https://fsadvisory.ae/#organization",
          "name": "FS Real Estate Advisory",
          "legalName": "FS Advisory for Real Estate L.L.C.",
          "alternateName": "FS Advisory",
          "url": "https://fsadvisory.ae/",
          "logo": {
            "@type": "ImageObject",
            "@id": "https://fsadvisory.ae/#logo",
            "url": "https://fsadvisory.ae/logo.svg",
            "contentUrl": "https://fsadvisory.ae/logo.svg",
            "caption": "FS Real Estate Advisory"
          },
          "image": { "@id": "https://fsadvisory.ae/#logo" },
          "description": "Independent real estate advisory in Dubai, UAE. FS Advisory helps buyers, sellers and landlords with property search, price checks against Dubai Land Department data, due diligence, Golden Visa and investor visa assistance, property management and estate planning.",
          "email": "faraz@fsadvisory.ae",
          "telephone": "+971524474422",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 3802, HDS Business Centre, Cluster M, Jumeirah Lake Towers",
            "addressLocality": "Dubai",
            "addressRegion": "Dubai",
            "addressCountry": "AE"
          },
          "areaServed": [
            { "@type": "City", "name": "Dubai" },
            { "@type": "Country", "name": "United Arab Emirates" }
          ],
          "founder": {
            "@type": "Person",
            "name": "Faraz Shafi",
            "jobTitle": "Founder and Managing Director"
          },
          "identifier": {
            "@type": "PropertyValue",
            "propertyID": "DED Licence",
            "value": "1589638"
          },
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+971524474422",
            "email": "faraz@fsadvisory.ae",
            "contactType": "customer service",
            "areaServed": "AE",
            "availableLanguage": ["English"]
          },
          "sameAs": [
            "https://www.linkedin.com/company/fsrealestateadvisory/",
            "https://www.instagram.com/fsrealestateadvisoryuae/",
            "https://www.facebook.com/fsrealestateadvisory",
            "https://www.tiktok.com/@fsrealestateadvisory"
          ]
        },
        {
          "@type": "RealEstateAgent",
          "@id": "https://fsadvisory.ae/#localbusiness",
          "name": "FS Real Estate Advisory",
          "legalName": "FS Advisory for Real Estate L.L.C.",
          "alternateName": "FS Advisory",
          "url": "https://fsadvisory.ae/",
          "logo": { "@id": "https://fsadvisory.ae/#logo" },
          "image": "https://fsadvisory.ae/home_hero.png",
          "description": "Independent real estate advisory in Dubai, UAE, for homebuyers, property investors and landlords. Advice on buying, selling and leasing Dubai property, checked against Dubai Land Department transaction data.",
          "email": "faraz@fsadvisory.ae",
          "telephone": "+971524474422",
          "currenciesAccepted": "AED",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 3802, HDS Business Centre, Cluster M, Jumeirah Lake Towers",
            "addressLocality": "Dubai",
            "addressRegion": "Dubai",
            "addressCountry": "AE"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": 25.064193,
            "longitude": 55.138057
          },
          "hasMap": "https://www.google.com/maps/search/?api=1&query=HDS+Business+Centre+Cluster+M+Jumeirah+Lake+Towers+Dubai",
          "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
            "opens": "09:00",
            "closes": "18:00"
          },
          "areaServed": [
            { "@type": "City", "name": "Dubai" },
            { "@type": "Country", "name": "United Arab Emirates" }
          ],
          "parentOrganization": { "@id": "https://fsadvisory.ae/#organization" },
          "sameAs": [
            "https://www.linkedin.com/company/fsrealestateadvisory/",
            "https://www.instagram.com/fsrealestateadvisoryuae/",
            "https://www.facebook.com/fsrealestateadvisory",
            "https://www.tiktok.com/@fsrealestateadvisory"
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://fsadvisory.ae/#website",
          "url": "https://fsadvisory.ae/",
          "name": "FS Real Estate Advisory",
          "alternateName": "FS Advisory",
          "publisher": { "@id": "https://fsadvisory.ae/#organization" },
          "inLanguage": "en"
        }
      ]
    }
    </script>
    @endverbatim

    @php
        $bcPath = trim(request()->path(), '/');
        if ($bcPath !== '' && $bcPath !== '/') {
            $bcAt = chr(64);
            $bcMap = [
                'about' => [['Home', 'https://fsadvisory.ae/'], ['About', 'https://fsadvisory.ae/about']],
                'advisory' => [['Home', 'https://fsadvisory.ae/'], ['Advisory', 'https://fsadvisory.ae/advisory']],
                'opportunities' => [['Home', 'https://fsadvisory.ae/'], ['Opportunities', 'https://fsadvisory.ae/opportunities']],
                'services' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services']],
                'insights' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights']],
                'contact' => [['Home', 'https://fsadvisory.ae/'], ['Contact', 'https://fsadvisory.ae/contact']],
                'kyc' => [['Home', 'https://fsadvisory.ae/'], ['KYC Form', 'https://fsadvisory.ae/kyc']],
                'privacy-policy' => [['Home', 'https://fsadvisory.ae/'], ['Privacy Policy', 'https://fsadvisory.ae/privacy-policy']],
                'terms-conditions' => [['Home', 'https://fsadvisory.ae/'], ['Terms & Conditions', 'https://fsadvisory.ae/terms-conditions']],
                'disclaimer' => [['Home', 'https://fsadvisory.ae/'], ['Disclaimer', 'https://fsadvisory.ae/disclaimer']],
                'cookie-policy' => [['Home', 'https://fsadvisory.ae/'], ['Cookie Policy', 'https://fsadvisory.ae/cookie-policy']],
                'services/estate-succession-planning' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services'], ['Estate and Succession Planning in Dubai', 'https://fsadvisory.ae/services/estate-succession-planning']],
                'services/golden-visa-assistance' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services'], ['Golden Visa Assistance in Dubai', 'https://fsadvisory.ae/services/golden-visa-assistance']],
                'services/investor-visa-assistance' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services'], ['Investor Visa Assistance in Dubai', 'https://fsadvisory.ae/services/investor-visa-assistance']],
                'services/power-of-attorney' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services'], ['Power of Attorney in Dubai', 'https://fsadvisory.ae/services/power-of-attorney']],
                'services/property-advisory' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services'], ['Property Advisory in Dubai', 'https://fsadvisory.ae/services/property-advisory']],
                'services/property-management' => [['Home', 'https://fsadvisory.ae/'], ['Services', 'https://fsadvisory.ae/services'], ['Property Management in Dubai', 'https://fsadvisory.ae/services/property-management']],
                'insights/dubai-property-market-in-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Dubai Property Market Forecast 2027: Buy Now or Wait?', 'https://fsadvisory.ae/insights/dubai-property-market-in-2027']],
                'insights/aldar-vs-modon-vs-eagle-hills-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Aldar vs Modon vs Eagle Hills: Which to Choose in 2027', 'https://fsadvisory.ae/insights/aldar-vs-modon-vs-eagle-hills-2027']],
                'insights/best-areas-to-buy-property-in-dubai-in-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Best Areas to Buy Property in Dubai 2027: Prices & Yields', 'https://fsadvisory.ae/insights/best-areas-to-buy-property-in-dubai-in-2027']],
                'insights/buying-property-in-abu-dhabi-for-foreigners' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Buying Property in Abu Dhabi for Foreigners (2027 Guide)', 'https://fsadvisory.ae/insights/buying-property-in-abu-dhabi-for-foreigners']],
                'insights/dubai-property-market-outlook-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Dubai Property Market Outlook 2027 for Buyers', 'https://fsadvisory.ae/insights/dubai-property-market-outlook-2027']],
                'insights/golden-visa-through-dubai-property-in-2027-the-aed-2-million-rule' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Golden Visa Through Dubai Property in 2027: The AED 2 Million Rule', 'https://fsadvisory.ae/insights/golden-visa-through-dubai-property-in-2027-the-aed-2-million-rule']],
                'insights/how-long-to-sell-property-in-dubai-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['How Long Does It Take to Sell Property in Dubai in 2027?', 'https://fsadvisory.ae/insights/how-long-to-sell-property-in-dubai-2027']],
                'insights/how-to-get-a-mortgage-in-dubai-in-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Mortgage in Dubai 2027: How to Get a Home Loan', 'https://fsadvisory.ae/insights/how-to-get-a-mortgage-in-dubai-in-2027']],
                'insights/how-to-sell-property-in-dubai-in-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['How to Sell Property in Dubai in 2027 | FS Advisory Dubai Insights', 'https://fsadvisory.ae/insights/how-to-sell-property-in-dubai-in-2027']],
                'insights/off-plan-vs-ready-property-in-dubai-2027-which-should-you-buy' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Off-Plan vs Ready Property in Dubai 2027: Which Should You Buy?', 'https://fsadvisory.ae/insights/off-plan-vs-ready-property-in-dubai-2027-which-should-you-buy']],
                'insights/property-management-dubai-costs-and-services' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Property Management Dubai Costs: Fees and Services', 'https://fsadvisory.ae/insights/property-management-dubai-costs-and-services']],
                'insights/rent-vs-buy-in-dubai-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Rent vs Buy Dubai 2027:What Should You Choose?', 'https://fsadvisory.ae/insights/rent-vs-buy-in-dubai-2027']],
                'insights/the-full-cost-of-buying-property-in-dubai-in-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Cost of Buying Property in Dubai 2027: Every Fee Explained', 'https://fsadvisory.ae/insights/the-full-cost-of-buying-property-in-dubai-in-2027']],
                'insights/villa-vs-apartment-dubai-2027' => [['Home', 'https://fsadvisory.ae/'], ['Insights', 'https://fsadvisory.ae/insights'], ['Villa vs Apartment in Dubai in 2027: Investment Guide', 'https://fsadvisory.ae/insights/villa-vs-apartment-dubai-2027']],
            ];
            $bcItems = $bcMap[$bcPath] ?? null;
            if ($bcItems) {
                $bcElements = [];
                foreach ($bcItems as $i => $pair) {
                    $bcElements[] = [
                        $bcAt . 'type' => 'ListItem',
                        'position' => $i + 1,
                        'name' => $pair[0],
                        'item' => $pair[1],
                    ];
                }
                $bcSchema = [
                    $bcAt . 'context' => 'https://schema.org',
                    $bcAt . 'type' => 'BreadcrumbList',
                    $bcAt . 'id' => 'https://fsadvisory.ae/' . $bcPath . '#breadcrumb',
                    'itemListElement' => $bcElements,
                ];
            }
        }
    @endphp
    @if(!empty($bcSchema))
    <script type="application/ld+json">
    {!! json_encode($bcSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endif

    @php
        $faqSchemaItems = [];
        $seenFaqQuestions = [];

        $appendFaqPair = function ($rawQ, $rawA) use (&$faqSchemaItems, &$seenFaqQuestions) {
            $q = trim(html_entity_decode(strip_tags((string) $rawQ), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $a = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $rawA), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($q !== '' && $a !== '' && !isset($seenFaqQuestions[$q])) {
                $seenFaqQuestions[$q] = true;
                $faqSchemaItems[] = [
                    chr(64) . 'type' => 'Question',
                    'name' => $q,
                    'acceptedAnswer' => [
                        chr(64) . 'type' => 'Answer',
                        'text' => $a,
                    ],
                ];
            }
        };

        if (isset($faqs) && is_iterable($faqs)) {
            foreach ($faqs as $fItem) {
                if (is_object($fItem)) {
                    $appendFaqPair($fItem->question ?? '', $fItem->answer ?? '');
                } elseif (is_array($fItem)) {
                    $appendFaqPair($fItem['question'] ?? ($fItem['q'] ?? ''), $fItem['answer'] ?? ($fItem['a'] ?? ''));
                }
            }
        }

        $candidateBlocks = [];
        if (isset($blocks) && is_iterable($blocks)) {
            foreach ($blocks as $k => $b) {
                $candidateBlocks[$k] = $b;
            }
        }
        if (empty($candidateBlocks) && isset($page) && is_object($page)) {
            try {
                foreach ($page->blocks()->where('is_visible', true)->orderBy('order')->get() as $b) {
                    $candidateBlocks[] = $b;
                }
            } catch (\Throwable $e) {
            }
        }

        foreach ($candidateBlocks as $bKeyIndex => $b) {
            if (is_object($b)) {
                if (isset($b->is_visible) && !$b->is_visible) continue;
                $bType = (string) ($b->type ?? '');
                $bKey = (string) ($b->section_key ?? $bKeyIndex);
                $bContent = is_array($b->content ?? null) ? $b->content : [];
            } elseif (is_array($b)) {
                if (isset($b['is_visible']) && !$b['is_visible']) continue;
                $bType = (string) ($b['type'] ?? '');
                $bKey = (string) ($b['section_key'] ?? $bKeyIndex);
                $bContent = isset($b['content']) && is_array($b['content']) ? $b['content'] : $b;
            } else {
                continue;
            }

            if ($bType === 'FaqSection' || $bKey === 'FaqSection' || stripos($bKey, 'faq') !== false || stripos($bType, 'faq') !== false) {
                $bItems = $bContent['items'] ?? ($bContent['faqs'] ?? []);
                if (is_array($bItems)) {
                    foreach ($bItems as $item) {
                        if (!is_array($item)) continue;
                        $appendFaqPair(
                            $item['question'] ?? ($item['q'] ?? ($item['title'] ?? '')),
                            $item['answer'] ?? ($item['a'] ?? ($item['text'] ?? ($item['value'] ?? '')))
                        );
                    }
                }
            }
        }
    @endphp
    @if(!empty($faqSchemaItems) && !in_array(trim(request()->path(), '/'), ['privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy', 'contact']))
    <script type="application/ld+json">
    {!! json_encode([
        chr(64) . 'context' => 'https://schema.org',
        chr(64) . 'type' => 'FAQPage',
        'mainEntity' => $faqSchemaItems,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @endif

    <!-- International Telephone Input (Country Flag & Dialing Codes with Validation) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/css/intlTelInput.min.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/intlTelInput.min.js"></script>

    <style>
        /* FS Luxury Custom Styling for intl-tel-input */
        .iti {
            width: 100% !important;
            display: block !important;
            position: relative !important;
        }
        .iti__dropdown-content {
            z-index: 99999 !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important;
            border: 1px solid #E8E3DA !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 13px !important;
            max-height: 240px !important;
            background: #FFFFFF !important;
        }
        .iti__search-input {
            width: 100% !important;
            border-radius: 6px !important;
            border: 1px solid #D8CEBE !important;
            padding: 8px 12px !important;
            font-size: 12px !important;
            margin-bottom: 6px !important;
            outline: none !important;
        }
        .iti__search-input:focus {
            border-color: #BFA16A !important;
        }
        .iti__country {
            padding: 8px 12px !important;
            transition: background-color 0.15s ease !important;
        }
        .iti__country:hover, .iti__country.iti__highlight {
            background-color: #FAF5EC !important;
            color: #9E7B3B !important;
        }
        .iti__selected-country {
            padding-left: 12px !important;
            padding-right: 8px !important;
        }
        .iti__selected-dial-code {
            font-family: 'Inter', sans-serif !important;
            font-weight: 500 !important;
            font-size: 13px !important;
            color: #1C1B1A !important;
        }
        .iti input[type="tel"] {
            width: 100% !important;
            border-radius: 6px !important;
            transition: border-color 0.2s, background-color 0.2s !important;
        }
        .iti-validation-msg {
            color: #DC2626;
            font-size: 11.5px;
            margin-top: 5px;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Rich-Text Content Internal & External Links */
        :is(.rich-text-content, .insight-rich-content, .service-rich-content, .advisory-rich-content) a:not([class*="bg-"]),
        :is(.rich-text-content, .insight-rich-content, .service-rich-content, .advisory-rich-content) a:not([class*="bg-"]) * {
            color: #9E7B3B !important;
            text-decoration: underline !important;
            text-underline-offset: 3px;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        :is(.rich-text-content, .insight-rich-content, .service-rich-content, .advisory-rich-content) a:not([class*="bg-"]):hover,
        :is(.rich-text-content, .insight-rich-content, .service-rich-content, .advisory-rich-content) a:not([class*="bg-"]):hover * {
            color: #7C5E28 !important;
        }

        /* Responsive visibility for floating WhatsApp (desktop) and sticky CTA bar (mobile-only) */
        .fs-desktop-wa-btn {
            display: none !important;
        }
        .fs-mobile-only-bar {
            display: block !important;
        }
        @media (min-width: 768px) {
            .fs-desktop-wa-btn {
                display: flex !important;
            }
            .fs-mobile-only-bar {
                display: none !important;
            }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-[#F9F7F2] text-[#1C1B1A] selection:bg-[#B89562] selection:text-white">

    <!-- Global Header -->
    @include('components.header')

    <!-- Main Page Content (overflow-x: clip preserves position: sticky on sidebars) -->
    <main class="min-h-screen w-full overflow-x-clip pt-20" style="overflow-x: clip;">
        @yield('content')
    </main>

    <!-- Global Footer -->
    @include('components.footer')

    <!-- Global Booking Modal -->
    @include('components.booking-modal')

    <!-- Desktop/Laptop Global Floating WhatsApp Button (Bottom-Right) -->
    <a href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"
        class="fs-desktop-wa-btn hidden md:flex fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white items-center justify-center shadow-xl hover:scale-105 transition-all duration-200">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.008.578.016.188.008.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.359 2.438 1.516.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
    </a>

    <!-- Mobile-Only Global Sticky Bottom Action Bar (Register Now + WhatsApp) -->
    <div class="fs-mobile-only-bar fixed bottom-0 inset-x-0 z-50 md:hidden bg-[#F9F7F2]/95 backdrop-blur-md border-t border-[#E8E3DA] px-3 py-2.5 shadow-[0_-4px_20px_rgba(0,0,0,0.08)]">
        <div class="grid grid-cols-2 gap-2.5">
            <button type="button" onclick="if(typeof window.openBookingModal === 'function'){ window.openBookingModal(); } else { window.location.href='/contact'; }"
                class="flex items-center justify-center gap-2 py-3 px-3 rounded-[6px] bg-gradient-to-r from-[#C5A47E] to-[#B89562] text-white font-poppins font-semibold text-xs tracking-wider uppercase shadow-sm cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <span>Register Now</span>
            </button>
            <a href="https://wa.me/971524474422" target="_blank" rel="noopener noreferrer"
                class="flex items-center justify-center gap-2 py-3 px-3 rounded-[6px] bg-[#25D366] hover:bg-[#1ebe5d] text-white font-poppins font-semibold text-xs tracking-wider uppercase shadow-sm">
                <svg class="w-4 h-4 shrink-0 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406.008.578.016.188.008.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.313.328-.141.641.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.359 2.438 1.516.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                <span>WhatsApp</span>
            </a>
        </div>
    </div>
    <div class="fs-mobile-only-bar h-16 md:hidden"></div>

    <script>
        // Global International Telephone Initializer & Country-Based Validator
        window.initFSPhoneInput = function(inputEl, options = {}) {
            if (!inputEl) return null;
            if (inputEl._iti) return inputEl._iti;

            // Create error message container right after input
            let errorContainer = inputEl.parentElement.querySelector('.iti-validation-msg');
            if (!errorContainer) {
                errorContainer = document.createElement('div');
                errorContainer.className = 'iti-validation-msg hidden';
                inputEl.insertAdjacentElement('afterend', errorContainer);
            }

            const errorMap = {
                0: "Invalid phone number format",
                1: "Invalid country code",
                2: "Phone number is too short",
                3: "Phone number is too long",
                4: "Invalid phone number format"
            };

            const iti = window.intlTelInput(inputEl, {
                initialCountry: "ae", // Default to United Arab Emirates
                preferredCountries: ["ae", "gb", "us", "pk", "in", "sa", "qa", "kw", "om"],
                separateDialCode: true,
                strictMode: true,
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/utils.js",
                ...options
            });

            // Adjust error container to appear after the .iti container
            setTimeout(() => {
                const itiWrapper = inputEl.closest('.iti');
                if (itiWrapper && errorContainer.parentNode !== itiWrapper.parentNode) {
                    itiWrapper.parentNode.insertBefore(errorContainer, itiWrapper.nextSibling);
                }
            }, 60);

            const resetState = () => {
                inputEl.classList.remove("border-red-500", "focus:border-red-500", "bg-red-50/40");
                inputEl.classList.add("border-[#D8CEBE]");
                errorContainer.classList.add("hidden");
                errorContainer.innerHTML = "";
            };

            const validateNumber = () => {
                resetState();
                const rawVal = inputEl.value.trim();
                if (!rawVal) {
                    return false;
                }

                if (iti.isValidNumber()) {
                    inputEl.classList.remove("border-red-500", "focus:border-red-500", "bg-red-50/40");
                    inputEl.classList.add("border-emerald-500");
                    errorContainer.classList.add("hidden");
                    return true;
                } else {
                    const countryData = iti.getSelectedCountryData();
                    const errorCode = iti.getValidationError();
                    const specificMsg = errorMap[errorCode] || "Invalid phone number";
                    const countryName = countryData.name ? countryData.name.split('(')[0].trim() : 'selected country';

                    inputEl.classList.remove("border-[#D8CEBE]", "border-emerald-500");
                    inputEl.classList.add("border-red-500", "focus:border-red-500", "bg-red-50/40");
                    errorContainer.innerHTML = `<svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg><span>${specificMsg} for ${countryName}. Please check format.</span>`;
                    errorContainer.classList.remove("hidden");
                    return false;
                }
            };

            inputEl.addEventListener('blur', validateNumber);
            inputEl.addEventListener('input', resetState);
            inputEl.addEventListener('countrychange', () => {
                resetState();
            });

            inputEl._iti = iti;
            inputEl._itiValidate = validateNumber;

            return iti;
        };

        // Automatically initialize all type="tel" on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input[type="tel"]').forEach(function(input) {
                // If input is not inside a hidden modal, initialize immediately
                if (!input.closest('#bookingModal')) {
                    window.initFSPhoneInput(input);
                }
            });
        });

        // Global WhatsApp Page URL Tracker: append current page URL to every WhatsApp link click
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[href*="wa.me/"], a[href*="api.whatsapp.com/"]');
            if (!link) return;
            try {
                const url = new URL(link.href);
                const currentPageUrl = window.location.href;
                let msg = url.searchParams.get('text') || '';
                if (!msg.trim()) {
                    msg = 'Hello FS Advisory, I am enquiring from: ' + currentPageUrl;
                } else if (!msg.includes(currentPageUrl)) {
                    msg = msg.trim() + '\nPage: ' + currentPageUrl;
                }
                url.searchParams.set('text', msg);
                link.href = url.toString();
            } catch (err) {}
        }, true);
    </script>
</body>
</html>
