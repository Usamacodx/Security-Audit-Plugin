# WP Security Audit Pro - Developer Guide

## Development Environment Setup

### Prerequisites
- PHP 7.4+
- WordPress 5.0+
- MySQL/MariaDB
- Composer (optional)
- Git

### Local Development Setup

1. **Clone the repository** (or extract ZIP):
```bash
cd wp-content/plugins/
git clone https://github.com/your-repo/wp-security-audit-pro.git
# or unzip downloaded file
```

2. **Install plugin**:
```bash
# Activate in WordPress admin or via WP-CLI
wp plugin activate wp-security-audit-pro
```

3. **Enable debugging** (optional, for development):
```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

## Architecture Overview

### Plugin Flow

```
Plugin Activation
    ↓
Create Database Tables
    ↓
Register Hooks & Filters
    ↓
Initialize Main Classes
    ↓
Add Admin Menu
    ↓
AJAX Handlers Ready
```

### Class Hierarchy

```
Security_Audit (Main)
├── Scanner (Core scanning logic)
├── Malware_Scanner (Pattern detection)
├── File_Integrity (Hash-based monitoring)
├── Report_Generator (Export/formatting)
└── Vulnerability_Provider (External APIs)
```

## Code Structure

### Namespaces
All classes use the `WP_Security_Audit_Pro` namespace for organization and to prevent conflicts.

```php
namespace WP_Security_Audit_Pro;

class Scanner { ... }
```

### File Organization
- **Main plugin**: `wp-security-audit-pro.php` - Bootstrap and initialization
- **Core logic**: `includes/class-*.php` - Main functionality classes
- **Admin UI**: `admin/*.php` - Page rendering
- **Frontend**: `assets/css/*.css`, `assets/js/*.js` - Styles and scripts

## Adding New Features

### Adding a New Scanner

1. **Create new class** in `includes/class-new-scanner.php`:
```php
namespace WP_Security_Audit_Pro;

class New_Scanner {
    public function scan() {
        return array(
            'status' => 'passed|warning|critical',
            'issues' => array(...),
        );
    }
}
```

2. **Integrate with main scanner**:
```php
// In class-scanner.php run_scan()
'new_check' => $this->check_new_feature(),
```

3. **Update dashboard** to display results

### Adding New Export Format

1. **Update Report_Generator**:
```php
public function generate_export( $results, $format = 'json' ) {
    switch ( $format ) {
        case 'new_format':
            return $this->generate_new_format_export( $results );
        // ...
    }
}

private function generate_new_format_export( $results ) {
    // Implementation
}
```

2. **Add UI button** in `admin/reports.php`

3. **Register AJAX handler** if needed

### Adding New Admin Page

1. **Create page template** in `admin/new-page.php`
2. **Register in Security_Audit class**:
```php
add_submenu_page(
    'wpsap-dashboard',
    __( 'Page Title', 'wp-security-audit-pro' ),
    __( 'Menu Title', 'wp-security-audit-pro' ),
    'manage_options',
    'wpsap-new-page',
    array( $this, 'render_new_page' )
);
```

3. **Add render method**:
```php
public function render_new_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Unauthorized.', 'wp-security-audit-pro' ) );
    }
    include WPSAP_PLUGIN_DIR . 'admin/new-page.php';
}
```

## Security Best Practices

### Always Remember:
1. **Nonces**: Verify on AJAX and form submissions
```php
if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'wpsap_nonce' ) ) {
    wp_send_json_error( __( 'Security check failed.', 'wp-security-audit-pro' ) );
}
```

2. **Capability Checks**: Verify user permissions
```php
if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( esc_html__( 'Insufficient permissions.', 'wp-security-audit-pro' ) );
}
```

3. **Sanitization**: Clean user input
```php
$sanitized = sanitize_text_field( wp_unslash( $_POST['input'] ) );
```

4. **Escaping**: Escape output
```php
echo esc_html( $user_data );
echo esc_url( $url );
echo esc_attr( $attribute );
```

5. **Prepared Statements**: Use for database queries
```php
$wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}table WHERE id = %d",
    $id
);
```

## Database Interactions

### Creating Tables
```php
$wpdb->query( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}table_name (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    data TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)" );
```

### Querying Data
```php
$results = $wpdb->get_results( $query );
$row = $wpdb->get_row( $query );
$value = $wpdb->get_var( $query );
```

### Inserting Data
```php
$wpdb->insert(
    $wpdb->prefix . 'table_name',
    array(
        'column1' => $value1,
        'column2' => $value2,
    ),
    array( '%s', '%d' )
);
```

### Updating Data
```php
$wpdb->update(
    $wpdb->prefix . 'table_name',
    array( 'column1' => $new_value ),
    array( 'id' => $id ),
    array( '%s' ),
    array( '%d' )
);
```

## Testing

### Manual Testing Checklist

```
Dashboard:
☐ Security score displays correctly
☐ Scan button works
☐ Progress indicator shows
☐ Results populate after scan
☐ Tabs switch content

Reports:
☐ Export JSON works
☐ Export CSV works
☐ Export HTML works
☐ Scan history displays
☐ Pagination works (if implemented)

Settings:
☐ Settings save correctly
☐ API keys store securely
☐ Email notifications send
☐ Scan frequency changes cron schedule
☐ File integrity generates baseline
☐ Malware scan completes

Security:
☐ Nonces verify correctly
☐ Capability checks work
☐ SQL injection prevention
☐ XSS protection in output
☐ CSRF protection active
```

### Automated Testing
Future versions should include:
- PHPUnit tests for core classes
- Integration tests for AJAX handlers
- Security scanning tests
- Database query tests

## Code Style

### WordPress Coding Standards
Follow [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/):

1. **Indentation**: Use tabs (1 tab = 4 spaces)
2. **Naming Conventions**:
   - Classes: `Class_Name`
   - Functions: `function_name()`
   - Variables: `$variable_name`
   - Constants: `CONSTANT_NAME`
3. **Braces**: Open on same line
```php
if ( condition ) {
    // code
}
```

4. **Line Length**: Keep under 100 characters where practical
5. **Spacing**: Add spaces around operators

### PHPDoc Standards
```php
/**
 * Brief function description.
 *
 * Longer description if needed.
 *
 * @param string $param1 Description.
 * @param int    $param2 Description.
 * @return array Result description.
 */
public function function_name( $param1, $param2 ) {
    // ...
}
```

## Performance Optimization

### Database
- Use indexes on frequently queried columns
- Limit query results with LIMIT clause
- Use prepared statements to prevent query rebuilding
- Cache repeated queries with transients

### File System
- Limit directory scanning depth (currently 10 levels)
- Skip large files to prevent memory issues
- Use `is_readable()` checks before file operations

### JavaScript
- Minify and combine CSS/JS files
- Use conditional loading for admin only
- Load scripts in footer where possible
- Cache AJAX responses with transients

## Debugging

### Enable Debug Mode
```php
// In wp-config.php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

// Logs to wp-content/debug.log
```

### Debug with WordPress Functions
```php
error_log( print_r( $variable, true ) );
wp_die( var_dump( $variable ) );
```

### AJAX Debugging
```javascript
$.ajax({
    // ... options
    success: function(response) {
        console.log('Response:', response);
    },
    error: function(xhr, status, error) {
        console.error('Error:', error);
        console.log('XHR:', xhr);
    }
});
```

## Internationalization (i18n)

### Text Domains
Always use the text domain: `wp-security-audit-pro`

```php
__( 'Text to translate', 'wp-security-audit-pro' )
_e( 'Text to echo', 'wp-security-audit-pro' )
esc_html__( 'Safe HTML text', 'wp-security-audit-pro' )
```

### Generating Translation File
```bash
wp i18n make-pot . languages/wp-security-audit-pro.pot --slug=wp-security-audit-pro
```

## Documentation

### Updating Documentation
1. Update README.md for user-facing changes
2. Update this file for developer changes
3. Add PHPDoc to all new classes/methods
4. Update CHANGELOG.md with version info

## Release Process

### Preparing Release
1. Update version in plugin header
2. Update CHANGELOG.md
3. Update README.md with new features
4. Test on WordPress.org (if publishing)
5. Create Git tag: `v1.0.0`
6. Create release on GitHub/distribution platform

### Version Numbering
Uses semantic versioning: `MAJOR.MINOR.PATCH`
- MAJOR: Breaking changes
- MINOR: New features
- PATCH: Bug fixes

## Contributing

### Before Submitting PR
1. Follow WordPress Coding Standards
2. Add PHPDoc to new functions
3. Test on multiple WordPress versions
4. Verify no PHP errors/warnings
5. Update documentation
6. Test security practices

### PR Process
1. Fork repository
2. Create feature branch: `feature/description`
3. Make changes with clear commits
4. Push to your fork
5. Create PR with description
6. Address review feedback
7. Merge when approved

## Troubleshooting Development

### Common Issues

**Plugin not loading:**
- Check PHP syntax: `php -l file.php`
- Verify file permissions
- Check WordPress error logs
- Ensure class namespaces match

**AJAX not working:**
- Verify nonce is correct
- Check action name matches handler
- Review browser console for errors
- Verify capabilities

**Database errors:**
- Check table names with prefix
- Verify SQL syntax
- Use `$wpdb->print_error()` to debug
- Check database permissions

**Performance issues:**
- Check query optimization
- Verify index usage
- Profile with Query Monitor plugin
- Reduce recursion depth

## Resources

- [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [WordPress Security Best Practices](https://developer.wordpress.org/plugins/security/)
- [OWASP Security Guidelines](https://owasp.org/)
- [MySQL Performance](https://dev.mysql.com/doc/refman/8.0/)

## Support

For development questions or issues:
1. Check existing issues/PRs
2. Review documentation
3. Ask in WordPress.org forums
4. Contact development team

---

**Last Updated**: 2024  
**Maintainer**: Security Team
