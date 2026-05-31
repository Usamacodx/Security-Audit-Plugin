<?php
/**
 * Main Security Audit Plugin Class
 *
 * @package WP_Security_Audit_Pro
 */

namespace WP_Security_Audit_Pro;

/**
 * Main plugin class.
 */
class Security_Audit {

	/**
	 * Instance of this class.
	 *
	 * @var Security_Audit
	 */
	private static $instance = null;

	/**
	 * Scanner instance.
	 *
	 * @var Scanner
	 */
	private $scanner;

	/**
	 * Report generator instance.
	 *
	 * @var Report_Generator
	 */
	private $report_generator;

	/**
	 * File integrity instance.
	 *
	 * @var File_Integrity
	 */
	private $file_integrity;

	/**
	 * Malware scanner instance.
	 *
	 * @var Malware_Scanner
	 */
	private $malware_scanner;

	/**
	 * Get instance of this class.
	 *
	 * @return Security_Audit
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->register_hooks();
		$this->initialize_components();
	}

	/**
	 * Load plugin dependencies.
	 */
	private function load_dependencies() {
		require_once WPSAP_PLUGIN_DIR . 'includes/class-scanner.php';
		require_once WPSAP_PLUGIN_DIR . 'includes/class-malware-scanner.php';
		require_once WPSAP_PLUGIN_DIR . 'includes/class-file-integrity.php';
		require_once WPSAP_PLUGIN_DIR . 'includes/class-report-generator.php';
		require_once WPSAP_PLUGIN_DIR . 'includes/class-vulnerability-provider.php';
	}

	/**
	 * Initialize components.
	 */
	private function initialize_components() {
		$this->scanner           = new Scanner();
		$this->malware_scanner   = new Malware_Scanner();
		$this->file_integrity    = new File_Integrity();
		$this->report_generator  = new Report_Generator();
	}

	/**
	 * Register hooks and filters.
	 */
	private function register_hooks() {
		// Admin menu.
		add_action( 'admin_menu', array( $this, 'register_menu' ) );

		// Admin styles and scripts.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		// AJAX handlers.
		add_action( 'wp_ajax_wpsap_run_scan', array( $this, 'handle_scan' ) );
		add_action( 'wp_ajax_wpsap_get_scan_results', array( $this, 'handle_get_results' ) );
		add_action( 'wp_ajax_wpsap_export_report', array( $this, 'handle_export_report' ) );
		add_action( 'wp_ajax_wpsap_save_settings', array( $this, 'handle_save_settings' ) );

		// Cron events.
		add_action( 'wpsap_scheduled_scan', array( $this, 'run_scheduled_scan' ) );

		// Text domain.
		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Register admin menu.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Security Audit', 'wp-security-audit-pro' ),
			__( 'Security Audit', 'wp-security-audit-pro' ),
			'manage_options',
			'wpsap-dashboard',
			array( $this, 'render_dashboard' ),
			'dashicons-shield-alt',
			100
		);

		add_submenu_page(
			'wpsap-dashboard',
			__( 'Dashboard', 'wp-security-audit-pro' ),
			__( 'Dashboard', 'wp-security-audit-pro' ),
			'manage_options',
			'wpsap-dashboard',
			array( $this, 'render_dashboard' )
		);

		add_submenu_page(
			'wpsap-dashboard',
			__( 'Reports', 'wp-security-audit-pro' ),
			__( 'Reports', 'wp-security-audit-pro' ),
			'manage_options',
			'wpsap-reports',
			array( $this, 'render_reports' )
		);

		add_submenu_page(
			'wpsap-dashboard',
			__( 'Settings', 'wp-security-audit-pro' ),
			__( 'Settings', 'wp-security-audit-pro' ),
			'manage_options',
			'wpsap-settings',
			array( $this, 'render_settings' )
		);
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook Admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		// Check if we're on a plugin page.
		if ( strpos( $hook, 'wpsap-' ) === false ) {
			return;
		}

		// Enqueue CSS.
		wp_enqueue_style(
			'wpsap-admin',
			WPSAP_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			WPSAP_VERSION
		);

		// Enqueue Chart.js for statistics.
		wp_enqueue_script(
			'chart-js',
			'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js',
			array(),
			'3.9.1',
			true
		);

		// Enqueue admin JS.
		wp_enqueue_script(
			'wpsap-admin',
			WPSAP_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery', 'chart-js' ),
			WPSAP_VERSION,
			true
		);

		// Pass AJAX URL and nonce.
		wp_localize_script(
			'wpsap-admin',
			'wpsapData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'wpsap_nonce' ),
			)
		);
	}

	/**
	 * Render dashboard page.
	 */
	public function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'wp-security-audit-pro' ) );
		}

		include WPSAP_PLUGIN_DIR . 'admin/dashboard.php';
	}

	/**
	 * Render reports page.
	 */
	public function render_reports() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'wp-security-audit-pro' ) );
		}

		include WPSAP_PLUGIN_DIR . 'admin/reports.php';
	}

	/**
	 * Render settings page.
	 */
	public function render_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'wp-security-audit-pro' ) );
		}

		include WPSAP_PLUGIN_DIR . 'admin/settings.php';
	}

	/**
	 * Handle AJAX scan request.
	 */
	public function handle_scan() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'wpsap_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'wp-security-audit-pro' ) );
		}

		// Verify capability.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Insufficient permissions.', 'wp-security-audit-pro' ) );
		}

		// Run the scan.
		$scan_results = $this->scanner->run_scan();

		// Save results.
		$this->save_scan_results( $scan_results );

		wp_send_json_success( $scan_results );
	}

	/**
	 * Handle get scan results request.
	 */
	public function handle_get_results() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'wpsap_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'wp-security-audit-pro' ) );
		}

		// Verify capability.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Insufficient permissions.', 'wp-security-audit-pro' ) );
		}

		// Get latest scan results.
		$results = get_option( 'wpsap_latest_scan_results', array() );

		wp_send_json_success( $results );
	}

	/**
	 * Handle export report request.
	 */
	public function handle_export_report() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'wpsap_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'wp-security-audit-pro' ) );
		}

		// Verify capability.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Insufficient permissions.', 'wp-security-audit-pro' ) );
		}

		// Get export format.
		$format = isset( $_POST['format'] ) ? sanitize_text_field( wp_unslash( $_POST['format'] ) ) : 'json';

		// Get results.
		$results = get_option( 'wpsap_latest_scan_results', array() );

		// Generate export.
		$export_data = $this->report_generator->generate_export( $results, $format );

		wp_send_json_success( $export_data );
	}

	/**
	 * Handle save settings request.
	 */
	public function handle_save_settings() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'wpsap_nonce' ) ) {
			wp_send_json_error( __( 'Security check failed.', 'wp-security-audit-pro' ) );
		}

		// Verify capability.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'Insufficient permissions.', 'wp-security-audit-pro' ) );
		}

		// Parse settings.
		$settings = isset( $_POST['settings'] ) ? json_decode( sanitize_text_field( wp_unslash( $_POST['settings'] ) ), true ) : array();

		// Sanitize and save settings.
		foreach ( $settings as $key => $value ) {
			update_option( 'wpsap_' . sanitize_key( $key ), sanitize_text_field( $value ) );
		}

		wp_send_json_success( __( 'Settings saved successfully.', 'wp-security-audit-pro' ) );
	}

	/**
	 * Save scan results.
	 *
	 * @param array $results Scan results.
	 */
	private function save_scan_results( $results ) {
		global $wpdb;

		// Save latest results.
		update_option( 'wpsap_latest_scan_results', $results );
		update_option( 'wpsap_last_scan_date', current_time( 'mysql' ) );

		// Save to history.
		$wpdb->insert(
			$wpdb->prefix . 'wpsap_scan_history',
			array(
				'scan_date'  => current_time( 'mysql' ),
				'score'      => $results['security_score'] ?? 0,
				'critical'   => $results['critical_count'] ?? 0,
				'warnings'   => $results['warning_count'] ?? 0,
				'passed'     => $results['passed_count'] ?? 0,
				'scan_data'  => wp_json_encode( $results ),
			),
			array( '%s', '%d', '%d', '%d', '%d', '%s' )
		);
	}

	/**
	 * Run scheduled scan.
	 */
	public function run_scheduled_scan() {
		$scan_results = $this->scanner->run_scan();
		$this->save_scan_results( $scan_results );

		// Send notifications if needed.
		$this->send_notifications( $scan_results );
	}

	/**
	 * Send notifications.
	 *
	 * @param array $results Scan results.
	 */
	private function send_notifications( $results ) {
		$notify_email = get_option( 'wpsap_notify_email', get_option( 'admin_email' ) );

		if ( ! $notify_email ) {
			return;
		}

		// Only send if there are critical issues.
		if ( ( $results['critical_count'] ?? 0 ) === 0 ) {
			return;
		}

		$subject = sprintf( __( '[%s] Security Audit Alert - Critical Issues Found', 'wp-security-audit-pro' ), get_bloginfo( 'name' ) );
		$message = $this->report_generator->generate_email_report( $results );

		wp_mail( $notify_email, $subject, $message );
	}

	/**
	 * Load text domain for translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'wp-security-audit-pro',
			false,
			dirname( WPSAP_PLUGIN_BASENAME ) . '/languages'
		);
	}

	/**
	 * Activate the plugin.
	 */
	public static function activate() {
		// Create database tables.
		self::create_tables();

		// Set up cron schedule.
		self::setup_cron();

		// Set default options.
		add_option( 'wpsap_scan_frequency', 'weekly' );
		add_option( 'wpsap_notify_email', get_option( 'admin_email' ) );
		add_option( 'wpsap_notify_critical', 1 );

		// Flush rewrite rules if needed.
		flush_rewrite_rules();
	}

	/**
	 * Deactivate the plugin.
	 */
	public static function deactivate() {
		// Remove cron schedule.
		wp_clear_scheduled_hook( 'wpsap_scheduled_scan' );

		// Flush rewrite rules if needed.
		flush_rewrite_rules();
	}

	/**
	 * Create database tables.
	 */
	private static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		// Scan history table.
		$scan_history_table = $wpdb->prefix . 'wpsap_scan_history';
		$scan_history_sql   = "CREATE TABLE IF NOT EXISTS {$scan_history_table} (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			scan_date DATETIME NOT NULL,
			score SMALLINT DEFAULT 0,
			critical SMALLINT DEFAULT 0,
			warnings SMALLINT DEFAULT 0,
			passed SMALLINT DEFAULT 0,
			scan_data LONGTEXT NOT NULL,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			KEY scan_date (scan_date)
		) {$charset_collate};";

		// File integrity table.
		$file_integrity_table = $wpdb->prefix . 'wpsap_file_integrity';
		$file_integrity_sql   = "CREATE TABLE IF NOT EXISTS {$file_integrity_table} (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			file_path VARCHAR(500) NOT NULL,
			file_hash VARCHAR(64) NOT NULL,
			file_type VARCHAR(50) NOT NULL,
			baseline_hash VARCHAR(64),
			status VARCHAR(50) DEFAULT 'unknown',
			last_checked DATETIME,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			UNIQUE KEY file_path (file_path(500)),
			KEY status (status)
		) {$charset_collate};";

		// Malware scan table.
		$malware_table = $wpdb->prefix . 'wpsap_malware_scan';
		$malware_sql   = "CREATE TABLE IF NOT EXISTS {$malware_table} (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			file_path VARCHAR(500) NOT NULL,
			pattern_found TEXT NOT NULL,
			severity VARCHAR(50) NOT NULL,
			scan_date DATETIME NOT NULL,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			KEY file_path (file_path(500)),
			KEY scan_date (scan_date)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		dbDelta( $scan_history_sql );
		dbDelta( $file_integrity_sql );
		dbDelta( $malware_sql );
	}

	/**
	 * Set up cron schedule.
	 */
	private static function setup_cron() {
		$frequency = get_option( 'wpsap_scan_frequency', 'weekly' );

		// Remove any existing cron.
		wp_clear_scheduled_hook( 'wpsap_scheduled_scan' );

		// Schedule new cron based on frequency.
		if ( 'daily' === $frequency ) {
			wp_schedule_event( time(), 'daily', 'wpsap_scheduled_scan' );
		} elseif ( 'monthly' === $frequency ) {
			wp_schedule_event( time(), 'monthly', 'wpsap_scheduled_scan' );
		} else {
			wp_schedule_event( time(), 'weekly', 'wpsap_scheduled_scan' );
		}
	}
}
