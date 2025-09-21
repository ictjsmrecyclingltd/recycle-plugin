<?php
if (!defined('ABSPATH')) { exit; }

add_action('template_redirect', function() {
    $company_slug = get_query_var('rm_company_slug');
    $metal_composition_slug = get_query_var('rm_metal_composition_slug');
    if ($company_slug) {
        status_header(200);
        include RM_DIR . 'public/shortcodes/templates/metal-compositions-view.php';
        exit;
    }
});
