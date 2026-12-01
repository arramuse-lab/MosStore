<?php
/**
 * Opt-in WordPress head and non-singular block CSS trimming.
 *
 * @package MosStoreCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Optionally remove WordPress core emoji scripts and redundant head discovery tags.
 */
function mosstore_companion_trim_head() {
	$opts = mosstore_companion_get_options();
	if ( empty( $opts['perf_disable_emojis'] ) ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
}
add_action( 'init', 'mosstore_companion_trim_head' );

/**
 * Optionally dequeue unused core block stylesheets on non-singular listing views.
 */
function mosstore_companion_trim_block_css() {
	if ( is_admin() || is_singular() ) {
		return;
	}

	$opts = mosstore_companion_get_options();
	if ( empty( $opts['perf_trim_block_css'] ) ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'mosstore_companion_trim_block_css', 100 );
