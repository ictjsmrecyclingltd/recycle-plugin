<?php
/**
 * Plugin Name: Recycle Manager
 * Description: Recycle Manager — Manage Companies, Metal Compositions, Disposals and Disposal Items.
 * Version: 1.0.0
 * Author: Tahmid Farzan
 * Author URI: https://tahmidfarzan.gitlab.io/
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Text Domain: recycle-manager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'RM_VERSION' ) ) {
    define( 'RM_VERSION', '1.0.0' );
    define( 'RM_PLUGIN_FILE', __FILE__ );
    define( 'RM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
    define( 'RM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

/**
 * Load dependencies
 */
require_once RM_PLUGIN_DIR . 'includes/class-rm-install.php';
require_once RM_PLUGIN_DIR . 'includes/class-rm-helpers.php';
require_once RM_PLUGIN_DIR . 'includes/class-rm-shortcode.php';
require_once RM_PLUGIN_DIR . 'includes/ajax-handlers.php';
require_once RM_PLUGIN_DIR . 'admin/class-rm-admin.php';

/**
 * Activation hook - check versions, create tables, flush rewrite
 */
function rm_activate_plugin() {
    // check PHP version
    if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        wp_die( 'Recycle Manager requires PHP 7.4 or higher.' );
    }
    // check WP version
    global $wp_version;
    if ( version_compare( $wp_version, '5.0', '<' ) ) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        wp_die( 'Recycle Manager requires WordPress 5.0 or higher.' );
    }

    // run installer
    RM_Install::create_tables();

    // set option for db version
    update_option( 'rm_db_version', RM_VERSION );

    // flush rewrite rules for the shortcodes / front-end URLs
    RM_Install::add_rewrite_rules();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'rm_activate_plugin' );

/**
 * Deactivation hook - flush rewrite rules
 */
function rm_deactivate_plugin() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'rm_deactivate_plugin' );

/**
 * Admin init
 */
add_action( 'init', function() {
    // allow our query vars for pretty URLs
    add_rewrite_tag( '%rm_company_slug%', '([^&]+)' );
    add_rewrite_tag( '%rm_disposal_slug%', '([^&]+)' );
    // load textdomain
    load_plugin_textdomain( 'recycle-manager', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
});

/**
 * Instantiate Admin and Shortcode classes
 */
if ( is_admin() ) {
    $rm_admin = new RM_Admin();
}

$rm_shortcode = new RM_Shortcode();

/**
 * Load assets
 */
add_action( 'admin_enqueue_scripts', function( $hook ) {
    // enqueue vendor and admin scripts/styles
    wp_enqueue_script( 'jquery' );

    // Select2 (vendor) - only if file exists in vendors/select2
    if ( file_exists( RM_PLUGIN_DIR . 'vendors/select2/js/select2.min.js' ) ) {
        wp_enqueue_script( 'rm-select2', RM_PLUGIN_URL . 'vendors/select2/js/select2.min.js', array( 'jquery' ), '4.0.13', true );
        wp_enqueue_style( 'rm-select2-css', RM_PLUGIN_URL . 'vendors/select2/css/select2.min.css', array(), '4.0.13' );
    }

    // Bootstrap (vendor)
    if ( file_exists( RM_PLUGIN_DIR . 'vendors/bootstrap5/js/bootstrap.bundle.min.js' ) ) {
        wp_enqueue_script( 'rm-bootstrap', RM_PLUGIN_URL . 'vendors/bootstrap5/js/bootstrap.bundle.min.js', array(), '5.0.0', true );
        wp_enqueue_style( 'rm-bootstrap-css', RM_PLUGIN_URL . 'vendors/bootstrap5/css/bootstrap.min.css', array(), '5.0.0' );
    }

    wp_enqueue_style( 'rm-admin-css', RM_PLUGIN_URL . 'assets/css/admin.css', array(), RM_VERSION );
    wp_enqueue_script( 'rm-admin-js', RM_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery' ), RM_VERSION, true );

    // localize for AJAX endpoints & nonces
    wp_localize_script( 'rm-admin-js', 'rm_admin_ajax', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'rm_admin_nonce' )
    ) );
} );

/**
 * Public assets for the shortcode/search
 */
add_action( 'wp_enqueue_scripts', function() {
    if ( file_exists( RM_PLUGIN_DIR . 'vendors/select2/js/select2.min.js' ) ) {
        wp_enqueue_script( 'rm-select2' );
        wp_enqueue_style( 'rm-select2-css' );
    }
    if ( file_exists( RM_PLUGIN_DIR . 'vendors/bootstrap5/js/bootstrap.bundle.min.js' ) ) {
        wp_enqueue_script( 'rm-bootstrap' );
        wp_enqueue_style( 'rm-bootstrap-css' );
    }
    wp_enqueue_style( 'rm-public-css', RM_PLUGIN_URL . 'assets/css/admin.css', array(), RM_VERSION );
    wp_enqueue_script( 'rm-public-js', RM_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery' ), RM_VERSION, true );
    wp_localize_script( 'rm-public-js', 'rm_public_ajax', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'rm_public_nonce' )
    ) );
} );

/**
 * Add rewrite rules on plugin upgrade or activation
 */
add_action( 'init', function() {
    // ensure main rewrite rules exist
    RM_Install::add_rewrite_rules();
});

/**
 * Provide upgrade routine if plugin version changes
 */
add_action( 'plugins_loaded', function() {
    $installed = get_option( 'rm_db_version' );
    if ( $installed !== RM_VERSION ) {
        // run migrations or table creation if needed
        RM_Install::create_tables();
        update_option( 'rm_db_version', RM_VERSION );
        // flush rewrite rules
        flush_rewrite_rules();
    }
} );

