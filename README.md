# MosStore — Minimalist Editorial Modest Fashion WordPress Theme

**MosStore** is a clean-room, 100% WordPress.org Theme Directory-compliant classic WordPress & WooCommerce theme built for modern modest fashion boutiques, lookbook storefronts, and editorial e-commerce brands.

- **Interactive Live Preview:** [https://arramuse-lab.github.io/MosStore/](https://arramuse-lab.github.io/MosStore/)
- **Direct Theme Download (`v1.0.0`):** [mosstore.zip](https://github.com/arramuse-lab/MosStore/raw/downloads/mosstore.zip)
- **Direct Companion Plugin Download (`v1.0.0`):** [mosstore-companion.zip](https://github.com/arramuse-lab/MosStore/raw/downloads/mosstore-companion.zip)
- **Checksums:** [SHA256SUMS.txt](https://github.com/arramuse-lab/MosStore/raw/downloads/SHA256SUMS.txt)
- **Official `WordPress/theme-check`:** `9,191` checks — **`0` REQUIRED, `0` WARNING, `0` RECOMMENDED**

## Architecture & Repository Branches

Following strict WordPress.org Theme-Territory vs. Plugin-Territory separation:

| Branch | Contents |
| --- | --- |
| `main` | Pure presentational **MosStore** WordPress & WooCommerce theme (`0` REQUIRED, `0` WARNING, `0` RECOMMENDED in official `WordPress/theme-check`) |
| `companion-plugin` | Standalone theme-agnostic **MosStore Companion** plugin (Technical SEO, Schema.org `@graph` JSON-LD, Open Graph/Twitter Cards, WooCommerce `MerchantReturnPolicy`, dynamic `/llms.txt`, opt-in head/CSS trimming, and 5-plugin Auto-Yield) |
| `gh-pages` | Self-contained static interactive browser live preview with 4 design presets and Storefront/Catalog/Product/Journal view switcher |
| `downloads` | Clean WordPress.org-ready release packages (`mosstore.zip`, `mosstore-companion.zip`, `SHA256SUMS.txt`) |

## Theme Highlights (`main`)

- **4-Band Boutique Storefront Template (`Storefront Boutique`):**
  1. Full-bleed Hero Campaign Banner (transparent-to-solid overlay header, eager LCP preload)
  2. `NEW ARRIVAL` 4-column square lookbook grid with sharp `View All` CTA
  3. Full-bleed Editorial Lookbook Campaign band with oversized display watermark
  4. `BEST SELLER` horizontal snap-scroll carousel strip with `Sold Out` badges and accessible arrow controls
- **Deep WooCommerce Integration:** 2-column shop catalog with sticky collapsible filter sidebar, 4-column square product grid, single product editorial gallery & `Delivery & Care` specification box, hairline-underline tabs, and live AJAX cart badge.
- **Four 1-Click Presets (`Appearance -> MosStore Settings`):**
  - **Pure Atelier** *(Default)* — Gallery white, warm stone ink, sharp buttons, slate accents
  - **Warm Linen** — Ivory lookbook canvas with borderless cards and espresso ink
  - **Liquid Glass** — Frosted translucent surfaces with soft radial ambient lighting
  - **Noir Atelier** — Smoked midnight dark mode with luminous stone ink
- **Core Web Vitals & Zero-External-Asset Privacy:** Self-hosted variable WOFF2 fonts (`Raleway` + `Inter`, SIL OFL 1.1, 96 KB total), zero external CDN calls, zero front-end jQuery (`~2.5 KB` deferred vanilla JS), explicit image dimensions, and priority LCP preloading.
- **WCAG AA Accessibility:** Skip-to-content link, single `<h1>` per route, depth-3 `:focus-within` desktop dropdowns, off-canvas mobile drawer with full `Tab`/`Shift+Tab` focus trap & `Escape` focus return, and verified AA color contrast.

## Companion Plugin Highlights (`companion-plugin`)

- **Meta Descriptions:** Clean word-boundary `mb_*` trimmed descriptions for singular posts, pages, WooCommerce products, taxonomies, shop archives, and front page.
- **Non-Singular Canonicals:** Emits `<link rel="canonical">` on archives, taxonomies, shop, and paginated listings without duplicating WordPress core's native singular canonical tag; omitted on search and 404.
- **`wp_robots` Directives:** Sets `noindex, follow` on search results and 404 pages.
- **Open Graph & Twitter Cards:** Complete social metadata including `product:price:amount`, `product:price:currency`, and `product:availability` on WooCommerce products.
- **Single Connected Schema.org `@graph` JSON-LD:** Cross-linked `Organization`, `WebSite` (`SearchAction`), `ImageObject`, `BreadcrumbList`, `WebPage` / `CollectionPage` / `ItemPage` / `SearchResultsPage` / `ProfilePage`, `BlogPosting`, and `Person`.
- **WooCommerce `MerchantReturnPolicy` Enrichment:** Configurable `hasMerchantReturnPolicy` injected into WooCommerce `Product` and `Offer` JSON-LD.
- **5-Plugin Auto-Yield:** Automatically yields all SEO, robots, Open Graph, Twitter Cards, Schema.org `@graph`, and `MerchantReturnPolicy` outputs whenever **Yoast SEO**, **Rank Math**, **All in One SEO (AIOSEO)**, **SEOPress**, or **The SEO Framework** is active.
- **Dynamic `/llms.txt` Endpoint:** Structured Markdown directory for AI/agentic crawlers (automatically yields to any physical `llms.txt` file).

## License

GNU General Public License v2 or later (`LICENSE`). Bundled variable WOFF2 fonts (`Raleway` and `Inter`) are licensed under SIL Open Font License 1.1.
