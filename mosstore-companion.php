<?php
/**
 * Plugin Name: MosStore Companion
 * Plugin URI: https://github.com/arramuse-lab/MosStore
 * Description: Optional theme-agnostic Technical SEO, Schema.org @graph JSON-LD, Open Graph, Twitter Cards, WooCommerce MerchantReturnPolicy enrichment, dynamic /llms.txt endpoint, and opt-in head trimming. Automatically yields when Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Arramuse Lab
 * Author URI: https://github.com/arramuse-lab
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: mosstore-companion
 * Domain Path: /languages
 *
 * @package MosStoreCompanion
 */

defined( 'ABSPATH' ) || exit;

define( 'MOSSTORE_COMPANION_VERSION', '1.0.0' );
define( 'MOSSTORE_COMPANION_FILE', __FILE__ );
define( 'MOSSTORE_COMPANION_DIR', plugin_dir_path( __FILE__ ) );

require_once MOSSTORE_COMPANION_DIR . 'includes/settings.php';
require_once MOSSTORE_COMPANION_DIR . 'includes/seo.php';
require_once MOSSTORE_COMPANION_DIR . 'includes/agentic.php';
require_once MOSSTORE_COMPANION_DIR . 'includes/performance.php';

/**
 * Load plugin translations.
 */
function mosstore_companion_load_textdomain() {
	load_plugin_textdomain(
		'mosstore-companion',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'mosstore_companion_load_textdomain' );

/**
 * Add direct Settings link on the Plugins management screen.
 *
 * @param string[] $links Existing plugin action links.
 * @return string[]
 */
function mosstore_companion_plugin_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=mosstore-companion' ) ) . '">' . esc_html__( 'Settings', 'mosstore-companion' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'mosstore_companion_plugin_action_links' );
