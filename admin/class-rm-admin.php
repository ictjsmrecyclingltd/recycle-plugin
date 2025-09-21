<?php
if (!defined('ABSPATH')) { exit; }

class RM_Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
    }

    public function assets($hook) {
        // Load on our pages only
        if (strpos($hook, 'rm_') === false) return;

        // WordPress jQuery
        wp_enqueue_script('jquery');

        // Bootstrap 5 (CDN with local fallback optional)
        wp_enqueue_style('rm-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', [], '5.3.3');
        wp_enqueue_script('rm-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);

        // Select2
        wp_enqueue_style('rm-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', [], '4.1.0');
        wp_enqueue_script('rm-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], '4.1.0', true);

        // Our assets
        wp_enqueue_style('rm-admin', RM_ASSETS_URL . 'css/admin.css', [], RM_VERSION);
        wp_enqueue_script('rm-admin', RM_ASSETS_URL . 'js/admin.js', ['jquery'], RM_VERSION, true);
        wp_enqueue_script('rm-metal-composition-edit', RM_ASSETS_URL . 'js/metal-composition-edit.js', ['jquery', 'rm-select2'], RM_VERSION, true);
    }

    public function menu() {
        $cap = 'manage_options';
        $icon = 'dashicons-trash';
        add_menu_page(__('Recycle Manager', 'recycle-manager'), __('Recycle Manager', 'recycle-manager'), $cap, 'rm_recycle', [$this, 'metal_composition_page'], $icon, 26);

        add_submenu_page('rm_recycle', __('Metal Compositions', 'recycle-manager'), __('Metal compositions', 'recycle-manager'), $cap, 'rm_recycle', [$this, 'metal_composition_page'], 'dashicons-trash');
        add_submenu_page('rm_recycle', __('Companies', 'recycle-manager'), __('Company', 'recycle-manager'), $cap, 'rm_companies', [$this, 'companies_page'], 'dashicons-building');
        add_submenu_page('rm_recycle', __('E Waste', 'recycle-manager'), __('E Waste', 'recycle-manager'), $cap, 'rm_ewastes', [$this, 'ewastes_page'], 'dashicons-hammer');
    }

    // Companies
    public function companies_page() {
        RM_Helpers::require_manage_cap();
        $view = isset($_GET['view']) ? sanitize_key($_GET['view']) : 'list';
        switch ($view) {
            case 'edit':
                include RM_DIR . 'admin/pages/company-edit.php';
                break;
            default:
                include RM_DIR . 'admin/pages/company-list.php';
        }
    }

    // EWastes
    public function ewastes_page() {
        RM_Helpers::require_manage_cap();
        $view = isset($_GET['view']) ? sanitize_key($_GET['view']) : 'list';
        switch ($view) {
            case 'edit':
                include RM_DIR . 'admin/pages/ewaste-edit.php';
                break;
            default:
                include RM_DIR . 'admin/pages/ewaste-list.php';
        }
    }

    // MetalCompositions
    public function metal_composition_page() {
        RM_Helpers::require_manage_cap();
        $view = isset($_GET['view']) ? sanitize_key($_GET['view']) : 'list';
        switch ($view) {
            case 'edit':
                include RM_DIR . 'admin/pages/metal-composition-edit.php';
                break;
            case 'view':
                include RM_DIR . 'admin/pages/metal-composition-view.php';
                break;
            default:
                include RM_DIR . 'admin/pages/metal-composition-list.php';
        }
    }
}
