<?php
/**
 * 404 Not Found template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mosstore_shop_url = ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'shop' ) ) ? wc_get_page_permalink( 'shop' ) : '';
?>

<section class="ms-page-section ms-not-found-section">
	<div class="ms-container ms-not-found-box">
		<p class="ms-not-found-code" aria-hidden="true">404</p>
		<h1 class="ms-page-title"><?php esc_html_e( 'Page Not Found', 'mosstore' ); ?></h1>
		<p class="ms-not-found-text">
			<?php esc_html_e( 'The piece or editorial entry you requested could not be found. Search the catalog below or return to our latest seasonal arrivals.', 'mosstore' ); ?>
		</p>
		<div class="ms-not-found-search">
			<?php get_search_form(); ?>
		</div>
		<div class="ms-not-found-actions">
			<a class="ms-btn ms-btn-accent" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Return Home', 'mosstore' ); ?>
			</a>
			<?php if ( $mosstore_shop_url ) : ?>
				<a class="ms-btn ms-btn-outline" href="<?php echo esc_url( $mosstore_shop_url ); ?>">
					<?php esc_html_e( 'Browse All Products', 'mosstore' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
