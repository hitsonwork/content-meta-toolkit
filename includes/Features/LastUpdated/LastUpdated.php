<?php

namespace CMT\Features\LastUpdated;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

class LastUpdated {

	/**
	 * Get updated text.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return array
	 */
	public function get( $post_id ) {

		$format = OptionManager::get(
			'last_updated_format',
			'date'
		);

		if ( 'relative' === $format ) {

			$label = sprintf(
				'Updated %s ago',
				human_time_diff(
					get_post_modified_time(
						'U',
						true,
						$post_id
					),
					current_time( 'timestamp' )
				)
			);

		} else {

			$label = sprintf(
				'Updated %s',
				get_the_modified_date(
					get_option( 'date_format' ),
					$post_id
				)
			);
		}

		return array(
			'type'  => 'text',
			'icon'  => '🕒',
			'label' => $label,
		);
	}
}