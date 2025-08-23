<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Metal_Admin {
    public static function render(){
        $model = new RM_Metal_Model();
        $action = $_GET['action'] ?? 'list';
        if ($action==='new' || ($action==='edit' && isset($_GET['id']))){
            require RM_PATH . 'admin/partials/metal-form.php';
        } elseif ($action==='view' && isset($_GET['id'])){
            require RM_PATH . 'admin/partials/metal-view.php';
        } else {
            require RM_PATH . 'admin/partials/metal-list.php';
        }
    }
}
