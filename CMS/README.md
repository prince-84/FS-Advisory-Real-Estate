# FS Real Estate Advisory — CMS Dashboard (Next.js)

A clean, light-themed Content Management System (CMS) UI dashboard built with **Next.js 16 (App Router)**, **TypeScript**, and **Tailwind CSS**.

---

## 🎯 Design Specification & Theme Rules

Adhering strictly to the guidelines defined in `scoop.md`:

1. **Light Theme Only**:
   - Pure White (`#FFFFFF`) background for cards/containers, combined with clean slate backgrounds (`#F8FAFC`).
2. **Strict 2-Color Palette**:
   - **Primary Background**: White (`#FFFFFF`) / Light Slate (`#F8FAFC`)
   - **Accent Color**: Royal Blue (`#2563EB` / `#1D4ED8`)
   - **Neutral Grays**: slate text (`#0F172A`, `#64748B`) and slate borders (`#E2E8F0`).
3. **UX & Micro-Interactions**:
   - Max 2–3 clicks for any action.
   - Icons + clear text labels throughout.
   - Confirmation modal for delete operations.
   - Live block editing, inline setting adjustments, and autosave indicators.

---

## 🚀 Key Features Implemented

### 1. Collapsible Left Sidebar Navigation
- **Website Brand Badge**: FS Advisory CMS logo and version.
- **Main Menu Links**: Dashboard/Home, Pages list (with dynamic page count), Add New Page button, Media Library, Settings, Logout.
- **Dynamic Pages Submenu**: Automatically renders every website page dynamically created by the user without any manual code edits.

### 2. Top Navigation Bar
- **Site Title & Route indicator** (`fs-realestate-advisory.ae`).
- **Global Search Bar**: Instant search across page titles, slugs, and templates.
- **Quick Action**: Prominent `+ Create Page` trigger button.
- **Admin User Profile**: User avatar and notification status indicator.

### 3. Dashboard (Home Screen)
- **Quick Stats Cards**:
  - Total Pages count
  - Published Pages count
  - Draft Pages count
  - Last Activity timestamp
- **Website Pages Directory Table**: Columns for Page Title & Slug, Template Type, Status Badge (Published / Draft), Last Edited, and Actions (`Edit`, `View`, `Delete`).

### 4. Pages Management View
- View mode switcher: **Table View** vs **Grid View**.
- Status filters: Filter by **All Pages**, **Published**, or **Drafts**.
- Full page list with block counts and action buttons.

### 5. Dynamic Page Creation (`+ Create New Page` Modal)
- **Page Title Input**.
- **Auto-generated URL Slug**: Automatically slugifies page titles in real-time (editable).
- **Template Selector**: Choose from *Home, About, Advisory, Services, Insights, Contact, or Blank*.
- **Save as Draft** / **Publish Immediately** actions.
- Automatically appends newly created pages into the sidebar and directory tables.

### 6. Interactive Block-Based Page Editor (`PageEditorView`)
- **Block Palette Toolbar**: Add Text Block, Image Block, Button/Link Block, or Container Section.
- **Inline Canvas Editing**: Edit headlines and body text directly inside the canvas.
- **Right Block Inspector Panel**: Customize font alignment (Left/Center/Right), background color (White / Accent Light), text content, link routes, and image URLs.
- **Block Controls**: Reorder blocks up/down or delete blocks.
- **Editor Controls**: Undo/Redo history stack, Live Preview Modal, Autosave indicator (`Saved` / `Saving...`), Save Draft, and Publish actions.

### 7. Media Library Screen (`MediaLibraryView`)
- Upload asset simulation.
- Search images by name.
- Copy Image URL to clipboard action with feedback.

### 8. Settings Screen (`SettingsView`)
- General site info (Website Title, Tagline).
- Design system rule overview (2-Color Theme lock display).
- Maintenance Mode toggle switch.

---

## 🛠️ Project Setup & Commands

### Running CMS Locally
```bash
cd CMS
npm run dev
```
Access the CMS dashboard at `http://localhost:3001`.

### Build & Verification
```bash
cd CMS
npm run build
```

---

## 📝 Change Log & Updates

- **v1.0.0 (Initial CMS UI Release)**:
  - Complete Next.js App Router setup in `CMS/` directory.
  - Implemented Sidebar, Topbar, DashboardView, PagesView, CreatePageModal, DeleteConfirmModal, PageEditorView, MediaLibraryView, and SettingsView.
  - Strictly enforced Light Theme & 2-Color Palette (`#FFFFFF` + `#2563EB`).
  - Verified static generation and TypeScript compilation cleanly.

- **v1.1.0 (Core Fixed Pages & Dynamic Separation)**:
  - **7 Core Website Pages (Fixed Structure)**:
    - *Home Page (`/`)*, *About Us (`/about`)*, *Advisory Services (`/advisory`)*, *Opportunities (`/opportunities`)*, *Services (`/services`)*, *Market Insights (`/insights`)*, and *Contact Us (`/contact`)*.
    - Locked structure matching real frontend layout components (`HeroSection`, `HomeStatsSection`, `OpportunitiesSection`, `ServicesDisciplinesSection`, etc.).
    - Deletion protection enabled (cannot be deleted).
    - Fully editable copy, headlines, descriptions, button routes, and assets.
  - **Dynamic Custom Pages**:
    - Any newly created page via `+ Add Dynamic Page` is fully flexible with arbitrary blocks, movable sections, and deletion support.
- **v1.2.0 (Collapsible Sidebar Dropdowns)**:
  - Converted `Core Pages` and `Dynamic Pages` sidebar lists into interactive collapsible dropdown accordions.
  - Added Chevron toggle indicators (`ChevronDown` / `ChevronRight`) with smooth expand/collapse states.
  - Enhanced badge displays with page counts and status tags.
  - Refined "+ Add Dynamic Page" button label formatting.
- **v1.3.0 (Pages & Stats Dropdown in Topbar)**:
  - Transformed the 4 Stats Cards section (`Total Pages`, `Core Pages`, `Dynamic Pages`, `Published`) into an interactive **Pages & Stats Dropdown Menu** positioned in the Topbar right next to the search bar (replacing the standalone create page button).
  - Built-in quick page jump list for Core and Dynamic pages directly inside the dropdown.
  - Integrated "+ Create New Dynamic Page" quick action button inside the dropdown footer.
  - Added click-outside auto-close functionality and smooth micro-animations.
- **v1.4.0 (Dashboard Streamlining)**:
  - Removed duplicate 4-card stats section from the Dashboard page body to keep the main view clean, elegant, and minimal.
  - Maintained complete stats and navigation functionality exclusively in the Topbar dropdown menu.
- **v1.5.0 (Clean Dropdown & Button UI)**:
  - Removed `7 Core` / `0 Dynamic` tag badges from the Topbar button to achieve a neat, clean button style (`Pages & Stats`).
  - Removed the `Core Website Pages` and `Dynamic Custom Pages` page link lists from inside the dropdown menu, leaving a focused, compact popup dedicated exclusively to the 4 stats cards (`Total Pages`, `Core Pages`, `Dynamic Pages`, `Published`) and dynamic page creation.
- **v1.6.0 (Section Tabs, Multi-Image Management & Show/Hide Toggles)**:
  - **Sections Tabs Navigation**: Page sections are now neatly organized into an interactive tab bar at the top of the Page Editor canvas (`All Sections` overview tab + individual section tabs with badges for visibility and image counters).
  - **Section Visibility Toggle (Show / Hide)**: Admins can now toggle any section to `Visible` or `Hidden` with 1 click. Hidden sections are excluded from the live website preview and clearly flagged with an amber badge/banner.
  - **1 or More Images per Section**: Added a full image gallery manager for every section on the canvas and in the right Section Inspector panel. Supports adding multiple images, real-time URL updates, thumbnails, alt text, and captions.
- **v1.7.0 (Hydration Error Fix)**:
  - Added `suppressHydrationWarning` to `<html>` and `<body>` tags in `CMS/src/app/layout.tsx` to prevent browser extensions (e.g. password managers, translators) from triggering React SSR hydration mismatches.
  - Added client-side mounting protection in `page.tsx` for seamless rendering.
- **v1.8.0 (Live Frontend Hero Section Alignment)**:
  - Synchronized Home Page Hero Section data to match live frontend design exactly:
    - Subtitle / Tagline: `ADVISORY FIRST. ALWAYS.`
    - Headline: `BETTER ADVICE. STRONGER DECISIONS. LASTING VALUE.`
    - Body: `Independent real estate advisory and curated opportunities for families and investors across the UAE and beyond.`
    - Primary CTA: `BOOK CONSULTATION` (`/contact`)
    - Secondary CTA: `EXPLORE OPPORTUNITIES` (`/opportunities`)
    - Asset: Attached `/home_hero.png` (Luxury Villa & Skyline Showcase) copied into `CMS/public/`.
  - Added support for editing both primary and secondary button labels/routes in the Page Editor and rendering both buttons side-by-side in Live Preview.

- **v1.9.0 (Live Frontend 3rd Section Alignment - "Who We Are")**:
  - **100% Match with Live Section 3 (`WhoWeAreHomeSection.tsx`)**:
    - **Subtitle / Tagline**: `WHO WE ARE`
    - **Main Headline**: `We don't sell properties. We build strategies.`
    - **Body Copy**: `Our role is to understand your goals, analyse the market and guide you with independent advice that puts your interests first.`
    - **3 Feature Pillars**:
      1. `Goal-Focused` — `Solutions aligned with your vision` (Icon: `/g.png`)
      2. `Market Insight` — `Data-driven analysis for confident decisions` (Icon: `/mar.png`)
      3. `Independent advice` — `Unbiased guidance that protects your Intersets.` (Icon: `/ind.png`)
    - **CTA Button**: `LEARN MORE ABOUT US` (`/about`)
    - **Attached Showcase Image**: `/whoweare.png` (Prime Villa & Pool feature asset).
  - **Full Features & Pillars Editor**:
    - Canvas block now features a dedicated **Key Features & Pillars** manager where each item's title, description, and icon asset path can be edited, added, or removed.
    - Right Inspector panel updated with an active **Key Features** editing block.
    - **Live Preview Modal** renders the exact 2-column layout matching the frontend (left: Tagline, Playfair-style heading, description, 3 feature columns, gold CTA button; right: high-res `/whoweare.png` image).

- **v1.10.0 (Live Frontend 4th Section Alignment - "Featured Opportunities")**:
  - **100% Match with Live Section 4 (`FeaturedOpportunitiesSection.tsx`)**:
    - **Subtitle / Tagline**: `FEATURED OPPORTUNITIES`
    - **Main Headline**: `Curated opportunities for your goals.` (Line 1: `Curated opportunities`, Line 2: `for your goals.`)
    - **Action Button / Header Link**: `View Opportunity` (`/opportunities`)
    - **3 Curated Opportunity Cards**:
      1. **The Valley**:
         - Score: `92 FS SCORE`
         - Developer: `By Emaar`
         - Category Badge: `FAMILY LIVING`
         - Description: `A master-planned community designed for modern families.`
         - Card Image: `/the vally.png`
      2. **Grand Polo Club & Resort**:
         - Score: `89 FS SCORE`
         - Developer: `By Emaar`
         - Category Badge: `LIFESTYLE`
         - Description: `Inspired by equestrian living and crafted for exceptional lifestyles.`
         - Card Image: `/grndpolo.png`
      3. **Dubai Hills Estate**:
         - Score: `87 FS SCORE`
         - Developer: `By Emaar`
         - Category Badge: `FAMILY LIVING`
         - Description: `Green spaces, great schools and connected living.`
         - Card Image: `/dubaihill.png`
  - **Opportunity Card Editor Capabilities**:
    - Both the Canvas card and Right Inspector now support editing all opportunity card properties: Project Title, Developer/Subline, FS Score, Category Tag Badge, Description, Card Image URL, and Route.
    - Added support for adding/removing individual opportunity cards.
    - **Live Preview Modal** renders the exact 3-column card grid matching the live frontend screenshot, including the floating `FS SCORE` badge over each asset, developer attribution, category tag pill, and `View Opportunity →` link.

- **v1.11.0 (Live Frontend 5th Section Alignment - "Market Insights")**:
  - **100% Match with Live Section 5 (`InsightsSection.tsx`)**:
    - **Subtitle / Tagline**: `MARKET INSIGHTS`
    - **Main Headline**: `Intelligence that drives better decisions.`
    - **Action Button / Header Link**: `Explore All Insights` (`/insights`)
    - **4 Market Insight Cards**:
      1. `Market Outlook` (`dubai real estate market outlook 2024`, `/outlook.png`)
      2. `Investment Guide` (`villa vs apartment: which is right for you?`, `/invest.png`)
      3. `Buyer Guide` (`understanding payment plans in dubai`, `/buyer.png`)
      4. `Community Spotlight` (`why family living communities are in demand`, `/spotlight.png`)
  - **Insights Card Editor & Preview Capabilities**:
    - Canvas block displays a responsive 4-column cards editor (`Market Insights Cards (4)`).
    - Right Inspector panel updated with an Insight Card configuration block.
    - **Live Preview Modal** renders the exact 4-card grid matching the frontend screenshot.

- **v1.12.0 (Sections Box Navigation & Horizontal Scrollbar Removal)**:
  - **Replaced Scrolling Tabs with Responsive Box Badges**:
    - Converted the single-line overflowing horizontal tabs into clean, wrap-friendly box buttons (`flex-wrap items-center gap-2`).
    - Formatted section names into concise, elegant box labels:
      - `All Sections (5)`
      - `1. Hero`
      - `2. Stats Bar`
      - `3. Who We Are`
      - `4. Opportunities`
      - `5. Insights`
    - Removed `overflow-x-auto` completely from the navigation bar, permanently eliminating the horizontal scrollbar.
    - Added CSS utility `.no-scrollbar` to suppress any unwanted scrollbars while preserving full responsive wrapping.
    - Preserved active states, image count badges (`🖼️`), visibility badges (`Hidden`), and full titles on hover tooltips.

- **v1.13.0 (Live Frontend About Page Hero Section Alignment)**:
  - **100% Match with Live About Hero (`AboutHeroSection.tsx`)**:
    - **Subtitle / Tagline**: `ABOUT FS ADVISORY`
    - **Main Headline**: `WE EXIST TO BRING CLARITY, INTEGRITY AND STRATEGY TO REAL ESTATE DECISIONS.`
      - Line 1: `WE EXIST TO BRING CLARITY,`
      - Line 2: `INTEGRITY AND STRATEGY TO`
      - Line 3: `REAL ESTATE DECISIONS.` (Gold accent `#C5A47E`)
    - **Body Copy**:
      - `FS Advisory was founded on a simple belief — that real estate decisions are too important to be based on sales pressure or incomplete information.`
      - `We are here to guide families and investors to build wealth and a better life through property.`
    - **Action Button / CTA**: `READ MORE` (`/contact`)
    - **Hero Asset**: `/about_hero.png` (Office Reception with FS Advisory branding).
  - **Live Preview Modal**:
    - Enhanced to render the full office reception hero view with smooth gradient overlay blend and gold `READ MORE` button.






