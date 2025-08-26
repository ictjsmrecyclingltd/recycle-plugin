<?php
if (!defined('ABSPATH')) { exit; }

global $wpdb;
$table = RM_Helpers::table('companies');

$action = isset($_GET['action']) ? sanitize_key($_GET['action']) : '';
if ($action === 'delete' && isset($_GET['id']) && check_admin_referer('rm_company_delete')) {
    $wpdb->delete($table, ['id' => absint($_GET['id'])]);
    echo '<div class="updated"><p>' . esc_html__('Company deleted.', 'recycle-manager') . '</p></div>';
}

$per_page = 10;
$paged = max(1, absint($_GET['paged'] ?? 1));
$offset = ($paged - 1) * $per_page;

$total = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
$rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset));
$pagination = RM_Helpers::paginate($total, $per_page, $paged, admin_url('admin.php?page=rm_companies'));

echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__('Companies', 'recycle-manager') . '</h1>';
echo ' <a href="' . esc_url(admin_url('admin.php?page=rm_companies&view=edit')) . '" class="page-title-action">' . esc_html__('Add New', 'recycle-manager') . '</a>';
echo '<hr class="wp-header-end" />';

echo '<table class="widefat fixed striped"><thead><tr>
<th>' . esc_html__('Name', 'recycle-manager') . '</th>
<th>' . esc_html__('UniqId', 'recycle-manager') . '</th>
<th>' . esc_html__('Contact Person', 'recycle-manager') . '</th>
<th>' . esc_html__('Designation', 'recycle-manager') . '</th>
<th>' . esc_html__('Email', 'recycle-manager') . '</th>
<th>' . esc_html__('Mobile', 'recycle-manager') . '</th>
<th>' . esc_html__('Actions', 'recycle-manager') . '</th>
</tr></thead><tbody>';

if ($rows) {
    foreach ($rows as $r) {
        $edit = admin_url('admin.php?page=rm_companies&view=edit&id=' . intval($r->id));
        $del  = wp_nonce_url(admin_url('admin.php?page=rm_companies&action=delete&id=' . intval($r->id)), 'rm_company_delete');
        echo '<tr>';
        echo '<td><strong>' . esc_html($r->name) . '</strong><br/><code>' . esc_html($r->slug) . '</code></td>';
        echo '<td>' . esc_html($r->uniqid) . '</td>';
        echo '<td>' . esc_html($r->contact_person) . '</td>';
        echo '<td>' . esc_html($r->contact_designation) . '</td>';
        echo '<td>' . esc_html($r->contact_email) . '</td>';
        echo '<td>' . esc_html($r->contact_phone) . '</td>';
        echo '<td><a class="button button-small" href="' . esc_url($edit) . '">' . esc_html__('Edit', 'recycle-manager') . '</a> ';
        echo '<a class="button button-small button-link-delete" href="' . esc_url($del) . '" onclick="return confirm(\'Delete?\')">' . esc_html__('Delete', 'recycle-manager') . '</a></td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="7">' . esc_html__('No companies found.', 'recycle-manager') . '</td></tr>';
}
echo '</tbody></table>';
echo '<div class="tablenav"><div class="tablenav-pages">' . $pagination . '</div></div>';
echo '</div>';
