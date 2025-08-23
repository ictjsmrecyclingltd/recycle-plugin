<?php
/**
 * Plugin Name: Recycle Manager
 * Description: Administer Companies, Metal Compositions, Disposals & Disposal Items with relations. Includes shortcode [recycle_search] and pretty URLs under /recycles/{company-slug}/{disposal-id}.
 * Version: 1.0.2
 * Author: Tahmid Farzan
 * Author URI: https://tahmidfarzan.gitlab.io/
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Text Domain: recycle-manager
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Constants & common
require_once plugin_dir_path(__FILE__) . 'includes/constants.php';
require_once plugin_dir_path(__FILE__) . 'includes/helpers.php';

// Lifecycle
require_once plugin_dir_path(__FILE__) . 'includes/activator.php';
require_once plugin_dir_path(__FILE__) . 'includes/deactivator.php';
register_activation_hook( __FILE__, ['RM_Activator','activate'] );
register_deactivation_hook( __FILE__, ['RM_Deactivator','deactivate'] );

// Uninstall handled via uninstall.php

// Models
require_once plugin_dir_path(__FILE__) . 'models/class-company-model.php';
require_once plugin_dir_path(__FILE__) . 'models/class-metal-model.php';
require_once plugin_dir_path(__FILE__) . 'models/class-disposal-model.php';
require_once plugin_dir_path(__FILE__) . 'models/class-disposal-item-model.php';

// Admin UI
if ( is_admin() ) {
    require_once plugin_dir_path(__FILE__) . 'includes/admin-menu.php';
    require_once plugin_dir_path(__FILE__) . 'admin/class-company-admin.php';
    require_once plugin_dir_path(__FILE__) . 'admin/class-metal-admin.php';
    require_once plugin_dir_path(__FILE__) . 'admin/class-disposal-admin.php';
}

// Public (shortcodes, rewrites)
require_once plugin_dir_path(__FILE__) . 'public/class-shortcodes.php';
require_once plugin_dir_path(__FILE__) . 'public/rewrite.php';

// Assets
add_action('admin_enqueue_scripts', function($hook){
    // Load Bootstrap 5 + Select2 + our css/js only on our admin pages
    if ( strpos($hook, 'recycle_page_rm_') !== false || strpos($hook, 'toplevel_page_rm') !== false ) {
        wp_enqueue_style('rm-bootstrap', plugin_dir_url(__FILE__) . 'vendors/bootstrap5/bootstrap.min.css', [], RM_VER);
        wp_enqueue_style('rm-select2', plugin_dir_url(__FILE__) . 'vendors/select2/select2.min.css', [], RM_VER);
        wp_enqueue_style('rm-admin', plugin_dir_url(__FILE__) . 'assets/css/admin.css', [], RM_VER);
        wp_enqueue_script('jquery');
        wp_enqueue_script('rm-bootstrap', plugin_dir_url(__FILE__) . 'vendors/bootstrap5/bootstrap.bundle.min.js', ['jquery'], RM_VER, true);
        wp_enqueue_script('rm-select2', plugin_dir_url(__FILE__) . 'vendors/select2/select2.min.js', ['jquery'], RM_VER, true);
        wp_enqueue_script('rm-admin', plugin_dir_url(__FILE__) . 'assets/js/admin.js', ['jquery', 'rm-select2'], RM_VER, true);
        wp_localize_script('rm-admin', 'RM_Ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('rm_ajax'),
        ]);
    }
});
