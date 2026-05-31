# WP Security Audit Pro

A production-ready WordPress security auditing plugin that scans WordPress installations and generates comprehensive security reports identifying vulnerabilities, misconfigurations, and security risks.

## Overview

WP Security Audit Pro is a comprehensive security auditing solution for WordPress that provides:

- **Security Dashboard** - Real-time security score and threat overview
- **Automated Scanning** - Complete security audit of your WordPress installation
- **Vulnerability Detection** - Integration with WPScan and Patchstack APIs
- **File Integrity Monitoring** - Track changes to core files, plugins, and themes
- **Malware Detection** - Scan for suspicious code patterns
- **Report Generation** - Export reports in JSON, CSV, and HTML/PDF formats
- **Scheduled Scans** - Automatic daily, weekly, or monthly security audits
- **Email Notifications** - Alert administrators of critical issues
- **Admin Interface** - Intuitive WordPress admin menu for easy access

## Features

### 1. Security Dashboard
- Overall security score (0-100)
- Critical issues count
- Warnings count
- Passed checks count
- Last scan date
- One-click security scanning
- Visual indicators with progress bars

### 2. Comprehensive Scanning

#### WordPress Core
- Current version detection
- Latest version checking
- Outdated installation alerts

#### Plugins
- Active plugin monitoring
- Inactive plugin tracking
- Outdated plugin detection
- Update availability

#### Themes
- Active theme checking
- Theme update detection
- Unused theme identification

#### Admin Accounts
- Default admin username detection
- Multiple administrator account tracking
- Privilege level audit

#### File Permissions
- WordPress core file permissions
- wp-config.php security check
- wp-content directory permissions
- Upload directory permissions
- Plugin directory permissions
- World-writable file detection

#### Security Headers
- Content-Security-Policy (CSP)
- X-Frame-Options
- X-Content-Type-Options
- Referrer-Policy
- Strict-Transport-Security
- Permissions-Policy

#### wp-config.php Audit
- WP_DEBUG status
- DISALLOW_FILE_EDIT setting
- Table prefix verification
- Security salt configuration

#### User Enumeration
- Author parameter detection
- Username discovery prevention

#### XML-RPC
- XML-RPC availability check
- Recommendations for disabling if unused

#### Directory Listing
- /wp-content/uploads/ check
- /wp-content/plugins/ check
- /wp-content/themes/ check
- Index prevention recommendations

#### Login Page
- Default wp-login.php exposure detection
- Rate limiting recommendations
- Two-factor authentication status

### 3. File Integrity Monitor
- Generate baseline hashes for WordPress core, plugins, and themes
- SHA256 hash-based file verification
- Detect modified files
- Track deleted files
- Monitor new files
- Historical comparison

### 4. Malware Signature Scanner
Scans for suspicious code patterns:
- `eval()` - Dynamic code execution
- `base64_decode()` - Encoded payloads
- `gzinflate()` - Compressed payload inflation
- `shell_exec()`, `system()`, `passthru()`, `exec()` - Shell execution
- `popen()`, `proc_open()` - Process execution
- `assert()` - Code assertions
- `create_function()` - Dynamic functions
- `curl_exec()` - Remote execution
- `include_once`, `require_once` with variables - RFI/LFI
- And more...

### 5. Vulnerability Database Integration
- **WPScan API** - Plugin and theme vulnerability detection
- **Patchstack API** - Additional vulnerability data
- Secure API key management
- Future extensibility for other databases

### 6. Report Generation
- **JSON Export** - Structured data export
- **CSV Export** - Spreadsheet-compatible format
- **HTML/PDF Export** - Printable reports
- Email report templates
- Scan history tracking (30 scans stored)

### 7. Scheduled Scans
- WordPress Cron integration
- Daily, weekly, or monthly scheduling
- Automatic results storage
- Historical scan comparison

### 8. Notifications
- Admin email alerts
- Critical issue notifications
- Customizable recipient email
- Beautiful HTML email reports

## Installation

### Prerequisites
- WordPress 5.0 or higher
- PHP 7.4 or higher
- WordPress database access

### Manual Installation

1. **Download the plugin** to your local machine or upload directly:
   ```bash
   cd wp-content/plugins/
   ```

2. **Upload files** to `wp-content/plugins/wp-security-audit-pro/`

3. **Activate** the plugin from WordPress Admin > Plugins

4. **Navigate** to Security Audit menu in WordPress admin

### Directory Structure
```
wp-security-audit-pro/
├── wp-security-audit-pro.php          # Main plugin file
├── uninstall.php                      # Uninstall script
├── README.md                          # Documentation
├── includes/
│   ├── class-security-audit.php       # Main plugin class
│   ├── class-scanner.php              # Core scanning engine
│   ├── class-malware-scanner.php      # Malware detection
│   ├── class-file-integrity.php       # File integrity monitoring
│   ├── class-report-generator.php     # Report generation
│   └── class-vulnerability-provider.php # External API integration
├── admin/
│   ├── dashboard.php                  # Dashboard page
│   ├── reports.php                    # Reports page
│   └── settings.php                   # Settings page
├── assets/
│   ├── css/
│   │   └── admin.css                  # Admin styles
│   └── js/
│       └── admin.js                   # Admin JavaScript
└── languages/
    └── wp-security-audit-pro.pot      # Translation file
```

## Usage

### Dashboard
1. Navigate to **Security Audit > Dashboard**
2. View your current security score and threat overview
3. Click **"Run Security Scan"** for an immediate audit
4. Review results in tabs: Critical Issues, Warnings, Passed

### Running Scans
- **Manual Scan**: Click "Run Security Scan" button on dashboard
- **Scheduled Scan**: Configure in Settings > Scan Frequency
  - Daily (runs once per day)
  - Weekly (runs once per week)
  - Monthly (runs once per month)

### Viewing Reports
1. Navigate to **Security Audit > Reports**
2. View scan history (last 30 scans)
3. Export latest report:
   - **JSON** - For data processing and integration
   - **CSV** - For spreadsheet analysis
   - **HTML/PDF** - For printing and archiving

### Configuration

#### Notification Settings
1. Go to **Security Audit > Settings**
2. Enter notification email address
3. Enable/disable critical issue alerts
4. Settings auto-save

#### External APIs (Optional)
To enable vulnerability scanning for plugins and themes:

1. **WPScan API**:
   - Get free API key from [WPScan.com](https://wpscan.com/api)
   - Enter in Settings > WPScan API Key
   - Enables free plugin vulnerability database

2. **Patchstack API**:
   - Register at [Patchstack.com](https://patchstack.com)
   - Get your API key
   - Enter in Settings > Patchstack API Key

#### File Integrity Monitoring
1. Go to **Settings > File Integrity Monitoring**
2. Click **"Generate File Baseline"** to create initial hashes
3. Click **"Check File Integrity"** to verify against baseline
4. Results show modified, deleted, or new files

#### Malware Scanning
1. Go to **Settings > Malware Scanner**
2. Click **"Run Malware Scan"**
3. Scans /wp-content/plugins, /wp-content/themes, /wp-content/uploads
4. Reports suspicious patterns found

## Architecture

### Design Principles
- **Object-Oriented**: Full OOP architecture with namespaces
- **PSR-4 Autoloading**: Proper class structure for scalability
- **Dependency Injection**: Where appropriate
- **Security-First**: Nonces, capability checks, sanitization
- **WordPress Standards**: Follows WordPress Coding Standards
- **Extensible**: Designed for future plugin and API integrations

### Core Classes

#### Security_Audit (Main Class)
- Plugin initialization
- Hook registration
- Admin menu creation
- AJAX handler delegation

#### Scanner
- WordPress core checking
- Plugin/theme scanning
- Admin account audit
- File permission verification
- Security header detection
- wp-config analysis
- User enumeration testing
- XML-RPC checking
- Directory listing detection
- Login page audit

#### Malware_Scanner
- Pattern-based code detection
- File recursion with depth limiting
- Large file skipping (>5MB)
- Core file exclusion
- Database storage

#### File_Integrity
- SHA256 hash generation
- Baseline creation
- File change detection
- Recursion depth limiting
- Historical tracking

#### Report_Generator
- Multi-format export (JSON, CSV, HTML)
- Email report templates
- Professional styling
- Data summarization

#### Vulnerability_Provider
- WPScan API integration
- Patchstack API integration
- Secure API key management
- Error handling
- Future extensibility

### Database Schema

#### wpsap_scan_history
```sql
id (BIGINT) - Primary key
scan_date (DATETIME) - When scan ran
score (SMALLINT) - Security score 0-100
critical (SMALLINT) - Critical issues count
warnings (SMALLINT) - Warnings count
passed (SMALLINT) - Passed checks count
scan_data (LONGTEXT) - Full JSON scan results
created_at (TIMESTAMP) - Record creation time
```

#### wpsap_file_integrity
```sql
id (BIGINT) - Primary key
file_path (VARCHAR 500) - Full file path
file_hash (VARCHAR 64) - Current SHA256 hash
file_type (VARCHAR 50) - Type (wp-core, plugins, themes)
baseline_hash (VARCHAR 64) - Original baseline hash
status (VARCHAR 50) - Status (baseline, intact, modified, deleted)
last_checked (DATETIME) - Last verification time
created_at (TIMESTAMP) - Record creation time
```

#### wpsap_malware_scan
```sql
id (BIGINT) - Primary key
file_path (VARCHAR 500) - Suspicious file path
pattern_found (TEXT) - Pattern that matched
severity (VARCHAR 50) - Severity level (critical, high, medium)
scan_date (DATETIME) - When pattern was found
created_at (TIMESTAMP) - Record creation time
```

## Security Best Practices

### Plugin Security Features
✓ All nonces verified on AJAX requests
✓ User capability checks on all admin pages
✓ Input sanitization with `sanitize_text_field()`
✓ Output escaping with `esc_html()`, `esc_attr()`, `esc_url()`
✓ Prepared SQL statements for all database queries
✓ API keys stored as WordPress options (no hardcoding)
✓ No direct file access exploitation
✓ No automatic file deletion
✓ Proper error handling and logging

### Recommendations
- Regularly review scan results
- Update WordPress core, plugins, and themes
- Use strong, unique admin passwords
- Enable two-factor authentication
- Remove unused plugins and themes
- Change default WordPress table prefix
- Disable file editing in production
- Keep WordPress and PHP updated
- Use security headers
- Monitor file changes with File Integrity Monitor

## AJAX Endpoints

### wpsap_run_scan
Initiates a complete security scan.

**Parameters**:
- `action` (string): `wpsap_run_scan`
- `nonce` (string): WordPress nonce

**Response**:
```json
{
  "success": true,
  "data": {
    "security_score": 75,
    "critical_count": 2,
    "warning_count": 5,
    "passed_count": 9,
    "wordpress_core": {...},
    "plugins": {...},
    ...
  }
}
```

### wpsap_get_scan_results
Retrieves latest scan results.

**Parameters**:
- `action` (string): `wpsap_get_scan_results`
- `nonce` (string): WordPress nonce

**Response**:
```json
{
  "success": true,
  "data": { ...full results... }
}
```

### wpsap_export_report
Exports report in specified format.

**Parameters**:
- `action` (string): `wpsap_export_report`
- `format` (string): `json|csv|pdf`
- `nonce` (string): WordPress nonce

**Response**:
```json
{
  "success": true,
  "data": {
    "format": "json",
    "filename": "security-report-2024-01-15.json",
    "content": "...",
    "mime": "application/json"
  }
}
```

### wpsap_save_settings
Saves plugin settings.

**Parameters**:
- `action` (string): `wpsap_save_settings`
- `settings` (JSON string): Settings key-value pairs
- `nonce` (string): WordPress nonce

**Response**:
```json
{
  "success": true,
  "data": "Settings saved successfully."
}
```

## Hooks and Filters

### Actions
- `wpsap_scheduled_scan` - Runs automatic scheduled scan
- `admin_menu` - Registers admin menu
- `admin_enqueue_scripts` - Loads admin assets
- `wp_ajax_wpsap_run_scan` - Handles scan AJAX
- `wp_ajax_wpsap_export_report` - Handles export AJAX

### Filters
Future versions will include filters for:
- Report generation
- Scan results processing
- Severity level determination
- Email notification content

## Troubleshooting

### Plugin Not Appearing
- Ensure WordPress version is 5.0+
- Check PHP version is 7.4+
- Verify file permissions
- Check for conflicting plugins

### Scans Timing Out
- Increase PHP max_execution_time
- Check server resources
- Try scanning during off-peak hours
- Disable other heavy plugins temporarily

### No Scan Results
- Ensure admin capabilities
- Check database permissions
- Verify WordPress Cron is active
- Review error logs

### Email Notifications Not Sending
- Verify WordPress can send email
- Check recipient email in settings
- Ensure critical issues are found
- Review server mail logs

## Performance Considerations

- Scans may take 1-5 minutes depending on installation size
- File integrity checks scan 5 directory levels maximum
- Large files (>5MB) are skipped by malware scanner
- Uses transients for temporary data caching
- Optimized database queries with proper indexing

## Future Enhancements

Planned features for future versions:
- Real-time monitoring dashboard
- Advanced malware detection (AI-based)
- Remediation suggestions
- Backup integration
- Plugin recommendation engine
- Performance optimization audits
- Database security scanning
- SSL/TLS configuration audit
- DDoS protection status
- WAF (Web Application Firewall) integration
- Custom scan templates
- API for third-party integrations

## Support and Contributions

### Contributing
Contributions are welcome! Please:
1. Follow WordPress Coding Standards
2. Add proper documentation
3. Include security considerations
4. Test thoroughly

### Reporting Issues
Report security issues responsibly:
1. Do not disclose vulnerabilities publicly
2. Email security@example.com with details
3. Include reproduction steps
4. Allow reasonable time for response

## License

This plugin is licensed under GPL-2.0+. See LICENSE file for details.

## Changelog

### Version 1.0.0 (Initial Release)
- Complete security scanning engine
- Dashboard and reporting
- File integrity monitoring
- Malware detection
- External API integration
- Scheduled scanning
- Email notifications
- Report export functionality

## Credits

Developed with security best practices in mind, following:
- [WordPress Security Best Practices](https://developer.wordpress.org/plugins/security/)
- [OWASP Security Standards](https://owasp.org/)
- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)

## Disclaimer

This plugin performs non-invasive security auditing only. It does not:
- Attempt to exploit vulnerabilities
- Modify WordPress core files without permission
- Delete any files automatically
- Access sensitive data beyond security context
- Interfere with site functionality

Always test on a staging environment first and maintain regular backups.

---

**Version**: 1.0.0  
**Requires**: WordPress 5.0+, PHP 7.4+  
**License**: GPL-2.0+  
**Author**: Security Team
