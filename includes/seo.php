<?php
/**
 * Technical SEO, Open Graph, Twitter Cards, Schema.org @graph JSON-LD,
 * and WooCommerce MerchantReturnPolicy enrichment with 5-plugin Auto-Yield.
 *
 * @package MosStoreCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the human-readable name of a detected dedicated SEO plugin, or empty string.
 *
 * Checks Yoast SEO, Rank Math, All in One SEO, SEOPress, and The SEO Framework.
 *
 * @return string
 */
function mosstore_companion_detected_seo_plugin() {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ) {
		return __( 'Yoast SEO', 'mosstore-companion' );
	}
	if ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ) {
		return __( 'Rank Math SEO', 'mosstore-companion' );
	}
	if ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		return __( 'All in One SEO', 'mosstore-companion' );
	}
	if ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ) {
		return __( 'SEOPress', 'mosstore-companion' );
	}
	if ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ) ) {
		return __( 'The SEO Framework', 'mosstore-companion' );
	}
	return '';
}

/**
 * Determine whether any of the 5 major SEO plugins is currently active.
 *
 * @return bool
 */
function mosstore_companion_has_seo_plugin() {
	$detected = '' !== mosstore_companion_detected_seo_plugin();
	return (bool) apply_filters( 'mosstore_companion_has_seo_plugin', $detected );
}

/**
 * Determine whether MosStore Companion SEO output is active.
 *
 * @return bool
 */
function mosstore_companion_seo_is_enabled() {
	$opts    = mosstore_companion_get_options();
	$enabled = ! empty( $opts['seo_enabled'] ) && ! mosstore_companion_has_seo_plugin();
	return (bool) apply_filters( 'mosstore_companion_enable_seo', $enabled );
}

/**
 * Strip shortcodes, blocks, HTML tags, and trim cleanly on word boundaries.
 *
 * @param string $text Raw input text.
 * @param int    $max  Maximum character length.
 * @return string
 */
function mosstore_companion_trim_text( $text, $max = 160 ) {
	$text = (string) $text;
	if ( '' === trim( $text ) ) {
		return '';
	}

	if ( function_exists( 'excerpt_remove_blocks' ) ) {
		$text = excerpt_remove_blocks( $text );
	}
	$text = strip_shortcodes( $text );
	$text = wp_strip_all_tags( $text, true );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = preg_replace( '/\s+/u', ' ', $text );
	$text = trim( (string) $text );

	$use_mb = function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) && function_exists( 'mb_strrpos' );
	$len    = $use_mb ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );

	if ( $len <= $max ) {
		return $text;
	}

	$cut       = $use_mb ? mb_substr( $text, 0, $max - 1, 'UTF-8' ) : substr( $text, 0, $max - 1 );
	$last_word = $use_mb ? mb_strrpos( $cut, ' ', 0, 'UTF-8' ) : strrpos( $cut, ' ' );
	if ( false !== $last_word && $last_word > (int) ( $max * 0.6 ) ) {
		$cut = $use_mb ? mb_substr( $cut, 0, $last_word, 'UTF-8' ) : substr( $cut, 0, $last_word );
	}

	return rtrim( $cut, " \t\n\r\0\x0B.,;:-" ) . '…';
}

/**
 * Resolve clean meta description for the current view.
 *
 * @return string
 */
function mosstore_companion_get_meta_description() {
	$site_desc = (string) get_bloginfo( 'description' );

	if ( is_404() ) {
		return mosstore_companion_trim_text( __( 'The requested page could not be found.', 'mosstore-companion' ) );
	}

	if ( is_search() ) {
		return mosstore_companion_trim_text(
			sprintf(
				/* translators: 1: search query, 2: site name */
				__( 'Search results for "%1$s" on %2$s.', 'mosstore-companion' ),
				get_search_query(),
				get_bloginfo( 'name' )
			)
		);
	}

	if ( is_front_page() || ( is_home() && ! get_option( 'page_for_posts' ) ) ) {
		if ( is_page() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				$candidate = '' !== trim( $post->post_excerpt ) ? $post->post_excerpt : $post->post_content;
				$trimmed   = mosstore_companion_trim_text( $candidate );
				if ( '' !== $trimmed ) {
					return $trimmed;
				}
			}
		}
		return mosstore_companion_trim_text( $site_desc );
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$shop_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
		if ( $shop_id > 0 ) {
			$shop_post = get_post( $shop_id );
			if ( $shop_post instanceof WP_Post ) {
				$candidate = '' !== trim( $shop_post->post_excerpt ) ? $shop_post->post_excerpt : $shop_post->post_content;
				$trimmed   = mosstore_companion_trim_text( $candidate );
				if ( '' !== $trimmed ) {
					return $trimmed;
				}
			}
		}
		return mosstore_companion_trim_text( $site_desc );
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$candidate = '' !== trim( $post->post_excerpt ) ? $post->post_excerpt : $post->post_content;
			$trimmed   = mosstore_companion_trim_text( $candidate );
			if ( '' !== $trimmed ) {
				return $trimmed;
			}
		}
		return mosstore_companion_trim_text( $site_desc );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$trimmed = mosstore_companion_trim_text( term_description( $term->term_id, $term->taxonomy ) );
			if ( '' !== $trimmed ) {
				return $trimmed;
			}
			return mosstore_companion_trim_text(
				sprintf(
					/* translators: 1: term name, 2: site name */
					__( 'Explore %1$s curated at %2$s.', 'mosstore-companion' ),
					$term->name,
					get_bloginfo( 'name' )
				)
			);
		}
	}

	if ( is_author() ) {
		$author = get_queried_object();
		if ( $author instanceof WP_User ) {
			$bio = mosstore_companion_trim_text( get_the_author_meta( 'description', $author->ID ) );
			if ( '' !== $bio ) {
				return $bio;
			}
			return mosstore_companion_trim_text(
				sprintf(
					/* translators: 1: author name, 2: site name */
					__( 'Articles published by %1$s on %2$s.', 'mosstore-companion' ),
					$author->display_name,
					get_bloginfo( 'name' )
				)
			);
		}
	}

	return mosstore_companion_trim_text( $site_desc );
}

/**
 * Resolve canonical URL for the current view (empty on search and 404).
 *
 * @return string
 */
function mosstore_companion_get_canonical_url() {
	if ( is_search() || is_404() ) {
		return '';
	}

	if ( is_singular() ) {
		$url = wp_get_canonical_url( get_queried_object_id() );
		return $url ? $url : get_permalink( get_queried_object_id() );
	}

	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( $paged > 1 ) {
		return get_pagenum_link( $paged );
	}

	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		return $posts_page > 0 ? get_permalink( $posts_page ) : home_url( '/' );
	}

	if ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			return is_wp_error( $link ) ? '' : $link;
		}
	}

	if ( is_author() ) {
		return get_author_posts_url( (int) get_queried_object_id() );
	}

	if ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		if ( is_array( $post_type ) ) {
			$post_type = reset( $post_type );
		}
		return $post_type ? (string) get_post_type_archive_link( (string) $post_type ) : '';
	}

	if ( is_year() ) {
		return get_year_link( (int) get_query_var( 'year' ) );
	}
	if ( is_month() ) {
		return get_month_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ) );
	}
	if ( is_day() ) {
		return get_day_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ), (int) get_query_var( 'day' ) );
	}

	return home_url( '/' );
}

/**
 * Resolve primary Open Graph / Schema ImageObject details for the current view.
 *
 * @return array<string, mixed>
 */
function mosstore_companion_get_primary_image() {
	$image_id = 0;

	if ( is_singular() ) {
		$image_id = (int) get_post_thumbnail_id( get_queried_object_id() );
	} elseif ( is_tax( 'product_cat' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$image_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		}
	}

	if ( $image_id <= 0 ) {
		$image_id = (int) get_theme_mod( 'custom_logo', 0 );
	}

	if ( $image_id <= 0 ) {
		return array();
	}

	$data = wp_get_attachment_image_src( $image_id, 'full' );
	if ( empty( $data[0] ) ) {
		return array();
	}

	return array(
		'url'    => $data[0],
		'width'  => isset( $data[1] ) ? (int) $data[1] : 0,
		'height' => isset( $data[2] ) ? (int) $data[2] : 0,
		'alt'    => trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ),
	);
}

/**
 * Filter wp_robots to set noindex, follow on search results and 404 pages.
 *
 * @param array<string, bool|string> $robots Robots directives.
 * @return array<string, bool|string>
 */
function mosstore_companion_filter_robots( $robots ) {
	if ( ! mosstore_companion_seo_is_enabled() ) {
		return $robots;
	}

	if ( is_search() || is_404() ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'mosstore_companion_filter_robots', 20 );

/**
 * Output meta description, non-singular canonical, Open Graph, and Twitter Cards.
 */
function mosstore_companion_output_head_meta() {
	if ( ! mosstore_companion_seo_is_enabled() ) {
		return;
	}

	$title       = wp_get_document_title();
	$description = mosstore_companion_get_meta_description();
	$canonical   = mosstore_companion_get_canonical_url();
	$image       = mosstore_companion_get_primary_image();
	$site_name   = get_bloginfo( 'name' );
	$locale      = get_locale();

	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	if ( ! is_singular() && '' !== $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}

	$og_type = 'website';
	if ( is_singular( 'product' ) ) {
		$og_type = 'product';
	} elseif ( is_singular( 'post' ) ) {
		$og_type = 'article';
	}

	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";

	if ( '' !== $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	if ( '' !== $canonical ) {
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n";
	}

	if ( ! empty( $image['url'] ) ) {
		echo '<meta property="og:image" content="' . esc_url( $image['url'] ) . '">' . "\n";
		if ( ! empty( $image['width'] ) ) {
			echo '<meta property="og:image:width" content="' . esc_attr( (string) $image['width'] ) . '">' . "\n";
		}
		if ( ! empty( $image['height'] ) ) {
			echo '<meta property="og:image:height" content="' . esc_attr( (string) $image['height'] ) . '">' . "\n";
		}
		if ( ! empty( $image['alt'] ) ) {
			echo '<meta property="og:image:alt" content="' . esc_attr( $image['alt'] ) . '">' . "\n";
		}
	}

	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( DATE_W3C ) ) . '">' . "\n";
	}

	if ( is_singular( 'product' ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product instanceof WC_Product ) {
			$price = $product->get_price();
			if ( '' !== (string) $price ) {
				echo '<meta property="product:price:amount" content="' . esc_attr( (string) $price ) . '">' . "\n";
				echo '<meta property="product:price:currency" content="' . esc_attr( get_woocommerce_currency() ) . '">' . "\n";
			}
			echo '<meta property="product:availability" content="' . esc_attr( $product->is_in_stock() ? 'instock' : 'oos' ) . '">' . "\n";
		}
	}

	$twitter_card = ! empty( $image['url'] ) ? 'summary_large_image' : 'summary';
	echo '<meta name="twitter:card" content="' . esc_attr( $twitter_card ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( '' !== $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( ! empty( $image['url'] ) ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image['url'] ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'mosstore_companion_output_head_meta', 5 );

/**
 * Build breadcrumb items for Schema.org BreadcrumbList (theme-agnostic).
 *
 * @return array<int, array<string, string>>
 */
function mosstore_companion_get_breadcrumbs() {
	if ( function_exists( 'mosstore_get_breadcrumb_items' ) ) {
		return mosstore_get_breadcrumb_items();
	}

	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label' => __( 'Home', 'mosstore-companion' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_singular() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_title( get_queried_object_id() ) ),
			'url'   => get_permalink( get_queried_object_id() ),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => mosstore_companion_get_canonical_url(),
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf( /* translators: %s: search query */ __( 'Search: %s', 'mosstore-companion' ), get_search_query() ),
			'url'   => '',
		);
	}

	return $items;
}

/**
 * Output single connected Schema.org @graph JSON-LD payload.
 */
function mosstore_companion_output_schema_graph() {
	if ( ! mosstore_companion_seo_is_enabled() ) {
		return;
	}

	$home_url    = home_url( '/' );
	$site_name   = get_bloginfo( 'name' );
	$org_id      = $home_url . '#organization';
	$website_id  = $home_url . '#website';
	$canonical   = mosstore_companion_get_canonical_url();
	$page_url    = '' !== $canonical ? $canonical : $home_url;
	$webpage_id  = $page_url . '#webpage';
	$description = mosstore_companion_get_meta_description();
	$image       = mosstore_companion_get_primary_image();
	$graph       = array();

	$organization = array(
		'@type' => 'Organization',
		'@id'   => $org_id,
		'name'  => $site_name,
		'url'   => $home_url,
	);

	$logo_id = (int) get_theme_mod( 'custom_logo', 0 );
	if ( $logo_id > 0 ) {
		$logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( ! empty( $logo_src[0] ) ) {
			$logo_node = array(
				'@type'      => 'ImageObject',
				'@id'        => $home_url . '#logo',
				'url'        => $logo_src[0],
				'contentUrl' => $logo_src[0],
				'caption'    => $site_name,
			);
			if ( ! empty( $logo_src[1] ) ) {
				$logo_node['width'] = (int) $logo_src[1];
			}
			if ( ! empty( $logo_src[2] ) ) {
				$logo_node['height'] = (int) $logo_src[2];
			}
			$organization['logo']  = $logo_node;
			$organization['image'] = array( '@id' => $home_url . '#logo' );
		}
	}
	$graph[] = $organization;

	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => $website_id,
		'url'             => $home_url,
		'name'            => $site_name,
		'description'     => (string) get_bloginfo( 'description' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'publisher'       => array( '@id' => $org_id ),
		'potentialAction' => array(
			array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => home_url( '/?s={search_term_string}' ),
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	$primary_image_id = '';
	if ( ! empty( $image['url'] ) ) {
		$primary_image_id = $page_url . '#primaryimage';
		$image_node       = array(
			'@type'      => 'ImageObject',
			'@id'        => $primary_image_id,
			'url'        => $image['url'],
			'contentUrl' => $image['url'],
		);
		if ( ! empty( $image['width'] ) ) {
			$image_node['width'] = (int) $image['width'];
		}
		if ( ! empty( $image['height'] ) ) {
			$image_node['height'] = (int) $image['height'];
		}
		if ( ! empty( $image['alt'] ) ) {
			$image_node['caption'] = $image['alt'];
		}
		$graph[] = $image_node;
	}

	$breadcrumb_id = '';
	$crumbs        = mosstore_companion_get_breadcrumbs();
	if ( ! empty( $crumbs ) ) {
		$breadcrumb_id = $page_url . '#breadcrumb';
		$list_items    = array();
		foreach ( $crumbs as $pos => $crumb ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $pos + 1,
				'name'     => (string) $crumb['label'],
			);
			if ( ! empty( $crumb['url'] ) ) {
				$item['item'] = (string) $crumb['url'];
			}
			$list_items[] = $item;
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $breadcrumb_id,
			'itemListElement' => $list_items,
		);
	}

	$webpage_type = 'WebPage';
	if ( is_search() ) {
		$webpage_type = 'SearchResultsPage';
	} elseif ( is_author() ) {
		$webpage_type = 'ProfilePage';
	} elseif ( is_singular( 'product' ) ) {
		$webpage_type = 'ItemPage';
	} elseif ( is_archive() || ( is_home() && ! is_front_page() ) ) {
		$webpage_type = 'CollectionPage';
	}

	$webpage = array(
		'@type'      => $webpage_type,
		'@id'        => $webpage_id,
		'url'        => $page_url,
		'name'       => wp_get_document_title(),
		'isPartOf'   => array( '@id' => $website_id ),
		'inLanguage' => get_bloginfo( 'language' ),
	);

	if ( '' !== $description ) {
		$webpage['description'] = $description;
	}
	if ( is_front_page() ) {
		$webpage['about'] = array( '@id' => $org_id );
	}
	if ( '' !== $primary_image_id ) {
		$webpage['primaryImageOfPage'] = array( '@id' => $primary_image_id );
	}
	if ( '' !== $breadcrumb_id ) {
		$webpage['breadcrumb'] = array( '@id' => $breadcrumb_id );
	}
	if ( is_singular() ) {
		$webpage['datePublished'] = get_the_date( DATE_W3C );
		$webpage['dateModified']  = get_the_modified_date( DATE_W3C );
	}

	$person_id = '';
	if ( is_singular( 'post' ) ) {
		$post_id    = get_queried_object_id();
		$author_id  = (int) get_post_field( 'post_author', $post_id );
		$author_url = get_author_posts_url( $author_id );
		$person_id  = $author_url . '#person';

		$person = array(
			'@type' => 'Person',
			'@id'   => $person_id,
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => $author_url,
		);
		$bio = trim( (string) get_the_author_meta( 'description', $author_id ) );
		if ( '' !== $bio ) {
			$person['description'] = $bio;
		}
		$graph[] = $person;

		$content_plain = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) );
		$word_count    = str_word_count( $content_plain );
		$cats          = get_the_category( $post_id );
		$sections      = ! empty( $cats ) ? wp_list_pluck( $cats, 'name' ) : array();
		$tags          = get_the_tags( $post_id );
		$keywords      = ! empty( $tags ) ? wp_list_pluck( $tags, 'name' ) : array();

		$article = array(
			'@type'            => 'BlogPosting',
			'@id'              => $page_url . '#article',
			'isPartOf'         => array( '@id' => $webpage_id ),
			'mainEntityOfPage' => array( '@id' => $webpage_id ),
			'headline'         => wp_strip_all_tags( get_the_title( $post_id ) ),
			'datePublished'    => get_the_date( DATE_W3C, $post_id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
			'author'           => array( '@id' => $person_id ),
			'publisher'        => array( '@id' => $org_id ),
			'inLanguage'       => get_bloginfo( 'language' ),
			'wordCount'        => $word_count,
		);
		if ( '' !== $description ) {
			$article['description'] = $description;
		}
		if ( '' !== $primary_image_id ) {
			$article['image'] = array( '@id' => $primary_image_id );
		}
		if ( ! empty( $sections ) ) {
			$article['articleSection'] = array_values( $sections );
		}
		if ( ! empty( $keywords ) ) {
			$article['keywords'] = array_values( $keywords );
		}
		$graph[] = $article;
	} elseif ( is_author() ) {
		$author = get_queried_object();
		if ( $author instanceof WP_User ) {
			$author_url = get_author_posts_url( $author->ID );
			$person_id  = $author_url . '#person';
			$person     = array(
				'@type' => 'Person',
				'@id'   => $person_id,
				'name'  => $author->display_name,
				'url'   => $author_url,
			);
			$bio = trim( (string) get_the_author_meta( 'description', $author->ID ) );
			if ( '' !== $bio ) {
				$person['description'] = $bio;
			}
			$webpage['mainEntity'] = array( '@id' => $person_id );
			$graph[]               = $person;
		}
	}

	$graph[] = $webpage;

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'mosstore_companion_output_schema_graph', 20 );

/**
 * Build a Schema.org MerchantReturnPolicy array from companion settings.
 *
 * @return array<string, mixed>
 */
function mosstore_companion_build_return_policy() {
	$opts = mosstore_companion_get_options();
	if ( empty( $opts['return_policy_enabled'] ) ) {
		return array();
	}

	$policy = array(
		'@type'                => 'MerchantReturnPolicy',
		'applicableCountry'    => $opts['return_country'],
		'returnPolicyCategory' => $opts['return_policy_category'],
	);

	if ( 'https://schema.org/MerchantReturnFiniteReturnWindow' === $opts['return_policy_category'] ) {
		$policy['merchantReturnDays'] = (int) $opts['return_days'];
	}

	if ( 'https://schema.org/MerchantReturnNotPermitted' !== $opts['return_policy_category'] ) {
		$policy['returnMethod'] = $opts['return_method'];
		$policy['returnFees']   = $opts['return_fees'];
	}

	return $policy;
}

/**
 * Enrich WooCommerce Product Offer JSON-LD with MerchantReturnPolicy.
 *
 * Automatically yields when any of the 5 major SEO plugins is active.
 *
 * @param array<string, mixed> $markup  Offer structured data.
 * @param WC_Product           $product WooCommerce product.
 * @return array<string, mixed>
 */
function mosstore_companion_enrich_wc_offer( $markup, $product ) {
	if ( ! mosstore_companion_seo_is_enabled() ) {
		return $markup;
	}

	$policy = mosstore_companion_build_return_policy();
	if ( empty( $policy ) ) {
		return $markup;
	}

	if ( empty( $markup['hasMerchantReturnPolicy'] ) ) {
		$markup['hasMerchantReturnPolicy'] = $policy;
	}

	return $markup;
}
add_filter( 'woocommerce_structured_data_product_offer', 'mosstore_companion_enrich_wc_offer', 20, 2 );

/**
 * Enrich WooCommerce Product JSON-LD offers with MerchantReturnPolicy as a safety net.
 *
 * Automatically yields when any of the 5 major SEO plugins is active.
 *
 * @param array<string, mixed> $markup  Product structured data.
 * @param WC_Product           $product WooCommerce product.
 * @return array<string, mixed>
 */
function mosstore_companion_enrich_wc_product( $markup, $product ) {
	if ( ! mosstore_companion_seo_is_enabled() ) {
		return $markup;
	}

	$policy = mosstore_companion_build_return_policy();
	if ( empty( $policy ) || empty( $markup['offers'] ) || ! is_array( $markup['offers'] ) ) {
		return $markup;
	}

	if ( isset( $markup['offers']['@type'] ) ) {
		if ( empty( $markup['offers']['hasMerchantReturnPolicy'] ) ) {
			$markup['offers']['hasMerchantReturnPolicy'] = $policy;
		}
	} else {
		foreach ( $markup['offers'] as $idx => $offer ) {
			if ( is_array( $offer ) && empty( $offer['hasMerchantReturnPolicy'] ) ) {
				$markup['offers'][ $idx ]['hasMerchantReturnPolicy'] = $policy;
			}
		}
	}

	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'mosstore_companion_enrich_wc_product', 20, 2 );
