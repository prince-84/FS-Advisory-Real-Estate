<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PageBlock;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $legalPages = [
            [
                'id' => 'legal-privacy-policy',
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'status' => 'Published',
                'template' => 'Legal',
                'is_fixed' => true,
                'canonical_url' => 'https://fsadvisory.ae/privacy-policy',
                'meta_title' => 'Privacy Policy | FS Real Estate Advisory Dubai',
                'meta_description' => 'Learn how FS Real Estate Advisory collects, uses, and protects your personal data in accordance with UAE PDPL and GDPR.',
                'meta_keywords' => 'privacy policy, data protection, uae pdpl, gdpr, fs advisory privacy',
                'blocks' => [
                    [
                        'id' => 'legal-privacy-hero',
                        'type' => 'text',
                        'section_key' => 'LegalHeaderSection',
                        'is_visible' => true,
                        'order' => 1,
                        'content' => [
                            'sectionName' => 'Legal Page Header',
                            'category' => 'LEGAL',
                            'title' => 'Privacy Policy',
                            'subtitle' => 'How we collect, use and protect your personal data.',
                        ],
                    ],
                    [
                        'id' => 'legal-privacy-content',
                        'type' => 'text',
                        'section_key' => 'LegalContentSection',
                        'is_visible' => true,
                        'order' => 2,
                        'content' => [
                            'sectionName' => 'Privacy Policy Document Body',
                            'title' => 'Privacy Policy Details',
                            'lastUpdated' => '21 August 2026',
                            'notice' => 'This is a general template data protection policy. It covers the UAE Personal Data Protection Law (PDPL), the EU/UK General Data Protection Regulation (GDPR), and US state privacy laws (including California Consumer Privacy Act / CCPA/CPRA) — as you seem to operate globally and engage international buyers and investors. Have this reviewed by a qualified lawyer before publishing.',
                            'body' => <<<HTML
<h2>1. Who We Are</h2>
<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C. ("we", "us", "our"), a company registered in Dubai, United Arab Emirates (DED License No: 1589638). This Privacy Policy explains how we handle personal data collected through our website (fsadvisory.ae), direct inquiries via email, phone, or messaging platforms, and through our interactions with clients, prospective investors, and visitors to our platform.</p>
<p>Contact for privacy questions: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a> | <a href="tel:+971524474422">+971 52 447 4422</a></p>

<h2>2. Personal Data We Collect</h2>
<p>We collect personal data that you provide directly, and data about how you interact with our website, including:</p>
<ul>
  <li><strong>Contact details</strong> &mdash; such as full name, email address, phone number, country of residence.</li>
  <li><strong>Property preferences</strong> &mdash; details on your investment requirements (e.g. buying criteria, property types, budgets, timelines, preferred developers or communities).</li>
  <li><strong>Communications</strong> &mdash; records of calls, WhatsApp messages, emails, and notes from advisory consultations.</li>
  <li><strong>Technical &amp; usage data</strong> &mdash; IP address, browser type, device type, pages viewed, time spent on site, referral source, geolocation data at city/country level, and cookie identifiers.</li>
  <li><strong>Advertising data</strong> &mdash; information collected via advertising platforms (e.g. Google Ads, Meta/Facebook, LinkedIn) when you interact with our ads on outside websites, search engines, and social platforms.</li>
  <li><strong>Data from third parties</strong> &mdash; where developers, mortgage providers, or partners share information relevant to an instruction you have asked us to assist with.</li>
</ul>

<h2>3. How We Use Your Data</h2>
<ul>
  <li>To respond to your inquiries and deliver the real estate advisory services you request.</li>
  <li>To send property recommendations, market updates, and relevant opportunities in Dubai's real estate market (including off-plan releases and developer presentations you opt into).</li>
  <li>To connect you with accredited developers (Emaar, Nakheel, Sobha, etc.) or partner platforms if you are pursuing a specific property purchase.</li>
  <li>To improve our website performance, content, and user experience.</li>
  <li>To comply with legal, regulatory, and licensing obligations (including RERA/Dubai Land Department requirements where applicable).</li>
  <li>To detect and prevent fraud or misuse of our services.</li>
</ul>

<h2>4. Legal Basis for Processing (EU/EEA &amp; UK Visitors)</h2>
<p>Where GDPR applies, we rely on your consent (e.g. for marketing communications and non-essential cookies), our legitimate interests (e.g. responding to inquiries, improving our platform, fraud prevention), or performance of a contract (e.g. once you formally engage us for a mandate). You may withdraw consent at any time without affecting the lawfulness of processing before withdrawal.</p>

<h2>5. Who We Share Data With</h2>
<ul>
  <li><strong>Developers (e.g. Emaar and other Dubai developers)</strong> &mdash; where necessary to progress a property enquiry, booking, or transaction on your behalf.</li>
  <li><strong>Service providers</strong> &mdash; mortgage consultants, legal advisors, conveyance agents, and property management companies we refer you to, with your prior knowledge and permission.</li>
  <li><strong>Advertising &amp; analytics platforms</strong> &mdash; Google, Meta, and similar platforms, which process data under their own privacy policies to help us deliver relevant advertising and measure performance.</li>
  <li><strong>Internal providers</strong> &mdash; hosting, CRM, and cloud communication tools we use to operate our business.</li>
  <li><strong>Authorities</strong> &mdash; where required by law, regulation, court order, or legal request (e.g. RERA, Dubai Land Department, courts).</li>
</ul>
<p>We do not sell your personal data. Where US State laws define a "sale" or "share" for cross-context behavioral advertising, refer to section 8 on your rights.</p>

<h2>6. Email &amp; WhatsApp Marketing</h2>
<p>We send market updates and recommendations only to people who have expressly requested or opted in to receive marketing communications from us. We do not distribute spam or mass unverified lists.</p>
<p>We never purchase, rent, lease or exchange email lists, and we do not scrape or harvest addresses from property portals, public registries or social media.</p>
<p>Every marketing email contains an unsubscribe link, honored within 48 hours. You can also ask us to stop WhatsApp updates at any time with a simple reply.</p>

<h2>7. International Data Transfers</h2>
<p>We are based in the UAE. If you are located in the EU/EEA, UK, or elsewhere, your data may be transferred to and processed in the UAE and other countries where our service providers operate. Where required, we rely on appropriate safeguards such as Standard Contractual Clauses or equivalent mechanisms for transfers.</p>

<h2>8. Your Rights</h2>
<p>If you are in the EU/EEA or UK (GDPR): you have the right to access, correct, delete, restrict, or object to processing of your data, request data portability, withdraw consent, and lodge a complaint with your local data protection authority.</p>
<p>If you are resident in the UAE: the UAE PDPL and equivalent laws grant you similar rights to access, correct, erase, and object to processing of your personal data, and to request restriction of processing.</p>
<p>If you are in California or another US state with a comprehensive privacy law (CCPA/CPRA and similar): you have a right to know what personal data we collect, access it, delete it, correct inaccuracies, opt out of the "sale" or "sharing" of personal data for cross-context behavioral advertising, and not be discriminated against for exercising these rights.</p>
<p>To exercise any of these rights, contact us at <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a>. We may need to verify your identity before handling a request.</p>

<h2>9. Data Retention</h2>
<p>We retain personal data for as long as needed to provide our services, maintain business records, execute instructions (including UAE real estate documentation), and to comply with applicable records retention rules. Inactive inquiry data is archived and periodically deleted unless ongoing communications or transaction requirements require retention.</p>

<h2>10. Security</h2>
<p>We use reasonable technical and organizational measures to protect your personal data, but no method of transmission or electronic storage is 100% secure. Use caution when sharing sensitive information online.</p>

<h2>11. Children's Privacy</h2>
<p>Our services are directed at adults seeking property advisory services. We do not knowingly collect personal data from children.</p>

<h2>12. Changes to this Policy</h2>
<p>We may update this Privacy Policy from time to time. The "Last updated" date at the top reflects the most recent revision. All updates will be published on this page.</p>

<h2>13. Contact Us</h2>
<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Website: <a href="https://fsadvisory.ae">fsadvisory.ae</a><br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>
HTML
                        ],
                    ],
                ],
            ],
            [
                'id' => 'legal-terms-conditions',
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'status' => 'Published',
                'template' => 'Legal',
                'is_fixed' => true,
                'canonical_url' => 'https://fsadvisory.ae/terms-conditions',
                'meta_title' => 'Terms & Conditions | FS Real Estate Advisory Dubai',
                'meta_description' => 'Review the Terms & Conditions governing your use of the FS Real Estate Advisory platform and advisory services.',
                'meta_keywords' => 'terms and conditions, terms of use, legal agreement, real estate advisory terms, fs advisory',
                'blocks' => [
                    [
                        'id' => 'legal-terms-hero',
                        'type' => 'text',
                        'section_key' => 'LegalHeaderSection',
                        'is_visible' => true,
                        'order' => 1,
                        'content' => [
                            'sectionName' => 'Legal Page Header',
                            'category' => 'LEGAL',
                            'title' => 'Terms & Conditions',
                            'subtitle' => 'The terms that apply when you use our website or engage our advisory services.',
                        ],
                    ],
                    [
                        'id' => 'legal-terms-content',
                        'type' => 'text',
                        'section_key' => 'LegalContentSection',
                        'is_visible' => true,
                        'order' => 2,
                        'content' => [
                            'sectionName' => 'Terms & Conditions Document Body',
                            'title' => 'Terms & Conditions Details',
                            'lastUpdated' => '21 August 2026',
                            'notice' => 'This is a general terms-of-use template for a Dubai-based real estate advisory business providing marketing and advisory for off-plan property. Adapt and have this reviewed by a qualified lawyer before publishing to ensure it accurately reflects your client agreement terms and broker/agency relationship.',
                            'body' => <<<HTML
<h2>1. Acceptance of These Terms</h2>
<p>By access or use of the FS Real Estate Advisory website or the services we offer (from here "Site"), or by engaging us for advisory services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please do not use the Site or our services.</p>

<h2>2. Who We Are</h2>
<p>FS Real Estate Advisory is the trading name of FS Advisory for Real Estate L.L.C., a licensed real estate company registered in Dubai, United Arab Emirates (DED License No: 1589638). We provide independent advisory and curation for Dubai's leading developers &mdash; we are an advisory intermediary, not the developer, seller, or principal counter-party in any transaction we assist with.</p>

<h2>3. Our Role &amp; Fees</h2>
<p>Our advisory services are generally free to buyers and investors &mdash; commission or referral remuneration is typically paid by the relevant developer or seller entity upon successful completion of your transaction. If any bespoke advisory service (such as detailed legal structuring, independent snagging, or property management) carries a separate fee, this will always be discussed and agreed with you before we engage together.</p>

<h2>4. No Professional, Legal, Financial or Investment Advice</h2>
<p>Nothing on this website or in our communications constitutes binding legal, tax, financial, or investment advice. FS Real Estate Advisory is purely a property advisory and marketing consultant, operating under general market information and data sourced from developers and official government sources. You should always consult independent licensed professionals (lawyer, tax advisor, certified accountant) before committing to any property purchase, investment, or contract.</p>

<h2>5. Acceptable Use of This Site</h2>
<p>You agree not to:</p>
<ul>
  <li>Use this Site for any unlawful purpose or in violation of applicable laws.</li>
  <li>Attempt to gain unauthorized access to our hosting, servers, networks, or databases.</li>
  <li>Scrape, copy, or reproduce Site content for commercial purposes without our written permission.</li>
  <li>Submit false, misleading, or fraudulent information through our forms or contact channels.</li>
  <li>Use the Site to transmit malware or engage in any activity that damages the Site's operation.</li>
</ul>

<h2>6. Intellectual Property</h2>
<p>All text, graphics, logos, and other content on this Site (other than third-party developer imagery and content used with permission or under fair use) is owned by or licensed to FS Real Estate Advisory and may not be reproduced without our written consent.</p>

<h2>7. Third-Party Content &amp; Links</h2>
<p>This Site may reference or display content from third-party developers (including Emaar Properties) and links to third-party websites. We do not control and are not responsible for the accuracy, reliability, or content of third-party material. Any property information sourced from a developer is subject to change by the developer without notice.</p>

<h2>8. Submissions Through Our Forms</h2>
<p>When you submit an enquiry, you confirm the information you provide is accurate and that you consent to being contacted by phone, email, or WhatsApp regarding your enquiry, in line with our Privacy Policy.</p>

<h2>9. Limitation of Liability</h2>
<p>To the fullest extent permitted by law, FS Real Estate Advisory is not liable for any indirect, incidental, or consequential loss arising from your use of this Site or reliance on any information published on it, including indicative pricing, yield estimates, or appreciation projections that do not materialize as expected. Nothing in these Terms excludes liability that cannot be excluded under applicable law.</p>

<h2>10. Indemnification</h2>
<p>You agree to indemnify and hold FS Real Estate Advisory harmless from any claims or demands arising from your misuse of the Site or breach of these Terms.</p>

<h2>11. Governing Law &amp; Jurisdiction</h2>
<p>These Terms are governed by the laws of the United Arab Emirates and, where applicable, the Emirate of Dubai. Any disputes arising from these Terms or your use of the Site shall be subject to the exclusive jurisdiction of the courts of Dubai, UAE, without prejudice to any mandatory consumer protection rights you may have under the law of your own country of residence.</p>

<h2>12. Changes to These Terms</h2>
<p>We may update these Terms from time to time. Continued use of the Site after changes are posted constitutes acceptance of the updated Terms.</p>

<h2>13. Contact Us</h2>
<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Website: <a href="https://fsadvisory.ae">fsadvisory.ae</a><br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>
HTML
                        ],
                    ],
                ],
            ],
            [
                'id' => 'legal-disclaimer',
                'title' => 'Disclaimer',
                'slug' => 'disclaimer',
                'status' => 'Published',
                'template' => 'Legal',
                'is_fixed' => true,
                'canonical_url' => 'https://fsadvisory.ae/disclaimer',
                'meta_title' => 'Disclaimer | FS Real Estate Advisory Dubai',
                'meta_description' => 'Important disclosures, general information statements, and regulatory details regarding FS Real Estate Advisory.',
                'meta_keywords' => 'disclaimer, real estate disclaimer, investment disclosure, uae real estate rules, fs advisory',
                'blocks' => [
                    [
                        'id' => 'legal-disclaimer-hero',
                        'type' => 'text',
                        'section_key' => 'LegalHeaderSection',
                        'is_visible' => true,
                        'order' => 1,
                        'content' => [
                            'sectionName' => 'Legal Page Header',
                            'category' => 'LEGAL',
                            'title' => 'Disclaimer',
                            'subtitle' => 'Important information about how to interpret the content on this website.',
                        ],
                    ],
                    [
                        'id' => 'legal-disclaimer-content',
                        'type' => 'text',
                        'section_key' => 'LegalContentSection',
                        'is_visible' => true,
                        'order' => 2,
                        'content' => [
                            'sectionName' => 'Disclaimer Document Body',
                            'title' => 'Disclaimer Details',
                            'lastUpdated' => '21 August 2026',
                            'notice' => 'This is a general disclaimer template. It is a starting point, not legal advice — have it reviewed by a qualified lawyer before publishing, particularly given real estate advertising rules differ across the UAE/GCC, EU/EEA and USA.',
                            'body' => <<<HTML
<h2>1. General Information Only</h2>
<p>The content on this website &mdash; including community descriptions, pricing, payment plans, rental yield ranges, and market commentary &mdash; is provided for general informational purposes only. It does not constitute an offer, solicitation, or recommendation to buy, sell, or invest in any property.</p>

<h2>2. No Guarantee of Returns, Yield or Appreciation</h2>
<p>Any rental yield percentage, return on investment (ROI), or capital appreciation figure referenced on this Site is an <strong>indicative estimate</strong> based on general market information at the time of publication. It is not a forecast, promise, or guarantee of future performance. Actual returns depend on factors outside our control, including market conditions, tenancy, service charges, and the specific unit purchased. Past performance of any community or developer is not a reliable indicator of future results.</p>

<h2>3. Not Financial, Legal, Tax or Immigration Advice</h2>
<p>Nothing on this website constitutes financial, legal, tax, or immigration advice, including in relation to Golden Visa eligibility, mortgage suitability, or investment structuring. You should obtain independent professional advice specific to your circumstances before making any decision.</p>

<h2>4. Developer &amp; Property Information</h2>
<p>Prices, availability, floor plans, payment plans, and handover dates referenced on this Site are supplied or derived from developer marketing materials (including, where applicable, Emaar Properties) and are subject to change by the developer without notice. We recommend confirming current figures directly with us before making any commitment.</p>

<h2>5. Regulatory Status</h2>
<p>FS Real Estate Advisory is a real estate advisory firm operating under DED License No: 1589638. We are licensed to operate in Dubai's real estate market; we are not RERA, the Dubai Land Department, or any other government authority, and nothing on this Site should be read as an official government communication.</p>

<h2>6. Testimonials</h2>
<p>Client testimonials published on this Site reflect the genuine, individual experience of that client at the time it was given. Testimonials are not necessarily representative of the experience of every client, and past client outcomes do not guarantee similar results for you.</p>

<h2>7. Third-Party Links</h2>
<p>This Site may link to third-party websites for your convenience. We do not endorse and are not responsible for the content, accuracy, or practices of any third-party site.</p>

<h2>8. Accuracy of Information</h2>
<p>While we take reasonable care to keep information on this Site accurate and up to date, we make no warranty as to its completeness or accuracy, and we accept no liability for any error or omission. See also our Terms &amp; Conditions for our limitation of liability.</p>

<h2>9. Contact Us</h2>
<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>
HTML
                        ],
                    ],
                ],
            ],
            [
                'id' => 'legal-cookie-policy',
                'title' => 'Cookie Policy',
                'slug' => 'cookie-policy',
                'status' => 'Published',
                'template' => 'Legal',
                'is_fixed' => true,
                'canonical_url' => 'https://fsadvisory.ae/cookie-policy',
                'meta_title' => 'Cookie Policy | FS Real Estate Advisory Dubai',
                'meta_description' => 'Understand how cookies and tracking technologies are utilized across the FS Real Estate Advisory website.',
                'meta_keywords' => 'cookie policy, cookies, tracking technologies, analytics, advertising tags, fs advisory',
                'blocks' => [
                    [
                        'id' => 'legal-cookie-hero',
                        'type' => 'text',
                        'section_key' => 'LegalHeaderSection',
                        'is_visible' => true,
                        'order' => 1,
                        'content' => [
                            'sectionName' => 'Legal Page Header',
                            'category' => 'LEGAL',
                            'title' => 'Cookie Policy',
                            'subtitle' => 'How we use cookies and similar technologies on this website, and how you can control them.',
                        ],
                    ],
                    [
                        'id' => 'legal-cookie-content',
                        'type' => 'text',
                        'section_key' => 'LegalContentSection',
                        'is_visible' => true,
                        'order' => 2,
                        'content' => [
                            'sectionName' => 'Cookie Policy Document Body',
                            'title' => 'Cookie Policy Details',
                            'lastUpdated' => '21 August 2026',
                            'notice' => 'Note: This policy describes cookies this website may use once analytics and advertising tags are installed (e.g. Google Ads, Meta Pixel, LinkedIn Insight Tag). Before turning on any such tag for visitors in the EU/EEA or UK, GDPR/ePrivacy rules generally require a consent banner that blocks non-essential cookies until the visitor opts in — this page alone does not satisfy that requirement. Update the list below to match the exact tools actually installed, and add a consent banner before running EU-facing ads or analytics.',
                            'body' => <<<HTML
<h2>1. What Are Cookies?</h2>
<p>Cookies are small text files placed on your device when you visit a website. They help the site function, remember your preferences, and &mdash; where used for marketing &mdash; understand how visitors interact with ads and content. "Similar technologies" includes things like pixels, tags and local storage that work in a comparable way.</p>

<h2>2. Types of Cookies We Use</h2>
<ul>
  <li><strong>Strictly Necessary</strong><br/>Required for the website to function &mdash; for example, remembering that you've opened the mobile menu or an enquiry form. These cannot be switched off without affecting core site functionality.</li>
  <li><strong>Analytics &amp; Performance</strong><br/>Help us understand how visitors use the site (pages viewed, time on page, general location at a city/country level) so we can improve it. These may be set by tools such as Google Analytics.</li>
  <li><strong>Advertising &amp; Marketing</strong><br/>Used to measure the performance of our paid advertising (Google Ads, Meta/Facebook and Instagram ads, LinkedIn ads) and to show you relevant remarketing ads if you've previously visited our site. These are typically set by the advertising platform itself.</li>
  <li><strong>Functional</strong><br/>Remember choices you've made (such as a form you've partially filled in) to improve your experience on return visits.</li>
</ul>

<h2>3. Third-Party Cookies</h2>
<p>Some cookies on this Site may be set by third parties we work with, including advertising and analytics platforms (e.g. Google, Meta, LinkedIn) and embedded media (e.g. our lifestyle video player). These third parties are responsible for their own cookies and privacy practices; we recommend reviewing their respective privacy and cookie policies.</p>

<h2>4. Cookies and Your Region</h2>
<ul>
  <li><strong>EU/EEA and UK visitors:</strong> non-essential cookies (analytics, advertising, functional) should only be set with your prior consent, and you should be able to withdraw consent at any time.</li>
  <li><strong>US visitors:</strong> depending on your state, you may have the right to opt out of the "sale" or "sharing" of your data via cookies for cross-context behavioral advertising &mdash; see our Privacy Policy for how to exercise this.</li>
  <li><strong>UAE/GCC visitors:</strong> we aim to only use cookies as reasonably necessary and disclosed in this policy, consistent with the UAE Personal Data Protection Law.</li>
</ul>

<h2>5. How to Control Cookies</h2>
<ul>
  <li>Most browsers let you block or delete cookies via their settings menu &mdash; check your browser's help section for instructions.</li>
  <li>You can opt out of Google's advertising cookies via <strong>Google Ads Settings</strong>.</li>
  <li>You can manage Meta/Facebook ad preferences via your <strong>Facebook Ad Preferences</strong>.</li>
  <li>You can opt out of many advertising networks at once via the <strong>Your Online Choices (EU)</strong> or <strong>Digital Advertising Alliance (US)</strong> opt-out pages.</li>
  <li>Blocking essential cookies may prevent parts of this Site &mdash; such as our enquiry forms &mdash; from working correctly.</li>
</ul>

<h2>6. Changes to This Policy</h2>
<p>We may update this Cookie Policy as we add or change the tools this Site uses. The "Last updated" date above reflects the most recent revision.</p>

<h2>7. Contact Us</h2>
<p>FS Real Estate Advisory, 3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates<br/>Email: <a href="mailto:faraz@fsadvisory.ae">faraz@fsadvisory.ae</a><br/>Phone / WhatsApp: <a href="tel:+971524474422">+971 52 447 4422</a></p>
HTML
                        ],
                    ],
                ],
            ],
        ];

        foreach ($legalPages as $pageData) {
            $blocksData = $pageData['blocks'];
            unset($pageData['blocks']);

            $page = Page::updateOrCreate(['id' => $pageData['id']], $pageData);

            foreach ($blocksData as $blockData) {
                PageBlock::updateOrCreate(
                    ['id' => $blockData['id']],
                    [
                        'page_id' => $page->id,
                        'type' => $blockData['type'],
                        'section_key' => $blockData['section_key'],
                        'is_visible' => $blockData['is_visible'],
                        'order' => $blockData['order'],
                        'content' => $blockData['content'],
                    ]
                );
            }
        }
    }
}
