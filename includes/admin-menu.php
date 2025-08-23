<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action('admin_menu', function(){
    $cap = 'manage_options';
    add_menu_page(
        __('Recycle','recycle-manager'),
        __('Recycle','recycle-manager'),
        $cap,
        'rm',
        function(){ echo '<div class="wrap"><h1>Recycle</h1><p>Use submenu to manage data.</p></div>'; },
        'dashicons-recycle',
        25
    );
    add_submenu_page('rm', __('Company','recycle-manager'), __('Company','recycle-manager'), $cap, 'rm_company', ['RM_Company_Admin','render']);
    add_submenu_page('rm', __('Metal Composition','recycle-manager'), __('Metal Composition','recycle-manager'), $cap, 'rm_metal', ['RM_Metal_Admin','render']);
    add_submenu_page('rm', __('Disposal','recycle-manager'), __('Disposal','recycle-manager'), $cap, 'rm_disposal', ['RM_Disposal_Admin','render']);
});
