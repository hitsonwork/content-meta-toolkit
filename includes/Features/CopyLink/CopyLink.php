<?php

namespace CMT\Features\CopyLink;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

class CopyLink {

	/**
	 * Get button config.
	 *
	 * @return array
	 */
	public function get() {

		$style = OptionManager::get(
			'copy_link_style',
			'icon_text'
		);

		$icon  = '';
		$label = '';

		switch ( $style ) {

			case 'text':
				$label = 'Copy Link';
				break;

			case 'icon':
				$icon = '🔗';
				break;

			default:
				$icon  = '🔗';
				$label = 'Copy Link';
				break;
		}

		return array(
			'type'  => 'button',
			'class' => 'cmt-copy-link',
			'icon'  => $icon,
			'label' => $label,
		);
	}
}