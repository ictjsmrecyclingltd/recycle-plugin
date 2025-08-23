<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Company_Admin {
    public static function render(){
        $model = new RM_Company_Model();
        $action = $_GET['action'] ?? 'list';
        if ($action==='new' || ($action==='edit' && isset($_GET['id']))){
            require RM_PATH . 'admin/partials/company-form.php';
        } elseif ($action==='view' && isset($_GET['id'])){
            require RM_PATH . 'admin/partials/company-view.php';
        } else {
            require RM_PATH . 'admin/partials/company-list.php';
        }
    }
}
