<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Metal_Admin {
    public static function render(){
        $model = new RM_Metal_Model();
        $action = $_GET['action'] ?? 'list';
        if ($action==='new' || ($action==='edit' && isset($_GET['id']))){
            require plugin_dir_path(__FILE__) . 'partials/metal-form.php';
        } elseif ($action==='view' && isset($_GET['id'])){
            require plugin_dir_path(__FILE__) . 'partials/metal-view.php';
        } else {
            require plugin_dir_path(__FILE__) . 'partials/metal-list.php';
        }
    }
}
