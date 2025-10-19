<?php
if (!defined('ABSPATH')) { exit; }
global $wpdb;

$companies = RM_Helpers::table('companies');
$metal_compositions  = RM_Helpers::table('metal_compositions');
$items     = RM_Helpers::table('metal_composition_items');
$ewastes    = RM_Helpers::table('ewastes');

$company_slug = get_query_var('rm_company_slug');
$metal_composition_slug = get_query_var('rm_metal_composition_slug');

if ($company_slug && !$metal_composition_slug) {
    // /metal_compositions/{company}
    $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE slug=%s", $company_slug));
    if (!$company) { status_header(404); echo 'Not found'; return; }
    $per_page = 10;
    $paged = max(1, absint($_GET['rpaged'] ?? 1));
    $offset = ($paged - 1) * $per_page;
    $total = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $metal_compositions WHERE company_id=%d", $company->id));
    $rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM $metal_compositions WHERE company_id=%d ORDER BY metal_composition_date DESC LIMIT %d OFFSET %d", $company->id, $per_page, $offset));

    echo '<div class="rm-public"><h2>Metal Compositions for ' . esc_html($company->name) . '</h2>';
    echo '<ul>';
    foreach ($rows as $r) {
        $url = home_url('/metal_compositions/' . $company->slug . '/' . $r->slug);
        echo '<li><a href="'.esc_url($url).'">'.esc_html($r->metal_composition_date).' - '.esc_html($r->slug).'</a></li>';
    }
    echo '</ul>';
    $total_pages = max(1, ceil($total / $per_page));
    if ($total_pages > 1) {
        echo '<div class="rm-pagination">';
        for ($i=1; $i<=$total_pages; $i++) {
            $link = add_query_arg(['rpaged' => $i], home_url('/metal_compositions/' . $company->slug . '/'));
            echo '<a class="rm-page' . ($i==$paged?' current':'') . '" href="' . esc_url($link) . '">' . intval($i) . '</a> ';
        }
        echo '</div>';
    }
    echo '</div>';
    return;
}

if ($company_slug && $metal_composition_slug) {
    // /metal_compositions/{company}/{recycle}
    $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE slug=%s", $company_slug));
    $recycle = $wpdb->get_row($wpdb->prepare("SELECT * FROM $metal_compositions WHERE slug=%s", $metal_composition_slug));
    if (!$company || !$recycle || $recycle->company_id != $company->id) { status_header(404); echo 'Not found'; return; }
    $ewaste = $wpdb->get_row($wpdb->prepare("SELECT * FROM $ewastes WHERE id=%d", $recycle->ewaste_id));
    $creator = $recycle->create_id ? get_user_by('id', $recycle->create_id) : null;

    echo '<div class="rm-public">';
    echo '<h2>E-waste Completation Report</h2>';
    echo '<p><strong>Name:</strong> ' . esc_html($company->name) . '</p>';
    echo '<p><strong>UniqId:</strong> ' . esc_html($company->uniqid) . '</p>';
    echo '<p><strong>Contact:</strong> ' . esc_html($company->contact_person) . ' (' . esc_html($company->contact_designation) . ')</p>';
    echo '<p><strong>Email:</strong> ' . esc_html($company->contact_email) . '</p>';
    echo '<p><strong>Phone:</strong> ' . esc_html($company->contact_phone) . '</p>';

    echo '<h2>E-waste Information</h2>';
    echo '<p><strong>Date:</strong> ' . esc_html($recycle->metal_composition_date) . '</p>';// formate it as 10-Dec-2025 whtih it metal_composition_date not empty
    echo '<p><strong>E Waste:</strong> ' . esc_html($ewaste ? $ewaste->name : '-') . '</p>';
    echo '<p><strong>Lot Number:</strong> ' . esc_html($ewaste ? $ewaste->lot_number : '-') . '</p>';
    echo '<p><strong>Weight (Kg):</strong> ' . esc_html($ewaste ? $ewaste->weight_kg : '-') . '</p>';

    // Items with pagination
    $per_page = 10;
    $paged = max(1, absint($_GET['ipaged'] ?? 1));
    $offset = ($paged - 1) * $per_page;
    $total = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $items WHERE metal_composition_id=%d", $recycle->id));
    $rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM $items WHERE metal_composition_id=%d ORDER BY id DESC LIMIT %d OFFSET %d", $recycle->id, $per_page, $offset));

    echo '<h3>Metal Composition Items</h3>';
    echo '<table class="rm-table"><thead><tr><th>Description</th><th>Quantity</th><th>Weight (Kg)</th><th>Remark</th></tr></thead><tbody>';
    if ($rows) {
        foreach ($rows as $it) {
            echo '<tr><td>' . esc_html($it->description) . '</td><td>' . esc_html($it->quantity) . '</td><td>' . esc_html($it->weight_kg) . '</td><td>' . esc_html($it->remark) . '</td></tr>';
        }
    } else {
        echo '<tr><td colspan="4">No items.</td></tr>';
    }
    echo '</tbody></table>';

    $total_pages = max(1, ceil($total / $per_page));
    if ($total_pages > 1) {
        echo '<div class="rm-pagination">';
        for ($i=1; $i<=$total_pages; $i++) {
            $link = add_query_arg(['ipaged' => $i], home_url('/metal_compositions/' . $company->slug . '/' . $recycle->slug));
            echo '<a class="rm-page' . ($i==$paged?' current':'') . '" href="' . esc_url($link) . '">' . intval($i) . '</a> ';
        }
        echo '</div>';
    }

    echo '</div>';
    return;
}

status_header(404);
echo 'Not found';
