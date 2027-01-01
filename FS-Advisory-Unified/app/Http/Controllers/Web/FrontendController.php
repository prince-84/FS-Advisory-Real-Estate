<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Review;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FrontendController extends Controller
{
    /**
     * Resolve robust, production-ready Canonical URL for any path or page
     */
    protected function getCanonicalUrl(string $path = '/', ?Page $page = null): string
    {
        if ($page && !empty($page->canonical_url)) {
            $raw = trim($page->canonical_url);
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                $parsed = parse_url($raw);
                $canonicalHost = strtolower($parsed['host'] ?? '');
                if (in_array($canonicalHost, ['localhost', '127.0.0.1', 'fsadvisory.ae', 'www.fsadvisory.ae'], true) || str_contains($canonicalHost, '.test')) {
                    $path = $parsed['path'] ?? '/';
                } else {
                    return $raw;
                }
            } else {
                $path = '/' . ltrim($raw, '/');
            }
        }

        $cleanPath = ($path === '/' || $path === '') ? '/' : '/' . trim($path, '/');

        $host = strtolower(request()->getHost());
        if (in_array($host, ['localhost', '127.0.0.1'], true) || str_contains($host, '.test')) {
            return url($cleanPath);
        }

        return 'https://fsadvisory.ae' . ($cleanPath === '/' ? '/' : $cleanPath);
    }

    /**
     * Retrieve page with blocks indexed by section_key
     */
    protected function getPageData(string $slug, array $defaultMeta = [])
    {
        $page = Page::with([
            'blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }
        ])->where('slug', $slug)
            ->whereNotIn('template', ['Service', 'Tool', 'Overseas', 'Insight'])
            ->where('id', 'not like', 'service-%')
            ->where('id', 'not like', 'svc-%')
            ->where('id', 'not like', 'tool-%')
            ->where('id', 'not like', 'overseas-%')
            ->where('id', 'not like', 'insight-%')
            ->first();

        $blocks = [];
        if ($page && $page->blocks) {
            foreach ($page->blocks as $block) {
                if ($block->is_visible !== false) {
                    $key = $block->section_key ?: $block->id;
                    $blocks[$key] = $block->content;
                }
            }
        }

        $meta = [
            'title' => $page?->meta_title ?: ($defaultMeta['title'] ?? 'FS Real Estate | Premier Luxury Properties & Advisory Dubai'),
            'description' => $page?->meta_description ?: ($defaultMeta['description'] ?? 'Independent luxury real estate advisory and curated property investment opportunities for families and investors across Dubai and the UAE.'),
            'keywords' => $page?->meta_keywords ?: ($defaultMeta['keywords'] ?? 'dubai real estate, luxury property, property advisory, dubai villas, penthouses, real estate investment'),
            'canonical' => $this->getCanonicalUrl($slug === 'home' ? '/' : '/' . $slug, $page),
        ];

        return [$page, $blocks, $meta];
    }

    public function home()
    {
        [$page, $blocks, $meta] = $this->getPageData('home', [
            'title' => 'FS Real Estate | Premier Luxury Properties & Advisory Dubai',
            'description' => 'Independent luxury real estate advisory and curated property investment opportunities for families and investors across Dubai and the UAE.',
        ]);

        $reviews = Review::where('is_active', true)->orderBy('order', 'asc')->get();
        $faqs = Faq::where('is_active', true)->orderBy('order', 'asc')->get();

        return view('pages.home', compact('page', 'blocks', 'meta', 'reviews', 'faqs'));
    }

    public function about()
    {
        [$page, $blocks, $meta] = $this->getPageData('about', [
            'title' => 'About Us | FS Real Estate Advisory Dubai',
            'description' => 'Learn about FS Real Estate Advisory, our core values, leadership, and our established presence in Dubai, Karachi, and Miami.',
        ]);

        return view('pages.about', compact('page', 'blocks', 'meta'));
    }

    public function advisory()
    {
        [$page, $blocks, $meta] = $this->getPageData('advisory', [
            'title' => 'Real Estate Advisory Framework | FS Advisory Dubai',
            'description' => 'Independent property investment strategy and advisory framework engineered to protect your capital and maximize long-term wealth.',
        ]);

        return view('pages.advisory', compact('page', 'blocks', 'meta'));
    }

    public function opportunities()
    {
        [$page, $blocks, $meta] = $this->getPageData('opportunities', [
            'title' => 'Curated Property Opportunities | FS Advisory Dubai',
            'description' => 'Explore premier family living, lifestyle, and high-yield property investment opportunities across Dubai and the UAE.',
        ]);

        return view('pages.opportunities', compact('page', 'blocks', 'meta'));
    }

    public function services()
    {
        [$page, $blocks, $meta] = $this->getPageData('services', [
            'title' => 'Comprehensive Real Estate Services | FS Advisory Dubai',
            'description' => 'From property advisory and management to UAE Golden Visa and Power of Attorney support, discover our six disciplines under one contact.',
        ]);

        $servicePages = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])
            ->whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-services')
            ->where(function ($q) {
                $q->where('template', 'Service')
                    ->orWhere(function ($sub) {
                        $sub->where('template', 'Custom')
                            ->where(function ($idQ) {
                                $idQ->where('id', 'like', 'service-%')
                                    ->orWhere('id', 'like', 'svc-%');
                            });
                    });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.services', compact('page', 'blocks', 'meta', 'servicePages'));
    }

    public function tools()
    {
        $toolsMainPage = Page::where('id', 'core-tools')->orWhere('slug', 'tools')->first();
        if ((!$toolsMainPage || !\App\Models\PageBlock::where('page_id', $toolsMainPage->id)->where('id', 'tools-banner')->exists()) && class_exists(\Database\Seeders\ToolsMainPageSeeder::class)) {
            (new \Database\Seeders\ToolsMainPageSeeder())->run();
        }

        [$page, $blocks, $meta] = $this->getPageData('tools', [
            'title' => 'Dubai Real Estate Calculators & Checkers | FS Advisory',
            'description' => 'Free interactive Dubai real estate calculators and checkers for rent increases, eviction notices, Golden Visa eligibility, net rental yield, management fees, and off-plan escrow checks.',
        ]);

        if ($page && strtolower((string) $page->status) === 'draft') {
            abort(404);
        }

        $toolPages = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])
            ->whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-tools')
            ->where(function ($q) {
                $q->where('template', 'Tool')
                    ->orWhere('id', 'like', 'tool-%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.tools', compact('page', 'blocks', 'meta', 'toolPages'));
    }

    public function overseas()
    {
        [$page, $blocks, $meta] = $this->getPageData('overseas', [
            'title' => 'Overseas Dubai Property Advisory | FS Advisory',
            'description' => 'Independent Dubai real estate guidance for overseas buyers, sellers, and landlords investing in Dubai without travelling.',
        ]);

        if ($page && strtolower((string) $page->status) === 'draft') {
            abort(404);
        }

        $overseasPages = Page::with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])
            ->whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-overseas')
            ->where(function ($q) {
                $q->where('template', 'Overseas')
                    ->orWhere('id', 'like', 'overseas-%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.overseas', compact('page', 'blocks', 'meta', 'overseasPages'));
    }

    /**
     * Dynamic Service Detail Page (/services/{slug})
     */
    public function serviceDetail($slug)
    {
        return $this->renderDisciplineDetail($slug, [
            'urlPrefix' => '/services',
            'slugPrefix' => 'services/',
            'template' => 'Service',
            'idPrefixes' => ['service-', 'svc-'],
            'otherHeading' => 'Other Advisory Services',
        ]);
    }

    /**
     * Dynamic Tool Detail Page (/tools/{slug})
     */
    public function toolDetail($slug)
    {
        return $this->renderDisciplineDetail($slug, [
            'urlPrefix' => '/tools',
            'slugPrefix' => 'tools/',
            'template' => 'Tool',
            'idPrefixes' => ['tool-'],
            'otherHeading' => 'Other Advisory Tools',
        ]);
    }

    /**
     * Dynamic Overseas Detail Page (/overseas/{slug})
     */
    public function overseasDetail($slug)
    {
        return $this->renderDisciplineDetail($slug, [
            'urlPrefix' => '/overseas',
            'slugPrefix' => 'overseas/',
            'template' => 'Overseas',
            'idPrefixes' => ['overseas-'],
            'otherHeading' => 'Other Overseas Guides',
        ]);
    }

    /**
     * Shared renderer for dynamic Service and Tool detail pages.
     */
    protected function renderDisciplineDetail(string $slug, array $config)
    {
        $cleanSlug = ltrim($slug, '/');
        $slugPrefix = $config['slugPrefix'];
        $idPrefixes = $config['idPrefixes'];

        $page = Page::with([
            'blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }
        ])
            ->where(function ($q) use ($config) {
                $q->where('template', $config['template']);
                if ($config['template'] === 'Service') {
                    $q->orWhere(function ($sub) use ($config) {
                        $sub->where('template', 'Custom')
                            ->where(function ($idQ) use ($config) {
                                foreach ($config['idPrefixes'] as $prefix) {
                                    $idQ->orWhere('id', 'like', $prefix . '%');
                                }
                            });
                    });
                }
            })
            ->where(function ($q) use ($cleanSlug, $slugPrefix, $idPrefixes) {
                $q->where('slug', $cleanSlug)
                    ->orWhere('slug', $slugPrefix . $cleanSlug);
                foreach ($idPrefixes as $prefix) {
                    $q->orWhere('id', $prefix . $cleanSlug);
                }
            })
            ->first();

        if (!$page || strtolower($page->status) !== 'published') {
            abort(404);
        }

        $blocks = [];
        foreach ($page->blocks as $block) {
            if ($block->is_visible !== false) {
                $key = $block->section_key ?: $block->id;
                $blocks[$key] = $block->content;
            }
        }

        $heroBlock = $page->blocks->firstWhere('type', 'ServiceHeroSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-hero')
            ?? $page->blocks->first();

        $contentBlock = $page->blocks->firstWhere('type', 'ServiceContentSection')
            ?? $page->blocks->firstWhere('section_key', 'serv-content')
            ?? $page->blocks->skip(1)->first();

        $hero = $heroBlock ? ($heroBlock->content ?? []) : [];
        $content = $contentBlock ? ($contentBlock->content ?? []) : [];

        $meta = [
            'title' => $page->meta_title ?: ($page->page_name ?: $page->title) . ' | FS Real Estate Advisory Dubai',
            'description' => $page->meta_description ?: 'Comprehensive real estate advisory and investment solutions tailored for Dubai and the UAE.',
            'keywords' => $page->meta_keywords ?: 'dubai real estate, property advisory, uae property',
            'canonical' => $this->getCanonicalUrl($config['urlPrefix'] . '/' . $cleanSlug, $page),
            'image' => $hero['image'] ?? ($hero['images'][0]['url'] ?? null),
        ];

        $template = $config['template'];
        $otherServices = Page::where('id', '!=', $page->id)
            ->where(function ($q) use ($template, $idPrefixes) {
                $q->where('template', $template);
                foreach ($idPrefixes as $prefix) {
                    $q->orWhere('id', 'like', $prefix . '%');
                }
            })
            ->where('status', 'Published')
            ->limit(6)
            ->get();

        return view('pages.service-detail', [
            'page' => $page,
            'hero' => $hero,
            'contentBlock' => $content,
            'blocks' => $blocks,
            'otherServices' => $otherServices,
            'detailPrefix' => $config['urlPrefix'],
            'otherHeading' => $config['otherHeading'],
            'meta' => $meta,
        ]);
    }

    /**
     * Dynamic Market Insight & Article Detail Page (/insights/{slug})
     */
    public function insightDetail($slug)
    {
        $cleanSlug = ltrim($slug, '/');
        $page = Page::with([
            'blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }
        ])
            ->where('template', 'Insight')
            ->where(function ($q) use ($cleanSlug) {
                $q->where('slug', $cleanSlug)
                    ->orWhere('slug', 'insights/' . $cleanSlug)
                    ->orWhere('id', 'insight-' . $cleanSlug)
                    ->orWhere('id', 'ins-' . $cleanSlug)
                    ->orWhere('id', 'like', 'insight-' . $cleanSlug . '-%');
            })
            ->first();

        if (!$page || strtolower($page->status) !== 'published') {
            abort(404);
        }

        $blocks = [];
        foreach ($page->blocks as $block) {
            if ($block->is_visible !== false) {
                $key = $block->section_key ?: $block->id;
                $blocks[$key] = $block->content;
            }
        }

        $heroBlock = $page->blocks->firstWhere('type', 'InsightHeroSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-hero')
            ?? $page->blocks->first();

        $contentBlock = $page->blocks->firstWhere('type', 'InsightContentSection')
            ?? $page->blocks->firstWhere('section_key', 'ins-content')
            ?? $page->blocks->skip(1)->first();

        $hero = $heroBlock ? ($heroBlock->content ?? []) : [];
        $content = $contentBlock ? ($contentBlock->content ?? []) : [];

        $meta = [
            'title' => $page->meta_title ?: ($page->page_name ?: $page->title) . ' | FS Advisory Dubai Insights',
            'description' => $page->meta_description ?: ($hero['body'] ?? 'Comprehensive real estate market intelligence, reports, and investment analysis across Dubai and the UAE.'),
            'keywords' => $page->meta_keywords ?: 'dubai real estate, property report, market insights, fs advisory',
            'canonical' => $this->getCanonicalUrl('/insights/' . $cleanSlug, $page),
            'type' => 'article',
            'image' => $hero['image'] ?? ($hero['images'][0]['url'] ?? null),
        ];

        // Fetch other/recent published articles for sidebar
        $recentInsights = Page::where('id', '!=', $page->id)
            ->where(function ($q) {
                $q->where('template', 'Insight')
                    ->orWhere('id', 'like', 'insight-%')
                    ->orWhere('id', 'like', 'ins-art-%');
            })
            ->where('status', 'Published')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('pages.insight-detail', [
            'page' => $page,
            'hero' => $hero,
            'contentBlock' => $content,
            'blocks' => $blocks,
            'recentInsights' => $recentInsights,
            'meta' => $meta,
        ]);
    }

    public function insights()
    {
        [$page, $blocks, $meta] = $this->getPageData('insights', [
            'title' => 'Market Insights & Intelligence | FS Advisory Dubai',
            'description' => 'Authoritative market analysis, investment guides, and real estate data that drive better investment decisions in the UAE.',
        ]);

        $dynamicArticles = Page::with([
            'blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }
        ])
            ->where(function ($q) {
                $q->where('template', 'Insight')
                    ->orWhere('id', 'like', 'insight-%')
                    ->orWhere('id', 'like', 'ins-art-%');
            })
            ->where('status', 'Published')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.insights', compact('page', 'blocks', 'meta', 'dynamicArticles'));
    }

    public function marketInsights()
    {
        [$page, $blocks, $meta] = $this->getPageData('market-insights', [
            'title' => 'Dubai Market Insights & Reports | FS Advisory Dubai',
            'description' => 'In-depth research reports, community spotlights, and buyer guides for Dubai and UAE real estate markets.',
        ]);

        return view('pages.market-insights', compact('page', 'blocks', 'meta'));
    }

    public function contact()
    {
        [$page, $blocks, $meta] = $this->getPageData('contact', [
            'title' => 'Contact Us | Book A Strategy Session | FS Advisory',
            'description' => 'Get in touch with our team or schedule a complimentary 30-minute private consultation at our Dubai office.',
        ]);

        return view('pages.contact', compact('page', 'blocks', 'meta'));
    }

    public function kyc()
    {
        $meta = [
            'title' => 'Client KYC & Onboarding | FS Advisory Dubai',
            'description' => 'Complete your confidential Know-Your-Customer onboarding profile with FS Real Estate Advisory.',
            'keywords' => 'kyc, client onboarding, fs advisory compliance',
            'canonical' => $this->getCanonicalUrl('/kyc'),
            'noindex' => true,
        ];

        return view('pages.kyc', compact('meta'));
    }

    public function kycForm()
    {
        $meta = [
            'title' => 'KYC Profile Submission | FS Advisory Dubai',
            'description' => 'Confidential KYC compliance submission portal for investors and clients.',
            'keywords' => 'kyc form, investor compliance, fs advisory',
            'canonical' => $this->getCanonicalUrl('/kyc-form'),
            'noindex' => true,
        ];

        return view('pages.kyc-form', compact('meta'));
    }

    public function thankYou()
    {
        $meta = [
            'title' => 'Thank You | FS Real Estate Advisory',
            'description' => 'Your submission has been received. Our advisory team will contact you shortly.',
            'keywords' => 'thank you, fs advisory',
            'canonical' => $this->getCanonicalUrl('/thank-you'),
        ];

        return view('pages.thank-you', compact('meta'));
    }

    /**
     * Handle Dynamic Custom CMS Pages
     */
    public function dynamic(string $slug)
    {
        // Don't intercept existing routes
        if (in_array($slug, ['home', 'index.html', 'admin', 'api'])) {
            return redirect('/');
        }

        $page = Page::with([
            'blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }
        ])->where('slug', $slug)
            ->whereNotIn('template', ['Service', 'Tool', 'Overseas', 'Insight'])
            ->where('id', 'not like', 'service-%')
            ->where('id', 'not like', 'svc-%')
            ->where('id', 'not like', 'tool-%')
            ->where('id', 'not like', 'overseas-%')
            ->where('id', 'not like', 'insight-%')
            ->first();

        if (!$page || strtolower($page->status) !== 'published') {
            abort(404);
        }

        $blocks = [];
        foreach ($page->blocks as $block) {
            if ($block->is_visible !== false) {
                $key = $block->section_key ?: $block->id;
                $blocks[$key] = $block->content;
            }
        }

        // Extract Hero Section block (HeroSection or first block)
        $heroBlock = $page->blocks->firstWhere('type', 'HeroSection')
            ?? $page->blocks->firstWhere('section_key', 'hero')
            ?? $page->blocks->firstWhere('section_key', 'dynamic-hero')
            ?? $page->blocks->first(function ($b) {
                return stripos($b->type, 'hero') !== false || stripos($b->id, 'hero') !== false;
            })
            ?? $page->blocks->first();

        $hero = $heroBlock ? ($heroBlock->content ?? []) : [];

        // Remaining content blocks excluding hero
        $contentBlocks = $page->blocks->filter(function ($b) use ($heroBlock) {
            return !$heroBlock || $b->id !== $heroBlock->id;
        });

        $meta = [
            'title' => $page->meta_title ?: $page->title . ' | FS Real Estate Advisory',
            'description' => $page->meta_description ?: 'Independent luxury real estate advisory and property investment opportunities.',
            'keywords' => $page->meta_keywords ?: 'dubai real estate, luxury property, property advisory',
            'canonical' => $this->getCanonicalUrl('/' . ltrim($slug, '/'), $page),
        ];

        return view('pages.dynamic', compact('page', 'blocks', 'meta', 'hero', 'contentBlocks'));
    }

    /**
     * Resolve site origin domain cleanly
     */
    protected function getSiteOrigin(): string
    {
        $host = strtolower(request()->getHost());
        if (in_array($host, ['localhost', '127.0.0.1'], true) || str_contains($host, '.test')) {
            return url('/');
        }
        return 'https://fsadvisory.ae';
    }

    /**
     * Format timestamp to ISO 8601 UTC with microseconds matching sitemap standard
     */
    protected function formatLastmod($date = null): string
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y-m-d\TH:i:s.u\Z');
        }
        if (!empty($date)) {
            try {
                return (new \DateTime($date))->format('Y-m-d\TH:i:s.u\Z');
            } catch (\Throwable $e) {
            }
        }
        return gmdate('Y-m-d\TH:i:s.000000\Z');
    }

    /**
     * Helper to render standardized XML sitemapindex
     */
    protected function buildXmlSitemapIndex(array $sitemaps): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($sitemaps as $sm) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>" . htmlspecialchars($sm['loc']) . "</loc>\n";
            if (!empty($sm['lastmod'])) {
                $xml .= "    <lastmod>" . $sm['lastmod'] . "</lastmod>\n";
            }
            $xml .= "  </sitemap>\n";
        }

        $xml .= '</sitemapindex>';
        return $xml;
    }

    /**
     * Helper to render standardized XML urlset
     */
    protected function buildXmlUrlset(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u['loc']) . "</loc>\n";
            if (!empty($u['lastmod'])) {
                $xml .= "    <lastmod>" . $u['lastmod'] . "</lastmod>\n";
            }
            if (!empty($u['changefreq'])) {
                $xml .= "    <changefreq>" . $u['changefreq'] . "</changefreq>\n";
            }
            if (isset($u['priority'])) {
                $xml .= "    <priority>" . $u['priority'] . "</priority>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }

    /**
     * Dynamic robots.txt controlled directly from database setting and subdomain filter
     */
    public function robots()
    {
        $host = strtolower(request()->getHost());
        $allowedPublicDomains = [
            'fsadvisory.ae',
            'www.fsadvisory.ae',
            'api.fsadvisory.ae',
            'campaigns.fsadvisory.ae',
            'crm.fsadvisory.ae',
            'panel.fsadvisory.ae',
            'localhost',
            '127.0.0.1',
        ];

        // Strictly block CMS (cms.fsadvisory.ae) and unwanted subdomains from Google Search Console
        if (str_starts_with($host, 'cms.') || str_starts_with($host, 'admin.') || (str_ends_with($host, 'fsadvisory.ae') && !in_array($host, $allowedPublicDomains, true))) {
            $content = "User-agent: *\nDisallow: /\n";
            return response($content, 200)
                ->header('Content-Type', 'text/plain')
                ->header('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet')
                ->header('Cache-Control', 'public, max-age=3600');
        }

        $indexingSetting = Setting::where('key', 'search_engine_indexing')->value('value');
        $isIndexingEnabled = in_array($indexingSetting, ['1', 1, 'true', true], true);

        $siteUrl = $this->getSiteOrigin();

        if ($isIndexingEnabled) {
            $content = "User-agent: *\n"
                . "Allow: /\n"
                . "Disallow: /admin/\n"
                . "Disallow: /admin\n"
                . "Disallow: /api/\n"
                . "Disallow: /kyc\n"
                . "Disallow: /kyc-form\n"
                . "Disallow: /thank-you\n\n"
                . "Sitemap: {$siteUrl}/sitemap.xml\n";
        } else {
            $content = "User-agent: *\nDisallow: /\n\nSitemap: {$siteUrl}/sitemap.xml\n";
        }

        return response($content, 200)
            ->header('Content-Type', 'text/plain')
            ->header('Cache-Control', 'public, max-age=30');
    }

    /**
     * Main Sitemap Index (Listing all modules tailored strictly for FS Advisory)
     */
    public function sitemap()
    {
        $host = strtolower(request()->getHost());

        // Do not provide sitemap on CMS or unwanted subdomains
        if (str_starts_with($host, 'cms.') || str_starts_with($host, 'admin.') || (str_ends_with($host, 'fsadvisory.ae') && !in_array($host, ['fsadvisory.ae', 'www.fsadvisory.ae', 'localhost', '127.0.0.1'], true))) {
            return response("Sitemap not available on this subdomain.\n", 404, [
                'Content-Type' => 'text/plain',
                'X-Robots-Tag' => 'noindex, nofollow, noarchive, nosnippet',
            ]);
        }

        $siteUrl = $this->getSiteOrigin();

        // Database updated_at timestamps for Pages, Services, and Blogs/Insights
        $pageLastMod = Page::where(function ($q) {
            $q->where('is_fixed', true)
                ->orWhere(function ($sub) {
                    $sub->where('is_fixed', false)
                        ->whereRaw("LOWER(status) = 'published'")
                        ->where(function ($t) {
                            $t->whereNull('template')
                                ->orWhereNotIn('template', ['Service', 'Tool', 'Insight']);
                        });
                });
        })->max('updated_at');

        $serviceLastMod = Page::whereRaw("LOWER(status) = 'published'")
            ->where(function ($q) {
                $q->where('template', 'Service')->orWhere('id', 'like', 'service-%')->orWhere('id', 'like', 'svc-%');
            })->max('updated_at') ?: $pageLastMod;

        $toolLastMod = Page::whereRaw("LOWER(status) = 'published'")
            ->where(function ($q) {
                $q->where('template', 'Tool')->orWhere('id', 'like', 'tool-%');
            })->max('updated_at') ?: $pageLastMod;

        $overseasLastMod = Page::whereRaw("LOWER(status) = 'published'")
            ->where(function ($q) {
                $q->where('template', 'Overseas')->orWhere('id', 'like', 'overseas-%');
            })->max('updated_at') ?: $pageLastMod;

        $insightLastMod = Page::where('id', '!=', 'core-insights')
            ->whereRaw("LOWER(status) = 'published'")
            ->where(function ($q) {
                $q->where('template', 'Insight')->orWhere('id', 'like', 'insight-%')->orWhere('id', 'like', 'ins-%');
            })->max('updated_at') ?: $pageLastMod;

        $sitemaps = [
            [
                'loc' => $siteUrl . '/sitemap/page-sitemap.xml',
                'lastmod' => $this->formatLastmod($pageLastMod),
            ],
            [
                'loc' => $siteUrl . '/sitemap/service-sitemap.xml',
                'lastmod' => $this->formatLastmod($serviceLastMod),
            ],
            [
                'loc' => $siteUrl . '/sitemap/tools-sitemap.xml',
                'lastmod' => $this->formatLastmod($toolLastMod),
            ],
            [
                'loc' => $siteUrl . '/sitemap/overseas-sitemap.xml',
                'lastmod' => $this->formatLastmod($overseasLastMod),
            ],
            [
                'loc' => $siteUrl . '/sitemap/insights-sitemap.xml',
                'lastmod' => $this->formatLastmod($insightLastMod),
            ],
        ];

        return response($this->buildXmlSitemapIndex($sitemaps), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Sub-Sitemap: Core, Custom Dynamic, and Legal Pages of FS Advisory
     */
    public function pageSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $pages = Page::all();

        $routes = [
            ['path' => '/', 'slug' => 'home', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['path' => '/about', 'slug' => 'about', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/advisory', 'slug' => 'advisory', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/opportunities', 'slug' => 'opportunities', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['path' => '/contact', 'slug' => 'contact', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        $urls = [];
        $seen = [];
        foreach ($routes as $r) {
            $pageModel = $pages->firstWhere('slug', $r['slug']);
            $loc = $siteUrl . ($r['path'] === '/' ? '/' : $r['path']);
            $seen[$loc] = true;
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $this->formatLastmod($pageModel?->updated_at),
                'changefreq' => $r['changefreq'],
                'priority' => $r['priority'],
            ];
        }

        // Append published custom dynamic pages created in CMS
        $excludeSlugs = [
            'home', 'about', 'advisory', 'opportunities', 'services', 'tools', 'overseas', 'insights',
            'market-insights', 'contact', 'kyc', 'kyc-form', 'thank-you',
            'privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy',
        ];
        $dynamicPages = Page::whereRaw("LOWER(status) = 'published'")
            ->where('is_fixed', false)
            ->whereNotIn('slug', $excludeSlugs)
            ->where(function ($q) {
                $q->where('template', 'Dynamic')
                    ->orWhere('template', 'Custom')
                    ->orWhereNull('template')
                    ->orWhereNotIn('template', ['Service', 'Tool', 'Overseas', 'Insight', 'Legal']);
            })
            ->where('id', 'not like', 'service-%')
            ->where('id', 'not like', 'svc-%')
            ->where('id', 'not like', 'tool-%')
            ->where('id', 'not like', 'overseas-%')
            ->where('id', 'not like', 'insight-%')
            ->where('id', 'not like', 'ins-%')
            ->get();

        foreach ($dynamicPages as $dp) {
            $cleanSlug = ltrim($dp->slug, '/');
            if ($cleanSlug === '') {
                continue;
            }
            $loc = $siteUrl . '/' . $cleanSlug;
            if (!isset($seen[$loc])) {
                $seen[$loc] = true;
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => $this->formatLastmod($dp->updated_at),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        // Append legal pages
        $legalSlugs = ['privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy'];
        foreach ($legalSlugs as $lp) {
            $pageModel = $pages->firstWhere('slug', $lp);
            $loc = $siteUrl . '/' . $lp;
            if (!isset($seen[$loc])) {
                $seen[$loc] = true;
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => $this->formatLastmod($pageModel?->updated_at),
                    'changefreq' => 'monthly',
                    'priority' => '0.3',
                ];
            }
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Sub-Sitemap: Real Estate Services (/services/{slug})
     */
    public function serviceSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $servicePages = Page::whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-services')
            ->where(function ($q) {
                $q->where('template', 'Service')
                    ->orWhere('id', 'like', 'service-%')
                    ->orWhere('id', 'like', 'svc-%');
            })
            ->get();

        $urls = [];
        $this->prependSitemapMainUrl($urls, $siteUrl, 'core-services', 'services', '/services');
        foreach ($servicePages as $svc) {
            $cleanSlug = preg_replace('#^services/#', '', ltrim($svc->slug, '/'));
            $urls[] = [
                'loc' => $siteUrl . '/services/' . $cleanSlug,
                'lastmod' => $this->formatLastmod($svc->updated_at),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Sub-Sitemap: Dynamic Tools (/tools/{slug})
     */
    public function toolSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $toolPages = Page::whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-tools')
            ->where(function ($q) {
                $q->where('template', 'Tool')
                    ->orWhere('id', 'like', 'tool-%');
            })
            ->get();

        $urls = [];
        $this->prependSitemapMainUrl($urls, $siteUrl, 'core-tools', 'tools', '/tools');
        foreach ($toolPages as $tool) {
            $cleanSlug = preg_replace('#^tools/#', '', ltrim($tool->slug, '/'));
            $urls[] = [
                'loc' => $siteUrl . '/tools/' . $cleanSlug,
                'lastmod' => $this->formatLastmod($tool->updated_at),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Sub-Sitemap: Dynamic Overseas Pages (/overseas/{slug})
     */
    public function overseasSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $overseasPages = Page::whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-overseas')
            ->where(function ($q) {
                $q->where('template', 'Overseas')
                    ->orWhere('id', 'like', 'overseas-%');
            })
            ->get();

        $urls = [];
        $this->prependSitemapMainUrl($urls, $siteUrl, 'core-overseas', 'overseas', '/overseas');
        foreach ($overseasPages as $ov) {
            $cleanSlug = preg_replace('#^overseas/#', '', ltrim($ov->slug, '/'));
            $urls[] = [
                'loc' => $siteUrl . '/overseas/' . $cleanSlug,
                'lastmod' => $this->formatLastmod($ov->updated_at),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Sub-Sitemap: Market Insights & Blog Articles (/insights/{slug})
     */
    public function insightSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $insightPages = Page::whereRaw("LOWER(status) = 'published'")
            ->where('id', '!=', 'core-insights')
            ->where(function ($q) {
                $q->where('template', 'Insight')
                    ->orWhere('id', 'like', 'insight-%')
                    ->orWhere('id', 'like', 'ins-%');
            })
            ->get();

        $urls = [];
        $this->prependSitemapMainUrl($urls, $siteUrl, 'core-insights', 'insights', '/insights');
        foreach ($insightPages as $ins) {
            $cleanSlug = preg_replace('#^insights/#', '', ltrim($ins->slug, '/'));
            $urls[] = [
                'loc' => $siteUrl . '/insights/' . $cleanSlug,
                'lastmod' => $this->formatLastmod($ins->updated_at),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Prepend a section main page (e.g. /services, /tools, /overseas, /insights) at the top of its sub-sitemap.
     */
    protected function prependSitemapMainUrl(array &$urls, string $siteUrl, string $pageId, string $slug, string $path): void
    {
        $mainPage = Page::where('id', $pageId)->orWhere('slug', $slug)->first();
        if (!$mainPage || strtolower((string) $mainPage->status) !== 'draft') {
            $urls[] = [
                'loc' => $siteUrl . $path,
                'lastmod' => $this->formatLastmod($mainPage?->updated_at),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }
    }

    /**
     * Sub-Sitemap: Custom Dynamic Pages Created in CMS (/{slug})
     */
    public function dynamicSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $excludeSlugs = [
            'home',
            'about',
            'advisory',
            'opportunities',
            'services',
            'insights',
            'market-insights',
            'contact',
            'kyc',
            'kyc-form',
            'thank-you',
            'privacy-policy',
            'terms-conditions',
            'disclaimer',
            'cookie-policy'
        ];

        $dynamicPages = Page::where('status', 'Published')
            ->where('is_fixed', false)
            ->whereNotIn('slug', $excludeSlugs)
            ->where(function ($q) {
                $q->where('template', 'Dynamic')
                    ->orWhere('template', 'Custom')
                    ->orWhereNull('template')
                    ->orWhereNotIn('template', ['Service', 'Insight', 'Legal']);
            })
            ->get();

        $urls = [];
        foreach ($dynamicPages as $dp) {
            $cleanSlug = ltrim($dp->slug, '/');
            $urls[] = [
                'loc' => $siteUrl . '/' . $cleanSlug,
                'lastmod' => $this->formatLastmod($dp->updated_at),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Sub-Sitemap: Legal & Compliance Pages
     */
    public function legalSitemap()
    {
        $siteUrl = $this->getSiteOrigin();
        $pages = Page::whereIn('slug', ['privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy'])->get();

        $legalSlugs = ['privacy-policy', 'terms-conditions', 'disclaimer', 'cookie-policy'];
        $urls = [];
        foreach ($legalSlugs as $lp) {
            $pageModel = $pages->firstWhere('slug', $lp);
            $urls[] = [
                'loc' => $siteUrl . '/' . $lp,
                'lastmod' => $this->formatLastmod($pageModel?->updated_at),
                'changefreq' => 'monthly',
                'priority' => '0.3',
            ];
        }

        return response($this->buildXmlUrlset($urls), 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=60');
    }

    /**
     * Generic Sub-Sitemap Dispatcher & Aliases
     */
    public function subSitemap(string $section)
    {
        return match ($section) {
            'page-sitemap', 'page', 'pages' => $this->pageSitemap(),
            'service-sitemap', 'service', 'services', 'project-sitemap', 'project', 'projects' => $this->serviceSitemap(),
            'tools-sitemap', 'tool-sitemap', 'tool', 'tools' => $this->toolSitemap(),
            'overseas-sitemap', 'overseas' => $this->overseasSitemap(),
            'insight-sitemap', 'insights-sitemap', 'insight', 'insights', 'blog-sitemap', 'blog', 'blogs' => $this->insightSitemap(),
            'dynamic-sitemap', 'dynamic' => $this->dynamicSitemap(),
            'legal-sitemap', 'legal' => $this->legalSitemap(),
            default => abort(404),
        };
    }

    /**
     * Store Consultation Inquiry (delegates to PublicConsultationController so DB + n8n webhook always run)
     */
    public function storeConsultation(Request $request)
    {
        return app(\App\Http\Controllers\Api\Public\PublicConsultationController::class)->store($request);
    }
}
