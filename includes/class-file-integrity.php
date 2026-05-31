<?php
/**
 * File Integrity Monitor Class
 *
 * @package WP_Security_Audit_Pro
 */

namespace WP_Security_Audit_Pro;

/**
 * File integrity monitoring and change detection.
 */
class File_Integrity {

	/**
	 * Generate baseline hashes.
	 *
	 * @return array Results.
	 */
	public function generate_baseline() {
		global $wpdb;

		$results = array(
			'generated'  => 0,
			'updated'    => 0,
			'files'      => array(),
		);

		// Directories to hash.
		$directories = array(
			'wp-core'  => array(
				ABSPATH . 'wp-admin',
				ABSPATH . 'wp-includes',
				ABSPATH . 'index.php',
				ABSPATH . 'wp-config.php',
			),
			'plugins'  => WP_PLUGIN_DIR,
			'themes'   => WP_CONTENT_DIR . '/themes',
		);

		foreach ( $directories as $type => $paths ) {
			if ( is_string( $paths ) ) {
				$paths = array( $paths );
			}

			foreach ( $paths as $path ) {
				if ( ! is_readable( $path ) ) {
					continue;
				}

				$files = $this->get_files_for_hashing( $path );

				foreach ( $files as $file ) {
					$hash = $this->calculate_file_hash( $file );

					// Check if hash already exists.
					$existing = $wpdb->get_row(
						$wpdb->prepare(
							"SELECT id FROM {$wpdb->prefix}wpsap_file_integrity WHERE file_path = %s",
							$file
						)
					);

					if ( $existing ) {
						$wpdb->update(
							$wpdb->prefix . 'wpsap_file_integrity',
							array(
								'baseline_hash' => $hash,
								'status'        => 'baseline',
								'last_checked'  => current_time( 'mysql' ),
							),
							array( 'id' => $existing->id ),
							array( '%s', '%s', '%s' ),
							array( '%d' )
						);
						$results['updated']++;
					} else {
						$wpdb->insert(
							$wpdb->prefix . 'wpsap_file_integrity',
							array(
								'file_path'    => $file,
								'file_hash'    => $hash,
								'baseline_hash' => $hash,
								'file_type'    => $type,
								'status'       => 'baseline',
								'last_checked' => current_time( 'mysql' ),
							),
							array( '%s', '%s', '%s', '%s', '%s', '%s' )
						);
						$results['generated']++;
					}

					$results['files'][] = array(
						'file' => $file,
						'type' => $type,
						'hash' => $hash,
					);
				}
			}
		}

		return $results;
	}

	/**
	 * Run integrity check.
	 *
	 * @return array Check results.
	 */
	public function run_check() {
		global $wpdb;

		$results = array(
			'checked'      => 0,
			'modified'     => array(),
			'deleted'      => array(),
			'new_files'    => array(),
			'integrity_ok' => true,
		);

		// Get all baseline files.
		$baseline_files = $wpdb->get_results(
			"SELECT id, file_path, baseline_hash, file_type FROM {$wpdb->prefix}wpsap_file_integrity 
			WHERE status = 'baseline'"
		);

		foreach ( $baseline_files as $file_record ) {
			$results['checked']++;

			if ( ! file_exists( $file_record->file_path ) ) {
				// File was deleted.
				$results['deleted'][] = array(
					'file'      => $file_record->file_path,
					'type'      => $file_record->file_type,
				);

				$wpdb->update(
					$wpdb->prefix . 'wpsap_file_integrity',
					array( 'status' => 'deleted' ),
					array( 'id' => $file_record->id ),
					array( '%s' ),
					array( '%d' )
				);

				$results['integrity_ok'] = false;
				continue;
			}

			// Calculate current hash.
			$current_hash = $this->calculate_file_hash( $file_record->file_path );

			if ( $current_hash !== $file_record->baseline_hash ) {
				// File was modified.
				$results['modified'][] = array(
					'file'          => $file_record->file_path,
					'type'          => $file_record->file_type,
					'baseline_hash' => $file_record->baseline_hash,
					'current_hash'  => $current_hash,
				);

				$wpdb->update(
					$wpdb->prefix . 'wpsap_file_integrity',
					array(
						'file_hash'    => $current_hash,
						'status'       => 'modified',
						'last_checked' => current_time( 'mysql' ),
					),
					array( 'id' => $file_record->id ),
					array( '%s', '%s', '%s' ),
					array( '%d' )
				);

				$results['integrity_ok'] = false;
			} else {
				// File is intact.
				$wpdb->update(
					$wpdb->prefix . 'wpsap_file_integrity',
					array(
						'status'       => 'intact',
						'last_checked' => current_time( 'mysql' ),
					),
					array( 'id' => $file_record->id ),
					array( '%s', '%s' ),
					array( '%d' )
				);
			}
		}

		return $results;
	}

	/**
	 * Calculate file hash.
	 *
	 * @param string $file_path File path.
	 * @return string File hash.
	 */
	private function calculate_file_hash( $file_path ) {
		if ( ! file_exists( $file_path ) || ! is_readable( $file_path ) ) {
			return '';
		}

		// Use SHA256 for more security.
		return hash_file( 'sha256', $file_path );
	}

	/**
	 * Get files for hashing.
	 *
	 * @param string $path Directory or file path.
	 * @param int    $depth Current recursion depth.
	 * @return array Files found.
	 */
	private function get_files_for_hashing( $path, $depth = 0 ) {
		$files      = array();
		$max_depth  = 5;
		$ignore_dirs = array( '.', '..', '.git', 'node_modules', '.svn' );

		if ( $depth > $max_depth || ! is_readable( $path ) ) {
			return $files;
		}

		try {
			if ( is_file( $path ) ) {
				return array( $path );
			}

			$items = scandir( $path );

			if ( false === $items ) {
				return $files;
			}

			foreach ( $items as $item ) {
				if ( in_array( $item, $ignore_dirs, true ) ) {
					continue;
				}

				$item_path = $path . '/' . $item;

				if ( ! is_readable( $item_path ) ) {
					continue;
				}

				if ( is_file( $item_path ) ) {
					// Include PHP, theme files, and important config files.
					if ( preg_match( '/\.(php|txt|conf)$/i', $item_path ) ) {
						$files[] = $item_path;
					}
				} elseif ( is_dir( $item_path ) ) {
					$files = array_merge( $files, $this->get_files_for_hashing( $item_path, $depth + 1 ) );
				}
			}
		} catch ( \Exception $e ) {
			// Silently skip.
		}

		return $files;
	}

	/**
	 * Get integrity status.
	 *
	 * @return array Status data.
	 */
	public function get_status() {
		global $wpdb;

		$results = $wpdb->get_results(
			"SELECT file_type, status, COUNT(*) as count FROM {$wpdb->prefix}wpsap_file_integrity 
			GROUP BY file_type, status"
		);

		return $results ?? array();
	}
}
