<?php
$cap = 'manage_options';
if ( ! current_user_can($cap) ) { wp_die('Unauthorized'); }
$model = new RM_Metal_Model();
$paged = max(1, intval($_GET['paged'] ?? 1));
$res = $model->all($paged, 20);
$rows = $res['rows'];
$total = $res['total'];
$pages = max(1, ceil($total/20));
?>
<div class="wrap">
  <h1 class="wp-heading-inline"><?php _e('Metal Compositions','recycle-manager'); ?></h1>
  <a href="<?php echo admin_url('admin.php?page=rm_metal&action=new'); ?>" class="page-title-action"><?php _e('Add New','recycle-manager'); ?></a>
  <hr/>
  <table class="wp-list-table widefat fixed striped">
    <thead><tr>
      <th><?php _e('Name','recycle-manager'); ?></th>
      <th><?php _e('Lot Number','recycle-manager'); ?></th>
      <th><?php _e('Company','recycle-manager'); ?></th>
      <th><?php _e('Weight (Kg)','recycle-manager'); ?></th>
      <th><?php _e('Actions','recycle-manager'); ?></th>
    </tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?php echo esc_html($r['name']); ?></strong></td>
          <td><?php echo esc_html($r['lot_number']); ?></td>
          <td><?php echo esc_html($r['company_name']); ?></td>
          <td><?php echo esc_html($r['weight_kg']); ?></td>
          <td>
            <a href="<?php echo admin_url('admin.php?page=rm_metal&action=view&id='.$r['id']); ?>"><?php _e('View','recycle-manager'); ?></a> |
            <a href="<?php echo admin_url('admin.php?page=rm_metal&action=edit&id='.$r['id']); ?>"><?php _e('Edit','recycle-manager'); ?></a> |
            <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=rm_metal_delete&id='.$r['id']), 'rm_metal_delete'); ?>" onclick="return confirm('Delete?');"><?php _e('Delete','recycle-manager'); ?></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="tablenav">
    <div class="tablenav-pages">
      <?php for ($i=1;$i<=$pages;$i++): ?>
        <?php if ($i==$paged): ?><span class="tablenav-page-navspan"><?php echo $i; ?></span>
        <?php else: ?><a class="button" href="<?php echo esc_url(add_query_arg('paged',$i)); ?>"><?php echo $i; ?></a><?php endif; ?>
      <?php endfor; ?>
    </div>
  </div>
</div>
