<?php
if (!defined('ABSPATH')) { exit; }

class RM_Uninstall {
    public static function uninstall() {
        global $wpdb;
        // Best-effort silent rollback
        $tables = [
            RM_Helpers::table('metal_composition_items'),
            RM_Helpers::table('metal_compositions'),
            RM_Helpers::table('ewastes'),
            RM_Helpers::table('companies'),
        ];
        foreach ($tables as $t) {
            $wpdb->query("DROP TABLE IF EXISTS $t");
        }
        delete_option('rm_db_version');
        flush_rewrite_rules();
    }
}
