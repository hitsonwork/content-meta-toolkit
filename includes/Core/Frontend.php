<?php

namespace CMT\Core;

use CMT\Content\HeadingProcessor;
use CMT\Features\CopyLink\CopyLink;
use CMT\Features\Freshness\Freshness;
use CMT\Features\LastUpdated\LastUpdated;
use CMT\Features\ProgressBar\ProgressBar;
use CMT\Features\ReadingTime\ReadingTime;
use CMT\Features\TOC\TOC;
use CMT\Features\Views\Views;

defined( 'ABSPATH' ) || exit;

class Frontend {

	public function __construct() {

		add_filter(
			'the_content',
			array( $this, 'render_meta' )
		);
	}

	/**
	 * Render frontend content.
	 *
	 * @param string $content Post content.
	 *
	 * @return string
	 */
	public function render_meta( $content ) {

		if (
			! is_singular()
			|| ! in_the_loop()
			|| ! is_main_query()
		) {
			return $content;
		}

		/*
		 * Process headings.
		 */
		$processor = new HeadingProcessor();

		$result = $processor->process(
			$content,
			array(
				'anchor_links' => OptionManager::get( 'anchor_links' ),
				'levels'       => OptionManager::get( 'toc_levels' ),
			)
		);

		$content  = $result['content'];
		$headings = $result['headings'];

		// /*
		//  * Table of Contents.
		//  */
		// if ( OptionManager::get( 'toc' ) ) {

		// 	$toc = new TOC();

		// 	$content = sprintf(
		// 		'<div class="cmt-toc-wrapper" data-smooth-scroll="%d">%s</div>',
		// 		(int) OptionManager::get( 'toc_smooth_scroll' ),
		// 		$toc->render( $headings )
		// 	) . $content;
		// }

		$toc = new \CMT\Features\TOC\TOC();

		$content = $toc->process(
			$content,
			$headings
		);
		
		$renderer = new MetaRenderer();

		if ( OptionManager::get( 'reading_time' ) ) {

			$feature = new ReadingTime();

			$renderer->add_item(
				'reading_time',
				$feature->get(
					get_the_ID()
				)
			);
		}

		if ( OptionManager::get( 'last_updated' ) ) {

			$feature = new LastUpdated();

			$renderer->add_item(
				'last_updated',
				$feature->get(
					get_the_ID()
				)
			);
		}

		if ( OptionManager::get( 'copy_link' ) ) {

			$feature = new CopyLink();

			$renderer->add_item(
				'copy_link',
				$feature->get()
			);
		}

		if ( OptionManager::get( 'freshness' ) ) {

			$feature = new Freshness();

			$renderer->add_item(
				'freshness',
				$feature->get(
					get_the_ID()
				)
			);
		}

		if ( OptionManager::get( 'views' ) ) {

			$feature = new Views();

			$renderer->add_item(
				'views',
				$feature->get(
					get_the_ID()
				)
			);
		}

		if ( OptionManager::get( 'progress_bar' ) ) {

			$feature = new ProgressBar();

			$renderer->add_item(
				'progress_bar',
				$feature->get()
			);
		}

		return $renderer->render() . $content;
	}
}