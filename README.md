# FS Real Estate Advisory Platform

A premium, luxury real estate advisory web platform built for **FS Real Estate Advisory**.

---

## 🛠️ Project Stack & Tech Overview

- **Frontend**: Next.js 16 (App Router, Turbopack, TypeScript)
- **Styling**: TailwindCSS v4 with custom luxury design tokens
- **UI Design System Standard**:
  - **Corner Radius**: All cards, containers, icon boxes, badges, banner boxes, and button wrappers strictly adhere to a **6px** (`rounded-[6px]`) corner radius standard.
  - **Card Hover Effects**: Hover states feature warm cream highlights (`#FFFCF6` / `#F8F6F2`), gold stroke accents (`#D4BA8C`), and subtle elevation shadows.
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
- **Backend**: Laravel (PHP) API for consultations, strategy session bookings, and inquiries.
- **CMS**: Next.js 16 (App Router, TypeScript, TailwindCSS) minimalist light-theme content management system featuring 7 Fixed Core Website Pages (`Home`, `About`, `Advisory`, `Opportunities`, `Services`, `Insights`, `Contact`) with locked structure & editable content, plus fully flexible Dynamic Custom Pages.

---

## 📁 Repository Structure

```
fs_realestate/
├── frontend/             # Next.js App Router Frontend
│   ├── src/
│   │   ├── app/          # Pages (/about, /advisory, /opportunities, /services, /insights, /market-insights, /contact)
│   │   ├── components/   # Modular UI components (Header, Footer, HeroSections, Cards, BookingModal, etc.)
│   └── public/           # Static media assets & images
├── CMS/                  # Next.js CMS Dashboard UI
│   ├── src/
│   │   ├── app/          # CMS App Router Pages
│   │   ├── components/   # Sidebar, Topbar, Block Editor, Views, Modals
│   │   └── types/        # CMS Page & Block Type Definitions
│   ├── scoop.md          # CMS Design Requirements Prompt
│   └── README.md         # Detailed CMS Documentation & Changelog
└── backend/              # Laravel Backend API
```

---

## 🌐 Pages Overview

### 1. Home Page (`/`)
- `Header`: Navigation & strategy session booking modal trigger.
- `HeroSection`: Primary luxury hero overview.
- `HomeStatsSection`: Statistics bar (500+ Families Advised, AED 1.2B+ Transaction Value, 100% Client-First Approach, 10+ Years Experience).
- `WhoWeAreHomeSection`: *"We don't sell properties. We build strategies."* overview with custom feature icons.
- `InsightsSection`: Research highlights.
- `Footer`: Global site footer.

### 2. About Page (`/about`)
- `AboutHeroSection`: Hero presentation.
- `StatsSection`: Statistics bar.
- `AboutSection`: Breakdown of **Our Values** and **Our Markets** (Dubai, Karachi, Miami).

### 3. Advisory Page (`/advisory`)
- Strategy advisory framework, core areas, and client banners.

### 4. Opportunities Page (`/opportunities`)
- `OpportunitiesHeroSection`: Hero overview (600px height).
- `OpportunitiesSection`:
  - **Explore Opportunities By**: 3 category cards (*Family Living*, *Investment*, *Luxury*) with 6px corner radius and aligned icons (`Layer_1.png`, `Layer_1 (1).png`, `Layer_1 (2).png`).
  - **Dedicated Platform Banner**: MacBook Pro mockup (`laptopimg.png` + `laptop_Ss.png`) with gold accent layer and 6px corner radius.
  - **3 Feature Pillars**: *Expert Analysis* (`expert_analysis.png`), *Transparent Process* (`transparent.png`), and *Better Decisions* (`better_dec.png`) with `#F8F6F2` icon boxes and 2-line text.

### 5. Services Page (`/services`)
- `ServicesHeroSection`: Hero overview (613px height).
- `ServicesDisciplinesSection`:
  - **Main Heading**: Playfair Display Light **42px** (*"Every service your investment in the UAE will ever need, under one advisory"*).
  - **Subtitle**: Inter Light **18px**, `#858585` (*"Six disciplines, one point of contact nothing gets missed."*).
  - **6 Service Containers**: 6px corner radius, `#E7E7E7` stroke, `#FFFCF6` / `#F8F6F2` hover state, Cinzel bold numbers, `#F5F1E8` icon box background, Playfair medium heading, Inter text, and *"Learn More →"* action.
  - **CTA Banner**: *"Need A Service Tailored To Your Needs?"* banner box featuring the `#C7C7C7` FS monogram watermark (`fs.png`) at 100% opacity in the right corner.

### 6. Insights Page (`/insights`)
- `InsightsHeroSection`: Hero section (613px height) with *"EXPLORE ALL INSIGHTS"* button linked to `/market-insights`.
- `InsightsCardsSection`: 4 research cards with 2-line titles.

### 7. Market Insights Page (`/market-insights`)
- `MarketInsightsHeroSection`: Dedicated hero section (613px height, `marketinsight_hero.png`).
- **Filter Tabs Box**: Filter buttons (*"VIEW ALL INSIGHTS"*, *"MARKET OUTLOOK"*, *"INVESTMENT GUIDES"*, *"BUYER GUIDES"*, *"COMMUNITY INSIGHTS"*, *"LEGAL & TAX"*) with `#BFA16A` hover state.
- **4 Cards Grid**: Featuring `marketoutlook2.png`, `buyersguide2.png`, `investment guide.png`, and `community spotlight.png` with `#FFFCF6` hover color and top-left category badges.

### 8. Contact Page (`/contact`)
- **Left Column**: *"FREE 30-MINUTE CONSULTATION"* tagline, *"LET'S BUILD YOUR PROPERTY STRATEGY"* heading, description, and contact list (Phone: `+971 50 133 4567`, Email: `info@fsadvisory.ae`, Office: Business Bay Dubai, Hours: Mon-Fri 9AM-6PM).
- **Right Column**: *"Book your strategy session"* form card with WhatsApp quick-message CTA box.

---

## 📱 Responsiveness & UX Standards

- **Mobile First & Responsive Design**: All pages, hero sections, navigation drawers, card grids, banner containers, and forms are fully responsive across mobile, tablet, and desktop breakpoints (`<640px`, `md:768px`, `lg:1024px`, `xl:1280px`).
- **Touch-Friendly Controls**: Interactive buttons, form inputs, dropdowns, and mobile menu toggles optimized for touch devices.

---

## 🚀 Getting Started

### Frontend Development
```bash
cd frontend
npm install
npm run dev
```

### CMS Development
```bash
cd CMS
npm install
npm run dev
```

### Production Build Verification
```bash
cd frontend
npm run build

cd ../CMS
npm run build
```
