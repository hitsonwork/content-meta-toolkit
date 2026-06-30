<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Views settings section.
 */
class Views {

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
					'Post Views',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[views]"
							value="1"
							<?php checked( ! empty( $settings['views'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Post Views',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Track and display the total number of views for each post.',
						'content-meta-toolkit'
					); ?>

				</p>

				<div class="cmt-settings-fields<?php echo empty( $settings['views'] ) ? ' is-hidden' : ''; ?>">
					<p>

						<label>

							<?php esc_html_e(
								'Label Style',
								'content-meta-toolkit'
							); ?>

						</label>

						<br>

						<select name="cmt_settings[views_label]">

							<option
								value="views"
								<?php selected(
									$settings['views_label'],
									'views'
								); ?>
							>

								<?php esc_html_e(
									'Views',
									'content-meta-toolkit'
								); ?>

							</option>

							<option
								value="reads"
								<?php selected(
									$settings['views_label'],
									'reads'
								); ?>
							>

								<?php esc_html_e(
									'Reads',
									'content-meta-toolkit'
								); ?>

							</option>

							<option
								value="visits"
								<?php selected(
									$settings['views_label'],
									'visits'
								); ?>
							>

								<?php esc_html_e(
									'Visits',
									'content-meta-toolkit'
								); ?>

							</option>

						</select>

					</p>

					<p class="description">

						<?php esc_html_e(
							'Select the label displayed beside the view count.',
							'content-meta-toolkit'
						); ?>

					</p>
				</div>
			</td>

		</tr>

		<?php
	}
}