<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Disposal_Model();
$item_model = new RM_Disposal_Item_Model();
$metal_model = new RM_Metal_Model();
$company_model = new RM_Company_Model();
$row = $model->find(absint($_GET['id']));
if (!$row){ echo '<div class="notice notice-error"><p>Not found</p></div>'; return; }
$company = $company_model->find($row['company_id']);
$metal = $metal_model->find($row['metal_id']);
$items = $item_model->by_disposal($row['id'], 1, 10);
?>
<div class="wrap">
  <h1><?php _e('Disposal Detail','recycle-manager'); ?></h1>
  <div class="rm-grid">
    <div class="rm-card">
      <h2><?php _e('Disposal Info','recycle-manager'); ?></h2>
      <table class="form-table">
        <tr><th><?php _e('Date','recycle-manager'); ?></th><td><?php echo esc_html($row['disposal_date']); ?></td></tr>
        <tr><th><?php _e('Company','recycle-manager'); ?></th><td><?php echo esc_html($company['name'] ?? ''); ?></td></tr>
        <tr><th><?php _e('Metal','recycle-manager'); ?></th><td><?php echo esc_html(($metal['name'] ?? '') . ' - ' . ($metal['lot_number'] ?? '')); ?></td></tr>
        <tr><th><?php _e('Slug','recycle-manager'); ?></th><td><?php echo esc_html($row['slug']); ?></td></tr>
        <tr><th><?php _e('Created By','recycle-manager'); ?></th><td><?php echo esc_html(get_userdata($row['create_id'])->user_login ?? ''); ?></td></tr>
      </table>
    </div>
    <div class="rm-card">
      <h2><?php _e('Disposal Items','recycle-manager'); ?></h2>
      <table class="wp-list-table widefat striped">
        <thead><tr><th><?php _e('Description','recycle-manager'); ?></th><th><?php _e('Qty','recycle-manager'); ?></th><th><?php _e('Weight (Kg)','recycle-manager'); ?></th><th><?php _e('Remark','recycle-manager'); ?></th></tr></thead>
        <tbody>
          <?php foreach ($items['rows'] as $it): ?>
            <tr><td><?php echo esc_html($it['description']); ?></td><td><?php echo esc_html($it['quantity']); ?></td><td><?php echo esc_html($it['weight_kg']); ?></td><td><?php echo esc_html($it['remark']); ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <p><a class="button" href="<?php echo admin_url('admin.php?page=rm_disposal'); ?>"><?php _e('Back','recycle-manager'); ?></a></p>
</div>
