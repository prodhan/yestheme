# YES Financial Services Custom WordPress Theme


## 0. Non-negotiable rules (read every session)

1. **Performance is the top priority.** Every decision must serve Google PageSpeed / Core Web Vitals. Target **90+ on mobile and desktop**, green LCP / CLS / INP. If a feature hurts performance, flag it and propose a lighter alternative before building.
2. **No page builder.** No Elementor, no Astra, no Bootstrap, no Tailwind runtime, no jQuery. Vanilla PHP, vanilla CSS, vanilla JS only.
3. **No paid plugins.** ACF Pro is **not** allowed. Use the free content model defined in section 4 (native Gutenberg blocks + block patterns + theme-registered post meta). Spend zero money.
4. **Minimal plugins overall.** Final plugin set: Contact Form 7, Rank Math (free), the client's own mortgage/pension calculator plugin, and one lightweight cache plugin. Nothing else.
5. **Icons:** inline SVG sprite only. No icon fonts (no Font Awesome, no Dashicons on the front end). **No emoji anywhere** in code, UI, or content.
6. **Single language:** English (en-IE). No multilingual scaffolding.
7. **Always check the live design first.** Before building or restyling any section, **fetch and review the current live site** so your output stays consistent with the latest content/colours:
   - Home: https://yes.ie
   - Service pages: https://yes.ie/pensions/ , https://yes.ie/investment/ , https://yes.ie/savings/ , https://yes.ie/insurance/
   - Contact: https://yes.ie/contact/
   - Blog: https://yes.ie/blog/
   The live site is the **source of truth for content and brand**, but the layout may be modernised (see section 6).
8. **Accessibility:** semantic HTML5, WCAG 2.1 AA contrast, keyboard-operable nav/modal/accordion, visible focus states, alt text.
9. **Work in small, verifiable steps.** After each phase, run a quick self-check (PHP lints, no console errors, valid HTML) and summarise what changed. Do not batch unrelated changes.

---

## 1. Project context

- **Client:** YES Financial Services (yes.ie) — independent financial advisors in Ireland. Pensions, investments, savings, life insurance / income protection, and mortgage advice. Regulated by the Central Bank of Ireland.
- **Replacing:** an Astra + Elementor + Header/Footer Elementor + Font Awesome + multi-font + Google Reviews widget + asset-cleanup + WP-Optimize stack (~63 requests on the homepage). All of this is being removed.
- **Dev environment:** local site at `wordpress.test` (Local/local-by-flywheel style). WordPress latest, PHP 8.1+.
- **Deliverable:** a standalone classic theme named `yes-theme`. Not a child theme.

---

## 2. Brand system (extracted from live site — confirm against live before finalising)

Define all of these as CSS custom properties in `:root`. Mirror them in `theme.json` so the block editor matches the front end.

### Colours

| Token | Hex | Use |
|---|---|---|
| `--c-primary` | `#10898d` | Primary teal — buttons, links, accents |
| `--c-primary-dark` | `#046169` | Hover / darker teal |
| `--c-primary-deep` | `#032f3c` | Deep teal — dark sections, footer |
| `--c-primary-alt` | `#217b7e` | Secondary teal tint |
| `--c-ink` | `#1a1a1a` | Headings / primary text |
| `--c-body` | `#67757f` | Body / muted text |
| `--c-accent` | `#1a5ce0` | Accent blue |
| `--c-surface` | `#f7f8f8` | Light section background |
| `--c-surface-2` | `#fafafa` | Alternating background |
| `--c-border` | `#eaeaea` | Hairlines |
| `--c-white` | `#ffffff` | Base |

### Typography

- **Headings:** Poppins — weights **400, 600 only**.
- **Body:** Inter — weights **400, 600 only**.
- **Self-host** both as WOFF2, subset `latin`, `font-display: swap`. Preload the two most-used weights. **Do not** load Roboto or Roboto Slab (the old site loaded them unused).
- Fluid type with `clamp()`. No JS for responsive sizing.

### Layout tokens

- Container max-width ~1200px, 16px gutters.
- 8px spacing scale; section padding via one `--section-pad` token using `clamp()`.

---

## 3. Theme file structure

```
yes-theme/
├── style.css                 # theme header meta only
├── functions.php             # bootstrap + includes
├── theme.json                # editor palette, fonts, spacing (matches CSS tokens)
├── inc/
│   ├── setup.php             # theme supports, menus, image sizes
│   ├── enqueue.php           # ONE css + ONE js; conditional + critical CSS inline
│   ├── cleanup.php           # dequeue emojis, block-library bloat, oEmbed, jQuery, dashicons (front)
│   ├── blocks.php            # register block patterns + block styles + block-bindings/meta
│   ├── meta.php              # register post meta + a tiny meta box where structured input is needed
│   ├── schema.php            # JSON-LD: Organization/FinancialService, Article, FAQPage, Breadcrumb
│   ├── reviews.php           # Google reviews fetch + transient cache + render (section 5)
│   └── cf7.php               # callback modal markup + conditional CF7 asset loading
├── assets/
│   ├── css/
│   │   ├── critical.css      # above-the-fold, inlined in <head>
│   │   └── main.css          # everything else, loaded non-blocking
│   ├── js/
│   │   └── main.js           # nav toggle, modal, accordion, counters, lazy reviews, TOC
│   ├── fonts/                # Poppins + Inter WOFF2 (2 weights each)
│   └── icons/sprite.svg      # inline SVG icon sprite
├── patterns/                 # PHP block patterns (section 4)
│   ├── hero.php
│   ├── services-grid.php
│   ├── steps.php
│   ├── stats.php
│   ├── testimonials.php
│   ├── faq.php
│   ├── cta-banner.php
│   └── two-column.php
├── template-parts/
│   ├── card-post.php
│   └── modal-callback.php
├── header.php
├── footer.php
├── front-page.php
├── page.php
├── single.php
├── home.php                  # blog index (posts page)
├── archive.php
├── search.php
├── 404.php
└── index.php
```

---

## 4. Content model — FREE, no ACF Pro

**Primary engine: native Gutenberg blocks + custom block patterns + block styles.** This is zero-cost, zero extra runtime, fastest, and gives editors drag-and-reorder "sections" exactly like a builder — using core blocks (Group, Columns, Heading, Paragraph, Buttons, Image, Cover) wrapped into branded **block patterns**.

Rules for the content model:

1. **Build each homepage/service section as a registered block pattern** in `/patterns/*.php` (see list below). Each pattern uses only **core blocks** with the theme's block styles and CSS classes. Editors insert a pattern, then edit the text in place — this is the "dynamic section texts" requirement, met with zero plugins.
2. **Register matching block styles and a small set of `theme.json` settings** so patterns render correctly in the editor and on the front end with identical CSS.
3. Where a section needs **structured, repeatable, non-freeform data** (e.g. stat counters with a numeric target + suffix, or FAQ items that must also feed FAQ schema), prefer **core blocks** first. Only if structured input is genuinely needed, register **post meta** + a minimal native meta box in `meta.php` (no ACF). Keep this to the absolute minimum.
4. **Do not** install Meta Box, Carbon Fields, or any field plugin unless you hit a wall — if you think you need one, stop and flag it for the user with the performance trade-off, do not install it unilaterally.
5. FAQ content must be machine-readable so `schema.php` can emit `FAQPage` JSON-LD. Use a dedicated FAQ block pattern with a consistent markup contract (e.g. `<details>`/`<summary>` or a documented class structure) that `schema.php` parses, OR store FAQs in post meta and render both the HTML and the schema from the same source. Choose the source-of-truth approach and document it.

### Block patterns to build (covers current + modern layout)

| Pattern | Purpose | Notes |
|---|---|---|
| `hero` | Page hero | eyebrow, H1, subtext, primary CTA, callback CTA, optional bg image; hero image `fetchpriority="high"` |
| `services-grid` | Services cards | Pensions / Investment / Savings / Insurance / Mortgage; SVG icon + title + text + link |
| `steps` | "How it works" 3-step process | numbered steps |
| `stats` | Stat counters | €500m+ funds, 20+ years, 5,000+ clients; animate with IntersectionObserver |
| `testimonials` | Google reviews block | renders cached live reviews (section 5), lazy-loaded |
| `faq` | FAQ accordion | feeds FAQPage schema; accessible `<details>` or ARIA accordion |
| `cta-banner` | Conversion banner | teal/deep variants; button can open callback modal |
| `two-column` | Text + image | image side toggle (block style) |

Provide a `block style` or pattern variant for light/teal/deep section backgrounds so pages alternate cleanly.

---

## 5. Live Google Reviews — no plugin, cached

Requirement: show **live Google reviews**, sourced from Google, **lazy-loaded and cached**, with no third-party widget plugin.

Implement in `inc/reviews.php`:

1. Use the **Google Places API** (`places.googleapis.com` Place Details, `reviews` + `rating` + `userRatingCount` fields). The API key and Place ID are supplied by the user (see the user guide) and read from `wp-config.php` constants — **never hardcode the key**:
   ```php
   define( 'YES_GOOGLE_PLACES_API_KEY', '...' );
   define( 'YES_GOOGLE_PLACE_ID', '...' );
   ```
2. Fetch server-side with `wp_remote_get()`. **Cache the response in a transient** (`set_transient`) for **12–24 hours** so the API is hit at most once or twice a day (also respects Google's caching terms). Add a manual "refresh reviews" action (admin-post or WP-CLI) for on-demand refresh.
3. **Render server-side** into the testimonials block markup (no client-side Google script on the critical path) — this keeps CWV clean. If you must lazy-load, render a placeholder and hydrate the cached HTML via IntersectionObserver; do not inject Google's heavy widget JS.
4. Store/display: reviewer name, rating (render as accessible SVG stars), text, relative time, overall rating + count. Link to the Google reviews page.
5. Handle failure gracefully: if the API call fails, serve the last good cached copy; if none, hide the section cleanly (no layout shift).
6. Respect Google's branding/attribution requirements in the rendered output.

Document the exact API fields used and the cache TTL in code comments.

---

## 6. Design direction — modern financial look

The user is open to a **cleaner, more modern** design within the existing brand colours. Apply:

- Generous whitespace, strong type hierarchy (Poppins headings), confident teal accents on a mostly white canvas with deep-teal (`--c-primary-deep`) anchor sections (e.g. footer, one CTA band).
- Trust-forward: prominent "Regulated by the Central Bank of Ireland", stats, and Google rating near the top.
- Card-based services and blog grids with subtle shadows/hairlines, rounded corners (small, consistent radius token).
- Sticky, slim header that condenses on scroll (CSS-driven; minimal JS). Clear primary CTA + "Request a Callback" button in the header.
- Keep content parity with the live site — modernise layout, not the messaging. **Verify copy against the live pages before finalising each section.**

---

## 7. Blog & single-post redesign (high-volume publishing)

The blog is the main redesign target — built for frequent publishing and SEO.

**Archive (`home.php`/`archive.php`):** card grid (lazy featured image with fixed aspect ratio to prevent CLS, category chip, title, excerpt, read time, date), category filter, search, numbered pagination (no infinite scroll). Lean optional sidebar (categories + popular + one callback CTA) or no sidebar.

**Single (`single.php`):** semantic `<article>`, single `<h1>`, clean H2/H3 hierarchy; auto table of contents from headings (tiny optional JS); author/E-E-A-T box; published + updated dates; related posts (3, same category); inline + end callback CTA opening the CF7 modal; share via plain links (no share-widget script); reading-progress bar optional (~1KB). All images lazy with explicit width/height + `srcset`, WebP/AVIF.

**Editorial block patterns/styles** (no plugin): pull-quote, key-takeaways box, disclaimer block, FAQ block. Emit `Article`/`BlogPosting` + `BreadcrumbList` schema from `schema.php`.

---

## 8. SEO (Rank Math stays)

Rank Math (free) handles meta titles/descriptions, sitemaps, breadcrumb config, redirects, OG/Twitter. The theme adds, in `schema.php` (de-duplicated with Rank Math):

- `Organization` / `FinancialService`: name, logo, address (619 North Circular Road, Dublin 1), phone (01 679 0990), opening hours (Mon–Fri 9:00–17:30), "Regulated by the Central Bank of Ireland", `sameAs` socials.
- `Article` / `BlogPosting` on posts (author, datePublished, dateModified, image).
- `FAQPage` auto-generated from the FAQ source of truth (section 4.5).
- `BreadcrumbList`.

Plus: one `<h1>` per page, landmark elements (`<header><nav><main><article><aside><footer>`), internal linking between service pages and related posts, indexable pages, noindex on utility pages. Performance itself is an SEO lever — keep CWV green.

---

## 9. Performance budget & techniques

**Budgets per page:** CSS one file < 30 KB compressed (critical CSS inlined separately); JS one file < 15 KB compressed, no jQuery; fonts 2 families × 2 weights WOFF2 subset; initial requests < 20; images WebP/AVIF with explicit dimensions, lazy below the fold.

**Techniques to implement:**

- Inline critical CSS in `<head>`; load `main.css` non-blocking (`preload` + onload swap, with `<noscript>` fallback).
- Defer all JS; one vanilla `main.js` for: mobile nav, callback modal, FAQ accordion, stat counters (IntersectionObserver), lazy reviews hydration, optional TOC/progress bar.
- Dequeue in `cleanup.php`: emoji script, `wp-block-library`/`global-styles` if unused, classic-theme styles, oEmbed, RSD/wlwmanifest, front-end Dashicons, and jQuery if no remaining plugin needs it (verify CF7 first — CF7 can run without jQuery in recent versions; confirm).
- **Conditional assets:** enqueue CF7 CSS/JS only on pages containing a form or the callback modal (`cf7.php`). Same for any pattern-specific CSS if you split it.
- Inline SVG sprite for icons (removes Font Awesome's CSS + font files entirely).
- Self-host fonts; `preload` the two primary WOFF2; `font-display: swap`.
- Images: register sensible image sizes; native `loading="lazy"` + `decoding="async"`; hero `fetchpriority="high"`; responsive `srcset`; generate WebP/AVIF.
- Theme ships pre-minified assets so **no minify plugin is needed**. The user keeps only one lightweight page cache + Cloudflare at the edge (Brotli, HTTP/2/3, far-future cache headers on `/assets/`).
- Avoid third-party JS on the critical path (Google reviews are server-rendered + cached per section 5).

---

## 10. Build phases (do in order; verify after each)

1. **Skeleton & tokens** — scaffold `yes-theme`, `style.css` header, `functions.php` + `inc/` includes, `theme.json` and CSS custom properties from section 2, self-hosted fonts, SVG sprite. Activate on `wordpress.test`.
2. **Global shell** — `header.php` (sticky slim header, nav + mobile toggle, callback button), `footer.php` (deep-teal, contact/services/hours), `modal-callback.php`, base styles, critical-CSS inline pipeline in `enqueue.php`, `cleanup.php`.
3. **Block patterns engine** — register all section patterns (section 4), block styles, and `theme.json` settings; confirm they render identically in editor and front end.
4. **Homepage** — `front-page.php`; build hero, services grid, steps, stats, testimonials, FAQ, CTA, matching the modern direction (section 6) and live content. Verify copy against https://yes.ie.
5. **Service pages** — Pensions, Investment, Savings, Insurance via the same patterns; migrate copy + FAQs from the live pages (fetch each before building). Leave a slot for the client's calculator plugin shortcode/block.
6. **Contact page** — CF7 form, address/hours/map.
7. **Blog redesign** — archive grid + single template + editorial patterns + Article/FAQ/Breadcrumb schema.
8. **Google reviews** — `reviews.php` fetch + transient cache + server-render into testimonials; lazy hydrate.
9. **SEO + schema** — wire `schema.php`, confirm Rank Math meta intact, set redirects for any changed URLs.
10. **Performance pass + QA** — inline critical CSS, defer JS, conditional CF7, image conversion; then run Lighthouse/PageSpeed on **mobile and desktop (target 90+)**, Rich Results test for schema, WCAG AA contrast + keyboard checks, cross-browser, 404/redirect audit. Report scores.

---

## 11. Definition of done

- PageSpeed Insights 90+ on mobile and desktop; green LCP/CLS/INP on the homepage, a service page, the blog archive, and a single post.
- Plugin set is only: CF7, Rank Math, the client's calculator plugin, one cache plugin. No ACF, no Elementor, no Astra, no Font Awesome, no minify plugin.
- Editors can build/reorder page sections from block patterns without touching code.
- Live Google reviews render server-side, cached, no widget plugin.
- Valid schema (Organization/FinancialService, Article, FAQPage, Breadcrumb) with no Rank Math duplication errors.
- No console errors; no emoji in code/UI; icons are inline SVG; en-IE only.
- Content matches the live site (verified by fetching the live pages during the build).
```