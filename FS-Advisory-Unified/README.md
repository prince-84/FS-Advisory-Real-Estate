# FS Real Estate Advisory — Unified Full-Stack Platform (Laravel 12)

This directory contains the unified full-stack implementation of the **FS Real Estate Advisory** website and CMS backend in a single, stable Laravel framework project.

---

## 🌟 Key Features

1. **All-in-One Architecture**:
   - Frontend and Backend exist in the same codebase.
   - Built on **Laravel 12.69.2** (Latest stable release).
   - Zero requirement for Node.js PM2 background processes on cPanel servers.
2. **100% SEO-Friendly (Server-Side Rendered Blade)**:
   - All HTML is rendered on the server before reaching the client.
   - Crawlers (Googlebot, Bingbot) see complete content, headings, meta tags, and schema instantly.
   - Dynamic `robots.txt` and `sitemap.xml` evaluated directly in PHP from the database `site_settings`.
3. **Luxury Design System & Assets**:
   - Tailored Tailwind CSS tokens (`#F9F7F2` warm cream, `#BFA16A` / `#B89562` gold accents).
   - Google luxury typography: `Cinzel`, `Playfair Display`, `Inter`, `Poppins`, `Cormorant Garamond`.
   - SVG and multi-size ICO favicons configured.
   - All high-res images, hero graphics, and community vectors included in `public/`.
4. **Dynamic CMS Page Routing**:
   - Any custom page created in the CMS (e.g., `privacy-policy`, `terms-conditions`, custom landing pages) is automatically resolved via the `/{slug}` catch-all route and rendered by `FrontendController@dynamic`.
5. **Interactive Client Features**:
   - Strategy Session booking modal with CSRF and direct CRM submission.
   - Regulatory KYC digital compliance submission portal.
   - Interactive FAQ accordion for UAE off-plan buyer intelligence.

---

## 📁 Directory Layout

```
FS-Advisory-Unified/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/            # Admin CMS and Public REST APIs
│   │   └── Web/
│   │       └── FrontendController.php # Public page rendering & SEO controller
│   └── Models/             # Page, PageBlock, SiteSetting, Consultation, User
├── database/
│   └── migrations/         # Database tables for CMS pages, blocks, settings, consultations
├── public/                 # Document Root
│   ├── build/              # Pre-compiled production Vite CSS & JS
│   ├── favicon.svg / .ico  # Multi-size crisp favicons
│   ├── logo.svg            # Header logo
│   ├── footer-logo.svg     # Footer logo
│   └── *.png               # All imagery, heroes, and lifestyle graphics
├── resources/
│   ├── css/app.css         # Luxury Tailwind CSS configuration
│   ├── js/app.js           # Lightweight Alpine & vanilla UI triggers
│   └── views/
│       ├── components/     # Header, Footer, BookingModal
│       ├── layouts/        # Master HTML layout with SEO meta and schema
│       └── pages/          # Home, About, Advisory, Opportunities, Services, Insights, Contact, KYC, Dynamic
├── routes/
│   ├── api.php             # Admin & Public API routes
│   └── web.php             # Public SEO web routes, sitemap, robots, dynamic pages
└── vite.config.js          # Vite asset builder
```

---

## 🚀 Running Locally

```bash
# 1. Start PHP local development server
php artisan serve

# 2. Open in browser:
# http://127.0.0.1:8000
```

---

## 🌐 Deploying to cPanel / Apache

1. Upload the contents of `FS-Advisory-Unified` to your server.
2. In cPanel **Domains**, set the Document Root of your domain (`fsadvisory.ae`) to:
   ```
   /home/username/public_html/FS-Advisory-Unified/public
   ```
   *(or copy public files to public_html and project to parent)*
3. Configure your MySQL database in `.env`.
4. Run migrations:
   ```bash
   php artisan migrate --force
   ```
5. Production ready! No PM2 or reverse proxy needed.

---

## ✍️ CMS Rich Text Editor & List Formatting (Resolved)

- **Tailwind CSS Reset Override**:
  - Tailwind CSS v4's Preflight reset applies `list-style: none; margin: 0; padding: 0;` to all list elements.
  - Configured high-specificity rules in `admin/layout.blade.php`, `admin/pages/edit.blade.php`, service/insight page forms, and `resources/css/app.css` (`.note-editable ul`, `.note-editable ol`, `.note-editable li`, `.rich-text-content ul`, `.rich-text-content ol`, `.rich-text-content li`).
  - Unordered lists (`<ul>`) render standard disc bullets with `2rem` padding and clean indentation.
  - Ordered lists (`<ol>`) render decimal numbering with proper indentation.
  - Multi-level nested lists automatically cycle through disc, circle, and square bullets.
- **Summernote Table Formatting**:
  - Added unified table styling in `resources/css/app.css` across `.rich-text-content`, `.insight-rich-content`, and `.service-rich-content` so tables created via Summernote render with borders, cell padding, styled header rows, and subtle alternating row shading instead of Tailwind Preflight's unstyled defaults.
  - Added automatic `.rich-table-wrap` horizontal scroll wrapping in `resources/js/app.js` for responsive mobile viewing.

---

## 📄 Full In-Depth Content Tab Across All Pages

- **Universal Full Content Editor in CMS**:
  - In addition to the Home page (which has its dedicated Off-Plan section), all website pages (`About`, `Advisory`, `Opportunities`, `Services`, `Insights`, `Contact`, `KYC`, and custom dynamic pages) now feature a dedicated **Full Content** tab in the CMS page editor (`admin.pages.edit`).
  - Powered by the Summernote WYSIWYG rich-text editor with support for headings, bold/italic, bullet/numbered lists, blockquotes, responsive images, tables, and CTA buttons.
  - Includes a live visibility switch (`Visible on Site`) allowing administrators to publish or hide the section at will.
- **Frontend Integration**:
  - Centralized in `resources/views/partials/full_content.blade.php` and seamlessly included into all core page views (`about.blade.php`, `advisory.blade.php`, `opportunities.blade.php`, `services.blade.php`, `insights.blade.php`, `contact.blade.php`, `kyc.blade.php`, `dynamic.blade.php`).
  - Renders inside `.rich-text-content max-w-none` on the live site when content is present and published.

---

## ❓ Per-Page FAQs Tab & Dynamic CRUD (Sidebar FAQ Removed)

- **Dedicated Per-Page FAQs Architecture**:
  - Standalone FAQs link permanently removed from the admin sidebar (`resources/views/admin/layout.blade.php`).
  - FAQs are now managed directly on a per-page basis inside every page editor:
    - **Core & Dynamic Pages (`admin.pages.edit`)**: Fixed pages (`Home`, `About`, `Advisory`, `Opportunities`, `Services`, `Insights`, `Contact`, `KYC`) and any newly created dynamic page have a dedicated **FAQs** tab in the left vertical sidebar navigation.
    - **Dynamic Service Pages (`admin.services.pages.edit`)**: Tab 4 features a complete FAQ accordion builder with custom heading, subtitle, visibility toggle, and dynamic question/answer repeater.
    - **Dynamic Insight Pages (`admin.insights.pages.edit`)**: Tab 4 features a complete FAQ accordion builder for article-specific topics and questions.
- **Dynamic JavaScript Repeater CRUD**:
  - **Add Question**: Instantly append new FAQ question/answer rows with auto-incremented counters (`Question #N`).
  - **Edit Question & Answer**: Direct input for questions and responsive textarea for answers.
  - **Delete Question**: Remove individual FAQ items with instant automatic re-indexing.
  - **Toggle Visibility**: Section-level on/off switch (`Visible on Page`) to show or hide the accordion.
- **Frontend Luxury Accordion Partial**:
  - Reusable component at `resources/views/partials/page_faqs.blade.php` with luxury gold accent styling, smooth +/- toggle animations, responsive 2-column grid layout, and automated Schema.org `FAQPage` JSON-LD structured data.
  - Integrated across all pages: `pages/home.blade.php`, `pages/about.blade.php`, `pages/advisory.blade.php`, `pages/opportunities.blade.php`, `pages/services.blade.php`, `pages/insights.blade.php`, `pages/contact.blade.php`, `pages/kyc.blade.php`, `pages/service-detail.blade.php`, `pages/insight-detail.blade.php`, and `pages/dynamic.blade.php`.

---

## 🧩 Global Sections In-Place Selector Editor (Sidebar Link Removed)

- **Sidebar Navigation Removal**: The standalone "Global Sections" menu item has been permanently removed from the admin sidebar navigation (`resources/views/admin/layout.blade.php`), keeping the primary navigation focused solely on Dashboard Overview, Pages, Services, Insights & Articles, Reviews, and Site Settings.
- **Unified Global Sections Tab Across All Pages**: In all Pages (`admin.pages.edit`), Services (`admin.services.pages.form`), and Insights (`admin.insights.pages.form`) — both fixed and custom dynamic pages — all available global sections load inside the integrated **Global Sections** tab (`resources/views/admin/global_sections/selector_tab.blade.php`).
- **In-Place Modal Drawer Editing**:
  - Every global section card in the selector grid and every added section in the ordered list features a dedicated **Edit** button.
  - Clicking **Edit** opens an AJAX modal drawer (`/admin/global-sections/{id}/modal-form`) without leaving the current page editor.
  - Administrators can modify section identity (title, category, active status), copy & descriptions with full Summernote WYSIWYG support, CTA buttons (primary & secondary labels and URLs), dynamic repeater rows (counters, metrics, cards, pillars, framework steps), and screenshot thumbnail images with live preview.
  - Submissions are handled via asynchronous AJAX (`POST /admin/global-sections/{id}` with `X-Requested-With: XMLHttpRequest`), returning a JSON response that immediately synchronizes titles, cards, and ordering in the parent selector UI, accompanied by a floating luxury toast notification.
  - Changes are applied globally across all pages utilizing the section without page reload or form conflicts.
- **Global Section Page Placement & Positioning**:
  - Each global section added to a page stores both its `key` and target `position` slot (e.g., `before:OffPlanPropertiesSection`, `before:FullContentSection`, `before:FaqSection`, `bottom`) while remaining backward-compatible with legacy string-only arrays.
  - In the CMS (`admin/global_sections/selector_tab.blade.php`), **Up** and **Down** buttons are enabled across all page slots (even when only 1 global section is added) alongside a direct **Placement** dropdown, allowing administrators to position global sections anywhere on the page rather than only at the bottom.
- **Section-Aware Intelligent Tabs (Only Relevant Tabs Displayed)**:
  - Unnecessary tabs are automatically hidden based on the section's actual requirements:
    - **Statistics Counter (`home-stats`, `about-stats`)**: Displays only the **Statistics Counters** repeater rows (Figure & Label) directly beneath the Section Identity card. Unnecessary tabs (Content & Copy, Action Buttons, and Template settings) are completely eliminated.
    - **Who We Are (`home-whoweare`)**: Displays only `Introduction & Story`, `Action Buttons (CTA)`, and `3 Strategic Pillars`.
    - **Off-Plan Properties (`home-offplan`)**: Displays only `Section Copy & Guide` (Heading, Subtitle, Summernote WYSIWYG Body).
    - **Consultation Banner (`consultation-banner`)**: Displays only `Banner Text & Copy` and `Action Buttons (CTA)`.
    - **Core Values (`about-values`)**: Displays only `Section Header` and `Core Values (4 Cards)`.
    - **Buyer FAQs (`home-faqs`)**: Displays only `FAQs Header` and `Buyer FAQs Accordion`.
  - **Section Identity Card Prominent at Top**: Section Name, Category, Active toggle, and Screenshot image upload with live bounded preview frame are permanently placed in the top card, eliminating the redundant "Template & Thumbnail" 4th tab. Technical developer attributes (slug key, blade component view, display order) are tucked into a clean collapsible developer drawer.

- **Non-Conflicting Decoupled Architecture**:
  - **Strict Database Separation**: Fixed pages (e.g. Home, About, Advisory, Services) store their dedicated page section blocks in the `page_blocks` table (`page_id`, `section_key`, `content`). Global Sections store their reusable configuration in the `global_sections` table (`content` JSON column).
  - **Independent Editing Guarantee**: Global Sections store their reusable configuration in the `global_sections` table (`content` JSON column) and fixed pages use their dedicated blocks. Editing a global section in-place updates `global_sections.content` without conflicting with page-level fixed blocks.
  - **Component Priority Dispatch**: Every Blade component under `resources/views/partials/global_sections/*.blade.php` prioritizes `$globalSection->content` or `$globalSection->effective_content` when invoked dynamically via the page builder (`render.blade.php`), while falling back smoothly to fixed page block variables (`$hero`, `$stats`, `$offplan`, `$disciplines`, etc.) when rendered directly inside core page templates. The `insights-cards` component adheres strictly to the luxury design system with framed top image containers (`h-[225px]`), pure white card bodies (`bg-white`), dark `#171717` Cinzel headlines, and gold category badges matching the core Insights template.

---

## 📄 Dynamic Page Content Consolidation & Single FAQ Guarantee

- **Automatic Content Block Deduplication**:
  - In `AdminDashboardController` (`storePage` and `editPage`), custom dynamic pages are automatically safeguarded against duplicate content sections (`ServiceContentSection` vs `FullContentSection`).
  - When an existing dynamic page is edited, duplicate content blocks are automatically consolidated and merged into a single `FullContentSection` with rich WYSIWYG editor capabilities. Redundant legacy blocks are safely removed from the database.
- **Single FAQ Render Architecture**:
  - `resources/views/pages/dynamic.blade.php` dynamically filters out FAQ and Hero blocks from the raw body card loop (`$displayBlocks`).
  - FAQs strictly render once via the luxury accordion partial (`partials.page_faqs`), preventing duplicate raw card renderings.

---

## 🏛️ Dynamic Core Feature Pillars CRUD (Who We Are Block)

- **Dynamic Multi-Pillar Support**: In the CMS Page Editor (`admin.pages.edit`) under the **Who We Are** section block, the hard-coded 3-pillar limitation has been replaced with a fully dynamic repeater.
- **Add / Remove Functionality**: Administrators can click **+ Add Pillar** to append new pillar cards with auto-incremented counters (`Pillar #N`), customize the Title and Description, or click **Delete** on any card to remove it with automatic index re-ordering and live count badge updates.
- **Responsive Layout**: Both the live page template (`pages/home.blade.php`) and the global section component (`partials/global_sections/home-whoweare.blade.php`) dynamically adapt their grid columns (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`) to render any number of pillars cleanly across desktop, tablet, and mobile devices without text truncation.

---

## 💼 Dynamic Service Disciplines Cards CRUD (Services Page)

- **Dynamic Multi-Card Support**: In the CMS Page Editor (`admin.pages.edit`) under the **Services Disciplines** block on the Services page (`core-services`), administrators now have full dynamic CRUD control over service cards (`01 Property Advisory`, `02 Property Management`, etc.).
- **Add / Remove / Re-order**: Administrators can click **+ Add Service Card** to append new disciplines with auto-incremented number badges (`01`, `02`, ..., `07`, `08`), customize the badge, title, description, and target URL, or click **Delete** on any card with instant re-numbering.
- **Callout Banner Controls**: Built-in inputs to edit the consultation strategy banner below the cards (`bannerTitle`, `bannerBody`, `bannerButtonText`).
- **Responsive Grid**: The frontend template (`pages/services.blade.php`) and global component (`partials/global_sections/services-disciplines.blade.php`) render any number of cards cleanly inside a 3-column responsive grid with luxury gold hover borders, Cinzel numbering, and SVG icons.

---

## ✍️ WYSIWYG Editor Form Synchronization & Empty Content Deletion Guarantee

- **Root Cause of Save Issue**:
  - When clearing or deleting text from the Summernote WYSIWYG editor and immediately clicking "Save Changes", the browser does not fire a `blur` event on the contenteditable DOM element before the form `submit` event serializes input values. Consequently, the underlying hidden `<textarea>` submitted the original pre-cleared HTML, causing deleted text to reappear after saving.
  - Additionally, Summernote left empty placeholder markup (`<p><br></p>`) which backend checks treated as non-empty.
- **Architectural Solution**:
  1. **Global Form Sync Handler (`admin/layout.blade.php`)**: An event listener intercepts every `<form>` submit and `button[type="submit"]` click across the entire admin console. It automatically iterates over all Summernote editors, exits codeview if open, checks whether the content is empty or contains only empty tags without media (`<img>`, `<video>`, `<iframe>`, `<svg>`), and sets the textarea's DOM `.value` and jQuery `.val('')` to an empty string (or the cleaned HTML).
  2. **Real-time `onChange` Event Synchronization**: Added across `admin/pages/edit.blade.php`, `admin/pages/create.blade.php`, `admin/services/pages/form.blade.php`, `admin/insights/pages/form.blade.php`, and `admin/global_sections/form.blade.php`.
  3. **Backend Middleware & Null Handling (`array_key_exists`)**: Laravel's default `ConvertEmptyStringsToNull` middleware transforms submitted empty strings (`""`) into `null`. PHP's `isset($data['body'])` evaluates to `false` for `null` values, which was silently skipping the update logic and leaving the old database content untouched. Replaced `isset()` with `array_key_exists()` across `AdminDashboardController` so cleared fields are recognized, sanitized to `""`, and persisted to MySQL.

---

## 🔘 Deduplication of Hero Primary & Secondary CTA Buttons in Page Editor

- **Issue**: In CMS > Pages (`admin.pages.edit`), editing any Hero section block (such as on the Advisory, Home, or Services pages) caused the Primary CTA and Secondary Button configuration inputs to appear twice: once inside the dedicated "Hero Background & Showcase Image" card, and again below the description WYSIWYG editor. This created visual clutter and potential field collision during form submission.
- **Solution**: Updated `resources/views/admin/pages/edit.blade.php` to condition the bottom button fields with `@if(!$isFaqBlock && !$isHeroBlock)`. Hero blocks now manage both Primary and Secondary CTA button text and URLs exclusively within the unified Hero Card configuration panel, while non-hero content sections retain their standard bottom CTA controls.

---

## 📐 Advisory Framework CMS Layout Refinement (Editor Removed & 2-Columns Grid)

- **Issue**: In CMS > Pages > Advisory page (`/advisory`), the "Five-Step Advisory Framework" section block (`#2`) displayed an unneeded Summernote WYSIWYG editor above the process cards. In addition, the 5 process step cards were compressed into a single 5-column row on wider displays (`xl:grid-cols-5`), making the input fields narrow and difficult to edit.
- **Solution**:
  1. **WYSIWYG Editor Removed**: Updated condition in `resources/views/admin/pages/edit.blade.php` to exclude `$isAdvisoryFrameworkBlock` (`@if(!... && !$isAdvisoryFrameworkBlock)`), cleanly eliminating the redundant description editor from this tab.
  2. **2-Cards Per Row Layout**: Converted the grid layout to a clean 2-column format (`grid-cols-1 md:grid-cols-2 gap-5`), giving each step card ample space.
  3. **Refined Step Card UI**: Reorganized each step card with a horizontal icon preview and upload bar, side-by-side Step Badge (`01`) and Step Title inputs, and spacious description textarea with luxury `#FAF8F5` accents.

---

## 👥 Who We Work With Section Layout Refinement (Editor, Buttons & Subtitle Removed)

- **Issue**: In CMS > Pages > Advisory page (`/advisory`), the "Who We Work With" section block (`#3`) displayed an unneeded Summernote WYSIWYG editor, Tagline/Subtitle input, and bottom CTA button inputs above and below the 3 Client Focus Cards, even though the frontend layout renders solely the Heading and 3 cards.
- **Solution**: Updated `resources/views/admin/pages/edit.blade.php` to exclude `$isWhoWeWorkWithBlock` (and `$isAdvisoryFrameworkBlock`) from the Tagline/Subtitle row, the WYSIWYG editor condition, and the bottom CTA button container. The tab now cleanly focuses on the section Heading and the 3 dedicated Client Focus Cards with icon preview, file upload, title, and description inputs.

---

## 🌟 Opportunities Hero WYSIWYG Editor & Frontend Rich-Text Integration

- **Issue**: In CMS > Pages > Opportunities page (`/opportunities`), the "1. Opportunities Hero" section block had its Summernote WYSIWYG Description editor suppressed because `$isOpportunitiesBlock` used a broad substring match on `'Opportunities'`, incorrectly classifying the Hero section as the 3 Featured Opportunities cards repeater. Furthermore, the frontend template rendered the description as plain escaped text (`{{ $hero['body'] }}`), preventing rich text styling.
- **Solution**:
  1. **Precise Block Classification (`admin/pages/edit.blade.php`)**: Re-scoped `$isOpportunitiesBlock` with `!$isHeroBlock` and restricted matching strictly to `FeaturedOpportunitiesSection` and `home-opportunities`.
  2. **Summernote Editor Enabled**: The Opportunities Hero block now displays the full "Description (Rich Text & Images)" Summernote editor with image upload, formatting, and real-time form synchronization.
  3. **Frontend Rich-Text Render (`pages/opportunities.blade.php`)**: Connected `$hero['body']` using `{!! $oppHeroBody !!}` inside a `.rich-text-content` container with responsive Poppins typography, and added flexible primary CTA link / anchor button handling.

---

## 🏛️ Opportunities Key Feature Pillars CMS Tab & Frontend Integration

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

---

## 🛠️ Global Section In-Place Edit Modal Fixes (Scroll & Single Close Button)

- **Issues Resolved**:
  1. **Duplicate Close Button**: Removed the outer absolute close button from `resources/views/admin/global_sections/selector_tab.blade.php`, retaining the single luxury close button inside the modal header (`resources/views/admin/global_sections/modal_form.blade.php`).
  2. **Modal Form Body Scrolling**: Adjusted `modal_form.blade.php` card container with `flex flex-col max-h-[92vh] min-h-0`, pinned the header and action footer with `shrink-0`, and enabled constrained internal vertical scrolling on the form body with `overflow-y-auto min-h-0` and `style="max-height: calc(92vh - 140px); overflow-y: auto;"`. Repeater sections of any length (e.g., Statistics Counters, Values, FAQ items) now scroll smoothly while keeping "Cancel" and "Save Section Changes" always in view.
  3. **Backdrop Click Dismissal**: Added overlay click dismiss handler so users can close the popup by clicking the shaded background outside the card.
  4. **Form ID Synchronization**: Aligned the AJAX form element ID between `modal_form.blade.php` and `selector_tab.blade.php` (`ajaxGlobalSectionEditForm`) so asynchronous section saving operates seamlessly.

---

## 🔄 Database Restoration & Schema Synchronization (17-11-2026)

- **Context**: An older live production MySQL dump was imported into the local `fs_advisory` database.
- **Executed Migrations**:
  1. `2026_11_05_000001_add_full_content_blocks_to_all_pages`: Guaranteed presence of `FullContentSection` WYSIWYG blocks across all 11 CMS pages.
  2. `2026_11_05_000002_add_faq_blocks_to_all_pages`: Guaranteed presence of `FaqSection` CRUD accordion blocks across all 11 CMS pages.
  3. `2026_11_05_000003_add_content_to_global_sections_table`: Added `content` (JSON nullable) column to the `global_sections` library table.
  4. `2026_11_17_000001_sync_opportunities_pillars_and_clean_blocks`:
     - Synchronized **Opportunities Key Feature Pillars** (`opp-pillars` / `OpportunitiesPillarsSection`) as dedicated Section 4 tab with 3 default cards (`Expert Analysis`, `Transparent Process`, `Better Decisions`).
     - Aligned **Opportunities Platform Showcase** (`opp-platform`) to Section 3 and separated from feature pillars.
     - Cleaned residual items from `opp-hero` and purged residual subtitle/body from Advisory Section 3 (`advisory-clients`).
     - Populated complete default JSON data across all 17 library global sections (`content` column).

---

## ✨ Recent Updates: Home, Services, Service Detail & Global Sections

- **Header Navigation (`resources/views/components/header.blade.php`)**:
  - Added **BUY & SELL** external link (`https://propertirs.fsadvisory.ae`) in both desktop and mobile navigation menus, opening in a new tab (`target="_blank" rel="noopener noreferrer"`).
- **Home Page (`resources/views/pages/home.blade.php`)**:
  - **Luxury Properties (`LuxuryPropertiesSection` / `home-luxury-properties`)**: Filterable properties showcase with dynamic CMS filter tabs and property cards CRUD (`resources/views/partials/luxury_properties_section.blade.php`). Description WYSIWYG is excluded from the CMS tab.
  - **Prompt Consultation Banner (`PromptConsultationSection` / `home-prompt-consultation`)**: Golden gradient consultation banner (`from-[#B89562] via-[#C5A47E] to-[#9E8250]`) with Dubai skyline line-art (`resources/views/partials/prompt_consultation_section.blade.php`), managed via Heading + Tagline/Subtitle in CMS (Description WYSIWYG excluded).
  - **Visit Our Office (`VisitOfficeSection` / `home-visit-office`)**: White-background (`bg-white`) coverflow gallery carousel placed directly above the Blog section (`resources/views/partials/visit_office_section.blade.php`) with 1 main center image, left/right peek frames, scroll arrows, and dot indicators. Managed in CMS via Heading + simple Office Gallery Images CRUD (`+ Add Image` / `Delete`).
- **Services Main Page (`resources/views/pages/services.blade.php`)**:
  - **8-Step Advisory Process (`ServicesStepsSection` / `services-steps`)**: Interactive horizontal 8-tab process showcase (`resources/views/partials/services_steps_section.blade.php`) below the Hero using custom gold PNG icons in `public/images/services-steps/step-1.png`–`step-8.png` (also displayed on each step card and image preview in CMS).
  - **The Difference (`ServicesDifferenceSection` / `services-difference`)**: Editorial 2-column numbered (`01`–`04`) section (`resources/views/partials/services_difference_section.blade.php`) below the 6 service cards, with Heading + Tagline + simple Add/Delete Heading & Content items in CMS (Description WYSIWYG excluded).
  - **Full Content Position**: `partials.full_content` (`FullContentSection`) renders directly below `#services-difference` and above the tailored consultation banner.
- **Service Detail Pages (`resources/views/pages/service-detail.blade.php`)**:
  - Each service card opens its dedicated CMS-managed detail page (`/services/{slug}`) with Hero Showcase, 4-Step Process (white cards with gold hover), What We Cover (4 scope cards), Why Property Owners Trust Us (split stats + second-line gold heading + image), 3 Trust Pillars Strip, Gold Consultation Banner, WYSIWYG Long Content, and FAQs.
- **Global Sections Library (`global_sections` & `resources/views/partials/global_sections/`)**:
  - Added reusable Global Sections with preview thumbnails under `public/uploads/global-sections/` for `buy-rent-showcase`, `luxury-properties`, `prompt-consultation`, `blog-news`, `visit-office`, `services-steps`, `services-difference`, `service-detail-process`, `service-detail-coverage`, `service-detail-trust`, `service-detail-pillars`, and `service-detail-banner`.

