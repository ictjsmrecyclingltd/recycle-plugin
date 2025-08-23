<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Activator {
    public static function activate(){
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset_collate = $wpdb->get_charset_collate();

        $companies = RM_Helpers::table('companies');
        $metals    = RM_Helpers::table('metals');
        $disposals = RM_Helpers::table('disposals');
        $items     = RM_Helpers::table('items');

        $sql_companies = "CREATE TABLE $companies (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            uniqid VARCHAR(255) UNIQUE,
            address TEXT NULL,
            url VARCHAR(255) NULL,
            email VARCHAR(255) NULL,
            phone VARCHAR(50) NULL,
            thumbnail BIGINT UNSIGNED NULL,
            slug VARCHAR(255) UNIQUE,
            contact_name VARCHAR(255) NULL,
            contact_designation VARCHAR(255) NULL,
            contact_email VARCHAR(255) NULL,
            contact_phone VARCHAR(50) NULL,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        $sql_metals = "CREATE TABLE $metals (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            lot_number VARCHAR(255) UNIQUE,
            company_id BIGINT UNSIGNED NOT NULL,
            weight_kg DECIMAL(12,3) DEFAULT 0,
            slug VARCHAR(255) UNIQUE,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY company_id (company_id)
        ) $charset_collate;";

        $sql_disposals = "CREATE TABLE $disposals (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            disposal_date DATE NOT NULL,
            company_id BIGINT UNSIGNED NOT NULL,
            metal_id BIGINT UNSIGNED NOT NULL,
            slug VARCHAR(255) UNIQUE,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY company_id (company_id),
            KEY metal_id (metal_id)
        ) $charset_collate;";

        $sql_items = "CREATE TABLE $items (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            disposal_id BIGINT UNSIGNED NOT NULL,
            description TEXT NULL,
            quantity INT NOT NULL,
            weight_kg DECIMAL(12,3) NOT NULL DEFAULT 0,
            remark TEXT NULL,
            slug VARCHAR(255) UNIQUE,
            create_id BIGINT UNSIGNED NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY disposal_id (disposal_id)
        ) $charset_collate;";

        dbDelta($sql_companies);
        dbDelta($sql_metals);
        dbDelta($sql_disposals);
        dbDelta($sql_items);

        // Create "recycles" page if not exists
        $page = get_page_by_path('recycles');
        if (!$page) {
            wp_insert_post([
                'post_title'   => 'Recycles',
                'post_name'    => 'recycles',
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '[recycle_search]'
            ]);
        }

        // Flush rewrites
        RM_Rewrite::register_rewrites();
        flush_rewrite_rules();
    }
}
