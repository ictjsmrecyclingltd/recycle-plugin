<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Deactivator {
    public static function deactivate(){
        // Flush rewrites only
        flush_rewrite_rules();
    }
}
