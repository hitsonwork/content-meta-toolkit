<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Progress Bar settings section.
 */
class ProgressBar {

	/**
	 * Render settings.
	 *
	 * @param array $settings Plugin settings.
	 *
	 * @return void
	 */
	public static function render( $settings ) {
		?>

		<tr>

			<th scope="row">

				<?php esc_html_e(
					'Progress Bar',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[progress_bar]"
							value="1"
							<?php checked( ! empty( $settings['progress_bar'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Progress Bar',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Display a reading progress bar at the top of the page while visitors scroll through the content.',
						'content-meta-toolkit'
					); ?>

				</p>
				<div class="cmt-settings-fields<?php echo empty( $settings['progress_bar'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Bar Height',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select
						name="cmt_settings[progress_bar_height]"
					>

						<option
							value="2"
							<?php selected(
								$settings['progress_bar_height'],
								2
							); ?>
						>

							<?php esc_html_e(
								'2 px',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="4"
							<?php selected(
								$settings['progress_bar_height'],
								4
							); ?>
						>

							<?php esc_html_e(
								'4 px',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="6"
							<?php selected(
								$settings['progress_bar_height'],
								6
							); ?>
						>

							<?php esc_html_e(
								'6 px',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="8"
							<?php selected(
								$settings['progress_bar_height'],
								8
							); ?>
						>

							<?php esc_html_e(
								'8 px',
								'content-meta-toolkit'
							); ?>

						</option>

					</select>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Choose the thickness of the progress bar displayed on the frontend.',
						'content-meta-toolkit'
					); ?>

				</p>
			</div>
			</td>

		</tr>

		<?php
	}
}