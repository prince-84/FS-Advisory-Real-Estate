# CMS Dashboard UI — Design Prompt

## Prompt (copy-paste ready)

Design a simple, clean, and user-friendly **CMS (Content Management System) dashboard UI** for managing a website's content. Follow these requirements exactly:

### 1. Overall Style
- **Light theme only** — white as the primary background.
- **Maximum 2 colors total**: White + one accent color (e.g., blue, green, or black). No third color except neutral grays for text/borders.
- Minimal, uncluttered, generous white space.
- Modern sans-serif font (e.g., Inter, Poppins, or system font).
- Rounded corners on cards/buttons for a soft, friendly feel.

### 2. Layout Structure
- **Left sidebar navigation** (fixed, collapsible):
  - Dashboard/Home
  - Pages (dynamic list of all website pages)
  - Add New Page (+ button)
  - Media Library
  - Settings
  - Logout
- **Top bar**: Website name/logo on left, search bar in center, user profile avatar on right.
- **Main content area**: Changes based on selected sidebar item.

### 3. Dashboard (Home) Screen
- Quick stats cards at top: Total Pages, Last Updated, Published vs Draft count.
- Below: a table/list of all pages with columns — Page Name, Status (Published/Draft), Last Edited, Actions (Edit / View / Delete).
- A prominent **"+ Create New Page"** button (top right).

### 4. Dynamic Page Creation
- Clicking "+ Create New Page" opens a simple form:
  - Page Title (input)
  - URL Slug (auto-generated from title, editable)
  - Page Template selector (Blank, Home, About, Contact, Blog, etc.)
  - Save as Draft / Publish buttons
- New pages should automatically appear in the "Pages" list and in sidebar navigation without manual coding.

### 5. Page Editing Screen
- Simple **block-based / section-based editor** (drag-and-drop or click-to-edit):
  - Add Text Block
  - Add Image Block
  - Add Button/Link Block
  - Add Section/Container
- Each block should be editable inline (click text to edit directly).
- Right-side panel: block settings (font size, alignment, color from the 2-color palette, spacing).
- Top bar of editor: Save, Preview, Publish buttons.
- Undo/Redo option.

### 6. Interaction & UX Principles
- Everything should be achievable in **max 2–3 clicks**.
- Use icons + labels together (not icons alone) for clarity — beginner-friendly.
- Confirmation modals for delete actions.
- Autosave indicator ("Saved" / "Saving...") while editing.
- Fully responsive — should work on tablet/desktop admin view.

### 7. Deliverables Expected
- Dashboard/Home screen
- Pages list screen
- Add New Page modal/form
- Page Editor screen (with block editing UI)
- Settings screen (basic)

---

## Notes for Use
- Paste the **Prompt** section above into your design tool (Figma AI, v0.dev, Uizard, or even Claude/ChatGPT) to generate wireframes or actual UI screens.
- If using a code-generation tool, you can add: *"Generate this as an HTML/React admin dashboard using Tailwind CSS."*
- Keep swapping the accent color only — never introduce a 3rd color anywhere (buttons, tags, charts should all use shades/tints of the single accent color).
