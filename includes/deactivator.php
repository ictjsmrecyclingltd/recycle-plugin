<?php
if (!defined('ABSPATH')) { exit; }

class RM_Deactivator {
    public static function deactivate() {
        flush_rewrite_rules();
    }
}
