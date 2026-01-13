<?php
/* 
 * GoWaste Booking Functions - LEGACY FILE
 * This file is kept for backward compatibility
 * All functions have been moved to respective class files
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly  
}

class GoWaste_Booking_Functions {

    /**
     * Function to calculate booking cost
     * @deprecated Use GoWaste_Booking_Queries::calculate_booking_price() instead
     */
    public static function calculate_booking_price($bin_type, $skip_size, $waste_type, $drop_off_date, $pickup_date) {
        return GoWaste_Booking_Queries::calculate_booking_price($bin_type, $skip_size, $waste_type, $drop_off_date, $pickup_date);
    }

    /**
     * Create a booking
     * @deprecated Use GoWaste_Booking_Queries::create_booking() instead
     */
    public static function create_booking($booking_data) {
        return GoWaste_Booking_Queries::create_booking($booking_data);
    }

    /**
     * Get booking details
     * @deprecated Use GoWaste_Booking_Queries::get_booking() instead
     */
    public static function get_booking($booking_id) {
        return GoWaste_Booking_Queries::get_booking($booking_id);
    }
}
?>