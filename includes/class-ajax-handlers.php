<?php
if (!defined('ABSPATH')) exit;

class Ajax_Handlers {
    public function __construct() {
        add_action('wp_ajax_rm_search_terms', [$this, 'search_terms']);
    }

    public function search_terms() {
        check_ajax_referer('rm_search_terms_nonce', 'nonce');

        $taxonomy = sanitize_text_field($_GET['taxonomy'] ?? '');
        $search = sanitize_text_field($_GET['q'] ?? '');

        if (!in_array($taxonomy, ['seller', 'brand'])) {
            wp_send_json([]);
        }

        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false,
            'name__like' => $search,
            'number' => 10,
        ]);

        $results = [];
        foreach ($terms as $term) {
            $results[] = [
                'id' => $term->term_id,
                'text' => $term->name,
            ];
        }

        wp_send_json($results);
    }
}
