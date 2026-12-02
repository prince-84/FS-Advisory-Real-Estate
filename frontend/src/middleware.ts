import { NextResponse } from 'next/server';
import type { NextRequest } from 'next/server';

/**
 * Whitelisted production domains that MUST NOT be touched/blocked:
 * - api.fsadvisory.ae
 * - campaigns.fsadvisory.ae
 * - cms.fsadvisory.ae
 * - crm.fsadvisory.ae
 * - panel.fsadvisory.ae
 * - fsadvisory.ae / www.fsadvisory.ae
 */
const ALLOWED_DOMAINS = [
  'fsadvisory.ae',
  'www.fsadvisory.ae',
  'api.fsadvisory.ae',
  'campaigns.fsadvisory.ae',
  'cms.fsadvisory.ae',
  'crm.fsadvisory.ae',
  'panel.fsadvisory.ae',
];

export function middleware(request: NextRequest) {
  const host = (
    request.headers.get('x-forwarded-host') ||
    request.headers.get('host') ||
    ''
  ).toLowerCase();
  const { pathname, search } = request.nextUrl;

  // 1. Check if the request is hitting any unwanted/auto-created subdomain (e.g. mail.fsadvisory.ae, admin.fsadvisory.ae)
  const isUnwantedSubdomain =
    host.endsWith('fsadvisory.ae') && !ALLOWED_DOMAINS.includes(host);

  // If hitting an unwanted subdomain and requesting robots.txt, return strict Disallow
  if (isUnwantedSubdomain && pathname === '/robots.txt') {
    return new NextResponse('User-agent: *\nDisallow: /\n', {
      status: 200,
      headers: {
        'Content-Type': 'text/plain',
        'X-Robots-Tag': 'noindex, nofollow, noarchive, nosnippet',
      },
    });
  }

  // If hitting an unwanted subdomain on any page:
  // Redirect to canonical root domain https://fsadvisory.ae with X-Robots-Tag noindex
  if (isUnwantedSubdomain) {
    const canonicalTarget = `https://fsadvisory.ae${pathname === '/' ? '' : pathname}${search}`;
    const response = NextResponse.redirect(new URL(canonicalTarget), 301);
    response.headers.set(
      'X-Robots-Tag',
      'noindex, nofollow, noarchive, nosnippet'
    );
    return response;
  }

  // 2. Canonical www to non-www redirect to prevent duplicate URL indexing
  if (host === 'www.fsadvisory.ae') {
    const nonWwwUrl = new URL(`https://fsadvisory.ae${pathname}${search}`);
    return NextResponse.redirect(nonWwwUrl, 301);
  }

  // 3. For all other requests, pass through
  const response = NextResponse.next();
  return response;
}

export const config = {
  matcher: [
    /*
     * Match all request paths except:
     * - _next/static (static files)
     * - _next/image (image optimization files)
     * - favicon.ico, images, fonts etc.
     */
    '/((?!_next/static|_next/image|favicon.ico|.*\\.(?:svg|png|jpg|jpeg|gif|webp|ico)$).*)',
  ],
};
