<?php

namespace CMT\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Sanitizes plugin settings.
 */
class SettingsSanitizer {

	/**
	 * Sanitize settings.
	 *
	 * @param array $input Submitted settings.
	 *
	 * @return array
	 */
	public static function sanitize( $input ) {

		$features = array(
			'reading_time',
			'last_updated',
			'views',
			'copy_link',
			'freshness',
			'progress_bar',
			'anchor_links',
			'toc',
		);

		$output = array();

		foreach ( $features as $feature ) {
			$output[ $feature ] = isset( $input[ $feature ] ) ? 1 : 0;
		}

		$output['reading_time_wpm'] = isset(
			$input['reading_time_wpm']
		)
		? absint( $input['reading_time_wpm'] )
		: 200;

		$allowed_positions = array(
			'before',
			'after',
			'both',
		);

		$output['reading_time_position'] = in_array(
			$input['reading_time_position'] ?? '',
			$allowed_positions,
			true
		)
		? $input['reading_time_position']
		: 'before';

		$allowed_formats = array(
			'date',
			'relative',
		);

		$output['last_updated_format'] = in_array(
			$input['last_updated_format'] ?? '',
			$allowed_formats,
			true
		)
		? $input['last_updated_format']
		: 'date';

		$allowed_view_labels = array(
			'views',
			'reads',
			'visits',
		);

		$output['views_label'] = in_array(
			$input['views_label'] ?? '',
			$allowed_view_labels,
			true
		)
		? $input['views_label']
		: 'views';

		$allowed_copy_styles = array(
			'text',
			'icon',
			'icon_text',
		);

		$output['copy_link_style'] = in_array(
			$input['copy_link_style'] ?? '',
			$allowed_copy_styles,
			true
		)
		? $input['copy_link_style']
		: 'icon_text';

		$allowed_thresholds = array(
			30,
			90,
			180,
			365,
		);

		$output['freshness_threshold'] = in_array(
			absint(
				$input['freshness_threshold'] ?? 180
			),
			$allowed_thresholds,
			true
		)
		? absint(
			$input['freshness_threshold']
		)
		: 180;

		$allowed_heights = array(
			2,
			4,
			6,
			8,
		);

		$output['progress_bar_height'] = in_array(
			absint(
				$input['progress_bar_height'] ?? 4
			),
			$allowed_heights,
			true
		)
		? absint(
			$input['progress_bar_height']
		)
		: 4;

		$allowed_anchor_icons = array(
			'hash',
			'link',
			'paragraph',
		);

		$output['anchor_links_icon'] = in_array(
			$input['anchor_links_icon'] ?? '',
			$allowed_anchor_icons,
			true
		)
		? $input['anchor_links_icon']
		: 'hash';

		$output['toc_title'] = sanitize_text_field(
			$input['toc_title'] ?? 'Table of Contents'
		);

		$output['toc_show_title'] = isset(
			$input['toc_show_title']
		) ? 1 : 0;

		$output['toc_ordered'] = isset(
			$input['toc_ordered']
		) ? 1 : 0;

		$output['toc_smooth_scroll'] = isset(
			$input['toc_smooth_scroll']
		) ? 1 : 0;

		$allowed_positions = array(
			'before_content',
			'before_first_heading',
		);

		$output['toc_position'] = in_array(
			$input['toc_position'] ?? '',
			$allowed_positions,
			true
		)
		? $input['toc_position']
		: 'before_content';
		
		$output['toc_h2'] = isset(
			$input['toc_h2']
		) ? 1 : 0;

		$output['toc_h3'] = isset(
			$input['toc_h3']
		) ? 1 : 0;

		$output['toc_h4'] = isset(
			$input['toc_h4']
		) ? 1 : 0;		
		return $output;
	}
}