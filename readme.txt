=== Debug Log Lab ===
Contributors:      rahuliprajapati
Tags:              debug, logging, developer tools, log viewer, error log
Requires at least: 5.9
Tested up to:      6.9
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

A developer debugging tool to create named log files, write structured entries, and view them in a beautiful admin log viewer.

== Description ==

**Debug Log Lab** gives WordPress developers a structured, visual way to write and read custom debug logs — directly from the WordPress admin panel.

Instead of cluttering `debug.log` with everything, you create separate named log files for each concern: `payment.log`, `api.log`, `woocommerce.log`, and so on. Each file gets its own tab in the viewer. You control the colors, font size, and layout.

= Key Features =

* **Named Log Files** — Create unlimited custom log files from the admin UI. Each file gets its own tab.
* **4 Log Levels** — `INFO`, `WARNING`, `ERROR`, `DEBUG` — each color-coded in the viewer.
* **Structured Context** — Attach any array or key-value data alongside your log message. Displayed as a collapsible, syntax-highlighted JSON block.
* **Array & Object Dumps** — Pass any PHP array or object directly as the message. Automatically serialised to JSON and displayed in an expandable tree with a top-level key summary.
* **Log Viewer** — Dark-themed, terminal-style viewer with per-log tabs, search/filter, refresh, download, and clear.
* **Drag & Drop Tab Order** — Reorder log tabs by dragging in the Configuration page.
* **Active / Inactive Toggle** — Pause logging to any file without deleting it. `dll_debug()` calls are silently skipped for inactive logs.
* **Secure File Download** — Download any log file through a nonce-protected admin endpoint.
* **Display Customisation** — Choose background color, text color, hover color, font size, panel height, and width. Live preview included.
* **Generate Sample Logs** — Dedicated page to populate demo log files with realistic entries (info, warning, error, debug, and array dumps) for testing.
* **Developer Resources** — Built-in documentation page with copy-paste code examples covering common integration patterns.
* **Conditional Asset Loading** — CSS and JS are only loaded on Debug Log Lab's own admin pages.
* **Translation Ready** — All strings use `esc_html__()` with the `debug-log-lab` text domain.
* **WordPress.org Compliant** — Follows WordPress coding standards, sanitises all inputs, escapes all outputs, and uses nonces on every action.

= Quick Start =

**1. Write a log entry from anywhere in PHP:**

`dll_info( 'my-plugin', 'User registered successfully', [ 'user_id' => 42 ] );`

**2. Open the Log Viewer** in your WordPress admin sidebar under **Debug Log Lab**.

**3. Switch tabs** to see each log file. Use Search, Refresh, Download, or Clear from the toolbar.

= Helper Functions =

`dll_info( $log_name, $message, $context = [] )`
`dll_warning( $log_name, $message, $context = [] )`
`dll_error( $log_name, $message, $context = [] )`
`dll_debug( $log_name, $message, $context = [] )`
`dll_log( $log_name, $message, $level = 'info', $context = [] )`

All functions create the log file automatically if it does not exist.

= Logging Arrays & Objects =

Pass any array or object as the `$message` — it is automatically serialised to JSON and displayed in the viewer as an expandable block with syntax highlighting:

`$cart = WC()->cart->get_cart();`
`dll_debug( 'woocommerce', $cart );`

`$user = wp_get_current_user();`
`dll_debug( 'auth', $user->data );`

= Common Integration Patterns =

**Log a WP hook:**
`add_action( 'wp_login', function( $login, $user ) {`
`    dll_info( 'auth', 'Login: ' . $login, [ 'id' => $user->ID ] );`
`}, 10, 2 );`

**Log a remote API call:**
`$response = wp_remote_get( $url );`
`if ( is_wp_error( $response ) ) {`
`    dll_error( 'api', $response->get_error_message(), [ 'url' => $url ] );`
`} else {`
`    dll_info( 'api', 'Success', [ 'status' => wp_remote_retrieve_response_code( $response ) ] );`
`}`

**Log WooCommerce order events:**
`add_action( 'woocommerce_payment_complete', function( $order_id ) {`
`    dll_info( 'woocommerce', 'Payment complete', [ 'order_id' => $order_id ] );`
`} );`

**Time an expensive operation:**
`$start = microtime( true );`
`$result = heavy_import();`
`dll_info( 'import', 'Finished', [ 'elapsed_ms' => round( ( microtime(true) - $start ) * 1000, 2 ) ] );`

= Log File Storage =

Custom log files are stored in `wp-content/debug-log-lab/`. The directory is protected by an `.htaccess` file that blocks direct HTTP access. The standard WordPress `debug.log` is also viewable (but not deletable) as a built-in tab.

= Security =

* All AJAX handlers verify a nonce and require `manage_options` capability.
* All inputs are sanitised (`sanitize_text_field`, `absint`, `sanitize_hex_color`).
* All outputs are escaped (`esc_html`, `esc_attr`, `esc_url`).
* Log file downloads go through a nonce-protected `admin_init` handler — not a public URL.
* The log directory is protected against direct browser access via `.htaccess`.

== Installation ==

1. Upload the `debug-log-lab` folder to the `/wp-content/plugins/` directory, **or** install directly from the WordPress plugin repository via **Plugins → Add New**.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Navigate to **Debug Log Lab** in the admin sidebar.
4. Start logging with `dll_info()`, `dll_warning()`, `dll_error()`, or `dll_debug()` from your theme or plugin code.

== Frequently Asked Questions ==

= Do I need to create the log file manually? =

No. Calling any `dll_*()` function with a new log name automatically creates the file and registers it in the database.

= Where are log files stored? =

In `wp-content/debug-log-lab/`. Each file is named `<log-name>.log`. The directory is protected from direct browser access.

= Is the WordPress debug.log supported? =

Yes. The `debug` log is pre-registered and appears as the first tab. It reads from the standard `wp-content/debug.log` file. It cannot be deleted through the plugin interface.

= Can I disable logging for a specific log file? =

Yes. Go to **Configuration → Tab Management** and toggle the log to **Inactive**. All `dll_*()` calls targeting that log will be silently skipped until it is re-activated.

= Does this plugin slow down my site? =

No. Assets load only on the plugin's own admin pages. On the frontend and on unrelated admin pages, no CSS or JavaScript is loaded. Log writes use `file_put_contents` with `FILE_APPEND`, which is a single fast I/O operation.

= Is it safe to use in production? =

Yes — with care. Disable `dll_debug()` logs in production by toggling those logs Inactive in Configuration. Avoid logging passwords, full credit card numbers, or other sensitive PII.

= Can I log from inside a Composer package or mu-plugin? =

Yes, as long as the plugin is loaded before your code calls `dll_*()`. Using `plugins_loaded` priority 5 or later is safest.

= What PHP version is required? =

PHP 7.4 or higher. PHP 8.x is fully supported.

= Is this plugin translation-ready? =

Yes. All UI strings use `esc_html__( '...', 'debug-log-lab' )`. A `.pot` template file can be generated from the source with WP-CLI: `wp i18n make-pot . languages/debug-log-lab.pot`.

== Screenshots ==

1. **Log Viewer** — Dark-themed tabbed viewer with per-level color-coded badges, collapsible context blocks, and a search toolbar.
2. **Array / Object Dump** — Large PHP arrays and objects displayed as an expandable, syntax-highlighted JSON tree with a top-level key summary.
3. **Configuration** — Color pickers, font size, panel height/width controls, live preview, and drag-and-drop tab management.
4. **Generate Sample Logs** — One-click sample data generation for four demo log files.
5. **Developer Resources** — Built-in documentation with copy-paste PHP code examples.

== Changelog ==

= 1.0.0 =
* Initial public release.
* Named log files with automatic creation.
* Log Viewer with tabbed interface, search, refresh, download, and clear.
* Four log levels: INFO, WARNING, ERROR, DEBUG.
* Structured JSON context blocks (collapsible, syntax-highlighted).
* Array and object dump rendering with expandable full-tree view.
* Configuration page: background, text, hover colors; font size; panel height/width.
* Tab management: drag-and-drop ordering, active/inactive toggle.
* Generate Sample Logs page.
* Developer Resources page with PHP code examples.
* Conditional asset loading (CSS/JS only on plugin pages).
* Nonce-protected AJAX and secure log file download.
* WordPress.org coding standards compliant.
* Translation-ready with `debug-log-lab` text domain.

== Upgrade Notice ==

= 1.0.0 =
Initial release. No upgrade steps required.
