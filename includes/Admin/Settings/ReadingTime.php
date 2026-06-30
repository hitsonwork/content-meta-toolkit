<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Reading Time settings section.
 */
class ReadingTime {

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
					'Reading Time',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[reading_time]"
							value="1"
							<?php checked( ! empty( $settings['reading_time'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Reading Time',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Display an estimated reading time for visitors based on the article length.',
						'content-meta-toolkit'
					); ?>

				</p>

				<div class="cmt-settings-fields<?php echo empty( $settings['reading_time'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Words Per Minute',
							'content-meta-toolkit'
						); ?>

						<br>

						<input
							type="number"
							min="50"
							max="1000"
							name="cmt_settings[reading_time_wpm]"
							value="<?php echo esc_attr( $settings['reading_time_wpm'] ); ?>"
						>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Average reading speed used to calculate the estimated reading time.',
						'content-meta-toolkit'
					); ?>

				</p>

				<p>

					<label>

						<?php esc_html_e(
							'Position',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select
						name="cmt_settings[reading_time_position]"
					>

						<option
							value="before"
							<?php selected(
								$settings['reading_time_position'],
								'before'
							); ?>
						>

							<?php esc_html_e(
								'Before Content',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="after"
							<?php selected(
								$settings['reading_time_position'],
								'after'
							); ?>
						>

							<?php esc_html_e(
								'After Content',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="both"
							<?php selected(
								$settings['reading_time_position'],
								'both'
							); ?>
						>

							<?php esc_html_e(
								'Before & After Content',
								'content-meta-toolkit'
							); ?>

						</option>

					</select>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Choose where the reading time should be displayed.',
						'content-meta-toolkit'
					); ?>

				</p>
				</div>
			</td>

		</tr>

		<?php
	}
}