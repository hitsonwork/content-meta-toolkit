<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Copy Link settings section.
 */
class CopyLink {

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
					'Copy Link',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[copy_link]"
							value="1"
							<?php checked( ! empty( $settings['copy_link'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Copy Link',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Display a button that lets visitors quickly copy the current page URL.',
						'content-meta-toolkit'
					); ?>

				</p>
				<div class="cmt-settings-fields<?php echo empty( $settings['copy_link'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Button Style',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select
						name="cmt_settings[copy_link_style]"
					>

						<option
							value="text"
							<?php selected(
								$settings['copy_link_style'],
								'text'
							); ?>
						>

							<?php esc_html_e(
								'Text',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="icon"
							<?php selected(
								$settings['copy_link_style'],
								'icon'
							); ?>
						>

							<?php esc_html_e(
								'Icon',
								'content-meta-toolkit'
							); ?>

						</option>

						<option
							value="icon_text"
							<?php selected(
								$settings['copy_link_style'],
								'icon_text'
							); ?>
						>

							<?php esc_html_e(
								'Icon + Text',
								'content-meta-toolkit'
							); ?>

						</option>

					</select>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Choose how the copy link button should appear on the frontend.',
						'content-meta-toolkit'
					); ?>

				</p>
				</div>
			</td>

		</tr>

		<?php
	}
}