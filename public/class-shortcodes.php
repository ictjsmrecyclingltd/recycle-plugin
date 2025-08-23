<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_shortcode('recycle_search', function($atts){
    $company_model = new RM_Company_Model();
    $disposal_model = new RM_Disposal_Model();
    $uniq = isset($_GET['company']) ? sanitize_text_field($_GET['company']) : '';
    $paged = max(1, intval($_GET['pg'] ?? 1));
    ob_start(); ?>
    <div class="rm-public">
      <form method="get" class="rm-form-inline">
        <input type="text" name="company" placeholder="<?php esc_attr_e('Enter Company UniqId','recycle-manager'); ?>" value="<?php echo esc_attr($uniq); ?>"/>
        <button type="submit"><?php _e('Search','recycle-manager'); ?></button>
      </form>
      <?php if ($uniq): 
        $company = $company_model->find_by_uniqid($uniq);
        if ($company): 
            $res = $disposal_model->by_company($company['id'], $paged, 10);
            $rows = $res['rows'];
            $total = $res['total'];
            $pages = max(1, ceil($total/10)); ?>
            <h2><?php echo esc_html($company['name']); ?></h2>
            <ul class="rm-list">
              <?php foreach ($rows as $r): 
                $url = home_url('/recycles/' . $company['slug'] . '/' . $r['id']); ?>
                <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($r['disposal_date']); ?></a></li>
              <?php endforeach; ?>
            </ul>
            <div class="rm-pagination">
              <?php for ($i=1;$i<=$pages;$i++): ?>
                <?php if ($i==$paged): ?><span><?php echo $i; ?></span>
                <?php else: ?><a href="<?php echo esc_url(add_query_arg(['pg'=>$i])); ?>"><?php echo $i; ?></a><?php endif; ?>
              <?php endfor; ?>
            </div>
        <?php else: ?>
            <p><?php _e('Company not found.','recycle-manager'); ?></p>
        <?php endif; endif; ?>
    </div>
    <?php return ob_get_clean();
});
