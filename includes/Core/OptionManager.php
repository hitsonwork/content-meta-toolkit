<?php

namespace CMT\Core;

defined( 'ABSPATH' ) || exit;

class OptionManager {

	/**
	 * Option key.
	 */
	const OPTION_KEY = 'cmt_settings';

/**
 * Default settings.
 */
public static function defaults() {

	return array(

		/*
		|--------------------------------------------------------------------------
		| Reading Time
		|--------------------------------------------------------------------------
		*/

		'reading_time'           => true,
		'reading_time_wpm'       => 200,
		'reading_time_position'  => 'before',

		/*
		|--------------------------------------------------------------------------
		| Last Updated
		|--------------------------------------------------------------------------
		*/

		'last_updated'           => true,
		'last_updated_format'    => 'date',

		/*
		|--------------------------------------------------------------------------
		| Views
		|--------------------------------------------------------------------------
		*/

		'views'                  => true,
		'views_label'            => 'views',

		/*
		|--------------------------------------------------------------------------
		| Copy Link
		|--------------------------------------------------------------------------
		*/

		'copy_link'              => true,
		'copy_link_style'        => 'icon_text',

		/*
		|--------------------------------------------------------------------------
		| Freshness
		|--------------------------------------------------------------------------
		*/

		'freshness'              => true,
		'freshness_threshold'    => 180,

		/*
		|--------------------------------------------------------------------------
		| Progress Bar
		|--------------------------------------------------------------------------
		*/

		'progress_bar'           => true,
		'progress_bar_height'    => 4,

		/*
		|--------------------------------------------------------------------------
		| Anchor Links
		|--------------------------------------------------------------------------
		*/

		'anchor_links'           => true,
		'anchor_links_icon'      => 'hash',

		/*
		|--------------------------------------------------------------------------
		| Table of Contents
		|--------------------------------------------------------------------------
		*/

		'toc'                    => false,

		'toc_title'              => __( 'Table of Contents', 'content-meta-toolkit' ),

		'toc_show_title'         => true,

		'toc_position'           => 'before_content',

		'toc_levels'             => array(
			'h2',
			'h3',
			'h4',
		),

		'toc_ordered'            => false,

		'toc_smooth_scroll'      => true,

		'toc_position' 			 => 'before_content',

		'toc_h2' 				 => 1,
		'toc_h3' 				 => 1,
		'toc_h4' 				 => 1,
	);
}

	/**
	 * Get all settings.
	 */
	public static function get_settings() {

		return wp_parse_args(
			get_option( self::OPTION_KEY, array() ),
			self::defaults()
		);
	}

	/**
	 * Get single setting.
	 */
	public static function get( $key, $default = false ) {

		$settings = self::get_settings();

		return isset( $settings[ $key ] )
		? $settings[ $key ]
		: $default;
	}
}