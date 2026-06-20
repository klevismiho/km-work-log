<?php

namespace KM\WorkLog\MetaBoxes;

use KM\WorkLog\Interfaces\Registerable;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DateMetaBox implements Registerable {

    private const META_KEY  = '_km_work_log_date';
    private const POST_TYPE = 'km_work_log';

    public function register(): void {
        add_action( 'add_meta_boxes', [ $this, 'add_meta_box' ] );
        add_action( 'save_post',      [ $this, 'save_meta_box' ] );
    }

    public function add_meta_box(): void {
        add_meta_box(
            'km_work_log_date',
            __( 'Date', 'km-work-log' ),
            [ $this, 'render_meta_box' ],
            self::POST_TYPE,
            'side',
            'high'
        );
    }

    public function render_meta_box( \WP_Post $post ): void {
        $date = get_post_meta( $post->ID, self::META_KEY, true );

        if ( empty( $date ) ) {
            $date = current_time( 'Y-m-d' );
        }

        wp_nonce_field( 'km_work_log_save_date', 'km_work_log_date_nonce' );
        ?>
        <input
            type="date"
            name="km_work_log_date"
            value="<?php echo esc_attr( $date ); ?>"
            style="width: 100%;"
        />
        <?php
    }

    public function save_meta_box( int $post_id ): void {
        if ( ! $this->can_save( $post_id ) ) {
            return;
        }

        $date = isset( $_POST['km_work_log_date'] )
            ? sanitize_text_field( $_POST['km_work_log_date'] )
            : '';

        if ( ! empty( $date ) && $this->is_valid_date( $date ) ) {
            update_post_meta( $post_id, self::META_KEY, $date );
        } else {
            delete_post_meta( $post_id, self::META_KEY );
        }
    }

    private function is_valid_date( string $date ): bool {
        $d = \DateTime::createFromFormat( 'Y-m-d', $date );
        return $d && $d->format( 'Y-m-d' ) === $date;
    }

    private function can_save( int $post_id ): bool {
        if ( ! isset( $_POST['km_work_log_date_nonce'] ) ) {
            return false;
        }

        if ( ! wp_verify_nonce( $_POST['km_work_log_date_nonce'], 'km_work_log_save_date' ) ) {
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