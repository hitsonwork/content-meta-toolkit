<?php

namespace CMT\Core;

defined( 'ABSPATH' ) || exit;

class MetaRenderer {

	private $items = array();

	public function add_item( $key, $item ) {

		$this->items[ $key ] = $item;
	}

	public function render() {

		if ( empty( $this->items ) ) {
			return '';
		}

		$output = '<div class="cmt-meta">';

		foreach ( $this->items as $item ) {

			if ( 'button' === $item['type'] ) {

				$output .= sprintf(
					'<button type="button" class="%s">%s %s</button>',
					esc_attr( $item['class'] ),
					esc_html( $item['icon'] ),
					esc_html( $item['label'] )
				);

				continue;
			}

			if ( 'progress' === $item['type'] ) {

				$output .= sprintf(
					'<div id="cmt-progress-bar" style="height:%dpx"></div>',
					absint(
						$item['height'] ?? 4
					)
				);

				continue;
			}
			
			$output .= sprintf(
				'<span class="cmt-item">%s %s</span>',
				esc_html( $item['icon'] ),
				esc_html( $item['label'] )
			);
		}

		$output .= '</div>';

		return $output;
	}
}