<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CY_Taxonomy {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'init', array( $this, 'register_taxonomies' ) );
    }

    public function register_taxonomies() {

        // ۱) سطح دوره: مقدماتی / متوسط / پیشرفته
        register_taxonomy(
            'course_level',
            array( 'course' ),
            array(
                'labels'            => array(
                    'name'          => __( 'سطح دوره', 'course-yar' ),
                    'singular_name' => __( 'سطح', 'course-yar' ),
                    'add_new_item'  => __( 'افزودن سطح جدید', 'course-yar' ),
                    'edit_item'     => __( 'ویرایش سطح', 'course-yar' ),
                    'search_items'  => __( 'جست‌وجوی سطح‌ها', 'course-yar' ),
                ),
                'public'            => true,
                'hierarchical'      => true,   // مانند دسته‌بندی: والد و فرزند
                'show_in_rest'      => true,
                'show_admin_column' => true,
                'rewrite'           => array( 'slug' => 'course-level' ),
            )
        );

        // ۲) موضوع دوره: برنامه‌نویسی / طراحی / هوش مصنوعی ...
        register_taxonomy(
            'course_topic',
            array( 'course' ),
            array(
                'labels'            => array(
                    'name'          => __( 'موضوع‌ها', 'course-yar' ),
                    'singular_name' => __( 'موضوع', 'course-yar' ),
                    'add_new_item'  => __( 'افزودن موضوع جدید', 'course-yar' ),
                    'edit_item'     => __( 'ویرایش موضوع', 'course-yar' ),
                    'search_items'  => __( 'جست‌وجوی موضوع‌ها', 'course-yar' ),
                ),
                'public'            => true,
                'hierarchical'      => false,  // مانند برچسب
                'show_in_rest'      => true,
                'show_admin_column' => true,
                'rewrite'           => array( 'slug' => 'course-topic' ),
            )
        );
    }
}
