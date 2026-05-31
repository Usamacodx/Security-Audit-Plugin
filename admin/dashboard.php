<?php
/**
 * Security Dashboard Page
 *
 * @package WP_Security_Audit_Pro
 */

// Verify access.
if ( ! current_user_can( 'manage_options' ) ) {
	wp_die( esc_html__( 'Unauthorized access.', 'wp-security-audit-pro' ) );
}

// Get latest scan results.
$latest_results = get_option( 'wpsap_latest_scan_results', array() );
$last_scan_date = get_option( 'wpsap_last_scan_date', __( 'Never', 'wp-security-audit-pro' ) );

$security_score = $latest_results['security_score'] ?? 0;
$critical_count = $latest_results['critical_count'] ?? 0;
$warning_count  = $latest_results['warning_count'] ?? 0;
$passed_count   = $latest_results['passed_count'] ?? 0;

// Determine score color.
if ( $security_score >= 80 ) {
	$score_color = '#28a745';
} elseif ( $security_score >= 60 ) {
	$score_color = '#ffc107';
} else {
	$score_color = '#dc3545';
}
?>

<div class="wrap wpsap-dashboard">
	<div class="wpsap-header">
		<h1><?php esc_html_e( 'Security Audit Dashboard', 'wp-security-audit-pro' ); ?></h1>
		<p class="wpsap-subtitle"><?php esc_html_e( 'Monitor and secure your WordPress installation', 'wp-security-audit-pro' ); ?></p>
	</div>

	<!-- Security Score Card -->
	<div class="wpsap-cards-container">
		<div class="wpsap-card wpsap-score-card" style="border-top-color: <?php echo esc_attr( $score_color ); ?>">
			<div class="wpsap-card-content">
				<h3><?php esc_html_e( 'Security Score', 'wp-security-audit-pro' ); ?></h3>
				<div class="wpsap-score" style="color: <?php echo esc_attr( $score_color ); ?>">
					<?php echo intval( $security_score ); ?><span class="wpsap-score-max">/100</span>
				</div>
				<div class="wpsap-progress-bar">
					<div class="wpsap-progress-fill" style="width: <?php echo intval( $security_score ); ?>%; background-color: <?php echo esc_attr( $score_color ); ?>"></div>
				</div>
			</div>
		</div>

		<!-- Critical Issues Card -->
		<div class="wpsap-card">
			<div class="wpsap-card-content">
				<h3><?php esc_html_e( 'Critical Issues', 'wp-security-audit-pro' ); ?></h3>
				<div class="wpsap-number wpsap-critical">
					<?php echo intval( $critical_count ); ?>
				</div>
				<?php if ( $critical_count > 0 ) : ?>
					<p class="wpsap-alert"><?php esc_html_e( 'Requires immediate attention', 'wp-security-audit-pro' ); ?></p>
				<?php else : ?>
					<p class="wpsap-ok"><?php esc_html_e( 'All clear', 'wp-security-audit-pro' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Warnings Card -->
		<div class="wpsap-card">
			<div class="wpsap-card-content">
				<h3><?php esc_html_e( 'Warnings', 'wp-security-audit-pro' ); ?></h3>
				<div class="wpsap-number wpsap-warning">
					<?php echo intval( $warning_count ); ?>
				</div>
				<?php if ( $warning_count > 0 ) : ?>
					<p class="wpsap-alert"><?php esc_html_e( 'Needs review', 'wp-security-audit-pro' ); ?></p>
				<?php else : ?>
					<p class="wpsap-ok"><?php esc_html_e( 'All clear', 'wp-security-audit-pro' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Passed Checks Card -->
		<div class="wpsap-card">
			<div class="wpsap-card-content">
				<h3><?php esc_html_e( 'Passed Checks', 'wp-security-audit-pro' ); ?></h3>
				<div class="wpsap-number wpsap-passed">
					<?php echo intval( $passed_count ); ?>
				</div>
				<p class="wpsap-ok"><?php esc_html_e( 'Security best practices', 'wp-security-audit-pro' ); ?></p>
			</div>
		</div>
	</div>

	<!-- Scan Section -->
	<div class="wpsap-section">
		<div class="wpsap-section-header">
			<h2><?php esc_html_e( 'Run Security Scan', 'wp-security-audit-pro' ); ?></h2>
			<p><?php esc_html_e( 'Last scan: ', 'wp-security-audit-pro' ); 
				if ( 'Never' !== $last_scan_date ) {
					echo esc_html( date_i18n( 'F j, Y H:i:s', strtotime( $last_scan_date ) ) );
				} else {
					esc_html_e( 'Never', 'wp-security-audit-pro' );
				}
			?></p>
		</div>
		<div class="wpsap-section-body">
			<p><?php esc_html_e( 'Click the button below to start a comprehensive security audit of your WordPress installation.', 'wp-security-audit-pro' ); ?></p>
			<button id="wpsap-scan-button" class="button button-primary button-large">
				<?php esc_html_e( 'Run Security Scan', 'wp-security-audit-pro' ); ?>
			</button>
			<div id="wpsap-scan-progress" style="display: none; margin-top: 20px;">
				<p><?php esc_html_e( 'Scanning...', 'wp-security-audit-pro' ); ?></p>
				<div class="wpsap-progress-bar">
					<div class="wpsap-progress-fill wpsap-animate"></div>
				</div>
			</div>
		</div>
	</div>

	<!-- Quick Access Section -->
	<div class="wpsap-section">
		<div class="wpsap-section-header">
			<h2><?php esc_html_e( 'Quick Access', 'wp-security-audit-pro' ); ?></h2>
		</div>
		<div class="wpsap-section-body wpsap-quick-links">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpsap-reports' ) ); ?>" class="wpsap-quick-link">
				<span class="dashicons dashicons-chart-bar"></span>
				<span><?php esc_html_e( 'View Reports', 'wp-security-audit-pro' ); ?></span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpsap-settings' ) ); ?>" class="wpsap-quick-link">
				<span class="dashicons dashicons-admin-generic"></span>
				<span><?php esc_html_e( 'Settings', 'wp-security-audit-pro' ); ?></span>
			</a>
		</div>
	</div>

	<!-- Scan Results Section -->
	<?php if ( ! empty( $latest_results ) && isset( $latest_results['wordpress_core'] ) ) : ?>
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'Latest Scan Results', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<div class="wpsap-results-tabs">
					<?php
					$tabs = array(
						'critical' => __( 'Critical Issues', 'wp-security-audit-pro' ),
						'warning'  => __( 'Warnings', 'wp-security-audit-pro' ),
						'passed'   => __( 'Passed', 'wp-security-audit-pro' ),
					);

					foreach ( $tabs as $tab_id => $tab_name ) {
						?>
						<button class="wpsap-tab-button" data-tab="<?php echo esc_attr( $tab_id ); ?>">
							<?php echo esc_html( $tab_name ); ?>
							<span class="wpsap-tab-count">
								<?php
								if ( 'passed' === $tab_id ) {
									echo intval( $passed_count );
								} elseif ( 'critical' === $tab_id ) {
									echo intval( $critical_count );
								} else {
									echo intval( $warning_count );
								}
								?>
							</span>
						</button>
						<?php
					}
					?>
				</div>

				<!-- Critical Issues Tab -->
				<div id="tab-critical" class="wpsap-tab-content">
					<?php
					$critical_found = false;
					foreach ( $latest_results as $section_name => $section_data ) {
						if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
							continue;
						}

						foreach ( $section_data['issues'] as $issue ) {
							if ( 'critical' === $issue['severity'] ) {
								$critical_found = true;
								?>
								<div class="wpsap-issue wpsap-issue-critical">
									<div class="wpsap-issue-header">
										<span class="wpsap-issue-badge">CRITICAL</span>
										<h4><?php echo esc_html( $issue['title'] ); ?></h4>
									</div>
									<p><?php echo esc_html( $issue['message'] ); ?></p>
								</div>
								<?php
							}
						}
					}

					if ( ! $critical_found ) {
						echo '<p style="color: #28a745;">' . esc_html__( 'No critical issues found!', 'wp-security-audit-pro' ) . '</p>';
					}
					?>
				</div>

				<!-- Warnings Tab -->
				<div id="tab-warning" class="wpsap-tab-content" style="display: none;">
					<?php
					$warning_found = false;
					foreach ( $latest_results as $section_name => $section_data ) {
						if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
							continue;
						}

						foreach ( $section_data['issues'] as $issue ) {
							if ( 'warning' === $issue['severity'] ) {
								$warning_found = true;
								?>
								<div class="wpsap-issue wpsap-issue-warning">
									<div class="wpsap-issue-header">
										<span class="wpsap-issue-badge">WARNING</span>
										<h4><?php echo esc_html( $issue['title'] ); ?></h4>
									</div>
									<p><?php echo esc_html( $issue['message'] ); ?></p>
								</div>
								<?php
							}
						}
					}

					if ( ! $warning_found ) {
						echo '<p style="color: #28a745;">' . esc_html__( 'No warnings found!', 'wp-security-audit-pro' ) . '</p>';
					}
					?>
				</div>

				<!-- Passed Tab -->
				<div id="tab-passed" class="wpsap-tab-content" style="display: none;">
					<p style="color: #28a745;"><?php esc_html_e( 'The following security checks have passed:', 'wp-security-audit-pro' ); ?></p>
					<ul style="list-style: none; padding-left: 0;">
						<?php
						$sections_passed = 0;
						foreach ( $latest_results as $section_name => $section_data ) {
							if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
								continue;
							}

							if ( empty( $section_data['issues'] ) ) {
								$sections_passed++;
								?>
								<li style="padding: 8px 0; color: #28a745;">
									<span class="dashicons dashicons-yes"></span>
									<?php echo esc_html( str_replace( '_', ' ', ucfirst( $section_name ) ) ); ?>
								</li>
								<?php
							}
						}

						if ( 0 === $sections_passed ) {
							echo '<li>' . esc_html__( 'No checks passed yet. Run a scan to see results.', 'wp-security-audit-pro' ) . '</li>';
						}
						?>
					</ul>
				</div>
			</div>
		</div>
	<?php else : ?>
		<div class="wpsap-section">
			<div class="wpsap-section-header">
				<h2><?php esc_html_e( 'No Scan Results Yet', 'wp-security-audit-pro' ); ?></h2>
			</div>
			<div class="wpsap-section-body">
				<p><?php esc_html_e( 'Run your first security scan to see detailed results and recommendations.', 'wp-security-audit-pro' ); ?></p>
			</div>
		</div>
	<?php endif; ?>
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {
		// Tab switching
		$('.wpsap-tab-button').on('click', function() {
			var tabId = $(this).data('tab');
			$('.wpsap-tab-button').removeClass('active');
			$(this).addClass('active');
			$('.wpsap-tab-content').hide();
			$('#tab-' + tabId).show();
		});

		// Set first tab as active
		if ($('.wpsap-tab-button').length > 0) {
			$('.wpsap-tab-button').first().addClass('active');
		}

		// Scan button click handler
		$('#wpsap-scan-button').on('click', function() {
			var $button = $(this);
			$button.prop('disabled', true);
			$('#wpsap-scan-progress').show();

			$.ajax({
				url: wpsapData.ajaxUrl,
				method: 'POST',
				data: {
					action: 'wpsap_run_scan',
					nonce: wpsapData.nonce
				},
				success: function(response) {
					if (response.success) {
						location.reload();
					} else {
						alert('<?php esc_attr_e( 'Scan failed. Please try again.', 'wp-security-audit-pro' ); ?>');
						$button.prop('disabled', false);
						$('#wpsap-scan-progress').hide();
					}
				},
				error: function() {
					alert('<?php esc_attr_e( 'Scan error. Please try again.', 'wp-security-audit-pro' ); ?>');
					$button.prop('disabled', false);
					$('#wpsap-scan-progress').hide();
				}
			});
		});
	});
</script>
