<?php
/**
 * Plugin Name: Content Meta Toolkit
 * Plugin URI: https://wordpress.org/plugins/content-meta-toolkit
 * Description: Add reading time, last updated date, post views, freshness indicators, progress bar, copy link functionality and heading anchors.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Hitesh Sharma
 * License: GPL v2 or later
 * Text Domain: content-meta-toolkit
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin constants.
 */
define( 'CMT_VERSION', '1.0.0' );
define( 'CMT_PLUGIN_FILE', __FILE__ );
define( 'CMT_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'CMT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Composer autoload.
 */
if ( file_exists( CMT_PLUGIN_PATH . 'vendor/autoload.php' ) ) {
	require_once CMT_PLUGIN_PATH . 'vendor/autoload.php';
}

/**
 * Fallback loader during development.
 */
require_once CMT_PLUGIN_PATH . 'includes/Core/Plugin.php';

/**
 * Bootstrap plugin.
 */
\CMT\Core\Plugin::instance();