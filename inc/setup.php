<?php
/**
 * MosStore theme setup, menus, widgets, asset enqueues, and presentational helpers.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set content width before theme setup.
 */
function mosstore_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'mosstore_content_width', 1120 );
}
add_action( 'after_setup_theme', 'mosstore_content_width', 0 );

/**
 * Register core WordPress theme supports, image sizes, and navigation menus.
 */
function mosstore_setup() {
	load_theme_textdomain( 'mosstore', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 420,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'ffffff',
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 640,
			'single_image_width'    => 960,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 800, 800, true );
	add_image_size( 'mosstore-square', 640, 640, true );
	add_image_size( 'mosstore-card', 640, 480, true );
	add_image_size( 'mosstore-hero', 1600, 900, true );
	add_image_size( 'mosstore-campaign', 1440, 1440, true );
	add_image_size( 'mosstore-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'mosstore' ),
			'social'  => __( 'Social Links Menu', 'mosstore' ),
			'footer'  => __( 'Footer Navigation', 'mosstore' ),
		)
	);
}
add_action( 'after_setup_theme', 'mosstore_setup' );

/**
 * Register widget areas for editorial sidebar, WooCommerce shop filters, and footer columns.
 */
function mosstore_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Editorial Sidebar', 'mosstore' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Displayed on blog, archive, and search views when a left or right sidebar is enabled.', 'mosstore' ),
			'before_widget' => '<section id="%1$s" class="ms-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="ms-widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Shop Catalog Filters', 'mosstore' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Left filter sidebar displayed on WooCommerce shop and product taxonomy archives.', 'mosstore' ),
			'before_widget' => '<section id="%1$s" class="ms-filter-group %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="ms-filter-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 1', 'mosstore' ),
			'id'            => 'footer-1',
			'description'   => __( 'Optional widgets for the first footer column.', 'mosstore' ),
			'before_widget' => '<div id="%1$s" class="ms-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="ms-footer-heading">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Column 2', 'mosstore' ),
			'id'            => 'footer-2',
			'description'   => __( 'Optional widgets for the second footer column.', 'mosstore' ),
			'before_widget' => '<div id="%1$s" class="ms-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="ms-footer-heading">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'mosstore_widgets_init' );

/**
 * Enqueue front-end stylesheets and zero-jQuery deferred JavaScript.
 */
function mosstore_enqueue_assets() {
	wp_enqueue_style(
		'mosstore-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		MOSSTORE_VERSION
	);

	wp_add_inline_style( 'mosstore-theme', mosstore_build_dynamic_css() );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'mosstore-woocommerce',
			get_template_directory_uri() . '/assets/css/woocommerce.css',
			array( 'mosstore-theme' ),
			MOSSTORE_VERSION
		);
	}

	wp_enqueue_script(
		'mosstore-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		MOSSTORE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mosstore_enqueue_assets' );

/**
 * Determine whether the current view renders a full-bleed hero under a transparent overlay header.
 *
 * @return bool
 */
function mosstore_has_hero_overlay() {
	$opts = mosstore_get_options();
	if ( empty( $opts['header_overlay'] ) || empty( $opts['show_hero'] ) ) {
		return false;
	}

	if ( is_page_template( 'templates/template-storefront.php' ) ) {
		return true;
	}

	if ( is_front_page() && ! is_paged() ) {
		return true;
	}

	return false;
}

/**
 * Add semantic preset, sidebar, and surface classes to <body>.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function mosstore_body_classes( $classes ) {
	$opts = mosstore_get_options();

	$classes[] = 'ms-preset-' . sanitize_html_class( $opts['preset'] );
	$classes[] = 'ms-sidebar-' . sanitize_html_class( $opts['sidebar_position'] );

	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'ms-borderless';
	}

	if ( ! empty( $opts['ambient_glow'] ) ) {
		$classes[] = 'ms-ambient-glow';
	}

	if ( mosstore_is_dark_color( $opts['bg_color'] ) ) {
		$classes[] = 'ms-dark';
	}

	if ( mosstore_has_hero_overlay() ) {
		$classes[] = 'ms-header-overlay';
	}

	if ( class_exists( 'WooCommerce' ) ) {
		$classes[] = 'ms-wc-active';
	}

	return $classes;
}
add_filter( 'body_class', 'mosstore_body_classes' );

/**
 * Return post title with accessible fallback for untitled posts.
 *
 * @param int $post_id Optional post ID.
 * @return string
 */
function mosstore_get_post_title( $post_id = 0 ) {
	$title = get_the_title( $post_id ? $post_id : get_the_ID() );
	if ( '' === trim( wp_strip_all_tags( (string) $title ) ) ) {
		return __( '(Untitled)', 'mosstore' );
	}
	return $title;
}

/**
 * Strict wp_kses allowlist for inline decorative SVG icons.
 *
 * @return array<string, array<string, bool>>
 */
function mosstore_allowed_svg_tags() {
	return array(
		'svg'      => array(
			'class'           => true,
			'xmlns'           => true,
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
		),
		'path'     => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle'   => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'line'     => array(
			'x1'           => true,
			'y1'           => true,
			'x2'           => true,
			'y2'           => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'     => array(
			'x'            => true,
			'y'            => true,
			'width'        => true,
			'height'       => true,
			'rx'           => true,
			'ry'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polyline' => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
	);
}

/**
 * Return minimal inline stroke SVG markup by icon name.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function mosstore_icon_svg( $name ) {
	$icons = array(
		'menu'          => '<svg class="ms-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'         => '<svg class="ms-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'search'        => '<svg class="ms-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><line x1="20" y1="20" x2="16.2" y2="16.2"/></svg>',
		'user'          => '<svg class="ms-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M5 20c1.4-4 4-6 7-6s5.6 2 7 6"/></svg>',
		'bag'           => '<svg class="ms-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
		'heart'         => '<svg class="ms-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20.2l-7-6.6A4.7 4.7 0 0 1 11.6 7L12 7.5l.4-.5A4.7 4.7 0 0 1 19 13.6l-7 6.6z"/></svg>',
		'chevron-left'  => '<svg class="ms-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="15 18 9 12 15 6"/></svg>',
		'chevron-right' => '<svg class="ms-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="9 18 15 12 9 6"/></svg>',
		'sliders'       => '<svg class="ms-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="4" y1="7" x2="20" y2="7"/><circle cx="9" cy="7" r="2"/><line x1="4" y1="17" x2="20" y2="17"/><circle cx="15" cy="17" r="2"/></svg>',
		'chat'          => '<svg class="ms-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L4 20l1.1-4.3A8.5 8.5 0 1 1 21 11.5z"/></svg>',
		'instagram'     => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/></svg>',
		'facebook'      => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 3h-3a4 4 0 0 0-4 4v3H5v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2V3z"/></svg>',
		'x'             => '<svg class="ms-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="4" y1="4" x2="20" y2="20"/><line x1="20" y1="4" x2="4" y2="20"/></svg>',
		'youtube'       => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9.5l5 2.5-5 2.5v-5z"/></svg>',
		'linkedin'      => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="8" y1="11" x2="8" y2="16"/><circle cx="8" cy="8" r="0.8" fill="currentColor"/><path d="M12 16v-5m0 2a2.5 2.5 0 0 1 5 0v3"/></svg>',
		'pinterest'     => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M10 19l2-7m0 0a3 3 0 1 1 3 3c-1.2 0-2-.7-2.4-1.5"/></svg>',
		'github'        => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 19c-4.5 1.5-4.5-2.5-6-3m12 6v-3.8a3.3 3.3 0 0 0-.9-2.6c3.1-.3 6.4-1.5 6.4-7a5.4 5.4 0 0 0-1.5-3.8 5 5 0 0 0-.1-3.7s-1.2-.4-3.9 1.5a13.4 13.4 0 0 0-7 0C5.3 1.2 4.1 1.6 4.1 1.6a5 5 0 0 0-.1 3.7A5.4 5.4 0 0 0 2.5 9c0 5.5 3.3 6.7 6.4 7a3.3 3.3 0 0 0-.9 2.6V22"/></svg>',
		'link'          => '<svg class="ms-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.1 0l2.8-2.8a5 5 0 0 0-7.1-7.1L11.2 4.7"/><path d="M14 11a5 5 0 0 0-7.1 0l-2.8 2.8a5 5 0 0 0 7.1 7.1l1.6-1.6"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['link'];
}

/**
 * Render native WordPress Social Links Menu with automatic host-based icon mapping.
 *
 * @param string $variant Visual variant: orb, outline, or pill.
 */
function mosstore_render_social_menu( $variant = 'orb' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['social'] ) ) {
		return;
	}

	$items = wp_get_nav_menu_items( $locations['social'] );
	if ( empty( $items ) || ! is_array( $items ) ) {
		return;
	}

	$host_map = array(
		'instagram.com' => 'instagram',
		'facebook.com'  => 'facebook',
		'fb.com'        => 'facebook',
		'x.com'         => 'x',
		'twitter.com'   => 'x',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'linkedin.com'  => 'linkedin',
		'pinterest.com' => 'pinterest',
		'github.com'    => 'github',
	);

	$allowed_svg = mosstore_allowed_svg_tags();
	$variant_cls = 'ms-social-' . sanitize_html_class( $variant );

	echo '<ul class="ms-social-list ' . esc_attr( $variant_cls ) . '">';
	foreach ( $items as $mosstore_item ) {
		if ( empty( $mosstore_item->url ) ) {
			continue;
		}
		$host = strtolower( (string) wp_parse_url( $mosstore_item->url, PHP_URL_HOST ) );
		$host = preg_replace( '/^www\./', '', $host );
		$icon = 'link';

		foreach ( $host_map as $domain => $icon_name ) {
			if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
				$icon = $icon_name;
				break;
			}
		}

		$label = ! empty( $mosstore_item->title ) ? $mosstore_item->title : ucfirst( $icon );
		echo '<li><a class="ms-social-link" href="' . esc_url( $mosstore_item->url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $label ) . '">';
		echo wp_kses( mosstore_icon_svg( $icon ), $allowed_svg );
		if ( 'pill' === $variant ) {
			echo '<span>' . esc_html( $label ) . '</span>';
		}
		echo '</a></li>';
	}
	echo '</ul>';
}

/**
 * Clean fallback primary navigation when no menu is assigned.
 */
function mosstore_fallback_nav() {
	echo '<ul class="ms-nav-list">';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'mosstore' ) . '</a></li>';

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			echo '<li class="menu-item"><a href="' . esc_url( $shop_url ) . '">' . esc_html__( 'Shop', 'mosstore' ) . '</a></li>';
		}
	}

	$mosstore_pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'number'      => 5,
			'parent'      => 0,
		)
	);

	foreach ( $mosstore_pages as $mosstore_page ) {
		echo '<li class="menu-item"><a href="' . esc_url( get_permalink( $mosstore_page->ID ) ) . '">' . esc_html( mosstore_get_post_title( $mosstore_page->ID ) ) . '</a></li>';
	}

	echo '</ul>';
}
