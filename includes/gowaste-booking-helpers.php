<?php
/**
 * GoWaste Booking - Helper Functions
 * Retrieves services, categories, and sizes data
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get all active services
 */
function gowaste_get_services() {
    global $wpdb;
    $services_table = $wpdb->prefix . 'gowaste_services';
    return $wpdb->get_results(
        "SELECT * FROM $services_table WHERE is_active = 1 ORDER BY service_name"
    );
}

/**
 * Get service by ID
 */
function gowaste_get_service($service_id) {
    global $wpdb;
    $services_table = $wpdb->prefix . 'gowaste_services';
    return $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $services_table WHERE id = %d AND is_active = 1",
        $service_id
    ));
}

/**
 * Get categories for a service
 */
function gowaste_get_categories($service_id) {
    global $wpdb;
    $categories_table = $wpdb->prefix . 'gowaste_categories';
    return $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $categories_table WHERE service_id = %d AND is_active = 1 ORDER BY category_name",
        $service_id
    ));
}

/**
 * Get category by ID
 */
function gowaste_get_category($category_id) {
    global $wpdb;
    $categories_table = $wpdb->prefix . 'gowaste_categories';
    return $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $categories_table WHERE id = %d AND is_active = 1",
        $category_id
    ));
}

/**
 * Get sizes for a category
 */
function gowaste_get_sizes($category_id) {
    global $wpdb;
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';
    return $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $sizes_table WHERE category_id = %d AND is_active = 1 ORDER BY size_name",
        $category_id
    ));
}

/**
 * Get size by ID
 */
function gowaste_get_size($size_id) {
    global $wpdb;
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';
    return $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $sizes_table WHERE id = %d AND is_active = 1",
        $size_id
    ));
}

/**
 * Get all sizes for a service
 */
function gowaste_get_sizes_by_service($service_id) {
    global $wpdb;
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';
    return $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $sizes_table WHERE service_id = %d AND is_active = 1 ORDER BY size_name",
        $service_id
    ));
}

/**
 * Get all sizes for a category with service info
 */
function gowaste_get_sizes_with_category($category_id) {
    global $wpdb;
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';
    $categories_table = $wpdb->prefix . 'gowaste_categories';
    $services_table = $wpdb->prefix . 'gowaste_services';

    return $wpdb->get_results($wpdb->prepare(
        "SELECT s.*, c.category_name, sv.service_name, sv.image_url 
         FROM $sizes_table s
         JOIN $categories_table c ON s.category_id = c.id
         JOIN $services_table sv ON s.service_id = sv.id
         WHERE s.category_id = %d AND s.is_active = 1
         ORDER BY s.size_name",
        $category_id
    ));
}

/**
 * Get all services with categories and sizes (hierarchical structure)
 */
function gowaste_get_all_services_hierarchical() {
    global $wpdb;
    $services_table = $wpdb->prefix . 'gowaste_services';
    $categories_table = $wpdb->prefix . 'gowaste_categories';
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';

    $services = $wpdb->get_results(
        "SELECT * FROM $services_table WHERE is_active = 1 ORDER BY service_name"
    );

    foreach ($services as $service) {
        $service->categories = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $categories_table WHERE service_id = %d AND is_active = 1 ORDER BY category_name",
            $service->id
        ));

        foreach ($service->categories as $category) {
            $category->sizes = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM $sizes_table WHERE category_id = %d AND is_active = 1 ORDER BY size_name",
                $category->id
            ));
        }
    }

    return $services;
}

/**
 * Calculate booking price based on size and hire dates
 */
// function gowaste_calculate_price($size_id, $drop_off_date, $pickup_date) {
//     $size = gowaste_get_size($size_id);
//     if (!$size) {
//         return 0;
//     }

//     $drop_off = new DateTime($drop_off_date);
//     $pickup = new DateTime($pickup_date);
//     $hire_days = $drop_off->diff($pickup)->days;

//     // Standard hire is 4 days, additional days charged at base_price / 4 per day
//     $base_price = $size->base_price;
//     $daily_rate = $base_price / 4;

//     if ($hire_days <= 4) {
//         return $base_price;
//     } else {
//         $additional_days = $hire_days - 4;
//         return $base_price + ($additional_days * $daily_rate);
//     }
// }

/**
 * Get all booking data by service/category/size
 */
function gowaste_get_booking_summary() {
    global $wpdb;
    $bookings_table = $wpdb->prefix . 'gowaste_bookings';
    $sizes_table = $wpdb->prefix . 'gowaste_sizes';
    $categories_table = $wpdb->prefix . 'gowaste_categories';
    $services_table = $wpdb->prefix . 'gowaste_services';

    return $wpdb->get_results(
        "SELECT sv.service_name, c.category_name, s.size_name, COUNT(*) as total_bookings, 
                SUM(b.total_price) as total_revenue
         FROM $bookings_table b
         JOIN $sizes_table s ON b.size_id = s.id
         JOIN $categories_table c ON b.category_id = c.id
         JOIN $services_table sv ON b.service_id = sv.id
         WHERE b.booking_status != 'cancelled'
         GROUP BY b.service_id, b.category_id, b.size_id
         ORDER BY sv.service_name, c.category_name, s.size_name"
    );
}

/**
 * Format price as currency
 */
function gowaste_format_price($price) {
    return '£' . number_format($price, 2);
}
?>
