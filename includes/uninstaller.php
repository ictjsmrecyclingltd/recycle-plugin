<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Uninstaller {
    public static function uninstall(){
        global $wpdb;
        // silently rollback if any fail
        $tables = [
            RM_Helpers::table('items'),
            RM_Helpers::table('disposals'),
            RM_Helpers::table('metals'),
            RM_Helpers::table('companies'),
        ];
        foreach ($tables as $t) {
            $wpdb->query("DROP TABLE IF EXISTS $t");
        }
        // Optionally remove page
        $page = get_page_by_path('recycles');
        if ($page) {
            wp_delete_post($page->ID, true);
        }
    }
}
