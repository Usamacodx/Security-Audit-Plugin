<?php
/**
 * Plugin Uninstall Script
 *
 * Cleans up all plugin data when plugin is deleted
 *
 * @package WP_Security_Audit_Pro
 */

// Exit if uninstall.php is not called by WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Remove options.
$options = array(
	'wpsap_latest_scan_results',
	'wpsap_last_scan_date',
	'wpsap_scan_frequency',
	'wpsap_notify_email',
	'wpsap_notify_critical',
	'wpsap_wpscan_api_key',
	'wpsap_patchstack_api_key',
);

foreach ( $options as $option ) {
	delete_option( $option );
}

// Remove scheduled cron event.
wp_clear_scheduled_hook( 'wpsap_scheduled_scan' );

// Drop database tables.
$tables = array(
	$wpdb->prefix . 'wpsap_scan_history',
	$wpdb->prefix . 'wpsap_file_integrity',
	$wpdb->prefix . 'wpsap_malware_scan',
);

foreach ( $tables as $table ) {
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
}

// Remove any plugin-specific uploads/cache directories.
$upload_dir = wp_upload_dir();
$plugin_dir = $upload_dir['basedir'] . '/wp-security-audit-pro';

if ( is_dir( $plugin_dir ) ) {
	// Recursively delete directory.
	wpsap_delete_directory( $plugin_dir );
}

/**
 * Recursively delete a directory.
 *
 * @param string $dir Directory path.
 */
function wpsap_delete_directory( $dir ) {
	if ( is_dir( $dir ) ) {
		$objects = scandir( $dir );
		foreach ( $objects as $object ) {
			if ( '.' !== $object && '..' !== $object ) {
				$object_path = $dir . '/' . $object;
				if ( is_dir( $object_path ) ) {
					wpsap_delete_directory( $object_path );
				} else {
					wp_delete_file( $object_path );
				}
			}
		}
		rmdir( $dir );
	}
}
