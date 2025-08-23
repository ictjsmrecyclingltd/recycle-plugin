<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Rewrite {
    public static function register_rewrites(){
        add_rewrite_rule('^recycles/([^/]+)/?$', 'index.php?rm_company=$matches[1]', 'top');
        add_rewrite_rule('^recycles/([^/]+)/([0-9]+)/?$', 'index.php?rm_company=$matches[1]&rm_disposal=$matches[2]', 'top');
        add_rewrite_tag('%rm_company%', '([^&]+)');
        add_rewrite_tag('%rm_disposal%', '([0-9]+)');
    }
}
add_action('init', ['RM_Rewrite','register_rewrites']);

add_filter('template_include', function($template){
    $company = get_query_var('rm_company');
    $disposal = get_query_var('rm_disposal');
    if ($company && !$disposal){
        return plugin_dir_path(__FILE__) . 'templates/disposal-archive.php';
    } elseif ($company && $disposal){
        return plugin_dir_path(__FILE__) . 'templates/disposal-single.php';
    }
    return $template;
});

add_filter('query_vars', function($vars){
    $vars[] = 'rm_company';
    $vars[] = 'rm_disposal';
    return $vars;
});
