# Debug Log Lab

**Plugin URI:** https://profiles.wordpress.org/rahuliprajapati/
**Version:** 1.0.3
**License:** GPL v2 or later

A powerful developer debugging tool that lets you create custom named log files and view them directly in the WordPress admin.

---

## Features

- Create unlimited named log files from the admin UI
- View, search, and clear logs in a dark-themed viewer
- Drag-and-drop tab reordering
- Per-log active/inactive toggle
- Secure log file download
- Fully translatable (i18n-ready)
- Conditional asset loading (CSS/JS only on plugin pages)
- WordPress.org coding standards compliant

---

## Usage

Use the global helper functions anywhere in your theme or plugins:

```php
dll_info( 'my-plugin', 'User registered', [ 'user_id' => 42 ] );
dll_warning( 'my-plugin', 'Rate limit approaching' );
dll_error( 'my-plugin', 'Payment failed', [ 'order_id' => 100 ] );
dll_debug( 'my-plugin', 'Loaded heavy object', $object );
```

---

## Directory Structure

```
debug-log-lab/
├── assets/
│   ├── css/admin.css
│   └── js/admin.js
├── includes/
│   ├── class-debug-log-lab.php   — Main bootstrap class
│   ├── class-dll-activator.php   — Activation hook handler
│   ├── class-dll-admin.php       — Admin menus, assets, download
│   ├── class-dll-ajax.php        — All AJAX request handlers
│   ├── class-dll-database.php    — Database query abstraction
│   ├── class-dll-logger.php      — Log file reading & sample generation
│   └── functions.php             — Global helper functions
├── languages/
├── admin/
│   ├── admin-page.php            — Log Viewer
│   ├── generate-page.php         — Generate Sample Logs
│   ├── resources-page.php        — Developer Resources
│   └── settings-page.php         — Configuration
└── debug-log-lab.php             — Plugin bootstrap (constants + requires)
```

---

## Changelog

### 1.0.3
- Modular code structure: logic split into `includes/` classes
- Fixed database table not being created on activation
- Fixed log directory not being created on activation
- Added dedicated "Generate Sample Logs" admin page
- Improved "Developer Resources" page with full code examples
- Conditional asset loading (only on plugin pages)
- All strings wrapped with `esc_html__()`
- Full input sanitisation and output escaping
- WordPress.org plugin repository compliance
- Updated plugin/author URIs

### 1.0.2
- Initial public release
