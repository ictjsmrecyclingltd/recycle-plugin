<?php
if (!defined('ABSPATH')) { exit; }

add_shortcode('recycle_search', function($atts){
    global $wpdb;
    $companies = RM_Helpers::table('companies');
    $metal_compositions  = RM_Helpers::table('metal_compositions');
    $items     = RM_Helpers::table('metal_composition_items');

    $uniq = isset($_GET['uniq']) ? sanitize_text_field($_GET['uniq']) : '';
    $per_page = 10;
    $paged = max(1, absint($_GET['rpaged'] ?? 1));
    $offset = ($paged - 1) * $per_page;

    ob_start();
    echo '<form method="get" class="rm-public-form">';
    echo '<label>' . esc_html__('Enter Company UniqId', 'recycle-manager') . '</label> ';
    echo '<input type="text" name="uniq" value="' . esc_attr($uniq) . '"/> ';
    echo '<button type="submit">' . esc_html__('Search', 'recycle-manager') . '</button>';
    echo '</form>';

    if ($uniq) {
        $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE uniqid=%s", $uniq));
        if ($company) {
            echo '<h3>' . esc_html__('Metal Composition List for', 'recycle-manager') . ' ' . esc_html($company->name) . '</h3>';
            $total = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $metal_compositions WHERE company_id=%d", $company->id));
            $rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM $metal_compositions WHERE company_id=%d ORDER BY metal_composition_date DESC LIMIT %d OFFSET %d", $company->id, $per_page, $offset));

            echo '<ul class="rm-recycle-list">';
            foreach ($rows as $r) {
                $url = home_url('/metal_compositions/' . $company->slug . '/' . $r->slug);
                echo '<li><a href="' . esc_url($url) . '">' . esc_html($r->metal_composition_date) . ' - ' . esc_html($r->slug) . '</a></li>';
            }
            echo '</ul>';

            // pagination
            $total_pages = max(1, ceil($total / $per_page));
            if ($total_pages > 1) {
                echo '<div class="rm-pagination">';
                for ($i=1; $i<=$total_pages; $i++) {
                    $link = add_query_arg(['uniq' => $uniq, 'rpaged' => $i], get_permalink());
                    echo '<a class="rm-page' . ($i==$paged?' current':'') . '" href="' . esc_url($link) . '">' . intval($i) . '</a> ';
                }
                echo '</div>';
            }
        } else {
            echo '<p>' . esc_html__('No company found with that UniqId.', 'recycle-manager') . '</p>';
        }
    }
    return ob_get_clean();
});

// Router templates for pretty URLs
add_action('init', function(){
    // Create page "metal_compositions" if not exists (once)
    if (!get_option('rm_metal_compositions_page_created')) {
        $page_id = wp_insert_post([
            'post_title' => 'metal_compositions',
            'post_name'  => 'metal_compositions',
            'post_type'  => 'page',
            'post_status'=> 'publish',
            'post_content' => '[metal_composition_search]',
        ]);
        if ($page_id && !is_wp_error($page_id)) {
            update_option('rm_metal_compositions_page_created', $page_id);
        }
    }
});

// public templates
add_action('init', function(){
    $tpl_dir = RM_DIR . 'public/shortcodes/templates';
    if (!file_exists($tpl_dir)) {
        mkdir($tpl_dir, 0777, true);
    }
});
