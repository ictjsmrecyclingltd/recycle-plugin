<?php
if (!defined('ABSPATH')) { exit; }

class RM_Activator {
    public static function activate() {
        $check = RM_Install::check_requirements();
        if (is_wp_error($check)) {
            deactivate_plugins(plugin_basename(RM_DIR . 'recycle-manager.php'));
            wp_die($check->get_error_message());
        }
        RM_Install::install_db();
        RM_Install::rewrite_rules();
        flush_rewrite_rules();
    }
}
