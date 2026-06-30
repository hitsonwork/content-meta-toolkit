<?php
/**
 * Uninstall Content Meta Toolkit.
 *
 * @package ContentMetaToolkit
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/*
|--------------------------------------------------------------------------
| Delete Plugin Settings
|--------------------------------------------------------------------------
*/

delete_option( 'cmt_settings' );

/*
|--------------------------------------------------------------------------
| Delete View Counts
|--------------------------------------------------------------------------
*/

global $wpdb;

$wpdb->query(
	"
	DELETE FROM {$wpdb->postmeta}
	WHERE meta_key = '_cmt_post_views'
	"
);