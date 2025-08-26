<?php
if (!defined('ABSPATH')) { exit; }

global $wpdb;
$table = RM_Helpers::table('metal_compositions');
$companies = RM_Helpers::table('companies');

$id = isset($_GET['id']) ? absint($_GET['id']) : 0;
$row = $id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id)) : null;

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('rm_metal_save')) {
    $name = RM_Helpers::sanitize_text($_POST['name'] ?? '');
    if (!$name) $errors[] = __('Name is required.', 'recycle-manager');

    $company_id = absint($_POST['company_id'] ?? 0);
    if (!$company_id) $errors[] = __('Company is required.', 'recycle-manager');

    $data = [
        'name' => $name,
        'description' => sanitize_textarea_field($_POST['description'] ?? ''),
        'lot_number' => sanitize_text_field($_POST['lot_number'] ?? ''),
        'company_id' => $company_id,
        'weight_kg' => RM_Helpers::float_non_negative($_POST['weight_kg'] ?? 0),
        'slug' => sanitize_title($_POST['slug'] ?? ''),
        'updated_at' => RM_Helpers::now(),
    ];

    if (!$data['slug']) $data['slug'] = RM_Helpers::slugify($name . '-' . date_i18n('dmyHis') . '-' . wp_generate_password(4, false));
    if (!$data['lot_number']) $data['lot_number'] = strtoupper(RM_Helpers::generate_unique('LOT-'));

    if (empty($errors)) {
        if ($row) {
            $wpdb->update($table, $data, ['id' => $row->id]);
            echo '<div class="updated"><p>' . esc_html__('Metal Composition updated.', 'recycle-manager') . '</p></div>';
        } else {
            $data['created_at'] = RM_Helpers::now();
            $data['create_id'] = get_current_user_id();
            $wpdb->insert($table, $data);
            $id = $wpdb->insert_id;
            echo '<div class="updated"><p>' . esc_html__('Metal Composition created.', 'recycle-manager') . '</p></div>';
            $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
        }
    } else {
        echo '<div class="error"><p>' . implode('<br/>', array_map('esc_html', $errors)) . '</p></div>';
    }
}

$row = $row ?: (object)[
    'name' => '',
    'description' => '',
    'lot_number' => '',
    'company_id' => 0,
    'weight_kg' => 0,
    'slug' => '',
];

// Companies for select
$company_rows = $wpdb->get_results("SELECT id, name FROM $companies ORDER BY name ASC");

echo '<div class="wrap"><h1>' . ($id ? esc_html__('Edit Metal Composition', 'recycle-manager') : esc_html__('Add Metal Composition', 'recycle-manager')) . '</h1>';
echo '<form method="post" class="rm-form">';
wp_nonce_field('rm_metal_save');

echo '<div class="card p-3">';
echo '<div class="mb-3"><label class="form-label">Name*</label><input name="name" type="text" class="form-control" value="' . esc_attr($row->name) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control">' . esc_textarea($row->description) . '</textarea></div>';
echo '<div class="mb-3"><label class="form-label">Lot Number (Auto if empty)</label><input name="lot_number" type="text" class="form-control" value="' . esc_attr($row->lot_number) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Company*</label><select name="company_id" class="form-select rm-select2"><option value="">Select company</option>';
foreach ($company_rows as $c) {
    echo '<option value="'.intval($c->id).'" '.selected($row->company_id, $c->id, false).'>'.esc_html($c->name).'</option>';
}
echo '</select></div>';
echo '<div class="mb-3"><label class="form-label">Weight (Kg)</label><input name="weight_kg" type="number" step="0.001" min="0" class="form-control" value="' . esc_attr($row->weight_kg) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Slug (Read Only)</label><input name="slug" type="text" class="form-control" value="' . esc_attr($row->slug) . '" readonly/></div>';
echo '</div>';

echo '<p class="submit"><button type="submit" class="button button-primary">' . esc_html__('Save', 'recycle-manager') . '</button> ';
echo '<a class="button" href="' . esc_url(admin_url('admin.php?page=rm_metals')) . '">' . esc_html__('Back to list', 'recycle-manager') . '</a></p>';
echo '</form></div>';
