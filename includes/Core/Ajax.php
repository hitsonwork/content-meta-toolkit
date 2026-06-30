<?php

namespace CMT\Core;

use CMT\Features\Views\Views;

defined( 'ABSPATH' ) || exit;

class Ajax {

	public function __construct() {

		add_action(
			'wp_ajax_cmt_track_view',
			array( $this, 'track_view' )
		);

		add_action(
			'wp_ajax_nopriv_cmt_track_view',
			array( $this, 'track_view' )
		);
	}

	public function track_view() {

		$post_id = isset( $_POST['post_id'] )
			? absint( $_POST['post_id'] )
			: 0;

		if ( ! $post_id ) {
			wp_send_json_error();
		}

		$views = new Views();

		$views->increment( $post_id );

		wp_send_json_success();
	}
}