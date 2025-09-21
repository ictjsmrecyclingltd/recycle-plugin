<?php
if (!defined('ABSPATH')) { exit; }
global $wpdb;
$table = RM_Helpers::table('metal_compositions');
$companies = RM_Helpers::table('companies');
$ewastes = RM_Helpers::table('ewastes');

$per_page = 10;
$paged = max(1, absint($_GET['paged'] ?? 1));
$offset = ($paged - 1) * $per_page;

$total = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
$rows  = $wpdb->get_results($wpdb->prepare("SELECT r.*, c.name AS company_name, m.name AS ewaste_name, m.lot_number
 FROM $table r 
 LEFT JOIN $companies c ON r.company_id=c.id
 LEFT JOIN $ewastes m ON r.ewaste_composition_id=m.id
 ORDER BY r.id DESC LIMIT %d OFFSET %d", $per_page, $offset));
$pagination = RM_Helpers::paginate($total, $per_page, $paged, admin_url('admin.php?page=rm_recycle'));

echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__('Metal Compositions', 'recycle-manager') . '</h1>';
echo ' <a href="' . esc_url(admin_url('admin.php?page=rm_recycle&view=edit')) . '" class="page-title-action">' . esc_html__('Add New', 'recycle-manager') . '</a>';
echo '<hr class="wp-header-end" />';

echo '<table class="widefat fixed striped"><thead><tr>
<th>' . esc_html__('Date', 'recycle-manager') . '</th>
<th>' . esc_html__('Company', 'recycle-manager') . '</th>
<th>' . esc_html__('E Waste', 'recycle-manager') . '</th>
<th>' . esc_html__('Lot Number', 'recycle-manager') . '</th>
<th>' . esc_html__('Actions', 'recycle-manager') . '</th>
</tr></thead><tbody>';

if ($rows) {
    foreach ($rows as $r) {
        $edit = admin_url('admin.php?page=rm_recycle&view=edit&id=' . intval($r->id));
        $view = admin_url('admin.php?page=rm_recycle&view=view&id=' . intval($r->id));
        echo '<tr>';
        echo '<td>' . esc_html($r->metal_composition_date) . '<br/><code>' . esc_html($r->slug) . '</code></td>';
        echo '<td>' . esc_html($r->company_name) . '</td>';
        echo '<td>' . esc_html($r->ewaste_name) . '</td>';
        echo '<td>' . esc_html($r->lot_number) . '</td>';
        echo '<td><a class="button button-small" href="' . esc_url($view) . '">' . esc_html__('View', 'recycle-manager') . '</a> ';
        echo '<a class="button button-small" href="' . esc_url($edit) . '">' . esc_html__('Edit', 'recycle-manager') . '</a></td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="5">' . esc_html__('No records found.', 'recycle-manager') . '</td></tr>';
}
echo '</tbody></table>';
echo '<div class="tablenav"><div class="tablenav-pages">' . $pagination . '</div></div>';
echo '</div>';
