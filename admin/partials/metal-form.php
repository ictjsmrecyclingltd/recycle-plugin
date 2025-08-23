<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Metal_Model();
$company_model = new RM_Company_Model();
$is_edit = isset($_GET['action']) && $_GET['action']==='edit';
$row = $is_edit ? $model->find(absint($_GET['id'])) : null;

if ($_SERVER['REQUEST_METHOD']==='POST' && check_admin_referer('rm_metal_save')){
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

$companies = $company_model->all(1, 1000)['rows'];
?>
<div class="wrap">
  <h1><?php echo $is_edit ? __('Edit Metal Composition','recycle-manager') : __('Add Metal Composition','recycle-manager'); ?></h1>
  <form method="post">
    <?php wp_nonce_field('rm_metal_save'); ?>
    <table class="form-table">
      <tr><th><label><?php _e('Name','recycle-manager'); ?></label></th><td><input name="name" type="text" class="regular-text" value="<?php echo esc_attr($row['name'] ?? ''); ?>" required maxlength="255"/></td></tr>
      <tr><th><label><?php _e('Description','recycle-manager'); ?></label></th><td><textarea name="description" rows="3" class="large-text"><?php echo esc_textarea($row['description'] ?? ''); ?></textarea></td></tr>
      <tr><th><label><?php _e('Lot Number','recycle-manager'); ?></label></th><td><input name="lot_number" type="text" class="regular-text" value="<?php echo esc_attr($row['lot_number'] ?? ''); ?>" maxlength="255"/></td></tr>
      <tr><th><label><?php _e('Company','recycle-manager'); ?></label></th><td>
        <select name="company_id" class="regular-text rm-select2" style="width:300px">
          <option value=""><?php _e('Select company','recycle-manager'); ?></option>
          <?php foreach ($companies as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php selected( (int)($row['company_id'] ?? 0), (int)$c['id']); ?>><?php echo esc_html($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </td></tr>
      <tr><th><label><?php _e('Weight (Kg)','recycle-manager'); ?></label></th><td><input name="weight_kg" type="number" step="0.001" min="0" value="<?php echo esc_attr($row['weight_kg'] ?? '0'); ?>"/></td></tr>
      <tr><th><label><?php _e('Slug','recycle-manager'); ?></label></th><td><input name="slug" type="text" class="regular-text" value="<?php echo esc_attr($row['slug'] ?? ''); ?>" readonly/></td></tr>
    </table>
    <p><button class="button button-primary"><?php _e('Save','recycle-manager'); ?></button> <a class="button" href="<?php echo admin_url('admin.php?page=rm_metal'); ?>"><?php _e('Back','recycle-manager'); ?></a></p>
  </form>
</div>
