<?php
if (!defined('ABSPATH')) { exit; }
global $wpdb;
$metal_compositions = RM_Helpers::table('metal_compositions');
$companies = RM_Helpers::table('companies');
$ewastes = RM_Helpers::table('ewastes');
$items = RM_Helpers::table('metal_composition_items');

$id = isset($_GET['id']) ? absint($_GET['id']) : 0;
$r = $wpdb->get_row($wpdb->prepare("SELECT * FROM $metal_compositions WHERE id=%d", $id));
if (!$r) { echo '<div class="wrap"><p>' . esc_html__('Not found.', 'recycle-manager') . '</p></div>'; return; }

$c = $wpdb->get_row($wpdb->prepare("SELECT * FROM $companies WHERE id=%d", $r->company_id));
$m = $wpdb->get_row($wpdb->prepare("SELECT * FROM $ewastes WHERE id=%d", $r->ewaste_composition_id));
$creator = $r->create_id ? get_user_by('id', $r->create_id) : null;

echo '<div class="wrap"><h1>' . esc_html__('MetalComposition Details', 'recycle-manager') . '</h1>';
echo '<div class="row g-4">';
echo '<div class="col-md-6"><div class="card p-3"><h2>MetalComposition Info</h2>';
echo '<p><strong>Date:</strong> ' . esc_html($r->metal_composition_date) . '</p>';
echo '<p><strong>Slug:</strong> <code>' . esc_html($r->slug) . '</code></p>';
echo '<p><strong>Created by:</strong> ' . ($creator ? esc_html($creator->display_name) : '-') . '</p>';
echo '<p><strong>Company:</strong> ' . esc_html($c ? $c->name : '-') . '</p>';
echo '<p><strong>E Waste:</strong> ' . esc_html($m ? ($m->name . ' / ' . $m->lot_number) : '-') . '</p>';
echo '</div></div>';

echo '<div class="col-md-6"><div class="card p-3"><h2>Company Contact</h2>';
if ($c) {
    echo '<p><strong>Contact:</strong> ' . esc_html($c->contact_person) . ' (' . esc_html($c->contact_designation) . ')</p>';
    echo '<p><strong>Email:</strong> ' . esc_html($c->contact_email) . '</p>';
    echo '<p><strong>Phone:</strong> ' . esc_html($c->contact_phone) . '</p>';
}
echo '</div></div>';
echo '</div>';

echo '<div class="card p-3 mt-4"><h2>' . esc_html__('MetalComposition Items', 'recycle-manager') . '</h2>';
$per_page = 10;
$paged = max(1, absint($_GET['paged'] ?? 1));
$offset = ($paged - 1) * $per_page;
$total = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $items WHERE metal_composition_id=%d", $id));
$rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM $items WHERE metal_composition_id=%d ORDER BY id DESC LIMIT %d OFFSET %d", $id, $per_page, $offset));
$pagination = RM_Helpers::paginate($total, $per_page, $paged, admin_url('admin.php?page=rm_recycle&view=view&id=' . intval($id)));

echo '<table class="widefat fixed striped"><thead><tr>
<th>Description</th><th>Quantity</th><th>Weight (Kg)</th><th>Remark</th></tr></thead><tbody>';
if ($rows) {
    foreach ($rows as $it) {
        echo '<tr><td>' . esc_html($it->description) . '</td><td>' . esc_html($it->quantity) . '</td><td>' . esc_html($it->weight_kg) . '</td><td>' . esc_html($it->remark) . '</td></tr>';
    }
} else {
    echo '<tr><td colspan="4">No items.</td></tr>';
}
echo '</tbody></table>';
echo '<div class="tablenav"><div class="tablenav-pages">' . $pagination . '</div></div>';
echo '</div>';
echo '<p><a class="button" href="' . esc_url(admin_url('admin.php?page=rm_recycle')) . '">Back to list</a></p>';
echo '</div>';
