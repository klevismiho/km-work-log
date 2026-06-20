<?php

namespace KM\WorkLog\PostTypes;

use KM\WorkLog\Interfaces\Registerable;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WorkLogPostType implements Registerable {

    private const POST_TYPE = 'km_work_log';

    public function register(): void {
        add_action( 'init', [ $this, 'register_post_type' ] );
    }

    public function register_post_type(): void {
        register_post_type( self::POST_TYPE, $this->get_args() );
    }

    private function get_args(): array {
        return [
            'label'               => __( 'Work Logs', 'km-work-log' ),
            'labels'              => $this->get_labels(),
            'public'              => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'menu_icon'           => 'dashicons-edit-page',
            'supports'            => [ 'title', 'editor', 'custom-fields' ],
            'has_archive'         => true,
            'rewrite'             => [ 'slug' => 'work-log' ],
            'show_in_nav_menus'   => true,
        ];
    }

    private function get_labels(): array {
        return [
            'name'               => __( 'Work Logs',        'km-work-log' ),
            'singular_name'      => __( 'Work Log',         'km-work-log' ),
            'add_new'            => __( 'Add New',          'km-work-log' ),
            'add_new_item'       => __( 'Add New Work Log', 'km-work-log' ),
            'edit_item'          => __( 'Edit Work Log',    'km-work-log' ),
            'new_item'           => __( 'New Work Log',     'km-work-log' ),
            'view_item'          => __( 'View Work Log',    'km-work-log' ),
            'search_items'       => __( 'Search Work Logs', 'km-work-log' ),
            'not_found'          => __( 'No work logs found', 'km-work-log' ),
            'not_found_in_trash' => __( 'No work logs found in trash', 'km-work-log' ),
            'menu_name'          => __( 'Work Logs',        'km-work-log' ),
        ];
    }

}