<?php
/**
 * Presentational breadcrumb trail builder for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build an ordered array of presentational breadcrumb items.
 *
 * Returns an empty array on the front page and 404 views.
 *
 * @return array<int, array<string, string>>
 */
function mosstore_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label' => __( 'Home', 'mosstore' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$shop_id  = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
		$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';

		if ( function_exists( 'is_shop' ) && is_shop() ) {
			$items[] = array(
				'label' => $shop_id > 0 ? get_the_title( $shop_id ) : __( 'Shop', 'mosstore' ),
				'url'   => '',
			);
			return $items;
		}

		if ( $shop_url ) {
			$items[] = array(
				'label' => $shop_id > 0 ? get_the_title( $shop_id ) : __( 'Shop', 'mosstore' ),
				'url'   => $shop_url,
			);
		}

		if ( is_tax( array( 'product_cat', 'product_tag' ) ) ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$items[] = array(
							'label' => $ancestor->name,
							'url'   => get_term_link( $ancestor ),
						);
					}
				}
				$items[] = array(
					'label' => $term->name,
					'url'   => '',
				);
			}
			return $items;
		}

		if ( is_singular( 'product' ) ) {
			$terms = get_the_terms( get_the_ID(), 'product_cat' );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$primary   = $terms[0];
				$ancestors = array_reverse( get_ancestors( $primary->term_id, 'product_cat' ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, 'product_cat' );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$items[] = array(
							'label' => $ancestor->name,
							'url'   => get_term_link( $ancestor ),
						);
					}
				}
				$items[] = array(
					'label' => $primary->name,
					'url'   => get_term_link( $primary ),
				);
			}
			$items[] = array(
				'label' => mosstore_get_post_title(),
				'url'   => '',
			);
			return $items;
		}
	}

	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$items[] = array(
			'label' => $blog_id > 0 ? get_the_title( $blog_id ) : __( 'Journal', 'mosstore' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$primary   = $cats[0];
			$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_category( $ancestor_id );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$items[] = array(
						'label' => $ancestor->name,
						'url'   => get_category_link( $ancestor->term_id ),
					);
				}
			}
			$items[] = array(
				'label' => $primary->name,
				'url'   => get_category_link( $primary->term_id ),
			);
		}
		$items[] = array(
			'label' => mosstore_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => mosstore_get_post_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => mosstore_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular() ) {
		$post_type_obj = get_post_type_object( get_post_type() );
		if ( $post_type_obj && ! empty( $post_type_obj->has_archive ) ) {
			$items[] = array(
				'label' => $post_type_obj->labels->name,
				'url'   => get_post_type_archive_link( $post_type_obj->name ),
			);
		}
		$items[] = array(
			'label' => mosstore_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			if ( is_taxonomy_hierarchical( $term->taxonomy ) ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$items[] = array(
							'label' => $ancestor->name,
							'url'   => get_term_link( $ancestor ),
						);
					}
				}
			}
			$items[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label' => get_the_author(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			'label' => sprintf(
				/* translators: %s: search query */
				__( 'Search: %s', 'mosstore' ),
				get_search_query()
			),
			'url'   => '',
		);
		return $items;
	}

	if ( is_post_type_archive() ) {
		$items[] = array(
			'label' => post_type_archive_title( '', false ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
		return $items;
	}

	return $items;
}
