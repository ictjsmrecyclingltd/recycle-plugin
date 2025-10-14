<?php
if (! defined('ABSPATH')) {exit;}

class RM_Install
{

    public static function check_requirements()
    {
        global $wp_version;
        if (version_compare(PHP_VERSION, '7.4', '<')) {
            return new WP_Error('php_version', __('Recycle Manager requires PHP 7.4 or higher.', 'recycle-manager'));
        }
        if (version_compare($wp_version, '5.0', '<')) {
            return new WP_Error('wp_version', __('Recycle Manager requires WordPress 5.0 or higher.', 'recycle-manager'));
        }
        return true;
    }

    public static function install_db()
    {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset_collate = $wpdb->get_charset_collate();

        $companies          = RM_Helpers::table('companies');
        $ewastes            = RM_Helpers::table('ewastes');
        $metal_compositions = RM_Helpers::table('metal_compositions');
        $items              = RM_Helpers::table('metal_composition_items');

        // Companies
        $sql1 = "CREATE TABLE IF NOT EXISTS $companies (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            uniqid VARCHAR(255) NULL,
            address TEXT NULL,
            url VARCHAR(255) NULL,
            email VARCHAR(255) NULL,
            phone VARCHAR(255) NULL,
            thumbnail VARCHAR(255) NULL,
            slug VARCHAR(255) NOT NULL,
            contact_person VARCHAR(255) NULL,
            contact_designation VARCHAR(255) NULL,
            contact_email VARCHAR(255) NULL,
            contact_phone VARCHAR(255) NULL,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            UNIQUE KEY uniq_company_slug (slug),
            UNIQUE KEY uniq_company_uniqid (uniqid),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // EWaste compositions
        $sql2 = "CREATE TABLE IF NOT EXISTS $ewastes (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            lot_number VARCHAR(255) NULL,
            company_id BIGINT UNSIGNED NOT NULL,
            weight_kg DECIMAL(12,3) DEFAULT 0,
            slug VARCHAR(255) NOT NULL,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            UNIQUE KEY uniq_ewaste_slug (slug),
            UNIQUE KEY uniq_ewaste_lot (lot_number),
            KEY idx_ewaste_company (company_id),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // MetalCompositions
        $sql3 = "CREATE TABLE IF NOT EXISTS $metal_compositions (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            metal_composition_date DATE NOT NULL,
            company_id BIGINT UNSIGNED NOT NULL,
            ewaste_id BIGINT UNSIGNED NOT NULL,
            slug VARCHAR(255) NOT NULL,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            UNIQUE KEY uniq_metal_composition_slug (slug),
            KEY idx_metal_composition_company (company_id),
            KEY idx_metal_composition_ewaste (ewaste_id),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // MetalComposition items
        $sql4 = "CREATE TABLE IF NOT EXISTS $items (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            metal_composition_id BIGINT UNSIGNED NOT NULL,
            description TEXT NULL,
            quantity INT NOT NULL DEFAULT 0,
            weight_kg DECIMAL(12,3) NOT NULL DEFAULT 0,
            remark TEXT NULL,
            slug VARCHAR(255) NOT NULL,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            UNIQUE KEY uniq_item_slug (slug),
            KEY idx_item_recycle (metal_composition_id),
            PRIMARY KEY (id)
        ) $charset_collate;";

        dbDelta($sql1);
        dbDelta($sql2);
        dbDelta($sql3);
        dbDelta($sql4);

        add_option('rm_db_version', RM_VERSION);
    }

    public static function maybe_update()
    {
        $installed = get_option('rm_db_version');

        if (! $installed) {
            // First-time installation
            self::install_db();
        } elseif (version_compare($installed, RM_VERSION, '<')) {
                                // Upgrade from older version
            self::install_db(); // dbDelta updates tables safely
            set_transient('rm_plugin_upgraded', true, 5);
        }

        update_option('rm_db_version', RM_VERSION);
    }

    public static function rewrite_rules()
    {
        add_rewrite_rule(
            '^metal_compositions/([^/]+)/?$',
            'index.php?rm_company_slug=$matches[1]',
            'top'
        );
        add_rewrite_rule(
            '^metal_compositions/([^/]+)/([^/]+)/?$',
            'index.php?rm_company_slug=$matches[1]&rm_metal_composition_slug=$matches[2]',
            'top'
        );
        add_rewrite_tag('%rm_company_slug%', '([^&]+)');
        add_rewrite_tag('%rm_metal_composition_slug%', '([^&]+)');
    }
}
