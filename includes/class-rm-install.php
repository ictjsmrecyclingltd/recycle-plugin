<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RM_Install {

    public static function get_tables() {
        global $wpdb;
        $p = $wpdb->prefix;

        return (object) array(
            'companies' => $p . 'recycle_companies',
            'metal_compositions' => $p . 'recycle_metal_compositions',
            'disposals' => $p . 'recycle_disposals',
            'disposal_items' => $p . 'recycle_disposal_items',
        );
    }

    public static function create_tables() {
        global $wpdb;
        $tables = self::get_tables();
        $charset_collate = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // Companies
        $sql1 = "CREATE TABLE {$tables->companies} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            uniqid VARCHAR(255) NULL,
            address VARCHAR(255) NULL,
            url VARCHAR(255) NULL,
            email VARCHAR(255) NULL,
            phone VARCHAR(100) NULL,
            thumbnail_id BIGINT(20) NULL,
            slug VARCHAR(255) NULL,
            contact_person VARCHAR(255) NULL,
            contact_person_designation VARCHAR(255) NULL,
            contact_person_email VARCHAR(255) NULL,
            contact_person_phone VARCHAR(100) NULL,
            icon VARCHAR(255) NULL,
            created_by BIGINT(20) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY uniqid_unique (uniqid),
            UNIQUE KEY slug_unique (slug)
        ) $charset_collate;";
        dbDelta( $sql1 );

        // Metal Compositions
        $sql2 = "CREATE TABLE {$tables->metal_compositions} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            lot_number VARCHAR(255) NULL,
            company_id BIGINT(20) NULL,
            weight DECIMAL(12,3) DEFAULT 0,
            slug VARCHAR(255) NULL,
            created_by BIGINT(20) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            UNIQUE KEY lot_unique (lot_number),
            UNIQUE KEY slug_unique (slug),
            KEY company_idx (company_id)
        ) $charset_collate;";
        dbDelta( $sql2 );

        // Disposals
        $sql3 = "CREATE TABLE {$tables->disposals} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            disposal_date DATE NOT NULL,
            company_id BIGINT(20) NOT NULL,
            metal_composition_id BIGINT(20) NOT NULL,
            slug VARCHAR(255) NULL,
            created_by BIGINT(20) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            UNIQUE KEY slug_unique (slug),
            KEY company_idx (company_id),
            KEY metal_idx (metal_composition_id)
        ) $charset_collate;";
        dbDelta( $sql3 );

        // Disposal items
        $sql4 = "CREATE TABLE {$tables->disposal_items} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            disposal_id BIGINT(20) NOT NULL,
            description TEXT NULL,
            quantity INT DEFAULT 0,
            weight DECIMAL(12,3) DEFAULT 0,
            remark TEXT NULL,
            slug VARCHAR(255) NULL,
            created_by BIGINT(20) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            UNIQUE KEY slug_unique (slug),
            KEY disposal_idx (disposal_id)
        ) $charset_collate;";
        dbDelta( $sql4 );
    }

    public static function add_rewrite_rules() {
        // URL pattern: /recycles/{company-slug}/{disposal-slug?}
        add_rewrite_rule(
            '^recycles/([^/]+)/([^/]+)/?$',
            'index.php?rm_company_slug=$matches[1]&rm_disposal_slug=$matches[2]',
            'top'
        );
        add_rewrite_rule(
            '^recycles/([^/]+)/?$',
            'index.php?rm_company_slug=$matches[1]',
            'top'
        );

        // Add query vars reading in shortcodes/manually in shortcode handler
        add_rewrite_tag( '%rm_company_slug%', '([^&]+)' );
        add_rewrite_tag( '%rm_disposal_slug%', '([^&]+)' );
    }
}
