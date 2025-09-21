<?php
/**
 * Plugin Name: Recycle Manager
 * Description: Manage Companies, E Wastes, Metal Compositions and MetalComposition Items with searchable public pages and paginated admin CRUD. Includes install/uninstall/update routines.
 * Version: 1.2.1
 * Author: Tahmid farzan
 * Author URI: https://tahmidfarzan.gitlab.io/
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Text Domain: recycle-manager
 */

if (!defined('ABSPATH')) { exit; }

// Load constants and paths
require_once plugin_dir_path(__FILE__) . 'content.php';

// Autoload simple classes from models/
spl_autoload_register(function($class){
    if (strpos($class, 'RM_') === 0) {
        $file = RM_DIR . 'models/' . str_replace('RM_', '', $class) . '.php';
        if (file_exists($file)) require_once $file;
    }
});

// Helpers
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

// Enqueue public assets (if needed in future)
add_action('wp_enqueue_scripts', function(){
    // Currently shortcode prints minimal markup; add front-end styles/scripts here if needed.
});
