<?php
/**
 * Plugin Name: Debug Log Lab
 * Plugin URI:  https://wordpress.org/plugins/debug-log-lab
 * Description: A powerful developer debugging tool that allows you to create custom named log files and view them directly in WordPress admin.
 * Version:     1.0.0
 * Author:      Rahul Prajapati
 * Author URI:  https://profiles.wordpress.org/rahuliprajapati/
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: debug-log-lab
 * Domain Path: /languages
 *
 * @package Debug_Log_Lab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin constants.
define( 'DLL_VERSION',         '1.0.0' );
define( 'DLL_PLUGIN_FILE',     __FILE__ );
define( 'DLL_PLUGIN_DIR',      plugin_dir_path( __FILE__ ) );
define( 'DLL_PLUGIN_URL',      plugin_dir_url( __FILE__ ) );
define( 'DLL_LOG_DIR',         WP_CONTENT_DIR . '/debug-log-lab/' );
define( 'DLL_SETTINGS_OPTION', 'dll_settings' );
define( 'DLL_DB_VERSION',      '1.0.0' );

// Load includes.
require_once DLL_PLUGIN_DIR . 'includes/functions.php';
require_once DLL_PLUGIN_DIR . 'includes/class-dll-activator.php';
require_once DLL_PLUGIN_DIR . 'includes/class-dll-database.php';
require_once DLL_PLUGIN_DIR . 'includes/class-dll-logger.php';
require_once DLL_PLUGIN_DIR . 'includes/class-dll-ajax.php';
require_once DLL_PLUGIN_DIR . 'includes/class-dll-admin.php';
require_once DLL_PLUGIN_DIR . 'includes/class-debug-log-lab.php';

// Activation / deactivation hooks.
register_activation_hook( __FILE__,   array( 'DLL_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'DLL_Activator', 'deactivate' ) );

// Boot the plugin after all plugins are loaded.
add_action( 'plugins_loaded', array( 'Debug_Log_Lab', 'get_instance' ) );