<?php
if (!defined('ABSPATH')) exit;

/**
 * ----------------------------
 * 1. Register Query Vars
 * ----------------------------
 */
add_filter('query_vars', function($vars) {
    $vars[] = 'rm_company_slug';
    $vars[] = 'rm_metal_composition_slug';
    return $vars;
});


/**
 * ----------------------------
 * 2. Register Rewrite Tags
 * ----------------------------
 */
add_action('init', function() {
    add_rewrite_tag('%rm_company_slug%', '([^&]+)');
    add_rewrite_tag('%rm_metal_composition_slug%', '([^&]+)');
});


/**
 * ----------------------------
 * 3. Register Rewrite Rule
 * ----------------------------
 * Matches ONLY:
 * /metal_compositions/{company}/{metal}
 */
add_action('init', function() {

    add_rewrite_rule(
        '^metal_compositions/([^/]+)/([^/]+)/?$',
        'index.php?rm_company_slug=$matches[1]&rm_metal_composition_slug=$matches[2]',
        'top'
    );

});


/**
 * ----------------------------
 * 4. Template Redirect
 * ----------------------------
 * Only runs when BOTH slugs exist.
 */
add_action('template_redirect', function() {

    $company_slug = get_query_var('rm_company_slug');
    $metal_slug   = get_query_var('rm_metal_composition_slug');

    // If not matched → allow WordPress default behavior
    if (!$company_slug || !$metal_slug) return;

    global $wpdb;

    $companies = RM_Helpers::table('companies');
    $metals = RM_Helpers::table('metal_compositions');


    /**
     * Validate company
     */
    $company = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM `$companies` WHERE slug = %s",
        $company_slug
    ));

    if (!$company) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        get_template_part('404');
        exit;
    }


    /**
     * Validate metal composition belongs to this company
     */
    $metal = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM `$metals` 
         WHERE slug = %s AND company_id = %d",
        $metal_slug,
        $company->id
    ));

    if (!$metal) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        get_template_part('404');
        exit;
    }


    /**
     * Load your template
     */
    status_header(200);
    include RM_PATH . 'public/view.php';
    exit;
});
