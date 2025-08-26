<?php
if (!defined('ABSPATH')) { exit; }

class RM_Helpers {

    public static function table($name) {
        global $wpdb;
        return $wpdb->prefix . RM_TABLE_PREFIX . $name;
    }

    public static function now() {
        return current_time('mysql');
    }

    public static function slugify($text) {
        $text = sanitize_title($text);
        if (empty($text)) {
            $text = date_i18n('dmyHis') . '-' . wp_generate_password(6, false);
        }
        return $text;
    }

    public static function generate_unique($prefix = '', $length = 8) {
        $base = wp_generate_password($length, false, false);
        return sanitize_key($prefix . $base);
    }

    public static function validate_url($url) {
        return empty($url) || filter_var($url, FILTER_VALIDATE_URL);
    }

    public static function validate_email($email) {
        return empty($email) || is_email($email);
    }

    public static function validate_phone($phone) {
        if (empty($phone)) return true;
        // Very light validation (digits, +, space, dash, parentheses)
        return (bool) preg_match('/^[0-9\+\-\s\(\)]+$/', $phone);
    }

    public static function absint_or_null($val) {
        $v = absint($val);
        return $v ? $v : null;
    }

    public static function float_non_negative($val) {
        $f = floatval($val);
        if ($f < 0) $f = 0;
        return $f;
    }

    public static function require_manage_cap() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have permission to access this page.', 'recycle-manager'));
        }
    }

    public static function sanitize_text($str, $max = 255) {
        $str = sanitize_text_field($str);
        if (strlen($str) > $max) $str = substr($str, 0, $max);
        return $str;
    }

    public static function read_post($key, $default = '') {
        return isset($_POST[$key]) ? wp_unslash($_POST[$key]) : $default;
    }

    public static function redirect($url) {
        wp_safe_redirect($url);
        exit;
    }

    public static function paginate($total, $per_page, $current_page, $base_url) {
        $total_pages = max(1, ceil($total / $per_page));
        return paginate_links([
            'base'      => add_query_arg('paged', '%#%', $base_url),
            'format'    => '',
            'prev_text' => __('&laquo; Prev', 'recycle-manager'),
            'next_text' => __('Next &raquo;', 'recycle-manager'),
            'total'     => $total_pages,
            'current'   => max(1, $current_page),
        ]);
    }
}
