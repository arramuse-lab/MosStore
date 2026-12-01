<?php
/**
 * Master WooCommerce template for Shop Catalog, Product Archives, and Single Product views.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mosstore_svg_allowed  = mosstore_allowed_svg_tags();
$mosstore_is_catalog   = ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() );
$mosstore_shop_url     = ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'shop' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$mosstore_current_term = is_tax( 'product_cat' ) ? get_queried_object() : null;
?>

<section class="ms-page-section ms-wc-section">
	<div class="ms-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php if ( $mosstore_is_catalog ) : ?>
			<div class="ms-shop-mobile-bar">
				<button
					type="button"
					class="ms-btn ms-btn-outline ms-filter-toggle"
					id="ms-filter-toggle"
					aria-controls="ms-shop-sidebar"
					aria-expanded="false"
				>
					<?php echo wp_kses( mosstore_icon_svg( 'sliders' ), $mosstore_svg_allowed ); ?>
					<span><?php esc_html_e( 'Filters', 'mosstore' ); ?></span>
				</button>
			</div>

			<div class="ms-shop-layout">
				<aside class="ms-shop-sidebar" id="ms-shop-sidebar" aria-label="<?php esc_attr_e( 'Catalog Filters', 'mosstore' ); ?>">
					<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
						<?php dynamic_sidebar( 'shop-filters' ); ?>
					<?php else : ?>
						<div class="ms-filter-card">
							<div class="ms-filter-group">
								<?php
								if ( function_exists( 'get_product_search_form' ) ) {
									get_product_search_form();
								} else {
									get_search_form();
								}
								?>
							</div>

							<?php
							$mosstore_product_cats = get_terms(
								array(
									'taxonomy'   => 'product_cat',
									'hide_empty' => true,
									'parent'     => 0,
								)
							);
							if ( ! empty( $mosstore_product_cats ) && ! is_wp_error( $mosstore_product_cats ) ) :
								?>
								<div class="ms-filter-group">
									<h2 class="ms-filter-title"><?php esc_html_e( 'Categories', 'mosstore' ); ?></h2>
									<ul class="ms-filter-cat-list">
										<li>
											<a
												class="ms-filter-cat-link<?php echo ! $mosstore_current_term ? ' is-active' : ''; ?>"
												href="<?php echo esc_url( $mosstore_shop_url ); ?>"
											>
												<?php esc_html_e( 'All Products', 'mosstore' ); ?>
											</a>
										</li>
										<?php foreach ( $mosstore_product_cats as $mosstore_pcat ) : ?>
											<?php $mosstore_is_active_cat = ( $mosstore_current_term instanceof WP_Term && (int) $mosstore_current_term->term_id === (int) $mosstore_pcat->term_id ); ?>
											<li>
												<a
													class="ms-filter-cat-link<?php echo $mosstore_is_active_cat ? ' is-active' : ''; ?>"
													href="<?php echo esc_url( get_term_link( $mosstore_pcat ) ); ?>"
												>
													<span><?php echo esc_html( $mosstore_pcat->name ); ?></span>
													<span class="ms-count-badge"><?php echo esc_html( (string) $mosstore_pcat->count ); ?></span>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<div class="ms-filter-group">
								<h2 class="ms-filter-title"><?php esc_html_e( 'Sort By', 'mosstore' ); ?></h2>
								<ul class="ms-filter-cat-list">
									<li><a class="ms-filter-cat-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $mosstore_shop_url ) ); ?>"><?php esc_html_e( 'Newest Arrivals', 'mosstore' ); ?></a></li>
									<li><a class="ms-filter-cat-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $mosstore_shop_url ) ); ?>"><?php esc_html_e( 'Best Sellers', 'mosstore' ); ?></a></li>
									<li><a class="ms-filter-cat-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'price', $mosstore_shop_url ) ); ?>"><?php esc_html_e( 'Price: Low to High', 'mosstore' ); ?></a></li>
									<li><a class="ms-filter-cat-link" href="<?php echo esc_url( add_query_arg( 'orderby', 'price-desc', $mosstore_shop_url ) ); ?>"><?php esc_html_e( 'Price: High to Low', 'mosstore' ); ?></a></li>
								</ul>
							</div>
						</div>
					<?php endif; ?>
				</aside>

				<div class="ms-shop-stage">
					<?php woocommerce_content(); ?>
				</div>
			</div>
		<?php else : ?>
			<div class="ms-product-stage">
				<?php woocommerce_content(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
