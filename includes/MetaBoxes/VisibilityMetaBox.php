<?php

namespace KM\WorkLog\MetaBoxes;

use KM\WorkLog\Interfaces\Registerable;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class VisibilityMetaBox implements Registerable {

    private const META_KEY  = '_km_project_private';
    private const POST_TYPE = 'km_project';

    public function register(): void {
        add_action( 'add_meta_boxes', [ $this, 'add_meta_box' ] );
        add_action( 'save_post',      [ $this, 'save_meta_box' ] );
    }

    public function add_meta_box(): void {
        add_meta_box(
            'km_project_visibility',
            __( 'Visibility', 'km-work-log' ),
            [ $this, 'render_meta_box' ],
            self::POST_TYPE,
            'side',
            'high'
        );
    }

    public function render_meta_box( \WP_Post $post ): void {
        $is_private = (bool) get_post_meta( $post->ID, self::META_KEY, true );

        wp_nonce_field( 'km_project_save_visibility', 'km_project_visibility_nonce' );
        ?>
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
            <input
                type="checkbox"
                name="km_project_private"
                value="1"
                <?php checked( $is_private, true ); ?>
            />
            <?php esc_html_e( 'Private', 'km-work-log' ); ?>
        </label>
        <p style="margin: 8px 0 0; color: #757575; font-size: 12px;">
            <?php esc_html_e( 'Private projects will not be shown publicly.', 'km-work-log' ); ?>
        </p>
        <?php
    }

    public function save_meta_box( int $post_id ): void {
        if ( ! $this->can_save( $post_id ) ) {
            return;
        }

        $is_private = isset( $_POST['km_project_private'] ) ? 1 : 0;

        if ( $is_private ) {
            update_post_meta( $post_id, self::META_KEY, 1 );
        } else {
            delete_post_meta( $post_id, self::META_KEY );
        }
    }

    private function can_save( int $post_id ): bool {
        if ( ! isset( $_POST['km_project_visibility_nonce'] ) ) {
            return false;
        }

        if ( ! wp_verify_nonce( $_POST['km_project_visibility_nonce'], 'km_project_save_visibility' ) ) {
            return false;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return false;
        }

        if ( get_post_type( $post_id ) !== self::POST_TYPE ) {
            return false;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return false;
        }

        return true;
    }

}