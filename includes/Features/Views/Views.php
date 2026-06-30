<?php

namespace CMT\Features\Views;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

class Views {

	const META_KEY = '_cmt_views';

	public function get( $post_id ) {

		$views = (int) get_post_meta(
			$post_id,
			self::META_KEY,
			true
		);

		$label_type = OptionManager::get(
			'views_label',
			'views'
		);

		$label = 'Views';

		switch ( $label_type ) {

			case 'reads':
				$label = 'Reads';
				break;

			case 'visits':
				$label = 'Visits';
				break;
		}

		return array(
			'type'  => 'text',
			'icon'  => '👁',
			'label' => sprintf(
				'%s %s',
				number_format_i18n( $views ),
				$label
			),
		);
	}

	public function increment( $post_id ) {

		$views = (int) get_post_meta(
			$post_id,
			self::META_KEY,
			true
		);

		update_post_meta(
			$post_id,
			self::META_KEY,
			$views + 1
		);
	}
}