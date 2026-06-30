<?php

namespace CMT\Content;

defined( 'ABSPATH' ) || exit;

/**
 * Processes post headings.
 *
 * Responsible for:
 * - Collecting headings.
 * - Generating unique IDs.
 * - Preserving existing IDs.
 *
 * @since 1.0.0
 */
class HeadingProcessor {

	/**
	 * Process post content headings.
	 *
	 * @param string $content Post content.
	 *
	 * @return array
	 */
	public function process( $content, $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'anchor_links' => false,
				'levels'       => array(
					'h2',
					'h3',
					'h4',
				),
			)
		);

		if ( empty( $content ) ) {
			return array(
				'content'  => '',
				'headings' => array(),
			);
		}

		libxml_use_internal_errors( true );

		$dom = new \DOMDocument(
			'1.0',
			'UTF-8'
		);

		$dom->loadHTML(
			'<?xml encoding="utf-8" ?>' . $content,
			LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
		);

		$used_ids = array();

		$headings = array();

		$xpath = new \DOMXPath( $dom );

		$selectors = array();

		foreach ( $args['levels'] as $level ) {
			$selectors[] = '//' . strtolower( $level );
		}

		$nodes = $xpath->query(
			implode( ' | ', $selectors )
		);

		foreach ( $nodes as $heading ) {

			$text = trim(
				wp_strip_all_tags(
					$heading->textContent
				)
			);

			if ( '' === $text ) {
				continue;
			}

			$id = $heading->getAttribute( 'id' );

			if ( '' === $id ) {
				$id = sanitize_title( $text );
			}

			$base_id = $id;
			$count   = 2;

			while ( in_array( $id, $used_ids, true ) ) {

				$id = $base_id . '-' . $count;
				$count++;
			}

			$used_ids[] = $id;

			$heading->setAttribute(
				'id',
				$id
			);

			if ( $args['anchor_links'] ) {

				$link = $dom->createElement(
					'a',
					'#'
				);

				$link->setAttribute(
					'href',
					'#' . $id
				);

				$link->setAttribute(
					'class',
					'cmt-anchor-link'
				);

				$link->setAttribute(
					'aria-label',
					sprintf(
						/* translators: %s: Heading text. */
						__( 'Copy link to "%s"', 'content-meta-toolkit' ),
						$text
					)
				);

				$heading->appendChild(
					$link
				);
			}

			$headings[] = array(
				'id'    => $id,
				'text'  => $text,
				'level' => strtolower(
					$heading->nodeName
				),
			);
		}

		$html = $dom->saveHTML();

		libxml_clear_errors();

		return array(
			'content'  => $html,
			'headings' => $headings,
		);
	}
}