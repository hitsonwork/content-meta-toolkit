<?php

namespace CMT\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Table of Contents settings section.
 */
class TOC {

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
					'Table of Contents',
					'content-meta-toolkit'
				); ?>

			</th>

			<td>

				<p>

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc]"
						value="1"
						<?php checked( ! empty( $settings['toc'] ) ); ?>
						>

						<?php esc_html_e(
							'Enable Table of Contents',
							'content-meta-toolkit'
						); ?>

					</label>

				</p>
				<div class="cmt-settings-fields<?php echo empty( $settings['toc'] ) ? ' is-hidden' : ''; ?>">
				<p>

					<label>

						<?php esc_html_e(
							'Title',
							'content-meta-toolkit'
						); ?>

						<br>

						<input
						type="text"
						class="regular-text"
						name="cmt_settings[toc_title]"
						value="<?php echo esc_attr( $settings['toc_title'] ); ?>"
						>

					</label>

				</p>

				<p>

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc_show_title]"
						value="1"
						<?php checked( ! empty( $settings['toc_show_title'] ) ); ?>
						>

						<?php esc_html_e(
							'Show TOC Title',
							'content-meta-toolkit'
						); ?>

					</label>

				</p>

				<p>

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc_ordered]"
						value="1"
						<?php checked( ! empty( $settings['toc_ordered'] ) ); ?>
						>

						<?php esc_html_e(
							'Use Ordered List',
							'content-meta-toolkit'
						); ?>

					</label>

				</p>

				<p>

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc_smooth_scroll]"
						value="1"
						<?php checked( ! empty( $settings['toc_smooth_scroll'] ) ); ?>
						>

						<?php esc_html_e(
							'Enable Smooth Scroll',
							'content-meta-toolkit'
						); ?>

					</label>

				</p>

				<p>

					<label>

						<?php esc_html_e(
							'Position',
							'content-meta-toolkit'
						); ?>

					</label>

					<br>

					<select name="cmt_settings[toc_position]">

						<option value="before_content" <?php selected( $settings['toc_position'], 'before_content'); ?>>
							<?php esc_html_e(
								'Before Content',
								'content-meta-toolkit'
							); ?>
						</option>

						<option value="before_first_heading" <?php selected( $settings['toc_position'], 'before_first_heading' ); ?> >
							<?php esc_html_e( 'Before First Heading', 'content-meta-toolkit' ); ?>
						</option>

					</select>

				</p>

				<p>
					<strong>
						<?php esc_html_e(
							'Heading Levels',
							'content-meta-toolkit'
						); ?>
					</strong>

					<p class="description">
						<?php esc_html_e(
							'Choose which heading levels appear in the table of contents.',
							'content-meta-toolkit'
						); ?>
					</p>

				</p>

				<p>

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc_h2]"
						value="1"
						<?php checked( ! empty( $settings['toc_h2'] ) ); ?>
						>

						H2

					</label>

					&nbsp;&nbsp;

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc_h3]"
						value="1"
						<?php checked( ! empty( $settings['toc_h3'] ) ); ?>
						>

						H3

					</label>

					&nbsp;&nbsp;

					<label>

						<input
						type="checkbox"
						name="cmt_settings[toc_h4]"
						value="1"
						<?php checked( ! empty( $settings['toc_h4'] ) ); ?>
						>

						H4

					</label>

				</p>
				</div>
			</td>

		</tr>

		<?php
	}
}