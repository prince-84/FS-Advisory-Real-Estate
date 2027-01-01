# FS Real Estate Advisory Platform

A premium, luxury real estate advisory web platform built for **FS Real Estate Advisory** (`fsadvisory.ae`).

---

## Ã°Å¸Å’Â Live Production Domains & Ports Architecture

| Service | Public Domain | Server Port | PM2 Process Name | Technology |
|---|---|---|---|---|
| **Public Frontend** | `https://fsadvisory.ae` | `3007` | `fs-frontend` | Next.js 16 (Turbopack, Standalone) |
| **Admin CMS Portal** | `https://cms.fsadvisory.ae` | `3008` | `fs-cms` | Next.js 16 (Standalone) |
| **Backend API** | `https://panel.fsadvisory.ae` | Standard HTTPS / PHP-FPM | cPanel Apache | Laravel 11 / Passport OAuth2 |
| **API Endpoint** | `https://api.fsadvisory.ae` | Standard HTTPS | cPanel Apache | Active Production API |
| **Marketing Campaigns** | `https://campaigns.fsadvisory.ae` | Standard HTTPS | cPanel Apache | Active Campaign Portal |
| **CRM System** | `https://crm.fsadvisory.ae` | Standard HTTPS | cPanel Apache | Active Client CRM |

### Ã°Å¸â€ºÂ¡Ã¯Â¸Â Subdomain SEO & Google Search Console Protection
To prevent Google Search Console and web crawlers from indexing auto-created or default cPanel subdomains (such as `mail.fsadvisory.ae`, `admin.fsadvisory.ae`, `webmail.fsadvisory.ae`, `cpanel.fsadvisory.ae`, `whm.fsadvisory.ae`, etc.):
- **Whitelisted Active Server Subdomains (Untouched & Fully Allowed)**:
  - `fsadvisory.ae` & `www.fsadvisory.ae` (Primary Website)
  - `api.fsadvisory.ae`
  - `campaigns.fsadvisory.ae`
  - `cms.fsadvisory.ae`
  - `crm.fsadvisory.ae`
  - `panel.fsadvisory.ae`
- **Blocked Unwanted Subdomains (`mail.`, `admin.`, wildcard, etc.)**:
  - Automatically receive HTTP header `X-Robots-Tag: noindex, nofollow, noarchive, nosnippet` across Apache `.htaccess`, Next.js Middleware, and Laravel `BlockUnwantedSubdomainsIndexing` middleware.
  - Automatically serve strict Disallow on `/robots.txt` (`User-agent: *\nDisallow: /\n`).
  - Automatically output `<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">` in HTML head.
  - Returns 404 on `/sitemap.xml` so search engines never crawl or index sitemaps on non-primary subdomains.

---

## Ã°Å¸â€ºÂ Ã¯Â¸Â Project Stack & Tech Overview

- **Frontend**: Next.js 16 (App Router, Turbopack, TypeScript)
- **CMS**: Next.js 16 (App Router, TypeScript, TailwindCSS) minimalist light-theme CMS with full section/block builder, page manager, media library, and SEO controls.
- **Backend API**: Laravel 11 (PHP) with Laravel Passport OAuth2 authentication, MySQL database.
- **Styling**: TailwindCSS v4 with custom luxury design tokens.
- **UI Design System Standard**:
  - **Corner Radius**: All cards, containers, icon boxes, badges, banner boxes, and button wrappers strictly adhere to a **6px** (`rounded-[6px]`) corner radius standard.
  - **Content Container & Alignment Standard**: All primary sections strictly adhere to `max-w-[1440px] mx-auto px-8 sm:px-12 lg:px-16 xl:px-20`, ensuring stat banners, hero copy, and content sections (e.g. Who We Are, Opportunities) start flush on the exact same vertical grid boundary.
  - **Color Tokens**:
    - **Background**: `#F9F7F2` (Warm Cream), `#FFFFFF` (Pure White)
    - **Gold Accents**: `#BFA16A`, `#C5A47E`, `#B89562`
    - **Border Strokes**: `#E7E7E7`, `#E8E3DA`
    - **Primary Text**: `#1C1B1A`, `#171717`, `#343434`
    - **Muted Subtitles**: `#858585`
- **Typography System**: 
  - `Playfair Display`: Luxury headings, main section titles, card headings
  - `Cinzel`: Hero headlines, uppercase titles, card numbers
  - `Inter`: Taglines, links, subheadings, button copy, body text
  - `Poppins`: Card descriptions and feature details

---

Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ FS-Advisory-Unified/  # Complete Unified Full-Stack Laravel 12 + Blade + Tailwind (Zero Node/PM2 required)
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ app/              # FrontendController, Admin API Controllers, Models (Page, Setting, Consultation)
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ resources/views/  # 100% Server-Side Rendered Blade Templates (Home, About, Services, KYC, etc.)
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ routes/web.php    # SEO-friendly routes, dynamic robots.txt, dynamic sitemap.xml, catch-all CMS slug
Ã¢â€â€š   Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ public/           # Unified production assets (built Vite assets, logos, favicon.svg/ico)
Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ frontend/             # Next.js App Router Frontend (Port 3007)
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ src/
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ app/          # Core pages, dynamic [slug] route, layout, icon.svg, robots, sitemap
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ components/   # Modular UI sections (Hero, Services, Insights, Footer, etc.)
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ hooks/        # useCmsPage hook for dynamic CMS content fetching
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ middleware.ts # Reverse proxy host detection & canonical redirection
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ ecosystem.config.js # PM2 configuration for frontend
Ã¢â€â€š   Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ public/           # Static media assets, favicon.svg & images
Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ CMS/                  # Next.js CMS Dashboard UI (Port 3008)
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ src/
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ app/          # CMS App Router Pages & not-found handler
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ components/   # Block editor, TipTap, PageEditorView, MediaLibrary, etc.
Ã¢â€â€š   Ã¢â€â€š   Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ lib/api.ts    # Centralized authenticated API client
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ ecosystem.config.js # PM2 configuration for CMS
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ cms-standalone.zip# Pre-bundled standalone production distribution
Ã¢â€â€š   Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ public/           # Media & preview assets
Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ backend/              # Laravel Backend API (panel.fsadvisory.ae)
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ app/              # Controllers, Models, Passport OAuth2 config
Ã¢â€â€š   Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ database/         # Migrations and seeders
Ã¢â€â€š   Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ storage/          # OAuth keys (oauth-private.key, oauth-public.key)
Ã¢â€Å“Ã¢â€â‚¬Ã¢â€â‚¬ README.md             # Master platform documentation & deployment guide
Ã¢â€â€Ã¢â€â‚¬Ã¢â€â‚¬ AGENTS.md             # AI Agent rules & documentation maintenance instructions
```

---

## Ã¢Å¡â„¢Ã¯Â¸Â Server Deployment & PM2 Setup Guide

### 1. Frontend Deployment (`fsadvisory.ae` on Port 3007)

1. **Pre-bundled Standalone Distribution**:
   A complete standalone archive `frontend-standalone.zip` is generated in `frontend/`. It includes `server.js`, minimal standalone `node_modules`, static `.next` assets, `public` assets, and production environment variables pointing to `https://panel.fsadvisory.ae`.
2. **Server Extraction**:
   Upload `frontend-standalone.zip` to the frontend directory (`/home/irmg/fsadvisory.ae`) and extract it.
3. **PM2 Startup Command**:
   ```bash
   cd /home/irmg/fsadvisory.ae
   NEXT_PUBLIC_API_URL="https://panel.fsadvisory.ae" NEXT_PUBLIC_SITE_URL="https://fsadvisory.ae" PORT=3007 pm2 start server.js --name "fs-frontend"
   pm2 save
   ```
3. **cPanel `.htaccess` Reverse Proxy** (`/public_html/.htaccess`):
   ```apache
   Options -Indexes +FollowSymLinks
   DirectoryIndex disabled

   <IfModule mod_authz_core.c>
     Require all granted
   </IfModule>

   <IfModule mod_rewrite.c>
     RewriteEngine On
     RewriteBase /

     # 1. Force HTTPS
     RewriteCond %{HTTPS} off
     RewriteCond %{HTTP:X-Forwarded-Proto} !https
     RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]

     # 2. Prevent index.html rewrite to root
     RewriteRule ^index\.html$ / [R=301,L]

     # 3. Reverse Proxy to Next.js Frontend (Port 3007)
     RewriteRule ^(.*)$ http://d13021.fra1.stableserver.net:3007/$1 [P,L]
   </IfModule>
   ```

---

### 2. CMS Deployment (`cms.fsadvisory.ae` on Port 3008)

1. **Pre-bundled Distribution**:
   A complete standalone archive `cms-standalone.zip` is built in `CMS/`. It includes `server.js`, `node_modules`, static `.next` files, `public` assets, and production environment variables.
2. **Server Extraction**:
   Upload `cms-standalone.zip` to the CMS directory on the server (e.g. `/home/irmg/cms.fsadvisory.ae`) and extract it.
3. **PM2 Startup Command**:
   ```bash
   cd /home/irmg/cms.fsadvisory.ae
   PORT=3008 NEXT_PUBLIC_API_URL="https://panel.fsadvisory.ae" NEXT_PUBLIC_FRONTEND_URL="https://fsadvisory.ae" pm2 start server.js --name "fs-cms"
   pm2 save
   ```
4. **cPanel `.htaccess` Reverse Proxy** (CMS Subdomain Document Root):
   ```apache
   Options -Indexes +FollowSymLinks
   DirectoryIndex disabled

   <IfModule mod_authz_core.c>
     Require all granted
   </IfModule>

   <IfModule mod_rewrite.c>
     RewriteEngine On
     RewriteBase /

     # 1. Force HTTPS
     RewriteCond %{HTTPS} off
     RewriteCond %{HTTP:X-Forwarded-Proto} !https
     RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]

     # 2. Prevent index.html rewrite
     RewriteRule ^index\.html$ / [R=301,L]

     # 3. Reverse Proxy to Next.js CMS (Port 3008)
     RewriteRule ^(.*)$ http://d13021.fra1.stableserver.net:3008/$1 [P,L]
   </IfModule>
   ```

---

### 3. Backend API (`panel.fsadvisory.ae`)

1. **Laravel Passport Key Permissions**:
   Passport requires strict security permissions on encryption keys:
   ```bash
   chmod 600 /home/irmg/panel.fsadvisory.ae/storage/oauth-*.key
   ```
2. **Public API Settings**:
   The endpoint `https://panel.fsadvisory.ae/api/v1/public/settings` dynamically controls search engine indexing (`search_engine_indexing: "1"` = indexable, `"0"` = noindex).

---

### 4. SEO & Indexing Architecture

- **Real-Time Indexing Switch**:
  Controlled in CMS under **Settings > Public Website Indexing Control**.
  When enabled:
  - `robots.txt` outputs `Allow: /`
  - HTML `<head>` outputs `<meta name="robots" content="index, follow" />`
  - Canonical URL is dynamically injected from page slug / custom canonical.
- **Dynamic CMS Pages**:
  Any page created in CMS (e.g., `/ffffff`) is instantly rendered by Next.js App Router through `frontend/src/app/[slug]/page.tsx` with full SSR metadata and CMS styling.

---

## Ã°Å¸â€œâ€¹ Common PM2 Commands Reference

```bash
# Check running services
pm2 status

# View live logs
pm2 logs fs-frontend --lines 30
pm2 logs fs-cms --lines 30

# Restart service after env change
pm2 restart fs-frontend --update-env
pm2 restart fs-cms --update-env

# Persist processes across reboot
pm2 save
pm2 startup
```

---

## Ã°Å¸Å¡â‚¬ FS-Advisory-Unified (All-in-One Laravel 12 SSR Solution)

A complete, self-contained single-repository project combining **Frontend + Backend + Direct CMS Integration** into native Laravel 12 without requiring Node.js PM2 runtime daemons on cPanel.

### Key Advantages:
1. **100% Server-Side Rendered (SEO Pure)**: Blade templates deliver complete HTML instantly to search engine crawlers (Googlebot, Bingbot).
2. **Dynamic Indexing, SEO & Social Meta Tags**: `robots.txt` and `sitemap.xml` are evaluated on-the-fly in PHP directly from the `site_settings` table. `/sitemap.xml` serves a proper `<sitemapindex>` linking to `/sitemap/page-sitemap.xml` (core, custom CMS, and legal pages; `/kyc` and `/kyc-form` are excluded and permanently `noindex, nofollow` in both meta tags and `X-Robots-Tag`), `/sitemap/service-sitemap.xml` (published services), and `/sitemap/blog-sitemap.xml` (published blogs/insights, with `/sitemap/insight-sitemap.xml` alias), automatically reflecting any newly published page, service, or blog. `BlockUnwantedSubdomainsIndexing` keeps `X-Robots-Tag: noindex` active on website pages when global indexing is off while excluding `/sitemap.xml` and `/sitemap/*.xml` on allowed domains, and 301-redirects any non-whitelisted `*.fsadvisory.ae` subdomains (such as `mail.fsadvisory.ae`) to `https://fsadvisory.ae`. `resources/views/layouts/app.blade.php` renders the Google Search Console verification meta tag, complete Open Graph and Twitter Card tags with per-page image/type support from `FrontendController`, plus separate top-level `Organization` and `RealEstateAgent` JSON-LD blocks in `<head>` (using `chr(64)` for `@` keys to avoid Laravel Blade's `@context` directive collision). All website `<img>` tags derive clean filename-based `alt` attributes via `AppServiceProvider::imgAlt()`, and `BlockUnwantedSubdomainsIndexing` also auto-populates missing/empty `alt` attributes on any inline WYSIWYG `<img>` tags in public HTML responses. rich-text links across `.rich-text-content`, `.insight-rich-content`, `.service-rich-content`, and `.advisory-rich-content` are styled in `#9E7B3B` (hover `#7C5E28`) with underline in both `layouts/app.blade.php` and `resources/css/app.css`, and `partials/blog_cards_section.blade.php` dynamically queries the latest 3 published Insight/Blog articles from the database (`created_at DESC`) for the Home page. Pages with FAQs also emit valid `FAQPage` JSON-LD via `partials/page_faqs.blade.php` and `partials/global_sections/home-faqs.blade.php`. No Node fetch timeouts or reverse proxy mismatch.
3. **Native cPanel Compatibility**: Runs natively on standard Apache / LiteSpeed with PHP 8.2+ without needing custom port reverse proxies or SSH access for PM2.
4. **All Original Work Preserved**: Created cleanly in `FS-Advisory-Unified/` without touching `frontend/`, `CMS/`, or `backend/`.

### Local Run:
```bash
cd FS-Advisory-Unified
npm run build       # Already pre-built in public/build
php artisan serve   # Runs on http://localhost:8000
```

### Integrated Blade-based Admin CMS Portal (`/admin`):
The `FS-Advisory-Unified` solution includes a built-in luxury Admin CMS console, eliminating any need for a separate Node.js CMS daemon.

- **Access URL**: `http://localhost:8000/admin` (or `https://yourdomain.com/admin`)
- **Login URL**: `http://localhost:8000/admin/login`
- **Default Superadmin Credentials**:
  - **Email**: `admin@fsadvisory.ae`
  - **Password**: `admin123`

#### CMS Capabilities & Features:
1. **Executive Dashboard (`/admin`)**:
   - Modern Luxury Light UI/UX with warm cream tones (`#F8F6F2`), pure white cards, crisp borders (`#E8E4DC`), and gold accents (`#BFA16A`).
   - Proper responsive light sidebar with brand monogram crest, navigation modules, client pipeline badge, live website link, and user profile card.
   - Real-time KPI cards: Total Active Pages, Total Content Blocks, Client Consultations count, Architecture Indicator.
   - Quick action shortcuts to edit Services, Insights, Pages, and Leads.
   - Recent client leads table with direct status updates and quick page editor drawer.
2. **Dedicated Services Management (`/admin/services`)**:
   - Direct control over the live `/services` page without needing to navigate generic block lists.
   - Edit Services Hero headline, body paragraph, booking button label, secondary button label, and hero image path.
   - Edit 6 Disciplines section headline, subtitle, and inline button text.
   - Edit each of the 6 individual service offerings (number, title, description, and icon).
   - Direct button in top action bar to manage dynamic service detail pages.
3. **Dynamic Service Detail Pages CRUD (/admin/services/pages)**:
   - Complete standalone CRUD module for individual service landing pages accessible via /services/{slug}.
   - **Hero Showcase Section**: Custom hero headline, tagline/subtitle, lead body, primary/secondary CTA buttons, and dedicated **Local Machine Hero Image Upload** with instant live preview and auto-storage in public/uploads/hero/.
   - **In-Depth Content Editor**: Full **Summernote WYSIWYG Editor** supporting rich text formatting, headings, bullet points, blockquotes, tables, and inline image upload and resizing.
   - **SEO & Publication Controls**: Unique URL slug generation, publication status (Published / Draft), meta title, meta description, meta keywords, and auto-canonical URL.
   - **Dynamic Frontend Template (pages/service-detail.blade.php)**: High-end luxury layout featuring top hero banner with gradient blend, breadcrumb navigation, 2-column rich article content with sticky right sidebar (`serviceDetailSidebarForm` with `intl-tel-input` phone validation, Other Advisory Services links, and Direct WhatsApp card — matching `insight-detail.blade.php`, with `overflow-x: clip` on `<main>` in `layouts/app.blade.php` so `position: sticky` works on scroll), 3-slot Trust Pillars normalization, and empty-state guards for `Tool` detail pages so unpopulated Hero/Process/Coverage/Trust/Pillars/Banner/Content sections do not render hardcoded service defaults.
3. **Dedicated Insights & Articles Management (`/admin/insights` & `/admin/insights/pages`)**:
   - **Direct CMS Hub Control (`/admin/insights`)**: Control over the main `/insights` research library hero section and featured 4-cards grid (with `PageBlock` UUID auto-generation and `section_key`/`type`-safe block resolution in `AdminDashboardController` so updates to `/admin/insights` and `/admin/services` never fail on non-auto-incrementing string `id` primary keys).
   - **Dynamic Market Articles & Reports Management (`/admin/insights/pages`)**: Complete standalone CRUD architecture for creating and managing custom, in-depth market intelligence articles (`/insights/{slug}`) with luxury vertical tabs layout:
     - **Tab 1: Article Identity & URL**: Configure Article Title/Headline, Category / Sector (e.g., `MARKET OUTLOOK`, `INVESTMENT GUIDE`, `BUYER GUIDE`, `COMMUNITY SPOTLIGHT`), custom or auto-generated URL slug (`/insights/[slug]`), Publication Status (`Published` / `Draft`), Author / Contributor Desk, Read Time (e.g., `5 MIN READ`), and Published Date / Month.
     - **Tab 2: Hero Showcase Section**: Top luxury split banner with customizable Headline, Category Tagline / Badge, Executive Summary / Excerpt, CTA Buttons (Primary and Secondary with links), and **Dedicated Local Machine Hero Image Upload** with live thumbnail preview and automatic storage in `public/uploads/hero/`.
     - **Tab 3: In-Depth Content Editor**: Rich-text article editor powered by **Summernote WYSIWYG** with drag-and-drop inline image uploading (`public/uploads/pages/`), real-time image resizing handles, formatted tables, blockquotes, and lists.
     - **Tab 4: SEO & Metadata**: Meta Title, Meta Description, Meta Keywords, and automated canonical link routing.
   - **Dynamic Frontend Article Template (`pages/insight-detail.blade.php`)**: Luxury split hero banner with category badge, read time, publication date, executive author pill, and brand-consistent gold button hover effects, plus a **Sticky Fixed Consultation Inquiry Form** with `intl-tel-input` phone validation and direct WhatsApp hotlines that scrolls alongside the reader, accompanied by a **Recent Market Reports & Articles** widget.
   - **Dynamic Insights Grid (`pages/insights.blade.php`)**: Automatically loops through published dynamic articles with direct clickable links to `/insights/{slug}`, seamlessly preserving default luxury cards fallback.
4. **Pages Management (`/admin/pages` & `/admin/pages/{id}/edit`)**:
   - List and search all core pages (`core-home`, `core-about`, `core-services`, `core-contact`, `core-insights`, `core-advisory`, `core-opportunities`, legal pages) displaying standardized **Page Name**. (Market Insights tab removed and consolidated into unified Insights).
   - **Database Synchronization (`page_name`)**: Both the `pages` table (via dedicated `page_name` column) and the `page_blocks` table (via JSON content `page_name` and `title`) maintain synchronized `page_name` fields with full backward and forward compatibility for all database queries and frontend blade templates.
   - **Modern Vertical Tabs Section Editor**: Left sidebar displays vertical tabs for all individual page sections, followed by General & SEO as the Last Tab with display order badges and active status indicators.
   - Right panel displays only the active section being edited with clean plain-text fields for **Page Name** (frontend automatically fixes and styles `<h1>`), Tagline / Subtitle, CTA buttons, and **Summernote WYSIWYG Editor** for Description content:
       - **Inline Image Upload & Placement**: Users can drag & drop or upload images via file dialog into any paragraph. Uploaded images are asynchronously processed and saved to `public/uploads/pages/`.
       - **Interactive Image Resizing (Choti / Badi)**: Clickable images display 4 corner drag handles for custom scaling, as well as toolbar quick-sizing presets (`100%`, `50%`, `25%`, original size) and alignment (`Float Left`, `Float Right`, `Float None`). 
      - **Dedicated Statistics Counters**: For Statistics & Counter sections (e.g. `Home Key Statistics Bar`), a dedicated 4-Counter setup is provided with separate inputs for each metric's **Figure / Value** (e.g. `500+`, `AED 1.2B+`) and **Text / Label** (e.g. `Families Advised`, `Transaction Value`), eliminating raw HTML from descriptions.
      - **Dedicated Who We Are 3 Core Feature Pillars**: For the `Who We Are` section, a dedicated 3-card editor is provided to configure the 3 core feature highlights (Pillar #1, #2, and #3) with separate fields for **Pillar Title** (e.g. `Goal-Focused`, `Market Insight`, `Independent advice`) and **Pillar Text / Description** (e.g. `Solutions aligned with your vision`, `Data-driven analysis for decisions`, `Unbiased guidance protecting interests`), alongside the CTA Button Text and Link URL.
      - **Dedicated Featured Opportunities 3 Showcase Cards**: For the `Featured Opportunities` section, each of the 3 property cards is presented in its own dedicated, spacious full-width row with direct **Image File Upload** (multipart form handling with auto-storage in `public/uploads/opportunities/` and live browser preview before saving), plus fields for **Property Title** (e.g. `The Valley`), **Developer / Subtitle** (e.g. `By Emaar`), **Category / Badge Tag** (e.g. `FAMILY LIVING`, `LIFESTYLE`), **FS Score** (e.g. `92`, `89`), **Card Description**, and **Destination Link URL** (e.g. `/opportunities`), fully wired into the live frontend `home.blade.php` grid (generic WYSIWYG description removed from both admin editor and database).
       - **Dedicated About Page Our Values (4 Cards)**: Dedicated CMS section (`3. Our Values` / `AboutValuesSection`) with 4-card editor for Core Values (Card Title, Card Description, and Brand Icon: Client First, Integrity, Excellence, Long-Term Thinking) dynamically rendered in `about.blade.php`.
       - **Dedicated About Page Our Markets (3 Cards with Image Upload)**: Separated into its own standalone CMS section (`4. Our Markets` / `AboutMarketsSection`) featuring 3 Global Market showcase cards (Dubai, Karachi, Miami). Includes direct **Image File Upload** (multipart form handling with automatic storage in `public/uploads/markets/` and live browser preview before saving) and City/Country name fields, fully dynamic in the live `about.blade.php` frontend grid.
       - **Dedicated Advisory Page Sections (`core-advisory`)**: `AdminDashboardController::editPage()` automatically ensures the 5 dedicated Advisory CMS blocks (`AdvisoryProcessSection`, `AdvisoryCoverageSection`, `AdvisoryTrustSection`, `AdvisoryPillarsSection`, `AdvisoryBannerSection`) exist on `core-advisory` (and hides legacy `advisory-framework` / `advisory-clients`), wired to all 8 sections in `pages/advisory.blade.php`.
       - **Dedicated Tools Page Sections (`core-tools` / `/tools`)**: `AdminDashboardController::editPage()` automatically ensures `ServicesStepsSection`, `ServicesDisciplinesSection`, and `FullContentSection` exist on the Tools page (matching `ToolsMainPageSeeder`), and both `FrontendController::tools()` and `ToolsMainPageSeeder` check by `id = 'core-tools'` OR `slug = 'tools'` so existing custom Tools pages never hit a `pages_slug_unique` duplicate error.
        - **Dedicated Advisory Page 5-Step Framework Cards**: For `2. Five-Step Advisory Framework` (`AdvisoryFrameworkSection`), a dedicated 5-card editor provides fields for **Step Badge** (`01` to `05`), **Step Title** (`Understand`, `Analyses`, `Curate`, `Advise`, `Support`), **Step Icon Preview & Upload** (with automatic storage in `public/uploads/advisory/`), and **Step Description**, fully integrated and rendered dynamically in the live `advisory.blade.php` framework process container.
       - **Dedicated Advisory Page Who We Work With Cards**: For 3. Who We Work With (WhoWeWorkWithSection), a dedicated 3-card editor is provided with **Client Title**, **Icon Preview & Upload**, and **Description** (Families, Investors, Global Clients) wired into dvisory.blade.php. (Unused Strategy Call-to-Action Banner and Our Areas of Advisory sections have been removed from the database and templates to keep the Advisory page focused and clean).
       - **Universal Hero & Primary Showcase Image Upload (All Pages)**: For the Hero section of every page (core-advisory, core-home, core-about, core-services, core-opportunities, core-insights), a dedicated **Hero Background & Showcase Image** card is built directly into the page editor (/admin/pages/{id}/edit):
         - **Local Machine Upload**: Select any image (JPG, PNG, WEBP, AVIF up to 12MB) directly from your computer via file dialog.
         - **Instant Live Preview**: Uses browser FileReader API to instantly preview chosen images in the thumbnail box before saving.
         - **Automatic Storage & Database Sync**: Uploaded files are automatically processed and stored in public/uploads/hero/ with sanitized timestamped filenames. Automatically updates both $content['image'] and $content['images'][0]['url'] in the MySQL database.
         - **Manual Path / External URL Fallback**: Option to manually specify relative asset paths (e.g., /advisoryhero.png) or external CDN URLs (https://...).
         - **Universal Frontend Support**: All frontend blade templates (dvisory.blade.php, home.blade.php, bout.blade.php, services.blade.php, opportunities.blade.php, insights.blade.php, market-insights.blade.php) seamlessly render uploaded hero images while preserving clean relative asset fallbacks.
   - Page-level SEO metadata management: **Page Name**, Meta Title, Meta Description, Meta Keywords, and **Published / Draft** status dropdown in the top action bar (`admin/pages/edit.blade.php`) respected by `/tools` and dynamic page routes.
    - **Pages Table Actions & Delete Control (`/admin/pages`)**: The Pages table provides quick **Preview**, **Edit Blocks**, and **Delete** actions. Dynamic and custom-created pages can be permanently deleted with instant confirmation and cascading block cleanup. Core fixed pages (`core-home`, `core-about`, etc.) display a protected/disabled indicator and cannot be deleted, safeguarding critical website routing. (Canonical URLs are automatically generated for each page dynamically based on active domain and slug).
    - **Dynamic Page Creation with Dedicated Luxury Hero (`/admin/pages/create`)**:
      - Create custom landing and marketing pages directly through the CMS with auto-slug generation, Draft / Published status control, integrated visual Global Sections selector, and full SEO metadata customization rendered dynamically via `pages/dynamic.blade.php`.
      - **Automatic Dedicated Hero Section**: Every newly created dynamic page automatically generates a dedicated **HeroSection** (Order #1) with default showcase image `/servicehero.png`, full viewport height (`min-h-[85vh]`), right-side image container with gradient blend and drop-shadow arrow, Cinzel serif headline, gold uppercase subtitle, descriptive body text, and dual luxury CTA buttons (`BOOK STRATEGY SESSION` with Strategy Session modal integration and `EXPLORE OPPORTUNITIES`).
      - **Hero & FAQs Only by Default**: Newly created dynamic pages automatically generate only **HeroSection** (Order #1) and **FaqSection** (Order #2), while additional sections are added manually via Global Sections (which render above FAQs on `pages/dynamic.blade.php` and `pages/service-detail.blade.php`; Global Section editor popup sized cleanly to `max-width: 560px; max-height: 70vh`).
5. **Client Reviews Management (`/admin/reviews`)**:
   - Dedicated standalone CRUD module linked directly from the Admin Sidebar (separated from Home Page tabs for cleaner editing).
   - Manage all client testimonials displayed on the live homepage carousel.
   - Fields: Client Name, Role/Designation (e.g., `Verified Client`), Rating (1 to 5 Stars dropdown), Review Text / Testimonial, Sort Order, Active Status toggle.
   - Client Avatar image upload with file dialog, live image preview, and automatic storage in `public/uploads/reviews/` (with automatic fallback to UI-Avatars initials).
6. **Buyer Guide FAQs Management (`/admin/faqs`)**:
   - Dedicated standalone CRUD module linked directly from the Admin Sidebar.
   - Manage all frequently asked questions and buyer guides displayed on the live homepage 2-column accordion section.
   - Fields: Question, Category (e.g., `Off-Plan`, `Payment Plans`, `Residency Visa`, `Legal & Escrow`), Sort Order, Active Status toggle, and Full Rich-Text Answer via Summernote WYSIWYG editor.
   - Fully dynamic rendering on `pages/home.blade.php` split evenly across left and right columns with interactive accordion toggle JavaScript.
7. **Client Consultations & Leads Manager (`/admin/consultations`)**:
   - Real-time pipeline of inquiries submitted through Contact Us and Book Strategy Session forms.
   - View client name, email, phone, advisory type/subject, and detailed inquiry message.
   - Quick status workflow toggle (`Pending`, `Contacted`, `Qualified`, `Closed`) with instant database update.
   - **n8n CRM Webhook Integration**: All website lead forms (`bookingModalForm`, `contactPageForm`, `serviceDetailSidebarForm`, `insightDetailSidebarForm`, plus the right-side Hero transparent lead form `partials/hero_lead_form.blade.php` on `/advisory`, `/opportunities`, and `/services`) route through `PublicConsultationController::store` (`/api/v1/public/consultations` and `/consultation-booking`), saving to `consultations` and dispatching the 13-field JSON payload (`name`, `phone`, `email`, `source`, `sub_source`, `utm_campaign`, `campaign_url`, `project`, `developer`, `community`, `property_type`, `key_requirement`, `activity_description`) to `CRM_WEBHOOK_URL` using Header Auth (`CRM_WEBHOOK_HEADER_NAME` / `CRM_WEBHOOK_TOKEN` in `.env` via `config/services.php`), with `source` set to `"Website"`, `sub_source` set to `"FS Real Estate Advisory AE"`, and automatic redirect to `/thank-you` (`pages/thank-you.blade.php`) upon submission. Any extra form fields besides `name`, `email`, and `phone` are automatically joined with ` | ` into `key_requirement`.
8. **Dynamic Service Pages Management (`/admin/services/pages`)**:
   - Complete CRUD management for individual service landing pages (`/services/{slug}`) seamlessly unified under the **Services** admin sidebar menu.
   - **Modern Vertical Tabs Section Editor**:
     - **Tab 1: Service Identity & URL**: Configure Service Name/Title, custom or auto-generated URL slug (`/services/[slug]`), Publication Status (`Published` / `Draft`), and Author.
     - **Tab 2: Hero Showcase Section**: Top luxury split banner with customizable Headline, Subtitle/Tagline, Lead Description, CTA Buttons (Primary and Secondary with links), and **Dedicated Local Machine Hero Image Upload** with live thumbnail preview and automatic storage in `public/uploads/hero/`.
     - **Tab 3: In-Depth Content Editor**: Rich-text article editor powered by **Summernote WYSIWYG** with drag-and-drop inline image uploading (`public/uploads/pages/`), real-time image resizing handles, formatted tables, blockquotes, and lists.
     - **Tab 4: SEO & Metadata**: Meta Title, Meta Description, Meta Keywords, and automated canonical link routing.
   - Includes seamless Next/Previous section step navigation, persistent top action bar, and single-click simultaneous database synchronization.
   - **Frontend Service Detail Template (/services/{slug})**: Features luxury split hero banner with brand-consistent gold button hover effects (hover:bg-[#BFA16A] hover:text-white with elevation) and a **Sticky Fixed Consultation Inquiry Form** on the right side that travels alongside reader scrolling with direct AJAX database submission and instant WhatsApp/phone hotlines.
9. **Global Sections Library (`/admin/global-sections`)**:
   - **Dedicated Standalone CRUD Module**: Manage reusable fixed website sections with screenshot previews and dynamic inclusion in page builders.
   - **Fields**: Streamlined, intuitive form with **Section Name / Title** (e.g. Counter, Who We Are, Reviews, FAQs, Values, Markets) and **Section Screenshot / Image Upload** with live preview frame. (Component dropdown eliminated; the system automatically resolves and links the matching Blade component behind the scenes based on name/key).
   - **Streamlined Visual Global Section Upload**: 
     - Only requires entering the section title and uploading a visual screenshot for the CMS card selector.
     - Live bounded card thumbnail preview frame (`max-height: 200px`) that prevents overflow or column squashing, with no default fallback placeholder images.
     - Built-in full-resolution lightbox zoom modal in the library index.
   - **Visual Selector & Position (Order) Manager in Dynamic Page Builders**: 
     - Integrated across **Pages** (`/admin/pages/...`), **Services** (`/admin/services/pages/...`), and **Insights** (`/admin/insights/pages/...`):
     - **Live Sequence & Position Manager**: Displays included sections with sequence numbers (`#1`, `#2`, `#3`, ...), preview thumbnails, titles, and live **Move Up (Ã¢â€ â€˜)** / **Move Down (Ã¢â€ â€œ)** position adjustment controls and **Remove (Ã¢Å“â€¢)** buttons.
     - **Available Library Grid**: Interactive cards displaying section screenshots and titles with dynamic `+ Add to Page` / `Remove from Page` buttons.
     - Form submissions dynamically serialize `global_sections[]` preserving the exact custom position order set by the user.
   - **Dynamic Frontend Component Dispatcher (`partials/global_sections/render.blade.php`)**: 
     - Dynamically renders all selected global sections in the exact user-defined sequence across all dynamic pages (`/`, `/about`, `/advisory`, `/opportunities`, `/services`, `/contact`, `/services/{slug}`, and `/insights/{slug}`).
     - **Modular Component-Based Architecture**: Every major section across the 6 core pages is structured as a dedicated, standalone Blade component in `resources/views/partials/global_sections/`:
       - **Home**: `home-hero`, `home-stats`, `home-whoweare`, `home-opportunities`, `home-offplan`, `home-reviews`, `home-faqs`
       - **About**: `about-hero`, `about-stats`, `about-values`, `about-markets`
       - **Advisory**: `advisory-hero`, `advisory-framework`, `advisory-whoweworkwith`
       - **Services**: `services-hero`, `services-disciplines`, `consultation-banner`
       - **Opportunities**: `opportunities-hero`, `opportunities-categories`, `opportunities-platform`, `opportunities-features`
       - **Insights**: `insights-hero`, `insights-cards` (Clean luxury 4-card grid matching the core Insights template with 225px top image frame, white card container, gold category pill, 2-line Cinzel title, and 'Read Full Report' link)
     - **100% Real Interactive Blade Components**: Renders full responsive HTML/Blade components (interactive buttons with Strategy Session modals, WhatsApp hotlines, live accordions, dynamic review cards, market city cards, property opportunity cards, laptop mockups, and statistics counter boxes). Raw image screenshots are never dumped onto the live page.
     - Includes an **Intelligent Component Resolver** that automatically maps custom names or keys (e.g. `hero`, `counter`, `stat`, `who`, `opportunit`, `explore`, `review`, `faq`, `banner`, `advisory`, `framework`, `market`, `discipline`, `value`, `client`, `offplan`, `insight`, `platform`) to their matching live website components.
10. **Global Site Settings (`/admin/settings`)**:
   - **International Phone Input System (intl-tel-input)**: Integrated across all public consultation and KYC forms (Strategy Session Modal, Contact page, Service Detail sticky sidebar, KYC Form). Features country flag dropdown with instant country search, default UAE (+971) pre-selection, live country-specific phone number validation, formatted placeholders, and full E.164 international format database synchronization.
   - Company branding: Company Name, Tagline, Primary Website URL.
   - Contact & Operations: Support Email, Primary Phone, WhatsApp Hotline, Operating Hours, Physical Office Address.
   - Social Media Channels: LinkedIn, Instagram, Facebook, TikTok, Twitter/X, YouTube.
   - SEO & Crawling: Toggle Search Engine Indexing (`index, follow` vs `noindex, nofollow` for staging environments).
11. **Canonical URLs & Search Engine Optimization Framework**:
   - **Automated Canonical Tag Generation**: Every page automatically renders a standardized, SEO-compliant canonical tag (`<link rel="canonical" href="...">`), synchronized with OpenGraph (`og:url`) and Twitter cards (`twitter:url`).
   - **Dynamic Route & Path Normalization**: Automatically strips query strings, pagination noise, and tracking parameters (`?utm_*`, `?ref=*`) to preserve full link equity and prevent duplicate content penalties.
   - **Environment-Aware Resolution**: Automatically renders `https://fsadvisory.ae/{current-path}` when running on production hosts, and uses clean local URLs during development.
   - **CMS Database Synchronization**: Sanitizes database-stored canonical paths during creation and editing in CMS across Pages, Services, and Insights modules, eliminating stale development port references (`:8000`, `:8001`).
   - **Modular Multi-Sitemap Architecture (/sitemap.xml)**:
     - Root /sitemap.xml serves a multi-sitemap index (<urlset> with <url><loc>...</loc><lastmod>...</lastmod></url>) linking to dedicated module sitemaps tailored strictly for the FS Advisory platform:
       1. /sitemap/page-sitemap.xml: Fixed Core Pages (/, /about, /advisory, /opportunities, /services, /insights, /contact, /kyc).
       2. /sitemap/service-sitemap.xml: Published Real Estate Services (/services/{slug}).
       3. /sitemap/insight-sitemap.xml: Published Market Insight Articles (/insights/{slug}) (also aliased via /sitemap/blog-sitemap.xml).
       4. /sitemap/dynamic-sitemap.xml: Custom dynamic CMS pages created under root (/{slug}).
       5. /sitemap/legal-sitemap.xml: Compliance & Legal pages (/privacy-policy, /terms-conditions, /disclaimer, /cookie-policy).
     - Dummy or unrelated portal sitemaps (e.g. project, city, rea) are omitted so only valid project modules are crawled.
     - **Database-Driven Timestamps**: Every sub-sitemap and index entry computes <lastmod> dynamically from the latest updated_at timestamps of active database records in ISO 8601 UTC format (Y-m-d\TH:i:s.u\Z).
   - **CMS & Admin Google Search Console (GSC) Defense**:
     - **Strict CMS URL Blocking**: Ensures `cms.fsadvisory.ae`, `/admin/`, and `/admin` never appear in Google Search Console results.
     - **Dynamic Robots Configuration**:
       - `cms.fsadvisory.ae/robots.txt` automatically responds with `User-agent: * \n Disallow: /` and HTTP header `X-Robots-Tag: noindex, nofollow, noarchive, nosnippet`.
       - Main `fsadvisory.ae/robots.txt` explicitly disallows `/admin/`, `/admin`, `/api/`, `/kyc-form`, `/thank-you` while pointing search engines to `https://fsadvisory.ae/sitemap.xml`.
     - **HTML Meta Tags**: Both Blade Admin console (`admin/layout.blade.php`, `admin/login.blade.php`) and standalone Next.js CMS (`CMS/src/app/layout.tsx`, `robots.ts`) enforce `<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">`.
     - **Subdomain Protection**: All unwanted server subdomains (`mail.fsadvisory.ae`, `admin.fsadvisory.ae`, `cpanel.fsadvisory.ae`, etc.) are actively blocked with `X-Robots-Tag: noindex`.
     - **Whitelisted Active Server Subdomains**: `fsadvisory.ae`, `www.fsadvisory.ae`, `api.fsadvisory.ae`, `campaigns.fsadvisory.ae`, `cms.fsadvisory.ae`, `crm.fsadvisory.ae`, `panel.fsadvisory.ae`.

### Production Deployment to cPanel / Apache:
1. Point your domain or subdomain Document Root to `FS-Advisory-Unified/public`.
2. Configure `.env` with your production MySQL database credentials.
3. Run migrations & seeders:
   ```bash
   php artisan migrate --force
   ```
4. All frontend routes (`/`, `/about`, `/advisory`, `/opportunities`, `/services`, `/insights`, `/contact`, `/kyc`, `/robots.txt`, `/sitemap.xml`) and administrative CMS routes (`/admin`, `/admin/pages`, `/admin/services`, `/admin/insights`, `/admin/reviews`, `/admin/faqs`, `/admin/consultations`, `/admin/settings`) are ready for immediate use.

### CMS Text Editor Bullets & Lists Architecture:
- **Issue**: Tailwind CSS v4 Preflight resets all list styles (`list-style: none; margin: 0; padding: 0`), preventing bullet dots and numbers from displaying inside the Summernote WYSIWYG editor and public rich-text blocks.
- **Solution**: Integrated explicit CSS overrides for `.note-editable ul`, `.note-editable ol`, `.note-editable li` in `admin/layout.blade.php`, `admin/pages/edit.blade.php`, `admin/services/pages/form.blade.php`, `admin/insights/pages/form.blade.php`, and `.rich-text-content` in `resources/css/app.css` and compiled assets. Unordered lists, ordered lists, and nested lists now render full bullet points, numbers, and proper indentation.

### Universal Full Content Tab Across All Pages:
- **Feature**: Added a dedicated **Full Content** tab in the CMS page editor (`admin.pages.edit`) for all pages (`About`, `Advisory`, `Opportunities`, `Services`, `Insights`, `Contact`, `KYC`, and custom dynamic pages), providing an in-depth Summernote WYSIWYG text editor with full formatting and image upload capabilities.
- **Frontend Integration**: Connected via `resources/views/partials/full_content.blade.php` across all live page templates (`about.blade.php`, `advisory.blade.php`, `opportunities.blade.php`, `services.blade.php`, `insights.blade.php`, `contact.blade.php`, `kyc.blade.php`, `dynamic.blade.php`), with visibility controls and `.rich-text-content` luxury styling.

### Per-Page FAQs Tab & Dynamic CRUD (Sidebar FAQ Removed):
- **Feature**: Standalone "Buyer FAQs" menu item permanently removed from the admin sidebar navigation (`resources/views/admin/layout.blade.php`). FAQs are now managed exclusively on a per-page basis inside every page's edit screen:
  - **Core & Dynamic Pages (`admin.pages.edit`)**: All fixed pages (`Home`, `About`, `Advisory`, `Opportunities`, `Services`, `Insights`, `Contact`, `KYC`) and newly created dynamic pages feature an **FAQs** tab in the vertical tabs sidebar with complete CRUD capabilities.
  - **Dynamic Service Pages (`admin.services.pages.edit`)**: Tab 4 allows creating and editing service-specific FAQ questions and answers with section heading, subtitle, and visibility switch.
  - **Dynamic Insight Pages (`admin.insights.pages.edit`)**: Tab 4 provides article-specific FAQ question and answer authoring with full CRUD.
- **Repeater Functionality**: Dynamic JavaScript repeater enables administrators to add new FAQ items, edit questions/answers, delete unwanted items with automatic re-indexing, and toggle section visibility.
- **Frontend Luxury Accordion Partial**: Centralized at `resources/views/partials/page_faqs.blade.php` with luxury gold accent design, collapsible +/- toggle interactions, responsive multi-column layout, and automatic Schema.org `FAQPage` JSON-LD structured data. Integrated across all live frontend page views (`home.blade.php`, `about.blade.php`, `advisory.blade.php`, `opportunities.blade.php`, `services.blade.php`, `insights.blade.php`, `contact.blade.php`, `kyc.blade.php`, `service-detail.blade.php`, `insight-detail.blade.php`, and `dynamic.blade.php`).

### Dynamic Page Content Consolidation & Single FAQ Guarantee:
- **Automatic Content Block Deduplication**: In `AdminDashboardController` (`storePage` and `editPage`), custom dynamic pages are automatically safeguarded against duplicate content sections (`ServiceContentSection` vs `FullContentSection`). When an existing page is edited, duplicate content blocks are intelligently consolidated and merged into a single `FullContentSection` with rich WYSIWYG editor capabilities.
- **Single FAQ Render Architecture**: `resources/views/pages/dynamic.blade.php` dynamically filters out FAQ and Hero blocks from the raw body card loop (`$displayBlocks`). FAQs strictly render once via the luxury accordion partial (`partials.page_faqs`), preventing duplicate raw card renderings.

### Global Section Architecture & In-Place Selector Editor (Sidebar Removed):
- **Sidebar Navigation Removal**: The standalone "Global Sections" link has been permanently removed from the CMS sidebar navigation (`resources/views/admin/layout.blade.php`), keeping the primary navigation focused solely on Dashboard Overview, Pages, Services, Insights & Articles, Reviews, and Site Settings.
- **Unified Global Sections Tab Across All Pages**: In all Pages (`admin.pages.edit`), Services (`admin.services.pages.form`), and Insights (`admin.insights.pages.form`) — both fixed and custom dynamic pages — all available global sections load inside the integrated **Global Sections** tab (`resources/views/admin/global_sections/selector_tab.blade.php`).
- **In-Place Modal Drawer Editing**:
  - Every global section card in the selector grid and every added section in the ordered list features a dedicated **Edit** button.
  - Clicking **Edit** opens an AJAX modal drawer (`/admin/global-sections/{id}/modal-form`) without leaving the current page editor.
  - Administrators can modify section identity (title, category, active status), copy & descriptions with full Summernote WYSIWYG support, CTA buttons (primary & secondary labels and URLs), dynamic repeater rows (counters, metrics, cards, pillars, framework steps), and screenshot thumbnail images with live preview.
  - Submissions are handled via asynchronous AJAX (`POST /admin/global-sections/{id}` with `X-Requested-With: XMLHttpRequest`), returning a JSON response that immediately synchronizes titles, cards, and ordering in the parent selector UI, accompanied by a floating luxury toast notification.
  - Changes are applied globally across all pages utilizing the section without page reload or form conflicts.

### Dynamic Core Feature Pillars CRUD (Who We Are Block):
- **Dynamic Multi-Pillar Support**: In the CMS Page Editor (`admin.pages.edit`) under the **Who We Are** section block, the hard-coded 3-pillar limitation has been replaced with a fully dynamic repeater.
- **Add / Remove Functionality**: Administrators can click **+ Add Pillar** to append new pillar cards with auto-incremented counters (`Pillar #N`), customize the Title and Description, or click **Delete** on any card to remove it with automatic index re-ordering and live count badge updates.
- **Responsive Layout**: Both the live page template (`pages/home.blade.php`) and the global section component (`partials/global_sections/home-whoweare.blade.php`) dynamically adapt their grid columns (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`) to render any number of pillars cleanly across desktop, tablet, and mobile devices without text truncation.

### Dynamic Service Disciplines Cards CRUD (Services Page):
- **Dynamic Multi-Card Support**: In the CMS Page Editor (`admin.pages.edit`) under the **Services Disciplines** block on the Services page (`core-services`), administrators now have full dynamic CRUD control over service cards (`01 Property Advisory`, `02 Property Management`, etc.).
- **Add / Remove / Re-order**: Administrators can click **+ Add Service Card** to append new disciplines with auto-incremented number badges (`01`, `02`, ..., `07`, `08`), customize the badge, title, description, and target URL, or click **Delete** on any card with instant re-numbering.
- **Callout Banner Controls**: Built-in inputs to edit the consultation strategy banner below the cards (`bannerTitle`, `bannerBody`, `bannerButtonText`).
- **Responsive Grid**: The frontend template (`pages/services.blade.php`) and global component (`partials/global_sections/services-disciplines.blade.php`) render any number of cards cleanly inside a 3-column responsive grid with luxury gold hover borders, Cinzel numbering, and SVG icons.

### WYSIWYG Editor Form Synchronization & Empty Content Deletion Guarantee:
- **Issue**: When clearing or deleting text from the Summernote WYSIWYG editor and clicking "Save Changes", browsers do not automatically trigger a `blur` event on the contenteditable DOM element before the form submit event gathers form field values. As a result, the underlying hidden `<textarea>` retained the old pre-cleared HTML, causing deleted text to stubbornly persist after saving. Furthermore, Summernote left empty markup placeholders (`<p><br></p>`) that Eloquent/PHP treated as non-empty.
- **Solution**:
  1. **Global Form Sync Handler (`admin/layout.blade.php`)**: Intercepts all form submissions and submit button clicks across the entire admin panel. Deactivates codeview mode if active, extracts Summernote's latest code, checks whether the content is empty or contains only empty tags without media (`<img>`, `<video>`, `<iframe>`, `<svg>`), and explicitly sets the textarea's value to an empty string `""` (or the sanitized HTML).
  2. **Per-Form Real-Time Callbacks**: `onChange` callbacks added across `admin/pages/edit.blade.php`, `admin/pages/create.blade.php`, `admin/services/pages/form.blade.php`, `admin/insights/pages/form.blade.php`, and `admin/global_sections/form.blade.php` to immediately sync DOM state as users type or delete.
  3. **Backend Middleware & Null Handling (`array_key_exists`)**: Laravel's default `ConvertEmptyStringsToNull` middleware transforms submitted empty strings (`""`) into `null`. PHP's `isset($data['body'])` evaluates to `false` for `null` values, which was silently skipping the update logic and leaving the old database content untouched. Replaced `isset()` with `array_key_exists()` across `AdminDashboardController` so cleared fields are recognized, sanitized to `""`, and persisted to MySQL.

### Deduplication of Hero Primary & Secondary CTA Buttons in Page Editor:
- **Issue**: In CMS > Pages (`admin.pages.edit`), editing any Hero section block (such as on the Advisory, Home, or Services pages) caused the Primary CTA and Secondary Button configuration inputs to appear twice: once inside the dedicated "Hero Background & Showcase Image" card, and again below the description WYSIWYG editor. This created visual clutter and potential field collision during form submission.
- **Solution**: Updated `resources/views/admin/pages/edit.blade.php` to condition the bottom button fields with `@if(!$isFaqBlock && !$isHeroBlock)`. Hero blocks now manage both Primary and Secondary CTA button text and URLs exclusively within the unified Hero Card configuration panel, while non-hero content sections retain their standard bottom CTA controls.

### Advisory Framework CMS Layout Refinement (Editor Removed & 2-Columns Grid):
- **Issue**: In CMS > Pages > Advisory page (`/advisory`), the "Five-Step Advisory Framework" section block (`#2`) displayed an unneeded Summernote WYSIWYG editor above the process cards. In addition, the 5 process step cards were compressed into a single 5-column row on wider displays (`xl:grid-cols-5`), making the input fields narrow and difficult to edit.
- **Solution**:
  1. **WYSIWYG Editor Removed**: Updated condition in `resources/views/admin/pages/edit.blade.php` to exclude `$isAdvisoryFrameworkBlock` (`@if(!... && !$isAdvisoryFrameworkBlock)`), cleanly eliminating the redundant description editor from this tab.
  2. **2-Cards Per Row Layout**: Converted the grid layout to a clean 2-column format (`grid-cols-1 md:grid-cols-2 gap-5`), giving each step card ample space.
  3. **Refined Step Card UI**: Reorganized each step card with a horizontal icon preview and upload bar, side-by-side Step Badge (`01`) and Step Title inputs, and spacious description textarea with luxury `#FAF8F5` accents.

### Who We Work With Section Layout Refinement (Editor, Buttons & Subtitle Removed):
- **Issue**: In CMS > Pages > Advisory page (`/advisory`), the "Who We Work With" section block (`#3`) displayed an unneeded Summernote WYSIWYG editor, Tagline/Subtitle input, and bottom CTA button inputs above and below the 3 Client Focus Cards, even though the frontend layout renders solely the Heading and 3 cards.
- **Solution**: Updated `resources/views/admin/pages/edit.blade.php` to exclude `$isWhoWeWorkWithBlock` (and `$isAdvisoryFrameworkBlock`) from the Tagline/Subtitle row, the WYSIWYG editor condition, and the bottom CTA button container. The tab now cleanly focuses on the section Heading and the 3 dedicated Client Focus Cards with icon preview, file upload, title, and description inputs.

### Opportunities Hero WYSIWYG Editor & Frontend Rich-Text Integration:
- **Issue**: In CMS > Pages > Opportunities page (`/opportunities`), the "1. Opportunities Hero" section block had its Summernote WYSIWYG Description editor suppressed because `$isOpportunitiesBlock` used a broad substring match on `'Opportunities'`, incorrectly classifying the Hero section as the 3 Featured Opportunities cards repeater. Furthermore, the frontend template rendered the description as plain escaped text (`{{ $hero['body'] }}`), preventing rich text styling.
- **Solution**:
  1. **Precise Block Classification (`admin/pages/edit.blade.php`)**: Re-scoped `$isOpportunitiesBlock` with `!$isHeroBlock` and restricted matching strictly to `FeaturedOpportunitiesSection` and `home-opportunities`.
  2. **Summernote Editor Enabled**: The Opportunities Hero block now displays the full "Description (Rich Text & Images)" Summernote editor with image upload, formatting, and real-time form synchronization.
  3. **Frontend Rich-Text Render (`pages/opportunities.blade.php`)**: Connected `$hero['body']` using `{!! $oppHeroBody !!}` inside a `.rich-text-content` container with responsive Poppins typography, and added flexible primary CTA link / anchor button handling.

### Opportunities Key Feature Pillars CMS Tab & Frontend Integration:
- **Feature**: Added a dedicated **Key Feature Pillars** tab in CMS > Pages > Opportunities page (`opp-pillars` / `OpportunitiesPillarsSection`) to manage the 3 feature highlight cards (Expert Analysis, Transparent Process, Better Decisions) displayed beneath the Platform Showcase on `/opportunities`.
- **Dynamic Repeater Functionality (`admin/pages/edit.blade.php`)**:
  - Full dynamic repeater with **+ Add Pillar** button and real-time pillar count badge (`N Pillars`).
  - Each pillar card features:
    - Dedicated Icon preview box with file upload capability (`image_file`) and automatic upload path assignment (`/uploads/opportunities/...`).
    - Pillar Title input (e.g. `Expert Analysis`).
    - Line 1 / Subtitle input (e.g. `Data-Driven Insight`).
    - Line 2 / Description input (e.g. `For Every Opportunity`).
    - Delete button with automatic card re-indexing (`items[0]`, `items[1]`, ...).
  - Unneeded WYSIWYG editor, Tagline/Subtitle, and generic bottom CTA button fields are cleanly excluded for this block.
- **Frontend Template Connection (`pages/opportunities.blade.php`)**:
  - Section 4 connects dynamically with `$blocks['OpportunitiesPillarsSection']` or `$blocks['opp-pillars']`, parsing icon, title, line1, and line2 with fallbacks.
  - Section visibility toggle supported via `@if(!empty($pillarsBlock['isVisible']) || !isset($pillarsBlock['isVisible']))`.

### Global Section In-Place Edit Modal Fixes (Scroll & Duplicate Close Button):
- **Issue**: In CMS > Pages / Services / Insights, clicking "Edit Section" on any global section item in the Global Sections tab opened an in-place modal drawer where:
  1. Two duplicate close (`X`) buttons appeared stacked vertically in the top-right corner.
  2. The form body lacked constrained scrolling when editing sections with many repeated items (e.g., Statistics Counters, Pillars, Values), pushing the bottom actions ("Cancel" and "Save Section Changes") completely off-screen.
- **Solution**:
  1. **Duplicate Close Button Removed**: Removed the outer absolute close button from `resources/views/admin/global_sections/selector_tab.blade.php`, preserving only the single, cleanly styled close button in the modal header (`resources/views/admin/global_sections/modal_form.blade.php`).
  2. **Smooth Scrolling & Pinned Header/Footer**: Updated `modal_form.blade.php` with `flex flex-col max-h-[92vh] min-h-0` on the outer card, `shrink-0` on the header and footer, and `flex-1 min-h-0 overflow-y-auto` with `style="max-height: calc(92vh - 140px); overflow-y: auto;"` on `<form id="ajaxGlobalSectionEditForm">`. Content of any height now scrolls smoothly within the dialog while header and action footer stay permanently pinned.
  3. **Backdrop Click-to-Dismiss & Form ID Sync**: Added backdrop click handler on `#globalSectionModalOverlay` to easily dismiss the modal, and aligned AJAX form lookup selectors between `selector_tab.blade.php` and `modal_form.blade.php`.

### Database Restoration & Alignment (17-11-2026):
- **Context**: Re-aligned the freshly imported production database dump (`fs_advisory`) with all recent codebase features and migrations in `FS-Advisory-Unified`.
- **Migrations Executed**:
  1. `2026_11_05_000001_add_full_content_blocks_to_all_pages`: Verified `FullContentSection` blocks on all pages.
  2. `2026_11_05_000002_add_faq_blocks_to_all_pages`: Verified `FaqSection` accordion blocks across all pages.
  3. `2026_11_05_000003_add_content_to_global_sections_table`: Added `content` (JSON) column to `global_sections`.
  4. `2026_11_17_000001_sync_opportunities_pillars_and_clean_blocks`:
     - Restored **Opportunities Key Feature Pillars** (`opp-pillars` / `OpportunitiesPillarsSection`) as Section 4 with 3 cards (Expert Analysis, Transparent Process, Better Decisions).
     - Aligned **Opportunities Platform Showcase** (`opp-platform`) to Section 3.
     - Cleaned residual items from `opp-hero` and residual subtitle/body from Advisory Section 3 (`advisory-clients`).
     - Populated initial default JSON content across all 17 global sections.

### Home Page Featured Opportunities CMS Refinement & Dynamic Cards CRUD (19-11-2026):
- **Issue**:
  1. In CMS > Pages > Home Page (`/admin/pages/core-home/edit`), the "4. Featured Opportunities" section block (`home-opportunities` / `FeaturedOpportunitiesSection`) displayed an unwanted Summernote WYSIWYG Description editor ("DESCRIPTION (RICH TEXT & IMAGES)") and hero button configurations.
  2. This occurred because `$isHeroBlock` had an overly permissive check `|| !empty($content['images']) || !empty($content['image'])`, incorrectly tagging the Featured Opportunities block as a hero block and disabling `$isOpportunitiesBlock`.
  3. The opportunity cards repeater was hardcoded to strictly 3 cards (`range(0, 2)`), offering no way for administrators to add more showcase opportunity cards or remove cards.
- **Solution**:
  1. **Block Classification Fix (`resources/views/admin/pages/edit.blade.php`)**:
     - Accurately defined `$isOpportunitiesBlock` and restricted `$isHeroBlock` strictly to genuine hero blocks (`$idx === 0` or containing `'hero'`).
     - Removed redundant WYSIWYG editor and hero media upload boxes for Featured Opportunities.
  2. **Dynamic Cards Management (CRUD)**:
     - Implemented dynamic card creation with **+ Add Opportunity Card** button and real-time card count badge (`#opp-count-{{ $block->id }}`).
     - Added **Delete** card buttons with automatic client-side re-indexing of input names (`items[0]`, `items[1]`, etc.), card labels (`#1`, `#2`, etc.), and live image preview elements (`preview-opp-...`).
     - Each card allows customizing Image (file upload + custom URL), Property Title (with live card preview), Developer / Subtitle, Category Badge, FS Score, Card Description / Summary, and Destination Link URL.
     - Provided clean section-level Top-Right Action Button configuration (Button Text & Link).
  3. **Backend Controller Robustness (`AdminDashboardController.php`)**:
     - Ensured `FeaturedOpportunitiesSection` and `home-opportunities` automatically unsets any residual block-level `body`, `image`, or `images` fields.
     - Updated `items` persistence to use exact submitted field values per card without incorrect fallback from older array index positions.
  4. **Frontend Responsive Grid (`pages/home.blade.php` & `partials/global_sections/home-opportunities.blade.php`)**:
     - Updated grid container class to `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8` so that any number of cards (3, 4, 5, 6, etc.) dynamically wraps and displays seamlessly on mobile, tablet, and desktop screens.

### Featured Opportunity Cards Made Display-Only (Links & Click Handlers Removed) (19-11-2026):
- **Requirement**: Featured Opportunity showcase cards on the Home Page are purely visual showcase items without individual detail pages. All "View Opportunity" links and destination URL fields needed to be removed from the frontend cards and CMS editor.
- **Frontend Updates (`pages/home.blade.php` & `partials/global_sections/home-opportunities.blade.php`)**:
  - Removed `onclick="window.location.href='...'"` and `cursor-pointer` from the card containers so cards no longer act as links.
  - Removed the bottom "View Opportunity" CTA link wrapper (`<div class="pt-2 border-t border-gray-100">...</div>`) from all cards.
  - Cleaned default button fallbacks so the section top-right action button only displays if explicitly configured by the user.
- **CMS Updates (`resources/views/admin/pages/edit.blade.php`)**:
  - Removed "Destination Link URL / Route" (`link`) input field from the opportunity cards template and dynamic JavaScript creation function (`addOpportunityCard`).
  - Removed `linkInput` re-indexing from `removeOpportunityCard`.
  - Updated card configuration instructions to reflect display-only status.
- **Backend Updates (`AdminDashboardController.php`)**:
  - Ensured `link` is stored as an empty string for `FeaturedOpportunitiesSection` / `home-opportunities` items, preventing residual URLs in database records.

### Hero Description HTML Tag Escaping Fix (Privacy Policy & Core Pages) (19-11-2026):
- **Issue**: On the Privacy Policy page (`/privacy-policy`) and other dynamic/core pages, the hero section description displayed raw `<p>` and `</p>` tags as literal visible text on the frontend (e.g. `<p>Strategic, independent property advisory and market intelligence across Dubai and the UAE.</p>`).
- **Root Cause**: In CMS, Summernote WYSIWYG editor formats section descriptions with `<p>...</p>` tags. In `pages/dynamic.blade.php`, `service-detail.blade.php`, `insight-detail.blade.php`, `contact.blade.php`, `home.blade.php`, `about.blade.php`, `services.blade.php`, and `advisory.blade.php`, the description was wrapped in an outer `<p>` tag and escaped with `{{ $heroBody }}` / `{{ $hero['body'] }}`, converting `<p>` into `&lt;p&gt;` so the browser literally printed `<p>` on the screen.
- **Solution**:
  - Replaced `<p class="...">{{ $heroBody }}</p>` with a responsive container using `{!! str_contains($heroBody, '<') ? $heroBody : '<p>' . e($heroBody) . '</p>' !!}`.
  - Added scoped Tailwind typography classes (`[&_p]:leading-relaxed [&_p]:mb-2 [&_p:last-child]:mb-0`) to ensure consistent, elegant paragraph line-height and spacing across all viewports.
  - Applied the fix across `dynamic.blade.php`, `service-detail.blade.php`, `insight-detail.blade.php`, `contact.blade.php`, `home.blade.php`, `about.blade.php`, `services.blade.php`, and `advisory.blade.php`.

### Contact Us Page CMS Realignment & Dedicated Fields Setup (20-11-2026):
- **Requirement**: Align the CMS Contact Page editor (`/admin/pages/core-contact/edit`) strictly with the live Contact page reference (`/contact`), removing irrelevant generic fields and adding dedicated inputs for all visual elements.
- **Previous Issues in CMS**:
  1. Section 1 (Contact Hero) displayed an unnecessary Hero background image upload box, Primary CTA button inputs, and Secondary button inputs (none of which exist on `/contact`).
  2. Section 2 (Office & Contact Details) displayed a generic Summernote WYSIWYG editor containing messy raw bullet text (`Phone: ... • Email: ...`) and generic CTA button inputs, with zero dedicated input fields to edit phone number, email address, office address, or working hours.
  3. Section 3 (Booking Modal & WhatsApp Trigger) displayed a generic Summernote editor with `<p>dwddddd</p>` and generic button fields.
  4. Section 4 had an unused "Full In-Depth Content" (`FullContentSection`) block that is completely absent from the live Contact page.
- **CMS Editor Updates (`resources/views/admin/pages/edit.blade.php`)**:
  - Defined `$isContactHeroBlock`, `$isContactInfoBlock`, and `$isContactFormBlock`.
  - **Section 1 (`1. Contact & Strategy Overview`)**: Restricted to Tagline/Subtitle, Main Heading, and Strategy Description (WYSIWYG/Textarea). Removed Hero image upload controls and dual CTA button inputs.
  - **Section 2 (`2. Office & Contact Details`)**: Created a dedicated 2x2 grid for **Direct Contact Channels**:
    - Call Us (Phone Number): `+971 52 447 4422`
    - Email Address: `faraz@fsadvisory.ae`
    - Office Address: `3802, HDS Business Center, Cluster M, Dubai, United Arab Emirates`
    - Operating / Working Hours: `Mon - Fri, 9:00 AM - 6:00 PM`
    - Removed generic Summernote description and generic CTA buttons.
  - **Section 3 (`3. Consultation Form & WhatsApp`)**: Created a dedicated **Consultation Form & WhatsApp Card Configuration** setup:
    - Form Card Title: `Book your strategy session`
    - Form Card Subtitle: `Tell us a little about your goals — we'll take it from there.`
    - Form Submit Button Text: `Book my session`
    - WhatsApp Direct Link / Target URL: `https://wa.me/971524474422`
    - WhatsApp Card Heading: `Prefer to message us?`
    - WhatsApp Card Subtext: `Chat on WhatsApp — we typically reply within a few minutes.`
    - Removed generic Summernote editor and residual button inputs.
  - **Section 4 (`4. Frequently Asked Questions`)**: Preserved the dedicated FAQ Questions & Answers repeater matching the bottom accordion section on `/contact`.
- **Backend Controller Updates (`AdminDashboardController.php`)**:
  - In `updatePage()`, added automatic persistence for `phone`, `email`, `address`, `office`, `hours`, `whatsappTitle`, and `whatsappSubtitle`.
  - Added cleanup logic to automatically unset residual images, body text, or extra CTA buttons for contact blocks.
  - Disabled file upload for hero images on contact blocks.
- **Database Cleanup & Block Re-indexing**:
  - Deleted the redundant `block-contact-fullcontent` block from `core-contact`.
  - Synchronized clean content arrays for `cnt-hero`, `cnt-info`, `cnt-form`, and re-indexed `block-contact-faqs` to Block #4.
- **Frontend Template Alignment (`resources/views/pages/contact.blade.php`)**:
  - Bound the consultation form title, subtitle, submit button text, and WhatsApp card title/subtitle/URL directly to dynamic CMS block variables (`$formTitle`, `$formSubtitle`, `$formBtnText`, `$whatsappTitle`, `$whatsappSubtitle`, `$whatsappUrl`).

### Opportunities Page Platform Showcase Dynamic Binding Fix (20-11-2026):
- **Issue**: On the Opportunities page (`/opportunities`), when the user modified Section 3 ("3. Platform Showcase" / `opp-platform`) in CMS (e.g. changed Heading to `EXPLORE ALL OPPORTUNITIES12`), the Tagline/Subtitle updated on the frontend, but the main heading and description remained static and did not reflect CMS edits.
- **Root Cause**:
  - In `resources/views/pages/opportunities.blade.php` and `resources/views/partials/global_sections/opportunities-platform.blade.php`, the main `<h2>` was hardcoded with literal HTML:
    `<span class="block text-[#1C1B1A]">EXPLORE ALL OPPORTUNITIES</span><span class="block text-[#C5A47E] mt-1">ON OUR DEDICATED</span><span class="block text-[#C5A47E] mt-0.5">PLATFORM.</span>`.
  - It ignored `$platform['heading']` / `$platform['title']` and `$platform['body']`.
- **Solution**:
  1. Updated `resources/views/pages/opportunities.blade.php` to dynamically bind the main heading to `{!! nl2br(e($rawPlatHeading)) !!}` and the secondary gold accent text to `{!! nl2br(e($rawPlatBody)) !!}`.
  2. Dynamically bound the laptop showcase screenshot to `$platform['image']` / `$platform['images'][0]['url']` with fallback to `laptop_Ss.png`.
  3. Aligned `resources/views/partials/global_sections/opportunities-platform.blade.php` with identical dynamic bindings.
  4. Updated Next.js component (`frontend/src/components/OpportunitiesSection.tsx`) to also check `content?.heading || content?.title`.
  5. Cleared compiled views and verified live rendering.

### Opportunities Section 2 ("Explore Opportunities By") Buttons Removal (20-11-2026):
- **Requirement**: In CMS > Pages > Opportunities (`/admin/pages/core-opportunities/edit`), Section 2 ("2. Explore Opportunities By" / `opp-categories`) displayed irrelevant CTA button fields:
  - "Button Text (CTA)" (`visit properties.fsadvisory.ae`)
  - "Button Link URL / Anchor" (`https://properties.fsadvisory.ae`)
  - "Secondary Button Text" (`EXPLORE OPPORTUNITIES`)
  - "Secondary Button URL" (`/opportunities`)
  Section 2 on the frontend only showcases category cards (Family Living, Investment, Luxury) with booking modal triggers and has no bottom buttons.
- **Solution**:
  1. Defined `$isOppCategoriesBlock` in `resources/views/admin/pages/edit.blade.php` and excluded Section 2 from rendering both primary and secondary button configuration rows.
  2. Updated `app/Http/Controllers/Web/AdminDashboardController.php` to automatically unset `buttonText`, `buttonUrl`, `secondaryButtonText`, and `secondaryButtonUrl` for `opp-categories`.
  3. Cleaned residual button fields from the `opp-categories` record in the database.
  4. Cleared compiled views and verified live CMS editor state.

### Opportunities Section 3 ("Platform Showcase") Secondary Buttons Removal & Dedicated Image Upload (20-11-2026):
- **Requirement**: In CMS > Pages > Opportunities (`/admin/pages/core-opportunities/edit`), Section 3 ("3. Platform Showcase" / `opp-platform`) displayed unwanted secondary button fields:
  - "Secondary Button Text" (`EXPLORE OPPORTUNITIES`)
  - "Secondary Button URL" (`/opportunities`)
  Section 3 on the live frontend contains only a single CTA button (`visit properties.fsadvisory.ae`) alongside the laptop mockup.
- **Solution**:
  1. Defined `$isOppPlatformBlock` in `resources/views/admin/pages/edit.blade.php` and excluded Section 3 from rendering the secondary button row.
  2. Added a dedicated **Platform Showcase & Laptop Mockup Image** card in CMS for Section 3 with local machine file upload and live thumbnail preview, connecting the laptop bezel screen directly to CMS uploads (`$platform['image']` / `$platform['images'][0]['url']`).
  3. Updated `app/Http/Controllers/Web/AdminDashboardController.php` to unset `secondaryButtonText`, `secondaryButtonUrl`, and redundant `items` on `opp-platform`.
  4. Purged residual `secondaryButtonText` and `secondaryButtonUrl` from the `opp-platform` record in the database.
  5. Updated frontend button handler to support modal anchors (`#booking-modal`) as well as external links.
  6. Cleared compiled views and verified live rendering.

### Dynamic Tools CMS & Frontend Detail Pages (28-12-2026):
- **Feature**: Added a **Tools** section directly below **Services** in the Unified Admin CMS sidebar (`/admin/tools/pages`) with full CRUD parity to Services (`Create Tool Page`, edit, delete, Hero image upload, Summernote rich editor, Process/Coverage/Trust/Pillars/Banner sections, FAQs, SEO metadata, and Global Sections).
- **Implementation**:
  1. Parameterized `FS-Advisory-Unified/app/Http/Controllers/Web/AdminServicePageController.php` and added `FS-Advisory-Unified/app/Http/Controllers/Web/AdminToolPageController.php` (`template = 'Tool'`, `id` prefix `tool-`).
  2. Added `admin.tools.pages.*` routes and public `/tools/{slug}` (`tools.show`) route in `FS-Advisory-Unified/routes/web.php`.
  3. Parameterized `FS-Advisory-Unified/resources/views/admin/services/pages/index.blade.php` and `form.blade.php`, and added the **Tools** navigation item in `FS-Advisory-Unified/resources/views/admin/layout.blade.php`.
  4. Added `FrontendController::tools()` (`/tools` main landing page using `FS-Advisory-Unified/resources/views/pages/tools.blade.php` + `FS-Advisory-Unified/database/seeders/ToolsMainPageSeeder.php` for CMS `core-tools` under **Pages**), `FrontendController::toolDetail()` using a shared `renderDisciplineDetail()` helper, and `FrontendController::toolSitemap()` (`/sitemap/tools-sitemap.xml`, included in `/sitemap.xml`) in `FS-Advisory-Unified/app/Http/Controllers/Web/FrontendController.php` and updated `FS-Advisory-Unified/resources/views/pages/service-detail.blade.php` for `/tools/{slug}` sidebar links.
  5. Added **Other Sections** / **Calculators** category toggle in `FS-Advisory-Unified/resources/views/admin/global_sections/selector_tab.blade.php` with automatic `after:hero` placement for calculators right after the Hero section across all CMS page templates (`home`, `about`, `advisory`, `opportunities`, `services`, `service-detail`, `insights`, `insight-detail`, `contact`, `dynamic`).
  6. Created `FS-Advisory-Unified/database/seeders/CalculatorGlobalSectionsSeeder.php` (auto-seeded on first visit in `selector_tab.blade.php` & `render.blade.php` if missing from DB) and 8 interactive calculator/checker partials under `FS-Advisory-Unified/resources/views/partials/global_sections/` (`dubai-rent-eviction-checker`, `dubai-property-management-fee-calculator`, `dubai-off-plan-escrow-oqood-checker`, `dubai-net-rent-service-charge-checker`, `dubai-golden-visa-property-checker`, `dubai-deal-xray-below-op-checker`, `dubai-agent-support-quiz`, `dubai-family-office-portfolio-checker`) with worked-example calculations and shared action buttons (`calculator-action-buttons.blade.php`: Strategy Session modal CTA, prefilled WhatsApp CTA, and Copy Result Message). Similarly, `ToolsMainPageSeeder` auto-seeds `core-tools` on first visit to `/tools` or `/admin/tools/pages`.
  7. Added a global mobile-only sticky bottom bar (`Register Now` opening `bookingModal` with Name/Email/Phone + `WhatsApp`), a desktop/laptop floating bottom-right WhatsApp button (`hidden md:flex`), and a global WhatsApp click tracker in `FS-Advisory-Unified/resources/views/layouts/app.blade.php` that dynamically appends the active `window.location.href` page URL (local in dev, live domain in production) to every WhatsApp message site-wide.

### Empty Tool Detail Page Fallback Sections & Auto-Injected Guide Fix (29-12-2026):
- **Issue**: On `/tools/{slug}` detail pages created in CMS Tools with no section data entered, hardcoded fallback sections (Hero subtitle/buttons, Process, Coverage, Trust, Pillars Strip, Gold Banner, Long-Form Content) and the auto-injected `calculator-how-to-use` ("HOW TO USE THIS CHECKER") section below calculator global sections were still appearing on the frontend.
- **Solution**:
  1. Updated `FS-Advisory-Unified/resources/views/pages/service-detail.blade.php` with `$isToolPage` empty-state guards so Tool detail pages only render sections that actually have CMS data.
  2. Removed the automatic `@include('partials.global_sections.calculator-how-to-use')` injection from `FS-Advisory-Unified/resources/views/partials/global_sections/render.blade.php` so calculator global sections no longer render hardcoded "How to Use" blocks when CMS has no data, and added a `#calculator` anchor (`id="calculator"` with `scroll-margin-top: 96px`) right before the calculator global section so hero `#calculator` CTA links jump cleanly to the calculator.
  3. Cleared compiled Blade views (`php artisan view:clear`) and verified that attaching `dubai-rent-eviction-checker` renders `id="calculator"` and the calculator without the `HOW TO USE THIS CHECKER` block.
  4. Fixed the **Global Section Editor** popup modal (`FS-Advisory-Unified/resources/views/admin/global_sections/selector_tab.blade.php` & `modal_form.blade.php`) so the modal body scrolls properly (`height: 85vh` container + `height: 100%` flex wrapper + `flex: 1 1 0%; min-height: 0; overflow-y: auto` form), keeps the **Save Section Changes** footer pinned at the bottom, and detaches `#globalSectionModalOverlay` to `document.body` so `#ajaxGlobalSectionEditForm` is never nested inside a parent page `<form>` (fixing AJAX Save).
  5. Updated `AdminDashboardController::standalonePagesQuery()` (`FS-Advisory-Unified/app/Http/Controllers/Web/AdminDashboardController.php`) to exclude Tool detail pages (`id` not like `tool-%` and `template != 'Tool'`) from the CMS **Pages** listing and Dashboard Overview so they only appear inside the **Tools** section (while keeping the main `core-tools` `/tools` landing page visible under **Pages**).
  5. Updated `/tools` hero buttons (`Book a Consultation` primary modal CTA + `Use a Checker` scroll link), added `orWhere('slug', 'tools')` duplicate guard in `ToolsMainPageSeeder` / `FrontendController` / `AdminServicePageController`, and appended dynamic daily UAE date (`Day, Mon DD, YYYY`) to all 8 calculator headings.
  6. Added **Dubai Eviction Notice Checker and Date Calculator** (`dubai-eviction-notice-date-calculator`) as a 9th Calculator Global Section (`FS-Advisory-Unified/resources/views/partials/global_sections/dubai-eviction-notice-date-calculator.blade.php`), registered in `CalculatorGlobalSectionsSeeder.php` (order `108`) with auto-seeding in `selector_tab.blade.php` and `render.blade.php`, supporting Tenant & Overseas Landlord tabs, 12-month & 3-month eviction notice scenarios, RERA rent increase cap & excess, RDC fee estimator, Ejari/POA/delivery/reason warnings, optional country & user-entered currency rate conversion, print/save, and WhatsApp result prefill.
  7. Added 3 more Calculator Global Sections (`dubai-sell-from-abroad-proceeds-calculator`, `dubai-buying-cost-calculator`, `dubai-sell-off-plan-break-even-calculator`) under `FS-Advisory-Unified/resources/views/partials/global_sections/` and registered them in `CalculatorGlobalSectionsSeeder.php` (orders `109`–`111`) with auto-seeding in `selector_tab.blade.php` and `render.blade.php`.
  8. Updated **Global CMS Save Changes** across **Tools**, **Services**, **Pages**, and **Insights & Articles** (`AdminServicePageController.php`, `AdminDashboardController.php`, `AdminInsightPageController.php`, `admin/services/pages/form.blade.php`, `admin/pages/edit.blade.php`, `admin/insights/pages/form.blade.php`) so clicking **Save Changes** keeps the user on the same edit page and active section tab (`?tab=...`) instead of redirecting back to the list or resetting to the first section.
  9. Added single canonical `FAQPage` JSON-LD schema in `<head>` (`FS-Advisory-Unified/resources/views/layouts/app.blade.php` using `chr(64)` to avoid Blade `@context` directive collision) across all pages with visible FAQs, and removed duplicate body `FAQPage` JSON-LD from `FS-Advisory-Unified/resources/views/partials/page_faqs.blade.php`.
  10. Scoped `pages.slug` uniqueness per `template` (`2026_12_29_000001_scope_pages_slug_unique_by_template.php`, `AdminServicePageController.php`, `AdminInsightPageController.php`, `FrontendController::page()`, `renderDisciplineDetail()`, and `insightDetail()`) so `/insights/{slug}`, `/tools/{slug}`, and `/services/{slug}` can share the same clean slug without `-1` suffixes or cross-template collisions.
  11. Replaced `CONTACT` with `TOOLS` (`/tools`) and `KYC FORM` with `OVERSEAS` (`/overseas`) in both desktop and mobile navigation in `FS-Advisory-Unified/resources/views/components/header.blade.php`.
  12. Added 4 more Calculator Global Sections (`dubai-mortgage-affordability-calculator`, `dubai-price-per-sqft-calculator`, `dubai-off-plan-vs-ready-calculator`, `dubai-rent-vs-buy-calculator`) under `FS-Advisory-Unified/resources/views/partials/global_sections/` and registered them in `CalculatorGlobalSectionsSeeder.php` (orders `112`–`115`, total 16 calculators) with auto-seeding in `selector_tab.blade.php` and `render.blade.php`.
  13. Added **Overseas** (`/overseas` main page, `/overseas/{slug}` detail pages, `/admin/overseas/pages` CMS CRUD, `AdminOverseasPageController.php`, `pages/overseas.blade.php`, `/sitemap/overseas-sitemap.xml`, **Overseas** sidebar link in `admin/layout.blade.php`, and excluded `Overseas` detail pages from `AdminDashboardController::standalonePagesQuery()`) reading purely from the database/CMS without any runtime seeder, with 3x3 card pagination (`Show More`) on both `/tools` and `/overseas`.
  14. Added dynamic **+ Add Column** / **Delete** column management in Footer CMS (`admin/footer/index.blade.php`, `AdminDashboardController::footer()`) and responsive auto-adjusting footer column layout in `components/footer.blade.php` (plain text when link URL is empty).
  15. Added `EnsureImageAltAttributes` middleware (`app/Http/Middleware/EnsureImageAltAttributes.php`, registered in `bootstrap/app.php`) to automatically populate SEO `alt` attributes on any public `<img>` tags missing `alt` (including rich-text/Summernote images in Insights, Services, Tools, and Overseas).
  16. Added **Watch / Instagram Stories** section (`partials/watch_stories.blade.php`, CMS block `WatchStoriesSection` in `admin/pages/edit.blade.php` & `AdminDashboardController.php`) directly below the Home Hero section with circular story thumbnails, fullscreen vertical video/image/Instagram lightbox modal, and prefilled WhatsApp & Instagram buttons, and moved the Home **Stats** strip below **Who We Are** in `pages/home.blade.php`.
  17. Updated `pages/tools.blade.php` (`Open Calculator →`), `pages/service-detail.blade.php` (Overseas sidebar/breadcrumb label), and `partials/services_steps_section.blade.php` (prevented duplicate `STEP 01` prefix).
  18. Added 8 new Calculator Global Sections (`dubai-mortgage-release-checker`, `property-blocking-unblocking-dubai`, `dubai-gift-transfer-family-checker`, `off-plan-resale-transfer-dubai-checker`, `dubai-mortgage-registration-fee-calculator`, `dubai-property-transfer-trustee-office-checker`, `ejari-renewal-dubai-checker`, `ejarah-lease-to-own-dld-registration-checker`) under `FS-Advisory-Unified/resources/views/partials/global_sections/`, registered in `CalculatorGlobalSectionsSeeder.php` (orders `116`–`123`, total 24 calculators) with auto-seeding in `selector_tab.blade.php` and `render.blade.php`.
  19. Fixed `/services` main page (`FrontendController::services()`, `resources/views/pages/services.blade.php`) to auto-include newly published CMS Service detail pages, allowed legacy `Custom`-template `service-*` / `svc-*` pages on `/services/{slug}` (`renderDisciplineDetail()`), and blocked them from opening at root `/{slug}` (`FrontendController::dynamic()`).
  20. Moved `/services`, `/tools`, `/overseas`, and `/insights` main pages out of `/sitemap/page-sitemap.xml` and placed each at the top of its respective sub-sitemap (`service-sitemap.xml`, `tools-sitemap.xml`, `overseas-sitemap.xml`, `insights-sitemap.xml`) with `priority = 0.9` via `FrontendController::prependSitemapMainUrl()`, and updated `/sitemap.xml` to reference `/sitemap/insights-sitemap.xml`.







