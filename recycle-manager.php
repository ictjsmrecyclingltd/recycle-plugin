<?php
/*
Plugin Name: Recycle Manager
Description: Manage Recycle CPT with Seller, Brand, Item taxonomies and frontend search.
Version: 1.0.0
Author: Seikh Md Tahmid Farzan
Author URI: https://tahmidfarzan.gitlab.io/
Requires PHP: 7.4
Requires at least: 5.0
Text Domain: recycle-manager
*/
define('RM_MIN_PHP', '7.4');
define('RM_MIN_WP', '5.0'); 

// Check PHP version on activation
function rm_check_php_version() {
    if (version_compare(PHP_VERSION, RM_MIN_PHP, '<')) {
        deactivate_plugins(plugin_basename(__FILE__));
        wp_die(
            sprintf(
                'This plugin requires PHP version %s or higher. Your version: %s. Please upgrade PHP to activate this plugin.',
                RM_MIN_PHP,
                PHP_VERSION
            ),
            'Plugin Activation Error',
            ['back_link' => true]
        );
    }
}
register_activation_hook(__FILE__, 'rm_check_php_version');

// Check WP version on admin init (plugin might already be active)
function rm_check_wp_version() {
    global $wp_version;
    if (version_compare($wp_version, RM_MIN_WP, '<')) {
        deactivate_plugins(plugin_basename(__FILE__));
        add_action('admin_notices', function () {
            ?>
            <div class="notice notice-error">
                <p>
                    <?php
                    printf(
                        'Recycle Manager requires WordPress version %s or higher. Please update WordPress to use this plugin.',
                        RM_MIN_WP
                    );
                    ?>
                </p>
            </div>
            <?php
        });
    }
}
add_action('admin_init', 'rm_check_wp_version');

if (!defined('ABSPATH')) {
    exit;
}

define('RM_PATH', plugin_dir_path(__FILE__));
define('RM_URL', plugin_dir_url(__FILE__));

require_once RM_PATH . 'includes/helpers.php';
require_once RM_PATH . 'includes/class-recycle-cpt.php';
require_once RM_PATH . 'includes/class-seller-taxonomy.php';
require_once RM_PATH . 'includes/class-brand-taxonomy.php';
require_once RM_PATH . 'includes/class-item-taxonomy.php';
require_once RM_PATH . 'includes/class-admin-menus.php';
require_once RM_PATH . 'includes/class-ajax-handlers.php';
require_once RM_PATH . 'includes/class-frontend-shortcode.php';

/**
 * Hide taxonomies from Recycle edit screen
 */
add_action( 'init', function() {
    unregister_taxonomy_for_object_type( 'seller', 'recycle' );
    unregister_taxonomy_for_object_type( 'brand', 'recycle' );
}, 20 );

/**
 * Hide author box in Recycle edit screen
 */
add_action( 'admin_head', function() {
    global $post_type;
    if ( $post_type === 'recycle' ) {
        echo '<style>#authordiv{display:none;}</style>';
    }
});

/**
 * Auto-assign current user as author on creation
 */
add_action( 'save_post_recycle', function( $post_id, $post, $update ) {
    if ( ! $update && empty( $post->post_author ) ) {
        wp_update_post( [
            'ID' => $post_id,
            'post_author' => get_current_user_id()
        ] );
    }
}, 10, 3 );

class Recycle_Manager {
    public function __construct() {
        // Initialize components
        new Recycle_CPT();
        new Seller_Taxonomy();
        new Brand_Taxonomy();
        new Item_Taxonomy();
        new Admin_Menus();
        new Ajax_Handlers();
        new Frontend_Shortcode();

        register_activation_hook(__FILE__, [$this, 'plugin_activate']);
        register_deactivation_hook(__FILE__, [$this, 'plugin_deactivate']);
    }

    public function plugin_activate() {
        // Register CPT & taxonomies so rewrite rules flush correctly
        (new Recycle_CPT())->register_cpt();
        (new Seller_Taxonomy())->register_taxonomy();
        (new Brand_Taxonomy())->register_taxonomy();
        (new Item_Taxonomy())->register_taxonomy();
        flush_rewrite_rules();
    }

    public function plugin_deactivate() {
        flush_rewrite_rules();
    }
}

new Recycle_Manager();
