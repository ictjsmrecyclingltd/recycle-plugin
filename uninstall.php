<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete CPT posts
$recycles = get_posts([
    'post_type' => 'recycle',
    'numberposts' => -1,
    'post_status' => 'any',
]);

foreach ($recycles as $recycle) {
    wp_delete_post($recycle->ID, true);
}

// Delete terms and meta for seller, brand, item taxonomies
function delete_terms_and_meta($taxonomy) {
    $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
    foreach ($terms as $term) {
        wp_delete_term($term->term_id, $taxonomy);
    }
}

delete_terms_and_meta('seller');
delete_terms_and_meta('brand');
delete_terms_and_meta('item');
