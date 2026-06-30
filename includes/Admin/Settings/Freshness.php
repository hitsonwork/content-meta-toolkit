<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Freshness settings section.
 */
class Freshness {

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
					'Freshness Indicator',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[freshness]"
							value="1"
							<?php checked( ! empty( $settings['freshness'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Freshness Indicator',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Show a notice when a post has not been updated for a specified period.',
						'content-meta-toolkit'
					); ?>

				</p>

				<div class="cmt-settings-fields<?php echo empty( $settings['freshness'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Freshness Threshold',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select
						name="cmt_settings[freshness_threshold]"
					>

						<option
							value="30"
							<?php selected(
								$settings['freshness_threshold'],
								30
							); ?>
						>

							<?php esc_html_e(
								'30 Days',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="90"
							<?php selected(
								$settings['freshness_threshold'],
								90
							); ?>
						>

							<?php esc_html_e(
								'90 Days',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="180"
							<?php selected(
								$settings['freshness_threshold'],
								180
							); ?>
						>

							<?php esc_html_e(
								'180 Days',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="365"
							<?php selected(
								$settings['freshness_threshold'],
								365
							); ?>
						>

							<?php esc_html_e(
								'365 Days',
								'content-meta-toolkit'
							); ?>

						</option>

					</select>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Posts older than the selected period will display the freshness notice.',
						'content-meta-toolkit'
					); ?>

				</p>
			</div>
			</td>

		</tr>

		<?php
	}
}