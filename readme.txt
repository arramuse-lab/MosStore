=== MosStore Companion ===
Contributors: arramuselab
Tags: seo, schema, json-ld, woocommerce, open-graph
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Theme-agnostic Technical SEO, Schema.org @graph JSON-LD, Open Graph, Twitter Cards, WooCommerce MerchantReturnPolicy enrichment, and /llms.txt with 5-plugin Auto-Yield.

== Description ==

MosStore Companion adds clean, conflict-free Technical SEO and structured data features to any WordPress or WooCommerce site while keeping theme templates 100% presentational:

* **Meta Descriptions:** Clean word-boundary trimmed descriptions for posts, pages, products, categories, shop archives, and homepage.
* **Non-Singular Canonicals:** Emits `<link rel="canonical">` on archives, taxonomies, shop, and paginated listings without duplicating WordPress core's native singular canonical tag.
* **`wp_robots` Directives:** Sets `noindex, follow` on search result pages and 404 views.
* **Open Graph & Twitter Cards:** Emits rich social preview metadata including product price/availability tags on WooCommerce products.
* **Connected Schema.org `@graph` JSON-LD:** Single `<script type="application/ld+json">` payload linking `Organization`, `WebSite` (`SearchAction`), `ImageObject`, `BreadcrumbList`, `WebPage`/`CollectionPage`/`SearchResultsPage`/`ProfilePage`/`ItemPage`, `BlogPosting`, and `Person`.
* **WooCommerce `MerchantReturnPolicy` Enrichment:** Injects configurable `hasMerchantReturnPolicy` into WooCommerce `Product` and `Offer` JSON-LD.
* **5-Plugin Auto-Yield:** Automatically yields all SEO, robots, Open Graph, Twitter Cards, Schema.org `@graph`, and `MerchantReturnPolicy` outputs whenever Yoast SEO, Rank Math, All in One SEO (AIOSEO), SEOPress, or The SEO Framework is active.
* **Dynamic `/llms.txt` Endpoint:** Serves a structured Markdown catalog/editorial directory and yields automatically to any physical `llms.txt` file on disk.
* **Opt-In Performance Trimming:** Optional head/emoji cleanup and non-singular core block CSS dequeuing under Settings -> MosStore Companion.

== Installation ==

1. Upload `mosstore-companion.zip` via **Plugins -> Add New -> Upload Plugin**.
2. Activate the plugin and review options under **Settings -> MosStore Companion**.

== Privacy ==

MosStore Companion does not collect or transmit any personal data, analytics, or telemetry.

== Changelog ==

= 1.0.0 =
* Initial release of MosStore Companion.
