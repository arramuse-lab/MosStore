<?php
/**
 * MosStore WP Dashboard Settings and dynamic CSS custom property engine.
 *
 * @package MosStore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return built-in 1-click design presets.
 *
 * @return array<string, array<string, mixed>>
 */
function mosstore_get_presets() {
	return array(
		'pure-atelier' => array(
			'label'           => __( 'Pure Atelier', 'mosstore' ),
			'description'     => __( 'Crisp gallery white with warm stone ink, sharp buttons, and slate accents.', 'mosstore' ),
			'bg_color'        => '#ffffff',
			'surface_color'   => '#ffffff',
			'accent_color'    => '#64748b',
			'accent_hover'    => '#475569',
			'heading_color'   => '#1c1917',
			'body_color'      => '#292524',
			'muted_color'     => '#57534e',
			'borderless'      => 0,
			'ambient_glow'    => 0,
			'box_radius'      => 8,
			'surface_opacity' => 100,
			'backdrop_blur'   => 0,
		),
		'warm-linen'   => array(
			'label'           => __( 'Warm Linen', 'mosstore' ),
			'description'     => __( 'Soft ivory lookbook canvas with borderless surfaces and espresso typography.', 'mosstore' ),
			'bg_color'        => '#f7f4ef',
			'surface_color'   => '#ffffff',
			'accent_color'    => '#57534e',
			'accent_hover'    => '#292524',
			'heading_color'   => '#1c1917',
			'body_color'      => '#292524',
			'muted_color'     => '#57534e',
			'borderless'      => 1,
			'ambient_glow'    => 0,
			'box_radius'      => 4,
			'surface_opacity' => 100,
			'backdrop_blur'   => 0,
		),
		'liquid-glass' => array(
			'label'           => __( 'Liquid Glass', 'mosstore' ),
			'description'     => __( 'Frosted translucent glass surfaces with soft radial ambient lighting.', 'mosstore' ),
			'bg_color'        => '#edf0f5',
			'surface_color'   => '#ffffff',
			'accent_color'    => '#475569',
			'accent_hover'    => '#334155',
			'heading_color'   => '#0f172a',
			'body_color'      => '#334155',
			'muted_color'     => '#475569',
			'borderless'      => 1,
			'ambient_glow'    => 1,
			'box_radius'      => 6,
			'surface_opacity' => 24,
			'backdrop_blur'   => 18,
		),
		'noir-atelier' => array(
			'label'           => __( 'Noir Atelier', 'mosstore' ),
			'description'     => __( 'Smoked midnight dark mode with luminous stone typography and subtle glass depth.', 'mosstore' ),
			'bg_color'        => '#0e0e10',
			'surface_color'   => '#1c1917',
			'accent_color'    => '#a8a29e',
			'accent_hover'    => '#d6d3d1',
			'heading_color'   => '#fafaf9',
			'body_color'      => '#e7e5e4',
			'muted_color'     => '#a8a29e',
			'borderless'      => 0,
			'ambient_glow'    => 1,
			'box_radius'      => 8,
			'surface_opacity' => 72,
			'backdrop_blur'   => 16,
		),
	);
}

/**
 * Return default theme option values.
 *
 * @return array<string, mixed>
 */
function mosstore_get_default_options() {
	return array(
		'preset'             => 'pure-atelier',
		'sidebar_position'   => 'none',
		'header_overlay'     => 1,
		'borderless'         => 0,
		'ambient_glow'       => 0,
		'box_radius'         => 8,
		'surface_opacity'    => 100,
		'backdrop_blur'      => 0,
		'bg_color'           => '#ffffff',
		'surface_color'      => '#ffffff',
		'accent_color'       => '#64748b',
		'accent_hover'       => '#475569',
		'heading_color'      => '#1c1917',
		'body_color'         => '#292524',
		'muted_color'        => '#57534e',
		'show_hero'          => 1,
		'hero_image_id'      => 0,
		'hero_eyebrow'       => __( 'New Drop', 'mosstore' ),
		'hero_title'         => __( 'Quiet Tailoring', 'mosstore' ),
		'hero_subtitle'      => __( 'Fluid silhouettes crafted in breathable drape fabrics for everyday grace and simplicity.', 'mosstore' ),
		'hero_cta_label'     => __( 'Explore Collection', 'mosstore' ),
		'hero_cta_url'       => '#ms-new-arrivals',
		'show_new_arrivals'  => 1,
		'new_arrivals_title' => __( 'NEW ARRIVAL', 'mosstore' ),
		'new_arrivals_url'   => '',
		'show_campaign'      => 1,
		'campaign_image_id'  => 0,
		'campaign_watermark' => '',
		'campaign_caption'   => __( 'Effortless layering shaped for motion, poise, and enduring wardrobe calm.', 'mosstore' ),
		'campaign_cta_label' => __( 'Shop Editorial', 'mosstore' ),
		'campaign_cta_url'   => '',
		'show_bestsellers'   => 1,
		'bestsellers_title'  => __( 'BEST SELLER', 'mosstore' ),
		'concierge_url'      => '',
		'concierge_label'    => __( 'Contact Concierge', 'mosstore' ),
		'footer_about'       => __( 'Modern modest wardrobe essentials designed with measured drape, natural tones, and timeless simplicity.', 'mosstore' ),
	);
}

/**
 * Retrieve merged theme options.
 *
 * @return array<string, mixed>
 */
function mosstore_get_options() {
	$saved    = get_option( 'mosstore_options', array() );
	$defaults = mosstore_get_default_options();

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Sanitize a URL or in-page anchor hash.
 *
 * @param string $value Raw URL or #anchor value.
 * @return string
 */
function mosstore_sanitize_url_or_anchor( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	if ( '#' === substr( $value, 0, 1 ) ) {
		$anchor = preg_replace( '/[^a-zA-Z0-9_-]/', '', substr( $value, 1 ) );
		return '' !== $anchor ? '#' . $anchor : '';
	}

	return esc_url_raw( $value );
}

/**
 * Sanitize all MosStore theme options.
 *
 * @param array<string, mixed> $input Raw submitted values.
 * @return array<string, mixed>
 */
function mosstore_sanitize_options( $input ) {
	$defaults = mosstore_get_default_options();
	$presets  = array_keys( mosstore_get_presets() );
	$sidebars = array( 'none', 'left', 'right' );

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$out = array();

	$out['preset']           = ( isset( $input['preset'] ) && in_array( $input['preset'], $presets, true ) ) ? $input['preset'] : $defaults['preset'];
	$out['sidebar_position'] = ( isset( $input['sidebar_position'] ) && in_array( $input['sidebar_position'], $sidebars, true ) ) ? $input['sidebar_position'] : $defaults['sidebar_position'];

	$checkboxes = array( 'header_overlay', 'borderless', 'ambient_glow', 'show_hero', 'show_new_arrivals', 'show_campaign', 'show_bestsellers' );
	foreach ( $checkboxes as $key ) {
		$out[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
	}

	$out['box_radius']      = isset( $input['box_radius'] ) ? max( 0, min( 24, (int) $input['box_radius'] ) ) : $defaults['box_radius'];
	$out['surface_opacity'] = isset( $input['surface_opacity'] ) ? max( 5, min( 100, (int) $input['surface_opacity'] ) ) : $defaults['surface_opacity'];
	$out['backdrop_blur']   = isset( $input['backdrop_blur'] ) ? max( 0, min( 32, (int) $input['backdrop_blur'] ) ) : $defaults['backdrop_blur'];

	$colors = array( 'bg_color', 'surface_color', 'accent_color', 'accent_hover', 'heading_color', 'body_color', 'muted_color' );
	foreach ( $colors as $color_key ) {
		$sanitized         = isset( $input[ $color_key ] ) ? sanitize_hex_color( $input[ $color_key ] ) : '';
		$out[ $color_key ] = $sanitized ? $sanitized : $defaults[ $color_key ];
	}

	$out['hero_image_id']     = isset( $input['hero_image_id'] ) ? absint( $input['hero_image_id'] ) : 0;
	$out['campaign_image_id'] = isset( $input['campaign_image_id'] ) ? absint( $input['campaign_image_id'] ) : 0;

	$text_fields = array(
		'hero_eyebrow',
		'hero_title',
		'hero_cta_label',
		'new_arrivals_title',
		'campaign_watermark',
		'campaign_cta_label',
		'bestsellers_title',
		'concierge_label',
	);
	foreach ( $text_fields as $text_key ) {
		$out[ $text_key ] = isset( $input[ $text_key ] ) ? sanitize_text_field( $input[ $text_key ] ) : $defaults[ $text_key ];
	}

	$textarea_fields = array( 'hero_subtitle', 'campaign_caption', 'footer_about' );
	foreach ( $textarea_fields as $area_key ) {
		$out[ $area_key ] = isset( $input[ $area_key ] ) ? sanitize_textarea_field( $input[ $area_key ] ) : $defaults[ $area_key ];
	}

	$url_fields = array( 'hero_cta_url', 'new_arrivals_url', 'campaign_cta_url', 'concierge_url' );
	foreach ( $url_fields as $url_key ) {
		$out[ $url_key ] = isset( $input[ $url_key ] ) ? mosstore_sanitize_url_or_anchor( $input[ $url_key ] ) : $defaults[ $url_key ];
	}

	return $out;
}

/**
 * Register theme settings via WordPress Settings API.
 */
function mosstore_register_settings() {
	register_setting(
		'mosstore_settings_group',
		'mosstore_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mosstore_sanitize_options',
			'default'           => mosstore_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'mosstore_register_settings' );

/**
 * Register Appearance -> MosStore Settings page.
 */
function mosstore_add_settings_page() {
	add_theme_page(
		__( 'MosStore Settings', 'mosstore' ),
		__( 'MosStore Settings', 'mosstore' ),
		'edit_theme_options',
		'mosstore-settings',
		'mosstore_render_settings_page'
	);
}
add_action( 'admin_menu', 'mosstore_add_settings_page' );

/**
 * Enqueue scoped assets for Appearance -> MosStore Settings only.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function mosstore_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_mosstore-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'mosstore-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		MOSSTORE_VERSION
	);

	wp_enqueue_script(
		'mosstore-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		MOSSTORE_VERSION,
		true
	);

	wp_localize_script(
		'mosstore-admin',
		'mosstoreAdmin',
		array(
			'presets' => mosstore_get_presets(),
			'i18n'    => array(
				'selectImage' => __( 'Select Banner Image', 'mosstore' ),
				'useImage'    => __( 'Use This Image', 'mosstore' ),
				'noImage'     => __( 'No image selected', 'mosstore' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'mosstore_enqueue_admin_assets' );

/**
 * Convert a 6-character hex color into an RGB triplet string.
 *
 * @param string $hex Hex color string.
 * @return string Comma-separated RGB values.
 */
function mosstore_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return '255, 255, 255';
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	return $r . ', ' . $g . ', ' . $b;
}

/**
 * Determine whether a hex color is perceptually dark using WCAG relative luminance.
 *
 * @param string $hex Hex color string.
 * @return bool
 */
function mosstore_is_dark_color( $hex ) {
	$parts = array_map( 'intval', explode( ',', mosstore_hex_to_rgb( $hex ) ) );
	if ( 3 !== count( $parts ) ) {
		return false;
	}
	$linear = array();
	foreach ( $parts as $channel ) {
		$c        = $channel / 255;
		$linear[] = ( $c <= 0.03928 ) ? ( $c / 12.92 ) : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	}
	$luminance = ( 0.2126 * $linear[0] ) + ( 0.7152 * $linear[1] ) + ( 0.0722 * $linear[2] );
	return $luminance < 0.22;
}

/**
 * Build dynamic inline CSS containing bundled @font-face declarations and :root tokens.
 *
 * @return string
 */
function mosstore_build_dynamic_css() {
	$opts          = mosstore_get_options();
	$font_dir      = esc_url( get_template_directory_uri() . '/assets/fonts' );
	$surface_rgb   = mosstore_hex_to_rgb( $opts['surface_color'] );
	$heading_rgb   = mosstore_hex_to_rgb( $opts['heading_color'] );
	$accent_rgb    = mosstore_hex_to_rgb( $opts['accent_color'] );
	$bg_rgb        = mosstore_hex_to_rgb( $opts['bg_color'] );
	$alpha         = number_format( (int) $opts['surface_opacity'] / 100, 2, '.', '' );
	$radius        = (int) $opts['box_radius'];
	$blur          = (int) $opts['backdrop_blur'];
	$is_dark       = mosstore_is_dark_color( $opts['bg_color'] );
	$border_alpha  = $is_dark ? '0.16' : '0.11';
	$subtle_alpha  = $is_dark ? '0.07' : '0.04';
	$accent_fg     = mosstore_is_dark_color( $opts['accent_color'] ) ? '#ffffff' : '#111827';
	$header_bg_rgb = $bg_rgb;

	$css  = "@font-face{font-family:'Raleway';src:url('{$font_dir}/raleway-variable-latin.woff2') format('woff2');font-weight:100 900;font-style:normal;font-display:swap;}";
	$css .= "@font-face{font-family:'Inter';src:url('{$font_dir}/inter-variable-latin.woff2') format('woff2');font-weight:100 900;font-style:normal;font-display:swap;}";
	$css .= ':root{';
	$css .= '--ms-font-display:"Raleway",ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;';
	$css .= '--ms-font-body:"Inter",ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;';
	$css .= '--ms-bg:' . esc_attr( $opts['bg_color'] ) . ';';
	$css .= '--ms-bg-rgb:' . esc_attr( $bg_rgb ) . ';';
	$css .= '--ms-header-bg-rgb:' . esc_attr( $header_bg_rgb ) . ';';
	$css .= '--ms-surface-solid:' . esc_attr( $opts['surface_color'] ) . ';';
	$css .= '--ms-surface-rgb:' . esc_attr( $surface_rgb ) . ';';
	$css .= '--ms-surface-alpha:' . esc_attr( $alpha ) . ';';
	$css .= '--ms-surface:rgba(' . esc_attr( $surface_rgb ) . ',' . esc_attr( $alpha ) . ');';
	$css .= '--ms-accent:' . esc_attr( $opts['accent_color'] ) . ';';
	$css .= '--ms-accent-rgb:' . esc_attr( $accent_rgb ) . ';';
	$css .= '--ms-accent-hover:' . esc_attr( $opts['accent_hover'] ) . ';';
	$css .= '--ms-accent-fg:' . esc_attr( $accent_fg ) . ';';
	$css .= '--ms-heading:' . esc_attr( $opts['heading_color'] ) . ';';
	$css .= '--ms-heading-rgb:' . esc_attr( $heading_rgb ) . ';';
	$css .= '--ms-body:' . esc_attr( $opts['body_color'] ) . ';';
	$css .= '--ms-muted:' . esc_attr( $opts['muted_color'] ) . ';';
	$css .= '--ms-border:rgba(' . esc_attr( $heading_rgb ) . ',' . esc_attr( $border_alpha ) . ');';
	$css .= '--ms-subtle:rgba(' . esc_attr( $heading_rgb ) . ',' . esc_attr( $subtle_alpha ) . ');';
	$css .= '--ms-radius:' . $radius . 'px;';
	$css .= '--ms-blur:' . $blur . 'px;';
	$css .= '}';

	return $css;
}

/**
 * Render the Appearance -> MosStore Settings page.
 */
function mosstore_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$mosstore_opts    = mosstore_get_options();
	$mosstore_presets = mosstore_get_presets();
	$mosstore_status  = function_exists( 'mosstore_get_seo_companion_status' ) ? mosstore_get_seo_companion_status() : array();
	$mosstore_hero_url = $mosstore_opts['hero_image_id'] ? wp_get_attachment_image_url( $mosstore_opts['hero_image_id'], 'medium' ) : '';
	$mosstore_camp_url = $mosstore_opts['campaign_image_id'] ? wp_get_attachment_image_url( $mosstore_opts['campaign_image_id'], 'medium' ) : '';
	?>
	<div class="wrap ms-admin-wrap">
		<div class="ms-admin-header">
			<div>
				<h1><?php esc_html_e( 'MosStore Theme Settings', 'mosstore' ); ?></h1>
				<p class="ms-admin-lead"><?php esc_html_e( 'Customize your atelier aesthetic, CSS design presets, editorial storefront banners, and layout controls.', 'mosstore' ); ?></p>
			</div>
			<span class="ms-admin-version"><?php echo esc_html( sprintf( /* translators: %s: theme version */ __( 'v%s', 'mosstore' ), MOSSTORE_VERSION ) ); ?></span>
		</div>

		<?php settings_errors( 'mosstore_options' ); ?>

		<form method="post" action="options.php" class="ms-admin-form">
			<?php settings_fields( 'mosstore_settings_group' ); ?>

			<section class="ms-admin-card" aria-labelledby="ms-presets-heading">
				<h2 id="ms-presets-heading"><?php esc_html_e( '1-Click Design Presets', 'mosstore' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Select a starting palette and surface style. You can refine any individual token below.', 'mosstore' ); ?></p>
				<div class="ms-preset-grid" role="radiogroup" aria-labelledby="ms-presets-heading">
					<?php foreach ( $mosstore_presets as $mosstore_slug => $mosstore_preset ) : ?>
						<?php $mosstore_checked = ( $mosstore_opts['preset'] === $mosstore_slug ); ?>
						<label class="ms-preset-tile <?php echo $mosstore_checked ? 'is-selected' : ''; ?>" data-preset="<?php echo esc_attr( $mosstore_slug ); ?>">
							<input type="radio" name="mosstore_options[preset]" value="<?php echo esc_attr( $mosstore_slug ); ?>" class="screen-reader-text ms-preset-radio" <?php checked( $mosstore_checked ); ?>>
							<span class="ms-preset-swatches" aria-hidden="true">
								<span style="background:<?php echo esc_attr( $mosstore_preset['bg_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $mosstore_preset['heading_color'] ); ?>"></span>
								<span style="background:<?php echo esc_attr( $mosstore_preset['accent_color'] ); ?>"></span>
							</span>
							<span class="ms-preset-name"><?php echo esc_html( $mosstore_preset['label'] ); ?></span>
							<span class="ms-preset-desc"><?php echo esc_html( $mosstore_preset['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<div class="ms-admin-columns">
				<section class="ms-admin-card" aria-labelledby="ms-layout-heading">
					<h2 id="ms-layout-heading"><?php esc_html_e( 'Layout & Surface Geometry', 'mosstore' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="ms-sidebar-position"><?php esc_html_e( 'Editorial Sidebar Position', 'mosstore' ); ?></label></th>
							<td>
								<select id="ms-sidebar-position" name="mosstore_options[sidebar_position]">
									<option value="none" <?php selected( $mosstore_opts['sidebar_position'], 'none' ); ?>><?php esc_html_e( 'None (Full-Width Boutique)', 'mosstore' ); ?></option>
									<option value="right" <?php selected( $mosstore_opts['sidebar_position'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'mosstore' ); ?></option>
									<option value="left" <?php selected( $mosstore_opts['sidebar_position'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'mosstore' ); ?></option>
								</select>
								<p class="description"><?php esc_html_e( 'Controls sidebar placement on blog, archive, and search views. WooCommerce Shop uses the dedicated Shop Catalog Filters sidebar automatically.', 'mosstore' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Header Overlay Mode', 'mosstore' ); ?></th>
							<td>
								<label>
									<input type="checkbox" name="mosstore_options[header_overlay]" value="1" <?php checked( $mosstore_opts['header_overlay'], 1 ); ?>>
									<?php esc_html_e( 'Overlay transparent header over the front page Hero Banner (transitions to solid on scroll)', 'mosstore' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Surface Border Style', 'mosstore' ); ?></th>
							<td>
								<label>
									<input type="checkbox" id="ms-borderless" name="mosstore_options[borderless]" value="1" <?php checked( $mosstore_opts['borderless'], 1 ); ?>>
									<?php esc_html_e( 'Non-Border airy card surfaces (form inputs remain subtly framed for usability)', 'mosstore' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Ambient Radial Lighting', 'mosstore' ); ?></th>
							<td>
								<label>
									<input type="checkbox" id="ms-ambient-glow" name="mosstore_options[ambient_glow]" value="1" <?php checked( $mosstore_opts['ambient_glow'], 1 ); ?>>
									<?php esc_html_e( 'Enable soft radial ambient backdrop glow behind translucent surfaces', 'mosstore' ); ?>
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="ms-box-radius"><?php esc_html_e( 'Card Corner Radius', 'mosstore' ); ?></label></th>
							<td>
								<div class="ms-range-row">
									<input type="range" id="ms-box-radius" name="mosstore_options[box_radius]" min="0" max="24" step="1" value="<?php echo esc_attr( (string) $mosstore_opts['box_radius'] ); ?>">
									<output for="ms-box-radius" data-unit="px"><?php echo esc_html( $mosstore_opts['box_radius'] . 'px' ); ?></output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="ms-surface-opacity"><?php esc_html_e( 'Surface Opacity', 'mosstore' ); ?></label></th>
							<td>
								<div class="ms-range-row">
									<input type="range" id="ms-surface-opacity" name="mosstore_options[surface_opacity]" min="5" max="100" step="1" value="<?php echo esc_attr( (string) $mosstore_opts['surface_opacity'] ); ?>">
									<output for="ms-surface-opacity" data-unit="%"><?php echo esc_html( $mosstore_opts['surface_opacity'] . '%' ); ?></output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="ms-backdrop-blur"><?php esc_html_e( 'Backdrop Blur', 'mosstore' ); ?></label></th>
							<td>
								<div class="ms-range-row">
									<input type="range" id="ms-backdrop-blur" name="mosstore_options[backdrop_blur]" min="0" max="32" step="1" value="<?php echo esc_attr( (string) $mosstore_opts['backdrop_blur'] ); ?>">
									<output for="ms-backdrop-blur" data-unit="px"><?php echo esc_html( $mosstore_opts['backdrop_blur'] . 'px' ); ?></output>
								</div>
							</td>
						</tr>
					</table>
				</section>

				<section class="ms-admin-card" aria-labelledby="ms-colors-heading">
					<h2 id="ms-colors-heading"><?php esc_html_e( 'Color Palette Tokens', 'mosstore' ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						$mosstore_color_fields = array(
							'bg_color'      => __( 'Canvas Background', 'mosstore' ),
							'surface_color' => __( 'Card & Header Surface', 'mosstore' ),
							'accent_color'  => __( 'Primary Accent / CTA', 'mosstore' ),
							'accent_hover'  => __( 'Accent Hover State', 'mosstore' ),
							'heading_color' => __( 'Heading Ink', 'mosstore' ),
							'body_color'    => __( 'Body Text Ink', 'mosstore' ),
							'muted_color'   => __( 'Muted Metadata Ink', 'mosstore' ),
						);
						foreach ( $mosstore_color_fields as $mosstore_ckey => $mosstore_clabel ) :
							?>
							<tr>
								<th scope="row"><label for="ms-color-<?php echo esc_attr( $mosstore_ckey ); ?>"><?php echo esc_html( $mosstore_clabel ); ?></label></th>
								<td>
									<input type="text" id="ms-color-<?php echo esc_attr( $mosstore_ckey ); ?>" name="mosstore_options[<?php echo esc_attr( $mosstore_ckey ); ?>]" value="<?php echo esc_attr( $mosstore_opts[ $mosstore_ckey ] ); ?>" class="ms-color-field" data-default-color="<?php echo esc_attr( $mosstore_opts[ $mosstore_ckey ] ); ?>">
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</section>
			</div>

			<section class="ms-admin-card" aria-labelledby="ms-storefront-heading">
				<h2 id="ms-storefront-heading"><?php esc_html_e( 'Storefront Boutique Showcase', 'mosstore' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Configure the editorial Hero Campaign Banner, New Arrival showcase, Lookbook Campaign band, and Best Seller strip.', 'mosstore' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Hero Campaign Banner', 'mosstore' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="mosstore_options[show_hero]" value="1" <?php checked( $mosstore_opts['show_hero'], 1 ); ?>>
								<?php esc_html_e( 'Display full-bleed Hero Campaign Banner on the front page', 'mosstore' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ms-hero-image-id"><?php esc_html_e( 'Hero Banner Image', 'mosstore' ); ?></label></th>
						<td>
							<div class="ms-media-control">
								<input type="hidden" id="ms-hero-image-id" name="mosstore_options[hero_image_id]" value="<?php echo esc_attr( (string) $mosstore_opts['hero_image_id'] ); ?>" class="ms-media-id">
								<div class="ms-media-preview">
									<?php if ( $mosstore_hero_url ) : ?>
										<img src="<?php echo esc_url( $mosstore_hero_url ); ?>" alt="">
									<?php else : ?>
										<span class="ms-media-empty"><?php esc_html_e( 'No image selected (uses editorial tonal canvas)', 'mosstore' ); ?></span>
									<?php endif; ?>
								</div>
								<div class="ms-media-actions">
									<button type="button" class="button ms-media-pick"><?php esc_html_e( 'Choose Image', 'mosstore' ); ?></button>
									<button type="button" class="button ms-media-clear"><?php esc_html_e( 'Remove', 'mosstore' ); ?></button>
								</div>
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ms-hero-eyebrow"><?php esc_html_e( 'Hero Eyebrow / Headline / CTA', 'mosstore' ); ?></label></th>
						<td>
							<div class="ms-inline-fields">
								<input type="text" id="ms-hero-eyebrow" name="mosstore_options[hero_eyebrow]" value="<?php echo esc_attr( $mosstore_opts['hero_eyebrow'] ); ?>" placeholder="<?php esc_attr_e( 'New Drop', 'mosstore' ); ?>" class="regular-text">
								<input type="text" name="mosstore_options[hero_title]" value="<?php echo esc_attr( $mosstore_opts['hero_title'] ); ?>" placeholder="<?php esc_attr_e( 'Season Headline', 'mosstore' ); ?>" class="regular-text">
							</div>
							<p><textarea name="mosstore_options[hero_subtitle]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Short campaign description', 'mosstore' ); ?>"><?php echo esc_textarea( $mosstore_opts['hero_subtitle'] ); ?></textarea></p>
							<div class="ms-inline-fields">
								<input type="text" name="mosstore_options[hero_cta_label]" value="<?php echo esc_attr( $mosstore_opts['hero_cta_label'] ); ?>" placeholder="<?php esc_attr_e( 'CTA Label', 'mosstore' ); ?>" class="regular-text">
								<input type="text" name="mosstore_options[hero_cta_url]" value="<?php echo esc_attr( $mosstore_opts['hero_cta_url'] ); ?>" placeholder="<?php esc_attr_e( 'CTA URL or #anchor', 'mosstore' ); ?>" class="regular-text">
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'New Arrival Grid', 'mosstore' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="mosstore_options[show_new_arrivals]" value="1" <?php checked( $mosstore_opts['show_new_arrivals'], 1 ); ?>>
								<?php esc_html_e( 'Show 4-column New Arrival showcase section', 'mosstore' ); ?>
							</label>
							<div class="ms-inline-fields ms-mt-8">
								<input type="text" name="mosstore_options[new_arrivals_title]" value="<?php echo esc_attr( $mosstore_opts['new_arrivals_title'] ); ?>" placeholder="<?php esc_attr_e( 'NEW ARRIVAL', 'mosstore' ); ?>" class="regular-text">
								<input type="text" name="mosstore_options[new_arrivals_url]" value="<?php echo esc_attr( $mosstore_opts['new_arrivals_url'] ); ?>" placeholder="<?php esc_attr_e( 'View All URL (defaults to Shop)', 'mosstore' ); ?>" class="regular-text">
							</div>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Editorial Campaign Lookbook', 'mosstore' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="mosstore_options[show_campaign]" value="1" <?php checked( $mosstore_opts['show_campaign'], 1 ); ?>>
								<?php esc_html_e( 'Show full-bleed Editorial Campaign banner between New Arrival and Best Seller', 'mosstore' ); ?>
							</label>
							<div class="ms-media-control ms-mt-8">
								<input type="hidden" name="mosstore_options[campaign_image_id]" value="<?php echo esc_attr( (string) $mosstore_opts['campaign_image_id'] ); ?>" class="ms-media-id">
								<div class="ms-media-preview">
									<?php if ( $mosstore_camp_url ) : ?>
										<img src="<?php echo esc_url( $mosstore_camp_url ); ?>" alt="">
									<?php else : ?>
										<span class="ms-media-empty"><?php esc_html_e( 'No image selected (uses editorial tonal banner)', 'mosstore' ); ?></span>
									<?php endif; ?>
								</div>
								<div class="ms-media-actions">
									<button type="button" class="button ms-media-pick"><?php esc_html_e( 'Choose Image', 'mosstore' ); ?></button>
									<button type="button" class="button ms-media-clear"><?php esc_html_e( 'Remove', 'mosstore' ); ?></button>
								</div>
							</div>
							<div class="ms-inline-fields ms-mt-8">
								<input type="text" name="mosstore_options[campaign_watermark]" value="<?php echo esc_attr( $mosstore_opts['campaign_watermark'] ); ?>" placeholder="<?php esc_attr_e( 'Watermark wordmark (defaults to Site Title)', 'mosstore' ); ?>" class="regular-text">
								<input type="text" name="mosstore_options[campaign_cta_label]" value="<?php echo esc_attr( $mosstore_opts['campaign_cta_label'] ); ?>" placeholder="<?php esc_attr_e( 'CTA Label', 'mosstore' ); ?>" class="regular-text">
								<input type="text" name="mosstore_options[campaign_cta_url]" value="<?php echo esc_attr( $mosstore_opts['campaign_cta_url'] ); ?>" placeholder="<?php esc_attr_e( 'CTA URL', 'mosstore' ); ?>" class="regular-text">
							</div>
							<p><textarea name="mosstore_options[campaign_caption]" rows="2" class="large-text"><?php echo esc_textarea( $mosstore_opts['campaign_caption'] ); ?></textarea></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Best Seller Carousel Strip', 'mosstore' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="mosstore_options[show_bestsellers]" value="1" <?php checked( $mosstore_opts['show_bestsellers'], 1 ); ?>>
								<?php esc_html_e( 'Show Best Seller horizontal product slider', 'mosstore' ); ?>
							</label>
							<p class="ms-mt-8">
								<input type="text" name="mosstore_options[bestsellers_title]" value="<?php echo esc_attr( $mosstore_opts['bestsellers_title'] ); ?>" placeholder="<?php esc_attr_e( 'BEST SELLER', 'mosstore' ); ?>" class="regular-text">
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ms-footer-about"><?php esc_html_e( 'Footer Brand Statement', 'mosstore' ); ?></label></th>
						<td>
							<textarea id="ms-footer-about" name="mosstore_options[footer_about]" rows="3" class="large-text"><?php echo esc_textarea( $mosstore_opts['footer_about'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ms-concierge-url"><?php esc_html_e( 'Floating Concierge Button (Optional)', 'mosstore' ); ?></label></th>
						<td>
							<div class="ms-inline-fields">
								<input type="text" id="ms-concierge-url" name="mosstore_options[concierge_url]" value="<?php echo esc_attr( $mosstore_opts['concierge_url'] ); ?>" placeholder="<?php esc_attr_e( 'https://... (leave empty to hide)', 'mosstore' ); ?>" class="regular-text">
								<input type="text" name="mosstore_options[concierge_label]" value="<?php echo esc_attr( $mosstore_opts['concierge_label'] ); ?>" placeholder="<?php esc_attr_e( 'Accessible button label', 'mosstore' ); ?>" class="regular-text">
							</div>
						</td>
					</tr>
				</table>
			</section>

			<?php if ( ! empty( $mosstore_status ) ) : ?>
				<section class="ms-admin-card" aria-labelledby="ms-seo-compat-heading">
					<h2 id="ms-seo-compat-heading"><?php esc_html_e( 'Technical SEO & Schema.org Integration', 'mosstore' ); ?></h2>
					<?php if ( ! empty( $mosstore_status['companion_active'] ) ) : ?>
						<p class="ms-status-pill is-active"><?php esc_html_e( 'MosStore Companion Active', 'mosstore' ); ?></p>
						<p>
							<?php esc_html_e( 'Technical SEO, Schema.org @graph JSON-LD, Open Graph, Twitter Cards, and WooCommerce MerchantReturnPolicy are active.', 'mosstore' ); ?>
							<a href="<?php echo esc_url( admin_url( 'options-general.php?page=mosstore-companion' ) ); ?>"><?php esc_html_e( 'Open Companion Settings', 'mosstore' ); ?></a>
						</p>
					<?php elseif ( ! empty( $mosstore_status['seo_plugin_name'] ) ) : ?>
						<p class="ms-status-pill is-active">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: active SEO plugin name */
									__( 'SEO Plugin Active: %s', 'mosstore' ),
									$mosstore_status['seo_plugin_name']
								)
							);
							?>
						</p>
						<p><?php esc_html_e( 'MosStore keeps all templates 100% presentational so your SEO plugin manages metadata, canonicals, and Schema.org structured data cleanly without conflicts.', 'mosstore' ); ?></p>
					<?php else : ?>
						<p class="ms-status-pill"><?php esc_html_e( 'No SEO Plugin Detected', 'mosstore' ); ?></p>
						<p><?php esc_html_e( 'MosStore keeps SEO metadata strictly in plugin territory so your rankings stay portable when switching themes. Activate MosStore Companion or search for a supported SEO plugin on WordPress.org:', 'mosstore' ); ?></p>
						<p class="ms-admin-actions-row">
							<?php if ( ! empty( $mosstore_status['companion_installed'] ) && ! empty( $mosstore_status['companion_file'] ) && current_user_can( 'activate_plugins' ) ) : ?>
								<?php
								$mosstore_activate_url = wp_nonce_url(
									admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $mosstore_status['companion_file'] ) ),
									'activate-plugin_' . $mosstore_status['companion_file']
								);
								?>
								<a class="button button-primary" href="<?php echo esc_url( $mosstore_activate_url ); ?>"><?php esc_html_e( 'Activate MosStore Companion', 'mosstore' ); ?></a>
							<?php endif; ?>
							<?php if ( current_user_can( 'install_plugins' ) && function_exists( 'mosstore_get_compatible_seo_plugins' ) ) : ?>
								<?php foreach ( mosstore_get_compatible_seo_plugins() as $mosstore_seo_slug => $mosstore_seo_name ) : ?>
									<a class="button" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=' . rawurlencode( $mosstore_seo_slug ) . '&tab=search&type=term' ) ); ?>">
										<?php echo esc_html( $mosstore_seo_name ); ?>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php submit_button( __( 'Save Theme Settings', 'mosstore' ) ); ?>
		</form>
	</div>
	<?php
}
