<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockUnwantedSubdomainsIndexing
{
    /**
     * Whitelisted production server subdomains:
     * - api.fsadvisory.ae
     * - campaigns.fsadvisory.ae
     * - cms.fsadvisory.ae
     * - crm.fsadvisory.ae
     * - panel.fsadvisory.ae
     * Along with primary domain fsadvisory.ae and www.fsadvisory.ae
     */
    protected array $allowedDomains = [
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

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        // Check if host is a subdomain of fsadvisory.ae but not in the allowed list
        $isUnwantedSubdomain = str_ends_with($host, 'fsadvisory.ae')
            && !in_array($host, $this->allowedDomains, true);

        // Strict CMS indexing block (ensure CMS URLs never appear in Google Search Console)
        $isCmsDomain = str_starts_with($host, 'cms.') || str_starts_with($host, 'admin.');
        $isAdminPath = $request->is('admin') || $request->is('admin/*') || $request->is('login');

        // If it's an unwanted subdomain or CMS and crawler requests robots.txt, return strict disallow immediately
        if (($isUnwantedSubdomain || $isCmsDomain) && $request->is('robots.txt')) {
            return response("User-agent: *\nDisallow: /\n", 200, [
                'Content-Type' => 'text/plain',
                'X-Robots-Tag' => 'noindex, nofollow, noarchive, nosnippet',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        // If it's an unwanted subdomain or CMS and crawler requests sitemap.xml, return 404
        if (($isUnwantedSubdomain || $isCmsDomain) && $request->is('sitemap.xml')) {
            return response("Sitemap not available on this subdomain.\n", 404, [
                'Content-Type' => 'text/plain',
                'X-Robots-Tag' => 'noindex, nofollow, noarchive, nosnippet',
            ]);
        }

        // Redirect unwanted subdomains (e.g., mail.fsadvisory.ae, cpanel.fsadvisory.ae, etc.) to main site
        if ($isUnwantedSubdomain && $request->isMethodSafe()) {
            $targetUrl = 'https://fsadvisory.ae' . $request->getRequestUri();
            return redirect()->away($targetUrl, 301, [
                'X-Robots-Tag' => 'noindex, nofollow, noarchive, nosnippet',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }

        /** @var Response $response */
        $response = $next($request);

        $isGlobalIndexingOff = false;
        try {
            $indexingSetting = \App\Models\Setting::where('key', 'search_engine_indexing')->value('value');
            $isGlobalIndexingOff = !in_array($indexingSetting, ['1', 1, 'true', true], true);
        } catch (\Throwable $e) {
            // Fallback gracefully if database is not reachable
        }

        // Add X-Robots-Tag header to all responses on unwanted subdomains, CMS, admin paths, or if indexing is disabled
        // (Exclude sitemap.xml and sub-sitemaps on allowed domains so sitemap validators don't report X-Robots-Tag noindex)
        $isSitemapPath = $request->is('sitemap.xml') || $request->is('sitemap/*.xml');
        if ($isUnwantedSubdomain || $isCmsDomain || $isAdminPath || ($isGlobalIndexingOff && !$isSitemapPath)) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        }

        return $response;
    }
}
