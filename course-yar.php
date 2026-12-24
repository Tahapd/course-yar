<?php
/**
 * Plugin Name:       دوره‌یار | Course Manager
 * Plugin URI:        https://example.com/course-yar
 * Description:       مدیریت دوره‌های آموزشی، ثبت‌نام کاربران و گزارش ثبت‌نام‌ها با جدول اختصاصی.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Your Name
 * License:           GPL-2.0-or-later
 * Text Domain:       course-yar
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CY_VERSION', '1.0.0' );
define( 'CY_FILE', __FILE__ );
define( 'CY_PATH', plugin_dir_path( __FILE__ ) );
define( 'CY_URL', plugin_dir_url( __FILE__ ) );

// بارگذاری فایل کلاس اصلی
require_once CY_PATH . 'includes/class-cy-plugin.php';

// ثبت هوک‌های فعال‌سازی و غیرفعال‌سازی دقیقاً در فایل اصلی و بیرون از اکشن‌ها
register_activation_hook( CY_FILE, array( 'CY_Plugin', 'activate' ) );
register_deactivation_hook( CY_FILE, array( 'CY_Plugin', 'deactivate' ) );

// راه‌اندازی نمونه افزونه
function cy_run() {
    return CY_Plugin::instance();
}
add_action( 'plugins_loaded', 'cy_run' );
