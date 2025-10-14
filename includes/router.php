<?php
if (!defined('ABSPATH')) { exit; }

// 1️⃣ Register custom query vars so get_query_var() works
add_filter('query_vars', function($vars){
    $vars[] = 'rm_company_slug';
    $vars[] = 'rm_metal_composition_slug';
    return $vars;
});

// 2️⃣ Redirect to template if both slugs exist
add_action('template_redirect', function() {

    $company_slug = get_query_var('rm_company_slug');
    $metal_composition_slug = get_query_var('rm_metal_composition_slug');

    if ($company_slug && $metal_composition_slug) { 

        global $wpdb;

        $companies = RM_Helpers::table('companies');
        $metal_compositions = RM_Helpers::table('metal_compositions');

        // Verify company exists
        $company = $wpdb->get_row($wpdb->prepare("SELECT * FROM `$companies` WHERE slug=%s", $company_slug));
        if (!$company) {
            // Company not found, show 404
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
            get_template_part(404);
            exit;
        }

        // Verify metal composition exists
        $metal = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM `$metal_compositions` WHERE slug=%s AND company_id=%d",
            $metal_composition_slug, $company->id
        ));
        if (!$metal) {
            // Metal composition not found, show 404
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
            get_template_part(404);
            exit;
        }

        // Load the template
        status_header(200);
        include RM_DIR . 'public/shortcodes/templates/metal-compositions-view.php';
        exit;
    }
});
