<?php

namespace CMT\Core;

defined( 'ABSPATH' ) || exit;

class Assets {

	public function __construct() {

		add_action(
			'wp_enqueue_scripts',
			array( $this, 'frontend_assets' )
		);

		add_action(
			'admin_enqueue_scripts',
			array( $this, 'admin_assets' )
		);
	}

	/**
	 * Frontend assets.
	 */
	public function frontend_assets() {

		if ( ! is_singular() ) {
			return;
		}

		wp_enqueue_style(
			'cmt-frontend',
			CMT_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			CMT_VERSION
		);

		wp_enqueue_script(
			'cmt-frontend',
			CMT_PLUGIN_URL . 'assets/js/frontend.js',
			array(),
			CMT_VERSION,
			true
		);

		if ( OptionManager::get( 'toc' ) ) {

			wp_enqueue_script(
				'cmt-toc',
				CMT_PLUGIN_URL . 'assets/js/toc.js',
				array(),
				CMT_VERSION,
				true
			);
		}
		
		wp_localize_script(
			'cmt-frontend',
			'cmtData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'postId'  => get_the_ID(),
			)
		);
	}

	/**
	 * Admin assets.
	 */
	public function admin_assets( $hook ) {

		if ( 'settings_page_content-meta-toolkit' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'cmt-admin',
			CMT_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			CMT_VERSION
		);

		wp_enqueue_script(
			'cmt-admin',
			CMT_PLUGIN_URL . 'assets/js/admin.js',
			array(),
			CMT_VERSION,
			true
		);
	}
}