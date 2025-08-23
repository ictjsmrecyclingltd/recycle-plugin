<?php
/* Archive of disposals for a company slug: /recycles/{company-slug} */
get_header();
$company_slug = get_query_var('rm_company');
$company = (new RM_Company_Model())->find_by_slug($company_slug);
if (!$company){ echo '<main class="container"><h1>Not found</h1></main>'; get_footer(); exit; }
$paged = max(1, intval($_GET['pg'] ?? 1));
$res = (new RM_Disposal_Model())->by_company($company['id'], $paged, 10);
$rows = $res['rows'];
$total = $res['total'];
$pages = max(1, ceil($total/10));
?>
<main class="container" style="max-width:900px;margin:2rem auto;">
  <h1><?php echo esc_html($company['name']); ?></h1>
  <p><?php echo esc_html($company['address']); ?></p>
  <h2><?php _e('Disposals','recycle-manager'); ?></h2>
  <ul>
    <?php foreach ($rows as $r): ?>
      <li><a href="<?php echo esc_url( home_url('/recycles/'.$company['slug'].'/'.$r['id']) ); ?>"><?php echo esc_html($r['disposal_date']); ?></a></li>
    <?php endforeach; ?>
  </ul>
  <div>
    <?php for ($i=1;$i<=$pages;$i++): ?>
      <?php if ($i==$paged): ?><span><?php echo $i; ?></span>
      <?php else: ?><a href="<?php echo esc_url(add_query_arg('pg',$i)); ?>"><?php echo $i; ?></a><?php endif; ?>
    <?php endfor; ?>
  </div>
</main>
<?php get_footer(); ?>
