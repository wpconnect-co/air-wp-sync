<?php
/**
 * Plugin Name: Airtable Sync
 * Plugin URI: https://www.digitalkorner.fr
 * Description: Import Airtable content into WP
 * Version: 1.0.0
 * Author: Digital Korner
 * Author URI: https://www.digitalkorner.fr
 * Text Domain: airtable-sync
 * Domain Path: /languages/
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'AIRTABLE_SYNC_VERSION', '1.0.0' );
define( 'AIRTABLE_SYNC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIRTABLE_SYNC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AIRTABLE_SYNC_BASENAME', plugin_basename( __FILE__ ) );
define( 'AIRTABLE_SYNC_LOGDIR', wp_upload_dir( null, false )['basedir'] . '/airtable-sync-logs/' );

require_once AIRTABLE_SYNC_PLUGIN_DIR . 'vendor/parsedown/Parsedown.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/class-airtable-sync.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/class-airtable-sync-importer.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/class-airtable-sync-helpers.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/class-airtable-sync-admin-page.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/class-airtable-sync-airtable-api-client.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/class-airtable-sync-cli.php';

require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/sources/class-airtable-sync-default-source.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/sources/class-airtable-sync-attachment-source.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/destinations/class-airtable-sync-abstract-destination.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/destinations/class-airtable-sync-post-destination.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/destinations/class-airtable-sync-meta-destination.php';
require_once AIRTABLE_SYNC_PLUGIN_DIR . 'includes/destinations/class-airtable-sync-taxonomy-destination.php';

register_activation_hook( __FILE__, 'airtable_sync_activate' );
register_deactivation_hook( __FILE__, 'airtable_sync_deactivate' );

/**
 * The code that runs during plugin activation.
 */
function airtable_sync_activate() {
}

/**
 * The code that runs during plugin deactivation.
 */
function airtable_sync_deactivate() {
	// flush rewrite rules
	flush_rewrite_rules();
	// Clear hooks
	foreach ( _get_cron_array() as $cron ) {
		foreach ( array_keys( $cron ) as $hook ) {
			if ( strpos( $hook, 'airtable_sync_importer_' ) === 0 ) {
				wp_clear_scheduled_hook( $hook );
			}
		}
	}
}

// Init plugin
new Airtable_Sync();
