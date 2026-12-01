<?php
/**
 * Dynamic /llms.txt Agentic Browsing Markdown endpoint.
 *
 * Yields automatically when a physical llms.txt file exists in ABSPATH.
 *
 * @package MosStoreCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Intercept /llms.txt requests and serve a structured Markdown directory.
 */
function mosstore_companion_serve_llms_txt() {
	$opts = mosstore_companion_get_options();
	if ( empty( $opts['llms_enabled'] ) ) {
		return;
	}

	if ( file_exists( ABSPATH . 'llms.txt' ) ) {
		return;
	}

	$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$request_path = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	$base_path    = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$target_path  = $base_path . 'llms.txt';

	if ( $request_path !== $target_path ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );

	$lines   = array();
	$lines[] = '# ' . get_bloginfo( 'name' );
	$desc    = trim( (string) get_bloginfo( 'description' ) );
	if ( '' !== $desc ) {
		$lines[] = '';
		$lines[] = '> ' . $desc;
	}

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'number'      => 10,
		)
	);
	if ( ! empty( $pages ) ) {
		$lines[] = '';
		$lines[] = '## Core Pages';
		foreach ( $pages as $page ) {
			$summary = mosstore_companion_trim_text( '' !== trim( $page->post_excerpt ) ? $page->post_excerpt : $page->post_content, 120 );
			$entry   = '- [' . wp_strip_all_tags( $page->post_title ) . '](' . get_permalink( $page->ID ) . ')';
			if ( '' !== $summary ) {
				$entry .= ': ' . $summary;
			}
			$lines[] = $entry;
		}
	}

	if ( class_exists( 'WooCommerce' ) ) {
		$pcats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'number'     => 12,
			)
		);
		if ( ! empty( $pcats ) && ! is_wp_error( $pcats ) ) {
			$lines[] = '';
			$lines[] = '## Store Collections';
			foreach ( $pcats as $pcat ) {
				$lines[] = '- [' . $pcat->name . '](' . get_term_link( $pcat ) . ')';
			}
		}

		$products = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 15,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		if ( ! empty( $products ) ) {
			$lines[] = '';
			$lines[] = '## Featured Catalog';
			foreach ( $products as $prod ) {
				$summary = mosstore_companion_trim_text( '' !== trim( $prod->post_excerpt ) ? $prod->post_excerpt : $prod->post_content, 110 );
				$entry   = '- [' . wp_strip_all_tags( $prod->post_title ) . '](' . get_permalink( $prod->ID ) . ')';
				if ( '' !== $summary ) {
					$entry .= ': ' . $summary;
				}
				$lines[] = $entry;
			}
		}
	}

	$cats = get_categories(
		array(
			'hide_empty' => true,
			'number'     => 10,
		)
	);
	if ( ! empty( $cats ) ) {
		$lines[] = '';
		$lines[] = '## Categories';
		foreach ( $cats as $cat ) {
			$lines[] = '- [' . $cat->name . '](' . get_category_link( $cat->term_id ) . ')';
		}
	}

	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 15,
		)
	);
	if ( ! empty( $posts ) ) {
		$lines[] = '';
		$lines[] = '## Recent Articles';
		foreach ( $posts as $post ) {
			$summary = mosstore_companion_trim_text( '' !== trim( $post->post_excerpt ) ? $post->post_excerpt : $post->post_content, 120 );
			$entry   = '- [' . wp_strip_all_tags( $post->post_title ) . '](' . get_permalink( $post->ID ) . ')';
			if ( '' !== $summary ) {
				$entry .= ': ' . $summary;
			}
			$lines[] = $entry;
		}
	}

	echo implode( "\n", $lines ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'parse_request', 'mosstore_companion_serve_llms_txt', 1 );
