<?php 

/**
 * Plugin Name: GoWaste Booking
 * Description: A booking system for GoWaste services.
 * Version: 1.1.2
 * Author: Om Sekhar Sura
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/


if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Plugin Registration
define('GOWASTE_BOOKING_DIR', plugin_dir_path(__FILE__));
define('GOWASTE_BOOKING_URL', plugin_dir_url(__FILE__));
define('GOWASTE_BOOKING_VERSION', '1.1.1');


// ============================================
// LOAD PLUGIN FILES
// ============================================

// LOAD PLUGIN FILES FIRST
require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-db.php';
require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-helpers.php';
require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-queries.php';
require_once GOWASTE_BOOKING_DIR . 'admin/gowaste-admin-pages.php';
require_once GOWASTE_BOOKING_DIR . 'admin/gowaste-admin-services.php';
require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-shortcodes-dynamic.php';
require_once GOWASTE_BOOKING_DIR . 'includes/gowaste-booking-user.php';

// Plugin Activation
register_activation_hook(__FILE__, 'gowaste_booking_activate');
function gowaste_booking_activate() {
    // Ensure DB class exists
    if (class_exists('GoWaste_Booking_DB')) {
        GoWaste_Booking_DB::create_tables();
    }
}

// Plugin Deactivation
register_deactivation_hook(__FILE__, 'gowaste_booking_deactivate');
function gowaste_booking_deactivate() {
    // Uncomment if you want to delete tables on deactivation
    // if (class_exists('GoWaste_Booking_DB')) {
    //     GoWaste_Booking_DB::drop_tables();
    // }
}

// Ensure tables exist in case plugin was updated or activation hook missed
add_action('admin_init', function() {
    global $wpdb;
    $customers_table = $wpdb->prefix . 'gowaste_customers';
    $exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $customers_table));
    if (!$exists) {
        // Try to create missing tables
        GoWaste_Booking_DB::create_tables();
    }
});
// Also ensure tables exist on front-end init if plugin activation was missed
add_action('init', function() {
    global $wpdb;
    $customers_table = $wpdb->prefix . 'gowaste_customers';
    $exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $customers_table));
    if (!$exists) {
        GoWaste_Booking_DB::create_tables();
    }
});

// ============================================
// CUSTOM HOOKS
// ============================================

/**
 * Hook: gowaste_booking_created
 * Fired when a new booking is created
 */
add_action('gowaste_booking_created', function($booking_id) {
    // Send email notification, update stock, etc.
    do_action('gowaste_booking_created_notification', $booking_id);
});

/**
 * Send email notification on new booking
 */
add_action('gowaste_booking_created_notification', function($booking_id) {
    $booking = GoWaste_Booking_Queries::get_booking($booking_id);
    
    // Email to customer
    $customer_email = $booking->email;
    $subject = 'Your GoWaste Booking Confirmation #' . $booking_id;
    $message = "Your booking has been submitted successfully!\n\n";
    $message .= "Booking Details:\n";
    $message .= "Booking ID: #" . $booking_id . "\n";
    $message .= "Service: " . ucfirst($booking->bin_type) . " " . $booking->skip_size . "\n";
    $message .= "Drop Off: " . gmdate('d M Y', strtotime($booking->drop_off_date)) . "\n";
    $message .= "Pick Up: " . gmdate('d M Y', strtotime($booking->pickup_date)) . "\n";
    $message .= "Total Price: £" . number_format($booking->total_price, 2) . "\n\n";
    $message .= "We will contact you soon with more details.\n";
    
    wp_mail($customer_email, $subject, $message);
    
    // Email to admin
    $admin_email = get_option('admin_email');
    $admin_subject = 'New GoWaste Booking #' . $booking_id;
    $admin_message = "A new booking has been received!\n\n";
    $admin_message .= "Booking ID: #" . $booking_id . "\n";
    $admin_message .= "Customer: " . $booking->first_name . " " . $booking->last_name . "\n";
    $admin_message .= "Email: " . $booking->email . "\n";
    $admin_message .= "Phone: " . $booking->phone . "\n";
    
    wp_mail($admin_email, $admin_subject, $admin_message);
});

// ============================================
// UTILITY FUNCTIONS
// ============================================

/**
 * Get booking shortcode
 */
function gowaste_get_booking_form() {
    return do_shortcode('[gowaste_booking_form]');
}

/**
 * Get my bookings shortcode
 */
function gowaste_get_my_bookings() {
    return do_shortcode('[gowaste_my_bookings]');
}

/**
 * Get booking by ID
 */
function gowaste_get_booking($booking_id) {
    return GoWaste_Booking_Queries::get_booking($booking_id);
}

/**
 * Calculate booking price
 */
function gowaste_calculate_price($bin_type, $skip_size, $waste_type, $drop_off_date, $pickup_date) {
    return GoWaste_Booking_Queries::calculate_booking_price(
        $bin_type,
        $skip_size,
        $waste_type,
        $drop_off_date,
        $pickup_date
    );
}


function enqueue_gowaste_booking_scripts() {
    wp_enqueue_style('gowaste-booking-style', GOWASTE_BOOKING_URL . 'assets/css/gowaste-booking.css', array(), GOWASTE_BOOKING_VERSION);
    wp_enqueue_script('gowaste-booking-script', GOWASTE_BOOKING_URL . 'assets/js/gowaste-booking.js', array('jquery'), GOWASTE_BOOKING_VERSION, true);
}