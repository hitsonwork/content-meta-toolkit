<?php

namespace CMT\Features\Freshness;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

class Freshness {

	/**
	 * Get freshness label.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return array
	 */
	public function get( $post_id ) {

		$modified = get_post_modified_time(
			'U',
			true,
			$post_id
		);

		$days = floor(
			( time() - $modified ) / DAY_IN_SECONDS
		);

		$threshold = absint(
			OptionManager::get(
				'freshness_threshold',
				180
			)
		);

		if ( $days <= $threshold ) {

			return array(
				'type'  => 'text',
				'icon'  => '✓',
				'label' => 'Fresh Content',
			);
		}

		if ( $days <= ( $threshold * 2 ) ) {

			return array(
				'type'  => 'text',
				'icon'  => '⚠',
				'label' => 'Needs Review',
			);
		}

		return array(
			'type'  => 'text',
			'icon'  => '❌',
			'label' => 'Outdated Content',
		);
	}
}