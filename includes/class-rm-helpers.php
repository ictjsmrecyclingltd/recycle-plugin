<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class RM_Helpers {

    public static function random_string( $length = 6 ) {
        $chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
        $str = '';
        for ( $i = 0; $i < $length; $i++ ) {
            $str .= $chars[ wp_rand( 0, strlen( $chars ) - 1 ) ];
        }
        return $str;
    }

    public static function make_slug( $base ) {
        $slug = sanitize_title( $base );
        $slug .= '-' . current_time( 'dmYHis' ) . '-' . self::random_string( 4 );
        return substr( $slug, 0, 255 );
    }

    public static function make_uniqid() {
        return strtoupper( uniqid( 'RM' ) . '-' . date( 'dmYHis' ) . '-' . self::random_string(4) );
    }

    public static function validate_email( $email ) {
        return is_email( $email );
    }

    // Phone validation (simple)
    public static function validate_phone( $phone ) {
        if ( empty( $phone ) ) return true;
        $clean = preg_replace( '/[^0-9\+]/', '', $phone );
        return ( strlen( $clean ) >= 6 && strlen( $clean ) <= 20 );
    }

    public static function now_datetime() {
        return current_time( 'mysql' );
    }
}
