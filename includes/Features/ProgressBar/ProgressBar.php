<?php

namespace CMT\Features\ProgressBar;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

class ProgressBar {

	public function get() {

		return array(
			'type'   => 'progress',
			'label'  => '',
			'height' => absint(
				OptionManager::get(
					'progress_bar_height',
					4
				)
			),
		);
	}
}