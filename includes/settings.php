<?php
/**
 * MosStore Companion settings registration and WP Dashboard screen.
 *
 * @package MosStoreCompanion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return default companion plugin options.
 *
 * @return array<string, mixed>
 */
function mosstore_companion_get_default_options() {
	return array(
		'seo_enabled'            => 1,
		'llms_enabled'           => 1,
		'return_policy_enabled'  => 1,
		'return_country'         => 'ID',
		'return_policy_category' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
		'return_days'            => 7,
		'return_method'          => 'https://schema.org/ReturnByMail',
		'return_fees'            => 'https://schema.org/FreeReturn',
		'perf_disable_emojis'    => 0,
		'perf_trim_block_css'    => 0,
	);
}

/**
 * Retrieve merged companion options.
 *
 * @return array<string, mixed>
 */
function mosstore_companion_get_options() {
	$saved = get_option( 'mosstore_companion_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, mosstore_companion_get_default_options() );
}

/**
 * Sanitize companion plugin options.
 *
 * @param array<string, mixed> $input Raw option values.
 * @return array<string, mixed>
 */
function mosstore_companion_sanitize_options( $input ) {
	$defaults = mosstore_companion_get_default_options();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$allowed_categories = array(
		'https://schema.org/MerchantReturnFiniteReturnWindow',
		'https://schema.org/MerchantReturnUnlimitedWindow',
		'https://schema.org/MerchantReturnNotPermitted',
	);

	$allowed_methods = array(
		'https://schema.org/ReturnByMail',
		'https://schema.org/ReturnInStore',
		'https://schema.org/ReturnAtKiosk',
	);

	$allowed_fees = array(
		'https://schema.org/FreeReturn',
		'https://schema.org/ReturnShippingFees',
		'https://schema.org/RestockingFees',
	);

	$country = isset( $input['return_country'] ) ? strtoupper( preg_replace( '/[^a-zA-Z]/', '', (string) $input['return_country'] ) ) : $defaults['return_country'];
	if ( 2 !== strlen( $country ) ) {
		$country = $defaults['return_country'];
	}

	return array(
		'seo_enabled'            => ! empty( $input['seo_enabled'] ) ? 1 : 0,
		'llms_enabled'           => ! empty( $input['llms_enabled'] ) ? 1 : 0,
		'return_policy_enabled'  => ! empty( $input['return_policy_enabled'] ) ? 1 : 0,
		'return_country'         => $country,
		'return_policy_category' => ( isset( $input['return_policy_category'] ) && in_array( $input['return_policy_category'], $allowed_categories, true ) ) ? $input['return_policy_category'] : $defaults['return_policy_category'],
		'return_days'            => isset( $input['return_days'] ) ? max( 0, min( 365, (int) $input['return_days'] ) ) : $defaults['return_days'],
		'return_method'          => ( isset( $input['return_method'] ) && in_array( $input['return_method'], $allowed_methods, true ) ) ? $input['return_method'] : $defaults['return_method'],
		'return_fees'            => ( isset( $input['return_fees'] ) && in_array( $input['return_fees'], $allowed_fees, true ) ) ? $input['return_fees'] : $defaults['return_fees'],
		'perf_disable_emojis'    => ! empty( $input['perf_disable_emojis'] ) ? 1 : 0,
		'perf_trim_block_css'    => ! empty( $input['perf_trim_block_css'] ) ? 1 : 0,
	);
}

/**
 * Register companion settings via WordPress Settings API.
 */
function mosstore_companion_register_settings() {
	register_setting(
		'mosstore_companion_group',
		'mosstore_companion_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mosstore_companion_sanitize_options',
			'default'           => mosstore_companion_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'mosstore_companion_register_settings' );

/**
 * Register Settings -> MosStore Companion page.
 */
function mosstore_companion_add_settings_page() {
	add_options_page(
		__( 'MosStore Companion', 'mosstore-companion' ),
		__( 'MosStore Companion', 'mosstore-companion' ),
		'manage_options',
		'mosstore-companion',
		'mosstore_companion_render_settings_page'
	);
}
add_action( 'admin_menu', 'mosstore_companion_add_settings_page' );

/**
 * Render the Settings -> MosStore Companion page.
 */
function mosstore_companion_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$mosstore_comp_opts   = mosstore_companion_get_options();
	$mosstore_comp_yield  = mosstore_companion_detected_seo_plugin();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MosStore Companion Settings', 'mosstore-companion' ); ?></h1>

		<?php if ( '' !== $mosstore_comp_yield ) : ?>
			<div class="notice notice-info inline">
				<p>
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: active SEO plugin name */
							__( 'Auto-Yield Active: %s is detected. Meta descriptions, canonicals, wp_robots, Open Graph/Twitter Cards, Schema.org @graph JSON-LD, and MerchantReturnPolicy hooks are automatically paused to prevent duplicate tags.', 'mosstore-companion' ),
							$mosstore_comp_yield
						)
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'mosstore_companion_group' ); ?>

			<h2><?php esc_html_e( 'Technical SEO & Schema.org @graph', 'mosstore-companion' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Technical SEO Engine', 'mosstore-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="mosstore_companion_options[seo_enabled]" value="1" <?php checked( $mosstore_comp_opts['seo_enabled'], 1 ); ?>>
							<?php esc_html_e( 'Enable meta descriptions, non-singular canonicals, search/404 noindex robots, Open Graph, Twitter Cards, and Schema.org @graph JSON-LD (auto-yields to Yoast, Rank Math, AIOSEO, SEOPress, and The SEO Framework)', 'mosstore-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Agentic /llms.txt Endpoint', 'mosstore-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="mosstore_companion_options[llms_enabled]" value="1" <?php checked( $mosstore_comp_opts['llms_enabled'], 1 ); ?>>
							<?php esc_html_e( 'Serve dynamic /llms.txt Markdown index (automatically yields if a physical llms.txt file exists)', 'mosstore-companion' ); ?>
						</label>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'WooCommerce MerchantReturnPolicy Enrichment', 'mosstore-companion' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Enable Return Policy Schema', 'mosstore-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="mosstore_companion_options[return_policy_enabled]" value="1" <?php checked( $mosstore_comp_opts['return_policy_enabled'], 1 ); ?>>
							<?php esc_html_e( 'Inject MerchantReturnPolicy into WooCommerce Product & Offer structured data', 'mosstore-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="msc-return-country"><?php esc_html_e( 'Applicable Country (ISO 3166-1 alpha-2)', 'mosstore-companion' ); ?></label></th>
					<td>
						<input type="text" id="msc-return-country" name="mosstore_companion_options[return_country]" value="<?php echo esc_attr( $mosstore_comp_opts['return_country'] ); ?>" maxlength="2" class="small-text">
						<p class="description"><?php esc_html_e( 'Example: ID, US, GB, SG, MY.', 'mosstore-companion' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="msc-return-category"><?php esc_html_e( 'Return Policy Category', 'mosstore-companion' ); ?></label></th>
					<td>
						<select id="msc-return-category" name="mosstore_companion_options[return_policy_category]">
							<option value="https://schema.org/MerchantReturnFiniteReturnWindow" <?php selected( $mosstore_comp_opts['return_policy_category'], 'https://schema.org/MerchantReturnFiniteReturnWindow' ); ?>><?php esc_html_e( 'Finite Return Window', 'mosstore-companion' ); ?></option>
							<option value="https://schema.org/MerchantReturnUnlimitedWindow" <?php selected( $mosstore_comp_opts['return_policy_category'], 'https://schema.org/MerchantReturnUnlimitedWindow' ); ?>><?php esc_html_e( 'Unlimited Return Window', 'mosstore-companion' ); ?></option>
							<option value="https://schema.org/MerchantReturnNotPermitted" <?php selected( $mosstore_comp_opts['return_policy_category'], 'https://schema.org/MerchantReturnNotPermitted' ); ?>><?php esc_html_e( 'Returns Not Permitted', 'mosstore-companion' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="msc-return-days"><?php esc_html_e( 'Return Window (Days)', 'mosstore-companion' ); ?></label></th>
					<td>
						<input type="number" id="msc-return-days" name="mosstore_companion_options[return_days]" value="<?php echo esc_attr( (string) $mosstore_comp_opts['return_days'] ); ?>" min="0" max="365" class="small-text">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="msc-return-method"><?php esc_html_e( 'Return Method', 'mosstore-companion' ); ?></label></th>
					<td>
						<select id="msc-return-method" name="mosstore_companion_options[return_method]">
							<option value="https://schema.org/ReturnByMail" <?php selected( $mosstore_comp_opts['return_method'], 'https://schema.org/ReturnByMail' ); ?>><?php esc_html_e( 'Return by Mail', 'mosstore-companion' ); ?></option>
							<option value="https://schema.org/ReturnInStore" <?php selected( $mosstore_comp_opts['return_method'], 'https://schema.org/ReturnInStore' ); ?>><?php esc_html_e( 'Return in Store', 'mosstore-companion' ); ?></option>
							<option value="https://schema.org/ReturnAtKiosk" <?php selected( $mosstore_comp_opts['return_method'], 'https://schema.org/ReturnAtKiosk' ); ?>><?php esc_html_e( 'Return at Kiosk', 'mosstore-companion' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="msc-return-fees"><?php esc_html_e( 'Return Fees', 'mosstore-companion' ); ?></label></th>
					<td>
						<select id="msc-return-fees" name="mosstore_companion_options[return_fees]">
							<option value="https://schema.org/FreeReturn" <?php selected( $mosstore_comp_opts['return_fees'], 'https://schema.org/FreeReturn' ); ?>><?php esc_html_e( 'Free Return', 'mosstore-companion' ); ?></option>
							<option value="https://schema.org/ReturnShippingFees" <?php selected( $mosstore_comp_opts['return_fees'], 'https://schema.org/ReturnShippingFees' ); ?>><?php esc_html_e( 'Customer Pays Return Shipping', 'mosstore-companion' ); ?></option>
							<option value="https://schema.org/RestockingFees" <?php selected( $mosstore_comp_opts['return_fees'], 'https://schema.org/RestockingFees' ); ?>><?php esc_html_e( 'Restocking Fees Apply', 'mosstore-companion' ); ?></option>
						</select>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Opt-In Performance Trimming', 'mosstore-companion' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Head & Emoji Cleanup', 'mosstore-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="mosstore_companion_options[perf_disable_emojis]" value="1" <?php checked( $mosstore_comp_opts['perf_disable_emojis'], 1 ); ?>>
							<?php esc_html_e( 'Remove WordPress emoji scripts/styles, generator tag, RSD, WLW manifest, and shortlink headers', 'mosstore-companion' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Non-Singular Block CSS Trimming', 'mosstore-companion' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="mosstore_companion_options[perf_trim_block_css]" value="1" <?php checked( $mosstore_comp_opts['perf_trim_block_css'], 1 ); ?>>
							<?php esc_html_e( 'Dequeue unused core block stylesheets on non-singular listing views', 'mosstore-companion' ); ?>
						</label>
					</td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
