<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Disposal_Model();
$company_model = new RM_Company_Model();
$metal_model = new RM_Metal_Model();
$item_model = new RM_Disposal_Item_Model();
$is_edit = isset($_GET['action']) && $_GET['action']==='edit';
$row = $is_edit ? $model->find(absint($_GET['id'])) : null;

if ($_SERVER['REQUEST_METHOD']==='POST' && check_admin_referer('rm_disposal_save')){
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

    // Handle dynamic Disposal Items array
    if ($is_edit || isset($id)){
        $disposal_id = $row['id'] ?? $id;
        if (!empty($_POST['items'])){
            foreach ($_POST['items'] as $it){
                if (!empty($it['quantity'])){
                    $it['disposal_id'] = $disposal_id;
                    $item_model->create($it); // naive insert; no duplicate check beyond slug uniqueness
                }
            }
        }
    }
}

$companies = $company_model->all(1, 1000)['rows'];
$metals = $metal_model->all(1, 1000)['rows'];
?>
<div class="wrap">
  <h1><?php echo $is_edit ? __('Edit Disposal','recycle-manager') : __('Add Disposal','recycle-manager'); ?></h1>
  <form method="post" id="rm-disposal-form">
    <?php wp_nonce_field('rm_disposal_save'); ?>
    <table class="form-table">
      <tr><th><label><?php _e('Disposal Date','recycle-manager'); ?></label></th><td><input name="disposal_date" type="date" value="<?php echo esc_attr($row['disposal_date'] ?? ''); ?>" required/></td></tr>
      <tr><th><label><?php _e('Company','recycle-manager'); ?></label></th><td>
        <select name="company_id" class="regular-text rm-select2" style="width:300px" required>
          <option value=""><?php _e('Select company','recycle-manager'); ?></option>
          <?php foreach ($companies as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php selected( (int)($row['company_id'] ?? 0), (int)$c['id']); ?>><?php echo esc_html($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </td></tr>
      <tr><th><label><?php _e('Metal Composition','recycle-manager'); ?></label></th><td>
        <select name="metal_id" class="regular-text rm-select2" style="width:300px" required>
          <option value=""><?php _e('Select metal','recycle-manager'); ?></option>
          <?php foreach ($metals as $m): ?>
            <option value="<?php echo $m['id']; ?>" <?php selected( (int)($row['metal_id'] ?? 0), (int)$m['id']); ?>>
              <?php echo esc_html($m['name'] . ' - ' . $m['lot_number']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </td></tr>
      <tr><th><label><?php _e('Slug','recycle-manager'); ?></label></th><td><input name="slug" type="text" class="regular-text" value="<?php echo esc_attr($row['slug'] ?? ''); ?>" readonly/></td></tr>
    </table>

    <h2><?php _e('Disposal Items','recycle-manager'); ?></h2>
    <div id="rm-items">
      <div class="rm-item-row">
        <input type="text" name="items[0][description]" placeholder="<?php _e('Description','recycle-manager'); ?>" style="width:25%"/>
        <input type="number" name="items[0][quantity]" placeholder="<?php _e('Quantity','recycle-manager'); ?>" style="width:15%"/>
        <input type="number" step="0.001" min="0" name="items[0][weight_kg]" placeholder="<?php _e('Weight (Kg)','recycle-manager'); ?>" style="width:15%"/>
        <input type="text" name="items[0][remark]" placeholder="<?php _e('Remark','recycle-manager'); ?>" style="width:25%"/>
        <button class="button rm-remove-row" type="button">&times;</button>
      </div>
    </div>
    <p><button class="button" id="rm-add-row" type="button"><?php _e('Add item','recycle-manager'); ?></button></p>

    <p><button class="button button-primary"><?php _e('Save','recycle-manager'); ?></button> <a class="button" href="<?php echo admin_url('admin.php?page=rm_disposal'); ?>"><?php _e('Back','recycle-manager'); ?></a></p>
  </form>
</div>
