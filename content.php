<?php
if (!defined('ABSPATH')) { exit; }

// Paths/URLs
define('RM_VERSION', '1.0.0');
define('RM_DIR', plugin_dir_path(__FILE__));       // root directory path
define('RM_PATH', plugin_dir_path(__FILE__));      // alias as requested
define('RM_URL', plugin_dir_url(__FILE__));        // root URL
define('RM_ASSETS_URL', RM_URL . 'assets/');
define('RM_ASSETS_DIR', RM_DIR . 'assets/');
define('RM_VENDORS_URL', RM_URL . 'vendors/');
define('RM_MODELS_DIR', RM_DIR . 'models/');
define('RM_TABLE_PREFIX', 'rm_'); // local table prefix (will be prefixed by $wpdb->prefix)
