<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Last Updated settings section.
 */
class LastUpdated {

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
					'Last Updated',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[last_updated]"
							value="1"
							<?php checked( ! empty( $settings['last_updated'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Last Updated',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Display the last modified date of each post to help visitors know when the content was updated.',
						'content-meta-toolkit'
					); ?>

				</p>
				<div class="cmt-settings-fields<?php echo empty( $settings['last_updated'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Date Format',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select
						name="cmt_settings[last_updated_format]"
					>

						<option
							value="date"
							<?php selected(
								$settings['last_updated_format'],
								'date'
							); ?>
						>

							<?php esc_html_e(
								'Formatted Date',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="relative"
							<?php selected(
								$settings['last_updated_format'],
								'relative'
							); ?>
						>

							<?php esc_html_e(
								'Relative Time (e.g. 2 days ago)',
								'content-meta-toolkit'
							); ?>

						</option>

					</select>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Choose how the last updated information should be displayed.',
						'content-meta-toolkit'
					); ?>

				</p>
			</div>
			</td>

		</tr>

		<?php
	}
}