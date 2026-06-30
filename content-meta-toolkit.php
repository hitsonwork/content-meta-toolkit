<?php
/**
 * Plugin Name: Content Meta Toolkit
 * Plugin URI: https://wordpress.org/plugins/content-meta-toolkit
 * Description: Enhance your WordPress content with Reading Time, Table of Contents, Post Views, Progress Bar, Anchor Links, Copy Link, Freshness Indicator, and Last Updated metadata.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Hitesh Sharma
 * Author URI: https://github.com/YOUR_GITHUB_USERNAME
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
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
 * Bootstrap plugin.
 */
require_once CMT_PLUGIN_PATH . 'includes/Core/Plugin.php';

\CMT\Core\Plugin::instance();