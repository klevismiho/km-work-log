<?php
/**
 * Plugin Name:       KM Work Log
 * Plugin URI:        https://klevismiho.com
 * Description:       A personal work log to track daily work entries and projects.
 * Version:           1.0.0
 * Author:            Klevis Miho
 * Author URI:        https://klevismiho.com
 * Text Domain:       km-work-log
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      8.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'KM_WORK_LOG_VERSION', '1.0.0' );
define( 'KM_WORK_LOG_FILE',    __FILE__ );
define( 'KM_WORK_LOG_PATH',    plugin_dir_path( __FILE__ ) );
define( 'KM_WORK_LOG_URL',     plugin_dir_url( __FILE__ ) );

spl_autoload_register( function ( string $class ): void {
    $prefix   = 'KM\\WorkLog\\';
    $base_dir = KM_WORK_LOG_PATH . 'includes/';

    if ( strncmp( $prefix, $class, strlen( $prefix ) ) !== 0 ) {
        return;
    }

    $relative_class = substr( $class, strlen( $prefix ) );
    $file           = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

    if ( file_exists( $file ) ) {
        require $file;
    }
} );

register_activation_hook( KM_WORK_LOG_FILE, [ 'KM\\WorkLog\\Activator', 'activate' ] );

add_action( 'plugins_loaded', [ 'KM\\WorkLog\\Plugin', 'boot' ] );