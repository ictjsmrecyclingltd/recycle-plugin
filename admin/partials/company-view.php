<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Company_Model();
$row = $model->find(absint($_GET['id']));
if (!$row){ echo '<div class="notice notice-error"><p>Not found</p></div>'; return; }
?>
<div class="wrap">
  <h1><?php echo esc_html($row['name']); ?></h1>
  <div class="rm-grid">
    <div class="rm-card">
      <h2><?php _e('Company Info','recycle-manager'); ?></h2>
      <table class="form-table">
        <tr><th><?php _e('UniqId','recycle-manager'); ?></th><td><?php echo esc_html($row['uniqid']); ?></td></tr>
        <tr><th><?php _e('Address','recycle-manager'); ?></th><td><?php echo nl2br(esc_html($row['address'])); ?></td></tr>
        <tr><th><?php _e('URL','recycle-manager'); ?></th><td><?php echo esc_html($row['url']); ?></td></tr>
        <tr><th><?php _e('Email','recycle-manager'); ?></th><td><?php echo esc_html($row['email']); ?></td></tr>
        <tr><th><?php _e('Phone','recycle-manager'); ?></th><td><?php echo esc_html($row['phone']); ?></td></tr>
        <tr><th><?php _e('Slug','recycle-manager'); ?></th><td><?php echo esc_html($row['slug']); ?></td></tr>
        <tr><th><?php _e('Created By','recycle-manager'); ?></th><td><?php echo esc_html(get_userdata($row['create_id'])->user_login ?? ''); ?></td></tr>
      </table>
    </div>
    <div class="rm-card">
      <h2><?php _e('Contact Person','recycle-manager'); ?></h2>
      <table class="form-table">
        <tr><th><?php _e('Name','recycle-manager'); ?></th><td><?php echo esc_html($row['contact_name']); ?></td></tr>
        <tr><th><?php _e('Designation','recycle-manager'); ?></th><td><?php echo esc_html($row['contact_designation']); ?></td></tr>
        <tr><th><?php _e('Email','recycle-manager'); ?></th><td><?php echo esc_html($row['contact_email']); ?></td></tr>
        <tr><th><?php _e('Phone','recycle-manager'); ?></th><td><?php echo esc_html($row['contact_phone']); ?></td></tr>
      </table>
    </div>
  </div>
  <p><a class="button" href="<?php echo admin_url('admin.php?page=rm_company'); ?>"><?php _e('Back','recycle-manager'); ?></a></p>
</div>
