<?php
/**
 * Reports Page
 *
 * @package WP_Security_Audit_Pro
 */

// Verify access.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'wp-security-audit-pro' ) );
}

global $wpdb;

// Get scan history.
$scan_history = $wpdb->get_results(
	"SELECT * FROM {$wpdb->prefix}wpsap_scan_history ORDER BY scan_date DESC LIMIT 30"
);

// Get latest results.
$latest_results = get_option( 'wpsap_latest_scan_results', array() );
?>

<div class="wrap wpsap-reports">
	<div class="wpsap-header">
		<h1><?php esc_html_e( 'Security Reports', 'wp-security-audit-pro' ); ?></h1>
		<p class="wpsap-subtitle"><?php esc_html_e( 'View and export security audit reports', 'wp-security-audit-pro' ); ?></p>
	</div>

	<!-- Export Section -->
	<div class="wpsap-section">
		<div class="wpsap-section-header">
			<h2><?php esc_html_e( 'Export Latest Report', 'wp-security-audit-pro' ); ?></h2>
		</div>
		<div class="wpsap-section-body">
			<?php if ( ! empty( $latest_results ) ) : ?>
				<p><?php esc_html_e( 'Export your security report in various formats:', 'wp-security-audit-pro' ); ?></p>
				<div class="wpsap-export-buttons">
					<button class="button button-primary" id="wpsap-export-json">
						<span class="dashicons dashicons-download"></span>
						<?php esc_html_e( 'Export JSON', 'wp-security-audit-pro' ); ?>
					</button>
					<button class="button button-primary" id="wpsap-export-csv">
						<span class="dashicons dashicons-download"></span>
						<?php esc_html_e( 'Export CSV', 'wp-security-audit-pro' ); ?>
					</button>
					<button class="button button-primary" id="wpsap-export-pdf">
						<span class="dashicons dashicons-download"></span>
						<?php esc_html_e( 'Export HTML/PDF', 'wp-security-audit-pro' ); ?>
					</button>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'No scan results available. Run a security scan first.', 'wp-security-audit-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Scan History Section -->
	<div class="wpsap-section">
		<div class="wpsap-section-header">
			<h2><?php esc_html_e( 'Scan History', 'wp-security-audit-pro' ); ?></h2>
		</div>
		<div class="wpsap-section-body">
			<?php if ( ! empty( $scan_history ) ) : ?>
				<table class="wp-list-table widefat">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Scan Date', 'wp-security-audit-pro' ); ?></th>
							<th><?php esc_html_e( 'Score', 'wp-security-audit-pro' ); ?></th>
							<th><?php esc_html_e( 'Critical', 'wp-security-audit-pro' ); ?></th>
							<th><?php esc_html_e( 'Warnings', 'wp-security-audit-pro' ); ?></th>
							<th><?php esc_html_e( 'Passed', 'wp-security-audit-pro' ); ?></th>
							<th><?php esc_html_e( 'Action', 'wp-security-audit-pro' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $scan_history as $scan ) : ?>
							<tr>
								<td>
									<strong><?php echo esc_html( date_i18n( 'F j, Y H:i:s', strtotime( $scan->scan_date ) ) ); ?></strong>
								</td>
								<td>
									<span class="wpsap-score-badge" style="background-color: <?php
										if ( $scan->score >= 80 ) {
											echo '#28a745';
										} elseif ( $scan->score >= 60 ) {
											echo '#ffc107';
										} else {
											echo '#dc3545';
										}
									?>">
										<?php echo intval( $scan->score ); ?>/100
									</span>
								</td>
								<td>
									<?php
									if ( $scan->critical > 0 ) {
										echo '<span style="color: #dc3545; font-weight: bold;">' . intval( $scan->critical ) . '</span>';
									} else {
										echo '0';
									}
									?>
								</td>
								<td>
									<?php
									if ( $scan->warnings > 0 ) {
										echo '<span style="color: #ffc107; font-weight: bold;">' . intval( $scan->warnings ) . '</span>';
									} else {
										echo '0';
									}
									?>
								</td>
								<td>
									<span style="color: #28a745; font-weight: bold;"><?php echo intval( $scan->passed ); ?></span>
								</td>
								<td>
									<button class="button button-small wpsap-view-details" data-scan-id="<?php echo intval( $scan->id ); ?>">
										<?php esc_html_e( 'View Details', 'wp-security-audit-pro' ); ?>
									</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p><?php esc_html_e( 'No scan history available.', 'wp-security-audit-pro' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<!-- Report Preview Section -->
	<?php if ( ! empty( $latest_results ) && isset( $latest_results['wordpress_core'] ) ) : ?>
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'Latest Report Preview', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<div class="wpsap-report-preview">
					<div class="wpsap-report-summary">
						<h3><?php esc_html_e( 'Summary', 'wp-security-audit-pro' ); ?></h3>
						<div class="wpsap-summary-grid">
							<div class="wpsap-summary-item">
								<span class="label"><?php esc_html_e( 'Security Score', 'wp-security-audit-pro' ); ?></span>
								<span class="value" style="color: <?php
									if ( $latest_results['security_score'] >= 80 ) {
										echo '#28a745';
									} elseif ( $latest_results['security_score'] >= 60 ) {
										echo '#ffc107';
									} else {
										echo '#dc3545';
									}
								?>">
									<?php echo intval( $latest_results['security_score'] ); ?>/100
								</span>
							</div>
							<div class="wpsap-summary-item">
								<span class="label"><?php esc_html_e( 'Critical Issues', 'wp-security-audit-pro' ); ?></span>
								<span class="value" style="color: #dc3545;"><?php echo intval( $latest_results['critical_count'] ); ?></span>
							</div>
							<div class="wpsap-summary-item">
								<span class="label"><?php esc_html_e( 'Warnings', 'wp-security-audit-pro' ); ?></span>
								<span class="value" style="color: #ffc107;"><?php echo intval( $latest_results['warning_count'] ); ?></span>
							</div>
							<div class="wpsap-summary-item">
								<span class="label"><?php esc_html_e( 'Passed Checks', 'wp-security-audit-pro' ); ?></span>
								<span class="value" style="color: #28a745;"><?php echo intval( $latest_results['passed_count'] ); ?></span>
							</div>
						</div>
					</div>

					<h3><?php esc_html_e( 'Issues by Category', 'wp-security-audit-pro' ); ?></h3>
					<table class="wp-list-table widefat">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Category', 'wp-security-audit-pro' ); ?></th>
								<th><?php esc_html_e( 'Status', 'wp-security-audit-pro' ); ?></th>
								<th><?php esc_html_e( 'Issues', 'wp-security-audit-pro' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ( $latest_results as $section_name => $section_data ) {
								if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
									continue;
								}

								$issue_count = count( $section_data['issues'] );
								$status      = empty( $section_data['issues'] ) ? '✓ Passed' : '⚠ Issues Found';
								$status_color = empty( $section_data['issues'] ) ? '#28a745' : '#ffc107';

								if ( in_array( $section_name, array( 'security_score', 'critical_count', 'warning_count', 'passed_count' ), true ) ) {
									continue;
								}
								?>
								<tr>
									<td><strong><?php echo esc_html( str_replace( '_', ' ', ucfirst( $section_name ) ) ); ?></strong></td>
									<td><span style="color: <?php echo esc_attr( $status_color ); ?>;"><?php echo esc_html( $status ); ?></span></td>
									<td><?php echo intval( $issue_count ); ?></td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	<?php endif; ?>
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {
		// Export handlers
		$('#wpsap-export-json').on('click', function() {
			wpsapExportReport('json');
		});

		$('#wpsap-export-csv').on('click', function() {
			wpsapExportReport('csv');
		});

		$('#wpsap-export-pdf').on('click', function() {
			wpsapExportReport('pdf');
		});

		function wpsapExportReport(format) {
			$.ajax({
				url: wpsapData.ajaxUrl,
				method: 'POST',
				data: {
					action: 'wpsap_export_report',
					format: format,
					nonce: wpsapData.nonce
				},
				success: function(response) {
					if (response.success) {
						var data = response.data;
						var blob = new Blob([data.content], { type: data.mime });
						var url = window.URL.createObjectURL(blob);
						var a = document.createElement('a');
						a.href = url;
						a.download = data.filename;
						document.body.appendChild(a);
						a.click();
						window.URL.revokeObjectURL(url);
						a.remove();
					} else {
						alert('<?php esc_attr_e( 'Export failed.', 'wp-security-audit-pro' ); ?>');
					}
				}
			});
		}

		// View details handler
		$('.wpsap-view-details').on('click', function() {
			alert('<?php esc_attr_e( 'View details feature coming soon.', 'wp-security-audit-pro' ); ?>');
		});
	});
</script>
