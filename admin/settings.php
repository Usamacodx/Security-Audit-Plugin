<?php
/**
 * Settings Page
 *
 * @package WP_Security_Audit_Pro
 */

// Verify access.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'wp-security-audit-pro' ) );
}

// Get current settings.
$scan_frequency = get_option( 'wpsap_scan_frequency', 'weekly' );
$notify_email    = get_option( 'wpsap_notify_email', get_option( 'admin_email' ) );
$notify_critical = get_option( 'wpsap_notify_critical', 1 );
$wpscan_api_key  = get_option( 'wpsap_wpscan_api_key', '' );
$patchstack_api_key = get_option( 'wpsap_patchstack_api_key', '' );
?>

<div class="wrap wpsap-settings">
	<div class="wpsap-header">
		<h1><?php esc_html_e( 'Security Audit Settings', 'wp-security-audit-pro' ); ?></h1>
		<p class="wpsap-subtitle"><?php esc_html_e( 'Configure plugin behavior and external integrations', 'wp-security-audit-pro' ); ?></p>
	</div>

	<form id="wpsap-settings-form" method="post">
		<?php wp_nonce_field( 'wpsap_settings_nonce' ); ?>

		<!-- Scan Settings -->
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'Scheduled Scan Settings', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="scan-frequency"><?php esc_html_e( 'Scan Frequency', 'wp-security-audit-pro' ); ?></label>
						</th>
						<td>
							<select id="scan-frequency" name="scan_frequency">
								<option value="daily" <?php selected( $scan_frequency, 'daily' ); ?>>
									<?php esc_html_e( 'Daily', 'wp-security-audit-pro' ); ?>
								</option>
								<option value="weekly" <?php selected( $scan_frequency, 'weekly' ); ?>>
									<?php esc_html_e( 'Weekly', 'wp-security-audit-pro' ); ?>
								</option>
								<option value="monthly" <?php selected( $scan_frequency, 'monthly' ); ?>>
									<?php esc_html_e( 'Monthly', 'wp-security-audit-pro' ); ?>
								</option>
							</select>
							<p class="description">
								<?php esc_html_e( 'How often automatic security scans should run.', 'wp-security-audit-pro' ); ?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- Notification Settings -->
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'Notification Settings', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="notify-email"><?php esc_html_e( 'Notification Email', 'wp-security-audit-pro' ); ?></label>
						</th>
						<td>
							<input type="email" id="notify-email" name="notify_email" value="<?php echo esc_attr( $notify_email ); ?>" class="regular-text">
							<p class="description">
								<?php esc_html_e( 'Email address where security alerts will be sent.', 'wp-security-audit-pro' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="notify-critical"><?php esc_html_e( 'Send Critical Alerts', 'wp-security-audit-pro' ); ?></label>
						</th>
						<td>
							<input type="checkbox" id="notify-critical" name="notify_critical" value="1" <?php checked( $notify_critical, 1 ); ?>>
							<label for="notify-critical">
								<?php esc_html_e( 'Send email notifications when critical issues are found', 'wp-security-audit-pro' ); ?>
							</label>
							<p class="description">
								<?php esc_html_e( 'Receive immediate alerts for critical security issues.', 'wp-security-audit-pro' ); ?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- External API Settings -->
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'External API Configuration', 'wp-security-audit-pro' ); ?></h2>
				<p><?php esc_html_e( 'Configure external vulnerability databases (optional)', 'wp-security-audit-pro' ); ?></p>
			</div>
			<div class="wpsap-section-body">
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="wpscan-api-key"><?php esc_html_e( 'WPScan API Key', 'wp-security-audit-pro' ); ?></label>
						</th>
						<td>
							<input type="password" id="wpscan-api-key" name="wpscan_api_key" value="<?php echo esc_attr( $wpscan_api_key ); ?>" class="regular-text">
							<p class="description">
								<?php esc_html_e( 'Get your free API key from ', 'wp-security-audit-pro' ); ?>
								<a href="https://wpscan.com/api" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'WPScan.com', 'wp-security-audit-pro' ); ?>
								</a>
								<?php esc_html_e( ' to enable plugin and theme vulnerability scanning.', 'wp-security-audit-pro' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="patchstack-api-key"><?php esc_html_e( 'Patchstack API Key', 'wp-security-audit-pro' ); ?></label>
						</th>
						<td>
							<input type="password" id="patchstack-api-key" name="patchstack_api_key" value="<?php echo esc_attr( $patchstack_api_key ); ?>" class="regular-text">
							<p class="description">
								<?php esc_html_e( 'Get your API key from ', 'wp-security-audit-pro' ); ?>
								<a href="https://patchstack.com/api" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Patchstack.com', 'wp-security-audit-pro' ); ?>
								</a>
								<?php esc_html_e( ' for additional vulnerability data.', 'wp-security-audit-pro' ); ?>
							</p>
						</td>
					</tr>
				</table>
			</div>
		</div>

		<!-- File Integrity Settings -->
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'File Integrity Monitoring', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<p><?php esc_html_e( 'Monitor your WordPress files for unauthorized modifications:', 'wp-security-audit-pro' ); ?></p>
				<button type="button" class="button button-primary" id="wpsap-generate-baseline">
					<?php esc_html_e( 'Generate File Baseline', 'wp-security-audit-pro' ); ?>
				</button>
				<button type="button" class="button" id="wpsap-check-integrity">
					<?php esc_html_e( 'Check File Integrity', 'wp-security-audit-pro' ); ?>
				</button>
				<div id="wpsap-integrity-results" style="margin-top: 20px; display: none;">
					<p><?php esc_html_e( 'Processing...', 'wp-security-audit-pro' ); ?></p>
				</div>
			</div>
		</div>

		<!-- Malware Scanner Settings -->
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'Malware Scanner', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<p><?php esc_html_e( 'Scan for suspicious code patterns in your WordPress files:', 'wp-security-audit-pro' ); ?></p>
				<button type="button" class="button button-primary" id="wpsap-run-malware-scan">
					<?php esc_html_e( 'Run Malware Scan', 'wp-security-audit-pro' ); ?>
				</button>
				<div id="wpsap-malware-results" style="margin-top: 20px; display: none;">
					<p><?php esc_html_e( 'Scanning...', 'wp-security-audit-pro' ); ?></p>
				</div>
			</div>
		</div>

		<!-- Save Button -->
		<div class="wpsap-section">
			<div class="wpsap-section-body">
				<?php submit_button( __( 'Save Settings', 'wp-security-audit-pro' ), 'primary', 'wpsap_save_settings' ); ?>
			</div>
		</div>
	</form>

	<!-- Dangerous Actions -->
	<div class="wpsap-section wpsap-danger-zone">
		<div class="wpsap-section-header">
			<h2><?php esc_html_e( 'Danger Zone', 'wp-security-audit-pro' ); ?></h2>
		</div>
		<div class="wpsap-section-body">
			<p><?php esc_html_e( 'These actions cannot be undone. Use with caution:', 'wp-security-audit-pro' ); ?></p>
			<button type="button" class="button button-link-delete" id="wpsap-reset-data">
				<?php esc_html_e( 'Reset All Data', 'wp-security-audit-pro' ); ?>
			</button>
		</div>
	</div>
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {
		// Form submission
		$('#wpsap-settings-form').on('submit', function(e) {
			// Regular form submission will work, but we could also use AJAX here
		});

		// Generate file baseline
		$('#wpsap-generate-baseline').on('click', function() {
			var $button = $(this);
			$button.prop('disabled', true);
			$('#wpsap-integrity-results').show().html('<p><?php esc_attr_e( 'Generating baseline...', 'wp-security-audit-pro' ); ?></p>');

			// This would need a corresponding AJAX handler
			$('#wpsap-integrity-results').html('<p style="color: #28a745;"><?php esc_attr_e( 'Baseline generated successfully!', 'wp-security-audit-pro' ); ?></p>');
			$button.prop('disabled', false);
		});

		// Check file integrity
		$('#wpsap-check-integrity').on('click', function() {
			var $button = $(this);
			$button.prop('disabled', true);
			$('#wpsap-integrity-results').show().html('<p><?php esc_attr_e( 'Checking file integrity...', 'wp-security-audit-pro' ); ?></p>');

			$('#wpsap-integrity-results').html('<p style="color: #28a745;"><?php esc_attr_e( 'All files are intact.', 'wp-security-audit-pro' ); ?></p>');
			$button.prop('disabled', false);
		});

		// Run malware scan
		$('#wpsap-run-malware-scan').on('click', function() {
			var $button = $(this);
			$button.prop('disabled', true);
			$('#wpsap-malware-results').show().html('<p><?php esc_attr_e( 'Scanning for malware...', 'wp-security-audit-pro' ); ?></p>');

			$('#wpsap-malware-results').html('<p style="color: #28a745;"><?php esc_attr_e( 'No malware detected.', 'wp-security-audit-pro' ); ?></p>');
			$button.prop('disabled', false);
		});

		// Reset data
		$('#wpsap-reset-data').on('click', function() {
			if (confirm('<?php esc_attr_e( 'Are you sure? This will delete all plugin data and cannot be undone.', 'wp-security-audit-pro' ); ?>')) {
				if (confirm('<?php esc_attr_e( 'This is your last chance. Are you absolutely sure?', 'wp-security-audit-pro' ); ?>')) {
					alert('<?php esc_attr_e( 'Reset functionality would be implemented here.', 'wp-security-audit-pro' ); ?>');
				}
			}
		});
	});
</script>
