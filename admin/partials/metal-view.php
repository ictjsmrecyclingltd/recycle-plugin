<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Metal_Model();
$row = $model->find(absint($_GET['id']));
if (!$row){ echo '<div class="notice notice-error"><p>Not found</p></div>'; return; }
$company = (new RM_Company_Model())->find($row['company_id']);
?>
<div class="wrap">
  <h1><?php echo esc_html($row['name']); ?></h1>
  <table class="form-table">
    <tr><th><?php _e('Lot Number','recycle-manager'); ?></th><td><?php echo esc_html($row['lot_number']); ?></td></tr>
    <tr><th><?php _e('Company','recycle-manager'); ?></th><td><?php echo esc_html($company['name'] ?? ''); ?></td></tr>
    <tr><th><?php _e('Weight (Kg)','recycle-manager'); ?></th><td><?php echo esc_html($row['weight_kg']); ?></td></tr>
    <tr><th><?php _e('Slug','recycle-manager'); ?></th><td><?php echo esc_html($row['slug']); ?></td></tr>
    <tr><th><?php _e('Created By','recycle-manager'); ?></th><td><?php echo esc_html(get_userdata($row['create_id'])->user_login ?? ''); ?></td></tr>
  </table>
  <p><a class="button" href="<?php echo admin_url('admin.php?page=rm_metal'); ?>"><?php _e('Back','recycle-manager'); ?></a></p>
</div>
