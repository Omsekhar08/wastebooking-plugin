<?php
if (!defined('ABSPATH')) {
    exit; // prevent direct access
}
require_once __DIR__ . '/../../../../wp-load.php';
// Ensure plugin files are loaded
require_once WP_PLUGIN_DIR . '/gowaste-booking/includes/gowaste-booking-db.php';

if (class_exists('GoWaste_Booking_DB')) {
    global $wpdb;
    echo "Running create_tables()...\n";
    GoWaste_Booking_DB::create_tables();
    echo "Last DB error: " . esc_html($wpdb->last_error ?: 'none') . "\n";
    // Print customers table describe
    $customers = $wpdb->prefix . 'gowaste_customers';
    $rows = $wpdb->get_results($wpdb->prepare("DESCRIBE %s", $customers));
    if ($rows) {
        echo esc_attr("\n $customers schema:\n");
        foreach ($rows as $r) {
            echo esc_html($r->Field) . "\t" . esc_html($r->Type) . "\n";
        }
    } else {
        echo "Could not describe " . esc_html($customers) . ": " . esc_html($wpdb->last_error) . "\n";
    }
} else {
    echo "GoWaste_Booking_DB class not found.\n";
}
?>