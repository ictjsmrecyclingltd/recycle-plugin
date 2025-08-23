<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Company_Model();
$is_edit = isset($_GET['action']) && $_GET['action']==='edit';
$row = $is_edit ? $model->find(absint($_GET['id'])) : null;

if ($_SERVER['REQUEST_METHOD']==='POST' && check_admin_referer('rm_company_save')){
    $data = $_POST;
    if ($is_edit){
        $res = $model->update($row['id'], $data);
        if (is_wp_error($res)) RM_Helpers::admin_notice($res->get_error_message(),'error');
        else { RM_Helpers::admin_notice(__('Updated','recycle-manager')); $row = $model->find($row['id']); }
    } else {
        $id = $model->create($data);
        if (is_wp_error($id)) RM_Helpers::admin_notice($id->get_error_message(),'error');
        else { RM_Helpers::admin_notice(__('Created','recycle-manager')); $row = $model->find($id); $is_edit=true; }
    }
}
?>
<div class="wrap">
  <h1><?php echo $is_edit ? __('Edit Company','recycle-manager') : __('Add Company','recycle-manager'); ?></h1>
  <form method="post">
    <?php wp_nonce_field('rm_company_save'); ?>
    <div class="rm-grid">
      <div class="rm-card">
        <h2><?php _e('Company Info','recycle-manager'); ?></h2>
        <table class="form-table">
          <tr><th><label><?php _e('Name','recycle-manager'); ?></label></th><td><input name="name" type="text" class="regular-text" value="<?php echo esc_attr($row['name'] ?? ''); ?>" required maxlength="255"/></td></tr>
          <tr><th><label><?php _e('Description','recycle-manager'); ?></label></th><td><textarea name="description" rows="3" class="large-text"><?php echo esc_textarea($row['description'] ?? ''); ?></textarea></td></tr>
          <tr><th><label><?php _e('UniqId','recycle-manager'); ?></label></th><td><input name="uniqid" type="text" class="regular-text" value="<?php echo esc_attr($row['uniqid'] ?? ''); ?>" maxlength="255" readonly/></td></tr>
          <tr><th><label><?php _e('Address','recycle-manager'); ?></label></th><td><textarea name="address" rows="2" class="large-text"><?php echo esc_textarea($row['address'] ?? ''); ?></textarea></td></tr>
          <tr><th><label><?php _e('URL','recycle-manager'); ?></label></th><td><input name="url" type="url" class="regular-text" value="<?php echo esc_attr($row['url'] ?? ''); ?>"/></td></tr>
          <tr><th><label><?php _e('Email','recycle-manager'); ?></label></th><td><input name="email" type="email" class="regular-text" value="<?php echo esc_attr($row['email'] ?? ''); ?>"/></td></tr>
          <tr><th><label><?php _e('Phone/Mobile','recycle-manager'); ?></label></th><td><input name="phone" type="text" class="regular-text" value="<?php echo esc_attr($row['phone'] ?? ''); ?>"/></td></tr>
          <tr><th><label><?php _e('Thumbnail (Attachment ID)','recycle-manager'); ?></label></th><td><input name="thumbnail" type="number" value="<?php echo esc_attr($row['thumbnail'] ?? ''); ?>"/><p class="description"><?php _e('Select from media library and paste attachment ID','recycle-manager'); ?></p></td></tr>
          <tr><th><label><?php _e('Slug','recycle-manager'); ?></label></th><td><input name="slug" type="text" class="regular-text" value="<?php echo esc_attr($row['slug'] ?? ''); ?>" readonly/></td></tr>
        </table>
      </div>
      <div class="rm-card">
        <h2><?php _e('Contact Person','recycle-manager'); ?></h2>
        <table class="form-table">
          <tr><th><label><?php _e('Name','recycle-manager'); ?></label></th><td><input name="contact_name" type="text" class="regular-text" value="<?php echo esc_attr($row['contact_name'] ?? ''); ?>"/></td></tr>
          <tr><th><label><?php _e('Designation','recycle-manager'); ?></label></th><td><input name="contact_designation" type="text" class="regular-text" value="<?php echo esc_attr($row['contact_designation'] ?? ''); ?>"/></td></tr>
          <tr><th><label><?php _e('Email','recycle-manager'); ?></label></th><td><input name="contact_email" type="email" class="regular-text" value="<?php echo esc_attr($row['contact_email'] ?? ''); ?>"/></td></tr>
          <tr><th><label><?php _e('Phone/Mobile','recycle-manager'); ?></label></th><td><input name="contact_phone" type="text" class="regular-text" value="<?php echo esc_attr($row['contact_phone'] ?? ''); ?>"/></td></tr>
        </table>
      </div>
    </div>
    <p><button class="button button-primary"><?php _e('Save','recycle-manager'); ?></button> <a class="button" href="<?php echo admin_url('admin.php?page=rm_company'); ?>"><?php _e('Back','recycle-manager'); ?></a></p>
  </form>
</div>
