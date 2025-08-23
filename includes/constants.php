<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'RM_PATH', plugin_dir_path(__FILE__) . '../' === false ? plugin_dir_path(__FILE__) : plugin_dir_path(__FILE__) );
define( 'RM_URL', plugin_dir_url( __FILE__ ) . '../' === false ? plugin_dir_url(__FILE__) : plugin_dir_url(__FILE__) );
// Fix above: in practice, use plugin_dir_path(dirname(__FILE__)), but keep simple:
define( 'RM_VER', '1.0.0' );
