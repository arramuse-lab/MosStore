<?php
/**
 * Accessible search form template with declarative WebMCP metadata.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_search_id   = wp_unique_id( 'ms-search-' );
$mosstore_svg_allowed = mosstore_allowed_svg_tags();
$mosstore_placeholder = class_exists( 'WooCommerce' )
	? __( 'Search pieces, collections, or stories...', 'mosstore' )
	: __( 'Search articles and pages...', 'mosstore' );
?>
<form
	role="search"
	method="get"
	class="ms-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_catalog"
	tooldescription="<?php esc_attr_e( 'Search products, collections, and editorial posts on this site.', 'mosstore' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $mosstore_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'mosstore' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $mosstore_search_id ); ?>"
		class="ms-search-input"
		placeholder="<?php echo esc_attr( $mosstore_placeholder ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		autocomplete="off"
	>
	<button type="submit" class="ms-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'mosstore' ); ?>">
		<?php echo wp_kses( mosstore_icon_svg( 'search' ), $mosstore_svg_allowed ); ?>
	</button>
</form>
