<?php
if (!defined('ABSPATH')) { exit; }

global $wpdb;
$table = RM_Helpers::table('companies');

$id = isset($_GET['id']) ? absint($_GET['id']) : 0;
$company = $id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id)) : null;

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('rm_company_save')) {

    $name = RM_Helpers::sanitize_text($_POST['name'] ?? '');
    if (!$name) $errors[] = __('Name is required.', 'recycle-manager');

    $data = [
        'name' => $name,
        'description' => sanitize_textarea_field($_POST['description'] ?? ''),
        'uniqid' => sanitize_text_field($_POST['uniqid'] ?? ''),
        'address' => sanitize_textarea_field($_POST['address'] ?? ''),
        'url' => sanitize_text_field($_POST['url'] ?? ''),
        'email' => sanitize_text_field($_POST['email'] ?? ''),
        'phone' => sanitize_text_field($_POST['phone'] ?? ''),
        'thumbnail' => sanitize_text_field($_POST['thumbnail'] ?? ''),
        'slug' => sanitize_title($_POST['slug'] ?? ''),
        'contact_person' => RM_Helpers::sanitize_text($_POST['contact_person'] ?? ''),
        'contact_designation' => RM_Helpers::sanitize_text($_POST['contact_designation'] ?? ''),
        'contact_email' => sanitize_text_field($_POST['contact_email'] ?? ''),
        'contact_phone' => sanitize_text_field($_POST['contact_phone'] ?? ''),
        'updated_at' => RM_Helpers::now(),
    ];

    if (!$data['slug']) $data['slug'] = RM_Helpers::slugify($name . '-' . date_i18n('dmyHis') . '-' . wp_generate_password(4, false));
    if (!$data['uniqid']) $data['uniqid'] = strtoupper(RM_Helpers::generate_unique('C-'));
    if (!RM_Helpers::validate_url($data['url'])) $errors[] = __('URL is invalid.', 'recycle-manager');
    if (!RM_Helpers::validate_email($data['email'])) $errors[] = __('Email is invalid.', 'recycle-manager');
    if (!RM_Helpers::validate_phone($data['phone'])) $errors[] = __('Phone is invalid.', 'recycle-manager');
    if (!RM_Helpers::validate_email($data['contact_email'])) $errors[] = __('Contact Email is invalid.', 'recycle-manager');
    if (!RM_Helpers::validate_phone($data['contact_phone'])) $errors[] = __('Contact Phone is invalid.', 'recycle-manager');

    if (empty($errors)) {
        if ($company) {
            $wpdb->update($table, $data, ['id' => $company->id]);
            echo '<div class="updated"><p>' . esc_html__('Company updated.', 'recycle-manager') . '</p></div>';
        } else {
            $data['created_at'] = RM_Helpers::now();
            $data['create_id'] = get_current_user_id();
            $wpdb->insert($table, $data);
            $id = $wpdb->insert_id;
            echo '<div class="updated"><p>' . esc_html__('Company created.', 'recycle-manager') . '</p></div>';
            $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
        }
    } else {
        echo '<div class="error"><p>' . implode('<br/>', array_map('esc_html', $errors)) . '</p></div>';
    }
}

$company = $company ?: (object)[
    'name' => '',
    'description' => '',
    'uniqid' => '',
    'address' => '',
    'url' => '',
    'email' => '',
    'phone' => '',
    'thumbnail' => '',
    'slug' => '',
    'contact_person' => '',
    'contact_designation' => '',
    'contact_email' => '',
    'contact_phone' => '',
];

echo '<div class="wrap"><h1>' . ($id ? esc_html__('Edit Company', 'recycle-manager') : esc_html__('Add Company', 'recycle-manager')) . '</h1>';
echo '<form method="post" class="rm-form">';
wp_nonce_field('rm_company_save');

echo '<div class="container-fluid"><div class="row g-4">';
// Company info
echo '<div class="col-md-6"><div class="card p-3">';
echo '<h2>' . esc_html__('Company Info', 'recycle-manager') . '</h2>';
echo '<div class="mb-3"><label class="form-label">Name*</label><input name="name" type="text" class="form-control" value="' . esc_attr($company->name) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control">' . esc_textarea($company->description) . '</textarea></div>';
echo '<div class="mb-3"><label class="form-label">UniqId (Read Only)</label><input name="uniqid" type="text" class="form-control" value="' . esc_attr($company->uniqid) . '" readonly/></div>';
echo '<div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control">' . esc_textarea($company->address) . '</textarea></div>';
echo '<div class="mb-3"><label class="form-label">URL</label><input name="url" type="url" class="form-control" value="' . esc_attr($company->url) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="' . esc_attr($company->email) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Phone/Mobile</label><input name="phone" type="text" class="form-control" value="' . esc_attr($company->phone) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Thumbnail (Media URL)</label><input name="thumbnail" type="text" class="form-control" value="' . esc_attr($company->thumbnail) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Slug (Read Only)</label><input name="slug" type="text" class="form-control" value="' . esc_attr($company->slug) . '" readonly/></div>';
echo '</div></div>';

// Contact info
echo '<div class="col-md-6"><div class="card p-3">';
echo '<h2>' . esc_html__('Contact Person Info', 'recycle-manager') . '</h2>';
echo '<div class="mb-3"><label class="form-label">Contact person</label><input name="contact_person" type="text" class="form-control" value="' . esc_attr($company->contact_person) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Designation</label><input name="contact_designation" type="text" class="form-control" value="' . esc_attr($company->contact_designation) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Email</label><input name="contact_email" type="email" class="form-control" value="' . esc_attr($company->contact_email) . '"/></div>';
echo '<div class="mb-3"><label class="form-label">Phone/Mobile</label><input name="contact_phone" type="text" class="form-control" value="' . esc_attr($company->contact_phone) . '"/></div>';
echo '</div></div>';
echo '</div></div>';

echo '<p class="submit"><button type="submit" class="button button-primary">' . esc_html__('Save', 'recycle-manager') . '</button> ';
echo '<a class="button" href="' . esc_url(admin_url('admin.php?page=rm_companies')) . '">' . esc_html__('Back to list', 'recycle-manager') . '</a></p>';
echo '</form></div>';
