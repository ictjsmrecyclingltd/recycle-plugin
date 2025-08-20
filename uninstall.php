<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

global $wpdb;
require_once dirname( __FILE__ ) . '/includes/class-rm-install.php';

$tables = RM_Install::get_tables();

// drop tables
foreach ( $tables as $table ) {
    $wpdb->query( "DROP TABLE IF EXISTS {$table}" );
}

// remove option
delete_option( 'rm_db_version' );
