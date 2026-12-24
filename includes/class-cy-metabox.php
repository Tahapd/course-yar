<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CY_Metabox {

    private static $instance = null;

    const NONCE_ACTION = 'cy_save_course_meta';
    const NONCE_NAME   = 'cy_course_meta_nonce';

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_metabox' ) );
        add_action( 'save_post_course', array( $this, 'save_metabox' ), 10, 2 );
    }

    /* ---------------------------------------------------------------
     * ۱) ساخت جعبه
     * ------------------------------------------------------------- */
    public function add_metabox() {
        add_meta_box(
            'cy_course_details',
            __( 'جزئیات دوره', 'course-yar' ),
            array( $this, 'render_metabox' ),
            'course',
            'normal',
            'high'
        );
    }

    /* ---------------------------------------------------------------
     * ۲) نمایش فرم
     * ------------------------------------------------------------- */
    public function render_metabox( $post ) {

        // لایه ۱: نانس — محافظت در برابر CSRF
        wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

        $capacity   = get_post_meta( $post->ID, '_cy_capacity', true );
        $instructor = get_post_meta( $post->ID, '_cy_instructor', true );
        $duration   = get_post_meta( $post->ID, '_cy_duration', true );
        $price      = get_post_meta( $post->ID, '_cy_price', true );

        if ( '' === $capacity )   { $capacity = 30; }
        if ( '' === $duration )   { $duration = 10; }
        if ( '' === $price )      { $price = 0; }
        ?>
        <table class="form-table">
            <tr>
                <th><label for="cy_capacity"><?php esc_html_e( 'ظرفیت دوره', 'course-yar' ); ?></label></th>
                <td>
                    <input type="number" id="cy_capacity" name="cy_capacity"
                           value="<?php echo esc_attr( $capacity ); ?>"
                           min="1" step="1" class="small-text" />
                    <p class="description"><?php esc_html_e( 'حداکثر تعداد ثبت‌نام‌کننده.', 'course-yar' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="cy_instructor"><?php esc_html_e( 'مدرس', 'course-yar' ); ?></label></th>
                <td>
                    <input type="text" id="cy_instructor" name="cy_instructor"
                           value="<?php echo esc_attr( $instructor ); ?>"
                           class="regular-text" />
                </td>
            </tr>
            <tr>
                <th><label for="cy_duration"><?php esc_html_e( 'مدت دوره (ساعت)', 'course-yar' ); ?></label></th>
                <td>
                    <input type="number" id="cy_duration" name="cy_duration"
                           value="<?php echo esc_attr( $duration ); ?>"
                           min="1" step="1" class="small-text" />
                </td>
            </tr>
            <tr>
                <th><label for="cy_price"><?php esc_html_e( 'شهریه (تومان)', 'course-yar' ); ?></label></th>
                <td>
                    <input type="number" id="cy_price" name="cy_price"
                           value="<?php echo esc_attr( $price ); ?>"
                           min="0" step="1000" class="regular-text" />
                    <p class="description"><?php esc_html_e( 'برای دوره رایگان مقدار صفر بگذارید.', 'course-yar' ); ?></p>
                </td>
            </tr>
        </table>
        <?php
    }

    /* ---------------------------------------------------------------
     * ۳) ذخیره‌سازی
     * ------------------------------------------------------------- */
    public function save_metabox( $post_id, $post ) {

        // لایه ۲: نانس معتبر است؟
        if ( ! isset( $_POST[ self::NONCE_NAME ] ) ) {
            return;
        }
        if ( ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ),
            self::NONCE_ACTION
        ) ) {
            return;
        }

        // لایه ۳: ذخیرهٔ خودکار یا بازبینی؟ در این حالت‌ها فرم ما ارسال نشده
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
            return;
        }

        // لایه ۴: نوع نوشته درست است؟
        if ( 'course' !== $post->post_type ) {
            return;
        }

        // لایه ۵: کاربر مجوز دارد؟
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // اعتبارسنجی و پاک‌سازی مقدارها
        $capacity   = isset( $_POST['cy_capacity'] )   ? absint( $_POST['cy_capacity'] )   : 30;
        $duration   = isset( $_POST['cy_duration'] )   ? absint( $_POST['cy_duration'] )   : 10;
        $price      = isset( $_POST['cy_price'] )      ? absint( $_POST['cy_price'] )      : 0;
        $instructor = isset( $_POST['cy_instructor'] )
            ? sanitize_text_field( wp_unslash( $_POST['cy_instructor'] ) )
            : '';

        if ( $capacity < 1 ) { $capacity = 1; }
        if ( $duration < 1 ) { $duration = 1; }

        // ذخیره
        update_post_meta( $post_id, '_cy_capacity',   $capacity );
        update_post_meta( $post_id, '_cy_instructor', $instructor );
        update_post_meta( $post_id, '_cy_duration',   $duration );
        update_post_meta( $post_id, '_cy_price',      $price );
    }
}
