<?php
if (! defined('ABSPATH')) {exit;}

add_shortcode('recycle_search', function ($atts) {
    global $wpdb;
    $companies          = RM_Helpers::table('companies');
    $ewastes            = RM_Helpers::table('ewastes');
    $metalComposition = RM_Helpers::table('metal_compositions');

    $uniq     = isset($_GET['uniq']) ? sanitize_text_field($_GET['uniq']) : '';
    $per_page = 10;
    $paged    = max(1, absint($_GET['rpaged'] ?? 1));
    $offset   = ($paged - 1) * $per_page;

    ob_start();

    // Search form
    echo '<form method="get" class="rm-public-form">';
    echo '<label>' . esc_html__('Enter Company UniqId', 'recycle-manager') . '</label> ';
    echo '<input type="text" name="uniq" value="' . esc_attr($uniq) . '"/> ';
    echo '<button type="submit">' . esc_html__('Search', 'recycle-manager') . '</button>';
    echo '</form>';

    if ($uniq) {
        $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM `$companies` WHERE uniqid=%s", $uniq));

        if ($company) {
            echo '<h3>' . esc_html__('Metal Composition List for', 'recycle-manager') . ' ' . esc_html($company->name) . '</h3>';

            // Total for pagination
            $total = (int) $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM `$metalComposition` WHERE company_id=%d",
                $company->id
            ));

            // Get metal compositions and join with ewastes for name:lot_number
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT mc.*, e.name AS ewaste_name, e.lot_number
                    FROM `$metalComposition` mc
                    LEFT JOIN `$ewastes` e ON mc.ewaste_id = e.id
                    WHERE mc.company_id=%d
                    ORDER BY mc.metal_composition_date DESC
                    LIMIT %d OFFSET %d",
                $company->id, $per_page, $offset
            ));

            if ($rows) {
                echo '<ul class="rm-recycle-list">';
                foreach ($rows as $r) {
                    $display_name = ($r->ewaste_name && $r->lot_number) ? $r->ewaste_name . ' (' . $r->lot_number . ')' : $r->slug;
                    $url          = home_url('/metal_compositions/' . $company->slug . '/' . $r->slug);
                    $metalCompositionDateStr = strtotime($r->metal_composition_date);
                    echo '<li><a href="' . esc_url($url) . '">' . esc_html(date('d-M-Y', $metalCompositionDateStr)) . ' : ' . esc_html($display_name) . '</a></li>';
                }
                echo '</ul>';
            } else {
                echo '<p>' . esc_html__('No metal compositions found.', 'recycle-manager') . '</p>';
            }

            // Pagination
            $total_pages = max(1, ceil($total / $per_page));
            if ($total_pages > 1) {
                echo '<div class="rm-pagination">';
                for ($i = 1; $i <= $total_pages; $i++) {
                    // Generate correct link keeping other GET params
                    $link = add_query_arg(array_merge($_GET, ['rpaged' => $i]), get_permalink());
                    echo '<a class="rm-page' . ($i == $paged ? ' current' : '') . '" href="' . esc_url($link) . '">' . intval($i) . '</a> ';
                }
                echo '</div>';
            }

        } else {
            echo '<p>' . esc_html__('No company found with that UniqId.', 'recycle-manager') . '</p>';
        }
    }

    return ob_get_clean();
});
