<?php
/* Single disposal detail: /recycles/{company-slug}/{disposal-id} */
get_header();
$company_slug = get_query_var('rm_company');
$disposal_id = absint(get_query_var('rm_disposal'));
$company = (new RM_Company_Model())->find_by_slug($company_slug);
$disposal = (new RM_Disposal_Model())->find($disposal_id);
if (!$company || !$disposal || (int)$disposal['company_id'] !== (int)$company['id']){ echo '<main class="container"><h1>Not found</h1></main>'; get_footer(); exit; }
$metal = (new RM_Metal_Model())->find($disposal['metal_id']);
$items = (new RM_Disposal_Item_Model())->by_disposal($disposal['id'], max(1, intval($_GET['pg'] ?? 1)), 10);
?>
<main class="container" style="max-width:900px;margin:2rem auto;">
  <nav><a href="<?php echo esc_url( home_url('/recycles/'.$company['slug']) ); ?>">&larr; <?php echo esc_html($company['name']); ?></a></nav>
  <h1><?php _e('Disposal','recycle-manager'); ?>: <?php echo esc_html($disposal['disposal_date']); ?></h1>
  <section>
    <h2><?php _e('Company','recycle-manager'); ?></h2>
    <p><?php echo esc_html($company['name']); ?><br/><?php echo esc_html($company['address']); ?></p>
  </section>
  <section>
    <h2><?php _e('Metal Composition','recycle-manager'); ?></h2>
    <p><?php echo esc_html(($metal['name'] ?? '') . ' (' . ($metal['lot_number'] ?? '') . ')'); ?></p>
  </section>
  <section>
    <h2><?php _e('Disposal Items','recycle-manager'); ?></h2>
    <table>
      <thead><tr><th><?php _e('Description','recycle-manager'); ?></th><th><?php _e('Qty','recycle-manager'); ?></th><th><?php _e('Weight (Kg)','recycle-manager'); ?></th><th><?php _e('Remark','recycle-manager'); ?></th></tr></thead>
      <tbody>
        <?php foreach ($items['rows'] as $it): ?>
          <tr><td><?php echo esc_html($it['description']); ?></td><td><?php echo esc_html($it['quantity']); ?></td><td><?php echo esc_html($it['weight_kg']); ?></td><td><?php echo esc_html($it['remark']); ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>
<?php get_footer(); ?>
