# DESIGN.md — Editorial Tech & AI News Portal

## 1. Visual Direction & Aesthetic
- **Concept:** Modern Digital Broadsheet (inspired by *MIT Technology Review*, *Bloomberg*, and *Rest of World*).
- **Core Philosophy:** High-contrast editorial authority, crisp typographic hierarchy, and zero visual clutter. Content and readability come first.
- **Surface Treatment:** Flat, tactile paper-like canvas using `1px` hairline dividers instead of heavy drop shadows or floating cards.

## 2. Color System
- **Canvas Background:** `#FAF9F6` (Warm Alabaster — reduces eye strain for long-form reading)
- **Elevated Surface:** `#FFFFFF` (Pure White — for sticky navigation and modals)
- **Primary Ink (Headlines & Body):** `#121212` (Deep Charcoal Black)
- **Secondary Text (Excerpts):** `#4B5563` (Neutral Slate)
- **Muted Metadata (Dates, Read Time):** `#71717A` (Zinc Gray)
- **Hairline Borders & Dividers:** `#E4E4E7` (Crisp `1px solid` rules)
- **Primary Brand Accent:** `#C83E2B` (Editorial Vermilion — used strictly for category kickers, breaking badges, and active hover states)
- **Footer / Dark Contrast Band:** `#121212` background with `#FAF9F6` text

## 3. Typography (Google Fonts)
- **Headlines & Masthead (`font-serif`):** `'Newsreader'`, Georgia, serif
  - H1 (Lead Hero): `clamp(2rem, 3.5vw, 3rem)`, font-weight `700`, line-height `1.12`, letter-spacing `-0.025em`
  - H2 (Section & Card Titles): `1.25rem` – `1.5rem`, font-weight `600`, line-height `1.25`, letter-spacing `-0.015em`
- **Article Body & UI (`font-sans`):** `'Plus Jakarta Sans'`, system-ui, sans-serif
  - Article Body: `1.0625rem` (`17px`), line-height `1.75`, color `#1F2937`
- **Kickers, Timestamps & Tags (`font-mono`):** `'JetBrains Mono'`, monospace
  - Size: `0.75rem` (`12px`), uppercase, letter-spacing `0.06em`

## 4. Layout & Grid Architecture
- **Container:** Max-width `1280px` (`max-w-7xl`), horizontal padding `1.25rem` (mobile) to `2rem` (desktop).
- **Header / Masthead:**
  - Top utility bar: Current date (mono), quick links (*About*, *Editorial Policy*), and minimal search input.
  - Main bar: Bold serif publication logo on the left/center, clean horizontal category navigation (`AI`, `Software Dev`, `Open Source`, `Hardware`, `Guides`), and sharp `1px solid #121212` bottom border.
- **Homepage Grid (Asymmetric Editorial Layout):**
  - **Above the Fold (12-column grid):**
    - *Left (7 cols):* Lead Feature Story with `16:9` crisp thumbnail, `#C83E2B` category kicker, large serif headline, 2-line deck/excerpt, and author + timestamp.
    - *Right (5 cols):* "Latest Wire" vertical feed — 4 compact stories separated by `1px solid #E4E4E7` dividers (small `4:3` square-ish thumbnails on the right, tight serif headlines on the left).
  - **Category Sections:** 3-column or 4-column grid separated by horizontal rules (`<hr>`), never boxed inside rounded cards.
- **Article Detail Page (SEO & E-E-A-T Optimized):**
  - Centered single-column reading measure capped at `68ch` (`max-w-prose`) for optimal eye tracking.
  - Visible **Author Box** below the headline and at the end of the article (avatar, name, short bio, role) for Google E-E-A-T credibility.
  - Breadcrumb navigation (`Home / Category / Article Title`) at the top.

## 5. Monetization & AdSense Slots (Zero CLS)
Reserve explicit space for ad containers so layout shift (`CLS`) stays near `0`:
- **Header Leaderboard (`728x90` / responsive):** Centered container above main nav with `min-h-[90px]`.
- **In-Article Slot:** Inserted cleanly after paragraph 3 and paragraph 7 with vertical margin `my-8`.
- **Sidebar Sticky Slot (`300x250` or `300x600`):** Placed in the right rail on desktop views (`lg:col-span-4`).
- **Styling:** Subtle `#F4F4F5` background fill, `1px solid #E4E4E7` border, and a tiny `10px` monospace label `"ADVERTISEMENT"` centered above the frame.

## 6. Interactive States & Motion
- **Links & Headlines:** Subtle underline decoration (`underline-offset-4`) or shift to `#C83E2B` on hover (`150ms ease`).
- **Images:** Gentle `scale-[1.02]` zoom inside `overflow-hidden` frame on hover (`300ms ease-out`). Never use circular avatars larger than `48px` or arbitrary image masks.
- **Buttons & Inputs:** Sharp corners (`rounded-none` or `rounded-sm` max `2px`) to maintain an editorial print feel.

## 7. Strict Anti-Patterns (Do Not Use)
- **NO** generic SaaS card grids with `rounded-2xl`, `shadow-lg`, or white boxes floating on gray backgrounds.
- **NO** purple, indigo, or neon gradients anywhere in the UI.
- **NO** glassmorphism (`backdrop-blur`), floating chatbots, or decorative background blobs.
- **NO** unoptimized images; enforce `aspect-video` (`16:9`) or `aspect-[4/3]` with `object-cover` and `loading="lazy"` below the fold.