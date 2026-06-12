# YES Theme

Custom performance-first WordPress theme for [yes.ie](https://yes.ie) — YES Financial Services, independent financial advisors in Dublin, Ireland.

Built with vanilla PHP, CSS and JavaScript. No page builder, no jQuery, no icon fonts, no third-party scripts on the critical path.

## Highlights

- **Performance:** inline critical CSS, one non-blocking stylesheet (~5 KB gzipped), one deferred script (~2.5 KB gzipped), self-hosted fonts, inline SVG icon sprite, WebP images. Lighthouse 100s on accessibility, best practices and SEO.
- **Editor-first content:** every page section (hero, services grid, stats, steps, FAQ, CTA, testimonials, editorial blocks) is a native Gutenberg **block pattern** — insert, edit, reorder without code.
- **Google reviews** server-rendered from the Places API with a 12-hour cache. No widget plugin, no client-side Google JS.
- **Schema:** FinancialService, FAQPage (generated from the FAQ accordion markup), BlogPosting and BreadcrumbList — de-duplicated against Rank Math automatically.
- **Customizer:** business info, header, footer and blog settings under *Appearance → Customize → YES Theme Settings*.
- **Self-updating** from this repository's GitHub Releases (see below).

## Requirements

- WordPress 6.5+, PHP 8.1+
- Plugins: Contact Form 7, Rank Math SEO (free). Optionally one page-cache plugin.

## Setup after activation

1. **Permalinks:** Settings → Permalinks → "Post name".
2. **Menus:** assign a Primary and Footer menu (sensible fallbacks render until then).
3. **Logo:** Customizer → Site Identity → upload the white logo (it is height-capped automatically).
4. **Business info:** Customizer → YES Theme Settings → Business Info (phone, email, address, socials, callback form ID).
5. **Callback form:** create the Contact Form 7 form and put its ID (the hash in its shortcode, e.g. `b2c8cca`) into Customizer → Business Info → *Callback form ID*.
6. **Google reviews:** add to `wp-config.php`:

   ```php
   define( 'YES_GOOGLE_PLACES_API_KEY', '...' ); // Google Cloud key with "Places API (New)" enabled
   define( 'YES_GOOGLE_PLACE_ID', '...' );       // The business Place ID
   ```

   Then click **"Refresh Google Reviews"** in the admin bar (or run `wp yestheme-reviews refresh`). The testimonials section appears automatically once reviews are cached; with no credentials it hides itself.

## Updating the theme (auto-update via GitHub)

The theme checks this repository's **latest release** through WordPress's native update system (`Update URI` header + `inc/updates.php`). Sites running the theme see updates in *Dashboard → Updates* like any other theme, and the **Enable auto-updates** link on the Themes screen works.

To ship a new version:

```bash
# 1. Make and test your changes locally.

# 2. Bump the version in style.css, e.g.  Version: 1.0.1

# 3. Commit, tag (tag must match the version, prefixed with v), push:
git commit -am "Describe the change"
git tag v1.0.1
git push origin main v1.0.1
```

The GitHub Action (`.github/workflows/release.yml`) then:

1. verifies the tag matches `Version:` in style.css (the build fails on mismatch),
2. builds `yestheme.zip` with a clean `yestheme/` folder,
3. publishes a GitHub Release with the zip attached.

Sites pick the release up within 12 hours, or immediately via *Dashboard → Updates → Check Again*. To force a re-check during testing: `wp transient delete yestheme_update_check`.

## Structure

```
yestheme/
├── style.css            # theme header (Version + Update URI drive updates)
├── functions.php        # loads the modules below
├── theme.json           # editor palette/typography (mirrors CSS tokens)
├── inc/                 # setup, enqueue, cleanup, customizer, blocks,
│                        # blog, schema, reviews, cf7, updates
├── assets/              # css (critical + main), js, fonts, icon sprite
├── patterns/            # all page sections as block patterns
└── template-parts/      # post card, callback modal
```

## License

GPL-2.0-or-later. Fonts: Poppins & Inter (OFL).
