<?php
// Called by WordPress when uninstalling the plugin
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { exit; }
require_once plugin_dir_path(__FILE__) . 'includes/helpers.php';
require_once plugin_dir_path(__FILE__) . 'includes/uninstaller.php';
RM_Uninstaller::uninstall();
