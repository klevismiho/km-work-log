<?php

namespace KM\WorkLog;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Activator {

    public static function activate(): void {
        self::register_post_types();
        flush_rewrite_rules();
    }

    private static function register_post_types(): void {
        ( new PostTypes\WorkLogPostType() )->register_post_type();
        ( new PostTypes\ProjectPostType() )->register_post_type();
    }

}