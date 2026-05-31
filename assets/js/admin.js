/**
 * WP Security Audit Pro Admin Scripts
 */

(function($) {
	'use strict';

	const WPSAPAdmin = {
		/**
		 * Initialize admin scripts
		 */
		init: function() {
			this.bindEvents();
		},

		/**
		 * Bind event listeners
		 */
		bindEvents: function() {
			// Tab switching
			$(document).on('click', '.wpsap-tab-button', this.switchTab);

			// Scan button
			$(document).on('click', '#wpsap-scan-button', this.runScan);

			// Export buttons
			$(document).on('click', '#wpsap-export-json', () => this.exportReport('json'));
			$(document).on('click', '#wpsap-export-csv', () => this.exportReport('csv'));
			$(document).on('click', '#wpsap-export-pdf', () => this.exportReport('pdf'));

			// Settings form
			$(document).on('submit', '#wpsap-settings-form', this.saveSettings);
		},

		/**
		 * Switch tabs
		 */
		switchTab: function(e) {
			e.preventDefault();
			const tabId = $(this).data('tab');
			
			$('.wpsap-tab-button').removeClass('active');
			$(this).addClass('active');
			
			$('.wpsap-tab-content').hide();
			$('#tab-' + tabId).fadeIn();
		},

		/**
		 * Run security scan
		 */
		runScan: function() {
			const $button = $(this);
			const $progress = $('#wpsap-scan-progress');

			$button.prop('disabled', true);
			$progress.show();

			$.ajax({
				url: wpsapData.ajaxUrl,
				method: 'POST',
				data: {
					action: 'wpsap_run_scan',
					nonce: wpsapData.nonce
				},
				success: function(response) {
					if (response.success) {
						WPSAPAdmin.showSuccess('Scan completed successfully');
						setTimeout(() => {
							location.reload();
						}, 2000);
					} else {
						WPSAPAdmin.showError('Scan failed: ' + response.data);
						$button.prop('disabled', false);
						$progress.hide();
					}
				},
				error: function(xhr, status, error) {
					WPSAPAdmin.showError('Scan error: ' + error);
					$button.prop('disabled', false);
					$progress.hide();
				}
			});
		},

		/**
		 * Export report
		 */
		exportReport: function(format) {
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
						const data = response.data;
						const blob = new Blob([data.content], { type: data.mime });
						const url = window.URL.createObjectURL(blob);
						const a = document.createElement('a');
						a.href = url;
						a.download = data.filename;
						document.body.appendChild(a);
						a.click();
						window.URL.revokeObjectURL(url);
						a.remove();
						
						WPSAPAdmin.showSuccess('Report exported successfully');
					} else {
						WPSAPAdmin.showError('Export failed');
					}
				},
				error: function(xhr, status, error) {
					WPSAPAdmin.showError('Export error: ' + error);
				}
			});
		},

		/**
		 * Save settings
		 */
		saveSettings: function(e) {
			// Allow default form submission or implement AJAX
		},

		/**
		 * Show success message
		 */
		showSuccess: function(message) {
			const notice = $('<div class="notice notice-success is-dismissible">' +
				'<p>' + message + '</p>' +
				'<button type="button" class="notice-dismiss">' +
				'<span class="screen-reader-text">Dismiss this notice.</span>' +
				'</button>' +
				'</div>');
			
			$('.wpsap-header').after(notice);
			
			setTimeout(() => {
				notice.fadeOut(() => notice.remove());
			}, 5000);
		},

		/**
		 * Show error message
		 */
		showError: function(message) {
			const notice = $('<div class="notice notice-error is-dismissible">' +
				'<p>' + message + '</p>' +
				'<button type="button" class="notice-dismiss">' +
				'<span class="screen-reader-text">Dismiss this notice.</span>' +
				'</button>' +
				'</div>');
			
			$('.wpsap-header').after(notice);
			
			setTimeout(() => {
				notice.fadeOut(() => notice.remove());
			}, 5000);
		},

		/**
		 * Format bytes for display
		 */
		formatBytes: function(bytes, decimals = 2) {
			if (bytes === 0) return '0 Bytes';

			const k = 1024;
			const dm = decimals < 0 ? 0 : decimals;
			const sizes = ['Bytes', 'KB', 'MB', 'GB'];
			const i = Math.floor(Math.log(bytes) / Math.log(k));

			return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
		}
	};

	// Initialize when DOM is ready
	$(document).ready(function() {
		WPSAPAdmin.init();
	});

})(jQuery);
