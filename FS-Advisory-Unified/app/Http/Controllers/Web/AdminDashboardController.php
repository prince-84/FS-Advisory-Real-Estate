<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Handle login submission
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back to FS Advisory Admin Portal.');
        }

        return back()->withErrors([
            'email' => 'Invalid email address or password.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('info', 'You have been logged out successfully.');
    }

    /**
     * Base query for standalone website pages (excludes Service, Tool & Insight detail pages managed in their own tabs).
     */
    private function standalonePagesQuery()
    {
        return Page::where('id', 'not like', 'service-%')
            ->where('id', 'not like', 'tool-%')
            ->where('id', 'not like', 'overseas-%')
            ->where('id', 'not like', 'insight-%')
            ->where('id', 'not like', 'review-%')
            ->where(function ($q) {
                $q->whereNull('template')->orWhereNotIn('template', ['Service', 'Tool', 'Overseas', 'Insight']);
            });
    }

    /**
     * Admin Dashboard Overview
     */
    public function dashboard()
    {
        $totalPages = $this->standalonePagesQuery()->count();
        $totalBlocks = PageBlock::count();
        $totalLeads = Consultation::count();
        $recentLeads = Consultation::orderBy('created_at', 'desc')->take(5)->get();
        $pages = $this->standalonePagesQuery()->withCount('blocks')->orderBy('title', 'asc')->get();

        return view('admin.dashboard', compact('totalPages', 'totalBlocks', 'totalLeads', 'recentLeads', 'pages'));
    }

    /**
     * List all pages
     */
    public function pages()
    {
        $pages = $this->standalonePagesQuery()->withCount('blocks')->orderBy('title', 'asc')->get();
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show form to create a new page
     */
    public function createPage()
    {
        $page = new Page([
            'status' => 'published',
            'is_fixed' => false,
            'global_sections' => [],
        ]);

        return view('admin.pages.create', compact('page'));
    }

    /**
     * Store newly created page
     */
    public function storePage(Request $request)
    {
        $inputTitle = trim($request->input('title') ?: $request->input('page_name') ?: '');
        if ($inputTitle !== '') {
            $request->merge([
                'title' => $inputTitle,
                'page_name' => $inputTitle,
            ]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'page_name' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'status' => 'nullable|in:published,draft',
            'subtitle' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'global_sections' => 'nullable|array',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_body' => 'nullable|string',
            'hero_button_text' => 'nullable|string|max:255',
            'hero_button_url' => 'nullable|string|max:255',
            'hero_secondary_button_text' => 'nullable|string|max:255',
            'hero_secondary_button_url' => 'nullable|string|max:255',
            'hero_image' => 'nullable|string|max:500',
            'hero_image_file' => 'nullable|image|max:12288',
        ]);

        $rawTitle = !empty($validated['title']) ? $validated['title'] : 'Custom Page';
        $pageName = trim(!empty($validated['page_name']) ? $validated['page_name'] : $rawTitle);

        $rawSlug = !empty($validated['slug']) ? $validated['slug'] : $pageName;
        $baseSlug = Str::slug($rawSlug) ?: 'custom-page';
        $slug = $baseSlug;

        // Unique slug check
        $count = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $pageId = 'custom-' . $slug . '-' . time();

        // Resolve Hero Image (default: /servicehero.png)
        $heroImageUrl = '/servicehero.png';
        if ($request->hasFile('hero_image_file') && $request->file('hero_image_file')->isValid()) {
            $heroFile = $request->file('hero_image_file');
            $uploadDir = public_path('uploads/hero');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $heroFile->getClientOriginalExtension() ?: 'png';
            $safeName = time() . '_' . Str::slug($slug) . '.' . $ext;
            $heroFile->move($uploadDir, $safeName);
            $heroImageUrl = '/uploads/hero/' . $safeName;
        } elseif (!empty($validated['hero_image'])) {
            $heroImageUrl = trim($validated['hero_image']);
        }

        $page = Page::create([
            'id' => $pageId,
            'page_name' => $pageName,
            'title' => $pageName,
            'slug' => $slug,
            'status' => !empty($validated['status']) ? $validated['status'] : 'published',
            'template' => 'Dynamic',
            'is_fixed' => false,
            'author' => 'FS Advisory Admin',
            'last_edited' => now()->format('Y-m-d H:i:s'),
            'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($pageName . ' | FS Real Estate Advisory'),
            'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : ('Read more about ' . $pageName . ' at FS Real Estate Advisory Dubai.'),
            'meta_keywords' => !empty($validated['meta_keywords']) ? $validated['meta_keywords'] : ($pageName . ', fs advisory, dubai real estate'),
            'canonical_url' => 'https://fsadvisory.ae/' . ltrim($slug, '/'),
            'global_sections' => is_array($request->input('global_sections')) ? array_values(array_filter($request->input('global_sections'))) : [],
        ]);

        // 1. Hero Showcase Section (Order 1, defaults to /servicehero.png)
        $heroTitle = !empty($validated['hero_title']) ? trim($validated['hero_title']) : $pageName;
        $heroSubtitle = !empty($validated['hero_subtitle']) ? trim($validated['hero_subtitle']) : (!empty($validated['subtitle']) ? trim($validated['subtitle']) : 'EXCLUSIVE REAL ESTATE ADVISORY');
        $heroBody = !empty($validated['hero_body']) ? trim($validated['hero_body']) : 'Strategic, independent property advisory and market intelligence across Dubai and the United Arab Emirates.';
        $heroBtnText = !empty($validated['hero_button_text']) ? trim($validated['hero_button_text']) : 'BOOK STRATEGY SESSION';
        $heroBtnUrl = !empty($validated['hero_button_url']) ? trim($validated['hero_button_url']) : '#booking-modal';
        $heroSecBtnText = !empty($validated['hero_secondary_button_text']) ? trim($validated['hero_secondary_button_text']) : 'EXPLORE OPPORTUNITIES';
        $heroSecBtnUrl = !empty($validated['hero_secondary_button_url']) ? trim($validated['hero_secondary_button_url']) : '/opportunities';

        PageBlock::create([
            'id' => 'block-' . $slug . '-hero',
            'page_id' => $page->id,
            'type' => 'HeroSection',
            'section_key' => 'hero',
            'is_visible' => true,
            'order' => 1,
            'content' => [
                'sectionName' => 'Hero Showcase Section',
                'heading' => $heroTitle,
                'title' => $heroTitle,
                'page_name' => $pageName,
                'subtitle' => $heroSubtitle,
                'body' => $heroBody,
                'image' => $heroImageUrl,
                'images' => [
                    [
                        'id' => 'hero-img-' . $slug,
                        'url' => $heroImageUrl,
                        'alt' => $pageName,
                        'caption' => 'Hero Banner',
                    ]
                ],
                'buttonText' => $heroBtnText,
                'buttonUrl' => $heroBtnUrl,
                'secondaryButtonText' => $heroSecBtnText,
                'secondaryButtonUrl' => $heroSecBtnUrl,
            ],
        ]);

        // 2. FAQs Block (Order 2) - Dynamic pages only auto-create Hero + FAQs
        PageBlock::create([
            'id' => 'block-' . $slug . '-faqs',
            'page_id' => $page->id,
            'type' => 'FaqSection',
            'section_key' => 'FaqSection',
            'is_visible' => true,
            'order' => 2,
            'content' => [
                'sectionName' => 'FAQs',
                'heading' => 'Frequently Asked Questions',
                'subtitle' => 'ANSWERS & COMMON INQUIRIES',
                'items' => [
                    [
                        'question' => 'What advisory services are provided for ' . $pageName . '?',
                        'answer' => 'FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.',
                    ],
                    [
                        'question' => 'How can I schedule a consultation with an FS Advisory partner?',
                        'answer' => 'You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.',
                    ],
                ],
            ],
        ]);

        return redirect()->route('admin.pages.index')->with('success', "Page '{$pageName}' created successfully with dedicated Hero Section.");
    }

    /**
     * Edit page and its blocks
     */
    public function editPage($id)
    {
        $page = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])->findOrFail($id);

        if ($page->slug === 'home' || $page->id === 'core-home') {
            $watchExists = $page->blocks->firstWhere('section_key', 'WatchStoriesSection')
                ?? $page->blocks->firstWhere('id', 'home-watch-stories');
            if (!$watchExists) {
                PageBlock::firstOrCreate(
                    ['id' => 'home-watch-stories'],
                    [
                        'page_id' => $page->id,
                        'type' => 'WatchStoriesSection',
                        'section_key' => 'WatchStoriesSection',
                        'is_visible' => true,
                        'order' => 2,
                        'content' => [
                            'sectionName' => 'Watch / Instagram Stories',
                            'heading' => 'Watch',
                            'subtitle' => '60-second answers from our team',
                            'buttonText' => 'All videos',
                            'buttonUrl' => 'https://www.instagram.com/fsrealestateadvisory/',
                            'items' => [],
                        ],
                    ]
                );
                $page->load(['blocks' => function ($q) {
                    $q->orderBy('order', 'asc');
                }]);
            }
        }

        // Ensure all pages (except 'home' which has dedicated Off-Plan section) have ONLY ONE Content section block
        if ($page->slug !== 'home') {
            $contentBlocks = $page->blocks->filter(function ($b) {
                return in_array($b->section_key, ['FullContentSection', 'page-content', 'main-content', 'serv-content', 'ins-content'])
                    || in_array($b->type, ['FullContentSection', 'ContentSection', 'ServiceContentSection', 'InsightContentSection', 'LegalContentSection'])
                    || (stripos($b->section_key, 'content') !== false && stripos($b->section_key, 'hero') === false)
                    || (stripos($b->type, 'content') !== false && stripos($b->type, 'hero') === false);
            });

            // If duplicate content blocks exist on this page, consolidate into ONE block and remove redundant ones
            if ($contentBlocks->count() > 1) {
                $primary = $contentBlocks->firstWhere('section_key', 'FullContentSection')
                    ?? $contentBlocks->first(fn($b) => !empty($b->content['body']))
                    ?? $contentBlocks->first();

                foreach ($contentBlocks as $cb) {
                    if ($cb->id !== $primary->id) {
                        // Merge body if primary body is empty but secondary has content
                        if (empty($primary->content['body']) && !empty($cb->content['body'])) {
                            $pContent = $primary->content ?? [];
                            $pContent['body'] = $cb->content['body'];
                            $primary->content = $pContent;
                            $primary->save();
                        }
                        $cb->delete();
                    }
                }

                $page->load(['blocks' => function ($q) {
                    $q->orderBy('order', 'asc');
                }]);
            } elseif ($contentBlocks->count() === 0 && $page->is_fixed) {
                $maxOrder = $page->blocks->max('order') ?? 0;
                PageBlock::create([
                    'id' => 'block-' . $page->slug . '-fullcontent',
                    'page_id' => $page->id,
                    'type' => 'FullContentSection',
                    'section_key' => 'FullContentSection',
                    'is_visible' => true,
                    'order' => $maxOrder + 1,
                    'content' => [
                        'sectionName' => 'Full In-Depth Content',
                        'heading' => $page->page_name ?? $page->title,
                        'title' => $page->page_name ?? $page->title,
                        'subtitle' => 'IN-DEPTH OVERVIEW & INSIGHTS',
                        'body' => '',
                    ],
                ]);

                $page->load(['blocks' => function ($q) {
                    $q->orderBy('order', 'asc');
                }]);
            }
        }

        // Ensure all pages have an FaqSection block
        $hasFaqBlock = $page->blocks->contains(function ($b) {
            return in_array($b->section_key, ['FaqSection', 'home-buyerguide', 'BuyerGuideHomeSection'])
                || in_array($b->type, ['FaqSection', 'FaqsSection', 'BuyerGuideHomeSection']);
        });

        if (!$hasFaqBlock) {
            $maxOrder = $page->blocks->max('order') ?? 0;
            PageBlock::create([
                'id' => 'block-' . $page->slug . '-faqs',
                'page_id' => $page->id,
                'type' => 'FaqSection',
                'section_key' => 'FaqSection',
                'is_visible' => true,
                'order' => $maxOrder + 1,
                'content' => [
                    'sectionName' => 'FAQs',
                    'heading' => 'Frequently Asked Questions',
                    'subtitle' => 'ANSWERS & COMMON INQUIRIES',
                    'items' => [
                        [
                            'question' => 'What advisory services are provided for ' . ($page->page_name ?? $page->title) . '?',
                            'answer' => 'FS Advisory provides end-to-end bespoke guidance, regulatory compliance, portfolio structuring, and dedicated acquisition advisory tailored specifically to your objectives.',
                        ],
                        [
                            'question' => 'How can I schedule a consultation with an FS Advisory partner?',
                            'answer' => 'You can schedule a private strategic consultation via our booking portal or contact our advisory desk directly in Dubai.',
                        ],
                    ],
                ],
            ]);

            $page->load(['blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }]);
        }

        if ($page->id === 'core-advisory') {
            $this->ensureAdvisoryBlocks($page);
        } elseif ($page->id === 'core-tools' || $page->slug === 'tools') {
            $this->ensureToolsBlocks($page);
        }

        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Ensure the dedicated Tools CMS sections exist on the Tools page without touching other pages.
     */
    private function ensureToolsBlocks(Page $page): void
    {
        $hasSteps = $page->blocks->contains(fn($b) => $b->section_key === 'ServicesStepsSection' || $b->id === 'tools-steps');
        $hasDisc = $page->blocks->contains(fn($b) => $b->section_key === 'ServicesDisciplinesSection' || $b->id === 'tools-disciplines');
        $hasFull = $page->blocks->contains(fn($b) => $b->section_key === 'FullContentSection' || $b->type === 'FullContentSection');

        if ($hasSteps && $hasDisc && $hasFull) {
            return;
        }

        if ($page->template !== 'Tools') {
            $page->template = 'Tools';
            $page->save();
        }

        PageBlock::where('page_id', $page->id)->where('section_key', 'FaqSection')->update(['order' => 6]);

        $missing = [];
        if (!$hasSteps) {
            $missing[] = [
                'id' => PageBlock::where('id', 'tools-steps')->exists() ? $page->id . '-steps' : 'tools-steps',
                'type' => 'section',
                'section_key' => 'ServicesStepsSection',
                'is_visible' => true,
                'order' => 2,
                'content' => [
                    'sectionName' => '2. How Our Checkers Work',
                    'eyebrow' => 'OUR PROCESS',
                    'heading' => 'How Our Checkers Work',
                    'subtitle' => 'Clear Dubai rules and real document numbers in four simple steps.',
                    'items' => [
                        ['step' => '01', 'title' => 'Pick Your Checker', 'text' => 'Rent, buying cost, Golden Visa, net rent or escrow.', 'paragraph' => 'Choose the checker that matches your decision, from rent increase to escrow safety, and start with the question you need answered first.'],
                        ['step' => '02', 'title' => 'Enter Your Figures', 'text' => 'Ejari rent, price, dues and dates from your documents.', 'paragraph' => 'Use real figures from your Ejari contract, developer statement and bank letter, not portal asking prices, so the answer matches your documents.'],
                        ['step' => '03', 'title' => 'See The Answer', 'text' => 'Clear result with the rule behind the number.', 'paragraph' => 'The checker shows the result on the page with the Dubai rule behind it, RERA cap, DLD record or Law No. 31 of 2026, so you know why.'],
                        ['step' => '04', 'title' => 'Talk To Us', 'text' => 'Document check before you sign or pay.', 'paragraph' => 'If the result is close to a limit or looks wrong, send us your documents and we confirm the number before you sign or pay anything.'],
                    ],
                ],
            ];
        }

        if (!$hasDisc) {
            $missing[] = [
                'id' => PageBlock::where('id', 'tools-disciplines')->exists() ? $page->id . '-disciplines' : 'tools-disciplines',
                'type' => 'section',
                'section_key' => 'ServicesDisciplinesSection',
                'is_visible' => true,
                'order' => 3,
                'content' => [
                    'sectionName' => '3. Every Key Dubai Property Check',
                    'eyebrow' => 'WHAT WE COVER',
                    'subtitle' => 'WHAT WE COVER',
                    'heading' => 'Every Key Dubai Property Check',
                    'body' => 'From RERA rent caps to off-plan escrow verification, run the exact check you need.',
                    'items' => [
                        ['badge' => '01', 'title' => 'Rent Checkers', 'text' => 'RERA cap, 90-day notice and eviction rule checks.', 'link' => 'https://fsadvisory.ae/tools/dubai-rent-increase-eviction-notice-checker'],
                        ['badge' => '02', 'title' => 'Buying Cost', 'text' => 'Transfer fee, agency and total cash to keys.', 'link' => 'https://fsadvisory.ae/tools/dubai-buying-cost-calculator'],
                        ['badge' => '03', 'title' => 'Visa and Net Rent', 'text' => 'Golden Visa value and rent after service charges.', 'link' => 'https://fsadvisory.ae/tools/dubai-golden-visa-property-checker'],
                        ['badge' => '04', 'title' => 'Deal and Escrow', 'text' => 'Below original price and off-plan safety checks.', 'link' => 'https://fsadvisory.ae/tools/dubai-escrow-oqood-checker'],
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
                    'bannerHeading' => 'Not Sure About Your Result?',
                    'bannerBody' => 'Send us your checker result and documents. We will confirm the number before you sign or pay.',
                    'bannerButtonText' => 'Book a Consultation',
                    'bannerButtonUrl' => 'https://fsadvisory.ae/contact',
                    'bannerImageAlt' => 'Talk to FS Advisory Dubai about your checker result',
                ],
            ];
        }

        if (!$hasFull) {
            $missing[] = [
                'id' => PageBlock::where('id', 'block-tools-fullcontent')->exists() ? $page->id . '-fullcontent' : 'block-tools-fullcontent',
                'type' => 'FullContentSection',
                'section_key' => 'FullContentSection',
                'is_visible' => true,
                'order' => 5,
                'content' => [
                    'sectionName' => '4. Full In-Depth Content',
                    'heading' => 'Dubai Property Calculators and Checkers Guide',
                    'body' => '<p>Every Dubai property decision has a number behind it. Rent increase, buying cost, Golden Visa value, net rent after service charges, or the cash you keep when you sell. These free calculators and checkers give you that number first, before you sign, pay or accept an offer.</p>',
                ],
            ];
        }

        foreach ($missing as $m) {
            PageBlock::updateOrCreate(
                ['id' => $m['id']],
                [
                    'page_id' => $page->id,
                    'type' => $m['type'],
                    'section_key' => $m['section_key'],
                    'is_visible' => $m['is_visible'],
                    'order' => $m['order'],
                    'content' => $m['content'],
                ]
            );
        }

        $page->load(['blocks' => fn($q) => $q->orderBy('order', 'asc')]);
    }

    /**
     * Ensure the 5 dedicated Advisory CMS blocks exist on core-advisory without touching any other page.
     */
    private function ensureAdvisoryBlocks(Page $page): void
    {
        $hasNew = $page->blocks->contains(fn($b) => $b->id === 'advisory-process' || $b->section_key === 'AdvisoryProcessSection');
        if ($hasNew) {
            return;
        }

        PageBlock::where('page_id', 'core-advisory')
            ->whereIn('id', ['advisory-framework', 'advisory-clients'])
            ->update(['is_visible' => false]);

        PageBlock::where('page_id', 'core-advisory')->where('section_key', 'FullContentSection')->update(['order' => 7]);
        PageBlock::where('page_id', 'core-advisory')->where('section_key', 'FaqSection')->update(['order' => 8]);

        $defaults = [
            [
                'id' => 'advisory-process',
                'section_key' => 'AdvisoryProcessSection',
                'order' => 2,
                'content' => [
                    'sectionName' => '2. Our Property Advisory Process',
                    'subtitle' => 'How We Help',
                    'heading' => 'Our Property Advisory Process',
                    'body' => 'A clear, structured path from your first enquiry to keys in hand and beyond.',
                    'items' => [
                        ['badge' => '01', 'title' => 'Consultation', 'description' => 'We understand your budget, purpose and preferred locations.'],
                        ['badge' => '02', 'title' => 'Property Search', 'description' => 'We shortlist verified properties that match your criteria.'],
                        ['badge' => '03', 'title' => 'Due Diligence', 'description' => 'We check title, developer track record and true market value.'],
                        ['badge' => '04', 'title' => 'Closing & Handover', 'description' => 'We coordinate DLD transfers, contracts and ongoing support.'],
                    ],
                ],
            ],
            [
                'id' => 'advisory-coverage',
                'section_key' => 'AdvisoryCoverageSection',
                'order' => 3,
                'content' => [
                    'sectionName' => '3. What We Cover',
                    'subtitle' => 'What We Cover',
                    'heading' => 'Our Property Advisory Services',
                    'body' => 'Independent advice at every stage of buying, owning or selling a property.',
                    'items' => [
                        ['title' => 'Buying Advisory', 'description' => 'Finding and securing the right property at the right price.'],
                        ['title' => 'Selling Advisory', 'description' => 'Positioning and pricing your property for the best outcome.'],
                        ['title' => 'Leasing Advisory', 'description' => 'Sourcing tenants or rental homes on fair, secure terms.'],
                        ['title' => 'Due Diligence', 'description' => 'Verifying title, ownership and documentation before you commit.'],
                    ],
                ],
            ],
            [
                'id' => 'advisory-trust',
                'section_key' => 'AdvisoryTrustSection',
                'order' => 4,
                'content' => [
                    'sectionName' => '4. Why Property Owners Trust Us',
                    'subtitle' => 'Why Property Owners Trust Us',
                    'heading' => 'Every recommendation is independent, never commission driven.',
                    'body' => 'We don’t work for a developer or a listing — we work for you. Every property we bring you has been checked against the market, not just the brochure.',
                    'buttonText' => 'Book Strategy Session',
                    'buttonUrl' => '#booking-modal',
                    'image' => '',
                    'items' => [
                        ['title' => '250+', 'description' => 'Properties Advised'],
                        ['title' => '98%', 'description' => 'Client Satisfaction'],
                        ['title' => '12+', 'description' => 'Combined Experience'],
                    ],
                ],
            ],
            [
                'id' => 'advisory-pillars',
                'section_key' => 'AdvisoryPillarsSection',
                'order' => 5,
                'content' => [
                    'sectionName' => '5. Three Trust Pillars',
                    'items' => [
                        ['title' => 'No Sales Pressure', 'description' => 'We advise, we don’t push'],
                        ['title' => 'Verified Listings Only', 'description' => 'Every property is checked'],
                        ['title' => 'Ongoing Support', 'description' => 'We stay with you post-purchase'],
                    ],
                ],
            ],
            [
                'id' => 'advisory-banner',
                'section_key' => 'AdvisoryBannerSection',
                'order' => 6,
                'content' => [
                    'sectionName' => '6. Gold Consultation Banner',
                    'heading' => 'Ready to make your next property move?',
                    'subtitle' => 'Book a one-on-one strategy session with our property advisory team.',
                    'buttonText' => 'Book Strategy Session',
                    'buttonUrl' => '#booking-modal',
                    'image' => '',
                ],
            ],
        ];

        foreach ($defaults as $def) {
            PageBlock::updateOrCreate(
                ['id' => $def['id']],
                [
                    'page_id' => 'core-advisory',
                    'type' => 'SECTION',
                    'section_key' => $def['section_key'],
                    'is_visible' => true,
                    'order' => $def['order'],
                    'content' => $def['content'],
                ]
            );
        }

        $page->load(['blocks' => fn($q) => $q->orderBy('order', 'asc')]);
    }

    /**
     * Update page and its blocks
     */
    public function updatePage(Request $request, $id)
    {
        $page = Page::with('blocks')->findOrFail($id);

        $pageName = trim($request->input('page_name') ?: $request->input('title') ?: '');
        if ($pageName !== '') {
            $request->merge([
                'title' => $pageName,
                'page_name' => $pageName,
            ]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'page_name' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|string',
            'status' => 'nullable|string',
            'blocks' => 'nullable|array',
        ]);

        $page->update([
            'page_name' => $pageName,
            'title' => $pageName,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'canonical_url' => (!empty($validated['canonical_url']) && !str_contains($validated['canonical_url'], 'localhost') && !str_contains($validated['canonical_url'], '127.0.0.1'))
                ? trim($validated['canonical_url'])
                : ('https://fsadvisory.ae' . ($page->slug === 'home' ? '/' : '/' . ltrim($page->slug, '/'))),
            'status' => !empty($validated['status']) ? $validated['status'] : 'published',
            'global_sections' => is_array($request->input('global_sections')) ? array_values(array_filter($request->input('global_sections'))) : [],
        ]);

        if (!empty($validated['blocks']) && is_array($validated['blocks'])) {
            foreach ($validated['blocks'] as $blockId => $data) {
                $block = PageBlock::where('id', $blockId)->where('page_id', $page->id)->first();
                if ($block) {
                    $content = $block->content ?? [];

                    // Strip any HTML tags from heading/title so frontend h1 stays clean and fixed
                    if (array_key_exists('heading', $data) || array_key_exists('page_name', $data) || array_key_exists('title', $data)) {
                        $blockHeading = trim(strip_tags((string) ($data['heading'] ?? $data['page_name'] ?? $data['title'] ?? '')));
                        $content['heading'] = $blockHeading;
                        $content['title'] = $blockHeading;
                        $content['page_name'] = $blockHeading;
                    }
                    if (array_key_exists('subtitle', $data)) {
                        $content['subtitle'] = trim(strip_tags((string) ($data['subtitle'] ?? '')));
                    }
                    $isOppBlock = in_array($block->section_key, ['FeaturedOpportunitiesSection']) 
                        || $block->id === 'home-opportunities' 
                        || stripos($block->content['sectionName'] ?? '', 'Featured Opportunities') !== false;

                    if ($isOppBlock) {
                        unset($content['body']);
                        unset($content['image']);
                        unset($content['images']);
                    } elseif (array_key_exists('body', $data)) {
                        $rawBody = (string) ($data['body'] ?? '');
                        $textOnly = trim(strip_tags($rawBody, '<img><iframe><video><audio><svg>'));
                        $hasMedia = (bool) preg_match('/<(img|iframe|video|audio|svg)/i', $rawBody);
                        if ($rawBody === '' || (!$hasMedia && $textOnly === '')) {
                            $content['body'] = '';
                        } else {
                            $content['body'] = $rawBody;
                        }
                    }
                    if (array_key_exists('buttonText', $data)) {
                        $content['buttonText'] = trim(strip_tags((string) ($data['buttonText'] ?? '')));
                    }
                    if (array_key_exists('buttonUrl', $data)) {
                        $content['buttonUrl'] = trim((string) ($data['buttonUrl'] ?? ''));
                    }
                    if (array_key_exists('secondaryButtonText', $data)) {
                        $content['secondaryButtonText'] = trim(strip_tags((string) ($data['secondaryButtonText'] ?? '')));
                    }
                    if (array_key_exists('secondaryButtonUrl', $data)) {
                        $content['secondaryButtonUrl'] = trim((string) ($data['secondaryButtonUrl'] ?? ''));
                    }

                    // For About Hero section, buttons are not needed
                    $isAboutHero = ($block->id === 'about-hero' 
                        || in_array($block->section_key, ['AboutHeroSection']) 
                        || ($page->slug === 'about' && ($block->order === 1 || str_contains($block->id, 'hero'))));
                    if ($isAboutHero) {
                        unset($content['buttonText'], $content['buttonUrl'], $content['secondaryButtonText'], $content['secondaryButtonUrl']);
                    }

                    // Contact Details fields (phone, email, address, office, hours)
                    if (array_key_exists('phone', $data)) {
                        $content['phone'] = trim(strip_tags((string) ($data['phone'] ?? '')));
                    }
                    if (array_key_exists('email', $data)) {
                        $content['email'] = trim(strip_tags((string) ($data['email'] ?? '')));
                    }
                    if (array_key_exists('address', $data)) {
                        $content['address'] = trim(strip_tags((string) ($data['address'] ?? '')));
                        $content['office'] = $content['address'];
                    } elseif (array_key_exists('office', $data)) {
                        $content['office'] = trim(strip_tags((string) ($data['office'] ?? '')));
                        $content['address'] = $content['office'];
                    }
                    if (array_key_exists('hours', $data)) {
                        $content['hours'] = trim(strip_tags((string) ($data['hours'] ?? '')));
                    }

                    // Contact Form & WhatsApp fields
                    if (array_key_exists('whatsappTitle', $data)) {
                        $content['whatsappTitle'] = trim(strip_tags((string) ($data['whatsappTitle'] ?? '')));
                    }
                    if (array_key_exists('whatsappSubtitle', $data)) {
                        $content['whatsappSubtitle'] = trim(strip_tags((string) ($data['whatsappSubtitle'] ?? '')));
                    }

                    // Clean unneeded fields from Contact blocks
                    $isContactHero = ($block->id === 'cnt-hero' || in_array($block->section_key, ['ContactHeroSection']));
                    if ($isContactHero) {
                        unset($content['buttonText'], $content['buttonUrl'], $content['secondaryButtonText'], $content['secondaryButtonUrl'], $content['image'], $content['images']);
                    }
                    $isContactInfo = ($block->id === 'cnt-info' || in_array($block->section_key, ['ContactDetailsSection']));
                    if ($isContactInfo) {
                        unset($content['body'], $content['buttonText'], $content['buttonUrl'], $content['secondaryButtonText'], $content['secondaryButtonUrl'], $content['image'], $content['images']);
                    }
                    $isContactForm = ($block->id === 'cnt-form' || in_array($block->section_key, ['BookingFormSection']));
                    if ($isContactForm) {
                        unset($content['body'], $content['secondaryButtonText'], $content['secondaryButtonUrl'], $content['image'], $content['images']);
                    }

                    // Clean unneeded button & image fields from Opportunities Section 2 (Explore Opportunities By)
                    $isOppCategories = ($block->id === 'opp-categories' 
                        || in_array($block->section_key, ['OpportunitiesSection']) 
                        || ($page->slug === 'opportunities' && ($block->order === 2 || strpos($block->id, 'categories') !== false)));
                    if ($isOppCategories) {
                        unset($content['buttonText'], $content['buttonUrl'], $content['secondaryButtonText'], $content['secondaryButtonUrl'], $content['image'], $content['images']);
                    }

                    // Clean unneeded secondary button & items from Opportunities Section 3 (Platform Showcase)
                    $isOppPlatform = ($block->id === 'opp-platform' 
                        || in_array($block->section_key, ['OpportunitiesPlatformSection']) 
                        || ($page->slug === 'opportunities' && ($block->order === 3 || strpos($block->id, 'platform') !== false)));
                    if ($isOppPlatform) {
                        unset($content['secondaryButtonText'], $content['secondaryButtonUrl'], $content['items']);
                    }
                    if (array_key_exists('bannerTitle', $data)) {
                        $content['bannerTitle'] = trim(strip_tags((string) ($data['bannerTitle'] ?? '')));
                    }
                    if (array_key_exists('bannerBody', $data)) {
                        $content['bannerBody'] = trim(strip_tags((string) ($data['bannerBody'] ?? '')));
                    }
                    if (array_key_exists('bannerButtonText', $data)) {
                        $content['bannerButtonText'] = trim(strip_tags((string) ($data['bannerButtonText'] ?? '')));
                    }
                    if (array_key_exists('bannerButtonUrl', $data)) {
                        $content['bannerButtonUrl'] = trim((string) ($data['bannerButtonUrl'] ?? ''));
                    }

                    // Block-level Hero / Primary / Showcase Image Upload from Local Machine
                    $isContactBlock = ($page->slug === 'contact' || $page->id === 'core-contact' || in_array($block->section_key, ['ContactHeroSection', 'ContactDetailsSection', 'BookingFormSection']));
                    if (!$isOppBlock && !$isContactBlock) {
                        $blockHeroFile = $request->file("blocks.{$block->id}.hero_image_file")
                                      ?? $request->file("blocks.{$block->id}.image_file")
                                      ?? $request->file("blocks.{$block->id}.image");
                        if ($blockHeroFile && $blockHeroFile->isValid()) {
                            $folder = 'hero';
                            $uploadDir = public_path('uploads/' . $folder);
                            if (!file_exists($uploadDir)) {
                                mkdir($uploadDir, 0755, true);
                            }
                            $ext = $blockHeroFile->getClientOriginalExtension() ?: 'jpg';
                            $safeName = time() . '_' . \Illuminate\Support\Str::slug($block->id) . '.' . $ext;
                            $blockHeroFile->move($uploadDir, $safeName);
                            $heroUrl = '/uploads/' . $folder . '/' . $safeName;

                            $content['image'] = $heroUrl;
                            if (isset($content['images']) && is_array($content['images']) && count($content['images']) > 0) {
                                $content['images'][0]['url'] = $heroUrl;
                            } else {
                                $content['images'] = [
                                    [
                                        'id' => $block->id . '-img',
                                        'url' => $heroUrl,
                                        'alt' => $content['heading'] ?? $content['title'] ?? 'Hero Image',
                                        'caption' => 'Hero Banner'
                                    ]
                                ];
                            }
                        } elseif (isset($data['hero_image']) && trim($data['hero_image']) !== '') {
                            $heroUrl = trim($data['hero_image']);
                            $content['image'] = $heroUrl;
                            if (isset($content['images']) && is_array($content['images']) && count($content['images']) > 0) {
                                $content['images'][0]['url'] = $heroUrl;
                            } else {
                                $content['images'] = [
                                    [
                                        'id' => $block->id . '-img',
                                        'url' => $heroUrl,
                                        'alt' => $content['heading'] ?? $content['title'] ?? 'Hero Image',
                                        'caption' => 'Hero Banner'
                                    ]
                                ];
                            }
                        }
                    }

                    if (array_key_exists('image_alt', $data)) {
                        $imgAlt = trim(strip_tags((string) ($data['image_alt'] ?? '')));
                        $content['image_alt'] = $imgAlt;
                        if (isset($content['images']) && is_array($content['images']) && count($content['images']) > 0) {
                            $content['images'][0]['alt'] = $imgAlt;
                        }
                    }

                    if (isset($data['filters']) && is_array($data['filters'])) {
                        $content['filters'] = array_values(array_filter(array_map(function ($f) {
                            return trim(strip_tags((string) $f));
                        }, $data['filters']), function ($f) {
                            return $f !== '';
                        }));
                    }

                    // Support FAQs repeater or statistics / counter items / feature cards
                    $isFaqBlockType = ($block->type === 'FaqSection' || $block->section_key === 'FaqSection' || in_array($block->section_key, ['home-buyerguide', 'BuyerGuideHomeSection']));
                    if ($isFaqBlockType) {
                        $savedFaqs = [];
                        if (isset($data['items']) && is_array($data['items'])) {
                            foreach ($data['items'] as $item) {
                                $q = trim(strip_tags($item['question'] ?? $item['title'] ?? $item['label'] ?? ''));
                                $a = trim($item['answer'] ?? $item['text'] ?? $item['value'] ?? $item['description'] ?? '');
                                if ($q !== '' || $a !== '') {
                                    $savedFaqs[] = [
                                        'question' => $q,
                                        'answer' => $a,
                                        'title' => $q,
                                        'label' => $q,
                                        'text' => $a,
                                        'value' => $a,
                                    ];
                                }
                            }
                        }
                        $content['items'] = $savedFaqs;
                    } elseif (isset($data['items']) && is_array($data['items'])) {
                        $savedItems = [];
                        foreach ($data['items'] as $idx => $item) {
                            $existingItem = $content['items'][$idx] ?? [];
                            $fig = array_key_exists('title', $item) ? trim(strip_tags((string) $item['title'])) : trim(strip_tags((string) ($item['line1'] ?? $item['figure'] ?? $item['label'] ?? ($existingItem['title'] ?? $existingItem['label'] ?? ''))));
                            $txt = array_key_exists('description', $item) ? trim(strip_tags((string) $item['description'])) : trim(strip_tags((string) ($item['line2'] ?? $item['text'] ?? $item['value'] ?? ($existingItem['text'] ?? $existingItem['value'] ?? ''))));
                            $line1 = array_key_exists('line1', $item) ? trim(strip_tags((string) $item['line1'])) : $fig;
                            $line2 = array_key_exists('line2', $item) ? trim(strip_tags((string) $item['line2'])) : $txt;
                            $subtitle = array_key_exists('subtitle', $item) ? trim(strip_tags((string) $item['subtitle'])) : trim(strip_tags((string) ($item['developer'] ?? ($existingItem['subtitle'] ?? $existingItem['developer'] ?? ''))));
                            $badge = array_key_exists('badge', $item) ? trim(strip_tags((string) $item['badge'])) : trim(strip_tags((string) ($item['category'] ?? ($existingItem['badge'] ?? $existingItem['category'] ?? ''))));
                            $score = array_key_exists('score', $item) ? trim(strip_tags((string) $item['score'])) : trim(strip_tags((string) ($existingItem['score'] ?? '')));
                            $location = array_key_exists('location', $item) ? trim(strip_tags((string) $item['location'])) : trim(strip_tags((string) ($existingItem['location'] ?? '')));
                            $beds = array_key_exists('beds', $item) ? trim(strip_tags((string) $item['beds'])) : trim(strip_tags((string) ($existingItem['beds'] ?? '')));
                            $baths = array_key_exists('baths', $item) ? trim(strip_tags((string) $item['baths'])) : trim(strip_tags((string) ($existingItem['baths'] ?? '')));
                            $area = array_key_exists('area', $item) ? trim(strip_tags((string) $item['area'])) : trim(strip_tags((string) ($existingItem['area'] ?? '')));
                            $price = array_key_exists('price', $item) ? trim(strip_tags((string) $item['price'])) : trim(strip_tags((string) ($existingItem['price'] ?? '')));
                            
                            // Check for uploaded image file
                            $uploadedFile = $request->file("blocks.{$block->id}.items.{$idx}.image_file");
                            $uploadedIconFile = $request->file("blocks.{$block->id}.items.{$idx}.icon_file");
                            $uploadFolder = 'opportunities';
                            if (strpos($block->id, 'market') !== false || strpos($block->section_key, 'Market') !== false) {
                                $uploadFolder = 'markets';
                            } elseif (strpos($block->id, 'advisory') !== false || strpos($block->section_key, 'Advisory') !== false || strpos($block->id, 'framework') !== false) {
                                $uploadFolder = 'advisory';
                            }

                            $image = array_key_exists('image', $item) ? trim((string) $item['image']) : trim((string) ($existingItem['image'] ?? ''));
                            $icon = array_key_exists('icon', $item) ? trim((string) $item['icon']) : trim((string) ($existingItem['icon'] ?? ''));

                            if ($uploadedFile && $uploadedFile->isValid()) {
                                $uploadDir = public_path('uploads/' . $uploadFolder);
                                if (!file_exists($uploadDir)) {
                                    mkdir($uploadDir, 0755, true);
                                }
                                $ext = $uploadedFile->getClientOriginalExtension() ?: 'jpg';
                                $safeName = time() . '_' . $idx . '_' . \Illuminate\Support\Str::slug(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
                                $uploadedFile->move($uploadDir, $safeName);
                                $image = '/uploads/' . $uploadFolder . '/' . $safeName;
                                if ($icon === '' && !array_key_exists('icon', $item)) {
                                    $icon = $image;
                                }
                            }

                            if ($uploadedIconFile && $uploadedIconFile->isValid()) {
                                $uploadDir = public_path('uploads/' . $uploadFolder);
                                if (!file_exists($uploadDir)) {
                                    mkdir($uploadDir, 0755, true);
                                }
                                $ext = $uploadedIconFile->getClientOriginalExtension() ?: 'png';
                                $safeName = time() . '_icon_' . $idx . '_' . \Illuminate\Support\Str::slug(pathinfo($uploadedIconFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
                                $uploadedIconFile->move($uploadDir, $safeName);
                                $icon = '/uploads/' . $uploadFolder . '/' . $safeName;
                            }

                            $link = (in_array($block->section_key, ['FeaturedOpportunitiesSection']) || $block->id === 'home-opportunities' || stripos($block->content['sectionName'] ?? '', 'Featured Opportunities') !== false)
                                ? ''
                                : (array_key_exists('link', $item) ? trim((string) $item['link']) : trim((string) ($existingItem['link'] ?? '')));

                            $videoUrl = array_key_exists('video_url', $item) ? trim((string) $item['video_url']) : trim((string) ($existingItem['video_url'] ?? ''));
                            $instagramUrl = array_key_exists('instagram_url', $item) ? trim((string) $item['instagram_url']) : trim((string) ($existingItem['instagram_url'] ?? ''));
                            $uploadedVideoFile = $request->file("blocks.{$blockId}.items.{$idx}.video_file");
                            if ($uploadedVideoFile && $uploadedVideoFile->isValid()) {
                                $uploadDir = public_path('uploads/' . $uploadFolder);
                                if (!file_exists($uploadDir)) {
                                    mkdir($uploadDir, 0755, true);
                                }
                                $vExt = $uploadedVideoFile->getClientOriginalExtension() ?: 'mp4';
                                $vName = time() . '_story_' . $idx . '_' . \Illuminate\Support\Str::slug(pathinfo($uploadedVideoFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $vExt;
                                $uploadedVideoFile->move($uploadDir, $vName);
                                $videoUrl = '/uploads/' . $uploadFolder . '/' . $vName;
                            }

                            if ($fig !== '' || $txt !== '' || $image !== '' || $icon !== '' || $badge !== '' || $score !== '' || $videoUrl !== '' || $instagramUrl !== '') {
                                $savedItems[] = [
                                    'title' => $fig,
                                    'figure' => $fig,
                                    'label' => $fig,
                                    'line1' => $line1,
                                    'line2' => $line2,
                                    'text' => $txt,
                                    'value' => $txt,
                                    'description' => $txt,
                                    'subtitle' => $subtitle,
                                    'developer' => $subtitle,
                                    'badge' => $badge,
                                    'category' => $badge,
                                    'score' => $score,
                                    'location' => $location,
                                    'beds' => $beds,
                                    'baths' => $baths,
                                    'area' => $area,
                                    'price' => $price,
                                    'image' => $image ?: $icon,
                                    'link' => $link,
                                    'video_url' => $videoUrl,
                                    'instagram_url' => $instagramUrl,
                                    'icon' => $icon ?: $image,
                                ];
                            }
                        }
                        $content['items'] = $savedItems;

                        // Auto-generate clean plain-text description only for stats sections if no body provided
                        if (empty($data['body']) && !empty($savedItems) && (strpos($block->section_key, 'Stat') !== false || strpos($block->id, 'stat') !== false)) {
                            $summary = [];
                            foreach ($savedItems as $si) {
                                $summary[] = $si['figure'] . ' ' . $si['text'];
                            }
                            $content['body'] = implode(' • ', $summary);
                        }
                    }

                    $block->is_visible = isset($data['is_visible']) ? ($data['is_visible'] !== '0' && $data['is_visible'] !== 0 && (bool) $data['is_visible']) : true;
                    $block->order = isset($data['order']) ? (int) $data['order'] : $block->order;
                    $block->content = $content;
                    $block->save();
                    $block->touch();
                }
            }
        }

        $redirectParams = ['id' => $page->id];
        if ($request->filled('active_tab')) {
            $redirectParams['tab'] = $request->input('active_tab');
        }

        return redirect()->route('admin.pages.edit', $redirectParams)->with('success', 'Page and blocks updated successfully.');
    }

    /**
     * Delete page
     */
    public function destroyPage($id)
    {
        $page = Page::findOrFail($id);

        if ($page->is_fixed) {
            return back()->with('error', "Core fixed page '{$page->title}' cannot be deleted as it is vital for platform navigation.");
        }

        $title = $page->page_name ?? $page->title;

        // Cascade delete blocks
        $page->blocks()->delete();
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', "Page '{$title}' has been deleted successfully.");
    }

    /**
     * List all consultation leads
     */
    public function consultations()
    {
        $leads = Consultation::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.consultations.index', compact('leads'));
    }

    /**
     * Update consultation status
     */
    public function updateConsultation(Request $request, $id)
    {
        $lead = Consultation::findOrFail($id);
        $lead->update([
            'status' => $request->input('status', 'Contacted'),
        ]);

        return back()->with('success', 'Lead status updated.');
    }

    /**
     * Site Settings
     */
    public function settings()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update Site Settings
     */
    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token']);

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Site settings saved successfully.');
    }

    /**
     * Dedicated Services Management Page
     */
    public function services()
    {
        $page = Page::with('blocks')->where('id', 'core-services')->first();
        if (!$page) {
            $page = Page::create([
                'id' => 'core-services',
                'title' => 'Comprehensive Services | FS Real Estate',
                'slug' => 'services',
                'status' => 'published',
            ]);
        }

        $blocks = $page->blocks->keyBy('type');
        $heroBlock = $blocks->get('ServicesHeroSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-hero')
            ?? $page->blocks->firstWhere('section_key', 'ServicesHeroSection')
            ?? $page->blocks->firstWhere('id', 'serv-hero');
        $disciplinesBlock = $blocks->get('ServicesDisciplinesSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-disciplines')
            ?? $page->blocks->firstWhere('section_key', 'ServicesDisciplinesSection')
            ?? $page->blocks->firstWhere('id', 'serv-disciplines');
        $whoWeWorkWithBlock = $blocks->get('ServicesWhoWeWorkWithSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-workwith')
            ?? $page->blocks->firstWhere('section_key', 'ServicesWhoWeWorkWithSection')
            ?? $page->blocks->firstWhere('id', 'serv-workwith');

        return view('admin.services.index', compact('page', 'heroBlock', 'disciplinesBlock', 'whoWeWorkWithBlock'));
    }

    /**
     * Find an existing PageBlock by type, section_key, or id, or instantiate a new one with a valid string ID.
     */
    private function findOrNewPageBlock(Page $page, string $type, string $sectionKey, string $defaultId): PageBlock
    {
        $block = PageBlock::where('page_id', $page->id)
            ->where(function ($q) use ($type, $sectionKey, $defaultId) {
                $q->where('type', $type)
                    ->orWhere('section_key', $sectionKey)
                    ->orWhere('section_key', $type)
                    ->orWhere('id', $defaultId);
            })
            ->first();

        if ($block) {
            return $block;
        }

        $id = PageBlock::where('id', $defaultId)->exists()
            ? $defaultId . '-' . \Illuminate\Support\Str::random(6)
            : $defaultId;

        return new PageBlock([
            'id' => $id,
            'page_id' => $page->id,
            'type' => $type,
            'section_key' => $sectionKey,
        ]);
    }

    /**
     * Update Services Content
     */
    public function updateServices(Request $request)
    {
        $page = Page::findOrFail('core-services');

        // 1. Update Hero Block
        if ($request->has('hero')) {
            $heroData = $request->input('hero');
            $heroBlock = $this->findOrNewPageBlock($page, 'ServicesHeroSection', 'serv-hero', 'serv-hero');
            $currentContent = $heroBlock->content ?? [];
            $currentContent['title'] = $heroData['title'] ?? ($currentContent['title'] ?? '');
            $currentContent['body'] = $heroData['body'] ?? ($currentContent['body'] ?? '');
            $currentContent['buttonText'] = $heroData['buttonText'] ?? 'BOOK STRATEGY SESSION';
            $currentContent['secondaryButtonText'] = $heroData['secondaryButtonText'] ?? 'VIEW OUR SERVICES';
            if (!empty($heroData['image_url'])) {
                $currentContent['images'] = [['url' => $heroData['image_url']]];
            }
            $heroBlock->content = $currentContent;
            $heroBlock->section_key = 'serv-hero';
            $heroBlock->order = $heroBlock->order ?? 1;
            $heroBlock->is_visible = true;
            $heroBlock->save();
        }

        // 2. Update Disciplines & Services List
        if ($request->has('disciplines')) {
            $discData = $request->input('disciplines');
            $discBlock = $this->findOrNewPageBlock($page, 'ServicesDisciplinesSection', 'serv-disciplines', 'serv-disciplines');
            $currentContent = $discBlock->content ?? [];
            $currentContent['title'] = $discData['title'] ?? ($currentContent['title'] ?? '');
            $currentContent['subtitle'] = $discData['subtitle'] ?? ($currentContent['subtitle'] ?? '');
            $currentContent['buttonText'] = $discData['buttonText'] ?? 'View All Services';

            if (!empty($discData['items']) && is_array($discData['items'])) {
                $currentContent['items'] = array_values($discData['items']);
            }
            $discBlock->content = $currentContent;
            $discBlock->section_key = 'serv-disciplines';
            $discBlock->order = $discBlock->order ?? 3;
            $discBlock->is_visible = true;
            $discBlock->save();
        }

        return redirect()->route('admin.services.index')->with('success', 'Services page content updated successfully.');
    }

    /**
     * Dedicated Insights Management Page
     */
    public function insights()
    {
        $insightsPage = Page::with('blocks')->where('id', 'core-insights')->first();
        if (!$insightsPage) {
            $insightsPage = Page::create([
                'id' => 'core-insights',
                'title' => 'Market Insights & Advisory Reports',
                'slug' => 'insights',
                'status' => 'published',
            ]);
        }

        $marketInsightsPage = Page::with('blocks')->where('id', 'core-market-insights')->first();

        $blocks = $insightsPage->blocks->keyBy('type');
        $heroBlock = $blocks->get('InsightsHeroSection')
            ?? $insightsPage->blocks->firstWhere('section_key', 'ins-hero')
            ?? $insightsPage->blocks->firstWhere('section_key', 'InsightsHeroSection')
            ?? $insightsPage->blocks->firstWhere('id', 'ins-hero');
        $cardsBlock = $blocks->get('InsightsCardsSection')
            ?? $insightsPage->blocks->firstWhere('section_key', 'ins-cards')
            ?? $insightsPage->blocks->firstWhere('section_key', 'InsightsCardsSection')
            ?? $insightsPage->blocks->firstWhere('id', 'ins-cards');

        return view('admin.insights.index', compact('insightsPage', 'marketInsightsPage', 'heroBlock', 'cardsBlock'));
    }

    /**
     * Update Insights Content
     */
    public function updateInsights(Request $request)
    {
        $page = Page::findOrFail('core-insights');

        // 1. Update Hero Block
        if ($request->has('hero')) {
            $heroData = $request->input('hero');
            $heroBlock = $this->findOrNewPageBlock($page, 'InsightsHeroSection', 'ins-hero', 'ins-hero');
            $currentContent = $heroBlock->content ?? [];
            $currentContent['title'] = $heroData['title'] ?? ($currentContent['title'] ?? '');
            $currentContent['subtitle'] = $heroData['subtitle'] ?? ($currentContent['subtitle'] ?? '');
            $currentContent['buttonText'] = $heroData['buttonText'] ?? 'Explore Insights';
            $heroBlock->content = $currentContent;
            $heroBlock->section_key = 'ins-hero';
            $heroBlock->order = $heroBlock->order ?? 1;
            $heroBlock->is_visible = true;
            $heroBlock->save();
        }

        // 2. Update Articles Cards
        if ($request->has('cards')) {
            $cardsData = $request->input('cards');
            $cardsBlock = $this->findOrNewPageBlock($page, 'InsightsCardsSection', 'ins-cards', 'ins-cards');
            $currentContent = $cardsBlock->content ?? [];
            $currentContent['title'] = $cardsData['title'] ?? ($currentContent['title'] ?? 'Market Intelligence & Articles');
            $currentContent['subtitle'] = $cardsData['subtitle'] ?? ($currentContent['subtitle'] ?? '');

            if (!empty($cardsData['items']) && is_array($cardsData['items'])) {
                $currentContent['items'] = array_values($cardsData['items']);
            }
            $cardsBlock->content = $currentContent;
            $cardsBlock->section_key = 'ins-cards';
            $cardsBlock->order = $cardsBlock->order ?? 2;
            $cardsBlock->is_visible = true;
            $cardsBlock->save();
        }

        return redirect()->route('admin.insights.index')->with('success', 'Market Insights and articles updated successfully.');
    }

    /**
     * Upload an image from Summernote or rich-text editor
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:12288',
        ]);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $uploadDir = public_path('uploads/pages');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $safeName = time() . '_' . \Illuminate\Support\Str::random(8) . '.' . strtolower($ext);
            $file->move($uploadDir, $safeName);

            $url = asset('uploads/pages/' . $safeName);

            return response()->json([
                'success' => true,
                'url' => $url,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Upload failed or file invalid.',
        ], 400);
    }

    /**
     * Default global footer structure.
     */
    public static function defaultFooterSettings(): array
    {
        return [
            'contact_heading' => 'CONTACT',
            'location_heading' => 'Dubai, UAE',
            'tagline_line1' => "we don't sell properties.",
            'tagline_line2' => 'we build strategies.',
            'cta_text' => 'Schedule Consultation',
            'copyright_text' => '© 2026 FS Advisory for Real Estate L.L.C. (trading as FS Real Estate Advisory). All rights reserved.',
            'license_text' => 'DED License No: 1589638',
            'social_linkedin' => 'https://www.linkedin.com/company/fsrealestateadvisory/',
            'social_instagram' => 'https://www.instagram.com/fsrealestateadvisoryuae/',
            'social_facebook' => 'https://www.facebook.com/fsrealestateadvisory',
            'social_tiktok' => 'https://www.tiktok.com/@fsrealestateadvisory',
            'columns' => [
                [
                    'heading' => 'COMPANY',
                    'links' => [
                        ['label' => 'Buy', 'url' => '/opportunities'],
                        ['label' => 'Communities', 'url' => '/opportunities'],
                        ['label' => 'Developers', 'url' => '/opportunities'],
                        ['label' => 'Insights', 'url' => '/insights'],
                        ['label' => 'About Us', 'url' => '/about'],
                    ],
                ],
                [
                    'heading' => 'OPPORTUNITIES',
                    'links' => [
                        ['label' => 'All Opportunities', 'url' => '/opportunities'],
                        ['label' => 'Off-Plan', 'url' => '/opportunities'],
                        ['label' => 'Ready Properties', 'url' => '/opportunities'],
                        ['label' => 'Communities', 'url' => '/opportunities'],
                    ],
                ],
                [
                    'heading' => 'INSIGHTS',
                    'links' => [
                        ['label' => 'Market Outlook', 'url' => '/insights'],
                        ['label' => 'Investment Guides', 'url' => '/insights'],
                        ['label' => 'Community Insights', 'url' => '/insights'],
                        ['label' => 'News & Updates', 'url' => '/insights'],
                    ],
                ],
                [
                    'heading' => 'SERVICES',
                    'links' => [
                        ['label' => 'Property Advisory', 'url' => '/services'],
                        ['label' => 'Property Management', 'url' => '/services'],
                        ['label' => 'Visa Assistance', 'url' => '/services'],
                        ['label' => 'Legal Services', 'url' => '/services'],
                    ],
                ],
            ],
            'legal_links' => [
                ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
                ['label' => 'Terms & Conditions', 'url' => '/terms-conditions'],
                ['label' => 'Disclaimer', 'url' => '/disclaimer'],
                ['label' => 'Cookie Policy', 'url' => '/cookie-policy'],
                ['label' => 'KYC Form', 'url' => '/kyc'],
            ],
        ];
    }

    /**
     * Global Footer CMS Editor.
     */
    public function footer()
    {
        $defaults = self::defaultFooterSettings();
        $raw = SiteSetting::where('key', 'footer_settings')->value('value');
        $saved = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);
        $footer = array_replace_recursive($defaults, $saved);
        if (isset($saved['columns']) && is_array($saved['columns'])) {
            $footer['columns'] = $saved['columns'];
        }
        if (isset($saved['legal_links']) && is_array($saved['legal_links'])) {
            $footer['legal_links'] = $saved['legal_links'];
        }

        return view('admin.footer.index', compact('footer'));
    }

    /**
     * Save Global Footer Settings (applies across all pages).
     */
    public function updateFooter(Request $request)
    {
        $defaults = self::defaultFooterSettings();

        $columns = [];
        foreach ($request->input('columns', []) as $col) {
            $heading = trim(strip_tags((string) ($col['heading'] ?? '')));
            $links = [];
            foreach (($col['links'] ?? []) as $lnk) {
                $label = trim(strip_tags((string) ($lnk['label'] ?? '')));
                $url = trim((string) ($lnk['url'] ?? ''));
                if ($label !== '') {
                    $links[] = ['label' => $label, 'url' => $url];
                }
            }
            if ($heading !== '' || !empty($links)) {
                $columns[] = ['heading' => $heading, 'links' => $links];
            }
        }

        $legalLinks = [];
        foreach ($request->input('legal_links', []) as $lnk) {
            $label = trim(strip_tags((string) ($lnk['label'] ?? '')));
            $url = trim((string) ($lnk['url'] ?? ''));
            if ($label !== '') {
                $legalLinks[] = ['label' => $label, 'url' => $url !== '' ? $url : '#'];
            }
        }

        $payload = [
            'contact_heading' => trim(strip_tags((string) $request->input('contact_heading', $defaults['contact_heading']))),
            'location_heading' => trim(strip_tags((string) $request->input('location_heading', $defaults['location_heading']))),
            'tagline_line1' => trim(strip_tags((string) $request->input('tagline_line1', $defaults['tagline_line1']))),
            'tagline_line2' => trim(strip_tags((string) $request->input('tagline_line2', $defaults['tagline_line2']))),
            'cta_text' => trim(strip_tags((string) $request->input('cta_text', $defaults['cta_text']))),
            'copyright_text' => trim(strip_tags((string) $request->input('copyright_text', $defaults['copyright_text']))),
            'license_text' => trim(strip_tags((string) $request->input('license_text', $defaults['license_text']))),
            'social_linkedin' => trim((string) $request->input('social_linkedin', $defaults['social_linkedin'])),
            'social_instagram' => trim((string) $request->input('social_instagram', $defaults['social_instagram'])),
            'social_facebook' => trim((string) $request->input('social_facebook', $defaults['social_facebook'])),
            'social_tiktok' => trim((string) $request->input('social_tiktok', $defaults['social_tiktok'])),
            'columns' => !empty($columns) ? $columns : $defaults['columns'],
            'legal_links' => $legalLinks,
        ];

        SiteSetting::updateOrCreate(['key' => 'footer_settings'], ['value' => json_encode($payload)]);

        foreach (['social_linkedin', 'social_instagram', 'social_facebook', 'social_tiktok'] as $sKey) {
            SiteSetting::updateOrCreate(['key' => $sKey], ['value' => json_encode($payload[$sKey])]);
        }

        return redirect()->route('admin.footer.index')->with('success', 'Global Footer updated across all website pages.');
    }
}
