<?php
// Migration script for renaming metal_compositions -> ewastes
function rm_migrate_metalcomposition_to_ewaste() {
    global $wpdb;
    $old_table = $wpdb->prefix . 'metal_compositions';
    $new_table = $wpdb->prefix . 'ewastes';

    if ($wpdb->get_var("SHOW TABLES LIKE '$old_table'") == $old_table) {
        // Copy data
        $wpdb->query("INSERT INTO $new_table (name, description, lot_number, company_id, weight, slug, create_id)
                      SELECT name, description, lot_number, company_id, weight, slug, create_id FROM $old_table");

        // Drop old table
        $wpdb->query("DROP TABLE $old_table");
    }
}
add_action('plugins_loaded', 'rm_migrate_metalcomposition_to_ewaste');
?>
