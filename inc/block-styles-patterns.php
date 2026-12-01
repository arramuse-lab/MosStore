<?php
/**
 * Custom Block Editor styles and prefixed block patterns for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles mirroring front-end and editor stylesheets.
 */
function mosstore_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'mosstore-editorial-panel',
			'label' => __( 'MosStore Editorial Panel', 'mosstore' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'mosstore-glass-panel',
			'label' => __( 'MosStore Glass Panel', 'mosstore' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'mosstore-editorial-quote',
			'label' => __( 'MosStore Editorial Quote', 'mosstore' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'mosstore-sharp-outline',
			'label' => __( 'MosStore Sharp Outline', 'mosstore' ),
		)
	);
}
add_action( 'init', 'mosstore_register_block_styles' );

/**
 * Register MosStore block pattern category and editorial patterns.
 */
function mosstore_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'mosstore',
			array(
				'label' => __( 'MosStore Boutique', 'mosstore' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern(
		'mosstore/editorial-manifesto',
		array(
			'title'       => __( 'Editorial Atelier Statement', 'mosstore' ),
			'description' => __( 'Centered modest fashion brand statement with eyebrow, display headline, and shop action.', 'mosstore' ),
			'categories'  => array( 'mosstore' ),
			'content'     => '<!-- wp:group {"className":"is-style-mosstore-editorial-panel","layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group is-style-mosstore-editorial-panel"><!-- wp:paragraph {"align":"center","style":{"typography":{"letterSpacing":"0.18em","textTransform":"uppercase","fontSize":"0.75rem"}}} -->
<p class="has-text-align-center" style="font-size:0.75rem;letter-spacing:0.18em;text-transform:uppercase">' . esc_html__( 'SEASONAL ATELIER', 'mosstore' ) . '</p>
<!-- /wp:paragraph --><!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="wp-block-heading has-text-align-center">' . esc_html__( 'Measured drape, quiet elegance, and effortless everyday movement.', 'mosstore' ) . '</h2>
<!-- /wp:heading --><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">' . esc_html__( 'Crafted in breathable natural blends with calm palettes tailored for modern modest dressing from morning errands to evening gatherings.', 'mosstore' ) . '</p>
<!-- /wp:paragraph --><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-mosstore-sharp-outline"} -->
<div class="wp-block-button is-style-mosstore-sharp-outline"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'View Collection', 'mosstore' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'mosstore/fabric-care-grid',
		array(
			'title'       => __( 'Fabric & Care Guide Columns', 'mosstore' ),
			'description' => __( 'Three-column garment craftsmanship and care overview for product or about pages.', 'mosstore' ),
			'categories'  => array( 'mosstore' ),
			'content'     => '<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-mosstore-editorial-panel"} -->
<div class="wp-block-group is-style-mosstore-editorial-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'Breathable Fabrics', 'mosstore' ) . '</h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>' . esc_html__( 'Lightweight matte crepe and fluid woven twill chosen for opaque coverage and all-day comfort.', 'mosstore' ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-mosstore-editorial-panel"} -->
<div class="wp-block-group is-style-mosstore-editorial-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'Tailored Proportions', 'mosstore' ) . '</h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>' . esc_html__( 'Relaxed shoulders, clean cuffs, and generous lengths balanced for graceful silhouette flow.', 'mosstore' ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-mosstore-editorial-panel"} -->
<div class="wp-block-group is-style-mosstore-editorial-panel"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'Gentle Garment Care', 'mosstore' ) . '</h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>' . esc_html__( 'Cold gentle wash, shade line-dry, and low steam preserve texture and deep dye richness.', 'mosstore' ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
		)
	);
}
add_action( 'init', 'mosstore_register_block_patterns' );
