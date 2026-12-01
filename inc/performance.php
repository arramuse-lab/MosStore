<?php
/**
 * Presentational Core Web Vitals preloads for local WOFF2 fonts and LCP images.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emit strictly presentational font and above-the-fold LCP image preloads.
 */
function mosstore_preload_critical_assets() {
	$font_dir = get_template_directory_uri() . '/assets/fonts';

	echo '<link rel="preload" href="' . esc_url( $font_dir . '/raleway-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $font_dir . '/inter-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	if ( is_404() ) {
		return;
	}

	$opts     = mosstore_get_options();
	$image_id = 0;
	$size     = 'large';
	$sizes    = '100vw';

	if ( mosstore_has_hero_overlay() && ! empty( $opts['hero_image_id'] ) ) {
		$image_id = absint( $opts['hero_image_id'] );
		$size     = 'mosstore-hero';
		$sizes    = '100vw';
	} elseif ( is_singular() ) {
		$image_id = (int) get_post_thumbnail_id( get_queried_object_id() );
		$size     = 'large';
		$sizes    = '(max-width: 900px) 100vw, 680px';
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) ) {
			$image_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$is_shop  = function_exists( 'is_woocommerce' ) && is_woocommerce();
			$size     = $is_shop ? 'mosstore-square' : 'mosstore-card';
			$sizes    = $is_shop ? '(max-width: 768px) 50vw, 25vw' : '(max-width: 768px) 100vw, 480px';
		}
	}

	if ( $image_id <= 0 ) {
		return;
	}

	$src = wp_get_attachment_image_url( $image_id, $size );
	if ( ! $src ) {
		return;
	}

	$srcset = wp_get_attachment_image_srcset( $image_id, $size );
	echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high"';
	if ( $srcset ) {
		echo ' imagesrcset="' . esc_attr( $srcset ) . '" imagesizes="' . esc_attr( $sizes ) . '"';
	}
	echo '>' . "\n";
}
add_action( 'wp_head', 'mosstore_preload_critical_assets', 1 );
