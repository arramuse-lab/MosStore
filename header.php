<?php
/**
 * Header template for MosStore.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

$mosstore_opts        = mosstore_get_options();
$mosstore_svg_allowed = mosstore_allowed_svg_tags();
$mosstore_is_home_h1  = ( is_front_page() && is_home() && ! is_paged() );
$mosstore_wc_active   = class_exists( 'WooCommerce' );
$mosstore_cart_count  = ( $mosstore_wc_active && function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="ms-skip-link" href="#ms-main"><?php esc_html_e( 'Skip to content', 'mosstore' ); ?></a>

<header class="ms-header" id="ms-header" role="banner">
	<div class="ms-header-inner">
		<div class="ms-header-start">
			<button
				type="button"
				class="ms-icon-btn ms-menu-toggle"
				id="ms-menu-toggle"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'mosstore' ); ?>"
				aria-controls="ms-mobile-drawer"
				aria-expanded="false"
			>
				<?php echo wp_kses( mosstore_icon_svg( 'menu' ), $mosstore_svg_allowed ); ?>
			</button>

			<div class="ms-brand">
				<?php if ( has_custom_logo() ) : ?>
					<div class="ms-custom-logo"><?php the_custom_logo(); ?></div>
					<?php if ( $mosstore_is_home_h1 ) : ?>
						<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
					<?php endif; ?>
				<?php else : ?>
					<?php if ( $mosstore_is_home_h1 ) : ?>
						<h1 class="ms-site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
						</h1>
					<?php else : ?>
						<p class="ms-site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
						</p>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>

		<nav class="ms-desktop-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'mosstore' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ms-nav-list',
					'depth'          => 3,
					'fallback_cb'    => 'mosstore_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="ms-header-actions">
			<button
				type="button"
				class="ms-icon-btn ms-search-toggle"
				id="ms-search-toggle"
				aria-label="<?php esc_attr_e( 'Toggle search', 'mosstore' ); ?>"
				aria-controls="ms-search-popover"
				aria-expanded="false"
			>
				<?php echo wp_kses( mosstore_icon_svg( 'search' ), $mosstore_svg_allowed ); ?>
			</button>

			<?php if ( $mosstore_wc_active && function_exists( 'wc_get_page_permalink' ) ) : ?>
				<?php $mosstore_account_url = wc_get_page_permalink( 'myaccount' ); ?>
				<?php if ( $mosstore_account_url ) : ?>
					<a class="ms-icon-btn" href="<?php echo esc_url( $mosstore_account_url ); ?>" aria-label="<?php esc_attr_e( 'My Account', 'mosstore' ); ?>">
						<?php echo wp_kses( mosstore_icon_svg( 'user' ), $mosstore_svg_allowed ); ?>
					</a>
				<?php endif; ?>

				<?php $mosstore_cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : ''; ?>
				<?php if ( $mosstore_cart_url ) : ?>
					<a class="ms-icon-btn ms-cart-btn" href="<?php echo esc_url( $mosstore_cart_url ); ?>" aria-label="<?php esc_attr_e( 'Shopping Bag', 'mosstore' ); ?>">
						<?php echo wp_kses( mosstore_icon_svg( 'bag' ), $mosstore_svg_allowed ); ?>
						<span class="ms-cart-count<?php echo $mosstore_cart_count > 0 ? ' has-items' : ''; ?>"><?php echo esc_html( (string) $mosstore_cart_count ); ?></span>
					</a>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>

	<div class="ms-search-popover" id="ms-search-popover" hidden>
		<div class="ms-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<div class="ms-drawer-backdrop" id="ms-drawer-backdrop" hidden></div>
<nav class="ms-mobile-drawer" id="ms-mobile-drawer" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'mosstore' ); ?>" hidden>
	<div class="ms-drawer-head">
		<span class="ms-drawer-brand"><?php bloginfo( 'name' ); ?></span>
		<button
			type="button"
			class="ms-icon-btn ms-drawer-close"
			id="ms-drawer-close"
			aria-label="<?php esc_attr_e( 'Close navigation menu', 'mosstore' ); ?>"
		>
			<?php echo wp_kses( mosstore_icon_svg( 'close' ), $mosstore_svg_allowed ); ?>
		</button>
	</div>
	<div class="ms-drawer-body">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'ms-mobile-nav-list',
				'depth'          => 3,
				'fallback_cb'    => 'mosstore_fallback_nav',
			)
		);
		?>
		<div class="ms-drawer-footer">
			<?php mosstore_render_social_menu( 'outline' ); ?>
		</div>
	</div>
</nav>

<?php if ( has_header_image() ) : ?>
	<div class="ms-custom-header-banner">
		<?php the_header_image_tag( array( 'class' => 'ms-custom-header-img' ) ); ?>
	</div>
<?php endif; ?>

<main id="ms-main" class="ms-main" role="main" tabindex="-1">
