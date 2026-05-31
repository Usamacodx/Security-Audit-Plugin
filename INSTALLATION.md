# WP Security Audit Pro - Installation & Activation Checklist

## Pre-Installation Checklist

- [ ] WordPress 5.0 or higher installed
- [ ] PHP 7.4 or higher
- [ ] Database access configured
- [ ] Admin user access available
- [ ] File system write permissions
- [ ] Backup of WordPress installation (recommended)

## Installation Steps

### Step 1: Upload Plugin Files
```bash
# Option A: Manual Upload
1. Download wp-security-audit-pro.zip
2. Extract to wp-content/plugins/
3. Folder should be: wp-content/plugins/wp-security-audit-pro/

# Option B: WP-CLI
wp plugin install wp-security-audit-pro
```

Expected directory structure:
```
wp-content/plugins/wp-security-audit-pro/
├── wp-security-audit-pro.php
├── includes/
├── admin/
├── assets/
├── uninstall.php
└── README.md
```

### Step 2: Activate Plugin
```
WordPress Admin > Plugins > WP Security Audit Pro > Activate
```

Or via WP-CLI:
```bash
wp plugin activate wp-security-audit-pro
```

### Step 3: Verify Installation
- [ ] "Security Audit" menu appears in WordPress admin
- [ ] Dashboard page loads without errors
- [ ] No PHP errors in debug.log
- [ ] Database tables created (check wp-options for wpsap_* entries)

### Step 4: Initial Configuration
1. Navigate to: WordPress Admin > Security Audit > Settings
2. Configure:
   - [ ] Scan frequency (daily/weekly/monthly)
   - [ ] Notification email address
   - [ ] Enable/disable critical alerts
   - [ ] (Optional) Add WPScan API key
   - [ ] (Optional) Add Patchstack API key
3. Click "Save Settings"

### Step 5: First Security Scan
1. Go to: Security Audit > Dashboard
2. Click "Run Security Scan" button
3. Wait for scan to complete (1-5 minutes)
4. Review scan results

### Step 6: Set Up File Integrity Monitoring (Recommended)
1. Go to: Security Audit > Settings
2. Under "File Integrity Monitoring", click "Generate File Baseline"
3. Wait for baseline to complete
4. Future scans will track changes against this baseline

## Post-Installation Verification

### Database Check
```sql
-- Verify tables created
SHOW TABLES LIKE 'wp_wpsap%';

-- Should show:
-- wp_wpsap_scan_history
-- wp_wpsap_file_integrity
-- wp_wpsap_malware_scan
```

### Options Check
```sql
-- Verify options created
SELECT * FROM wp_options WHERE option_name LIKE 'wpsap%';

-- Should include:
-- wpsap_scan_frequency
-- wpsap_notify_email
-- wpsap_notify_critical
-- wpsap_last_scan_date
```

### File Permissions
```bash
# Check plugin directory is readable
ls -la /wp-content/plugins/wp-security-audit-pro/

# Should show:
# rwxr-xr-x (755 for directories)
# rw-r--r-- (644 for files)
```

## Features Activation Checklist

### Core Dashboard
- [ ] Dashboard page loads
- [ ] Security score displays
- [ ] Issue counters show correct values
- [ ] Progress bars visible
- [ ] "Run Scan" button works
- [ ] Last scan date displays

### Scanning Engine
- [ ] WordPress core check works
- [ ] Plugin scan completes
- [ ] Theme scan completes
- [ ] Admin account audit runs
- [ ] File permission check runs
- [ ] Security header check runs
- [ ] wp-config audit completes
- [ ] User enumeration check runs
- [ ] XML-RPC check runs
- [ ] Directory listing check runs
- [ ] Login page check runs

### Reports
- [ ] Reports page loads
- [ ] Scan history displays
- [ ] JSON export works
- [ ] CSV export works
- [ ] HTML export works
- [ ] Export buttons visible
- [ ] File downloads correctly

### Settings
- [ ] Settings page loads
- [ ] Frequency options visible
- [ ] Email field editable
- [ ] Notification checkbox works
- [ ] Save settings button works
- [ ] API key fields visible
- [ ] File integrity buttons visible
- [ ] Malware scan button visible

### Notifications
- [ ] Email address configured
- [ ] Notifications enabled
- [ ] Test email sends (if triggered by critical issue)

## Troubleshooting Installation

### Issue: Plugin Not Appearing in Menu
**Solution:**
```php
// 1. Check activation
wp plugin list | grep wp-security-audit-pro

// 2. Check permissions
chmod -R 755 /wp-content/plugins/wp-security-audit-pro/

// 3. Verify PHP errors
tail -f /path/to/debug.log

// 4. Check user role
// Ensure user has 'manage_options' capability
```

### Issue: Database Tables Not Created
**Solution:**
```sql
-- Manually check if tables exist
SHOW TABLES LIKE 'wp_wpsap%';

-- If missing, deactivate and reactivate plugin
wp plugin deactivate wp-security-audit-pro
wp plugin activate wp-security-audit-pro
```

### Issue: Scan Timeout
**Solution:**
```php
// In wp-config.php, increase timeout
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '512M');

// Increase PHP timeout
set_time_limit(300);
```

### Issue: Missing Dependencies
**Solution:**
```bash
# Verify PHP extensions
php -m | grep -i json   # Should be installed
php -m | grep -i hash   # Should be installed
php -m | grep -i spl    # Should be installed
```

## Configuration Reference

### Default Options
```php
'wpsap_scan_frequency' => 'weekly'              // daily, weekly, monthly
'wpsap_notify_email' => get_option('admin_email')
'wpsap_notify_critical' => 1                    // 1 = enabled, 0 = disabled
'wpsap_wpscan_api_key' => ''                    // Empty if not configured
'wpsap_patchstack_api_key' => ''                // Empty if not configured
```

### Database Table Details
```
wpsap_scan_history
  - Stores up to 30 recent scans
  - Indexed by scan_date
  - Contains JSON scan data

wpsap_file_integrity
  - Stores file hashes
  - Indexed by file_path
  - Tracks baseline and current hashes

wpsap_malware_scan
  - Stores malware findings
  - Indexed by scan_date
  - Records pattern matches
```

## Security Configuration

### Recommended Settings
```
1. Scan Frequency: Weekly
2. Email Notifications: Enabled
3. Recipient Email: Primary admin email
4. API Keys: Configured (if using external databases)
5. File Integrity: Baseline generated
6. Malware Scanning: Enabled
```

### Optional Enhancements
```
1. Add WPScan API key for expanded plugin database
2. Add Patchstack API key for additional vulnerability data
3. Set up email notifications for off-hours alerting
4. Generate file baseline for integrity monitoring
5. Run initial malware scan
```

## Maintenance Checklist

### Weekly
- [ ] Review security score
- [ ] Check for critical issues
- [ ] Update plugins/themes if needed

### Monthly
- [ ] Export and archive security report
- [ ] Review full scan results
- [ ] Update WordPress core if available
- [ ] Verify email notifications are working

### Quarterly
- [ ] Update PHP version if available
- [ ] Review and update security headers
- [ ] Audit admin accounts
- [ ] Regenerate file integrity baseline

### Annually
- [ ] Major version updates
- [ ] Security audit
- [ ] Performance review
- [ ] Update documentation

## Uninstallation

If you need to remove the plugin:

### Option 1: WordPress Admin
```
1. WordPress Admin > Plugins
2. Find "WP Security Audit Pro"
3. Click "Delete"
4. Choose "Delete all plugin data and options"
5. Confirm deletion
```

### Option 2: WP-CLI
```bash
wp plugin delete wp-security-audit-pro
```

### What Gets Removed
- All database tables (wp_wpsap_*)
- All plugin options (wpsap_*)
- Scheduled cron events
- Admin menu entries
- All plugin files

### Data Preservation
To keep data before deletion:
```sql
-- Export scan history
SELECT * FROM wp_wpsap_scan_history INTO OUTFILE '/path/to/scan_history.csv';

-- Export file integrity data
SELECT * FROM wp_wpsap_file_integrity INTO OUTFILE '/path/to/file_integrity.csv';

-- Export malware scans
SELECT * FROM wp_wpsap_malware_scan INTO OUTFILE '/path/to/malware_scans.csv';
```

## Support Resources

### Documentation
- README.md - Full feature documentation
- SECURITY.md - Security implementation details
- DEVELOPMENT.md - Developer guide
- CHANGELOG.md - Version history
- PROJECT_SUMMARY.md - Project overview

### Getting Help
1. Check documentation files
2. Review error logs (wp-content/debug.log)
3. Check WordPress admin notices
4. Visit WordPress.org plugin forums
5. Contact development team

## Next Steps After Installation

1. **Run Initial Scan**
   - Dashboard > Run Security Scan
   - Review results

2. **Configure Settings**
   - Set scan frequency
   - Add notification email
   - Configure API keys (optional)

3. **Generate Baselines**
   - Settings > Generate File Baseline
   - Settings > Run Malware Scan

4. **Set Up Monitoring**
   - Enable notifications
   - Schedule regular reviews
   - Export reports for archives

5. **Act on Findings**
   - Review critical issues
   - Address warnings
   - Implement recommendations

## Activation Success Indicators

✓ Plugin appears in WordPress admin menu
✓ Dashboard page loads without errors
✓ Database tables created successfully
✓ Settings save and persist
✓ Scan completes without errors
✓ Reports generate correctly
✓ Email notifications send (if configured)
✓ File integrity baseline generates (if requested)
✓ Malware scanner completes (if run)

## Ready to Use

Once all checklist items are complete, your installation is ready for production use!

---

**Installation Version**: 1.0.0
**Last Updated**: 2024
**Status**: Ready for Production
