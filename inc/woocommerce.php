<?php
/**
 * Presentational WooCommerce integration for MosStore.
 *
 * Strictly visual layout hooks, catalog columns, Sold Out badges, and cart fragments.
 * All SEO and Schema.org MerchantReturnPolicy enrichment lives in MosStore Companion.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove default WooCommerce wrappers and breadcrumb so MosStore templates control semantics.
 */
function mosstore_wc_init_hooks() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'wp', 'mosstore_wc_init_hooks' );

/**
 * Set default shop product columns to 4 on desktop.
 *
 * @return int
 */
function mosstore_wc_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'mosstore_wc_loop_columns' );

/**
 * Set default shop products per page to 12.
 *
 * @return int
 */
function mosstore_wc_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'mosstore_wc_products_per_page', 20 );

/**
 * Add semantic out-of-stock class to WooCommerce product cards.
 *
 * @param string[]   $classes Post classes.
 * @param WC_Product $product Product object.
 * @return string[]
 */
function mosstore_wc_product_classes( $classes, $product ) {
	if ( $product instanceof WC_Product && ! $product->is_in_stock() ) {
		$classes[] = 'ms-is-soldout';
	}
	return $classes;
}
add_filter( 'woocommerce_post_class', 'mosstore_wc_product_classes', 10, 2 );

/**
 * Output Sold Out badge on product loop thumbnails.
 */
function mosstore_wc_loop_soldout_badge() {
	global $product;
	if ( ! ( $product instanceof WC_Product ) || $product->is_in_stock() ) {
		return;
	}

	echo '<span class="ms-badge-soldout">' . esc_html__( 'Sold Out', 'mosstore' ) . '</span>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'mosstore_wc_loop_soldout_badge', 9 );

/**
 * Output category eyebrow and stock badge above single product title.
 */
function mosstore_wc_single_product_eyebrow() {
	global $product;
	if ( ! ( $product instanceof WC_Product ) ) {
		return;
	}

	echo '<div class="ms-product-eyebrow">';
	if ( ! $product->is_in_stock() ) {
		echo '<span class="ms-badge-soldout ms-badge-inline">' . esc_html__( 'Sold Out', 'mosstore' ) . '</span>';
	}
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		echo '<a class="ms-product-cat-label" href="' . esc_url( get_term_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a>';
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'mosstore_wc_single_product_eyebrow', 3 );

/**
 * Render editorial delivery and weight specification box on single product pages.
 */
function mosstore_wc_single_delivery_box() {
	global $product;
	if ( ! ( $product instanceof WC_Product ) ) {
		return;
	}

	$weight      = $product->get_weight();
	$weight_unit = get_option( 'woocommerce_weight_unit', 'g' );
	?>
	<div class="ms-delivery-card">
		<h2 class="ms-delivery-title"><?php esc_html_e( 'Delivery & Care', 'mosstore' ); ?></h2>
		<dl class="ms-delivery-list">
			<?php if ( '' !== (string) $weight ) : ?>
				<div class="ms-delivery-row">
					<dt><?php esc_html_e( 'Weight', 'mosstore' ); ?></dt>
					<dd><?php echo esc_html( $weight . ' ' . $weight_unit ); ?></dd>
				</div>
			<?php endif; ?>
			<div class="ms-delivery-row">
				<dt><?php esc_html_e( 'Dispatch', 'mosstore' ); ?></dt>
				<dd><?php esc_html_e( 'Shipped within 24 hours after payment confirmation', 'mosstore' ); ?></dd>
			</div>
			<div class="ms-delivery-row">
				<dt><?php esc_html_e( 'Sizing Note', 'mosstore' ); ?></dt>
				<dd><?php esc_html_e( 'Allow 1-2.5 cm artisanal tailoring tolerance', 'mosstore' ); ?></dd>
			</div>
		</dl>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'mosstore_wc_single_delivery_box', 45 );

/**
 * Keep header cart item count synchronized during WooCommerce AJAX cart updates.
 *
 * @param array<string, string> $fragments Cart fragments map.
 * @return array<string, string>
 */
function mosstore_wc_cart_count_fragment( $fragments ) {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;

	ob_start();
	?>
	<span class="ms-cart-count<?php echo $count > 0 ? ' has-items' : ''; ?>"><?php echo esc_html( (string) $count ); ?></span>
	<?php
	$fragments['span.ms-cart-count'] = trim( (string) ob_get_clean() );

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'mosstore_wc_cart_count_fragment' );

/**
 * Fetch storefront products for New Arrival or Best Seller showcase sections.
 *
 * @param string $mode  Query mode: 'new' or 'bestseller'.
 * @param int    $limit Number of products to fetch.
 * @return WC_Product[]
 */
function mosstore_get_storefront_products( $mode = 'new', $limit = 4 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$args = array(
		'status' => 'publish',
		'limit'  => max( 1, (int) $limit ),
		'return' => 'objects',
	);

	if ( 'bestseller' === $mode ) {
		$args['orderby']  = 'meta_value_num';
		$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$args['order']    = 'DESC';
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	$products = wc_get_products( $args );

	if ( empty( $products ) && 'bestseller' === $mode ) {
		$products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => max( 1, (int) $limit ),
				'orderby' => 'date',
				'order'   => 'DESC',
				'return'  => 'objects',
			)
		);
	}

	return is_array( $products ) ? $products : array();
}
