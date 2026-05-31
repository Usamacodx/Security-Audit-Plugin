<?php
/**
 * Scanner Class
 *
 * @package WP_Security_Audit_Pro
 */

namespace WP_Security_Audit_Pro;

/**
 * Main scanner class for security auditing.
 */
class Scanner {

	/**
	 * Run complete security scan.
	 *
	 * @return array Scan results.
	 */
	public function run_scan() {
		$results = array(
			'wordpress_core'      => $this->check_wordpress_core(),
			'plugins'             => $this->check_plugins(),
			'themes'              => $this->check_themes(),
			'admin_accounts'      => $this->check_admin_accounts(),
			'file_permissions'    => $this->check_file_permissions(),
			'security_headers'    => $this->check_security_headers(),
			'wp_config'           => $this->check_wp_config(),
			'user_enumeration'    => $this->check_user_enumeration(),
			'xmlrpc'              => $this->check_xmlrpc(),
			'directory_listing'   => $this->check_directory_listing(),
			'login_page'          => $this->check_login_page(),
		);

		// Calculate security score.
		$results['security_score'] = $this->calculate_security_score( $results );
		$results['critical_count'] = $this->count_issues( $results, 'critical' );
		$results['warning_count']  = $this->count_issues( $results, 'warning' );
		$results['passed_count']   = $this->count_issues( $results, 'passed' );

		return $results;
	}

	/**
	 * Check WordPress core.
	 *
	 * @return array Check results.
	 */
	private function check_wordpress_core() {
		global $wp_version;

		$results = array(
			'current_version' => $wp_version,
			'issues'          => array(),
		);

		// Get latest WordPress version.
		$update_info = get_site_transient( 'update_core' );

		if ( isset( $update_info->updates ) && is_array( $update_info->updates ) ) {
			foreach ( $update_info->updates as $update ) {
				if ( 'latest' === $update->response ) {
					$results['latest_version'] = $update->current;

					if ( version_compare( $wp_version, $update->current, '<' ) ) {
						$results['issues'][] = array(
							'type'    => 'outdated_core',
							'severity' => 'high',
							'title'   => __( 'WordPress Core Outdated', 'wp-security-audit-pro' ),
							'message' => sprintf(
								__( 'Your WordPress installation is outdated. Current: %s, Latest: %s', 'wp-security-audit-pro' ),
								esc_html( $wp_version ),
								esc_html( $update->current )
							),
						);
					}
					break;
				}
			}
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'critical';
		}

		return $results;
	}

	/**
	 * Check plugins.
	 *
	 * @return array Check results.
	 */
	private function check_plugins() {
		$results = array(
			'plugins'  => array(),
			'issues'   => array(),
		);

		// Get all plugins.
		$all_plugins    = get_plugins();
		$active_plugins = get_option( 'active_plugins', array() );

		foreach ( $all_plugins as $plugin_file => $plugin_data ) {
			$is_active = in_array( $plugin_file, $active_plugins, true );
			$plugin    = array(
				'name'    => $plugin_data['Name'],
				'version' => $plugin_data['Version'],
				'status'  => $is_active ? 'active' : 'inactive',
			);

			// Check for plugin updates.
			$plugin_updates = get_site_transient( 'update_plugins' );
			if ( isset( $plugin_updates->response[ $plugin_file ] ) ) {
				$plugin['latest_version'] = $plugin_updates->response[ $plugin_file ]->new_version;
				$plugin['update_available'] = true;

				if ( $is_active ) {
					$results['issues'][] = array(
						'type'     => 'outdated_plugin',
						'severity' => 'warning',
						'title'    => sprintf( __( 'Plugin Outdated: %s', 'wp-security-audit-pro' ), $plugin_data['Name'] ),
						'message'  => sprintf(
							__( '%s has an update available. Current: %s, Latest: %s', 'wp-security-audit-pro' ),
							esc_html( $plugin_data['Name'] ),
							esc_html( $plugin_data['Version'] ),
							esc_html( $plugin_updates->response[ $plugin_file ]->new_version )
						),
					);
				}
			}

			$results['plugins'][] = $plugin;
		}

		$results['active_count']   = count( array_filter( $active_plugins ) );
		$results['inactive_count'] = count( $all_plugins ) - $results['active_count'];

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check themes.
	 *
	 * @return array Check results.
	 */
	private function check_themes() {
		$results = array(
			'active_theme' => get_stylesheet(),
			'themes'       => array(),
			'issues'       => array(),
		);

		// Get all themes.
		$all_themes = wp_get_themes();

		foreach ( $all_themes as $theme_slug => $theme ) {
			$theme_data = array(
				'name'    => $theme->get( 'Name' ),
				'version' => $theme->get( 'Version' ),
				'active'  => ( $theme_slug === get_stylesheet() ),
			);

			// Check for updates.
			$theme_updates = get_site_transient( 'update_themes' );
			if ( isset( $theme_updates->response[ $theme_slug ] ) ) {
				$theme_data['update_available'] = true;
				$theme_data['latest_version']  = $theme_updates->response[ $theme_slug ]['new_version'];

				if ( $theme_data['active'] ) {
					$results['issues'][] = array(
						'type'     => 'outdated_theme',
						'severity' => 'warning',
						'title'    => sprintf( __( 'Active Theme Outdated: %s', 'wp-security-audit-pro' ), $theme->get( 'Name' ) ),
						'message'  => sprintf(
							__( '%s has an update available. Current: %s, Latest: %s', 'wp-security-audit-pro' ),
							esc_html( $theme->get( 'Name' ) ),
							esc_html( $theme->get( 'Version' ) ),
							esc_html( $theme_updates->response[ $theme_slug ]['new_version'] )
						),
					);
				}
			}

			$results['themes'][] = $theme_data;
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check admin accounts.
	 *
	 * @return array Check results.
	 */
	private function check_admin_accounts() {
		$results = array(
			'admins' => array(),
			'issues' => array(),
		);

		// Get all admin users.
		$admins = get_users( array( 'role' => 'administrator' ) );

		foreach ( $admins as $admin ) {
			$admin_data = array(
				'id'       => $admin->ID,
				'username' => $admin->user_login,
				'email'    => $admin->user_email,
			);

			// Check for default admin username.
			if ( 'admin' === $admin->user_login ) {
				$results['issues'][] = array(
					'type'     => 'default_admin',
					'severity' => 'warning',
					'title'    => __( 'Default Admin Username in Use', 'wp-security-audit-pro' ),
					'message'  => __( 'The default "admin" username is still in use. Consider changing it to something unique.', 'wp-security-audit-pro' ),
				);
			}

			$results['admins'][] = $admin_data;
		}

		// Check for multiple admins (might be expected, but worth noting).
		if ( count( $admins ) > 1 ) {
			$results['issues'][] = array(
				'type'     => 'multiple_admins',
				'severity' => 'info',
				'title'    => __( 'Multiple Administrator Accounts', 'wp-security-audit-pro' ),
				'message'  => sprintf( __( 'You have %d administrator accounts.', 'wp-security-audit-pro' ), count( $admins ) ),
			);
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check file permissions.
	 *
	 * @return array Check results.
	 */
	private function check_file_permissions() {
		$results = array(
			'files'  => array(),
			'issues' => array(),
		);

		// Files to check.
		$files_to_check = array(
			'wp-config.php'        => ABSPATH . 'wp-config.php',
			'wp-content'           => WP_CONTENT_DIR,
			'wp-content/uploads'   => WP_CONTENT_DIR . '/uploads',
			'wp-content/plugins'   => WP_PLUGIN_DIR,
			'wp-content/themes'    => WP_CONTENT_DIR . '/themes',
		);

		foreach ( $files_to_check as $name => $path ) {
			if ( ! file_exists( $path ) ) {
				continue;
			}

			$perms = substr( sprintf( '%o', fileperms( $path ) ), -4 );
			$file  = array(
				'name'       => $name,
				'path'       => $path,
				'permissions' => $perms,
			);

			// Check for world-writable permissions (777).
			if ( '0777' === $perms || '0777' === '0' . $perms ) {
				$results['issues'][] = array(
					'type'     => 'insecure_permissions',
					'severity' => 'critical',
					'title'    => sprintf( __( 'Insecure Permissions: %s', 'wp-security-audit-pro' ), $name ),
					'message'  => sprintf(
						__( '%s has world-writable permissions (777). This is a security risk.', 'wp-security-audit-pro' ),
						esc_html( $name )
					),
				);
			}

			$results['files'][] = $file;
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'critical';
		}

		return $results;
	}

	/**
	 * Check security headers.
	 *
	 * @return array Check results.
	 */
	private function check_security_headers() {
		$results = array(
			'headers' => array(),
			'issues'  => array(),
		);

		// Headers to check.
		$headers_to_check = array(
			'X-Frame-Options'         => 'SAMEORIGIN',
			'X-Content-Type-Options'  => 'nosniff',
			'Referrer-Policy'         => 'strict-origin-when-cross-origin',
			'Permissions-Policy'      => '',
			'Strict-Transport-Security' => 'max-age=31536000',
			'Content-Security-Policy' => '',
		);

		// Make a request to check headers.
		$response = wp_remote_head( home_url() );

		if ( is_wp_error( $response ) ) {
			$results['issues'][] = array(
				'type'     => 'header_check_failed',
				'severity' => 'info',
				'title'    => __( 'Could not verify headers', 'wp-security-audit-pro' ),
				'message'  => __( 'Unable to retrieve response headers for verification.', 'wp-security-audit-pro' ),
			);
			return $results;
		}

		$headers = wp_remote_retrieve_headers( $response );

		foreach ( $headers_to_check as $header => $recommended ) {
			$header_value = isset( $headers[ strtolower( $header ) ] ) ? $headers[ strtolower( $header ) ] : null;

			$header_data = array(
				'header' => $header,
				'present' => null !== $header_value,
				'value'   => $header_value,
			);

			if ( null === $header_value ) {
				$results['issues'][] = array(
					'type'     => 'missing_header',
					'severity' => 'warning',
					'title'    => sprintf( __( 'Missing Security Header: %s', 'wp-security-audit-pro' ), $header ),
					'message'  => sprintf(
						__( 'The %s header is not set. This may expose your site to certain vulnerabilities.', 'wp-security-audit-pro' ),
						esc_html( $header )
					),
				);
			}

			$results['headers'][] = $header_data;
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check wp-config security.
	 *
	 * @return array Check results.
	 */
	private function check_wp_config() {
		$results = array(
			'issues' => array(),
		);

		$wp_config_path = ABSPATH . 'wp-config.php';

		if ( ! is_readable( $wp_config_path ) ) {
			return $results;
		}

		$wp_config_content = file_get_contents( $wp_config_path );

		// Check for WP_DEBUG.
		if ( strpos( $wp_config_content, "define( 'WP_DEBUG', true )" ) !== false || 
			 strpos( $wp_config_content, "define('WP_DEBUG', true)" ) !== false ) {
			$results['issues'][] = array(
				'type'     => 'debug_enabled',
				'severity' => 'warning',
				'title'    => __( 'WP_DEBUG Enabled', 'wp-security-audit-pro' ),
				'message'  => __( 'WordPress debugging is enabled. This may expose sensitive information in a production environment.', 'wp-security-audit-pro' ),
			);
		}

		// Check for DISALLOW_FILE_EDIT.
		if ( strpos( $wp_config_content, "define( 'DISALLOW_FILE_EDIT', true )" ) === false &&
			 strpos( $wp_config_content, "define('DISALLOW_FILE_EDIT', true)" ) === false ) {
			$results['issues'][] = array(
				'type'     => 'file_edit_enabled',
				'severity' => 'medium',
				'title'    => __( 'File Editing Enabled', 'wp-security-audit-pro' ),
				'message'  => __( 'File editing is enabled in WordPress admin. Consider disabling it for production sites.', 'wp-security-audit-pro' ),
			);
		}

		// Check for changed table prefix.
		if ( strpos( $wp_config_content, "\$table_prefix = 'wp_';" ) !== false ) {
			$results['issues'][] = array(
				'type'     => 'default_table_prefix',
				'severity' => 'low',
				'title'    => __( 'Default Table Prefix in Use', 'wp-security-audit-pro' ),
				'message'  => __( 'The default table prefix "wp_" is in use. Changing it can help prevent certain attacks.', 'wp-security-audit-pro' ),
			);
		}

		// Check for security salts.
		$salt_constants = array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY' );
		$salts_present   = 0;

		foreach ( $salt_constants as $salt ) {
			if ( strpos( $wp_config_content, "define( '{$salt}'" ) !== false ||
				 strpos( $wp_config_content, "define('{$salt}'" ) !== false ) {
				$salts_present++;
			}
		}

		if ( $salts_present < count( $salt_constants ) ) {
			$results['issues'][] = array(
				'type'     => 'incomplete_salts',
				'severity' => 'high',
				'title'    => __( 'Incomplete Security Salts', 'wp-security-audit-pro' ),
				'message'  => sprintf(
					__( 'Some security salts are missing or not configured. Found: %d of %d', 'wp-security-audit-pro' ),
					$salts_present,
					count( $salt_constants )
				),
			);
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check user enumeration.
	 *
	 * @return array Check results.
	 */
	private function check_user_enumeration() {
		$results = array(
			'issues' => array(),
		);

		// Check if author parameter reveals user information.
		$response = wp_remote_get( home_url( '/?author=1' ), array( 'sslverify' => false ) );

		if ( ! is_wp_error( $response ) ) {
			$body = wp_remote_retrieve_body( $response );

			// Check if URL changed (redirect).
			if ( strpos( $body, 'wp-json' ) === false || empty( $body ) ) {
				// Likely blocked.
				$results['status'] = 'passed';
			} else {
				$results['issues'][] = array(
					'type'     => 'user_enumeration',
					'severity' => 'low',
					'title'    => __( 'Potential User Enumeration', 'wp-security-audit-pro' ),
					'message'  => __( 'The author parameter may allow user enumeration. Consider hiding REST API author information.', 'wp-security-audit-pro' ),
				);
				$results['status'] = 'warning';
			}
		}

		if ( ! isset( $results['status'] ) ) {
			$results['status'] = 'passed';
		}

		return $results;
	}

	/**
	 * Check XML-RPC.
	 *
	 * @return array Check results.
	 */
	private function check_xmlrpc() {
		$results = array(
			'issues' => array(),
		);

		$xmlrpc_url = home_url( '/xmlrpc.php' );
		$response   = wp_remote_head( $xmlrpc_url );

		if ( ! is_wp_error( $response ) ) {
			$status_code = wp_remote_retrieve_response_code( $response );

			if ( 200 === $status_code ) {
				$results['issues'][] = array(
					'type'     => 'xmlrpc_enabled',
					'severity' => 'low',
					'title'    => __( 'XML-RPC Enabled', 'wp-security-audit-pro' ),
					'message'  => __( 'XML-RPC is enabled. This can be a security risk if not needed. Consider disabling it.', 'wp-security-audit-pro' ),
				);
			}
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check directory listing.
	 *
	 * @return array Check results.
	 */
	private function check_directory_listing() {
		$results = array(
			'issues' => array(),
		);

		$dirs_to_check = array(
			'/wp-content/uploads/',
			'/wp-content/plugins/',
			'/wp-content/themes/',
		);

		foreach ( $dirs_to_check as $dir ) {
			$dir_url = home_url( $dir );
			$response = wp_remote_get( $dir_url );

			if ( ! is_wp_error( $response ) ) {
				$body = wp_remote_retrieve_body( $response );

				// Check for directory listing indicators.
				if ( strpos( $body, 'Index of' ) !== false || 
					 strpos( $body, '<title>Index of' ) !== false ||
					 preg_match( '/<h1>Index of/', $body ) ) {
					$results['issues'][] = array(
						'type'     => 'directory_listing',
						'severity' => 'medium',
						'title'    => sprintf( __( 'Directory Listing Enabled: %s', 'wp-security-audit-pro' ), $dir ),
						'message'  => sprintf(
							__( 'Directory listing is enabled for %s. This can expose sensitive file structure.', 'wp-security-audit-pro' ),
							esc_html( $dir )
						),
					);
				}
			}
		}

		if ( empty( $results['issues'] ) ) {
			$results['status'] = 'passed';
		} else {
			$results['status'] = 'warning';
		}

		return $results;
	}

	/**
	 * Check login page security.
	 *
	 * @return array Check results.
	 */
	private function check_login_page() {
		$results = array(
			'issues' => array(),
		);

		// Check if default wp-login.php is exposed.
		$login_url = home_url( '/wp-login.php' );
		$response  = wp_remote_head( $login_url );

		if ( ! is_wp_error( $response ) ) {
			$status_code = wp_remote_retrieve_response_code( $response );

			if ( 200 === $status_code ) {
				$results['issues'][] = array(
					'type'     => 'default_login_exposed',
					'severity' => 'low',
					'title'    => __( 'Default Login Page Exposed', 'wp-security-audit-pro' ),
					'message'  => __( 'The default wp-login.php is accessible. Consider using a plugin to change the login URL.', 'wp-security-audit-pro' ),
				);
			}
		}

		// Check for rate limiting (this is a general check).
		$results['issues'][] = array(
			'type'     => 'rate_limiting_info',
			'severity' => 'info',
			'title'    => __( 'Rate Limiting Status', 'wp-security-audit-pro' ),
			'message'  => __( 'Consider implementing rate limiting on the login page to prevent brute force attacks.', 'wp-security-audit-pro' ),
		);

		$results['status'] = 'warning';

		return $results;
	}

	/**
	 * Calculate security score.
	 *
	 * @param array $results Scan results.
	 * @return int Security score.
	 */
	private function calculate_security_score( $results ) {
		$total_checks = 0;
		$passed_checks = 0;

		foreach ( $results as $key => $section ) {
			if ( ! is_array( $section ) || ! isset( $section['issues'] ) ) {
				continue;
			}

			$section_issues = count( $section['issues'] ?? array() );
			$total_checks   += ( $section_issues > 0 ? $section_issues : 1 );

			if ( empty( $section['issues'] ) ) {
				$passed_checks++;
			} else {
				// Count high/low severity separately.
				foreach ( $section['issues'] as $issue ) {
					if ( 'info' === $issue['severity'] ) {
						$passed_checks += 0.2;
					}
				}
			}
		}

		if ( $total_checks === 0 ) {
			return 100;
		}

		$score = ( $passed_checks / $total_checks ) * 100;
		return max( 0, min( 100, intval( $score ) ) );
	}

	/**
	 * Count issues by severity.
	 *
	 * @param array  $results Scan results.
	 * @param string $type Type to count (critical, warning, passed).
	 * @return int Count of issues.
	 */
	private function count_issues( $results, $type ) {
		$count = 0;

		foreach ( $results as $key => $section ) {
			if ( ! is_array( $section ) || ! isset( $section['issues'] ) ) {
				continue;
			}

			if ( 'passed' === $type ) {
				// Count sections with no issues.
				if ( empty( $section['issues'] ) ) {
					$count++;
				}
			} else {
				// Count issues by severity.
				foreach ( $section['issues'] ?? array() as $issue ) {
					if ( $type === $issue['severity'] ) {
						$count++;
					}
				}
			}
		}

		return $count;
	}
}
