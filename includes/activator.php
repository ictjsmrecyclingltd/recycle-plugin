<?php
if (!defined('ABSPATH')) { exit; }

class RM_Activator {

    public static function activate() {
        // Check requirements
        $check = RM_Install::check_requirements();
        if (is_wp_error($check)) {
            deactivate_plugins(plugin_basename(RM_DIR . 'recycle-manager.php'));
            wp_die($check->get_error_message());
        }

        // Install or upgrade database
        RM_Install::maybe_update();

        // Add rewrite rules
        RM_Install::rewrite_rules();
        flush_rewrite_rules();
    }
}
