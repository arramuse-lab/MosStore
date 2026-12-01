=== MosStore ===
Contributors: arramuselab
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Minimalist editorial e-commerce and modest fashion boutique WordPress theme built for WooCommerce and Core Web Vitals performance.

== Description ==

MosStore is a clean, lightweight classic WordPress theme engineered for modern modest fashion boutiques, lookbook storefronts, and editorial e-commerce sites powered by WooCommerce.

Key features:
* **Editorial Boutique Storefront:** Full-bleed campaign hero banner, 4-column New Arrival showcase grid, full-width editorial lookbook band, and horizontal Best Seller carousel strip with keyboard and arrow controls.
* **Deep WooCommerce Integration:** Clean 2-column shop catalog with collapsible filter sidebar, 4-column square product grid, Sold Out / Sale badges, vertical-thumbnail single product gallery, clean quantity stepper, and AJAX live cart counter.
* **Four 1-Click Design Presets:** Switch instantly under Appearance -> MosStore Settings between Pure Atelier (crisp editorial white), Warm Linen (soft ivory lookbook), Liquid Glass (translucent frosted panels), and Noir Atelier (midnight runway dark), or fine-tune colors, corner radius, opacity, blur, borders, and sidebar layout.
* **Core Web Vitals & Zero-CLS Engineering:** Self-hosted variable WOFF2 typography (Raleway + Inter), priority LCP hero/card preloading, explicit image dimensions, and zero front-end jQuery (~3 KB deferred vanilla JavaScript).
* **WCAG AA Accessibility:** Skip-to-content navigation, single H1 hierarchy per view, keyboard-focusable 3-level dropdown menus, off-canvas mobile navigation drawer with full Tab/Shift+Tab focus trapping, and high-contrast color defaults.
* **100% Theme-Territory Architecture:** Strict separation between presentation and SEO/plugin features. Works seamlessly with MosStore Companion, Yoast SEO, Rank Math, All in One SEO, SEOPress, or The SEO Framework.

== Installation ==

1. In your WordPress Dashboard, navigate to **Appearance -> Themes -> Add New -> Upload Theme**.
2. Upload `mosstore.zip` and click **Install Now**, then **Activate**.
3. Configure design presets, colors, storefront banners, and layout options under **Appearance -> MosStore Settings**.
4. Assign your navigation menus under **Appearance -> Menus** (`Primary Navigation`, `Social Links Menu`, `Footer Navigation`).
5. For a full boutique storefront homepage, create a page using the **Storefront Boutique** page template and set it as your Static Front Page under **Settings -> Reading**.
6. (Optional) Install WooCommerce for full e-commerce catalog, cart, and checkout functionality, and install your preferred SEO plugin (or MosStore Companion) for Technical SEO, Schema.org `@graph` JSON-LD, and WooCommerce `MerchantReturnPolicy` enrichment.

== Frequently Asked Questions ==

= Does MosStore require WooCommerce? =

No. MosStore works cleanly on standard WordPress blogs and editorial sites without WooCommerce, and automatically enables shop catalog, single product gallery, filter sidebar, and header cart features whenever WooCommerce is active.

= Does MosStore load external Google Fonts or CDN assets? =

No. Both variable WOFF2 fonts (Raleway and Inter) and all inline SVG interface icons are bundled locally inside the theme directory. Zero external font or CDN requests are made on page load.

= How do I enable Technical SEO, Schema.org JSON-LD, and MerchantReturnPolicy? =

To follow WordPress.org theme guidelines and keep your SEO data portable when switching themes, MosStore keeps all SEO, Schema.org `@graph` JSON-LD, Open Graph, Twitter Cards, `/llms.txt`, and WooCommerce `MerchantReturnPolicy` functionality in the optional standalone **MosStore Companion** plugin (which automatically yields if Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active).

== Privacy ==

MosStore does not collect, store, or transmit any personal user data, analytics, or telemetry. All fonts (`assets/fonts/*.woff2`) and interface icons are bundled locally within the theme so visitor browsers make zero requests to third-party font CDNs or external tracking services.

== Changelog ==

= 1.0.0 =
* Initial release of MosStore.
* Added Pure Atelier, Warm Linen, Liquid Glass, and Noir Atelier 1-click design presets under Appearance -> MosStore Settings.
* Added Storefront Boutique homepage template with Hero Campaign Banner, 4-column New Arrival grid, Editorial Lookbook Banner, and Best Seller horizontal slider.
* Added full WooCommerce support including filterable catalog archive, vertical-thumbnail single product gallery, live AJAX cart badge, and responsive styling.
* Added locally bundled Raleway and Inter variable WOFF2 fonts, LCP preloading, custom block styles, block patterns, and WCAG AA keyboard navigation.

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
  Source: Original UI render of the MosStore theme with original geometric vector editorial artwork.
