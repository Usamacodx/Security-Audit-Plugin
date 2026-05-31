<?php
/**
 * Report Generator Class
 *
 * @package WP_Security_Audit_Pro
 */

namespace WP_Security_Audit_Pro;

/**
 * Generate security reports in various formats.
 */
class Report_Generator {

	/**
	 * Generate export in specified format.
	 *
	 * @param array  $results Scan results.
	 * @param string $format Export format (json, csv, pdf).
	 * @return array Export data.
	 */
	public function generate_export( $results, $format = 'json' ) {
		switch ( $format ) {
			case 'csv':
				return $this->generate_csv_export( $results );
			case 'pdf':
				return $this->generate_pdf_export( $results );
			case 'json':
			default:
				return $this->generate_json_export( $results );
		}
	}

	/**
	 * Generate JSON export.
	 *
	 * @param array $results Scan results.
	 * @return array JSON export data.
	 */
	private function generate_json_export( $results ) {
		$export = array(
			'generated_at'     => current_time( 'c' ),
			'site_url'         => home_url(),
			'security_score'   => $results['security_score'] ?? 0,
			'critical_count'   => $results['critical_count'] ?? 0,
			'warning_count'    => $results['warning_count'] ?? 0,
			'passed_count'     => $results['passed_count'] ?? 0,
			'scan_results'     => $results,
		);

		return array(
			'format'   => 'json',
			'filename' => 'security-report-' . date( 'Y-m-d-H-i-s' ) . '.json',
			'content'  => wp_json_encode( $export, JSON_PRETTY_PRINT ),
			'mime'     => 'application/json',
		);
	}

	/**
	 * Generate CSV export.
	 *
	 * @param array $results Scan results.
	 * @return array CSV export data.
	 */
	private function generate_csv_export( $results ) {
		$csv_data = array();

		// Header row.
		$csv_data[] = array(
			'Generated At',
			'Site URL',
			'Check Type',
			'Issue Type',
			'Severity',
			'Title',
			'Message',
		);

		// Add security summary.
		$csv_data[] = array(
			date( 'Y-m-d H:i:s' ),
			home_url(),
			'Summary',
			'Security Score',
			'N/A',
			$results['security_score'] . '/100',
			'Overall security score',
		);

		// Add each issue.
		foreach ( $results as $section_name => $section_data ) {
			if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
				continue;
			}

			foreach ( $section_data['issues'] ?? array() as $issue ) {
				$csv_data[] = array(
					date( 'Y-m-d H:i:s' ),
					home_url(),
					$section_name,
					$issue['type'] ?? 'N/A',
					$issue['severity'] ?? 'N/A',
					$issue['title'] ?? 'N/A',
					$issue['message'] ?? 'N/A',
				);
			}
		}

		// Convert to CSV.
		$csv_content = '';
		foreach ( $csv_data as $row ) {
			$csv_content .= '"' . implode( '","', array_map( 'addslashes', $row ) ) . '"' . "\n";
		}

		return array(
			'format'   => 'csv',
			'filename' => 'security-report-' . date( 'Y-m-d-H-i-s' ) . '.csv',
			'content'  => $csv_content,
			'mime'     => 'text/csv',
		);
	}

	/**
	 * Generate PDF export.
	 *
	 * @param array $results Scan results.
	 * @return array PDF export data.
	 */
	private function generate_pdf_export( $results ) {
		$html = $this->generate_html_report( $results );

		return array(
			'format'   => 'pdf',
			'filename' => 'security-report-' . date( 'Y-m-d-H-i-s' ) . '.html',
			'content'  => $html,
			'mime'     => 'text/html',
			'note'     => 'Please save as PDF from your browser',
		);
	}

	/**
	 * Generate HTML report.
	 *
	 * @param array $results Scan results.
	 * @return string HTML content.
	 */
	public function generate_html_report( $results ) {
		ob_start();
		?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php esc_html_e( 'Security Audit Report', 'wp-security-audit-pro' ); ?></title>
	<style>
		body {
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
			line-height: 1.6;
			color: #333;
			margin: 0;
			padding: 20px;
			background: #f5f5f5;
		}
		.container {
			max-width: 900px;
			margin: 0 auto;
			background: white;
			padding: 40px;
			border-radius: 8px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}
		h1 {
			color: #333;
			border-bottom: 3px solid #0073aa;
			padding-bottom: 10px;
		}
		h2 {
			color: #0073aa;
			margin-top: 30px;
		}
		.summary {
			display: grid;
			grid-template-columns: repeat(4, 1fr);
			gap: 20px;
			margin: 20px 0;
		}
		.summary-card {
			padding: 20px;
			border-radius: 4px;
			text-align: center;
			color: white;
		}
		.summary-card.critical {
			background-color: #dc3545;
		}
		.summary-card.warning {
			background-color: #ffc107;
			color: #333;
		}
		.summary-card.passed {
			background-color: #28a745;
		}
		.summary-card.score {
			background-color: #0073aa;
		}
		.summary-card h3 {
			margin: 0 0 10px 0;
			font-size: 14px;
			font-weight: normal;
		}
		.summary-card .number {
			font-size: 32px;
			font-weight: bold;
		}
		.issue {
			margin: 15px 0;
			padding: 15px;
			border-left: 4px solid #ddd;
			background: #f9f9f9;
		}
		.issue.critical {
			border-left-color: #dc3545;
		}
		.issue.warning {
			border-left-color: #ffc107;
		}
		.issue.info {
			border-left-color: #17a2b8;
		}
		.issue-title {
			font-weight: bold;
			margin-bottom: 5px;
		}
		.issue-message {
			color: #666;
			font-size: 14px;
		}
		.meta {
			color: #999;
			font-size: 12px;
			margin-top: 20px;
			padding-top: 20px;
			border-top: 1px solid #eee;
		}
		table {
			width: 100%;
			border-collapse: collapse;
			margin: 15px 0;
		}
		th, td {
			padding: 10px;
			text-align: left;
			border-bottom: 1px solid #ddd;
		}
		th {
			background: #f5f5f5;
			font-weight: bold;
		}
		@media print {
			body {
				background: white;
			}
			.container {
				box-shadow: none;
			}
		}
	</style>
</head>
<body>
	<div class="container">
		<h1><?php esc_html_e( 'Security Audit Report', 'wp-security-audit-pro' ); ?></h1>
		
		<div class="meta">
			<p><strong><?php esc_html_e( 'Site:', 'wp-security-audit-pro' ); ?></strong> <?php echo esc_url( home_url() ); ?></p>
			<p><strong><?php esc_html_e( 'Generated:', 'wp-security-audit-pro' ); ?></strong> <?php echo esc_html( date_i18n( 'F j, Y H:i:s' ) ); ?></p>
		</div>

		<div class="summary">
			<div class="summary-card score">
				<h3><?php esc_html_e( 'Security Score', 'wp-security-audit-pro' ); ?></h3>
				<div class="number"><?php echo intval( $results['security_score'] ?? 0 ); ?></div>
				<div>/100</div>
			</div>
			<div class="summary-card critical">
				<h3><?php esc_html_e( 'Critical', 'wp-security-audit-pro' ); ?></h3>
				<div class="number"><?php echo intval( $results['critical_count'] ?? 0 ); ?></div>
			</div>
			<div class="summary-card warning">
				<h3><?php esc_html_e( 'Warnings', 'wp-security-audit-pro' ); ?></h3>
				<div class="number"><?php echo intval( $results['warning_count'] ?? 0 ); ?></div>
			</div>
			<div class="summary-card passed">
				<h3><?php esc_html_e( 'Passed', 'wp-security-audit-pro' ); ?></h3>
				<div class="number"><?php echo intval( $results['passed_count'] ?? 0 ); ?></div>
			</div>
		</div>

		<h2><?php esc_html_e( 'Detailed Results', 'wp-security-audit-pro' ); ?></h2>
		
		<?php
		$issue_count = 0;
		foreach ( $results as $section_name => $section_data ) {
			if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
				continue;
			}

			if ( ! empty( $section_data['issues'] ) ) {
				?>
				<h3><?php echo esc_html( str_replace( '_', ' ', ucfirst( $section_name ) ) ); ?></h3>
				<?php
				foreach ( $section_data['issues'] as $issue ) {
					$issue_count++;
					$severity = $issue['severity'] ?? 'info';
					?>
					<div class="issue <?php echo esc_attr( $severity ); ?>">
						<div class="issue-title">
							<?php echo esc_html( $issue['title'] ?? 'Unknown Issue' ); ?>
							<span style="font-size: 12px; color: #999;">[<?php echo esc_html( ucfirst( $severity ) ); ?>]</span>
						</div>
						<div class="issue-message">
							<?php echo esc_html( $issue['message'] ?? '' ); ?>
						</div>
					</div>
					<?php
				}
			}
		}

		if ( 0 === $issue_count ) {
			echo '<p style="color: #28a745;"><strong>' . esc_html__( 'All checks passed!', 'wp-security-audit-pro' ) . '</strong></p>';
		}
		?>

		<div class="meta">
			<p><?php esc_html_e( 'This report was generated by WP Security Audit Pro.', 'wp-security-audit-pro' ); ?></p>
		</div>
	</div>
</body>
</html>
		<?php
		return ob_get_clean();
	}

	/**
	 * Generate email report.
	 *
	 * @param array $results Scan results.
	 * @return string Email content.
	 */
	public function generate_email_report( $results ) {
		$critical_count = $results['critical_count'] ?? 0;
		$warning_count  = $results['warning_count'] ?? 0;

		$message = sprintf(
			__( 'Security Audit Alert for %s', 'wp-security-audit-pro' ),
			home_url()
		) . "\n\n";

		$message .= __( 'An automated security audit has detected critical issues that require your attention.', 'wp-security-audit-pro' ) . "\n\n";

		$message .= sprintf(
			__( 'Security Score: %d/100', 'wp-security-audit-pro' ),
			$results['security_score'] ?? 0
		) . "\n";
		$message .= sprintf(
			__( 'Critical Issues: %d', 'wp-security-audit-pro' ),
			$critical_count
		) . "\n";
		$message .= sprintf(
			__( 'Warnings: %d', 'wp-security-audit-pro' ),
			$warning_count
		) . "\n\n";

		$message .= __( 'Issues Found:', 'wp-security-audit-pro' ) . "\n";
		$message .= str_repeat( '-', 50 ) . "\n\n";

		foreach ( $results as $section_name => $section_data ) {
			if ( ! is_array( $section_data ) || ! isset( $section_data['issues'] ) ) {
				continue;
			}

			foreach ( $section_data['issues'] ?? array() as $issue ) {
				if ( 'critical' === $issue['severity'] ) {
					$message .= '[CRITICAL] ' . $issue['title'] . "\n";
					$message .= $issue['message'] . "\n\n";
				}
			}
		}

		$message .= "\n" . __( 'Please log in to your WordPress dashboard to review the full report.', 'wp-security-audit-pro' ) . "\n";
		$message .= admin_url( 'admin.php?page=wpsap-dashboard' ) . "\n";

		return $message;
	}
}
