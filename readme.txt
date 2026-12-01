=== MosStore ===
Contributors: arramuselab
Tags: e-commerce, blog, grid-layout, one-column, two-columns, left-sidebar, right-sidebar, block-patterns, block-styles, custom-background, custom-colors, custom-header, custom-logo, custom-menu, editor-style, featured-images, flexible-header, footer-widgets, full-width-template, sticky-post, theme-options, threaded-comments, translation-ready, wide-blocks
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Minimalist editorial e-commerce and modest fashion boutique WordPress & WooCommerce theme with 4 design presets, WCAG AA accessibility, and 0.000 CLS Core Web Vitals architecture.

== Description ==

**MosStore** is a clean-room, lightweight classic WordPress & WooCommerce theme crafted for modern modest fashion boutiques, capsule apparel houses, lookbook storefronts, and editorial e-commerce brands. Designed around quiet editorial typography, balanced negative space, and fast Core Web Vitals delivery, MosStore works seamlessly both with WooCommerce and as a standalone editorial journal theme.

= Storefront Boutique Architecture =
* **Transparent-to-Solid Sticky Header:** Overlays cleanly atop your front-page campaign hero and transitions smoothly to a solid or frosted surface on scroll, featuring desktop depth-3 keyboard dropdowns, accessible search popover, account link, and live AJAX WooCommerce shopping bag counter.
* **4-Band Storefront Boutique Template:** Dedicated full-width page template featuring a full-bleed Hero Campaign Banner, 4-column square `NEW ARRIVAL` lookbook grid with `View All` CTA, full-bleed Editorial Lookbook band with oversized display watermark, and horizontal `BEST SELLER` snap-scroll carousel with `Sold Out` overlays and accessible arrow controls.

= Deep WooCommerce Integration =
* **Filterable Catalog Archive:** Responsive 2-column shop layout with a sticky left filter sidebar (collapsible on mobile), native filterable product search, product category counts, sorting controls, and crisp 4-column square product cards.
* **Editorial Single Product Experience:** Spacious gallery stage, category eyebrow and `Sold Out` badge, sharp primary CTA button, hairline-underline tabs, and structured `Delivery & Care` specification card (weight, dispatch schedule, tailoring tolerance).

= Four 1-Click Design Presets & WP Dashboard Settings =
Manage every visual token under **Appearance -> MosStore Settings** using the native WordPress Settings API:
1. **Pure Atelier (Default):** Gallery white canvas, warm stone ink, sharp buttons, subtle hairline framing, and slate accents.
2. **Warm Linen:** Soft ivory lookbook canvas with airy Non-Border cards and espresso typography.
3. **Liquid Glass:** Frosted translucent glass surfaces with soft radial ambient backdrop lighting.
4. **Noir Atelier:** Smoked midnight dark mode with luminous stone typography and subtle glass depth.

Fine-tune sidebar layout (`None`, `Right`, `Left`), `Non-Border` mode, `Ambient Glow`, card corner radius (`0-24px`), surface opacity (`5-100%`), backdrop blur (`0-32px`), 7 WCAG-conscious color pickers, storefront banners (`wp.media`), footer brand statement, and an optional floating concierge button.

= Core Web Vitals, Accessibility & Theme-Territory Purity =
* **Zero External Assets:** Self-hosted SIL OFL 1.1 variable WOFF2 fonts (`Raleway` + `Inter`, 96 KB combined) and inline stroke SVG icons — zero Google Fonts or external CDN requests.
* **LCP & Zero-CLS Engineering:** Priority `<link rel="preload">` for local fonts and above-the-fold hero/featured imagery, explicit `width`/`height` dimensions, and ~2.5 KB deferred zero-jQuery vanilla JavaScript.
* **WCAG AA Accessibility:** Skip-to-content link targeting `<main tabindex="-1">`, guaranteed single `<h1>` per view, `:focus-within` depth-3 dropdowns, mobile navigation drawer with full `Tab`/`Shift+Tab` focus trap and `Escape` focus return, and verified contrast ratios.
* **Clean Theme vs. Plugin Separation:** Keeps all templates 100% presentational (`0` REQUIRED, `0` WARNING, `0` RECOMMENDED in official `WordPress/theme-check`). Pairs cleanly with **MosStore Companion** (Technical SEO, Meta descriptions, non-singular canonicals, `wp_robots` `noindex, follow` on Search & 404, Open Graph / Twitter Cards, connected Schema.org `@graph` JSON-LD, WooCommerce `MerchantReturnPolicy`, `/llms.txt`, and 5-plugin Auto-Yield) or directly with Yoast SEO, Rank Math, All in One SEO, SEOPress, or The SEO Framework.

== Installation ==

1. In your WordPress Dashboard, navigate to **Appearance -> Themes -> Add New -> Upload Theme**.
2. Upload `mosstore.zip`, click **Install Now**, and then **Activate**.
3. Open **Appearance -> MosStore Settings** to choose your design preset, customize colors/geometry, and upload your Hero & Editorial Campaign banners.
4. Assign navigation menus under **Appearance -> Menus** (`Primary Navigation`, `Social Links Menu`, `Footer Navigation`).
5. For the 4-band boutique storefront homepage, create a page using the **Storefront Boutique** template and assign it as your Static Front Page under **Settings -> Reading**.
6. (Optional) Activate **WooCommerce** for catalog, cart, and checkout features, and install **MosStore Companion** (or your preferred SEO plugin) for Technical SEO, Schema.org `@graph` JSON-LD, and WooCommerce `MerchantReturnPolicy` enrichment.

== Frequently Asked Questions ==

= Does MosStore require WooCommerce? =

No. MosStore runs cleanly on standard WordPress blogs and editorial websites without WooCommerce, and automatically activates catalog filters, product grids, single product layouts, and AJAX cart counters whenever WooCommerce is active.

= Does MosStore make any external font or CDN requests? =

No. Both variable WOFF2 font families (`Raleway` and `Inter`) and all SVG interface icons are bundled locally inside the theme package.

= Where are Technical SEO, Schema.org JSON-LD, and WooCommerce MerchantReturnPolicy located? =

To comply 100% with WordPress.org theme guidelines and ensure your SEO data remains portable if you ever change themes, all SEO metadata, canonicals, `wp_robots`, Open Graph/Twitter Cards, Schema.org `@graph` JSON-LD, WooCommerce `MerchantReturnPolicy`, and `/llms.txt` features live in the optional standalone **MosStore Companion** plugin (which automatically yields whenever Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active).

== Privacy ==

MosStore does not collect, store, or transmit any personal visitor data, analytics, or telemetry. All bundled fonts (`assets/fonts/*.woff2`) and inline SVG icons are served locally from your own server with zero third-party requests.

== Changelog ==

= 1.0.0 =
* Initial public release of MosStore.
* Added Pure Atelier, Warm Linen, Liquid Glass, and Noir Atelier 1-click design presets under Appearance -> MosStore Settings.
* Added Storefront Boutique 4-band homepage template (Hero Campaign, New Arrival 4-column grid, Editorial Lookbook watermark band, Best Seller horizontal carousel).
* Added full WooCommerce support including sticky filter sidebar, 4-column catalog grid, Sold Out badges, single product gallery, hairline tabs, Delivery & Care card, and AJAX cart badge.
* Added self-hosted Raleway and Inter variable WOFF2 fonts, priority LCP preloading, custom block styles, prefixed block patterns, native Social Links Menu, and WCAG AA keyboard focus management.

== Copyright ==

MosStore WordPress Theme, Copyright 2026 Arramuse Lab.
MosStore is distributed under the terms of the GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html).

== Resources ==

* Raleway Variable Font (`assets/fonts/raleway-variable-latin.woff2`)
  Copyright 2010 The Raleway Project Authors (Matt McInerney, Pablo Impallari, Rodrigo Fuenzalida).
  License: SIL Open Font License 1.1 (https://scripts.sil.org/OFL)
  Source: https://github.com/impallari/Raleway (packaged via Fontsource: https://fontsource.org/fonts/raleway)

* Inter Variable Font (`assets/fonts/inter-variable-latin.woff2`)
  Copyright 2016 The Inter Project Authors (Rasmus Andersson).
  License: SIL Open Font License 1.1 (https://scripts.sil.org/OFL)
  Source: https://github.com/rsms/inter (packaged via Fontsource: https://fontsource.org/fonts/inter)

* Default Author Avatar SVG (`assets/images/default-avatar.svg`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Source: Original vector artwork created for MosStore.

* Inline UI Icons (`inc/setup.php`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Source: Original minimal stroke SVG paths created for MosStore.

* Theme Screenshot (`screenshot.png`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Source: Original UI render of the MosStore theme with original editorial artwork.
