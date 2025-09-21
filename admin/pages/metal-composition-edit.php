<?php
if (!defined('ABSPATH')) { exit; }
global $wpdb;
$metal_compositions = RM_Helpers::table('metal_compositions');
$companies = RM_Helpers::table('companies');
$ewastes = RM_Helpers::table('ewastes');
$items = RM_Helpers::table('metal_composition_items');

$id = isset($_GET['id']) ? absint($_GET['id']) : 0;
$row = $id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $metal_compositions WHERE id=%d", $id)) : null;
$item_rows = $id ? $wpdb->get_results($wpdb->prepare("SELECT * FROM $items WHERE metal_composition_id=%d ORDER BY id ASC", $id)) : [];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('rm_metal_composition_save')) {
    $metal_composition_date = sanitize_text_field($_POST['metal_composition_date'] ?? '');
    $company_id = absint($_POST['company_id'] ?? 0);
    $ewaste_id = absint($_POST['ewaste_composition_id'] ?? 0);
    if (!$metal_composition_date) $errors[] = __('MetalComposition date is required.', 'recycle-manager');
    if (!$company_id) $errors[] = __('Company is required.', 'recycle-manager');
    if (!$ewaste_id) $errors[] = __('E Waste is required.', 'recycle-manager');

    $data = [
        'metal_composition_date' => $metal_composition_date,
        'company_id' => $company_id,
        'ewaste_composition_id' => $ewaste_id,
        'slug' => sanitize_title($_POST['slug'] ?? ''),
        'updated_at' => RM_Helpers::now(),
    ];
    if (!$data['slug']) $data['slug'] = RM_Helpers::slugify('recycle-' . date_i18n('dmyHis') . '-' . wp_generate_password(4, false));

    if (empty($errors)) {
        if ($row) {
            $wpdb->update($metal_compositions, $data, ['id' => $row->id]);
            $metal_composition_id = $row->id;
        } else {
            $data['created_at'] = RM_Helpers::now();
            $data['create_id'] = get_current_user_id();
            $wpdb->insert($metal_compositions, $data);
            $metal_composition_id = $wpdb->insert_id;
        }

        // Process dynamic items
        $desc = $_POST['item_description'] ?? [];
        $qty  = $_POST['item_quantity'] ?? [];
        $wt   = $_POST['item_weight'] ?? [];
        $rem  = $_POST['item_remark'] ?? [];

        // Remove existing then re-insert (simple approach)
        $wpdb->delete($items, ['metal_composition_id' => $metal_composition_id]);

        $seen = [];
        for ($i=0; $i < count($desc); $i++) {
            $d = sanitize_textarea_field($desc[$i]);
            $q = intval($qty[$i]);
            $w = RM_Helpers::float_non_negative($wt[$i]);
            $r = sanitize_text_field($rem[$i] ?? '');
            $key = md5($d . '|' . $q . '|' . $w . '|' . $r);
            if (isset($seen[$key])) continue; // prevent duplicates
            $seen[$key] = true;
            $wpdb->insert($items, [
                'metal_composition_id' => $metal_composition_id,
                'description' => $d,
                'quantity' => $q,
                'weight_kg' => $w,
                'remark' => $r,
                'slug' => RM_Helpers::slugify(date_i18n('dmyHis') . '-' . wp_generate_password(4, false)),
                'create_id' => get_current_user_id(),
                'created_at' => RM_Helpers::now(),
                'updated_at' => RM_Helpers::now(),
            ]);
        }

        echo '<div class="updated"><p>' . esc_html__('MetalComposition saved.', 'recycle-manager') . '</p></div>';
        $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM $metal_compositions WHERE id=%d", $metal_composition_id));
        $item_rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM $items WHERE metal_composition_id=%d ORDER BY id ASC", $metal_composition_id));
    } else {
        echo '<div class="error"><p>' . implode('<br/>', array_map('esc_html', $errors)) . '</p></div>';
    }
}

// selects
$company_rows = $wpdb->get_results("SELECT id, name FROM $companies ORDER BY name ASC");
$ewaste_rows   = $wpdb->get_results("SELECT m.id, m.name, m.lot_number, c.name AS company_name FROM $ewastes m LEFT JOIN $companies c ON m.company_id=c.id ORDER BY m.id DESC");

$row = $row ?: (object)[
    'metal_composition_date' => date('Y-m-d'),
    'company_id' => 0,
    'ewaste_composition_id' => 0,
    'slug' => '',
];

echo '<div class="wrap"><h1>' . ($id ? esc_html__('Edit MetalComposition', 'recycle-manager') : esc_html__('Add MetalComposition', 'recycle-manager')) . '</h1>';
echo '<form method="post" class="rm-form">';
wp_nonce_field('rm_metal_composition_save');

echo '<div class="card p-3 mb-3">';
echo '<div class="row"><div class="col-md-3"><label class="form-label">MetalComposition date*</label><input name="metal_composition_date" type="date" class="form-control" value="'.esc_attr($row->metal_composition_date).'"/></div>';
echo '<div class="col-md-4"><label class="form-label">Company*</label><select name="company_id" class="form-select rm-select2"><option value="">Select company</option>';
foreach ($company_rows as $c) echo '<option value="'.intval($c->id).'" '.selected($row->company_id, $c->id, false).'>'.esc_html($c->name).'</option>';
echo '</select></div>';
echo '<div class="col-md-5"><label class="form-label">E Waste*</label><select name="ewaste_composition_id" class="form-select rm-select2"><option value="">Select ewaste</option>';
foreach ($ewaste_rows as $m) echo '<option value="'.intval($m->id).'" '.selected($row->ewaste_composition_id, $m->id, false).'>'.esc_html($m->company_name.' - '.$m->name.' ('.$m->lot_number.')').'</option>';
echo '</select></div></div>';
echo '<div class="mt-3"><label class="form-label">Slug (Read Only)</label><input name="slug" type="text" class="form-control" value="'.esc_attr($row->slug).'" readonly/></div>';
echo '</div>';

// Items section
echo '<div class="card p-3"><h2>' . esc_html__('MetalComposition Items', 'recycle-manager') . '</h2>';
echo '<div id="rm-items">';
if ($item_rows) {
    foreach ($item_rows as $it) {
        echo '<div class="rm-item row g-2 align-items-end mb-2">';
        echo '<div class="col-md-5"><label class="form-label">Description</label><textarea name="item_description[]" class="form-control">'.esc_textarea($it->description).'</textarea></div>';
        echo '<div class="col-md-2"><label class="form-label">Quantity*</label><input name="item_quantity[]" type="number" class="form-control" value="'.esc_attr($it->quantity).'" required/></div>';
        echo '<div class="col-md-2"><label class="form-label">Weight (Kg)*</label><input name="item_weight[]" type="number" step="0.001" min="0" class="form-control" value="'.esc_attr($it->weight_kg).'" required/></div>';
        echo '<div class="col-md-2"><label class="form-label">Remark</label><input name="item_remark[]" type="text" class="form-control" value="'.esc_attr($it->remark).'"/></div>';
        echo '<div class="col-md-1"><button type="button" class="button rm-remove-item">-</button></div>';
        echo '</div>';
    }
} else {
    echo '<div class="rm-item row g-2 align-items-end mb-2">';
    echo '<div class="col-md-5"><label class="form-label">Description</label><textarea name="item_description[]" class="form-control"></textarea></div>';
    echo '<div class="col-md-2"><label class="form-label">Quantity*</label><input name="item_quantity[]" type="number" class="form-control" value="1" required/></div>';
    echo '<div class="col-md-2"><label class="form-label">Weight (Kg)*</label><input name="item_weight[]" type="number" step="0.001" min="0" class="form-control" value="0" required/></div>';
    echo '<div class="col-md-2"><label class="form-label">Remark</label><input name="item_remark[]" type="text" class="form-control"/></div>';
    echo '<div class="col-md-1"><button type="button" class="button rm-remove-item">-</button></div>';
    echo '</div>';
}
echo '</div>';
echo '<p><button type="button" class="button button-secondary" id="rm-add-item">+ ' . esc_html__('Add Item', 'recycle-manager') . '</button></p>';
echo '</div>';

echo '<p class="submit mt-3"><button type="submit" class="button button-primary">' . esc_html__('Save All', 'recycle-manager') . '</button> ';
echo '<a class="button" href="' . esc_url(admin_url('admin.php?page=rm_recycle')) . '">' . esc_html__('Back to list', 'recycle-manager') . '</a></p>';
echo '</form></div>';
