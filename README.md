# MosStore — Minimalist Editorial Modest Fashion WordPress & WooCommerce Theme

[![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-1c1917?style=flat-square)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-475569?style=flat-square)](https://www.php.net/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-Ready-64748b?style=flat-square)](https://woocommerce.com/)
[![Theme Check](https://img.shields.io/badge/WordPress%2Ftheme--check-0%20Err%20%7C%200%20Warn%20%7C%200%20Rec-15803d?style=flat-square)](#wordpressorg-compliance--qa-verification)
[![License](https://img.shields.io/badge/License-GPLv2%2B-292524?style=flat-square)](LICENSE)

> **Quiet tailoring meets fast WordPress engineering.**  
> **MosStore** is a clean-room, 100% WordPress.org Theme Directory-compliant classic WordPress & WooCommerce theme crafted for modest fashion boutiques, capsule clothing brands, lookbook storefronts, and editorial e-commerce stores.

| Resource | Link |
| --- | --- |
| **Interactive Live Preview (`github.io`)** | **[https://arramuse-lab.github.io/MosStore/](https://arramuse-lab.github.io/MosStore/)** |
| **Direct Theme Download (`v1.0.0`)** | **[mosstore.zip](https://github.com/arramuse-lab/MosStore/raw/downloads/mosstore.zip)** |
| **Direct Companion Plugin (`v1.0.0`)** | **[mosstore-companion.zip](https://github.com/arramuse-lab/MosStore/raw/downloads/mosstore-companion.zip)** |
| **Release Notes & SHA-256 Checksums** | **[v1.0.0 Release](https://github.com/arramuse-lab/MosStore/releases/tag/v1.0.0)** · **[SHA256SUMS.txt](https://github.com/arramuse-lab/MosStore/raw/downloads/SHA256SUMS.txt)** |

![MosStore Storefront Preview](assets/images/readme-storefront.png)

---

## About MosStore

**MosStore** was engineered from scratch around three principles:

1. **Editorial Boutique Aesthetics:** A serene, gallery-first visual hierarchy inspired by minimalist modest fashion houses — transparent-to-solid sticky header, full-bleed campaign hero banners, square `1:1` lookbook product grids, oversized campaign wordmark band, horizontal `BEST SELLER` strips with `Sold Out` overlays, and spacious single-product presentation.
2. **Strict WordPress.org Theme vs. Plugin Separation:** The theme (`main` branch) stays **100% presentational** (`0` REQUIRED, `0` WARNING, `0` RECOMMENDED across **9,191** official `WordPress/theme-check` tests). All Technical SEO, Schema.org `@graph` JSON-LD, WooCommerce `MerchantReturnPolicy`, `/llms.txt`, and opt-in head/CSS trimming live cleanly in the standalone, theme-agnostic **MosStore Companion** plugin (`companion-plugin` branch) with automatic yield to the 5 major SEO plugins.
3. **Zero-Bloat Core Web Vitals & WCAG AA Accessibility:** Locally bundled SIL OFL 1.1 variable WOFF2 fonts (`Raleway` + `Inter`, 96 KB total, zero external CDN requests), priority LCP preloading, explicit image dimensions (`0.000 CLS`), ~2.5 KB deferred zero-jQuery vanilla JavaScript, and full keyboard focus management down to `375px` mobile viewports.

---

## Visual Showcase

| Shop Catalog & Sticky Filter Sidebar | Single Product Editorial Stage | Mobile `375px` Storefront |
| :---: | :---: | :---: |
| ![MosStore Shop Catalog](assets/images/readme-catalog.png) | ![MosStore Single Product](assets/images/readme-product.png) | ![MosStore Mobile 375px](assets/images/readme-mobile.png) |

---

## Complete Feature Set

### 1. Boutique Storefront & Header Architecture (`main`)
- **Transparent-to-Solid Sticky Overlay Header:** Overlays transparently atop the front-page Hero Campaign Banner and smoothly transitions to a solid/frosted header bar with hairline border on scroll.
- **3-Level Accessible Desktop Menus & Off-Canvas Mobile Drawer:** Desktop dropdowns reveal via both `:hover` and `:focus-within`; mobile drawer includes full `Tab`/`Shift+Tab` focus trapping, `Escape` focus return, and click-outside/backdrop dismissal.
- **4-Band `Storefront Boutique` Page Template (`templates/template-storefront.php`):**
  1. **Full-Bleed Hero Campaign Banner:** Configurable via `wp.media` uploader, eyebrow, display headline, subtitle, sharp CTA button, and eager LCP preload (`fetchpriority="high"`).
  2. **`NEW ARRIVAL` 4-Column Square Lookbook Grid:** Crisp `1:1` product photography (`2 cols` mobile / `4 cols` desktop) + centered sharp slate `View All` button.
  3. **Full-Bleed Editorial Lookbook Banner:** Oversized display brand watermark across the top with campaign photography, editorial caption, and CTA.
  4. **`BEST SELLER` Horizontal Carousel Strip:** Smooth snap-scrolling track with `Sold Out` dark badges, subtle image veil for out-of-stock pieces, and accessible Previous/Next scroll controls.

### 2. Deep WooCommerce E-Commerce Integration
- **Filterable 2-Column Catalog Archive (`woocommerce.php`):** Sticky left filter sidebar (`shop-filters` widget area + native filterable product search, category counts, and sort links fallback), collapsible mobile filter drawer toggle, and clean 4-column square product grid.
- **Editorial Single Product Stage:** Spacious product gallery, category eyebrow + `Sold Out` badge, sharp primary CTA button, refined hairline-underline product tabs, and structured **Delivery & Care** card (weight, dispatch schedule, artisanal tailoring tolerance).
- **Live AJAX Header Bag Counter:** Real-time cart item badge synchronized via `woocommerce_add_to_cart_fragments`.
- **Graceful Non-WooCommerce Mode:** Runs cleanly as a minimalist editorial magazine & journal theme when WooCommerce is not installed.

### 3. Four 1-Click Design Presets (`Appearance -> MosStore Settings`)
Powered by a single `:root` CSS custom property engine emitted via `wp_add_inline_style()`:

| Preset | Style Character | Canvas | Accent | Borders / Glass |
| --- | --- | --- | --- | --- |
| **Pure Atelier** *(Default)* | Crisp gallery white boutique | `#ffffff` | `#64748b` | Hairline `1px`, `8px` radius, `100%` solid |
| **Warm Linen** | Soft ivory editorial lookbook | `#f7f4ef` | `#57534e` | `Non-Border`, `4px` radius, `100%` solid |
| **Liquid Glass** | Frosted translucent glass + ambient glow | `#edf0f5` | `#475569` | `Non-Border`, `24%` opacity, `18px` blur |
| **Noir Atelier** | Smoked midnight runway dark mode | `#0e0e10` | `#a8a29e` | Hairline `1px`, `72%` opacity, `16px` blur |

Additional WP Dashboard controls:
- Editorial sidebar placement (`None`, `Right`, `Left`)
- Header overlay toggle, `Non-Border` toggle (preserving clear form input affordances), smooth radial `Ambient Glow` toggle
- Live `<output>` sliders for card corner radius (`0-24px`), surface opacity (`5-100%`), and backdrop blur (`0-32px`)
- 7 WCAG-conscious color pickers (`wp-color-picker`) with true sRGB relative-luminance contrast calculation
- Hero & Editorial Campaign media uploaders (`wp.media`), section titles, footer brand statement, and optional floating concierge button
- Native WordPress **Social Links Menu** (`social` menu location with automatic host-to-SVG icon mapping)

### 4. Technical SEO, Schema.org `@graph` & `MerchantReturnPolicy` (`companion-plugin`)
Delivered via the optional, standalone **MosStore Companion** plugin (`mosstore-companion.zip`):
- **Meta Descriptions:** Clean word-boundary `mb_*` trimmed descriptions (`~160` chars) stripping shortcodes, dynamic blocks, and HTML across posts, pages, WooCommerce products, taxonomies, shop archives, author pages, and front page.
- **Non-Singular Canonicals:** Emits `<link rel="canonical">` strictly on non-singular archives, taxonomies, shop, and paginated views without duplicating WordPress core's native singular `rel_canonical()`; omitted on Search and 404.
- **`wp_robots` Directives:** Automatically sets `noindex, follow` on Search results and 404 views.
- **Open Graph & Twitter Cards:** Complete `og:*` and `twitter:*` tags including `product:price:amount`, `product:price:currency`, and `product:availability` on WooCommerce products.
- **Single Connected Schema.org `@graph` JSON-LD:** Unified `<script type="application/ld+json">` linking `Organization`, `WebSite` (`SearchAction`), `ImageObject`, `BreadcrumbList`, `WebPage` / `CollectionPage` / `ItemPage` / `SearchResultsPage` / `ProfilePage`, `BlogPosting`, and `Person` via stable `@id` URIs.
- **WooCommerce `MerchantReturnPolicy` Enrichment:** Hooks `woocommerce_structured_data_product_offer` and `woocommerce_structured_data_product` to inject configurable `hasMerchantReturnPolicy` (`applicableCountry`, `returnPolicyCategory`, `merchantReturnDays`, `returnMethod`, `returnFees`).
- **Dynamic `/llms.txt` Agentic Endpoint:** Serves structured Markdown directory of pages, collections, products, and articles (automatically yields if a physical `llms.txt` exists).
- **Opt-In Performance Trimming:** Optional head/emoji cleanup and non-singular unused core block CSS dequeuing under **Settings -> MosStore Companion**.

#### 5-Plugin Auto-Yield Matrix
MosStore Companion automatically pauses all SEO, robots, Open Graph/Twitter, Schema.org `@graph`, and `MerchantReturnPolicy` hooks whenever any of these SEO plugins is active:

| SEO Plugin | Detection Check | Auto-Yield Status |
| --- | --- | --- |
| **Yoast SEO** | `WPSEO_VERSION` / `WPSEO_Frontend` | Verified |
| **Rank Math SEO** | `RANK_MATH_VERSION` / `RankMath` | Verified |
| **All in One SEO (AIOSEO)** | `AIOSEO_VERSION` / `aioseo()` | Verified |
| **SEOPress** | `SEOPRESS_VERSION` / `seopress_init()` | Verified |
| **The SEO Framework** | `THE_SEO_FRAMEWORK_VERSION` / `the_seo_framework()` | Verified |

---

## WordPress.org Compliance & QA Verification

| Verification Gate | Scope | Verdict |
| --- | --- | --- |
| **Gate 1 — Static Audit** | Required files, PHP 8.3 lint, `ABSPATH` guards, plugin-territory scan, prefix discipline, classic CSS classes, zero `wp-block-*`, `1200x900` screenshot | **PASS (`0` errors, `0` warnings)** |
| **Gate 2 — Official `WordPress/theme-check`** | `9,191` official WordPress.org automated checks | **PASS (`0` REQUIRED, `0` WARNING, `0` RECOMMENDED)** |
| **Gate 2 — Live WordPress 6.8 + WooCommerce 11.3** | 10 routes + `/llms.txt` + `WP_DEBUG_LOG` + 5-Plugin Auto-Yield | **PASS (`0` PHP notices/warnings/errors, single `<h1>` per route)** |
| **Gate 3 — Accessibility & `375px` Unit Test** | Keyboard navigation, untitled/sticky/multi-page posts, floated images, HTML tables/lists/kbd/dl, long-word wrap | **PASS (zero horizontal overflow, WCAG AA contrast)** |

### WordPress.org Theme Tags (`style.css` & `readme.txt`)
`e-commerce` · `blog` · `grid-layout` · `one-column` · `two-columns` · `left-sidebar` · `right-sidebar` · `block-patterns` · `block-styles` · `custom-background` · `custom-colors` · `custom-header` · `custom-logo` · `custom-menu` · `editor-style` · `featured-images` · `flexible-header` · `footer-widgets` · `full-width-template` · `sticky-post` · `theme-options` · `threaded-comments` · `translation-ready` · `wide-blocks`

---

## Installation & Quick Setup

1. Download **[mosstore.zip](https://github.com/arramuse-lab/MosStore/raw/downloads/mosstore.zip)** and upload via **Appearance -> Themes -> Add New -> Upload Theme**, then click **Activate**.
2. Go to **Appearance -> MosStore Settings** to select a preset, customize colors/geometry, and upload your Hero & Campaign lookbook banners.
3. Under **Appearance -> Menus**, assign menus to `Primary Navigation`, `Social Links Menu`, and `Footer Navigation`.
4. To use the 4-band boutique homepage, create a page using the **Storefront Boutique** page template and set it as your Static Front Page under **Settings -> Reading**.
5. *(Optional)* Install **WooCommerce** for e-commerce catalog/cart/checkout and upload **[mosstore-companion.zip](https://github.com/arramuse-lab/MosStore/raw/downloads/mosstore-companion.zip)** via **Plugins -> Add New -> Upload Plugin** for Technical SEO, Schema.org `@graph` JSON-LD, `/llms.txt`, and WooCommerce `MerchantReturnPolicy` (configured under **Settings -> MosStore Companion**).

---

## Repository Branch Topology

| Branch | Purpose |
| --- | --- |
| `main` | Pure WordPress.org-compliant **MosStore** theme source |
| `companion-plugin` | Standalone **MosStore Companion** SEO & Schema.org plugin source |
| `gh-pages` | Static interactive browser live preview ([arramuse-lab.github.io/MosStore](https://arramuse-lab.github.io/MosStore/)) |
| `downloads` | Clean packaged WordPress ZIPs (`mosstore.zip`, `mosstore-companion.zip`, `SHA256SUMS.txt`) |

---

## License & Asset Attribution

- **MosStore Theme & MosStore Companion:** Copyright 2026 Arramuse Lab — licensed under [GNU General Public License v2 or later](LICENSE).
- **Raleway Variable Font (`assets/fonts/raleway-variable-latin.woff2`):** Copyright 2010 The Raleway Project Authors — licensed under SIL Open Font License 1.1.
- **Inter Variable Font (`assets/fonts/inter-variable-latin.woff2`):** Copyright 2016 The Inter Project Authors — licensed under SIL Open Font License 1.1.
- **UI SVG Icons & Editorial Artwork:** Original assets created for MosStore under GPLv2+.
