<?php

namespace CMT\Features\ReadingTime;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

class ReadingTime {

	/**
	 * Get reading time.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return array
	 */
	public function get( $post_id ) {

		$content = get_post_field(
			'post_content',
			$post_id
		);

		$words = str_word_count(
			wp_strip_all_tags( $content )
		);

		$wpm = absint(
			OptionManager::get(
				'reading_time_wpm',
				200
			)
		);

		if ( $wpm < 50 ) {
			$wpm = 200;
		}

		$minutes = max(
			1,
			ceil( $words / $wpm )
		);

		return array(
			'type'  => 'text',
			'icon'  => '📖',
			'label' => sprintf(
				'%d min read',
				$minutes
			),
		);
	}
}