<?php
if (!defined('ABSPATH')) { exit; }

add_action('template_redirect', function() {
    $company_slug = get_query_var('rm_company_slug');
    $recycle_slug = get_query_var('rm_recycle_slug');
    if ($company_slug) {
        // Render archive or single from plugin templates
        status_header(200);
        include RM_DIR . 'public/shortcodes/templates/recycles-router.php';
        exit;
    }
});
