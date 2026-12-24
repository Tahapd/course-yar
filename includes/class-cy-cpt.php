<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CY_CPT {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'init', array( $this, 'register_course' ) );
    }

    public function register_course() {
        $labels = array(
            'name'               => __( 'دوره‌ها', 'course-yar' ),
            'singular_name'      => __( 'دوره', 'course-yar' ),
            'menu_name'          => __( 'دوره‌ها', 'course-yar' ),
            'add_new'            => __( 'افزودن دوره', 'course-yar' ),
            'add_new_item'       => __( 'افزودن دوره جدید', 'course-yar' ),
            'edit_item'          => __( 'ویرایش دوره', 'course-yar' ),
            'new_item'           => __( 'دوره جدید', 'course-yar' ),
            'view_item'          => __( 'مشاهده دوره', 'course-yar' ),
            'search_items'       => __( 'جست‌وجوی دوره‌ها', 'course-yar' ),
            'not_found'          => __( 'دوره‌ای یافت نشد.', 'course-yar' ),
            'not_found_in_trash' => __( 'دوره‌ای در زباله‌دان نیست.', 'course-yar' ),
            'all_items'          => __( 'همه دوره‌ها', 'course-yar' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'has_archive'        => true,
            'show_in_rest'       => true,          // پشتیبانی از ویرایشگر بلوکی
            'menu_icon'          => 'dashicons-welcome-learn-more',
            'menu_position'      => 20,
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'rewrite'            => array( 'slug' => 'courses', 'with_front' => false ),
            'capability_type'    => 'post',
            'map_meta_cap'       => true,
        );

        register_post_type( 'course', $args );
    }
}
