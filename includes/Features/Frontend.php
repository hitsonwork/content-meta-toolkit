<?php
if (!defined('ABSPATH')) exit;
class CMT_Frontend {
    public function __construct() {
        add_filter('the_content', [$this,'content']);
    }
    public function content($content) {
        if (!is_singular() || !in_the_loop() || !is_main_query()) return $content;
        $o = get_option('cmt_settings', []);
        $meta = '<div style="padding:10px;border:1px solid #ddd;margin-bottom:15px;">';
        if (!empty($o['reading_time'])) {
            $words = str_word_count(wp_strip_all_tags(get_post_field('post_content', get_the_ID())));
            $meta .= '📖 '.max(1, ceil($words/200)).' min read &nbsp; ';
        }
        if (!empty($o['last_updated'])) {
            $meta .= '🕒 Updated '.esc_html(get_the_modified_date()).' &nbsp; ';
        }
        if (!empty($o['copy_link'])) {
            $meta .= '<button type="button" onclick="navigator.clipboard.writeText(window.location.href);this.innerText=\'Copied!\';">🔗 Copy Link</button>';
        }
        $meta .= '</div>';
        return $meta.$content;
    }
}
