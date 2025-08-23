<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Disposal_Admin {
    public static function render(){
        $model = new RM_Disposal_Model();
        $action = $_GET['action'] ?? 'list';
        if ($action==='new' || ($action==='edit' && isset($_GET['id']))){
            require RM_PATH . 'admin/partials/disposal-form.php';
        } elseif ($action==='view' && isset($_GET['id'])){
            require RM_PATH . 'admin/partials/disposal-view.php';
        } else {
            require RM_PATH . 'admin/partials/disposal-list.php';
        }
    }
}
