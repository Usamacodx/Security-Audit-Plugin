<?php
/**
 * Plugin Name: WP Security Audit Pro
 * Plugin URI: https://example.com/wp-security-audit-pro
 * Description: Comprehensive WordPress security auditing plugin that scans for vulnerabilities, misconfigurations, and security risks.
 * Version: 1.0.0
 * Author: Security Team
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: wp-security-audit-pro
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 *
 * @package WP_Security_Audit_Pro
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants.
define( 'WPSAP_VERSION', '1.0.0' );
define( 'WPSAP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPSAP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WPSAP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Require the main plugin class.
require_once WPSAP_PLUGIN_DIR . 'includes/class-security-audit.php';

/**
 * Register activation hook.
 */
register_activation_hook( __FILE__, array( 'WP_Security_Audit_Pro\Security_Audit', 'activate' ) );

/**
 * Register deactivation hook.
 */
register_deactivation_hook( __FILE__, array( 'WP_Security_Audit_Pro\Security_Audit', 'deactivate' ) );

/**
 * Initialize the plugin.
 */
add_action(
	'plugins_loaded',
	function() {
		WP_Security_Audit_Pro\Security_Audit::get_instance();
	}
);
