<?php
/**
 * Plugin Name: Recycle Manager
 * Description: Manage Companies, E Wastes, Metal Compositions and MetalComposition Items with searchable public pages and paginated admin CRUD. Includes install/uninstall/update routines.
 * Version: 1.3.8
 * Author: Tahmid Farzan
 * Author URI: https://tahmidfarzan.gitlab.io/
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Text Domain: recycle-manager
 */

if (!defined('ABSPATH')) { exit; }

define('RM_VERSION', '1.2.2');
define('RM_DIR', plugin_dir_path(__FILE__));

// Load constants and paths
require_once RM_DIR . 'content.php';

// Autoload simple classes from models/
spl_autoload_register(function($class){
    if (strpos($class, 'RM_') === 0) {
        $file = RM_DIR . 'models/' . str_replace('RM_', '', $class) . '.php';
        if (file_exists($file)) require_once $file;
    }
});

// Helpers and core
require_once RM_DIR . 'includes/helpers.php';
require_once RM_DIR . 'includes/install.php';
require_once RM_DIR . 'includes/router.php';

// Activation / Deactivation / Uninstall
require_once RM_DIR . 'includes/activator.php';
require_once RM_DIR . 'includes/deactivator.php';
require_once RM_DIR . 'includes/uninstall-handler.php';
register_activation_hook(__FILE__, ['RM_Activator', 'activate']);
register_deactivation_hook(__FILE__, ['RM_Deactivator', 'deactivate']);
register_uninstall_hook(__FILE__, ['RM_Uninstall', 'uninstall']);

// Admin
if (is_admin()) {
    require_once RM_DIR . 'admin/class-rm-admin.php';
    new RM_Admin();
}

// Public shortcode
require_once RM_DIR . 'public/shortcodes/recycle-search.php';

// Enqueue public assets (future)
add_action('wp_enqueue_scripts', function(){
    // Add front-end styles/scripts here if needed
});

// Admin notice for upgrades
add_action('admin_notices', function() {
    if (get_transient('rm_plugin_upgraded')) {
        echo '<div class="notice notice-success"><p>Recycle Manager upgraded to version ' . RM_VERSION . '!</p></div>';
        delete_transient('rm_plugin_upgraded');
    }
});

register_activation_hook(__FILE__, function() {

    // Register rewrite tags + rules again
    add_rewrite_tag('%rm_company_slug%', '([^&]+)');
    add_rewrite_tag('%rm_metal_composition_slug%', '([^&]+)');

    add_rewrite_rule(
        '^metal_compositions/([^/]+)/([^/]+)/?$',
        'index.php?rm_company_slug=$matches[1]&rm_metal_composition_slug=$matches[2]',
        'top'
    );

    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

