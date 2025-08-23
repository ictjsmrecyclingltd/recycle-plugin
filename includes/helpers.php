<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class RM_Helpers {
    public static function table($slug){
        global $wpdb;
        $map = [
            'companies' => $wpdb->prefix . 'rm_companies',
            'metals'    => $wpdb->prefix . 'rm_metals',
            'disposals' => $wpdb->prefix . 'rm_disposals',
            'items'     => $wpdb->prefix . 'rm_disposal_items',
        ];
        return $map[$slug] ?? $slug;
    }

    public static function generate_slug($base){
        $base = sanitize_title($base);
        $rand = wp_generate_password(6, false, false);
        return $base . '-' . date('dmyHis') . '-' . strtolower($rand);
    }

    public static function generate_alnum($len = 10){
        $bytes = wp_generate_password($len, false, false);
        return preg_replace('/[^a-zA-Z0-9]/', '', $bytes);
    }

    public static function sanitize_phone($phone){
        $p = preg_replace('/[^0-9+\-() ]/', '', $phone);
        return substr($p,0,30);
    }

    public static function admin_notice($msg, $type='success'){
        printf('<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr($type), wp_kses_post($msg));
    }
}
