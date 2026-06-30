<?php

namespace CMT\Features\TOC;

use CMT\Core\OptionManager;

defined( 'ABSPATH' ) || exit;

/**
 * Table of Contents.
 *
 * @since 1.0.0
 */
class TOC {

	/**
	 * Process content.
	 *
	 * @param string $content  Post content.
	 * @param array  $headings Parsed headings.
	 *
	 * @return string
	 */
	public function process(
		$content,
		$headings
	) {

		if ( empty( $headings ) ) {
			return $content;
		}

		$headings = array_filter(
			$headings,
			function ( $heading ) {

				switch ( $heading['level'] ) {

					case 'h2':
					return OptionManager::get( 'toc_h2' );

					case 'h3':
					return OptionManager::get( 'toc_h3' );

					case 'h4':
					return OptionManager::get( 'toc_h4' );

					default:
					return true;
				}
			}
		);

		if ( empty( $headings ) ) {
			return $content;
		}
		$toc = sprintf(
			'<div class="cmt-toc-wrapper" data-smooth-scroll="%d">%s</div>',
			OptionManager::get( 'toc_smooth_scroll' ) ? 1 : 0,
			$this->render( $headings )
		);

		switch ( OptionManager::get( 'toc_position' ) ) {

			case 'before_first_heading':

			return preg_replace(
				'/<h2\b/i',
				$toc . '<h2',
				$content,
				1
			);

			case 'before_content':
			default:

			return $toc . $content;
		}
	}

	/**
	 * Render TOC.
	 *
	 * @param array $headings Parsed headings.
	 *
	 * @return string
	 */
	public function render( $headings ) {

		if ( empty( $headings ) ) {
			return '';
		}

		$list_tag = OptionManager::get( 'toc_ordered' ) ? 'ol' : 'ul';

		$output = sprintf(
			'<nav class="cmt-toc" aria-label="%s">',
			esc_attr__( 'Table of Contents', 'content-meta-toolkit' )
		);

		/*
		|--------------------------------------------------------------------------
		| Header
		|--------------------------------------------------------------------------
		*/

		$output .= '<div class="cmt-toc-header">';

		if ( OptionManager::get( 'toc_show_title' ) ) {

			$output .= sprintf(
				'<span class="cmt-toc-title">%s</span>',
				esc_html(
					OptionManager::get(
						'toc_title'
					)
				)
			);

		}

		$output .= '<button class="cmt-toc-toggle" type="button" aria-expanded="true">';

		$output .= '<span class="cmt-toc-toggle-icon">−</span>';

		$output .= '</button>';

		$output .= '</div>';

		$output .= '<div class="cmt-toc-body">';

		$output .= sprintf(
			'<%s class="cmt-toc-list">',
			$list_tag
		);

		$previous = 2;

		foreach ( $headings as $index => $heading ) {

			$current = (int) substr(
				$heading['level'],
				1
			);

			while ( $current > $previous ) {

				$output .= '<' . $list_tag . '>';

				$previous++;
			}

			while ( $current < $previous ) {

				$output .= '</li></' . $list_tag . '>';

				$previous--;
			}

			if ( 0 !== $index ) {

				$output .= '</li>';
			}

			$output .= sprintf(
				'<li class="cmt-toc-item cmt-%1$s"><a href="#%2$s">%3$s</a>',
				esc_attr(
					$heading['level']
				),
				esc_attr(
					$heading['id']
				),
				esc_html(
					$heading['text']
				)
			);
		}

		while ( $previous > 2 ) {

			$output .= '</li></' . $list_tag . '>';

			$previous--;
		}

		$output .= '</li>';

		$output .= '</' . $list_tag . '>';

		$output .= '</div>';

		$output .= '</nav>';

		return $output;
	}
}