<?php

namespace CMT\Core;

use CMT\Core\Settings;
use CMT\Core\Assets;
use CMT\Core\Frontend;
use CMT\Core\Ajax;

defined( 'ABSPATH' ) || exit;

class Plugin {

    /**
     * Instance.
     *
     * @var Plugin|null
     */
    private static $instance = null;

    /**
     * Get instance.
     *
     * @return Plugin
     */
    public static function instance() {

        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {

        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     *
     * @return void
     */
    private function init_hooks() {

        add_action(
            'plugins_loaded',
            array( $this, 'load_plugin' )
        );
    }

    /**
     * Load plugin.
     *
     * @return void
     */
    public function load_plugin() {

        load_plugin_textdomain(
            'content-meta-toolkit',
            false,
            dirname( plugin_basename( CMT_PLUGIN_FILE ) ) . '/languages'
        );

        new Settings();
        new Assets();
        new Frontend();
        new Ajax();

        add_filter(
            'plugin_action_links_' . plugin_basename( CMT_PLUGIN_FILE ),
            array( $this, 'plugin_action_links' )
        );
    }

    /**
     * Plugin action links.
     *
     * @param array $links Existing plugin links.
     *
     * @return array
     */
    public function plugin_action_links( $links ) {

        $settings = sprintf(
            '<a href="%s">%s</a>',
            admin_url(
                'options-general.php?page=content-meta-toolkit'
            ),
            esc_html__(
                'Settings',
                'content-meta-toolkit'
            )
        );

        array_unshift(
            $links,
            $settings
        );

        return $links;
    }
}