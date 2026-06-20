<?php

namespace KM\WorkLog\MetaBoxes;

use KM\WorkLog\Interfaces\Registerable;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ProjectMetaBox implements Registerable {

    private const META_KEY  = '_km_work_log_project_id';
    private const POST_TYPE = 'km_work_log';

    public function register(): void {
        add_action( 'add_meta_boxes', [ $this, 'add_meta_box' ] );
        add_action( 'save_post',      [ $this, 'save_meta_box' ] );
    }

    public function add_meta_box(): void {
        add_meta_box(
            'km_work_log_project',
            __( 'Project', 'km-work-log' ),
            [ $this, 'render_meta_box' ],
            self::POST_TYPE,
            'side',
            'default'
        );
    }

    public function render_meta_box( \WP_Post $post ): void {
        $selected_id = (int) get_post_meta( $post->ID, self::META_KEY, true );

        wp_nonce_field( 'km_work_log_save_project', 'km_work_log_project_nonce' );

        $projects = get_posts( [
            'post_type'      => 'km_project',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC',
        ] );

        ?>
        <select name="km_work_log_project_id" style="width: 100%;">
            <option value=""><?php esc_html_e( '— No Project —', 'km-work-log' ); ?></option>
            <?php foreach ( $projects as $project ) : ?>
                <option value="<?php echo esc_attr( $project->ID ); ?>" <?php selected( $selected_id, $project->ID ); ?>>
                    <?php echo esc_html( $project->post_title ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    public function save_meta_box( int $post_id ): void {
        if ( ! $this->can_save( $post_id ) ) {
            return;
        }

        $project_id = isset( $_POST['km_work_log_project_id'] )
            ? (int) $_POST['km_work_log_project_id']
            : 0;

        if ( $project_id > 0 ) {
            update_post_meta( $post_id, self::META_KEY, $project_id );
        } else {
            delete_post_meta( $post_id, self::META_KEY );
        }
    }

    private function can_save( int $post_id ): bool {
        if ( ! isset( $_POST['km_work_log_project_nonce'] ) ) {
            return false;
        }

        if ( ! wp_verify_nonce( $_POST['km_work_log_project_nonce'], 'km_work_log_save_project' ) ) {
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