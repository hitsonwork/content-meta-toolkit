<?php

namespace CMT\Core;
use CMT\Admin\SettingsSanitizer;
use CMT\Admin\Settings\ReadingTime;
use CMT\Admin\Settings\LastUpdated;
use CMT\Admin\Settings\Views;
use CMT\Admin\Settings\CopyLink;
use CMT\Admin\Settings\Freshness;
use CMT\Admin\Settings\ProgressBar;
use CMT\Admin\Settings\AnchorLinks;
use CMT\Admin\Settings\TOC;

defined( 'ABSPATH' ) || exit;

class Settings {

	public function __construct() {

		add_action(
			'admin_menu',
			array( $this, 'register_menu' )
		);

		add_action(
			'admin_init',
			array( $this, 'register_settings' )
		);
	}

	/**
	 * Register settings page.
	 *
	 * @return void
	 */
	public function register_menu() {

		add_options_page(
			__( 'Content Meta Toolkit', 'content-meta-toolkit' ),
			__( 'Content Meta Toolkit', 'content-meta-toolkit' ),
			'manage_options',
			'content-meta-toolkit',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Register plugin settings.
	 *
	 * @return void
	 */
	public function register_settings() {

		register_setting(
			'cmt_settings_group',
			OptionManager::OPTION_KEY,
			array(
				'sanitize_callback' => array(
					SettingsSanitizer::class,
					'sanitize',
				),
			)
		);
	}

	/**
	 * Render admin page.
	 *
	 * @return void
	 */
	public function render_page() {

		$settings = OptionManager::get_settings();

		?>

		<div class="wrap">

			<h1>
				<?php esc_html_e(
					'Content Meta Toolkit',
					'content-meta-toolkit'
				); ?>
			</h1>

			<form method="post" action="options.php">

				<?php settings_fields( 'cmt_settings_group' ); ?>

				<!-- ====================================================== -->
				<!-- General -->
				<!-- ====================================================== -->

				<h2>
					<?php esc_html_e(
						'General',
						'content-meta-toolkit'
					); ?>
				</h2>

				<table class="form-table">

					<?php ReadingTime::render( $settings ); ?>

					<?php LastUpdated::render( $settings ); ?>

					<?php Views::render( $settings ); ?>

				</table>

				<hr>

				<!-- ====================================================== -->
				<!-- Content Features -->
				<!-- ====================================================== -->

				<h2>
					<?php esc_html_e(
						'Content Features',
						'content-meta-toolkit'
					); ?>
				</h2>

				<table class="form-table">

					<?php CopyLink::render( $settings ); ?>

					<?php AnchorLinks::render( $settings ); ?>

					<?php TOC::render( $settings ); ?>

				</table>

				<hr>

				<!-- ====================================================== -->
				<!-- Appearance -->
				<!-- ====================================================== -->

				<h2>
					<?php esc_html_e(
						'Appearance',
						'content-meta-toolkit'
					); ?>
				</h2>

				<table class="form-table">

					<?php Freshness::render( $settings ); ?>

					<?php ProgressBar::render( $settings ); ?>

				</table>

				<?php submit_button(); ?>

			</form>

		</div>

		<?php
	}
}