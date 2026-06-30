<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Anchor Links settings section.
 */
class AnchorLinks {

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
					'Anchor Links',
					'content-meta-toolkit'
				); ?>

				<p class="description">

					<?php esc_html_e(
						'Adds copyable anchor links beside headings.',
						'content-meta-toolkit'
					); ?>

				</p>

			</th>

			<td>

				<p>

					<label>

						<input
							type="checkbox"
							name="cmt_settings[anchor_links]"
							value="1"
							<?php checked( ! empty( $settings['anchor_links'] ) ); ?>
						>

						<strong>

							<?php esc_html_e(
								'Enable Anchor Links',
								'content-meta-toolkit'
							); ?>

						</strong>

					</label>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Displays a small anchor icon next to supported headings.',
						'content-meta-toolkit'
					); ?>

				</p>
				<div class="cmt-settings-fields<?php echo empty( $settings['anchor_links'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Icon Style',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select
						name="cmt_settings[anchor_links_icon]"
					>

						<option
							value="hash"
							<?php selected(
								$settings['anchor_links_icon'],
								'hash'
							); ?>
						>
							#
						</option>

						<option
							value="link"
							<?php selected(
								$settings['anchor_links_icon'],
								'link'
							); ?>
						>
							🔗
						</option>

						<option
							value="paragraph"
							<?php selected(
								$settings['anchor_links_icon'],
								'paragraph'
							); ?>
						>
							¶
						</option>

					</select>

				</p>

				<p class="description">

					<?php esc_html_e(
						'Choose the icon displayed beside each heading.',
						'content-meta-toolkit'
					); ?>

				</p>
			</div>
			</td>

		</tr>

		<?php
	}
}