<?php
/**
 * WordPress.org Section 6-compliant onboarding notice and SEO compatibility bridge.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return official WordPress.org slugs and labels of supported SEO plugins.
 *
 * @return array<string, string>
 */
function mosstore_get_compatible_seo_plugins() {
	return array(
		'wordpress-seo'     => __( 'Yoast SEO', 'mosstore' ),
		'seo-by-rank-math'  => __( 'Rank Math SEO', 'mosstore' ),
		'all-in-one-seo-pack' => __( 'All in One SEO', 'mosstore' ),
		'wp-seopress'       => __( 'SEOPress', 'mosstore' ),
		'autodescription'   => __( 'The SEO Framework', 'mosstore' ),
	);
}

/**
 * Inspect active SEO plugin and MosStore Companion installation status.
 *
 * @return array<string, mixed>
 */
function mosstore_get_seo_companion_status() {
	$companion_file      = 'mosstore-companion/mosstore-companion.php';
	$companion_active    = defined( 'MOSSTORE_COMPANION_VERSION' );
	$companion_installed = file_exists( WP_PLUGIN_DIR . '/' . $companion_file );
	$seo_plugin_name     = '';

	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ) {
		$seo_plugin_name = __( 'Yoast SEO', 'mosstore' );
	} elseif ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ) {
		$seo_plugin_name = __( 'Rank Math SEO', 'mosstore' );
	} elseif ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		$seo_plugin_name = __( 'All in One SEO', 'mosstore' );
	} elseif ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ) {
		$seo_plugin_name = __( 'SEOPress', 'mosstore' );
	} elseif ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ) ) {
		$seo_plugin_name = __( 'The SEO Framework', 'mosstore' );
	}

	return array(
		'companion_active'    => $companion_active,
		'companion_installed' => $companion_installed,
		'companion_file'      => $companion_file,
		'seo_plugin_name'     => $seo_plugin_name,
	);
}

/**
 * Handle permanent per-user dismissal of the onboarding notice.
 */
function mosstore_handle_dismiss_notice() {
	if ( ! is_admin() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( empty( $_GET['mosstore_dismiss_notice'] ) ) {
		return;
	}

	$nonce = isset( $_GET['_mosstore_nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_mosstore_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'mosstore_dismiss_onboarding_notice' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), 'mosstore_onboarding_dismissed', 1 );

	$redirect = remove_query_arg( array( 'mosstore_dismiss_notice', '_mosstore_nonce' ) );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_init', 'mosstore_handle_dismiss_notice' );

/**
 * Reset notice dismissal for the activating user when switching to MosStore.
 */
function mosstore_reset_notice_on_switch() {
	$user_id = get_current_user_id();
	if ( $user_id > 0 ) {
		delete_user_meta( $user_id, 'mosstore_onboarding_dismissed' );
	}
}
add_action( 'after_switch_theme', 'mosstore_reset_notice_on_switch' );

/**
 * Display a dismissible Section 6-compliant onboarding notice on relevant admin screens.
 */
function mosstore_render_onboarding_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}

	$allowed_screens = array( 'dashboard', 'themes', 'plugins', 'appearance_page_mosstore-settings' );
	if ( ! in_array( $screen->id, $allowed_screens, true ) ) {
		return;
	}

	if ( get_user_meta( get_current_user_id(), 'mosstore_onboarding_dismissed', true ) ) {
		return;
	}

	$status = mosstore_get_seo_companion_status();
	if ( ! empty( $status['companion_active'] ) || ! empty( $status['seo_plugin_name'] ) ) {
		return;
	}

	$dismiss_url = wp_nonce_url(
		add_query_arg( 'mosstore_dismiss_notice', '1' ),
		'mosstore_dismiss_onboarding_notice',
		'_mosstore_nonce'
	);
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'Welcome to MosStore.', 'mosstore' ); ?></strong>
			<?php esc_html_e( 'Customize your storefront presets under Theme Settings, and activate your preferred SEO plugin (or MosStore Companion) for Schema.org JSON-LD and WooCommerce return policy metadata.', 'mosstore' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=mosstore-settings' ) ); ?>">
				<?php esc_html_e( 'Open MosStore Settings', 'mosstore' ); ?>
			</a>
			<?php if ( ! empty( $status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
				<?php
				$activate_url = wp_nonce_url(
					admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $status['companion_file'] ) ),
					'activate-plugin_' . $status['companion_file']
				);
				?>
				<a class="button" href="<?php echo esc_url( $activate_url ); ?>">
					<?php esc_html_e( 'Activate MosStore Companion', 'mosstore' ); ?>
				</a>
			<?php elseif ( current_user_can( 'install_plugins' ) ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=seo&tab=search&type=term' ) ); ?>">
					<?php esc_html_e( 'Browse SEO Plugins on WordPress.org', 'mosstore' ); ?>
				</a>
			<?php endif; ?>
			<a class="button-link" href="<?php echo esc_url( $dismiss_url ); ?>" style="margin-left:10px;">
				<?php esc_html_e( 'Dismiss', 'mosstore' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'mosstore_render_onboarding_notice' );
