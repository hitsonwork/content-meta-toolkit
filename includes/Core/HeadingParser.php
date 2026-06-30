<?php

namespace CMT\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Shared heading parser.
 *
 * Parses H2–H4 headings and returns a normalized array
 * used by TOC, Anchor Links and future features.
 *
 * @since 1.1.0
 */
class HeadingParser {

	/**
	 * Parse headings.
	 *
	 * @param string $content Post content.
	 *
	 * @return array
	 */
	public static function parse( $content ) {

		$headings = array();

		if ( empty( $content ) ) {
			return $headings;
		}

		preg_match_all(
			'/<(h[2-4])([^>]*)>(.*?)<\/\1>/is',
			$content,
			$matches,
			PREG_SET_ORDER
		);

		foreach ( $matches as $match ) {

			$level = strtolower( $match[1] );

			$attributes = $match[2];

			$text = wp_strip_all_tags(
				$match[3]
			);

			$id = '';

			if (
				preg_match(
					'/id=["\']([^"\']+)["\']/i',
					$attributes,
					$id_match
				)
			) {

				$id = sanitize_title(
					$id_match[1]
				);

			} else {

				$id = sanitize_title(
					$text
				);

			}

			$headings[] = array(
				'level' => $level,
				'id'    => $id,
				'text'  => trim( $text ),
			);
		}

		return $headings;
	}
}