<?php
/**
 * Footer template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_opts        = mosstore_get_options();
$mosstore_svg_allowed = mosstore_allowed_svg_tags();
$mosstore_shop_url    = ( function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
</main>

<footer class="ms-footer" role="contentinfo">
	<div class="ms-footer-monogram">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="ms-footer-brand-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		<?php endif; ?>
	</div>

	<div class="ms-container ms-footer-grid">
		<div class="ms-footer-col">
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<?php dynamic_sidebar( 'footer-1' ); ?>
			<?php else : ?>
				<h2 class="ms-footer-heading"><?php echo esc_html( sprintf( /* translators: %s: site name */ __( 'About %s', 'mosstore' ), get_bloginfo( 'name' ) ) ); ?></h2>
				<?php if ( ! empty( $mosstore_opts['footer_about'] ) ) : ?>
					<p class="ms-footer-text"><?php echo esc_html( $mosstore_opts['footer_about'] ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="ms-footer-col">
			<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
				<?php dynamic_sidebar( 'footer-2' ); ?>
			<?php else : ?>
				<h2 class="ms-footer-heading"><?php esc_html_e( 'Explore', 'mosstore' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'ms-footer-links',
							'depth'          => 1,
						)
					);
				} else {
					echo '<ul class="ms-footer-links">';
					echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'mosstore' ) . '</a></li>';
					if ( class_exists( 'WooCommerce' ) && $mosstore_shop_url ) {
						echo '<li><a href="' . esc_url( $mosstore_shop_url ) . '">' . esc_html__( 'All Products', 'mosstore' ) . '</a></li>';
					}
					$mosstore_footer_cats = get_categories(
						array(
							'number'     => 4,
							'hide_empty' => true,
						)
					);
					foreach ( $mosstore_footer_cats as $mosstore_fcat ) {
						echo '<li><a href="' . esc_url( get_category_link( $mosstore_fcat->term_id ) ) . '">' . esc_html( $mosstore_fcat->name ) . '</a></li>';
					}
					echo '</ul>';
				}
				?>
			<?php endif; ?>
		</div>

		<div class="ms-footer-col">
			<h2 class="ms-footer-heading"><?php esc_html_e( 'Client Care', 'mosstore' ); ?></h2>
			<ul class="ms-footer-links">
				<?php if ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'myaccount' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Account & Orders', 'mosstore' ); ?></a></li>
				<?php endif; ?>
				<?php if ( function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ) : ?>
					<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'mosstore' ); ?></a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"><?php esc_html_e( 'Search Catalog', 'mosstore' ); ?></a></li>
			</ul>
		</div>

		<div class="ms-footer-col">
			<h2 class="ms-footer-heading"><?php esc_html_e( 'Follow Us', 'mosstore' ); ?></h2>
			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<?php mosstore_render_social_menu( 'orb' ); ?>
			<?php else : ?>
				<p class="ms-footer-text"><?php esc_html_e( 'Assign a Social Links Menu under Appearance -> Menus to display your boutique channels here.', 'mosstore' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="ms-container ms-footer-bottom">
		<p class="ms-copyright">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: current year, 2: site name */
					__( '© %1$s %2$s. All rights reserved.', 'mosstore' ),
					wp_date( 'Y' ),
					get_bloginfo( 'name' )
				)
			);
			?>
		</p>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="ms-footer-legal-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'mosstore' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'ms-footer-inline-links',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</footer>

<?php if ( ! empty( $mosstore_opts['concierge_url'] ) ) : ?>
	<a
		class="ms-concierge-fab"
		href="<?php echo esc_url( $mosstore_opts['concierge_url'] ); ?>"
		target="_blank"
		rel="noopener noreferrer"
		aria-label="<?php echo esc_attr( ! empty( $mosstore_opts['concierge_label'] ) ? $mosstore_opts['concierge_label'] : __( 'Contact Concierge', 'mosstore' ) ); ?>"
	>
		<?php echo wp_kses( mosstore_icon_svg( 'chat' ), $mosstore_svg_allowed ); ?>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
