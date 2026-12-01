<?php
/**
 * Uninstall routine for MosStore Companion.
 *
 * @package MosStoreCompanion
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'mosstore_companion_options' );
