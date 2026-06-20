<?php

namespace KM\WorkLog\PostTypes;

use KM\WorkLog\Interfaces\Registerable;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ProjectPostType implements Registerable {

    private const POST_TYPE = 'km_project';

    public function register(): void {
        add_action( 'init', [ $this, 'register_post_type' ] );
    }

    public function register_post_type(): void {
        register_post_type( self::POST_TYPE, $this->get_args() );
    }

    private function get_args(): array {
        return [
            'label'             => __( 'Projects', 'km-work-log' ),
            'labels'            => $this->get_labels(),
            'public'            => true,
            'show_in_menu'      => true,
            'show_in_rest'      => true,
            'menu_icon'         => 'dashicons-portfolio',
            'supports'          => [ 'title', 'editor', 'thumbnail' ],
            'has_archive'       => true,
            'rewrite'           => [ 'slug' => 'project' ],
            'show_in_nav_menus' => true,
        ];
    }

    private function get_labels(): array {
        return [
            'name'               => __( 'Projects',           'km-work-log' ),
            'singular_name'      => __( 'Project',            'km-work-log' ),
            'add_new'            => __( 'Add New',            'km-work-log' ),
            'add_new_item'       => __( 'Add New Project',    'km-work-log' ),
            'edit_item'          => __( 'Edit Project',       'km-work-log' ),
            'new_item'           => __( 'New Project',        'km-work-log' ),
            'view_item'          => __( 'View Project',       'km-work-log' ),
            'search_items'       => __( 'Search Projects',    'km-work-log' ),
            'not_found'          => __( 'No projects found',  'km-work-log' ),
            'not_found_in_trash' => __( 'No projects found in trash', 'km-work-log' ),
            'menu_name'          => __( 'Projects',           'km-work-log' ),
        ];
    }

}