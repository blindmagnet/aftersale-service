<?php
if (!defined('ABSPATH')) exit;

class ASS_Public {

    public function __construct() {
        if (is_admin()) return;

        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function enqueue_assets() {
        wp_enqueue_style('ass-public', ASS_PLUGIN_URL . 'public/css/public.css', [], ASS_VERSION);
        wp_enqueue_script('ass-public', ASS_PLUGIN_URL . 'public/js/public.js', ['jquery'], ASS_VERSION, true);
        wp_localize_script('ass-public', 'ass_ajax', [
            'url'   => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ass_public_nonce'),
        ]);
    }
}
